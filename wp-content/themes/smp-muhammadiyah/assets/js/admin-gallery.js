(function ($) {
	'use strict';

	var $list = $('#smp-gallery-list');
	var $input = $('#smp-gallery-ids');
	var frame;

	if (!$list.length || !$input.length) {
		return;
	}

	function sync() {
		var ids = $list.children('li').map(function () {
			return $(this).attr('data-id');
		}).get();
		$input.val(ids.join(','));
	}

	function addItem(attachment) {
		if ($list.children('li[data-id="' + attachment.id + '"]').length) {
			return;
		}

		var sizes = attachment.sizes || {};
		var url = (sizes.thumbnail && sizes.thumbnail.url) || attachment.url;
		var $item = $('<li></li>').attr('data-id', attachment.id);
		var $img = $('<img>').attr({ src: url, alt: '' });
		var $btn = $('<button type="button" class="smp-gallery-remove" aria-label="Hapus foto">&times;</button>');

		$item.append($img, $btn);
		$list.append($item);
	}

	$list.sortable({
		placeholder: 'smp-gallery-placeholder',
		update: sync
	});

	$list.on('click', '.smp-gallery-remove', function () {
		$(this).closest('li').remove();
		sync();
	});

	$('#smp-gallery-add').on('click', function () {
		if (!frame) {
			frame = wp.media({
				title: 'Pilih foto galeri',
				button: { text: 'Tambahkan ke galeri' },
				library: { type: 'image' },
				multiple: 'add'
			});

			frame.on('select', function () {
				frame.state().get('selection').each(function (attachment) {
					addItem(attachment.toJSON());
				});
				sync();
			});
		}

		frame.open();
	});
})(jQuery);
