(function () {
	'use strict';

	var nav = document.querySelector('.site-nav');
	var toggle = nav ? nav.querySelector('.nav-toggle') : null;

	function closeNav() {
		nav.classList.remove('is-open');
		toggle.setAttribute('aria-expanded', 'false');
	}

	if (toggle) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && nav.classList.contains('is-open')) {
				closeNav();
				toggle.focus();
			}
		});

		window.addEventListener('resize', function () {
			if (window.innerWidth > 640 && nav.classList.contains('is-open')) {
				closeNav();
			}
		});
	}

	var links = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox]'));

	if (!links.length) {
		return;
	}

	var box = document.createElement('div');
	var img = document.createElement('img');
	var closeBtn = document.createElement('button');
	var prevBtn = document.createElement('button');
	var nextBtn = document.createElement('button');
	var current = 0;
	var lastFocus = null;

	box.className = 'lightbox';
	box.hidden = true;
	box.setAttribute('role', 'dialog');
	box.setAttribute('aria-modal', 'true');
	box.setAttribute('aria-label', 'Pratinjau foto');
	img.className = 'lightbox__image';
	img.alt = '';

	[
		[closeBtn, 'lightbox__btn lightbox__close', 'Tutup', '\u00d7'],
		[prevBtn, 'lightbox__btn lightbox__prev', 'Foto sebelumnya', '\u2039'],
		[nextBtn, 'lightbox__btn lightbox__next', 'Foto berikutnya', '\u203a']
	].forEach(function (item) {
		item[0].type = 'button';
		item[0].className = item[1];
		item[0].setAttribute('aria-label', item[2]);
		item[0].textContent = item[3];
	});

	box.appendChild(img);
	box.appendChild(prevBtn);
	box.appendChild(nextBtn);
	box.appendChild(closeBtn);
	document.body.appendChild(box);

	function show(index) {
		current = (index + links.length) % links.length;
		var thumb = links[current].querySelector('img');
		img.src = links[current].getAttribute('href');
		img.alt = thumb ? thumb.alt : '';
	}

	function open(index) {
		lastFocus = document.activeElement;
		show(index);
		box.hidden = false;
		document.body.style.overflow = 'hidden';
		closeBtn.focus();
	}

	function close() {
		box.hidden = true;
		img.removeAttribute('src');
		document.body.style.overflow = '';
		if (lastFocus) {
			lastFocus.focus();
		}
	}

	links.forEach(function (link, index) {
		link.addEventListener('click', function (event) {
			event.preventDefault();
			open(index);
		});
	});

	closeBtn.addEventListener('click', close);
	prevBtn.addEventListener('click', function () { show(current - 1); });
	nextBtn.addEventListener('click', function () { show(current + 1); });

	box.addEventListener('click', function (event) {
		if (event.target === box) {
			close();
		}
	});

	document.addEventListener('keydown', function (event) {
		if (box.hidden) {
			return;
		}
		if (event.key === 'Escape') {
			close();
		} else if (event.key === 'ArrowLeft') {
			show(current - 1);
		} else if (event.key === 'ArrowRight') {
			show(current + 1);
		}
	});
})();
