# Changelog — Rezume WordPress Portfolio Theme

## [2.0.0] — 2026-11-28 (Refined Deep Glass 2.0 + GSAP v3 + Full Security Hardening)

### Security Hardening (12 Audit Findings Remediated)
- **[SEC-01]** Restricted SVG uploads to `manage_options` administrators with server-side XML/XPath sanitization (`wp_handle_upload_prefilter`) stripping `<script>`, `<foreignObject>`, `on*`, `DOCTYPE/ENTITY`, and `javascript:`/`data:` URIs.
- **[SEC-02]** Replaced substring `stripos()` iframe validation with strict `wp_parse_url()` HTTPS host + path allowlist (`aparat.com`, `youtube-nocookie.com`) and added `sandbox` + `referrerpolicy` attributes on embeds (`project-demo-manager` v2.2.0 + `single-project.php`).
- **[SEC-03]** Fixed Admin DOM XSS in `project-demo-manager/assets/project-fields.js` by replacing raw `.html()` concatenation with safe `.text()` / `.attr()` DOM construction.
- **[SEC-04]** Moved exposed `.zip`/`.rar` archives and duplicate backup folders outside webroot; hardened `.htaccess` with HTTP security headers and archive download restrictions.
- **[SEC-05 / SEC-09]** Added transient-based IP rate limiting (5/15m), honeypot, minimum fill-time guard, length caps, and RFC 5322-safe `Reply-To` header to `rezume_send_message`; bounded `filter_projects` to 48 published items with `sanitize_title()`.
- **[SEC-08]** Restricted `message` inbox CPT and unread admin notices strictly to `manage_options` with nonce-protected `admin-post.php` read action.
- **[SEC-10 / SEC-11 / SEC-12]** Added `Secure`/`HttpOnly`/`SameSite=Lax` cookie attributes on `rezume_lang`, explicit nonce verification on `term-i18n.php`, `ABSPATH` guards on all PHP files, closed public/REST exposure on internal `comment` testimonials CPT, and resolved `npm audit` vulnerability (`0 vulnerabilities`).

### Bug Fixes
- **[BUG-01]** Fixed critical `array_filter()` bug in `PDM_Project_Fields` that dropped skill index `0` on save and render.
- **[BUG-02]** Fixed invalid `<meta <?php bloginfo('charset'); ?>>` tag in `header.php`.
- **[BUG-03]** Added accessible mobile slide-in navigation drawer with `Escape` and focus management.

### Redesign, Performance & Motion
- Implemented **Refined Deep Glass 2.0** design system in minified Tailwind CSS v4 (`55.2 KB`).
- Eliminated 100% of external CDNs (Tailwind Play CDN v3, Font Awesome, Google Fonts, jQuery CDN, Owl Carousel CDN) and replaced Owl Carousel + jQuery with dependency-free Vanilla JS RTL sliders.
- Self-hosted `Vazirmatn-Variable.woff2` (`108.5 KB`), inline SVG icon helper (`templates/icons.php`), and canonical `GSAP v3.15.1` + `ScrollTrigger` (`assets/vendor/gsap/`).
- Purged >9.1 MB of unused bloated SVG files and dead legacy templates.
- Built `assets/js/rezume-motion.js` with `gsap.matchMedia()`, `prefers-reduced-motion` support, Persian-safe line reveals, animated counters, RTL-aware horizontal process track, `ScrollTrigger.batch()` + AJAX re-animation, and `gsap.quickTo()` magnetic buttons.

### New Client-Conversion Features
1. Interactive **Desktop / Mobile Viewport Switcher** + **Prev/Next Project** navigation on `single-project.php`.
2. Bilingual **Case Study** fields (**Challenge / Solution / Result / KPI Metric**) + optional Mobile Screenshot in `project-demo-manager` v2.2.0.
3. **Smart Project Inquiry Form** (project-type chips + budget/timeline selector) + **One-Click Copy Email** in footer.
4. **Animated Metrics Strip** + **4-Step Collaboration Process** section managed from Theme Options.
5. **Live Availability Status Badge** (`available` / `limited` / `busy` / `hidden`) + **Hero Floating Glass Pills**.
6. **Categorized Skills Filter** + optional **Experience & Journey Timeline**.
7. **Technical SEO**: `Person`, `WebSite`, and `CreativeWork` JSON-LD Schema + Open Graph & Twitter Card tags.
