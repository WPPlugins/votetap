<?php
/**
 * One current vote per site, object and voter.
 *
 * @package VoteTap
 */

namespace VoteTap;

defined( 'ABSPATH' ) || exit;

const TOTALS_GROUP = 'votetap_totals';

function table() {
	global $wpdb;
	return $wpdb->prefix . 'votetap_votes';
}

function install_table() {
	global $wpdb;
	$name    = table();
	$charset = $wpdb->get_charset_collate();
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$schema = "CREATE TABLE {$name} (
		kind varchar(7) NOT NULL,
		object_id bigint(20) unsigned NOT NULL,
		voter varchar(66) NOT NULL,
		vote tinyint(4) NOT NULL,
		PRIMARY KEY  (kind,object_id,voter),
		KEY by_voter (voter)
	) {$charset};";
	if ( ! maybe_create_table( $name, $schema ) ) {
		return false;
	}
	// Reconcile indexes and columns on existing installs as well.
	dbDelta( $schema );
	wp_cache_delete( 'generation', TOTALS_GROUP );
	update_option( 'votetap_schema', SCHEMA );
	return true;
}

function cookie_name() {
	return 'votetap_guest_' . get_current_blog_id();
}

function identity() {
	if ( is_user_logged_in() ) {
		return 'u:' . get_current_user_id();
	}
	$cookie = isset( $_COOKIE[ cookie_name() ] ) && is_string( $_COOKIE[ cookie_name() ] )
		? sanitize_text_field( wp_unslash( $_COOKIE[ cookie_name() ] ) ) : '';
	return wp_is_uuid( $cookie, 4 ) ? 'g:' . hash( 'sha256', $cookie ) : '';
}

function set_guest_cookie() {
	$id = wp_generate_uuid4();
	$ok = setcookie(
		cookie_name(),
		$id,
		array(
			'expires'  => time() + YEAR_IN_SECONDS,
			'path'     => defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/',
			'secure'   => is_ssl(),
			'httponly' => true,
			'samesite' => 'Lax',
		)
	);
	return $ok ? 'g:' . hash( 'sha256', $id ) : '';
}

function nonce_action( $voter ) {
	return 'votetap_cast_' . $voter;
}

function fail( $code, $status = 400 ) {
	wp_send_json_error( array( 'code' => $code ), $status );
}

function public_post( $object ) {
	return $object instanceof \WP_Post && in_array( $object->post_type, array( 'post', 'page' ), true )
		&& 'publish' === $object->post_status && is_post_publicly_viewable( $object ) && ! post_password_required( $object );
}

function allowed_key( $key, $config, $post_id = 0 ) {
	if ( ! is_string( $key ) || ! preg_match( '/^(post|page|comment):([1-9][0-9]{0,17})$/D', $key, $matches ) ) {
		return false;
	}
	$kind = $matches[1];
	$id   = (int) $matches[2];
	if ( ! $config['scopes'][ $kind ]['on'] ) {
		return false;
	}
	if ( 'comment' === $kind ) {
		$c = get_comment( $id );
		return $c && '1' === (string) $c->comment_approved && 'comment' === get_comment_type( $c )
			&& ( ! $post_id || $post_id === (int) $c->comment_post_ID )
			&& public_post( get_post( $c->comment_post_ID ) );
	}
	$post = get_post( $id );
	return public_post( $post ) && $kind === $post->post_type;
}

/**
 * The site-local generation changes after writes, including account-wide erasure.
 * Readers that finish late can only populate keys from the old generation.
 */
function totals_generation() {
	$generation = wp_cache_get( 'generation', TOTALS_GROUP );
	if ( false === $generation ) {
		$generation = wp_generate_uuid4();
		if ( ! wp_cache_add( 'generation', $generation, TOTALS_GROUP, HOUR_IN_SECONDS ) ) {
			// Another request won the race, or the cache is unavailable. Read the database.
			return false;
		}
	}
	return $generation;
}

