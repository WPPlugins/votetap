<?php
/**
 * Keep each site's votes and settings unless its administrator opted into removal.
 *
 * @package VoteTap
 */
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

function votetap_remove_site_data() {
	global $wpdb;
	wp_cache_delete( 'generation', 'votetap_totals' );
	$settings = get_option( 'votetap_settings', array() );
	// Older installations have no preference. Only an explicitly saved boolean can opt in.
	if ( ! is_array( $settings ) || true !== ( $settings['deleteOnUninstall'] ?? false ) ) {
		return;
	}
	if ( get_option( 'votetap_schema' ) ) {
		// Only this site's plugin-owned table is removed on explicit uninstall.
		$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $wpdb->prefix . 'votetap_votes' ) );
	}
	delete_option( 'votetap_schema' );
	delete_option( 'votetap_settings' );
}
if ( is_multisite() ) {
	$votetap_offset = 0;
	do {
		$votetap_sites = get_sites( array( 'fields' => 'ids', 'number' => 100, 'offset' => $votetap_offset ) );
		foreach ( $votetap_sites as $votetap_site ) {
			switch_to_blog( $votetap_site );
			votetap_remove_site_data();
			restore_current_blog();
		}
		$votetap_offset += count( $votetap_sites );
	} while ( 100 === count( $votetap_sites ) );
} else {
	votetap_remove_site_data();
}
