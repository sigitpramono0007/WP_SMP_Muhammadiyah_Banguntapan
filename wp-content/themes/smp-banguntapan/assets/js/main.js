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

	/* Lightbox galeri */
	var grid = document.querySelector('.smp-gallery');
	if (grid) { initLightbox(grid); }

	function initLightbox(grid) {
		var links = [].slice.call(grid.querySelectorAll('a.smp-g')), idx = 0, lb, img, cap, last;

		function build() {
			lb = document.createElement('div');
			lb.className = 'smp-lb'; lb.hidden = true;
			lb.setAttribute('role', 'dialog'); lb.setAttribute('aria-modal', 'true'); lb.setAttribute('aria-label', 'Penampil foto');
			lb.innerHTML = '<button type="button" class="smp-lb__x" aria-label="Tutup">×</button>' +
				'<button type="button" class="smp-lb__p" aria-label="Foto sebelumnya">‹</button>' +
				'<figure><img alt=""><figcaption></figcaption></figure>' +
				'<button type="button" class="smp-lb__n" aria-label="Foto berikutnya">›</button>';
			document.body.appendChild(lb);
			img = lb.querySelector('img'); cap = lb.querySelector('figcaption');
			lb.querySelector('.smp-lb__x').addEventListener('click', close);
			lb.querySelector('.smp-lb__p').addEventListener('click', function () { go(-1); });
			lb.querySelector('.smp-lb__n').addEventListener('click', function () { go(1); });
			lb.addEventListener('click', function (e) { if (e.target === lb) { close(); } });
		}
		function show(i) {
			idx = (i + links.length) % links.length;
			var a = links[idx], c = a.getAttribute('data-caption') || '';
			img.src = a.href; img.alt = c; cap.textContent = c;
		}
		function open(i) {
			if (!lb) { build(); }
			last = document.activeElement; show(i);
			lb.hidden = false; document.documentElement.classList.add('smp-lb-open');
			lb.querySelector('.smp-lb__x').focus();
		}
		function close() {
			lb.hidden = true; document.documentElement.classList.remove('smp-lb-open');
			if (last) { last.focus(); }
		}
		function go(d) { show(idx + d); }

		links.forEach(function (a, i) {
			a.addEventListener('click', function (e) { e.preventDefault(); open(i); });
		});
		document.addEventListener('keydown', function (e) {
			if (!lb || lb.hidden) { return; }
			if (e.key === 'Escape') { close(); }
			else if (e.key === 'ArrowLeft') { go(-1); }
			else if (e.key === 'ArrowRight') { go(1); }
			else if (e.key === 'Tab') {
				var b = lb.querySelectorAll('button'), first = b[0], lastB = b[b.length - 1];
				if (e.shiftKey && document.activeElement === first) { e.preventDefault(); lastB.focus(); }
				else if (!e.shiftKey && document.activeElement === lastB) { e.preventDefault(); first.focus(); }
			}
		});
	}
})();
