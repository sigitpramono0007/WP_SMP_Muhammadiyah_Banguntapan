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

	/* Pop-up informasi: lihat assets/js/popup.js (dimuat hanya saat pop-up tampil). */

	/* ---------- Lightbox foto (mini galeri halaman Kontak) ---------- */
	var reduceMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
	[].slice.call(document.querySelectorAll('[data-smp-lightbox]')).forEach(initLightbox);

	function initLightbox(list) {
		var links = [].slice.call(list.querySelectorAll('a[href]'));
		if (!links.length) { return; }
		var root = document.documentElement;
		var el = null, img, cap, count, closeBtn, prevBtn, nextBtn;
		var idx = 0, last = null, token = 0, x0 = null, y0 = 0, isOpen = false;

		function build() {
			if (el) { return; }
			el = document.createElement('div');
			el.className = 'smp-lb';
			el.setAttribute('role', 'dialog');
			el.setAttribute('aria-modal', 'true');
			el.setAttribute('aria-label', 'Pratinjau foto');
			el.setAttribute('aria-hidden', 'true');
			el.innerHTML =
				'<button type="button" class="smp-lb__btn smp-lb__close" aria-label="Tutup foto"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg></button>' +
				'<button type="button" class="smp-lb__btn smp-lb__prev" aria-label="Foto sebelumnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7"/></svg></button>' +
				'<button type="button" class="smp-lb__btn smp-lb__next" aria-label="Foto berikutnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7"/></svg></button>' +
				'<div class="smp-lb__stage"><img class="smp-lb__img" alt=""></div>' +
				'<p class="smp-lb__cap"></p><p class="smp-lb__count" aria-live="polite"></p>';
			document.body.appendChild(el);
			img = el.querySelector('.smp-lb__img');
			cap = el.querySelector('.smp-lb__cap');
			count = el.querySelector('.smp-lb__count');
			closeBtn = el.querySelector('.smp-lb__close');
			prevBtn = el.querySelector('.smp-lb__prev');
			nextBtn = el.querySelector('.smp-lb__next');
			if (links.length < 2) { el.setAttribute('data-single', ''); }

			closeBtn.addEventListener('click', close);
			prevBtn.addEventListener('click', function () { show(idx - 1); });
			nextBtn.addEventListener('click', function () { show(idx + 1); });
			/* klik di area gelap (bukan foto/tombol) menutup */
			el.addEventListener('click', function (ev) { if (ev.target === el || ev.target.classList.contains('smp-lb__stage')) { close(); } });
			/* geser jari: mendatar = foto sebelumnya/berikutnya */
			el.addEventListener('touchstart', function (ev) {
				if (ev.touches.length !== 1) { x0 = null; return; }
				x0 = ev.touches[0].clientX; y0 = ev.touches[0].clientY;
			}, { passive: true });
			el.addEventListener('touchend', function (ev) {
				if (x0 === null || links.length < 2) { return; }
				var t = ev.changedTouches[0], dx = t.clientX - x0, dy = t.clientY - y0;
				x0 = null;
				if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.4) { show(dx < 0 ? idx + 1 : idx - 1); }
			}, { passive: true });
		}

		function show(i, instant) {
			idx = (i + links.length) % links.length;
			var a = links[idx], mine = ++token;
			var thumb = a.querySelector('img');
			function apply() {
				if (mine !== token) { return; }
				img.onload = img.onerror = function () { img.classList.remove('is-swap'); };
				img.alt = a.getAttribute('data-caption') || (thumb && thumb.getAttribute('alt')) || '';
				img.src = a.getAttribute('href');
				cap.textContent = a.getAttribute('data-caption') || '';
				count.textContent = (idx + 1) + ' / ' + links.length;
			}
			if (instant || reduceMotion) { apply(); } else { img.classList.add('is-swap'); setTimeout(apply, 140); }
			/* muat foto tetangga lebih dulu agar perpindahan terasa instan */
			if (links.length > 1) {
				[(idx + 1) % links.length, (idx - 1 + links.length) % links.length].forEach(function (n) { var p = new Image(); p.src = links[n].getAttribute('href'); });
			}
		}

		function onKey(ev) {
			if (ev.key === 'Escape') { ev.preventDefault(); close(); return; }
			if (ev.key === 'ArrowLeft' && links.length > 1) { ev.preventDefault(); show(idx - 1); return; }
			if (ev.key === 'ArrowRight' && links.length > 1) { ev.preventDefault(); show(idx + 1); return; }
			if (ev.key === 'Tab') {
				var f = [closeBtn, prevBtn, nextBtn].filter(function (b) { return links.length > 1 || b === closeBtn; });
				var i = f.indexOf(document.activeElement);
				ev.preventDefault();
				if (ev.shiftKey) { f[(i <= 0 ? f.length : i) - 1].focus(); } else { f[(i + 1) % f.length].focus(); }
			}
		}

		function open(i) {
			build();
			isOpen = true;
			last = document.activeElement;
			var sw = window.innerWidth - root.clientWidth; /* kompensasi scrollbar agar halaman tidak bergeser */
			if (sw > 0) { root.style.setProperty('--smp-sbw', sw + 'px'); }
			root.classList.add('smp-lb-open');
			show(i, true);
			el.setAttribute('aria-hidden', 'false');
			void el.offsetWidth;
			el.classList.add('is-open');
			document.addEventListener('keydown', onKey);
			closeBtn.focus();
		}

		function close() {
			if (!isOpen) { return; }
			isOpen = false;
			el.classList.remove('is-open');
			el.setAttribute('aria-hidden', 'true');
			document.removeEventListener('keydown', onKey);
			root.classList.remove('smp-lb-open');
			root.style.removeProperty('--smp-sbw');
			if (last && last.focus) { last.focus(); }
		}

		links.forEach(function (a, n) {
			a.addEventListener('click', function (ev) {
				if (ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.altKey || ev.button > 0) { return; } /* biarkan buka di tab baru */
				ev.preventDefault();
				open(n);
			});
		});
	}

	/* ---------- Reveal saat di-scroll: hanya elemen yang masih di bawah layar ketika halaman dimuat ----------
	   Tanpa JavaScript / IntersectionObserver / reduced-motion semua konten langsung terlihat. Hanya opacity + transform. */
	(function () {
		if (!('IntersectionObserver' in window) || reduceMotion) { return; }
		var body = document.body;
		if (!body || body.classList.contains('elementor-editor-active') || /[?&](elementor-preview|preview)=/.test(window.location.search)) { return; }
		var sel = '.smp-sambutan__foto,.smp-sambutan__teks,.smp-stats__grid li,.smp-bento__photo,.smp-bento__green,.smp-bento__text,.smp-tile,.smp-card,.smp-item,.smp-guru,' +
			'.smp-timeline__list li,.smp-vm__visi,.smp-vm__misi,.smp-sejarah__teks,.smp-sejarah__foto,.smp-ccard,.smp-formcard,.smp-kontak__gal,.smp-widget,.smp-slider';
		var vh = window.innerHeight || document.documentElement.clientHeight;
		var perParent = [];
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) { return; }
				var t = en.target;
				io.unobserve(t);
				t.classList.add('is-in');
				/* setelah animasi selesai, lepas kelasnya agar efek hover kartu tidak terganggu */
				setTimeout(function () { t.classList.remove('smp-reveal', 'is-in'); t.style.removeProperty('--d'); }, 1400);
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -5% 0px' });

		[].slice.call(document.querySelectorAll(sel)).forEach(function (t) {
			if (t.getBoundingClientRect().top < vh * 0.92) { return; } /* sudah terlihat: jangan disembunyikan (tanpa kedipan) */
			var p = t.parentNode, n = perParent.indexOf(p);
			if (n < 0) { n = perParent.push(p) - 1; p.__smpRv = 0; }
			var k = p.__smpRv || 0;
			p.__smpRv = k + 1;
			t.style.setProperty('--d', (Math.min(k, 5) * 0.07).toFixed(2) + 's');
			t.classList.add('smp-reveal');
			io.observe(t);
		});
	})();

})();
