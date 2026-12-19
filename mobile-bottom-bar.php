<?php
/**
 * Plugin Name:       نوار پایین موبایل (Mobile Bottom Bar)
 * Plugin URI:        https://github.com/Alimg314/mobile-bottom-bar
 * Description:       افزونه وردپرس برای ساخت و کنترل ساده‌تر نوار منوی پایین در موبایل با پیش‌نمایش زنده چنداندازه (۳۶۰، ۳۹۰ و ۷۶۸ پیکسل)، ۶ استایل گزینه فعال، پشتیبانی چندزبانگی (WPML/Polylang)، تنظیمات تبلت و سایه، ویرایشگر جمع‌شونده گزینه‌ها و دریافت خودکار آپدیت از گیت‌هاب.
 * Version:           1.3.1
 * Requires at least: 6.0
 * Tested up to:      6.7
 * Requires PHP:      7.4
 * Author:            علی مقیسه
 * Author URI:        https://amoghise.ir
 * Update URI:        https://github.com/Alimg314/mobile-bottom-bar
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       mobile-bottom-bar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MBB_VERSION', '1.3.1' );
define( 'MBB_MIN_PHP', '7.4' );
define( 'MBB_MIN_WP', '6.0' );
define( 'MBB_TESTED_WP', '6.7' );
define( 'MBB_GITHUB_REPO', 'Alimg314/mobile-bottom-bar' );
define( 'MBB_OPTION_KEY', 'mbb_settings' );
define( 'MBB_PLUGIN_FILE', __FILE__ );
define( 'MBB_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MBB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Return default minimalist line-art SVG icons.
 *
 * @return array<string, string>
 */
function mbb_get_default_icons() {
	return array(
		'home'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>',
		'blog'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><line x1="10" y1="9" x2="8" y2="9"></line></svg>',
		'about'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>',
		'contact' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>',
		'search'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
	);
}

/**
 * Return available active item style definitions.
 *
 * @return array<string, array<string, string>>
 */
function mbb_get_active_styles() {
	return array(
		'filled'     => array(
			'label' => 'کادر رنگی پر (پیش‌فرض)',
			'desc'  => 'یک مربع/کپسول رنگی دور گزینه فعال قرار می‌گیرد.',
		),
		'color_only' => array(
			'label' => 'شفاف — تغییر رنگ آیکون و متن',
			'desc'  => 'بدون پس‌زمینه؛ آیکون و متن گزینه فعال رنگ می‌گیرند.',
		),
		'icon_only'  => array(
			'label' => 'شفاف — فقط تغییر رنگ آیکون',
			'desc'  => 'بدون پس‌زمینه؛ صرفاً آیکون SVG رنگ فعال می‌گیرد.',
		),
		'outline'    => array(
			'label' => 'کادر توخالی با حاشیه رنگی',
			'desc'  => 'پس‌زمینه شفاف با یک حاشیه رنگی ظریف دور گزینه فعال.',
		),
		'top_line'   => array(
			'label' => 'خط نشانگر بالا',
			'desc'  => 'یک خط کوچک رنگی بالای گزینه فعال نمایش داده می‌شود.',
		),
		'bottom_dot' => array(
			'label' => 'نقطه نشانگر پایین',
			'desc'  => 'یک نقطه رنگی ظریف زیر عنوان گزینه فعال قرار می‌گیرد.',
		),
	);
}

/**
 * Convert a hex color and alpha (0..1) into an rgba() CSS string.
 *
 * @param string $hex   Hex color string (#RGB or #RRGGBB).
 * @param float  $alpha Opacity between 0 and 1.
 * @return string
 */
function mbb_hex_to_rgba( $hex, $alpha ) {
	$hex   = ltrim( trim( (string) $hex ), '#' );
	$alpha = max( 0.0, min( 1.0, (float) $alpha ) );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		$hex = '0F172A';
	}

	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );

	return sprintf( 'rgba(%d, %d, %d, %s)', $r, $g, $b, rtrim( rtrim( sprintf( '%.2f', $alpha ), '0' ), '.' ) );
}

/**
 * Detect active multilingual plugins (WPML or Polylang) and return normalized language metadata.
 *
 * @return array<string, mixed>
 */
function mbb_get_multilingual_info() {
	$rtl_codes = array( 'fa', 'ar', 'he', 'ur', 'ps', 'ku', 'dv', 'yi', 'ckb' );
	$info      = array(
		'active'       => false,
		'provider'     => 'none',
		'default_lang' => '',
		'current_lang' => '',
		'languages'    => array(),
	);

	if ( has_filter( 'wpml_active_languages' ) ) {
		$wpml_langs = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
		if ( is_array( $wpml_langs ) && count( $wpml_langs ) >= 2 ) {
			$default_lang = (string) apply_filters( 'wpml_default_language', '' );
			$current_lang = (string) apply_filters( 'wpml_current_language', $default_lang );
			$languages    = array();

			foreach ( $wpml_langs as $code => $lang_data ) {
				$clean_code = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $code );
				if ( '' === $clean_code ) {
					continue;
				}
				$base_code = strtolower( strtok( $clean_code, '-_' ) );
				$name      = (string) ( $lang_data['native_name'] ?? $lang_data['translated_name'] ?? strtoupper( $clean_code ) );
				$lang_url  = (string) ( $lang_data['url'] ?? apply_filters( 'wpml_home_url', home_url( '/' ), $clean_code ) );
				$is_rtl    = ! empty( $lang_data['rtl'] ) || in_array( $base_code, $rtl_codes, true );

				$languages[ $clean_code ] = array(
					'code'     => $clean_code,
					'name'     => $name,
					'dir'      => $is_rtl ? 'rtl' : 'ltr',
					'home_url' => esc_url_raw( $lang_url ),
				);
			}

			if ( count( $languages ) >= 2 ) {
				$info['active']       = true;
				$info['provider']     = 'wpml';
				$info['default_lang'] = isset( $languages[ $default_lang ] ) ? $default_lang : (string) array_key_first( $languages );
				$info['current_lang'] = isset( $languages[ $current_lang ] ) ? $current_lang : $info['default_lang'];
				$info['languages']    = $languages;
				return $info;
			}
		}
	}

	if ( function_exists( 'pll_languages_list' ) ) {
		$pll_slugs = pll_languages_list( array( 'fields' => 'slug' ) );
		if ( is_array( $pll_slugs ) && count( $pll_slugs ) >= 2 ) {
			$default_lang = function_exists( 'pll_default_language' ) ? (string) pll_default_language( 'slug' ) : (string) $pll_slugs[0];
			$current_lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language( 'slug' ) : $default_lang;
			$pll_names    = pll_languages_list( array( 'fields' => 'name' ) );
			$languages    = array();

			foreach ( $pll_slugs as $idx => $slug ) {
				$clean_code = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $slug );
				if ( '' === $clean_code ) {
					continue;
				}
				$base_code = strtolower( strtok( $clean_code, '-_' ) );
				$lang_url  = function_exists( 'pll_home_url' ) ? (string) pll_home_url( $clean_code ) : home_url( '/' );
				$is_rtl    = in_array( $base_code, $rtl_codes, true );

				$languages[ $clean_code ] = array(
					'code'     => $clean_code,
					'name'     => (string) ( $pll_names[ $idx ] ?? strtoupper( $clean_code ) ),
					'dir'      => $is_rtl ? 'rtl' : 'ltr',
					'home_url' => esc_url_raw( $lang_url ),
				);
			}

			if ( count( $languages ) >= 2 ) {
				$info['active']       = true;
				$info['provider']     = 'polylang';
				$info['default_lang'] = isset( $languages[ $default_lang ] ) ? $default_lang : (string) array_key_first( $languages );
				$info['current_lang'] = isset( $languages[ $current_lang ] ) ? $current_lang : $info['default_lang'];
				$info['languages']    = $languages;
				return $info;
			}
		}
	}

	return $info;
}

/**
 * Return localized UI strings for the frontend bar and search modal.
 *
 * @param string $lang_code Active language code (e.g. fa, en, ar, tr, ru).
 * @return array<string, string>
 */