/** Return only what the current viewer is allowed to see. */
function read_votes( $keys, $voter, $config ) {
	global $wpdb;
	$groups     = array();
	$result     = array();
	$cache_keys = array();
	$anonymous  = '' === $voter;
	$pending    = $keys;

	if ( $anonymous ) {
		// A first-time visitor has no selection. Skip counts that would be hidden.
		$pending = array();
		foreach ( $keys as $key ) {
			$result[ $key ] = array( 'vote' => 0 );
			if ( 'always' === $config['totals'] && 'F' !== button_style( $config, explode( ':', $key )[0] ) ) {
				$pending[] = $key;
			}
		}
		$generation = $pending && wp_using_ext_object_cache() ? totals_generation() : false;
		if ( $generation ) {
			foreach ( $pending as $key ) {
				$cache_keys[ $key ] = $generation . ':' . $key;
			}
		}
	}
	$cached = $cache_keys ? wp_cache_get_multiple( array_values( $cache_keys ), TOTALS_GROUP ) : array();
	foreach ( $pending as $key ) {
		if ( isset( $cache_keys[ $key ] ) ) {
			$totals = $cached[ $cache_keys[ $key ] ] ?? false;
			if ( isset( $totals['up'], $totals['down'] ) ) {
				$result[ $key ] = array( 'vote' => 0, 'up' => (int) $totals['up'], 'down' => (int) $totals['down'] );
				unset( $cache_keys[ $key ] );
				continue;
			}
		}
		list( $kind, $id ) = explode( ':', $key );
		$groups[ $kind ][] = (int) $id;
		$result[ $key ]    = array( 'vote' => 0, 'up' => 0, 'down' => 0 );
	}
	// A post and a comment can share an ID. Read a batch per type using the primary key.
	foreach ( $groups as $kind => $ids ) {
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT object_id, SUM(vote = 1) AS positive, SUM(vote = -1) AS negative,
				SUM(CASE WHEN voter = %s THEN vote ELSE 0 END) AS mine
				FROM %i WHERE kind = %s AND object_id IN (' . implode( ', ', array_fill( 0, count( $ids ), '%d' ) ) . ') GROUP BY object_id',
				array_merge( array( $voter, table(), $kind ), $ids )
			)
		);
		if ( $wpdb->last_error ) {
			fail( 'storage', 500 );
		}
		foreach ( $rows as $row ) {
			$key            = $kind . ':' . $row->object_id;
			$result[ $key ] = array( 'vote' => (int) $row->mine, 'up' => (int) $row->positive, 'down' => (int) $row->negative );
		}
	}
	if ( $cache_keys ) {
		// Store only public totals. Never put a voter ID, selected vote or export in the cache.
		$updates = array();
		foreach ( $cache_keys as $key => $cache_key ) {
			$updates[ $cache_key ] = array( 'up' => $result[ $key ]['up'], 'down' => $result[ $key ]['down'] );
		}
		wp_cache_set_multiple( $updates, TOTALS_GROUP, 30 );
	}
	if ( $anonymous ) {
		return $result;
	}
	foreach ( $result as $key => $state ) {
		$kind = explode( ':', $key )[0];
		if ( 'F' === button_style( $config, $kind ) ) {
			$sum = $state['up'] + $state['down'];
			$result[ $key ] = array( 'vote' => $state['vote'] );
			if ( $state['vote'] && $sum ) {
				$result[ $key ]['share'] = (int) round( 100 * ( 1 === $state['vote'] ? $state['up'] : $state['down'] ) / $sum );
			}
		} elseif ( 'never' === $config['totals'] || ( 'after' === $config['totals'] && ! $state['vote'] ) ) {
			$result[ $key ] = array( 'vote' => $state['vote'] );
		}
	}
	return $result;
}

/** Share the deletion and invalidation path for withdrawals, content removal and privacy erasure. */
function delete_votes( array $where, array $formats ) {
	global $wpdb;
	if ( ! $where ) {
		return false;
	}
	$removed = $wpdb->delete( table(), $where, $formats );
	if ( $removed > 0 ) {
		wp_cache_delete( 'generation', TOTALS_GROUP );
	}
	return $removed;
}

