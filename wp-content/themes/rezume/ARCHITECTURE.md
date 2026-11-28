# ARCHITECTURE.md — Rezume Portfolio Architecture

Single source of truth for system structure, data flow, assets, and design system of `rezume` + `project-demo-manager`.

---

## 1. High-Level Components

- **Theme (`wp-content/themes/rezume/`):** Standalone WordPress portfolio theme built with **Tailwind CSS v4 CLI** (`@tailwindcss/cli`), **Codestar Framework 2.3.1** (vendored under `src/codestar-framework-2.3.1/` — do not edit), **GSAP v3 + ScrollTrigger** (self-hosted under `assets/vendor/gsap/`), and dependency-free Vanilla JS (`src/main.js`, `assets/js/rezume-motion.js`, `assets/js/project-single.js`).
- **Companion Plugin (`wp-content/plugins/project-demo-manager/`):** Owns all structured project metadata (`PDM_Project_Fields`: bilingual short/full descriptions, Case Study challenge/solution/result, timeline/role/year, demo/source URLs, slider items, gallery IDs, skills selection) plus optional Elementor Pro Dynamic Tags (`PDM_Elementor`, inert when Elementor is absent).

## 2. Data Model (Preserved Keys)

- **Theme Options:** WordPress option key `'options'` managed by Codestar (`templates/theme_option.php`).
- **Custom Post Types:**
  - `project` (public, rewrite `/project/`, taxonomy `project_cat` + `post_tag`)
  - `comment` (client testimonials, non-public/internal query only, taxonomy `comment_cat`, legacy CPT slug preserved for DB compatibility)
  - `message` (contact form inbox, non-public, admin-only via `manage_options`)
- **Bilingual FA/EN Engine:** `rezume_current_lang()` resolves `fa` (RTL) or `en` (LTR) via `?lang=` and `rezume_lang` cookie; `_en` suffix meta/option/term keys provide English content with graceful Persian fallback.

## 3. Asset & Motion Strategy

- **Zero External CDNs:** Self-hosted `Vazirmatn` Variable `WOFF2` (`assets/fonts/`), inline SVG icon helper (`templates/icons.php`), minified Tailwind v4 CSS (`style_tailwindcss.css`), and self-hosted GSAP v3 (`assets/vendor/gsap/`).
- **Conditional Script Loading:** All frontend scripts load in footer with `'strategy' => 'defer'`. Single-project gallery/lightbox & viewport switcher script loads only on `is_singular( 'project' )`. GSAP handles (`gsap`, `gsap-scrolltrigger`) register canonically and respect the `enable_gsap_animations` theme option plus `prefers-reduced-motion`.
- **Single Source of Routing:** Consult `MAP.md` (refreshable via `generate-project-map.ps1`) before reading or modifying large files.
