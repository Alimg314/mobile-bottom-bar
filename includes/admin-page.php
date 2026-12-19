<?php
/**
 * Admin settings page, live mobile/tablet preview, multilingual editor, and menu registration for Mobile Bottom Bar.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register top-level admin page in WordPress Dashboard.
 */
function mbb_register_admin_menu() {
	add_menu_page(
		'تنظیمات نوار پایین موبایل',
		'نوار موبایل',
		'manage_options',
		'mobile-bottom-bar',
		'mbb_render_admin_page',
		'dashicons-smartphone',
		59
	);
}
add_action( 'admin_menu', 'mbb_register_admin_menu' );

/**
 * Enqueue WP Color Picker and plugin admin CSS/JS only on the plugin settings page.
 *
 * @param string $hook Current admin screen hook suffix.
 */
function mbb_enqueue_admin_assets( $hook ) {
	if ( 'toplevel_page_mobile-bottom-bar' !== $hook ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style(
		'mbb-admin',
		MBB_PLUGIN_URL . 'assets/admin.css',
		array( 'wp-color-picker' ),
		MBB_VERSION
	);

	wp_enqueue_script(
		'mbb-admin',
		MBB_PLUGIN_URL . 'assets/admin.js',
		array( 'jquery', 'wp-color-picker' ),
		MBB_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'mbb_enqueue_admin_assets' );

/**
 * Render a single collapsible repeater row for a menu item.
 *
 * @param int|string           $index       Row index or '__INDEX__' template placeholder.
 * @param array<string, mixed> $item        Item values.
 * @param string               $name_prefix Input name prefix (supports per-language arrays).
 */
function mbb_render_item_row( $index, $item, $name_prefix = 'mbb_settings[items]' ) {
	$label    = (string) ( $item['label'] ?? '' );
	$raw_type = (string) ( $item['type'] ?? 'link' );
	$type     = in_array( $raw_type, array( 'link', 'home', 'search' ), true ) ? $raw_type : 'link';
	$url      = (string) ( $item['url'] ?? '' );
	$svg      = (string) ( $item['svg'] ?? '' );
	$hide_url = ( 'link' !== $type );

	if ( 'home' === $type ) {
		$meta_text = 'صفحه اصلی (خودکار)';
		$meta_dir  = 'rtl';
	} elseif ( 'search' === $type ) {
		$meta_text = 'پنجره جستجو';
		$meta_dir  = 'rtl';
	} else {
		$meta_text = '' !== $url ? $url : '/';
		$meta_dir  = 'ltr';
	}
	?>
	<div class="mbb-item-row" data-index="<?php echo esc_attr( (string) $index ); ?>">
		<details class="mbb-item-details">
			<summary class="mbb-item-head">
				<span class="mbb-item-title-wrap">
					<span class="mbb-svg-preview"><?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="mbb-item-title-meta">
						<strong class="mbb-item-heading"><?php echo esc_html( '' !== $label ? $label : 'گزینه جدید' ); ?></strong>
						<span class="mbb-item-meta" dir="<?php echo esc_attr( $meta_dir ); ?>"><?php echo esc_html( $meta_text ); ?></span>
					</span>
				</span>
			</summary>

			<div class="mbb-item-body">
				<div class="mbb-item-grid">
					<div class="mbb-field">
						<label>عنوان گزینه</label>
						<input type="text"
							class="regular-text mbb-item-label-input"
							name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( (string) $index ); ?>][label]"
							value="<?php echo esc_attr( $label ); ?>"
							placeholder="مثلاً: خانه" />
					</div>

					<div class="mbb-field">
						<label>نوع عملکرد</label>
						<select class="mbb-item-type-select" name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( (string) $index ); ?>][type]">
							<option value="link" <?php selected( $type, 'link' ); ?>>لینک صفحه دلخواه</option>
							<option value="home" <?php selected( $type, 'home' ); ?>>صفحه اصلی (تشخیص خودکار)</option>
							<option value="search" <?php selected( $type, 'search' ); ?>>باز کردن پنجره جستجو</option>
						</select>
					</div>

					<div class="mbb-field mbb-url-field <?php echo $hide_url ? 'is-hidden' : ''; ?>">
						<label>لینک (URL)</label>
						<input type="text"
							dir="ltr"
							class="regular-text code mbb-item-url-input"
							name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( (string) $index ); ?>][url]"
							value="<?php echo esc_attr( $url ); ?>"
							placeholder="/blog/ یا https://..." />
					</div>

					<div class="mbb-field mbb-field-full">
						<label>کد SVG آیکون (پیشنهاد: <code>viewBox="0 0 24 24"</code> با <code>stroke="currentColor"</code>)</label>
						<textarea rows="3"
							dir="ltr"
							class="large-text code mbb-svg-textarea"
							name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( (string) $index ); ?>][svg]"><?php echo esc_textarea( $svg ); ?></textarea>
					</div>
				</div>
			</div>
		</details>

		<div class="mbb-item-actions">
			<button type="button" class="button button-small mbb-move-up" title="انتقال به بالا" aria-label="انتقال به بالا">▲</button>
			<button type="button" class="button button-small mbb-move-down" title="انتقال به پایین" aria-label="انتقال به پایین">▼</button>
			<button type="button" class="button button-small mbb-remove-item">حذف</button>
		</div>
	</div>
	<?php
}