function mbb_get_ui_strings( $lang_code = '' ) {
	if ( '' === $lang_code ) {
		$lang_code = get_locale();
	}

	$base = strtolower( strtok( (string) $lang_code, '-_' ) );

	$catalog = array(
		'en' => array(
			'scrollTop'         => 'Back to top',
			'navLabel'          => 'Mobile quick navigation',
			'searchTitleFmt'    => 'Search %s',
			'searchClose'       => 'Close search',
			'searchPlaceholder' => 'Type to search...',
			'searchSubmit'      => 'Search',
			'noResults'         => 'No results found.',
			'searching'         => 'Searching...',
			'error'             => 'Could not fetch results. Press search.',
		),
		'ar' => array(
			'scrollTop'         => 'العودة إلى الأعلى',
			'navLabel'          => 'قائمة التنقل السريع للهاتف',
			'searchTitleFmt'    => 'البحث في %s',
			'searchClose'       => 'إغلاق البحث',
			'searchPlaceholder' => 'اكتب عبارة البحث...',
			'searchSubmit'      => 'بحث',
			'noResults'         => 'لم يتم العثور على نتائج.',
			'searching'         => 'جارٍ البحث...',
			'error'             => 'حدث خطأ. اضغط على زر البحث.',
		),
		'tr' => array(
			'scrollTop'         => 'Yukarı çık',
			'navLabel'          => 'Mobil hızlı menü',
			'searchTitleFmt'    => '%s içinde ara',
			'searchClose'       => 'Aramayı kapat',
			'searchPlaceholder' => 'Aramak için yazın...',
			'searchSubmit'      => 'Ara',
			'noResults'         => 'Sonuç bulunamadı.',
			'searching'         => 'Aranıyor...',
			'error'             => 'Sonuç alınamadı. Aramaya basın.',
		),
		'ru' => array(
			'scrollTop'         => 'Наверх',
			'navLabel'          => 'Мобильная навигация',
			'searchTitleFmt'    => 'Поиск по %s',
			'searchClose'       => 'Закрыть поиск',
			'searchPlaceholder' => 'Введите запрос...',
			'searchSubmit'      => 'Поиск',
			'noResults'         => 'Ничего не найдено.',
			'searching'         => 'Поиск...',
			'error'             => 'Ошибка загрузки. Нажмите поиск.',
		),
		'fa' => array(
			'scrollTop'         => 'بازگشت به بالا',
			'navLabel'          => 'منوی سریع موبایل',
			'searchTitleFmt'    => 'جستجو در %s',
			'searchClose'       => 'بستن جستجو',
			'searchPlaceholder' => 'عبارت مورد نظر را بنویسید...',
			'searchSubmit'      => 'جستجو',
			'noResults'         => 'نتیجه‌ای یافت نشد.',
			'searching'         => 'در حال جستجو...',
			'error'             => 'خطا در دریافت نتایج. دکمه جستجو را بزنید.',
		),
	);

	$selected = $catalog[ $base ] ?? $catalog['fa'];

	return array(
		'scrollTop'         => __( $selected['scrollTop'], 'mobile-bottom-bar' ),
		'navLabel'          => __( $selected['navLabel'], 'mobile-bottom-bar' ),
		'searchTitleFmt'    => __( $selected['searchTitleFmt'], 'mobile-bottom-bar' ),
		'searchClose'       => __( $selected['searchClose'], 'mobile-bottom-bar' ),
		'searchPlaceholder' => __( $selected['searchPlaceholder'], 'mobile-bottom-bar' ),
		'searchSubmit'      => __( $selected['searchSubmit'], 'mobile-bottom-bar' ),
		'noResults'         => __( $selected['noResults'], 'mobile-bottom-bar' ),
		'searching'         => __( $selected['searching'], 'mobile-bottom-bar' ),
		'error'             => __( $selected['error'], 'mobile-bottom-bar' ),
	);
}

/**
 * Return unique normalized home paths for the site and all active WPML/Polylang languages.
 *
 * @param array<string, mixed>|null $ml_info Optional precomputed multilingual info.
 * @return array<int, string>
 */
function mbb_get_home_paths( $ml_info = null ) {
	if ( null === $ml_info ) {
		$ml_info = mbb_get_multilingual_info();
	}

	$urls = array( home_url( '/' ) );
	if ( ! empty( $ml_info['languages'] ) && is_array( $ml_info['languages'] ) ) {
		foreach ( $ml_info['languages'] as $lang_data ) {
			if ( ! empty( $lang_data['home_url'] ) ) {
				$urls[] = (string) $lang_data['home_url'];
			}
		}
	}

	$paths = array( '/' );
	foreach ( $urls as $url ) {
		$parsed = wp_parse_url( $url, PHP_URL_PATH );
		$clean  = rtrim( (string) $parsed, '/' );
		$clean  = '' !== $clean ? $clean : '/';
		if ( ! in_array( $clean, $paths, true ) ) {
			$paths[] = $clean;
		}
	}

	return $paths;
}

/**
 * Return the active menu items for the current language (with fallback to global items).
 *
 * @param array<string, mixed>      $settings Plugin settings.
 * @param array<string, mixed>|null $ml_info  Optional multilingual metadata.
 * @return array<int, array<string, string>>
 */
function mbb_get_active_items( $settings, $ml_info = null ) {
	if ( null === $ml_info ) {
		$ml_info = mbb_get_multilingual_info();
	}

	if ( ! empty( $ml_info['active'] ) && ! empty( $ml_info['current_lang'] ) ) {
		$lang_code = (string) $ml_info['current_lang'];
		if ( ! empty( $settings['items_by_lang'][ $lang_code ] ) && is_array( $settings['items_by_lang'][ $lang_code ] ) ) {
			return $settings['items_by_lang'][ $lang_code ];
		}
	}

	return ( ! empty( $settings['items'] ) && is_array( $settings['items'] ) ) ? $settings['items'] : array();
}

/**
 * Neutral default plugin settings suitable for any WordPress site.
 *
 * @return array<string, mixed>
 */
function mbb_get_default_settings() {
	$icons = mbb_get_default_icons();

	return array(
		'enabled'                 => 1,
		'breakpoint'              => 1024,
		'bg_color'                => '#FFFFFF',
		'border_color'            => '#E2E8F0',
		'text_color'              => '#334155',
		'active_color'            => '#FFFFFF',
		'active_bg_color'         => '#2563EB',
		'active_style'            => 'filled',
		'shadow_color'            => '#0F172A',
		'shadow_opacity'          => 12,
		'scroll_bg_color'         => '#FFFFFF',
		'scroll_icon_color'       => '#334155',
		'font_size'               => 11,
		'icon_size'               => 21,
		'bar_height'              => 62,
		'border_radius'           => 18,
		'tablet_max_width'        => 560,
		'tablet_bar_height'       => 62,
		'tablet_font_size'        => 11,
		'tablet_padding_x'        => 12,
		'show_scroll_top'         => 1,
		'hide_mobile_menu_toggle' => 0,
		'hide_mobile_search'      => 0,
		'hide_header_selectors'   => '',
		'custom_mobile_css'       => '',
		'items_by_lang'           => array(),
		'items'                   => array(
			array(
				'label' => 'خانه',
				'type'  => 'home',
				'url'   => '',
				'svg'   => $icons['home'],
			),
			array(
				'label' => 'وبلاگ',
				'type'  => 'link',
				'url'   => '/blog/',
				'svg'   => $icons['blog'],
			),
			array(
				'label' => 'درباره ما',
				'type'  => 'link',
				'url'   => '/about/',
				'svg'   => $icons['about'],
			),
			array(
				'label' => 'تماس با ما',
				'type'  => 'link',
				'url'   => '/contact/',
				'svg'   => $icons['contact'],
			),
			array(
				'label' => 'جستجو',
				'type'  => 'search',
				'url'   => '',
				'svg'   => $icons['search'],
			),
		),
	);
}

/**
 * Retrieve merged plugin settings.
 *
 * @return array<string, mixed>
 */
function mbb_get_settings() {
	$defaults = mbb_get_default_settings();
	$saved    = get_option( MBB_OPTION_KEY, array() );

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$settings = wp_parse_args( $saved, $defaults );

	if ( ! isset( $settings['items'] ) || ! is_array( $settings['items'] ) ) {
		$settings['items'] = $defaults['items'];
	}

	if ( ! isset( $settings['items_by_lang'] ) || ! is_array( $settings['items_by_lang'] ) ) {
		$settings['items_by_lang'] = array();
	}

	if ( ! array_key_exists( $settings['active_style'], mbb_get_active_styles() ) ) {
		$settings['active_style'] = 'filled';
	}

	return $settings;
}

/**
 * Sanitize inline SVG markup safely using wp_kses allowlist while preserving SVG attribute casing.
 *
 * @param string $svg Raw SVG input.
 * @return string Sanitized SVG markup.
 */
