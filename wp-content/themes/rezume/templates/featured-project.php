<?php
/**
 * Featured flagship project spotlight banner.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts       = rezume_get_theme_options();
$project_id = ! empty( $opts['featured_project_id'] ) ? (int) $opts['featured_project_id'] : 0;
$project    = $project_id ? get_post( $project_id ) : null;

if ( ! $project || 'project' !== $project->post_type || 'publish' !== $project->post_status ) {
	return;
}

$role           = rezume_opt( 'featured_project_role', '' );
$case_study_url = ! empty( $opts['featured_case_study_url'] ) ? (string) $opts['featured_case_study_url'] : rezume_url_with_lang( get_permalink( $project_id ) );
$external_link  = rezume_get_project_external_link( $project_id );
$case_study     = rezume_get_project_case_study( $project_id );
$featured_image = rezume_get_media_url( $opts['featured_project_image'] ?? '' );
$thumb_id       = get_post_thumbnail_id( $project_id );
$thumb_url      = $featured_image ? $featured_image : ( $thumb_id ? (string) wp_get_attachment_image_url( $thumb_id, 'large' ) : get_template_directory_uri() . '/inc/img/resized_image-300x300.jpg' );
$full_content   = rezume_get_project_short_desc( $project_id );
$excerpt        = wp_trim_words( $full_content, 36, '…' );
$project_title  = rezume_get_localized_title( $project_id );
$categories     = rezume_get_project_categories( $project_id );
$tags           = get_the_terms( $project_id, 'post_tag' );
?>
<article class="glass-card glass-card-hover w-full p-4 sm:p-6 lg:p-8" data-gsap-reveal>
	<div class="relative z-[1] grid grid-cols-1 items-center gap-6 lg:grid-cols-12 lg:gap-10">
		<div class="lg:col-span-6">
			<div class="featured-project-image overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.45)]" data-gsap-parallax>
				<img
					src="<?php echo esc_url( $thumb_url ); ?>"
					alt="<?php echo esc_attr( $project_title ); ?>"
					width="800"
					height="500"
					loading="lazy"
					decoding="async"
				>
			</div>
		</div>

		<div class="flex flex-col gap-4 text-start lg:col-span-6 lg:gap-5">
			<div class="flex flex-wrap items-center gap-2">
				<span class="inline-flex items-center gap-1.5 rounded-full border border-bn/35 bg-bn/15 px-3 py-1 text-xs font-semibold text-bn-soft">
					<?php rezume_icon( 'sparkles', 'h-3.5 w-3.5' ); ?>
					<?php echo esc_html( rezume_t( 'پروژه شاخص', 'Featured Project' ) ); ?>
				</span>
				<?php if ( ! empty( $case_study['metric'] ) ) : ?>
					<span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-300">
						<?php rezume_icon( 'trending-up', 'h-3.5 w-3.5' ); ?>
						<?php echo esc_html( $case_study['metric'] ); ?>
					</span>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $categories ) ) : ?>
				<div class="flex flex-wrap items-center gap-1.5" aria-label="<?php echo esc_attr( rezume_t( 'حوزه‌های پروژه', 'Project categories' ) ); ?>">
					<?php foreach ( $categories as $cat_term ) : ?>
						<?php $cat_label = rezume_get_localized_term_name( $cat_term ); ?>
						<?php if ( '' !== $cat_label ) : ?>
							<span class="inline-flex items-center gap-1.5 rounded-full border border-bn/30 bg-bn/10 px-3 py-1 text-xs font-semibold text-bn-soft">
								<?php rezume_icon( 'layers', 'h-3 w-3' ); ?>
								<span><?php echo esc_html( $cat_label ); ?></span>
							</span>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<h3 class="text-2xl font-bold leading-snug text-white sm:text-3xl">
				<a href="<?php echo esc_url( $case_study_url ); ?>" class="transition-colors hover:text-bn-soft">
					<?php echo esc_html( $project_title ); ?>
				</a>
			</h3>

			<?php if ( $excerpt ) : ?>
				<p class="text-sm leading-8 text-mygray sm:text-base sm:leading-8">
					<?php echo esc_html( $excerpt ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $role ) : ?>
				<div class="flex flex-wrap items-center gap-2 text-sm">
					<span class="font-semibold text-white/85"><?php echo esc_html( rezume_t( 'نقش من:', 'Role:' ) ); ?></span>
					<span class="text-mygray"><?php echo esc_html( $role ); ?></span>
				</div>
			<?php endif; ?>

			<?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
				<div class="flex flex-wrap gap-2">
					<?php foreach ( $tags as $tag ) : ?>
						<span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-xs text-white/70">
							<?php echo esc_html( rezume_get_localized_term_name( $tag ) ); ?>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="mt-1 flex flex-wrap gap-3">
				<a href="<?php echo esc_url( $case_study_url ); ?>" class="rezume-btn-primary" data-magnetic>
					<?php echo esc_html( rezume_t( 'مشاهده مطالعه موردی', 'View Case Study' ) ); ?>
					<?php rezume_icon( rezume_is_en() ? 'arrow-right' : 'arrow-left', 'h-4 w-4' ); ?>
				</a>

				<?php if ( $external_link ) : ?>
					<a href="<?php echo esc_url( $external_link['url'] ); ?>" target="_blank" rel="noopener noreferrer" class="rezume-btn-glass">
						<?php echo esc_html( $external_link['short'] ); ?>
						<?php rezume_icon( 'external-link', 'h-3.5 w-3.5' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</article>
