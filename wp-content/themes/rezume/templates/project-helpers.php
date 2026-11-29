<?php
/**
 * Helpers for portfolio sections, single project templates, and Persian text utilities.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Normalize Arabic Kaf/Yeh to Persian Kaf/Yeh.
 *
 * @param string $text Raw string.
 * @return string
 */
function rezume_normalize_persian_chars( $text ) {
	return str_replace( array( 'ك', 'ي', 'ى' ), array( 'ک', 'ی', 'ی' ), (string) $text );
}

/**
 * Convert Persian/Arabic digits to ASCII 0-9.
 *
 * @param string $text Raw string.
 * @return string
 */
function rezume_to_ascii_digits( $text ) {
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	$arabic  = array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
	$ascii   = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );

	return str_replace( array_merge( $persian, $arabic ), array_merge( $ascii, $ascii ), (string) $text );
}

/**
 * Normalize a social/external URL so values like "www.linkedin.com/..." get https://.
 *
 * @param string $url Raw URL.
 * @return string
 */
function rezume_normalize_external_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( preg_match( '#^(https?://|mailto:|tel:)#i', $url ) ) {
		return $url;
	}
	if ( 0 === stripos( $url, 'www.' ) ) {
		return 'https://' . $url;
	}

	return $url;
}

/**
 * Whether GSAP animations are enabled in theme options.
 *
 * @return bool
 */
function rezume_is_gsap_enabled() {
	$opts = rezume_get_theme_options();
	if ( ! array_key_exists( 'enable_gsap_animations', $opts ) ) {
		return true;
	}

	return ! empty( $opts['enable_gsap_animations'] );
}

/**
 * Availability badge state and localized label.
 *
 * @return array{status: string, label: string, tone: string}
 */
function rezume_get_availability_status() {
	$opts   = rezume_get_theme_options();
	$status = isset( $opts['availability_status'] ) ? sanitize_key( (string) $opts['availability_status'] ) : 'available';

	if ( ! in_array( $status, array( 'available', 'limited', 'busy', 'hidden' ), true ) ) {
		$status = 'available';
	}

	$defaults = array(
		'available' => array(
			'fa'   => 'آماده همکاری در پروژه‌های جدید',
			'en'   => 'Available for new projects',
			'tone' => 'emerald',
		),
		'limited'   => array(
			'fa'   => 'ظرفیت محدود برای این ماه',
			'en'   => 'Limited availability this month',
			'tone' => 'amber',
		),
		'busy'      => array(
			'fa'   => 'مشغول پروژه فعلی — رزرو برای ماه آینده',
			'en'   => 'Booked — taking inquiries for next month',
			'tone' => 'rose',
		),
		'hidden'    => array(
			'fa'   => '',
			'en'   => '',
			'tone' => 'emerald',
		),
	);

	$custom_label = rezume_opt( 'availability_text', '' );
	$fallback     = rezume_is_en() ? $defaults[ $status ]['en'] : $defaults[ $status ]['fa'];

	return array(
		'status' => $status,
		'label'  => $custom_label ? $custom_label : $fallback,
		'tone'   => $defaults[ $status ]['tone'],
	);
}

/**
 * Floating highlight badges around hero portrait (Option C signature element).
 *
 * @return string[]
 */
function rezume_get_hero_badges() {
	$opts   = rezume_get_theme_options();
	$custom = ! empty( $opts['hero_badges'] ) && is_array( $opts['hero_badges'] ) ? $opts['hero_badges'] : array();
	$out    = array();

	foreach ( $custom as $row ) {
		$text = rezume_is_en()
			? ( ! empty( $row['label_en'] ) ? (string) $row['label_en'] : (string) ( $row['label'] ?? '' ) )
			: (string) ( $row['label'] ?? '' );
		$text = trim( $text );
		if ( '' !== $text ) {
			$out[] = $text;
		}
	}

	if ( ! empty( $out ) ) {
		return array_slice( $out, 0, 3 );
	}

	return array(
		rezume_t( '۵+ سال تجربه', '5+ Years Exp.' ),
		'UI/UX Design',
		'WordPress & Front-End',
	);
}

/**
 * Metrics strip items for animated GSAP counters.
 *
 * @return array<int, array{number: int, suffix: string, label: string}>
 */
