<?php
/**
 * Rendering on individual entries in classic and block themes.
 *
 * @package VoteTap
 */

namespace VoteTap;

defined( 'ABSPATH' ) || exit;

function frontend_page() {
	return ! is_admin() && ! is_feed() && ! is_embed() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST )
		&& is_singular( array( 'post', 'page' ) ) && public_post( get_queried_object() );
}

function enqueue_front() {
	if ( ! frontend_page() ) {
		return;
	}
	$config = settings();
	$kind   = get_queried_object()->post_type;
	if ( ! $config['scopes'][ $kind ]['on'] && ! $config['scopes']['comment']['on'] ) {
		return;
	}
	unset( $config['deleteOnUninstall'] );
	shared_assets();
	wp_enqueue_script( 'votetap-front', plugin_dir_url( FILE ) . 'assets/front.js', array( 'votetap-ui' ), VERSION, true );
	wp_localize_script(
		'votetap-front',
		'VoteTapSite',
		array(
			'url'    => admin_url( 'admin-ajax.php', 'relative' ),
			'config' => $config,
			'postId' => (string) get_queried_object_id(),
		)
	);
}

function insert_widget( $text, $kind, $id ) {
	$config = settings();
	$scope  = $config['scopes'][ $kind ];
	if ( ! $scope['on'] ) {
		return $text;
	}
	$key = $kind . ':' . (int) $id;
	if ( false !== strpos( $text, 'data-vt-key="' . $key . '"' ) ) {
		return $text;
	}
	$markup = sprintf(
		'<div class="votetap" data-vt-key="%s" data-vt-style="%s" data-align="%s" data-size="%s" data-motion="%s" data-theme="light" hidden></div>',
		esc_attr( $key ),
		esc_attr( button_style( $config, $kind ) ),
		esc_attr( $scope['align'] ),
		esc_attr( $config['size'] ),
		$config['motion'] ? 'yes' : 'no'
	);
	return 'before' === $scope['pos'] ? $markup . $text : $text . $markup;
}

function append_buttons( $content ) {
	if ( ! frontend_page() || (int) get_the_ID() !== get_queried_object_id() || ! is_main_query() ) {
		return $content;
	}
	if ( ! in_the_loop() && ! wp_is_block_theme() ) {
		return $content;
	}
	$post = get_queried_object();
	return insert_widget( $content, $post->post_type, $post->ID );
}

function append_comment_buttons( $text, $comment = null ) {
	if ( ! frontend_page() || ! $comment instanceof \WP_Comment || '1' !== (string) $comment->comment_approved ||
		(int) $comment->comment_post_ID !== get_queried_object_id() || 'comment' !== get_comment_type( $comment ) ) {
		return $text;
	}
	return insert_widget( $text, 'comment', $comment->comment_ID );
}
