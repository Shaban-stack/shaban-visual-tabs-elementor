/**
 * Shaban Visual Tabs for Elementor – frontend JS
 * v1.0.0
 *  - One popup/show handler only (no tab-resetting duplicates).
 *  - applyResponsiveNav writes inline styles so user column count wins
 *    over any Elementor-generated CSS.
 *  - Carousel mode respects the column count (shows N items at a time).
 *  - Runs on Elementor editor breakpoint switch via elementorFrontend hook.
 */
(function ($) {
	'use strict';

	/* ── helpers ──────────────────────────────────────────────── */

	function normalizeTabSlug(value) {
		if (!value) return '';
		value = String(value).replace(/^#/, '');
		value = value.replace(/^aet-tab-/, '').replace(/^aet-open-tab-/, '').replace(/^aetpopup-/, '');
		return value.toLowerCase().trim().replace(/[^a-z0-9\-_ ]+/g, '').replace(/\s+/g, '-');
	}

	function extractSlugFromElement(element) {
		if (!element) return '';

		var $el  = $(element);
		var slug = $el.attr('data-aet-tab') || '';

		if (!slug && $el.attr('href') && $el.attr('href').indexOf('#aet-tab-') === 0) {
			slug = $el.attr('href');
		}

		if (!slug) {
			var className = $el.attr('class') || '';
			var patterns  = [
				/(?:^|\s)aet-open-tab-([a-zA-Z0-9\-_]+)/,
				/(?:^|\s)aet-tab-([a-zA-Z0-9\-_]+)/,
				/(?:^|\s)aetpopup-([a-zA-Z0-9\-_]+)/
			];
			for (var i = 0; i < patterns.length; i++) {
				var match = className.match(patterns[i]);
				if (match && match[1]) { slug = match[1]; break; }
			}
		}

		if (!slug && element.closest) {
			var closest = element.closest('[data-aet-tab],[class*="aet-open-tab-"],[class*="aet-tab-"],[class*="aetpopup-"]');
			if (closest && closest !== element) slug = extractSlugFromElement(closest);
		}

		return normalizeTabSlug(slug);
	}

	/* ── pending-tab store ────────────────────────────────────── */

	function setPendingTab(slug) {
		slug = normalizeTabSlug(slug);
		if (!slug) return;
		window.aetPendingTab = slug;
		try {
			window.sessionStorage.setItem('aet_pending_tab', slug);
			window.localStorage.setItem('aet_pending_tab', slug);
			window.localStorage.setItem('aet_pending_tab_time', String(Date.now()));
		} catch (e) {}
	}

	function getPendingTab(consume) {
		var slug = window.aetPendingTab || '';
		try {
			if (!slug) slug = window.sessionStorage.getItem('aet_pending_tab') || '';
			if (!slug) {
				var savedTime = parseInt(window.localStorage.getItem('aet_pending_tab_time') || '0', 10);
				if (Date.now() - savedTime < 15000) {
					slug = window.localStorage.getItem('aet_pending_tab') || '';
				}
			}
			if (consume) {
				window.sessionStorage.removeItem('aet_pending_tab');
				window.localStorage.removeItem('aet_pending_tab');
				window.localStorage.removeItem('aet_pending_tab_time');
				window.aetPendingTab = '';
			}
		} catch (e) {}
		return normalizeTabSlug(slug);
	}

	/* ── responsive nav ───────────────────────────────────────── */

	/**
	 * getMode()
	 * In the Elementor editor the actual viewport does not change when
	 * you click tablet/mobile preview — only a class is added to the
	 * body and the canvas is scaled. We detect editor mode and read
	 * the active breakpoint from Elementor's own state object.
	 */
	function getMode() {
		// Elementor editor: read active breakpoint from Elementor state
		if (window.elementorFrontend && window.elementorFrontend.isEditMode && window.elementorFrontend.isEditMode()) {
			try {
				var bp = window.elementorFrontend.getCurrentDeviceMode();
				if (bp === 'mobile') return 'mobile';
				if (bp === 'tablet') return 'tablet';
				return 'desktop';
			} catch (e) {}
		}
		// Frontend: use real viewport width
		var w = window.innerWidth || document.documentElement.clientWidth || 1200;
		if (w <= 767)  return 'mobile';
		if (w <= 1024) return 'tablet';
		return 'desktop';
	}

	/**
	 * applyResponsiveNav( $widget )
	 *
	 * Grid mode  → sets display:grid + grid-template-columns via inline style.
	 * Carousel mode → sets display:flex + each item width = 100/cols %.
	 *
	 * Inline styles always win over Elementor-generated stylesheet rules.
	 */
	function applyResponsiveNav($widget) {
		var mode = getMode();
		var $nav = $widget.children('.eit-tabs-nav');
		if (!$nav.length) return;

		var display = $widget.attr('data-display-' + mode) || 'grid';
		var offside = $widget.attr('data-offside-' + mode) || 'yes';
		var cols = parseInt($widget.attr('data-cols-' + mode), 10) || (mode === 'mobile' ? 2 : 3);
		cols = Math.max(1, Math.min(60, cols));

		var gapValue = 0;
		var navEl = $nav.get(0);
		if (navEl && window.getComputedStyle) {
			var computed = window.getComputedStyle(navEl);
			gapValue = parseFloat(computed.columnGap || computed.gap || '0') || 0;
		}

		var itemSize = 'calc((100% - ' + (gapValue * (cols - 1)) + 'px) / ' + cols + ')';

		if (display === 'carousel') {
			var isOffside = offside !== 'no';

			$nav.css({
				display: 'flex',
				flexWrap: isOffside ? 'nowrap' : 'wrap',
				overflowX: isOffside ? 'auto' : 'visible',
				overflowY: 'hidden',
				scrollSnapType: isOffside ? 'x mandatory' : 'none',
				gridTemplateColumns: '',
				WebkitOverflowScrolling: isOffside ? 'touch' : ''
			});

			$nav.children('.eit-tab-trigger').css({
				flex: '0 0 ' + itemSize,
				width: itemSize,
				maxWidth: itemSize,
				boxSizing: 'border-box',
				scrollSnapAlign: isOffside ? 'start' : ''
			});
		} else {
			$nav.css({
				display: 'grid',
				flexWrap: '',
				overflowX: 'visible',
				overflowY: 'visible',
				scrollSnapType: 'none',
				gridTemplateColumns: 'repeat(' + cols + ', minmax(0, 1fr))'
			});

			$nav.children('.eit-tab-trigger').css({
				flex: '',
				width: '',
				maxWidth: '',
				boxSizing: '',
				scrollSnapAlign: ''
			});
		}
	}

	/* ── tab activation ───────────────────────────────────────── */

	function activateSlug($widget, slug) {
		slug = normalizeTabSlug(slug);
		if (!slug || !$widget.length) return false;

		var $triggers = $widget.find('.eit-tab-trigger');
		var $panels   = $widget.find('.eit-tab-panel');
		var $trigger  = $triggers.filter('[data-tab-slug="' + slug + '"]').first();
		if (!$trigger.length) return false;

		var index  = parseInt($trigger.attr('data-tab-index'), 10);
		var $panel = $panels.eq(index);

		$triggers.removeClass('is-active').attr('aria-selected', 'false');
		$panels.removeClass('is-active').attr('hidden', true);
		$trigger.addClass('is-active').attr('aria-selected', 'true');
		$panel.addClass('is-active').removeAttr('hidden');

		return true;
	}

	/* ── tab init ─────────────────────────────────────────────── */

	function initTabs($scope) {
		var $widgets = $scope.find('[data-eit-tabs]');
		if ($scope.is('[data-eit-tabs]')) $widgets = $widgets.add($scope);

		$widgets.each(function () {
			var $widget   = $(this);
			var $triggers = $widget.find('.eit-tab-trigger');

			applyResponsiveNav($widget);

			$triggers.off('click.eitTabs').on('click.eitTabs', function (event) {
				event.preventDefault();
				var index   = parseInt($(this).attr('data-tab-index'), 10);
				var $panels = $widget.find('.eit-tab-panel');

				$triggers.removeClass('is-active').attr('aria-selected', 'false');
				$panels.removeClass('is-active').attr('hidden', true);
				$(this).addClass('is-active').attr('aria-selected', 'true');
				$panels.eq(index).addClass('is-active').removeAttr('hidden');
			});
		});
	}

	/* ── retry activate ───────────────────────────────────────── */

	function retryActivate(slug, attempts, scope) {
		slug = normalizeTabSlug(slug || getPendingTab(false));
		if (!slug) return;

		var $scope = scope ? $(scope) : $(document);
		var count  = 0;

		var timer = setInterval(function () {
			count++;
			initTabs($scope);

			var ok = false;
			$scope.find('[data-eit-tabs]').each(function () {
				if (activateSlug($(this), slug)) ok = true;
			});
			if (!ok && $scope.is('[data-eit-tabs]')) ok = activateSlug($scope, slug);

			if (ok || count >= (attempts || 30)) {
				if (ok) getPendingTab(true);
				clearInterval(timer);
			}
		}, 120);
	}

	/* ── capture trigger clicks before popup opens ────────────── */

	function capturePotentialTrigger(event) {
		var target  = event.target;
		var trigger = target && target.closest
			? target.closest('[data-aet-tab],[class*="aet-open-tab-"],[class*="aet-tab-"],[class*="aetpopup-"]')
			: null;
		if (!trigger) return;
		var slug = extractSlugFromElement(trigger);
		if (slug) setPendingTab(slug);
	}

	document.addEventListener('pointerdown', capturePotentialTrigger, true);
	document.addEventListener('mousedown',   capturePotentialTrigger, true);
	document.addEventListener('touchstart',  capturePotentialTrigger, true);

	document.addEventListener('click', function (event) {
		capturePotentialTrigger(event);
		var slug = getPendingTab(false);
		if (slug) {
			setTimeout(function () { retryActivate(slug, 30); }, 150);
			setTimeout(function () { retryActivate(slug, 30); }, 500);
			setTimeout(function () { retryActivate(slug, 30); }, 1000);
		}
	}, true);

	/* ── Elementor popup/show – ONE handler only ──────────────── */

	function bindElementorPopupEvent() {
		if (
			window.elementorFrontend &&
			window.elementorFrontend.elements &&
			window.elementorFrontend.elements.$document
		) {
			window.elementorFrontend.elements.$document.off('elementor/popup/show.aetTabs');
			window.elementorFrontend.elements.$document.on('elementor/popup/show.aetTabs', function () {
				var slug = getPendingTab(false);
				setTimeout(function () {
					initTabs($(document));
					retryActivate(slug, 35);
				}, 100);
				setTimeout(function () { retryActivate(slug, 35); }, 500);
			});
		}
	}

	/* ── MutationObserver fallback ────────────────────────────── */

	var observerStarted = false;

	function startPopupObserver() {
		if (observerStarted || !window.MutationObserver) return;
		observerStarted = true;

		var observer = new MutationObserver(function (mutations) {
			var slug = getPendingTab(false);
			if (!slug) return;

			var shouldTry = false;
			mutations.forEach(function (mutation) {
				if (mutation.addedNodes && mutation.addedNodes.length) {
					$(mutation.addedNodes).each(function () {
						if (this.nodeType !== 1) return;
						if (
							$(this).is('.elementor-popup-modal, .dialog-widget, .dialog-widget-content') ||
							$(this).find('.elementor-popup-modal, .dialog-widget, .dialog-widget-content, [data-eit-tabs]').length
						) shouldTry = true;
					});
				}
				if (mutation.type === 'attributes') {
					if ($(mutation.target).is('.elementor-popup-modal, .dialog-widget, .dialog-widget-content')) {
						shouldTry = true;
					}
				}
			});

			if (shouldTry) {
				setTimeout(function () {
					initTabs($(document));
					retryActivate(slug, 35);
				}, 120);
			}
		});

		observer.observe(document.documentElement, {
			childList      : true,
			subtree        : true,
			attributes     : true,
			attributeFilter: ['class', 'style', 'aria-hidden']
		});
	}

	/* ── resize / orientation (frontend) ─────────────────────── */

	$(window).on('resize orientationchange', function () {
		$('[data-eit-tabs]').each(function () { applyResponsiveNav($(this)); });
	});

	/* ── boot ─────────────────────────────────────────────────── */

	$(window).on('elementor/frontend/init', function () {
		// Frontend widget ready
		elementorFrontend.hooks.addAction('frontend/element_ready/shabtabs_visual_tabs.default', initTabs);

		// Editor: re-apply nav whenever the user switches breakpoint preview
		if (elementorFrontend.isEditMode && elementorFrontend.isEditMode()) {
			$(document).on('elementor:breakpoint-changed', function () {
				setTimeout(function () {
					$('[data-eit-tabs]').each(function () { applyResponsiveNav($(this)); });
				}, 50);
			});
			// Also poll on window resize (editor resizes the iframe)
			$(window).on('resize.aetEditor', function () {
				$('[data-eit-tabs]').each(function () { applyResponsiveNav($(this)); });
			});
		}

		bindElementorPopupEvent();
		startPopupObserver();
	});

	$(document).ready(function () {
		initTabs($(document));
		bindElementorPopupEvent();
		startPopupObserver();
	});

})(jQuery);