function mbb_sanitize_svg( $svg ) {
	if ( ! is_string( $svg ) ) {
		return '';
	}

	$svg = trim( wp_unslash( $svg ) );
	if ( '' === $svg ) {
		return '';
	}

	$common_attrs = array(
		'class'             => true,
		'id'                => true,
		'fill'              => true,
		'fill-opacity'      => true,
		'fill-rule'         => true,
		'stroke'            => true,
		'stroke-width'      => true,
		'stroke-linecap'    => true,
		'stroke-linejoin'   => true,
		'stroke-dasharray'  => true,
		'stroke-dashoffset' => true,
		'stroke-opacity'    => true,
		'opacity'           => true,
		'transform'         => true,
		'clip-path'         => true,
		'clip-rule'         => true,
	);

	$allowed = array(
		'svg'      => array_merge(
			$common_attrs,
			array(
				'xmlns'               => true,
				'viewbox'             => true,
				'viewBox'             => true,
				'width'               => true,
				'height'              => true,
				'preserveaspectratio' => true,
				'preserveAspectRatio' => true,
				'aria-hidden'         => true,
				'role'                => true,
				'focusable'           => true,
			)
		),
		'path'     => array_merge( $common_attrs, array( 'd' => true ) ),
		'circle'   => array_merge( $common_attrs, array( 'cx' => true, 'cy' => true, 'r' => true ) ),
		'rect'     => array_merge( $common_attrs, array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true ) ),
		'line'     => array_merge( $common_attrs, array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true ) ),
		'polyline' => array_merge( $common_attrs, array( 'points' => true ) ),
		'polygon'  => array_merge( $common_attrs, array( 'points' => true ) ),
		'ellipse'  => array_merge( $common_attrs, array( 'cx' => true, 'cy' => true, 'rx' => true, 'ry' => true ) ),
		'g'        => $common_attrs,
		'defs'     => array(),
		'clippath' => array( 'id' => true, 'clippathunits' => true, 'clipPathUnits' => true ),
		'title'    => array(),
	);

	$clean = wp_kses( $svg, $allowed );

	$clean = preg_replace( '/\bviewbox=/i', 'viewBox=', $clean );
	$clean = preg_replace( '/\bpreserveaspectratio=/i', 'preserveAspectRatio=', $clean );
	$clean = preg_replace( '/\bclippathunits=/i', 'clipPathUnits=', $clean );
	$clean = preg_replace( '/<(\/?)clippath\b/i', '<$1clipPath', $clean );

	if ( false === stripos( $clean, '<svg' ) ) {
		return '';
	}

	return trim( $clean );
}

/**
 * Sanitize a CSS selector list so no style-breaking tokens are injected.
 *
 * @param string $raw Raw selector string.
 * @return string
 */
function mbb_sanitize_selectors( $raw ) {
	$raw = sanitize_text_field( wp_unslash( (string) $raw ) );
	$raw = str_replace( array( '<', '>', '{', '}', ';', '\\' ), '', $raw );
	return trim( $raw );
}

/**
 * Sanitize optional custom CSS placed inside the mobile media query.
 *
 * @param string $raw Raw CSS string.
 * @return string
 */
function mbb_sanitize_custom_css( $raw ) {
	$raw = wp_unslash( (string) $raw );
	$raw = preg_replace( '/<\/?style\b[^>]*>/i', '', $raw );
	$raw = wp_strip_all_tags( $raw );
	return trim( $raw );
}

/**
 * Sanitize hex color with fallback.
 *
 * @param string $color   Raw hex color.
 * @param string $default Fallback hex color.
 * @return string
 */
function mbb_sanitize_hex_with_fallback( $color, $default ) {
	$sanitized = sanitize_hex_color( wp_unslash( (string) $color ) );
	return $sanitized ? $sanitized : $default;
}

/**
 * Sanitize a single list of menu items.
 *
 * @param mixed $raw_items Raw items array from form payload.
 * @return array<int, array<string, string>>
 */
function mbb_sanitize_items_list( $raw_items ) {
	$clean_items = array();

	if ( empty( $raw_items ) || ! is_array( $raw_items ) ) {
		return $clean_items;
	}

	foreach ( $raw_items as $raw_item ) {
		if ( ! is_array( $raw_item ) ) {
			continue;
		}

		$label    = sanitize_text_field( wp_unslash( (string) ( $raw_item['label'] ?? '' ) ) );
		$raw_type = (string) ( $raw_item['type'] ?? 'link' );
		$type     = in_array( $raw_type, array( 'link', 'home', 'search' ), true ) ? $raw_type : 'link';
		$url      = esc_url_raw( wp_unslash( (string) ( $raw_item['url'] ?? '' ) ) );
		$svg      = mbb_sanitize_svg( (string) ( $raw_item['svg'] ?? '' ) );

		if ( '' === $label && '' === $svg ) {
			continue;
		}

		if ( 'link' === $type && '' === $url ) {
			$url = '/';
		}

		$clean_items[] = array(
			'label' => $label,
			'type'  => $type,
			'url'   => ( 'link' === $type ) ? $url : '',
			'svg'   => $svg,
		);
	}

	return $clean_items;
}

/**
 * Sanitize complete settings array before saving.
 *
 * @param array<string, mixed> $input Raw form payload.
 * @return array<string, mixed>
 */
function mbb_sanitize_settings( $input ) {
	$defaults     = mbb_get_default_settings();
	$existing     = mbb_get_settings();
	$input        = is_array( $input ) ? $input : array();
	$raw_style    = sanitize_key( (string) ( $input['active_style'] ?? $defaults['active_style'] ) );
	$active_style = array_key_exists( $raw_style, mbb_get_active_styles() ) ? $raw_style : 'filled';

	$clean = array(
		'enabled'                 => ! empty( $input['enabled'] ) ? 1 : 0,
		'breakpoint'              => min( 1440, max( 480, absint( $input['breakpoint'] ?? $defaults['breakpoint'] ) ) ),
		'bg_color'                => mbb_sanitize_hex_with_fallback( $input['bg_color'] ?? '', $defaults['bg_color'] ),
		'border_color'            => mbb_sanitize_hex_with_fallback( $input['border_color'] ?? '', $defaults['border_color'] ),
		'text_color'              => mbb_sanitize_hex_with_fallback( $input['text_color'] ?? '', $defaults['text_color'] ),
		'active_color'            => mbb_sanitize_hex_with_fallback( $input['active_color'] ?? '', $defaults['active_color'] ),
		'active_bg_color'         => mbb_sanitize_hex_with_fallback( $input['active_bg_color'] ?? '', $defaults['active_bg_color'] ),
		'active_style'            => $active_style,
		'shadow_color'            => mbb_sanitize_hex_with_fallback( $input['shadow_color'] ?? '', $defaults['shadow_color'] ),
		'shadow_opacity'          => min( 40, max( 0, absint( $input['shadow_opacity'] ?? $defaults['shadow_opacity'] ) ) ),
		'scroll_bg_color'         => mbb_sanitize_hex_with_fallback( $input['scroll_bg_color'] ?? '', $defaults['scroll_bg_color'] ),
		'scroll_icon_color'       => mbb_sanitize_hex_with_fallback( $input['scroll_icon_color'] ?? '', $defaults['scroll_icon_color'] ),
		'font_size'               => min( 22, max( 9, absint( $input['font_size'] ?? $defaults['font_size'] ) ) ),
		'icon_size'               => min( 40, max( 14, absint( $input['icon_size'] ?? $defaults['icon_size'] ) ) ),
		'bar_height'              => min( 96, max( 48, absint( $input['bar_height'] ?? $defaults['bar_height'] ) ) ),
		'border_radius'           => min( 32, max( 0, absint( $input['border_radius'] ?? $defaults['border_radius'] ) ) ),
		'tablet_max_width'        => min( 900, max( 360, absint( $input['tablet_max_width'] ?? $defaults['tablet_max_width'] ) ) ),
		'tablet_bar_height'       => min( 96, max( 48, absint( $input['tablet_bar_height'] ?? $defaults['tablet_bar_height'] ) ) ),
		'tablet_font_size'        => min( 22, max( 9, absint( $input['tablet_font_size'] ?? $defaults['tablet_font_size'] ) ) ),
		'tablet_padding_x'        => min( 32, max( 4, absint( $input['tablet_padding_x'] ?? $defaults['tablet_padding_x'] ) ) ),
		'show_scroll_top'         => ! empty( $input['show_scroll_top'] ) ? 1 : 0,
		'hide_mobile_menu_toggle' => ! empty( $input['hide_mobile_menu_toggle'] ) ? 1 : 0,
		'hide_mobile_search'      => ! empty( $input['hide_mobile_search'] ) ? 1 : 0,
		'hide_header_selectors'   => mbb_sanitize_selectors( $input['hide_header_selectors'] ?? '' ),
		'custom_mobile_css'       => mbb_sanitize_custom_css( $input['custom_mobile_css'] ?? '' ),
		'items_by_lang'           => is_array( $existing['items_by_lang'] ?? null ) ? $existing['items_by_lang'] : array(),
		'items'                   => array(),
	);

	if ( ! empty( $input['items_by_lang'] ) && is_array( $input['items_by_lang'] ) ) {
		$ml_info      = mbb_get_multilingual_info();
		$default_lang = (string) ( $ml_info['default_lang'] ?? '' );

		foreach ( $input['items_by_lang'] as $lang_key => $raw_lang_items ) {
			$clean_lang = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $lang_key );
			if ( '' === $clean_lang ) {
				continue;
			}
			$clean['items_by_lang'][ $clean_lang ] = mbb_sanitize_items_list( $raw_lang_items );
		}

		if ( '' !== $default_lang && ! empty( $clean['items_by_lang'][ $default_lang ] ) ) {
			$clean['items'] = $clean['items_by_lang'][ $default_lang ];
		} elseif ( ! empty( $clean['items_by_lang'] ) ) {
			$first_lang     = (string) array_key_first( $clean['items_by_lang'] );
			$clean['items'] = $clean['items_by_lang'][ $first_lang ];
		}
	} else {
		$clean['items'] = mbb_sanitize_items_list( $input['items'] ?? array() );
	}

	return $clean;
}

