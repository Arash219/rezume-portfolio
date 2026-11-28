<?php
/**
 * Projects portfolio section with featured banner and AJAX category filtering.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$project_terms = get_terms(
	array(
		'taxonomy'   => 'project_cat',
		'hide_empty' => true,
	)
);

$projects_cols = rezume_get_grid_cols(
	'projects',
	array(
		'mobile'  => 1,
		'laptop'  => 2,
		'desktop' => 3,
	)
);
?>
<section id="projects" class="relative isolate px-4 py-12 sm:px-6 md:px-10 md:py-16">
	<div class="mx-auto flex w-full max-w-6xl flex-col gap-8">
		<div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
			<div class="flex flex-col gap-2 text-start">
				<span class="text-xs font-semibold tracking-wider text-bn-soft uppercase">
					<?php echo esc_html( rezume_t( 'نمونه‌کارهای منتخب', 'Selected Portfolio' ) ); ?>
				</span>
				<h2 class="text-2xl font-bold text-white sm:text-3xl lg:text-4xl">
					<?php echo esc_html( rezume_t( 'پروژه‌ها', 'Projects' ) ); ?>
				</h2>
			</div>

			<?php if ( ! empty( $project_terms ) && ! is_wp_error( $project_terms ) ) : ?>
				<div
					class="glass-pill flex max-w-full items-center gap-1.5 overflow-x-auto rounded-full p-1.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
					role="tablist"
					aria-label="<?php echo esc_attr( rezume_t( 'فیلتر دسته‌بندی پروژه‌ها', 'Filter projects by category' ) ); ?>"
				>
					<button
						type="button"
						class="project-filter-btn is-active shrink-0 rounded-full px-4 py-1.5 text-xs font-semibold text-white/70 transition-colors hover:text-white sm:text-sm [&.is-active]:bg-bn [&.is-active]:text-white [&.is-active]:shadow-[0_6px_16px_rgba(116,86,255,0.4)]"
						data-filter="all"
						aria-pressed="true"
					>
						<?php echo esc_html( rezume_t( 'همه', 'All' ) ); ?>
					</button>
					<?php foreach ( $project_terms as $term ) : ?>
						<button
							type="button"
							class="project-filter-btn shrink-0 rounded-full px-4 py-1.5 text-xs font-semibold text-white/70 transition-colors hover:text-white sm:text-sm [&.is-active]:bg-bn [&.is-active]:text-white [&.is-active]:shadow-[0_6px_16px_rgba(116,86,255,0.4)]"
							data-filter="<?php echo esc_attr( $term->slug ); ?>"
							aria-pressed="false"
						>
							<?php echo esc_html( rezume_get_localized_term_name( $term ) ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'templates/featured-project' ); ?>

		<div <?php rezume_print_grid_attrs( $projects_cols['mobile'], $projects_cols['laptop'], $projects_cols['desktop'], 'project-grid' ); ?> data-gsap-batch-grid>
			<?php rezume_render_project_cards(); ?>
		</div>
	</div>
</section>
