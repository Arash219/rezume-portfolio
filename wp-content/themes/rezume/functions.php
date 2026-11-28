<?php
/**
 * Rezume Theme bootstrap, assets, security guards, and bilingual helpers.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'REZUME_VERSION', '2.0.0' );
define( 'REZUME_GSAP_VERSION', '3.15.1' );

/**
 * Current theme version for asset cache busting.
 *
 * @return string
 */
function rezume_get_version() {
	$theme   = wp_get_theme( get_template() );
	$version = $theme->get( 'Version' );

	return $version ? (string) $version : REZUME_VERSION;
}

/**
 * Register self-hosted GSAP v3 handles canonically so no duplicates load.
 */
function rezume_register_gsap_assets() {
	$vendor_url  = get_template_directory_uri() . '/assets/vendor/gsap/';
	$script_args = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);

	if ( ! wp_script_is( 'gsap', 'registered' ) ) {
		wp_register_script(
			'gsap',
			$vendor_url . 'gsap.min.js',
			array(),
			REZUME_GSAP_VERSION,
			$script_args
		);
	}

	if ( ! wp_script_is( 'gsap-scrolltrigger', 'registered' ) ) {
		wp_register_script(
			'gsap-scrolltrigger',
			$vendor_url . 'ScrollTrigger.min.js',
			array( 'gsap' ),
			REZUME_GSAP_VERSION,
			$script_args
		);
	}
}
add_action( 'wp_enqueue_scripts', 'rezume_register_gsap_assets', 5 );

/**
 * Enqueue self-hosted theme stylesheet and conditional deferred scripts.
 */