function rezume_get_metrics_items() {
	$opts   = rezume_get_theme_options();
	$custom = ! empty( $opts['metrics_items'] ) && is_array( $opts['metrics_items'] ) ? $opts['metrics_items'] : array();
	$items  = array();

	foreach ( $custom as $row ) {
		$num   = isset( $row['number'] ) ? absint( rezume_to_ascii_digits( (string) $row['number'] ) ) : 0;
		$label = rezume_is_en()
			? trim( (string) ( ! empty( $row['label_en'] ) ? $row['label_en'] : ( $row['label'] ?? '' ) ) )
			: trim( (string) ( $row['label'] ?? '' ) );
		if ( '' === $label ) {
			continue;
		}
		$items[] = array(
			'number' => $num,
			'suffix' => isset( $row['suffix'] ) ? trim( (string) $row['suffix'] ) : '+',
			'label'  => $label,
		);
	}

	if ( ! empty( $items ) ) {
		return $items;
	}

	return array(
		array(
			'number' => 5,
			'suffix' => '+',
			'label'  => rezume_t( 'سال تجربه تخصصی', 'Years Experience' ),
		),
		array(
			'number' => 30,
			'suffix' => '+',
			'label'  => rezume_t( 'پروژه موفق تحویلی', 'Projects Delivered' ),
		),
		array(
			'number' => 98,
			'suffix' => '%',
			'label'  => rezume_t( 'رضایت کارفرمایان', 'Client Satisfaction' ),
		),
		array(
			'number' => 100,
			'suffix' => '%',
			'label'  => rezume_t( 'کدنویسی استاندارد و ریسپانسیو', 'Responsive & Clean Code' ),
		),
	);
}

/**
 * Collaboration process steps (4-step workflow).
 *
 * @return array<int, array{step: string, title: string, desc: string, icon: string}>
 */
function rezume_get_process_steps() {
	$opts   = rezume_get_theme_options();
	$custom = ! empty( $opts['process_steps'] ) && is_array( $opts['process_steps'] ) ? $opts['process_steps'] : array();
	$icons  = array( 'target', 'sparkles', 'code', 'trending-up' );
	$steps  = array();

	foreach ( $custom as $idx => $row ) {
		$title = rezume_is_en()
			? trim( (string) ( ! empty( $row['title_en'] ) ? $row['title_en'] : ( $row['title'] ?? '' ) ) )
			: trim( (string) ( $row['title'] ?? '' ) );
		$desc  = rezume_is_en()
			? trim( (string) ( ! empty( $row['desc_en'] ) ? $row['desc_en'] : ( $row['desc'] ?? '' ) ) )
			: trim( (string) ( $row['desc'] ?? '' ) );

		if ( '' === $title ) {
			continue;
		}
		$steps[] = array(
			'step'  => sprintf( '%02d', $idx + 1 ),
			'title' => $title,
			'desc'  => $desc,
			'icon'  => $icons[ $idx % count( $icons ) ],
		);
	}

	if ( ! empty( $steps ) ) {
		return $steps;
	}

	return array(
		array(
			'step'  => '01',
			'title' => rezume_t( 'کشف نیاز و استراتژی', 'Discovery & Strategy' ),
			'desc'  => rezume_t( 'بررسی دقیق اهداف کسب‌وکار، مخاطب هدف و ساختار صفحات برای تعیین نقشه راه شفاف قبل از شروع کار.', 'Understanding business goals, target users, and architecture to lock in a clear roadmap.' ),
			'icon'  => 'target',
		),
		array(
			'step'  => '02',
			'title' => rezume_t( 'طراحی رابط کاربری (UI/UX)', 'UI/UX & Prototyping' ),
			'desc'  => rezume_t( 'خلق سیستم طراحی اختصاصی، تایپوگرافی خوانا و تجربه کاربری دقیق در موبایل و دسکتاپ منطبق بر هویت برند.', 'Crafting an intentional design system, typography scale, and responsive prototypes.' ),
			'icon'  => 'sparkles',
		),
		array(
			'step'  => '03',
			'title' => rezume_t( 'توسعه، انیمیشن و امنیت', 'Engineering & Motion' ),
			'desc'  => rezume_t( 'پیاده‌سازی تمیز و سریع با استانداردهای وردپرس، Tailwind CSS، انیمیشن‌های روان GSAP و رعایت کامل امنیت.', 'Clean, fast WordPress & frontend engineering with GSAP motion and security hardening.' ),
			'icon'  => 'code',
		),
		array(
			'step'  => '04',
			'title' => rezume_t( 'تست، تحویل و پشتیبانی', 'QA, Launch & Support' ),
			'desc'  => rezume_t( 'تست ریسپانسیو، سرعت لود، سئوی فنی و آموزش کار با پنل مدیریت برای اطمینان از عملکرد بی‌نقص سایت.', 'Cross-device QA, performance tuning, technical SEO, and smooth handover with support.' ),
			'icon'  => 'trending-up',
		),
	);
}

