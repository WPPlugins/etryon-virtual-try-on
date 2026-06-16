<?php
/**
 * Setup wizard template: register etryon, bind API key, optionally bind domain.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap etryon-wizard etryon-admin-page">
	<div class="etryon-admin-shell">
		<div class="etryon-admin-hero">
			<div>
				<p class="etryon-admin-hero__eyebrow"><?php esc_html_e( 'Setup', 'etryon-virtual-try-on' ); ?></p>
				<h1><?php esc_html_e( 'Etryon Virtual Try-On Setup', 'etryon-virtual-try-on' ); ?></h1>
				<p class="etryon-admin-hero__desc"><?php esc_html_e( 'Connect your store by adding an API key.', 'etryon-virtual-try-on' ); ?></p>
			</div>
		</div>

		<nav class="etryon-admin-nav" aria-label="<?php esc_attr_e( 'Etryon admin pages', 'etryon-virtual-try-on' ); ?>">
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-dashboard' ) ); ?>"><?php esc_html_e( 'Dashboard', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-generation' ) ); ?>"><?php esc_html_e( 'Generation settings', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-text-styles' ) ); ?>"><?php esc_html_e( 'Text & Styles', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-storage' ) ); ?>"><?php esc_html_e( 'Images & Storage', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-marketing' ) ); ?>"><?php esc_html_e( 'Marketing', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item is-active" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-wizard' ) ); ?>"><?php esc_html_e( 'Setup', 'etryon-virtual-try-on' ); ?></a>
		</nav>

		<div class="etryon-admin-grid">
			<section class="etryon-admin-card">
				<div class="etryon-admin-card__head">
					<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Connect your account', 'etryon-virtual-try-on' ); ?></h2>
					<p class="etryon-admin-card__desc"><?php esc_html_e( 'Create an account, then add an API key to activate the plugin.', 'etryon-virtual-try-on' ); ?></p>
				</div>
				<div class="etryon-admin-card__body">
					<div class="etryon-admin-actions">
						<a href="<?php echo esc_url( ETRYON_APP_URL . '/signup' ); ?>" target="_blank" rel="noopener noreferrer" class="etryon-admin-btn etryon-admin-btn--primary"><?php esc_html_e( 'Create account', 'etryon-virtual-try-on' ); ?></a>
						<a href="<?php echo esc_url( ETRYON_APP_URL . '/login' ); ?>" target="_blank" rel="noopener noreferrer" class="etryon-admin-btn"><?php esc_html_e( 'Sign in', 'etryon-virtual-try-on' ); ?></a>
					</div>
					<?php if ( ! empty( $api_key_error ) ) : ?>
						<div class="notice notice-error" style="margin:16px 0 0;">
							<p><?php echo esc_html( $api_key_error ); ?></p>
						</div>
					<?php endif; ?>
					<form method="post" action="" style="margin-top:18px;">
						<?php wp_nonce_field( 'etryon_wizard_save', 'etryon_wizard_nonce' ); ?>
						<input type="hidden" name="etryon_wizard_submit" value="1" />
						<div class="etryon-admin-fields">
							<div class="etryon-admin-field">
								<label class="etryon-admin-field__label" for="etryon_api_key"><?php esc_html_e( 'API Key', 'etryon-virtual-try-on' ); ?></label>
								<input class="etryon-admin-input" type="text" id="etryon_api_key" name="etryon_api_key" value="<?php echo esc_attr( $api_key ); ?>" placeholder="<?php esc_attr_e( 'Paste your API key from Etryon (app.etryon.ai)', 'etryon-virtual-try-on' ); ?>" />
							</div>
						</div>
						<div class="etryon-admin-actions" style="margin-top:20px;">
							<button type="submit" class="etryon-admin-btn etryon-admin-btn--primary"><?php esc_html_e( 'Save', 'etryon-virtual-try-on' ); ?></button>
						</div>
					</form>
				</div>
			</section>
		</div>
	</div>
</div>
