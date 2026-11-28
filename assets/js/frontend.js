/* global Lenis, USC_Settings */
(function () {
	'use strict';

	var settings = (typeof USC_Settings !== 'undefined') ? USC_Settings : {};
	var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var isTouch = window.matchMedia && window.matchMedia('(hover: none), (pointer: coarse)').matches;

	function numVal(value, fallback) {
		return (typeof value === 'number' && !isNaN(value)) ? value : fallback;
	}

	var easings = {
		linear: function (t) { return t; },
		sine:   function (t) { return 1 - Math.cos((t * Math.PI) / 2); },
		quad:   function (t) { return 1 - Math.pow(1 - t, 2); },
		cubic:  function (t) { return 1 - Math.pow(1 - t, 3); },
		expo:   function (t) { return t === 1 ? 1 : 1 - Math.pow(2, -10 * t); }
	};

	var lenis = null;

	function initLenis() {
		if (!settings.smooth || !settings.smooth.enabled) { return; }
		if (prefersReducedMotion) { return; }
		if (typeof Lenis === 'undefined') { return; }

		try {
			lenis = new Lenis({
				duration: numVal(settings.smooth.duration, 1.2),
				easing: easings[settings.smooth.easing] || easings.expo,
				smoothWheel: true,
				smoothTouch: false
			});

			function raf(time) {
				lenis.raf(time);
				requestAnimationFrame(raf);
			}
			requestAnimationFrame(raf);
		} catch (e) {
			lenis = null;
		}
	}

	function smoothScrollToTop(duration) {
		if (lenis) {
			lenis.scrollTo(0, { duration: numVal(duration, 800) / 1000 });
			return;
		}
		if (prefersReducedMotion) {
			window.scrollTo(0, 0);
			return;
		}
		var start = window.pageYOffset || document.documentElement.scrollTop;
		var startTime = performance.now();
		var ease = easings.expo;
		var safeDuration = Math.max(1, numVal(duration, 800));
		function step(now) {
			var elapsed = now - startTime;
			var t = Math.min(1, elapsed / safeDuration);
			window.scrollTo(0, start * (1 - ease(t)));
			if (t < 1) { requestAnimationFrame(step); }
		}
		requestAnimationFrame(step);
	}

	function initScrollToTop() {
		var btn = document.querySelector('.usc-stt');
		if (!btn || !settings.stt || !settings.stt.enabled) { return; }
		var threshold = numVal(settings.stt.threshold, 300);
		var duration = numVal(settings.stt.duration, 800);

		function onScroll() {
			var y = window.pageYOffset || document.documentElement.scrollTop;
			if (y >= threshold) {
				btn.classList.add('is-visible');
			} else {
				btn.classList.remove('is-visible');
			}
		}

		window.addEventListener('scroll', onScroll, { passive: true });
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			smoothScrollToTop(duration);
		});
		onScroll();
	}

	function initCursor() {
		if (!settings.cursor || !settings.cursor.enabled) { return; }
		if (isTouch) { return; }
		var dot = document.querySelector('.usc-cursor');
		var ring = document.querySelector('.usc-cursor-ring');
		if (!dot || !ring) { return; }

		document.documentElement.classList.add('usc-no-cursor', 'usc-style-' + (settings.cursor.style || 'dot-ring'));

		var mouseX = 0, mouseY = 0;
		var ringX = 0, ringY = 0;
		var dotX = 0, dotY = 0;
		var hasMoved = false;
		var rafId = null;
		var magneticTarget = null;
		var magnetic = (settings.cursor.style === 'magnetic');

		function scheduleLoop() {
			if (rafId === null && hasMoved) {
				rafId = requestAnimationFrame(loop);
			}
		}

		function onMove(e) {
			mouseX = e.clientX;
			mouseY = e.clientY;
			if (!hasMoved) {
				hasMoved = true;
				dotX = ringX = mouseX;
				dotY = ringY = mouseY;
			}
			dot.classList.add('is-active');
			ring.classList.add('is-active');
			scheduleLoop();
		}

		function onLeave() {
			dot.classList.remove('is-active');
			ring.classList.remove('is-active');
		}

		function loop() {
			rafId = null;

			var targetRingX = mouseX;
			var targetRingY = mouseY;

			if (magnetic && magneticTarget) {
				var rect = magneticTarget.getBoundingClientRect();
				var cx = rect.left + rect.width / 2;
				var cy = rect.top + rect.height / 2;
				targetRingX = mouseX + (cx - mouseX) * 0.35;
				targetRingY = mouseY + (cy - mouseY) * 0.35;
			}

			dotX += (mouseX - dotX) * 0.9;
			dotY += (mouseY - dotY) * 0.9;
			ringX += (targetRingX - ringX) * (magnetic ? 0.14 : 0.18);
			ringY += (targetRingY - ringY) * (magnetic ? 0.14 : 0.18);

			dot.style.transform = 'translate3d(' + dotX + 'px,' + dotY + 'px,0) translate(-50%,-50%)';
			ring.style.transform = 'translate3d(' + ringX + 'px,' + ringY + 'px,0) translate(-50%,-50%)';

			if (
				Math.abs(mouseX - dotX) > 0.05 ||
				Math.abs(mouseY - dotY) > 0.05 ||
				Math.abs(targetRingX - ringX) > 0.05 ||
				Math.abs(targetRingY - ringY) > 0.05
			) {
				rafId = requestAnimationFrame(loop);
			}
		}

		window.addEventListener('mousemove', onMove, { passive: true });
		window.addEventListener('mouseleave', onLeave);
		window.addEventListener('mouseenter', function () {
			if (hasMoved) {
				dot.classList.add('is-active');
				ring.classList.add('is-active');
			}
		});

		var selector = 'a, button, [role="button"], input, textarea, select, label, summary, .usc-hover';
		document.addEventListener('mouseover', function (e) {
			var match = e.target && e.target.closest ? e.target.closest(selector) : null;
			if (match) {
				magneticTarget = match;
				dot.classList.add('is-hover');
				ring.classList.add('is-hover');
				scheduleLoop();
			}
		});
		document.addEventListener('mouseout', function (e) {
			var match = e.target && e.target.closest ? e.target.closest(selector) : null;
			if (!match) { return; }
			var next = e.relatedTarget && e.relatedTarget.closest ? e.relatedTarget.closest(selector) : null;
			if (!next) {
				magneticTarget = null;
				dot.classList.remove('is-hover');
				ring.classList.remove('is-hover');
				scheduleLoop();
			} else if (next !== match) {
				magneticTarget = next;
				scheduleLoop();
			}
		});
	}

	function ready(fn) {
		if (document.readyState !== 'loading') { fn(); }
		else { document.addEventListener('DOMContentLoaded', fn); }
	}

	ready(function () {
		initLenis();
		initScrollToTop();
		initCursor();
	});
})();

