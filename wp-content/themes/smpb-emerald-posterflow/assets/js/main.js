(function () {
	'use strict';

	/* Menu hamburger */
	var t = document.querySelector('.smp-nav__toggle'), m = document.getElementById('smp-menu');
	if (t && m) {
		/* Buka/tutup menu HP. Animasi ditangani CSS (kelas is-open); submenu dikembalikan menutup setelah panel selesai memudar. */
		function setMenu(open) {
			t.setAttribute('aria-expanded', String(open));
			m.classList.toggle('is-open', open);
			if (!open) {
				setTimeout(function () { if (!m.classList.contains('is-open')) { closeAll(null); } }, 320);
			}
		}
		t.addEventListener('click', function () {
			setMenu(t.getAttribute('aria-expanded') !== 'true');
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && m.classList.contains('is-open')) { setMenu(false); t.focus(); }
		});
		/* Ketuk di luar menu = menutup menu (HP) */
		document.addEventListener('click', function (e) {
			if (m.classList.contains('is-open') && !e.target.closest('.smp-nav')) { setMenu(false); }
		});
		/* Memilih salah satu tautan = menutup menu (kecuali menu induk yang hanya membuka submenu) */
		m.addEventListener('click', function (e) {
			var a = e.target.closest ? e.target.closest('a') : null;
			if (!a || !m.classList.contains('is-open')) { return; }
			var li = a.parentNode;
			if (li && li.classList.contains('menu-item-has-children') && a === li.querySelector(':scope > a')) { return; }
			setMenu(false);
		});
		/* Layar melebar ke tampilan desktop: reset menu & submenu yang terbuka */
		window.addEventListener('resize', function () {
			if (window.innerWidth > 782) {
				m.classList.remove('is-open');
				t.setAttribute('aria-expanded', 'false');
				[].slice.call(m.querySelectorAll('.menu-item-has-children.is-open')).forEach(function (li) { li.classList.remove('is-open'); });
			}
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

	/* Slideshow hero Beranda: otomatis (bawaan 7 dtk), panah kiri/kanan, titik, geser jari */
	[].slice.call(document.querySelectorAll('.smp-hero--slider')).forEach(initHero);

	function initHero(root) {
		var slides = [].slice.call(root.querySelectorAll('.smp-hero__slide'));
		if (slides.length < 2) { return; }
		var dots = [].slice.call(root.querySelectorAll('.smp-hero__dot'));
		var prev = root.querySelector('.smp-hero__arrow--prev');
		var next = root.querySelector('.smp-hero__arrow--next');
		var delay = parseInt(root.getAttribute('data-autoplay'), 10) || 7000;
		var idx = 0, timer = null;

		/* Foto selain yang pertama baru diunduh saat hampir tampil */
		function load(i) {
			var img = slides[(i + slides.length) % slides.length].querySelector('img[data-src]');
			if (!img) { return; }
			var set = img.getAttribute('data-srcset');
			if (set) { img.setAttribute('srcset', set); img.removeAttribute('data-srcset'); }
			img.setAttribute('src', img.getAttribute('data-src'));
			img.removeAttribute('data-src');
		}
		function show(i) {
			idx = (i + slides.length) % slides.length;
			load(idx); load(idx + 1);
			slides.forEach(function (s, n) {
				var on = n === idx;
				s.classList.toggle('is-active', on);
				s.setAttribute('aria-hidden', on ? 'false' : 'true');
			});
			dots.forEach(function (d, n) {
				d.classList.toggle('is-active', n === idx);
				if (n === idx) { d.setAttribute('aria-current', 'true'); } else { d.removeAttribute('aria-current'); }
			});
		}
		function stop() { if (timer) { clearInterval(timer); timer = null; } }
		/* start() selalu menghitung ulang dari nol: setelah pengguna berpindah manual, otomatis berjalan lagi */
		function start() {
			stop();
			if (document.hidden) { return; }
			timer = setInterval(function () { show(idx + 1); }, delay);
		}
		function go(i) { show(i); start(); }

		if (prev) { prev.addEventListener('click', function () { go(idx - 1); }); }
		if (next) { next.addEventListener('click', function () { go(idx + 1); }); }
		dots.forEach(function (d, n) { d.addEventListener('click', function () { go(n); }); });
		root.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') { go(idx - 1); }
			else if (e.key === 'ArrowRight') { go(idx + 1); }
		});

		/* Geser jari (HP/tablet): geser mendatar = foto berikutnya/sebelumnya; geser tegak tetap men-scroll halaman */
		var x0 = null, y0 = 0;
		root.addEventListener('touchstart', function (e) {
			if (e.touches.length !== 1) { x0 = null; return; }
			x0 = e.touches[0].clientX; y0 = e.touches[0].clientY;
		}, { passive: true });
		root.addEventListener('touchend', function (e) {
			if (x0 === null) { return; }
			var t = e.changedTouches[0], dx = t.clientX - x0, dy = t.clientY - y0;
			x0 = null;
			if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.5) { go(dx < 0 ? idx + 1 : idx - 1); }
		}, { passive: true });

		document.addEventListener('visibilitychange', start);
		load(1);
		start();
	}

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

	/* Widget WhatsApp: kartu sapaan di atas tombol mengambang. Tanpa JavaScript, tombol tetap membuka WhatsApp langsung. */
	var wa = document.getElementById('smp-wa');
	if (wa) { initWA(wa); }

	function initWA(root) {
		var fab = root.querySelector('.smp-wa__fab'), card = root.querySelector('.smp-wa__card'), x = root.querySelector('.smp-wa__close');
		if (!fab || !card) { return; }
		var KEY = 'smp_wa_seen', timer = null;
		function seen() { try { return sessionStorage.getItem(KEY) === '1'; } catch (e) { return false; } }
		function remember() { try { sessionStorage.setItem(KEY, '1'); } catch (e) {} }
		function isOpen() { return root.classList.contains('is-open'); }
		function setOpen(on) {
			root.classList.toggle('is-open', on);
			root.classList.add('is-seen');
			card.setAttribute('aria-hidden', on ? 'false' : 'true');
			fab.setAttribute('aria-expanded', String(on));
			remember(); /* dibuka atau ditutup: tidak muncul sendiri lagi pada sesi ini */
		}
		fab.setAttribute('role', 'button');
		fab.setAttribute('aria-haspopup', 'dialog');
		fab.setAttribute('aria-expanded', 'false');
		fab.setAttribute('aria-controls', card.id);
		root.classList.add('is-ready');
		if (seen()) { root.classList.add('is-seen'); }

		fab.addEventListener('click', function (e) { e.preventDefault(); clearTimeout(timer); setOpen(!isOpen()); });
		fab.addEventListener('keydown', function (e) { if (e.key === ' ') { e.preventDefault(); fab.click(); } });
		if (x) { x.addEventListener('click', function () { setOpen(false); fab.focus(); }); }
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && isOpen()) { setOpen(false); if (root.contains(document.activeElement)) { fab.focus(); } }
		});
		document.addEventListener('click', function (e) { if (isOpen() && !root.contains(e.target)) { setOpen(false); } });

		/* Sapaan otomatis: sekali per sesi, hanya di layar lebar, dan tidak saat pop-up informasi sedang tampil */
		if (!seen() && window.innerWidth > 600) {
			timer = setTimeout(function () {
				if (!isOpen() && !seen() && !document.documentElement.classList.contains('smp-popup-open')) { setOpen(true); }
			}, 9000);
		}
	}

	/* Pop-up poster pengumuman saat website dibuka */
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
		function focusables() { return [].slice.call(pop.querySelectorAll('button')); }
		var closing = false;
		function close() {
			if (closing) { return; }
			closing = true;
			pop.classList.remove('is-in');
			document.documentElement.classList.remove('smp-popup-open');
			document.removeEventListener('keydown', onKey);
			setTimeout(function () { pop.hidden = true; }, 320);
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
			void pop.offsetWidth; /* paksa render awal agar animasi muncul berjalan */
			requestAnimationFrame(function () { pop.classList.add('is-in'); });
			document.addEventListener('keydown', onKey);
			var x = pop.querySelector('.smp-popup__x');
			if (x) { x.focus(); }
		}
		pop.querySelector('.smp-popup__x').addEventListener('click', close);
		pop.addEventListener('click', function (ev) { if (!box.contains(ev.target)) { close(); } });
		setTimeout(open, 900);
	}
	/* Animasi kemunculan saat elemen masuk layar. Hanya elemen yang masih di bawah layar yang disembunyikan,
	   jadi konten tidak pernah hilang bila JavaScript gagal, dan dilewati bila pengguna memilih mengurangi gerakan. */
	(function () {
		if (!('IntersectionObserver' in window) || document.body.classList.contains('elementor-editor-active')) { return; }
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
		var sel = '.smp-sambutan h2,.smp-sambutan__foto,.smp-sambutan__teks,.smp-stats__grid li,.smp-kg h2,.smp-eyebrow,.smp-bento__photo,.smp-bento__right>*,.smp-latest h2,.smp-tile,.smp-card,.smp-item,.smp-guru-sec h2,.smp-guru,.smp-sejarah__teks,.smp-sejarah__foto,.smp-timeline__list li,.smp-vm__visi,.smp-vm__misi,.smp-slider,.smp-info>div,.smp-formcard,.smp-related h2,.smp-foot__grid>*';
		var nodes = [].slice.call(document.querySelectorAll(sel)), vh = window.innerHeight || 700;
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) { return; }
				var el = en.target;
				io.unobserve(el);
				el.classList.add('is-visible');
				setTimeout(function () { el.classList.add('is-done'); }, 900);
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
		var seen = new Map();
		nodes.forEach(function (el) {
			if (el.getBoundingClientRect().top < vh * 0.92) { return; }
			var par = el.parentNode, n = seen.get(par) || 0;
			seen.set(par, n + 1);
			el.style.setProperty('--smp-d', (Math.min(n, 4) * 0.07).toFixed(2) + 's');
			el.classList.add('smp-reveal');
			io.observe(el);
		});
	})();
	/* Hitung naik angka statistik: sekali saja saat pertama terlihat. Angka & format asli (mis. "200+") dipulihkan persis di akhir. */
	(function () {
		var els = [].slice.call(document.querySelectorAll('.smp-stats__grid strong'));
		if (!els.length || !('IntersectionObserver' in window)) { return; }
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
		if (document.body.classList.contains('elementor-editor-active')) { return; }
		var items = [];
		els.forEach(function (el) {
			var txt = el.textContent.trim(), m = txt.match(/^(\D*?)(\d[\d.,]*)(.*)$/);
			if (!m) { return; }
			var digits = m[2], hasSep = /[.,]\d{3}(?!\d)/.test(digits);
			var n = parseFloat(hasSep ? digits.replace(/[.,]/g, '') : digits.replace(',', '.'));
			if (!isFinite(n) || n <= 0) { return; }
			var sep = hasSep ? (digits.indexOf(',') > -1 ? ',' : '.') : '';
			var dec = (!hasSep && /[.,]\d+$/.test(digits)) ? digits.split(/[.,]/)[1].length : 0;
			items.push({ el: el, txt: el.textContent, pre: m[1], suf: m[3], n: n, sep: sep, dec: dec });
		});
		function fmt(it, v) {
			var s = it.dec ? v.toFixed(it.dec) : String(Math.round(v));
			if (it.sep) { s = s.replace(/\B(?=(\d{3})+(?!\d))/g, it.sep); }
			return it.pre + s + it.suf;
		}
		function run(it) {
			var t0 = null, dur = 1800;
			function step(ts) {
				if (t0 === null) { t0 = ts; }
				var p = Math.min((ts - t0) / dur, 1), e = 1 - Math.pow(1 - p, 3);
				if (p < 1) { it.el.textContent = fmt(it, it.n * e); requestAnimationFrame(step); }
				else { it.el.textContent = it.txt; }
			}
			requestAnimationFrame(step);
		}
		var io2 = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) { return; }
				io2.unobserve(en.target);
				items.forEach(function (it) { if (it.el === en.target) { it.el.textContent = fmt(it, 0); run(it); } });
			});
		}, { threshold: 0.4 });
		items.forEach(function (it) { it.el.setAttribute('aria-label', it.txt.trim()); io2.observe(it.el); });
	})();
})();
