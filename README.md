# Rezume Portfolio (`rezume` v2.0.4 + `project-demo-manager` v2.2.0 + `rezume-login-shield` v1.0.0)

وب‌سایت زنده رزومه و نمونه‌کار اختصاصی **آرش هلاله** ([arash-h.ir](https://arash-h.ir/)) — بازطراحی‌شده با سیستم **Refined Deep Glass 2.0**، انیمیشن‌های **GSAP v3 + ScrollTrigger**، دوزبانه کامل **فارسی (RTL) / انگلیسی (LTR)**، بدون CDN خارجی و ایمن‌سازی‌شده طبق چک‌لیست OWASP / WordPress Security.

> روی سایت زنده [arash-h.ir](https://arash-h.ir/)، ۱۰ پروژه شاخص (از جمله داستان اهواز، دکان اهواز، پانا استودیو V1/V2/V3، کوییزو، ITJonoob، قالب پیشرو، انتخابگر کوین و گیم‌شارک) به‌صورت دوزبانه با ساختار مطالعه موردی و نمایش دسکتاپ/موبایل منتشر شده‌اند. پکیج محتوای آماده برای افزودن پروژه جدید **`Gerätiv Tech`** در `demos/releases/PORTFOLIO-CONTENT-PACK.md` نگهداری می‌شود.

## پیش‌نمایش (Screenshots)

| نمای دسکتاپ (Hero) | بخش‌ها و فرآیند همکاری | نمای موبایل |
|---|---|---|
| ![Rezume Desktop Hero](docs/screenshots/rezume-home-desktop.webp) | ![Rezume Sections](docs/screenshots/rezume-sections-desktop.webp) | ![Rezume Mobile](docs/screenshots/rezume-mobile.webp) |

---

## وضعیت ماژول‌ها (Checkpoint)

| ماژول | مسیر | نسخه | کاربرد و ویژگی‌ها |
|---|---|---|---|
| قالب `Rezume` | `wp-content/themes/rezume/` | **`2.0.4`** | Refined Deep Glass 2.0، Tailwind CSS v4 (فشرده و بدون CDN)، فونت خودمیزبان `Vazirmatn-Variable.woff2`، آیکن‌های Inline SVG، انیمیشن‌های `GSAP v3.15.1` + `ScrollTrigger` با `matchMedia()`، اسلایدر وانیلا RTL، فیلتر AJAX پروژه‌ها، سوییچر نمایش دسکتاپ/موبایل، Schema JSON-LD و سئو تکنیکال |
| افزونه `Project Demo Manager` | `wp-content/plugins/project-demo-manager/` | **`2.2.0`** | فیلدهای دوزبانه مطالعه موردی (چالش، راه‌حل، نتیجه، KPI)، انتخابگر اسکرین‌شات موبایل، گالری/اسلایدر پروژه، allowlist امن برای embed ویدیو (آپارات/یوتیوب)، یکپارچگی Dynamic Tags المنتور |
| افزونه `Rezume Login Shield` | `wp-content/plugins/rezume-login-shield/` | **`1.0.0`** | محافظت سبک و بومی صفحه ورود وردپرس بدون API خارجی: چالش ریاضی فارسی/انگلیسی، Honeypot، محدودیت نرخ تلاش ناموفق (8 تلاش / 15 دقیقه) و غیرفعال‌سازی XML-RPC |

## برجستگی‌های امنیتی و فنی
- **صفر وابستگی CDN خارجی:** حذف کامل Tailwind Play CDN، Font Awesome CDN، Google Fonts، jQuery CDN و Owl Carousel CDN.
- **ایمن‌سازی کامل:** رفع ۱۲ یافته ممیزی امنیتی (`[SEC-01]`–`[SEC-12]`): سینی‌تایز XML/XPath آپلود SVG فقط برای ادمین، allowlist دقیق `wp_parse_url()` برای iframe ویدیو، رفع Admin DOM XSS، Rate Limiting + Honeypot فرم تماس، CPT پیام‌ها فقط برای مدیران (`manage_options`)، کوکی امن `rezume_lang` و گارد `ABSPATH`.
- **تایید کیفیت:** `php -l` (`34/34 PASS`)، `Semgrep p/php` (`0 findings`) و بررسی بصری زنده دسکتاپ و موبایل.

## دستورات بیلد محلی (Windows PowerShell)

```powershell
# کامپایل فشرده Tailwind CSS v4
cd wp-content\themes\rezume
npm.cmd run build

# ساخت بسته‌های ZIP آماده آپلود روی هاست لینوکسی (POSIX-safe)
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\build-theme-zip.ps1 -ThemeSlug rezume -ThemePath .\wp-content\themes\rezume
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\build-plugin-zip.ps1 -PluginSlug project-demo-manager -PluginPath .\wp-content\plugins\project-demo-manager
```
