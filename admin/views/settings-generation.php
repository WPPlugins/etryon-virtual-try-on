<?php
/**
 * Generation settings: aspect ratio, background, beauty.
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
				<p class="etryon-admin-hero__eyebrow"><?php esc_html_e( 'Generation', 'etryon-virtual-try-on' ); ?></p>
				<h1><?php esc_html_e( 'Generation settings', 'etryon-virtual-try-on' ); ?></h1>
				<p class="etryon-admin-hero__desc"><?php esc_html_e( 'Configure generation parameters and availability.', 'etryon-virtual-try-on' ); ?></p>
			</div>
		</div>

		<nav class="etryon-admin-nav" aria-label="<?php esc_attr_e( 'Etryon admin pages', 'etryon-virtual-try-on' ); ?>">
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-dashboard' ) ); ?>"><?php esc_html_e( 'Dashboard', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item is-active" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-generation' ) ); ?>"><?php esc_html_e( 'Generation settings', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-text-styles' ) ); ?>"><?php esc_html_e( 'Text & Styles', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-storage' ) ); ?>"><?php esc_html_e( 'Images & Storage', 'etryon-virtual-try-on' ); ?></a>
			<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-marketing' ) ); ?>"><?php esc_html_e( 'Marketing', 'etryon-virtual-try-on' ); ?></a>
			<?php if ( ! $wizard_done ) : ?>
				<a class="etryon-admin-nav__item" href="<?php echo esc_url( admin_url( 'admin.php?page=etryon-wizard' ) ); ?>"><?php esc_html_e( 'Setup', 'etryon-virtual-try-on' ); ?></a>
			<?php endif; ?>
		</nav>
		<?php $show_saved_notice = ! empty( $etryon_show_settings_saved_notice ); ?>
		<?php if ( $show_saved_notice ) : ?>
			<div class="notice notice-success is-dismissible etryon-admin-auto-hide" data-etryon-auto-hide="1" style="margin: 0 0 16px 0;">
				<p><?php esc_html_e( 'Settings saved successfully.', 'etryon-virtual-try-on' ); ?></p>
			</div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'etryon_generation_availability' ); ?>
			<section class="etryon-admin-card">
				<div class="etryon-admin-card__head">
					<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Product availability', 'etryon-virtual-try-on' ); ?></h2>
					<p class="etryon-admin-card__desc"><?php esc_html_e( 'Select where the try-on button is enabled.', 'etryon-virtual-try-on' ); ?></p>
				</div>
				<div class="etryon-admin-card__body">
					<div class="etryon-admin-fields">
						<div class="etryon-admin-field">
							<label class="etryon-admin-field__label" for="etryon_product_scope"><?php esc_html_e( 'Availability scope', 'etryon-virtual-try-on' ); ?></label>
							<div class="etryon-admin-select" data-etryon-select>
								<input class="etryon-admin-hidden-input" type="hidden" id="etryon_product_scope" name="etryon_product_scope" value="<?php echo esc_attr( $product_scope ); ?>" data-etryon-select-input data-etryon-toggle-source="etryon-product-scope" />
								<button class="etryon-admin-select__trigger" type="button" data-etryon-select-trigger aria-expanded="false">
									<span data-etryon-select-label><?php echo esc_html( $scope_options[ $product_scope ] ?? $product_scope ); ?></span>
									<span class="etryon-admin-select__caret" aria-hidden="true"></span>
								</button>
								<div class="etryon-admin-select__menu" role="listbox">
									<?php foreach ( $scope_options as $val => $label ) : ?>
										<button class="etryon-admin-select__option <?php echo $product_scope === $val ? 'is-selected' : ''; ?>" type="button" data-etryon-select-option data-value="<?php echo esc_attr( $val ); ?>" aria-selected="<?php echo $product_scope === $val ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
									<?php endforeach; ?>
								</div>
							</div>
							<p class="etryon-admin-field__hint"><?php esc_html_e( 'Choose one scope. Intimate apparel, swimwear, and similarly revealing categories are not recommended—they are more likely to be rejected by the image model\'s policies, which can cause generation failures.', 'etryon-virtual-try-on' ); ?></p>
						</div>

						<div class="etryon-admin-section-stack" data-etryon-toggle-target="etryon-product-scope" data-etryon-toggle-value="category" <?php echo $product_scope === 'category' ? '' : 'hidden'; ?>>
							<div class="etryon-admin-field">
								<label class="etryon-admin-field__label"><?php esc_html_e( 'Enabled categories', 'etryon-virtual-try-on' ); ?></label>
								<p class="etryon-admin-field__hint"><?php esc_html_e( 'Select categories to enable try-on.', 'etryon-virtual-try-on' ); ?></p>
								<?php if ( empty( $product_categories ) ) : ?>
									<p class="etryon-admin-empty"><?php esc_html_e( 'No product categories found yet.', 'etryon-virtual-try-on' ); ?></p>
								<?php else : ?>
									<input class="etryon-admin-hidden-input" type="hidden" name="etryon_enabled_category_ids[]" value="0" />
									<div class="etryon-admin-choice-grid">
										<?php foreach ( $product_categories as $category ) : ?>
											<label class="etryon-admin-choice-card">
												<input type="checkbox" name="etryon_enabled_category_ids[]" value="<?php echo esc_attr( (string) $category->term_id ); ?>" <?php checked( in_array( (int) $category->term_id, $enabled_category_ids, true ) ); ?> />
												<span class="etryon-admin-choice-card__body">
													<span class="etryon-admin-choice-card__indicator" aria-hidden="true"></span>
													<span class="etryon-admin-choice-card__content">
														<span class="etryon-admin-choice-card__title"><?php echo esc_html( $category->name ); ?></span>
														<span class="etryon-admin-choice-card__meta">
															<?php
															printf(
																/* translators: %d: number of products in the category. */
																esc_html__( '%d products', 'etryon-virtual-try-on' ),
																(int) $category->count
															);
															?>
														</span>
													</span>
												</span>
											</label>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>

						<div class="etryon-admin-section-stack" data-etryon-toggle-target="etryon-product-scope" data-etryon-toggle-value="product" <?php echo $product_scope === 'product' ? '' : 'hidden'; ?>>
							<div class="etryon-admin-field">
								<label class="etryon-admin-field__label"><?php esc_html_e( 'Enabled products', 'etryon-virtual-try-on' ); ?></label>
								<p class="etryon-admin-field__hint"><?php esc_html_e( 'Select products to enable try-on.', 'etryon-virtual-try-on' ); ?></p>
								<?php if ( empty( $products_for_settings ) ) : ?>
									<p class="etryon-admin-empty"><?php esc_html_e( 'No published products found.', 'etryon-virtual-try-on' ); ?></p>
								<?php else : ?>
									<input class="etryon-admin-hidden-input" type="hidden" name="etryon_enabled_product_ids[]" value="0" />
									<div class="etryon-admin-choice-grid">
										<?php foreach ( $products_for_settings as $product_item ) : ?>
											<label class="etryon-admin-choice-card">
												<input type="checkbox" name="etryon_enabled_product_ids[]" value="<?php echo esc_attr( (string) $product_item['id'] ); ?>" <?php checked( in_array( (int) $product_item['id'], $enabled_product_ids, true ) ); ?> />
												<span class="etryon-admin-choice-card__body">
													<span class="etryon-admin-choice-card__indicator" aria-hidden="true"></span>
													<span class="etryon-admin-choice-card__content">
														<span class="etryon-admin-choice-card__title"><?php echo esc_html( $product_item['title'] ); ?></span>
														<span class="etryon-admin-choice-card__meta">#<?php echo esc_html( (string) $product_item['id'] ); ?></span>
													</span>
												</span>
											</label>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
					<div class="etryon-admin-submit">
						<?php submit_button( __( 'Save availability', 'etryon-virtual-try-on' ), 'primary', 'submit_availability', false ); ?>
					</div>
				</div>
			</section>
		</form>

		<form method="post" action="options.php" style="margin-top:20px;">
			<?php settings_fields( 'etryon_generation_limits' ); ?>
			<section class="etryon-admin-card">
				<div class="etryon-admin-card__head">
					<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Daily limits', 'etryon-virtual-try-on' ); ?></h2>
					<p class="etryon-admin-card__desc"><?php esc_html_e( 'Limit how many try-ons a shopper can generate per day.', 'etryon-virtual-try-on' ); ?></p>
				</div>
				<div class="etryon-admin-card__body">
					<div class="etryon-admin-fields">
						<div class="etryon-admin-field">
							<div class="etryon-admin-switch <?php echo 1 === (int) $daily_limit_enabled ? 'is-active' : ''; ?>" data-etryon-switch>
								<div class="etryon-admin-switch__meta">
									<div class="etryon-admin-switch__label"><?php esc_html_e( 'Enable daily limit', 'etryon-virtual-try-on' ); ?></div>
									<div class="etryon-admin-switch__hint"><?php esc_html_e( 'Applies per shopper per calendar day. Guests are identified by the browser session.', 'etryon-virtual-try-on' ); ?></div>
								</div>
								<input class="etryon-admin-hidden-input" type="hidden" name="etryon_daily_limit_enabled" value="<?php echo 1 === (int) $daily_limit_enabled ? '1' : '0'; ?>" data-etryon-switch-input data-etryon-toggle-source="etryon-daily-limit" />
								<button class="etryon-admin-switch__button" type="button" role="switch" aria-checked="<?php echo 1 === (int) $daily_limit_enabled ? 'true' : 'false'; ?>" data-etryon-switch-button></button>
							</div>
						</div>

						<div class="etryon-admin-field" data-etryon-toggle-target="etryon-daily-limit" data-etryon-toggle-value="1" <?php echo 1 === (int) $daily_limit_enabled ? '' : 'hidden'; ?>>
							<label class="etryon-admin-field__label" for="etryon_daily_limit_guest"><?php esc_html_e( 'Daily try-on limit (guests)', 'etryon-virtual-try-on' ); ?></label>
							<input class="etryon-admin-input" type="number" min="1" step="1" inputmode="numeric" id="etryon_daily_limit_guest" name="etryon_daily_limit_guest" value="<?php echo esc_attr( $daily_limit_guest ); ?>" placeholder="<?php echo esc_attr( 'e.g. 3' ); ?>" />
							<p class="etryon-admin-field__hint"><?php esc_html_e( 'Leave empty for no limit.', 'etryon-virtual-try-on' ); ?></p>
						</div>

						<div class="etryon-admin-field" data-etryon-toggle-target="etryon-daily-limit" data-etryon-toggle-value="1" <?php echo 1 === (int) $daily_limit_enabled ? '' : 'hidden'; ?>>
							<label class="etryon-admin-field__label" for="etryon_daily_limit_user"><?php esc_html_e( 'Daily try-on limit (logged-in users)', 'etryon-virtual-try-on' ); ?></label>
							<input class="etryon-admin-input" type="number" min="1" step="1" inputmode="numeric" id="etryon_daily_limit_user" name="etryon_daily_limit_user" value="<?php echo esc_attr( $daily_limit_user ); ?>" placeholder="<?php echo esc_attr( 'e.g. 10' ); ?>" />
							<p class="etryon-admin-field__hint"><?php esc_html_e( 'Leave empty for no limit.', 'etryon-virtual-try-on' ); ?></p>
						</div>
					</div>
					<div class="etryon-admin-submit">
						<?php submit_button( __( 'Save daily limits', 'etryon-virtual-try-on' ), 'primary', 'submit_daily_limits', false ); ?>
					</div>
				</div>
			</section>
		</form>

		<form method="post" action="options.php" style="margin-top:20px;">
			<?php settings_fields( 'etryon_generation_output' ); ?>
			<section class="etryon-admin-card">
				<div class="etryon-admin-card__head">
					<h2 class="etryon-admin-card__title"><?php esc_html_e( 'Output controls', 'etryon-virtual-try-on' ); ?></h2>
					<p class="etryon-admin-card__desc"><?php esc_html_e( 'Define output framing and scene behavior.', 'etryon-virtual-try-on' ); ?></p>
				</div>
				<div class="etryon-admin-card__body">
					<div class="etryon-admin-fields">
						<div class="etryon-admin-field">
							<h3 class="etryon-admin-vip-block__title" style="font-size:15px;margin:0 0 6px;"><?php esc_html_e( 'Image aspect ratio', 'etryon-virtual-try-on' ); ?></h3>
							<div class="etryon-admin-select etryon-admin-bg-select" data-etryon-select>
								<input class="etryon-admin-hidden-input" type="hidden" id="etryon_aspect_ratio" name="etryon_aspect_ratio" value="<?php echo esc_attr( $aspect_ratio ); ?>" data-etryon-select-input />
								<button class="etryon-admin-select__trigger" type="button" data-etryon-select-trigger aria-expanded="false">
									<span data-etryon-select-label><?php echo esc_html( $aspect_options[ $aspect_ratio ] ?? $aspect_ratio ); ?></span>
									<span class="etryon-admin-select__caret" aria-hidden="true"></span>
								</button>
								<div class="etryon-admin-select__menu" role="listbox">
									<?php foreach ( $aspect_options as $val => $label ) : ?>
										<button class="etryon-admin-select__option <?php echo $aspect_ratio === $val ? 'is-selected' : ''; ?>" type="button" data-etryon-select-option data-value="<?php echo esc_attr( $val ); ?>" aria-selected="<?php echo $aspect_ratio === $val ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
									<?php endforeach; ?>
								</div>
							</div>
							<p class="etryon-admin-field__hint"><?php esc_html_e( 'Select the default framing for generated images.', 'etryon-virtual-try-on' ); ?></p>
						</div>

						<div class="etryon-admin-vip-block">
							<div class="etryon-admin-vip-block__head">
								<div class="etryon-admin-vip-block__title-wrap">
									<h3 class="etryon-admin-vip-block__title"><?php esc_html_e( 'Background scene', 'etryon-virtual-try-on' ); ?></h3>
									<p class="etryon-admin-field__hint">
										<?php esc_html_e( 'Background changes can affect face consistency. Multiple selection is supported, and each generation will randomly use one selected background.', 'etryon-virtual-try-on' ); ?>
									</p>
								</div>
							</div>
							<?php
							$keep_label = __( 'Keep Original Background', 'etryon-virtual-try-on' );
							$keep_key   = null;
							foreach ( array( 'keep', 'product' ) as $candidate_key ) {
								if ( isset( $bg_options_data[ $candidate_key ] ) ) {
									$keep_key = $candidate_key;
									break;
								}
							}
							if ( null === $keep_key ) {
								foreach ( $bg_options_data as $k => $meta ) {
									if ( isset( $meta['label'] ) && (string) $meta['label'] === (string) $keep_label ) {
										$keep_key = $k;
										break;
									}
								}
							}
							if ( null === $keep_key ) {
								$keep_key = array_key_first( $bg_options_data );
							}

							$vip_selected_keys = isset( $vip_background_keys ) && is_array( $vip_background_keys ) ? $vip_background_keys : array();
							if ( empty( $vip_selected_keys ) ) {
								$vip_selected_keys = array( $keep_key );
							}
							$vip_selected_set = array_flip( $vip_selected_keys );
							?>
							<div class="etryon-admin-bg-grid" role="group" aria-label="<?php echo esc_attr__( 'Background selection', 'etryon-virtual-try-on' ); ?>">
								<?php foreach ( $bg_options_data as $val => $meta ) : ?>
									<?php
									$is_selected = isset( $vip_selected_set[ $val ] );
									$label       = isset( $meta['label'] ) ? (string) $meta['label'] : (string) $val;
									$preview     = isset( $meta['preview'] ) ? (string) $meta['preview'] : '';
									?>
									<label class="etryon-admin-bg-card <?php echo $is_selected ? 'is-selected is-checked' : ''; ?>">
										<input
											type="checkbox"
											name="etryon_vip_background_keys[]"
											value="<?php echo esc_attr( $val ); ?>"
											<?php checked( $is_selected ); ?>
										/>
										<?php if ( $preview ) : ?>
											<img class="etryon-admin-bg-card__preview" src="<?php echo esc_url( $preview ); ?>" alt="" aria-hidden="true" />
										<?php else : ?>
											<div class="etryon-admin-bg-card__preview etryon-admin-bg-card__preview--placeholder" aria-hidden="true"></div>
										<?php endif; ?>
										<span class="etryon-admin-bg-card__check" aria-hidden="true">√</span>
										<div class="etryon-admin-bg-card__label"><?php echo esc_html( $label ); ?></div>
									</label>
								<?php endforeach; ?>
							</div>

							<div class="etryon-admin-rule-panel">
								<?php $category_background_rules_enabled = ! empty( $background_category_rules ); ?>
								<div class="etryon-admin-switch <?php echo $category_background_rules_enabled ? 'is-active' : ''; ?>" data-etryon-switch>
									<div class="etryon-admin-switch__meta">
										<div class="etryon-admin-switch__label"><?php esc_html_e( 'Category-specific backgrounds', 'etryon-virtual-try-on' ); ?></div>
										<div class="etryon-admin-switch__hint"><?php esc_html_e( 'Optional. A matching product category overrides the global background pool. Multiple selected backgrounds are randomized.', 'etryon-virtual-try-on' ); ?></div>
									</div>
									<input class="etryon-admin-hidden-input" type="hidden" value="<?php echo $category_background_rules_enabled ? '1' : '0'; ?>" data-etryon-switch-input data-etryon-toggle-source="etryon-category-background-rules" />
									<button class="etryon-admin-switch__button" type="button" role="switch" aria-checked="<?php echo $category_background_rules_enabled ? 'true' : 'false'; ?>" data-etryon-switch-button></button>
								</div>
								<input class="etryon-admin-hidden-input" type="hidden" name="etryon_background_category_rules[0][]" value="" />
								<div data-etryon-toggle-target="etryon-category-background-rules" data-etryon-toggle-value="1" <?php echo $category_background_rules_enabled ? '' : 'hidden'; ?>>
									<?php if ( empty( $product_categories ) ) : ?>
										<p class="etryon-admin-empty"><?php esc_html_e( 'No product categories found yet.', 'etryon-virtual-try-on' ); ?></p>
									<?php else : ?>
										<div class="etryon-admin-rule-list">
											<?php foreach ( $product_categories as $category ) : ?>
												<?php
												$category_id = (int) $category->term_id;
												$rule_keys   = isset( $background_category_rules[ (string) $category_id ] ) ? (array) $background_category_rules[ (string) $category_id ] : array();
												$rule_set    = array_flip( $rule_keys );
												?>
												<div class="etryon-admin-bg-rule">
													<div class="etryon-admin-bg-rule__target">
														<strong><?php echo esc_html( $category->name ); ?></strong>
														<span>#<?php echo esc_html( (string) $category_id ); ?></span>
													</div>
													<div class="etryon-admin-bg-rule__choices">
														<?php foreach ( $bg_options_data as $val => $meta ) : ?>
															<?php
															$label       = isset( $meta['label'] ) ? (string) $meta['label'] : (string) $val;
															$is_selected = isset( $rule_set[ $val ] );
															?>
															<label class="etryon-admin-bg-chip <?php echo $is_selected ? 'is-selected' : ''; ?>">
																<input type="checkbox" name="etryon_background_category_rules[<?php echo esc_attr( (string) $category_id ); ?>][]" value="<?php echo esc_attr( $val ); ?>" <?php checked( $is_selected ); ?> />
																<span><?php echo esc_html( $label ); ?></span>
															</label>
														<?php endforeach; ?>
													</div>
												</div>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
								</div>
							</div>

							<div class="etryon-admin-rule-panel">
								<?php $product_background_rules_enabled = ! empty( $background_product_rules ); ?>
								<div class="etryon-admin-switch <?php echo $product_background_rules_enabled ? 'is-active' : ''; ?>" data-etryon-switch>
									<div class="etryon-admin-switch__meta">
										<div class="etryon-admin-switch__label"><?php esc_html_e( 'Product-specific backgrounds', 'etryon-virtual-try-on' ); ?></div>
										<div class="etryon-admin-switch__hint"><?php esc_html_e( 'Highest priority. Product rules override category rules and the global background pool.', 'etryon-virtual-try-on' ); ?></div>
									</div>
									<input class="etryon-admin-hidden-input" type="hidden" value="<?php echo $product_background_rules_enabled ? '1' : '0'; ?>" data-etryon-switch-input data-etryon-toggle-source="etryon-product-background-rules" />
									<button class="etryon-admin-switch__button" type="button" role="switch" aria-checked="<?php echo $product_background_rules_enabled ? 'true' : 'false'; ?>" data-etryon-switch-button></button>
								</div>
								<input class="etryon-admin-hidden-input" type="hidden" name="etryon_background_product_rules[0][]" value="" />
								<div data-etryon-toggle-target="etryon-product-background-rules" data-etryon-toggle-value="1" <?php echo $product_background_rules_enabled ? '' : 'hidden'; ?>>
									<?php if ( empty( $products_for_settings ) ) : ?>
										<p class="etryon-admin-empty"><?php esc_html_e( 'No published products found.', 'etryon-virtual-try-on' ); ?></p>
									<?php else : ?>
										<div class="etryon-admin-rule-list">
											<?php foreach ( $products_for_settings as $product_item ) : ?>
												<?php
												$product_id = (int) $product_item['id'];
												$rule_keys  = isset( $background_product_rules[ (string) $product_id ] ) ? (array) $background_product_rules[ (string) $product_id ] : array();
												$rule_set   = array_flip( $rule_keys );
												?>
												<div class="etryon-admin-bg-rule">
													<div class="etryon-admin-bg-rule__target">
														<strong><?php echo esc_html( $product_item['title'] ); ?></strong>
														<span>#<?php echo esc_html( (string) $product_id ); ?></span>
													</div>
													<div class="etryon-admin-bg-rule__choices">
														<?php foreach ( $bg_options_data as $val => $meta ) : ?>
															<?php
															$label       = isset( $meta['label'] ) ? (string) $meta['label'] : (string) $val;
															$is_selected = isset( $rule_set[ $val ] );
															?>
															<label class="etryon-admin-bg-chip <?php echo $is_selected ? 'is-selected' : ''; ?>">
																<input type="checkbox" name="etryon_background_product_rules[<?php echo esc_attr( (string) $product_id ); ?>][]" value="<?php echo esc_attr( $val ); ?>" <?php checked( $is_selected ); ?> />
																<span><?php echo esc_html( $label ); ?></span>
															</label>
														<?php endforeach; ?>
													</div>
												</div>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						</div>

						<div class="etryon-admin-vip-block">
							<div class="etryon-admin-vip-block__head">
								<div class="etryon-admin-vip-block__title-wrap">
									<h3 class="etryon-admin-vip-block__title"><?php esc_html_e( 'Retouching', 'etryon-virtual-try-on' ); ?></h3>
									<p class="etryon-admin-field__hint">
										<?php esc_html_e( 'Enable beauty retouching to make generated results look more flattering and boost conversion.', 'etryon-virtual-try-on' ); ?>
									</p>
								</div>
							</div>
							<div class="etryon-admin-switch <?php echo 1 === (int) $beauty ? 'is-active' : ''; ?>" data-etryon-switch>
								<div class="etryon-admin-switch__meta">
									<div class="etryon-admin-switch__label"><?php esc_html_e( 'Beauty filter', 'etryon-virtual-try-on' ); ?></div>
									<div class="etryon-admin-switch__hint"><?php esc_html_e( 'May significantly impact facial identity consistency.', 'etryon-virtual-try-on' ); ?></div>
								</div>
								<input class="etryon-admin-hidden-input" type="hidden" name="etryon_beauty_enabled" value="<?php echo 1 === (int) $beauty ? '1' : '0'; ?>" data-etryon-switch-input />
								<button class="etryon-admin-switch__button" type="button" role="switch" aria-checked="<?php echo 1 === (int) $beauty ? 'true' : 'false'; ?>" data-etryon-switch-button></button>
							</div>
						</div>

					</div>
					<div class="etryon-admin-submit">
						<?php submit_button( __( 'Save output controls', 'etryon-virtual-try-on' ), 'primary', 'submit_output_controls', false ); ?>
					</div>
			</section>
		</form>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals ?>
