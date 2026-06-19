<?php
/**
 * Modal markup: two tabs (Try on, History), upload area, result area, history list.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$etryon_recent_enabled = (int) get_option( 'etryon_recent_uploads_enabled', 1 );
?>
<div id="etryon-tryon-modal" class="etryon-tryon-modal" aria-hidden="true">
	<div class="etryon-tryon-modal-backdrop"></div>
		<div class="etryon-tryon-modal-content" role="dialog" aria-modal="true" aria-labelledby="etryon-tryon-modal-title" tabindex="-1">
		<div class="etryon-tryon-header etryon-tryon-header-main-full">
			<button type="button" class="etryon-tryon-header-icon etryon-tryon-history-toggle" aria-label="<?php esc_attr_e( 'View your try-ons', 'etryon-virtual-try-on' ); ?>">
				<svg class="etryon-tryon-header-icon-svg" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
					<path d="M960 512c0-247.424-200.576-448-448-448-76.714667 0-149.034667 19.328-212.266667 53.376-59.477333 32.042667-110.933333 77.226667-150.4 131.541333V106.666667h-85.333333v298.666666h298.666667v-85.333333H204.245333a364.586667 364.586667 0 0 1 135.978667-127.488A360.874667 360.874667 0 0 1 512 149.333333a362.666667 362.666667 0 1 1-360.704 400.896l-4.437333-42.453333-84.864 8.917333 4.437333 42.410667C90.026667 784.384 280.448 960 512 960c247.424 0 448-200.576 448-448zM469.333333 256v273.664l149.333334 149.333333 60.330666-60.330666L554.666667 494.336V256h-85.333334z"></path>
				</svg>
			</button>
			<div class="etryon-tryon-header-titlebar">
				<div class="etryon-tryon-title" id="etryon-tryon-modal-title"><?php esc_html_e( 'Virtual Try-On', 'etryon-virtual-try-on' ); ?></div>
			</div>
			<button type="button" class="etryon-tryon-modal-close etryon-tryon-header-close" aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"></path></svg>
			</button>
		</div>
		<?php
		$etryon_step1_full = sprintf(
			/* translators: %s: Step label (e.g. Upload image). */
			__( 'Step 1 of 2: %s', 'etryon-virtual-try-on' ),
			__( 'Upload image', 'etryon-virtual-try-on' )
		);
		$etryon_step2_full = sprintf(
			/* translators: %s: Step label (e.g. Try it on). */
			__( 'Step 2 of 2: %s', 'etryon-virtual-try-on' ),
			__( 'Try it on', 'etryon-virtual-try-on' )
		);
		?>
		<div class="etryon-tryon-step-footer" data-step="1" data-step1-label="<?php echo esc_attr( $etryon_step1_full ); ?>" data-step2-label="<?php echo esc_attr( $etryon_step2_full ); ?>">
			<p class="etryon-tryon-step-label"><?php echo esc_html( $etryon_step1_full ); ?></p>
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
		<div class="etryon-tryon-header etryon-tryon-header-main-compact" style="display:none;">
			<button type="button" class="etryon-tryon-back-btn" aria-label="<?php esc_attr_e( 'Back to try-on', 'etryon-virtual-try-on' ); ?>">
				<svg class="etryon-tryon-back-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
					<path d="M640 170.666667L384 426.666667 640 682.666667l-60.330667 60.330666L263.338667 426.666667l316.330666-316.330667z"></path>
				</svg>
			</button>
		</div>
		<div class="etryon-tryon-header etryon-tryon-header-history" style="display:none;">
			<button type="button" class="etryon-tryon-back-btn" aria-label="<?php esc_attr_e( 'Back to try-on', 'etryon-virtual-try-on' ); ?>">
				<svg class="etryon-tryon-back-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
					<path d="M640 170.666667L384 426.666667 640 682.666667l-60.330667 60.330666L263.338667 426.666667l316.330666-316.330667z"></path>
				</svg>
			</button>
				<div class="etryon-tryon-header-left">
					<div class="etryon-tryon-title"><?php echo esc_html( Etryon_I18n::translate_option( 'etryon_text_history_title', __( 'Your try-ons', 'etryon-virtual-try-on' ) ) ); ?></div>
					<div class="etryon-tryon-subtitle etryon-tryon-history-count"></div>
				</div>
		</div>

		<div class="etryon-tryon-body etryon-tryon-body-main">
			<div class="etryon-tryon-upload-zone">
				<input type="file" id="etryon-tryon-file" accept="image/*" class="etryon-tryon-file-hidden" tabindex="-1" aria-hidden="true" />
				<div class="etryon-tryon-upload-actions">
					<div class="etryon-tryon-upload-row">
						<button type="button" class="etryon-tryon-btn etryon-tryon-action-btn etryon-tryon-upload-btn">
							<svg class="etryon-tryon-btn-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
								<path d="M554.666667 277.333333V469.333333h192v85.333334H554.666667v192h-85.333334V554.666667H277.333333v-85.333334H469.333333V277.333333h85.333334z"></path>
							</svg>
							<span class="etryon-tryon-btn-text"><?php esc_html_e( 'Upload Photo', 'etryon-virtual-try-on' ); ?></span>
						</button>
						<button type="button" class="etryon-tryon-btn etryon-tryon-action-btn etryon-tryon-camera-btn">
							<svg class="etryon-tryon-btn-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
								<path d="M336.298667 85.333333h351.402666l64 128H981.333333v682.666667H42.666667V213.333333h229.632l64-128z m52.736 85.333334l-64 128H128v512h768V298.666667h-197.034667l-64-128H389.034667zM512 405.333333a128 128 0 1 0 0 256 128 128 0 0 0 0-256z m-213.333333 128a213.333333 213.333333 0 1 1 426.666666 0 213.333333 213.333333 0 0 1-426.666666 0z"></path>
							</svg>
							<span class="etryon-tryon-btn-text"><?php esc_html_e( 'Take Photo', 'etryon-virtual-try-on' ); ?></span>
						</button>
					</div>
					<?php if ( $etryon_recent_enabled ) : ?>
						<button type="button" class="etryon-tryon-btn etryon-tryon-action-btn etryon-tryon-recent-btn">
							<svg class="etryon-tryon-btn-icon" viewBox="0 0 1024 1024" aria-hidden="true" focusable="false">
								<path d="M85.333333 85.333333h853.333334v426.666667h-85.333334V170.666667H170.666667v409.002666l213.333333-213.333333L614.997333 597.333333 554.666667 657.664l-170.666667-170.666667-213.333333 213.333334V853.333333h341.333333v85.333334H85.333333V85.333333z m578.005334 213.333334a42.666667 42.666667 0 1 0 0 85.333333 42.666667 42.666667 0 0 0 0-85.333333z m-128 42.666666a128 128 0 1 1 256 0 128 128 0 0 1-256 0zM853.333333 597.333333v170.666667h170.666667v85.333333h-170.666667v170.666667h-85.333333v-170.666667h-170.666667v-85.333333h170.666667v-170.666667h85.333333z"></path>
							</svg>
							<span class="etryon-tryon-btn-text"><?php esc_html_e( 'Use Recent Photo', 'etryon-virtual-try-on' ); ?></span>
						</button>
					<?php endif; ?>
				</div>
				<?php if ( $etryon_recent_enabled ) : ?>
					<div class="etryon-tryon-recent-panel" style="display:none;">
						<div class="etryon-tryon-recent-grid"></div>
					</div>
				<?php endif; ?>
				<canvas id="etryon-tryon-camera-canvas" style="display:none;" aria-hidden="true"></canvas>
				<div class="etryon-tryon-preview-wrap"></div>
				<div class="etryon-tryon-step2-actions" style="display:none;">
					<button type="button" class="etryon-tryon-btn etryon-tryon-change-photo-btn"><?php esc_html_e( 'Change photo', 'etryon-virtual-try-on' ); ?></button>
					<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-generate-btn">
						<span class="etryon-tryon-generate-product-thumb" aria-hidden="true" hidden>
							<img class="etryon-tryon-generate-product-thumb-img" src="" alt="" decoding="async" />
						</span>
						<span class="etryon-tryon-generate-btn-label"><?php esc_html_e( 'Try it on now', 'etryon-virtual-try-on' ); ?></span>
					</button>
				</div>
			</div>
			<div class="etryon-tryon-result-wrap" style="display:none;">
				<div class="etryon-tryon-result-inner">
					<button type="button" class="etryon-tryon-result-image-button" aria-label="<?php esc_attr_e( 'View larger try-on image', 'etryon-virtual-try-on' ); ?>">
						<img class="etryon-tryon-result-img" src="" alt="" />
					</button>
					<div class="etryon-tryon-result-product-avatar">
						<img src="" alt="" class="etryon-tryon-result-product-avatar-img" />
					</div>
				</div>
				<div class="etryon-tryon-result-copy">
					<p class="etryon-tryon-result-title"><?php esc_html_e( 'LOOKS GREAT!', 'etryon-virtual-try-on' ); ?></p>
					<p class="etryon-tryon-result-subtitle">
						<?php esc_html_e( 'The outfit looks great on you! Ready to make it yours?', 'etryon-virtual-try-on' ); ?>
					</p>
				</div>
				<div class="etryon-tryon-result-actions">
					<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-result-cta etryon-tryon-add-to-cart">
						<span class="etryon-tryon-result-btn-icon" aria-hidden="true">
							<svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg">
								<path d="M0 42.666667h203.264l23.253333 85.333333h771.328l-156.416 469.333333H331.946667l-21.333334 85.333334H938.666667v85.333333H201.386667l53.162666-212.864L138.069333 128H0V42.666667z m331.264 469.333333h448.64l99.584-298.666667H249.813333l81.450667 298.666667zM170.666667 896a85.333333 85.333333 0 1 1 170.666666 0 85.333333 85.333333 0 0 1-170.666666 0z m597.333333 0a85.333333 85.333333 0 1 1 170.666667 0 85.333333 85.333333 0 0 1-170.666667 0z"></path>
							</svg>
						</span>
						<span class="etryon-tryon-result-btn-label"><?php esc_html_e( 'Add to cart', 'etryon-virtual-try-on' ); ?></span>
					</button>
					<div class="etryon-tryon-variant-selector" aria-live="polite" style="display:none;"></div>
				</div>
			</div>
			<div class="etryon-tryon-progress-wrap" style="display:none;">
				<div class="etryon-tryon-generating-hero" aria-hidden="true">
					<div class="etryon-tryon-generating-hero-bg" aria-hidden="true"></div>
					<div class="etryon-tryon-generating-hero-rings" aria-hidden="true">
						<div class="etryon-tryon-generating-ring etryon-tryon-generating-ring-1"></div>
						<div class="etryon-tryon-generating-ring etryon-tryon-generating-ring-2"></div>
					</div>
					<div class="etryon-tryon-generating-orb" aria-hidden="true">
						<div class="etryon-tryon-generating-orb-media" aria-hidden="true"></div>
						<div class="etryon-tryon-generating-orb-overlay" aria-hidden="true">
							<svg class="etryon-tryon-generating-mesh" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
								<circle cx="20" cy="30" r="1"></circle>
								<circle cx="50" cy="20" r="1"></circle>
								<circle cx="80" cy="35" r="1"></circle>
								<circle cx="30" cy="60" r="1"></circle>
								<circle cx="70" cy="75" r="1"></circle>
								<circle cx="50" cy="90" r="1"></circle>
								<path d="M20 30 L50 20 L80 35 L70 75 L50 90 L30 60 Z"></path>
								<path d="M50 20 L30 60 L70 75 Z"></path>
							</svg>
						</div>
					</div>
					<div class="etryon-tryon-generating-hero-loader" aria-hidden="true"></div>
					<div class="etryon-tryon-generating-tag etryon-tryon-generating-tag-bottom" aria-hidden="true"></div>
				</div>
				<div class="etryon-tryon-progress-inner">
					<div class="etryon-tryon-progress-texts">
						<p class="etryon-tryon-progress-text"><?php esc_html_e( 'Generating…', 'etryon-virtual-try-on' ); ?></p>
						<p class="etryon-tryon-progress-stage"></p>
					</div>
				</div>
				<div class="etryon-tryon-progress-bar">
					<div class="etryon-tryon-progress-bar-inner"></div>
				</div>
				<div class="etryon-tryon-progress-meta">
					<span class="etryon-tryon-progress-meta-left"></span>
					<span class="etryon-tryon-progress-meta-right"><span class="etryon-tryon-progress-percent">0%</span> <?php esc_html_e( 'Complete', 'etryon-virtual-try-on' ); ?></span>
				</div>
				<p class="etryon-tryon-progress-subtext"><?php esc_html_e( 'Usually 10–30 sec — your new look is on the way.', 'etryon-virtual-try-on' ); ?></p>
				<hr class="etryon-tryon-progress-divider" aria-hidden="true" />
				<p class="etryon-tryon-progress-disclaimer"><?php esc_html_e( 'AI can make mistakes. Please review results.', 'etryon-virtual-try-on' ); ?></p>
			</div>
		</div>
		<div class="etryon-tryon-body etryon-tryon-body-history" style="display:none;">
			<div class="etryon-tryon-history-list"></div>
			<div class="etryon-tryon-history-pager" aria-hidden="true">
				<button type="button" class="etryon-tryon-btn etryon-tryon-history-prev" disabled><?php echo esc_html( Etryon_I18n::translate_option( 'etryon_text_previous', __( 'Previous', 'etryon-virtual-try-on' ) ) ); ?></button>
				<div class="etryon-tryon-history-page"></div>
				<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-history-next" disabled><?php echo esc_html( Etryon_I18n::translate_option( 'etryon_text_next', __( 'Next', 'etryon-virtual-try-on' ) ) ); ?></button>
			</div>
		</div>
		<div class="etryon-tryon-image-viewer" aria-hidden="true" style="display:none;">
			<div class="etryon-tryon-image-viewer-backdrop"></div>
			<div class="etryon-tryon-image-viewer-content" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Preview', 'etryon-virtual-try-on' ); ?>">
				<button type="button" class="etryon-tryon-image-viewer-close" aria-label="<?php esc_attr_e( 'Close', 'etryon-virtual-try-on' ); ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"></path></svg>
				</button>
				<div class="etryon-tryon-image-viewer-media">
					<img class="etryon-tryon-image-viewer-img" src="" alt="" />
				</div>
				<aside class="etryon-tryon-image-viewer-purchase" aria-label="<?php esc_attr_e( 'Product options', 'etryon-virtual-try-on' ); ?>">
					<div class="etryon-tryon-image-viewer-product-card">
						<div class="etryon-tryon-image-viewer-product-info">
							<p class="etryon-tryon-image-viewer-product-name"></p>
							<p class="etryon-tryon-image-viewer-product-price" style="display:none;"></p>
						</div>
						<div class="etryon-tryon-image-viewer-product-img-wrap">
							<img class="etryon-tryon-image-viewer-product-img" src="" alt="" />
						</div>
					</div>
					<div class="etryon-tryon-variant-selector etryon-tryon-image-viewer-variant-selector" aria-live="polite" style="display:none;"></div>
					<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-result-cta etryon-tryon-image-viewer-add-to-cart">
						<span class="etryon-tryon-result-btn-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M6 6h15l-1.5 8.5H8.1L6 3H3"></path><circle cx="9" cy="20" r="1.4"></circle><circle cx="18" cy="20" r="1.4"></circle>
							</svg>
						</span>
						<span class="etryon-tryon-result-btn-label"><?php esc_html_e( 'Add to cart', 'etryon-virtual-try-on' ); ?></span>
					</button>
					<a class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-result-cta etryon-tryon-image-viewer-view-product" href="#" style="display:none;">
						<?php esc_html_e( 'View product', 'etryon-virtual-try-on' ); ?>
					</a>
				</aside>
			</div>
		</div>
		<div class="etryon-tryon-upload-overlay" aria-hidden="true" style="display:none;">
			<div class="etryon-tryon-upload-overlay-backdrop"></div>
			<div class="etryon-tryon-upload-overlay-content" role="status" aria-live="polite">
				<span class="etryon-tryon-spinner" aria-hidden="true"></span>
				<span class="etryon-tryon-upload-overlay-text">
					<?php esc_html_e( 'Uploading photo…', 'etryon-virtual-try-on' ); ?>
				</span>
			</div>
		</div>
		<div class="etryon-tryon-product-card">
			<div class="etryon-tryon-product-card-inner">
				<div class="etryon-tryon-product-card-info">
					<p class="etryon-tryon-product-card-name"></p>
					<p class="etryon-tryon-product-card-price" style="display:none;"></p>
				</div>
				<div class="etryon-tryon-product-card-img-wrap">
					<img class="etryon-tryon-product-card-img" src="" alt="" />
				</div>
			</div>
		</div>
		<div class="etryon-tryon-bottom-disclaimer">
			<hr class="etryon-tryon-bottom-divider" />
			<p class="etryon-tryon-disclaimer">
				<span class="etryon-tryon-disclaimer-text"><?php echo isset( $etryon_modal_bottom_terms ) ? esc_html( $etryon_modal_bottom_terms ) : esc_html__( 'By using Virtual Try-On, you agree to our Terms of Service. Your photos are processed securely.', 'etryon-virtual-try-on' ); ?></span>
			</p>
		</div>
	</div>
	<div class="etryon-tryon-cart-success-layer" aria-hidden="true">
		<div class="etryon-tryon-cart-success-backdrop" role="presentation" tabindex="-1"></div>
		<div class="etryon-tryon-cart-success-panel" role="dialog" aria-modal="true" aria-labelledby="etryon-cart-success-heading">
			<p class="etryon-tryon-cart-success-message" id="etryon-cart-success-heading"><?php esc_html_e( 'Added to cart successfully.', 'etryon-virtual-try-on' ); ?></p>
			<div class="etryon-tryon-cart-success-buttons">
				<button type="button" class="etryon-tryon-btn etryon-tryon-result-secondary-btn etryon-tryon-continue-shopping-btn">
					<?php esc_html_e( 'Continue shopping', 'etryon-virtual-try-on' ); ?>
				</button>
				<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-result-post-primary etryon-tryon-view-cart-btn">
					<?php esc_html_e( 'View cart', 'etryon-virtual-try-on' ); ?>
				</button>
			</div>
		</div>
	</div>
		<div class="etryon-tryon-camera-fullscreen" aria-hidden="true">
			<video id="etryon-tryon-camera-video" class="etryon-tryon-camera-fullscreen-video" playsinline webkit-playsinline muted></video>
			<div class="etryon-tryon-camera-fullscreen-chrome">
				<div class="etryon-tryon-camera-fullscreen-top">
					<button type="button" class="etryon-tryon-camera-fullscreen-close" aria-label="<?php esc_attr_e( 'Close camera', 'etryon-virtual-try-on' ); ?>">
						<svg class="etryon-tryon-camera-fullscreen-icon etryon-tryon-camera-fullscreen-icon--close" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
							<path fill="currentColor" d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
						</svg>
					</button>
				</div>
				<div class="etryon-tryon-camera-fullscreen-bottom">
					<div class="etryon-tryon-camera-fullscreen-bottom-cell">
						<button type="button" class="etryon-tryon-camera-fullscreen-flip" aria-label="<?php esc_attr_e( 'Switch camera', 'etryon-virtual-try-on' ); ?>">
							<svg class="etryon-tryon-camera-fullscreen-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
								<path fill="currentColor" d="M12 4V1L7 6l5 5V7c2.76 0 5 2.24 5 5h2c0-3.87-3.13-7-7-7zm0 16v3l5-5-5-5v4c-2.76 0-5-2.24-5-5H5c0 3.87 3.13 7 7 7z"/>
							</svg>
						</button>
					</div>
					<button type="button" class="etryon-tryon-camera-fullscreen-capture" aria-label="<?php esc_attr_e( 'Capture photo', 'etryon-virtual-try-on' ); ?>">
						<span class="etryon-tryon-camera-fullscreen-capture-ring"></span>
					</button>
					<div class="etryon-tryon-camera-fullscreen-bottom-cell" aria-hidden="true"></div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="etryon-tryon-notice-wrap" class="etryon-tryon-notice-wrap" style="display:none;" role="alert">
	<div class="etryon-tryon-notice etryon-tryon-notice--error">
		<p class="etryon-tryon-notice-text"></p>
		<button type="button" class="etryon-tryon-notice-close" aria-label="<?php esc_attr_e( 'Dismiss', 'etryon-virtual-try-on' ); ?>">&times;</button>
	</div>
</div>
