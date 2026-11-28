# TASKS.md — Rezume Portfolio Theme & Project Demo Manager

Single source of truth for active, planned, and completed tasks.

---

## In Progress

_None._

---

## Backlog

- Upload studio portrait generated via ChatGPT prompt in Theme Options (`تنظیمات پروفایل و هیرو → عکس پروفایل`).
- Add portfolio projects (`پروژه‌ها → افزودن پروژه`) with Case Study Challenge/Solution/Result fields and client testimonials (`نظرات مشتریان`).
- Optional: Run `load-performance-testing` (k6) prior to public production launch if high traffic is expected.

---

## Done

- `[T01]` Completed read-only security/code/performance audit, created pre-upgrade backup in `C:\laragon\backups\rezome-pre-upgrade-2026-11-28\`, generated `MAP.md` for `rezume` & `project-demo-manager`, and scaffolded `TASKS.md`, `SECURITY.md`, and `ARCHITECTURE.md`.
- `[T02]` Switched active WordPress theme from `bk/rezume` to `rezume`, backed up & removed 6 unused plugins, 4 unused/duplicate themes, exposed `.zip`/`.rar` archives, Owl Carousel, and >9.1 MB dead SVG/template files.
- `[T03]` Remediated all 12 security findings (`[SEC-01]` to `[SEC-12]`) including SVG XML sanitization, strict `wp_parse_url()` video embed allowlist, admin DOM XSS fix, contact rate-limiting/honeypot, admin-only `message` CPT, secure language cookie, `ABSPATH` guards, `.htaccess` hardening, `npm audit fix` (0 vulns), and fixed critical skill index `0` bug (`[BUG-01]`).
- `[T04]` Eliminated all external CDNs and jQuery/Owl Carousel from frontend; self-hosted `Vazirmatn-Variable.woff2`, inline SVG icon helper (`templates/icons.php`), and canonical `GSAP v3.15.1` + `ScrollTrigger`.
- `[T05]` Built **Refined Deep Glass 2.0** (Option C) visual redesign across homepage and unified `single-project.php` with logical RTL/LTR CSS, mobile drawer, WCAG AA focus/labels, and `prefers-reduced-motion`.
- `[T06]` Implemented GSAP v3 + ScrollTrigger motion engine (`assets/js/rezume-motion.js`) and all 7 client-conversion features (Desktop/Mobile viewport switcher + Prev/Next nav, Case Study Challenge/Solution/Result fields, Smart Inquiry Form + copy email, Metrics + 4-Step Process, Availability Badge, Categorized Skills + Experience Timeline, JSON-LD + Open Graph SEO).
- `[T07]` Bumped versions (`rezume` `1.3.1`, `project-demo-manager` `2.2.0`), passed `php -l` (33/33), `phpcs` security/enqueue sniffs (0 errors), `semgrep` (359 rules, 0 findings), `npm audit` (0 vulns), live browser Visual QA (RTL desktop, mobile 390px + drawer, LTR English), applied 4 Visual QA polish fixes, and refreshed `MAP.md`.
