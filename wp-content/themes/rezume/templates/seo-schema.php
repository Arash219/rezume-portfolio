<?php
/**
 * SEO metadata: Open Graph, Twitter Card, and JSON-LD Schema (Person & CreativeWork).
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print Open Graph, meta description, and JSON-LD structured data in wp_head.
 */
function rezume_output_seo_and_schema() {
	if ( is_admin() ) {
		return;
	}

	// Avoid duplicating meta description / Open Graph / JSON-LD when a dedicated SEO plugin is active.
	if ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}

	$opts      = rezume_get_theme_options();
	$site_name = get_bloginfo( 'name' );
	$is_en     = rezume_is_en();
	$locale    = $is_en ? 'en_US' : 'fa_IR';

	$person_name = $is_en ? 'Arash Helaleh' : 'آرش هلاله';
	$job_title   = rezume_opt(
		'hero_subtitle',
		$is_en ? 'UI/UX & Web Developer' : 'طراح رابط کاربری و توسعه‌دهنده وب'
	);
	$bio         = wp_strip_all_tags( (string) rezume_opt( 'my-bio', '' ) );
	$profile_img = rezume_get_media_url( $opts['my_pic_upload'] ?? '' );

	$og_type = 'website';
	$title   = $person_name . ' | ' . $job_title;
	$desc    = $bio ? wp_trim_words( $bio, 26, '…' ) : $job_title;
	$url     = rezume_url_with_lang( home_url( '/' ) );
	$image   = $profile_img;

	$schemas = array();

	if ( is_singular( 'project' ) ) {
		$post_id     = get_the_ID();
		$og_type     = 'article';
		$proj_title  = rezume_get_localized_title( $post_id );
		$proj_desc   = rezume_get_project_short_desc( $post_id );
		$thumb_id    = get_post_thumbnail_id( $post_id );
		$proj_image  = $thumb_id ? (string) wp_get_attachment_image_url( $thumb_id, 'large' ) : '';
		$title       = $proj_title . ' | ' . $person_name;
		$desc        = $proj_desc ? wp_trim_words( wp_strip_all_tags( $proj_desc ), 28, '…' ) : $title;
		$url         = rezume_url_with_lang( get_permalink( $post_id ) );
		$image       = $proj_image ? $proj_image : $profile_img;
		$skills      = rezume_get_project_skills( $post_id );
		$keywords    = wp_list_pluck( $skills, 'name' );
		$ext_link    = rezume_get_project_external_link( $post_id );
		$source_url  = trim( (string) get_post_meta( $post_id, 'project_source_url', true ) );

		$work_schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'CreativeWork',
			'name'        => $proj_title,
			'description' => $desc,
			'url'         => $url,
			'inLanguage'  => $is_en ? 'en' : 'fa',
			'author'      => array(
				'@type' => 'Person',
				'name'  => $person_name,
				'url'   => home_url( '/' ),
			),
		);

		if ( $image ) {
			$work_schema['image'] = $image;
		}
		if ( ! empty( $keywords ) ) {
			$work_schema['keywords'] = implode( ', ', $keywords );
		}
		if ( $ext_link && ! empty( $ext_link['url'] ) ) {
			$work_schema['mainEntityOfPage'] = $ext_link['url'];
		}
		if ( $source_url ) {
			$work_schema['sameAs'] = $source_url;
		}

		$schemas[] = $work_schema;
	} else {
		$same_as = array();
		foreach ( array( 'social_linkedin', 'social_github', 'social_telegram' ) as $social_key ) {
			$raw_social = isset( $opts[ $social_key ] ) ? trim( (string) $opts[ $social_key ] ) : '';
			if ( $raw_social && preg_match( '#^https?://#i', $raw_social ) ) {
				$same_as[] = $raw_social;
			}
		}

		$person_schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Person',
			'name'        => $person_name,
			'jobTitle'    => $job_title,
			'description' => $desc,
			'url'         => home_url( '/' ),
		);

		if ( $profile_img ) {
			$person_schema['image'] = $profile_img;
		}
		if ( ! empty( $same_as ) ) {
			$person_schema['sameAs'] = $same_as;
		}

		$website_schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'WebSite',
			'name'       => $site_name ? $site_name : $person_name,
			'url'        => home_url( '/' ),
			'inLanguage' => $is_en ? 'en' : 'fa',
		);

		$schemas[] = $person_schema;
		$schemas[] = $website_schema;
	}

	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( $locale ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . esc_attr( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
	if ( $image ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
	}

	foreach ( $schemas as $schema ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . "</script>\n";
	}
}
add_action( 'wp_head', 'rezume_output_seo_and_schema', 5 );
