<?php
/**
 * Categorized Skills & Optional Experience Timeline section.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts           = rezume_get_theme_options();
$skills_list    = ! empty( $opts['skills_list'] ) && is_array( $opts['skills_list'] ) ? $opts['skills_list'] : array();
$skill_cats     = rezume_get_skill_categories();
$present_cats   = array();
$experience     = rezume_get_experience_items();
$exp_title      = rezume_opt( 'experience_title', rezume_t( 'مسیر حرفه‌ای و تجربه‌ها', 'Experience & Journey' ) );

foreach ( $skills_list as $skill_row ) {
	$cat_key                  = rezume_get_skill_category_key( $skill_row );
	$present_cats[ $cat_key ] = true;
}

$skills_cols = rezume_get_grid_cols(
	'skills',
	array(
		'mobile'  => 2,
		'laptop'  => 4,
		'desktop' => 4,
	)
);
?>
<section id="skills" class="relative isolate px-4 py-12 sm:px-6 md:px-10 md:py-16">
	<div class="mx-auto flex max-w-6xl flex-col gap-10">
		<div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
			<div class="flex flex-col gap-2 text-start">
				<span class="text-xs font-semibold tracking-wider text-bn-soft uppercase">
					<?php echo esc_html( rezume_t( 'جعبه‌ابزار تخصصی', 'Tech Stack' ) ); ?>
				</span>
				<h2 class="text-2xl font-bold text-white sm:text-3xl lg:text-4xl">
					<?php echo esc_html( rezume_t( 'مهارت‌ها و فناوری‌ها', 'Skills & Technologies' ) ); ?>
				</h2>
			</div>

			<?php if ( count( $present_cats ) > 1 ) : ?>
				<div
					class="glass-pill flex max-w-full items-center gap-1.5 overflow-x-auto rounded-full p-1.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
					role="tablist"
					aria-label="<?php echo esc_attr( rezume_t( 'فیلتر دسته‌بندی مهارت‌ها', 'Filter skills by category' ) ); ?>"
				>
					<button
						type="button"
						class="skill-filter-btn is-active shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold text-white/70 transition-colors hover:text-white sm:text-sm [&.is-active]:bg-bn [&.is-active]:text-white"
						data-skill-filter="all"
						aria-pressed="true"
					>
						<?php echo esc_html( $skill_cats['all'] ); ?>
					</button>
					<?php foreach ( $skill_cats as $cat_slug => $cat_label ) : ?>
						<?php
						if ( 'all' === $cat_slug || empty( $present_cats[ $cat_slug ] ) ) {
							continue;
						}
						?>
						<button
							type="button"
							class="skill-filter-btn shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold text-white/70 transition-colors hover:text-white sm:text-sm [&.is-active]:bg-bn [&.is-active]:text-white"
							data-skill-filter="<?php echo esc_attr( $cat_slug ); ?>"
							aria-pressed="false"
						>
							<?php echo esc_html( $cat_label ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $skills_list ) ) : ?>
			<div <?php rezume_print_grid_attrs( $skills_cols['mobile'], $skills_cols['laptop'], $skills_cols['desktop'], 'skills-grid' ); ?> data-gsap-batch-grid>
				<?php foreach ( $skills_list as $skill ) : ?>
					<?php
					$skill_name = rezume_get_skill_name( $skill );
					if ( '' === trim( $skill_name ) ) {
						continue;
					}
					$skill_icon = rezume_get_media_url( $skill['skill_icon'] ?? '' );
					$cat_key    = rezume_get_skill_category_key( $skill );
					$cat_label  = $skill_cats[ $cat_key ] ?? '';
					?>
					<article
						class="skill-card glass-card glass-card-hover flex flex-col items-center gap-3 px-4 py-6 text-center"
						data-skill-cat="<?php echo esc_attr( $cat_key ); ?>"
						data-gsap-batch-item
					>
						<div class="relative z-[1] flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04]">
							<?php if ( $skill_icon ) : ?>
								<img
									src="<?php echo esc_url( $skill_icon ); ?>"
									alt="<?php echo esc_attr( $skill_name ); ?>"
									class="h-9 w-9 object-contain"
									width="36"
									height="36"
									loading="lazy"
									decoding="async"
								>
							<?php else : ?>
								<span class="text-lg font-extrabold text-bn-bright"><?php echo esc_html( mb_substr( $skill_name, 0, 2 ) ); ?></span>
							<?php endif; ?>
						</div>
						<span class="relative z-[1] text-sm font-bold text-white sm:text-base"><?php echo esc_html( $skill_name ); ?></span>
						<?php if ( $cat_label ) : ?>
							<span class="relative z-[1] text-[11px] text-white/45"><?php echo esc_html( $cat_label ); ?></span>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="text-center text-sm text-mygray"><?php echo esc_html( rezume_t( 'هنوز مهارتی در تنظیمات قالب اضافه نشده است.', 'No skills added in theme settings yet.' ) ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $experience ) ) : ?>
			<div class="mt-6 flex flex-col gap-6" data-gsap-reveal>
				<div class="flex items-center gap-3 text-start">
					<span class="flex h-9 w-9 items-center justify-center rounded-xl border border-bn/30 bg-bn/15 text-bn-soft">
						<?php rezume_icon( 'briefcase', 'h-4 w-4' ); ?>
					</span>
					<h3 class="text-xl font-bold text-white sm:text-2xl"><?php echo esc_html( $exp_title ); ?></h3>
				</div>

				<ol class="relative flex flex-col gap-4 border-s border-white/12 ps-6">
					<?php foreach ( $experience as $exp ) : ?>
						<li class="glass-card relative p-5 text-start">
							<span class="absolute -start-[31px] top-6 h-3 w-3 rounded-full border-2 border-myblack bg-bn shadow-[0_0_12px_#7456FF]" aria-hidden="true"></span>
							<div class="relative z-[1] flex flex-wrap items-center justify-between gap-2">
								<div>
									<h4 class="text-base font-bold text-white sm:text-lg"><?php echo esc_html( $exp['role'] ); ?></h4>
									<?php if ( $exp['company'] ) : ?>
										<p class="text-xs font-medium text-bn-soft sm:text-sm"><?php echo esc_html( $exp['company'] ); ?></p>
									<?php endif; ?>
								</div>
								<?php if ( $exp['period'] ) : ?>
									<span class="rounded-full border border-white/12 bg-white/[0.04] px-3 py-1 text-xs font-medium text-white/75">
										<?php echo esc_html( $exp['period'] ); ?>
									</span>
								<?php endif; ?>
							</div>
							<?php if ( $exp['summary'] ) : ?>
								<p class="relative z-[1] mt-3 text-sm leading-7 text-mygray"><?php echo esc_html( $exp['summary'] ); ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		<?php endif; ?>
	</div>
</section>
