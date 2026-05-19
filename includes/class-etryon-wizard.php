<?php
/**
 * Initial setup wizard after plugin activation. Guides user to register etryon, bind API key, and optionally bind domain.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Etryon_Wizard {

	private static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_init', array( $this, 'maybe_redirect_to_wizard' ) );
		add_action( 'admin_menu', array( $this, 'register_wizard_page' ), 5 );
		add_action( 'admin_init', array( $this, 'handle_save' ) );
	}

	/**
	 * Redirect to wizard on first activation if not done.
	 */
	public function maybe_redirect_to_wizard() {
		if ( get_option( 'etryon_wizard_done', 0 ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only GET flag for wizard routing.
		if ( isset( $_GET['etryon_wizard'] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$activated = get_transient( 'etryon_tryon_activated' );
		if ( $activated ) {
			delete_transient( 'etryon_tryon_activated' );
			wp_safe_redirect( admin_url( 'admin.php?page=etryon-wizard' ) );
			exit;
		}
	}

	/**
	 * Set transient on activation so we can redirect once.
	 */
	public static function set_activated_transient() {
		set_transient( 'etryon_tryon_activated', 1, 60 );
	}

	public function register_wizard_page() {
		add_submenu_page(
			null,
			__( 'etryon Setup', 'etryon-virtual-try-on' ),
			__( 'etryon Setup', 'etryon-virtual-try-on' ),
			'manage_options',
			'etryon-wizard',
			array( $this, 'render_wizard' )
		);
	}

	/**
	 * Handle wizard form save (API key + skip domain).
	 */
	public function handle_save() {
		if ( ! isset( $_POST['etryon_wizard_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['etryon_wizard_nonce'] ) ), 'etryon_wizard_save' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( ! isset( $_POST['etryon_wizard_submit'] ) ) {
			return;
		}
		$api_key = isset( $_POST['etryon_api_key'] ) ? sanitize_text_field( wp_unslash( $_POST['etryon_api_key'] ) ) : '';
		if ( $api_key === '' ) {
			set_transient( 'etryon_wizard_apikey_error_' . get_current_user_id(), __( 'API key is not set.', 'etryon-virtual-try-on' ), 60 );
			wp_safe_redirect( admin_url( 'admin.php?page=etryon-wizard' ) );
			exit;
		}
		$api        = new Etryon_Api();
		$validation = $api->validate_key_value( $api_key );
		if ( empty( $validation['valid'] ) ) {
			$msg = ! empty( $validation['error'] ) ? (string) $validation['error'] : __( 'Invalid API key.', 'etryon-virtual-try-on' );
			set_transient( 'etryon_wizard_apikey_error_' . get_current_user_id(), $msg, 60 );
			wp_safe_redirect( admin_url( 'admin.php?page=etryon-wizard' ) );
			exit;
		}
		update_option( 'etryon_api_key', $api_key );
		update_option( 'etryon_wizard_done', 1 );
		wp_safe_redirect( admin_url( 'admin.php?page=etryon-dashboard' ) );
		exit;
	}

	public function render_wizard() {
		$api_key       = get_option( 'etryon_api_key', '' );
		$error_key     = 'etryon_wizard_apikey_error_' . get_current_user_id();
		$api_key_error = (string) get_transient( $error_key );
		if ( $api_key_error !== '' ) {
			delete_transient( $error_key );
		}
		$site_url = site_url();
		$app_url = ETRYON_APP_URL;
		include ETRYON_TRYON_PLUGIN_DIR . 'admin/views/wizard.php';
	}
}