/**
 * Experience timeline items from theme options.
 *
 * @return array<int, array{period: string, role: string, company: string, summary: string}>
 */
function rezume_get_experience_items() {
	$opts   = rezume_get_theme_options();
	$custom = ! empty( $opts['experience_items'] ) && is_array( $opts['experience_items'] ) ? $opts['experience_items'] : array();
	$items  = array();

	foreach ( $custom as $row ) {
		$role = rezume_is_en()
			? trim( (string) ( ! empty( $row['role_en'] ) ? $row['role_en'] : ( $row['role'] ?? '' ) ) )
			: trim( (string) ( $row['role'] ?? '' ) );
		if ( '' === $role ) {
			continue;
		}
		$items[] = array(
			'period'  => rezume_is_en()
				? trim( (string) ( ! empty( $row['period_en'] ) ? $row['period_en'] : ( $row['period'] ?? '' ) ) )
				: trim( (string) ( $row['period'] ?? '' ) ),
			'role'    => $role,
			'company' => rezume_is_en()
				? trim( (string) ( ! empty( $row['company_en'] ) ? $row['company_en'] : ( $row['company'] ?? '' ) ) )
				: trim( (string) ( $row['company'] ?? '' ) ),
			'summary' => rezume_is_en()
				? trim( (string) ( ! empty( $row['summary_en'] ) ? $row['summary_en'] : ( $row['summary'] ?? '' ) ) )
				: trim( (string) ( $row['summary'] ?? '' ) ),
		);
	}

	return $items;
}

/**
 * All skills defined in theme options.
 *
 * @return array<int, array<string, mixed>>
 */
function rezume_get_theme_skills_list() {
	$opts = rezume_get_theme_options();

	if ( empty( $opts['skills_list'] ) || ! is_array( $opts['skills_list'] ) ) {
		return array();
	}

	return array_values( $opts['skills_list'] );
}

/**
 * Skill category labels map.
 *
 * @return array<string, string>
 */
function rezume_get_skill_categories() {
	return array(
		'all'       => rezume_t( 'همه مهارت‌ها', 'All Skills' ),
		'frontend'  => rezume_t( 'فرانت‌اند و انیمیشن', 'Frontend & Motion' ),
		'wordpress' => rezume_t( 'وردپرس و بک‌اند', 'WordPress & Backend' ),
		'design'    => rezume_t( 'طراحی UI/UX', 'UI/UX Design' ),
		'tools'     => rezume_t( 'ابزارها و بهینه‌سازی', 'Tools & Workflow' ),
	);
}

/**
 * Infer a default category for legacy skills that have no category saved yet.
 *
 * @param array<string, mixed> $skill Skill row.
 * @return string
 */
function rezume_get_skill_category_key( $skill ) {
	if ( ! empty( $skill['skill_category'] ) ) {
		$key = sanitize_key( (string) $skill['skill_category'] );
		if ( in_array( $key, array( 'frontend', 'wordpress', 'design', 'tools' ), true ) ) {
			return $key;
		}
	}

	$name = strtolower( (string) ( $skill['skill_name'] ?? '' ) );
	if ( preg_match( '/figma|photoshop|xd|ui|ux|illustrator/', $name ) ) {
		return 'design';
	}
	if ( preg_match( '/wordpress|php|woocommerce|mysql|laravel|acf|elementor/', $name ) ) {
		return 'wordpress';
	}
	if ( preg_match( '/git|seo|docker|npm|vite|webpack/', $name ) ) {
		return 'tools';
	}

	return 'frontend';
}

