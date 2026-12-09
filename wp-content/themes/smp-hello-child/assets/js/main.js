(function () {
	'use strict';

	/* Menu hamburger */
	var t = document.querySelector('.smp-nav__toggle'), m = document.getElementById('smp-menu');
	if (t && m) {
		t.addEventListener('click', function () {
			var open = t.getAttribute('aria-expanded') === 'true';
			t.setAttribute('aria-expanded', String(!open));
			m.classList.toggle('is-open', !open);
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && m.classList.contains('is-open')) { t.click(); t.focus(); }
		});
	}

	/* Salin tautan */
	document.addEventListener('click', function (e) {
		var b = e.target.closest ? e.target.closest('[data-copy]') : null;
		if (!b) { return; }
		var u = b.getAttribute('data-copy'), old = b.textContent;
		var done = function () { b.textContent = 'Tautan disalin'; setTimeout(function () { b.textContent = old; }, 2000); };
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(u).then(done);
		} else {
			var i = document.createElement('input');
			i.value = u; document.body.appendChild(i); i.select();
			try { document.execCommand('copy'); } catch (err) {}
			i.remove(); done();
		}
	});

	/* Anti-spam formulir: catat lama pengisian */
	var f = document.querySelector('.smp-form');
	if (f) {
		var start = Date.now();
		f.addEventListener('submit', function () {
			var d = f.querySelector('input[name=dt]');
			if (d) { d.value = String(Date.now() - start); }
		});
	}

	/* Submenu: klik menu induk (mis. Profil) hanya membuka/menutup dropdown */
	var parents = [].slice.call(document.querySelectorAll('.smp-menu .menu-item-has-children'));
	function closeAll(except) {
		parents.forEach(function (p) {
			if (p !== except) {
				p.classList.remove('is-open');
				var t = p.querySelector(':scope > .smp-sub-toggle, :scope > a');
				if (t) { t.setAttribute('aria-expanded', 'false'); }
			}
		});
	}
	document.addEventListener('click', function (e) { if (!e.target.closest('.smp-menu .menu-item-has-children')) { closeAll(null); } });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeAll(null); } });
	parents.forEach(function (li) {
		var a = li.querySelector(':scope > a');
		li.addEventListener('mouseleave', function () { li.classList.remove('is-closed'); });
		if (a) {
			a.setAttribute('aria-haspopup', 'true');
			a.setAttribute('aria-expanded', 'false');
			li.addEventListener('mouseenter', function () { a.setAttribute('aria-expanded', 'true'); });
			a.addEventListener('click', function (e) {
				e.preventDefault();
				if (window.matchMedia('(min-width:783px)').matches) {
					/* Desktop: dropdown muncul saat kursor mendekat; klik = menutup (klik lagi = membuka) */
					var closed = li.classList.toggle('is-closed');
					a.setAttribute('aria-expanded', String(!closed));
					return;
				}
				var o = !li.classList.contains('is-open');
				closeAll(li);
				li.classList.toggle('is-open', o);
				a.setAttribute('aria-expanded', String(o));
			});
		}
	});
	[].slice.call(document.querySelectorAll('.smp-menu .menu-item-has-children')).forEach(function (li) {
		var b = document.createElement('button');
		b.type = 'button'; b.className = 'smp-sub-toggle'; b.setAttribute('aria-expanded', 'false');
		b.innerHTML = '<span class="screen-reader-text">Buka submenu</span>';
		b.addEventListener('click', function () {
			var o = li.classList.toggle('is-open');
			b.setAttribute('aria-expanded', String(o));
		});
		li.appendChild(b);
	});

	/* Slider galeri */
	[].slice.call(document.querySelectorAll('.smp-slider')).forEach(initSlider);

	function initSlider(root) {
		var track = root.querySelector('.smp-slider__track');
		var slides = [].slice.call(track.children);
		var thumbs = [].slice.call(root.querySelectorAll('.smp-slider__thumb'));
		var thumbBox = root.querySelector('.smp-slider__thumbs');
		var now = root.querySelector('.smp-slider__now');
		var prev = root.querySelector('.smp-slider__btn--prev');
		var next = root.querySelector('.smp-slider__btn--next');
		var pause = root.querySelector('.smp-slider__pause');
		var delay = parseInt(root.getAttribute('data-autoplay'), 10) || 0;
		var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var idx = 0, timer = null, userPaused = reduce, hover = false, raf = 0;
		if (slides.length < 2) { return; }

		function go(i, smooth) {
			idx = (i + slides.length) % slides.length;
			track.scrollTo({ left: slides[idx].offsetLeft, behavior: smooth === false || reduce ? 'auto' : 'smooth' });
		}
		function mark(i) {
			idx = i;
			if (now) { now.textContent = String(i + 1); }
			thumbs.forEach(function (t, n) {
				if (n === i) {
					t.setAttribute('aria-current', 'true');
					if (thumbBox) { thumbBox.scrollTo({ left: t.offsetLeft - (thumbBox.clientWidth - t.offsetWidth) / 2, behavior: reduce ? 'auto' : 'smooth' }); }
				} else { t.removeAttribute('aria-current'); }
			});
		}
		function onScroll() {
			cancelAnimationFrame(raf);
			raf = requestAnimationFrame(function () {
				var i = Math.round(track.scrollLeft / (track.clientWidth || 1));
				i = Math.max(0, Math.min(slides.length - 1, i));
				if (i !== idx || (now && now.textContent !== String(i + 1))) { mark(i); }
			});
		}
		function stop() { if (timer) { clearInterval(timer); timer = null; } }
		function start() {
			stop();
			if (!delay || userPaused || hover || document.hidden) { return; }
			timer = setInterval(function () { go(idx + 1, true); }, delay);
		}

		track.addEventListener('scroll', onScroll, { passive: true });
		if (prev) { prev.addEventListener('click', function () { go(idx - 1, true); start(); }); }
		if (next) { next.addEventListener('click', function () { go(idx + 1, true); start(); }); }
		thumbs.forEach(function (t, n) { t.addEventListener('click', function () { go(n, true); start(); }); });
		track.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') { e.preventDefault(); go(idx - 1, true); }
			else if (e.key === 'ArrowRight') { e.preventDefault(); go(idx + 1, true); }
		});
		if (pause) {
			if (reduce) { pause.setAttribute('aria-pressed', 'true'); pause.setAttribute('aria-label', 'Putar slide otomatis'); pause.textContent = '▶'; }
			pause.addEventListener('click', function () {
				userPaused = !userPaused;
				pause.setAttribute('aria-pressed', String(userPaused));
				pause.setAttribute('aria-label', userPaused ? 'Putar slide otomatis' : 'Jeda slide otomatis');
				pause.textContent = userPaused ? '▶' : '❚❚';
				start();
			});
		}
		root.addEventListener('mouseenter', function () { hover = true; stop(); });
		root.addEventListener('mouseleave', function () { hover = false; start(); });
		root.addEventListener('focusin', function () { hover = true; stop(); });
		root.addEventListener('focusout', function () { hover = false; start(); });
		root.addEventListener('touchstart', function () { hover = true; stop(); }, { passive: true });
		root.addEventListener('touchend', function () { setTimeout(function () { hover = false; start(); }, 6000); }, { passive: true });
		document.addEventListener('visibilitychange', start);
		window.addEventListener('resize', function () { go(idx, false); });
		start();
	}

	/* Pop-up informasi saat website dibuka */
	var pop = document.getElementById('smp-popup');
	if (pop && !document.body.classList.contains('elementor-editor-active')) { initPopup(pop); }

	function initPopup(pop) {
		var key = 'smp_pop_' + pop.getAttribute('data-key');
		var freq = pop.getAttribute('data-freq') || 'sesi';
		var d = new Date(), pad = function (n) { return (n < 10 ? '0' : '') + n; };
		var today = d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
		var s = pop.getAttribute('data-start'), e = pop.getAttribute('data-end');
		if ((s && today < s) || (e && today > e)) { return; }

		function seen() {
			try {
				if (freq === 'sesi') { return sessionStorage.getItem(key) === '1'; }
				if (freq === 'hari') { return localStorage.getItem(key) === today; }
			} catch (x) {}
			return false;
		}
		function remember() {
			try {
				if (freq === 'sesi') { sessionStorage.setItem(key, '1'); }
				else if (freq === 'hari') { localStorage.setItem(key, today); }
			} catch (x) {}
		}
		if (seen()) { return; }

		var last = null, box = pop.querySelector('.smp-popup__box');
		function focusables() { return [].slice.call(pop.querySelectorAll('a[href],button')); }
		function close() {
			pop.classList.remove('is-in');
			document.documentElement.classList.remove('smp-popup-open');
			document.removeEventListener('keydown', onKey);
			setTimeout(function () { pop.hidden = true; }, 250);
			remember();
			if (last && last.focus) { last.focus(); }
		}
		function onKey(ev) {
			if (ev.key === 'Escape') { close(); return; }
			if (ev.key !== 'Tab') { return; }
			var f = focusables();
			if (!f.length) { return; }
			if (ev.shiftKey && document.activeElement === f[0]) { ev.preventDefault(); f[f.length - 1].focus(); }
			else if (!ev.shiftKey && document.activeElement === f[f.length - 1]) { ev.preventDefault(); f[0].focus(); }
		}
		function open() {
			last = document.activeElement;
			pop.hidden = false;
			document.documentElement.classList.add('smp-popup-open');
			requestAnimationFrame(function () { pop.classList.add('is-in'); });
			document.addEventListener('keydown', onKey);
			var x = pop.querySelector('.smp-popup__x');
			if (x) { x.focus(); }
		}
		pop.querySelector('.smp-popup__x').addEventListener('click', close);
		var skip = pop.querySelector('.smp-popup__skip');
		if (skip) { skip.addEventListener('click', close); }
		pop.addEventListener('click', function (ev) { if (!box.contains(ev.target)) { close(); } });
		var link = pop.querySelector('.smp-btn');
		if (link) { link.addEventListener('click', remember); }
		setTimeout(open, 900);
	}
})();
