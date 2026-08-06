<?php
/**
 * Front-end try-on button and modal. Enqueues scripts only on product pages; injects button via WooCommerce hook.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Etryon_Frontend {

	private static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_enqueue' ) );
		add_action( 'init', array( $this, 'register_tryon_button_hook' ), 20 );
		add_action( 'wp_footer', array( $this, 'render_modal' ) );
	}

	/**
	 * Hooks into woocommerce_single_product_summary using priorities aligned with WooCommerce core
	 * (title 5, rating/price 10, excerpt 20, add to cart 30, meta 40, sharing 50).
	 */
	public function register_tryon_button_hook() {
		$priority = $this->get_tryon_button_summary_priority();
		add_action( 'woocommerce_single_product_summary', array( $this, 'render_tryon_button' ), $priority );
	}

	private function get_tryon_button_summary_priority() {
		$key = (string) get_option( 'etryon_style_tryon_btn_position', '' );
		$map = array(
			'below_title'       => 6,
			'below_price'       => 15,
			'below_excerpt'     => 21,
			'above_add_to_cart' => 29,
			'below_add_to_cart' => 35,
			'below_meta'        => 45,
			'bottom_summary'    => 55,
		);
		if ( isset( $map[ $key ] ) ) {
			return (int) $map[ $key ];
		}
		return 29;
	}

	public static function get_tryon_button_icon_svg( $icon, $extra_attrs = '' ) {
		$icon = (string) $icon;
		$extra_attrs = trim( (string) $extra_attrs );
		$attrs = '' !== $extra_attrs ? ' ' . $extra_attrs : '';

		if ( 'none' === $icon ) {
			return '';
		}

		if ( 'sparkle_cluster' === $icon ) {
			return '<svg class="etryon-tryon-btn-icon etryon-tryon-btn-icon-orbit" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="26" height="26" aria-hidden="true" focusable="false"' . $attrs . '><g class="etryon-orbit-stars"><path class="etryon-orbit-star etryon-orbit-star-main" fill="currentColor" d="M10.94 7.06c.32-1.02 1.8-1.02 2.12 0l.62 1.98a3.15 3.15 0 0 0 2.08 2.08l1.98.62c1.02.32 1.02 1.8 0 2.12l-1.98.62a3.15 3.15 0 0 0-2.08 2.08l-.62 1.98c-.32 1.02-1.8 1.02-2.12 0l-.62-1.98a3.15 3.15 0 0 0-2.08-2.08l-1.98-.62c-1.02-.32-1.02-1.8 0-2.12l1.98-.62a3.15 3.15 0 0 0 2.08-2.08l.62-1.98Z" /><path class="etryon-orbit-star etryon-orbit-star-large-a" fill="currentColor" d="M17.75 2.72c.18-.58 1.02-.58 1.2 0l.34 1.08a1.88 1.88 0 0 0 1.24 1.24l1.08.34c.58.18.58 1.02 0 1.2l-1.08.34a1.88 1.88 0 0 0-1.24 1.24l-.34 1.08c-.18.58-1.02.58-1.2 0l-.34-1.08a1.88 1.88 0 0 0-1.24-1.24l-1.08-.34c-.58-.18-.58-1.02 0-1.2l1.08-.34a1.88 1.88 0 0 0 1.24-1.24l.34-1.08Z" /><path class="etryon-orbit-star etryon-orbit-star-small-a" fill="currentColor" d="M5.36 4.34c.14-.45.78-.45.92 0l.25.8a1.33 1.33 0 0 0 .88.88l.8.25c.45.14.45.78 0 .92l-.8.25a1.33 1.33 0 0 0-.88.88l-.25.8c-.14.45-.78.45-.92 0l-.25-.8a1.33 1.33 0 0 0-.88-.88l-.8-.25c-.45-.14-.45-.78 0-.92l.8-.25a1.33 1.33 0 0 0 .88-.88l.25-.8Z" /><path class="etryon-orbit-star etryon-orbit-star-small-b" fill="currentColor" d="M4.66 16.28c.16-.5.88-.5 1.04 0l.28.9a1.49 1.49 0 0 0 .98.98l.9.28c.5.16.5.88 0 1.04l-.9.28a1.49 1.49 0 0 0-.98.98l-.28.9c-.16.5-.88.5-1.04 0l-.28-.9a1.49 1.49 0 0 0-.98-.98l-.9-.28c-.5-.16-.5-.88 0-1.04l.9-.28a1.49 1.49 0 0 0 .98-.98l.28-.9Z" /><circle class="etryon-orbit-star etryon-orbit-star-dot" cx="19.62" cy="16.88" r="1.05" fill="currentColor" /></g></svg>';
		}

		if ( 'tshirt' === $icon ) {
			return '<svg class="etryon-tryon-btn-icon etryon-tryon-btn-icon-shirt" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="26" height="26" aria-hidden="true" focusable="false"' . $attrs . '><path class="etryon-shirt-body" d="M8.42 3.9 5.35 5.18a2.25 2.25 0 0 0-1.27 1.35L2.82 10.2l3.32 1.22.98-2.02v10.46h9.76V9.4l.98 2.02 3.32-1.22-1.26-3.67a2.25 2.25 0 0 0-1.27-1.35L15.58 3.9c-.48 1.32-1.7 2.1-3.58 2.1s-3.1-.78-3.58-2.1Z" fill="none" stroke="currentColor" stroke-width="1.55" stroke-linejoin="round" /><path class="etryon-shirt-neck" d="M9.2 4.18c.38.9 1.32 1.43 2.8 1.43s2.42-.53 2.8-1.43" fill="none" stroke="currentColor" stroke-width="1.55" stroke-linecap="round" /><path class="etryon-shirt-seam" d="M7.12 9.4v9.24M16.88 9.4v9.24M8.9 19.86h6.2" fill="none" stroke="currentColor" stroke-width="0.95" stroke-linecap="round" opacity="0.62" /><path class="etryon-shirt-sleeve" d="M4.15 7.7 6.4 8.58M19.85 7.7l-2.25.88" fill="none" stroke="currentColor" stroke-width="0.95" stroke-linecap="round" opacity="0.62" /></svg>';
		}

		return '<svg class="etryon-tryon-btn-icon etryon-tryon-btn-icon-sparkle" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" width="26" height="26" aria-hidden="true" focusable="false"' . $attrs . '><rect width="24" height="24" fill="none" /><path class="etryon-analyze-board" stroke-linecap="round" stroke-width="1.85" stroke="currentColor" fill="none" d="M19.25 9.25V5.25C19.25 4.42157 18.5784 3.75 17.75 3.75H6.25C5.42157 3.75 4.75 4.42157 4.75 5.25V18.75C4.75 19.5784 5.42157 20.25 6.25 20.25H12.25" /><g transform="translate(8.91 12.91) scale(1.18) translate(-8.91 -12.91)"><path class="etryon-analyze-star-2" fill="currentColor" d="M9.18748 11.5066C9.12305 11.3324 8.87677 11.3324 8.81234 11.5066L8.49165 12.3732C8.47139 12.428 8.42823 12.4711 8.37348 12.4914L7.50681 12.8121C7.33269 12.8765 7.33269 13.1228 7.50681 13.1872L8.37348 13.5079C8.42823 13.5282 8.47139 13.5714 8.49165 13.6261L8.81234 14.4928C8.87677 14.6669 9.12305 14.6669 9.18748 14.4928L9.50818 13.6261C9.52844 13.5714 9.5716 13.5282 9.62634 13.5079L10.493 13.1872C10.6671 13.1228 10.6671 12.8765 10.493 12.8121L9.62634 12.4914C9.5716 12.4711 9.52844 12.428 9.50818 12.3732L9.18748 11.5066Z" /></g><g transform="translate(11.5 8.4) scale(1.18) translate(-11.5 -8.4)"><path class="etryon-analyze-star-1" fill="currentColor" d="M11.7345 6.63394C11.654 6.41629 11.3461 6.41629 11.2656 6.63394L10.8647 7.71728C10.8394 7.78571 10.7855 7.83966 10.717 7.86498L9.6337 8.26585C9.41605 8.34639 9.41605 8.65424 9.6337 8.73478L10.717 9.13565C10.7855 9.16097 10.8394 9.21493 10.8647 9.28335L11.2656 10.3667C11.3461 10.5843 11.654 10.5843 11.7345 10.3667L12.1354 9.28335C12.1607 9.21493 12.2147 9.16097 12.2831 9.13565L13.3664 8.73478C13.5841 8.65424 13.5841 8.34639 13.3664 8.26585L12.2831 7.86498C12.2147 7.83966 12.1607 7.78571 12.1354 7.71728L11.7345 6.63394Z" /></g><path class="etryon-analyze-stick" stroke-linejoin="round" stroke-width="1.85" stroke="currentColor" fill="none" d="M17 14L21.2929 18.2929C21.6834 18.6834 21.6834 19.3166 21.2929 19.7071L20.7071 20.2929C20.3166 20.6834 19.6834 20.6834 19.2929 20.2929L15 16M17 14L15.7071 12.7071C15.3166 12.3166 14.6834 12.3166 14.2929 12.7071L13.7071 13.2929C13.3166 13.6834 13.3166 14.3166 13.7071 14.7071L15 16M17 14L15 16" /></svg>';
	}

	private function asset_version( $relative_path ) {
		$path = ETRYON_TRYON_PLUGIN_DIR . ltrim( (string) $relative_path, '/' );
		return file_exists( $path ) ? (string) filemtime( $path ) : ETRYON_TRYON_VERSION;
	}

	/**
	 * Enqueue front-end assets only on WooCommerce single product pages.
	 */
	public function maybe_enqueue() {
		if ( ! is_product() ) {
			return;
		}
		$product = $this->get_current_product();
		if ( ! $product || ! $this->is_tryon_enabled_for_product( $product ) ) {
			return;
		}
		wp_enqueue_style( 'etryon-tryon-modal', ETRYON_TRYON_PLUGIN_URL . 'public/css/modal.css', array(), $this->asset_version( 'public/css/modal.css' ) );
		wp_enqueue_style(
			'etryon-tryon-noscript-fallback',
			ETRYON_TRYON_PLUGIN_URL . 'public/css/noscript-fallback.css',
			array( 'etryon-tryon-modal' ),
			$this->asset_version( 'public/css/noscript-fallback.css' )
		);
		$modal_custom_css = wp_strip_all_tags( $this->build_modal_custom_css(), true );
		if ( '' !== $modal_custom_css ) {
			wp_add_inline_style( 'etryon-tryon-modal', $modal_custom_css );
		}
		wp_enqueue_script( 'etryon-tryon-modal', ETRYON_TRYON_PLUGIN_URL . 'public/js/modal.js', array( 'jquery' ), $this->asset_version( 'public/js/modal.js' ), true );
		$post_offer_discount = sanitize_text_field( (string) get_option( 'etryon_post_tryon_offer_discount', '10%' ) );
		if ( '' === trim( $post_offer_discount ) ) {
			$post_offer_discount = '10%';
		}
		$post_offer_default_body = sprintf(
			/* translators: %s is a merchant-configured discount value such as 10% or $5. */
			__( 'Order now and use this code to save %s.', 'etryon-virtual-try-on' ),
			$post_offer_discount
		);
		$post_offer_body = (string) get_option( 'etryon_post_tryon_offer_body', $post_offer_default_body );
		if ( '' === trim( $post_offer_body ) || 'Complete your order now and save on this item.' === $post_offer_body ) {
			$post_offer_body = $post_offer_default_body;
		}
		wp_localize_script( 'etryon-tryon-modal', 'etryonTryon', array(
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'etryon_tryon' ),
			'maxBytes'  => (int) get_option( 'etryon_upload_max_bytes', 5242880 ),
			'strings'   => array(
				'btnTryon' => $this->get_text( 'etryon_text_btn_tryon', __( 'Virtual try-on', 'etryon-virtual-try-on' ) ),
				'modalTitle' => $this->get_text( 'etryon_text_modal_title', __( 'Virtual try-on', 'etryon-virtual-try-on' ) ),
				'uploadHint' => $this->get_text( 'etryon_text_upload_hint', __( 'Upload a clear full-body front photo', 'etryon-virtual-try-on' ) ),
				'step1Text' => $this->get_text( 'etryon_text_step1', __( 'Upload image', 'etryon-virtual-try-on' ) ),
				'step2Text' => $this->get_text( 'etryon_text_step2', __( 'Try it on', 'etryon-virtual-try-on' ) ),
				'animText1' => $this->get_text( 'etryon_text_upload_hint', __( 'Upload your photo', 'etryon-virtual-try-on' ) ),
				'animText2' => $this->get_text( 'etryon_text_anim2', __( 'See how this looks on you before buying', 'etryon-virtual-try-on' ) ),
				'uploadPhotoBtn' => $this->get_text( 'etryon_text_upload_photo_btn', __( 'Upload Photo', 'etryon-virtual-try-on' ) ),
				'capturePhotoBtn' => $this->get_text( 'etryon_text_capture_photo_btn', __( 'Capture', 'etryon-virtual-try-on' ) ),
				'recentPhotoBtn' => $this->get_text( 'etryon_text_recent_photo_btn', __( 'Use recent upload', 'etryon-virtual-try-on' ) ),
				'generateNowBtn' => $this->get_text( 'etryon_text_generate_now_btn', __( 'Try it on now', 'etryon-virtual-try-on' ) ),
				'preparingTryOn' => $this->get_text( 'etryon_text_preparing_tryon', __( 'Preparing try-on', 'etryon-virtual-try-on' ) ),
				'processingImage' => $this->get_text( 'etryon_text_processing_image', __( 'Processing image', 'etryon-virtual-try-on' ) ),
				'generatingHint' => $this->get_text( 'etryon_text_generating_hint', __( 'Usually 20–30s — your new look is on the way.', 'etryon-virtual-try-on' ) ),
				'changePhoto' => $this->get_text( 'etryon_text_change_photo', __( 'Change photo', 'etryon-virtual-try-on' ) ),
				'generating' => $this->get_text( 'etryon_text_generating', __( 'Generating…', 'etryon-virtual-try-on' ) ),
				'resultTitle' => $this->get_text( 'etryon_text_result_title', __( 'LOOKS GREAT!', 'etryon-virtual-try-on' ) ),
				'resultSubtitle' => $this->get_text( 'etryon_text_result_subtitle', __( 'The outfit looks great on you! Ready to make it yours?', 'etryon-virtual-try-on' ) ),
				'regenerateBtn' => $this->get_text( 'etryon_text_regenerate_btn', __( 'Try again', 'etryon-virtual-try-on' ) ),
				'downloadBtn' => $this->get_text( 'etryon_text_download_btn', __( 'Download image', 'etryon-virtual-try-on' ) ),
				'addToCart' => $this->get_text( 'etryon_text_add_to_cart', __( 'Add to cart', 'etryon-virtual-try-on' ) ),
				'viewHistory' => $this->get_text( 'etryon_text_view_history', __( 'Generation history', 'etryon-virtual-try-on' ) ),
				'historyTitle' => $this->get_text( 'etryon_text_history_title', __( 'Your try-ons', 'etryon-virtual-try-on' ) ),
				'bottomTerms' => $this->get_text( 'etryon_text_bottom_terms', __( 'By using Virtual Try-On, you agree to our Terms of Service. Your photos are processed securely.', 'etryon-virtual-try-on' ) ),
				'aiDisclaimer' => $this->get_text( 'etryon_text_ai_disclaimer', __( 'AI can make mistakes. Please review results.', 'etryon-virtual-try-on' ) ),
				'addedMessage' => $this->get_text( 'etryon_text_cart_success_message', __( 'Added to cart successfully.', 'etryon-virtual-try-on' ) ),
				'continueShopping' => $this->get_text( 'etryon_text_continue_shopping_btn', __( 'Continue shopping', 'etryon-virtual-try-on' ) ),
				'viewCart' => $this->get_text( 'etryon_text_view_cart_btn', __( 'View cart', 'etryon-virtual-try-on' ) ),
				'tabTryon' => __( 'Try on', 'etryon-virtual-try-on' ),
				'tabHistory' => __( 'History', 'etryon-virtual-try-on' ),
				'generate' => __( 'Try it on Now', 'etryon-virtual-try-on' ),
				'generatingStage1' => __( 'Analyzing your photo and body shape…', 'etryon-virtual-try-on' ),
				'generatingStage2' => __( 'Letting AI dress you in this garment…', 'etryon-virtual-try-on' ),
				'generatingStage3' => __( 'Adding final lighting and details to your try-on…', 'etryon-virtual-try-on' ),
				'historyEmptyTitle' => __( 'No generations yet', 'etryon-virtual-try-on' ),
				'historyEmptyBody' => __( 'Try on your first product to see results and past generations here.', 'etryon-virtual-try-on' ),
				'historyEmptyCta' => __( 'Star Try-on', 'etryon-virtual-try-on' ),
				'recentLoading' => __( 'Loading recent uploads…', 'etryon-virtual-try-on' ),
				'recentEmpty' => __( 'No recent uploads yet.', 'etryon-virtual-try-on' ),
				'shareTitle' => __( 'Share your look', 'etryon-virtual-try-on' ),
				'shareText' => get_option( 'etryon_share_text', '' ),
				'shareCopied' => __( 'Link copied. You can paste it to share.', 'etryon-virtual-try-on' ),
				'shareNoImage' => __( 'No image available to share.', 'etryon-virtual-try-on' ),
				'shareFallback' => __( 'Please copy the link from your browser address bar to share this page.', 'etryon-virtual-try-on' ),
				'storeName' => get_bloginfo( 'name' ),
				'timeout' => __( 'Generation timed out. Please try again or check History later.', 'etryon-virtual-try-on' ),
				'error' => __( 'Something went wrong.', 'etryon-virtual-try-on' ),
				'selectVariant' => __( 'Please select a variant on the product page, then add to cart.', 'etryon-virtual-try-on' ),
				'addingToCart' => __( 'Adding…', 'etryon-virtual-try-on' ),
				'addedToCart' => __( 'Added', 'etryon-virtual-try-on' ),
				'addToCartError' => __( 'Could not add to cart.', 'etryon-virtual-try-on' ),
				'requestFailed' => __( 'Request failed.', 'etryon-virtual-try-on' ),
				'cameraFlipFailed' => __( 'Could not switch camera.', 'etryon-virtual-try-on' ),
			),
			'share'      => array(
				'text'      => get_option( 'etryon_share_text', '' ),
				'storeName' => get_bloginfo( 'name' ),
			),
			'postTryonOffer' => array(
				'enabled' => (bool) get_option( 'etryon_post_tryon_offer_enabled', 0 ) && '' !== trim( (string) get_option( 'etryon_post_tryon_offer_code', '' ) ),
				'code'    => (string) get_option( 'etryon_post_tryon_offer_code', '' ),
				'title'   => (string) get_option( 'etryon_post_tryon_offer_title', 'Like this look?' ),
				'discount' => $post_offer_discount,
				'body'    => $post_offer_body,
				'cta'     => (string) get_option( 'etryon_post_tryon_offer_cta', 'Apply offer' ),
				'delayMs' => max( 1, min( 30, (int) get_option( 'etryon_post_tryon_offer_delay_seconds', 8 ) ) ) * 1000,
			),
			'styleVerdict' => array(
				'enabled'    => (bool) get_option( 'etryon_style_verdict_enabled', 0 ),
				'language'   => (string) get_option( 'etryon_style_verdict_language', 'auto' ),
				'tone'       => (string) get_option( 'etryon_style_verdict_tone', 'friendly' ),
				'showChips'  => (bool) get_option( 'etryon_style_verdict_show_chips', 1 ),
				'showTip'    => (bool) get_option( 'etryon_style_verdict_show_tip', 1 ),
			),
			'styleLocks' => array(
				'fontTitle' => '' !== trim( (string) get_option( 'etryon_style_font_title', '' ) ),
				'fontText' => '' !== trim( (string) get_option( 'etryon_style_font_text', '' ) ),
				'primaryColor' => '' !== trim( (string) get_option( 'etryon_style_primary_color', '' ) ),
				'tryonBtnBg' => '' !== trim( (string) get_option( 'etryon_style_tryon_btn_bg', '' ) ),
				'tryonBtnHoverBg' => '' !== trim( (string) get_option( 'etryon_style_tryon_btn_hover_bg', '' ) ),
				'tryonBtnText' => '' !== trim( (string) get_option( 'etryon_style_tryon_btn_text', '' ) ),
				'tryonBtnHoverText' => '' !== trim( (string) get_option( 'etryon_style_tryon_btn_hover_text', '' ) ),
				'tryonBtnRadius' => '' !== trim( (string) get_option( 'etryon_style_tryon_btn_radius', '' ) ),
			),
			'cartUrl'    => wc_get_cart_url(),
			'pollInterval' => (int) get_option( 'etryon_poll_interval_ms', 800 ),
			'pollMaxCount' => (int) get_option( 'etryon_poll_max_count', 180 ),
			'tryBtnMinWaitMs' => 5000,
			'tryBtnMaxWaitMs' => 8000,
			'progressTo95Ms'  => 45000,
		) );
		wp_add_inline_script( 'etryon-tryon-modal', $this->get_tryon_theme_sync_inline_js(), 'before' );
	}

	private function get_tryon_theme_sync_inline_js() {
		return <<<'EOT'
(function(){
var etryonHoverRuleSnap=null;
var etryonHoverRuleReady=false;
function markTryonReady(){
	var w=document.querySelector('.etryon-tryon-wrap');
	if(!w)return;
	w.classList.add('etryon-tryon-wrap--ready');
	w.setAttribute('aria-hidden','false');
}
function getAddBtn(){
	return document.querySelector('form.cart .single_add_to_cart_button')||document.querySelector('form.cart input.single_add_to_cart_button')||document.querySelector('.single_add_to_cart_button')||document.querySelector('.woocommerce button.button.alt');
}
function clampNumber(value,min,max){
	value=parseFloat(value);
	if(!isFinite(value))return 0;
	return Math.max(min,Math.min(max,value));
}
function syncStorefrontButtonMetrics(add,nodes){
	var rect=add.getBoundingClientRect?add.getBoundingClientRect():null;
	var measured=rect&&rect.height?rect.height:0;
	var cs=window.getComputedStyle?window.getComputedStyle(add):null;
	var computed=cs?parseFloat(cs.height):0;
	var minHeight=cs?parseFloat(cs.minHeight):0;
	var height=clampNumber(measured||computed||minHeight,40,92);
	nodes.forEach(function(el){
		if(height)el.style.setProperty('--etryon-storefront-button-height',Math.round(height)+'px');
	});
}
function splitSelectorList(selectorText){
	var out=[],buf='',depth=0,i,ch;
	for(i=0;i<selectorText.length;i++){
		ch=selectorText.charAt(i);
		if(ch==='('||ch==='[')depth++;
		if(ch===')'||ch===']')depth=Math.max(0,depth-1);
		if(ch===','&&depth===0){out.push(buf.trim());buf='';continue;}
		buf+=ch;
	}
	if(buf.trim())out.push(buf.trim());
	return out;
}
function selectorSpecificity(sel){
	var s=(sel||'').replace(/:where\(([^()]|\([^()]*\))*\)/g,'');
	var id=(s.match(/#[a-zA-Z0-9\-_]+/g)||[]).length;
	var cls=(s.match(/\.[a-zA-Z0-9\-_]+/g)||[]).length;
	cls+=(s.match(/\[[^\]]+\]/g)||[]).length;
	cls+=(s.match(/:(?!:)[a-zA-Z0-9\-_]+(\([^)]*\))?/g)||[]).length;
	var cleaned=s.replace(/#[a-zA-Z0-9\-_]+/g,'').replace(/\.[a-zA-Z0-9\-_]+/g,'').replace(/\[[^\]]+\]/g,'').replace(/:(?!:)[a-zA-Z0-9\-_]+(\([^)]*\))?/g,'').replace(/[>+~*]/g,' ');
	var type=(cleaned.match(/\b[a-zA-Z][a-zA-Z0-9\-_]*\b/g)||[]).length;
	return id*10000+cls*100+type;
}
function betterDecl(next,curr){
	if(!curr)return true;
	if(next.important!==curr.important)return next.important;
	if(next.spec!==curr.spec)return next.spec>curr.spec;
	return next.order>curr.order;
}
function resolveAddHoverFromCss(add){
	var result={};
	var order=0;
	var sheetIndex,ruleIndex,sheets=document.styleSheets||[];
	for(sheetIndex=0;sheetIndex<sheets.length;sheetIndex++){
		var rules;
		try{rules=sheets[sheetIndex].cssRules||[];}catch(e){continue;}
		for(ruleIndex=0;ruleIndex<rules.length;ruleIndex++){
			var rule=rules[ruleIndex];
			if(!rule||rule.type!==1||!rule.selectorText||!rule.style)continue;
			var selectors=splitSelectorList(rule.selectorText);
			var sidx;
			for(sidx=0;sidx<selectors.length;sidx++){
				var sel=selectors[sidx];
				if(sel.indexOf(':hover')===-1||sel.indexOf('::')!==-1)continue;
				var matchSel=sel.replace(/:hover\b/g,':where(*)');
				try{if(!add.matches(matchSel))continue;}catch(e){continue;}
				var spec=selectorSpecificity(matchSel);
				var bgVal=rule.style.getPropertyValue('background');
				var bgPr=rule.style.getPropertyPriority('background')==='important';
				if(bgVal){
					var bgDecl={value:bgVal,important:bgPr,spec:spec,order:order};
					if(betterDecl(bgDecl,result.background))result.background=bgDecl;
				}
				var bgcVal=rule.style.getPropertyValue('background-color');
				var bgcPr=rule.style.getPropertyPriority('background-color')==='important';
				if(bgcVal){
					var bgcDecl={value:bgcVal,important:bgcPr,spec:spec,order:order};
					if(betterDecl(bgcDecl,result.backgroundColor))result.backgroundColor=bgcDecl;
				}
				var colorVal=rule.style.getPropertyValue('color');
				var colorPr=rule.style.getPropertyPriority('color')==='important';
				if(colorVal){
					var colorDecl={value:colorVal,important:colorPr,spec:spec,order:order};
					if(betterDecl(colorDecl,result.color))result.color=colorDecl;
				}
				order++;
			}
		}
	}
	return {
		bg:result.background?result.background.value:'',
		bgColor:result.backgroundColor?result.backgroundColor.value:'',
		color:result.color?result.color.value:''
	};
}
function syncTryonFromTheme(){
	var L=(window.etryonTryon&&window.etryonTryon.styleLocks)||{};
	var add=getAddBtn();
	var nodes=document.querySelectorAll('.etryon-tryon-wrap .etryon-tryon-btn-primary');
	if(!nodes.length||!window.getComputedStyle)return;
	if(add){
		var cs=window.getComputedStyle(add);
		var bg=cs.backgroundColor||'';
		var color=cs.color||'';
		var radius=cs.borderRadius||'';
		var pt=cs.paddingTop,pr=cs.paddingRight,pb=cs.paddingBottom,pl=cs.paddingLeft;
		nodes.forEach(function(el){
			if(bg&&!L.primaryColor&&!L.tryonBtnBg)el.style.setProperty('--etryon-primary-bg',bg);
			if(color&&!L.tryonBtnText)el.style.setProperty('--etryon-primary-fg',color);
			if(radius&&!L.tryonBtnRadius)el.style.borderRadius=radius;
			if(cs.fontSize)el.style.fontSize=cs.fontSize;
			if(cs.fontWeight)el.style.fontWeight=cs.fontWeight;
			if(cs.fontFamily)el.style.fontFamily=cs.fontFamily;
			if(cs.letterSpacing)el.style.letterSpacing=cs.letterSpacing;
			if(cs.lineHeight)el.style.lineHeight=cs.lineHeight;
			if(cs.textTransform)el.style.textTransform=cs.textTransform;
			if(cs.fontStyle)el.style.fontStyle=cs.fontStyle;
			if(cs.textAlign)el.style.textAlign=cs.textAlign;
			if(pt&&pr&&pb&&pl)el.style.padding=pt+' '+pr+' '+pb+' '+pl;
			el.style.boxSizing='border-box';
			if(cs.borderTopWidth&&cs.borderTopWidth!=='0px'){el.style.border=cs.border;}else{el.style.border='1px solid transparent';}
		});
		syncStorefrontButtonMetrics(add,nodes);
	}
}
function bindTryonHoverMirror(){
	var L=(window.etryonTryon&&window.etryonTryon.styleLocks)||{};
	var nodes=document.querySelectorAll('.etryon-tryon-wrap .etryon-tryon-btn-primary');
	nodes.forEach(function(el){
		if(el.dataset.etryonHoverMirrorBound)return;
		el.dataset.etryonHoverMirrorBound='1';
		el.addEventListener('mouseenter',function(){
			if(L.tryonBtnHoverBg||L.tryonBtnHoverText)return;
			if(!etryonHoverRuleReady){
				var add=getAddBtn();
				etryonHoverRuleSnap=add?resolveAddHoverFromCss(add):null;
				etryonHoverRuleReady=true;
			}
			var snap=etryonHoverRuleSnap;
			if(snap){
				if(snap.bg)el.style.background=snap.bg;
				else if(snap.bgColor)el.style.backgroundColor=snap.bgColor;
				if(snap.color)el.style.color=snap.color;
			}
		});
		el.addEventListener('mouseleave',function(){
			if(L.tryonBtnHoverBg||L.tryonBtnHoverText)return;
			el.style.removeProperty('background');
			el.style.removeProperty('background-color');
			el.style.removeProperty('color');
		});
	});
}
window.etryonMarkTryonReady=markTryonReady;
window.etryonSyncTryonFromTheme=syncTryonFromTheme;
function run(){
	syncTryonFromTheme();
	bindTryonHoverMirror();
	requestAnimationFrame(function(){
		syncTryonFromTheme();
		bindTryonHoverMirror();
		markTryonReady();
	});
}
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',run);}else{run();}
window.addEventListener('load',function(){syncTryonFromTheme();bindTryonHoverMirror();});
window.addEventListener('resize',function(){syncTryonFromTheme();});
setTimeout(function(){
	var w=document.querySelector('.etryon-tryon-wrap');
	if(w&&!w.classList.contains('etryon-tryon-wrap--ready')){markTryonReady();}
	syncTryonFromTheme();
	bindTryonHoverMirror();
},3000);
setTimeout(function(){syncTryonFromTheme();bindTryonHoverMirror();},600);
if(window.jQuery&&window.jQuery.fn){
	window.jQuery(document.body).on('found_variation reset_data show_variation',function(){
		setTimeout(function(){
			etryonHoverRuleSnap=null;
			etryonHoverRuleReady=false;
			syncTryonFromTheme();
			bindTryonHoverMirror();
		},50);
	});
}
})();
EOT;
	}

	private function get_text( $key, $default ) {
		$value = Etryon_I18n::translate_option( $key, $default );
		if ( 'etryon_text_generating_hint' === $key && preg_match( '/^Usually\\s+20\\s*(?:-|–|—)\\s*40\\s*(?:s|sec(?:onds)?)\\b/i', $value ) ) {
			return $default;
		}
		if ( 'etryon_text_recent_photo_btn' === $key && 'Use Recent Photo' === $value ) {
			return __( 'Use recent upload', 'etryon-virtual-try-on' );
		}
		return $value;
	}

	private function get_current_product() {
		$product_id = get_queried_object_id();
		if ( ! $product_id ) {
			return null;
		}
		$product = wc_get_product( $product_id );
		return ( $product && is_a( $product, 'WC_Product' ) ) ? $product : null;
	}

	private function is_tryon_enabled_for_product( $product ) {
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			return false;
		}
		$scope = get_option( 'etryon_product_scope', 'all' );
		if ( 'limited' === $scope ) {
			$enabled_category_ids = get_option( 'etryon_enabled_category_ids', array() );
			$enabled_product_ids  = get_option( 'etryon_enabled_product_ids', array() );
			$enabled_category_ids = is_array( $enabled_category_ids ) ? array_map( 'absint', $enabled_category_ids ) : array();
			$enabled_product_ids  = is_array( $enabled_product_ids ) ? array_map( 'absint', $enabled_product_ids ) : array();
			$scope = ! empty( $enabled_category_ids ) ? 'category' : ( ! empty( $enabled_product_ids ) ? 'product' : 'all' );
		}
		if ( 'all' === $scope ) {
			return true;
		}
		$product_id   = $product->get_id();
		$enabled_ids  = get_option( 'etryon_enabled_product_ids', array() );
		$category_ids = get_option( 'etryon_enabled_category_ids', array() );
		$enabled_ids  = is_array( $enabled_ids ) ? array_map( 'absint', $enabled_ids ) : array();
		$category_ids = is_array( $category_ids ) ? array_map( 'absint', $category_ids ) : array();
		if ( 'product' === $scope ) {
			return in_array( $product_id, $enabled_ids, true );
		}
		if ( 'category' !== $scope ) {
			return false;
		}
		$product_cat_ids = wc_get_product_term_ids( $product_id, 'product_cat' );
		if ( ! empty( $product_cat_ids ) && ! empty( $category_ids ) && array_intersect( $product_cat_ids, $category_ids ) ) {
			return true;
		}
		return false;
	}

	/**
	 * Custom CSS variables and storefront button overrides from admin options (escaped).
	 *
	 * @return string Non-empty CSS fragment without wrapping style tags.
	 */
	private function build_modal_custom_css() {
		$font_title            = get_option( 'etryon_style_font_title', '' );
		$font_text             = get_option( 'etryon_style_font_text', '' );
		$primary_color         = get_option( 'etryon_style_primary_color', '' );
		$tryon_btn_bg          = get_option( 'etryon_style_tryon_btn_bg', '' );
		$tryon_btn_hover_bg    = get_option( 'etryon_style_tryon_btn_hover_bg', '' );
		$tryon_btn_text        = get_option( 'etryon_style_tryon_btn_text', '' );
		$tryon_btn_hover_text  = get_option( 'etryon_style_tryon_btn_hover_text', '' );
		$tryon_btn_radius      = get_option( 'etryon_style_tryon_btn_radius', '' );
		$custom                = '';
		if (
			$font_title !== '' ||
			$font_text !== '' ||
			$primary_color !== '' ||
			get_option( 'etryon_style_primary_fg', '' ) !== '' ||
			get_option( 'etryon_style_surface_bg', '' ) !== '' ||
			get_option( 'etryon_style_modal_radius', '' ) !== '' ||
			get_option( 'etryon_style_text_color', '' ) !== '' ||
			get_option( 'etryon_style_text_secondary', '' ) !== '' ||
			$tryon_btn_bg !== '' ||
			$tryon_btn_hover_bg !== '' ||
			$tryon_btn_text !== '' ||
			$tryon_btn_hover_text !== '' ||
			$tryon_btn_radius !== ''
		) {
			$custom  = '.etryon-tryon-modal {';
			if ( $font_title !== '' ) {
				$custom .= ' --etryon-font-display: ' . esc_attr( $font_title ) . ';';
			}
			if ( $font_text !== '' ) {
				$custom .= ' --etryon-font-body: ' . esc_attr( $font_text ) . ';';
			}
			if ( $primary_color !== '' ) {
				$custom .= ' --etryon-primary-bg: ' . esc_attr( $primary_color ) . ';';
			}
			$primary_fg     = (string) get_option( 'etryon_style_primary_fg', '' );
			$surface_bg     = (string) get_option( 'etryon_style_surface_bg', '' );
			$modal_radius   = (string) get_option( 'etryon_style_modal_radius', '' );
			$text_color     = (string) get_option( 'etryon_style_text_color', '' );
			$text_secondary = (string) get_option( 'etryon_style_text_secondary', '' );
			if ( '' !== trim( $primary_fg ) ) {
				$custom .= ' --etryon-primary-fg: ' . esc_attr( $primary_fg ) . ';';
			}
			if ( '' !== trim( $surface_bg ) ) {
				$custom .= ' --etryon-surface: ' . esc_attr( $surface_bg ) . ';';
			}
			if ( '' !== trim( $modal_radius ) ) {
				$custom .= ' --etryon-radius-lg: ' . esc_attr( $modal_radius ) . ';';
			}
			if ( '' !== trim( $text_color ) ) {
				$custom .= ' --etryon-text: ' . esc_attr( $text_color ) . ';';
			}
			if ( '' !== trim( $text_secondary ) ) {
				$custom .= ' --etryon-text-muted: ' . esc_attr( $text_secondary ) . ';';
			}
			$custom .= ' } ';
			$custom .= '.etryon-tryon-wrap .etryon-tryon-btn-primary:not(:hover) {';
			if ( $tryon_btn_bg !== '' ) {
				$custom .= ' background: ' . esc_attr( $tryon_btn_bg ) . ';';
			}
			if ( $tryon_btn_text !== '' ) {
				$custom .= ' color: ' . esc_attr( $tryon_btn_text ) . ';';
			}
			$custom .= ' } ';
			if ( $tryon_btn_radius !== '' ) {
				$custom .= '.etryon-tryon-wrap .etryon-tryon-btn-primary {';
				$radius_val = '0' === trim( (string) $tryon_btn_radius ) ? '0' : trim( (string) $tryon_btn_radius );
				if ( '0' !== $radius_val && false === strpos( $radius_val, 'px' ) && false === strpos( $radius_val, '%' ) && false === strpos( $radius_val, 'rem' ) && false === strpos( $radius_val, 'em' ) ) {
					$radius_val .= 'px';
				}
				$custom .= ' border-radius: ' . esc_attr( $radius_val ) . ';';
				$custom .= ' } ';
			}
			if ( $tryon_btn_hover_bg !== '' || $tryon_btn_hover_text !== '' ) {
				$custom .= '.etryon-tryon-wrap .etryon-tryon-btn-primary:hover {';
				if ( $tryon_btn_hover_bg !== '' ) {
					$custom .= ' background: ' . esc_attr( $tryon_btn_hover_bg ) . ';';
				}
				if ( $tryon_btn_hover_text !== '' ) {
					$custom .= ' color: ' . esc_attr( $tryon_btn_hover_text ) . ';';
				}
				$custom .= ' }';
			}
		}
		return $custom;
	}

	/**
	 * Output try-on button after add to cart. Product and variation IDs are passed via data attributes for JS.
	 */
	public function render_tryon_button() {
		global $product;
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			return;
		}
		if ( ! $this->is_tryon_enabled_for_product( $product ) ) {
			return;
		}
		$product_id   = $product->get_id();
		$variation_id = 0;
		$image_url    = '';
		if ( $product->is_type( 'variable' ) ) {
			$image_url = wp_get_attachment_image_url( $product->get_image_id(), 'full' );
		} else {
			$image_url = wp_get_attachment_image_url( $product->get_image_id(), 'full' );
		}
		if ( ! $image_url ) {
			$image_url = wc_placeholder_img_src( 'full' );
		}
		$label = $this->get_text( 'etryon_text_btn_tryon', __( 'Virtual try-on', 'etryon-virtual-try-on' ) );
		$helper_default = __( 'See how it looks on you before you buy.', 'etryon-virtual-try-on' );
		$helper_text    = $this->get_text( 'etryon_text_tryon_btn_helper', $helper_default );
		$hide_helper    = 1 === (int) get_option( 'etryon_hide_tryon_btn_helper', 0 );
		$btn_icon       = (string) get_option( 'etryon_style_tryon_btn_icon', 'sparkle' );
		$btn_width = (string) get_option( 'etryon_style_tryon_btn_mobile_width', 'auto' );
		if ( ! in_array( $btn_width, array( 'auto', 'full' ), true ) ) {
			$btn_width = 'auto';
		}
		$wrap_class = 'etryon-tryon-wrap';
		if ( 'full' === $btn_width ) {
			$wrap_class .= ' etryon-tryon-wrap--full-width';
		}
		$product_title = (string) $product->get_name();
		$price_html     = (string) $product->get_price_html();
		$price_text     = '';
		if ( $price_html !== '' ) {
			$price_html = preg_replace( '/<span[^>]*class=["\'][^"\']*(?:screen-reader-text|sr-only|visually-hidden)[^"\']*["\'][^>]*>.*?<\/span>/is', '', $price_html );
			$price_text = html_entity_decode(
				wp_strip_all_tags( wp_specialchars_decode( $price_html, ENT_QUOTES ) ),
				ENT_QUOTES,
				get_bloginfo( 'charset' )
			);
			$price_text = preg_replace( '/\b(?:Original price was|Current price is):?/i', ' ', (string) $price_text );
			$price_text = preg_replace( '/([0-9])\.(?=\s*(?:Rp|IDR|USD|EUR|GBP|JPY|CNY|AUD|CAD|SGD|MYR|THB|PHP|INR|KRW|[$€£¥₹₩₱₽₪₺₫]))/i', '$1 ', (string) $price_text );
			$price_text = trim( preg_replace( '/\s+/', ' ', (string) $price_text ) );
		}
		?>
		<div class="<?php echo esc_attr( $wrap_class ); ?>" aria-hidden="true">
			<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-storefront-btn" data-product-id="<?php echo esc_attr( (string) $product_id ); ?>" data-variation-id="0" data-image-url="<?php echo esc_url( $image_url ); ?>" data-product-title="<?php echo esc_attr( $product_title ); ?>" data-product-price-text="<?php echo esc_attr( $price_text ); ?>">
				<?php echo self::get_tryon_button_icon_svg( $btn_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static trusted SVG markup. ?>
				<span class="etryon-tryon-btn-label"><?php echo esc_html( $label ); ?></span>
			</button>
			<?php if ( ! $hide_helper && '' !== trim( (string) $helper_text ) ) : ?>
				<div class="etryon-tryon-storefront-helper"><?php echo esc_html( $helper_text ); ?></div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Output modal markup (custom CSS is added in maybe_enqueue via wp_add_inline_style).
	 */
	public function render_modal() {
		if ( ! is_product() ) {
			return;
		}
		$product = $this->get_current_product();
		if ( ! $product || ! $this->is_tryon_enabled_for_product( $product ) ) {
			return;
		}
		$etryon_modal_bottom_terms = $this->get_text(
			'etryon_text_bottom_terms',
			__( 'By using Virtual Try-On, you agree to our Terms of Service. Your photos are processed securely and deleted after use.', 'etryon-virtual-try-on' )
		);

		include ETRYON_TRYON_PLUGIN_DIR . 'public/modal-markup.php';
	}
}
