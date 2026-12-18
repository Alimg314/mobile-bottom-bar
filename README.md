# Mobile Bottom Bar for WordPress

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759B?logo=wordpress&logoColor=white)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL--2.0%2B-green.svg)](./LICENSE)
[![Release](https://img.shields.io/github/v/release/Alimg314/mobile-bottom-bar)](https://github.com/Alimg314/mobile-bottom-bar/releases/latest)

**Languages:** [English](#english) • [فارسی](#فارسی) • [Русский](#русский)

---

<a id="english"></a>

## English — Simpler Creation & Control of a Mobile Bottom Menu Bar

**Mobile Bottom Bar** is a lightweight, theme-independent WordPress plugin built for **simpler creation and effortless control of a mobile bottom navigation menu bar**. Instead of writing custom theme templates or heavy CSS/JS snippets, you can design, organize, and preview your mobile bottom menu directly from the WordPress dashboard.

### Key Features

- **Accurate True-to-Scale Mobile Live Preview (`390 × 844 px`):** Watch every change to colors, font size, SVG icon size, bar height, border radius, scroll-to-top tab, and menu items update immediately inside a proportional mobile viewport that stays sticky alongside all settings—including the Menu Items editor.
- **Collapsible Menu Item Editor (Accordion):** Each menu item stays neatly collapsed with its icon, title, and target summary, expanding on click to edit its label, action type, URL, and inline SVG—plus an **Expand All / Collapse All** toggle.
- **Full Color Customization:** Configure bar background, border, default text/icon, active text/icon, active pill background, and scroll-to-top button colors with WordPress Color Picker.
- **3 Flexible Action Types per Item:**
  1. **Custom Page Link** (automatic active state matching by URL path)
  2. **Home Page (Auto-Detected)** — automatically resolves `home_url('/')` and `is_front_page()` / `is_home()`
  3. **Standalone Live Search Modal** — built-in slide-up search sheet powered by the WordPress REST API (`/wp-json/wp/v2/search`) with standard `/?s=...` fallback (no page-builder widget required)
- **Mobile Header Cleanup & Custom CSS:** Hide redundant theme hamburger toggles or header elements below your chosen breakpoint (`480–1440 px`) and add mobile-only custom CSS.
- **One-Click WordPress Auto-Updates via GitHub Releases:** Checks [`Alimg314/mobile-bottom-bar`](https://github.com/Alimg314/mobile-bottom-bar) directly from the WordPress Plugins screen.

### Quick Installation

1. Download **`mobile-bottom-bar.zip`** from the [latest Release](https://github.com/Alimg314/mobile-bottom-bar/releases/latest).
2. In your WordPress dashboard, go to **Plugins → Add New → Upload Plugin**, upload the ZIP file, and activate it.
3. Open **Mobile Bar** in the dashboard menu to configure and preview your bottom navigation bar.

### Requirements

- **Current Version:** `1.2.0`
- **WordPress:** `6.0+` (tested up to `6.7`)
- **PHP:** `7.4+`
- **Author:** Ali Moghiseh — [amoghise.ir](https://amoghise.ir)

---

<a id="فارسی"></a>

<div dir="rtl">

## فارسی — افزونه ساخت و کنترل ساده‌تر نوار منوی پایین در موبایل

افزونه **نوار پایین موبایل (Mobile Bottom Bar)** یک افزونه سبک و مستقل برای وردپرس است که برای **ساخت و کنترل ساده‌تر نوار منوی پایین در موبایل و تبلت** طراحی شده است؛ به‌طوری که بدون نیاز به کدنویسی یا وابستگی به قالب و صفحه‌ساز، می‌توانید ظاهر، چیدمان و گزینه‌های منوی پایین موبایل را به‌سادگی در پیشخوان وردپرس بسازید و مدیریت کنید. ساخته‌شده توسط **[علی مقیسه](https://amoghise.ir)**.

### امکانات کلیدی

- **پیش‌نمایش زنده موبایل با ابعاد دقیق (`390 × 844 px`):** مشاهده آنی و واقعی تغییرات رنگ‌ها، سایز فونت، اندازه آیکون‌ها، ارتفاع نوار، گردی گوشه‌ها، دکمه بازگشت به بالا و گزینه‌ها در یک قاب استاندارد موبایل که در کنار تمام تنظیمات (از جمله گزینه‌های منو) به‌صورت چسبان همراه صفحه باقی می‌ماند.
- **تنظیمات جمع‌شونده برای گزینه‌های منو (Accordion):** هر گزینه به‌صورت خلاصه و جمع‌شده نمایش داده می‌شود و با کلیک روی آن باز می‌شود تا عنوان، نوع عملکرد، لینک و کد SVG آن را ویرایش کنید (همراه با دکمه **باز کردن / بستن همه**).
- **شخصی‌سازی کامل رنگ‌ها:** رنگ پس‌زمینه نوار، حاشیه، متن/آیکون عادی، متن/آیکون فعال، پس‌زمینه گزینه فعال و دکمه بازگشت به بالا.
- **۳ نوع عملکرد برای هر گزینه:**
  1. **لینک صفحه دلخواه** (هایلایت خودکار بر اساس مسیر URL)
  2. **صفحه اصلی (تشخیص خودکار)** — تشخیص خودکار آدرس صفحه اصلی سایت (`home_url('/')` / `is_front_page()`)
  3. **جستجوی زنده مستقل** — پنجره جستجوی کشویی متصل به WordPress REST API (`/wp-json/wp/v2/search`) و فرم استاندارد `/?s=...` (بدون نیاز به المنتور یا ابزارک جستجوی قالب)
- **کنترل هدر موبایل:** امکان مخفی‌سازی منوی همبرگری یا بخش‌های اضافه هدر در موبایل با سلکتور CSS + باکس استایل سفارشی موبایل.
- **آپدیت خودکار وردپرس از گیت‌هاب:** بررسی مستقیم انتشارهای جدید (`GitHub Releases`) و نمایش اعلان به‌روزرسانی یک‌کلیکه در صفحه افزونه‌های وردپرس.

### نصب سریع

1. فایل **`mobile-bottom-bar.zip`** را از بخش [Releases](https://github.com/Alimg314/mobile-bottom-bar/releases/latest) دانلود کنید.
2. در پیشخوان وردپرس به مسیر **افزونه‌ها ← افزودن افزونه ← بارگذاری افزونه** بروید و فایل زیپ را نصب و فعال کنید.
3. از منوی پیشخوان وارد بخش **نوار موبایل** شوید و ظاهر نوار را با پیش‌نمایش زنده تنظیم کنید.

### مشخصات فنی

- **نسخه فعلی:** `1.2.0`
- **حداقل نسخه وردپرس:** `6.0` (تست‌شده تا `6.7`)
- **حداقل نسخه PHP:** `7.4`
- **سازنده:** علی مقیسه — [amoghise.ir](https://amoghise.ir)

</div>

---

<a id="русский"></a>

## Русский — Более простое создание и управление нижней панелью меню на мобильных устройствах

**Mobile Bottom Bar** — это лёгкий, независимый от темы плагин для WordPress, созданный для **более простого создания и удобного управления нижней панелью навигационного меню на мобильных устройствах и планшетах**. Вы можете без единой строчки кода настроить внешний вид, цвета, размеры и пункты меню прямо из консоли WordPress.

### Основные возможности

- **Точный живой предпросмотр экрана телефона (`390 × 844 px`):** мгновенное отображение любых изменений цветов, размера шрифта и иконок SVG, высоты панели, скругления углов, кнопки прокрутки вверх и пунктов меню в реальных пропорциях мобильного экрана. Предпросмотр остаётся закреплённым (sticky) сбоку на протяжении всей страницы настроек, включая блок пунктов меню.
- **Сворачиваемый редактор пунктов меню (аккордеон):** каждый пункт меню отображается компактно (иконка, заголовок и целевая ссылка) и раскрывается по клику для редактирования названия, типа действия, URL и SVG-кода — также доступна кнопка **Открыть все / Свернуть все**.
- **Полная настройка цветовой схемы:** фон панели, граница, цвет обычного текста и иконок, цвет активного элемента, фон активного элемента и цвета кнопки «Наверх».
- **3 типа действий для каждого пункта меню:**
  1. **Произвольная ссылка** (автоматическая подсветка активного пути URL)
  2. **Главная страница (автоопределение)** — автоматически определяет `home_url('/')` и `is_front_page()` / `is_home()`
  3. **Встроенный живой поиск** — выдвижное окно поиска через WordPress REST API (`/wp-json/wp/v2/search`) с резервным переходом на стандартную форму `/?s=...`
- **Контроль мобильной шапки и свой CSS:** скрытие лишних элементов шапки темы (например, кнопки-гамбургера) ниже заданного брейкпоинта (`480–1440 px`) и поле для мобильного CSS.
- **Автообновления WordPress через GitHub Releases:** прямая проверка новых релизов в репозитории [`Alimg314/mobile-bottom-bar`](https://github.com/Alimg314/mobile-bottom-bar) и обновление в один клик из админки WordPress.

### Быстрая установка

1. Скачайте файл **`mobile-bottom-bar.zip`** из раздела [Releases](https://github.com/Alimg314/mobile-bottom-bar/releases/latest).
2. В консоли WordPress перейдите в **Плагины → Добавить новый → Загрузить плагин**, выберите ZIP-архив, установите и активируйте плагин.
3. Откройте раздел **نوار موبایل** (Мобильная панель) в меню консоли, чтобы настроить меню с живым предпросмотром.

### Технические требования

- **Текущая версия:** `1.2.0`
- **Минимальная версия WordPress:** `6.0` (протестировано до `6.7`)
- **Минимальная версия PHP:** `7.4`
- **Автор:** Али Могисе (Ali Moghiseh) — [amoghise.ir](https://amoghise.ir)