/**
 * Localized skill name from a skill row.
 *
 * @param array<string, mixed> $skill Skill row from theme options.
 * @return string
 */
function rezume_get_skill_name( $skill ) {
	$name = ! empty( $skill['skill_name'] ) ? (string) $skill['skill_name'] : '';

	if ( rezume_is_en() && ! empty( $skill['skill_name_en'] ) ) {
		$name = (string) $skill['skill_name_en'];
	}

	return $name;
}

/**
 * Skills selected for a project (from theme options list).
 *
 * @param int $post_id Post ID.
 * @return array<int, array{name: string, icon: string}>
 */
function rezume_get_project_skills( $post_id = 0 ) {
	$post_id  = $post_id ? (int) $post_id : get_the_ID();
	$selected = get_post_meta( $post_id, 'project_skills', true );
	$all      = rezume_get_theme_skills_list();
	$output   = array();

	if ( ! is_array( $selected ) ) {
		return $output;
	}

	foreach ( $selected as $index ) {
		if ( ! is_numeric( $index ) ) {
			continue;
		}
		$index = (int) $index;

		if ( ! isset( $all[ $index ] ) ) {
			continue;
		}

		$name = rezume_get_skill_name( $all[ $index ] );

		if ( '' === trim( $name ) ) {
			continue;
		}

		$output[] = array(
			'name' => $name,
			'icon' => rezume_get_media_url( $all[ $index ]['skill_icon'] ?? '' ),
		);
	}

	return $output;
}

/**
 * Hero slider slides for a project.
 *
 * @param int $post_id Post ID.
 * @return array<int, array{type: string, id?: int, url?: string, embed?: string, mime?: string}>
 */
function rezume_get_project_slider( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$slides  = get_post_meta( $post_id, 'project_slider', true );
	$output  = array();

	if ( ! is_array( $slides ) ) {
		$slides = array();
	}

	foreach ( $slides as $slide ) {
		if ( ! is_array( $slide ) || empty( $slide['type'] ) ) {
			continue;
		}

		$type = sanitize_key( $slide['type'] );

		if ( 'image' === $type ) {
			$id = ! empty( $slide['id'] ) ? absint( $slide['id'] ) : 0;

			if ( ! $id || ! wp_attachment_is_image( $id ) ) {
				continue;
			}

			$img_url = wp_get_attachment_image_url( $id, 'large' );
			if ( ! $img_url ) {
				continue;
			}

			$output[] = array(
				'type' => 'image',
				'id'   => $id,
				'url'  => $img_url,
			);
			continue;
		}

		if ( 'video' === $type ) {
			$id  = ! empty( $slide['id'] ) ? absint( $slide['id'] ) : 0;
			$url = ! empty( $slide['url'] ) ? esc_url_raw( $slide['url'], array( 'http', 'https' ) ) : '';

			if ( $id ) {
				$file_url = wp_get_attachment_url( $id );
				$mime     = get_post_mime_type( $id );

				if ( $file_url ) {
					$output[] = array(
						'type' => 'video',
						'id'   => $id,
						'url'  => $file_url,
						'mime' => $mime ? $mime : 'video/mp4',
					);
					continue;
				}
			}

			if ( $url ) {
				$embed = class_exists( 'PDM_Project_Fields' )
					? PDM_Project_Fields::get_video_embed_url( $url )
					: '';

				if ( $embed ) {
					$output[] = array(
						'type'  => 'video',
						'url'   => $url,
						'embed' => $embed,
					);
				}
			}
		}
	}

	if ( empty( $output ) ) {
		$thumb_id = get_post_thumbnail_id( $post_id );

		if ( $thumb_id ) {
			$thumb_url = wp_get_attachment_image_url( $thumb_id, 'large' );
			if ( $thumb_url ) {
				$output[] = array(
					'type' => 'image',
					'id'   => $thumb_id,
					'url'  => $thumb_url,
				);
			}
		}
	}

	return $output;
}

/**
 * Dedicated mobile preview screenshot data for a project.
 * Returns null when no real mobile screenshot was uploaded (never fakes mobile with desktop slide).
 *
 * @param int $post_id Post ID.
 * @return array{id: int, url: string, full: string}|null
 */
