<?php
/**
 * Marketing settings: conversion features after a try-on result.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$style_verdict_languages = array(
	'auto' => __( 'Auto-match storefront', 'etryon-virtual-try-on' ),
	'en'   => __( 'English', 'etryon-virtual-try-on' ),
	'zh'   => __( 'Chinese (Simplified)', 'etryon-virtual-try-on' ),
	'es'   => __( 'Spanish', 'etryon-virtual-try-on' ),
	'fr'   => __( 'French', 'etryon-virtual-try-on' ),
	'de'   => __( 'German', 'etryon-virtual-try-on' ),
	'it'   => __( 'Italian', 'etryon-virtual-try-on' ),
	'pt'   => __( 'Portuguese', 'etryon-virtual-try-on' ),
	'ja'   => __( 'Japanese', 'etryon-virtual-try-on' ),
	'ko'   => __( 'Korean', 'etryon-virtual-try-on' ),
	'nl'   => __( 'Dutch', 'etryon-virtual-try-on' ),
	'ar'   => __( 'Arabic', 'etryon-virtual-try-on' ),
);
?>
<div class="wrap etryon-admin-page">
	<div class="etryon-admin-shell">
		<?php $wizard_done = (int) get_option( 'etryon_wizard_done', 0 ); ?>
		<div class="etryon-admin-hero">
			<div>
				<p class="etryon-admin-hero__eyebrow"><?php esc_html_e( 'Marketing', 'etryon-virtual-try-on' ); ?></p>
				<h1><?php esc_html_e( 'Marketing', 'etryon-virtual-try-on' ); ?></h1>
				<p><?php esc_html_e( 'Turn try-on results into more cart actions and orders.', 'etryon-virtual-try-on' ); ?></p>
			</div>
		</div>
		<nav class="etryon-admin-nav" aria-label="<?php esc_attr_e( 'Sections', 'etryon-virtual-try-on' ); ?>">
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-dashboard' ) ); ?>"><?php esc_html_e( 'Dashboard', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-generation' ) ); ?>"><?php esc_html_e( 'Generation settings', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-text-styles' ) ); ?>"><?php esc_html_e( 'Text & Styles', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-storage' ) ); ?>"><?php esc_html_e( 'Images & Storage', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item is-active" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-marketing' ) ); ?>"><?php esc_html_e( 'Marketing', 'etryon-virtual-try-on' ); ?></a>
			<?php if ( ! $wizard_done ) : ?>
				<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-wizard' ) ); ?>"><?php esc_html_e( 'Setup', 'etryon-virtual-try-on' ); ?></a>
			<?php endif; ?>
		</nav>

		<?php settings_errors( 'etryon_post_tryon_offer' ); ?>
		<?php settings_errors( 'etryon_ai_shopping_guide' ); ?>
		<?php $saved_section = isset( $_GET['etryon_saved'] ) ? sanitize_key( wp_unslash( $_GET['etryon_saved'] ) ) : ''; ?>
		<?php if ( isset( $_GET['settings-updated'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) ) && 'ai-shopping-guide' === $saved_section && empty( get_settings_errors( 'etryon_ai_shopping_guide' ) ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'AI Shopping Guide settings saved.', 'etryon-virtual-try-on' ); ?></p></div>
		<?php elseif ( isset( $_GET['settings-updated'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) ) && 'post-tryon-offer' === $saved_section && empty( get_settings_errors( 'etryon_post_tryon_offer' ) ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Post-try-on offer settings saved.', 'etryon-virtual-try-on' ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="options.php" style="margin-top:20px;">
			<?php settings_fields( 'etryon_post_tryon_offer' ); ?>
			<input type="hidden" name="_wp_http_referer" value="<?php echo esc_url( admin_url( 'admin.php?page=etryon-marketing&etryon_saved=post-tryon-offer' ) ); ?>" />
			<section class="etryon-admin-card">
				<div class="etryon-admin-card__head">
					<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Post-try-on offer', 'etryon-virtual-try-on' ); ?></h2>
					<p class="etryon-admin-card__desc"><?php esc_html_e( 'Show a small discount prompt after a successful try-on when the shopper has not added the item to cart.', 'etryon-virtual-try-on' ); ?></p>
				</div>
				<div class="etryon-admin-card__body">
					<div class="etryon-admin-switch <?php echo 1 === (int) $post_offer_enabled ? 'is-active' : ''; ?>" data-etryon-switch>
						<div class="etryon-admin-switch__meta">
							<div class="etryon-admin-switch__label"><?php esc_html_e( 'Enable offer prompt', 'etryon-virtual-try-on' ); ?></div>
							<div class="etryon-admin-switch__hint"><?php esc_html_e( 'The offer appears only after a successful try-on and is hidden automatically after Add to cart.', 'etryon-virtual-try-on' ); ?></div>
						</div>
						<input class="etryon-admin-hidden-input" type="hidden" name="etryon_post_tryon_offer_enabled" value="<?php echo 1 === (int) $post_offer_enabled ? '1' : '0'; ?>" data-etryon-switch-input />
						<button class="etryon-admin-switch__button" type="button" role="switch" aria-checked="<?php echo 1 === (int) $post_offer_enabled ? 'true' : 'false'; ?>" data-etryon-switch-button></button>
					</div>

					<div class="etryon-admin-form-grid" style="margin-top:18px;">
						<label class="etryon-admin-field">
							<span class="etryon-admin-field__label"><?php esc_html_e( 'Coupon code', 'etryon-virtual-try-on' ); ?></span>
							<input class="etryon-admin-input" type="text" name="etryon_post_tryon_offer_code" value="<?php echo esc_attr( $post_offer_code ); ?>" placeholder="<?php echo esc_attr( 'TRYON10' ); ?>" data-etryon-required-when="etryon_post_tryon_offer_enabled" aria-required="<?php echo 1 === (int) $post_offer_enabled ? 'true' : 'false'; ?>" />
							<span class="etryon-admin-field__hint"><?php esc_html_e( 'Create this coupon in WooCommerce first, then enter the exact code here.', 'etryon-virtual-try-on' ); ?></span>
						</label>
						<label class="etryon-admin-field">
							<span class="etryon-admin-field__label"><?php esc_html_e( 'Discount value', 'etryon-virtual-try-on' ); ?></span>
							<input class="etryon-admin-input" type="text" name="etryon_post_tryon_offer_discount" value="<?php echo esc_attr( $post_offer_discount ); ?>" placeholder="<?php echo esc_attr( '10%' ); ?>" />
							<span class="etryon-admin-field__hint"><?php esc_html_e( 'Shown in the default message, for example 10%, $5, or 15% off.', 'etryon-virtual-try-on' ); ?></span>
						</label>
						<label class="etryon-admin-field">
							<span class="etryon-admin-field__label"><?php esc_html_e( 'Delay after try-on', 'etryon-virtual-try-on' ); ?></span>
							<input class="etryon-admin-input" type="number" min="1" max="30" step="1" name="etryon_post_tryon_offer_delay_seconds" value="<?php echo esc_attr( $post_offer_delay ); ?>" />
							<span class="etryon-admin-field__hint"><?php esc_html_e( 'Show the offer if the shopper has not clicked Add to cart this many seconds after the try-on result appears.', 'etryon-virtual-try-on' ); ?></span>
						</label>
						<label class="etryon-admin-field">
							<span class="etryon-admin-field__label"><?php esc_html_e( 'Offer title', 'etryon-virtual-try-on' ); ?></span>
							<input class="etryon-admin-input" type="text" name="etryon_post_tryon_offer_title" value="<?php echo esc_attr( $post_offer_title ); ?>" />
							<span class="etryon-admin-field__hint"><?php esc_html_e( 'Short headline shown at the top of the offer card.', 'etryon-virtual-try-on' ); ?></span>
						</label>
						<label class="etryon-admin-field">
							<span class="etryon-admin-field__label"><?php esc_html_e( 'Button text', 'etryon-virtual-try-on' ); ?></span>
							<input class="etryon-admin-input" type="text" name="etryon_post_tryon_offer_cta" value="<?php echo esc_attr( $post_offer_cta ); ?>" />
							<span class="etryon-admin-field__hint"><?php esc_html_e( 'The call-to-action shoppers click to apply the discount.', 'etryon-virtual-try-on' ); ?></span>
						</label>
						<label class="etryon-admin-field etryon-admin-field--wide">
							<span class="etryon-admin-field__label"><?php esc_html_e( 'Offer message', 'etryon-virtual-try-on' ); ?></span>
							<input class="etryon-admin-input" type="text" name="etryon_post_tryon_offer_body" value="<?php echo esc_attr( $post_offer_body ); ?>" />
							<span class="etryon-admin-field__hint"><?php esc_html_e( 'Default example: "Order now and use this code to save 10%." You can customize it for your store.', 'etryon-virtual-try-on' ); ?></span>
						</label>
					</div>
				</div>
				<div class="etryon-admin-submit etryon-marketing-submit">
					<?php submit_button( __( 'Save Post-try-on offer', 'etryon-virtual-try-on' ), 'primary', 'submit_post_tryon_offer', false ); ?>
				</div>
			</section>
		</form>

		<form method="post" action="options.php" style="margin-top:20px;">
			<?php settings_fields( 'etryon_ai_shopping_guide' ); ?>
			<input type="hidden" name="_wp_http_referer" value="<?php echo esc_url( admin_url( 'admin.php?page=etryon-marketing&etryon_saved=ai-shopping-guide' ) ); ?>" />
			<section class="etryon-admin-card" style="margin-top:20px;">
				<div class="etryon-admin-card__head"><h2 class="etryon-admin-card__title"><?php esc_html_e( 'AI Shopping Guide', 'etryon-virtual-try-on' ); ?></h2><p class="etryon-admin-card__desc"><?php esc_html_e( 'Show a concise, conversion-focused guide after a successful try-on. When the offer is also enabled, both appear in one Your mirror moment popup.', 'etryon-virtual-try-on' ); ?></p></div>
				<div class="etryon-admin-card__body">
					<div class="etryon-admin-switch <?php echo 1 === (int) $style_verdict_enabled ? 'is-active' : ''; ?>" data-etryon-switch><div class="etryon-admin-switch__meta"><div class="etryon-admin-switch__label"><?php esc_html_e( 'Enable AI Shopping Guide', 'etryon-virtual-try-on' ); ?></div><div class="etryon-admin-switch__hint"><?php esc_html_e( 'Available on every plan. It appears as soon as the AI guide is ready.', 'etryon-virtual-try-on' ); ?></div></div><input class="etryon-admin-hidden-input" type="hidden" name="etryon_style_verdict_enabled" value="<?php echo 1 === (int) $style_verdict_enabled ? '1' : '0'; ?>" data-etryon-switch-input /><button class="etryon-admin-switch__button" type="button" role="switch" aria-checked="<?php echo 1 === (int) $style_verdict_enabled ? 'true' : 'false'; ?>" data-etryon-switch-button></button></div>
					<div class="etryon-admin-form-grid" style="margin-top:18px;">
						<label class="etryon-admin-field">
							<span class="etryon-admin-field__label"><?php esc_html_e( 'Language', 'etryon-virtual-try-on' ); ?></span>
							<div class="etryon-admin-select" data-etryon-select>
								<input class="etryon-admin-hidden-input" type="hidden" id="etryon_style_verdict_language" name="etryon_style_verdict_language" value="<?php echo esc_attr( $style_verdict_language ); ?>" data-etryon-select-input />
								<button class="etryon-admin-select__trigger" type="button" data-etryon-select-trigger aria-expanded="false">
									<span data-etryon-select-label><?php echo esc_html( $style_verdict_languages[ $style_verdict_language ] ?? $style_verdict_languages['auto'] ); ?></span>
									<span class="etryon-admin-select__caret" aria-hidden="true"></span>
								</button>
								<div class="etryon-admin-select__menu" role="listbox">
									<?php foreach ( $style_verdict_languages as $language_value => $language_label ) : ?>
										<button class="etryon-admin-select__option <?php echo $style_verdict_language === $language_value ? 'is-selected' : ''; ?>" type="button" data-etryon-select-option data-value="<?php echo esc_attr( $language_value ); ?>" aria-selected="<?php echo $style_verdict_language === $language_value ? 'true' : 'false'; ?>"><?php echo esc_html( $language_label ); ?></button>
									<?php endforeach; ?>
								</div>
							</div>
						</label>
						<label class="etryon-admin-field"><span class="etryon-admin-field__label"><?php esc_html_e( 'Tone', 'etryon-virtual-try-on' ); ?></span><div class="etryon-admin-select" data-etryon-select><input class="etryon-admin-hidden-input" type="hidden" id="etryon_style_verdict_tone" name="etryon_style_verdict_tone" value="<?php echo esc_attr( $style_verdict_tone ); ?>" data-etryon-select-input /><button class="etryon-admin-select__trigger" type="button" data-etryon-select-trigger aria-expanded="false"><span data-etryon-select-label><?php echo esc_html( ucfirst( $style_verdict_tone ) ); ?></span><span class="etryon-admin-select__caret" aria-hidden="true"></span></button><div class="etryon-admin-select__menu" role="listbox"><?php foreach ( array( 'friendly', 'concise', 'premium', 'playful' ) as $tone_option ) : ?><button class="etryon-admin-select__option <?php echo $style_verdict_tone === $tone_option ? 'is-selected' : ''; ?>" type="button" data-etryon-select-option data-value="<?php echo esc_attr( $tone_option ); ?>" aria-selected="<?php echo $style_verdict_tone === $tone_option ? 'true' : 'false'; ?>"><?php echo esc_html( ucfirst( $tone_option ) ); ?></button><?php endforeach; ?></div></div></label>
					</div>
					<div class="etryon-admin-form-grid" style="margin-top:18px;"><div class="etryon-admin-switch <?php echo $style_verdict_show_chips ? 'is-active' : ''; ?>" data-etryon-switch><div class="etryon-admin-switch__meta"><div class="etryon-admin-switch__label"><?php esc_html_e( 'Show best-for chips', 'etryon-virtual-try-on' ); ?></div></div><input class="etryon-admin-hidden-input" type="hidden" name="etryon_style_verdict_show_chips" value="<?php echo $style_verdict_show_chips ? '1' : '0'; ?>" data-etryon-switch-input /><button class="etryon-admin-switch__button" type="button" role="switch" aria-checked="<?php echo $style_verdict_show_chips ? 'true' : 'false'; ?>" data-etryon-switch-button></button></div><div class="etryon-admin-switch <?php echo $style_verdict_show_tip ? 'is-active' : ''; ?>" data-etryon-switch><div class="etryon-admin-switch__meta"><div class="etryon-admin-switch__label"><?php esc_html_e( 'Show one styling tip', 'etryon-virtual-try-on' ); ?></div></div><input class="etryon-admin-hidden-input" type="hidden" name="etryon_style_verdict_show_tip" value="<?php echo $style_verdict_show_tip ? '1' : '0'; ?>" data-etryon-switch-input /><button class="etryon-admin-switch__button" type="button" role="switch" aria-checked="<?php echo $style_verdict_show_tip ? 'true' : 'false'; ?>" data-etryon-switch-button></button></div></div>
				</div>
				<div class="etryon-admin-submit etryon-marketing-submit">
					<?php submit_button( __( 'Save AI Shopping Guide settings', 'etryon-virtual-try-on' ), 'primary', 'submit_ai_shopping_guide', false ); ?>
				</div>
			</section>
		</form>
	</div>
</div>
