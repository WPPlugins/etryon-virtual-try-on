<?php
/**
 * Dashboard view: account info, credits, API key binding, recent generations.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Admin view template variables.
?>
<div class="wrap etryon-admin-page etryon-dashboard">
	<div class="etryon-admin-shell">
		<div class="etryon-admin-hero">
			<div>
				<p class="etryon-admin-hero__eyebrow"><?php esc_html_e( 'Overview', 'etryon-virtual-try-on' ); ?></p>
				<h1><?php esc_html_e( 'Etryon Try-On Dashboard', 'etryon-virtual-try-on' ); ?></h1>
				<p class="etryon-admin-hero__desc"><?php esc_html_e( 'View connection status, try-ons, and recent generation activity.', 'etryon-virtual-try-on' ); ?></p>
			</div>
			<div class="etryon-admin-badges">
				<span class="etryon-admin-badge"><?php esc_html_e( 'Connection', 'etryon-virtual-try-on' ); ?> <strong><?php echo ! empty( $api_key ) ? esc_html__( 'Ready', 'etryon-virtual-try-on' ) : esc_html__( 'Not set', 'etryon-virtual-try-on' ); ?></strong></span>
				<span class="etryon-admin-badge"><?php esc_html_e( 'Site security', 'etryon-virtual-try-on' ); ?> <strong><?php echo $is_https ? esc_html__( 'HTTPS', 'etryon-virtual-try-on' ) : esc_html__( 'HTTP only', 'etryon-virtual-try-on' ); ?></strong></span>
			</div>
		</div>

		<nav class="etryon-admin-nav" aria-label="<?php esc_attr_e( 'Etryon admin pages', 'etryon-virtual-try-on' ); ?>">
			<a class="etryon-admin-nav__item is-active" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-dashboard' ) ); ?>"><?php esc_html_e( 'Dashboard', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-generation' ) ); ?>"><?php esc_html_e( 'Generation settings', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-text-styles' ) ); ?>"><?php esc_html_e( 'Text & Styles', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-storage' ) ); ?>"><?php esc_html_e( 'Images & Storage', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-marketing' ) ); ?>"><?php esc_html_e( 'Marketing', 'etryon-virtual-try-on' ); ?></a>
			<?php if ( ! $wizard_done ) : ?>
				<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-wizard' ) ); ?>"><?php esc_html_e( 'Setup', 'etryon-virtual-try-on' ); ?></a>
			<?php endif; ?>
		</nav>
		<?php if ( ! empty( $etryon_admin_saved_get ) ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Settings saved successfully.', 'etryon-virtual-try-on' ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( ! $is_https ) : ?>
			<div class="etryon-admin-alert etryon-admin-alert--warning">
				<div>
					<p class="etryon-admin-alert__title"><?php esc_html_e( 'HTTPS is recommended', 'etryon-virtual-try-on' ); ?></p>
					<p class="etryon-admin-alert__text"><?php esc_html_e( 'HTTPS is required for production use to protect API keys and uploaded images.', 'etryon-virtual-try-on' ); ?></p>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( ! $wizard_done ) : ?>
			<div class="etryon-admin-alert etryon-admin-alert--info">
				<div>
					<p class="etryon-admin-alert__title"><?php esc_html_e( 'Setup is not complete', 'etryon-virtual-try-on' ); ?></p>
					<p class="etryon-admin-alert__text"><?php esc_html_e( 'Complete setup to connect your account and enable generation.', 'etryon-virtual-try-on' ); ?></p>
				</div>
				<div class="etryon-admin-alert__actions">
					<a class="etryon-admin-btn etryon-admin-btn--primary" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-wizard' ) ); ?>"><?php esc_html_e( 'Open setup wizard', 'etryon-virtual-try-on' ); ?></a>
				</div>
				<div class="etryon-admin-help-card">
					<p class="etryon-admin-help-card__text"><?php esc_html_e( 'New to Etryon? Watch the quick WordPress setup tutorial.', 'etryon-virtual-try-on' ); ?></p>
					<a class="etryon-admin-help-card__link" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=PqnePOTQ5ts' ); ?>" target="_blank" rel="noopener noreferrer">
						<svg class="etryon-admin-help-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
							<path d="M21.6 7.2a3 3 0 0 0-2.1-2.1C17.6 4.6 12 4.6 12 4.6s-5.6 0-7.5.5a3 3 0 0 0-2.1 2.1A31 31 0 0 0 2 12a31 31 0 0 0 .4 4.8 3 3 0 0 0 2.1 2.1c1.9.5 7.5.5 7.5.5s5.6 0 7.5-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 22 12a31 31 0 0 0-.4-4.8Z" />
							<path class="etryon-admin-help-card__icon-play" d="m10 15.5 5.2-3.5L10 8.5v7Z" />
						</svg>
						<?php esc_html_e( 'Watch video', 'etryon-virtual-try-on' ); ?>
					</a>
				</div>
			</div>
		<?php endif; ?>

		<div class="etryon-admin-grid etryon-admin-grid--2">
			<section class="etryon-admin-card etryon-admin-card--soft">
				<div class="etryon-admin-card__head">
					<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Account connection', 'etryon-virtual-try-on' ); ?></h2>
					<p class="etryon-admin-card__desc"><?php esc_html_e( 'Manage your account connection and authorization.', 'etryon-virtual-try-on' ); ?></p>
				</div>
				<div class="etryon-admin-card__body">
					<div class="etryon-admin-kv">
						<div class="etryon-admin-kv__item">
							<span class="etryon-admin-kv__label"><?php esc_html_e( 'Status', 'etryon-virtual-try-on' ); ?></span>
							<span class="etryon-admin-kv__value"><?php echo ! empty( $api_key ) ? esc_html__( 'API key configured', 'etryon-virtual-try-on' ) : esc_html__( 'API key missing', 'etryon-virtual-try-on' ); ?></span>
						</div>
						<div class="etryon-admin-kv__item">
							<span class="etryon-admin-kv__label"><?php esc_html_e( 'Domain binding', 'etryon-virtual-try-on' ); ?></span>
							<span class="etryon-admin-kv__value">
								<?php echo $bound_domain ? esc_html( $bound_domain ) : esc_html__( 'Not bound', 'etryon-virtual-try-on' ); ?>
							</span>
						</div>
					</div>
					<div class="etryon-admin-actions">
						<button type="button" class="etryon-admin-btn <?php echo empty( $api_key ) ? 'etryon-admin-btn--primary' : ''; ?>" data-etryon-apikey-open><?php echo empty( $api_key ) ? esc_html__( 'Bind API key', 'etryon-virtual-try-on' ) : esc_html__( 'Change API key', 'etryon-virtual-try-on' ); ?></button>
						<button type="button" class="etryon-admin-btn" data-etryon-domain-open><?php echo $bound_domain ? esc_html__( 'Update domain', 'etryon-virtual-try-on' ) : esc_html__( 'Bind domain', 'etryon-virtual-try-on' ); ?></button>
					</div>
					<div class="etryon-admin-help-card">
						<p class="etryon-admin-help-card__text"><?php esc_html_e( 'New to Etryon? Watch the quick WordPress setup tutorial.', 'etryon-virtual-try-on' ); ?></p>
						<a class="etryon-admin-help-card__link" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=PqnePOTQ5ts' ); ?>" target="_blank" rel="noopener noreferrer">
							<svg class="etryon-admin-help-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
								<path d="M21.6 7.2a3 3 0 0 0-2.1-2.1C17.6 4.6 12 4.6 12 4.6s-5.6 0-7.5.5a3 3 0 0 0-2.1 2.1A31 31 0 0 0 2 12a31 31 0 0 0 .4 4.8 3 3 0 0 0 2.1 2.1c1.9.5 7.5.5 7.5.5s5.6 0 7.5-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 22 12a31 31 0 0 0-.4-4.8Z" />
								<path class="etryon-admin-help-card__icon-play" d="m10 15.5 5.2-3.5L10 8.5v7Z" />
							</svg>
							<?php esc_html_e( 'Watch video', 'etryon-virtual-try-on' ); ?>
						</a>
					</div>
				</div>
			</section>

			<section class="etryon-admin-card etryon-admin-card--soft">
				<div class="etryon-admin-card__head">
					<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Membership & try-ons', 'etryon-virtual-try-on' ); ?></h2>
					<p class="etryon-admin-card__desc"><?php esc_html_e( 'View available try-ons and manage your plan.', 'etryon-virtual-try-on' ); ?></p>
				</div>
				<div class="etryon-admin-card__body">
					<?php if ( ! empty( $credits['error'] ) ) : ?>
						<p class="etryon-admin-empty"><?php echo esc_html( $credits['error'] ); ?></p>
					<?php else : ?>
						<?php
						$plan_label = ! empty( $credits['plan'] ) ? (string) $credits['plan'] : '—';
						$membership_display = $plan_label === '—' ? '—' : ( $plan_label . ' ' . __( 'Member', 'etryon-virtual-try-on' ) );
						$period_end_raw = ! empty( $credits['period_end'] ) ? (string) $credits['period_end'] : '';
						$period_end_label = '—';
						if ( $period_end_raw ) {
							$ts = strtotime( $period_end_raw );
							if ( $ts ) {
								$period_end_label = wp_date( 'Y-m-d', $ts );
							}
						}
						?>
						<div class="etryon-admin-stats etryon-admin-stats--membership">
							<div class="etryon-admin-stat">
								<p class="etryon-admin-stat__label"><?php esc_html_e( 'Monthly try-ons', 'etryon-virtual-try-on' ); ?></p>
								<p class="etryon-admin-stat__value"><?php echo esc_html( (string) ( $credits['subscription_remaining'] ?? 0 ) ); ?></p>
								<p class="etryon-admin-stat__sub"><?php echo esc_html__( 'Billing period ends', 'etryon-virtual-try-on' ); ?>: <?php echo esc_html( $period_end_label ); ?></p>
							</div>
							<div class="etryon-admin-stat">
								<p class="etryon-admin-stat__label"><?php esc_html_e( 'Extra try-ons', 'etryon-virtual-try-on' ); ?></p>
								<p class="etryon-admin-stat__value"><?php echo esc_html( (string) ( $credits['extra_remaining'] ?? 0 ) ); ?></p>
								<p class="etryon-admin-stat__sub"><?php esc_html_e( 'Never expires', 'etryon-virtual-try-on' ); ?></p>
							</div>
						</div>
					<?php endif; ?>
					<div class="etryon-admin-actions etryon-admin-actions--membership-row">
						<?php if ( empty( $credits['error'] ) ) : ?>
							<div class="etryon-admin-btn etryon-admin-btn--membership-surface" role="status" aria-label="<?php esc_attr_e( 'Current membership plan', 'etryon-virtual-try-on' ); ?>">
								<span class="etryon-admin-btn-membership__label"><?php echo esc_html__( 'Membership', 'etryon-virtual-try-on' ); ?></span>
								<span class="etryon-admin-btn-membership__value"><?php echo esc_html( $membership_display ); ?></span>
							</div>
						<?php endif; ?>
						<a href="<?php echo esc_url( ETRYON_APP_SUBSCRIPTION_URL ); ?>" target="_blank" rel="noopener" class="etryon-admin-btn etryon-admin-btn--primary"><?php esc_html_e( 'Upgrade plan', 'etryon-virtual-try-on' ); ?></a>
						<a href="<?php echo esc_url( ETRYON_APP_SUBSCRIPTION_URL ); ?>" target="_blank" rel="noopener" class="etryon-admin-btn etryon-admin-btn--primary"><?php esc_html_e( 'Buy try-ons', 'etryon-virtual-try-on' ); ?></a>
					</div>
				</div>
			</section>

		</div>

		<section class="etryon-admin-card etryon-business-dashboard" style="margin-top:20px;">
			<div class="etryon-admin-card__head">
				<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Business performance', 'etryon-virtual-try-on' ); ?></h2>
				<p class="etryon-admin-card__desc"><?php esc_html_e( 'Storefront try-on performance for the last 7 days.', 'etryon-virtual-try-on' ); ?></p>
			</div>
			<div class="etryon-admin-card__body">
				<div class="etryon-admin-stats etryon-admin-stats--business">
					<div class="etryon-admin-stat"><p class="etryon-admin-stat__label"><?php esc_html_e( 'Try-ons this week', 'etryon-virtual-try-on' ); ?></p><p class="etryon-admin-stat__value"><?php echo esc_html( (string) $business_metrics['weekly_tryons'] ); ?></p></div>
					<div class="etryon-admin-stat"><p class="etryon-admin-stat__label"><?php esc_html_e( 'Success rate', 'etryon-virtual-try-on' ); ?></p><p class="etryon-admin-stat__value"><?php echo esc_html( number_format_i18n( (float) $business_metrics['success_rate'], 1 ) ); ?>%</p><p class="etryon-admin-stat__sub"><?php printf( esc_html__( '%s pts vs previous 7 days', 'etryon-virtual-try-on' ), esc_html( number_format_i18n( (float) $business_metrics['success_rate_trend'], 1 ) ) ); ?></p></div>
					<div class="etryon-admin-stat"><p class="etryon-admin-stat__label"><?php esc_html_e( 'Average generation time', 'etryon-virtual-try-on' ); ?></p><p class="etryon-admin-stat__value"><?php echo esc_html( (string) $business_metrics['average_generation_seconds'] ); ?>s</p></div>
					<div class="etryon-admin-stat"><p class="etryon-admin-stat__label"><?php esc_html_e( 'Post-try-on add to cart', 'etryon-virtual-try-on' ); ?></p><p class="etryon-admin-stat__value"><?php echo esc_html( (string) $business_metrics['post_tryon_add_to_cart'] ); ?></p></div>
					<div class="etryon-admin-stat"><p class="etryon-admin-stat__label"><?php esc_html_e( 'Estimated conversion contribution', 'etryon-virtual-try-on' ); ?></p><p class="etryon-admin-stat__value"><?php echo esc_html( number_format_i18n( (float) $business_metrics['estimated_conversion_contribution'], 1 ) ); ?>%</p><p class="etryon-admin-stat__sub"><?php esc_html_e( 'Add-to-cart events divided by successful try-ons.', 'etryon-virtual-try-on' ); ?></p></div>
					<?php
					$cart_currency = $business_metrics['add_to_cart_currency'] ? (string) $business_metrics['add_to_cart_currency'] : get_woocommerce_currency();
					$cart_value    = wp_strip_all_tags( wc_price( (float) $business_metrics['add_to_cart_amount'], array( 'currency' => $cart_currency ) ) );
					?>
					<div class="etryon-admin-stat"><p class="etryon-admin-stat__label"><?php esc_html_e( 'Post-try-on cart value', 'etryon-virtual-try-on' ); ?></p><p class="etryon-admin-stat__value"><?php echo esc_html( $cart_value ); ?></p><p class="etryon-admin-stat__sub"><?php esc_html_e( 'Total value added to cart after try-on in the last 7 days.', 'etryon-virtual-try-on' ); ?></p></div>
				</div>
				<?php
				$funnel_labels = array(
					'button_impression'    => __( 'Button impressions', 'etryon-virtual-try-on' ),
					'button_click'         => __( 'Button clicks', 'etryon-virtual-try-on' ),
					'modal_open'           => __( 'Modal opens', 'etryon-virtual-try-on' ),
					'upload_success'       => __( 'Uploads completed', 'etryon-virtual-try-on' ),
					'generation_started'   => __( 'Generation starts', 'etryon-virtual-try-on' ),
					'generation_succeeded' => __( 'Generation successes', 'etryon-virtual-try-on' ),
					'generation_failed'    => __( 'Generation failures', 'etryon-virtual-try-on' ),
					'add_to_cart'          => __( 'Added to cart', 'etryon-virtual-try-on' ),
					'view_cart'            => __( 'Cart views', 'etryon-virtual-try-on' ),
				);
				?>
				<div class="etryon-funnel" aria-label="<?php esc_attr_e( 'Try-on conversion funnel', 'etryon-virtual-try-on' ); ?>">
					<?php foreach ( $funnel_labels as $event_name => $event_label ) : ?>
						<div class="etryon-funnel__step"><span><?php echo esc_html( $event_label ); ?></span><strong><?php echo esc_html( (string) ( $business_metrics['funnel'][ $event_name ] ?? 0 ) ); ?></strong></div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="etryon-admin-card" style="margin-top:20px;">
			<div class="etryon-admin-card__head">
				<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Recent try-ons', 'etryon-virtual-try-on' ); ?></h2>
				<p class="etryon-admin-card__desc"><?php esc_html_e( 'Customer-facing status first; identifiers and raw errors are under Technical details.', 'etryon-virtual-try-on' ); ?></p>
			</div>
			<div class="etryon-admin-card__body">
				<?php if ( empty( $recent ) ) : ?>
					<p class="etryon-admin-empty"><?php esc_html_e( 'No generations yet.', 'etryon-virtual-try-on' ); ?></p>
				<?php else : ?>
					<div class="etryon-admin-list">
						<?php foreach ( $recent as $row ) : ?>
							<?php $status_class = 'etryon-admin-status--' . sanitize_html_class( $row['status'] ); ?>
							<div class="etryon-admin-list__row">
								<div>
									<div class="etryon-admin-list__label" title="<?php echo esc_attr( (string) ( $row['product_title_full'] ?? '' ) ); ?>"><?php echo esc_html( (string) ( $row['product_title_short'] ?? '' ) ); ?></div>
								</div>
								<div class="etryon-admin-list__meta"><?php echo esc_html( $row['created_at'] ); ?></div>
								<div><span class="etryon-admin-status <?php echo esc_attr( $status_class ); ?>"><?php echo esc_html( $row['status'] ); ?></span></div>
								<div>
									<?php if ( ! empty( $row['result_image_url'] ) ) : ?>
										<button type="button" class="etryon-admin-btn" data-etryon-image-open data-image-url="<?php echo esc_url( $row['result_image_url'] ); ?>"><?php esc_html_e( 'View result', 'etryon-virtual-try-on' ); ?></button>
									<?php elseif ( empty( $row['error_message'] ) ) : ?>
										<span class="etryon-admin-list__meta"><?php esc_html_e( 'No image available', 'etryon-virtual-try-on' ); ?></span>
									<?php endif; ?>
									<details class="etryon-admin-details">
										<summary><?php esc_html_e( 'Technical details', 'etryon-virtual-try-on' ); ?></summary>
										<p class="etryon-admin-list__meta"><?php esc_html_e( 'Task ID', 'etryon-virtual-try-on' ); ?>: <code><?php echo esc_html( $row['task_id'] ); ?></code></p>
										<?php if ( ! empty( $row['error_message'] ) ) : ?><pre class="etryon-admin-error-pre"><?php echo esc_html( $row['error_message'] ); ?></pre><?php endif; ?>
									</details>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					<?php if ( ! empty( $recent_total_pages ) && (int) $recent_total_pages > 1 ) : ?>
						<div class="etryon-admin-actions" style="justify-content:space-between; margin-top:14px;">
							<div class="etryon-admin-list__meta">
								<?php
								printf(
									/* translators: 1: current page number, 2: total pages. */
									esc_html__( 'Page %1$d of %2$d', 'etryon-virtual-try-on' ),
									(int) ( $recent_page ?? 1 ),
									(int) $recent_total_pages
								);
								?>
							</div>
							<div class="etryon-admin-actions" style="gap:10px;">
								<?php
								$base_url = remove_query_arg( array( 'paged' ) );
								$prev_page = (int) ( $recent_page ?? 1 ) - 1;
								$next_page = (int) ( $recent_page ?? 1 ) + 1;
								?>
								<a class="etryon-admin-btn <?php echo $prev_page < 1 ? 'is-disabled' : ''; ?>" <?php echo $prev_page < 1 ? 'aria-disabled="true"' : ''; ?> href="<?php echo esc_url( $prev_page < 1 ? $base_url : add_query_arg( 'paged', (string) $prev_page, $base_url ) ); ?>"><?php esc_html_e( 'Previous', 'etryon-virtual-try-on' ); ?></a>
								<a class="etryon-admin-btn <?php echo $next_page > (int) $recent_total_pages ? 'is-disabled' : ''; ?>" <?php echo $next_page > (int) $recent_total_pages ? 'aria-disabled="true"' : ''; ?> href="<?php echo esc_url( $next_page > (int) $recent_total_pages ? $base_url : add_query_arg( 'paged', (string) $next_page, $base_url ) ); ?>"><?php esc_html_e( 'Next', 'etryon-virtual-try-on' ); ?></a>
							</div>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</section>

		<div class="etryon-admin-modal" data-etryon-error-modal hidden>
			<div class="etryon-admin-modal__backdrop" data-etryon-error-close></div>
			<div class="etryon-admin-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="etryon-admin-error-title">
				<div class="etryon-admin-modal__head">
					<h2 id="etryon-admin-error-title" class="etryon-admin-modal__title"><?php esc_html_e( 'Error details', 'etryon-virtual-try-on' ); ?></h2>
					<button type="button" class="etryon-admin-modal__close" data-etryon-error-close aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>">×</button>
				</div>
				<div class="etryon-admin-modal__body">
					<pre class="etryon-admin-modal__content" data-etryon-error-content></pre>
				</div>
			</div>
		</div>

		<div class="etryon-admin-modal" data-etryon-image-modal hidden>
			<div class="etryon-admin-modal__backdrop" data-etryon-image-close></div>
			<div class="etryon-admin-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="etryon-admin-image-title">
				<div class="etryon-admin-modal__head">
					<h2 id="etryon-admin-image-title" class="etryon-admin-modal__title"><?php esc_html_e( 'Result image', 'etryon-virtual-try-on' ); ?></h2>
					<button type="button" class="etryon-admin-modal__close" data-etryon-image-close aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>">×</button>
				</div>
				<div class="etryon-admin-modal__body">
					<img class="etryon-admin-modal__image" alt="" loading="lazy" decoding="async" data-etryon-image-el />
				</div>
			</div>
		</div>

		<div class="etryon-admin-modal" data-etryon-apikey-modal <?php echo ! empty( $etryon_apikey_modal_open ) ? '' : 'hidden'; ?>>
			<div class="etryon-admin-modal__backdrop" data-etryon-apikey-close></div>
			<div class="etryon-admin-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="etryon-admin-apikey-title">
				<div class="etryon-admin-modal__head">
					<h2 id="etryon-admin-apikey-title" class="etryon-admin-modal__title"><?php esc_html_e( 'API key', 'etryon-virtual-try-on' ); ?></h2>
					<button type="button" class="etryon-admin-modal__close" data-etryon-apikey-close aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>">×</button>
				</div>
				<div class="etryon-admin-modal__body">
					<?php if ( ! empty( $api_key_error ) ) : ?>
						<div class="etryon-admin-alert etryon-admin-alert--warning" style="margin-bottom:14px;">
							<div>
								<p class="etryon-admin-alert__title"><?php esc_html_e( 'API key validation failed', 'etryon-virtual-try-on' ); ?></p>
								<p class="etryon-admin-alert__text"><?php echo esc_html( $api_key_error ); ?></p>
							</div>
						</div>
					<?php endif; ?>
					<form method="post" action="">
						<?php wp_nonce_field( 'etryon_admin_dashboard', 'etryon_admin_nonce' ); ?>
						<input type="hidden" name="etryon_admin_action" value="save_api_key" />
						<div class="etryon-admin-fields">
							<div class="etryon-admin-field">
								<label class="etryon-admin-field__label" for="etryon_admin_api_key"><?php esc_html_e( 'API key', 'etryon-virtual-try-on' ); ?></label>
								<input class="etryon-admin-input" type="text" id="etryon_admin_api_key" name="etryon_api_key" value="<?php echo esc_attr( (string) $api_key ); ?>" placeholder="<?php esc_attr_e( 'Paste your API key from Etryon (app.etryon.ai)', 'etryon-virtual-try-on' ); ?>" />
							</div>
						</div>
						<div class="etryon-admin-actions" style="margin-top:14px;">
							<button type="submit" class="etryon-admin-btn etryon-admin-btn--primary"><?php esc_html_e( 'Save', 'etryon-virtual-try-on' ); ?></button>
							<button type="button" class="etryon-admin-btn" data-etryon-apikey-close><?php esc_html_e( 'Cancel', 'etryon-virtual-try-on' ); ?></button>
						</div>
					</form>
				</div>
			</div>
		</div>

		<div class="etryon-admin-modal" data-etryon-domain-modal <?php echo ! empty( $etryon_domain_modal_open ) ? '' : 'hidden'; ?>>
			<div class="etryon-admin-modal__backdrop" data-etryon-domain-close></div>
			<div class="etryon-admin-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="etryon-admin-domain-title">
				<div class="etryon-admin-modal__head">
					<h2 id="etryon-admin-domain-title" class="etryon-admin-modal__title"><?php esc_html_e( 'Domain binding', 'etryon-virtual-try-on' ); ?></h2>
					<button type="button" class="etryon-admin-modal__close" data-etryon-domain-close aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>">×</button>
				</div>
				<div class="etryon-admin-modal__body">
					<?php if ( ! empty( $domain_error ) ) : ?>
						<div class="etryon-admin-alert etryon-admin-alert--warning" style="margin-bottom:14px;">
							<div>
								<p class="etryon-admin-alert__title"><?php esc_html_e( 'Domain binding failed', 'etryon-virtual-try-on' ); ?></p>
								<p class="etryon-admin-alert__text"><?php echo esc_html( $domain_error ); ?></p>
							</div>
						</div>
					<?php endif; ?>
					<form method="post" action="">
						<?php wp_nonce_field( 'etryon_admin_dashboard', 'etryon_admin_nonce' ); ?>
						<input type="hidden" name="etryon_admin_action" value="save_domain" />
						<div class="etryon-admin-fields">
							<div class="etryon-admin-field">
								<label class="etryon-admin-field__label" for="etryon_admin_domain"><?php esc_html_e( 'Domain', 'etryon-virtual-try-on' ); ?></label>
								<?php $default_domain = (string) wp_parse_url( site_url(), PHP_URL_HOST ); ?>
								<input class="etryon-admin-input" type="text" id="etryon_admin_domain" name="etryon_bound_domain" value="<?php echo esc_attr( (string) ( $bound_domain ? $bound_domain : $default_domain ) ); ?>" placeholder="<?php esc_attr_e( 'example.com', 'etryon-virtual-try-on' ); ?>" />
								<p class="etryon-admin-field__hint"><?php esc_html_e( 'Leave blank to clear domain binding.', 'etryon-virtual-try-on' ); ?></p>
								<p class="etryon-admin-field__hint"><?php esc_html_e( 'This registers your domain on Etryon and restricts API usage to requests from this site.', 'etryon-virtual-try-on' ); ?></p>
							</div>
						</div>
						<div class="etryon-admin-actions" style="margin-top:14px;">
							<button type="submit" class="etryon-admin-btn etryon-admin-btn--primary"><?php esc_html_e( 'Save', 'etryon-virtual-try-on' ); ?></button>
							<button type="button" class="etryon-admin-btn" data-etryon-domain-close><?php esc_html_e( 'Cancel', 'etryon-virtual-try-on' ); ?></button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals ?>
