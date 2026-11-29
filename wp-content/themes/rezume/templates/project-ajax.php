<?php
/**
 * Project cards renderer and public AJAX filter endpoint.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render project cards directly (or capture HTML for AJAX response).
 *
 * @param string $category_slug Optional project_cat term slug.
 */
function rezume_render_project_cards( $category_slug = '' ) {
	$category_slug = sanitize_title( (string) $category_slug );

	$args = array(
		'post_type'      => 'project',
		'post_status'    => 'publish',
		'posts_per_page' => 48,
		'no_found_rows'  => true,
	);

	if ( '' !== $category_slug && 'all' !== $category_slug ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'project_cat',
				'field'    => 'slug',
				'terms'    => $category_slug,
			),
		);
	}

	$the_query = new WP_Query( $args );

	if ( $the_query->have_posts() ) {
		while ( $the_query->have_posts() ) {
			$the_query->the_post();
			rezume_render_project_card();
		}
	} else {
		echo '<div class="cards-grid-empty glass-surface py-12 text-center">';
		echo '<p class="text-sm text-mygray sm:text-base">' . esc_html( rezume_t( 'هنوز پروژه‌ای در این دسته‌بندی ثبت نشده است.', 'No projects found in this category yet.' ) ) . '</p>';
		echo '</div>';
	}

	wp_reset_postdata();
}

/**
 * Return rendered project cards HTML string (for AJAX).
 *
 * @param string $category_slug Optional project_cat term slug.
 * @return string
 */
function rezume_get_project_cards_html( $category_slug = '' ) {
	ob_start();
	rezume_render_project_cards( $category_slug );
	return (string) ob_get_clean();
}

/**
 * Render an accessible single project portfolio card (no nested interactive elements).
 */
function rezume_render_project_card() {
	$post_id       = get_the_ID();
	$thumb_id      = get_post_thumbnail_id( $post_id );
	$thumb_url     = $thumb_id ? (string) wp_get_attachment_image_url( $thumb_id, 'project-thumbnail' ) : '';

	if ( ! $thumb_url ) {
		$thumb_url = get_template_directory_uri() . '/inc/img/resized_image-300x300.jpg';
	}

	$full_content  = rezume_get_project_short_desc( $post_id );
	$excerpt       = wp_trim_words( $full_content, 24, '…' );
	$needs_expand  = '' !== $full_content && $full_content !== $excerpt;
	$project_url   = rezume_url_with_lang( get_permalink( $post_id ) );
	$tags          = get_the_terms( $post_id, 'post_tag' );
	$project_title = rezume_get_localized_title( $post_id );
	$categories    = rezume_get_project_categories( $post_id );
	$case_study    = rezume_get_project_case_study( $post_id );
	?>
	<article class="project-item glass-card glass-card-hover group relative flex flex-col overflow-hidden p-3 sm:p-3.5" data-gsap-batch-item>
		<div class="relative z-[1] aspect-[16/10] overflow-hidden rounded-xl border border-white/10 bg-bgblack">
			<img
				src="<?php echo esc_url( $thumb_url ); ?>"
				alt=""
				aria-hidden="true"
				class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
				width="800"
				height="500"
				loading="lazy"
				decoding="async"
			>
			<div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-myblack/75 via-transparent to-transparent opacity-60" aria-hidden="true"></div>

			<?php if ( ! empty( $case_study['metric'] ) ) : ?>
				<span class="absolute start-2.5 top-2.5 rounded-full border border-emerald-400/35 bg-myblack/75 px-2.5 py-1 text-[11px] font-semibold text-emerald-300 backdrop-blur-md">
					<?php echo esc_html( $case_study['metric'] ); ?>
				</span>
			<?php endif; ?>
		</div>

		<div class="relative z-[1] flex flex-1 flex-col gap-2.5 px-1 pb-1 pt-3.5 text-start">
			<?php if ( ! empty( $categories ) ) : ?>
				<div class="flex flex-wrap items-center gap-1.5" aria-label="<?php echo esc_attr( rezume_t( 'دسته‌بندی‌های پروژه', 'Project categories' ) ); ?>">
					<?php foreach ( $categories as $cat_term ) : ?>
						<?php $cat_label = rezume_get_localized_term_name( $cat_term ); ?>
						<?php if ( '' !== $cat_label ) : ?>
							<span class="inline-flex items-center gap-1 rounded-full border border-bn/30 bg-bn/12 px-2.5 py-0.5 text-[11px] font-semibold text-bn-soft">
								<?php rezume_icon( 'layers', 'h-3 w-3 shrink-0' ); ?>
								<span><?php echo esc_html( $cat_label ); ?></span>
							</span>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="flex items-start justify-between gap-2">
				<h3 class="text-base font-bold leading-snug text-white sm:text-lg">
					<a href="<?php echo esc_url( $project_url ); ?>" class="after:absolute after:inset-0 focus-visible:outline-none">
						<?php echo esc_html( $project_title ); ?>
					</a>
				</h3>
				<span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/60 transition-colors group-hover:border-bn/50 group-hover:bg-bn/20 group-hover:text-white" aria-hidden="true">
					<?php rezume_icon( rezume_is_en() ? 'arrow-right' : 'arrow-left', 'h-3.5 w-3.5' ); ?>
				</span>
			</div>

			<?php if ( '' !== $full_content ) : ?>
				<div
					class="project-desc-wrap"
					data-short="<?php echo esc_attr( $excerpt ); ?>"
					data-full="<?php echo esc_attr( $full_content ); ?>"
				>
					<p class="project-desc line-clamp-2 text-xs leading-7 text-mygray sm:text-sm sm:leading-7">
						<span class="project-desc-text"><?php echo esc_html( $excerpt ); ?></span>
					</p>
					<?php if ( $needs_expand ) : ?>
						<button
							type="button"
							class="project-desc-toggle relative z-10 mt-1 text-xs font-semibold text-bn-soft transition-colors hover:text-white"
							aria-expanded="false"
							aria-label="<?php echo esc_attr( sprintf( rezume_t( 'نمایش کامل توضیحات %s', 'Toggle full description for %s' ), $project_title ) ); ?>"
							data-expand="<?php echo esc_attr( rezume_t( 'بیشتر', 'More' ) ); ?>"
							data-collapse="<?php echo esc_attr( rezume_t( 'کمتر', 'Less' ) ); ?>"
						>
							<?php echo esc_html( rezume_t( 'بیشتر', 'More' ) ); ?>
						</button>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
				<div class="mt-auto flex flex-wrap gap-1.5 pt-2">
					<?php foreach ( array_slice( $tags, 0, 4 ) as $tag ) : ?>
						<span class="rounded-md border border-white/10 bg-white/[0.04] px-2 py-0.5 text-[11px] text-white/65">
							<?php echo esc_html( rezume_get_localized_term_name( $tag ) ); ?>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * Public AJAX endpoint for project category filtering.
 */
function rezume_filter_projects_ajax() {
	check_ajax_referer( 'rezume_projects', 'nonce' );

	$category = isset( $_POST['category'] ) ? sanitize_title( wp_unslash( $_POST['category'] ) ) : 'all';

	wp_send_json_success(
		array(
			'html' => rezume_get_project_cards_html( $category ),
		)
	);
}
add_action( 'wp_ajax_filter_projects', 'rezume_filter_projects_ajax' );
add_action( 'wp_ajax_nopriv_filter_projects', 'rezume_filter_projects_ajax' );

function rezume_register_project_tags() {
	register_taxonomy_for_object_type( 'post_tag', 'project' );
}
add_action( 'init', 'rezume_register_project_tags', 20 );
