/**
 * Halaman admin "Slideshow Beranda" dan "Background Login".
 * Hanya dimuat di dua halaman itu (lihat inc/media-settings.php).
 */
(function ($) {
	'use strict';
	var T = window.smpMedia || {};

	/* ---------------- Slideshow Beranda ---------------- */
	var $list = $('#smp-slides');
	if ($list.length) {
		var $input = $('#smp-slides-input'), $empty = $('#smp-slides-empty'), $count = $('#smp-slides-count');
		var tpl = $.trim($('#smp-slide-tpl').html() || '');

		var sync = function () {
			var ids = [];
			$list.children('li').each(function (i) {
				ids.push($(this).attr('data-id'));
				$(this).find('.smp-slide-no').text(i + 1);
			});
			$input.val(ids.join(','));
			$count.text(ids.length);
			if (ids.length) { $empty.attr('hidden', 'hidden'); } else { $empty.removeAttr('hidden'); }
			$list.children('li').each(function (i) {
				$(this).find('.smp-slide-up').prop('disabled', i === 0);
				$(this).find('.smp-slide-down').prop('disabled', i === ids.length - 1);
			});
		};
		var has = function (id) { return $list.children('li[data-id="' + id + '"]').length > 0; };
		var add = function (a) {
			if (!a || !a.id || has(a.id)) { return; }
			var url = (a.sizes && (a.sizes.medium || a.sizes.thumbnail)) ? (a.sizes.medium || a.sizes.thumbnail).url : a.url;
			var $li = $(tpl);
			$li.attr('data-id', a.id);
			$li.find('.smp-slide-thumb').empty().append($('<img>').attr({ src: url, alt: '' }));
			$li.find('.smp-slide-name').text(a.title || a.filename || '');
			$list.append($li);
		};

		if ($.fn.sortable) {
			$list.sortable({ handle: '.smp-slide-handle', axis: 'y', tolerance: 'pointer', placeholder: 'smp-slide-ph', forcePlaceholderSize: true, update: sync });
		}
		$list.on('click', '.smp-slide-del', function (e) { e.preventDefault(); $(this).closest('li').remove(); sync(); });
		$list.on('click', '.smp-slide-up', function (e) {
			e.preventDefault();
			var $li = $(this).closest('li'), $p = $li.prev('li');
			if ($p.length) { $li.insertBefore($p); sync(); $li.find('.smp-slide-up:not(:disabled)').trigger('focus'); }
		});
		$list.on('click', '.smp-slide-down', function (e) {
			e.preventDefault();
			var $li = $(this).closest('li'), $n = $li.next('li');
			if ($n.length) { $li.insertAfter($n); sync(); $li.find('.smp-slide-down:not(:disabled)').trigger('focus'); }
		});

		/* Ganti: pilih satu foto pengganti, posisi urutan tetap sama */
		var rframe = null, $target = null;
		$list.on('click', '.smp-slide-replace', function (e) {
			e.preventDefault();
			$target = $(this).closest('li');
			if (!rframe) {
				rframe = wp.media({ title: T.pickOne, button: { text: T.useOne }, library: { type: 'image' }, multiple: false });
				rframe.on('select', function () {
					var a = rframe.state().get('selection').first().toJSON();
					if (!$target || !a || !a.id) { return; }
					if (String($target.attr('data-id')) !== String(a.id) && has(a.id)) {
						window.alert(T.dupe || 'Foto itu sudah ada di slideshow.');
						return;
					}
					var url = (a.sizes && (a.sizes.medium || a.sizes.thumbnail)) ? (a.sizes.medium || a.sizes.thumbnail).url : a.url;
					$target.attr('data-id', a.id);
					$target.find('.smp-slide-thumb').empty().append($('<img>').attr({ src: url, alt: '' }));
					$target.find('.smp-slide-name').text(a.title || a.filename || '');
					sync();
				});
			}
			rframe.open();
		});

		var frame = null;
		$('#smp-slides-add').on('click', function (e) {
			e.preventDefault();
			if (!frame) {
				frame = wp.media({ title: T.pickSlides, button: { text: T.addSlides }, library: { type: 'image' }, multiple: 'add' });
				frame.on('select', function () {
					frame.state().get('selection').each(function (m) { add(m.toJSON()); });
					sync();
				});
			}
			frame.open();
		});
		sync();
	}

	/* ---------------- Background Login ---------------- */
	var $pick = $('#smp-login-pick');
	if ($pick.length) {
		var $val = $('#smp-login-input'), $prev = $('#smp-login-prev'), $clear = $('#smp-login-clear');
		var lf = null;
		$pick.on('click', function (e) {
			e.preventDefault();
			if (!lf) {
				lf = wp.media({ title: T.pickLogin, button: { text: T.useLogin }, library: { type: 'image' }, multiple: false });
				lf.on('select', function () {
					var a = lf.state().get('selection').first().toJSON();
					var url = (a.sizes && a.sizes.large) ? a.sizes.large.url : a.url;
					$val.val(a.id);
					$prev.empty().append($('<img>').attr({ src: url, alt: '' }));
					$pick.text('Ganti foto');
					$clear.removeAttr('hidden');
				});
			}
			lf.open();
		});
		$clear.on('click', function (e) {
			e.preventDefault();
			$val.val('');
			$prev.empty().append($('<span class="smp-login-none">').text(T.noImage + ' Halaman login memakai latar hijau bawaan.'));
			$pick.text('Pilih foto');
			$clear.attr('hidden', 'hidden');
		});
	}
})(jQuery);
