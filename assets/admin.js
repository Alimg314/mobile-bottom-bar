(function ($) {
	'use strict';

	var activePreviewIndex = 0;
	var currentDevice = '390';
	var deviceLabels = {
		'360': '360 × 780 px',
		'390': '390 × 844 px',
		'768': '768 × 1024 px'
	};

	function getActiveList() {
		var $active = $('.mbb-lang-panel.is-active');
		if ($active.length) {
			return $active;
		}
		return $('#mbbItemsList');
	}

	function reindexRows($list) {
		var $target = $list && $list.length ? $list : getActiveList();
		var prefix = $target.attr('data-name-prefix') || 'mbb_settings[items]';
		$target.find('.mbb-item-row').each(function (idx) {
			var $row = $(this);
			$row.attr('data-index', idx);
			$row.find('[name]').each(function () {
				var name = $(this).attr('name');
				if (name) {
					var fieldMatch = name.match(/\[(label|type|url|svg)\]$/);
					if (fieldMatch) {
						$(this).attr('name', prefix + '[' + idx + '][' + fieldMatch[1] + ']');
					}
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

	function clampInt(val, min, max, fallback) {
		var n = parseInt(val, 10);
		if (isNaN(n)) {
			return fallback;
		}
		return Math.max(min, Math.min(max, n));
	}

	function hexToRgba(hex, alpha) {
		var clean = String(hex || '#0F172A').trim().replace(/^#/, '');
		if (clean.length === 3) {
			clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
		}
		if (!/^[0-9a-fA-F]{6}$/.test(clean)) {
			clean = '0F172A';
		}
		var r = parseInt(clean.slice(0, 2), 16);
		var g = parseInt(clean.slice(2, 4), 16);
		var b = parseInt(clean.slice(4, 6), 16);
		var a = Math.max(0, Math.min(1, alpha));
		return 'rgba(' + r + ', ' + g + ', ' + b + ', ' + Number(a.toFixed(2)) + ')';
	}

	function fluidValue(base, vwRatio, minMult, maxMult, deviceWidth) {
		var min = base * minMult;
		var max = base * maxMult;
		var preferred = base * 0.72 + (vwRatio * deviceWidth / 100);
		return Math.round(Math.max(min, Math.min(max, preferred)) * 10) / 10;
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
		var listEl = getActiveList().get(0);
		if (!btn || !listEl) {
			return;
		}
		var items = listEl.querySelectorAll('.mbb-item-details');
		var allOpen = items.length > 0 && Array.prototype.every.call(items, function (details) {
			return details.open;
		});
		btn.setAttribute('aria-expanded', allOpen ? 'true' : 'false');
	}

	function toggleAllItems() {
		var btn = document.getElementById('mbbToggleAllItems');
		var listEl = getActiveList().get(0);
		if (!btn || !listEl) {
			return;
		}
		var expand = btn.getAttribute('aria-expanded') !== 'true';
		var items = listEl.querySelectorAll('.mbb-item-details');
		Array.prototype.forEach.call(items, function (details) {
			details.open = expand;
		});
		syncToggleAllButton();
	}

	function syncActiveStyleUI() {
		var style = $('.mbb-active-style-radio:checked').val() || 'filled';
		$('.mbb-style-option').each(function () {
			var checked = $(this).find('.mbb-active-style-radio').is(':checked');
			$(this).toggleClass('is-selected', checked);
		});
		$('.mbb-active-bg-wrap').toggleClass('is-dimmed', style !== 'filled');
		return style;
	}

	function renderLivePreview() {
		var $nav = $('#mbbPreviewNav');
		var $wrap = $('#mbbPreviewWrap');
		var $scroll = $('#mbbPreviewScroll');
		var $viewport = $('#mbbPhoneViewport');
		if (!$nav.length) {
			return;
		}

		var enabled = $('#mbb_enabled').is(':checked');
		$wrap.toggle(enabled);

		var shadowOpacity = clampInt($('#mbb_shadow_opacity').val(), 0, 40, 12);
		$('#mbbShadowOpacityVal').text(shadowOpacity + '%');

		var activeStyle = syncActiveStyleUI();
		if (!enabled) {
			return;
		}

		var $activeList = getActiveList();
		var dir = $activeList.attr('data-dir') || 'rtl';
		$viewport.attr('dir', dir);
		$wrap.attr('dir', dir);

		var bgColor = $('#mbb_bg_color').val() || '#FFFFFF';
		var borderColor = $('#mbb_border_color').val() || '#E2E8F0';
		var textColor = $('#mbb_text_color').val() || '#334155';
		var activeColor = $('#mbb_active_color').val() || '#FFFFFF';
		var activeBgColor = $('#mbb_active_bg_color').val() || '#2563EB';
		var shadowColor = $('#mbb_shadow_color').val() || '#0F172A';
		var scrollBgColor = $('#mbb_scroll_bg_color').val() || '#FFFFFF';
		var scrollIconColor = $('#mbb_scroll_icon_color').val() || '#334155';

		var baseFontSize = clampInt($('#mbb_font_size').val(), 9, 22, 11);
		var baseIconSize = clampInt($('#mbb_icon_size').val(), 14, 40, 21);
		var baseBarHeight = clampInt($('#mbb_bar_height').val(), 48, 96, 62);
		var borderRadius = clampInt($('#mbb_border_radius').val(), 0, 32, 18);
		var showScroll = $('#mbb_show_scroll_top').is(':checked');

		var tabletWidth = clampInt($('#mbb_tablet_max_width').val(), 360, 900, 560);
		var tabletHeight = clampInt($('#mbb_tablet_bar_height').val(), 48, 96, 62);
		var tabletFont = clampInt($('#mbb_tablet_font_size').val(), 9, 22, 11);
		var tabletPadX = clampInt($('#mbb_tablet_padding_x').val(), 4, 32, 12);

		var isTablet = currentDevice === '768';
		var devWidth = parseInt(currentDevice, 10) || 390;

		var effFont = isTablet ? tabletFont : fluidValue(baseFontSize, 0.8, 0.85, 1.08, devWidth);
		var effIcon = isTablet ? baseIconSize : fluidValue(baseIconSize, 1.5, 0.82, 1.1, devWidth);
		var effHeight = isTablet ? tabletHeight : Math.round(Math.max(baseBarHeight * 0.9, Math.min(baseBarHeight * 1.08, baseBarHeight * 0.82 + (2.8 * devWidth / 100))));
		var effPadX = isTablet ? tabletPadX : (devWidth < 360 ? 3 : 6);

		if (isTablet) {
			$wrap.css({ width: Math.min(tabletWidth, 728) + 'px' });
		} else {
			$wrap.css({ width: '' });
		}

		var alpha = shadowOpacity / 100;
		var navShadow = shadowOpacity > 0 ? '0 6px 20px ' + hexToRgba(shadowColor, alpha) : 'none';
		var scrollShadow = shadowOpacity > 0 ? '0 -4px 12px ' + hexToRgba(shadowColor, alpha * 0.67) : 'none';

		$scroll.toggle(showScroll).css({
			backgroundColor: scrollBgColor,
			borderColor: borderColor,
			color: scrollIconColor,
			boxShadow: scrollShadow
		});

		$nav.attr('class', 'mbb-preview-nav mbb-style-' + activeStyle);
		$nav.get(0).style.setProperty('--mbb-p-active', activeColor);
		$nav.css({
			backgroundColor: bgColor,
			borderColor: borderColor,
			height: effHeight + 'px',
			borderRadius: borderRadius + 'px',
			boxShadow: navShadow,
			paddingLeft: effPadX + 'px',
			paddingRight: effPadX + 'px'
		});

		var $rows = $activeList.find('.mbb-item-row');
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

			var itemColor = textColor;
			var itemBg = 'transparent';
			var itemShadow = 'none';
			var iconColor = 'inherit';

			if (isActive) {
				if (activeStyle === 'filled') {
					itemColor = activeColor;
					itemBg = activeBgColor;
				} else if (activeStyle === 'icon_only') {
					itemColor = textColor;
					iconColor = activeColor;
				} else if (activeStyle === 'outline') {
					itemColor = activeColor;
					itemShadow = 'inset 0 0 0 1.5px ' + activeColor;
				} else {
					itemColor = activeColor;
				}
			}

			var $btn = $('<button type="button" class="mbb-preview-item"></button>');
			$btn.attr('data-preview-index', idx);
			if (isActive) {
				$btn.addClass('is-active');
			}
			$btn.css({
				fontSize: effFont + 'px',
				borderRadius: itemRadius + 'px',
				color: itemColor,
				backgroundColor: itemBg,
				boxShadow: itemShadow
			});

			if (svgHtml) {
				var $svg = $(svgHtml).css({
					width: effIcon + 'px',
					height: effIcon + 'px',
					color: iconColor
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

		var templateHtml = $('#mbbItemTemplate').html() || '';

		function selectDefaultActiveItem() {
			activePreviewIndex = 0;
			getActiveList().find('.mbb-item-row').each(function (idx) {
				if ($(this).find('.mbb-item-type-select').val() === 'home') {
					activePreviewIndex = idx;
					return false;
				}
			});
		}

		selectDefaultActiveItem();

		// Device preview switcher (360 / 390 / 768)
		$('.mbb-device-btn').on('click', function () {
			var dev = String($(this).attr('data-device') || '390');
			currentDevice = dev;
			$('.mbb-device-btn').removeClass('is-active');
			$(this).addClass('is-active');
			$('.mbb-editor-preview').attr('data-device', dev);
			$('#mbbPreviewSizeBadge').text(deviceLabels[dev] || '390 × 844 px');
			renderLivePreview();
		});

		// Multilingual tabs switcher
		$('.mbb-lang-tab').on('click', function () {
			var lang = $(this).attr('data-lang');
			var defaultLang = $('.mbb-lang-tabs').attr('data-default-lang') || '';
			$('.mbb-lang-tab').removeClass('is-active').attr('aria-selected', 'false');
			$(this).addClass('is-active').attr('aria-selected', 'true');

			$('.mbb-lang-panel').removeClass('is-active').attr('hidden', true);
			var $targetPanel = $('.mbb-lang-panel[data-lang="' + lang + '"]');
			$targetPanel.addClass('is-active').removeAttr('hidden');

			$('#mbbCopyDefaultLang').toggle(lang !== defaultLang);
			selectDefaultActiveItem();
			syncToggleAllButton();
			renderLivePreview();
		});

		// Copy default language items into current language panel
		$('#mbbCopyDefaultLang').on('click', function () {
			var defaultLang = $('#mbbLangPanels').attr('data-default-lang');
			var $source = $('.mbb-lang-panel[data-lang="' + defaultLang + '"]');
			var $dest = getActiveList();
			if (!$source.length || !$dest.length || $source[0] === $dest[0]) {
				return;
			}
			var cloned = $source.find('.mbb-item-row').clone();
			$dest.empty().append(cloned);
			reindexRows($dest);
			selectDefaultActiveItem();
			syncToggleAllButton();
			renderLivePreview();
		});

		// Add item to currently active list
		$('#mbbAddItem').on('click', function () {
			if (!templateHtml) {
				return;
			}
			var $list = getActiveList();
			var prefix = $list.attr('data-name-prefix') || 'mbb_settings[items]';
			var nextIndex = $list.find('.mbb-item-row').length;
			var html = templateHtml
				.replace(/__PREFIX__/g, prefix)
				.replace(/__INDEX__/g, String(nextIndex));
			var $newRow = $(html);
			$newRow.find('.mbb-item-details').prop('open', true);
			$list.append($newRow);
			reindexRows($list);
			syncToggleAllButton();
			renderLivePreview();
			$newRow.find('.mbb-item-label-input').trigger('focus');
		});

		$('#mbbToggleAllItems').on('click', toggleAllItems);

		$(document).on('click', '.mbb-lang-panel .mbb-remove-item', function () {
			var $list = $(this).closest('.mbb-lang-panel');
			$(this).closest('.mbb-item-row').remove();
			reindexRows($list);
			syncToggleAllButton();
			renderLivePreview();
		});

		$(document).on('click', '.mbb-lang-panel .mbb-move-up', function () {
			var $row = $(this).closest('.mbb-item-row');
			var $list = $row.closest('.mbb-lang-panel');
			var $prev = $row.prev('.mbb-item-row');
			if ($prev.length) {
				$row.insertBefore($prev);
				reindexRows($list);
				renderLivePreview();
			}
		});

		$(document).on('click', '.mbb-lang-panel .mbb-move-down', function () {
			var $row = $(this).closest('.mbb-item-row');
			var $list = $row.closest('.mbb-lang-panel');
			var $next = $row.next('.mbb-item-row');
			if ($next.length) {
				$row.insertAfter($next);
				reindexRows($list);
				renderLivePreview();
			}
		});

		$(document).on('change', '.mbb-lang-panel .mbb-item-type-select', function () {
			var $row = $(this).closest('.mbb-item-row');
			var hideUrl = $(this).val() !== 'link';
			$row.find('.mbb-url-field').toggleClass('is-hidden', hideUrl);
			updateItemMeta($row);
			renderLivePreview();
		});

		$(document).on('input', '.mbb-lang-panel .mbb-item-url-input', function () {
			updateItemMeta($(this).closest('.mbb-item-row'));
		});

		$(document).on('input', '.mbb-lang-panel .mbb-item-label-input', function () {
			var val = $.trim($(this).val());
			$(this).closest('.mbb-item-row').find('.mbb-item-heading').text(val || 'گزینه جدید');
			renderLivePreview();
		});

		$(document).on('input', '.mbb-lang-panel .mbb-svg-textarea', function () {
			var preview = sanitizePreviewSvg($(this).val());
			$(this).closest('.mbb-item-row').find('.mbb-svg-preview').html(preview);
			renderLivePreview();
		});

		document.addEventListener('toggle', function (event) {
			if (event.target && event.target.matches && event.target.matches('.mbb-lang-panel .mbb-item-details')) {
				syncToggleAllButton();
			}
		}, { capture: true });

		$('#mbbSettingsForm').on('input change', '.mbb-live-input, .mbb-color-field, .mbb-active-style-radio, #mbb_enabled, #mbb_show_scroll_top', renderLivePreview);

		$('#mbbPreviewNav').on('click', '.mbb-preview-item', function () {
			activePreviewIndex = parseInt($(this).attr('data-preview-index'), 10) || 0;
			renderLivePreview();
		});

		syncToggleAllButton();
		renderLivePreview();
	});
})(jQuery);
