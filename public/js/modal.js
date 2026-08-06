(function ($) {
	'use strict';

	var modal = $('#etryon-tryon-modal');
	var modalContent = modal.find('.etryon-tryon-modal-content');
	var backdrop = modal.find('.etryon-tryon-modal-backdrop');
	var closeBtn = modal.find('.etryon-tryon-modal-close');
	var headerMainFull = modal.find('.etryon-tryon-header-main-full');
	var headerMainCompact = modal.find('.etryon-tryon-header-main-compact');
	var headerHistory = modal.find('.etryon-tryon-header-history');
	var historyToggle = modal.find('.etryon-tryon-history-toggle');
	var historyToggleSvg = historyToggle.find('svg');
	var historyBackBtn = headerHistory.find('.etryon-tryon-back-btn');
	var compactBackBtn = headerMainCompact.find('.etryon-tryon-back-btn');
	var historyCountEl = modal.find('.etryon-tryon-history-count');
	var panelTryon = modal.find('.etryon-tryon-body-main');
	var panelHistory = modal.find('.etryon-tryon-body-history');
	var uploadZone = modal.find('.etryon-tryon-upload-zone');
	var uploadActions = modal.find('.etryon-tryon-upload-actions');
	var uploadHint = modal.find('.etryon-tryon-upload-hint');
	var recentPanel = modal.find('.etryon-tryon-recent-panel');
	var previewWrap = modal.find('.etryon-tryon-preview-wrap');
	var step2Actions = modal.find('.etryon-tryon-step2-actions');
	var changePhotoBtn = modal.find('.etryon-tryon-change-photo-btn');
	var resultWrap = modal.find('.etryon-tryon-result-wrap');
	var progressWrap = modal.find('.etryon-tryon-progress-wrap');
	var progressSubText = modal.find('.etryon-tryon-progress-subtext');
	var progressBarInner = modal.find('.etryon-tryon-progress-bar-inner');
	var progressStage = modal.find('.etryon-tryon-progress-stage');
	var resultImg = modal.find('.etryon-tryon-result-img');
	var addToCartBtn = modal.find('.etryon-tryon-add-to-cart');
	var addToCartLabel = addToCartBtn.find('.etryon-tryon-result-btn-label');
	var addToCartBaseText = addToCartLabel.length ? (addToCartLabel.text() || '').trim() : '';
	var cartSuccessLayer = modal.find('.etryon-tryon-cart-success-layer');
	var cartSuccessMessage = modal.find('.etryon-tryon-cart-success-message');
	var cartSuccessBackdrop = modal.find('.etryon-tryon-cart-success-backdrop');
	var continueShoppingBtn = modal.find('.etryon-tryon-continue-shopping-btn');
	var viewCartBtn = modal.find('.etryon-tryon-view-cart-btn');
	var bottomDisclaimer = modal.find('.etryon-tryon-bottom-disclaimer');
	var historyList = modal.find('.etryon-tryon-history-list');
	var stepFooter = modal.find('.etryon-tryon-step-footer');
	var stepLabel = stepFooter.find('.etryon-tryon-step-label');
	var productCard = modal.find('.etryon-tryon-product-card');
	var productCardKicker = modal.find('.etryon-tryon-product-card-kicker');
	var productCardName = modal.find('.etryon-tryon-product-card-name');
	var productCardPrice = modal.find('.etryon-tryon-product-card-price');
	var productCardImg = modal.find('.etryon-tryon-product-card-img');
	var lookStrip = modal.find('.etryon-tryon-look-strip');
	var generatingHero = modal.find('.etryon-tryon-generating-hero');
	var generatingHeroBg = modal.find('.etryon-tryon-generating-hero-bg');
	var generatingHeroLoader = modal.find('.etryon-tryon-generating-hero-loader');
	var generatingBadge = modal.find('.etryon-tryon-generating-tag-bottom');
	var progressPercent = modal.find('.etryon-tryon-progress-percent');
	var progressMetaLeft = modal.find('.etryon-tryon-progress-meta-left');
	var historyPager = modal.find('.etryon-tryon-history-pager');
	var historyPrevBtn = modal.find('.etryon-tryon-history-prev');
	var historyNextBtn = modal.find('.etryon-tryon-history-next');
	var historyPageEl = modal.find('.etryon-tryon-history-page');
	var imageViewer = modal.find('.etryon-tryon-image-viewer');
	var imageViewerBackdrop = modal.find('.etryon-tryon-image-viewer-backdrop');
	var imageViewerClose = modal.find('.etryon-tryon-image-viewer-close');
	var imageViewerImg = modal.find('.etryon-tryon-image-viewer-img');
	var imageViewerProductName = modal.find('.etryon-tryon-image-viewer-product-name');
	var imageViewerProductPrice = modal.find('.etryon-tryon-image-viewer-product-price');
	var imageViewerProductImg = modal.find('.etryon-tryon-image-viewer-product-img');
	var imageViewerAddToCartBtn = modal.find('.etryon-tryon-image-viewer-add-to-cart');
	var imageViewerAddToCartLabel = imageViewerAddToCartBtn.find('.etryon-tryon-result-btn-label');
	var imageViewerViewProductBtn = modal.find('.etryon-tryon-image-viewer-view-product');
	var uploadOverlay = modal.find('.etryon-tryon-upload-overlay');
	var uploadOverlayText = uploadOverlay.find('.etryon-tryon-upload-overlay-text');
	var fileInput = $('#etryon-tryon-file');
	var cameraVideo = document.getElementById('etryon-tryon-camera-video');
	var cameraCanvas = document.getElementById('etryon-tryon-camera-canvas');
	var cameraFullscreen = modal.find('.etryon-tryon-camera-fullscreen');
	var cameraFacingMode = 'user';
	var noticeWrap = $('#etryon-tryon-notice-wrap');
	var noticeBox = noticeWrap.find('.etryon-tryon-notice');
	var noticeText = noticeWrap.find('.etryon-tryon-notice-text');
	var noticeAutoHide = null;
	var styleVerdict = null;

	var currentProductId = 0;
	var currentVariationId = 0;
	var currentGarmentUrl = '';
	var currentProductTitleText = '';
	var currentProductPriceText = '';
	var currentPhotoUrl = '';
	var pollTimer = null;
	var pollAborted = false;
	var progressTimer = null;
	var progressValue = 0;
	var sessionId = (typeof localStorage !== 'undefined' && localStorage.getItem('etryon_session')) || '';
	var generateBtn = null;
	var pixelLoader = null;
	var historyPage = 1;
	var historyTotalPages = 1;
	var historyPerPage = 6;
	var addToCartPending = false;
	var savedResultState = null;
	var prefetchDebounceTimer = null;
	var photoSetAt = 0;
	var tryBtnTimer = null;
	var backgroundPollTimer = null;
	var garmentPrepare = { key: '', readyKey: '', jqXHR: null };
	var tryBtnUiState = 'idle';
	var lastAnalyticsTaskId = '';
	var trackedTerminalEvents = {};
	var postOfferTimer = null;
	var addToCartCompleted = false;
	var selectedResultAttributes = {};

	function tryBtnMinWaitMs() {
		var n = window.etryonTryon && window.etryonTryon.tryBtnMinWaitMs;
		return typeof n === 'number' && n > 0 ? n : 5000;
	}

	function tryBtnMaxWaitMs() {
		var n = window.etryonTryon && window.etryonTryon.tryBtnMaxWaitMs;
		return typeof n === 'number' && n > 0 ? n : 8000;
	}

	function tryBtnPhase1Ms() {
		var min = tryBtnMinWaitMs();
		var split = Math.round(min * 0.45);
		return Math.max(1800, Math.min(split, min - 1800));
	}

	function getPreparingPhase(elapsed) {
		return elapsed < tryBtnPhase1Ms() ? 1 : 2;
	}

	function preparingLabelForPhase(s, phase) {
		var raw = phase === 1
			? (s.processingImage || 'Processing image')
			: (s.preparingTryOn || 'Preparing try-on');
		return String(raw).replace(/[\u2026.…]+$/g, '').trim();
	}

	function clearTryBtnTimer() {
		if (tryBtnTimer) {
			clearInterval(tryBtnTimer);
			tryBtnTimer = null;
		}
	}

	function resetTryBtnTiming() {
		photoSetAt = 0;
		clearTryBtnTimer();
		tryBtnUiState = 'idle';
		updateTryGenerateButtonState();
	}

	function startTryBtnTiming() {
		photoSetAt = Date.now();
		clearTryBtnTimer();
		updateTryGenerateButtonState();
		tryBtnTimer = setInterval(updateTryGenerateButtonState, 250);
		setTimeout(function () {
			clearTryBtnTimer();
			updateTryGenerateButtonState();
		}, tryBtnMaxWaitMs() + 50);
	}

	function stopBackgroundTaskPoll() {
		if (backgroundPollTimer) {
			clearTimeout(backgroundPollTimer);
			backgroundPollTimer = null;
		}
	}

	function startBackgroundTaskPoll(taskId, photo) {
		stopBackgroundTaskPoll();
		if (!taskId || !photo) {
			return;
		}
		var count = 0;
		var maxCount = (window.etryonTryon && window.etryonTryon.pollMaxCount) || 180;
		var interval = Math.min((window.etryonTryon && window.etryonTryon.pollInterval) || 800, 500);
		function tick() {
			backgroundPollTimer = null;
			if (prefetch.photoUrl !== photo || prefetch.taskId !== taskId) {
				return;
			}
			if (pollAborted) {
				return;
			}
			if (hasReadyResult({ status: prefetch.taskStatus, result_url: prefetch.resultUrl })) {
				return;
			}
			$.get(window.etryonTryon.ajaxUrl, {
				action: 'etryon_task_status',
				nonce: window.etryonTryon.nonce,
				task_id: taskId
			}).done(function (res) {
				if (prefetch.photoUrl !== photo || prefetch.taskId !== taskId) {
					return;
				}
				if (!res.success || !res.data) {
					count++;
					if (count < maxCount) {
						backgroundPollTimer = setTimeout(tick, interval);
					}
					return;
				}
				prefetch.taskStatus = res.data.status || prefetch.taskStatus;
				if (res.data.result_url) {
					prefetch.resultUrl = res.data.result_url;
				}
				if (res.data.status === 'failed') {
					prefetch.status = 'error';
					prefetch.errorMessage = res.data.error_message || null;
					updateTryGenerateButtonState();
					return;
				}
				if (hasReadyResult(res.data)) {
					updateTryGenerateButtonState();
					return;
				}
				count++;
				if (count < maxCount) {
					backgroundPollTimer = setTimeout(tick, interval);
				}
			}).fail(function () {
				count++;
				if (count < maxCount) {
					backgroundPollTimer = setTimeout(tick, interval);
				}
			});
		}
		backgroundPollTimer = setTimeout(tick, interval);
	}

	function preparingBaseLabel(s) {
		return preparingLabelForPhase(s, 2);
	}

	function setGenerateBtnPreparingLabel(label, s, phase) {
		var base = preparingLabelForPhase(s, phase || 2);
		label.removeClass('etryon-generate-btn-label--ready').addClass('etryon-generate-btn-label--preparing');
		label.attr('data-etryon-preparing-phase', String(phase || 2));
		label.empty();
		var stage = $('<span class="etryon-tryon-preparing-stage"></span>');
		var row = $('<span class="etryon-tryon-preparing-row"></span>');
		row.append($('<span class="etryon-tryon-preparing-spinner" aria-hidden="true"></span>'));
		var linePrimary = $('<span class="etryon-tryon-preparing-line etryon-tryon-preparing-line--primary"></span>');
		var chars = base.split('');
		var i;
		for (i = 0; i < chars.length; i++) {
			var ch = chars[i];
			var charEl = $('<span class="etryon-tryon-preparing-char"></span>').text(ch === ' ' ? '\u00a0' : ch);
			charEl.css('animation-delay', (i * 0.04) + 's');
			linePrimary.append(charEl);
		}
		row.append(linePrimary);
		stage.append(row);
		label.append(stage);
	}

	function setGenerateBtnReadyLabel(label, s) {
		var text = s.generateNowBtn || 'Try it on now';
		label.removeClass('etryon-generate-btn-label--preparing').addClass('etryon-generate-btn-label--ready');
		label.removeAttr('data-etryon-preparing-phase');
		label.empty();
		var cta = $('<span class="etryon-tryon-ready-cta"></span>');
		cta.append($('<span class="etryon-tryon-ready-cta-text"></span>').text(text));
		cta.append($('<span class="etryon-tryon-ready-cta-arrow" aria-hidden="true"></span>').text('\u2192'));
		label.append(cta);
	}

	function clearGenerateBtnPreparingLabel(label, text) {
		label.removeClass('etryon-generate-btn-label--preparing etryon-generate-btn-label--ready');
		label.removeAttr('data-etryon-preparing-phase');
		label.text(text);
		tryBtnUiState = 'idle';
	}

	function updateTryGenerateButtonState() {
		if (!generateBtn || !generateBtn.length) {
			return;
		}
		if (generateBtn.hasClass('etryon-generate-submitting')) {
			return;
		}
		if (!currentPhotoUrl) {
			generateBtn.prop('disabled', false).removeAttr('aria-busy').removeClass('etryon-generate-preparing etryon-generate-ready etryon-generate-submitting');
			var idleLabel = generateBtn.find('.etryon-tryon-generate-btn-label');
			var s0 = (window.etryonTryon && window.etryonTryon.strings) || {};
			if (idleLabel.length && s0.generateNowBtn) {
				clearGenerateBtnPreparingLabel(idleLabel, s0.generateNowBtn);
			}
			return;
		}
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		var elapsed = photoSetAt ? Date.now() - photoSetAt : 0;
		var prefetchReady = prefetch.status === 'ready' && prefetch.taskId && prefetch.photoUrl === currentPhotoUrl;
		var minWaitDone = elapsed >= tryBtnMinWaitMs();
		var maxWaitDone = elapsed >= tryBtnMaxWaitMs();
		var canTry = maxWaitDone || (minWaitDone && prefetchReady);
		generateBtn.prop('disabled', !canTry);
		generateBtn.attr('aria-busy', !canTry ? 'true' : 'false');
		generateBtn.toggleClass('etryon-generate-preparing', !canTry);
		generateBtn.toggleClass('etryon-generate-ready', canTry);
		var label = generateBtn.find('.etryon-tryon-generate-btn-label');
		if (label.length) {
			var preparingPhase = getPreparingPhase(elapsed);
			var nextUi = canTry ? 'ready' : ('preparing-' + preparingPhase);
			if (nextUi !== tryBtnUiState) {
				if (canTry) {
					setGenerateBtnReadyLabel(label, s);
				} else {
					setGenerateBtnPreparingLabel(label, s, preparingPhase);
				}
				tryBtnUiState = nextUi;
			}
		}
	}

	function setGenerateSubmittingState() {
		if (!generateBtn || !generateBtn.length) return;
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		clearTryBtnTimer();
		generateBtn
			.prop('disabled', true)
			.attr('aria-busy', 'true')
			.addClass('etryon-generate-preparing etryon-generate-submitting')
			.removeClass('etryon-generate-ready');
		var label = generateBtn.find('.etryon-tryon-generate-btn-label');
		if (label.length) {
			setGenerateBtnPreparingLabel(label, s, 2);
			tryBtnUiState = 'submitting';
		}
	}

	function clearGenerateSubmittingState() {
		if (!generateBtn || !generateBtn.length) return;
		generateBtn.removeClass('etryon-generate-submitting');
		updateTryGenerateButtonState();
	}

	function garmentPrepareKey() {
		ensureGarmentUrl();
		return String(currentProductId || 0) + '|' + String(currentVariationId || 0) + '|' + String(currentGarmentUrl || '');
	}

	function scheduleGarmentPrepare() {
		ensureGarmentUrl();
		if (!currentProductId || !currentGarmentUrl) {
			return;
		}
		var key = garmentPrepareKey();
		if (garmentPrepare.readyKey === key) {
			return;
		}
		if (garmentPrepare.key === key && garmentPrepare.jqXHR) {
			return;
		}
		if (garmentPrepare.jqXHR && garmentPrepare.jqXHR.abort) {
			try {
				garmentPrepare.jqXHR.abort();
			} catch (e) {}
		}
		garmentPrepare.key = key;
		garmentPrepare.jqXHR = $.post(window.etryonTryon.ajaxUrl, {
			action: 'etryon_prepare_garment',
			nonce: window.etryonTryon.nonce,
			product_id: currentProductId,
			variation_id: currentVariationId || 0,
			garment_url: currentGarmentUrl
		}).done(function (res) {
			if (garmentPrepare.key === key && res.success && res.data && res.data.url) {
				garmentPrepare.readyKey = key;
			}
		}).always(function () {
			if (garmentPrepare.key === key) {
				garmentPrepare.jqXHR = null;
			}
		});
	}

	var prefetch = {
		clientRequestId: null,
		taskId: null,
		photoUrl: null,
		status: 'idle',
		errorMessage: null,
		jqXHR: null
	};

	function newClientRequestId() {
		if (window.crypto && typeof window.crypto.randomUUID === 'function') {
			return window.crypto.randomUUID();
		}
		return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
			var r = Math.random() * 16 | 0;
			var v = c === 'x' ? r : (r & 0x3 | 0x8);
			return v.toString(16);
		});
	}

	function trackEvent(eventName, taskId, details) {
		if (!window.etryonTryon || !window.etryonTryon.ajaxUrl) return;
		details = details || {};
		return $.post(window.etryonTryon.ajaxUrl, {
			action: 'etryon_track_event',
			nonce: window.etryonTryon.nonce,
			event_id: newClientRequestId(),
			event_name: eventName,
			session_id: getSessionId(),
			product_id: currentProductId || 0,
			variation_id: currentVariationId || 0,
			task_id: taskId || '',
			amount: details.amount || 0,
			currency: details.currency || ''
		});
	}

	function trackTerminalEvent(eventName, taskId) {
		var key = String(taskId || 'unknown') + ':' + eventName;
		if (trackedTerminalEvents[key]) return;
		trackedTerminalEvents[key] = true;
		trackEvent(eventName, taskId);
	}

	function currentPostOfferConfig() {
		var cfg = window.etryonTryon && window.etryonTryon.postTryonOffer;
		if (!cfg || !cfg.enabled || !cfg.code) return null;
		var discount = String(cfg.discount || '10%').trim() || '10%';
		var defaultBody = 'Order now and use this code to save ' + discount + '.';
		var body = String(cfg.body || '').trim();
		if (!body || body === 'Complete your order now and save on this item.') {
			body = defaultBody;
		}
		return {
			code: String(cfg.code || '').trim(),
			title: String(cfg.title || 'Like this look?').trim() || 'Like this look?',
			discount: discount,
			body: body,
			cta: String(cfg.cta || 'Apply offer').trim() || 'Apply offer',
			delayMs: Math.max(1000, Math.min(30000, parseInt(cfg.delayMs || 8000, 10) || 8000))
		};
	}

	function currentStyleVerdictConfig() { var cfg = window.etryonTryon && window.etryonTryon.styleVerdict; return cfg && cfg.enabled ? cfg : null; }
	function requestStyleVerdict(done) {
		var cfg = currentStyleVerdictConfig();
		if (!cfg || !lastAnalyticsTaskId) return done(null);
		trackEvent('style_verdict_requested', lastAnalyticsTaskId);
		$.post(window.etryonTryon.ajaxUrl, {
			action: 'etryon_style_verdict', nonce: window.etryonTryon.nonce, task_id: lastAnalyticsTaskId
		}).done(function(res) {
			styleVerdict = res && res.success && res.data ? res.data.style_verdict : null;
			if (!styleVerdict && window.console && console.warn) {
				var diagnostic = res && res.data && res.data.diagnostic ? String(res.data.diagnostic) : '';
				console.warn('[Etryon] AI Shopping Guide was not returned.', diagnostic || (res && res.data ? res.data : res));
			}
			trackEvent(styleVerdict ? 'style_verdict_succeeded' : 'style_verdict_failed', lastAnalyticsTaskId);
			done(styleVerdict);
		}).fail(function(xhr) {
			if (window.console && console.warn) {
				console.warn('[Etryon] AI Shopping Guide request failed.', xhr && xhr.responseJSON ? xhr.responseJSON : (xhr && xhr.responseText ? xhr.responseText : xhr));
			}
			trackEvent('style_verdict_failed', lastAnalyticsTaskId);
			done(null);
		});
	}

	function postOfferStorageKey(cfg) {
		var resultKey = lastAnalyticsTaskId || resultImg.attr('src') || 'result';
		return ['etryon_post_offer', window.location.host || 'site', String(currentProductId || 'product'), cfg.code, resultKey].join(':');
	}

	function removePostTryonOffer() {
		if (postOfferTimer) {
			clearTimeout(postOfferTimer);
			postOfferTimer = null;
		}
		$(window).off('.etryonMirrorMomentMini');
		modal.find('.etryon-tryon-post-offer, .etryon-tryon-post-offer__minimized').remove();
	}

	function positionMinimizedPostOffer(mini) {
		var content = modalContent.get(0);
		if (!content) return;
		var rect = content.getBoundingClientRect();
		mini.css({
			left: Math.round(rect.left + (rect.width / 2)) + 'px',
			top: Math.max(16, Math.round(rect.top - 14)) + 'px'
		});
	}

	function showPostTryonOffer() {
		var cfg = currentPostOfferConfig(), guideCfg = currentStyleVerdictConfig();
		if ((!cfg && !styleVerdict) || addToCartCompleted || !resultWrap.is(':visible')) return;
		var key = cfg ? postOfferStorageKey(cfg) : ['etryon_style_verdict', window.location.host, lastAnalyticsTaskId || 'result'].join(':');
		try {
			if (window.sessionStorage && sessionStorage.getItem(key) === '1') return;
		} catch (e) {}
		removePostTryonOffer();
		var card = $(
			'<div class="etryon-tryon-post-offer" role="dialog" aria-label="Limited offer">' +
				'<div class="etryon-tryon-post-offer__scrim"></div>' +
				'<div class="etryon-tryon-post-offer__panel">' +
					'<p class="etryon-tryon-post-offer__eyebrow">Limited offer</p>' +
					'<div class="etryon-tryon-post-offer__guide-layout"><img class="etryon-tryon-post-offer__guide-image" alt="Your virtual try-on result" /><div class="etryon-tryon-post-offer__guide-copy"><p class="etryon-tryon-post-offer__title"></p><div class="etryon-tryon-post-offer__guide"></div></div></div>' +
					'<div class="etryon-tryon-post-offer__offer">' +
						'<p class="etryon-tryon-post-offer__section-label"><span class="etryon-tryon-post-offer__offer-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M20.2 13.2 13.2 20.2a2 2 0 0 1-2.8 0l-7.1-7.1A2 2 0 0 1 2.7 11V4a2 2 0 0 1 2-2h7a2 2 0 0 1 1.4.6l7.1 7.1a2 2 0 0 1 0 2.8Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="7.5" cy="7.5" r="1.25" fill="currentColor"/></svg></span>Special offer</p>' +
						'<p class="etryon-tryon-post-offer__body"></p>' +
						'<p class="etryon-tryon-post-offer__code">Code: <strong></strong></p>' +
					'</div>' +
					'<div class="etryon-tryon-variant-selector etryon-tryon-offer-variant-selector"></div>' +
					'<div class="etryon-tryon-post-offer__actions">' +
						'<button type="button" class="etryon-tryon-post-offer__cta"></button>' +
						'<button type="button" class="etryon-tryon-post-offer__dismiss">Maybe later</button>' +
					'</div>' +
				'</div>' +
			'</div>'
		);
		card.find('.etryon-tryon-post-offer__title').text(cfg ? cfg.title : 'Your mirror moment');
		if (styleVerdict && styleVerdict.verdict) { card.find('.etryon-tryon-post-offer__eyebrow').text('Your mirror moment'); card.find('.etryon-tryon-post-offer__title').text(styleVerdict.verdict); card.find('.etryon-tryon-post-offer__guide-image').attr('src', resultImg.attr('src') || ''); var guide=card.find('.etryon-tryon-post-offer__guide').empty(); if(guideCfg&&guideCfg.showChips&&$.isArray(styleVerdict.best_for)&&styleVerdict.best_for.length) guide.append($('<p class="etryon-tryon-post-offer__guide-label">Best for</p>')).append($('<div class="etryon-tryon-post-offer__chips"></div>').append($.map(styleVerdict.best_for,function(chip){return $('<span></span>').text(chip);}))); if(guideCfg&&guideCfg.showTip&&styleVerdict.style_tip) { var styleTip=$('<div class="etryon-tryon-post-offer__tip"><p class="etryon-tryon-post-offer__tip-label">Style tip</p><p class="etryon-tryon-post-offer__tip-copy"></p></div>'); styleTip.find('.etryon-tryon-post-offer__tip-copy').text(styleVerdict.style_tip); guide.append(styleTip); } } else { card.find('.etryon-tryon-post-offer__guide-layout').remove(); }
		if (cfg) { card.find('.etryon-tryon-post-offer__offer').show(); card.find('.etryon-tryon-post-offer__body').text(cfg.body); card.find('.etryon-tryon-post-offer__code strong').text(cfg.code); card.find('.etryon-tryon-post-offer__cta').text(cfg.cta); } else { card.find('.etryon-tryon-post-offer__offer').remove(); card.find('.etryon-tryon-post-offer__cta').text((window.etryonTryon.strings || {}).addToCart || 'Add to cart'); }
		card.find('.etryon-tryon-post-offer__scrim').on('click', function () {
			// Treat an outside click as a non-destructive dismissal so the shopper
			// can reopen the offer or shopping guide from its minimized control.
			card.find('.etryon-tryon-post-offer__dismiss').trigger('click');
		});
		card.find('.etryon-tryon-post-offer__dismiss').on('click', function () {
			trackEvent(styleVerdict ? 'style_verdict_minimized' : 'offer_dismissed', lastAnalyticsTaskId);
			var miniLabel = styleVerdict ? 'Your mirror moment' : 'Limited offer';
			var mini = $('<button type="button" class="etryon-tryon-post-offer__minimized is-entering"></button>').text(miniLabel);
			mini.on('click', function () {
				var miniButton = $(this);
				$(window).off('.etryonMirrorMomentMini');
				modal.append(card);
				card.removeClass('is-minimized').addClass('is-restoring');
				miniButton.addClass('is-opening');
				setTimeout(function () {
					miniButton.remove();
					card.removeClass('is-restoring');
				}, 240);
			});
			card.addClass('is-minimized');
			setTimeout(function () {
				card.detach();
				modal.append(mini);
				positionMinimizedPostOffer(mini);
				$(window).off('.etryonMirrorMomentMini').on('resize.etryonMirrorMomentMini orientationchange.etryonMirrorMomentMini', function () {
					positionMinimizedPostOffer(mini);
				});
			}, 220);
		});
		card.find('.etryon-tryon-post-offer__cta').on('click', function () {
			if (!cfg) { trackEvent('style_verdict_clicked', lastAnalyticsTaskId); removePostTryonOffer(); doAddToCart(); return; }
			if ($(this).attr('aria-disabled') === 'true') {
				promptSelectRequiredOptions();
				return;
			}
			trackEvent('offer_clicked', lastAnalyticsTaskId);
			$.post(window.etryonTryon.ajaxUrl, $.extend({
				action: 'etryon_apply_coupon',
				nonce: window.etryonTryon.nonce,
				coupon_code: cfg.code,
				product_id: currentProductId || 0,
				variation_id: currentVariationId || 0
			}, selectedResultAttributePayload())).done(function (res) {
				if (res && res.success) {
					try {
						if (window.sessionStorage) sessionStorage.setItem(key, '1');
					} catch (e) {}
					var addTrackRequest = null;
					if (res.data && res.data.added_to_cart) {
						addToCartCompleted = true;
						addTrackRequest = trackEvent('add_to_cart', lastAnalyticsTaskId, {
							amount: res.data.amount || 0,
							currency: res.data.currency || ''
						});
					}
					refreshCartUi();
					showNotice((res.data && res.data.message) || 'Offer applied.', 'success');
					removePostTryonOffer();
					var cartUrl = (window.etryonTryon && window.etryonTryon.cartUrl) || '';
					var cartViewTrackRequest = trackEvent('view_cart', lastAnalyticsTaskId);
					var goToCart = function () {
						if (cartUrl) {
							window.location.href = cartUrl;
						}
					};
					if ((addTrackRequest && addTrackRequest.always) || (cartViewTrackRequest && cartViewTrackRequest.always)) {
						$.when(addTrackRequest, cartViewTrackRequest).always(goToCart);
					} else {
						goToCart();
					}
					return;
				}
				showNotice((res.data && res.data.message) || 'Could not apply this offer.', 'error');
			}).fail(function () {
				showNotice('Could not apply this offer.', 'error');
			});
		});
		modal.append(card);
		renderWooResultVariantSelector();
		trackEvent(styleVerdict ? 'style_verdict_shown' : 'offer_shown', lastAnalyticsTaskId);
	}

	function schedulePostTryonOffer() {
		removePostTryonOffer();
		var cfg = currentPostOfferConfig(), guideCfg = currentStyleVerdictConfig();
		if (!cfg && !guideCfg) return;
		var due = Date.now() + (cfg ? cfg.delayMs : 0); requestStyleVerdict(function () { if (!styleVerdict && !cfg) return; postOfferTimer = setTimeout(function () { postOfferTimer = null; showPostTryonOffer(); }, Math.max(0, due - Date.now())); });
	}

	function invalidatePrefetch() {
		if (prefetchDebounceTimer) {
			clearTimeout(prefetchDebounceTimer);
			prefetchDebounceTimer = null;
		}
		stopBackgroundTaskPoll();
		if (prefetch.jqXHR && prefetch.jqXHR.abort) {
			try {
				prefetch.jqXHR.abort();
			} catch (e) {}
		}
		prefetch = {
			clientRequestId: null,
			taskId: null,
			taskStatus: null,
			resultUrl: null,
			photoUrl: null,
			status: 'idle',
			errorMessage: null,
			jqXHR: null
		};
	}

	function applyPrefetchReadyFromServer(data) {
		if (!data || !data.task_id) {
			return false;
		}
		prefetch.taskId = data.task_id;
		prefetch.taskStatus = data.status || 'pending';
		prefetch.resultUrl = data.result_url || '';
		if (data.client_request_id) {
			prefetch.clientRequestId = data.client_request_id;
		}
		prefetch.status = 'ready';
		prefetch.errorMessage = null;
		updateTryGenerateButtonState();
		if (!hasReadyResult(data)) {
			startBackgroundTaskPoll(data.task_id, prefetch.photoUrl);
		}
		return true;
	}

	function hasReadyResult(data) {
		return data && data.status === 'succeeded' && !!data.result_url;
	}

	function acknowledgeTask(taskId) {
		if (!taskId) {
			return;
		}
		$.post(window.etryonTryon.ajaxUrl, {
			action: 'etryon_commit_task',
			nonce: window.etryonTryon.nonce,
			session_id: getSessionId(),
			task_id: taskId
		});
	}

	function prefetchPayloadForTask(taskId) {
		return {
			status: prefetch.taskStatus,
			result_url: prefetch.resultUrl,
			product_id: currentProductId,
			variation_id: currentVariationId || 0
		};
	}

	function pollOrShowResult(taskId, data, onError) {
		lastAnalyticsTaskId = taskId || '';
		if (hasReadyResult(data)) {
			showTryonResult(data);
			acknowledgeTask(taskId);
			return;
		}
		startPolling(taskId, data, onError);
	}

	function ensureGarmentUrl() {
		if (currentGarmentUrl) {
			return currentGarmentUrl;
		}
		var form = $('form.variations_form').first();
		if (form.length) {
			var vid = parseInt(form.find('input[name="variation_id"]').val() || 0, 10) || 0;
			if (vid) {
				currentVariationId = vid;
				var resolved = resolveSelectedVariationImage(form, vid);
				if (resolved) {
					currentGarmentUrl = resolved;
					return currentGarmentUrl;
				}
			}
		}
		if (currentProductId) {
			var $tryBtn = $('.etryon-tryon-btn[data-product-id="' + currentProductId + '"]').first();
			if ($tryBtn.length && $tryBtn.data('image-url')) {
				currentGarmentUrl = String($tryBtn.data('image-url'));
			}
		}
		return currentGarmentUrl;
	}

	function schedulePrefetch() {
		ensureGarmentUrl();
		if (!currentPhotoUrl || !currentGarmentUrl) {
			return;
		}
		if (prefetchDebounceTimer) {
			clearTimeout(prefetchDebounceTimer);
			prefetchDebounceTimer = null;
		}
		kickPrefetchIfReady();
	}

	function kickPrefetchIfReady() {
		ensureGarmentUrl();
		if (!currentPhotoUrl || !currentGarmentUrl) {
			return;
		}
		if (prefetch.jqXHR) {
			return;
		}
		if (prefetchDebounceTimer) {
			clearTimeout(prefetchDebounceTimer);
			prefetchDebounceTimer = null;
		}
		scheduleGarmentPrepare();
		runPrefetchCreate();
	}

	function isPreflightBlockResponse(res) {
		if (!res || !res.data) {
			return false;
		}
		var code = res.data.code;
		return code === 'daily_limit_reached' || code === 'insufficient_credits';
	}

	function checkTryonAllowed(callback) {
		$.get(window.etryonTryon.ajaxUrl, {
			action: 'etryon_check_tryon_allowed',
			nonce: window.etryonTryon.nonce,
			session_id: getSessionId()
		}).done(function (res) {
			if (res.success && res.data && res.data.allowed === false) {
				callback(false, res.data.message || '', res.data.code || '');
				return;
			}
			callback(true);
		}).fail(function () {
			callback(true);
		});
	}

	function markTryonBlocked(msg) {
		prefetch.status = 'error';
		prefetch.errorMessage = msg;
		prefetch._tryonBlocked = true;
		showNotice(msg);
		updateTryGenerateButtonState();
	}

	function handlePrefetchCreateFailure(res, xhr) {
		var msg = (window.etryonTryon && window.etryonTryon.strings && window.etryonTryon.strings.error) || 'Something went wrong.';
		if (isPreflightBlockResponse(res)) {
			markTryonBlocked(res.data.message || msg);
			return;
		}
		if (res && res.data && res.data.message) {
			msg = res.data.message;
		} else if (xhr) {
			var status = xhr.status || 0;
			if (status === 502 || status === 503 || status === 504 || status === 0) {
				msg = (window.etryonTryon && window.etryonTryon.strings && window.etryonTryon.strings.timeout) || msg;
			}
		}
		prefetch.status = 'error';
		prefetch.errorMessage = msg;
		showNotice(msg);
	}

	function runPrefetchCreate(options) {
		options = options || {};
		if (!currentPhotoUrl || !currentGarmentUrl) {
			return;
		}
		var photo = currentPhotoUrl;
		if (prefetch.jqXHR) {
			return;
		}
		if (prefetch._creating) {
			return;
		}
		if (prefetch._tryonBlocked && prefetch.photoUrl === photo) {
			return;
		}
		if (prefetch.status === 'pending' && prefetch.photoUrl === photo && prefetch.jqXHR) {
			return;
		}
		if (prefetch.status === 'ready' && prefetch.photoUrl === photo && prefetch.taskId) {
			return;
		}
		if (prefetch.photoUrl !== photo || prefetch.status === 'idle' || prefetch.status === 'error') {
			if (prefetch.status === 'error' && prefetch.photoUrl === photo && options.keepRequestId && prefetch.clientRequestId) {
				prefetch.status = 'pending';
				prefetch.errorMessage = null;
				prefetch.taskId = null;
				prefetch.taskStatus = null;
				prefetch.resultUrl = null;
				prefetch._tryonBlocked = false;
			} else {
				prefetch.photoUrl = photo;
				prefetch.clientRequestId = newClientRequestId();
				prefetch.status = 'pending';
				prefetch._tryonBlocked = false;
			}
		}
		checkTryonAllowed(function (allowed, blockMsg) {
			if (prefetch.photoUrl !== photo) {
				return;
			}
			if (!allowed) {
				markTryonBlocked(blockMsg || ((window.etryonTryon && window.etryonTryon.strings && window.etryonTryon.strings.error) || 'Something went wrong.'));
				return;
			}
			startPrefetchCreateRequest(options, photo);
		});
	}

	function startPrefetchCreateRequest(options, photo) {
		options = options || {};
		if (prefetch.jqXHR || prefetch._creating) {
			return;
		}
		prefetch._creating = true;
		prefetch.jqXHR = $.post(window.etryonTryon.ajaxUrl, {
			action: 'etryon_create_task',
			nonce: window.etryonTryon.nonce,
			session_id: getSessionId(),
			photo_url: photo,
			product_id: currentProductId,
			variation_id: currentVariationId,
			garment_url: currentGarmentUrl,
			client_request_id: prefetch.clientRequestId
		});
		prefetch.jqXHR.done(function (res) {
			if (prefetch.photoUrl !== photo) {
				return;
			}
			if (res.success && res.data) {
				if (res.data.session_id) {
					setSessionId(res.data.session_id);
				}
				if (res.data.task_id) {
					applyPrefetchReadyFromServer(res.data);
					return;
				}
			}
			handlePrefetchCreateFailure(res, null);
		}).fail(function (xhr) {
			if (prefetch.photoUrl !== photo) {
				return;
			}
			var res = xhr && xhr.responseJSON ? xhr.responseJSON : null;
			handlePrefetchCreateFailure(res, xhr);
			if (!options._isRetry && !isPreflightBlockResponse(res)) {
				setTimeout(function () {
					if (prefetch.photoUrl === photo && prefetch.status === 'error' && !prefetch._tryonBlocked) {
						runPrefetchCreate({ keepRequestId: true, _isRetry: true });
					}
				}, 3000);
			}
		}).always(function () {
			prefetch._creating = false;
			if (prefetch.photoUrl === photo) {
				prefetch.jqXHR = null;
			}
			updateTryGenerateButtonState();
		});
	}

	function enterGeneratingUI() {
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		if (generateBtn && generateBtn.length) {
			generateBtn.removeClass('etryon-generate-submitting');
		}
		modal.removeClass('etryon-state-result').addClass('etryon-state-generating');
		if (stepFooter.length) stepFooter.attr('aria-hidden', 'false');
		resetAddToCartState();
		setHeaderIconMode('none');
		if (step2Actions.length) {
			step2Actions.hide();
		}
		uploadZone.hide();
		if (uploadHint && uploadHint.length) {
			uploadHint.hide();
		}
		resultWrap.hide();
		progressWrap.show().find('.etryon-tryon-progress-text').text(s.generating || 'Generating…');
		updateStepIndicator(2);
		if (generatingHero.length) {
			generatingHero.show();
		}
		if (generatingHero.length && currentGarmentUrl) {
			generatingHero[0].style.setProperty('--etryon-hero-bg', 'url("' + currentGarmentUrl + '")');
		}
		startPixelLoader();
		if (progressSubText && progressSubText.length) {
			progressSubText.text(s.generatingHint || 'Usually 20–30s — your new look is on the way.');
		}
		startFakeProgress();
	}

	function showTryonResult(data) {
		finishProgress();
		progressWrap.hide();
		modal.removeClass('etryon-state-generating').addClass('etryon-state-result');
		stopPixelLoader();
		setHeaderIconMode('history');
		var resultUrl = (data && data.result_url) || '';
		styleVerdict = null;
		resultImg.attr('src', resultUrl);
		var avatarResult = modal.find('.etryon-tryon-result-product-avatar-img');
		if (avatarResult.length && currentGarmentUrl) {
			avatarResult.attr('src', currentGarmentUrl);
		}
		persistResultState(resultUrl, (data && data.variation_id) || currentVariationId || 0);
		resetAddToCartState();
		showResultHeader();
		resultWrap.show();
		if (stepFooter.length) stepFooter.attr('aria-hidden', 'true');
		addToCartBtn.data('product_id', data && data.product_id).data('variation_id', (data && data.variation_id) || 0);
		renderWooResultVariantSelector();
		addToCartCompleted = false;
		trackTerminalEvent('generation_succeeded', lastAnalyticsTaskId);
		schedulePostTryonOffer();
	}

	function waitForPrefetchReady(photo, deadline, onReady, onError) {
		if (prefetch.photoUrl === photo && prefetch.status === 'ready' && prefetch.taskId) {
			onReady(prefetch.taskId, prefetchPayloadForTask(prefetch.taskId));
			return;
		}
		if (prefetch.photoUrl === photo && prefetch.status === 'error') {
			onError(prefetch.errorMessage);
			return;
		}
		if (Date.now() > deadline) {
			onError((window.etryonTryon && window.etryonTryon.strings && window.etryonTryon.strings.timeout) || 'Timed out.');
			return;
		}
		if (prefetch.photoUrl === photo && prefetch.jqXHR) {
			prefetch.jqXHR.always(function () {
				if (prefetch.photoUrl !== photo) {
					return;
				}
				waitForPrefetchReady(photo, deadline, onReady, onError);
			});
			return;
		}
		setTimeout(function () {
			waitForPrefetchReady(photo, deadline, onReady, onError);
		}, 300);
	}

	function exitGeneratingUIAfterError(keepPhoto) {
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		finishProgress();
		progressWrap.hide();
		modal.removeClass('etryon-state-generating etryon-state-result');
		stopPixelLoader();
		if (!keepPhoto) {
			currentPhotoUrl = '';
			previewWrap.empty();
			invalidatePrefetch();
		}
		resultWrap.hide();
		uploadZone.show();
		if (uploadHint && uploadHint.length) {
			uploadHint.show();
		}
		if (keepPhoto) {
			updatePhotoState();
		} else {
			updateStepIndicator(1);
			setHeaderIconMode('history');
		}
	}

	function stopPixelLoader() {
		if (!pixelLoader) return;
		pixelLoader.stop();
		pixelLoader = null;
	}

	function startPixelLoader() {
		if (!generatingHeroLoader.length) return;
		stopPixelLoader();
		var container = generatingHeroLoader[0];
		var canvas = document.createElement('canvas');
		var ctx = canvas.getContext('2d');
		generatingHeroLoader.empty().append(canvas);

		var interval = 1000 / 60;
		var width;
		var height;
		var pixels;
		var request = 0;
		var lastTime = 0;
		var ticker = 0;
		var maxTicker = 360;
		var animationDirection = 1;
		var ro = null;

		function rand(min, max) {
			return Math.random() * (max - min) + min;
		}

		function Pixel(x, y, color, speed, delay, delayHide, step, boundSize) {
			this.x = x;
			this.y = y;
			this.color = color;
			this.speed = rand(0.1, 0.9) * speed;
			this.size = 0;
			this.sizeStep = rand(0, 0.5);
			this.minSize = 0.5;
			this.maxSizeAvailable = boundSize || 2;
			this.maxSize = rand(this.minSize, this.maxSizeAvailable);
			this.sizeDirection = 1;
			this.delay = delay;
			this.delayHide = delayHide;
			this.counter = 0;
			this.counterHide = 0;
			this.counterStep = step;
			this.isHidden = false;
			this.isFlicking = false;
		}
		Pixel.prototype.draw = function (ctx2) {
			var centerOffset = this.maxSizeAvailable * 0.5 - this.size * 0.5;
			ctx2.fillStyle = this.color;
			ctx2.fillRect(this.x + centerOffset, this.y + centerOffset, this.size, this.size);
		};
		Pixel.prototype.show = function () {
			this.isHidden = false;
			this.counterHide = 0;
			if (this.counter <= this.delay) {
				this.counter += this.counterStep;
				return;
			}
			if (this.size >= this.maxSize) this.isFlicking = true;
			if (this.isFlicking) this.flicking();
			else this.size += this.sizeStep;
		};
		Pixel.prototype.hide = function () {
			this.counter = 0;
			if (this.counterHide <= this.delayHide) {
				this.counterHide += this.counterStep;
				if (this.isFlicking) this.flicking();
				return;
			}
			this.isFlicking = false;
			if (this.size <= 0) {
				this.size = 0;
				this.isHidden = true;
				return;
			}
			this.size -= 0.05;
		};
		Pixel.prototype.flicking = function () {
			if (this.size >= this.maxSize) this.sizeDirection = -1;
			else if (this.size <= this.minSize) this.sizeDirection = 1;
			this.size += this.sizeDirection * this.speed;
		};

		function getDelay(x, y, direction) {
			var dx = x - width * 0.5;
			var dy = y - height;
			if (direction) dy = y;
			return Math.sqrt(dx * dx + dy * dy);
		}

		function initPixels() {
			var cssPrimary = window.getComputedStyle(modal[0]).getPropertyValue('--etryon-primary-bg') || '#ef4444';
			var colors = [cssPrimary.trim()];
			var colorsLen = colors.length;
			var gap = 6;
			var step = (width + height) * 0.005;
			var speed = rand(0.008, 0.25);
			var maxSize = Math.floor(gap * 0.5);
			pixels = [];
			for (var x = 0; x < width; x += gap) {
				for (var y = 0; y < height; y += gap) {
					if (x + maxSize > width || y + maxSize > height) continue;
					var color = colors[Math.floor(Math.random() * colorsLen)];
					var delay = getDelay(x, y);
					var delayHide = getDelay(x, y);
					pixels.push(new Pixel(x, y, color, speed, delay, delayHide, step, maxSize));
				}
			}
		}

		function animate() {
			request = requestAnimationFrame(animate);
			var now = performance.now();
			var diff = now - (lastTime || 0);
			if (diff < interval) return;
			lastTime = now - (diff % interval);
			ctx.clearRect(0, 0, width, height);
			if (ticker >= maxTicker) animationDirection = -1;
			else if (ticker <= 0) animationDirection = 1;
			var allHidden = true;
			for (var i = 0; i < pixels.length; i++) {
				var px = pixels[i];
				if (animationDirection > 0) px.show();
				else {
					px.hide();
					allHidden = allHidden && px.isHidden;
				}
				px.draw(ctx);
			}
			ticker += animationDirection;
			if (animationDirection < 0 && allHidden) ticker = 0;
		}

		function resize() {
			if (request) cancelAnimationFrame(request);
			request = 0;
			var rect = container.getBoundingClientRect();
			width = Math.floor(rect.width);
			height = Math.floor(rect.height);
			if (!width || !height) return;
			canvas.width = width;
			canvas.height = height;
			initPixels();
			ticker = 0;
			animate();
		}

		ro = new ResizeObserver(resize);
		ro.observe(container);
		canvas.addEventListener('click', resize);
		resize();

		pixelLoader = {
			stop: function () {
				try { if (ro) ro.disconnect(); } catch (e) {}
				ro = null;
				canvas.removeEventListener('click', resize);
				if (request) cancelAnimationFrame(request);
				request = 0;
			}
		};
	}
	var headerIconMode = 'history';
	var HISTORY_ICON_PATH = 'M960 512c0-247.424-200.576-448-448-448-76.714667 0-149.034667 19.328-212.266667 53.376-59.477333 32.042667-110.933333 77.226667-150.4 131.541333V106.666667h-85.333333v298.666666h298.666667v-85.333333H204.245333a364.586667 364.586667 0 0 1 135.978667-127.488A360.874667 360.874667 0 0 1 512 149.333333a362.666667 362.666667 0 1 1-360.704 400.896l-4.437333-42.453333-84.864 8.917333 4.437333 42.410667C90.026667 784.384 280.448 960 512 960c247.424 0 448-200.576 448-448zM469.333333 256v273.664l149.333334 149.333333 60.330666-60.330666L554.666667 494.336V256h-85.333334z';
	var BACK_ICON_PATH = 'M640 170.666667L384 426.666667 640 682.666667l-60.330667 60.330666L263.338667 426.666667l316.330666-316.330667z';

	function getSessionId() { return sessionId || ''; }

	function setSessionId(sid) {
		sessionId = sid;
		if (typeof localStorage !== 'undefined') {
			localStorage.setItem('etryon_session', sid);
		}
		if (sid && typeof document !== 'undefined') {
			document.cookie = 'etryon_session=' + encodeURIComponent(sid) + '; path=/; max-age=' + (86400 * 30) + '; SameSite=Lax';
		}
	}

	function showNotice(message, type) {
		if (!noticeWrap.length || !noticeBox.length || !noticeText.length) return;
		type = type || 'error';
		noticeBox.removeClass('etryon-tryon-notice--success etryon-tryon-notice--error').addClass('etryon-tryon-notice--' + type);
		noticeText.text(message || '');
		if (noticeWrap.parent()[0] !== document.body) {
			noticeWrap.appendTo(document.body);
		}
		noticeWrap.css('z-index', '2147483647');
		noticeWrap.stop(true, true).fadeIn(180);
		if (noticeAutoHide) {
			clearTimeout(noticeAutoHide);
			noticeAutoHide = null;
		}
		if (type !== 'error') {
			noticeAutoHide = setTimeout(function () {
				noticeWrap.fadeOut(200);
				noticeAutoHide = null;
			}, 5000);
		}
	}

	function hideNotice() {
		if (noticeAutoHide) clearTimeout(noticeAutoHide);
		noticeAutoHide = null;
		noticeWrap.fadeOut(200);
	}

	function hideCartSuccessLayer() {
		if (cartSuccessLayer && cartSuccessLayer.length) {
			cartSuccessLayer.stop(true, true).removeClass('is-open').attr('aria-hidden', 'true');
		}
	}

	function resetAddToCartState() {
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		addToCartPending = false;
		var buttons = addToCartBtn.add(imageViewerAddToCartBtn);
		if (buttons.length) {
			buttons.prop('disabled', false).removeClass('is-added is-loading');
		}
		hideCartSuccessLayer();
		if (cartSuccessMessage && cartSuccessMessage.length) {
			cartSuccessMessage.text(s.addedMessage || 'Added to cart successfully.');
		}
		updateAddToCartLabelWithPrice();
	}

	function setAddToCartLoadingState() {
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		addToCartPending = true;
		if (addToCartBtn && addToCartBtn.length) {
			addToCartBtn.prop('disabled', true).removeClass('is-added').addClass('is-loading');
		}
		if (imageViewerAddToCartBtn && imageViewerAddToCartBtn.length) {
			imageViewerAddToCartBtn.prop('disabled', true).removeClass('is-added').addClass('is-loading');
		}
		if (addToCartLabel && addToCartLabel.length) {
			addToCartLabel.text(s.addingToCart || 'Adding…');
		}
	}

	function showAddToCartSuccessState() {
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		addToCartPending = false;
		if (addToCartBtn && addToCartBtn.length) {
			addToCartBtn.prop('disabled', true).removeClass('is-loading').addClass('is-added');
		}
		if (imageViewerAddToCartBtn && imageViewerAddToCartBtn.length) {
			imageViewerAddToCartBtn.prop('disabled', true).removeClass('is-loading').addClass('is-added');
		}
		if (addToCartLabel && addToCartLabel.length) {
			addToCartLabel.text(s.addedToCart || 'Added');
		}
		if (cartSuccessMessage && cartSuccessMessage.length) {
			cartSuccessMessage.text(s.addedMessage || 'Added to cart successfully.');
		}
		if (cartSuccessLayer && cartSuccessLayer.length) {
			cartSuccessLayer.attr('aria-hidden', 'false').addClass('is-open');
		}
	}

	function refreshCartUi() {
		$(document.body).trigger('wc_fragment_refresh');
		$(document.body).trigger('updated_wc_div');
	}

	function guideToVariantSelection() {
		var form = $('form.variations_form').first();
		var target = form.length ? form : $('form.cart').first();
		if (!target.length) return;
		setTimeout(function () {
			var top = Math.max((target.offset() ? target.offset().top : 0) - 120, 0);
			$('html, body').stop(true).animate({ scrollTop: top }, 280);
			target.addClass('etryon-tryon-variant-focus');
			var firstUnselected = form.find('select').filter(function () {
				return !$(this).val();
			}).first();
			var focusTarget = firstUnselected.length ? firstUnselected : target.find('select, input, button').filter(':visible').first();
			if (focusTarget.length) {
				focusTarget.trigger('focus');
			}
			setTimeout(function () {
				target.removeClass('etryon-tryon-variant-focus');
			}, 1800);
		}, 120);
	}

	function persistResultState(resultUrl, variationId) {
		if (!resultUrl || !currentProductId) return;
		savedResultState = {
			productId: String(currentProductId),
			variationId: variationId || 0,
			resultUrl: resultUrl,
			garmentUrl: currentGarmentUrl || '',
			photoUrl: currentPhotoUrl || ''
		};
	}

	function restoreSavedResultState(productId) {
		if (!savedResultState || !savedResultState.resultUrl) return false;
		if (String(savedResultState.productId) !== String(productId)) return false;
		if (!currentVariationId && savedResultState.variationId) {
			currentVariationId = savedResultState.variationId;
		}
		if (!currentGarmentUrl && savedResultState.garmentUrl) {
			currentGarmentUrl = savedResultState.garmentUrl;
		}
		if (!currentPhotoUrl && savedResultState.photoUrl) {
			currentPhotoUrl = savedResultState.photoUrl;
		}
		updatePhotoState();
		resultImg.attr('src', savedResultState.resultUrl);
		var avatarResult = modal.find('.etryon-tryon-result-product-avatar-img');
		if (avatarResult.length) {
			avatarResult.attr('src', currentGarmentUrl || savedResultState.garmentUrl || '');
		}
		addToCartBtn.data('product_id', currentProductId).data('variation_id', currentVariationId || savedResultState.variationId || 0);
		showResultHeader();
		uploadZone.hide();
		if (uploadHint && uploadHint.length) {
			uploadHint.hide();
		}
		progressWrap.hide();
		resultWrap.show();
		setHeaderIconMode('history');
		if (stepFooter.length) stepFooter.attr('aria-hidden', 'true');
		addToCartCompleted = false;
		schedulePostTryonOffer();
		return true;
	}

	$(document).on('click', '.etryon-tryon-notice-close', function () {
		hideNotice();
	});

	function applyThemePrimaryStyles() {
		var styleLocks = (window.etryonTryon && window.etryonTryon.styleLocks) || {};
		if (typeof window.etryonSyncTryonFromTheme === 'function') {
			window.etryonSyncTryonFromTheme();
		}
		var btn =
			document.querySelector('form.cart .single_add_to_cart_button') ||
			document.querySelector('form.cart input.single_add_to_cart_button') ||
			document.querySelector('.single_add_to_cart_button') ||
			document.querySelector('.woocommerce button.button.alt') ||
			document.querySelector('button.button') ||
			document.querySelector('a.button');
		if (btn && window.getComputedStyle && modal.length && modal[0]) {
			var cs = window.getComputedStyle(btn);
			var bg = cs.backgroundColor || '';
			var color = cs.color || '';
			var radius = cs.borderRadius || '';
			if (bg && !styleLocks.primaryColor) modal[0].style.setProperty('--etryon-primary-bg', bg);
			if (color) modal[0].style.setProperty('--etryon-primary-fg', color);
			if (radius) modal[0].style.setProperty('--etryon-primary-radius', radius);
		}
		try {
			if (window.getComputedStyle && modal.length && modal[0]) {
				var bodyEl = document.body;
				if (bodyEl) {
					var bodyFont = window.getComputedStyle(bodyEl).fontFamily || '';
					if (bodyFont && !styleLocks.fontText) modal[0].style.setProperty('--etryon-font-body', bodyFont);
				}
				var displayEl =
					document.querySelector('.site-title, .site-branding, .main-navigation a, .menu a, .navbar a, h1, .entry-title, .woocommerce-products-header__title') ||
					document.querySelector('h1');
				if (displayEl) {
					var displayFont = window.getComputedStyle(displayEl).fontFamily || '';
					if (displayFont && !styleLocks.fontTitle) modal[0].style.setProperty('--etryon-font-display', displayFont);
				}
			}
		} catch (e) {}
	}

	function updatePhotoState() {
		var hasPhoto = !!currentPhotoUrl;
		modal.toggleClass('etryon-step2', hasPhoto);
		if (lookStrip.length) lookStrip.toggle(!hasPhoto);
		uploadActions.toggle(!hasPhoto);
		if (hasPhoto) recentPanel.hide();
		if (step2Actions.length) step2Actions.toggle(hasPhoto);
		if (changePhotoBtn.length) {
			var previewInner = previewWrap.find('.etryon-tryon-preview-inner');
			if (hasPhoto && previewInner.length) {
				changePhotoBtn.detach().appendTo(previewInner);
			} else if (!hasPhoto) {
				changePhotoBtn.detach().prependTo(step2Actions);
			}
		}
		if (productCard.length) productCard.toggleClass('is-visible', !hasPhoto);
		updateStepIndicator(hasPhoto ? 2 : 1);
		setHeaderIconMode(hasPhoto ? 'back' : 'history');
		if (hasPhoto) {
			updateGenerateBtnGarmentPreview();
			startTryBtnTiming();
			schedulePrefetch();
		} else {
			invalidatePrefetch();
			resetTryBtnTiming();
			removePostTryonOffer();
			addToCartCompleted = false;
		}
	}

	function setPreviewWithChangeButton(url) {
		previewWrap.html(
			'<div class="etryon-tryon-preview-inner">' +
				'<img src="' + url + '" alt="" />' +
			'</div>'
		);
	}

	function setHeaderIconMode(mode) {
		if (!historyToggle.length || !historyToggleSvg.length) return;
		if (headerIconMode === mode) return;
		headerIconMode = mode;
		if (mode === 'none') {
			historyToggle.attr('aria-label', '').attr('tabindex', '-1').css('visibility', 'hidden');
			return;
		}
		historyToggle.attr('tabindex', '0').css('visibility', '');
		if (mode === 'back') {
			historyToggle.attr('aria-label', 'Back');
			historyToggleSvg.html('<path d="' + BACK_ICON_PATH + '"></path>');
		} else {
			historyToggle.attr('aria-label', 'View your try-ons');
			historyToggleSvg.html('<path d="' + HISTORY_ICON_PATH + '"></path>');
		}
	}

	function resolveSelectedVariationImage(form, variationId) {
		var $form = form && form.length ? form : $('form.variations_form').first();
		var vid = parseInt(variationId || 0, 10) || 0;
		if (!$form.length || !vid) return '';

		var variations = $form.data('product_variations');
		if ($.isArray(variations)) {
			for (var i = 0; i < variations.length; i++) {
				var v = variations[i];
				if (!v) continue;
				var vId = parseInt(v.variation_id || 0, 10) || 0;
				if (vId !== vid) continue;
				var vImg = (v.image && (v.image.full_src || v.image.src || v.image.url)) || '';
				if (vImg) return String(vImg);
			}
		}

		var selectedGalleryImg = $form.closest('.product').find('.woocommerce-product-gallery__wrapper .woocommerce-product-gallery__image img').first().attr('src');
		return selectedGalleryImg ? String(selectedGalleryImg) : '';
	}

	function openModal(productId, variationId, imageUrl, productTitleText, productPriceText) {
		currentProductId = productId;
		currentVariationId = variationId || 0;
		currentGarmentUrl = imageUrl || '';
		currentProductTitleText = productTitleText || '';
		currentProductPriceText = productPriceText || '';
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		modal.removeClass('etryon-state-generating etryon-state-result');
		stopPixelLoader();
		removePostTryonOffer();
		addToCartCompleted = false;
		uploadZone.show();
		hideUploadOverlay();
		previewWrap.empty();
		resultWrap.hide();
		progressWrap.hide();
		if (uploadHint && uploadHint.length) {
			uploadHint.show();
		}
		resetProgress();
		currentPhotoUrl = '';
		updatePhotoState();
		modal.attr('aria-hidden', 'false');
		applyThemePrimaryStyles();
		trackEvent('modal_open');

		var modalTitleEl = modal.find('#etryon-tryon-modal-title');
		if (modalTitleEl.length && s.modalTitle) modalTitleEl.text(s.modalTitle);

		if (stepFooter.length) {
			var step1 = s.step1Text || 'Upload image';
			var step2 = s.step2Text || 'Try it on';
			var label1 = 'Step 1 of 2: ' + step1;
			var label2 = 'Step 2 of 2: ' + step2;
			stepFooter.attr('data-step1-label', label1);
			stepFooter.attr('data-step2-label', label2);
			stepFooter.data('step1-label', label1);
			stepFooter.data('step2-label', label2);
		}

		modal.find('.etryon-tryon-header-history .etryon-tryon-title').each(function () {
			if (s.historyTitle) $(this).text(s.historyTitle);
		});

		var bottomTermsEl = bottomDisclaimer.find('.etryon-tryon-disclaimer-text');
		if (bottomTermsEl && bottomTermsEl.length && s.bottomTerms) {
			bottomTermsEl.text(s.bottomTerms);
		}

		var aiDisclaimerEl = modal.find('.etryon-tryon-progress-disclaimer');
		if (aiDisclaimerEl && aiDisclaimerEl.length && s.aiDisclaimer) {
			aiDisclaimerEl.text(s.aiDisclaimer);
		}

		var resultTitleEl = modal.find('.etryon-tryon-result-title');
		if (resultTitleEl && resultTitleEl.length && s.resultTitle) resultTitleEl.text(s.resultTitle);

		var resultSubtitleEl = modal.find('.etryon-tryon-result-subtitle');
		if (resultSubtitleEl && resultSubtitleEl.length && s.resultSubtitle) resultSubtitleEl.text(s.resultSubtitle);

		var uploadBtnText = modal.find('.etryon-tryon-upload-btn .etryon-tryon-btn-text');
		if (uploadBtnText && uploadBtnText.length && s.uploadPhotoBtn) uploadBtnText.text(s.uploadPhotoBtn);
		var recentBtnText = modal.find('.etryon-tryon-recent-btn .etryon-tryon-btn-text');
		if (recentBtnText && recentBtnText.length && s.recentPhotoBtn) recentBtnText.text(s.recentPhotoBtn);

		var regenLabel = modal.find('.etryon-tryon-regenerate-btn .etryon-tryon-result-btn-label');
		if (regenLabel && regenLabel.length && s.regenerateBtn) regenLabel.text(s.regenerateBtn);
		var downloadLabel = modal.find('.etryon-tryon-download-btn .etryon-tryon-result-btn-label');
		if (downloadLabel && downloadLabel.length && s.downloadBtn) downloadLabel.text(s.downloadBtn);

		if (addToCartLabel && addToCartLabel.length && s.addToCart) {
			addToCartBaseText = String(s.addToCart);
			addToCartLabel.text(addToCartBaseText);
		}

		if (cartSuccessMessage && cartSuccessMessage.length && s.addedMessage) {
			cartSuccessMessage.text(s.addedMessage);
		}
		if (continueShoppingBtn && continueShoppingBtn.length && s.continueShopping) {
			continueShoppingBtn.text(s.continueShopping);
		}
		if (viewCartBtn && viewCartBtn.length && s.viewCart) {
			viewCartBtn.text(s.viewCart);
		}

		var avatarImg = modal.find('.etryon-tryon-product-avatar-img');
		if (avatarImg.length) {
			if (currentGarmentUrl) {
				avatarImg.attr('src', currentGarmentUrl).show();
			} else {
				avatarImg.attr('src', '').hide();
			}
		}
		showMainView();
		var form = $('form.variations_form').first();
		if (form.length && form.data('product_id')) {
			var vid = form.find('input[name="variation_id"]').val();
			if (vid) {
				currentVariationId = parseInt(vid, 10);
				var selectedVarImage = resolveSelectedVariationImage(form, currentVariationId);
				if (selectedVarImage) currentGarmentUrl = selectedVarImage;
			}
		}
		addToCartBtn.data('product_id', currentProductId).data('variation_id', currentVariationId || 0);
		resetAddToCartState();
		generateBtn = modal.find('.etryon-tryon-generate-btn');
		if (!generateBtn.length) {
			generateBtn = $(
				'<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-generate-btn">' +
					'<span class="etryon-tryon-generate-product-thumb" aria-hidden="true" hidden>' +
						'<img class="etryon-tryon-generate-product-thumb-img" src="" alt="" decoding="async" />' +
					'</span>' +
					'<span class="etryon-tryon-generate-btn-label">Try it on now</span>' +
				'</button>'
			);
			(step2Actions.length ? step2Actions : uploadZone).append(generateBtn);
		}
		var genLabel = generateBtn.find('.etryon-tryon-generate-btn-label');
		if (genLabel.length && s.generateNowBtn) {
			genLabel.text(s.generateNowBtn);
		} else if (generateBtn.length && s.generateNowBtn && !genLabel.length) {
			generateBtn.text(s.generateNowBtn);
		}
		updateStepIndicator(1);
		if (stepFooter.length) stepFooter.attr('aria-hidden', 'false');
		updateProductCard();
		updateAddToCartLabelWithPrice();
		if (productCard.length) productCard.addClass('is-visible');
		if (restoreSavedResultState(productId)) {
			return;
		}
	}

	function stopCameraTracks() {
		if (!cameraVideo) return;
		var stream = cameraVideo.srcObject;
		if (stream && stream.getTracks) {
			stream.getTracks().forEach(function (t) { t.stop(); });
		}
		cameraVideo.srcObject = null;
	}

	function openCameraLayer() {
		if (!cameraFullscreen.length) return;
		cameraFullscreen.addClass('is-open').attr('aria-hidden', 'false');
		if (typeof document !== 'undefined' && document.body) {
			document.body.classList.add('etryon-tryon-camera-fs-open');
		}
	}

	function closeCameraLayer() {
		if (!cameraFullscreen.length) return;
		cameraFullscreen.removeClass('is-open').attr('aria-hidden', 'true');
		if (typeof document !== 'undefined' && document.body) {
			document.body.classList.remove('etryon-tryon-camera-fs-open');
		}
	}

	function stopActiveCamera() {
		stopCameraTracks();
		closeCameraLayer();
		var $camBtn = modal.find('.etryon-tryon-camera-btn');
		$camBtn.off('click.etryonCapture');
		var $camTxt = $camBtn.find('.etryon-tryon-btn-text');
		if ($camTxt.length) $camTxt.text('');
	}

	modal.on('click', '.etryon-tryon-camera-fullscreen-close', function (e) {
		e.preventDefault();
		e.stopPropagation();
		stopActiveCamera();
	});
	modal.on('click', '.etryon-tryon-camera-fullscreen-flip', function (e) {
		e.preventDefault();
		e.stopPropagation();
		flipCameraFacing();
	});
	modal.on('click', '.etryon-tryon-camera-fullscreen-capture', function (e) {
		e.preventDefault();
		e.stopPropagation();
		captureCameraPhoto();
	});

	function closeModal() {
		pollAborted = true;
		invalidatePrefetch();
		removePostTryonOffer();
		closeImageViewer();
		if (pollTimer) clearTimeout(pollTimer);
		resetProgress();
		savedResultState = null;
		hideCartSuccessLayer();
		stopActiveCamera();
		modal.attr('aria-hidden', 'true');
		stopPixelLoader();
		hideUploadOverlay();
	}

	// The backdrop is informational only. A try-on can contain an in-progress
	// upload or result, so it must only be closed with its explicit close button.
	backdrop.on('click', function (e) {
		e.preventDefault();
		e.stopPropagation();
	});
	closeBtn.on('click', closeModal);

	if (cartSuccessBackdrop.length) {
		cartSuccessBackdrop.on('click', function () {
			hideCartSuccessLayer();
		});
	}

	function updateStepIndicator(step) {
		if (!stepFooter.length) return;
		stepFooter.attr('data-step', step);
		var label = step === 1 ? stepFooter.data('step1-label') : stepFooter.data('step2-label');
		if (stepLabel.length && label) stepLabel.text(label);
	}

	function updateGenerateBtnGarmentPreview() {
		var btn = modal.find('.etryon-tryon-generate-btn');
		if (!btn.length) return;
		var thumbWrap = btn.find('.etryon-tryon-generate-product-thumb');
		var thumbImg = btn.find('.etryon-tryon-generate-product-thumb-img');
		if (!thumbImg.length) return;
		var url = String(currentGarmentUrl || '').trim();
		var altText = String(currentProductTitleText || '').trim();
		if (url) {
			thumbImg.attr('src', url).attr('alt', altText);
			if (thumbWrap.length) thumbWrap.removeAttr('hidden').show();
		} else {
			thumbImg.attr('src', '').attr('alt', '');
			if (thumbWrap.length) thumbWrap.attr('hidden', 'hidden').hide();
		}
	}

	function updateProductCard() {
		if (!productCard.length && !imageViewerProductName.length && !imageViewerProductPrice.length && !imageViewerProductImg.length) return;
		var nameFromDomEl = document.querySelector('.product_title, h1.product_title, .entry-title, h1.entry-title');
		var nameFromDom = nameFromDomEl ? (nameFromDomEl.textContent || '').trim() : '';
		var name = currentProductTitleText || nameFromDom || '';
		if (productCardName.length) productCardName.text(name);
		if (imageViewerProductName.length) imageViewerProductName.text(name);

		function escapeHtml(str) {
			return String(str || '').replace(/[&<>"']/g, function (m) {
				return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m] || m);
			});
		}

		function extractCurrencyAmounts(text) {
			return extractPriceTokens(text);
		}

		function looksLikeRangeText(rawText) {
			var t = String(rawText || '');
			if (!t) return false;
			return (
				t.indexOf('–') >= 0 ||
				t.indexOf('—') >= 0 ||
				t.indexOf(' - ') >= 0 ||
				t.indexOf('&ndash;') >= 0
			);
		}

		function formatPriceDisplay(raw, options) {
			var rawText = String(raw || '').trim();
			if (!rawText) return '';
			options = options || {};
			var prices = extractCurrencyAmounts(rawText);

			if (options.treatAsRange && prices.length >= 2) {
				var rangeMin = prices[0];
				var rangeMax = prices[prices.length - 1];
				var rangeText = rangeMin === rangeMax ? rangeMin : (rangeMin + ' – ' + rangeMax);
				return (
					'<span class="etryon-tryon-product-price-current">' +
					escapeHtml(rangeText) +
					'</span>'
				);
			}

			if (prices.length >= 2) {
				var original = prices[0];
				var current = prices[prices.length - 1];
				if (original && current && original !== current) {
					return (
						'<span class="etryon-tryon-product-price-original">' +
						escapeHtml(original) +
						'</span> ' +
						'<span class="etryon-tryon-product-price-current">' +
						escapeHtml(current) +
						'</span>'
					);
				}
				return (
					'<span class="etryon-tryon-product-price-current">' +
					escapeHtml(current || original) +
					'</span>'
				);
			}

			if (prices.length === 1) {
				return (
					'<span class="etryon-tryon-product-price-current">' + escapeHtml(prices[0]) + '</span>'
				);
			}

			return escapeHtml(rawText);
		}

		var priceFromDom = '';
		var priceContainer = document.querySelector('.summary .price, .entry-summary .price, .price');
		if (priceContainer) priceFromDom = getVisibleText(priceContainer);

		var form = $('form.variations_form').first();
		var hasVariations = !!form.length;
		var selectedVariationId = currentVariationId || parseInt((form.find('input[name="variation_id"]').val() || '0'), 10) || 0;
		var isVariationSelected = !!selectedVariationId;

		var rawPriceText = currentProductPriceText || priceFromDom || '';
		if (productCardPrice.length || imageViewerProductPrice.length) {
			var prices = extractCurrencyAmounts(rawPriceText);
			var minPrice = prices.length ? prices[0] : '';
			var maxPrice = prices.length ? prices[prices.length - 1] : '';
			var treatAsRange =
				hasVariations &&
				!isVariationSelected &&
				looksLikeRangeText(rawPriceText) &&
				!!minPrice &&
				!!maxPrice &&
				minPrice !== maxPrice;
			var display = rawPriceText ? formatPriceDisplay(rawPriceText, { treatAsRange: treatAsRange }) : '';
			productCardPrice.add(imageViewerProductPrice).each(function () {
				var priceEl = $(this);
				if (display) {
					priceEl.html(display).show();
				} else {
					priceEl.empty().hide();
				}
			});
		}
		if (productCardImg.length) {
			if (currentGarmentUrl) {
				productCardImg.attr('src', currentGarmentUrl).attr('alt', name).show();
			} else {
				productCardImg.attr('src', '').attr('alt', '').hide();
			}
		}
		if (imageViewerProductImg.length) {
			if (currentGarmentUrl) {
				imageViewerProductImg.attr('src', currentGarmentUrl).attr('alt', name).show();
			} else {
				imageViewerProductImg.attr('src', '').attr('alt', '').hide();
			}
		}
		if (productCardKicker.length) {
			productCardKicker.toggle(!!name || !!currentGarmentUrl);
		}
		updateGenerateBtnGarmentPreview();
	}

	function updateAddToCartLabelWithPrice() {
		var labels = addToCartLabel.add(imageViewerAddToCartLabel);
		if (!labels.length || !addToCartBaseText) return;
		function extractCurrencyAmounts(text) {
			return extractPriceTokens(text);
		}

		var priceContainer = document.querySelector('.summary .price, .entry-summary .price, .price');
		var priceFromDom = '';
		if (priceContainer) priceFromDom = getVisibleText(priceContainer);

		var form = $('form.variations_form').first();
		var hasVariations = !!form.length;
		var selectedVariationId = currentVariationId || parseInt((form.find('input[name="variation_id"]').val() || '0'), 10) || 0;
		var isVariationSelected = !!selectedVariationId;

		var rawPriceText = currentProductPriceText || priceFromDom || '';
		var prices = extractCurrencyAmounts(rawPriceText);
		var minPrice = prices.length ? prices[0] : '';
		var maxPrice = prices.length ? prices[prices.length - 1] : '';
		var treatAsRange =
			hasVariations &&
			!isVariationSelected &&
			(rawPriceText.indexOf('–') >= 0 || rawPriceText.indexOf('—') >= 0 || rawPriceText.indexOf(' - ') >= 0) &&
			!!minPrice &&
			!!maxPrice &&
			minPrice !== maxPrice;
		var priceText = '';
		if (treatAsRange) {
			priceText = minPrice === maxPrice ? minPrice : (minPrice + ' – ' + maxPrice);
		} else {
			priceText = prices.length ? prices[prices.length - 1] : rawPriceText;
		}
		if (priceText) labels.text(addToCartBaseText + ' - ' + priceText);
		else labels.text(addToCartBaseText);
	}

	function escapeVariantHtml(str) {
		return String(str || '').replace(/[&<>"']/g, function (m) {
			return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m] || m);
		});
	}

	function getVariationForm() {
		return $('form.variations_form').first();
	}

	function getProductVariations($form) {
		if (!$form || !$form.length) return [];
		var variations = $form.data('product_variations');
		if (!$.isArray(variations)) {
			var raw = $form.attr('data-product_variations');
			if (raw) {
				try {
					variations = JSON.parse(raw);
				} catch (e) {
					variations = [];
				}
			}
		}
		return $.isArray(variations) ? variations : [];
	}

	function getVariationAttributes($form) {
		var attrs = [];
		if (!$form || !$form.length) return attrs;
		$form.find('select[name^="attribute_"]').each(function () {
			var select = $(this);
			var name = select.attr('name') || '';
			if (!name) return;
			var label = '';
			var id = select.attr('id');
			if (id) {
				var labelEl = $form.find('label[for="' + id.replace(/"/g, '\\"') + '"]').first();
				if (labelEl.length) label = $.trim(labelEl.text());
			}
			if (!label) label = name.replace(/^attribute_/, '').replace(/^pa_/, '').replace(/[_-]+/g, ' ');
			var values = [];
			select.find('option').each(function () {
				var opt = $(this);
				var value = String(opt.attr('value') || '');
				if (!value) return;
				values.push({ value: value, label: $.trim(opt.text()) || value });
			});
			if (values.length) attrs.push({ name: name, label: label, values: values });
		});
		return attrs;
	}

	function captureCurrentResultAttributes($form, attrs, variations) {
		selectedResultAttributes = {};
		attrs.forEach(function (attr) {
			var value = String($form.find('[name="' + attr.name.replace(/"/g, '\\"') + '"]').val() || '');
			if (value) selectedResultAttributes[attr.name] = value;
		});
		if (Object.keys(selectedResultAttributes).length === attrs.length) return;
		var vid = currentVariationId || parseInt(($form.find('input[name="variation_id"]').val() || '0'), 10) || 0;
		if (vid && $.isArray(variations)) {
			var found = variations.find(function (v) {
				return parseInt(v.variation_id || 0, 10) === vid;
			});
			if (found && found.attributes) {
				attrs.forEach(function (attr) {
					var value = found.attributes[attr.name] || '';
					if (value) selectedResultAttributes[attr.name] = value;
				});
			}
		}
	}

	function variationMatchesAttributes(variation, attrsToMatch) {
		if (!variation || !variation.attributes) return false;
		for (var name in attrsToMatch) {
			if (!Object.prototype.hasOwnProperty.call(attrsToMatch, name)) continue;
			var wanted = String(attrsToMatch[name] || '');
			var actual = String(variation.attributes[name] || '');
			if (actual && wanted && actual !== wanted) return false;
			if (!actual && wanted) continue;
			if (!wanted) return false;
		}
		return true;
	}

	function isWooVariationAvailable(variation) {
		return !!(variation && variation.is_in_stock !== false && variation.is_purchasable !== false && variation.variation_is_active !== false);
	}

	function selectedWooVariation(attrs, variations) {
		if (!attrs.length) return null;
		for (var i = 0; i < attrs.length; i += 1) {
			if (!selectedResultAttributes[attrs[i].name]) return null;
		}
		return variations.find(function (variation) {
			return variationMatchesAttributes(variation, selectedResultAttributes);
		}) || null;
	}

	function attrValueCanLeadToAvailableVariation(attrName, value, variations) {
		var candidate = $.extend({}, selectedResultAttributes);
		candidate[attrName] = value;
		return variations.some(function (variation) {
			return isWooVariationAvailable(variation) && variationMatchesAttributes(variation, candidate);
		});
	}

	function syncWooResultVariantState(attrs, variations) {
		var buttons = addToCartBtn.add(imageViewerAddToCartBtn);
		var offerButtons = modal.find('.etryon-tryon-post-offer__cta');
		if (!attrs.length) {
			buttons.prop('disabled', false).attr('aria-disabled', 'false');
			offerButtons.prop('disabled', false).attr('aria-disabled', 'false');
			return true;
		}
		var variation = selectedWooVariation(attrs, variations);
		var canAdd = !!(variation && isWooVariationAvailable(variation));
		if (variation && variation.variation_id) {
			currentVariationId = parseInt(variation.variation_id, 10) || 0;
			addToCartBtn.data('variation_id', currentVariationId);
		}
		buttons.prop('disabled', false).attr('aria-disabled', canAdd ? 'false' : 'true');
		offerButtons.prop('disabled', false).attr('aria-disabled', canAdd ? 'false' : 'true');
		updateAddToCartLabelWithPrice();
		return canAdd;
	}

	function promptSelectRequiredOptions() {
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		showNotice(s.selectOptions || 'Please choose all required options.');
		var target = $('body').hasClass('etryon-tryon-image-viewer-open')
			? imageViewer.find('.etryon-tryon-variant-selector:visible').first()
			: $();
		if (!target.length) {
			target = resultVariantSelectors().filter(':visible').first();
		}
		if (!target.length) return;
		target.addClass('etryon-tryon-variant-focus');
		try {
			target[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
		} catch (e) {
			target[0].scrollIntoView();
		}
		setTimeout(function () {
			target.removeClass('etryon-tryon-variant-focus');
		}, 1800);
	}

	function resultVariantSelectors() {
		var selectors = modal.find('.etryon-tryon-variant-selector');
		if (imageViewer && imageViewer.length) {
			selectors = selectors.add(imageViewer.find('.etryon-tryon-variant-selector'));
		}
		return selectors;
	}

	function renderWooResultVariantSelector() {
		var selectors = resultVariantSelectors();
		if (!selectors.length) return;
		var form = getVariationForm();
		var attrs = getVariationAttributes(form);
		var variations = getProductVariations(form);
		if (!form.length || !attrs.length || !variations.length) {
			selectors.hide().empty();
			addToCartBtn.add(imageViewerAddToCartBtn).prop('disabled', false).attr('aria-disabled', 'false');
			modal.find('.etryon-tryon-post-offer__cta').prop('disabled', false).attr('aria-disabled', 'false');
			return;
		}
		captureCurrentResultAttributes(form, attrs, variations);
		drawWooResultVariantSelector(attrs, variations);
	}

	function drawWooResultVariantSelector(attrs, variations) {
		var html = attrs.map(function (attr) {
			var buttons = attr.values.map(function (item) {
				var selected = String(selectedResultAttributes[attr.name] || '') === String(item.value || '');
				var available = attrValueCanLeadToAvailableVariation(attr.name, item.value, variations);
				return (
					'<button type="button" class="etryon-tryon-variant-option' +
					(selected ? ' is-selected' : '') +
					(available ? '' : ' is-unavailable') +
					'" data-attribute-name="' + escapeVariantHtml(attr.name) + '" data-attribute-value="' + escapeVariantHtml(item.value) + '"' +
					(available ? '' : ' disabled') +
					'>' + escapeVariantHtml(item.label) + '</button>'
				);
			}).join('');
			return (
				'<div class="etryon-tryon-variant-group">' +
					'<p class="etryon-tryon-variant-label">' + escapeVariantHtml(attr.label) + '</p>' +
					'<div class="etryon-tryon-variant-options">' + buttons + '</div>' +
				'</div>'
			);
		}).join('');
		syncWooResultVariantState(attrs, variations);
		resultVariantSelectors().html(html).show();
	}

	function selectedResultAttributePayload() {
		var payload = {};
		Object.keys(selectedResultAttributes || {}).forEach(function (name) {
			if (name && /^attribute_/.test(name)) {
				payload[name] = selectedResultAttributes[name];
			}
		});
		return payload;
	}

	function showMainView() {
		modal.removeClass('etryon-view-history');
		headerMainFull.show();
		headerMainCompact.hide();
		headerHistory.hide();
		panelTryon.show();
		panelHistory.hide();
		var isResultVisible = resultWrap && resultWrap.length && resultWrap.is(':visible');
		modal.toggleClass('etryon-state-result', !!isResultVisible);
		if (productCard.length && !isResultVisible) {
			productCard.addClass('is-visible');
		}
		if (bottomDisclaimer.length && !isResultVisible) {
			bottomDisclaimer.show();
		}
		updateProductCard();
		if (stepFooter.length) stepFooter.attr('aria-hidden', isResultVisible ? 'true' : 'false');
		if (!isResultVisible) {
			updateStepIndicator(progressWrap.is(':visible') ? 2 : 1);
		}
	}

	function showResultHeader() {
		headerMainFull.show();
		headerHistory.hide();
		headerMainCompact.hide();
		if (productCard.length) productCard.removeClass('is-visible');
		if (bottomDisclaimer.length) bottomDisclaimer.hide();
		updateAddToCartLabelWithPrice();
	}

	function resetProgress() {
		progressValue = 0;
		if (progressTimer) {
			clearInterval(progressTimer);
			progressTimer = null;
		}
		if (progressBarInner && progressBarInner.length) {
			progressBarInner.css('width', '0%');
		}
		if (progressStage && progressStage.length) {
			progressStage.text('');
		}
	}

	function updateProgressStageText() {
		if (!progressStage || !progressStage.length) return;
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		var txt;
		if (progressValue < 30) {
			txt = s.generatingStage1 || 'Analyzing your photo and body shape…';
		} else if (progressValue < 70) {
			txt = s.generatingStage2 || 'Letting AI dress you in this garment…';
		} else {
			txt = s.generatingStage3 || 'Adding final lighting and details…';
		}
		progressStage.text(txt);
		if (generatingBadge && generatingBadge.length) {
			generatingBadge.text(txt);
		}
	}

	function updateProgressMeta() {
		if (progressPercent && progressPercent.length) {
			progressPercent.text(Math.round(progressValue) + '%');
		}
		if (progressMetaLeft && progressMetaLeft.length) {
			var s = (window.etryonTryon && window.etryonTryon.strings) || {};
			var label = s.generatingMetaLeft || 'Processing';
			progressMetaLeft.text(label);
		}
	}

	function startFakeProgress() {
		resetProgress();
		if (!progressBarInner || !progressBarInner.length) return;
		var startTime = Date.now();
		var targetMs = (window.etryonTryon && window.etryonTryon.progressTo95Ms) || 45000;
		var targetPct = 95;
		updateProgressStageText();
		updateProgressMeta();
		progressTimer = setInterval(function () {
			if (progressValue >= targetPct) {
				return;
			}
			var elapsed = Date.now() - startTime;
			var t = Math.min(1, elapsed / targetMs);
			var eased = 1 - Math.pow(1 - t, 1.65);
			var next = eased * targetPct + Math.random() * 0.4;
			if (next > progressValue) {
				progressValue = Math.min(targetPct, next);
				progressBarInner.css('width', progressValue + '%');
				updateProgressStageText();
				updateProgressMeta();
			}
		}, 350);
	}

	function finishProgress() {
		progressValue = 100;
		if (progressBarInner && progressBarInner.length) {
			progressBarInner.css('width', '100%');
		}
		updateProgressMeta();
		if (progressTimer) {
			clearInterval(progressTimer);
			progressTimer = null;
		}
	}

	function showHistoryView() {
		modal.addClass('etryon-view-history');
		headerMainFull.hide();
		headerMainCompact.hide();
		headerHistory.show();
		panelTryon.hide();
		panelHistory.show();
		if (productCard.length) productCard.removeClass('is-visible');
		if (stepFooter.length) stepFooter.attr('aria-hidden', 'true');
		if (historyCountEl && historyCountEl.length) {
			historyCountEl.text('');
		}
		loadHistory(1);
	}

	historyToggle.on('click', function () {
		if (modal.hasClass('etryon-state-generating')) {
			return;
		}
		if (panelHistory.is(':visible')) {
			showMainView();
			return;
		}
		if (resultWrap.is(':visible')) {
			showHistoryView();
			return;
		}
		if (modal.hasClass('etryon-step2')) {
			invalidatePrefetch();
			currentPhotoUrl = '';
			previewWrap.empty();
			updatePhotoState();
			return;
		}
		showHistoryView();
	});

	if (historyBackBtn && historyBackBtn.length) {
		historyBackBtn.on('click', function () {
			showMainView();
		});
	}

	function updateHistoryPager() {
		if (!historyPager.length) return;
		historyPager.attr('aria-hidden', historyTotalPages <= 1 ? 'true' : 'false');
		if (historyTotalPages <= 1) {
			historyPager.hide();
			return;
		}
		historyPager.show();
		if (historyPageEl.length) historyPageEl.text(historyPage + ' / ' + historyTotalPages);
		if (historyPrevBtn.length) historyPrevBtn.prop('disabled', historyPage <= 1);
		if (historyNextBtn.length) historyNextBtn.prop('disabled', historyPage >= historyTotalPages);
	}

	function historyItemBelongsToCurrentProduct(item) {
		var itemProductId = parseInt((item && item.product_id) || 0, 10) || 0;
		return !!(itemProductId && currentProductId && itemProductId === currentProductId);
	}

	function decodeHtmlEntities(value) {
		var text = String(value || '');
		if (!text || text.indexOf('&') === -1) return text;
		var textarea = document.createElement('textarea');
		textarea.innerHTML = text;
		return textarea.value;
	}

	function normalizePriceSourceText(value) {
		return decodeHtmlEntities(value || '')
			.replace(/\b(?:Original price was|Current price is):?/gi, ' ')
			.replace(/([0-9])\.(?=\s*(?:Rp|IDR|USD|EUR|GBP|JPY|CNY|AUD|CAD|SGD|MYR|THB|PHP|INR|KRW|[$€£¥₹₩₱฿]))/gi, '$1 ')
			.replace(/\s+/g, ' ')
			.trim();
	}

	function getVisibleText(element) {
		if (!element) return '';
		var clone = element.cloneNode(true);
		$(clone)
			.find('.screen-reader-text, .sr-only, .visually-hidden, [aria-hidden="true"]')
			.remove();
		return normalizePriceSourceText(clone.textContent || '');
	}

	function extractPriceTokens(value) {
		var text = normalizePriceSourceText(value);
		if (!text) return [];
		var currencyCodes = '(?:Rp|IDR|USD|EUR|GBP|JPY|CNY|AUD|CAD|SGD|MYR|THB|PHP|INR|KRW)';
		var currencySymbols = '[$€£¥₹₩₱฿]';
		var number = '\\d[\\d.,]*(?:\\.\\d{1,2})?';
		var re = new RegExp('(?:' + currencySymbols + '\\s*' + number + '|' + currencyCodes + '\\s*' + number + '|' + number + '\\s*' + currencyCodes + ')', 'gi');
		var matches = text.match(re);
		if (!matches || !matches.length) return [];
		var unique = [];
		matches.forEach(function (match) {
			var token = match.replace(/\s+/g, ' ').replace(/\s+([.,])/g, '$1').replace(/[.,]+$/g, '').trim();
			var normalized = token.replace(/\s+/g, '').toLowerCase();
			if (token && unique.map(function (item) { return item.normalized; }).indexOf(normalized) === -1) {
				unique.push({ normalized: normalized, token: token });
			}
		});
		return unique.map(function (item) { return item.token; });
	}

	function compactPriceText(value) {
		var text = normalizePriceSourceText(value || '');
		if (!text) return '';
		var prices = extractPriceTokens(text);
		return prices.length ? prices.join(' ') : text;
	}

	function setImageViewerProductDetails(details) {
		details = details || {};
		var title = decodeHtmlEntities(details.title || '').trim();
		var price = compactPriceText(details.price || '');
		var image = String(details.image || '').trim();
		var url = String(details.url || '').trim();
		if (imageViewerProductName.length) imageViewerProductName.text(title);
		if (imageViewerProductPrice.length) {
			if (price) imageViewerProductPrice.text(price).show();
			else imageViewerProductPrice.text('').hide();
		}
		if (imageViewerProductImg.length) {
			imageViewerProductImg.attr('src', image || '').attr('alt', title);
		}
		if (imageViewerViewProductBtn.length) {
			if (url) imageViewerViewProductBtn.attr('href', url).show();
			else imageViewerViewProductBtn.attr('href', '#').hide();
		}
	}

	function setImageViewerMode(mode) {
		if (!imageViewer.length) return;
		mode = mode || 'current';
		imageViewer
			.toggleClass('is-image-only', mode === 'image-only')
			.toggleClass('is-external-product', mode === 'external');
		if (mode === 'current') {
			if (imageViewerAddToCartBtn.length) imageViewerAddToCartBtn.show();
			if (imageViewerViewProductBtn.length) imageViewerViewProductBtn.hide();
		} else if (mode === 'external') {
			if (imageViewerAddToCartBtn.length) imageViewerAddToCartBtn.hide();
			if (imageViewerViewProductBtn.length) imageViewerViewProductBtn.show();
			imageViewer.find('.etryon-tryon-image-viewer-variant-selector').hide().empty();
		} else {
			if (imageViewerViewProductBtn.length) imageViewerViewProductBtn.hide();
			imageViewer.find('.etryon-tryon-image-viewer-variant-selector').hide().empty();
		}
	}

	function openImageViewer(url, options) {
		if (!imageViewer.length || !imageViewerImg.length) return;
		if (!url) return;
		options = options || {};
		var mode = options.mode || 'current';
		if (imageViewer.parent()[0] !== document.body) {
			imageViewer.appendTo(document.body);
		}
		syncImageViewerTheme();
		setImageViewerMode(mode);
		if (mode === 'current') {
			if (options.variationId) {
				currentVariationId = parseInt(options.variationId, 10) || currentVariationId;
				addToCartBtn.data('variation_id', currentVariationId || 0);
				imageViewerAddToCartBtn.data('variation_id', currentVariationId || 0);
			}
			updateProductCard();
			renderWooResultVariantSelector();
		} else if (mode === 'external') {
			setImageViewerProductDetails(options.product || {});
		}
		imageViewerImg.attr('src', url);
		$('body').addClass('etryon-tryon-image-viewer-open');
		imageViewer.attr('aria-hidden', 'false').css('display', 'flex');
	}

	function closeImageViewer() {
		if (!imageViewer.length) return;
		imageViewer.attr('aria-hidden', 'true').hide();
		$('body').removeClass('etryon-tryon-image-viewer-open');
		if (imageViewerImg.length) imageViewerImg.attr('src', '');
	}

	function syncImageViewerTheme() {
		if (!imageViewer.length || !modal.length || !modal[0] || !imageViewer[0]) return;
		var computed = window.getComputedStyle ? window.getComputedStyle(modal[0]) : null;
		var keys = [
			'--etryon-font-body',
			'--etryon-font-display',
			'--etryon-primary-bg',
			'--etryon-primary-fg',
			'--etryon-primary-bg-subtle',
			'--etryon-surface',
			'--etryon-surface-raised',
			'--etryon-text',
			'--etryon-text-secondary',
			'--etryon-text-muted',
			'--etryon-border',
			'--etryon-border-strong',
			'--etryon-radius-sm',
			'--etryon-radius-md',
			'--etryon-radius-lg',
			'--etryon-radius-full',
			'--etryon-shadow-xs',
			'--etryon-shadow-sm',
			'--etryon-shadow-md',
			'--etryon-shadow-lg',
			'--etryon-transition',
			'--etryon-space-1',
			'--etryon-space-2',
			'--etryon-space-3',
			'--etryon-space-4'
		];
		keys.forEach(function (key) {
			var value = (modal[0].style && modal[0].style.getPropertyValue(key)) || (computed ? computed.getPropertyValue(key) : '');
			if (value) imageViewer[0].style.setProperty(key, value.trim());
		});
	}

	if (imageViewerBackdrop && imageViewerBackdrop.length) {
		imageViewerBackdrop.on('click', closeImageViewer);
	}
	if (imageViewerClose && imageViewerClose.length) {
		imageViewerClose.on('click', closeImageViewer);
	}
	modal.on('click', '.etryon-tryon-result-image-button', function (e) {
		e.preventDefault();
		openImageViewer(resultImg.attr('src') || '');
	});
	modal.on('click', '.etryon-tryon-variant-option', function (e) {
		e.preventDefault();
		var btn = $(this);
		if (btn.prop('disabled')) return;
		var attrName = btn.data('attribute-name');
		var attrValue = btn.data('attribute-value');
		if (!attrName) return;
		selectedResultAttributes[String(attrName)] = String(attrValue || '');
		var form = getVariationForm();
		var attrs = getVariationAttributes(form);
		var variations = getProductVariations(form);
		drawWooResultVariantSelector(attrs, variations);
	});
	imageViewer.on('click', '.etryon-tryon-variant-option', function (e) {
		e.preventDefault();
		var btn = $(this);
		if (btn.prop('disabled')) return;
		var attrName = btn.data('attribute-name');
		var attrValue = btn.data('attribute-value');
		if (!attrName) return;
		selectedResultAttributes[String(attrName)] = String(attrValue || '');
		var form = getVariationForm();
		var attrs = getVariationAttributes(form);
		var variations = getProductVariations(form);
		drawWooResultVariantSelector(attrs, variations);
	});

	function showUploadOverlay(text) {
		if (!uploadOverlay.length) return;
		if (text && uploadOverlayText && uploadOverlayText.length) {
			uploadOverlayText.text(text);
		}
		uploadOverlay.attr('aria-hidden', 'false').css('display', 'flex');
	}

	function hideUploadOverlay() {
		if (!uploadOverlay.length) return;
		uploadOverlay.attr('aria-hidden', 'true').hide();
	}

	if (historyPrevBtn && historyPrevBtn.length) {
		historyPrevBtn.on('click', function () {
			if (historyPage <= 1) return;
			loadHistory(historyPage - 1);
		});
	}
	if (historyNextBtn && historyNextBtn.length) {
		historyNextBtn.on('click', function () {
			if (historyPage >= historyTotalPages) return;
			loadHistory(historyPage + 1);
		});
	}

	if (compactBackBtn && compactBackBtn.length) {
		compactBackBtn.on('click', function () {
			resultWrap.hide();
			progressWrap.hide();
			uploadZone.show();
			showMainView();
		});
	}

	$(document).on('click', '.etryon-tryon-btn', function () {
		var $btn = $(this);
		if ($btn.hasClass('etryon-tryon-change-photo-btn')) {
			stopActiveCamera();
			currentPhotoUrl = '';
			previewWrap.empty();
			updatePhotoState();
			return;
		}
		if ($btn.hasClass('etryon-tryon-upload-btn')) {
			fileInput.trigger('click');
			return;
		}
		if ($btn.hasClass('etryon-tryon-camera-btn')) {
			startCamera();
			return;
		}
		if ($btn.hasClass('etryon-tryon-recent-btn')) {
			toggleRecentUploads();
			return;
		}
		if ($btn.hasClass('etryon-tryon-add-to-cart')) {
			doAddToCart();
			return;
		}
		if ($btn.hasClass('etryon-tryon-image-viewer-add-to-cart')) {
			doImageViewerAddToCart();
			return;
		}
		if ($btn.hasClass('etryon-tryon-continue-shopping-btn')) {
			closeModal();
			return;
		}
		if ($btn.hasClass('etryon-tryon-view-cart-btn')) {
			var cartUrl = (window.etryonTryon && window.etryonTryon.cartUrl) || '';
			if (cartUrl) {
				trackEvent('view_cart', lastAnalyticsTaskId);
				window.location.href = cartUrl;
			}
			return;
		}
	});

	function toggleRecentUploads() {
		var panel = modal.find('.etryon-tryon-recent-panel');
		if (!panel.length) return;
		if (panel.is(':visible')) {
			panel.slideUp(150);
			return;
		}
		panel.slideDown(150);
		loadRecentUploads();
	}

	function loadRecentUploads() {
		var grid = modal.find('.etryon-tryon-recent-grid');
		if (!grid.length) return;
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		grid.html(
			'<div class="etryon-tryon-recent-state">' +
				'<span class="etryon-tryon-spinner" aria-hidden="true"></span>' +
				'<div class="etryon-tryon-recent-state-text">' + (s.recentLoading || 'Loading recent uploads…') + '</div>' +
			'</div>'
		);
		$.post(window.etryonTryon.ajaxUrl, {
			action: 'etryon_recent_uploads',
			nonce: window.etryonTryon.nonce,
			session_id: getSessionId()
		}).done(function (res) {
			if (res.data && res.data.session_id) setSessionId(res.data.session_id);
			if (!res.success || !res.data) {
				grid.html('<div class="etryon-tryon-recent-state"><div class="etryon-tryon-recent-state-text">' + (s.recentEmpty || 'No recent uploads yet.') + '</div></div>');
				return;
			}
			var items = res.data.items || [];
			if (!items.length) {
				grid.html('<div class="etryon-tryon-recent-state"><div class="etryon-tryon-recent-state-text">' + (s.recentEmpty || 'No recent uploads yet.') + '</div></div>');
				return;
			}
			grid.empty();
			items.forEach(function (it) {
				var url = it.file_url;
				if (!url) return;
				var el = $('<button type="button" class="etryon-tryon-recent-item" aria-label="Use this photo"></button>');
				el.append('<img src="' + url + '" alt="" />');
				el.on('click', function () {
					currentPhotoUrl = url;
					setPreviewWithChangeButton(url);
					updatePhotoState();
					trackEvent('upload_success');
				});
				grid.append(el);
			});
		});
	}

	async function normalizeUploadImage(file) {
		if (!file || !(file instanceof File) && !(file instanceof Blob)) return file;
		var maxDim = 1024;
		if (file.type && !/^image\//.test(file.type)) return file;
		var quality = 0.86;

		function toBitmap(f) {
			if (typeof createImageBitmap === 'function') {
				return createImageBitmap(f);
			}
			return new Promise(function (resolve, reject) {
				var img = new Image();
				var url = URL.createObjectURL(f);
				img.onload = function () {
					URL.revokeObjectURL(url);
					resolve(img);
				};
				img.onerror = function () {
					URL.revokeObjectURL(url);
					reject(new Error('image_load_failed'));
				};
				img.src = url;
			});
		}

		var bmp;
		try {
			bmp = await toBitmap(file);
		} catch (e) {
			return file;
		}
		var w = bmp.width || 0;
		var h = bmp.height || 0;
		if (!w || !h) return file;
		var needsResize = Math.max(w, h) > maxDim;
		var needsJpeg = String(file.type || '').toLowerCase() !== 'image/jpeg';
		if (!needsResize && !needsJpeg) return file;
		var scale = Math.min(1, maxDim / Math.max(w, h));
		var tw = Math.max(1, Math.round(w * scale));
		var th = Math.max(1, Math.round(h * scale));
		var canvas = document.createElement('canvas');
		canvas.width = tw;
		canvas.height = th;
		var ctx = canvas.getContext('2d');
		if (!ctx) return file;
		ctx.drawImage(bmp, 0, 0, tw, th);
		var blob = await new Promise(function (resolve) {
			canvas.toBlob(function (b) { resolve(b); }, 'image/jpeg', quality);
		});
		if (!blob) return file;
		try {
			return new File([blob], 'photo.jpg', { type: 'image/jpeg' });
		} catch (e) {
			blob.name = 'photo.jpg';
			return blob;
		}
	}

	function uploadPhotoToServer(file) {
		var startedAt = Date.now();
		function withMinSpinner(fn) {
			var elapsed = Date.now() - startedAt;
			var wait = elapsed < 600 ? 600 - elapsed : 0;
			setTimeout(fn, wait);
		}
		showUploadOverlay('Uploading photo…');
		var fd = new FormData();
		fd.append('action', 'etryon_upload_photo');
		fd.append('nonce', window.etryonTryon.nonce);
		fd.append('session_id', getSessionId());
		fd.append('photo', file, file.name || 'photo.jpg');
		return $.ajax({
			url: window.etryonTryon.ajaxUrl,
			type: 'POST',
			data: fd,
			processData: false,
			contentType: false
		}).then(function (res) {
			return new Promise(function (resolve, reject) {
				if (res.success && res.data && res.data.url) {
					if (res.data.session_id) setSessionId(res.data.session_id);
					withMinSpinner(function () {
						currentPhotoUrl = res.data.url;
						setPreviewWithChangeButton(res.data.url);
						updatePhotoState();
						hideUploadOverlay();
						trackEvent('upload_success');
						resolve(res);
					});
				} else {
					withMinSpinner(function () {
						hideUploadOverlay();
						previewWrap.empty();
						showNotice(res.data && res.data.message ? res.data.message : 'Upload failed.');
						reject(new Error('upload_failed'));
					});
				}
			});
		}).catch(function (xhr) {
			var msg = 'Upload failed.';
			if (xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
				msg = xhr.responseJSON.data.message;
			} else if (xhr && xhr.responseText) {
				try {
					var parsed = JSON.parse(xhr.responseText);
					if (parsed.data && parsed.data.message) {
						msg = parsed.data.message;
					}
				} catch (e) {}
			}
			withMinSpinner(function () {
				hideUploadOverlay();
				previewWrap.empty();
				showNotice(msg);
			});
			throw new Error('upload_failed');
		});
	}

	fileInput.on('change', function () {
		var f = this.files && this.files[0];
		if (!f) return;
		var maxBytes = (window.etryonTryon && window.etryonTryon.maxBytes) || 5242880;
		if (f.size > maxBytes) {
			showNotice(window.etryonTryon && window.etryonTryon.strings ? window.etryonTryon.strings.error : 'File too large.');
			return;
		}
		normalizeUploadImage(f).then(function (normalized) {
			return uploadPhotoToServer(normalized);
		}).catch(function () {});
		this.value = '';
	});

	function getCameraConstraints() {
		return {
			video: { facingMode: { ideal: cameraFacingMode } },
			audio: false
		};
	}

	function attachCameraStream(stream) {
		cameraVideo.muted = true;
		cameraVideo.setAttribute('playsinline', '');
		cameraVideo.srcObject = stream;
		cameraVideo.play().catch(function () {});
	}

	function flipCameraFacing() {
		if (!cameraVideo || !cameraVideo.srcObject) return;
		var prev = cameraFacingMode;
		cameraFacingMode = cameraFacingMode === 'user' ? 'environment' : 'user';
		stopCameraTracks();
		navigator.mediaDevices.getUserMedia(getCameraConstraints()).then(function (stream) {
			attachCameraStream(stream);
		}).catch(function () {
			cameraFacingMode = prev;
			var s = (window.etryonTryon && window.etryonTryon.strings) || {};
			showNotice(s.cameraFlipFailed || 'Could not switch camera.');
			navigator.mediaDevices.getUserMedia(getCameraConstraints()).then(function (stream) {
				attachCameraStream(stream);
			}).catch(function () {
				stopActiveCamera();
			});
		});
	}

	function captureCameraPhoto() {
		if (!cameraVideo || !cameraCanvas || !cameraVideo.srcObject) return;
		cameraVideo.pause();
		var ctx = cameraCanvas.getContext('2d');
		cameraCanvas.width = cameraVideo.videoWidth;
		cameraCanvas.height = cameraVideo.videoHeight;
		ctx.drawImage(cameraVideo, 0, 0);
		if (cameraVideo.srcObject && cameraVideo.srcObject.getTracks) {
			cameraVideo.srcObject.getTracks().forEach(function (t) { t.stop(); });
		}
		cameraVideo.srcObject = null;
		stopActiveCamera();
		cameraCanvas.toBlob(function (blob) {
			if (!blob) {
				showNotice((window.etryonTryon && window.etryonTryon.strings && window.etryonTryon.strings.error) || 'Something went wrong.');
				return;
			}
			normalizeUploadImage(blob).then(function (normalized) {
				return uploadPhotoToServer(normalized);
			}).catch(function () {});
		}, 'image/jpeg', 0.9);
	}

	function startCamera() {
		if (!cameraVideo || !cameraCanvas) {
			showNotice('Camera not supported.');
			return;
		}
		if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
			showNotice('Camera not supported.');
			return;
		}
		stopActiveCamera();
		cameraFacingMode = 'user';
		openCameraLayer();
		navigator.mediaDevices.getUserMedia(getCameraConstraints()).then(function (stream) {
			attachCameraStream(stream);
		}).catch(function () {
			showNotice('Camera access denied.');
			stopActiveCamera();
		});
	}

	function createTask() {
		if (generateBtn && generateBtn.length && generateBtn.prop('disabled')) {
			return;
		}
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		if (!currentPhotoUrl) {
			showNotice(s.uploadHint || 'Please upload a photo first.');
			return;
		}
		if (!currentGarmentUrl) {
			showNotice(s.error || 'Something went wrong. Please refresh the page and try again.');
			return;
		}
		var photo = currentPhotoUrl;
		if (prefetch.photoUrl === photo && prefetch.status === 'error') {
			showNotice(prefetch.errorMessage || s.error || 'Something went wrong.');
			return;
		}
		setGenerateSubmittingState();
		trackEvent('generation_started');
		if (prefetch.photoUrl === photo && prefetch.status === 'ready' && prefetch.taskId) {
			beginCreateTaskFlow(photo);
			return;
		}
		if (prefetch.photoUrl === photo && (prefetch.jqXHR || prefetch._creating)) {
			beginCreateTaskFlow(photo);
			return;
		}
		checkTryonAllowed(function (allowed, blockMsg) {
			if (!allowed) {
				clearGenerateSubmittingState();
				markTryonBlocked(blockMsg || s.error || 'Something went wrong.');
				return;
			}
			beginCreateTaskFlow(photo);
		});
	}

	function beginCreateTaskFlow(photo) {
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		pollAborted = false;
		stopBackgroundTaskPoll();
		var taskDispatched = false;
		enterGeneratingUI();

		function onTaskError(msg, keepPhoto) {
			exitGeneratingUIAfterError(!!keepPhoto);
			showNotice(msg || s.error || 'Something went wrong.');
			if (keepPhoto && !prefetch._tryonBlocked) {
				runPrefetchCreate();
			}
		}

		function onTaskReady(taskId, data) {
			if (taskDispatched) {
				return;
			}
			taskDispatched = true;
			pollOrShowResult(taskId, data || prefetchPayloadForTask(taskId), function (msg) {
				onTaskError(msg, true);
			});
		}

		if (!prefetch.taskId) {
			if (!(prefetch.status === 'pending' && prefetch.photoUrl === photo && prefetch.jqXHR)) {
				runPrefetchCreate({
					keepRequestId: prefetch.photoUrl === photo && !!prefetch.clientRequestId
				});
			}
		}

		waitForPrefetchReady(photo, Date.now() + 180000, onTaskReady, function (msg) {
			onTaskError(msg, true);
		});
	}

	function startPolling(taskId, initialData, onError) {
		lastAnalyticsTaskId = taskId || '';
		if (initialData && initialData.status === 'succeeded' && initialData.result_url) {
			showTryonResult(initialData);
			acknowledgeTask(taskId);
			return;
		}
		var count = 0;
		var urlWaitCount = 0;
		var maxUrlWait = 60;
		var maxCount = (window.etryonTryon && window.etryonTryon.pollMaxCount) || 180;
		var interval = (window.etryonTryon && window.etryonTryon.pollInterval) || 800;
		var pendingUrlInterval = Math.min(interval, 300);
		function poll() {
			if (pollAborted) return;
			$.get(window.etryonTryon.ajaxUrl, { action: 'etryon_task_status', nonce: window.etryonTryon.nonce, task_id: taskId }).done(function (res) {
				if (pollAborted) return;
				if (!res.success || !res.data) return;
				var st = res.data.status;
				if (st === 'succeeded') {
					var resultUrl = res.data.result_url || '';
					if (!resultUrl) {
						urlWaitCount++;
						if (urlWaitCount >= maxUrlWait) {
							finishProgress();
							progressWrap.hide();
							modal.removeClass('etryon-state-generating etryon-state-result');
							stopPixelLoader();
							showNotice((window.etryonTryon && window.etryonTryon.strings && window.etryonTryon.strings.error) || 'Something went wrong.');
							return;
						}
						pollTimer = setTimeout(poll, pendingUrlInterval);
						return;
					}
					showTryonResult(res.data);
					acknowledgeTask(taskId);
					return;
				}
				if (st === 'failed') {
					trackTerminalEvent('generation_failed', taskId);
					finishProgress();
					progressWrap.hide();
					modal.removeClass('etryon-state-generating etryon-state-result');
					stopPixelLoader();
					currentPhotoUrl = '';
					previewWrap.empty();
					updatePhotoState();
					setHeaderIconMode('history');
					uploadZone.show();
					if (uploadHint && uploadHint.length) {
						uploadHint.show();
					}
					updateStepIndicator(1);
					showNotice(res.data.error_message || (window.etryonTryon.strings && window.etryonTryon.strings.error));
					return;
				}
				count++;
				if (count >= maxCount) {
					trackTerminalEvent('generation_failed', taskId);
					finishProgress();
					progressWrap.hide();
					modal.removeClass('etryon-state-generating etryon-state-result');
					stopPixelLoader();
					var timeoutMsg = (window.etryonTryon && window.etryonTryon.strings && window.etryonTryon.strings.timeout) || 'Timed out.';
					if (typeof onError === 'function') {
						onError(timeoutMsg);
					} else {
						currentPhotoUrl = '';
						previewWrap.empty();
						updatePhotoState();
						setHeaderIconMode('history');
						uploadZone.show();
						if (uploadHint && uploadHint.length) {
							uploadHint.show();
						}
						updateStepIndicator(1);
						showNotice(timeoutMsg);
					}
					return;
				}
				pollTimer = setTimeout(poll, interval);
			});
		}
		poll();
	}

	function doAddToCart() {
		if (addToCartPending) return;
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		var pid = addToCartBtn.data('product_id');
		var vid = addToCartBtn.data('variation_id') || 0;
		if (addToCartBtn.attr('aria-disabled') === 'true') {
			promptSelectRequiredOptions();
			return;
		}
		setAddToCartLoadingState();
		$.post(window.etryonTryon.ajaxUrl, $.extend({
			action: 'etryon_add_to_cart',
			nonce: window.etryonTryon.nonce,
			product_id: pid,
			variation_id: vid
		}, selectedResultAttributePayload())).done(function (res) {
			if (res.success && res.data) {
				if (res.data.need_variant) {
					resetAddToCartState();
					promptSelectRequiredOptions();
					guideToVariantSelection();
					return;
				}
				if (res.data.added) {
					trackEvent('add_to_cart', lastAnalyticsTaskId, {
						amount: res.data.amount || 0,
						currency: res.data.currency || ''
					});
					addToCartCompleted = true;
					removePostTryonOffer();
					closeImageViewer();
					refreshCartUi();
					showAddToCartSuccessState();
					return;
				}
			}
			if (res.data && res.data.need_variant) {
				resetAddToCartState();
				promptSelectRequiredOptions();
				guideToVariantSelection();
			} else {
				resetAddToCartState();
				showNotice(res.data && res.data.message ? res.data.message : (s.addToCartError || 'Could not add to cart.'));
			}
		}).fail(function () {
			resetAddToCartState();
			showNotice(s.requestFailed || 'Request failed.');
		});
	}

	function doImageViewerAddToCart() {
		if (addToCartPending) return;
		var s = (window.etryonTryon && window.etryonTryon.strings) || {};
		var pid = addToCartBtn.data('product_id');
		var vid = addToCartBtn.data('variation_id') || 0;
		if (imageViewerAddToCartBtn.attr('aria-disabled') === 'true') {
			promptSelectRequiredOptions();
			return;
		}
		setAddToCartLoadingState();
		$.post(window.etryonTryon.ajaxUrl, $.extend({
			action: 'etryon_add_to_cart',
			nonce: window.etryonTryon.nonce,
			product_id: pid,
			variation_id: vid
		}, selectedResultAttributePayload())).done(function (res) {
			if (res.success && res.data) {
				if (res.data.need_variant) {
					resetAddToCartState();
					promptSelectRequiredOptions();
					guideToVariantSelection();
					return;
				}
				if (res.data.added) {
					addToCartCompleted = true;
					removePostTryonOffer();
					closeImageViewer();
					refreshCartUi();
					var addTrackRequest = trackEvent('add_to_cart', lastAnalyticsTaskId, {
						amount: res.data.amount || 0,
						currency: res.data.currency || ''
					});
					var cartViewTrackRequest = trackEvent('view_cart', lastAnalyticsTaskId);
					var cartUrl = (window.etryonTryon && window.etryonTryon.cartUrl) || '';
					var goToCart = function () {
						if (cartUrl) {
							window.location.href = cartUrl;
						}
					};
					if ((addTrackRequest && addTrackRequest.always) || (cartViewTrackRequest && cartViewTrackRequest.always)) {
						$.when(addTrackRequest, cartViewTrackRequest).always(goToCart);
					} else {
						goToCart();
					}
					return;
				}
			}
			if (res.data && res.data.need_variant) {
				resetAddToCartState();
				promptSelectRequiredOptions();
				guideToVariantSelection();
			} else {
				resetAddToCartState();
				showNotice(res.data && res.data.message ? res.data.message : (s.addToCartError || 'Could not add to cart.'));
			}
		}).fail(function () {
			resetAddToCartState();
			showNotice(s.requestFailed || 'Request failed.');
		});
	}

	function loadHistory(page) {
		historyList
			.empty()
			.removeClass('is-loading')
			.addClass('is-loading')
			.html(
				'<div class="etryon-tryon-history-loading">' +
					'<span class="etryon-tryon-spinner" aria-hidden="true"></span>' +
					'<span>Loading…</span>' +
				'</div>'
			);
		var p = parseInt(page || 1, 10);
		if (!p || p < 1) p = 1;
		if (historyPager.length) historyPager.hide();
		$.post(window.etryonTryon.ajaxUrl, {
			action: 'etryon_history',
			nonce: window.etryonTryon.nonce,
			session_id: getSessionId(),
			page: p,
			per_page: historyPerPage
		}).done(function (res) {
			if (res.data && res.data.session_id) setSessionId(res.data.session_id);
			if (!res.success || !res.data || !res.data.items) return;
			var items = res.data.items || [];
			historyList.empty().removeClass('is-loading');
			historyPage = res.data.page || p;
			historyTotalPages = res.data.total_pages || 1;
			updateHistoryPager();
			if (historyCountEl && historyCountEl.length) historyCountEl.text('');
			if (!items.length) {
				var s = (window.etryonTryon && window.etryonTryon.strings) || {};
				var title = s.historyEmptyTitle || 'No generations yet';
				var body = s.historyEmptyBody || 'Try on your first product to see results and past generations here.';
				var cta = s.historyEmptyCta || 'Star Try-on';
				var emptyHtml =
					'<div class="etryon-tryon-empty">' +
						'<div class="etryon-tryon-empty-title">' + title + '</div>' +
						'<div class="etryon-tryon-empty-body">' + body + '</div>' +
						'<button type="button" class="etryon-tryon-btn etryon-tryon-btn-primary etryon-tryon-empty-cta">' + cta + '</button>' +
					'</div>';
				historyList.html(emptyHtml);
				historyList.find('.etryon-tryon-empty-cta').on('click', function () {
					showMainView();
				});
				return;
			}
			items.forEach(function (item) {
				var url = item.result_image_url;
				if (!url) return;
				var el = $('<button type="button" class="etryon-tryon-history-item" aria-label="Open preview"></button>');
				el.append('<img src="' + url + '" alt="" />');
				el.on('click', function () {
					if (historyItemBelongsToCurrentProduct(item)) {
						openImageViewer(url, {
							mode: 'current',
							variationId: parseInt(item.variation_id || 0, 10) || 0
						});
						return;
					}
					if (item.product_url || item.product_title || item.product_image) {
						openImageViewer(url, {
							mode: 'external',
							product: {
								title: item.product_title || '',
								price: item.product_price || '',
								image: item.product_image || '',
								url: item.product_url || ''
							}
						});
						return;
					}
					openImageViewer(url, { mode: 'image-only' });
				});
				historyList.append(el);
			});
		});
	}

	$(document).on('click', '.etryon-tryon-btn[data-product-id]', function () {
		var $btn = $(this);
		currentProductId = parseInt($btn.data('product-id'), 10) || 0;
		currentVariationId = parseInt($btn.data('variation-id'), 10) || 0;
		trackEvent('button_click');
		openModal(
			$btn.data('product-id'),
			$btn.data('variation-id'),
			$btn.data('image-url'),
			$btn.data('product-title'),
			$btn.data('product-price-text')
		);
	});

	$(document).on('click', '.etryon-tryon-generate-btn', createTask);

	function observeTryonButtonImpression() {
		var button = document.querySelector('.etryon-tryon-btn[data-product-id]');
		if (!button || button.getAttribute('data-etryon-impression-tracked') === '1') return;
		function record() {
			if (button.getAttribute('data-etryon-impression-tracked') === '1') return;
			button.setAttribute('data-etryon-impression-tracked', '1');
			currentProductId = parseInt(button.getAttribute('data-product-id'), 10) || 0;
			currentVariationId = parseInt(button.getAttribute('data-variation-id'), 10) || 0;
			trackEvent('button_impression');
		}
		if ('IntersectionObserver' in window) {
			var observer = new IntersectionObserver(function (entries) {
				if (entries.some(function (entry) { return entry.isIntersecting; })) {
					observer.disconnect();
					record();
				}
			}, { threshold: 0.1 });
			observer.observe(button);
		} else {
			record();
		}
	}
	observeTryonButtonImpression();

	$('form.variations_form')
		.on('show_variation found_variation', function (e, variation) {
			var prevGarment = currentGarmentUrl;
			if (variation && variation.variation_id) {
				currentVariationId = parseInt(variation.variation_id, 10) || 0;
				addToCartBtn.data('variation_id', currentVariationId);
				var varImage = variation.image && (variation.image.full_src || variation.image.src || variation.image.url);
				if (varImage) currentGarmentUrl = String(varImage);
				else {
					var resolvedImage = resolveSelectedVariationImage($(this), currentVariationId);
					if (resolvedImage) currentGarmentUrl = resolvedImage;
				}
			}
			if (currentPhotoUrl && currentGarmentUrl && currentGarmentUrl !== prevGarment) {
				invalidatePrefetch();
				kickPrefetchIfReady();
			} else if (currentPhotoUrl && !prevGarment && currentGarmentUrl) {
				kickPrefetchIfReady();
			}
			garmentPrepare.readyKey = '';
			updateProductCard();
			updateAddToCartLabelWithPrice();
			applyThemePrimaryStyles();
		})
		.on('reset_data', function () {
			currentVariationId = 0;
			addToCartBtn.data('variation_id', 0);
			var $tryBtn = $('.etryon-tryon-btn.etryon-tryon-storefront-btn[data-product-id="' + currentProductId + '"]').first();
			if (!$tryBtn.length) {
				$tryBtn = $('.etryon-tryon-btn[data-product-id="' + currentProductId + '"]').first();
			}
			if ($tryBtn.length && $tryBtn.data('image-url')) {
				currentGarmentUrl = String($tryBtn.data('image-url'));
			}
			updateProductCard();
			updateAddToCartLabelWithPrice();
		});
	applyThemePrimaryStyles();
	$(window).on('load', function () {
		applyThemePrimaryStyles();
	});
})(jQuery);