function rezume_get_project_mobile_image( $post_id = 0 ) {
	$post_id   = $post_id ? (int) $post_id : get_the_ID();
	$mobile_id = absint( get_post_meta( $post_id, 'project_mobile_image', true ) );

	if ( ! $mobile_id || ! wp_attachment_is_image( $mobile_id ) ) {
		return null;
	}

	$url = wp_get_attachment_image_url( $mobile_id, 'large' );
	if ( ! $url ) {
		return null;
	}

	$full = wp_get_attachment_image_url( $mobile_id, 'full' );

	return array(
		'id'   => $mobile_id,
		'url'  => (string) $url,
		'full' => $full ? (string) $full : (string) $url,
	);
}

/**
 * Safe video embed URL validator (works even if an older project-demo-manager version is active).
 *
 * @param string $url Embed URL to validate.
 * @return bool
 */
function rezume_is_trusted_video_embed_url( $url ) {
	if ( class_exists( 'PDM_Project_Fields' ) && method_exists( 'PDM_Project_Fields', 'is_trusted_video_embed_url' ) ) {
		return PDM_Project_Fields::is_trusted_video_embed_url( $url );
	}

	$parts = wp_parse_url( trim( (string) $url ) );
	if ( ! is_array( $parts ) || empty( $parts['host'] ) || empty( $parts['scheme'] ) ) {
		return false;
	}

	if ( 'https' !== strtolower( (string) $parts['scheme'] ) ) {
		return false;
	}

	$host = strtolower( (string) $parts['host'] );
	$path = isset( $parts['path'] ) ? (string) $parts['path'] : '';

	if ( in_array( $host, array( 'aparat.com', 'www.aparat.com' ), true ) ) {
		return (bool) preg_match( '#^/video/video/embed/videohash/[a-zA-Z0-9_-]{3,32}(?:/.*)?$#', $path );
	}

	if ( in_array( $host, array( 'www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'youtube-nocookie.com' ), true ) ) {
		return (bool) preg_match( '#^/embed/[a-zA-Z0-9_-]{6,20}/?$#', $path );
	}

	return false;
}

/**
 * Structured Case Study fields (Challenge / Solution / Result / KPI Metric).
 *
 * @param int $post_id Post ID.
 * @return array{metric: string, challenge: string, solution: string, result: string, has_any: bool}
 */
function rezume_get_project_case_study( $post_id = 0 ) {
	$post_id   = $post_id ? (int) $post_id : get_the_ID();
	$metric    = rezume_get_localized_meta( $post_id, 'project_result_metric' );
	$challenge = rezume_get_localized_meta( $post_id, 'project_challenge' );
	$solution  = rezume_get_localized_meta( $post_id, 'project_solution' );
	$result    = rezume_get_localized_meta( $post_id, 'project_result' );

	return array(
		'metric'    => $metric,
		'challenge' => $challenge,
		'solution'  => $solution,
		'result'    => $result,
		'has_any'   => ( '' !== $challenge || '' !== $solution || '' !== $result ),
	);
}

/**
 * Previous and Next published projects for single-project footer navigation.
 *
 * @param int $post_id Current project ID.
 * @return array{prev: ?array{id: int, title: string, url: string}, next: ?array{id: int, title: string, url: string}}
 */
function rezume_get_adjacent_projects( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$ids     = get_posts(
		array(
			'post_type'      => 'project',
			'post_status'    => 'publish',
			'posts_per_page' => 60,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
		)
	);

	$result = array(
		'prev' => null,
		'next' => null,
	);

	if ( count( $ids ) < 2 ) {
		return $result;
	}

	$pos = array_search( $post_id, $ids, true );
	if ( false === $pos ) {
		return $result;
	}

	$prev_id = isset( $ids[ $pos - 1 ] ) ? (int) $ids[ $pos - 1 ] : 0;
	$next_id = isset( $ids[ $pos + 1 ] ) ? (int) $ids[ $pos + 1 ] : 0;

	if ( $prev_id ) {
		$result['prev'] = array(
			'id'    => $prev_id,
			'title' => rezume_get_localized_title( $prev_id ),
			'url'   => rezume_url_with_lang( get_permalink( $prev_id ) ),
		);
	}

	if ( $next_id ) {
		$result['next'] = array(
			'id'    => $next_id,
			'title' => rezume_get_localized_title( $next_id ),
			'url'   => rezume_url_with_lang( get_permalink( $next_id ) ),
		);
	}

	return $result;
}

/**
 * Gallery image URLs for a project.
 *
 * @param int $post_id Post ID.
 * @return array<int, array{id: int, url: string, full: string}>
 */
function rezume_get_project_gallery( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$ids     = class_exists( 'PDM_Project_Fields' )
		? PDM_Project_Fields::get_gallery_ids( $post_id )
		: array();
	$output  = array();

	foreach ( $ids as $attachment_id ) {
		if ( ! wp_attachment_is_image( $attachment_id ) ) {
			continue;
		}

		$url = wp_get_attachment_image_url( $attachment_id, 'medium_large' );

		if ( ! $url ) {
			continue;
		}

		$full     = wp_get_attachment_image_url( $attachment_id, 'full' );
		$output[] = array(
			'id'   => $attachment_id,
			'url'  => $url,
			'full' => $full ? $full : $url,
		);
	}

	return $output;
}

/**
 * Localized post meta: prefers {key}_en in English mode.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key without _en suffix.
 * @return string
 */
function rezume_get_localized_meta( $post_id, $key ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( rezume_is_en() ) {
		$en = get_post_meta( $post_id, $key . '_en', true );
		if ( is_string( $en ) && '' !== trim( $en ) ) {
			return trim( $en );
		}
	}

	$fa = get_post_meta( $post_id, $key, true );

	return is_string( $fa ) ? trim( $fa ) : '';
}

/**
 * Localized taxonomy term name from term meta name_en with built-in common fallbacks.
 *
 * @param WP_Term|int|null $term Term object or ID.
 * @return string
 */
function rezume_get_localized_term_name( $term ) {
	if ( is_numeric( $term ) ) {
		$term = get_term( (int) $term );
	}

	if ( ! $term || is_wp_error( $term ) || empty( $term->name ) ) {
		return '';
	}

	if ( rezume_is_en() ) {
		$en = get_term_meta( (int) $term->term_id, 'name_en', true );
		if ( is_string( $en ) && '' !== trim( $en ) ) {
			return trim( $en );
		}

		$normalized = trim( rezume_normalize_persian_chars( (string) $term->name ) );
		$fallbacks  = array(
			'وب سایت'  => 'Website',
			'وب‌سایت'  => 'Website',
			'وبسایت'   => 'Website',
			'قالب'     => 'Theme',
			'افزونه'   => 'Plugin',
			'پلاگین'   => 'Plugin',
			'بازی'     => 'Game',
			'پلتفرم'   => 'Platform',
			'فروشگاهی' => 'E-Commerce',
			'فروشگاه'  => 'E-Commerce',
			'طراحی UI' => 'UI Design',
		);
		if ( isset( $fallbacks[ $normalized ] ) ) {
			return $fallbacks[ $normalized ];
		}
	}

	return (string) $term->name;
}

/**
 * Feature checklist lines for the about section.
 *
 * @param int $post_id Post ID.
 * @return string[]
 */
function rezume_get_project_features( $post_id = 0 ) {
	$post_id  = $post_id ? (int) $post_id : get_the_ID();
	$raw      = rezume_get_localized_meta( $post_id, 'project_features' );
	$features = array();

	if ( '' === $raw ) {
		return $features;
	}

	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( $line );

		if ( '' !== $line ) {
			$features[] = $line;
		}
	}

	return $features;
}

/**
 * Short description with bilingual fallbacks.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function rezume_get_project_short_desc( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( rezume_is_en() ) {
		$short_en = get_post_meta( $post_id, 'project_short_desc_en', true );
		if ( is_string( $short_en ) && '' !== trim( $short_en ) ) {
			return trim( $short_en );
		}

		if ( defined( 'REZUME_META_CONTENT_EN' ) ) {
			$content_en = get_post_meta( $post_id, REZUME_META_CONTENT_EN, true );
			if ( is_string( $content_en ) && '' !== trim( $content_en ) ) {
				return wp_trim_words( wp_strip_all_tags( $content_en ), 40, '…' );
			}
		}
	}

	$short = get_post_meta( $post_id, 'project_short_desc', true );

	if ( is_string( $short ) && '' !== trim( $short ) ) {
		return trim( $short );
	}

	$post = get_post( $post_id );

	if ( $post && ! empty( $post->post_excerpt ) ) {
		return trim( $post->post_excerpt );
	}

	return wp_trim_words( rezume_get_localized_plain_content( $post_id ), 40, '…' );
}

/**
 * Full description with bilingual fallbacks.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function rezume_get_project_full_desc( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( rezume_is_en() ) {
		$full_en = get_post_meta( $post_id, 'project_full_desc_en', true );
		if ( is_string( $full_en ) && '' !== trim( $full_en ) ) {
			return trim( $full_en );
		}

		if ( defined( 'REZUME_META_CONTENT_EN' ) ) {
			$content_en = get_post_meta( $post_id, REZUME_META_CONTENT_EN, true );
			if ( is_string( $content_en ) && '' !== trim( $content_en ) ) {
				return trim( $content_en );
			}
		}
	}

	$full = get_post_meta( $post_id, 'project_full_desc', true );

	if ( is_string( $full ) && '' !== trim( $full ) ) {
		return trim( $full );
	}

	return trim( rezume_get_localized_content_raw( $post_id ) );
}

/**
 * All project category terms assigned to a project.
 *
 * @param int $post_id Post ID.
 * @return WP_Term[]
 */
function rezume_get_project_categories( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, 'project_cat' );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return array();
	}

	return array_values( $terms );
}

