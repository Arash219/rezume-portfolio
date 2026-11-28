# Rezume Portfolio (`rezume` v2.0.0 + `project-demo-manager` v2.2.0)

وب‌سایت رزومه و نمونه‌کار اختصاصی **آرش هلاله** — بازطراحی‌شده با سیستم **Refined Deep Glass 2.0**، انیمیشن‌های **GSAP v3 + ScrollTrigger**، دوزبانه **فارسی (RTL) / انگلیسی (LTR)**، بدون CDN خارجی و ایمن‌سازی‌شده طبق چک‌لیست OWASP / WordPress Security.

---

## Checkpoint Summary — `v2.0.0` (2026-11-28)

| Component | Version | Notes |
|---|---|---|
| Theme `wp-content/themes/rezume` | **`2.0.0`** | Refined Deep Glass 2.0, Tailwind v4 (`55.2 KB` minified), self-hosted `Vazirmatn-Variable.woff2` + Inline SVG icons + `GSAP v3.15.1` + `ScrollTrigger`, `screenshot.jpg` (`1200×900`) |
| Plugin `wp-content/plugins/project-demo-manager` | **`2.2.0`** | Bilingual Case Study fields (Challenge/Solution/Result/KPI), Mobile Preview image picker, strict video embed host allowlist, Admin DOM XSS fix, skill index `0` bug fix |

### Security & Quality Highlights
- Zero external CDN dependencies (eliminated Tailwind Play CDN v3, Font Awesome CDN, Google Fonts, jQuery CDN, Owl Carousel CDN).
- Remediated all 12 security audit findings (`[SEC-01]`–`[SEC-12]`): admin-only sanitized SVG uploads, `wp_parse_url()` HTTPS allowlist for Aparat/YouTube embeds, Admin DOM XSS fix, contact form transient rate limiting + honeypot + min fill time, admin-only `message` CPT, secure `rezume_lang` cookie flags, `ABSPATH` guards, explicit nonces, and `0 vulnerabilities` in `npm audit`.
- Verified with `php -l` (33/33 pass), `phpcs` security/enqueue sniffs (`0 errors`), `semgrep` (359 rules, `0 findings`), unit tests, and live browser Visual QA (Desktop RTL, Mobile 390px + Drawer, Desktop LTR).

---

## راهنمای انتقال و استقرار روی سایت اصلی (Production Deploy)

۱. **آپلود قالب و پلاگین:**
   - فایل آماده `demos/releases/rezume.zip` را از مسیر **نمایش ← پوسته‌ها ← افزودن پوسته جدید ← بارگذاری پوسته** نصب و فعال کنید.
   - فایل آماده `demos/releases/project-demo-manager.zip` را از مسیر **افزونه‌ها ← افزودن ← بارگذاری افزونه** نصب و فعال کنید.
   - *(یا پوشه‌های `wp-content/themes/rezume` و `wp-content/plugins/project-demo-manager` را مستقیم روی هاست جایگزین کنید.)*

۲. **پاکسازی افزونه‌های بلااستفاده روی سایت اصلی:**
   - در صورت عدم نیاز، افزونه‌های سنگین استفاده‌نشده (`Elementor`، `Elementor Pro`، `Persian Elementor`، `ACF`، `Classic Widgets`) و فایل‌های `.zip`/`.rar` بکاپ را از `wp-content/` هاست پاک کنید.

۳. **تنظیمات نهایی در پیشخوان وردپرس:**
   - **تنظیمات ← پیوندهای یکتا:** یک‌بار روی «ذخیره تغییرات» کلیک کنید تا Rewrite Rules پروژه تازه شود.
   - **تنظیمات قالب ← تنظیمات پروفایل و هیرو:** عکس پرتره، فایل PDF رزومه، وضعیت همکاری (`availability_status`) و بج‌های شناور را تنظیم کنید.
   - **تنظیمات قالب ← تنظیمات ظاهری و انیمیشن GSAP:** سوییچ `enable_gsap_animations` را روشن نگه دارید و تعداد ستون پروژه‌ها در دسکتاپ را روی `3` قرار دهید.
   - **تنظیمات قالب ← آمار کلیدی و فرآیند همکاری:** اعداد و مراحل اختصاصی خودتان را ثبت کنید.
   - **پروژه‌ها:** برای هر پروژه فیلدهای جدید **چالش، راه‌حل، نتیجه، شاخص KPI** و **اسکرین‌شات نمای موبایل** را تکمیل کنید.

۴. **امنیت هاست پروداکشن:**
   - در `wp-config.php` هاست مطمئن شوید `define( 'WP_DEBUG_DISPLAY', false );` و `define( 'DISALLOW_FILE_EDIT', true );` فعال است.
   - پوشه‌های محلی `demo-base/`، `demo-live/`، `demos/` و `scripts/` را روی روت سایت اصلی آپلود نکنید.

---

## Local Build Commands (Windows PowerShell)

```powershell
# Compile minified Tailwind v4 CSS
cd wp-content\themes\rezume
npm.cmd run build

# Build fresh deployable ZIPs
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\build-theme-zip.ps1 -ThemeSlug rezume -ThemePath .\wp-content\themes\rezume
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\build-plugin-zip.ps1 -PluginSlug project-demo-manager -PluginPath .\wp-content\plugins\project-demo-manager
```
