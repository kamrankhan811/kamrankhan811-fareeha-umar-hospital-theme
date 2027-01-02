/* FUH theme – small, dependency-free interactions. */
(function () {
	'use strict';
	var doc = document.documentElement;

	// Mobile navigation.
	var toggle = document.querySelector('.nav-toggle');
	if (toggle) {
		var close = function () {
			doc.classList.remove('nav-open');
			toggle.setAttribute('aria-expanded', 'false');
		};
		toggle.addEventListener('click', function () {
			var open = doc.classList.toggle('nav-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') { close(); }
		});
		document.querySelectorAll('.primary-nav a').forEach(function (a) {
			a.addEventListener('click', close);
		});
	}

	// Header shadow once the page scrolls.
	var header = document.getElementById('site-header');
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	// Reveal on scroll.
	var items = document.querySelectorAll('.reveal');
	if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
			});
		}, { rootMargin: '0px 0px -40px 0px' });
		items.forEach(function (el) { io.observe(el); });
	} else {
		items.forEach(function (el) { el.classList.add('is-visible'); });
	}

	// Hero slider: fade, arrows, dots, swipe, pause button, autoplay (paused on keyboard focus). Reduced motion keeps autoplay; CSS drops the fade.
	document.querySelectorAll('[data-slider]').forEach(function (root) {
		var slides = root.querySelectorAll('.slide');
		var dots = root.querySelectorAll('[data-dot]');
		if (slides.length < 2) { return; }
		var cur = 0, timer = null;
		var go = function (n) {
			cur = (n + slides.length) % slides.length;
			slides.forEach(function (s, i) {
				var on = i === cur;
				s.classList.toggle('is-active', on);
				if (on) { s.removeAttribute('aria-hidden'); s.removeAttribute('inert'); }
				else { s.setAttribute('aria-hidden', 'true'); s.setAttribute('inert', ''); }
			});
			dots.forEach(function (d, i) { if (i === cur) { d.setAttribute('aria-current', 'true'); } else { d.removeAttribute('aria-current'); } });
		};
		var paused = false, held = false;
		var toggle = root.querySelector('[data-toggle]');
		var stop = function () { clearInterval(timer); timer = null; };
		var play = function () { stop(); if (!held && !paused && !document.hidden) { timer = setInterval(function () { go(cur + 1); }, 6000); } };
		// A click or swipe moves the slide and restarts the 6 s timer. Keyboard focus pauses it; hover does not, so a resting mouse never freezes the slider.
		var jump = function (n) { go(n); play(); };
		root.querySelector('[data-prev]').addEventListener('click', function () { jump(cur - 1); });
		root.querySelector('[data-next]').addEventListener('click', function () { jump(cur + 1); });
		dots.forEach(function (d) { d.addEventListener('click', function () { jump(+d.getAttribute('data-dot')); }); });
		root.addEventListener('focusin', function (e) { if (e.target.matches(':focus-visible')) { paused = true; stop(); } });
		root.addEventListener('focusout', function (e) { if (!root.contains(e.relatedTarget)) { paused = false; play(); } });
		document.addEventListener('visibilitychange', play);
		if (toggle) {
			toggle.addEventListener('click', function () {
				held = !held;
				toggle.setAttribute('aria-pressed', held ? 'true' : 'false');
				toggle.setAttribute('aria-label', toggle.getAttribute(held ? 'data-label-play' : 'data-label-pause'));
				if (held) { stop(); } else { paused = false; play(); }
			});
		}
		var x0 = null;
		root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		root.addEventListener('touchend', function (e) {
			if (x0 === null) { return; }
			var dx = e.changedTouches[0].clientX - x0;
			if (Math.abs(dx) > 50) { jump(cur + (dx < 0 ? 1 : -1)); }
			x0 = null;
		});
		play();
	});

	// Google reviews slider: arrows scroll one card; autoplay every 5 s, paused while hovered or focused.
	document.querySelectorAll('[data-reviews]').forEach(function (root) {
		var track = root.querySelector('.reviews-track');
		if (!track) { return; }
		var step = function () { var c = track.querySelector('.review-card'); return c ? c.getBoundingClientRect().width + 24 : track.clientWidth; };
		var atEnd = function () { return track.scrollLeft + track.clientWidth >= track.scrollWidth - 4; };
		var move = function (dir) {
			if (dir > 0 && atEnd()) { track.scrollTo({ left: 0, behavior: 'smooth' }); return; }
			if (dir < 0 && track.scrollLeft <= 4) { track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' }); return; }
			track.scrollBy({ left: dir * step(), behavior: 'smooth' });
		};
		var timer = null, hold = false;
		var play = function () { clearInterval(timer); timer = hold || document.hidden ? null : setInterval(function () { move(1); }, 5000); };
		root.querySelector('.reviews-prev').addEventListener('click', function () { move(-1); play(); });
		root.querySelector('.reviews-next').addEventListener('click', function () { move(1); play(); });
		root.addEventListener('mouseenter', function () { hold = true; play(); });
		root.addEventListener('mouseleave', function () { hold = false; play(); });
		track.addEventListener('focusin', function () { hold = true; play(); });
		track.addEventListener('focusout', function () { hold = false; play(); });
		document.addEventListener('visibilitychange', play);
		play();
	});

	// Appointment form: block the closed weekday and show inline errors.
	var closed = window.FUH ? parseInt(window.FUH.closedWeekday, 10) : 0;
	document.querySelectorAll('.appt-form').forEach(function (form) {
		var date = form.querySelector('input[type="date"]');
		var help = date && document.getElementById(date.getAttribute('aria-describedby'));
		var helpText = help ? help.textContent : '';
		var checkDate = function () {
			if (!date || !date.value) { return true; }
			var d = new Date(date.value + 'T00:00:00');
			var bad = closed >= 0 && d.getDay() === closed;
			date.setCustomValidity(bad ? window.FUH.closedMsg : '');
			date.setAttribute('aria-invalid', bad ? 'true' : 'false');
			if (help) { help.textContent = bad ? window.FUH.closedMsg : helpText; help.classList.toggle('is-error', bad); }
			return !bad;
		};
		if (date) { date.addEventListener('change', checkDate); }
		form.addEventListener('submit', function (e) {
			checkDate();
			if (!form.checkValidity()) {
				e.preventDefault();
				form.reportValidity();
				return;
			}
			var btn = form.querySelector('button[type="submit"]');
			if (btn) { btn.disabled = true; btn.textContent = btn.textContent + '…'; }
		});
	});
})();