/**
 * Primary project category term (backwards-compatible helper).
 *
 * @param int $post_id Post ID.
 * @return WP_Term|null
 */
function rezume_get_project_primary_category( $post_id = 0 ) {
	$terms = rezume_get_project_categories( $post_id );

	return ! empty( $terms ) ? $terms[0] : null;
}

/**
 * Theme background image + overlay for canvas pages.
 *
 * @return array{url: string, overlay: float}
 */
function rezume_get_site_bg_data() {
	$opts    = rezume_get_theme_options();
	$url     = rezume_get_media_url( $opts['site_bg_image'] ?? '' );
	$overlay = isset( $opts['site_bg_overlay'] ) ? (int) $opts['site_bg_overlay'] : 65;

	return array(
		'url'     => $url,
		'overlay' => min( 90, max( 0, $overlay ) ) / 100,
	);
}

/**
 * Custom title for the project features subsection.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function rezume_get_project_features_title( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$title   = rezume_get_localized_meta( $post_id, 'project_features_title' );

	if ( '' !== $title ) {
		return $title;
	}

	return rezume_t( 'ویژگی‌های کلیدی', 'Key Features' );
}

/**
 * Primary external project link (demo or website) with localized labels.
 *
 * @param int $post_id Post ID.
 * @return array{url: string, type: string, label: string, short: string}|null
 */