/* Preloader bootstrap */
(function () {
	'use strict';
	var s = (typeof USC_Settings !== 'undefined') ? USC_Settings : {};
	if (!s.pre || !s.pre.enabled) {
		document.documentElement.classList.remove('usc-loading');
		return;
	}
	var el = document.getElementById('usc-preloader');
	if (!el) {
		document.documentElement.classList.remove('usc-loading');
		return;
	}
	var start = Date.now();
	var minTime = (typeof s.pre.minTime === 'number' && !isNaN(s.pre.minTime)) ? s.pre.minTime : 0;
	var fade = (typeof s.pre.fade === 'number' && !isNaN(s.pre.fade)) ? s.pre.fade : 500;
	var extraDelay = (s.pre.style === 'curtain') ? 300 : 100;
	var hidden = false;

	function hide() {
		if (hidden) { return; }
		hidden = true;
		var elapsed = Date.now() - start;
		var wait = Math.max(0, minTime - elapsed);
		setTimeout(function () {
			el.classList.add('is-hidden');
			document.documentElement.classList.remove('usc-loading');
			setTimeout(function () {
				if (el && el.parentNode) { el.parentNode.removeChild(el); }
			}, fade + extraDelay);
		}, wait);
	}

	if (document.readyState === 'complete') {
		hide();
	} else {
		window.addEventListener('load', hide);
		// Safety: never block longer than 8s.
		setTimeout(hide, 8000);
	}
})();
