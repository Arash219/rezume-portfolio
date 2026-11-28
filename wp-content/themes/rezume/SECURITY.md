# SECURITY.md — Rezume & Project Demo Manager

Threat model, authorization rules, sanitization/escaping rules, and deployment boundaries for the `rezume` theme and `project-demo-manager` plugin.

---

## 1. Trust Boundaries & Attack Surface

| Surface | Entry Point | Protection Required |
|---|---|---|
| Public Contact Form | `wp_ajax_rezume_send_message` / `wp_ajax_nopriv_rezume_send_message` | Nonce (`check_ajax_referer`), IP transient rate limit, honeypot + min submit timer, strict length limits, sanitized `Reply-To` |
| Public Project Filter | `wp_ajax_filter_projects` / `wp_ajax_nopriv_filter_projects` | Nonce (`check_ajax_referer`), `sanitize_title()` slug, explicit `post_status => 'publish'`, bounded `posts_per_page` |
| Language Switcher | `$_GET['lang']`, `$_COOKIE['rezume_lang']` | Strict whitelist (`fa` / `en`), `setcookie()` with `secure => is_ssl()`, `httponly => true`, `samesite => 'Lax'` |
| Project Video Embeds | `project_slider` / `project_video_url` meta | `wp_parse_url()` strict `https` + exact host allowlist (`aparat.com`, `www.aparat.com`, `www.youtube.com`, `www.youtube-nocookie.com`) + strict path regex |
| Admin Meta Boxes | `save_post_project`, `save_post`, `created_*`/`edited_*` | Nonce verification, `DOING_AUTOSAVE` check, `current_user_can()` check, safe DOM construction (`.text()`/`.attr()`) in JS |
| Customer Inbox (`message` CPT) | WP Admin `edit.php?post_type=message` | Restricted to `manage_options` (administrators only) |
| Uploads | `upload_mimes` | Never allow unsanitized `image/svg+xml` uploads; restrict SVG uploads to administrators with XML/SVG sanitization or disable SVG uploads entirely |

---

## 2. Universal Coding Rules

1. Every PHP file starts with `if ( ! defined( 'ABSPATH' ) ) { exit; }`.
2. Sanitize every input on entry; escape every output at the exact echo sink (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).
3. Never construct HTML with untrusted data via jQuery `.html()` or `innerHTML`; use `.text()` / `textContent` / DOM nodes.
4. Zero third-party CDNs in production templates (all fonts, CSS, JS, and GSAP are self-hosted).
5. **Production Deployment Boundary:** Never deploy local dev/demo folders (`demo-base/`, `demo-live/`, `demos/`, `scripts/`) or `.zip`/`.rar` archives to the production webroot. Keep `WP_DEBUG_DISPLAY` false and `DISALLOW_FILE_EDIT` true in production `wp-config.php`.
