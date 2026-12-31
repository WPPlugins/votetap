<?php
/**
 * Plugin Name: VoteTap
 * Description: Add like and dislike buttons to posts, pages and comments. Choose from six styles and keep votes on your site.
 * Version: 1.0.6
 * Author: Mladen Janjušević
 * Author URI: https://www.linkedin.com/in/mladenjanjusevic/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: votetap
 *
 * @package VoteTap
 */

namespace VoteTap;

defined( 'ABSPATH' ) || exit;

const VERSION = '1.0.6';
const FILE    = __FILE__;
const SCHEMA  = '1';

require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/store.php';
require_once __DIR__ . '/includes/frontend.php';
require_once __DIR__ . '/includes/admin.php';

register_activation_hook( FILE, __NAMESPACE__ . '\activate' );
add_action( 'init', __NAMESPACE__ . '\boot', 1 );

function activate( $network_wide = false ) {
	if ( $network_wide && is_multisite() ) {
		wp_die( esc_html__( 'Activate VoteTap separately on each site in this network.', 'votetap' ), '', array( 'back_link' => true ) );
	}
	if ( ! install_table() ) {
		wp_die( esc_html__( 'VoteTap could not create its database table. Check the database permissions and try again.', 'votetap' ), '', array( 'back_link' => true ) );
	}
}

function boot() {
	if ( SCHEMA !== get_option( 'votetap_schema' ) && is_admin() && current_user_can( 'manage_options' ) ) {
		install_table();
	}
}

add_action( 'admin_menu', __NAMESPACE__ . '\admin_menu' );
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\admin_assets' );
add_filter( 'plugin_action_links_' . plugin_basename( FILE ), __NAMESPACE__ . '\settings_link' );
add_action( 'wp_ajax_votetap_save', __NAMESPACE__ . '\save_settings' );
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_front' );
add_filter( 'the_content', __NAMESPACE__ . '\append_buttons', 25 );
add_filter( 'comment_text', __NAMESPACE__ . '\append_comment_buttons', 25, 2 );
add_action( 'wp_ajax_votetap_ballot', __NAMESPACE__ . '\ballot' );
add_action( 'wp_ajax_nopriv_votetap_ballot', __NAMESPACE__ . '\ballot' );
add_action( 'deleted_post', __NAMESPACE__ . '\delete_post_votes' );
add_action( 'deleted_comment', __NAMESPACE__ . '\delete_comment_votes' );
add_action( 'deleted_user', __NAMESPACE__ . '\delete_user_votes' );
add_action( 'remove_user_from_blog', __NAMESPACE__ . '\remove_site_user', 10, 2 );
add_action( 'admin_init', __NAMESPACE__ . '\privacy_notice' );
add_filter( 'wp_privacy_personal_data_exporters', __NAMESPACE__ . '\exporter' );
add_filter( 'wp_privacy_personal_data_erasers', __NAMESPACE__ . '\eraser' );