/** A repeated request for the same vote is idempotent. Removal is explicit. */
function write_vote( $key, $voter, $value, $config ) {
	global $wpdb;
	list( $kind, $id ) = explode( ':', $key );
	if ( 0 === $value ) {
		if ( ! $config['undo'] ) {
			fail( 'noUndo', 403 );
		}
		$written = delete_votes( array( 'kind' => $kind, 'object_id' => (int) $id, 'voter' => $voter ), array( '%s', '%d', '%s' ) );
	} else {
		// A single statement preserves one vote per viewer even on simultaneous requests.
		$written = $wpdb->query(
			$wpdb->prepare(
				'INSERT INTO %i (kind,object_id,voter,vote) VALUES (%s,%d,%s,%d)
				ON DUPLICATE KEY UPDATE vote = CASE WHEN %d = 1 THEN %d ELSE vote END',
				table(), $kind, $id, $voter, $value, (int) $config['change'], $value
			)
		);
		if ( $written > 0 ) {
			wp_cache_delete( 'generation', TOTALS_GROUP );
		}
	}
	if ( false === $written ) {
		fail( 'storage', 500 );
	}
}

function ballot() {
	nocache_headers();
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';
	$header = isset( $_SERVER['HTTP_X_VOTETAP'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_VOTETAP'] ) ) : '';
	if ( 'POST' !== $method || '1' !== $header ) {
		fail( 'invalid', 403 );
	}
	$mode = isset( $_POST['mode'] ) && is_string( $_POST['mode'] ) ? sanitize_text_field( wp_unslash( $_POST['mode'] ) ) : '';
	if ( ! in_array( $mode, array( 'state', 'identify', 'vote' ), true ) ) {
		fail( 'invalid' );
	}
	$voter = identity();
	if ( 'vote' === $mode && '' === $voter ) {
		fail( 'cookies', 403 );
	}
	// Only the read-only state request may bootstrap a fresh nonce on cached pages.
	// Verify both write modes before processing a target, setting a cookie or changing a vote.
	if ( 'state' !== $mode ) {
		if ( ! isset( $_POST['token'] ) || ! is_string( $_POST['token'] ) ||
			! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['token'] ) ), nonce_action( $voter ) ) ) {
			fail( 'expired', 403 );
		}
	}
	$config = settings();
	$locked = 'members' === $config['access'] && ! is_user_logged_in();
	// Match newly discovered comments to the current post. Older cached pages omit this field.
	$post_id = isset( $_POST['post_id'] ) && is_string( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	if ( 'state' === $mode ) {
		// This branch only returns visible results, the viewer's selection and the nonce.
		$list = isset( $_POST['items'] ) && is_string( $_POST['items'] ) ? sanitize_text_field( wp_unslash( $_POST['items'] ) ) : '';
		if ( strlen( $list ) > 1500 ) {
			fail( 'invalid' );
		}
		$keys = array();
		foreach ( array_slice( array_unique( explode( ',', $list ) ), 0, 50 ) as $key ) {
			if ( allowed_key( $key, $config, $post_id ) ) {
				$keys[] = $key;
			}
		}
		wp_send_json_success(
			array(
				'states' => read_votes( $keys, $voter, $config ),
				'token'  => $locked ? '' : wp_create_nonce( nonce_action( $voter ) ),
				'guest'  => '' === $voter,
				'locked' => $locked,
			)
		);
		return;
	}
	if ( $locked ) {
		fail( 'login', 403 );
	}
	$key = isset( $_POST['item'] ) && is_string( $_POST['item'] ) ? sanitize_text_field( wp_unslash( $_POST['item'] ) ) : '';
	if ( ! allowed_key( $key, $config, $post_id ) ) {
		fail( 'unavailable', 403 );
	}
	if ( 'identify' === $mode ) {
		$voter = $voter ?: set_guest_cookie();
		if ( ! $voter ) {
			fail( 'cookies', 403 );
		}
		wp_send_json_success( array( 'token' => wp_create_nonce( nonce_action( $voter ) ) ) );
	}
	$value = isset( $_POST['choice'] ) && is_string( $_POST['choice'] ) ? sanitize_text_field( wp_unslash( $_POST['choice'] ) ) : '';
	if ( ! in_array( $value, array( '-1', '0', '1' ), true ) ) {
		fail( 'invalid' );
	}
	write_vote( $key, $voter, (int) $value, $config );
	$states = read_votes( array( $key ), $voter, $config );
	wp_send_json_success( $states[ $key ] );
}

