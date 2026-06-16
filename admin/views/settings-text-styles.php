<?php
/**
 * Text and style settings for front-end modal and buttons.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Admin view template variables.
?>
<?php if ( ! empty( $etryon_show_settings_saved_notice ) ) : ?>
	<div class="notice notice-success is-dismissible etryon-admin-auto-hide" data-etryon-auto-hide="1">
		<p><?php esc_html_e( 'Settings saved successfully.', 'etryon-virtual-try-on' ); ?></p>
	</div>
<?php endif; ?>
<?php if ( ! empty( $etryon_theme_synced_notice ) ) : ?>
	<div class="notice notice-success is-dismissible etryon-admin-auto-hide" data-etryon-auto-hide="1">
		<p><?php esc_html_e( 'Storefront theme styles were saved. Preview now matches your product page.', 'etryon-virtual-try-on' ); ?></p>
	</div>
<?php endif; ?>
<div class="wrap etryon-admin-page">
	<div class="etryon-admin-shell">
		<?php $wizard_done = (int) get_option( 'etryon_wizard_done', 0 ); ?>
		<div class="etryon-admin-hero">
			<div>
				<p class="etryon-admin-hero__eyebrow"><?php esc_html_e( 'Content & Branding', 'etryon-virtual-try-on' ); ?></p>
				<h1><?php esc_html_e( 'Text & Styles', 'etryon-virtual-try-on' ); ?></h1>
				<p class="etryon-admin-hero__desc"><?php esc_html_e( 'Edit storefront labels and a small set of style tokens.', 'etryon-virtual-try-on' ); ?></p>
			</div>
		</div>

		<nav class="etryon-admin-nav" aria-label="<?php esc_attr_e( 'Etryon admin pages', 'etryon-virtual-try-on' ); ?>">
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-dashboard' ) ); ?>"><?php esc_html_e( 'Dashboard', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-generation' ) ); ?>"><?php esc_html_e( 'Generation settings', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item is-active" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-text-styles' ) ); ?>"><?php esc_html_e( 'Text & Styles', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-storage' ) ); ?>"><?php esc_html_e( 'Images & Storage', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-marketing' ) ); ?>"><?php esc_html_e( 'Marketing', 'etryon-virtual-try-on' ); ?></a>
			<?php if ( ! $wizard_done ) : ?>
				<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-wizard' ) ); ?>"><?php esc_html_e( 'Setup', 'etryon-virtual-try-on' ); ?></a>
			<?php endif; ?>
		</nav>
		<div class="etryon-ts-layout" data-etryon-text-styles data-etryon-ts-sync-done="<?php echo esc_attr( (string) (int) $etryon_theme_sync_done ); ?>">
			<?php if ( ! $etryon_theme_sync_done && '' === $etryon_theme_capture_url ) : ?>
				<div class="notice notice-warning">
					<p><?php esc_html_e( 'Publish at least one product to capture theme colors and fonts from the product page.', 'etryon-virtual-try-on' ); ?></p>
				</div>
			<?php endif; ?>
			<section class="etryon-admin-card etryon-ts-settings-card">
				<form method="post" action="" class="etryon-ts-form" data-etryon-ts-form>
					<?php wp_nonce_field( 'etryon_text_styles', 'etryon_text_styles_nonce' ); ?>
					<input type="hidden" name="etryon_ts_save_tab" value="button" data-etryon-ts-save-tab />
					<input type="hidden" name="etryon_ts_intent" value="save" data-etryon-ts-intent />
					<div class="etryon-admin-card__head etryon-ts-card-head">
						<div class="etryon-ts-card-head__row">
							<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Text & Styles', 'etryon-virtual-try-on' ); ?></h2>
							<?php if ( '' !== $etryon_theme_capture_url ) : ?>
								<a class="etryon-admin-btn etryon-admin-btn--primary etryon-admin-btn--compact etryon-ts-card-head__action" href="<?php echo esc_url( $etryon_theme_capture_url ); ?>" target="_blank" rel="noopener noreferrer">
									<?php esc_html_e( 'Refresh from storefront', 'etryon-virtual-try-on' ); ?>
								</a>
							<?php endif; ?>
						</div>
						<p class="etryon-admin-card__desc"><?php esc_html_e( 'On the product page, the try-on button and modal automatically match your theme. To make this preview look the same, capture your theme styles once. If you change your theme later, capture again.', 'etryon-virtual-try-on' ); ?></p>
					</div>
					<div class="etryon-admin-card__body">
						<div class="etryon-ts-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Text & Styles tabs', 'etryon-virtual-try-on' ); ?>">
							<button type="button" class="etryon-ts-tab is-active" role="tab" aria-selected="true" data-etryon-ts-tab="button"><?php esc_html_e( 'Button', 'etryon-virtual-try-on' ); ?></button>
							<button type="button" class="etryon-ts-tab" role="tab" aria-selected="false" data-etryon-ts-tab="general"><?php esc_html_e( 'Modal', 'etryon-virtual-try-on' ); ?></button>
							<button type="button" class="etryon-ts-tab" role="tab" aria-selected="false" data-etryon-ts-tab="home"><?php esc_html_e( 'Modal home', 'etryon-virtual-try-on' ); ?></button>
							<button type="button" class="etryon-ts-tab" role="tab" aria-selected="false" data-etryon-ts-tab="upload"><?php esc_html_e( 'Upload page', 'etryon-virtual-try-on' ); ?></button>
							<button type="button" class="etryon-ts-tab" role="tab" aria-selected="false" data-etryon-ts-tab="generating"><?php esc_html_e( 'Generating', 'etryon-virtual-try-on' ); ?></button>
							<button type="button" class="etryon-ts-tab" role="tab" aria-selected="false" data-etryon-ts-tab="result"><?php esc_html_e( 'Result', 'etryon-virtual-try-on' ); ?></button>
							<button type="button" class="etryon-ts-tab" role="tab" aria-selected="false" data-etryon-ts-tab="history"><?php esc_html_e( 'History', 'etryon-virtual-try-on' ); ?></button>
						</div>

						<div class="etryon-ts-panel is-active" role="tabpanel" data-etryon-ts-panel="button">
							<div class="etryon-admin-fields">
								<div class="etryon-admin-field">
									<div class="etryon-admin-field__label"><?php esc_html_e( 'Try-on button', 'etryon-virtual-try-on' ); ?></div>
								</div>

								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_btn_tryon"><?php esc_html_e( 'Try-on button label', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_btn_tryon" name="etryon_text_btn_tryon" value="<?php echo esc_attr( $text_btn_tryon ); ?>" placeholder="<?php echo esc_attr( 'Virtual try-on' ); ?>" data-etryon-ts-text="btnTryon" />
								</div>

								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_tryon_btn_icon"><?php esc_html_e( 'Button icon', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-select" data-etryon-select>
										<input class="etryon-admin-hidden-input" type="hidden" id="etryon_style_tryon_btn_icon" name="etryon_style_tryon_btn_icon" value="<?php echo esc_attr( $style_tryon_btn_icon ); ?>" data-etryon-select-input />
										<button class="etryon-admin-select__trigger" type="button" data-etryon-select-trigger aria-expanded="false">
											<span data-etryon-select-label>
												<?php echo esc_html( 'none' === (string) $style_tryon_btn_icon ? 'None' : 'Sparkle' ); ?>
											</span>
											<span class="etryon-admin-select__caret" aria-hidden="true"></span>
										</button>
										<div class="etryon-admin-select__menu" role="listbox">
											<button class="etryon-admin-select__option <?php echo 'sparkle' === (string) $style_tryon_btn_icon ? 'is-selected' : ''; ?>" type="button" data-etryon-select-option data-value="sparkle" aria-selected="<?php echo 'sparkle' === (string) $style_tryon_btn_icon ? 'true' : 'false'; ?>">Sparkle</button>
											<button class="etryon-admin-select__option <?php echo 'none' === (string) $style_tryon_btn_icon ? 'is-selected' : ''; ?>" type="button" data-etryon-select-option data-value="none" aria-selected="<?php echo 'none' === (string) $style_tryon_btn_icon ? 'true' : 'false'; ?>">None</button>
										</div>
									</div>
								</div>

								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_tryon_btn_helper"><?php esc_html_e( 'Helper text', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_tryon_btn_helper" name="etryon_text_tryon_btn_helper" value="<?php echo esc_attr( $text_tryon_btn_helper ); ?>" placeholder="<?php echo esc_attr( 'Upload a photo. See your try-on instantly.' ); ?>" data-etryon-ts-text="btnHelper" />
									<div class="etryon-admin-switch <?php echo 1 === (int) $hide_tryon_btn_helper ? 'is-active' : ''; ?>" data-etryon-switch style="margin-top:10px;">
										<div class="etryon-admin-switch__meta">
											<div class="etryon-admin-switch__label"><?php esc_html_e( 'Hide helper text', 'etryon-virtual-try-on' ); ?></div>
										</div>
										<input class="etryon-admin-hidden-input" type="hidden" id="etryon_hide_tryon_btn_helper" name="etryon_hide_tryon_btn_helper" value="<?php echo 1 === (int) $hide_tryon_btn_helper ? '1' : '0'; ?>" data-etryon-switch-input data-etryon-ts-toggle="hideBtnHelper" aria-hidden="true" />
										<button class="etryon-admin-switch__button" type="button" role="switch" aria-checked="<?php echo 1 === (int) $hide_tryon_btn_helper ? 'true' : 'false'; ?>" data-etryon-switch-button></button>
									</div>
								</div>

								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_tryon_btn_position"><?php esc_html_e( 'Button position (product page)', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-select" data-etryon-select>
										<input class="etryon-admin-hidden-input" type="hidden" id="etryon_style_tryon_btn_position" name="etryon_style_tryon_btn_position" value="<?php echo esc_attr( $style_tryon_btn_position ); ?>" data-etryon-select-input />
										<button class="etryon-admin-select__trigger" type="button" data-etryon-select-trigger aria-expanded="false">
											<span data-etryon-select-label><?php echo esc_html( $tryon_position_options[ $style_tryon_btn_position ] ?? $style_tryon_btn_position ); ?></span>
											<span class="etryon-admin-select__caret" aria-hidden="true"></span>
										</button>
										<div class="etryon-admin-select__menu" role="listbox">
											<?php foreach ( $tryon_position_options as $val => $label ) : ?>
												<button class="etryon-admin-select__option <?php echo $style_tryon_btn_position === $val ? 'is-selected' : ''; ?>" type="button" data-etryon-select-option data-value="<?php echo esc_attr( $val ); ?>" aria-selected="<?php echo $style_tryon_btn_position === $val ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
											<?php endforeach; ?>
										</div>
									</div>
								</div>

								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_tryon_btn_mobile_width"><?php esc_html_e( 'Button width', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-select" data-etryon-select>
										<input class="etryon-admin-hidden-input" type="hidden" id="etryon_style_tryon_btn_mobile_width" name="etryon_style_tryon_btn_mobile_width" value="<?php echo esc_attr( $style_tryon_btn_width ); ?>" data-etryon-select-input />
										<button class="etryon-admin-select__trigger" type="button" data-etryon-select-trigger aria-expanded="false">
											<span data-etryon-select-label><?php echo esc_html( $tryon_btn_width_options[ $style_tryon_btn_width ] ?? $style_tryon_btn_width ); ?></span>
											<span class="etryon-admin-select__caret" aria-hidden="true"></span>
										</button>
										<div class="etryon-admin-select__menu" role="listbox">
											<?php foreach ( $tryon_btn_width_options as $val => $label ) : ?>
												<button class="etryon-admin-select__option <?php echo $style_tryon_btn_width === $val ? 'is-selected' : ''; ?>" type="button" data-etryon-select-option data-value="<?php echo esc_attr( $val ); ?>" aria-selected="<?php echo $style_tryon_btn_width === $val ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
											<?php endforeach; ?>
										</div>
									</div>
								</div>

								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_tryon_btn_bg"><?php esc_html_e( 'Button background', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-color-field" data-etryon-color-field>
										<input class="etryon-admin-input" type="text" id="etryon_style_tryon_btn_bg" name="etryon_style_tryon_btn_bg" value="<?php echo esc_attr( $style_tryon_btn_bg ); ?>" placeholder="<?php echo esc_attr( '#2563eb' ); ?>" data-etryon-ts-btn-style="bg" data-etryon-color-text />
										<button type="button" class="etryon-admin-color-swatch" aria-label="<?php esc_attr_e( 'Pick a color', 'etryon-virtual-try-on' ); ?>" data-etryon-color-swatch></button>
										<input type="color" class="etryon-admin-color-picker" tabindex="-1" aria-hidden="true" data-etryon-color-picker />
									</div>
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_tryon_btn_hover_bg"><?php esc_html_e( 'Button hover background', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-color-field" data-etryon-color-field>
										<input class="etryon-admin-input" type="text" id="etryon_style_tryon_btn_hover_bg" name="etryon_style_tryon_btn_hover_bg" value="<?php echo esc_attr( $style_tryon_btn_hover_bg ); ?>" placeholder="<?php echo esc_attr( '#1d4ed8' ); ?>" data-etryon-ts-btn-style="hoverBg" data-etryon-color-text />
										<button type="button" class="etryon-admin-color-swatch" aria-label="<?php esc_attr_e( 'Pick a color', 'etryon-virtual-try-on' ); ?>" data-etryon-color-swatch></button>
										<input type="color" class="etryon-admin-color-picker" tabindex="-1" aria-hidden="true" data-etryon-color-picker />
									</div>
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_tryon_btn_text"><?php esc_html_e( 'Button text color', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-color-field" data-etryon-color-field>
										<input class="etryon-admin-input" type="text" id="etryon_style_tryon_btn_text" name="etryon_style_tryon_btn_text" value="<?php echo esc_attr( $style_tryon_btn_text ); ?>" placeholder="<?php echo esc_attr( '#ffffff' ); ?>" data-etryon-ts-btn-style="fg" data-etryon-color-text />
										<button type="button" class="etryon-admin-color-swatch" aria-label="<?php esc_attr_e( 'Pick a color', 'etryon-virtual-try-on' ); ?>" data-etryon-color-swatch></button>
										<input type="color" class="etryon-admin-color-picker" tabindex="-1" aria-hidden="true" data-etryon-color-picker />
									</div>
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_tryon_btn_hover_text"><?php esc_html_e( 'Button hover text color', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-color-field" data-etryon-color-field>
										<input class="etryon-admin-input" type="text" id="etryon_style_tryon_btn_hover_text" name="etryon_style_tryon_btn_hover_text" value="<?php echo esc_attr( $style_tryon_btn_hover_text ); ?>" placeholder="<?php echo esc_attr( '#ffffff' ); ?>" data-etryon-ts-btn-style="hoverFg" data-etryon-color-text />
										<button type="button" class="etryon-admin-color-swatch" aria-label="<?php esc_attr_e( 'Pick a color', 'etryon-virtual-try-on' ); ?>" data-etryon-color-swatch></button>
										<input type="color" class="etryon-admin-color-picker" tabindex="-1" aria-hidden="true" data-etryon-color-picker />
									</div>
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_tryon_btn_radius"><?php esc_html_e( 'Button radius', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_style_tryon_btn_radius" name="etryon_style_tryon_btn_radius" value="<?php echo esc_attr( $style_tryon_btn_radius ); ?>" placeholder="<?php echo esc_attr( '14px' ); ?>" data-etryon-ts-btn-style="radius" />
								</div>
							</div>
						</div>

						<div class="etryon-ts-panel" role="tabpanel" data-etryon-ts-panel="general">
							<div class="etryon-admin-fields">
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_surface_bg"><?php esc_html_e( 'Surface / panel background', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-color-field" data-etryon-color-field>
										<input class="etryon-admin-input" type="text" id="etryon_style_surface_bg" name="etryon_style_surface_bg" value="<?php echo esc_attr( $style_surface_bg ); ?>" placeholder="<?php echo esc_attr( '#f9fafb' ); ?>" data-etryon-ts-style="--etryon-surface" data-etryon-color-text />
										<button type="button" class="etryon-admin-color-swatch" aria-label="<?php esc_attr_e( 'Pick a color', 'etryon-virtual-try-on' ); ?>" data-etryon-color-swatch></button>
										<input type="color" class="etryon-admin-color-picker" tabindex="-1" aria-hidden="true" data-etryon-color-picker />
									</div>
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_primary_color"><?php esc_html_e( 'Modal primary / accent color', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-color-field" data-etryon-color-field>
										<input class="etryon-admin-input" type="text" id="etryon_style_primary_color" name="etryon_style_primary_color" value="<?php echo esc_attr( $style_primary_color ); ?>" placeholder="<?php echo esc_attr( '#2563eb' ); ?>" data-etryon-ts-style="--etryon-primary-bg" data-etryon-color-text />
										<button type="button" class="etryon-admin-color-swatch" aria-label="<?php esc_attr_e( 'Pick a color', 'etryon-virtual-try-on' ); ?>" data-etryon-color-swatch></button>
										<input type="color" class="etryon-admin-color-picker" tabindex="-1" aria-hidden="true" data-etryon-color-picker />
									</div>
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_primary_fg"><?php esc_html_e( 'Text on primary (buttons, icons on accent)', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-color-field" data-etryon-color-field>
										<input class="etryon-admin-input" type="text" id="etryon_style_primary_fg" name="etryon_style_primary_fg" value="<?php echo esc_attr( $style_primary_fg ); ?>" placeholder="<?php echo esc_attr( '#ffffff' ); ?>" data-etryon-ts-style="--etryon-primary-fg" data-etryon-color-text />
										<button type="button" class="etryon-admin-color-swatch" aria-label="<?php esc_attr_e( 'Pick a color', 'etryon-virtual-try-on' ); ?>" data-etryon-color-swatch></button>
										<input type="color" class="etryon-admin-color-picker" tabindex="-1" aria-hidden="true" data-etryon-color-picker />
									</div>
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_modal_radius"><?php esc_html_e( 'Modal border radius', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_style_modal_radius" name="etryon_style_modal_radius" value="<?php echo esc_attr( $style_modal_radius ); ?>" placeholder="<?php echo esc_attr( '28px' ); ?>" data-etryon-ts-style="--etryon-radius-lg" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_text_color"><?php esc_html_e( 'Modal main text color', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-color-field" data-etryon-color-field>
										<input class="etryon-admin-input" type="text" id="etryon_style_text_color" name="etryon_style_text_color" value="<?php echo esc_attr( $style_text_color ); ?>" placeholder="<?php echo esc_attr( '#0f172a' ); ?>" data-etryon-ts-style="--etryon-text" data-etryon-color-text />
										<button type="button" class="etryon-admin-color-swatch" aria-label="<?php esc_attr_e( 'Pick a color', 'etryon-virtual-try-on' ); ?>" data-etryon-color-swatch></button>
										<input type="color" class="etryon-admin-color-picker" tabindex="-1" aria-hidden="true" data-etryon-color-picker />
									</div>
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_text_secondary"><?php esc_html_e( 'Modal secondary / muted text', 'etryon-virtual-try-on' ); ?></label>
									<div class="etryon-admin-color-field" data-etryon-color-field>
										<input class="etryon-admin-input" type="text" id="etryon_style_text_secondary" name="etryon_style_text_secondary" value="<?php echo esc_attr( $style_text_secondary ); ?>" placeholder="<?php echo esc_attr( '#6b7280' ); ?>" data-etryon-ts-style="--etryon-text-muted" data-etryon-color-text />
										<button type="button" class="etryon-admin-color-swatch" aria-label="<?php esc_attr_e( 'Pick a color', 'etryon-virtual-try-on' ); ?>" data-etryon-color-swatch></button>
										<input type="color" class="etryon-admin-color-picker" tabindex="-1" aria-hidden="true" data-etryon-color-picker />
									</div>
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_font_title"><?php esc_html_e( 'Title / heading font (CSS font-family stack)', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_style_font_title" name="etryon_style_font_title" value="<?php echo esc_attr( $style_font_title ); ?>" placeholder="<?php echo esc_attr( 'system-ui, -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif' ); ?>" data-etryon-ts-style="--etryon-font-display" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_style_font_text"><?php esc_html_e( 'Body font (CSS font-family stack)', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_style_font_text" name="etryon_style_font_text" value="<?php echo esc_attr( $style_font_text ); ?>" placeholder="<?php echo esc_attr( 'system-ui, -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif' ); ?>" data-etryon-ts-style="--etryon-font-body" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_bottom_terms"><?php esc_html_e( 'Bottom terms / disclaimer', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_bottom_terms" name="etryon_text_bottom_terms" value="<?php echo esc_attr( $text_bottom_terms ); ?>" placeholder="<?php echo esc_attr( 'By using Virtual Try-On, you agree to our Terms of Service. Your photos are processed securely.' ); ?>" data-etryon-ts-text="bottomTerms" />
								</div>
							</div>
						</div>

						<div class="etryon-ts-panel" role="tabpanel" data-etryon-ts-panel="home">
							<div class="etryon-admin-fields">
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_modal_title"><?php esc_html_e( 'Title', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_modal_title" name="etryon_text_modal_title" value="<?php echo esc_attr( $text_modal_title ); ?>" placeholder="<?php echo esc_attr( 'Virtual try-on' ); ?>" data-etryon-ts-text="modalTitle" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_step1"><?php esc_html_e( 'Step 1 label', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_step1" name="etryon_text_step1" value="<?php echo esc_attr( $text_step1 ); ?>" placeholder="<?php echo esc_attr( 'Upload image' ); ?>" data-etryon-ts-text="step1Label" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_upload_photo_btn"><?php esc_html_e( 'Upload photo button', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_upload_photo_btn" name="etryon_text_upload_photo_btn" value="<?php echo esc_attr( $text_upload_photo_btn ); ?>" placeholder="<?php echo esc_attr( 'Upload Photo' ); ?>" data-etryon-ts-text="uploadPhoto" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_take_photo_btn"><?php esc_html_e( 'Take photo button', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_take_photo_btn" name="etryon_text_take_photo_btn" value="<?php echo esc_attr( $text_take_photo_btn ); ?>" placeholder="<?php echo esc_attr( 'Take Photo' ); ?>" data-etryon-ts-text="takePhoto" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_recent_photo_btn"><?php esc_html_e( 'Use recent photo button', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_recent_photo_btn" name="etryon_text_recent_photo_btn" value="<?php echo esc_attr( $text_recent_photo_btn ); ?>" placeholder="<?php echo esc_attr( 'Use Recent Photo' ); ?>" data-etryon-ts-text="recentPhoto" />
								</div>
							</div>
						</div>

						<div class="etryon-ts-panel" role="tabpanel" data-etryon-ts-panel="upload">
							<div class="etryon-admin-fields">
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_step2"><?php esc_html_e( 'Step 2 label', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_step2" name="etryon_text_step2" value="<?php echo esc_attr( $text_step2 ); ?>" placeholder="<?php echo esc_attr( 'Try it on' ); ?>" data-etryon-ts-text="step2Label" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_change_photo"><?php esc_html_e( 'Change photo button', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_change_photo" name="etryon_text_change_photo" value="<?php echo esc_attr( $text_change_photo ); ?>" placeholder="<?php echo esc_attr( 'Change photo' ); ?>" data-etryon-ts-text="changePhoto" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_generate_now_btn"><?php esc_html_e( 'Try-on primary button', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_generate_now_btn" name="etryon_text_generate_now_btn" value="<?php echo esc_attr( $text_generate_now_btn ); ?>" placeholder="<?php echo esc_attr( 'Try it on now' ); ?>" data-etryon-ts-text="tryOnNow" />
								</div>
							</div>
						</div>

						<div class="etryon-ts-panel" role="tabpanel" data-etryon-ts-panel="generating">
							<div class="etryon-admin-fields">
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_generating"><?php esc_html_e( 'Generating text', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_generating" name="etryon_text_generating" value="<?php echo esc_attr( $text_generating ); ?>" placeholder="<?php echo esc_attr( 'Generating…' ); ?>" data-etryon-ts-text="generating" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_generating_hint"><?php esc_html_e( 'Hint', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_generating_hint" name="etryon_text_generating_hint" value="<?php echo esc_attr( $text_generating_hint ); ?>" placeholder="<?php echo esc_attr( 'Usually 10–30 sec — your new look is on the way.' ); ?>" data-etryon-ts-text="generatingHint" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_ai_disclaimer"><?php esc_html_e( 'AI disclaimer', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_ai_disclaimer" name="etryon_text_ai_disclaimer" value="<?php echo esc_attr( $text_ai_disclaimer ); ?>" placeholder="<?php echo esc_attr( 'AI can make mistakes. Please review results.' ); ?>" data-etryon-ts-text="aiDisclaimer" />
								</div>
							</div>
						</div>

						<div class="etryon-ts-panel" role="tabpanel" data-etryon-ts-panel="result">
							<div class="etryon-admin-fields">
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_result_title"><?php esc_html_e( 'Result title', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_result_title" name="etryon_text_result_title" value="<?php echo esc_attr( $text_result_title ); ?>" placeholder="<?php echo esc_attr( 'LOOKS GREAT!' ); ?>" data-etryon-ts-text="resultTitle" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_result_subtitle"><?php esc_html_e( 'Result success text', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_result_subtitle" name="etryon_text_result_subtitle" value="<?php echo esc_attr( $text_result_subtitle ); ?>" placeholder="<?php echo esc_attr( 'The outfit looks great on you! Ready to make it yours?' ); ?>" data-etryon-ts-text="resultSubtitle" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_add_to_cart"><?php esc_html_e( 'Add to cart button', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_add_to_cart" name="etryon_text_add_to_cart" value="<?php echo esc_attr( $text_add_to_cart ); ?>" placeholder="<?php echo esc_attr( 'Add to cart' ); ?>" data-etryon-ts-text="addToCart" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_regenerate_btn"><?php esc_html_e( 'Try again button', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_regenerate_btn" name="etryon_text_regenerate_btn" value="<?php echo esc_attr( $text_regenerate_btn ); ?>" placeholder="<?php echo esc_attr( 'Try again' ); ?>" data-etryon-ts-text="tryAgain" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_download_btn"><?php esc_html_e( 'Download button', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_download_btn" name="etryon_text_download_btn" value="<?php echo esc_attr( $text_download_btn ); ?>" placeholder="<?php echo esc_attr( 'Download image' ); ?>" data-etryon-ts-text="download" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_cart_success_message"><?php esc_html_e( 'Cart success text', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_cart_success_message" name="etryon_text_cart_success_message" value="<?php echo esc_attr( $text_cart_success ); ?>" placeholder="<?php echo esc_attr( 'Added to cart successfully.' ); ?>" data-etryon-ts-text="cartSuccess" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_continue_shopping_btn"><?php esc_html_e( 'Continue shopping button', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_continue_shopping_btn" name="etryon_text_continue_shopping_btn" value="<?php echo esc_attr( $text_continue_shopping ); ?>" placeholder="<?php echo esc_attr( 'Continue shopping' ); ?>" data-etryon-ts-text="continueShopping" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_view_cart_btn"><?php esc_html_e( 'View cart button', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_view_cart_btn" name="etryon_text_view_cart_btn" value="<?php echo esc_attr( $text_view_cart ); ?>" placeholder="<?php echo esc_attr( 'View cart' ); ?>" data-etryon-ts-text="viewCart" />
								</div>
							</div>
						</div>

						<div class="etryon-ts-panel" role="tabpanel" data-etryon-ts-panel="history">
							<div class="etryon-admin-fields">
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_history_title"><?php esc_html_e( 'History page title', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_history_title" name="etryon_text_history_title" value="<?php echo esc_attr( $text_history_title ); ?>" placeholder="<?php echo esc_attr( 'Your try-ons' ); ?>" data-etryon-ts-text="historyTitle" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_previous"><?php esc_html_e( 'Previous', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_previous" name="etryon_text_previous" value="<?php echo esc_attr( $text_previous ); ?>" placeholder="<?php echo esc_attr( 'Previous' ); ?>" data-etryon-ts-text="previous" />
								</div>
								<div class="etryon-admin-field">
									<label class="etryon-admin-field__label" for="etryon_text_next"><?php esc_html_e( 'Next', 'etryon-virtual-try-on' ); ?></label>
									<input class="etryon-admin-input" type="text" id="etryon_text_next" name="etryon_text_next" value="<?php echo esc_attr( $text_next ); ?>" placeholder="<?php echo esc_attr( 'Next' ); ?>" data-etryon-ts-text="next" />
								</div>
							</div>
						</div>

						<div class="etryon-admin-submit etryon-ts-submit">
							<button type="submit" class="etryon-admin-btn etryon-admin-btn--primary" data-etryon-ts-save><?php esc_html_e( 'Save', 'etryon-virtual-try-on' ); ?></button>
							<button type="submit" class="etryon-admin-btn" data-etryon-ts-restore><?php esc_html_e( 'Restore defaults', 'etryon-virtual-try-on' ); ?></button>
						</div>
					</div>
				</form>
			</section>

			<section class="etryon-admin-card etryon-ts-preview-card">
				<div class="etryon-admin-card__head">
					<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Preview', 'etryon-virtual-try-on' ); ?></h2>
				</div>
				<div class="etryon-admin-card__body">
					<?php
					$preview_vars = array();
					if ( '' !== trim( (string) $style_surface_bg ) ) {
						$preview_vars[] = '--etryon-surface:' . $style_surface_bg;
					}
					if ( '' !== trim( (string) $style_primary_color ) ) {
						$preview_vars[] = '--etryon-primary-bg:' . $style_primary_color;
					}
					if ( '' !== trim( (string) $style_primary_fg ) ) {
						$preview_vars[] = '--etryon-primary-fg:' . $style_primary_fg;
					}
					if ( '' !== trim( (string) $style_modal_radius ) ) {
						$preview_vars[] = '--etryon-radius-lg:' . $style_modal_radius;
					}
					if ( '' !== trim( (string) $style_text_color ) ) {
						$preview_vars[] = '--etryon-text:' . $style_text_color;
					}
					if ( '' !== trim( (string) $style_text_secondary ) ) {
						$preview_vars[] = '--etryon-text-muted:' . $style_text_secondary;
					}
					if ( '' !== trim( (string) $style_font_title ) ) {
						$preview_vars[] = '--etryon-font-display:' . $style_font_title;
					}
					if ( '' !== trim( (string) $style_font_text ) ) {
						$preview_vars[] = '--etryon-font-body:' . $style_font_text;
					}
					$preview_style_attr = empty( $preview_vars ) ? '' : 'style="' . esc_attr( implode( ';', $preview_vars ) ) . '"';
					?>
					<div class="etryon-ts-preview-tryon-frame" data-etryon-ts-preview-root>
						<div class="etryon-ts-preview-screen is-active" data-etryon-ts-preview="button">
							<div class="etryon-ts-preview-button">
								<div
									class="etryon-tryon-wrap etryon-tryon-wrap--ready"
									aria-hidden="false"
									style="
										--etryon-primary-bg: <?php echo esc_attr( '' !== trim( (string) $style_primary_color ) ? $style_primary_color : '#2563eb' ); ?>;
										--etryon-primary-fg: <?php echo esc_attr( '' !== trim( (string) $style_primary_fg ) ? $style_primary_fg : '#ffffff' ); ?>;
										--etryon-radius-md: 20px;
										--etryon-text-secondary: #374151;
										--etryon-font-body: <?php echo esc_attr( '' !== trim( (string) $style_font_text ) ? $style_font_text : 'system-ui, -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif' ); ?>;
									"
								>
									<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-storefront-btn" tabindex="-1" data-etryon-preview-btn>
										<svg class="etryon-tryon-btn-icon etryon-tryon-btn-icon-sparkle" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" width="26" height="26" aria-hidden="true" focusable="false" data-etryon-preview-btn-icon>
											<rect width="24" height="24" fill="none" />
											<path class="etryon-analyze-board" stroke-linecap="round" stroke-width="1.85" stroke="currentColor" fill="none" d="M19.25 9.25V5.25C19.25 4.42157 18.5784 3.75 17.75 3.75H6.25C5.42157 3.75 4.75 4.42157 4.75 5.25V18.75C4.75 19.5784 5.42157 20.25 6.25 20.25H12.25" />
											<g transform="translate(8.91 12.91) scale(1.18) translate(-8.91 -12.91)">
												<path class="etryon-analyze-star-2" fill="currentColor" d="M9.18748 11.5066C9.12305 11.3324 8.87677 11.3324 8.81234 11.5066L8.49165 12.3732C8.47139 12.428 8.42823 12.4711 8.37348 12.4914L7.50681 12.8121C7.33269 12.8765 7.33269 13.1228 7.50681 13.1872L8.37348 13.5079C8.42823 13.5282 8.47139 13.5714 8.49165 13.6261L8.81234 14.4928C8.87677 14.6669 9.12305 14.6669 9.18748 14.4928L9.50818 13.6261C9.52844 13.5714 9.5716 13.5282 9.62634 13.5079L10.493 13.1872C10.6671 13.1228 10.6671 12.8765 10.493 12.8121L9.62634 12.4914C9.5716 12.4711 9.52844 12.428 9.50818 12.3732L9.18748 11.5066Z" />
											</g>
											<g transform="translate(11.5 8.4) scale(1.18) translate(-11.5 -8.4)">
												<path class="etryon-analyze-star-1" fill="currentColor" d="M11.7345 6.63394C11.654 6.41629 11.3461 6.41629 11.2656 6.63394L10.8647 7.71728C10.8394 7.78571 10.7855 7.83966 10.717 7.86498L9.6337 8.26585C9.41605 8.34639 9.41605 8.65424 9.6337 8.73478L10.717 9.13565C10.7855 9.16097 10.8394 9.21493 10.8647 9.28335L11.2656 10.3667C11.3461 10.5843 11.654 10.5843 11.7345 10.3667L12.1354 9.28335C12.1607 9.21493 12.2147 9.16097 12.2831 9.13565L13.3664 8.73478C13.5841 8.65424 13.5841 8.34639 13.3664 8.26585L12.2831 7.86498C12.2147 7.83966 12.1607 7.78571 12.1354 7.71728L11.7345 6.63394Z" />
											</g>
											<path class="etryon-analyze-stick" stroke-linejoin="round" stroke-width="1.85" stroke="currentColor" fill="none" d="M17 14L21.2929 18.2929C21.6834 18.6834 21.6834 19.3166 21.2929 19.7071L20.7071 20.2929C20.3166 20.6834 19.6834 20.6834 19.2929 20.2929L15 16M17 14L15.7071 12.7071C15.3166 12.3166 14.6834 12.3166 14.2929 12.7071L13.7071 13.2929C13.3166 13.6834 13.3166 14.3166 13.7071 14.7071L15 16M17 14L15 16" />
										</svg>
										<span class="etryon-tryon-btn-label" data-etryon-preview-text="btnTryon"><?php echo esc_html( $text_btn_tryon !== '' ? $text_btn_tryon : 'Virtual try-on' ); ?></span>
									</button>
									<div class="etryon-tryon-storefront-helper" data-etryon-preview-btn-helper data-etryon-preview-text="btnHelper">
										<?php echo esc_html( $text_tryon_btn_helper !== '' ? $text_tryon_btn_helper : 'Upload a photo. See your try-on instantly.' ); ?>
									</div>
								</div>
							</div>
						</div>
						<div class="etryon-ts-preview-screen" data-etryon-ts-preview="general">
							<div class="etryon-tryon-modal etryon-step1" aria-hidden="false" <?php echo $preview_style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<div class="etryon-tryon-modal-content" role="dialog" aria-modal="true" tabindex="-1">
									<div class="etryon-tryon-header etryon-tryon-header-main-full">
										<div class="etryon-tryon-header-titlebar">
											<div class="etryon-tryon-title" data-etryon-preview-text="modalTitle"><?php echo esc_html( $text_modal_title !== '' ? $text_modal_title : 'Virtual try-on' ); ?></div>
										</div>
										<button type="button" class="etryon-tryon-modal-close etryon-tryon-header-close" aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>" tabindex="-1">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"></path></svg>
										</button>
									</div>
									<div class="etryon-tryon-step-footer" data-step="1">
										<p class="etryon-tryon-step-label">
											<span><?php esc_html_e( 'Step 1 of 2:', 'etryon-virtual-try-on' ); ?></span>
											<span data-etryon-preview-text="step1Label"><?php echo esc_html( $text_step1 !== '' ? $text_step1 : 'Upload image' ); ?></span>
										</p>
										<div class="etryon-tryon-step-segments" aria-hidden="true">
											<span class="etryon-tryon-step-seg etryon-tryon-step-seg-1"></span>
											<span class="etryon-tryon-step-seg etryon-tryon-step-seg-2"></span>
										</div>
									</div>
									<div class="etryon-tryon-look-strip">
										<div class="etryon-tryon-look-stage">
											<div class="etryon-tryon-look-layer etryon-tryon-look-layer-casual">
												<img src="<?php echo esc_url( ETRYON_TRYON_PLUGIN_URL . 'public/images/1.png' ); ?>" alt="" />
											</div>
											<div class="etryon-tryon-look-layer etryon-tryon-look-layer-dress">
												<img src="<?php echo esc_url( ETRYON_TRYON_PLUGIN_URL . 'public/images/2.png' ); ?>" alt="" />
											</div>
											<div class="etryon-tryon-look-layer etryon-tryon-look-layer-result">
												<img src="<?php echo esc_url( ETRYON_TRYON_PLUGIN_URL . 'public/images/3.png' ); ?>" alt="" />
											</div>
											<div class="etryon-tryon-look-plus" aria-hidden="true">
												<svg viewBox="0 0 24 24" focusable="false">
													<path d="M12 6v12M6 12h12" />
												</svg>
											</div>
											<div class="etryon-tryon-look-scan-line" aria-hidden="true"></div>
											<div class="etryon-tryon-look-status" aria-hidden="true">
												<span class="etryon-tryon-look-status-text">PROCESSING RENDERS</span>
											</div>
										</div>
									</div>
									<div class="etryon-tryon-body etryon-tryon-body-main">
										<div class="etryon-tryon-upload-zone">
											<div class="etryon-tryon-upload-actions">
												<div class="etryon-tryon-upload-row">
													<button type="button" class="etryon-tryon-btn etryon-tryon-action-btn etryon-tryon-upload-btn" tabindex="-1">
														<svg class="etryon-tryon-btn-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
															<path d="M554.666667 277.333333V469.333333h192v85.333334H554.666667v192h-85.333334V554.666667H277.333333v-85.333334H469.333333V277.333333h85.333334z"></path>
														</svg>
														<span class="etryon-tryon-btn-text" data-etryon-preview-text="uploadPhoto"><?php echo esc_html( $text_upload_photo_btn !== '' ? $text_upload_photo_btn : 'Upload Photo' ); ?></span>
													</button>
													<button type="button" class="etryon-tryon-btn etryon-tryon-action-btn etryon-tryon-camera-btn" tabindex="-1">
														<svg class="etryon-tryon-btn-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
															<path d="M336.298667 85.333333h351.402666l64 128H981.333333v682.666667H42.666667V213.333333h229.632l64-128z m52.736 85.333334l-64 128H128v512h768V298.666667h-197.034667l-64-128H389.034667zM512 405.333333a128 128 0 1 0 0 256 128 128 0 0 0 0-256z m-213.333333 128a213.333333 213.333333 0 1 1 426.666666 0 213.333333 213.333333 0 0 1-426.666666 0z"></path>
														</svg>
														<span class="etryon-tryon-btn-text" data-etryon-preview-text="takePhoto"><?php echo esc_html( $text_take_photo_btn !== '' ? $text_take_photo_btn : 'Take Photo' ); ?></span>
													</button>
												</div>
												<button type="button" class="etryon-tryon-btn etryon-tryon-action-btn etryon-tryon-recent-btn" tabindex="-1">
													<svg class="etryon-tryon-btn-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
														<path d="M85.333333 85.333333h853.333334v426.666667h-85.333334V170.666667H170.666667v409.002666l213.333333-213.333333L614.997333 597.333333 554.666667 657.664l-170.666667-170.666667-213.333333 213.333334V853.333333h341.333333v85.333334H85.333333V85.333333z m578.005334 213.333334a42.666667 42.666667 0 1 0 0 85.333333 42.666667 42.666667 0 0 0 0-85.333333z m-128 42.666666a128 128 0 1 1 256 0 128 128 0 0 1-256 0zM853.333333 597.333333v170.666667h170.666667v85.333333h-170.666667v170.666667h-85.333333v-170.666667h-170.666667v-85.333333h170.666667v-170.666667h85.333333z"></path>
													</svg>
													<span class="etryon-tryon-btn-text" data-etryon-preview-text="recentPhoto"><?php echo esc_html( $text_recent_photo_btn !== '' ? $text_recent_photo_btn : 'Use Recent Photo' ); ?></span>
												</button>
											</div>
										</div>
									</div>
									<div class="etryon-tryon-product-card">
										<div class="etryon-tryon-product-card-inner">
											<div class="etryon-tryon-product-card-info">
												<p class="etryon-tryon-product-card-name">Product name</p>
												<p class="etryon-tryon-product-card-price" style="display:block;">$49.00</p>
											</div>
											<div class="etryon-tryon-product-card-img-wrap">
												<div
													class="etryon-tryon-product-card-img"
													aria-hidden="true"
													style="display:block;width:56px;height:56px;border-radius:14px;border:1px solid rgba(15,23,42,0.08);background:radial-gradient(circle at 25% 22%, rgba(255,255,255,0.95), transparent 62%), rgba(15,23,42,0.12);"
												></div>
											</div>
										</div>
									</div>
									<div class="etryon-tryon-bottom-disclaimer">
										<hr class="etryon-tryon-bottom-divider" />
										<p class="etryon-tryon-disclaimer">
											<span class="etryon-tryon-disclaimer-text" data-etryon-preview-text="bottomTerms"><?php echo esc_html( $text_bottom_terms !== '' ? $text_bottom_terms : 'By using Virtual Try-On, you agree to our Terms of Service. Your photos are processed securely.' ); ?></span>
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="etryon-ts-preview-screen" data-etryon-ts-preview="home">
							<div class="etryon-tryon-modal etryon-step1" aria-hidden="false" <?php echo $preview_style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<div class="etryon-tryon-modal-content" role="dialog" aria-modal="true" tabindex="-1">
									<div class="etryon-tryon-header etryon-tryon-header-main-full">
										<div class="etryon-tryon-header-titlebar">
											<div class="etryon-tryon-title" data-etryon-preview-text="modalTitle"><?php echo esc_html( $text_modal_title !== '' ? $text_modal_title : 'Virtual try-on' ); ?></div>
										</div>
										<button type="button" class="etryon-tryon-modal-close etryon-tryon-header-close" aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>" tabindex="-1">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"></path></svg>
										</button>
									</div>
									<div class="etryon-tryon-step-footer" data-step="1">
										<p class="etryon-tryon-step-label">
											<span><?php esc_html_e( 'Step 1 of 2:', 'etryon-virtual-try-on' ); ?></span>
											<span data-etryon-preview-text="step1Label"><?php echo esc_html( $text_step1 !== '' ? $text_step1 : 'Upload image' ); ?></span>
										</p>
										<div class="etryon-tryon-step-segments" aria-hidden="true">
											<span class="etryon-tryon-step-seg etryon-tryon-step-seg-1"></span>
											<span class="etryon-tryon-step-seg etryon-tryon-step-seg-2"></span>
										</div>
									</div>
									<div class="etryon-tryon-look-strip">
										<div class="etryon-tryon-look-stage">
											<div class="etryon-tryon-look-layer etryon-tryon-look-layer-casual">
												<img src="<?php echo esc_url( ETRYON_TRYON_PLUGIN_URL . 'public/images/1.png' ); ?>" alt="" />
											</div>
											<div class="etryon-tryon-look-layer etryon-tryon-look-layer-dress">
												<img src="<?php echo esc_url( ETRYON_TRYON_PLUGIN_URL . 'public/images/2.png' ); ?>" alt="" />
											</div>
											<div class="etryon-tryon-look-layer etryon-tryon-look-layer-result">
												<img src="<?php echo esc_url( ETRYON_TRYON_PLUGIN_URL . 'public/images/3.png' ); ?>" alt="" />
											</div>
											<div class="etryon-tryon-look-plus" aria-hidden="true">
												<svg viewBox="0 0 24 24" focusable="false">
													<path d="M12 6v12M6 12h12" />
												</svg>
											</div>
											<div class="etryon-tryon-look-scan-line" aria-hidden="true"></div>
											<div class="etryon-tryon-look-status" aria-hidden="true">
												<span class="etryon-tryon-look-status-text">PROCESSING RENDERS</span>
											</div>
										</div>
									</div>
									<div class="etryon-tryon-body etryon-tryon-body-main">
										<div class="etryon-tryon-upload-zone">
											<div class="etryon-tryon-upload-actions">
												<div class="etryon-tryon-upload-row">
													<button type="button" class="etryon-tryon-btn etryon-tryon-action-btn etryon-tryon-upload-btn" tabindex="-1">
														<svg class="etryon-tryon-btn-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
															<path d="M554.666667 277.333333V469.333333h192v85.333334H554.666667v192h-85.333334V554.666667H277.333333v-85.333334H469.333333V277.333333h85.333334z"></path>
														</svg>
														<span class="etryon-tryon-btn-text" data-etryon-preview-text="uploadPhoto"><?php echo esc_html( $text_upload_photo_btn !== '' ? $text_upload_photo_btn : 'Upload Photo' ); ?></span>
													</button>
													<button type="button" class="etryon-tryon-btn etryon-tryon-action-btn etryon-tryon-camera-btn" tabindex="-1">
														<svg class="etryon-tryon-btn-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
															<path d="M336.298667 85.333333h351.402666l64 128H981.333333v682.666667H42.666667V213.333333h229.632l64-128z m52.736 85.333334l-64 128H128v512h768V298.666667h-197.034667l-64-128H389.034667zM512 405.333333a128 128 0 1 0 0 256 128 128 0 0 0 0-256z m-213.333333 128a213.333333 213.333333 0 1 1 426.666666 0 213.333333 213.333333 0 0 1-426.666666 0z"></path>
														</svg>
														<span class="etryon-tryon-btn-text" data-etryon-preview-text="takePhoto"><?php echo esc_html( $text_take_photo_btn !== '' ? $text_take_photo_btn : 'Take Photo' ); ?></span>
													</button>
												</div>
												<button type="button" class="etryon-tryon-btn etryon-tryon-action-btn etryon-tryon-recent-btn" tabindex="-1">
													<svg class="etryon-tryon-btn-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
														<path d="M85.333333 85.333333h853.333334v426.666667h-85.333334V170.666667H170.666667v409.002666l213.333333-213.333333L614.997333 597.333333 554.666667 657.664l-170.666667-170.666667-213.333333 213.333334V853.333333h341.333333v85.333334H85.333333V85.333333z m578.005334 213.333334a42.666667 42.666667 0 1 0 0 85.333333 42.666667 42.666667 0 0 0 0-85.333333z m-128 42.666666a128 128 0 1 1 256 0 128 128 0 0 1-256 0zM853.333333 597.333333v170.666667h170.666667v85.333333h-170.666667v170.666667h-85.333333v-170.666667h-170.666667v-85.333333h170.666667v-170.666667h85.333333z"></path>
													</svg>
													<span class="etryon-tryon-btn-text" data-etryon-preview-text="recentPhoto"><?php echo esc_html( $text_recent_photo_btn !== '' ? $text_recent_photo_btn : 'Use Recent Photo' ); ?></span>
												</button>
											</div>
										</div>
									</div>
									<div class="etryon-tryon-product-card">
										<div class="etryon-tryon-product-card-inner">
											<div class="etryon-tryon-product-card-info">
												<p class="etryon-tryon-product-card-name">Product name</p>
												<p class="etryon-tryon-product-card-price" style="display:block;">$49.00</p>
											</div>
											<div class="etryon-tryon-product-card-img-wrap">
												<div
													class="etryon-tryon-product-card-img"
													aria-hidden="true"
													style="display:block;width:56px;height:56px;border-radius:14px;border:1px solid rgba(15,23,42,0.08);background:radial-gradient(circle at 25% 22%, rgba(255,255,255,0.95), transparent 62%), rgba(15,23,42,0.12);"
												></div>
											</div>
										</div>
									</div>
									<div class="etryon-tryon-bottom-disclaimer">
										<hr class="etryon-tryon-bottom-divider" />
										<p class="etryon-tryon-disclaimer">
											<span class="etryon-tryon-disclaimer-text" data-etryon-preview-text="bottomTerms"><?php echo esc_html( $text_bottom_terms !== '' ? $text_bottom_terms : 'By using Virtual Try-On, you agree to our Terms of Service. Your photos are processed securely.' ); ?></span>
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="etryon-ts-preview-screen" data-etryon-ts-preview="upload">
							<div class="etryon-tryon-modal etryon-step2" aria-hidden="false" <?php echo $preview_style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<div class="etryon-tryon-modal-content" role="dialog" aria-modal="true" tabindex="-1">
									<div class="etryon-tryon-header etryon-tryon-header-main-full">
										<div class="etryon-tryon-header-titlebar">
											<div class="etryon-tryon-title" data-etryon-preview-text="modalTitle"><?php echo esc_html( $text_modal_title !== '' ? $text_modal_title : 'Virtual try-on' ); ?></div>
										</div>
										<button type="button" class="etryon-tryon-modal-close etryon-tryon-header-close" aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>" tabindex="-1">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"></path></svg>
										</button>
									</div>
									<div class="etryon-tryon-step-footer" data-step="2">
										<p class="etryon-tryon-step-label">
											<span><?php esc_html_e( 'Step 2 of 2:', 'etryon-virtual-try-on' ); ?></span>
											<span data-etryon-preview-text="step2Label"><?php echo esc_html( $text_step2 !== '' ? $text_step2 : 'Try it on' ); ?></span>
										</p>
										<div class="etryon-tryon-step-segments" aria-hidden="true">
											<span class="etryon-tryon-step-seg etryon-tryon-step-seg-1"></span>
											<span class="etryon-tryon-step-seg etryon-tryon-step-seg-2"></span>
										</div>
									</div>
									<div class="etryon-tryon-body etryon-tryon-body-main">
										<div class="etryon-tryon-upload-zone">
											<div class="etryon-tryon-preview-wrap">
												<div class="etryon-tryon-preview-inner">
													<div
														aria-hidden="true"
														style="
															width:min(280px,100%);
															height:380px;
															max-height:380px;
															aspect-ratio:280 / 380;
															border-radius:28px;
															border:1px solid color-mix(in srgb, var(--etryon-primary-bg) 18%, var(--etryon-border));
															background:radial-gradient(circle at 20% 15%, rgba(255,255,255,0.9), transparent 58%), linear-gradient(180deg, rgba(15,23,42,0.04), rgba(15,23,42,0.02)), var(--etryon-surface-raised);
															box-shadow:var(--etryon-shadow-sm);
														"
													></div>
												</div>
											</div>
											<div class="etryon-tryon-step2-actions" style="display:flex;">
												<button type="button" class="etryon-tryon-btn etryon-tryon-change-photo-btn" tabindex="-1">
													<span data-etryon-preview-text="changePhoto"><?php echo esc_html( $text_change_photo !== '' ? $text_change_photo : 'Change photo' ); ?></span>
												</button>
												<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-generate-btn" tabindex="-1">
													<span class="etryon-tryon-generate-btn-label" data-etryon-preview-text="tryOnNow"><?php echo esc_html( $text_generate_now_btn !== '' ? $text_generate_now_btn : 'Try it on now' ); ?></span>
												</button>
											</div>
										</div>
									</div>
									<div class="etryon-tryon-bottom-disclaimer">
										<hr class="etryon-tryon-bottom-divider" />
										<p class="etryon-tryon-disclaimer">
											<span class="etryon-tryon-disclaimer-text" data-etryon-preview-text="bottomTerms"><?php echo esc_html( $text_bottom_terms !== '' ? $text_bottom_terms : 'By using Virtual Try-On, you agree to our Terms of Service. Your photos are processed securely.' ); ?></span>
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="etryon-ts-preview-screen" data-etryon-ts-preview="generating">
							<div class="etryon-tryon-modal etryon-state-generating etryon-step2" aria-hidden="false" <?php echo $preview_style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<div class="etryon-tryon-modal-content" role="dialog" aria-modal="true" tabindex="-1">
									<div class="etryon-tryon-header etryon-tryon-header-main-full">
										<div class="etryon-tryon-header-titlebar">
											<div class="etryon-tryon-title" data-etryon-preview-text="modalTitle"><?php echo esc_html( $text_modal_title !== '' ? $text_modal_title : 'Virtual try-on' ); ?></div>
										</div>
										<button type="button" class="etryon-tryon-modal-close etryon-tryon-header-close" aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>" tabindex="-1">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"></path></svg>
										</button>
									</div>
									<div class="etryon-tryon-progress-wrap" style="display:block;">
										<div class="etryon-tryon-generating-hero" aria-hidden="true">
											<div class="etryon-tryon-generating-hero-bg" aria-hidden="true" style="display:none;"></div>
											<div class="etryon-tryon-generating-hero-rings" aria-hidden="true" style="display:none;">
												<div class="etryon-tryon-generating-ring etryon-tryon-generating-ring-1"></div>
												<div class="etryon-tryon-generating-ring etryon-tryon-generating-ring-2"></div>
											</div>
											<div class="etryon-tryon-generating-orb" aria-hidden="true">
												<div class="etryon-tryon-generating-orb-media" aria-hidden="true"></div>
											</div>
											<div class="etryon-tryon-generating-tag etryon-tryon-generating-tag-bottom" aria-hidden="true"></div>
										</div>
										<div class="etryon-tryon-progress-inner">
											<div class="etryon-tryon-progress-texts">
												<p class="etryon-tryon-progress-text" data-etryon-preview-text="generating"><?php echo esc_html( $text_generating !== '' ? $text_generating : 'Generating…' ); ?></p>
												<p class="etryon-tryon-progress-stage">Processing</p>
											</div>
										</div>
										<div class="etryon-tryon-progress-bar">
											<div class="etryon-tryon-progress-bar-inner" style="width:38%;"></div>
										</div>
										<div class="etryon-tryon-progress-meta">
											<span class="etryon-tryon-progress-meta-left">Processing</span>
											<span class="etryon-tryon-progress-meta-right"><span class="etryon-tryon-progress-percent">38%</span></span>
										</div>
										<p class="etryon-tryon-progress-subtext" data-etryon-preview-text="generatingHint" style="display:flex;width:fit-content;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-size:11px;padding-inline:18px;margin-inline:auto;max-width:100%;">
											<?php echo esc_html( $text_generating_hint !== '' ? $text_generating_hint : 'Usually 10–30 sec — your new look is on the way.' ); ?>
										</p>
										<hr class="etryon-tryon-progress-divider" aria-hidden="true" />
										<p class="etryon-tryon-progress-disclaimer" data-etryon-preview-text="aiDisclaimer"><?php echo esc_html( $text_ai_disclaimer !== '' ? $text_ai_disclaimer : 'AI can make mistakes. Please review results.' ); ?></p>
									</div>
									<div class="etryon-tryon-bottom-disclaimer">
										<hr class="etryon-tryon-bottom-divider" />
										<p class="etryon-tryon-disclaimer">
											<span class="etryon-tryon-disclaimer-text" data-etryon-preview-text="bottomTerms"><?php echo esc_html( $text_bottom_terms !== '' ? $text_bottom_terms : 'By using Virtual Try-On, you agree to our Terms of Service. Your photos are processed securely.' ); ?></span>
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="etryon-ts-preview-screen" data-etryon-ts-preview="result">
							<div class="etryon-tryon-modal etryon-view-result" aria-hidden="false" <?php echo $preview_style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<div class="etryon-tryon-modal-content" role="dialog" aria-modal="true" tabindex="-1">
									<div class="etryon-tryon-header etryon-tryon-header-main-full">
										<div class="etryon-tryon-header-titlebar">
											<div class="etryon-tryon-title" data-etryon-preview-text="modalTitle"><?php echo esc_html( $text_modal_title !== '' ? $text_modal_title : 'Virtual try-on' ); ?></div>
										</div>
										<button type="button" class="etryon-tryon-modal-close etryon-tryon-header-close" aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>" tabindex="-1">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"></path></svg>
										</button>
									</div>
									<div class="etryon-tryon-result-wrap" style="display:block;">
										<div class="etryon-tryon-result-inner">
											<div
												class="etryon-tryon-result-img"
												style="
													display:block;
													width:min(320px, 100%);
													height:320px;
													max-height:50vh;
													aspect-ratio:1 / 1;
													border-radius:28px;
													border:1px solid color-mix(in srgb, var(--etryon-primary-bg) 18%, var(--etryon-border));
													background:radial-gradient(circle at 20% 15%, rgba(255,255,255,0.9), transparent 58%), linear-gradient(180deg, rgba(15,23,42,0.04), rgba(15,23,42,0.02)), var(--etryon-surface-raised);
													box-shadow:var(--etryon-shadow-sm);
												"
												aria-hidden="true"
											></div>
											<div class="etryon-tryon-result-product-avatar" aria-hidden="true">
												<div
													class="etryon-tryon-result-product-avatar-img"
													style="
														width:64px;
														height:64px;
														border-radius:999px;
														border:1px solid rgba(255,255,255,0.28);
														background:radial-gradient(circle at 25% 22%, rgba(255,255,255,0.95), transparent 62%), rgba(15,23,42,0.22);
														box-shadow:0 10px 18px rgba(15,23,42,0.18);
													"
												></div>
											</div>
										</div>
										<div class="etryon-tryon-result-copy">
											<p class="etryon-tryon-result-title" data-etryon-preview-text="resultTitle"><?php echo esc_html( $text_result_title !== '' ? $text_result_title : 'LOOKS GREAT!' ); ?></p>
											<p class="etryon-tryon-result-subtitle" data-etryon-preview-text="resultSubtitle"><?php echo esc_html( $text_result_subtitle !== '' ? $text_result_subtitle : 'The outfit looks great on you! Ready to make it yours?' ); ?></p>
										</div>
										<div class="etryon-tryon-result-actions">
											<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-result-cta" tabindex="-1">
												<span class="etryon-tryon-result-btn-label" data-etryon-preview-text="addToCart"><?php echo esc_html( $text_add_to_cart !== '' ? $text_add_to_cart : 'Add to cart' ); ?></span>
											</button>
											<div class="etryon-tryon-result-secondary">
												<button type="button" class="etryon-tryon-btn etryon-tryon-result-secondary-btn" tabindex="-1">
													<span class="etryon-tryon-result-btn-label" data-etryon-preview-text="tryAgain"><?php echo esc_html( $text_regenerate_btn !== '' ? $text_regenerate_btn : 'Try again' ); ?></span>
												</button>
												<button type="button" class="etryon-tryon-btn etryon-tryon-result-secondary-btn" tabindex="-1">
													<span class="etryon-tryon-result-btn-label" data-etryon-preview-text="download"><?php echo esc_html( $text_download_btn !== '' ? $text_download_btn : 'Download image' ); ?></span>
												</button>
											</div>
										</div>

										<div class="etryon-tryon-cart-success-layer" aria-hidden="true" style="display:block;position:relative;inset:auto;padding-top:14px;">
											<div class="etryon-tryon-cart-success-panel" style="position:relative;inset:auto;transform:none;box-shadow:none;">
												<p class="etryon-tryon-cart-success-message" data-etryon-preview-text="cartSuccess"><?php echo esc_html( $text_cart_success !== '' ? $text_cart_success : 'Added to cart successfully.' ); ?></p>
												<div class="etryon-tryon-cart-success-buttons">
													<button type="button" class="etryon-tryon-btn etryon-tryon-result-secondary-btn" tabindex="-1">
														<span data-etryon-preview-text="continueShopping"><?php echo esc_html( $text_continue_shopping !== '' ? $text_continue_shopping : 'Continue shopping' ); ?></span>
													</button>
													<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-result-post-primary" tabindex="-1">
														<span data-etryon-preview-text="viewCart"><?php echo esc_html( $text_view_cart !== '' ? $text_view_cart : 'View cart' ); ?></span>
													</button>
												</div>
											</div>
										</div>
									</div>
									<div class="etryon-tryon-bottom-disclaimer">
										<hr class="etryon-tryon-bottom-divider" />
										<p class="etryon-tryon-disclaimer">
											<span class="etryon-tryon-disclaimer-text" data-etryon-preview-text="bottomTerms"><?php echo esc_html( $text_bottom_terms !== '' ? $text_bottom_terms : 'By using Virtual Try-On, you agree to our Terms of Service. Your photos are processed securely.' ); ?></span>
										</p>
									</div>
								</div>
							</div>
						</div>

						<div class="etryon-ts-preview-screen" data-etryon-ts-preview="history">
							<div class="etryon-tryon-modal etryon-view-history" aria-hidden="false" <?php echo $preview_style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<div class="etryon-tryon-modal-content" role="dialog" aria-modal="true" tabindex="-1">
									<div class="etryon-tryon-header etryon-tryon-header-main-full">
										<div class="etryon-tryon-header-titlebar">
											<div class="etryon-tryon-title" data-etryon-preview-text="historyTitle"><?php echo esc_html( $text_history_title !== '' ? $text_history_title : 'Your try-ons' ); ?></div>
										</div>
										<button type="button" class="etryon-tryon-modal-close etryon-tryon-header-close" aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>" tabindex="-1">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"></path></svg>
										</button>
									</div>
									<div class="etryon-tryon-body etryon-tryon-body-history">
										<div class="etryon-tryon-history-list">
											<?php for ( $i = 0; $i < 4; $i++ ) : ?>
												<button type="button" class="etryon-tryon-history-item" tabindex="-1" aria-label="<?php esc_attr_e( 'History item', 'etryon-virtual-try-on' ); ?>">
													<div
														aria-hidden="true"
														style="
															width:100%;
															aspect-ratio:3 / 4;
															border-radius:calc(var(--etryon-radius-md) - 2px);
															border:1px solid rgba(255,255,255,0.28);
															background:radial-gradient(circle at 20% 15%, rgba(255,255,255,0.9), transparent 58%), linear-gradient(180deg, rgba(15,23,42,0.06), rgba(15,23,42,0.02)), var(--etryon-surface-raised);
														"
													></div>
												</button>
											<?php endfor; ?>
										</div>
										<div class="etryon-tryon-history-pager" aria-hidden="true">
											<button type="button" class="etryon-tryon-btn etryon-tryon-history-prev" tabindex="-1">
												<span data-etryon-preview-text="previous"><?php echo esc_html( $text_previous !== '' ? $text_previous : 'Previous' ); ?></span>
											</button>
											<div class="etryon-tryon-history-page">1 / 2</div>
											<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-history-next" tabindex="-1">
												<span data-etryon-preview-text="next"><?php echo esc_html( $text_next !== '' ? $text_next : 'Next' ); ?></span>
											</button>
										</div>
									</div>
									<div class="etryon-tryon-bottom-disclaimer">
										<hr class="etryon-tryon-bottom-divider" />
										<p class="etryon-tryon-disclaimer">
											<span class="etryon-tryon-disclaimer-text" data-etryon-preview-text="bottomTerms"><?php echo esc_html( $text_bottom_terms !== '' ? $text_bottom_terms : 'By using Virtual Try-On, you agree to our Terms of Service. Your photos are processed securely.' ); ?></span>
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<?php if ( ! empty( $etryon_show_ts_onboarding ) ) : ?>
				<div class="etryon-ts-onboarding" id="etryon-ts-onboarding" hidden data-etryon-ts-onboarding="1" role="dialog" aria-modal="true" aria-labelledby="etryon-ts-onboarding-title">
					<div class="etryon-ts-onboarding__backdrop" data-etryon-ts-onboarding-dismiss tabindex="-1"></div>
					<div class="etryon-ts-onboarding__panel">
						<h2 class="etryon-ts-onboarding__title" id="etryon-ts-onboarding-title"><?php esc_html_e( 'Sync preview with your storefront', 'etryon-virtual-try-on' ); ?></h2>
						<p class="etryon-ts-onboarding__text"><?php esc_html_e( 'Your product page automatically matches your theme styles. Capture those styles once so the preview here looks the same. If you change your theme later, capture again.', 'etryon-virtual-try-on' ); ?></p>
						<p class="etryon-ts-onboarding__actions">
							<a class="etryon-admin-btn etryon-admin-btn--primary" href="<?php echo esc_url( $etryon_theme_capture_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open product page to capture', 'etryon-virtual-try-on' ); ?></a>
							<button type="button" class="etryon-admin-btn" data-etryon-ts-onboarding-dismiss><?php esc_html_e( 'Close', 'etryon-virtual-try-on' ); ?></button>
						</p>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals ?>
