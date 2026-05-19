(function () {
	function getAddBtn() {
		return (
			document.querySelector('form.cart .single_add_to_cart_button') ||
			document.querySelector('form.cart input.single_add_to_cart_button') ||
			document.querySelector('.single_add_to_cart_button') ||
			document.querySelector('.woocommerce button.button.alt') ||
			document.querySelector('button.button') ||
			document.querySelector('a.button')
		);
	}

	function splitSelectorList(selectorText) {
		var out = [],
			buf = '',
			depth = 0,
			i,
			ch;
		for (i = 0; i < selectorText.length; i++) {
			ch = selectorText.charAt(i);
			if (ch === '(' || ch === '[') depth++;
			if (ch === ')' || ch === ']') depth = Math.max(0, depth - 1);
			if (ch === ',' && depth === 0) {
				out.push(buf.trim());
				buf = '';
				continue;
			}
			buf += ch;
		}
		if (buf.trim()) out.push(buf.trim());
		return out;
	}

	function selectorSpecificity(sel) {
		var s = (sel || '').replace(/:where\(([^()]|\([^()]*\))*\)/g, '');
		var id = (s.match(/#[a-zA-Z0-9\-_]+/g) || []).length;
		var cls = (s.match(/\.[a-zA-Z0-9\-_]+/g) || []).length;
		cls += (s.match(/\[[^\]]+\]/g) || []).length;
		cls += (s.match(/:(?!:)[a-zA-Z0-9\-_]+(\([^)]*\))?/g) || []).length;
		var cleaned = s
			.replace(/#[a-zA-Z0-9\-_]+/g, '')
			.replace(/\.[a-zA-Z0-9\-_]+/g, '')
			.replace(/\[[^\]]+\]/g, '')
			.replace(/:(?!:)[a-zA-Z0-9\-_]+(\([^)]*\))?/g, '')
			.replace(/[>+~*]/g, ' ');
		var type = (cleaned.match(/\b[a-zA-Z][a-zA-Z0-9\-_]*\b/g) || []).length;
		return id * 10000 + cls * 100 + type;
	}

	function betterDecl(next, curr) {
		if (!curr) return true;
		if (next.important !== curr.important) return next.important;
		if (next.spec !== curr.spec) return next.spec > curr.spec;
		return next.order > curr.order;
	}

	function resolveAddHoverFromCss(add) {
		var result = {};
		var order = 0;
		var sheetIndex,
			ruleIndex,
			sheets = document.styleSheets || [];
		for (sheetIndex = 0; sheetIndex < sheets.length; sheetIndex++) {
			var rules;
			try {
				rules = sheets[sheetIndex].cssRules || [];
			} catch (e) {
				continue;
			}
			for (ruleIndex = 0; ruleIndex < rules.length; ruleIndex++) {
				var rule = rules[ruleIndex];
				if (!rule || rule.type !== 1 || !rule.selectorText || !rule.style) continue;
				var selectors = splitSelectorList(rule.selectorText);
				var sidx;
				for (sidx = 0; sidx < selectors.length; sidx++) {
					var sel = selectors[sidx];
					if (sel.indexOf(':hover') === -1 || sel.indexOf('::') !== -1) continue;
					var matchSel = sel.replace(/:hover\b/g, ':where(*)');
					try {
						if (!add.matches(matchSel)) continue;
					} catch (e2) {
						continue;
					}
					var spec = selectorSpecificity(matchSel);
					var bgVal = rule.style.getPropertyValue('background');
					var bgPr = rule.style.getPropertyPriority('background') === 'important';
					if (bgVal) {
						var bgDecl = { value: bgVal, important: bgPr, spec: spec, order: order };
						if (betterDecl(bgDecl, result.background)) result.background = bgDecl;
					}
					var bgcVal = rule.style.getPropertyValue('background-color');
					var bgcPr = rule.style.getPropertyPriority('background-color') === 'important';
					if (bgcVal) {
						var bgcDecl = { value: bgcVal, important: bgcPr, spec: spec, order: order };
						if (betterDecl(bgcDecl, result.backgroundColor)) result.backgroundColor = bgcDecl;
					}
					var colorVal = rule.style.getPropertyValue('color');
					var colorPr = rule.style.getPropertyPriority('color') === 'important';
					if (colorVal) {
						var colorDecl = { value: colorVal, important: colorPr, spec: spec, order: order };
						if (betterDecl(colorDecl, result.color)) result.color = colorDecl;
					}
					order++;
				}
			}
		}
		return {
			bg: result.background ? result.background.value : '',
			bgColor: result.backgroundColor ? result.backgroundColor.value : '',
			color: result.color ? result.color.value : '',
		};
	}

	function getDisplayFontFamily() {
		var displayEl =
			document.querySelector(
				'.site-title, .site-branding, .main-navigation a, .menu a, .navbar a, h1, .entry-title, .woocommerce-products-header__title'
			) || document.querySelector('h1');
		if (!displayEl || !window.getComputedStyle) return '';
		return window.getComputedStyle(displayEl).fontFamily || '';
	}

	function resolveSimpleCssVar(value, computedStyle) {
		var v = (value || '').trim();
		if (!v || v.indexOf('var(') !== 0 || !computedStyle) return v;
		var m = v.match(/^var\(\s*(--[a-zA-Z0-9\-_]+)\s*(?:,[^)]+)?\)$/);
		if (!m) return v;
		var name = m[1];
		var got = (computedStyle.getPropertyValue(name) || '').trim();
		return got || v;
	}

	function buildPayload() {
		var add = getAddBtn();
		var bodyFont = '';
		if (document.body && window.getComputedStyle) {
			bodyFont = window.getComputedStyle(document.body).fontFamily || '';
		}
		var displayFont = getDisplayFontFamily();
		var bg = '';
		var color = '';
		var radius = '';
		var hoverBg = '';
		var hoverFg = '';
		if (add && window.getComputedStyle) {
			var cs = window.getComputedStyle(add);
			bg = cs.backgroundColor || '';
			color = cs.color || '';
			radius = cs.borderRadius || '';
			var snap = resolveAddHoverFromCss(add);
			if (snap.bg) hoverBg = snap.bg;
			else if (snap.bgColor) hoverBg = snap.bgColor;
			if (snap.color) hoverFg = snap.color;

			hoverBg = resolveSimpleCssVar(hoverBg, cs);
			hoverFg = resolveSimpleCssVar(hoverFg, cs);
		}
		return {
			etryon_style_tryon_btn_bg: bg,
			etryon_style_tryon_btn_hover_bg: hoverBg,
			etryon_style_tryon_btn_text: color,
			etryon_style_tryon_btn_hover_text: hoverFg,
			etryon_style_tryon_btn_radius: radius,
			etryon_style_primary_color: bg,
			etryon_style_primary_fg: color,
			etryon_style_font_title: displayFont,
			etryon_style_font_text: bodyFont,
		};
	}

	function showBanner(text, ok) {
		var el = document.createElement('div');
		el.setAttribute('role', 'status');
		el.style.cssText =
			'position:fixed;left:50%;top:24px;transform:translateX(-50%);z-index:999999;padding:14px 20px;border-radius:12px;font:14px system-ui,sans-serif;max-width:90%;box-shadow:0 8px 24px rgba(15,23,42,.15);' +
			(ok ? 'background:#166534;color:#fff;' : 'background:#991b1b;color:#fff;');
		el.textContent = text;
		document.body.appendChild(el);
	}

	function postPayload(payload) {
		var cfg = window.etryonThemeCapture || {};
		return fetch(cfg.restUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': cfg.restNonce,
			},
			body: JSON.stringify(payload),
		}).then(function (r) {
			return r.text().then(function (t) {
				var j = null;
				try {
					j = t ? JSON.parse(t) : null;
				} catch (e) {
					j = null;
				}
				return { ok: r.ok, body: j };
			});
		});
	}

	function runSave() {
		var cfg = window.etryonThemeCapture || {};
		if (!cfg.restUrl || !cfg.restNonce) {
			showBanner('Etryon capture: missing configuration.', false);
			return;
		}
		var payload = buildPayload();
		postPayload(payload)
			.then(function (res) {
				if (!res.ok || !res.body || !res.body.success) {
					showBanner('Etryon: could not save theme styles.', false);
					return;
				}
				if (window.opener && !window.opener.closed) {
					try {
						var u = new URL(window.opener.location.href);
						u.searchParams.set('etryon_theme_synced', '1');
						window.opener.location.href = u.toString();
					} catch (e) {
						window.opener.location.reload();
					}
					window.close();
					return;
				}
				if (cfg.returnUrl) {
					window.location.href = cfg.returnUrl;
					return;
				}
				window.close();
			})
			.catch(function () {
				showBanner('Etryon: network error while saving.', false);
			});
	}

	function tryRun(attempt) {
		var add = getAddBtn();
		if (add && window.getComputedStyle) {
			runSave();
			return;
		}
		if (attempt < 48) {
			setTimeout(function () {
				tryRun(attempt + 1);
			}, 250);
			return;
		}
		showBanner('Etryon: add to cart button not found on this page.', false);
	}

	function boot() {
		tryRun(0);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
