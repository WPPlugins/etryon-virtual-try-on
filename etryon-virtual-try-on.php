<?php
/**
 * Plugin Name: Etryon Virtual Try-On
 * Description: Add AI-powered virtual try-on to WooCommerce product pages. Users upload a photo and see themselves wearing the product.
 * Version: 1.0.35
 * Author: Etryon.ai
 * Author URI: https://etryon.ai
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: etryon-virtual-try-on
 * Domain Path: /languages
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ETRYON_TRYON_VERSION', '1.0.35' );
define( 'ETRYON_TRYON_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ETRYON_TRYON_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'ETRYON_TRYON_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'ETRYON_APP_URL', 'https://app.etryon.ai' );
define( 'ETRYON_APP_SUBSCRIPTION_URL', ETRYON_APP_URL . '/en/dashboard/subscription' );
define( 'ETRYON_DB_VERSION', '1.6' );

require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-db.php';
require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-api.php';
require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-i18n.php';
require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-wizard.php';
require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-admin.php';
require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-settings.php';
require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-theme-style-capture.php';
require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-frontend.php';
require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-ajax.php';
require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-background-poll.php';
require_once ETRYON_TRYON_PLUGIN_DIR . 'includes/class-etryon-cron.php';

register_activation_hook( __FILE__, 'etryon_tryon_activate' );
function etryon_tryon_activate() {
	Etryon_DB::create_tables();
	update_option( 'etryon_db_version', ETRYON_DB_VERSION );
	Etryon_Wizard::set_activated_transient();
}

add_action( 'plugins_loaded', 'etryon_tryon_remove_storefront_attribution_options', 1 );
function etryon_tryon_remove_storefront_attribution_options() {
	if ( get_option( 'etryon_tryon_attr_options_cleared', '' ) === '1' ) {
		return;
	}
	delete_option( 'etryon_show_storefront_attribution' );
	delete_option( 'etryon_hide_powered_by' );
	delete_option( 'etryon_storefront_attribution_optin_migrated' );
	update_option( 'etryon_tryon_attr_options_cleared', '1' );
}

add_action( 'plugins_loaded', 'etryon_tryon_migrate_post_offer_delay_default', 2 );
function etryon_tryon_migrate_post_offer_delay_default() {
	if ( get_option( 'etryon_post_offer_delay_default_8_migrated', '' ) === '1' ) {
		return;
	}
	$current = get_option( 'etryon_post_tryon_offer_delay_seconds', null );
	if ( null === $current || '5' === (string) $current ) {
		update_option( 'etryon_post_tryon_offer_delay_seconds', '8' );
	}
	update_option( 'etryon_post_offer_delay_default_8_migrated', '1' );
}

add_action( 'plugins_loaded', 'etryon_tryon_init' );
function etryon_tryon_init() {
	// phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- Bundled language files for non-WordPress.org distribution.
	load_plugin_textdomain(
		'etryon-virtual-try-on',
		false,
		dirname( ETRYON_TRYON_PLUGIN_BASENAME ) . '/languages'
	);

	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', function () {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Etryon Virtual Try-On requires WooCommerce to be installed and active.', 'etryon-virtual-try-on' ) . '</p></div>';
		} );
		return;
	}

	$installed_db_version = (string) get_option( 'etryon_db_version', '0' );
	if ( version_compare( $installed_db_version, ETRYON_DB_VERSION, '<' ) ) {
		Etryon_DB::create_tables();
		update_option( 'etryon_db_version', ETRYON_DB_VERSION );
	}

	Etryon_Wizard::get_instance();
	Etryon_Admin::get_instance();
	Etryon_Settings::get_instance();
	Etryon_Theme_Style_Capture::init();
	Etryon_Frontend::get_instance();
	Etryon_Ajax::get_instance();
	Etryon_Background_Poll::get_instance();
	Etryon_Cron::get_instance();
}

/**
 * Add Settings and Get Etryon Pro links to plugin row actions.
 *
 * @param array $links Existing action links.
 * @return array
 */
function etryon_tryon_plugin_action_links( $links ) {
	$settings_url = admin_url( 'admin.php?page=etryon-dashboard' );
	$settings_link = '<a href="' . esc_url( $settings_url ) . '">' . esc_html__( 'Settings', 'etryon-virtual-try-on' ) . '</a>';

	$pro_url  = 'https://www.etryon.ai/';
	$pro_link = '<a href="' . esc_url( $pro_url ) . '" target="_blank" rel="noopener noreferrer" style="font-weight:600;color:#8b1c8f;">' . esc_html__( 'Get Etryon Pro', 'etryon-virtual-try-on' ) . '</a>';

	$new_links = array();

	foreach ( $links as $key => $link ) {
		if ( 'deactivate' === $key ) {
			$new_links['settings']  = $settings_link;
			$new_links[ $key ]      = $link;
			$new_links['get_pro']   = $pro_link;
		} else {
			$new_links[ $key ] = $link;
		}
	}

	if ( empty( $new_links ) ) {
		$new_links = array_merge(
			array( 'settings' => $settings_link ),
			$links,
			array( 'get_pro' => $pro_link )
		);
	}

	return $new_links;
}
add_filter( 'plugin_action_links_' . ETRYON_TRYON_PLUGIN_BASENAME, 'etryon_tryon_plugin_action_links' );
