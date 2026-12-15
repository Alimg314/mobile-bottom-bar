# Mobile Bottom Bar for WordPress (نوار پایین موبایل)

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759B?logo=wordpress&logoColor=white)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL--2.0%2B-green.svg)](./LICENSE)
[![Release](https://img.shields.io/github/v/release/Alimg314/mobile-bottom-bar)](https://github.com/Alimg314/mobile-bottom-bar/releases/latest)

افزونه سبک، مستقل و فارسی-سازگار **نوار ناوبری پایین موبایل (Mobile Bottom Bar)** برای وردپرس — ساخته‌شده توسط **[علی مقیسه](https://amoghise.ir)**.

A lightweight, theme-independent floating mobile & tablet bottom navigation bar for WordPress with a live preview admin customizer, auto-detected Home action, standalone live search modal, and built-in GitHub Releases auto-updater.

---

## امکانات کلیدی (Features)

- **پیش‌نمایش زنده موبایل در پیشخوان:** مشاهده آنی تغییرات رنگ‌ها، سایز فونت، اندازه آیکون‌ها، ارتفاع نوار، گردی گوشه‌ها، دکمه اسکرول به بالا و گزینه‌ها قبل از ذخیره.
- **شخصی‌سازی کامل رنگ‌ها:** رنگ پس‌زمینه نوار، حاشیه، متن/آیکون عادی، متن/آیکون فعال، پس‌زمینه گزینه فعال و دکمه بازگشت به بالا.
- **مدیریت نامحدود گزینه‌ها:** افزودن، حذف، مرتب‌سازی و تغییر کد SVG هر گزینه همراه با پیش‌نمایش زنده آیکون.
- **۳ نوع عملکرد برای هر گزینه:**
  1. **لینک صفحه دلخواه** (هایلایت خودکار بر اساس مسیر URL)
  2. **صفحه اصلی (تشخیص خودکار)** — تشخیص خودکار آدرس صفحه اصلی سایت (`home_url('/')` / `is_front_page()`)
  3. **جستجوی زنده مستقل** — پنجره جستجوی کشویی متصل به WordPress REST API (`/wp-json/wp/v2/search`) و فرم استاندارد `/?s=...` (بدون نیاز به المنتور یا ابزارک جستجوی قالب)
- **کنترل هدر موبایل:** امکان مخفی‌سازی منوی همبرگری یا بخش‌های اضافه هدر در موبایل با سلکتور CSS + باکس استایل سفارشی موبایل.
- **آپدیت خودکار وردپرس از گیت‌هاب:** بررسی مستقیم انتشارهای جدید (`GitHub Releases`) و نمایش اعلان به‌روزرسانی یک‌کلیکه در صفحه افزونه‌های وردپرس.

---

## نصب سریع (Installation)

1. فایل **`mobile-bottom-bar.zip`** را از بخش [Releases](https://github.com/Alimg314/mobile-bottom-bar/releases/latest) دانلود کنید.
2. در پیشخوان وردپرس به مسیر **افزونه‌ها ← افزودن افزونه ← بارگذاری افزونه** بروید و فایل زیپ را نصب و فعال کنید.
3. از منوی پیشخوان وارد بخش **نوار موبایل** شوید و ظاهر نوار را با پیش‌نمایش زنده تنظیم کنید.

---

## مشخصات فنی (Requirements)

- **نسخه فعلی:** `1.1.0`
- **حداقل نسخه وردپرس:** `6.0` (تست‌شده تا `6.7`)
- **حداقل نسخه PHP:** `7.4`
- **سازنده:** علی مقیسه — [amoghise.ir](https://amoghise.ir)
