/* Pop-up informasi saat website dibuka. Dimuat hanya di halaman yang menampilkan pop-up (lihat inc/popup.php).
   Sama untuk varian Standard dan Portrait: bergantung pada #smp-popup, .smp-popup__box, .smp-popup__x. */
(function () {
	'use strict';

	var pop = document.getElementById('smp-popup');
	if (!pop || pop.getAttribute('data-ready') === '1') { return; }
	if (document.body && document.body.classList.contains('elementor-editor-active')) { return; }
	pop.setAttribute('data-ready', '1');

	var root = document.documentElement;
	var key = 'smp_pop_' + (pop.getAttribute('data-key') || 'x');
	var freq = pop.getAttribute('data-freq') || 'sesi';
	var d = new Date();
	var pad = function (n) { return (n < 10 ? '0' : '') + n; };
	var today = d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
	var s = pop.getAttribute('data-start'), e = pop.getAttribute('data-end');
	if ((s && today < s) || (e && today > e)) { return; }

	/* Frekuensi: sesi = sekali per kunjungan (sessionStorage), hari = sekali per hari (localStorage), selalu = tiap halaman. */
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

	var box = pop.querySelector('.smp-popup__box');
	var closeBtn = pop.querySelector('.smp-popup__x');
	var last = null, closing = false, opened = false;

	function focusables() { return [].slice.call(pop.querySelectorAll('a[href],button')); }

	function lockScroll() {
		var sw = window.innerWidth - root.clientWidth; /* lebar scrollbar: dikompensasi agar halaman tidak bergeser */
		if (sw > 0) { root.style.setProperty('--smp-sbw', sw + 'px'); }
		root.classList.add('smp-popup-open');
	}
	function unlockScroll() {
		root.classList.remove('smp-popup-open');
		root.style.removeProperty('--smp-sbw');
	}

	function close() {
		if (closing || !opened) { return; }
		closing = true;
		pop.classList.remove('is-in');
		document.removeEventListener('keydown', onKey);
		unlockScroll();
		remember();
		setTimeout(function () { pop.hidden = true; }, 320);
		if (last && last.focus) { try { last.focus({ preventScroll: true }); } catch (x) {} }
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
		if (opened) { return; }
		opened = true;
		last = document.activeElement;
		pop.hidden = false;
		lockScroll();
		void pop.offsetWidth; /* paksa render awal agar animasi muncul berjalan */
		requestAnimationFrame(function () { pop.classList.add('is-in'); });
		document.addEventListener('keydown', onKey);
		if (closeBtn) { try { closeBtn.focus({ preventScroll: true }); } catch (x) { closeBtn.focus(); } }
	}

	if (closeBtn) { closeBtn.addEventListener('click', close); }
	/* Klik di area gelap (di luar kotak) juga menutup */
	pop.addEventListener('click', function (ev) { if (box && !box.contains(ev.target)) { close(); } });
	/* Tombol utama varian Standard: "Jelajahi Website" menutup pop-up; tautan lain mencatat bahwa pop-up sudah dilihat */
	var link = pop.querySelector('.smp-popup__btn');
	if (link) {
		link.addEventListener('click', function (ev) {
			if (link.hasAttribute('data-smp-close')) { ev.preventDefault(); close(); } else { remember(); }
		});
	}
	/* Kembali lewat tombol Back (bfcache): pastikan scroll tidak terkunci bila pop-up sudah tertutup */
	window.addEventListener('pageshow', function (ev) {
		if (ev.persisted && pop.hidden) { unlockScroll(); }
	});

	setTimeout(open, 900);
})();
