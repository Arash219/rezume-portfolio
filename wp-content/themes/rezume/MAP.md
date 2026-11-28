<!-- AUTO-GENERATED-MAP -->
# MAP.md — rezume

## AUTO-GENERATED PROJECT INDEX (rezume)

- **Project Root:** `C:\laragon\www\rezome\wp-content\themes\rezume`
- **Generated:** `2026-11-28 22:00:02` (Scan time: `339ms`, Zero LLM Tokens)
- **Summary:** `101` source files scanned | `20537` total lines | `11` large files (>=500 lines) | `0` Elementor widgets | `10` hooks/endpoints

## 1. Large Files (>=500 Lines) — Never Read Full File (فایل‌های بزرگ — کل فایل را نخوان)

| File | Lines | Grep Pattern | Key Line Anchors |
|---|---:|---|---|
| `src/codestar-framework-2.3.1/samples/admin-options.php` | 3813 | `class \|function \w+\(` | Use grep: class \|function \w+\( |
| `src/codestar-framework-2.3.1/fields/typography/google-fonts.php` | 1607 | `class \|function \w+\(` | L4: csf_get_google_fonts() |
| `templates/project-helpers.php` | 896 | `class \|function \w+\(` | L18: rezume_normalize_persian_chars(), L28: rezume_to_ascii_digits(), L42: rezume_normalize_external_url(), L62: rezume_is_gsap_enabled(), L76: rezume_get_availability_status(), L122: rezume_get_hero_badges(), L153: rezume_get_metrics_items(), L206: rezume_get_process_steps(), L268: rezume_get_experience_items(), L302: rezume_get_theme_skills_list() |
| `templates/theme_option.php` | 860 | `class \|function \w+\(` | Use grep: class \|function \w+\( |
| `src/codestar-framework-2.3.1/classes/setup.class.php` | 807 | `class \|function \w+\(` | L11: CSF_Setup, L806: CSF, L42: init(), L84: setup(), L255: createOptions(), L260: createCustomizeOptions(), L265: createMetabox(), L270: createNavMenuOptions(), L275: createShortcoder(), L280: createTaxonomyOptions(), L285: createProfileOptions(), L290: createWidget() |
| `src/style_tailwind.css` | 723 | `^\.[a-zA-Z_-]+\|@theme\|@utility` | Use grep: ^\.[a-zA-Z_-]+\|@theme\|@utility |
| `src/codestar-framework-2.3.1/classes/admin-options.class.php` | 665 | `class \|function \w+\(` | L11: CSF_Options, L121: instance(), L126: add_admin_bar_menu(), L164: ajax_save(), L177: get_default(), L187: save_defaults(), L204: set_options(), L340: save_options(), L357: get_options(), L378: add_admin_menu(), L415: add_page_on_load() |
| `functions.php` | 556 | `class \|function \w+\(` | L20: rezume_get_version(), L30: rezume_register_gsap_assets(), L62: add_theme_scripts(), L119: rezume_preload_fonts(), L128: rezume_project_canvas_mode(), L138: setup_theme(), L169: rezume_allowed_upload_mimes(), L191: rezume_sanitize_svg_upload(), L273: admin_svg_fix(), L283: rezume_get_theme_options() |
| `src/codestar-framework-2.3.1/fields/typography/typography.php` | 544 | `class \|function \w+\(` | L11: CSF_Field_typography, L21: render(), L320: create_select(), L348: enqueue(), L427: enqueue_google_fonts(), L483: output() |
| `single-project.php` | 541 | `class \|function \w+\(` | Use grep: class \|function \w+\( |
| `src/main.js` | 536 | `function \w+\|const \w+ =\|addEventListener` | L7: prefersReducedMotion=>, L10: rezumeI18n(), L20: initMobileDrawer(), L29: setOpen(), L60: initActiveNavSpy(), L97: initRezumeSliders(), L123: getStepWidth(), L133: scrollToIndex(), L144: updateDots(), L205: initTextToggles() |

## 2. Module & File Index (مسیر فایل‌های اصلی)

| File | Lines | Role | Key Symbols (Line Numbers) |
|---|---:|---|---|
| `assets/js/project-single.js` | 325 | Frontend Script | L12: initViewportSwitcher(), L56: initLightbox(), L96: currentList(), L100: applyTransform(), L105: resetTransform(), ... (+6 more) |
| `assets/js/rezume-motion.js` | 368 | Frontend Script | L13: initRezumeMotion(), L191: getTravel=>, L302: onMove=>, L310: onLeave=> |
| `footer.php` | 168 | PHP Module / Class | — |
| `functions.php` | 556 | Shared Helper Functions | L20: rezume_get_version(), L30: rezume_register_gsap_assets(), L62: add_theme_scripts(), L119: rezume_preload_fonts(), L128: rezume_project_canvas_mode(), ... (+20 more) |
| `header.php` | 143 | PHP Module / Class | — |
| `index.php` | 25 | PHP Module / Class | — |
| `single-project.php` | 541 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/classes/abstract.class.php` | 195 | PHP Module / Class | L12: CSF_Abstract, L27: collect_output_css_and_typography(), L31: recursive_output_css(), L132: pre_tabs(), L160: pre_sections(), L179: pre_fields() |
| `src/codestar-framework-2.3.1/classes/admin-options.class.php` | 665 | PHP Module / Class | L11: CSF_Options, L121: instance(), L126: add_admin_bar_menu(), L164: ajax_save(), L177: get_default(), L187: save_defaults(), ... (+8 more) |
| `src/codestar-framework-2.3.1/classes/fields.class.php` | 405 | PHP Module / Class | L11: CSF_Fields, L21: field_name(), L36: field_attributes(), L67: field_before(), L71: field_after(), L82: field_data(), ... (+1 more) |
| `src/codestar-framework-2.3.1/classes/setup.class.php` | 807 | PHP Module / Class | L11: CSF_Setup, L806: CSF, L42: init(), L84: setup(), L255: createOptions(), L260: createCustomizeOptions(), L265: createMetabox(), ... (+20 more) |
| `src/codestar-framework-2.3.1/codestar-framework.php` | 20 | Main Plugin Entry & Constants | — |
| `src/codestar-framework-2.3.1/fields/accordion/accordion.php` | 64 | PHP Module / Class | L11: CSF_Field_accordion, L17: render() |
| `src/codestar-framework-2.3.1/fields/background/background.php` | 340 | PHP Module / Class | L11: CSF_Field_background, L17: render(), L291: output() |
| `src/codestar-framework-2.3.1/fields/backup/backup.php` | 38 | PHP Module / Class | L11: CSF_Field_backup, L17: render() |
| `src/codestar-framework-2.3.1/fields/border/border.php` | 176 | PHP Module / Class | L11: CSF_Field_border, L17: render(), L132: output() |
| `src/codestar-framework-2.3.1/fields/button_set/button_set.php` | 67 | PHP Module / Class | L11: CSF_Field_button_set, L17: render() |
| `src/codestar-framework-2.3.1/fields/callback/callback.php` | 31 | PHP Module / Class | L11: CSF_Field_callback, L17: render() |
| `src/codestar-framework-2.3.1/fields/checkbox/checkbox.php` | 101 | PHP Module / Class | L11: CSF_Field_checkbox, L17: render() |
| `src/codestar-framework-2.3.1/fields/code_editor/code_editor.php` | 58 | PHP Module / Class | L11: CSF_Field_code_editor, L20: render(), L39: enqueue() |
| `src/codestar-framework-2.3.1/fields/color/color.php` | 52 | PHP Module / Class | L11: CSF_Field_color, L17: render(), L27: output() |
| `src/codestar-framework-2.3.1/fields/color_group/color_group.php` | 42 | PHP Module / Class | L11: CSF_Field_color_group, L17: render() |
| `src/codestar-framework-2.3.1/fields/content/content.php` | 28 | PHP Module / Class | L11: CSF_Field_content, L17: render() |
| `src/codestar-framework-2.3.1/fields/date/date.php` | 64 | PHP Module / Class | L11: CSF_Field_date, L17: render(), L55: enqueue() |
| `src/codestar-framework-2.3.1/fields/datetime/datetime.php` | 61 | PHP Module / Class | L11: CSF_Field_datetime, L17: render() |
| `src/codestar-framework-2.3.1/fields/dimensions/dimensions.php` | 101 | PHP Module / Class | L11: CSF_Field_dimensions, L17: render(), L80: output() |
| `src/codestar-framework-2.3.1/fields/fieldset/fieldset.php` | 41 | PHP Module / Class | L11: CSF_Field_fieldset, L17: render() |
| `src/codestar-framework-2.3.1/fields/gallery/gallery.php` | 52 | PHP Module / Class | L11: CSF_Field_gallery, L17: render() |
| `src/codestar-framework-2.3.1/fields/group/group.php` | 164 | PHP Module / Class | L11: CSF_Field_group, L17: render(), L151: enqueue() |
| `src/codestar-framework-2.3.1/fields/heading/heading.php` | 24 | PHP Module / Class | L11: CSF_Field_heading, L17: render() |
| `src/codestar-framework-2.3.1/fields/icon/fa4-icons.php` | 12 | PHP Module / Class | L6: csf_get_default_icons() |
| `src/codestar-framework-2.3.1/fields/icon/fa5-icons.php` | 12 | PHP Module / Class | L6: csf_get_default_icons() |
| `src/codestar-framework-2.3.1/fields/icon/icon.php` | 71 | PHP Module / Class | L11: CSF_Field_icon, L17: render(), L40: enqueue(), L45: add_footer_modal_icon() |
| `src/codestar-framework-2.3.1/fields/image_select/image_select.php` | 79 | PHP Module / Class | L11: CSF_Field_image_select, L17: render(), L61: output() |
| `src/codestar-framework-2.3.1/fields/index.php` | 1 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/fields/link/link.php` | 82 | PHP Module / Class | L11: CSF_Field_link, L17: render(), L55: enqueue(), L69: add_wp_link_dialog() |
| `src/codestar-framework-2.3.1/fields/link_color/link_color.php` | 91 | PHP Module / Class | L11: CSF_Field_link_color, L17: render(), L66: output() |
| `src/codestar-framework-2.3.1/fields/map/map.php` | 98 | PHP Module / Class | L11: CSF_Field_map, L20: render(), L81: enqueue() |
| `src/codestar-framework-2.3.1/fields/media/media.php` | 96 | PHP Module / Class | L11: CSF_Field_media, L17: render() |
| `src/codestar-framework-2.3.1/fields/notice/notice.php` | 26 | PHP Module / Class | L11: CSF_Field_notice, L17: render() |
| `src/codestar-framework-2.3.1/fields/number/number.php` | 63 | PHP Module / Class | L11: CSF_Field_number, L17: render(), L35: output() |
| `src/codestar-framework-2.3.1/fields/palette/palette.php` | 58 | PHP Module / Class | L11: CSF_Field_palette, L17: render() |
| `src/codestar-framework-2.3.1/fields/radio/radio.php` | 93 | PHP Module / Class | L11: CSF_Field_radio, L17: render() |
| `src/codestar-framework-2.3.1/fields/repeater/repeater.php` | 108 | PHP Module / Class | L11: CSF_Field_repeater, L17: render(), L99: enqueue() |
| `src/codestar-framework-2.3.1/fields/select/select.php` | 132 | PHP Module / Class | L11: CSF_Field_select, L17: render(), L123: enqueue() |
| `src/codestar-framework-2.3.1/fields/slider/slider.php` | 78 | PHP Module / Class | L11: CSF_Field_slider, L17: render(), L42: enqueue(), L50: output() |
| `src/codestar-framework-2.3.1/fields/sortable/sortable.php` | 87 | PHP Module / Class | L11: CSF_Field_sortable, L17: render(), L78: enqueue() |
| `src/codestar-framework-2.3.1/fields/sorter/sorter.php` | 76 | PHP Module / Class | L11: CSF_Field_sorter, L17: render(), L67: enqueue() |
| `src/codestar-framework-2.3.1/fields/spacing/spacing.php` | 171 | PHP Module / Class | L11: CSF_Field_spacing, L17: render(), L110: output() |
| `src/codestar-framework-2.3.1/fields/spinner/spinner.php` | 70 | PHP Module / Class | L11: CSF_Field_spinner, L17: render(), L34: enqueue(), L42: output() |
| `src/codestar-framework-2.3.1/fields/subheading/subheading.php` | 24 | PHP Module / Class | L11: CSF_Field_subheading, L17: render() |
| `src/codestar-framework-2.3.1/fields/submessage/submessage.php` | 26 | PHP Module / Class | L11: CSF_Field_submessage, L17: render() |
| `src/codestar-framework-2.3.1/fields/switcher/switcher.php` | 40 | PHP Module / Class | L11: CSF_Field_switcher, L17: render() |
| `src/codestar-framework-2.3.1/fields/tabbed/tabbed.php` | 64 | PHP Module / Class | L11: CSF_Field_tabbed, L17: render() |
| `src/codestar-framework-2.3.1/fields/text/text.php` | 30 | PHP Module / Class | L11: CSF_Field_text, L17: render() |
| `src/codestar-framework-2.3.1/fields/textarea/textarea.php` | 58 | PHP Module / Class | L11: CSF_Field_textarea, L17: render(), L26: shortcoder() |
| `src/codestar-framework-2.3.1/fields/typography/google-fonts.php` | 1607 | PHP Module / Class | L4: csf_get_google_fonts() |
| `src/codestar-framework-2.3.1/fields/typography/typography.php` | 544 | PHP Module / Class | L11: CSF_Field_typography, L21: render(), L320: create_select(), L348: enqueue(), L427: enqueue_google_fonts(), L483: output() |
| `src/codestar-framework-2.3.1/fields/upload/upload.php` | 61 | PHP Module / Class | L11: CSF_Field_upload, L17: render() |
| `src/codestar-framework-2.3.1/fields/wp_editor/wp_editor.php` | 107 | PHP Module / Class | L11: CSF_Field_wp_editor, L17: render(), L54: enqueue(), L69: setup_wp_editor_media_buttons(), L88: setup_wp_editor_settings() |
| `src/codestar-framework-2.3.1/functions/actions.php` | 190 | PHP Module / Class | L11: csf_get_icons(), L62: csf_export(), L99: csf_import_ajax(), L135: csf_reset_ajax(), L162: csf_chosen_ajax() |
| `src/codestar-framework-2.3.1/functions/customize.php` | 142 | PHP Module / Class | L11: WP_Customize_Panel_CSF, L25: WP_Customize_Section_CSF, L45: render(), L92: render_field_content() |
| `src/codestar-framework-2.3.1/functions/helpers.php` | 58 | Shared Helper Functions | L11: csf_array_search(), L40: csf_timeout(), L54: csf_wp_editor_api() |
| `src/codestar-framework-2.3.1/functions/sanitize.php` | 29 | PHP Module / Class | L12: csf_sanitize_replace_a_to_b(), L26: csf_sanitize_title() |
| `src/codestar-framework-2.3.1/functions/validate.php` | 152 | PHP Module / Class | L11: csf_validate_email(), L29: csf_validate_numeric(), L47: csf_validate_required(), L65: csf_validate_url(), L83: csf_customize_validate_email(), ... (+3 more) |
| `src/codestar-framework-2.3.1/functions/walker.php` | 28 | PHP Module / Class | L11: CSF_Walker_Nav_Menu_Edit, L13: start_el() |
| `src/codestar-framework-2.3.1/index.php` | 1 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/samples/admin-options.php` | 3813 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/views/about.php` | 181 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/views/documentation.php` | 5 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/views/footer.php` | 3 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/views/free-vs-premium.php` | 100 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/views/header.php` | 50 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/views/quickstart.php` | 67 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/views/relnotes.php` | 351 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/views/support.php` | 5 | PHP Module / Class | — |
| `src/codestar-framework-2.3.1/views/welcome.php` | 139 | PHP Module / Class | L11: CSF_Welcome, L28: instance(), L35: add_about_menu(), L39: add_page_welcome(), L78: add_plugin_action_links(), L91: add_plugin_row_meta(), ... (+1 more) |
| `src/main.js` | 536 | Frontend Script | L7: prefersReducedMotion=>, L10: rezumeI18n(), L20: initMobileDrawer(), L29: setOpen(), L60: initActiveNavSpy(), ... (+13 more) |
| `src/style_tailwind.css` | 723 | CSS Source (Compile Required) | — |
| `style.css` | 17 | Compiled / Frontend Stylesheet | — |
| `style_tailwindcss.css` | 2 | Compiled / Frontend Stylesheet | — |
| `templates/comments.php` | 151 | PHP Render Template | — |
| `templates/contact-form.php` | 360 | PHP Render Template | L17: rezume_get_inquiry_project_types(), L32: rezume_get_inquiry_budgets(), L45: rezume_render_contact_form(), L186: rezume_get_contact_rate_key(), L194: rezume_handle_contact_message(), ... (+1 more) |
| `templates/featured-project.php` | 105 | PHP Render Template | — |
| `templates/hero.php` | 217 | PHP Render Template | — |
| `templates/icons.php` | 81 | PHP Render Template | L19: rezume_get_icon(), L78: rezume_icon() |
| `templates/metrics-process.php` | 77 | PHP Render Template | — |
| `templates/post-i18n.php` | 156 | PHP Render Template | L16: rezume_i18n_post_types(), L20: rezume_get_localized_title(), L33: rezume_get_localized_content_raw(), L47: rezume_get_localized_plain_content(), L57: rezume_get_localized_comment_role(), ... (+3 more) |
| `templates/POSTtype_comment.php` | 52 | PHP Render Template | L14: post_type_comment() |
| `templates/POSTtype_message.php` | 300 | PHP Render Template | L12: rezume_register_message_cpt(), L62: rezume_message_columns(), L75: rezume_message_column_content(), L99: rezume_message_detail_metabox(), L107: rezume_message_detail_render(), ... (+6 more) |
| `templates/POSTtype_project.php` | 67 | PHP Render Template | L12: post_type_project(), L59: rezume_maybe_flush_project_rewrites() |
| `templates/project.php` | 74 | PHP Render Template | — |
| `templates/project-ajax.php` | 182 | PHP Render Template | L17: rezume_render_project_cards(), L59: rezume_get_project_cards_html(), L68: rezume_render_project_card(), L165: rezume_filter_projects_ajax(), L179: rezume_register_project_tags() |
| `templates/project-helpers.php` | 896 | PHP Render Template | L18: rezume_normalize_persian_chars(), L28: rezume_to_ascii_digits(), L42: rezume_normalize_external_url(), L62: rezume_is_gsap_enabled(), L76: rezume_get_availability_status(), ... (+24 more) |
| `templates/seo-schema.php` | 142 | PHP Render Template | L15: rezume_output_seo_and_schema() |
| `templates/skills.php` | 156 | PHP Render Template | — |
| `templates/taxonomy_for_comment.php` | 40 | PHP Render Template | L12: create_taxonomies_for_comment() |
| `templates/taxonomy_for_project.php` | 38 | PHP Render Template | L12: create_taxonomies_for_project() |
| `templates/term-i18n.php` | 97 | PHP Render Template | L17: rezume_i18n_taxonomies(), L26: rezume_term_name_en_add_field(), L46: rezume_term_name_en_edit_field(), L69: rezume_save_term_name_en() |
| `templates/theme_option.php` | 860 | PHP Render Template | — |
| `templates/whyme.php` | 107 | PHP Render Template | — |

## 3. AJAX, REST Endpoints & Shortcodes (هوک‌ها و اندپوینت‌ها)

| Type | Hook / Route / Tag | File | Line |
|---|---|---|---|
| AJAX | `wp_ajax_csf_` | `src/codestar-framework-2.3.1/classes/admin-options.class.php` | L109 |
| AJAX | `wp_ajax_csf-get-icons` | `src/codestar-framework-2.3.1/functions/actions.php` | L50 |
| AJAX | `wp_ajax_csf-export` | `src/codestar-framework-2.3.1/functions/actions.php` | L87 |
| AJAX | `wp_ajax_csf-import` | `src/codestar-framework-2.3.1/functions/actions.php` | L123 |
| AJAX | `wp_ajax_csf-reset` | `src/codestar-framework-2.3.1/functions/actions.php` | L150 |
| AJAX | `wp_ajax_csf-chosen` | `src/codestar-framework-2.3.1/functions/actions.php` | L189 |
| AJAX | `wp_ajax_rezume_send_message` | `templates/contact-form.php` | L359 |
| AJAX | `wp_ajax_nopriv_rezume_send_message` | `templates/contact-form.php` | L360 |
| AJAX | `wp_ajax_filter_projects` | `templates/project-ajax.php` | L176 |
| AJAX | `wp_ajax_nopriv_filter_projects` | `templates/project-ajax.php` | L177 |

## 4. Ready Grep Patterns & Excluded Paths (الگوهای Grep و مسیرهای ممنوع)

- **Locate function/method:** `function \w+\(` | **Locate classes:** `^\s*(abstract |final )?class \w+` | **Locate Elementor sections:** `start_controls_section\(`
- **Refresh command (0 AI tokens):** `powershell -NoProfile -ExecutionPolicy Bypass -File "C:\Users\Arash\.claude\tools\generate-project-map.ps1" -ProjectPath "C:\laragon\www\rezome\wp-content\themes\rezume"`
- **Excluded from scan/reads:** `node_modules/`, `vendor/`, `assets/vendor/`, `OwlCarousel*/`, `dist/`, `build/`, `*.min.js`, `*.min.css`, `wp-admin/`, `wp-includes/`.
