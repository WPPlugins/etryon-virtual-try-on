<?php
/**
 * Images and storage: upload format, max size, recent uploads, retention days.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Admin view template variables.
?>
<div class="wrap etryon-admin-page">
	<div class="etryon-admin-shell">
		<?php $wizard_done = (int) get_option( 'etryon_wizard_done', 0 ); ?>
		<div class="etryon-admin-hero">
			<div>
				<p class="etryon-admin-hero__eyebrow"><?php esc_html_e( 'Storage', 'etryon-virtual-try-on' ); ?></p>
				<h1><?php esc_html_e( 'Images & Storage', 'etryon-virtual-try-on' ); ?></h1>
				<p class="etryon-admin-hero__desc"><?php esc_html_e( 'Set upload limits, retention, and customer convenience options.', 'etryon-virtual-try-on' ); ?></p>
			</div>
			<div class="etryon-admin-badges">
				<span class="etryon-admin-badge"><?php esc_html_e( 'PHP upload max', 'etryon-virtual-try-on' ); ?> <strong><?php echo esc_html( size_format( $php_upload_max ) ); ?></strong></span>
			</div>
		</div>

		<nav class="etryon-admin-nav" aria-label="<?php esc_attr_e( 'Etryon admin pages', 'etryon-virtual-try-on' ); ?>">
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-dashboard' ) ); ?>"><?php esc_html_e( 'Dashboard', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-generation' ) ); ?>"><?php esc_html_e( 'Generation settings', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-text-styles' ) ); ?>"><?php esc_html_e( 'Text & Styles', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item is-active" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-storage' ) ); ?>"><?php esc_html_e( 'Images & Storage', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-marketing' ) ); ?>"><?php esc_html_e( 'Marketing', 'etryon-virtual-try-on' ); ?></a>
			<?php if ( ! $wizard_done ) : ?>
				<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-wizard' ) ); ?>"><?php esc_html_e( 'Setup', 'etryon-virtual-try-on' ); ?></a>
			<?php endif; ?>
		</nav>
		<?php if ( ! empty( $etryon_show_settings_saved_notice ) ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Settings saved successfully.', 'etryon-virtual-try-on' ); ?></p>
			</div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'etryon_storage' ); ?>
			<div class="etryon-admin-grid etryon-admin-grid--2">
				<section class="etryon-admin-card">
					<div class="etryon-admin-card__head">
						<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Upload policy', 'etryon-virtual-try-on' ); ?></h2>
						<p class="etryon-admin-card__desc"><?php esc_html_e( 'Define allowed formats and size limits for uploads.', 'etryon-virtual-try-on' ); ?></p>
					</div>
					<div class="etryon-admin-card__body">
						<div class="etryon-admin-fields">
							<div class="etryon-admin-field">
								<label class="etryon-admin-field__label" for="etryon_upload_allowed_types"><?php esc_html_e( 'Allowed upload formats', 'etryon-virtual-try-on' ); ?></label>
								<input class="etryon-admin-input" type="text" id="etryon_upload_allowed_types" name="etryon_upload_allowed_types" value="<?php echo esc_attr( $allowed_types ); ?>" />
								<p class="etryon-admin-field__hint"><?php esc_html_e( 'Comma-separated list, e.g. jpg,jpeg,png,webp', 'etryon-virtual-try-on' ); ?></p>
							</div>
							<div class="etryon-admin-field">
								<label class="etryon-admin-field__label" for="etryon_upload_max_bytes"><?php esc_html_e( 'Max file size (bytes)', 'etryon-virtual-try-on' ); ?></label>
								<input class="etryon-admin-input" type="number" id="etryon_upload_max_bytes" name="etryon_upload_max_bytes" value="<?php echo esc_attr( (string) $max_bytes ); ?>" min="1048576" step="1048576" />
								<p class="etryon-admin-field__hint">
									<?php
									printf(
										/* translators: %s: PHP upload_max_filesize value. */
										esc_html__( 'Detected server upload limit: %s', 'etryon-virtual-try-on' ),
										esc_html( size_format( $php_upload_max ) )
									);
									?>
								</p>
							</div>
						</div>
					</div>
				</section>

				<section class="etryon-admin-card">
					<div class="etryon-admin-card__head">
						<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Retention & convenience', 'etryon-virtual-try-on' ); ?></h2>
						<p class="etryon-admin-card__desc"><?php esc_html_e( 'Control retention and optional customer shortcuts.', 'etryon-virtual-try-on' ); ?></p>
					</div>
					<div class="etryon-admin-card__body">
						<div class="etryon-admin-fields">
							<div class="etryon-admin-switch <?php echo 1 === (int) $recent_enabled ? 'is-active' : ''; ?>" data-etryon-switch>
								<div class="etryon-admin-switch__meta">
									<div class="etryon-admin-switch__label"><?php esc_html_e( 'Recent uploads', 'etryon-virtual-try-on' ); ?></div>
									<div class="etryon-admin-switch__hint"><?php esc_html_e( 'Show a recent-photo shortcut in the storefront modal.', 'etryon-virtual-try-on' ); ?></div>
								</div>
								<input class="etryon-admin-hidden-input" type="hidden" name="etryon_recent_uploads_enabled" value="<?php echo 1 === (int) $recent_enabled ? '1' : '0'; ?>" data-etryon-switch-input />
								<button class="etryon-admin-switch__button" type="button" role="switch" aria-checked="<?php echo 1 === (int) $recent_enabled ? 'true' : 'false'; ?>" data-etryon-switch-button></button>
							</div>

							<div class="etryon-admin-field">
								<label class="etryon-admin-field__label" for="etryon_upload_retention_days"><?php esc_html_e( 'Upload retention', 'etryon-virtual-try-on' ); ?></label>
								<div class="etryon-admin-select" data-etryon-select>
									<input class="etryon-admin-hidden-input" type="hidden" id="etryon_upload_retention_days" name="etryon_upload_retention_days" value="<?php echo esc_attr( $upload_days ); ?>" data-etryon-select-input />
									<button class="etryon-admin-select__trigger" type="button" data-etryon-select-trigger aria-expanded="false">
										<span data-etryon-select-label>
											<?php
											$upload_retention_labels = array(
												'0'  => __( 'Do not save', 'etryon-virtual-try-on' ),
												'7'  => __( '7 days', 'etryon-virtual-try-on' ),
												'14' => __( '14 days', 'etryon-virtual-try-on' ),
												'30' => __( '30 days', 'etryon-virtual-try-on' ),
												'-1' => __( 'Forever', 'etryon-virtual-try-on' ),
											);
											echo esc_html( $upload_retention_labels[ $upload_days ] ?? $upload_days );
											?>
										</span>
										<span class="etryon-admin-select__caret" aria-hidden="true"></span>
									</button>
									<div class="etryon-admin-select__menu" role="listbox">
										<?php foreach ( $upload_retention_labels as $value => $label ) : ?>
											<button class="etryon-admin-select__option <?php echo $upload_days === $value ? 'is-selected' : ''; ?>" type="button" data-etryon-select-option data-value="<?php echo esc_attr( $value ); ?>" aria-selected="<?php echo $upload_days === $value ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
										<?php endforeach; ?>
									</div>
								</div>
								<p class="etryon-admin-field__hint"><?php esc_html_e( 'Shopper uploads are stored on Etryon cloud (14-day retention by default). This control applies to legacy local upload records only.', 'etryon-virtual-try-on' ); ?></p>
							</div>

							<div class="etryon-admin-field">
								<label class="etryon-admin-field__label" for="etryon_generated_retention_days"><?php esc_html_e( 'Generated image retention', 'etryon-virtual-try-on' ); ?></label>
								<div class="etryon-admin-select" data-etryon-select>
									<input class="etryon-admin-hidden-input" type="hidden" id="etryon_generated_retention_days" name="etryon_generated_retention_days" value="<?php echo esc_attr( $generated_days ); ?>" data-etryon-select-input />
									<button class="etryon-admin-select__trigger" type="button" data-etryon-select-trigger aria-expanded="false">
										<span data-etryon-select-label>
											<?php
											$generated_retention_labels = array(
												'3'  => __( '3 days', 'etryon-virtual-try-on' ),
												'7'  => __( '7 days', 'etryon-virtual-try-on' ),
												'14' => __( '14 days', 'etryon-virtual-try-on' ),
												'30' => __( '30 days', 'etryon-virtual-try-on' ),
												'-1' => __( 'Forever', 'etryon-virtual-try-on' ),
											);
											echo esc_html( $generated_retention_labels[ $generated_days ] ?? $generated_days );
											?>
										</span>
										<span class="etryon-admin-select__caret" aria-hidden="true"></span>
									</button>
									<div class="etryon-admin-select__menu" role="listbox">
										<?php foreach ( $generated_retention_labels as $value => $label ) : ?>
											<button class="etryon-admin-select__option <?php echo $generated_days === $value ? 'is-selected' : ''; ?>" type="button" data-etryon-select-option data-value="<?php echo esc_attr( $value ); ?>" aria-selected="<?php echo $generated_days === $value ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
										<?php endforeach; ?>
									</div>
								</div>
								<p class="etryon-admin-field__hint"><?php esc_html_e( 'Generated images are kept up to the selected period, then file access is cleared.', 'etryon-virtual-try-on' ); ?></p>
							</div>
						</div>
					</div>
				</section>
			</div>

			<div class="etryon-admin-submit">
				<?php submit_button( __( 'Save settings', 'etryon-virtual-try-on' ), 'primary', 'submit', false ); ?>
			</div>
		</form>

		<section class="etryon-admin-card etryon-admin-card--soft etryon-admin-info-card" aria-labelledby="etryon-uninstall-data-heading">
			<div class="etryon-admin-card__head">
				<h2 id="etryon-uninstall-data-heading" class="etryon-admin-card__title"><?php esc_html_e( 'Before you uninstall', 'etryon-virtual-try-on' ); ?></h2>
				<p class="etryon-admin-card__desc"><?php esc_html_e( 'What happens to try-on settings and history when you remove this plugin.', 'etryon-virtual-try-on' ); ?></p>
			</div>
			<div class="etryon-admin-card__body">
				<p class="etryon-admin-info-lead">
					<?php esc_html_e( 'By default, deleting this plugin from Plugins does not remove your settings or try-on history. That helps if you reinstall later or removed it by mistake.', 'etryon-virtual-try-on' ); ?>
				</p>
				<p class="etryon-admin-info-lead etryon-admin-info-lead--label">
					<strong><?php esc_html_e( 'Remove all plugin data on uninstall (optional)', 'etryon-virtual-try-on' ); ?></strong>
				</p>
				<p class="etryon-admin-info-lead">
					<?php esc_html_e( 'Add the line below to your site\'s wp-config.php file, then delete the plugin from Plugins.', 'etryon-virtual-try-on' ); ?>
				</p>
				<p class="etryon-admin-code-line"><code>define( 'ETRYON_TRYON_PURGE_DATA_ON_UNINSTALL', true );</code></p>
				<p class="etryon-admin-info-note">
					<?php esc_html_e( 'This removes plugin settings and try-on records. Files already in the Media Library are not bulk-deleted.', 'etryon-virtual-try-on' ); ?>
				</p>
			</div>
		</section>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals ?>