function add_theme_scripts() {
	$ver         = rezume_get_version();
	$theme_uri   = get_template_directory_uri();
	$script_args = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);

	wp_enqueue_style( 'rezume-app', $theme_uri . '/style_tailwindcss.css', array(), $ver, 'all' );

	wp_enqueue_script( 'rezume-main', $theme_uri . '/src/main.js', array(), $ver, $script_args );

	if ( is_singular( 'project' ) ) {
		wp_enqueue_script( 'rezume-project-single', $theme_uri . '/assets/js/project-single.js', array(), $ver, $script_args );
	}

	if ( function_exists( 'rezume_is_gsap_enabled' ) && rezume_is_gsap_enabled() ) {
		wp_enqueue_script(
			'rezume-motion',
			$theme_uri . '/assets/js/rezume-motion.js',
			array( 'gsap', 'gsap-scrolltrigger' ),
			$ver,
			$script_args
		);
	}

	wp_localize_script(
		'rezume-main',
		'rezumeAjax',
		array(
			'url'          => admin_url( 'admin-ajax.php' ),
			'nonce'        => wp_create_nonce( 'rezume_projects' ),
			'contactNonce' => wp_create_nonce( 'rezume_contact' ),
			'lang'         => rezume_current_lang(),
			'isRtl'        => ! rezume_is_en(),
			'gsapEnabled'  => function_exists( 'rezume_is_gsap_enabled' ) ? rezume_is_gsap_enabled() : true,
			'i18n'         => array(
				'showMore'       => rezume_t( 'نمایش بیشتر', 'Show more' ),
				'showLess'       => rezume_t( 'نمایش کمتر', 'Show less' ),
				'expand'         => rezume_t( 'بیشتر', 'More' ),
				'collapse'       => rezume_t( 'کمتر', 'Less' ),
				'sending'        => rezume_t( 'در حال ارسال…', 'Sending…' ),
				'filterError'    => rezume_t( 'خطا در فیلتر پروژه‌ها', 'Error filtering projects' ),
				'serverError'    => rezume_t( 'خطا در ارتباط با سرور. لطفاً دوباره تلاش کنید.', 'Server error. Please try again.' ),
				'sendError'      => rezume_t( 'خطا در ارسال پیام.', 'Error sending message.' ),
				'copied'         => rezume_t( 'کپی شد!', 'Copied!' ),
				'copyEmail'      => rezume_t( 'کپی ایمیل', 'Copy email' ),
				'validationFail' => rezume_t( 'لطفاً نام، ایمیل معتبر و متن پیام را کامل وارد کنید.', 'Please fill in your name, a valid email, and message.' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'add_theme_scripts', 10 );

/**
 * Preload primary self-hosted Vazirmatn variable font to prevent FOIT/CLS.
 */
function rezume_preload_fonts() {
	$font_url = get_template_directory_uri() . '/assets/fonts/Vazirmatn-Variable.woff2';
	echo '<link rel="preload" href="' . esc_url( $font_url ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}
add_action( 'wp_head', 'rezume_preload_fonts', 1 );

/**
 * Hide admin bar on single-project showcase view for distraction-free canvas experience.
 */
function rezume_project_canvas_mode() {
	if ( is_singular( 'project' ) ) {
		show_admin_bar( false );
	}
}
add_action( 'template_redirect', 'rezume_project_canvas_mode' );

/**
 * Theme supports & custom image sizes.
 */
function setup_theme() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	add_image_size( 'project-thumbnail', 800, 500, true );
	add_image_size( 'comment-thumbnail', 200, 200, true );
}
add_action( 'after_setup_theme', 'setup_theme' );

require_once get_theme_file_path( '/src/codestar-framework-2.3.1/codestar-framework.php' );
require_once get_template_directory() . '/templates/icons.php';
require_once get_template_directory() . '/templates/POSTtype_project.php';
require_once get_template_directory() . '/templates/theme_option.php';
require_once get_template_directory() . '/templates/POSTtype_comment.php';
require_once get_template_directory() . '/templates/POSTtype_message.php';
require_once get_template_directory() . '/templates/taxonomy_for_comment.php';
require_once get_template_directory() . '/templates/taxonomy_for_project.php';
require_once get_template_directory() . '/templates/project-ajax.php';
require_once get_template_directory() . '/templates/contact-form.php';
require_once get_template_directory() . '/templates/post-i18n.php';
require_once get_template_directory() . '/templates/term-i18n.php';
require_once get_template_directory() . '/templates/project-helpers.php';
require_once get_template_directory() . '/templates/seo-schema.php';

/**
 * Restrict allowed upload MIME types: permit SVG only for administrators (with sanitization).
 *
 * @param array<string, string> $mimes Existing MIME map.
 * @return array<string, string>
 */
function rezume_allowed_upload_mimes( $mimes ) {
	$mimes['pdf']      = 'application/pdf';
	$mimes['jpg|jpeg'] = 'image/jpeg';
	$mimes['png']      = 'image/png';
	$mimes['webp']     = 'image/webp';

	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	} else {
		unset( $mimes['svg'], $mimes['svgz'] );
	}

	return $mimes;
}
add_filter( 'upload_mimes', 'rezume_allowed_upload_mimes' );

/**
 * Sanitize uploaded SVG files server-side to prevent Stored XSS ([SEC-01]).
 *
 * @param array<string, mixed> $file Uploaded file array.
 * @return array<string, mixed>
 */
function rezume_sanitize_svg_upload( $file ) {
	$name = isset( $file['name'] ) ? strtolower( (string) $file['name'] ) : '';
	$type = isset( $file['type'] ) ? strtolower( (string) $file['type'] ) : '';

	if ( '.svg' !== substr( $name, -4 ) && 'image/svg+xml' !== $type ) {
		return $file;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		$file['error'] = __( 'فقط مدیر سایت مجاز به آپلود فایل SVG است.', 'rezume' );
		return $file;
	}

	if ( empty( $file['tmp_name'] ) || ! is_readable( $file['tmp_name'] ) ) {
		$file['error'] = __( 'فایل SVG قابل خواندن نیست.', 'rezume' );
		return $file;
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Reading uploaded temp file before save.
	$raw = file_get_contents( $file['tmp_name'] );
	if ( false === $raw || '' === trim( $raw ) ) {
		$file['error'] = __( 'فایل SVG خالی یا نامعتبر است.', 'rezume' );
		return $file;
	}

	// Reject embedded doctypes/entities (XXE prevention) and script constructs.
	if ( preg_match( '/<!(DOCTYPE|ENTITY)/i', $raw ) ) {
		$file['error'] = __( 'فایل SVG دارای ساختار غیرمجاز (DOCTYPE/ENTITY) است.', 'rezume' );
		return $file;
	}

	$prev = libxml_use_internal_errors( true );
	$dom  = new DOMDocument();
	$ok   = $dom->loadXML( $raw, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
	libxml_clear_errors();
	libxml_use_internal_errors( $prev );

	if ( ! $ok || ! $dom->documentElement || 'svg' !== strtolower( $dom->documentElement->tagName ) ) {
		$file['error'] = __( 'ساختار فایل SVG معتبر نیست.', 'rezume' );
		return $file;
	}

	$xpath        = new DOMXPath( $dom );
	$blocked_tags = array( 'script', 'foreignobject', 'iframe', 'object', 'embed', 'applet', 'meta', 'link', 'base', 'use', 'animate', 'set' );

	foreach ( $xpath->query( '//*' ) as $el ) {
		if ( ! $el instanceof DOMElement ) {
			continue;
		}
		if ( in_array( strtolower( (string) $el->localName ), $blocked_tags, true ) ) {
			if ( $el->parentNode ) {
				$el->parentNode->removeChild( $el );
			}
		}
	}

	foreach ( $xpath->query( '//@*' ) as $attr ) {
		$attr_name = strtolower( (string) $attr->localName );
		$attr_val  = trim( (string) $attr->nodeValue );
		if ( 0 === strpos( $attr_name, 'on' ) || preg_match( '/^\s*(javascript|data|vbscript):/i', $attr_val ) ) {
			if ( $attr->ownerElement ) {
				$attr->ownerElement->removeAttributeNode( $attr );
			}
		}
	}

	$clean_xml = $dom->saveXML( $dom->documentElement );
	if ( false === $clean_xml ) {
		$file['error'] = __( 'خطا در پاکسازی فایل SVG.', 'rezume' );
		return $file;
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Overwriting temp upload with sanitized XML.
	file_put_contents( $file['tmp_name'], $clean_xml );

	return $file;
}
add_filter( 'wp_handle_upload_prefilter', 'rezume_sanitize_svg_upload' );

/**
 * Fix SVG preview sizing in WP Media library.
 */
function admin_svg_fix() {
	echo '<style>.attachment-266x266, .thumbnail img { width: 100% !important; height: auto !important; }</style>';
}
add_action( 'admin_head', 'admin_svg_fix' );

/**
 * Fetch saved Codestar theme options array.
 *
 * @return array<string, mixed>
 */
function rezume_get_theme_options() {
	$opts = get_option( 'options', array() );
	return is_array( $opts ) ? $opts : array();
}

/**
 * Clamp a column count to 1–6.
 *
 * @param mixed $value   Raw option value.
 * @param int   $default Fallback when empty/invalid.
 * @return int
 */
function rezume_clamp_cols( $value, $default = 2 ) {
	$default = (int) $default;

	if ( '' === $value || null === $value ) {
		return max( 1, min( 6, $default ) );
	}

	$n = absint( $value );

	if ( $n < 1 || $n > 6 ) {
		return max( 1, min( 6, $default ) );
	}

	return $n;
}

/**
 * Resolve mobile/laptop/desktop column counts for a section prefix.
 *
 * @param string             $prefix   Option key prefix.
 * @param array<string, int> $defaults Default counts.
 * @return array{mobile:int,laptop:int,desktop:int}
 */
function rezume_get_grid_cols( $prefix, $defaults ) {
	$opts     = rezume_get_theme_options();
	$defaults = wp_parse_args(
		$defaults,
		array(
			'mobile'  => 1,
			'laptop'  => 2,
			'desktop' => 3,
		)
	);

	return array(
		'mobile'  => rezume_clamp_cols( $opts[ $prefix . '_cols_mobile' ] ?? null, $defaults['mobile'] ),
		'laptop'  => rezume_clamp_cols( $opts[ $prefix . '_cols_laptop' ] ?? null, $defaults['laptop'] ),
		'desktop' => rezume_clamp_cols( $opts[ $prefix . '_cols_desktop' ] ?? null, $defaults['desktop'] ),
	);
}

/**
 * Render HTML attributes for a dynamic responsive grid container.
 *
 * @param int    $mobile      Columns below md.
 * @param int    $laptop      Columns from md.
 * @param int    $desktop     Columns from xl.
 * @param string $extra_class Extra CSS classes.
 */
function rezume_print_grid_attrs( $mobile, $laptop, $desktop, $extra_class = '' ) {
	$mobile  = rezume_clamp_cols( $mobile, 1 );
	$laptop  = rezume_clamp_cols( $laptop, 2 );
	$desktop = rezume_clamp_cols( $desktop, 3 );
	$class   = trim( 'rezume-dynamic-grid ' . $extra_class );
	$style   = sprintf(
		'--cols-mobile:%d;--cols-laptop:%d;--cols-desktop:%d',
		$mobile,
		$laptop,
		$desktop
	);

	echo 'class="' . esc_attr( $class ) . '" style="' . esc_attr( $style ) . '"';
}

/**
 * Current site language: 'fa' or 'en'.
 *
 * @return string
 */
function rezume_current_lang() {
	static $lang = null;

	if ( null !== $lang ) {
		return $lang;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only public language preference query param.
	$req_lang = isset( $_GET['lang'] ) ? sanitize_key( wp_unslash( $_GET['lang'] ) ) : '';
	$ck_lang  = isset( $_COOKIE['rezume_lang'] ) ? sanitize_key( wp_unslash( $_COOKIE['rezume_lang'] ) ) : '';

	if ( in_array( $req_lang, array( 'fa', 'en' ), true ) ) {
		$lang = $req_lang;
	} elseif ( in_array( $ck_lang, array( 'fa', 'en' ), true ) ) {
		$lang = $ck_lang;
	} else {
		$lang = 'fa';
	}

	return $lang;
}

function rezume_is_en() {
	return 'en' === rezume_current_lang();
}

/**
 * Select text based on active language.
 *
 * @param string $fa Persian text.
 * @param string $en English text.
 * @return string
 */
function rezume_t( $fa, $en ) {
	return rezume_is_en() ? $en : $fa;
}

/**
 * Fetch localized theme option value (uses {key}_en when English mode is active).
 *
 * @param string $key     Option key.
 * @param string $default Fallback string.
 * @return string
 */
function rezume_opt( $key, $default = '' ) {
	$opts = rezume_get_theme_options();

	if ( rezume_is_en() ) {
		$en = isset( $opts[ $key . '_en' ] ) ? $opts[ $key . '_en' ] : '';
		if ( '' !== trim( (string) $en ) ) {
			return (string) $en;
		}
	}

	$fa = isset( $opts[ $key ] ) ? $opts[ $key ] : '';
	if ( '' !== trim( (string) $fa ) ) {
		return (string) $fa;
	}

	return (string) $default;
}

/**
 * Language switch URL (raw — always escape with esc_url() at echo sink).
 *
 * @param string $lang Target language ('fa' or 'en').
 * @return string
 */
function rezume_lang_switch_url( $lang ) {
	$lang = in_array( $lang, array( 'fa', 'en' ), true ) ? $lang : 'fa';
	return add_query_arg( 'lang', $lang, remove_query_arg( 'lang' ) );
}

/**
 * Append current language query arg to a URL.
 *
 * @param string $url Absolute or relative URL.
 * @return string
 */
function rezume_url_with_lang( $url ) {
	$url = (string) $url;

	if ( '' === $url ) {
		return $url;
	}

	return add_query_arg( 'lang', rezume_current_lang(), $url );
}

/**
 * Persist chosen language in cookie with secure attributes ([SEC-10]).
 */
function rezume_set_lang_cookie() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public language switch query param.
	$req_lang = isset( $_GET['lang'] ) ? sanitize_key( wp_unslash( $_GET['lang'] ) ) : '';

	if ( in_array( $req_lang, array( 'fa', 'en' ), true ) && ! headers_sent() ) {
		$path = defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/';
		setcookie(
			'rezume_lang',
			$req_lang,
			array(
				'expires'  => time() + YEAR_IN_SECONDS,
				'path'     => $path,
				'domain'   => defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '',
				'secure'   => is_ssl(),
				'httponly' => true,
				'samesite' => 'Lax',
			)
		);
		$_COOKIE['rezume_lang'] = $req_lang;
	}
}
add_action( 'init', 'rezume_set_lang_cookie' );

/**
 * Normalize Codestar media/upload/ID/URL values to a URL string.
 *
 * @param mixed $value Option value.
 * @return string
 */
function rezume_get_media_url( $value ) {
	if ( empty( $value ) ) {
		return '';
	}

	if ( is_array( $value ) && ! empty( $value['url'] ) ) {
		return (string) $value['url'];
	}

	if ( is_string( $value ) ) {
		return $value;
	}

	if ( is_numeric( $value ) ) {
		$url = wp_get_attachment_url( (int) $value );
		return $url ? (string) $url : '';
	}

	return '';
}

function rezume_get_featured_project_id() {
	$opts = rezume_get_theme_options();
	return ! empty( $opts['featured_project_id'] ) ? (int) $opts['featured_project_id'] : 0;
}

function rezume_output_favicon() {
	$url = rezume_get_media_url( rezume_get_theme_options()['site_favicon'] ?? '' );

	if ( $url ) {
		echo '<link rel="icon" href="' . esc_url( $url ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'rezume_output_favicon', 2 );

function rezume_body_classes( $classes ) {
	$url = rezume_get_media_url( rezume_get_theme_options()['site_bg_image'] ?? '' );

	if ( $url ) {
		$classes[] = 'has-custom-bg';
	}

	if ( is_singular( 'project' ) ) {
		$classes[] = 'rezume-project-canvas';
	}

	$classes[] = 'lang-' . rezume_current_lang();

	return $classes;
}
add_filter( 'body_class', 'rezume_body_classes' );

function rezume_custom_bg_styles() {
	$opts   = rezume_get_theme_options();
	$bg_url = rezume_get_media_url( $opts['site_bg_image'] ?? '' );

	if ( ! $bg_url ) {
		return;
	}

	$overlay         = isset( $opts['site_bg_overlay'] ) ? (int) $opts['site_bg_overlay'] : 70;
	$overlay_opacity = min( 90, max( 0, $overlay ) ) / 100;
	?>
	<style id="rezume-custom-bg">
		body.has-custom-bg {
			--site-bg-image: url('<?php echo esc_url( $bg_url ); ?>');
			--site-bg-overlay: <?php echo esc_attr( (string) $overlay_opacity ); ?>;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'rezume_custom_bg_styles', 3 );