function delete_post_votes( $id ) {
	foreach ( array( 'post', 'page' ) as $kind ) {
		delete_votes( array( 'kind' => $kind, 'object_id' => $id ), array( '%s', '%d' ) );
	}
}

function delete_comment_votes( $id ) {
	delete_votes( array( 'kind' => 'comment', 'object_id' => $id ), array( '%s', '%d' ) );
}

function delete_user_votes( $id ) {
	return delete_votes( array( 'voter' => 'u:' . (int) $id ), array( '%s' ) );
}

function remove_site_user( $id, $site ) {
	if ( get_current_blog_id() === (int) $site ) {
		delete_user_votes( $id );
	}
}

function privacy_notice() {
	if ( function_exists( 'wp_add_privacy_policy_content' ) ) {
		wp_add_privacy_policy_content( 'VoteTap', '<p>' . esc_html__( 'VoteTap stores each vote with the item it relates to. Signed-in votes are linked to the user account. For guests, a first-party cookie holds a random identifier for one year. A hash of the identifier links the guest to the vote. Votes and settings stay in the site database by default after VoteTap is deleted. The site owner can choose to erase them on uninstall. While VoteTap is active, it removes votes when the related content is permanently deleted and supports export and erasure of signed-in votes.', 'votetap' ) . '</p>' );
	}
}

function exporter( $list ) {
	$list['votetap'] = array( 'exporter_friendly_name' => 'VoteTap', 'callback' => __NAMESPACE__ . '\export_votes' );
	return $list;
}

function export_votes( $email, $page = 1 ) {
	global $wpdb;
	$user = get_user_by( 'email', $email );
	$data = array();
	if ( $user ) {
		// A privacy export must read the account's current records, including any erasures.
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT kind, object_id, vote FROM %i WHERE voter = %s ORDER BY kind, object_id LIMIT 100 OFFSET %d', table(), 'u:' . $user->ID, max( 0, $page - 1 ) * 100 ) );
		foreach ( $rows as $row ) {
			$data[] = array(
				'group_id'    => 'votetap',
				'group_label' => __( 'VoteTap votes', 'votetap' ),
				'item_id'     => $row->kind . '-' . $row->object_id,
				'data'        => array(
					array( 'name' => __( 'Content', 'votetap' ), 'value' => $row->kind . ':' . $row->object_id ),
					array( 'name' => __( 'Vote', 'votetap' ), 'value' => 1 === (int) $row->vote ? __( 'Like', 'votetap' ) : __( 'Dislike', 'votetap' ) ),
				),
			);
		}
	}
	return array( 'data' => $data, 'done' => count( $data ) < 100 );
}

function eraser( $list ) {
	$list['votetap'] = array( 'eraser_friendly_name' => 'VoteTap', 'callback' => __NAMESPACE__ . '\erase_votes' );
	return $list;
}

function erase_votes( $email ) {
	$user = get_user_by( 'email', $email );
	$n    = $user ? delete_user_votes( $user->ID ) : 0;
	return array(
		'items_removed'  => $n > 0,
		'items_retained' => false === $n,
		'messages'       => false === $n ? array( __( 'Could not erase the votes. Please try again.', 'votetap' ) ) : array(),
		'done'           => true,
	);
}
