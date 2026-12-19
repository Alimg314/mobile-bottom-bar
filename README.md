# Mobile Bottom Bar for WordPress

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759B?logo=wordpress&logoColor=white)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL--2.0%2B-green.svg)](./LICENSE)
[![Release](https://img.shields.io/github/v/release/Alimg314/mobile-bottom-bar)](https://github.com/Alimg314/mobile-bottom-bar/releases/latest)

**Languages:** [English](#english) • [فارسی](#فارسی) • [Русский](#русский)

---

<a id="english"></a>

## English — Simpler Creation & Control of a Mobile Bottom Menu Bar

**Mobile Bottom Bar** is a lightweight, theme-independent WordPress plugin built for **simpler creation and effortless control of a mobile bottom navigation menu bar**. Design, organize, localize, and preview your mobile & tablet bottom menu directly from the WordPress dashboard—no custom CSS/JS required.

### Key Features

- **Multi-Device True-to-Scale Live Preview (`360px` / `390px` / `768px`):** Switch between compact phone (`360×780`), standard phone (`390×844`), and tablet (`768×1024`) inside a sticky proportional preview alongside all settings—including the Menu Items editor.
- **6 Active Item Styles:** Choose between **Filled Pill**, **Transparent (Icon & Label Color)**, **Transparent (Icon Color Only)**, **Colored Outline Border**, **Top Indicator Line**, and **Bottom Indicator Dot**.
- **Built-in Multilingual Support (WPML & Polylang):** Automatically detects active languages (`fa`, `en`, `ar`, `tr`, `ru`, …), gives each language its own Menu Items tab, adapts `RTL`/`LTR` direction and UI strings automatically, and uses exact root matching for language home paths (`/en`, `/ar`, `/tr`).
- **Fluid Responsive Scaling:** Font size, SVG icon size, and bar height smoothly scale across phone widths (`320px–768px`) using CSS `clamp()`, plus dedicated **Tablet View Settings** (max width, height, font size, horizontal padding).
- **Shadow & Color Controls:** Customize every bar color plus **Shadow Color & Intensity** (`0%–40%`).
- **One-Click Mobile Header Cleanup:** Simple checkboxes to hide redundant mobile hamburger toggles and header search boxes—while keeping optional advanced CSS selectors neatly collapsed.
- **Collapsible Menu Item Editor (Accordion):** Each menu item starts collapsed with its icon, title, and target summary, expanding on click (with **Expand All / Collapse All**).
- **One-Click WordPress Auto-Updates via GitHub Releases:** Checks [`Alimg314/mobile-bottom-bar`](https://github.com/Alimg314/mobile-bottom-bar) directly from the WordPress Plugins screen.

### Quick Installation

1. Download **`mobile-bottom-bar.zip`** from the [latest Release](https://github.com/Alimg314/mobile-bottom-bar/releases/latest).
2. In your WordPress dashboard, go to **Plugins → Add New → Upload Plugin**, upload the ZIP file, and activate it.
3. Open **Mobile Bar** in the dashboard menu to configure and preview your bottom navigation bar.

### Requirements

- **Current Version:** `1.3.1`
- **WordPress:** `6.0+` (tested up to `6.7`)
- **PHP:** `7.4+`
- **Author:** Ali Moghiseh — [amoghise.ir](https://amoghise.ir)

---

<a id="فارسی"></a>

<div dir="rtl">

## فارسی — افزونه ساخت و کنترل ساده‌تر نوار منوی پایین در موبایل

افزونه **نوار پایین موبایل (Mobile Bottom Bar)** یک افزونه سبک و مستقل برای وردپرس است که برای **ساخت و کنترل ساده‌تر نوار منوی پایین در موبایل و تبلت** طراحی شده است؛ به‌طوری که بدون نیاز به کدنویسی یا وابستگی به قالب و صفحه‌ساز، می‌توانید ظاهر، استایل گزینه فعال، سایه، زبان‌ها و چیدمان منو را به‌سادگی در پیشخوان وردپرس بسازید و مدیریت کنید. ساخته‌شده توسط **[علی مقیسه](https://amoghise.ir)**.

### امکانات کلیدی

- **پیش‌نمایش زنده چنداندازه (`360px` / `390px` / `768px`):** جابه‌جایی آنی بین موبایل کوچک (`360×780`)، موبایل استاندارد (`390×844`) و تبلت (`768×1024`) در کنار تمام بخش‌های تنظیمات (به‌صورت چسبان) با مقیاس واقعی و جهت خودکار `RTL/LTR`.
- **۶ استایل برای گزینه فعال:** کادر رنگی پر، شفاف (رنگ آیکون و متن)، شفاف (فقط رنگ آیکون)، کادر توخالی با حاشیه رنگی، خط نشانگر بالا و نقطه نشانگر پایین.
- **پشتیبانی خودکار چندزبانگی (WPML و Polylang):** تشخیص خودکار زبان‌های سایت، تب اختصاصی گزینه‌های منو برای هر زبان (همراه با دکمه کپی از زبان پیش‌فرض)، تطبیق خودکار `RTL/LTR` و تشخیص دقیق صفحه خانه زبان‌ها (`/en`، `/ar`، `/tr`).
- **طراحی کاملاً ریسپانسیو و سیال:** مقیاس‌بندی خودکار سایز فونت، آیکون و ارتفاع نوار بین `320px` تا `768px` با `clamp()` به همراه بخش اختصاصی **تنظیمات نمای تبلت**.
- **تنظیم کامل رنگ و سایه:** تغییر تمام رنگ‌ها به همراه کنترل **رنگ و شدت سایه نوار (`0%` تا `40%`)**.
- **پاکسازی ساده هدر موبایل:** دو تیک آماده برای مخفی‌سازی خودکار دکمه منوی همبرگری (☰) و باکس جستجوی هدر در موبایل (همراه با بخش جمع‌شونده تنظیمات پیشرفته CSS برای کاربران حرفه‌ای).
- **تنظیمات جمع‌شونده برای گزینه‌های منو (Accordion):** هر گزینه به‌صورت خلاصه و جمع‌شده نمایش داده می‌شود و با کلیک باز می‌شود (همراه با دکمه **باز کردن / بستن همه**).
- **آپدیت خودکار وردپرس از گیت‌هاب:** بررسی مستقیم انتشارهای جدید (`GitHub Releases`) و به‌روزرسانی یک‌کلیکه در صفحه افزونه‌های وردپرس.

### نصب سریع

1. فایل **`mobile-bottom-bar.zip`** را از بخش [Releases](https://github.com/Alimg314/mobile-bottom-bar/releases/latest) دانلود کنید.
2. در پیشخوان وردپرس به مسیر **افزونه‌ها ← افزودن افزونه ← بارگذاری افزونه** بروید و فایل زیپ را نصب و فعال کنید.
3. از منوی پیشخوان وارد بخش **نوار موبایل** شوید و ظاهر نوار را با پیش‌نمایش زنده تنظیم کنید.

### مشخصات فنی

- **نسخه فعلی:** `1.3.1`
- **حداقل نسخه وردپرس:** `6.0` (تست‌شده تا `6.7`)
- **حداقل نسخه PHP:** `7.4`
- **سازنده:** علی مقیسه — [amoghise.ir](https://amoghise.ir)

</div>

---

<a id="русский"></a>

## Русский — Более простое создание и управление нижней панелью меню на мобильных устройствах

**Mobile Bottom Bar** — это лёгкий, независимый от темы плагин для WordPress, созданный для **более простого создания и удобного управления нижней панелью навигационного меню на мобильных устройствах и планшетах**. Настраивайте стили, языки, цвета, тени и размеры прямо из консоли WordPress без написания кода.

### Основные возможности

- **Точный живой предпросмотр для 3 экранов (`360px` / `390px` / `768px`):** мгновенное переключение между компактным телефоном (`360×780`), стандартным смартфоном (`390×844`) и планшетом (`768×1024`) в закреплённой боковой панели.
- **6 стилей активного пункта меню:** залитая плашка, прозрачный фон (цвет иконки и текста), прозрачный фон (только цвет иконки), цветная рамка (outline), верхняя линия-индикатор и нижняя точка.
- **Встроенная поддержка мультиязычности (WPML и Polylang):** отдельные вкладки пунктов меню для каждого языка, автоматическое переключение `RTL`/`LTR` и точное определение главной страницы для языковых префиксов (`/en`, `/ar`, `/tr`).
- **Адаптивное масштабирование и настройки для планшета:** плавное изменение размера шрифта, иконок и высоты через `clamp()` (`320px–768px`) плюс отдельные параметры для планшетной версии (`769px` и выше).
- **Настройка цветов и теней:** полный контроль цветовой схемы, а также цвета и интенсивности тени панели (`0%–40%`).
- **Упрощённая очистка мобильной шапки:** готовые флажки для скрытия кнопки-гамбургера и поля поиска в шапке на мобильных устройствах.
- **Сворачиваемый редактор пунктов меню (аккордеон):** компактный список с раскрытием по клику и кнопкой **Открыть все / Свернуть все**.
- **Автообновления WordPress через GitHub Releases:** прямая проверка новых релизов в репозитории [`Alimg314/mobile-bottom-bar`](https://github.com/Alimg314/mobile-bottom-bar) и обновление в один клик.

### Быстрая установка

1. Скачайте файл **`mobile-bottom-bar.zip`** из раздела [Releases](https://github.com/Alimg314/mobile-bottom-bar/releases/latest).
2. В консоли WordPress перейдите в **Плагины → Добавить новый → Загрузить плагин**, выберите ZIP-архив, установите и активируйте плагин.
3. Откройте раздел **نوار موبایل** (Мобильная панель) в меню консоли, чтобы настроить меню с живым предпросмотром.

### Технические требования

- **Текущая версия:** `1.3.1`
- **Минимальная версия WordPress:** `6.0` (протестировано до `6.7`)
- **Минимальная версия PHP:** `7.4`
- **Автор:** Али Могисе (Ali Moghiseh) — [amoghise.ir](https://amoghise.ir)