function rezume_get_project_external_link( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$url     = trim( (string) get_post_meta( $post_id, 'project_demo_url', true ) );

	if ( '' === $url ) {
		$legacy = get_post_meta( $post_id, 'sub_web', true );
		if ( is_string( $legacy ) ) {
			$url = trim( $legacy );
		}
	}

	if ( '' === $url ) {
		return null;
	}

	$type = get_post_meta( $post_id, 'project_link_type', true );
	if ( 'site' !== $type ) {
		$type = 'demo';
	}

	if ( 'site' === $type ) {
		return array(
			'url'   => $url,
			'type'  => 'site',
			'label' => rezume_t( 'مشاهده سایت', 'Visit Website' ),
			'short' => rezume_t( 'لینک سایت', 'Website' ),
		);
	}

	return array(
		'url'   => $url,
		'type'  => 'demo',
		'label' => rezume_t( 'مشاهده دمو زنده', 'View Live Demo' ),
		'short' => rezume_t( 'دمو زنده', 'Live Demo' ),
	);
}

/**
 * Home URL with hash anchor (works on single pages too).
 *
 * @param string $anchor Anchor without #.
 * @return string
 */
function rezume_home_anchor( $anchor ) {
	$anchor = ltrim( (string) $anchor, '#' );

	if ( is_front_page() ) {
		return '#' . $anchor;
	}

	return rezume_url_with_lang( home_url( '/#' . $anchor ) );
}