/**
 * Render and process the admin settings page.
 */
function mbb_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice        = '';
	$update_notice = null;

	if ( isset( $_GET['mbb_check_update'] ) && check_admin_referer( 'mbb_check_update_action' ) ) {
		$update_notice = MBB_GitHub_Updater::instance()->force_check_now();
	}

	if ( isset( $_POST['mbb_action'] ) && check_admin_referer( 'mbb_save_settings_action', 'mbb_nonce' ) ) {
		$action = sanitize_key( wp_unslash( $_POST['mbb_action'] ) );

		if ( 'reset' === $action ) {
			update_option( MBB_OPTION_KEY, mbb_get_default_settings() );
			$notice = 'تنظیمات به حالت پیش‌فرض بازگردانی شد.';
		} elseif ( 'save' === $action ) {
			$raw_settings = isset( $_POST['mbb_settings'] ) && is_array( $_POST['mbb_settings'] ) ? $_POST['mbb_settings'] : array();
			$sanitized    = mbb_sanitize_settings( $raw_settings );
			update_option( MBB_OPTION_KEY, $sanitized );
			$notice = 'تنظیمات نوار پایین موبایل با موفقیت ذخیره شد.';
		}
	}

	$settings       = mbb_get_settings();
	$defaults       = mbb_get_default_settings();
	$icons          = mbb_get_default_icons();
	$active_styles  = mbb_get_active_styles();
	$ml_info        = mbb_get_multilingual_info();
	$is_ml          = ! empty( $ml_info['active'] );
	$active_style   = (string) $settings['active_style'];
	$shadow_opacity = min( 40, max( 0, absint( $settings['shadow_opacity'] ) ) );
	$adv_open       = ( '' !== trim( (string) $settings['hide_header_selectors'] ) || '' !== trim( (string) $settings['custom_mobile_css'] ) );
	$default_lang   = $is_ml ? (string) $ml_info['default_lang'] : '';
	$initial_dir    = $is_ml && isset( $ml_info['languages'][ $default_lang ] ) ? (string) $ml_info['languages'][ $default_lang ]['dir'] : ( is_rtl() ? 'rtl' : 'ltr' );
	?>
	<div class="wrap mbb-admin-wrap">
		<h1>تنظیمات نوار پایین موبایل</h1>
		<p class="description">
			ساخت و کنترل ساده نوار منوی پایین برای موبایل و تبلت با پیش‌نمایش زنده چنداندازه، ۶ استایل مختلف گزینه فعال، پشتیبانی خودکار چندزبانگی (WPML و Polylang) و ویرایشگر جمع‌شونده گزینه‌ها.
			| ساخته‌شده توسط <a href="https://amoghise.ir" target="_blank" rel="noopener noreferrer">علی مقیسه</a>
		</p>

		<div class="mbb-meta-bar">
			<span class="mbb-meta-pill">نسخه افزونه: <strong><?php echo esc_html( MBB_VERSION ); ?></strong></span>
			<span class="mbb-meta-pill">حداقل PHP: <strong><?php echo esc_html( MBB_MIN_PHP ); ?></strong></span>
			<span class="mbb-meta-pill">حداقل وردپرس: <strong><?php echo esc_html( MBB_MIN_WP ); ?></strong></span>
			<?php if ( $is_ml ) : ?>
				<span class="mbb-meta-pill mbb-meta-pill-ml">
					چندزبانگی فعال: <strong><?php echo esc_html( strtoupper( $ml_info['provider'] ) . ' (' . count( $ml_info['languages'] ) . ' زبان)' ); ?></strong>
				</span>
			<?php endif; ?>
			<span class="mbb-meta-pill">
				گیت‌هاب و آپدیت خودکار:
				<a href="<?php echo esc_url( 'https://github.com/' . MBB_GITHUB_REPO ); ?>" target="_blank" rel="noopener noreferrer" dir="ltr"><?php echo esc_html( MBB_GITHUB_REPO ); ?></a>
			</span>
			<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=mobile-bottom-bar&mbb_check_update=1' ), 'mbb_check_update_action' ) ); ?>" class="button button-small mbb-check-update-btn">بررسی آپدیت جدید</a>
		</div>

		<?php if ( is_array( $update_notice ) ) : ?>
			<?php if ( 'update_available' === $update_notice['status'] ) : ?>
				<div class="notice notice-info is-dismissible">
					<p>
						نسخه جدید <strong><?php echo esc_html( $update_notice['version'] ); ?></strong> در گیت‌هاب موجود است!
						<a href="<?php echo esc_url( admin_url( 'update-core.php' ) ); ?>" class="button button-primary button-small" style="margin-right: 8px;">رفتن به صفحه به‌روزرسانی</a>
					</p>
				</div>
			<?php elseif ( 'up_to_date' === $update_notice['status'] ) : ?>
				<div class="notice notice-success is-dismissible">
					<p>افزونه به‌روز است (آخرین نسخه در گیت‌هاب: <strong><?php echo esc_html( $update_notice['version'] ); ?></strong>).</p>
				</div>
			<?php else : ?>
				<div class="notice notice-error is-dismissible">
					<p>
						بررسی آپدیت از گیت‌هاب ناموفق بود. علت فنی:
						<code dir="ltr"><?php echo esc_html( $update_notice['error'] ); ?></code>
					</p>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( '' !== $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="" id="mbbSettingsForm">
			<?php wp_nonce_field( 'mbb_save_settings_action', 'mbb_nonce' ); ?>

			<div class="mbb-editor-layout">
				<div class="mbb-editor-main">
					<div class="mbb-card">
						<h2>۱. رنگ‌بندی، استایل گزینه فعال و سایه</h2>

						<div class="mbb-section-block">
							<span class="mbb-block-label">حالت نمایش گزینه فعال (انتخاب‌شده)</span>
							<div class="mbb-style-grid" role="radiogroup" aria-label="حالت نمایش گزینه فعال">
								<?php foreach ( $active_styles as $style_key => $style_meta ) : ?>
									<label class="mbb-style-option <?php echo $active_style === $style_key ? 'is-selected' : ''; ?>">
										<input type="radio"
											name="mbb_settings[active_style]"
											value="<?php echo esc_attr( $style_key ); ?>"
											class="mbb-active-style-radio"
											<?php checked( $active_style, $style_key ); ?> />
										<span class="mbb-style-mini mbb-mini-<?php echo esc_attr( $style_key ); ?>" aria-hidden="true">
											<span class="mbb-mini-dot"></span>
											<span class="mbb-mini-line"></span>
										</span>
										<span class="mbb-style-text">
											<strong><?php echo esc_html( $style_meta['label'] ); ?></strong>
											<small><?php echo esc_html( $style_meta['desc'] ); ?></small>
										</span>
									</label>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="mbb-color-grid">
							<div class="mbb-color-field-wrap">
								<label for="mbb_bg_color">پس‌زمینه نوار</label>
								<input type="text" id="mbb_bg_color" name="mbb_settings[bg_color]" value="<?php echo esc_attr( $settings['bg_color'] ); ?>" class="mbb-color-field" data-default-color="<?php echo esc_attr( $defaults['bg_color'] ); ?>" />
							</div>
							<div class="mbb-color-field-wrap">
								<label for="mbb_border_color">حاشیه (Border)</label>
								<input type="text" id="mbb_border_color" name="mbb_settings[border_color]" value="<?php echo esc_attr( $settings['border_color'] ); ?>" class="mbb-color-field" data-default-color="<?php echo esc_attr( $defaults['border_color'] ); ?>" />
							</div>
							<div class="mbb-color-field-wrap">
								<label for="mbb_text_color">رنگ متن و آیکون عادی</label>
								<input type="text" id="mbb_text_color" name="mbb_settings[text_color]" value="<?php echo esc_attr( $settings['text_color'] ); ?>" class="mbb-color-field" data-default-color="<?php echo esc_attr( $defaults['text_color'] ); ?>" />
							</div>
							<div class="mbb-color-field-wrap">
								<label for="mbb_active_color">رنگ گزینه فعال</label>
								<input type="text" id="mbb_active_color" name="mbb_settings[active_color]" value="<?php echo esc_attr( $settings['active_color'] ); ?>" class="mbb-color-field" data-default-color="<?php echo esc_attr( $defaults['active_color'] ); ?>" />
							</div>
							<div class="mbb-color-field-wrap mbb-active-bg-wrap <?php echo 'filled' !== $active_style ? 'is-dimmed' : ''; ?>">
								<label for="mbb_active_bg_color">پس‌زمینه گزینه فعال <small class="mbb-only-filled-note">(فقط در حالت کادر رنگی پر)</small></label>
								<input type="text" id="mbb_active_bg_color" name="mbb_settings[active_bg_color]" value="<?php echo esc_attr( $settings['active_bg_color'] ); ?>" class="mbb-color-field" data-default-color="<?php echo esc_attr( $defaults['active_bg_color'] ); ?>" />
							</div>
							<div class="mbb-color-field-wrap">
								<label for="mbb_scroll_bg_color">پس‌زمینه دکمه اسکرول به بالا</label>
								<input type="text" id="mbb_scroll_bg_color" name="mbb_settings[scroll_bg_color]" value="<?php echo esc_attr( $settings['scroll_bg_color'] ); ?>" class="mbb-color-field" data-default-color="<?php echo esc_attr( $defaults['scroll_bg_color'] ); ?>" />
							</div>
							<div class="mbb-color-field-wrap">
								<label for="mbb_scroll_icon_color">رنگ آیکون اسکرول به بالا</label>
								<input type="text" id="mbb_scroll_icon_color" name="mbb_settings[scroll_icon_color]" value="<?php echo esc_attr( $settings['scroll_icon_color'] ); ?>" class="mbb-color-field" data-default-color="<?php echo esc_attr( $defaults['scroll_icon_color'] ); ?>" />
							</div>
							<div class="mbb-color-field-wrap">
								<label for="mbb_shadow_color">رنگ سایه نوار</label>
								<input type="text" id="mbb_shadow_color" name="mbb_settings[shadow_color]" value="<?php echo esc_attr( $settings['shadow_color'] ); ?>" class="mbb-color-field" data-default-color="<?php echo esc_attr( $defaults['shadow_color'] ); ?>" />
							</div>
						</div>

						<div class="mbb-shadow-opacity-row">
							<label for="mbb_shadow_opacity">شدت سایه نوار (<code>0%</code> = بدون سایه)</label>
							<div class="mbb-range-control">
								<input type="range" id="mbb_shadow_opacity" name="mbb_settings[shadow_opacity]" min="0" max="40" step="1" value="<?php echo esc_attr( (string) $shadow_opacity ); ?>" class="mbb-live-input" />
								<span id="mbbShadowOpacityVal" class="mbb-range-badge" dir="ltr"><?php echo esc_html( $shadow_opacity . '%' ); ?></span>
							</div>
						</div>
					</div>

					<div class="mbb-card">
						<h2>۲. اندازه، فونت و تنظیمات نمایش</h2>
						<p class="description">اندازه فونت، آیکون و ارتفاع در موبایل به‌صورت ریسپانسیو و متناسب با عرض صفحه (<code>320px</code> تا <code>768px</code>) تغییر می‌کند؛ مقادیر زیر مبنای عرض استاندارد <code>390px</code> هستند.</p>
						<table class="form-table" role="presentation">
							<tr>
								<th scope="row">فعال‌سازی نوار</th>
								<td>
									<label>
										<input type="checkbox" id="mbb_enabled" name="mbb_settings[enabled]" value="1" <?php checked( ! empty( $settings['enabled'] ) ); ?> />
										نمایش نوار پایین در نسخه موبایل و تبلت
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row"><label for="mbb_breakpoint">حداکثر عرض نمایش (Breakpoint)</label></th>
								<td>
									<input type="number" id="mbb_breakpoint" name="mbb_settings[breakpoint]" value="<?php echo esc_attr( (string) $settings['breakpoint'] ); ?>" min="480" max="1440" class="small-text" /> px
									<p class="description">پیش‌فرض: <code>1024</code> px (موبایل و تبلت).</p>
								</td>
							</tr>
							<tr>
								<th scope="row"><label for="mbb_font_size">سایز فونت متن (px)</label></th>
								<td><input type="number" id="mbb_font_size" name="mbb_settings[font_size]" value="<?php echo esc_attr( (string) $settings['font_size'] ); ?>" min="9" max="22" class="small-text mbb-live-input" /> px</td>
							</tr>
							<tr>
								<th scope="row"><label for="mbb_icon_size">سایز آیکون‌های SVG (px)</label></th>
								<td><input type="number" id="mbb_icon_size" name="mbb_settings[icon_size]" value="<?php echo esc_attr( (string) $settings['icon_size'] ); ?>" min="14" max="40" class="small-text mbb-live-input" /> px</td>
							</tr>
							<tr>
								<th scope="row"><label for="mbb_bar_height">ارتفاع نوار (px)</label></th>
								<td><input type="number" id="mbb_bar_height" name="mbb_settings[bar_height]" value="<?php echo esc_attr( (string) $settings['bar_height'] ); ?>" min="48" max="96" class="small-text mbb-live-input" /> px</td>
							</tr>
							<tr>
								<th scope="row"><label for="mbb_border_radius">گردی گوشه‌ها (Border Radius)</label></th>
								<td><input type="number" id="mbb_border_radius" name="mbb_settings[border_radius]" value="<?php echo esc_attr( (string) $settings['border_radius'] ); ?>" min="0" max="32" class="small-text mbb-live-input" /> px</td>
							</tr>
							<tr>
								<th scope="row">دکمه بازگشت به بالا</th>
								<td>
									<label>
										<input type="checkbox" id="mbb_show_scroll_top" name="mbb_settings[show_scroll_top]" value="1" <?php checked( ! empty( $settings['show_scroll_top'] ) ); ?> />
										نمایش زبانه بازگشت به بالا بالای نوار هنگام اسکرول
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row">پاکسازی ساده هدر موبایل</th>
								<td>
									<p class="description" style="margin-top: 0; margin-bottom: 8px;">وقتی این نوار پایین فعال است، معمولاً دیگر نیازی به منوی همبرگری (☰) یا جستجوی بالای هدر در موبایل نیست. با تیک زدن هر مورد، به‌صورت خودکار در موبایل مخفی می‌شوند:</p>
									<fieldset class="mbb-checkbox-stack">
										<label>
											<input type="checkbox" id="mbb_hide_mobile_menu_toggle" name="mbb_settings[hide_mobile_menu_toggle]" value="1" <?php checked( ! empty( $settings['hide_mobile_menu_toggle'] ) ); ?> />
											مخفی کردن دکمه منوی همبرگری (☰) قالب و المنتور در موبایل
										</label>
										<label>
											<input type="checkbox" id="mbb_hide_mobile_search" name="mbb_settings[hide_mobile_search]" value="1" <?php checked( ! empty( $settings['hide_mobile_search'] ) ); ?> />
											مخفی کردن باکس یا آیکون جستجوی هدر در موبایل
										</label>
									</fieldset>
								</td>
							</tr>
						</table>

						<details class="mbb-sub-panel">
							<summary>تنظیمات اختصاصی نمای تبلت (عرض <code>769px</code> تا Breakpoint)</summary>
							<div class="mbb-sub-panel-body">
								<div class="mbb-item-grid">
									<div class="mbb-field">
										<label for="mbb_tablet_max_width">حداکثر عرض نوار تبلت (px)</label>
										<input type="number" id="mbb_tablet_max_width" name="mbb_settings[tablet_max_width]" value="<?php echo esc_attr( (string) $settings['tablet_max_width'] ); ?>" min="360" max="900" class="small-text mbb-live-input" />
									</div>
									<div class="mbb-field">
										<label for="mbb_tablet_bar_height">ارتفاع نوار تبلت (px)</label>
										<input type="number" id="mbb_tablet_bar_height" name="mbb_settings[tablet_bar_height]" value="<?php echo esc_attr( (string) $settings['tablet_bar_height'] ); ?>" min="48" max="96" class="small-text mbb-live-input" />
									</div>
									<div class="mbb-field">
										<label for="mbb_tablet_font_size">سایز فونت در تبلت (px)</label>
										<input type="number" id="mbb_tablet_font_size" name="mbb_settings[tablet_font_size]" value="<?php echo esc_attr( (string) $settings['tablet_font_size'] ); ?>" min="9" max="22" class="small-text mbb-live-input" />
									</div>
									<div class="mbb-field">
										<label for="mbb_tablet_padding_x">فاصله داخلی چپ و راست (px)</label>
										<input type="number" id="mbb_tablet_padding_x" name="mbb_settings[tablet_padding_x]" value="<?php echo esc_attr( (string) $settings['tablet_padding_x'] ); ?>" min="4" max="32" class="small-text mbb-live-input" />
									</div>
								</div>
							</div>
						</details>

						<details class="mbb-sub-panel" <?php echo $adv_open ? 'open' : ''; ?>>
							<summary>تنظیمات پیشرفته CSS (اختیاری — برای کاربران حرفه‌ای)</summary>
							<div class="mbb-sub-panel-body">
								<div class="mbb-field" style="margin-bottom: 14px;">
									<label for="mbb_hide_header_selectors">سلکتورهای CSS اضافی برای مخفی‌سازی در موبایل</label>
									<input type="text" id="mbb_hide_header_selectors" dir="ltr" name="mbb_settings[hide_header_selectors]" value="<?php echo esc_attr( (string) $settings['hide_header_selectors'] ); ?>" placeholder=".my-header-btn, .custom-search" class="large-text code" />
									<p class="description">اگر قالب شما المان خاصی در هدر دارد که با تیک‌های بالا مخفی نشد، سلکتور CSS آن را (جداشده با کاما) اینجا وارد کنید.</p>
								</div>
								<div class="mbb-field">
									<label for="mbb_custom_mobile_css">استایل سفارشی موبایل (CSS)</label>
									<textarea id="mbb_custom_mobile_css" dir="ltr" rows="3" name="mbb_settings[custom_mobile_css]" class="large-text code" placeholder="/* اختیاری: CSS اضافی فقط برای عرض زیر breakpoint */"><?php echo esc_textarea( (string) $settings['custom_mobile_css'] ); ?></textarea>
									<p class="description">این کد فقط زیر عرض breakpoint روی سایت اعمال می‌شود.</p>
								</div>
							</div>
						</details>
					</div>

					<div class="mbb-card">
						<div class="mbb-card-head">
							<h2>۳. گزینه‌های منو (Menu Items)</h2>
							<div class="mbb-card-actions">
								<?php if ( $is_ml ) : ?>
									<button type="button" class="button button-secondary" id="mbbCopyDefaultLang" style="display: none;">کپی از زبان پیش‌فرض</button>
								<?php endif; ?>
								<button type="button" class="button button-secondary" id="mbbToggleAllItems" aria-expanded="false">
									<span class="mbb-expand-label">باز کردن همه</span>
									<span class="mbb-collapse-label">بستن همه</span>
								</button>
								<button type="button" class="button button-secondary" id="mbbAddItem">+ افزودن گزینه جدید</button>
							</div>
						</div>
						<p class="description">برای ویرایش عنوان، نوع عملکرد، لینک و کد SVG روی هر گزینه کلیک کنید تا باز شود. همچنین می‌توانید گزینه‌ها را جابه‌جا یا حذف کنید.</p>

						<?php if ( $is_ml ) : ?>
							<div class="mbb-lang-tabs" role="tablist" aria-label="زبان‌های سایت" data-default-lang="<?php echo esc_attr( $default_lang ); ?>">
								<?php foreach ( $ml_info['languages'] as $lang_code => $lang_data ) : ?>
									<button type="button"
										role="tab"
										class="mbb-lang-tab <?php echo $lang_code === $default_lang ? 'is-active' : ''; ?>"
										aria-selected="<?php echo $lang_code === $default_lang ? 'true' : 'false'; ?>"
										data-lang="<?php echo esc_attr( $lang_code ); ?>"
										data-dir="<?php echo esc_attr( $lang_data['dir'] ); ?>">
										<?php echo esc_html( $lang_data['name'] ); ?>
										<span class="mbb-lang-code" dir="ltr"><?php echo esc_html( strtoupper( $lang_code ) ); ?></span>
									</button>
								<?php endforeach; ?>
							</div>

							<div id="mbbLangPanels" data-multilingual="1" data-default-lang="<?php echo esc_attr( $default_lang ); ?>">
								<?php foreach ( $ml_info['languages'] as $lang_code => $lang_data ) : ?>
									<?php
									$lang_items = ! empty( $settings['items_by_lang'][ $lang_code ] ) && is_array( $settings['items_by_lang'][ $lang_code ] )
										? $settings['items_by_lang'][ $lang_code ]
										: $settings['items'];
									$prefix     = 'mbb_settings[items_by_lang][' . $lang_code . ']';
									?>
									<div class="mbb-items-list mbb-lang-panel <?php echo $lang_code === $default_lang ? 'is-active' : ''; ?>"
										data-lang="<?php echo esc_attr( $lang_code ); ?>"
										data-dir="<?php echo esc_attr( $lang_data['dir'] ); ?>"
										data-name-prefix="<?php echo esc_attr( $prefix ); ?>"
										<?php echo $lang_code !== $default_lang ? 'hidden' : ''; ?>>
										<?php
										foreach ( $lang_items as $idx => $item ) {
											mbb_render_item_row( $idx, $item, $prefix );
										}
										?>
									</div>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<div id="mbbItemsList" class="mbb-items-list mbb-lang-panel is-active" data-lang="" data-dir="<?php echo esc_attr( is_rtl() ? 'rtl' : 'ltr' ); ?>" data-name-prefix="mbb_settings[items]">
								<?php
								foreach ( $settings['items'] as $idx => $item ) {
									mbb_render_item_row( $idx, $item, 'mbb_settings[items]' );
								}
								?>
							</div>
						<?php endif; ?>
					</div>

					<div class="mbb-submit-bar">
						<button type="submit" name="mbb_action" value="save" class="button button-primary button-large">ذخیره تغییرات</button>
						<button type="submit" name="mbb_action" value="reset" class="button button-secondary button-large" onclick="return confirm('آیا مطمئن هستید که می‌خواهید تنظیمات به حالت پیش‌فرض بازگردد؟');">بازگردانی به پیش‌فرض</button>
					</div>
				</div>

				<aside class="mbb-editor-preview" data-device="390">
					<div class="mbb-card mbb-preview-card" id="mbbLivePreview">
						<div class="mbb-preview-head">
							<div class="mbb-preview-title-row">
								<h2>پیش‌نمایش زنده</h2>
								<span class="mbb-preview-size-badge" id="mbbPreviewSizeBadge" dir="ltr">390 × 844 px</span>
							</div>
							<div class="mbb-device-switcher" role="group" aria-label="انتخاب اندازه صفحه پیش‌نمایش">
								<button type="button" class="mbb-device-btn" data-device="360">موبایل کوچک<small dir="ltr">360px</small></button>
								<button type="button" class="mbb-device-btn is-active" data-device="390">موبایل<small dir="ltr">390px</small></button>
								<button type="button" class="mbb-device-btn" data-device="768">تبلت<small dir="ltr">768px</small></button>
							</div>
							<span class="mbb-preview-hint">برای تست حالت فعال روی گزینه‌ها کلیک کنید</span>
						</div>
						<div class="mbb-phone-frame">
							<div class="mbb-phone-screen">
								<div class="mbb-phone-viewport" id="mbbPhoneViewport" dir="<?php echo esc_attr( $initial_dir ); ?>">
									<div class="mbb-phone-statusbar" aria-hidden="true">
										<span class="mbb-phone-time">9:41</span>
										<span class="mbb-phone-island"></span>
										<span class="mbb-phone-indicators">
											<svg viewBox="0 0 24 14" width="22" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="18" height="8" rx="2"></rect><line x1="22" y1="5.5" x2="22" y2="8.5"></line><rect x="3.5" y="5.2" width="11" height="3.6" rx="0.8" fill="currentColor" stroke="none"></rect></svg>
										</span>
									</div>
									<div class="mbb-phone-content">
										<div class="mbb-phone-header">
											<span class="mbb-phone-dot"></span>
											<span class="mbb-phone-brand"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'پیش‌نمایش سایت' ); ?></span>
										</div>
										<div class="mbb-phone-skeleton">
											<div class="mbb-skel-hero"></div>
											<div class="mbb-skel-row"></div>
											<div class="mbb-skel-row short"></div>
											<div class="mbb-skel-cards">
												<span></span>
												<span></span>
											</div>
											<div class="mbb-skel-list">
												<span></span>
												<span></span>
											</div>
										</div>
									</div>
									<div class="mbb-preview-bar-wrap" id="mbbPreviewWrap" dir="<?php echo esc_attr( $initial_dir ); ?>">
										<div class="mbb-preview-scroll-tab" id="mbbPreviewScroll" title="دکمه بازگشت به بالا">
											<svg viewBox="0 0 24 24" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="6 11 12 5 18 11"></polyline></svg>
										</div>
										<div class="mbb-preview-nav mbb-style-<?php echo esc_attr( $active_style ); ?>" id="mbbPreviewNav"></div>
									</div>
									<div class="mbb-phone-home-indicator" aria-hidden="true"></div>
								</div>
							</div>
						</div>
					</div>
				</aside>
			</div>
		</form>

		<script type="text/template" id="mbbItemTemplate">
			<?php
			mbb_render_item_row(
				'__INDEX__',
				array(
					'label' => 'گزینه جدید',
					'type'  => 'link',
					'url'   => '/',
					'svg'   => $icons['home'],
				),
				'__PREFIX__'
			);
			?>
		</script>
	</div>
	<?php
}
