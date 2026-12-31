<?php
/**
 * VoteTap settings screen.
 *
 * @package VoteTap
 */

namespace VoteTap;

defined( 'ABSPATH' ) || exit;

const SUPPORT_URL = 'https://paypal.me/mladenjanjusevic';

function admin_menu() {
	add_options_page( __( 'VoteTap settings', 'votetap' ), 'VoteTap', 'manage_options', 'votetap', __NAMESPACE__ . '\render_admin' );
}

function settings_link( $links ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return $links;
	}
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=votetap' ) ) . '">' . esc_html__( 'Settings', 'votetap' ) . '</a>' );
	$links['votetap_support'] = support_link();
	return $links;
}

/** Plain outbound link. No PayPal embeds, scripts or requests on page load. */
function support_link() {
	return sprintf(
		'<a class="votetap-coffee-link" href="%1$s" target="_blank" rel="noopener noreferrer" aria-label="%2$s" title="%2$s"><span class="dashicons-before dashicons-coffee" aria-hidden="true"></span>%3$s</a>',
		esc_url( SUPPORT_URL ),
		esc_attr__( 'Buy me a coffee via PayPal (opens in a new tab)', 'votetap' ),
		esc_html__( 'Buy me a coffee', 'votetap' )
	);
}

function support_panel() {
	?>
	<section class="vt-support" aria-labelledby="vt-support-title">
		<img class="vt-mug" src="<?php echo esc_url( plugins_url( 'assets/coffee.svg', FILE ) ); ?>" alt="" width="104" height="104">
		<div class="vt-note-body">
			<h2 id="vt-support-title"><?php esc_html_e( 'Enjoying VoteTap?', 'votetap' ); ?></h2>
			<p><?php esc_html_e( 'I built VoteTap for readers who rarely leave a comment but still have something to say. VoteTap is free and always will be. If it’s helped you hear from those readers, a coffee would make my day.', 'votetap' ); ?></p>
			<p class="vt-signature">— Mladen Janjušević</p>
		</div>
		<div class="vt-support-action">
			<?php echo wp_kses_post( support_link() ); ?>
			<span><?php esc_html_e( 'Optional support via PayPal', 'votetap' ); ?></span>
		</div>
	</section>
	<?php
}

function data_panel() {
	$delete = settings()['deleteOnUninstall'];
	?>
	<section class="vt-data surface" aria-labelledby="vt-data-title">
		<h2 id="vt-data-title"><?php esc_html_e( 'Data management', 'votetap' ); ?></h2>
		<div class="row">
			<label for="deleteOnUninstall"><?php esc_html_e( 'Delete all data on uninstall', 'votetap' ); ?></label>
			<input id="deleteOnUninstall" type="checkbox" role="switch" aria-describedby="vt-retention" <?php checked( $delete ); ?>>
		</div>
		<div id="vt-retention" role="status" aria-atomic="true">
			<p id="vt-keep" <?php echo $delete ? 'hidden' : ''; ?>><?php esc_html_e( 'Votes and settings stay in this site’s database after you delete VoteTap. Reinstall it on the same site to use them again.', 'votetap' ); ?></p>
			<p id="vt-delete" <?php echo $delete ? '' : 'hidden'; ?>><?php esc_html_e( 'With this setting saved, deleting VoteTap will permanently erase all votes and settings on this site. This cannot be undone.', 'votetap' ); ?></p>
		</div>
		<p class="vt-deactivate"><?php esc_html_e( 'Deactivating VoteTap always keeps your data.', 'votetap' ); ?></p>
	</section>
	<?php
}

function admin_assets( $hook ) {
	if ( 'plugins.php' === $hook && current_user_can( 'manage_options' ) && ! is_network_admin() ) {
		wp_enqueue_style( 'votetap-plugin-links', plugin_dir_url( FILE ) . 'assets/plugin-links.css', array( 'dashicons' ), VERSION );
	}
	if ( 'settings_page_votetap' !== $hook || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	shared_assets();
	$url = plugin_dir_url( FILE ) . 'assets/';
	wp_enqueue_style( 'votetap-settings', $url . 'admin.css', array( 'votetap-votes' ), VERSION );
	wp_enqueue_script( 'votetap-settings', $url . 'admin.js', array( 'votetap-ui' ), VERSION, true );
	$words = require __DIR__ . '/admin-strings.php';
	wp_localize_script(
		'votetap-settings',
		'VoteTapAdmin',
		array(
			'defaults' => defaults(),
			'config'   => settings(),
			'words'    => $words,
			'nonce'    => wp_create_nonce( 'votetap_save' ),
			'url'      => admin_url( 'admin-ajax.php', 'relative' ),
		)
	);
}

function render_admin() {
	if ( current_user_can( 'manage_options' ) ) {
		require __DIR__ . '/screen.php';
	}
}

function save_settings() {
	if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] || ! current_user_can( 'manage_options' ) ) {
		fail( 'denied', 403 );
	}
	// Require the nonce in the same POST body as the configuration.
	if ( ! isset( $_POST['nonce'] ) || ! is_string( $_POST['nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'votetap_save' ) ) {
		fail( 'denied', 403 );
	}
	// JSON is validated field by field against the option schema below.
	$input = isset( $_POST['config'] ) && is_string( $_POST['config'] ) ? json_decode( wp_unslash( $_POST['config'] ), true ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( ! is_array( $input ) || array_diff_key( defaults(), $input ) || ! is_array( $input['scopes'] ) || ! is_array( $input['texts'] ) || ! is_bool( $input['deleteOnUninstall'] ) ) {
		fail( 'invalid' );
	}
	$value = validate( $input );
	update_option( 'votetap_settings', $value );
	if ( settings() !== $value ) {
		fail( 'storage', 500 );
	}
	wp_send_json_success( array( 'config' => $value ) );
}
