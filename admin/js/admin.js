(function () {
  document.addEventListener('DOMContentLoaded', function () {
    var root = document.getElementById('etryon-feedback-root');
    var hero = document.querySelector('.etryon-admin-hero');
    if (!root || !hero) return;
    hero.appendChild(root); root.hidden = false;
    var overlay = root.querySelector('[data-feedback-overlay]');
    var form = root.querySelector('[data-feedback-form]');
    var notice = root.querySelector('[data-feedback-notice]');
    var submit = form ? form.querySelector('[type="submit"]') : null;
    var success = root.querySelector('[data-feedback-success]');
    root.querySelector('[data-feedback-open]').addEventListener('click', function () { overlay.hidden = false; if (notice) notice.textContent = ''; if (success) success.hidden = true; if (form) form.hidden = false; });
    root.querySelector('[data-feedback-close]').addEventListener('click', function () { if (!submit || !submit.disabled) overlay.hidden = true; });
    overlay.addEventListener('click', function (event) { if (event.target === overlay && (!submit || !submit.disabled)) overlay.hidden = true; });
    if (!form) return;
    root.querySelector('[data-feedback-done]').addEventListener('click', function () { overlay.hidden = true; });
    var names = root.querySelector('[data-feedback-file-names]');
    form.elements.images.addEventListener('change', function () { names.textContent = Array.from(this.files || []).map(function (file) { return file.name; }).join(', ') || 'No images selected'; });
    function encodeImage(file) { return new Promise(function (resolve, reject) {
      var reader = new FileReader(); reader.onload = function () { resolve(String(reader.result).split(',')[1]); }; reader.onerror = reject; reader.readAsDataURL(file);
    }); }
    async function prepareImage(file) {
      if (file.size <= 1048576) return encodeImage(file);
      var url = URL.createObjectURL(file);
      try {
        var image = new Image(); image.src = url; await image.decode();
        var scale = Math.min(1, 1920 / Math.max(image.naturalWidth, image.naturalHeight));
        var canvas = document.createElement('canvas'); canvas.width = Math.max(1, Math.round(image.naturalWidth * scale)); canvas.height = Math.max(1, Math.round(image.naturalHeight * scale));
        var context = canvas.getContext('2d'); if (!context) throw new Error('Unable to process the image.');
        context.fillStyle = '#fff'; context.fillRect(0, 0, canvas.width, canvas.height); context.drawImage(image, 0, 0, canvas.width, canvas.height);
        for (var quality of [0.88, 0.75, 0.6, 0.45]) {
          var blob = await new Promise(function (resolve) { canvas.toBlob(resolve, 'image/jpeg', quality); });
          if (blob && blob.size <= 1048576) return encodeImage(blob);
        }
        throw new Error('This image is too detailed to upload. Please choose a smaller image.');
      } finally { URL.revokeObjectURL(url); }
    }
    form.addEventListener('submit', async function (event) {
      event.preventDefault(); if (submit.disabled) return; notice.textContent = ''; submit.disabled = true;
      submit.setAttribute('aria-busy', 'true'); submit.classList.add('etryon-feedback-sending'); submit.textContent = 'Sending…';
      try {
        var files = Array.from(form.elements.images.files || []);
        if (files.length > 3 || files.some(function (file) { return file.size > 10 * 1048576 || ['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) < 0; })) throw new Error('Choose up to 3 JPEG, PNG or WebP images, each up to 10 MB.');
        var images = await Promise.all(files.map(prepareImage));
        var payload = { category: 'feedback', email: form.elements.email.value, message: form.elements.message.value, source_page: root.dataset.page, images: images };
        var data = new FormData(); data.set('action', 'etryon_submit_feedback'); data.set('nonce', root.dataset.nonce); data.set('payload', JSON.stringify(payload));
        var response = await fetch(window.ajaxurl, { method: 'POST', credentials: 'same-origin', body: data });
        var result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.data && result.data.message || 'Unable to send feedback. Please try again.');
        form.reset(); names.textContent = 'No images selected'; form.hidden = true; success.hidden = false;
      } catch (error) { notice.textContent = error.message || 'Unable to send feedback. Please try again.'; }
      finally { submit.disabled = false; submit.removeAttribute('aria-busy'); submit.classList.remove('etryon-feedback-sending'); submit.textContent = 'Submit feedback'; }
    });
  });
  function closeAllSelects(except) {
    document.querySelectorAll('[data-etryon-select].is-open').forEach(function (select) {
      if (except && select === except) return;
      select.classList.remove('is-open');
      var trigger = select.querySelector('[data-etryon-select-trigger]');
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
    });
  }

  function syncSelect(select, value, label) {
    var input = select.querySelector('[data-etryon-select-input]');
    var labelEl = select.querySelector('[data-etryon-select-label]');
    var options = select.querySelectorAll('[data-etryon-select-option]');
    if (input) {
      input.value = value;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    }
    if (labelEl) labelEl.textContent = label;
    options.forEach(function (option) {
      var active = option.getAttribute('data-value') === value;
      option.classList.toggle('is-selected', active);
      option.setAttribute('aria-selected', active ? 'true' : 'false');
      option.tabIndex = active ? 0 : -1;
    });
  }

  document.querySelectorAll('[data-etryon-select]').forEach(function (select) {
    var trigger = select.querySelector('[data-etryon-select-trigger]');
    var options = select.querySelectorAll('[data-etryon-select-option]');

    if (!trigger || !options.length) return;

    trigger.addEventListener('click', function () {
      var isOpen = select.classList.contains('is-open');
      closeAllSelects(select);
      select.classList.toggle('is-open', !isOpen);
      trigger.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
    });

    options.forEach(function (option) {
      option.addEventListener('click', function () {
        if (option.getAttribute('aria-disabled') === 'true') return;
        syncSelect(select, option.getAttribute('data-value') || '', option.textContent || '');
        select.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
      });
    });
  });

  document.querySelectorAll('[data-etryon-switch]').forEach(function (wrap) {
    var button = wrap.querySelector('[data-etryon-switch-button]');
    var input = wrap.querySelector('[data-etryon-switch-input]');
    if (!button || !input) return;

    function render() {
      var active = input.value === '1';
      wrap.classList.toggle('is-active', active);
      button.setAttribute('aria-checked', active ? 'true' : 'false');
      syncConditionalRequired(input.form);
    }

    button.addEventListener('click', function () {
      if (button.getAttribute('aria-disabled') === 'true' || wrap.classList.contains('is-disabled')) return;
      input.value = input.value === '1' ? '0' : '1';
      input.dispatchEvent(new Event('change', { bubbles: true }));
      render();
    });

    render();
  });

  function syncConditionalRequired(form) {
    if (!form) return;
    form.querySelectorAll('[data-etryon-required-when]').forEach(function (field) {
      var sourceName = field.getAttribute('data-etryon-required-when');
      var source = sourceName ? form.querySelector('[name="' + sourceName + '"]') : null;
      var active = !!source && (source.value === '1' || source.checked);
      field.required = active;
      field.setAttribute('aria-required', active ? 'true' : 'false');
      if (!active) field.setCustomValidity('');
    });
  }

  document.querySelectorAll('[data-etryon-toggle-source]').forEach(function (input) {
    var targetName = input.getAttribute('data-etryon-toggle-source');

    function renderVisibility() {
      document.querySelectorAll('[data-etryon-toggle-target="' + targetName + '"]').forEach(function (target) {
        var matchValue = target.getAttribute('data-etryon-toggle-value') || '';
        target.hidden = input.value !== matchValue;
      });
    }

    input.addEventListener('change', renderVisibility);
    renderVisibility();
  });

  var errorModal = document.querySelector('[data-etryon-error-modal]');
  var errorContent = errorModal ? errorModal.querySelector('[data-etryon-error-content]') : null;
  var imageModal = document.querySelector('[data-etryon-image-modal]');
  var imageEl = imageModal ? imageModal.querySelector('[data-etryon-image-el]') : null;
  var apiKeyModal = document.querySelector('[data-etryon-apikey-modal]');
  var domainModal = document.querySelector('[data-etryon-domain-modal]');

  function closeErrorModal() {
    if (!errorModal) return;
    errorModal.hidden = true;
    if (errorContent) errorContent.textContent = '';
  }

  function closeImageModal() {
    if (!imageModal) return;
    imageModal.hidden = true;
    if (imageEl) imageEl.removeAttribute('src');
  }

  function closeApiKeyModal() {
    if (!apiKeyModal) return;
    apiKeyModal.hidden = true;
  }

  function closeDomainModal() {
    if (!domainModal) return;
    domainModal.hidden = true;
  }

  function openErrorModalFromButton(button) {
    if (!errorModal || !errorContent || !button) return;
    var container = button.parentElement;
    var hiddenError = container ? container.querySelector('.etryon-admin-hidden-error') : null;
    errorContent.textContent = hiddenError ? hiddenError.textContent.trim() : '';
    errorModal.hidden = false;
  }

  function openImageModalFromButton(button) {
    if (!imageModal || !imageEl || !button) return;
    var url = button.getAttribute('data-image-url') || '';
    if (!url) return;
    imageEl.setAttribute('src', url);
    imageModal.hidden = false;
  }

  if (errorModal) {
    errorModal.querySelectorAll('[data-etryon-error-close]').forEach(function (button) {
      button.addEventListener('click', closeErrorModal);
    });
  }

  if (imageModal) {
    imageModal.querySelectorAll('[data-etryon-image-close]').forEach(function (button) {
      button.addEventListener('click', closeImageModal);
    });
  }

  if (apiKeyModal) {
    apiKeyModal.querySelectorAll('[data-etryon-apikey-close]').forEach(function (button) {
      button.addEventListener('click', closeApiKeyModal);
    });
  }

  if (domainModal) {
    domainModal.querySelectorAll('[data-etryon-domain-close]').forEach(function (button) {
      button.addEventListener('click', closeDomainModal);
    });
  }

  document.addEventListener('click', function (event) {
    var errorOpen = event.target.closest('[data-etryon-error-open]');
    if (errorOpen) {
      openErrorModalFromButton(errorOpen);
      return;
    }

    var imageOpen = event.target.closest('[data-etryon-image-open]');
    if (imageOpen) {
      openImageModalFromButton(imageOpen);
      return;
    }

    var apiKeyOpen = event.target.closest('[data-etryon-apikey-open]');
    if (apiKeyOpen && apiKeyModal) {
      apiKeyModal.hidden = false;
      return;
    }

    var domainOpen = event.target.closest('[data-etryon-domain-open]');
    if (domainOpen && domainModal) {
      domainModal.hidden = false;
      return;
    }

    if (!event.target.closest('[data-etryon-select]')) {
      closeAllSelects();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeAllSelects();
      closeErrorModal();
      closeImageModal();
      closeApiKeyModal();
      closeDomainModal();
    }
  });

  function setButtonLoading(button) {
    if (!button || button.dataset.etryonLoading === '1') return;
    button.dataset.etryonLoading = '1';
    button.classList.add('is-loading');
    if (button.tagName === 'INPUT') {
      button.dataset.etryonOrigLabel = button.value || '';
      button.value = 'Saving…';
      button.disabled = true;
      return;
    }
    button.dataset.etryonOrigLabel = button.textContent || '';
    button.textContent = 'Saving…';
    button.disabled = true;
  }

  document.querySelectorAll('.etryon-admin-page form').forEach(function (form) {
    syncConditionalRequired(form);
    form.addEventListener('submit', function () {
      syncConditionalRequired(form);
      var primaryButton =
        form.querySelector('.etryon-admin-btn--primary[type="submit"]') ||
        form.querySelector('button.etryon-admin-btn--primary') ||
        form.querySelector('input.button-primary') ||
        form.querySelector('button.button-primary');
      if (!primaryButton) return;
      window.setTimeout(function () {
        setButtonLoading(primaryButton);
      }, 0);
    });
  });

  document.querySelectorAll('[data-etryon-auto-hide="1"]').forEach(function (notice) {
    var delayRaw = notice.getAttribute('data-etryon-auto-hide-delay');
    var delay = delayRaw ? parseInt(delayRaw, 10) : 3500;
    if (Number.isNaN(delay) || delay < 0) delay = 3500;
    window.setTimeout(function () {
      notice.style.display = 'none';
    }, delay);
  });

  var bgCheckboxes = Array.prototype.slice.call(
    document.querySelectorAll('.etryon-admin-bg-card input[type="checkbox"]:not(:disabled)')
  );

  bgCheckboxes.forEach(function (input) {
    function syncBgCardState() {
      var card = input.closest('.etryon-admin-bg-card');
      if (!card) return;
      var checked = !!input.checked;
      card.classList.toggle('is-checked', checked);
      card.classList.toggle('is-selected', checked);
    }

    input.addEventListener('change', function () {
      if (!input.checked) {
        var checkedCount = bgCheckboxes.filter(function (el) { return el.checked; }).length;
        if (checkedCount === 0) {
          input.checked = true;
        }
      }
      bgCheckboxes.forEach(function (el) {
        var card = el.closest('.etryon-admin-bg-card');
        if (!card) return;
        card.classList.toggle('is-checked', !!el.checked);
        card.classList.toggle('is-selected', !!el.checked);
      });
    });

    syncBgCardState();
  });

  document.querySelectorAll('.etryon-admin-bg-chip input[type="checkbox"]').forEach(function (input) {
    function syncBgChipState() {
      var chip = input.closest('.etryon-admin-bg-chip');
      if (!chip) return;
      chip.classList.toggle('is-selected', !!input.checked);
    }
    input.addEventListener('change', syncBgChipState);
    syncBgChipState();
  });

  var tsRoot = document.querySelector('[data-etryon-text-styles]');
  if (tsRoot) {
    try {
      var loc = new URL(window.location.href);
      if (loc.searchParams.has('etryon_theme_synced')) {
        loc.searchParams.delete('etryon_theme_synced');
        window.history.replaceState({}, '', loc.toString());
      }
    } catch (e0) {}

    var tabButtons = Array.prototype.slice.call(tsRoot.querySelectorAll('[data-etryon-ts-tab]'));
    var panels = Array.prototype.slice.call(tsRoot.querySelectorAll('[data-etryon-ts-panel]'));
    var previewScreens = Array.prototype.slice.call(tsRoot.querySelectorAll('[data-etryon-ts-preview]'));
    var saveTabInput = tsRoot.querySelector('[data-etryon-ts-save-tab]');
    var intentInput = tsRoot.querySelector('[data-etryon-ts-intent]');
    var form = tsRoot.querySelector('[data-etryon-ts-form]');

    function setActiveTab(tab) {
      if (!tab) tab = 'general';
      tabButtons.forEach(function (btn) {
        var active = btn.getAttribute('data-etryon-ts-tab') === tab;
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      panels.forEach(function (panel) {
        panel.classList.toggle('is-active', panel.getAttribute('data-etryon-ts-panel') === tab);
      });
      previewScreens.forEach(function (screen) {
        screen.classList.toggle('is-active', screen.getAttribute('data-etryon-ts-preview') === tab);
      });
      if (saveTabInput) saveTabInput.value = tab;
    }

    tabButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        setActiveTab(btn.getAttribute('data-etryon-ts-tab') || 'general');
      });
    });

    var restoreBtn = tsRoot.querySelector('[data-etryon-ts-restore]');
    if (restoreBtn && intentInput) {
      restoreBtn.addEventListener('click', function () {
        intentInput.value = 'restore_defaults';
      });
    }
    var saveBtn = tsRoot.querySelector('[data-etryon-ts-save]');
    if (saveBtn && intentInput) {
      saveBtn.addEventListener('click', function () {
        intentInput.value = 'save';
      });
    }

    function firstNonEmpty(el) {
      if (!el) return '';
      var v = (el.value || '').trim();
      if (v) return v;
      return (el.getAttribute('placeholder') || '').trim();
    }

    function syncPreviewText(key, value) {
      document.querySelectorAll('[data-etryon-preview-text="' + key + '"]').forEach(function (node) {
        node.textContent = value;
      });
    }

    function syncStyleVar(name, value) {
      var targets = tsRoot.querySelectorAll('[data-etryon-ts-preview-root] .etryon-tryon-modal');
      targets.forEach(function (modal) {
        if (!modal) return;
        if (!value) {
          modal.style.removeProperty(name);
        } else {
          modal.style.setProperty(name, value);
        }
      });
    }

    function syncBtnStyles() {
      var btn = tsRoot.querySelector('[data-etryon-preview-btn]');
      if (!btn) return;
      var bgInput = tsRoot.querySelector('[data-etryon-ts-btn-style="bg"]');
      var fgInput = tsRoot.querySelector('[data-etryon-ts-btn-style="fg"]');
      var hoverBgInput = tsRoot.querySelector('[data-etryon-ts-btn-style="hoverBg"]');
      var hoverFgInput = tsRoot.querySelector('[data-etryon-ts-btn-style="hoverFg"]');
      var radiusInput = tsRoot.querySelector('[data-etryon-ts-btn-style="radius"]');
      var bg = bgInput ? (bgInput.value || '').trim() : '';
      var fg = fgInput ? (fgInput.value || '').trim() : '';
      var hoverBg = hoverBgInput ? (hoverBgInput.value || '').trim() : '';
      var hoverFg = hoverFgInput ? (hoverFgInput.value || '').trim() : '';
      var radius = radiusInput ? (radiusInput.value || '').trim() : '';
      btn.style.background = bg || 'var(--etryon-primary-bg)';
      btn.style.color = fg || 'var(--etryon-primary-fg, #fff)';
      btn.style.borderRadius = radius || 'var(--etryon-radius-md)';

      btn.dataset.etryonHoverBg = hoverBg;
      btn.dataset.etryonHoverFg = hoverFg;
    }

    (function bindBtnHover() {
      var btn = tsRoot.querySelector('[data-etryon-preview-btn]');
      if (!btn || btn.dataset.etryonHoverBound === '1') return;
      btn.dataset.etryonHoverBound = '1';
      btn.addEventListener('mouseenter', function () {
        var hb = (btn.dataset.etryonHoverBg || '').trim();
        var hf = (btn.dataset.etryonHoverFg || '').trim();
        if (hb) btn.style.background = hb;
        if (hf) btn.style.color = hf;
      });
      btn.addEventListener('mouseleave', function () {
        syncBtnStyles();
      });
    })();

    function syncBtnIcon() {
      var iconValue = '';
      var iconInput = tsRoot.querySelector('#etryon_style_tryon_btn_icon');
      if (iconInput) iconValue = (iconInput.value || '').trim();
      var btn = tsRoot.querySelector('[data-etryon-preview-btn]');
      if (!btn) return;
      var current = btn.querySelector('[data-etryon-preview-btn-icon]');
      if (current) current.remove();
      if (!iconValue || iconValue === 'none') return;
      var template = tsRoot.querySelector('[data-etryon-preview-icon-template="' + iconValue + '"]');
      if (!template || !template.content) return;
      var next = template.content.firstElementChild ? template.content.firstElementChild.cloneNode(true) : null;
      if (!next) return;
      var label = btn.querySelector('.etryon-tryon-btn-label');
      btn.insertBefore(next, label || btn.firstChild);
    }

    tsRoot.querySelectorAll('[data-etryon-ts-text]').forEach(function (input) {
      var key = input.getAttribute('data-etryon-ts-text') || '';
      if (!key) return;
      var handler = function () {
        syncPreviewText(key, firstNonEmpty(input));
      };
      input.addEventListener('input', handler);
      input.addEventListener('change', handler);
      handler();
    });

    tsRoot.querySelectorAll('[data-etryon-ts-style]').forEach(function (input) {
      var name = input.getAttribute('data-etryon-ts-style') || '';
      if (!name) return;
      var handler = function () {
        var v = (input.value || '').trim();
        syncStyleVar(name, v);
      };
      input.addEventListener('input', handler);
      input.addEventListener('change', handler);
      handler();
    });

    var hideBtnHelperToggle = tsRoot.querySelector('[data-etryon-ts-toggle="hideBtnHelper"]');
    if (hideBtnHelperToggle) {
      var handlerBtnHelper = function () {
        var hide = (hideBtnHelperToggle.value || '') === '1';
        var helper = tsRoot.querySelector('[data-etryon-preview-btn-helper]');
        if (helper) helper.style.display = hide ? 'none' : '';
      };
      hideBtnHelperToggle.addEventListener('change', handlerBtnHelper);
      handlerBtnHelper();
    }

    tsRoot.querySelectorAll('[data-etryon-ts-btn-style]').forEach(function (input) {
      input.addEventListener('input', syncBtnStyles);
      input.addEventListener('change', syncBtnStyles);
    });
    syncBtnStyles();
    syncBtnIcon();

    function clampByte(n) {
      n = parseInt(n, 10);
      if (isNaN(n)) return 0;
      if (n < 0) return 0;
      if (n > 255) return 255;
      return n;
    }

    function toHexByte(n) {
      var s = clampByte(n).toString(16);
      return s.length === 1 ? '0' + s : s;
    }

    function parseRgb(value) {
      var m = (value || '').trim().match(/^rgba?\(\s*([0-9]+)\s*,\s*([0-9]+)\s*,\s*([0-9]+)(?:\s*,\s*([0-9.]+)\s*)?\)$/i);
      if (!m) return null;
      var a = typeof m[4] === 'string' ? parseFloat(m[4]) : null;
      if (a !== null && (isNaN(a) || a < 0 || a > 1)) a = null;
      return {
        r: clampByte(m[1]),
        g: clampByte(m[2]),
        b: clampByte(m[3]),
        a: a,
      };
    }

    function normalizeHex(value) {
      var v = (value || '').trim();
      if (!v) return '';
      if (v[0] !== '#') return '';
      var hex = v.toLowerCase();
      if (/^#[0-9a-f]{3}$/.test(hex)) {
        return '#' + hex[1] + hex[1] + hex[2] + hex[2] + hex[3] + hex[3];
      }
      if (/^#[0-9a-f]{6}$/.test(hex)) return hex;
      return '';
    }

    function toPickerHex(value) {
      var hex = normalizeHex(value);
      if (hex) return hex;
      var rgb = parseRgb(value);
      if (!rgb) return '';
      return '#' + toHexByte(rgb.r) + toHexByte(rgb.g) + toHexByte(rgb.b);
    }

    function toSwatchCss(value) {
      var v = (value || '').trim();
      if (!v) return '';
      var hex = normalizeHex(v);
      if (hex) return hex;
      var rgb = parseRgb(v);
      if (!rgb) return '';
      if (rgb.a === null || rgb.a === 1) return 'rgb(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ')';
      return 'rgba(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ', ' + rgb.a + ')';
    }

    function bindColorFields() {
      tsRoot.querySelectorAll('[data-etryon-color-field]').forEach(function (wrap) {
        var text = wrap.querySelector('[data-etryon-color-text]');
        var swatch = wrap.querySelector('[data-etryon-color-swatch]');
        var picker = wrap.querySelector('[data-etryon-color-picker]');
        if (!text || !swatch || !picker) return;
        if (wrap.dataset.etryonColorBound === '1') return;
        wrap.dataset.etryonColorBound = '1';

        function normalizeInputValue() {
          var raw = (text.value || '').trim();
          if (!raw) return;
          var hex = normalizeHex(raw);
          if (hex) return;
          var rgb = parseRgb(raw);
          if (!rgb) return;
          if (rgb.a !== null && rgb.a !== 1) return;
          text.value = '#' + toHexByte(rgb.r) + toHexByte(rgb.g) + toHexByte(rgb.b);
          text.dispatchEvent(new Event('input', { bubbles: true }));
          text.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function getEffectiveValue() {
          var v = (text.value || '').trim();
          if (v) return v;
          return (text.getAttribute('placeholder') || '').trim();
        }

        function sync() {
          var raw = getEffectiveValue();
          var css = toSwatchCss(raw);
          var pickHex = toPickerHex(raw);
          if (!css) {
            swatch.classList.add('is-empty');
            swatch.style.background = '';
          } else {
            swatch.classList.remove('is-empty');
            swatch.style.background = css;
          }
          if (pickHex) picker.value = pickHex;
        }

        function openPicker() {
          try {
            if (typeof picker.showPicker === 'function') {
              picker.showPicker();
              return true;
            }
          } catch (e0) {}
          try {
            picker.focus();
            picker.click();
            return true;
          } catch (e1) {}
          return false;
        }

        swatch.addEventListener('click', function () {
          var raw = getEffectiveValue();
          var hex = toPickerHex(raw);
          picker.value = hex || '#000000';
          openPicker();
        });

        picker.addEventListener('input', function () {
          var v = (picker.value || '').trim();
          if (!v) return;
          text.value = v;
          if (text.dataset.etryonWasPlaceholder === '1') {
            delete text.dataset.etryonWasPlaceholder;
          }
          text.dispatchEvent(new Event('input', { bubbles: true }));
          text.dispatchEvent(new Event('change', { bubbles: true }));
          sync();
        });

        text.addEventListener('focus', function () {
          if ((text.value || '').trim()) return;
          var ph = (text.getAttribute('placeholder') || '').trim();
          if (!ph) return;
          text.value = ph;
          text.dataset.etryonWasPlaceholder = '1';
          text.dispatchEvent(new Event('input', { bubbles: true }));
          sync();
          try { text.select(); } catch (e0) {}
        });

        text.addEventListener('blur', function () {
          if (text.dataset.etryonWasPlaceholder !== '1') return;
          var ph = (text.getAttribute('placeholder') || '').trim();
          var v = (text.value || '').trim();
          if (ph && v === ph) {
            text.value = '';
            delete text.dataset.etryonWasPlaceholder;
            text.dispatchEvent(new Event('input', { bubbles: true }));
            text.dispatchEvent(new Event('change', { bubbles: true }));
            sync();
          }
        });

        text.addEventListener('input', sync);
        text.addEventListener('change', sync);
        normalizeInputValue();
        sync();
      });
    }

    bindColorFields();

    var iconHidden = tsRoot.querySelector('input[name="etryon_style_tryon_btn_icon"][data-etryon-select-input]');
    if (iconHidden) {
      iconHidden.addEventListener('change', syncBtnIcon);
    }

    if (form) {
      form.addEventListener('submit', function () {
        if (!intentInput || intentInput.value) return;
        intentInput.value = 'save';
      });
    }

    var onboarding = document.getElementById('etryon-ts-onboarding');
    function closeOnboarding() {
      if (!onboarding) return;
      onboarding.setAttribute('hidden', 'hidden');
      try {
        sessionStorage.setItem('etryon_ts_onboarding_closed', '1');
      } catch (e) {}
    }
    if (onboarding && onboarding.getAttribute('data-etryon-ts-onboarding') && !sessionStorage.getItem('etryon_ts_onboarding_closed')) {
      onboarding.removeAttribute('hidden');
    }
    if (onboarding) {
      onboarding.querySelectorAll('[data-etryon-ts-onboarding-dismiss]').forEach(function (el) {
        el.addEventListener('click', function (ev) {
          if (el.tagName === 'A') return;
          ev.preventDefault();
          closeOnboarding();
        });
      });
    }

    setActiveTab('button');
  }
})();
