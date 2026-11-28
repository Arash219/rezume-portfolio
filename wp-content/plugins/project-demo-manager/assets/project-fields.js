(function ($) {
	'use strict';

	var galleryFrame;
	var sliderImageFrame;
	var sliderVideoFrame;
	var mobileImageFrame;

	function getGalleryIds() {
		var ids = [];
		$('#pdm-gallery-list input[name="pdm_project_gallery[]"]').each(function () {
			var id = parseInt($(this).val(), 10);
			if (id > 0) {
				ids.push(id);
			}
		});
		return ids;
	}

	function addGalleryItem(attachment) {
		var id = parseInt(attachment.id, 10);
		if (!id || getGalleryIds().indexOf(id) !== -1) {
			return;
		}

		var thumb =
			(attachment.sizes && attachment.sizes.thumbnail && attachment.sizes.thumbnail.url) ||
			attachment.url ||
			'';

		var $item = $('<li class="pdm-gallery-item"></li>').attr('data-id', id);
		$('<input type="hidden" name="pdm_project_gallery[]" />').val(id).appendTo($item);
		$('<img alt="" />').attr('src', thumb).appendTo($item);
		$('<button type="button" class="button-link pdm-remove-gallery-item" aria-label="حذف"></button>')
			.text('×')
			.appendTo($item);

		$('#pdm-gallery-list').append($item);
	}

	function readSliderData() {
		var raw = $('#pdm_project_slider_json').val();
		if (!raw) {
			return [];
		}

		try {
			var parsed = JSON.parse(raw);
			return Array.isArray(parsed) ? parsed : [];
		} catch (e) {
			return [];
		}
	}

	function writeSliderData(data) {
		$('#pdm_project_slider_json').val(JSON.stringify(data));
	}

	function getSlidePreview(slide) {
		if (slide.type === 'image' && slide.id) {
			return wp.media.attachment(slide.id).fetch().then(function () {
				var attachment = wp.media.attachment(slide.id).toJSON();
				return (
					(attachment.sizes && attachment.sizes.thumbnail && attachment.sizes.thumbnail.url) ||
					attachment.url ||
					''
				);
			});
		}

		if (slide.type === 'video' && slide.id) {
			return wp.media.attachment(slide.id).fetch().then(function () {
				var attachment = wp.media.attachment(slide.id).toJSON();
				return (
					(attachment.image && attachment.image.src) ||
					(attachment.sizes && attachment.sizes.thumbnail && attachment.sizes.thumbnail.url) ||
					''
				);
			});
		}

		return $.Deferred().resolve('').promise();
	}

	function renderSliderList() {
		var data = readSliderData();
		var $list = $('#pdm-slider-list');
		$list.empty();

		data.forEach(function (slide, index) {
			var label = slide.type === 'video' ? 'ویدیو' : 'تصویر';
			if (slide.url) {
				label += ' (لینک)';
			}

			var $item = $('<li class="pdm-slider-item"></li>').attr('data-index', index);
			$('<span class="pdm-slider-handle" title="جابجایی"></span>').text('☰').appendTo($item);
			var $previewBox = $('<div class="pdm-slider-preview"></div>').appendTo($item);
			var $metaBox = $('<div class="pdm-slider-meta"></div>').appendTo($item);
			$('<strong></strong>').text(label).appendTo($metaBox);
			$('<button type="button" class="button-link pdm-remove-slider-item" aria-label="حذف"></button>')
				.text('×')
				.appendTo($item);

			$list.append($item);

			getSlidePreview(slide).then(function (preview) {
				$previewBox.empty();
				if (preview) {
					$('<img alt="" />').attr('src', preview).appendTo($previewBox);
				} else if (slide.url) {
					$('<span class="pdm-slider-url"></span>').text(String(slide.url)).appendTo($previewBox);
				} else {
					$('<span class="pdm-slider-empty"></span>').text('پیش‌نمایش').appendTo($previewBox);
				}
			});
		});
	}

	function pushSliderSlide(slide) {
		var data = readSliderData();
		data.push(slide);
		writeSliderData(data);
		renderSliderList();
	}

	$('#pdm_pick_mobile_image_btn').on('click', function (e) {
		e.preventDefault();

		if (mobileImageFrame) {
			mobileImageFrame.open();
			return;
		}

		mobileImageFrame = wp.media({
			title: 'انتخاب اسکرین‌شات نمای موبایل',
			button: { text: 'انتخاب تصویر' },
			multiple: false,
			library: { type: 'image' }
		});

		mobileImageFrame.on('select', function () {
			var attachment = mobileImageFrame.state().get('selection').first().toJSON();
			var id = parseInt(attachment.id, 10);
			if (!id) {
				return;
			}
			var thumb =
				(attachment.sizes && attachment.sizes.thumbnail && attachment.sizes.thumbnail.url) ||
				attachment.url ||
				'';

			$('#pdm_project_mobile_image').val(id);
			$('#pdm-mobile-image-preview')
				.empty()
				.append($('<img alt="" style="max-height:110px;border-radius:8px;border:1px solid #dcdcde;" />').attr('src', thumb));
			$('#pdm_clear_mobile_image_btn').show();
		});

		mobileImageFrame.open();
	});

	$('#pdm_clear_mobile_image_btn').on('click', function (e) {
		e.preventDefault();
		$('#pdm_project_mobile_image').val('');
		$('#pdm-mobile-image-preview').empty();
		$(this).hide();
	});

	$('#pdm_add_gallery_btn').on('click', function (e) {
		e.preventDefault();

		if (galleryFrame) {
			galleryFrame.open();
			return;
		}

		galleryFrame = wp.media({
			title: 'انتخاب تصاویر گالری',
			button: { text: 'افزودن به گالری' },
			multiple: true,
			library: { type: 'image' }
		});

		galleryFrame.on('select', function () {
			galleryFrame.state().get('selection').each(function (attachment) {
				addGalleryItem(attachment.toJSON());
			});
		});

		galleryFrame.open();
	});

	$('#pdm-gallery-list').on('click', '.pdm-remove-gallery-item', function (e) {
		e.preventDefault();
		$(this).closest('.pdm-gallery-item').remove();
	});

	$('#pdm_add_slider_image_btn').on('click', function (e) {
		e.preventDefault();

		if (sliderImageFrame) {
			sliderImageFrame.open();
			return;
		}

		sliderImageFrame = wp.media({
			title: 'انتخاب تصویر اسلایدر',
			button: { text: 'افزودن' },
			multiple: true,
			library: { type: 'image' }
		});

		sliderImageFrame.on('select', function () {
			sliderImageFrame.state().get('selection').each(function (attachment) {
				pushSliderSlide({
					type: 'image',
					id: parseInt(attachment.id, 10)
				});
			});
		});

		sliderImageFrame.open();
	});

	$('#pdm_add_slider_video_btn').on('click', function (e) {
		e.preventDefault();

		if (sliderVideoFrame) {
			sliderVideoFrame.open();
			return;
		}

		sliderVideoFrame = wp.media({
			title: 'انتخاب ویدیو از رسانه',
			button: { text: 'افزودن' },
			multiple: true,
			library: { type: 'video' }
		});

		sliderVideoFrame.on('select', function () {
			sliderVideoFrame.state().get('selection').each(function (attachment) {
				pushSliderSlide({
					type: 'video',
					id: parseInt(attachment.id, 10)
				});
			});
		});

		sliderVideoFrame.open();
	});

	$('#pdm_add_slider_video_url_btn').on('click', function (e) {
		e.preventDefault();
		var url = window.prompt('لینک ویدیو (آپارات یا یوتیوب با https://):', 'https://');
		if (!url) {
			return;
		}
		url = url.trim();
		if (!/^https?:\/\//i.test(url)) {
			return;
		}
		pushSliderSlide({
			type: 'video',
			url: url
		});
	});

	$('#pdm-slider-list').on('click', '.pdm-remove-slider-item', function (e) {
		e.preventDefault();
		var index = parseInt($(this).closest('.pdm-slider-item').attr('data-index'), 10);
		var data = readSliderData();
		data.splice(index, 1);
		writeSliderData(data);
		renderSliderList();
	});

	if ($('#pdm-slider-list').length) {
		$('#pdm-slider-list').sortable({
			handle: '.pdm-slider-handle',
			update: function () {
				var data = readSliderData();
				var sorted = [];

				$('#pdm-slider-list .pdm-slider-item').each(function () {
					var index = parseInt($(this).attr('data-index'), 10);
					if (data[index]) {
						sorted.push(data[index]);
					}
				});

				writeSliderData(sorted);
				renderSliderList();
			}
		});

		renderSliderList();
	}
})(jQuery);
