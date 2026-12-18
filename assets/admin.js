(function ($) {
	'use strict';

	var activePreviewIndex = 0;

	function reindexRows() {
		$('#mbbItemsList .mbb-item-row').each(function (idx) {
			var $row = $(this);
			$row.attr('data-index', idx);
			$row.find('[name]').each(function () {
				var name = $(this).attr('name');
				if (name) {
					$(this).attr('name', name.replace(/\[items\]\[[^\]]+\]/, '[items][' + idx + ']'));
				}
			});
		});
	}

	function sanitizePreviewSvg(raw) {
		if (!raw) {
			return '';
		}
		var doc = new DOMParser().parseFromString(raw, 'text/html');
		var svg = doc.body.querySelector('svg');
		if (!svg) {
			return '';
		}
		svg.querySelectorAll('script, foreignObject').forEach(function (el) {
			el.remove();
		});
		svg.querySelectorAll('*').forEach(function (el) {
			Array.prototype.slice.call(el.attributes).forEach(function (attr) {
				if (/^on/i.test(attr.name)) {
					el.removeAttribute(attr.name);
				}
			});
		});
		Array.prototype.slice.call(svg.attributes).forEach(function (attr) {
			if (/^on/i.test(attr.name)) {
				svg.removeAttribute(attr.name);
			}
		});
		return svg.outerHTML;
	}

	function updateItemMeta($row) {
		var type = $row.find('.mbb-item-type-select').val();
		var $meta = $row.find('.mbb-item-meta');
		if (!$meta.length) {
			return;
		}
		if (type === 'home') {
			$meta.attr('dir', 'rtl').text('صفحه اصلی (خودکار)');
		} else if (type === 'search') {
			$meta.attr('dir', 'rtl').text('پنجره جستجو');
		} else {
			var url = $.trim($row.find('.mbb-item-url-input').val()) || '/';
			$meta.attr('dir', 'ltr').text(url);
		}
	}

	function syncToggleAllButton() {
		var btn = document.getElementById('mbbToggleAllItems');
		var list = document.getElementById('mbbItemsList');
		if (!btn || !list) {
			return;
		}
		var items = list.querySelectorAll('.mbb-item-details');
		var allOpen = items.length > 0 && Array.prototype.every.call(items, function (details) {
			return details.open;
		});
		btn.setAttribute('aria-expanded', allOpen ? 'true' : 'false');
	}

	function toggleAllItems(listEl, btnEl) {
		if (!listEl || !btnEl) {
			return;
		}
		var expand = btnEl.getAttribute('aria-expanded') !== 'true';
		var items = listEl.querySelectorAll('.mbb-item-details');
		Array.prototype.forEach.call(items, function (details) {
			details.open = expand;
		});
		syncToggleAllButton();
	}

	function clampInt(val, min, max, fallback) {
		var n = parseInt(val, 10);
		if (isNaN(n)) {
			return fallback;
		}
		return Math.max(min, Math.min(max, n));
	}

	function renderLivePreview() {
		var $nav = $('#mbbPreviewNav');
		var $wrap = $('#mbbPreviewWrap');
		var $scroll = $('#mbbPreviewScroll');
		if (!$nav.length) {
			return;
		}

		var enabled = $('#mbb_enabled').is(':checked');
		$wrap.toggle(enabled);
		if (!enabled) {
			return;
		}

		var bgColor = $('#mbb_bg_color').val() || '#FFFFFF';
		var borderColor = $('#mbb_border_color').val() || '#E2E8F0';
		var textColor = $('#mbb_text_color').val() || '#334155';
		var activeColor = $('#mbb_active_color').val() || '#FFFFFF';
		var activeBgColor = $('#mbb_active_bg_color').val() || '#2563EB';
		var scrollBgColor = $('#mbb_scroll_bg_color').val() || '#FFFFFF';
		var scrollIconColor = $('#mbb_scroll_icon_color').val() || '#334155';

		var fontSize = clampInt($('#mbb_font_size').val(), 9, 22, 11);
		var iconSize = clampInt($('#mbb_icon_size').val(), 14, 40, 21);
		var barHeight = clampInt($('#mbb_bar_height').val(), 48, 96, 62);
		var borderRadius = clampInt($('#mbb_border_radius').val(), 0, 32, 18);
		var showScroll = $('#mbb_show_scroll_top').is(':checked');

		$scroll.toggle(showScroll).css({
			backgroundColor: scrollBgColor,
			borderColor: borderColor,
			color: scrollIconColor
		});

		$nav.css({
			backgroundColor: bgColor,
			borderColor: borderColor,
			height: barHeight + 'px',
			borderRadius: borderRadius + 'px'
		});

		var $rows = $('#mbbItemsList .mbb-item-row');
		if (activePreviewIndex >= $rows.length) {
			activePreviewIndex = Math.max(0, $rows.length - 1);
		}

		$nav.empty();
		var itemRadius = Math.max(0, borderRadius - 6);

		$rows.each(function (idx) {
			var $row = $(this);
			var label = $.trim($row.find('.mbb-item-label-input').val()) || 'گزینه';
			var svgHtml = sanitizePreviewSvg($row.find('.mbb-svg-textarea').val());
			var isActive = idx === activePreviewIndex;

			var $btn = $('<button type="button" class="mbb-preview-item"></button>');
			$btn.attr('data-preview-index', idx);
			$btn.css({
				fontSize: fontSize + 'px',
				borderRadius: itemRadius + 'px',
				color: isActive ? activeColor : textColor,
				backgroundColor: isActive ? activeBgColor : 'transparent'
			});

			if (svgHtml) {
				var $svg = $(svgHtml).css({
					width: iconSize + 'px',
					height: iconSize + 'px'
				});
				$btn.append($svg);
			}

			$btn.append($('<span></span>').text(label));
			$nav.append($btn);
		});
	}

	$(function () {
		$('.mbb-color-field').wpColorPicker({
			change: function (event, ui) {
				if (ui && ui.color) {
					$(event.target).val(ui.color.toString());
				}
				renderLivePreview();
			},
			clear: function () {
				setTimeout(renderLivePreview, 20);
			}
		});

		var $list = $('#mbbItemsList');
		var templateHtml = $('#mbbItemTemplate').html() || '';

		// Default active highlight on home item if present
		$list.find('.mbb-item-row').each(function (idx) {
			if ($(this).find('.mbb-item-type-select').val() === 'home') {
				activePreviewIndex = idx;
				return false;
			}
		});

		$('#mbbAddItem').on('click', function () {
			if (!templateHtml) {
				return;
			}
			var nextIndex = $list.find('.mbb-item-row').length;
			var html = templateHtml.replace(/__INDEX__/g, String(nextIndex));
			var $newRow = $(html);
			$newRow.find('.mbb-item-details').prop('open', true);
			$list.append($newRow);
			reindexRows();
			syncToggleAllButton();
			renderLivePreview();
			$newRow.find('.mbb-item-label-input').trigger('focus');
		});

		$list.on('click', '.mbb-remove-item', function () {
			$(this).closest('.mbb-item-row').remove();
			reindexRows();
			syncToggleAllButton();
			renderLivePreview();
		});

		$list.on('click', '.mbb-move-up', function () {
			var $row = $(this).closest('.mbb-item-row');
			var $prev = $row.prev('.mbb-item-row');
			if ($prev.length) {
				$row.insertBefore($prev);
				reindexRows();
				renderLivePreview();
			}
		});

		$list.on('click', '.mbb-move-down', function () {
			var $row = $(this).closest('.mbb-item-row');
			var $next = $row.next('.mbb-item-row');
			if ($next.length) {
				$row.insertAfter($next);
				reindexRows();
				renderLivePreview();
			}
		});

		$list.on('change', '.mbb-item-type-select', function () {
			var $row = $(this).closest('.mbb-item-row');
			var hideUrl = $(this).val() !== 'link';
			$row.find('.mbb-url-field').toggleClass('is-hidden', hideUrl);
			updateItemMeta($row);
			renderLivePreview();
		});

		$list.on('input', '.mbb-item-url-input', function () {
			updateItemMeta($(this).closest('.mbb-item-row'));
		});

		$list.on('input', '.mbb-item-label-input', function () {
			var val = $.trim($(this).val());
			$(this).closest('.mbb-item-row').find('.mbb-item-heading').text(val || 'گزینه جدید');
			renderLivePreview();
		});

		$list.on('input', '.mbb-svg-textarea', function () {
			var preview = sanitizePreviewSvg($(this).val());
			$(this).closest('.mbb-item-row').find('.mbb-svg-preview').html(preview);
			renderLivePreview();
		});

		document.addEventListener('command', function (event) {
			if (event.command !== '--toggle-all' || !event.target || event.target.id !== 'mbbItemsList') {
				return;
			}
			toggleAllItems(event.target, event.source);
		}, { capture: true });

		if (!Object.hasOwn(HTMLButtonElement.prototype, 'commandForElement')) {
			$('#mbbToggleAllItems').on('click', function () {
				toggleAllItems(document.getElementById('mbbItemsList'), this);
			});
		}

		document.addEventListener('toggle', function (event) {
			if (event.target && event.target.matches && event.target.matches('#mbbItemsList .mbb-item-details')) {
				syncToggleAllButton();
			}
		}, { capture: true });

		$('#mbbSettingsForm').on('input change', '.mbb-live-input, .mbb-color-field, #mbb_enabled, #mbb_show_scroll_top', renderLivePreview);

		$('#mbbPreviewNav').on('click', '.mbb-preview-item', function () {
			activePreviewIndex = parseInt($(this).attr('data-preview-index'), 10) || 0;
			renderLivePreview();
		});

		syncToggleAllButton();
		renderLivePreview();
	});
})(jQuery);
