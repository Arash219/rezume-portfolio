<!-- AUTO-GENERATED-MAP -->
# MAP.md — project-demo-manager

## AUTO-GENERATED PROJECT INDEX (project-demo-manager)

- **Project Root:** `C:\laragon\www\rezome\wp-content\plugins\project-demo-manager`
- **Generated:** `2026-11-28 22:00:03` (Scan time: `116ms`, Zero LLM Tokens)
- **Summary:** `10` source files scanned | `1559` total lines | `1` large files (>=500 lines) | `0` Elementor widgets | `0` hooks/endpoints

## 1. Large Files (>=500 Lines) — Never Read Full File (فایل‌های بزرگ — کل فایل را نخوان)

| File | Lines | Grep Pattern | Key Line Anchors |
|---|---:|---|---|
| `includes/class-pdm-project-fields.php` | 792 | `class \|function \w+\(` | L12: PDM_Project_Fields, L21: get_meta_map(), L43: init(), L56: sanitize_skill_indices(), L77: maybe_migrate_meta_keys(), L126: maybe_seed_slider_from_legacy(), L172: add_meta_boxes(), L188: get_theme_skills_for_admin(), L202: render_meta_box(), L508: save_meta_box(), L652: enqueue_admin_assets() |

## 2. Module & File Index (مسیر فایل‌های اصلی)

| File | Lines | Role | Key Symbols (Line Numbers) |
|---|---:|---|---|
| `assets/admin.css` | 133 | Admin Stylesheet | — |
| `assets/project-fields.js` | 299 | Frontend Script | L9: getGalleryIds(), L20: addGalleryItem(), L41: readSliderData(), L55: writeSliderData(), L59: getSlidePreview(), ... (+2 more) |
| `includes/class-pdm-elementor.php` | 92 | PHP Module / Class | L10: PDM_Elementor, L15: init(), L28: hook_dynamic_tags(), L37: is_available(), L46: add_elementor_support(), L63: register_dynamic_tags() |
| `includes/class-pdm-project-fields.php` | 792 | PHP Module / Class | L12: PDM_Project_Fields, L21: get_meta_map(), L43: init(), L56: sanitize_skill_indices(), L77: maybe_migrate_meta_keys(), L126: maybe_seed_slider_from_legacy(), ... (+9 more) |
| `includes/elementor/class-pdm-tag-base.php` | 74 | PHP Module / Class | L10: PDM_Tag_Base, L43: PDM_Data_Tag_Base, L17: get_group(), L26: get_project_post_id(), L50: get_group(), L59: get_project_post_id() |
| `includes/elementor/tags/class-pdm-tag-demo-url.php` | 28 | PHP Module / Class | L10: PDM_Tag_Demo_URL, L12: get_name(), L16: get_title(), L20: get_categories(), L24: render() |
| `includes/elementor/tags/class-pdm-tag-gallery.php` | 27 | PHP Module / Class | L10: PDM_Tag_Gallery, L12: get_name(), L16: get_title(), L20: get_categories(), L24: get_value() |
| `includes/elementor/tags/class-pdm-tag-text.php` | 56 | PHP Module / Class | L10: PDM_Tag_Text, L40: get_name(), L44: get_title(), L48: get_categories(), L52: render() |
| `includes/elementor/tags/class-pdm-tag-video-url.php` | 28 | PHP Module / Class | L10: PDM_Tag_Video_URL, L12: get_name(), L16: get_title(), L20: get_categories(), L24: render() |
| `project-demo-manager.php` | 30 | Main Plugin Entry & Constants | L26: pdm_init() |

## 3. AJAX, REST Endpoints & Shortcodes (هوک‌ها و اندپوینت‌ها)

_No wp_ajax_, register_rest_route, or add_shortcode registrations detected._

## 4. Ready Grep Patterns & Excluded Paths (الگوهای Grep و مسیرهای ممنوع)

- **Locate function/method:** `function \w+\(` | **Locate classes:** `^\s*(abstract |final )?class \w+` | **Locate Elementor sections:** `start_controls_section\(`
- **Refresh command (0 AI tokens):** `powershell -NoProfile -ExecutionPolicy Bypass -File "C:\Users\Arash\.claude\tools\generate-project-map.ps1" -ProjectPath "C:\laragon\www\rezome\wp-content\plugins\project-demo-manager"`
- **Excluded from scan/reads:** `node_modules/`, `vendor/`, `assets/vendor/`, `OwlCarousel*/`, `dist/`, `build/`, `*.min.js`, `*.min.css`, `wp-admin/`, `wp-includes/`.
