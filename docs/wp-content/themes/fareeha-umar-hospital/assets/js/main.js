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

	// Hero slider: fade, arrows, dots, swipe, autoplay (paused on hover/focus, off for reduced motion).
	document.querySelectorAll('[data-slider]').forEach(function (root) {
		var slides = root.querySelectorAll('.slide');
		var dots = root.querySelectorAll('[data-dot]');
		if (slides.length < 2) { return; }
		var cur = 0, timer = null;
		var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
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
		var stop = function () { clearInterval(timer); timer = null; };
		var play = function () { if (!still && !timer) { timer = setInterval(function () { go(cur + 1); }, 6000); } };
		root.querySelector('[data-prev]').addEventListener('click', function () { stop(); go(cur - 1); });
		root.querySelector('[data-next]').addEventListener('click', function () { stop(); go(cur + 1); });
		dots.forEach(function (d) { d.addEventListener('click', function () { stop(); go(+d.getAttribute('data-dot')); }); });
		root.addEventListener('mouseenter', stop);
		root.addEventListener('mouseleave', play);
		root.addEventListener('focusin', stop);
		var x0 = null;
		root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		root.addEventListener('touchend', function (e) {
			if (x0 === null) { return; }
			var dx = e.changedTouches[0].clientX - x0;
			if (Math.abs(dx) > 50) { stop(); go(cur + (dx < 0 ? 1 : -1)); }
			x0 = null;
		});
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
