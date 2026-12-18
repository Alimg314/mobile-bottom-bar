<?php
/**
 * Plugin Name:       نوار پایین موبایل (Mobile Bottom Bar)
 * Plugin URI:        https://github.com/Alimg314/mobile-bottom-bar
 * Description:       افزونه وردپرس برای ساخت و کنترل ساده‌تر نوار منوی پایین در موبایل با پیش‌نمایش زنده و دقیق موبایل، ویرایشگر جمع‌شونده گزینه‌ها، تشخیص خودکار صفحه اصلی، جستجوی مستقل و دریافت خودکار آپدیت از گیت‌هاب.
 * Version:           1.2.0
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

define( 'MBB_VERSION', '1.2.0' );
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
 * Neutral default plugin settings suitable for any WordPress site.
 *
 * @return array<string, mixed>
 */
function mbb_get_default_settings() {
	$icons = mbb_get_default_icons();

	return array(
		'enabled'               => 1,
		'breakpoint'            => 1024,
		'bg_color'              => '#FFFFFF',
		'border_color'          => '#E2E8F0',
		'text_color'            => '#334155',
		'active_color'          => '#FFFFFF',
		'active_bg_color'       => '#2563EB',
		'scroll_bg_color'       => '#FFFFFF',
		'scroll_icon_color'     => '#334155',
		'font_size'             => 11,
		'icon_size'             => 21,
		'bar_height'            => 62,
		'border_radius'         => 18,
		'show_scroll_top'       => 1,
		'hide_header_selectors' => '',
		'custom_mobile_css'     => '',
		'items'                 => array(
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
 * Sanitize complete settings array before saving.
 *
 * @param array<string, mixed> $input Raw form payload.
 * @return array<string, mixed>
 */
function mbb_sanitize_settings( $input ) {
	$defaults = mbb_get_default_settings();
	$input    = is_array( $input ) ? $input : array();

	$clean = array(
		'enabled'               => ! empty( $input['enabled'] ) ? 1 : 0,
		'breakpoint'            => min( 1440, max( 480, absint( $input['breakpoint'] ?? $defaults['breakpoint'] ) ) ),
		'bg_color'              => mbb_sanitize_hex_with_fallback( $input['bg_color'] ?? '', $defaults['bg_color'] ),
		'border_color'          => mbb_sanitize_hex_with_fallback( $input['border_color'] ?? '', $defaults['border_color'] ),
		'text_color'            => mbb_sanitize_hex_with_fallback( $input['text_color'] ?? '', $defaults['text_color'] ),
		'active_color'          => mbb_sanitize_hex_with_fallback( $input['active_color'] ?? '', $defaults['active_color'] ),
		'active_bg_color'       => mbb_sanitize_hex_with_fallback( $input['active_bg_color'] ?? '', $defaults['active_bg_color'] ),
		'scroll_bg_color'       => mbb_sanitize_hex_with_fallback( $input['scroll_bg_color'] ?? '', $defaults['scroll_bg_color'] ),
		'scroll_icon_color'     => mbb_sanitize_hex_with_fallback( $input['scroll_icon_color'] ?? '', $defaults['scroll_icon_color'] ),
		'font_size'             => min( 22, max( 9, absint( $input['font_size'] ?? $defaults['font_size'] ) ) ),
		'icon_size'             => min( 40, max( 14, absint( $input['icon_size'] ?? $defaults['icon_size'] ) ) ),
		'bar_height'            => min( 96, max( 48, absint( $input['bar_height'] ?? $defaults['bar_height'] ) ) ),
		'border_radius'         => min( 32, max( 0, absint( $input['border_radius'] ?? $defaults['border_radius'] ) ) ),
		'show_scroll_top'       => ! empty( $input['show_scroll_top'] ) ? 1 : 0,
		'hide_header_selectors' => mbb_sanitize_selectors( $input['hide_header_selectors'] ?? '' ),
		'custom_mobile_css'     => mbb_sanitize_custom_css( $input['custom_mobile_css'] ?? '' ),
		'items'                 => array(),
	);

	if ( ! empty( $input['items'] ) && is_array( $input['items'] ) ) {
		foreach ( $input['items'] as $raw_item ) {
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

			$clean['items'][] = array(
				'label' => $label,
				'type'  => $type,
				'url'   => ( 'link' === $type ) ? $url : '',
				'svg'   => $svg,
			);
		}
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
	if ( is_admin() || empty( $settings['enabled'] ) || empty( $settings['items'] ) ) {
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
			'homeUrl'       => esc_url_raw( home_url( '/' ) ),
			'noResultsText' => 'نتیجه‌ای یافت نشد.',
			'searchingText' => 'در حال جستجو...',
			'errorText'     => 'خطا در دریافت نتایج. دکمه جستجو را بزنید.',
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

	$breakpoint      = absint( $settings['breakpoint'] );
	$tablet_min      = 769;
	$bg_color        = esc_attr( $settings['bg_color'] );
	$border_color    = esc_attr( $settings['border_color'] );
	$text_color      = esc_attr( $settings['text_color'] );
	$active_color    = esc_attr( $settings['active_color'] );
	$active_bg_color = esc_attr( $settings['active_bg_color'] );
	$scroll_bg_color = esc_attr( $settings['scroll_bg_color'] );
	$scroll_icon     = esc_attr( $settings['scroll_icon_color'] );
	$font_size       = absint( $settings['font_size'] );
	$icon_size       = absint( $settings['icon_size'] );
	$bar_height      = absint( $settings['bar_height'] );
	$border_radius   = absint( $settings['border_radius'] );
	$hide_selectors  = trim( (string) $settings['hide_header_selectors'] );
	$custom_css      = trim( (string) $settings['custom_mobile_css'] );
	$home_url        = home_url( '/' );
	$home_path       = wp_parse_url( $home_url, PHP_URL_PATH );
	$home_path       = $home_path ? $home_path : '/';
	$is_home_active  = is_front_page() || is_home();
	$has_search_item = false;

	foreach ( $settings['items'] as $item ) {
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
		--mbb-scroll-bg: <?php echo $scroll_bg_color; ?>;
		--mbb-scroll-icon: <?php echo $scroll_icon; ?>;
		--mbb-font-size: <?php echo $font_size; ?>px;
		--mbb-icon-size: <?php echo $icon_size; ?>px;
		--mbb-height: <?php echo $bar_height; ?>px;
		--mbb-radius: <?php echo $border_radius; ?>px;
	}
	.mbb-wrap,
	.mbb-search-modal {
		display: none;
	}
	@media (max-width: <?php echo $breakpoint; ?>px) {
		body {
			padding-bottom: calc(var(--mbb-height) + 26px + env(safe-area-inset-bottom, 0px)) !important;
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
			left: 12px;
			right: 12px;
			z-index: 9998;
			font-family: inherit;
			direction: rtl;
		}
		.mbb-scroll-top {
			position: absolute;
			bottom: 100%;
			left: 50%;
			transform: translateX(-50%) translateY(8px);
			width: 44px !important;
			height: 32px !important;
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
			box-shadow: 0 -4px 14px rgba(15, 23, 42, 0.08);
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
			stroke-width: 2.1;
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
			box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
			height: var(--mbb-height);
			padding: 5px 6px;
			box-sizing: border-box;
		}
		.mbb-item {
			flex: 1 1 0;
			min-width: 0;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 4px;
			text-decoration: none !important;
			color: var(--mbb-text);
			background: transparent;
			border: 0;
			border-radius: calc(var(--mbb-radius) - 6px);
			font-family: inherit;
			font-size: var(--mbb-font-size);
			font-weight: 600;
			line-height: 1.2;
			padding: 4px 3px;
			margin: 0;
			cursor: pointer;
			-webkit-tap-highlight-color: transparent;
			transition: color 0.2s ease, background-color 0.2s ease, transform 0.15s ease;
		}
		.mbb-item svg {
			width: var(--mbb-icon-size);
			height: var(--mbb-icon-size);
			display: block;
			flex-shrink: 0;
			color: inherit;
		}
		.mbb-item span {
			display: block;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
			max-width: 100%;
		}
		.mbb-item.is-active,
		.mbb-item:active {
			color: var(--mbb-active) !important;
			background-color: var(--mbb-active-bg);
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
			direction: rtl;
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
			padding: 4px 12px 4px 5px;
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
			background: var(--mbb-active-bg);
			color: var(--mbb-active);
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
			border-color: var(--mbb-active-bg);
			background: var(--mbb-active-bg);
			color: var(--mbb-active);
		}
		.mbb-search-status {
			padding: 10px 6px 2px;
			font-size: 12px;
			color: #64748B;
			text-align: center;
		}
	}
	<?php if ( $breakpoint >= $tablet_min ) : ?>
	@media (min-width: <?php echo $tablet_min; ?>px) and (max-width: <?php echo $breakpoint; ?>px) {
		.mbb-wrap {
			left: 50%;
			right: auto;
			transform: translateX(-50%);
			width: min(560px, calc(100% - 40px));
		}
		.mbb-nav {
			padding: 5px 12px;
		}
	}
	<?php endif; ?>
	</style>

	<div class="mbb-wrap" id="mbbBar">
		<?php if ( ! empty( $settings['show_scroll_top'] ) ) : ?>
		<button type="button" id="mbbScrollTop" class="mbb-scroll-top" aria-label="بازگشت به بالا">
			<svg viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="6 11 12 5 18 11"></polyline></svg>
		</button>
		<?php endif; ?>
		<nav class="mbb-nav" aria-label="منوی سریع موبایل">
			<?php foreach ( $settings['items'] as $item ) : ?>
				<?php
				$label = (string) ( $item['label'] ?? '' );
				$type  = (string) ( $item['type'] ?? 'link' );
				$url   = (string) ( $item['url'] ?? '/' );
				$svg   = (string) ( $item['svg'] ?? '' );
				?>
				<?php if ( 'search' === $type ) : ?>
					<button type="button" class="mbb-item" data-mbb-action="search" aria-label="<?php echo esc_attr( $label ? $label : 'جستجو' ); ?>">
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
	<div class="mbb-search-modal" id="mbbSearchModal" role="dialog" aria-modal="true" aria-labelledby="mbbSearchTitle" hidden>
		<div class="msmb-search-sheet mbb-search-sheet">
			<div class="mbb-search-head">
				<span class="mbb-search-title" id="mbbSearchTitle"><?php echo esc_html( sprintf( 'جستجو در %s', get_bloginfo( 'name' ) ) ); ?></span>
				<button type="button" class="mbb-search-close" id="mbbSearchClose" aria-label="بستن جستجو">&times;</button>
			</div>
			<form class="mbb-search-form" action="<?php echo esc_url( $home_url ); ?>" method="get">
				<input type="search" name="s" id="mbbSearchInput" class="mbb-search-input" placeholder="عبارت مورد نظر را بنویسید..." autocomplete="off" />
				<button type="submit" class="mbb-search-submit" aria-label="جستجو">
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
 * Lightweight GitHub Releases auto-updater using native WordPress Update APIs.
 */
class MBB_GitHub_Updater {

	/**
	 * Transient cache key for GitHub latest release payload.
	 */
	const CACHE_KEY = 'mbb_github_release_info';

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
	 * Wire WordPress update filters.
	 */
	public function __construct() {
		$this->plugin_basename = plugin_basename( MBB_PLUGIN_FILE );

		add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'check_for_update' ) );
		add_filter( 'plugins_api', array( $this, 'plugin_info' ), 20, 3 );
		add_filter( 'upgrader_source_selection', array( $this, 'normalize_extracted_dir' ), 10, 4 );
	}

	/**
	 * Fetch latest release details from GitHub API with 6-hour caching.
	 *
	 * @param bool $force_refresh Bypass transient cache when true.
	 * @return array<string, mixed>|null
	 */
	public function get_release_info( $force_refresh = false ) {
		if ( ! $force_refresh ) {
			$cached = get_transient( self::CACHE_KEY );
			if ( is_array( $cached ) ) {
				return $cached;
			}
			if ( 'none' === $cached ) {
				return null;
			}
		}

		$api_url  = sprintf( 'https://api.github.com/repos/%s/releases/latest', MBB_GITHUB_REPO );
		$response = wp_remote_get(
			$api_url,
			array(
				'timeout' => 10,
				'headers' => array(
					'Accept'     => 'application/vnd.github+json',
					'User-Agent' => 'WordPress/' . get_bloginfo( 'version' ) . '; ' . home_url( '/' ),
				),
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			set_transient( self::CACHE_KEY, 'none', HOUR_IN_SECONDS );
			return null;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $data ) || empty( $data['tag_name'] ) ) {
			set_transient( self::CACHE_KEY, 'none', HOUR_IN_SECONDS );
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
			set_transient( self::CACHE_KEY, 'none', HOUR_IN_SECONDS );
			return null;
		}

		$info = array(
			'version'      => $version,
			'package'      => $package,
			'url'          => ! empty( $data['html_url'] ) ? esc_url_raw( (string) $data['html_url'] ) : 'https://github.com/' . MBB_GITHUB_REPO,
			'published_at' => ! empty( $data['published_at'] ) ? sanitize_text_field( (string) $data['published_at'] ) : '',
			'body'         => ! empty( $data['body'] ) ? wp_kses_post( wpautop( (string) $data['body'] ) ) : '',
		);

		set_transient( self::CACHE_KEY, $info, 6 * HOUR_IN_SECONDS );
		return $info;
	}

	/**
	 * Inject update metadata when a newer GitHub Release exists.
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

		$update_obj = (object) array(
			'slug'         => $this->plugin_slug,
			'plugin'       => $this->plugin_basename,
			'new_version'  => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'requires'     => MBB_MIN_WP,
			'tested'       => MBB_TESTED_WP,
			'requires_php' => MBB_MIN_PHP,
		);

		if ( version_compare( MBB_VERSION, $release['version'], '<' ) ) {
			$transient->response[ $this->plugin_basename ] = $update_obj;
		} else {
			$transient->no_update[ $this->plugin_basename ] = $update_obj;
		}

		return $transient;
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
				'description'  => '<p>افزونه وردپرس برای ساخت و کنترل ساده‌تر نوار منوی پایین در موبایل و تبلت با پیش‌نمایش زنده و دقیق موبایل، ویرایشگر جمع‌شونده گزینه‌ها، تشخیص خودکار صفحه اصلی، جستجوی زنده مستقل و تغییر کامل رنگ‌ها، سایزها و کدهای SVG.</p>',
				'installation' => '<p>فایل زیپ افزونه را از مسیر افزونه‌ها بارگذاری و فعال کنید، سپس از منوی <strong>نوار موبایل</strong> تنظیمات دلخواه را اعمال کنید.</p>',
				'changelog'    => ! empty( $release['body'] ) ? $release['body'] : '<p>نسخه ' . esc_html( $version ) . ' منتشرشده در گیت‌هاب.</p>',
			),
		);
	}

	/**
	 * Ensure GitHub zipball root folder names (e.g. Alimg314-mobile-bottom-bar-abc123) normalize to mobile-bottom-bar/.
	 *
	 * @param string        $source        Extracted folder path.
	 * @param string        $remote_source Remote temp dir.
	 * @param \WP_Upgrader  $upgrader      WP_Upgrader instance.
	 * @param array         $hook_extra    Extra hook context.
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
 * Add direct "Settings" action link on the WordPress Plugins list page.
 *
 * @param array<int, string> $links Existing plugin action links.
 * @return array<int, string>
 */
function mbb_plugin_action_links( $links ) {
	$settings_url  = admin_url( 'admin.php?page=mobile-bottom-bar' );
	$settings_link = '<a href="' . esc_url( $settings_url ) . '">تنظیمات</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'mbb_plugin_action_links' );

if ( is_admin() ) {
	new MBB_GitHub_Updater();
	require_once MBB_PLUGIN_DIR . 'includes/admin-page.php';
}