/**
 * Initialize default option on plugin activation if absent.
 */
function mbb_activate_plugin() {
	if ( false === get_option( MBB_OPTION_KEY, false ) ) {
		add_option( MBB_OPTION_KEY, mbb_get_default_settings() );
	}
}
register_activation_hook( __FILE__, 'mbb_activate_plugin' );

/**
 * Check whether current request should render the mobile bottom bar.
 *
 * @param array<string, mixed> $settings Plugin settings.
 * @return bool
 */
function mbb_should_render_frontend( $settings ) {
	if ( is_admin() || empty( $settings['enabled'] ) ) {
		return false;
	}

	if ( empty( mbb_get_active_items( $settings ) ) ) {
		return false;
	}

	if ( class_exists( '\Elementor\Plugin' ) ) {
		$elementor = \Elementor\Plugin::$instance;
		if ( isset( $elementor->preview ) && $elementor->preview && $elementor->preview->is_preview_mode() ) {
			return false;
		}
	}

	return true;
}

/**
 * Enqueue frontend JavaScript when the bar is active.
 */
function mbb_enqueue_frontend_assets() {
	$settings = mbb_get_settings();
	if ( ! mbb_should_render_frontend( $settings ) ) {
		return;
	}

	$ml_info  = mbb_get_multilingual_info();
	$lang     = ! empty( $ml_info['current_lang'] ) ? (string) $ml_info['current_lang'] : get_locale();
	$strings  = mbb_get_ui_strings( $lang );
	$home_url = ( 'wpml' === $ml_info['provider'] && ! empty( $ml_info['current_lang'] ) )
		? (string) apply_filters( 'wpml_home_url', home_url( '/' ), $ml_info['current_lang'] )
		: home_url( '/' );

	wp_enqueue_script(
		'mbb-frontend',
		MBB_PLUGIN_URL . 'assets/frontend.js',
		array(),
		MBB_VERSION,
		true
	);

	wp_localize_script(
		'mbb-frontend',
		'mbbConfig',
		array(
			'restSearchUrl' => esc_url_raw( rest_url( 'wp/v2/search' ) ),
			'homeUrl'       => esc_url_raw( $home_url ),
			'homePaths'     => mbb_get_home_paths( $ml_info ),
			'noResultsText' => $strings['noResults'],
			'searchingText' => $strings['searching'],
			'errorText'     => $strings['error'],
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mbb_enqueue_frontend_assets' );

/**
 * Render the scoped CSS, floating mobile bar, scroll-to-top button, and search modal in wp_footer.
 */
function mbb_render_footer_bar() {
	$settings = mbb_get_settings();
	if ( ! mbb_should_render_frontend( $settings ) ) {
		return;
	}

	$ml_info         = mbb_get_multilingual_info();
	$active_lang     = ! empty( $ml_info['current_lang'] ) ? (string) $ml_info['current_lang'] : get_locale();
	$items           = mbb_get_active_items( $settings, $ml_info );
	$strings         = mbb_get_ui_strings( $active_lang );
	$bar_dir         = is_rtl() ? 'rtl' : 'ltr';
	$breakpoint      = absint( $settings['breakpoint'] );
	$tablet_min      = 769;
	$bg_color        = esc_attr( $settings['bg_color'] );
	$border_color    = esc_attr( $settings['border_color'] );
	$text_color      = esc_attr( $settings['text_color'] );
	$active_color    = esc_attr( $settings['active_color'] );
	$active_bg_color = esc_attr( $settings['active_bg_color'] );
	$active_style    = (string) $settings['active_style'];
	$shadow_opacity  = min( 40, max( 0, absint( $settings['shadow_opacity'] ) ) );
	$shadow_alpha    = $shadow_opacity / 100;
	$shadow_css      = $shadow_opacity > 0 ? '0 6px 20px ' . mbb_hex_to_rgba( $settings['shadow_color'], $shadow_alpha ) : 'none';
	$scroll_shadow   = $shadow_opacity > 0 ? '0 -4px 12px ' . mbb_hex_to_rgba( $settings['shadow_color'], $shadow_alpha * 0.67 ) : 'none';
	$scroll_bg_color = esc_attr( $settings['scroll_bg_color'] );
	$scroll_icon     = esc_attr( $settings['scroll_icon_color'] );
	$font_size       = absint( $settings['font_size'] );
	$icon_size       = absint( $settings['icon_size'] );
	$bar_height      = absint( $settings['bar_height'] );
	$border_radius   = absint( $settings['border_radius'] );
	$tablet_width    = min( 900, max( 360, absint( $settings['tablet_max_width'] ) ) );
	$tablet_height   = min( 96, max( 48, absint( $settings['tablet_bar_height'] ) ) );
	$tablet_font     = min( 22, max( 9, absint( $settings['tablet_font_size'] ) ) );
	$tablet_pad_x    = min( 32, max( 4, absint( $settings['tablet_padding_x'] ) ) );
	$accent_bg       = ( 'filled' === $active_style ) ? 'var(--mbb-active-bg)' : 'var(--mbb-active)';
	$accent_text     = ( 'filled' === $active_style ) ? 'var(--mbb-active)' : '#FFFFFF';
	$custom_css      = trim( (string) $settings['custom_mobile_css'] );

	$selector_parts = array();
	if ( ! empty( $settings['hide_mobile_menu_toggle'] ) ) {
		$selector_parts[] = '.elementor-menu-toggle, .menu-toggle, .site-header-toggle, .mobile-menu-toggle, .ast-mobile-menu-trigger-minimal, .ast-button-wrap .menu-toggle';
	}
	if ( ! empty( $settings['hide_mobile_search'] ) ) {
		$selector_parts[] = '.elementor-widget-search-form, .elementor-search-form__toggle, .site-header-search, .header-search, .ast-search-menu-icon';
	}
	$custom_selectors = trim( (string) $settings['hide_header_selectors'] );
	if ( '' !== $custom_selectors ) {
		$selector_parts[] = $custom_selectors;
	}
	$hide_selectors = implode( ', ', $selector_parts );

	$home_url       = ( 'wpml' === $ml_info['provider'] && ! empty( $ml_info['current_lang'] ) )
		? (string) apply_filters( 'wpml_home_url', home_url( '/' ), $ml_info['current_lang'] )
		: home_url( '/' );
	$home_path      = wp_parse_url( $home_url, PHP_URL_PATH );
	$home_path      = $home_path ? $home_path : '/';
	$is_home_active = is_front_page() || is_home();
	$has_search_item = false;

	foreach ( $items as $item ) {
		if ( isset( $item['type'] ) && 'search' === $item['type'] ) {
			$has_search_item = true;
			break;
		}
	}
	?>
	<style id="mbb-styles">
	.mbb-wrap,
	.mbb-search-modal {
		--mbb-bg: <?php echo $bg_color; ?>;
		--mbb-border: <?php echo $border_color; ?>;
		--mbb-text: <?php echo $text_color; ?>;
		--mbb-active: <?php echo $active_color; ?>;
		--mbb-active-bg: <?php echo $active_bg_color; ?>;
		--mbb-accent: <?php echo $accent_bg; ?>;
		--mbb-accent-text: <?php echo $accent_text; ?>;
		--mbb-shadow: <?php echo $shadow_css; ?>;
		--mbb-scroll-shadow: <?php echo $scroll_shadow; ?>;
		--mbb-scroll-bg: <?php echo $scroll_bg_color; ?>;
		--mbb-scroll-icon: <?php echo $scroll_icon; ?>;
		--mbb-font-size: <?php echo $font_size; ?>px;
		--mbb-icon-size: <?php echo $icon_size; ?>px;
		--mbb-height: <?php echo $bar_height; ?>px;
		--mbb-radius: <?php echo $border_radius; ?>px;
		--mbb-font-fluid: clamp(calc(var(--mbb-font-size) * 0.85), calc(var(--mbb-font-size) * 0.72 + 0.8vw), calc(var(--mbb-font-size) * 1.08));
		--mbb-icon-fluid: clamp(calc(var(--mbb-icon-size) * 0.82), calc(var(--mbb-icon-size) * 0.72 + 1.5vw), calc(var(--mbb-icon-size) * 1.1));
		--mbb-height-fluid: clamp(calc(var(--mbb-height) * 0.9), calc(var(--mbb-height) * 0.82 + 2.8vw), calc(var(--mbb-height) * 1.08));
	}
	.mbb-wrap,
	.mbb-search-modal {
		display: none;
	}
	@media (max-width: <?php echo $breakpoint; ?>px) {
		body {
			padding-bottom: calc(var(--mbb-height-fluid) + 26px + env(safe-area-inset-bottom, 0px)) !important;
		}
		.aux-goto-top-btn {
			display: none !important;
		}
		<?php if ( '' !== $hide_selectors ) : ?>
		<?php echo wp_strip_all_tags( $hide_selectors ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> {
			display: none !important;
		}
		<?php endif; ?>
		<?php if ( '' !== $custom_css ) : ?>
		<?php echo $custom_css; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
		.mbb-wrap {
			display: block;
			position: fixed;
			bottom: calc(10px + env(safe-area-inset-bottom, 0px));
			left: clamp(8px, 3vw, 16px);
			right: clamp(8px, 3vw, 16px);
			z-index: 9998;
			font-family: inherit;
			direction: <?php echo $bar_dir; ?>;
		}
		.mbb-scroll-top {
			position: absolute;
			bottom: 100%;
			left: 50%;
			transform: translateX(-50%) translateY(8px);
			width: 44px !important;
			height: 34px !important;
			min-width: 0 !important;
			min-height: 0 !important;
			padding: 0 !important;
			margin: 0 !important;
			border-radius: 20px 20px 0 0 !important;
			border: 1px solid var(--mbb-border) !important;
			border-bottom: none !important;
			background: var(--mbb-scroll-bg) !important;
			color: var(--mbb-scroll-icon) !important;
			cursor: pointer;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: var(--mbb-scroll-shadow);
			opacity: 0;
			visibility: hidden;
			pointer-events: none;
			transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s ease;
		}
		.mbb-scroll-top.is-shown {
			opacity: 1;
			visibility: visible;
			pointer-events: auto;
			transform: translateX(-50%) translateY(1px);
		}
		.mbb-scroll-top svg {
			width: 17px;
			height: 17px;
			stroke: currentColor;
			fill: none;
			stroke-width: 2;
			stroke-linecap: round;
			stroke-linejoin: round;
		}
		.mbb-nav {
			position: relative;
			z-index: 2;
			display: flex;
			align-items: stretch;
			justify-content: space-around;
			gap: 2px;
			background: var(--mbb-bg);
			border: 1px solid var(--mbb-border);
			border-radius: var(--mbb-radius);
			box-shadow: var(--mbb-shadow);
			height: var(--mbb-height-fluid);
			padding: 5px 6px;
			box-sizing: border-box;
		}
		.mbb-nav.mbb-style-color_only,
		.mbb-nav.mbb-style-icon_only,
		.mbb-nav.mbb-style-top_line,
		.mbb-nav.mbb-style-bottom_dot {
			align-items: center;
			gap: 0;
			padding: 4px 6px;
		}
		.mbb-item {
			flex: 1 1 0;
			min-width: 0;
			position: relative;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 4px;
			text-decoration: none !important;
			color: var(--mbb-text);
			background: transparent;
			border: 0;
			border-radius: max(0px, calc(var(--mbb-radius) - 6px));
			font-family: inherit;
			font-size: var(--mbb-font-fluid);
			font-weight: 600;
			line-height: 1.2;
			padding: 4px 3px;
			margin: 0;
			cursor: pointer;
			-webkit-tap-highlight-color: transparent;
			transition: color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
		}
		.mbb-item svg {
			width: var(--mbb-icon-fluid);
			height: var(--mbb-icon-fluid);
			display: block;
			flex-shrink: 0;
			color: inherit;
			transition: color 0.2s ease, transform 0.2s ease;
		}
		.mbb-item span {
			display: block;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
			max-width: 100%;
		}
		/* Style 1: Filled background pill */
		.mbb-style-filled .mbb-item.is-active,
		.mbb-style-filled .mbb-item:active {
			color: var(--mbb-active) !important;
			background-color: var(--mbb-active-bg);
		}
		/* Style 2: Transparent — icon & label color */
		.mbb-style-color_only .mbb-item.is-active,
		.mbb-style-color_only .mbb-item:active {
			color: var(--mbb-active) !important;
			background-color: transparent;
		}
		/* Style 3: Transparent — SVG icon color only */
		.mbb-style-icon_only .mbb-item.is-active,
		.mbb-style-icon_only .mbb-item:active {
			color: var(--mbb-text);
			background-color: transparent;
		}
		.mbb-style-icon_only .mbb-item.is-active svg,
		.mbb-style-icon_only .mbb-item:active svg {
			color: var(--mbb-active) !important;
			transform: scale(1.06);
		}
		/* Style 4: Transparent with colored outline border */
		.mbb-style-outline .mbb-item.is-active,
		.mbb-style-outline .mbb-item:active {
			color: var(--mbb-active) !important;
			background-color: transparent;
			box-shadow: inset 0 0 0 1.5px var(--mbb-active);
		}
		/* Style 5: Top indicator line */
		.mbb-style-top_line .mbb-item.is-active,
		.mbb-style-top_line .mbb-item:active {
			color: var(--mbb-active) !important;
			background-color: transparent;
		}
		.mbb-style-top_line .mbb-item.is-active::before {
			content: "";
			position: absolute;
			top: 0;
			left: 50%;
			transform: translateX(-50%);
			width: 26px;
			height: 3px;
			border-radius: 999px;
			background: var(--mbb-active);
		}
		/* Style 6: Bottom indicator dot */
		.mbb-style-bottom_dot .mbb-item.is-active,
		.mbb-style-bottom_dot .mbb-item:active {
			color: var(--mbb-active) !important;
			background-color: transparent;
		}
		.mbb-style-bottom_dot .mbb-item.is-active::after {
			content: "";
			width: 5px;
			height: 5px;
			border-radius: 999px;
			background: var(--mbb-active);
			margin-top: 1px;
		}
		.mbb-search-modal.is-open {
			display: flex;
			position: fixed;
			inset: 0;
			z-index: 99999;
			align-items: flex-end;
			justify-content: center;
			padding: 16px 14px calc(20px + env(safe-area-inset-bottom, 0px));
			background: rgba(15, 23, 42, 0.56);
			backdrop-filter: blur(4px);
			direction: <?php echo $bar_dir; ?>;
			font-family: inherit;
		}
		.mbb-search-sheet {
			width: 100%;
			max-width: 520px;
			background: var(--mbb-bg);
			border: 1px solid var(--mbb-border);
			border-radius: 20px;
			box-shadow: 0 18px 40px rgba(15, 23, 42, 0.24);
			padding: 16px;
			box-sizing: border-box;
		}
		.mbb-search-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			margin-bottom: 12px;
		}
		.mbb-search-title {
			font-size: 14px;
			font-weight: 700;
			color: #0F172A;
		}
		.mbb-search-close {
			width: 32px;
			height: 32px;
			border-radius: 999px;
			border: 1px solid var(--mbb-border);
			background: #F8FAFC;
			color: #0F172A;
			font-size: 18px;
			line-height: 1;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			padding: 0;
		}
		.mbb-search-form {
			display: flex;
			align-items: center;
			gap: 8px;
			background: #F8FAFC;
			border: 1px solid var(--mbb-border);
			border-radius: 999px;
			padding-block: 4px;
			padding-inline: 12px 5px;
		}
		.mbb-search-input {
			flex: 1 1 auto;
			min-width: 0;
			border: 0 !important;
			background: transparent !important;
			box-shadow: none !important;
			outline: none !important;
			font-family: inherit;
			font-size: 14px;
			color: #0F172A;
			padding: 6px 0 !important;
		}
		.mbb-search-submit {
			flex-shrink: 0;
			width: 36px;
			height: 36px;
			border-radius: 999px;
			border: 0;
			background: var(--mbb-accent);
			color: var(--mbb-accent-text);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			padding: 0;
		}
		.mbb-search-submit svg {
			width: 17px;
			height: 17px;
			stroke: currentColor;
			fill: none;
			stroke-width: 2.1;
		}
		.mbb-search-results {
			margin-top: 10px;
			max-height: 44vh;
			overflow-y: auto;
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.mbb-search-results:empty {
			display: none;
		}
		.mbb-search-result-link {
			display: block;
			padding: 10px 12px;
			border-radius: 12px;
			background: #F8FAFC;
			color: #0F172A;
			text-decoration: none !important;
			font-size: 13px;
			font-weight: 600;
			border: 1px solid transparent;
			transition: border-color 0.15s ease, background-color 0.15s ease;
		}
		.mbb-search-result-link:hover,
		.mbb-search-result-link:active {
			border-color: var(--mbb-accent);
			background: var(--mbb-accent);
			color: var(--mbb-accent-text);
		}
		.mbb-search-status {
			padding: 10px 6px 2px;
			font-size: 12px;
			color: #64748B;
			text-align: center;
		}
	}
	@media (max-width: 359px) {
		.mbb-nav {
			padding: 4px 3px;
		}
		.mbb-item {
			padding: 3px 2px;
			gap: 2px;
		}
	}
	@media (min-width: 540px) and (max-width: 768px) {
		.mbb-wrap {
			left: 50%;
			right: auto;
			transform: translateX(-50%);
			width: min(500px, calc(100% - 28px));
		}
	}
	<?php if ( $breakpoint >= $tablet_min ) : ?>
	@media (min-width: <?php echo $tablet_min; ?>px) and (max-width: <?php echo $breakpoint; ?>px) {
		body {
			padding-bottom: calc(<?php echo $tablet_height; ?>px + 26px + env(safe-area-inset-bottom, 0px)) !important;
		}
		.mbb-wrap {
			left: 50%;
			right: auto;
			transform: translateX(-50%);
			width: min(<?php echo $tablet_width; ?>px, calc(100% - 40px));
			--mbb-height-fluid: <?php echo $tablet_height; ?>px;
			--mbb-font-fluid: <?php echo $tablet_font; ?>px;
		}
		.mbb-nav {
			padding: 4px <?php echo $tablet_pad_x; ?>px;
		}
	}
	<?php endif; ?>
	</style>

	<div class="mbb-wrap" id="mbbBar" dir="<?php echo esc_attr( $bar_dir ); ?>">
		<?php if ( ! empty( $settings['show_scroll_top'] ) ) : ?>
		<button type="button" id="mbbScrollTop" class="mbb-scroll-top" aria-label="<?php echo esc_attr( $strings['scrollTop'] ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="6 11 12 5 18 11"></polyline></svg>
		</button>
		<?php endif; ?>
		<nav class="mbb-nav mbb-style-<?php echo esc_attr( $active_style ); ?>" aria-label="<?php echo esc_attr( $strings['navLabel'] ); ?>">
			<?php foreach ( $items as $item ) : ?>
				<?php
				$label = (string) ( $item['label'] ?? '' );
				$type  = (string) ( $item['type'] ?? 'link' );
				$url   = (string) ( $item['url'] ?? '/' );
				$svg   = (string) ( $item['svg'] ?? '' );
				?>
				<?php if ( 'search' === $type ) : ?>
					<button type="button" class="mbb-item" data-mbb-action="search" aria-label="<?php echo esc_attr( $label ? $label : $strings['searchSubmit'] ); ?>">
						<?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $label ); ?></span>
					</button>
				<?php elseif ( 'home' === $type ) : ?>
					<a href="<?php echo esc_url( $home_url ); ?>" class="mbb-item<?php echo $is_home_active ? ' is-active' : ''; ?>" data-mbb-home="1" data-path="<?php echo esc_attr( $home_path ); ?>">
						<?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $label ); ?></span>
					</a>
				<?php else : ?>
					<?php
					$parsed_path = wp_parse_url( $url, PHP_URL_PATH );
					$data_path   = $parsed_path ? $parsed_path : '/';
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="mbb-item" data-path="<?php echo esc_attr( $data_path ); ?>">
						<?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $label ); ?></span>
					</a>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
	</div>

	<?php if ( $has_search_item ) : ?>
	<div class="mbb-search-modal" id="mbbSearchModal" role="dialog" aria-modal="true" aria-labelledby="mbbSearchTitle" dir="<?php echo esc_attr( $bar_dir ); ?>" hidden>
		<div class="msmb-search-sheet mbb-search-sheet">
			<div class="mbb-search-head">
				<span class="mbb-search-title" id="mbbSearchTitle"><?php echo esc_html( sprintf( $strings['searchTitleFmt'], get_bloginfo( 'name' ) ) ); ?></span>
				<button type="button" class="mbb-search-close" id="mbbSearchClose" aria-label="<?php echo esc_attr( $strings['searchClose'] ); ?>">&times;</button>
			</div>
			<form class="mbb-search-form" action="<?php echo esc_url( $home_url ); ?>" method="get">
				<input type="search" name="s" id="mbbSearchInput" class="mbb-search-input" placeholder="<?php echo esc_attr( $strings['searchPlaceholder'] ); ?>" autocomplete="off" />
				<button type="submit" class="mbb-search-submit" aria-label="<?php echo esc_attr( $strings['searchSubmit'] ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
				</button>
			</form>
			<div class="mbb-search-results" id="mbbSearchResults" aria-live="polite"></div>
		</div>
	</div>
	<?php endif; ?>
	<?php
}
add_action( 'wp_footer', 'mbb_render_footer_bar', 15 );

/**
 * Reliable, zero-rate-limit GitHub Releases auto-updater using native WordPress Update APIs.
 *
 * Strategy order:
 *  1. HEAD redirect on github.com/{repo}/releases/latest (no GitHub API rate limit).
 *  2. Raw readme.txt Stable tag from raw.githubusercontent.com (no GitHub API rate limit).
 *  3. api.github.com/repos/{repo}/releases/latest (fallback only).
 */
class MBB_GitHub_Updater {

	/**
	 * Transient cache key for GitHub latest release payload.
	 */
	const CACHE_KEY = 'mbb_github_release_info';

	/**
	 * Singleton instance.
	 *
	 * @var MBB_GitHub_Updater|null
	 */
	private static $instance = null;

	/**
	 * Plugin basename (e.g. mobile-bottom-bar/mobile-bottom-bar.php).
	 *
	 * @var string
	 */
	private $plugin_basename;

	/**
	 * Plugin slug directory (mobile-bottom-bar).
	 *
	 * @var string
	 */
	private $plugin_slug = 'mobile-bottom-bar';

	/**
	 * Diagnostic error message from the most recent lookup attempt.
	 *
	 * @var string
	 */
	private $last_error = '';

	/**
	 * Return singleton updater instance.
	 *
	 * @return MBB_GitHub_Updater
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Return the last diagnostic error message.
	 *
	 * @return string
	 */
	public function get_last_error() {
		return $this->last_error;
	}

	/**
	 * Wire WordPress update filters (must run on WP-Cron as well as admin requests).
	 */
	public function __construct() {
		$this->plugin_basename = plugin_basename( MBB_PLUGIN_FILE );

		add_filter( 'update_plugins_github.com', array( $this, 'filter_update_plugins_hostname' ), 10, 4 );
		add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'check_for_update' ) );
		add_filter( 'plugins_api', array( $this, 'plugin_info' ), 20, 3 );
		add_filter( 'upgrader_source_selection', array( $this, 'normalize_extracted_dir' ), 10, 4 );
		add_action( 'upgrader_process_complete', array( $this, 'purge_cache_after_upgrade' ), 10, 2 );
	}

	/**
	 * Default HTTP headers for GitHub requests.
	 *
	 * @return array<string, string>
	 */
	private function get_http_headers() {
		return array(
			'User-Agent' => 'WordPress/' . get_bloginfo( 'version' ) . '; ' . home_url( '/' ),
		);
	}

	/**
	 * Resolve download ZIP URL for a given release tag, preferring the uploaded release asset.
	 *
	 * @param string $tag Release tag (e.g. v1.3.1).
	 * @return string
	 */
	private function resolve_package_url( $tag ) {
		$asset_url = sprintf( 'https://github.com/%s/releases/download/%s/%s.zip', MBB_GITHUB_REPO, rawurlencode( $tag ), $this->plugin_slug );
		$head      = wp_remote_head(
			$asset_url,
			array(
				'timeout'     => 8,
				'redirection' => 0,
				'headers'     => $this->get_http_headers(),
			)
		);

		if ( ! is_wp_error( $head ) ) {
			$code = (int) wp_remote_retrieve_response_code( $head );
			if ( 200 === $code || 302 === $code || 301 === $code ) {
				return esc_url_raw( $asset_url );
			}
		}

		return esc_url_raw( sprintf( 'https://github.com/%s/archive/refs/tags/%s.zip', MBB_GITHUB_REPO, rawurlencode( $tag ) ) );
	}

	/**
	 * Fetch changelog text from raw readme.txt (no API rate limit).
	 *
	 * @param int $timeout Request timeout in seconds.
	 * @return array<string, string> Array with optional 'raw' and 'changelog'.
	 */
	private function fetch_raw_readme( $timeout = 6 ) {
		$url      = sprintf( 'https://raw.githubusercontent.com/%s/main/readme.txt', MBB_GITHUB_REPO );
		$response = wp_remote_get(
			$url,
			array(
				'timeout' => $timeout,
				'headers' => $this->get_http_headers(),
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return array();
		}

		$raw       = (string) wp_remote_retrieve_body( $response );
		$changelog = '';
		if ( preg_match( '/==\s*Changelog\s*==\s*(.+)$/is', $raw, $matches ) ) {
			$changelog = wp_kses_post( wpautop( trim( $matches[1] ) ) );
		}

		return array(
			'raw'       => $raw,
			'changelog' => $changelog,
		);
	}

	/**
	 * Tier 1: Fetch latest tag via HEAD redirect on github.com/{repo}/releases/latest (zero rate limit).
	 *
	 * @return array<string, mixed>|null
	 */
	private function fetch_via_release_redirect() {
		$latest_url = sprintf( 'https://github.com/%s/releases/latest', MBB_GITHUB_REPO );
		$response   = wp_remote_head(
			$latest_url,
			array(
				'timeout'     => 12,
				'redirection' => 0,
				'headers'     => $this->get_http_headers(),
			)
		);

		if ( is_wp_error( $response ) ) {
			$this->last_error = 'redirect_error: ' . $response->get_error_message();
			return null;
		}

		$code     = (int) wp_remote_retrieve_response_code( $response );
		$location = (string) wp_remote_retrieve_header( $response, 'location' );

		if ( ! in_array( $code, array( 301, 302, 303, 307, 308 ), true ) || '' === $location ) {
			$this->last_error = sprintf( 'redirect_http_%d', $code );
			return null;
		}

		if ( ! preg_match( '#/releases/tag/([^/?\#]+)#i', $location, $matches ) ) {
			$this->last_error = 'redirect_no_tag';
			return null;
		}

		$tag     = rawurldecode( trim( $matches[1] ) );
		$version = ltrim( $tag, "vV \t\n\r" );
		if ( '' === $version ) {
			$this->last_error = 'redirect_empty_version';
			return null;
		}

		$readme = $this->fetch_raw_readme( 6 );

		return array(
			'version'      => $version,
			'package'      => $this->resolve_package_url( $tag ),
			'url'          => esc_url_raw( sprintf( 'https://github.com/%s/releases/tag/%s', MBB_GITHUB_REPO, rawurlencode( $tag ) ) ),
			'published_at' => sanitize_text_field( (string) wp_remote_retrieve_header( $response, 'last-modified' ) ),
			'body'         => $readme['changelog'] ?? '',
			'source'       => 'redirect',
		);
	}

	/**
	 * Tier 2: Fetch latest version from raw.githubusercontent.com readme.txt Stable tag (zero rate limit).
	 *
	 * @return array<string, mixed>|null
	 */
	private function fetch_via_raw_readme() {
		$readme = $this->fetch_raw_readme( 12 );
		if ( empty( $readme['raw'] ) ) {
			$this->last_error .= ' | raw_readme_failed';
			return null;
		}

		if ( ! preg_match( '/^Stable\s+tag:\s*([0-9][0-9.\-a-zA-Z]*)/mi', $readme['raw'], $matches ) ) {
			$this->last_error .= ' | raw_no_stable_tag';
			return null;
		}

		$version = trim( $matches[1] );
		$tag     = 'v' . ltrim( $version, 'vV' );

		return array(
			'version'      => $version,
			'package'      => $this->resolve_package_url( $tag ),
			'url'          => esc_url_raw( sprintf( 'https://github.com/%s/releases/tag/%s', MBB_GITHUB_REPO, rawurlencode( $tag ) ) ),
			'published_at' => '',
			'body'         => $readme['changelog'] ?? '',
			'source'       => 'raw_readme',
		);
	}

	/**
	 * Tier 3: Fallback to GitHub REST API (subject to 60 req/hr per shared IP).
	 *
	 * @return array<string, mixed>|null
	 */
	private function fetch_via_github_api() {
		$api_url  = sprintf( 'https://api.github.com/repos/%s/releases/latest', MBB_GITHUB_REPO );
		$response = wp_remote_get(
			$api_url,
			array(
				'timeout' => 10,
				'headers' => array_merge(
					$this->get_http_headers(),
					array( 'Accept' => 'application/vnd.github+json' )
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			$this->last_error .= ' | api_error: ' . $response->get_error_message();
			return null;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( 200 !== $code ) {
			$this->last_error .= sprintf( ' | api_http_%d', $code );
			return null;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $data ) || empty( $data['tag_name'] ) ) {
			$this->last_error .= ' | api_invalid_json';
			return null;
		}

		$version = ltrim( (string) $data['tag_name'], "vV \t\n\r" );
		$package = '';

		if ( ! empty( $data['assets'] ) && is_array( $data['assets'] ) ) {
			foreach ( $data['assets'] as $asset ) {
				if ( ! empty( $asset['browser_download_url'] ) && '.zip' === strtolower( substr( (string) ( $asset['name'] ?? '' ), -4 ) ) ) {
					$package = esc_url_raw( (string) $asset['browser_download_url'] );
					break;
				}
			}
		}

		if ( '' === $package && ! empty( $data['zipball_url'] ) ) {
			$package = esc_url_raw( (string) $data['zipball_url'] );
		}

		if ( '' === $version || '' === $package ) {
			$this->last_error .= ' | api_missing_package';
			return null;
		}

		return array(
			'version'      => $version,
			'package'      => $package,
			'url'          => ! empty( $data['html_url'] ) ? esc_url_raw( (string) $data['html_url'] ) : 'https://github.com/' . MBB_GITHUB_REPO,
			'published_at' => ! empty( $data['published_at'] ) ? sanitize_text_field( (string) $data['published_at'] ) : '',
			'body'         => ! empty( $data['body'] ) ? wp_kses_post( wpautop( (string) $data['body'] ) ) : '',
			'source'       => 'github_api',
		);
	}

	/**
	 * Fetch latest release details with 6-hour success cache and 10-minute error cache.
	 *
	 * @param bool $force_refresh Bypass transient cache when true.
	 * @return array<string, mixed>|null
	 */
	public function get_release_info( $force_refresh = false ) {
		if ( ! $force_refresh ) {
			$cached = get_transient( self::CACHE_KEY );
			if ( is_array( $cached ) ) {
				if ( isset( $cached['error'] ) ) {
					$this->last_error = (string) $cached['error'];
					return null;
				}
				return $cached;
			}
			if ( 'none' === $cached ) {
				return null;
			}
		}

		$this->last_error = '';

		$info = $this->fetch_via_release_redirect();
		if ( ! $info ) {
			$info = $this->fetch_via_raw_readme();
		}
		if ( ! $info ) {
			$info = $this->fetch_via_github_api();
		}

		if ( ! $info ) {
			set_transient( self::CACHE_KEY, array( 'error' => $this->last_error ), 10 * MINUTE_IN_SECONDS );
			return null;
		}

		$this->last_error = '';
		set_transient( self::CACHE_KEY, $info, 6 * HOUR_IN_SECONDS );
		return $info;
	}

	/**
	 * Build the WordPress update metadata object for a release payload.
	 *
	 * @param array<string, mixed> $release Release metadata.
	 * @return object
	 */
	private function build_update_object( $release ) {
		return (object) array(
			'slug'         => $this->plugin_slug,
			'plugin'       => $this->plugin_basename,
			'new_version'  => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'requires'     => MBB_MIN_WP,
			'tested'       => MBB_TESTED_WP,
			'requires_php' => MBB_MIN_PHP,
		);
	}

	/**
	 * Official WordPress 5.8+ Update URI hook (update_plugins_github.com).
	 *
	 * @param array|false $update      Existing update array or false.
	 * @param array       $plugin_data Plugin header data.
	 * @param string      $plugin_file Plugin basename.
	 * @param array       $locales     Installed locales.
	 * @return array|false
	 */
	public function filter_update_plugins_hostname( $update, $plugin_data, $plugin_file, $locales ) {
		if ( $plugin_file !== $this->plugin_basename ) {
			return $update;
		}

		$force   = isset( $_GET['force-check'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$release = $this->get_release_info( $force );

		if ( ! $release || empty( $release['version'] ) ) {
			return $update;
		}

		if ( version_compare( MBB_VERSION, $release['version'], '<' ) ) {
			return array(
				'slug'         => $this->plugin_slug,
				'version'      => $release['version'],
				'url'          => $release['url'],
				'package'      => $release['package'],
				'tested'       => MBB_TESTED_WP,
				'requires_php' => MBB_MIN_PHP,
			);
		}

		return false;
	}

	/**
	 * Inject update metadata into update_plugins transient when a newer GitHub Release exists.
	 *
	 * @param object $transient WordPress update_plugins transient object.
	 * @return object
	 */
	public function check_for_update( $transient ) {
		if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
			return $transient;
		}

		$force   = isset( $_GET['force-check'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$release = $this->get_release_info( $force );

		if ( ! $release || empty( $release['version'] ) ) {
			return $transient;
		}

		$update_obj = $this->build_update_object( $release );

		if ( version_compare( MBB_VERSION, $release['version'], '<' ) ) {
			$transient->response[ $this->plugin_basename ] = $update_obj;
			if ( isset( $transient->no_update[ $this->plugin_basename ] ) ) {
				unset( $transient->no_update[ $this->plugin_basename ] );
			}
		} else {
			$transient->no_update[ $this->plugin_basename ] = $update_obj;
			if ( isset( $transient->response[ $this->plugin_basename ] ) ) {
				unset( $transient->response[ $this->plugin_basename ] );
			}
		}

		return $transient;
	}

	/**
	 * Force an immediate update check and return structured status for admin UI diagnostics.
	 *
	 * @return array<string, string>
	 */
	public function force_check_now() {
		delete_transient( self::CACHE_KEY );
		delete_site_transient( 'update_plugins' );

		$release = $this->get_release_info( true );
		if ( ! $release || empty( $release['version'] ) ) {
			return array(
				'status'  => 'error',
				'version' => '',
				'url'     => 'https://github.com/' . MBB_GITHUB_REPO . '/releases',
				'error'   => '' !== $this->last_error ? $this->last_error : 'unknown_error',
			);
		}

		if ( function_exists( 'wp_update_plugins' ) ) {
			wp_update_plugins();
		}

		$has_update = version_compare( MBB_VERSION, $release['version'], '<' );

		return array(
			'status'  => $has_update ? 'update_available' : 'up_to_date',
			'version' => (string) $release['version'],
			'url'     => (string) $release['url'],
			'source'  => (string) ( $release['source'] ?? '' ),
			'error'   => '',
		);
	}

	/**
	 * Clear cached release info right after this plugin finishes upgrading.
	 *
	 * @param \WP_Upgrader $upgrader   Upgrader instance.
	 * @param array        $hook_extra Extra context.
	 */
	public function purge_cache_after_upgrade( $upgrader, $hook_extra ) {
		if ( empty( $hook_extra['type'] ) || 'plugin' !== $hook_extra['type'] ) {
			return;
		}
		if ( ! empty( $hook_extra['plugins'] ) && is_array( $hook_extra['plugins'] ) && in_array( $this->plugin_basename, $hook_extra['plugins'], true ) ) {
			delete_transient( self::CACHE_KEY );
		}
	}

	/**
	 * Populate the WordPress "View details" modal for this plugin.
	 *
	 * @param false|object|array $result Default result.
	 * @param string             $action API action.
	 * @param object             $args   Request args.
	 * @return false|object|array
	 */
	public function plugin_info( $result, $action, $args ) {
		if ( 'plugin_information' !== $action || empty( $args->slug ) || $this->plugin_slug !== $args->slug ) {
			return $result;
		}

		$release = $this->get_release_info();
		$version = $release['version'] ?? MBB_VERSION;

		return (object) array(
			'name'          => 'نوار پایین موبایل (Mobile Bottom Bar)',
			'slug'          => $this->plugin_slug,
			'version'       => $version,
			'author'        => '<a href="https://amoghise.ir" target="_blank" rel="noopener noreferrer">علی مقیسه</a>',
			'homepage'      => 'https://github.com/' . MBB_GITHUB_REPO,
			'requires'      => MBB_MIN_WP,
			'tested'        => MBB_TESTED_WP,
			'requires_php'  => MBB_MIN_PHP,
			'last_updated'  => $release['published_at'] ?? '',
			'download_link' => $release['package'] ?? '',
			'sections'      => array(
				'description'  => '<p>افزونه وردپرس برای ساخت و کنترل ساده‌تر نوار منوی پایین در موبایل و تبلت با پیش‌نمایش زنده چنداندازه، ۶ استایل گزینه فعال، پشتیبانی خودکار چندزبانگی (WPML و Polylang)، تنظیمات تبلت و سایه، پاکسازی ساده هدر موبایل و دریافت خودکار آپدیت از گیت‌هاب.</p>',
				'installation' => '<p>فایل زیپ افزونه را از مسیر افزونه‌ها بارگذاری و فعال کنید، سپس از منوی <strong>نوار موبایل</strong> تنظیمات دلخواه را اعمال کنید.</p>',
				'changelog'    => ! empty( $release['body'] ) ? $release['body'] : '<p>نسخه ' . esc_html( $version ) . ' منتشرشده در گیت‌هاب.</p>',
			),
		);
	}

	/**
	 * Ensure GitHub zipball root folder names (e.g. Alimg314-mobile-bottom-bar-abc123) normalize to mobile-bottom-bar/.
	 *
	 * @param string       $source        Extracted folder path.
	 * @param string       $remote_source Remote temp dir.
	 * @param \WP_Upgrader $upgrader      WP_Upgrader instance.
	 * @param array        $hook_extra    Extra hook context.
	 * @return string|\WP_Error
	 */
	public function normalize_extracted_dir( $source, $remote_source, $upgrader, $hook_extra ) {
		global $wp_filesystem;

		if ( empty( $hook_extra['plugin'] ) || $this->plugin_basename !== $hook_extra['plugin'] ) {
			return $source;
		}

		if ( ! $wp_filesystem ) {
			return $source;
		}

		$target = trailingslashit( $remote_source ) . $this->plugin_slug;
		if ( untrailingslashit( $source ) === untrailingslashit( $target ) ) {
			return $source;
		}

		if ( $wp_filesystem->move( $source, $target, true ) ) {
			return trailingslashit( $target );
		}

		return $source;
	}
}

/**
 * Add direct "Settings" and "Check for updates" action links on the WordPress Plugins list page.
 *
 * @param array<int, string> $links Existing plugin action links.
 * @return array<int, string>
 */
function mbb_plugin_action_links( $links ) {
	$settings_url  = admin_url( 'admin.php?page=mobile-bottom-bar' );
	$check_url     = wp_nonce_url( admin_url( 'admin.php?page=mobile-bottom-bar&mbb_check_update=1' ), 'mbb_check_update_action' );
	$settings_link = '<a href="' . esc_url( $settings_url ) . '">تنظیمات</a>';
	$check_link    = '<a href="' . esc_url( $check_url ) . '">بررسی آپدیت</a>';
	array_unshift( $links, $settings_link, $check_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'mbb_plugin_action_links' );

MBB_GitHub_Updater::instance();

if ( is_admin() ) {
	require_once MBB_PLUGIN_DIR . 'includes/admin-page.php';
}
