<?php
/**
 * Admin menu and dashboard page. Registers etryon Try-On menu and dashboard view.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Etryon_Admin {

	private static $instance = null;

	private function is_etryon_admin_page() {
		if ( ! is_admin() ) {
			return false;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin screen routing.
		$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
		if ( $page && strpos( $page, 'etryon' ) !== false ) {
			return true;
		}
		if ( function_exists( 'get_current_screen' ) ) {
			$screen = get_current_screen();
			if ( $screen && ! empty( $screen->id ) && strpos( (string) $screen->id, 'etryon' ) !== false ) {
				return true;
			}
		}
		return false;
	}

	private function truncate_text( $text, $max_len ) {
		$text    = (string) $text;
		$max_len = (int) $max_len;
		if ( $max_len < 1 ) {
			return '';
		}
		if ( function_exists( 'mb_strlen' ) && function_exists( 'mb_substr' ) ) {
			if ( mb_strlen( $text ) <= $max_len ) {
				return $text;
			}
			return mb_substr( $text, 0, max( 0, $max_len - 1 ) ) . '…';
		}
		if ( strlen( $text ) <= $max_len ) {
			return $text;
		}
		return substr( $text, 0, max( 0, $max_len - 1 ) ) . '…';
	}

	private function normalize_domain_input( $input ) {
		return Etryon_Api::normalize_domain_host( $input );
	}

	private function backfill_recent_generation_seconds( $table, $week_start ) {
		global $wpdb;

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT task_id FROM %i
				WHERE user_acknowledged = 1
					AND status = 'succeeded'
					AND created_at >= %s
					AND (generation_seconds IS NULL OR generation_seconds = 0)
				ORDER BY created_at DESC
				LIMIT 20",
				$table,
				$week_start
			),
			ARRAY_A
		);

		if ( empty( $rows ) ) {
			return;
		}

		$api = new Etryon_Api();
		foreach ( $rows as $row ) {
			$task_id = isset( $row['task_id'] ) ? (string) $row['task_id'] : '';
			if ( '' === $task_id ) {
				continue;
			}

			$status = $api->get_task_status( $task_id );
			if ( empty( $status['generation_seconds'] ) ) {
				continue;
			}

			$seconds = max( 0, (int) $status['generation_seconds'] );
			if ( $seconds <= 0 ) {
				continue;
			}

			$wpdb->update(
				$table,
				array( 'generation_seconds' => $seconds ),
				array( 'task_id' => $task_id ),
				array( '%d' ),
				array( '%s' )
			);
		}
	}

	private function handle_dashboard_post() {
		if ( ! $this->is_etryon_admin_page() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( empty( $_POST['etryon_admin_action'] ) ) {
			return;
		}
		if ( empty( $_POST['etryon_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['etryon_admin_nonce'] ) ), 'etryon_admin_dashboard' ) ) {
			return;
		}

		$action = sanitize_text_field( wp_unslash( $_POST['etryon_admin_action'] ) );
		if ( $action === 'save_api_key' ) {
			$key = isset( $_POST['etryon_api_key'] ) ? sanitize_text_field( wp_unslash( $_POST['etryon_api_key'] ) ) : '';
			$api = new Etryon_Api();
			$validation = $api->validate_key_value( $key );
			if ( empty( $validation['valid'] ) ) {
				$msg = ! empty( $validation['error'] ) ? (string) $validation['error'] : __( 'Invalid API key.', 'etryon-virtual-try-on' );
				set_transient( 'etryon_admin_apikey_error_' . get_current_user_id(), $msg, 60 );
				wp_safe_redirect( add_query_arg( array( 'etryon_apikey_modal' => '1' ), remove_query_arg( array( 'etryon_admin_saved', 'etryon_apikey_modal' ) ) ) );
				exit;
			}

			update_option( 'etryon_api_key', $key );
			update_option( 'etryon_wizard_done', 1 );

			$bound_domain = trim( (string) get_option( 'etryon_bound_domain', '' ) );
			if ( $bound_domain !== '' ) {
				$bind = $api->bind_domain( $bound_domain );
				if ( empty( $bind['ok'] ) ) {
					$msg = ! empty( $bind['error'] ) ? (string) $bind['error'] : __( 'Failed to sync domain binding.', 'etryon-virtual-try-on' );
					set_transient( 'etryon_admin_domain_error_' . get_current_user_id(), $msg, 60 );
					wp_safe_redirect( add_query_arg( array( 'etryon_domain_modal' => '1' ), remove_query_arg( array( 'etryon_admin_saved', 'etryon_apikey_modal', 'etryon_domain_modal' ) ) ) );
					exit;
				}
			}
		}

		if ( $action === 'save_domain' ) {
			$api = new Etryon_Api();
			if ( empty( $api->get_api_key() ) ) {
				set_transient( 'etryon_admin_domain_error_' . get_current_user_id(), __( 'API key is not set.', 'etryon-virtual-try-on' ), 60 );
				wp_safe_redirect( add_query_arg( array( 'etryon_domain_modal' => '1' ), remove_query_arg( array( 'etryon_admin_saved', 'etryon_apikey_modal', 'etryon_domain_modal' ) ) ) );
				exit;
			}

			$domain_raw = isset( $_POST['etryon_bound_domain'] ) ? sanitize_text_field( wp_unslash( $_POST['etryon_bound_domain'] ) ) : '';
			$domain     = $this->normalize_domain_input( $domain_raw );
			if ( $domain_raw !== '' && ( $domain === '' || ! Etryon_Api::is_valid_domain_host( $domain ) ) ) {
				set_transient( 'etryon_admin_domain_error_' . get_current_user_id(), __( 'Invalid domain.', 'etryon-virtual-try-on' ), 60 );
				wp_safe_redirect( add_query_arg( array( 'etryon_domain_modal' => '1' ), remove_query_arg( array( 'etryon_admin_saved', 'etryon_apikey_modal', 'etryon_domain_modal' ) ) ) );
				exit;
			}
			$bind       = $api->bind_domain( $domain );
			if ( empty( $bind['ok'] ) ) {
				$msg = ! empty( $bind['error'] ) ? (string) $bind['error'] : __( 'Failed to bind domain.', 'etryon-virtual-try-on' );
				set_transient( 'etryon_admin_domain_error_' . get_current_user_id(), $msg, 60 );
				wp_safe_redirect( add_query_arg( array( 'etryon_domain_modal' => '1' ), remove_query_arg( array( 'etryon_admin_saved', 'etryon_apikey_modal', 'etryon_domain_modal' ) ) ) );
				exit;
			}

			update_option( 'etryon_bound_domain', $domain );
		}

		wp_safe_redirect( remove_query_arg( array( 'etryon_admin_saved', 'etryon_apikey_modal', 'etryon_domain_modal' ) ) . '&etryon_admin_saved=1' );
		exit;
	}

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ), 20 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_footer', array( $this, 'render_feedback_dialog' ) );
		add_action( 'wp_ajax_etryon_submit_feedback', array( $this, 'submit_feedback' ) );
		add_filter( 'admin_footer_text', array( $this, 'filter_admin_footer_text' ), 20 );
		add_filter( 'update_footer', array( $this, 'filter_update_footer_text' ), 20 );
	}

	public function submit_feedback() {
		if ( ! current_user_can( 'manage_options' ) || ! check_ajax_referer( 'etryon_feedback', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => 'Unauthorized.' ), 403 );
		}
		$api = new Etryon_Api();
		if ( '' === trim( $api->get_api_key() ) ) {
			wp_send_json_error( array( 'message' => __( 'Please bind your Etryon API key before sending feedback.', 'etryon-virtual-try-on' ) ), 403 );
		}
		$raw = isset( $_POST['payload'] ) ? wp_unslash( $_POST['payload'] ) : '';
		if ( ! is_string( $raw ) || strlen( $raw ) > 4300000 ) {
			wp_send_json_error( array( 'message' => 'Feedback is too large.' ), 400 );
		}
		$payload = json_decode( $raw, true );
		if ( ! is_array( $payload ) ) wp_send_json_error( array( 'message' => 'Invalid feedback.' ), 400 );
		$payload['plugin_version'] = ETRYON_TRYON_VERSION;
		$result = $api->submit_merchant_feedback( $payload );
		if ( 200 !== (int) $result['code'] || empty( $result['body']['ok'] ) ) {
			wp_send_json_error( array( 'message' => isset( $result['body']['error']['message'] ) ? $result['body']['error']['message'] : 'Unable to send feedback. Please try again.' ), 400 );
		}
		wp_send_json_success();
	}

	public function render_feedback_dialog() {
		if ( ! $this->is_etryon_admin_page() || ! current_user_can( 'manage_options' ) ) return;
		$api = new Etryon_Api();
		$feedback_key_bound = '' !== trim( $api->get_api_key() );
		?>
		<div id="etryon-feedback-root" data-nonce="<?php echo esc_attr( wp_create_nonce( 'etryon_feedback' ) ); ?>" data-page="<?php echo esc_attr( isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '' ); ?>" hidden>
			<button type="button" class="etryon-admin-btn etryon-admin-btn--primary" data-feedback-open><?php esc_html_e( 'Send feedback', 'etryon-virtual-try-on' ); ?></button>
			<div class="etryon-feedback-overlay" data-feedback-overlay hidden><section role="dialog" aria-modal="true" aria-labelledby="etryon-feedback-title" class="etryon-feedback-dialog">
				<div class="etryon-feedback-head"><h2 id="etryon-feedback-title"><?php esc_html_e( 'Send feedback', 'etryon-virtual-try-on' ); ?></h2><button type="button" data-feedback-close aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>">×</button></div>
				<p><?php esc_html_e( 'Your feedback helps us make Etryon better. Share a problem or an idea with us.', 'etryon-virtual-try-on' ); ?></p>
				<?php if ( ! $feedback_key_bound ) : ?>
					<p role="status"><?php esc_html_e( 'Please bind your Etryon API key before sending feedback.', 'etryon-virtual-try-on' ); ?></p>
					<a class="etryon-admin-btn etryon-admin-btn--primary" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-dashboard' ) ); ?>"><?php esc_html_e( 'Go to Dashboard', 'etryon-virtual-try-on' ); ?></a>
				<?php else : ?>
				<form data-feedback-form>
				<label><?php esc_html_e( 'Email', 'etryon-virtual-try-on' ); ?><input name="email" type="email" maxlength="254" required /></label><label><?php esc_html_e( 'Message', 'etryon-virtual-try-on' ); ?><textarea name="message" maxlength="5000" rows="5" required></textarea></label>
				<div class="etryon-feedback-upload"><span class="etryon-feedback-upload-title"><?php esc_html_e( 'Add screenshots', 'etryon-virtual-try-on' ); ?> <span><?php esc_html_e( '(optional)', 'etryon-virtual-try-on' ); ?></span></span><label class="etryon-feedback-upload-button"><?php esc_html_e( 'Choose images', 'etryon-virtual-try-on' ); ?><input class="etryon-feedback-file" name="images" type="file" accept="image/jpeg,image/png,image/webp" multiple /></label><span class="etryon-feedback-file-names" data-feedback-file-names aria-live="polite"><?php esc_html_e( 'No images selected', 'etryon-virtual-try-on' ); ?></span><small><?php esc_html_e( 'Up to 3 images, 10 MB each.', 'etryon-virtual-try-on' ); ?></small></div>
				<p data-feedback-notice role="alert"></p><button class="etryon-admin-btn etryon-admin-btn--primary" type="submit"><?php esc_html_e( 'Submit feedback', 'etryon-virtual-try-on' ); ?></button></form>
				<div class="etryon-feedback-success" data-feedback-success role="status" hidden><span class="etryon-feedback-success-icon" aria-hidden="true">✓</span><h3><?php esc_html_e( 'Thank you for your feedback!', 'etryon-virtual-try-on' ); ?></h3><p><?php esc_html_e( 'Your message has been received. We appreciate you helping us improve Etryon.', 'etryon-virtual-try-on' ); ?></p><button type="button" class="etryon-admin-btn etryon-admin-btn--primary" data-feedback-done><?php esc_html_e( 'Done', 'etryon-virtual-try-on' ); ?></button></div>
				<?php endif; ?>
			</section></div>
		</div>
		<?php
	}

	public function filter_admin_footer_text( $text ) {
		if ( ! $this->is_etryon_admin_page() ) {
			return $text;
		}
		$review_url = 'https://wordpress.org/support/plugin/etryon-virtual-try-on/reviews/?filter=5#new-post';
		$review_link = sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
			esc_url( $review_url ),
			esc_html__( 'leave a quick ★★★★★ review on WordPress.org', 'etryon-virtual-try-on' )
		);
		return sprintf(
			/* translators: %s: linked call-to-action to the plugin review page on WordPress.org */
			__( 'If Etryon Try-On helps your store, we’d really appreciate it if you %s.', 'etryon-virtual-try-on' ),
			$review_link
		);
	}

	public function filter_update_footer_text( $text ) {
		if ( ! $this->is_etryon_admin_page() ) {
			return $text;
		}
		return '';
	}

	public function register_menu() {
		$cap = 'manage_options';
		add_menu_page(
			__( 'Etryon Try-On', 'etryon-virtual-try-on' ),
			__( 'Etryon Try-On', 'etryon-virtual-try-on' ),
			$cap,
			'etryon-dashboard',
			array( $this, 'render_dashboard' ),
			'dashicons-camera-alt',
			56
		);
		add_submenu_page( 'etryon-dashboard', __( 'Dashboard', 'etryon-virtual-try-on' ), __( 'Dashboard', 'etryon-virtual-try-on' ), $cap, 'etryon-dashboard', array( $this, 'render_dashboard' ) );
		add_submenu_page( 'etryon-dashboard', __( 'Generation settings', 'etryon-virtual-try-on' ), __( 'Generation settings', 'etryon-virtual-try-on' ), $cap, 'etryon-generation', array( Etryon_Settings::get_instance(), 'render_generation' ) );
		add_submenu_page( 'etryon-dashboard', __( 'Text & Styles', 'etryon-virtual-try-on' ), __( 'Text & Styles', 'etryon-virtual-try-on' ), $cap, 'etryon-text-styles', array( Etryon_Settings::get_instance(), 'render_text_styles' ) );
		add_submenu_page( 'etryon-dashboard', __( 'Images & Storage', 'etryon-virtual-try-on' ), __( 'Images & Storage', 'etryon-virtual-try-on' ), $cap, 'etryon-storage', array( Etryon_Settings::get_instance(), 'render_storage' ) );
		add_submenu_page( 'etryon-dashboard', __( 'Marketing', 'etryon-virtual-try-on' ), __( 'Marketing', 'etryon-virtual-try-on' ), $cap, 'etryon-marketing', array( Etryon_Settings::get_instance(), 'render_marketing' ) );
	}

	public function enqueue_assets( $hook ) {
		if ( strpos( $hook, 'etryon' ) === false ) {
			return;
		}
		$css_path = ETRYON_TRYON_PLUGIN_DIR . 'admin/css/admin.css';
		$js_path  = ETRYON_TRYON_PLUGIN_DIR . 'admin/js/admin.js';
		$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : ETRYON_TRYON_VERSION;
		$js_ver   = file_exists( $js_path ) ? (string) filemtime( $js_path ) : ETRYON_TRYON_VERSION;
		wp_enqueue_style( 'etryon-admin', ETRYON_TRYON_PLUGIN_URL . 'admin/css/admin.css', array(), $css_ver );
		wp_enqueue_script( 'etryon-admin', ETRYON_TRYON_PLUGIN_URL . 'admin/js/admin.js', array( 'jquery' ), $js_ver, true );

		// Text & Styles preview reuses storefront modal styles.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin screen routing only.
		$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
		if ( 'etryon-text-styles' === $page ) {
			$modal_css_path = ETRYON_TRYON_PLUGIN_DIR . 'public/css/modal.css';
			$modal_css_ver  = file_exists( $modal_css_path ) ? (string) filemtime( $modal_css_path ) : ETRYON_TRYON_VERSION;
			wp_enqueue_style( 'etryon-tryon-modal-preview', ETRYON_TRYON_PLUGIN_URL . 'public/css/modal.css', array(), $modal_css_ver );
		}
	}

	public function render_dashboard() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$this->handle_dashboard_post();
		$wizard_done = (int) get_option( 'etryon_wizard_done', 0 );
		$api         = new Etryon_Api();
		$credits     = $api->get_credits();
		$api_key     = $api->get_api_key();
		$api_key_error = '';
		$error_key = 'etryon_admin_apikey_error_' . get_current_user_id();
		$api_key_error = (string) get_transient( $error_key );
		if ( $api_key_error !== '' ) {
			delete_transient( $error_key );
		}
		$domain_error_key = 'etryon_admin_domain_error_' . get_current_user_id();
		$domain_error     = (string) get_transient( $domain_error_key );
		if ( $domain_error !== '' ) {
			delete_transient( $domain_error_key );
		}
		$bound_domain = (string) get_option( 'etryon_bound_domain', '' );
		$app_url     = ETRYON_APP_URL;
		global $wpdb;
		$table   = Etryon_DB::table_generations();
		$recent  = array();
		$recent_total = 0;
		$jobs_total   = 0;
		$jobs_today   = 0;
		$jobs_month   = 0;
		$business_metrics = array(
			'weekly_tryons'                    => 0,
			'success_rate'                     => 0.0,
			'success_rate_trend'               => 0.0,
			'average_generation_seconds'       => 0,
			'post_tryon_add_to_cart'            => 0,
			'estimated_conversion_contribution' => 0.0,
			'add_to_cart_amount'                 => 0.0,
			'add_to_cart_currency'               => '',
			'funnel'                            => array(),
		);
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only list pagination.
		$recent_page  = isset( $_GET['paged'] ) ? absint( wp_unslash( $_GET['paged'] ) ) : 1;
		$per_page     = 20;
		if ( $recent_page < 1 ) {
			$recent_page = 1;
		}
		$recent_total_pages = 1;
		// phpcs:disable WordPress.DB.DirectDatabaseQuery -- Custom etryon_generations table; live admin list and counts.
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) === $table ) {
			$ack_where = 'user_acknowledged = 1';
			$recent_total = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(1) FROM %i WHERE ' . $ack_where, $table ) );
			$jobs_total   = $recent_total;

			$tz = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );
			$now = new DateTimeImmutable( 'now', $tz );
			$today_start = $now->setTime( 0, 0, 0 )->format( 'Y-m-d H:i:s' );
			$month_start = $now->modify( 'first day of this month' )->setTime( 0, 0, 0 )->format( 'Y-m-d H:i:s' );
			$jobs_today = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(1) FROM %i WHERE ' . $ack_where . ' AND created_at >= %s', $table, $today_start ) );
			$jobs_month = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(1) FROM %i WHERE ' . $ack_where . ' AND created_at >= %s', $table, $month_start ) );

			$recent_total_pages = $per_page > 0 ? (int) ceil( $recent_total / $per_page ) : 1;
			if ( $recent_total_pages < 1 ) {
				$recent_total_pages = 1;
			}
			if ( $recent_page > $recent_total_pages ) {
				$recent_page = $recent_total_pages;
			}
			$offset = ( $recent_page - 1 ) * $per_page;
			$recent = $wpdb->get_results(
				$wpdb->prepare(
					'SELECT id, task_id, product_id, variation_id, status, result_image_url, error_message, created_at FROM %i WHERE ' . $ack_where . ' ORDER BY created_at DESC LIMIT %d OFFSET %d',
					$table,
					$per_page,
					$offset
				),
				ARRAY_A
			);
			foreach ( $recent as &$row ) {
				$product_title = (int) $row['product_id'] > 0 ? get_the_title( (int) $row['product_id'] ) : '';
				$product_title = $product_title ? $product_title : __( 'Unknown product', 'etryon-virtual-try-on' );
				$row['product_title_full']  = $product_title;
				$row['product_title_short'] = $this->truncate_text( $product_title, 42 );
			}
			unset( $row );

		}

		$analytics_table = Etryon_DB::table_analytics_events();
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $analytics_table ) ) === $analytics_table ) {
			$analytics_week_start = gmdate( 'Y-m-d H:i:s', time() - 7 * DAY_IN_SECONDS );
			$event_rows = $wpdb->get_results(
				$wpdb->prepare(
					'SELECT event_name, SUM(CASE WHEN occurred_at >= %s THEN 1 ELSE 0 END) AS current_count, SUM(CASE WHEN occurred_at >= %s AND occurred_at < %s THEN 1 ELSE 0 END) AS previous_count FROM %i WHERE occurred_at >= %s GROUP BY event_name',
					$analytics_week_start,
					gmdate( 'Y-m-d H:i:s', time() - 14 * DAY_IN_SECONDS ),
					$analytics_week_start,
					$analytics_table,
					gmdate( 'Y-m-d H:i:s', time() - 14 * DAY_IN_SECONDS )
				),
				ARRAY_A
			);
			$current_counts  = array();
			$previous_counts = array();
			foreach ( $event_rows as $event_row ) {
				$name                     = (string) $event_row['event_name'];
				$current_counts[ $name ]  = (int) $event_row['current_count'];
				$previous_counts[ $name ] = (int) $event_row['previous_count'];
			}
			$add_to_cart      = (int) ( $current_counts['add_to_cart'] ?? 0 );
			$cart_amount_row  = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT COALESCE(SUM(amount), 0) AS amount, MAX(NULLIF(currency, '')) AS currency FROM %i WHERE event_name = 'add_to_cart' AND occurred_at >= %s",
					$analytics_table,
					gmdate( 'Y-m-d H:i:s', time() - 7 * DAY_IN_SECONDS )
				),
				ARRAY_A
			);

			$business_metrics['post_tryon_add_to_cart']            = $add_to_cart;
			$business_metrics['add_to_cart_amount']                 = (float) ( $cart_amount_row['amount'] ?? 0 );
			$business_metrics['add_to_cart_currency']               = (string) ( $cart_amount_row['currency'] ?? '' );
			$business_metrics['funnel']                            = $current_counts;
		}

		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) === $table ) {
			$analytics_week_start     = gmdate( 'Y-m-d H:i:s', time() - 7 * DAY_IN_SECONDS );
			$analytics_previous_start = gmdate( 'Y-m-d H:i:s', time() - 14 * DAY_IN_SECONDS );
			$this->backfill_recent_generation_seconds( $table, $analytics_week_start );
			$task_metrics             = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT
						SUM(CASE WHEN created_at >= %s THEN 1 ELSE 0 END) AS current_total,
						SUM(CASE WHEN created_at >= %s AND status = 'succeeded' THEN 1 ELSE 0 END) AS current_success,
						SUM(CASE WHEN created_at >= %s AND status = 'failed' THEN 1 ELSE 0 END) AS current_failed,
						SUM(CASE WHEN created_at >= %s AND created_at < %s THEN 1 ELSE 0 END) AS previous_total,
						SUM(CASE WHEN created_at >= %s AND created_at < %s AND status = 'succeeded' THEN 1 ELSE 0 END) AS previous_success,
						SUM(CASE WHEN created_at >= %s AND created_at < %s AND status = 'failed' THEN 1 ELSE 0 END) AS previous_failed,
						AVG(CASE
							WHEN created_at >= %s AND status = 'succeeded' AND generation_seconds IS NOT NULL THEN generation_seconds
							WHEN created_at >= %s AND status = 'succeeded' AND completed_at IS NOT NULL AND completed_at >= created_at THEN TIMESTAMPDIFF(SECOND, created_at, completed_at)
							ELSE NULL
						END) AS average_seconds
					FROM %i
					WHERE user_acknowledged = 1
						AND created_at >= %s",
					$analytics_week_start,
					$analytics_week_start,
					$analytics_week_start,
					$analytics_previous_start,
					$analytics_week_start,
					$analytics_previous_start,
					$analytics_week_start,
					$analytics_previous_start,
					$analytics_week_start,
					$analytics_week_start,
					$analytics_week_start,
					$table,
					$analytics_previous_start
				),
				ARRAY_A
			);
			$task_metrics      = is_array( $task_metrics ) ? $task_metrics : array();
			$current_success   = (int) ( $task_metrics['current_success'] ?? 0 );
			$current_failed    = (int) ( $task_metrics['current_failed'] ?? 0 );
			$previous_success  = (int) ( $task_metrics['previous_success'] ?? 0 );
			$previous_failed   = (int) ( $task_metrics['previous_failed'] ?? 0 );
			$current_terminal  = $current_success + $current_failed;
			$previous_terminal = $previous_success + $previous_failed;
			$current_rate      = $current_terminal > 0 ? round( $current_success * 100 / $current_terminal, 1 ) : 0.0;
			$previous_rate     = $previous_terminal > 0 ? round( $previous_success * 100 / $previous_terminal, 1 ) : 0.0;

			$business_metrics['weekly_tryons']                     = (int) ( $task_metrics['current_total'] ?? 0 );
			$business_metrics['success_rate']                      = $current_rate;
			$business_metrics['success_rate_trend']                = round( $current_rate - $previous_rate, 1 );
			$business_metrics['average_generation_seconds']        = null !== ( $task_metrics['average_seconds'] ?? null ) ? max( 0, (int) round( (float) $task_metrics['average_seconds'] ) ) : 0;
			$business_metrics['estimated_conversion_contribution'] = $current_success > 0 ? min( 100, round( (int) $business_metrics['post_tryon_add_to_cart'] * 100 / $current_success, 1 ) ) : 0.0;
		}
		// phpcs:enable WordPress.DB.DirectDatabaseQuery
		$is_https = ( wp_parse_url( site_url(), PHP_URL_SCHEME ) === 'https' );
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only admin query args for notices and UI.
		$etryon_admin_saved_get     = isset( $_GET['etryon_admin_saved'] );
		$etryon_apikey_modal_open = isset( $_GET['etryon_apikey_modal'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['etryon_apikey_modal'] ) );
		$etryon_domain_modal_open   = isset( $_GET['etryon_domain_modal'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['etryon_domain_modal'] ) );
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		include ETRYON_TRYON_PLUGIN_DIR . 'admin/views/dashboard.php';
	}
}
