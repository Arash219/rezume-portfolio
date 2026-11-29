<?php
/**
 * Single project showcase template — Refined Deep Glass 2.0 (Unified CSS, zero external CDNs,
 * interactive Desktop/Mobile preview switcher, Case Study cards, accessible Lightbox, Prev/Next nav).
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

while ( have_posts() ) :
	the_post();

	$post_id        = get_the_ID();
	$title          = rezume_get_localized_title( $post_id );
	$short_desc     = rezume_get_project_short_desc( $post_id );
	$full_desc      = rezume_get_project_full_desc( $post_id );
	$case_study     = rezume_get_project_case_study( $post_id );
	$role           = rezume_get_localized_meta( $post_id, 'project_role' );
	$duration       = rezume_get_localized_meta( $post_id, 'project_duration' );
	$year           = rezume_get_localized_meta( $post_id, 'project_year' );
	$external_link  = rezume_get_project_external_link( $post_id );
	$source_url     = trim( (string) get_post_meta( $post_id, 'project_source_url', true ) );
	$features       = rezume_get_project_features( $post_id );
	$features_title = rezume_get_project_features_title( $post_id );
	$skills         = rezume_get_project_skills( $post_id );
	$gallery        = rezume_get_project_gallery( $post_id );
	$slides         = rezume_get_project_slider( $post_id );
	$mobile_image   = rezume_get_project_mobile_image( $post_id );
	$categories     = rezume_get_project_categories( $post_id );
	$adjacent       = rezume_get_adjacent_projects( $post_id );

	$slider_lightbox = array();
	foreach ( $slides as $slide ) {
		if ( 'image' !== $slide['type'] || empty( $slide['url'] ) ) {
			continue;
		}
		$full              = ! empty( $slide['id'] )
			? ( wp_get_attachment_image_url( (int) $slide['id'], 'full' ) ?: $slide['url'] )
			: $slide['url'];
		$slider_lightbox[] = $full;
	}

	$gallery_lightbox = array_map(
		static function ( $image ) {
			return $image['full'];
		},
		$gallery
	);

	$lightbox_payload = array(
		'slider'  => array_values( $slider_lightbox ),
		'gallery' => array_values( $gallery_lightbox ),
		'mobile'  => $mobile_image ? array( $mobile_image['full'] ) : array(),
	);

	$is_rtl       = ! rezume_is_en();
	$lang         = rezume_is_en() ? 'en' : 'fa-IR';
	$dir          = rezume_is_en() ? 'ltr' : 'rtl';
	$slide_count  = count( $slides );
	$gsap_enabled = rezume_is_gsap_enabled() ? 'yes' : 'no';
	?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr( $lang ); ?>" dir="<?php echo esc_attr( $dir ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'min-h-screen text-white antialiased' ); ?> data-gsap-enabled="<?php echo esc_attr( $gsap_enabled ); ?>">
<?php wp_body_open(); ?>

<a class="rezume-skip-link" href="#project-main-content">
	<?php echo esc_html( rezume_t( 'رفتن به جزئیات پروژه', 'Skip to project details' ) ); ?>
</a>

<div class="rezume-scroll-progress" id="rezume-scroll-progress" aria-hidden="true"></div>
<div class="rezume-ambient-bg" aria-hidden="true"></div>

<main id="project-main-content" class="relative isolate px-4 pb-16 pt-6 sm:px-6 md:px-10 md:pb-20 md:pt-8">
	<div class="mx-auto flex max-w-6xl flex-col gap-8 md:gap-10">

		<!-- Top Bar -->
		<div class="flex flex-wrap items-center justify-between gap-3">
			<a href="<?php echo esc_url( rezume_home_anchor( 'projects' ) ); ?>" class="glass-pill inline-flex w-fit items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold text-white/80 transition-colors hover:border-bn/60 hover:text-white sm:text-sm">
				<?php rezume_icon( $is_rtl ? 'arrow-right' : 'arrow-left', 'h-4 w-4 text-bn-soft' ); ?>
				<span><?php echo esc_html( rezume_t( 'بازگشت به پروژه‌ها', 'Back to projects' ) ); ?></span>
			</a>

			<div class="glass-pill flex items-center gap-1 rounded-full p-1 text-xs font-semibold" role="group" aria-label="<?php echo esc_attr( rezume_t( 'تغییر زبان', 'Language switcher' ) ); ?>">
				<a href="<?php echo esc_url( rezume_lang_switch_url( 'fa' ) ); ?>" class="rounded-full px-2.5 py-1 transition-colors <?php echo rezume_is_en() ? 'text-white/80 hover:text-white' : 'bg-bn text-white'; ?>" aria-current="<?php echo rezume_is_en() ? 'false' : 'page'; ?>">فا</a>
				<a href="<?php echo esc_url( rezume_lang_switch_url( 'en' ) ); ?>" class="rounded-full px-2.5 py-1 transition-colors <?php echo rezume_is_en() ? 'bg-bn text-white' : 'text-white/80 hover:text-white'; ?>" aria-current="<?php echo rezume_is_en() ? 'page' : 'false'; ?>">EN</a>
			</div>
		</div>

		<!-- Hero Showcase Card -->
		<section class="glass-surface p-4 sm:p-6 lg:p-8" data-gsap-reveal>
			<div class="relative z-[1] grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">

				<!-- Interactive Media & Optional Desktop/Mobile Switcher -->
				<div class="order-1 flex flex-col gap-4 lg:order-2 lg:col-span-6">
					<?php if ( ! empty( $slides ) ) : ?>
						<?php if ( $mobile_image || $slide_count > 1 ) : ?>
							<div class="flex flex-wrap items-center <?php echo $mobile_image ? 'justify-between' : 'justify-end'; ?> gap-2">
								<?php if ( $mobile_image ) : ?>
									<div class="glass-pill inline-flex items-center gap-1 rounded-full p-1" role="group" aria-label="<?php echo esc_attr( rezume_t( 'تغییر نمای پیش‌نمایش', 'Switch preview viewport' ) ); ?>">
										<button
											type="button"
											class="inline-flex items-center gap-1.5 rounded-full bg-bn px-3 py-1.5 text-xs font-semibold text-white transition-colors"
											data-viewport-mode="desktop"
											aria-pressed="true"
										>
											<?php rezume_icon( 'monitor', 'h-3.5 w-3.5' ); ?>
											<span><?php echo esc_html( rezume_t( 'نمای دسکتاپ', 'Desktop' ) ); ?></span>
										</button>
										<button
											type="button"
											class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold text-white/75 transition-colors hover:text-white"
											data-viewport-mode="mobile"
											aria-pressed="false"
										>
											<?php rezume_icon( 'smartphone', 'h-3.5 w-3.5' ); ?>
											<span><?php echo esc_html( rezume_t( 'نمای موبایل', 'Mobile' ) ); ?></span>
										</button>
									</div>
								<?php endif; ?>

								<?php if ( $slide_count > 1 ) : ?>
									<div class="flex items-center gap-1.5" data-desktop-slider-controls>
										<button type="button" class="rezume-slider-nav-btn !h-9 !w-9" data-slider-prev="project-hero-slider" aria-label="<?php echo esc_attr( rezume_t( 'اسلاید قبلی', 'Previous slide' ) ); ?>">
											<?php rezume_icon( $is_rtl ? 'chevron-right' : 'chevron-left', 'h-4 w-4' ); ?>
										</button>
										<button type="button" class="rezume-slider-nav-btn !h-9 !w-9" data-slider-next="project-hero-slider" aria-label="<?php echo esc_attr( rezume_t( 'اسلاید بعدی', 'Next slide' ) ); ?>">
											<?php rezume_icon( $is_rtl ? 'chevron-left' : 'chevron-right', 'h-4 w-4' ); ?>
										</button>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<div class="rezume-device-stage">
							<div id="rezume-device-frame" class="rezume-device-frame rezume-device-frame--desktop">
								<!-- Desktop Slider View -->
								<div id="rezume-desktop-preview" class="project-hero-shell flex flex-col gap-3">
									<div id="project-hero-slider" class="rezume-slider" data-rezume-slider>
										<div class="project-hero-wrap border border-white/12 bg-black/40">
											<div class="rezume-slider-viewport h-full">
												<div class="rezume-slider-track !gap-0 !p-0 h-full" data-slider-track tabindex="0">
													<?php
													$slider_img_index = 0;
													foreach ( $slides as $slide ) :
														?>
														<div class="rezume-slider-slide h-full">
															<?php if ( 'image' === $slide['type'] && ! empty( $slide['url'] ) ) : ?>
																<?php
																$full_url = ! empty( $slide['id'] )
																	? ( wp_get_attachment_image_url( (int) $slide['id'], 'full' ) ?: $slide['url'] )
																	: $slide['url'];
																?>
																<button
																	type="button"
																	class="lightbox-trigger group relative block h-full w-full cursor-zoom-in border-0 bg-transparent p-0"
																	data-lightbox-group="slider"
																	data-lightbox-index="<?php echo esc_attr( (string) $slider_img_index ); ?>"
																	data-lightbox-src="<?php echo esc_url( $full_url ); ?>"
																	aria-label="<?php echo esc_attr( rezume_t( 'بزرگ‌نمایی تصویر پروژه', 'Zoom project image' ) ); ?>"
																>
																	<img
																		src="<?php echo esc_url( $slide['url'] ); ?>"
																		alt="<?php echo esc_attr( $title ); ?>"
																		class="block h-full w-full object-cover"
																		loading="<?php echo 0 === $slider_img_index ? 'eager' : 'lazy'; ?>"
																		decoding="async"
																	>
																	<span class="pointer-events-none absolute bottom-3 end-3 flex h-9 w-9 items-center justify-center rounded-full border border-white/20 bg-myblack/65 text-white opacity-80 backdrop-blur-md transition-opacity group-hover:opacity-100">
																		<?php rezume_icon( 'maximize', 'h-4 w-4' ); ?>
																	</span>
																</button>
																<?php ++$slider_img_index; ?>
															<?php elseif ( 'video' === $slide['type'] ) : ?>
																<div class="relative h-full w-full overflow-hidden bg-black">
																	<?php if ( ! empty( $slide['embed'] ) && rezume_is_trusted_video_embed_url( $slide['embed'] ) ) : ?>
																		<iframe
																			src="<?php echo esc_url( $slide['embed'] ); ?>"
																			title="<?php echo esc_attr( $title ); ?>"
																			class="absolute inset-0 h-full w-full border-0"
																			sandbox="allow-scripts allow-same-origin allow-presentation allow-popups"
																			allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
																			allowfullscreen
																			loading="lazy"
																			referrerpolicy="strict-origin-when-cross-origin"
																		></iframe>
																	<?php elseif ( ! empty( $slide['url'] ) && ! empty( $slide['id'] ) ) : ?>
																		<video class="absolute inset-0 h-full w-full object-cover" controls playsinline preload="metadata">
																			<source src="<?php echo esc_url( $slide['url'] ); ?>" type="<?php echo esc_attr( ! empty( $slide['mime'] ) ? $slide['mime'] : 'video/mp4' ); ?>">
																		</video>
																	<?php endif; ?>
																</div>
															<?php endif; ?>
														</div>
													<?php endforeach; ?>
												</div>
											</div>
										</div>
										<?php if ( $slide_count > 1 ) : ?>
											<div class="mt-3 flex items-center justify-center gap-2" data-slider-dots></div>
										<?php endif; ?>
									</div>
								</div>

								<!-- Real Mobile Mockup View (Only rendered when a dedicated mobile screenshot exists) -->
								<?php if ( $mobile_image ) : ?>
									<div id="rezume-mobile-preview" class="hidden">
										<div class="project-hero-wrap border border-white/15 bg-black">
											<button
												type="button"
												class="lightbox-trigger group relative block h-full w-full cursor-zoom-in border-0 bg-transparent p-0"
												data-lightbox-group="mobile"
												data-lightbox-index="0"
												data-lightbox-src="<?php echo esc_url( $mobile_image['full'] ); ?>"
												aria-label="<?php echo esc_attr( rezume_t( 'بزرگ‌نمایی نمای موبایل', 'Zoom mobile preview' ) ); ?>"
											>
												<img
													src="<?php echo esc_url( $mobile_image['url'] ); ?>"
													alt="<?php echo esc_attr( sprintf( rezume_t( 'نمای موبایل %s', 'Mobile preview of %s' ), $title ) ); ?>"
													class="h-full w-full object-cover object-top"
													loading="lazy"
													decoding="async"
												>
												<span class="pointer-events-none absolute bottom-3 end-3 flex h-9 w-9 items-center justify-center rounded-full border border-white/20 bg-myblack/65 text-white opacity-80 backdrop-blur-md transition-opacity group-hover:opacity-100">
													<?php rezume_icon( 'maximize', 'h-4 w-4' ); ?>
												</span>
											</button>
										</div>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php else : ?>
						<div class="flex min-h-[240px] items-center justify-center rounded-2xl border border-white/10 bg-white/[0.02] sm:min-h-[320px]">
							<span class="text-sm text-mygray"><?php echo esc_html( rezume_t( 'تصویری برای این پروژه ثبت نشده است.', 'No media added for this project.' ) ); ?></span>
						</div>
					<?php endif; ?>
				</div>

				<!-- Project Info & Primary Actions -->
				<div class="order-2 flex flex-col gap-5 text-start lg:order-1 lg:col-span-6 lg:gap-6">
					<div class="flex flex-wrap items-center gap-2">
						<?php foreach ( $categories as $cat_term ) : ?>
							<?php $cat_label = rezume_get_localized_term_name( $cat_term ); ?>
							<?php if ( '' !== $cat_label ) : ?>
								<span class="inline-flex items-center gap-1.5 rounded-full border border-bn/35 bg-bn/15 px-3.5 py-1.5 text-xs font-semibold text-bn-soft">
									<?php rezume_icon( 'layers', 'h-3.5 w-3.5' ); ?>
									<span><?php echo esc_html( $cat_label ); ?></span>
								</span>
							<?php endif; ?>
						<?php endforeach; ?>

						<?php if ( ! empty( $case_study['metric'] ) ) : ?>
							<span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/35 bg-emerald-400/10 px-3.5 py-1.5 text-xs font-semibold text-emerald-300">
								<?php rezume_icon( 'trending-up', 'h-3.5 w-3.5' ); ?>
								<span><?php echo esc_html( $case_study['metric'] ); ?></span>
							</span>
						<?php endif; ?>
					</div>

					<h1 class="text-3xl font-extrabold leading-tight text-white sm:text-4xl lg:text-[2.65rem]">
						<?php echo esc_html( $title ); ?>
					</h1>

					<?php if ( $year || $duration || $role ) : ?>
						<div class="flex flex-wrap items-center gap-x-6 gap-y-3 border-y border-white/10 py-4">
							<?php if ( $year ) : ?>
								<div class="flex items-center gap-2 text-sm">
									<?php rezume_icon( 'calendar', 'h-4 w-4 text-bn-bright' ); ?>
									<span class="text-mygray"><?php echo esc_html( rezume_t( 'تاریخ:', 'Date:' ) ); ?></span>
									<span class="font-semibold text-white"><?php echo esc_html( $year ); ?></span>
								</div>
							<?php endif; ?>
							<?php if ( $duration ) : ?>
								<div class="flex items-center gap-2 text-sm">
									<?php rezume_icon( 'clock', 'h-4 w-4 text-bn-bright' ); ?>
									<span class="text-mygray"><?php echo esc_html( rezume_t( 'مدت:', 'Duration:' ) ); ?></span>
									<span class="font-semibold text-white"><?php echo esc_html( $duration ); ?></span>
								</div>
							<?php endif; ?>
							<?php if ( $role ) : ?>
								<div class="flex items-center gap-2 text-sm">
									<?php rezume_icon( 'user', 'h-4 w-4 text-bn-bright' ); ?>
									<span class="text-mygray"><?php echo esc_html( rezume_t( 'نقش:', 'Role:' ) ); ?></span>
									<span class="font-semibold text-white"><?php echo esc_html( $role ); ?></span>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( $short_desc ) : ?>
						<p class="text-sm leading-8 text-white/75 sm:text-base sm:leading-8">
							<?php echo esc_html( $short_desc ); ?>
						</p>
					<?php endif; ?>

					<?php if ( $external_link || $source_url ) : ?>
						<div class="flex flex-wrap gap-3 pt-1">
							<?php if ( $external_link ) : ?>
								<a href="<?php echo esc_url( $external_link['url'] ); ?>" target="_blank" rel="noopener noreferrer" class="rezume-btn-primary" data-magnetic>
									<span><?php echo esc_html( $external_link['label'] ); ?></span>
									<?php rezume_icon( 'external-link', 'h-4 w-4' ); ?>
								</a>
							<?php endif; ?>
							<?php if ( $source_url ) : ?>
								<a href="<?php echo esc_url( $source_url ); ?>" target="_blank" rel="noopener noreferrer" class="rezume-btn-glass" data-magnetic>
									<span><?php echo esc_html( rezume_t( 'مشاهده کد در گیت‌هاب', 'View on GitHub' ) ); ?></span>
									<?php rezume_icon( 'github', 'h-4 w-4' ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<!-- Structured Case Study Section (Challenge / Solution / Result) -->
		<?php if ( $case_study['has_any'] ) : ?>
			<section class="grid grid-cols-1 gap-5 md:grid-cols-3" data-gsap-batch-grid aria-label="<?php echo esc_attr( rezume_t( 'مطالعه موردی پروژه', 'Project case study' ) ); ?>">
				<?php if ( '' !== $case_study['challenge'] ) : ?>
					<article class="glass-card p-6 text-start" data-gsap-batch-item>
						<div class="relative z-[1] mb-4 flex items-center gap-3">
							<span class="flex h-10 w-10 items-center justify-center rounded-xl border border-amber-400/30 bg-amber-400/10 text-amber-300">
								<?php rezume_icon( 'target', 'h-5 w-5' ); ?>
							</span>
							<h2 class="text-lg font-bold text-white"><?php echo esc_html( rezume_t( 'چالش پروژه', 'The Challenge' ) ); ?></h2>
						</div>
						<p class="relative z-[1] text-sm leading-8 text-mygray"><?php echo esc_html( $case_study['challenge'] ); ?></p>
					</article>
				<?php endif; ?>

				<?php if ( '' !== $case_study['solution'] ) : ?>
					<article class="glass-card p-6 text-start" data-gsap-batch-item>
						<div class="relative z-[1] mb-4 flex items-center gap-3">
							<span class="flex h-10 w-10 items-center justify-center rounded-xl border border-bn/35 bg-bn/15 text-bn-soft">
								<?php rezume_icon( 'wrench', 'h-5 w-5' ); ?>
							</span>
							<h2 class="text-lg font-bold text-white"><?php echo esc_html( rezume_t( 'راه‌حل فنی و طراحی', 'The Solution' ) ); ?></h2>
						</div>
						<p class="relative z-[1] text-sm leading-8 text-mygray"><?php echo esc_html( $case_study['solution'] ); ?></p>
					</article>
				<?php endif; ?>

				<?php if ( '' !== $case_study['result'] ) : ?>
					<article class="glass-card p-6 text-start" data-gsap-batch-item>
						<div class="relative z-[1] mb-4 flex items-center gap-3">
							<span class="flex h-10 w-10 items-center justify-center rounded-xl border border-emerald-400/35 bg-emerald-400/10 text-emerald-300">
								<?php rezume_icon( 'trending-up', 'h-5 w-5' ); ?>
							</span>
							<h2 class="text-lg font-bold text-white"><?php echo esc_html( rezume_t( 'نتیجه و دستاورد', 'The Outcome' ) ); ?></h2>
						</div>
						<p class="relative z-[1] text-sm leading-8 text-mygray"><?php echo esc_html( $case_study['result'] ); ?></p>
					</article>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<!-- About & Key Features -->
		<?php
		$has_about_content = is_string( $full_desc ) && '' !== trim( $full_desc );
		if ( $has_about_content || ! empty( $features ) ) :
			?>
			<section class="glass-surface p-5 sm:p-7 lg:p-8" data-gsap-reveal>
				<div class="relative z-[1] flex w-full flex-col gap-8 lg:flex-row lg:items-stretch lg:gap-0">
					<?php if ( $has_about_content ) : ?>
						<div class="flex w-full flex-col gap-4 text-start lg:flex-[7] lg:pe-10">
							<h2 class="flex items-center gap-3 text-xl font-bold text-white sm:text-2xl">
								<span class="h-2.5 w-2.5 shrink-0 rounded-full bg-bn shadow-[0_0_10px_#7456FF]" aria-hidden="true"></span>
								<span><?php echo esc_html( rezume_t( 'درباره پروژه', 'About the Project' ) ); ?></span>
							</h2>
							<div class="project-full-desc text-sm leading-8 text-white/75 sm:text-base sm:leading-9">
								<?php echo wp_kses_post( wpautop( esc_html( trim( $full_desc ) ) ) ); ?>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $features ) && $has_about_content ) : ?>
						<div class="h-px w-full shrink-0 bg-white/10 lg:hidden" aria-hidden="true"></div>
						<div class="hidden w-px shrink-0 self-stretch bg-white/10 lg:block" aria-hidden="true"></div>
					<?php endif; ?>

					<?php if ( ! empty( $features ) ) : ?>
						<div class="flex w-full flex-col justify-center gap-4 text-start lg:flex-[3] lg:ps-10">
							<h2 class="flex items-center gap-2.5 text-lg font-bold text-white sm:text-xl">
								<?php rezume_icon( 'sparkles', 'h-4 w-4 text-bn-soft' ); ?>
								<span><?php echo esc_html( $features_title ); ?></span>
							</h2>
							<ul class="flex flex-col gap-3.5">
								<?php foreach ( $features as $feature ) : ?>
									<li class="flex items-start gap-3 text-sm leading-7 text-white/85">
										<span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-bn/25 text-bn-soft">
											<?php rezume_icon( 'check', 'h-3.5 w-3.5' ); ?>
										</span>
										<span><?php echo esc_html( $feature ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<!-- Technologies Used -->
		<?php if ( ! empty( $skills ) ) : ?>
			<section class="glass-surface flex flex-col gap-6 p-5 sm:p-7 lg:p-8" data-gsap-reveal>
				<h2 class="relative z-[1] flex items-center gap-3 text-start text-xl font-bold text-white sm:text-2xl">
					<?php rezume_icon( 'cube', 'h-5 w-5 text-bn-bright' ); ?>
					<span><?php echo esc_html( rezume_t( 'فناوری‌ها و ابزارهای استفاده‌شده', 'Technologies Used' ) ); ?></span>
				</h2>
				<div class="relative z-[1] grid grid-cols-2 gap-3.5 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6" data-gsap-batch-grid>
					<?php foreach ( $skills as $skill ) : ?>
						<article class="glass-card flex flex-col items-center justify-center gap-3 p-4 text-center" data-gsap-batch-item>
							<?php if ( ! empty( $skill['icon'] ) ) : ?>
								<img src="<?php echo esc_url( $skill['icon'] ); ?>" alt="<?php echo esc_attr( $skill['name'] ); ?>" class="h-10 w-10 object-contain" width="40" height="40" loading="lazy" decoding="async">
							<?php else : ?>
								<div class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/[0.05] text-sm font-bold text-bn-soft">
									<?php echo esc_html( mb_substr( $skill['name'], 0, 2 ) ); ?>
								</div>
							<?php endif; ?>
							<span class="text-xs font-semibold text-white/90 sm:text-sm"><?php echo esc_html( $skill['name'] ); ?></span>
						</article>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<!-- Image Gallery -->
		<?php if ( ! empty( $gallery ) ) : ?>
			<section class="glass-surface p-5 sm:p-7 lg:p-8" data-gsap-reveal>
				<div class="relative z-[1] flex flex-col gap-6">
					<h2 class="flex items-center gap-3 text-start text-xl font-bold text-white sm:text-2xl">
						<?php rezume_icon( 'images', 'h-5 w-5 text-bn-bright' ); ?>
						<span><?php echo esc_html( rezume_t( 'گالری تصاویر پروژه', 'Image Gallery' ) ); ?></span>
					</h2>
					<div class="grid grid-cols-2 gap-3.5 md:grid-cols-4" data-gsap-batch-grid>
						<?php foreach ( $gallery as $index => $image ) : ?>
							<button
								type="button"
								class="lightbox-trigger group relative aspect-square w-full overflow-hidden rounded-2xl border border-white/12 bg-white/[0.02] transition-colors hover:border-bn/55"
								data-lightbox-group="gallery"
								data-lightbox-index="<?php echo esc_attr( (string) $index ); ?>"
								data-lightbox-src="<?php echo esc_url( $image['full'] ); ?>"
								data-gsap-batch-item
								aria-label="<?php echo esc_attr( sprintf( rezume_t( 'بزرگ‌نمایی تصویر %d', 'Zoom image %d' ), $index + 1 ) ); ?>"
							>
								<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" decoding="async">
								<div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-60 transition-opacity group-hover:opacity-90" aria-hidden="true"></div>
								<span class="absolute bottom-3 start-3 flex h-9 w-9 items-center justify-center rounded-full border border-white/20 bg-myblack/60 text-white backdrop-blur-sm">
									<?php rezume_icon( 'maximize', 'h-4 w-4' ); ?>
								</span>
							</button>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- Prev / Next Project Navigation -->
		<?php if ( $adjacent['prev'] || $adjacent['next'] ) : ?>
			<nav class="grid grid-cols-1 gap-4 sm:grid-cols-2" aria-label="<?php echo esc_attr( rezume_t( 'پروژه‌های قبلی و بعدی', 'Adjacent projects' ) ); ?>">
				<?php if ( $adjacent['prev'] ) : ?>
					<a href="<?php echo esc_url( $adjacent['prev']['url'] ); ?>" class="glass-card glass-card-hover flex items-center justify-between gap-4 p-5 text-start">
						<div class="relative z-[1] flex flex-col gap-1">
							<span class="text-xs text-mygray"><?php echo esc_html( rezume_t( 'پروژه قبلی', 'Previous Project' ) ); ?></span>
							<span class="text-base font-bold text-white"><?php echo esc_html( $adjacent['prev']['title'] ); ?></span>
						</div>
						<span class="relative z-[1] flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/12 bg-white/[0.05] text-bn-soft">
							<?php rezume_icon( $is_rtl ? 'arrow-right' : 'arrow-left', 'h-4 w-4' ); ?>
						</span>
					</a>
				<?php else : ?>
					<div></div>
				<?php endif; ?>

				<?php if ( $adjacent['next'] ) : ?>
					<a href="<?php echo esc_url( $adjacent['next']['url'] ); ?>" class="glass-card glass-card-hover flex items-center justify-between gap-4 p-5 text-start">
						<div class="relative z-[1] flex flex-col gap-1">
							<span class="text-xs text-mygray"><?php echo esc_html( rezume_t( 'پروژه بعدی', 'Next Project' ) ); ?></span>
							<span class="text-base font-bold text-white"><?php echo esc_html( $adjacent['next']['title'] ); ?></span>
						</div>
						<span class="relative z-[1] flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/12 bg-white/[0.05] text-bn-soft">
							<?php rezume_icon( $is_rtl ? 'arrow-left' : 'arrow-right', 'h-4 w-4' ); ?>
						</span>
					</a>
				<?php endif; ?>
			</nav>
		<?php endif; ?>

		<!-- Bottom CTA Card -->
		<section class="glass-surface p-6 sm:p-8" data-gsap-reveal>
			<div class="relative z-[1] flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-center">
				<div class="flex flex-col gap-2 text-start">
					<h2 class="text-xl font-bold text-white sm:text-2xl"><?php echo esc_html( rezume_t( 'پروژه مشابهی در ذهن دارید؟', 'Have a similar project in mind?' ) ); ?></h2>
					<p class="text-sm text-mygray sm:text-base"><?php echo esc_html( rezume_t( 'برای مشاوره، برآورد زمان و شروع همکاری با من در تماس باشید.', 'Get in touch for consultation, timeline estimates, or collaboration.' ) ); ?></p>
				</div>
				<a href="<?php echo esc_url( rezume_home_anchor( 'contact' ) ); ?>" class="rezume-btn-primary shrink-0" data-magnetic>
					<span><?php echo esc_html( rezume_t( 'شروع گفتگو', 'Let’s Talk' ) ); ?></span>
					<?php rezume_icon( 'paper-plane', 'h-4 w-4' ); ?>
				</a>
			</div>
		</section>
	</div>
</main>

<!-- Accessible Lightbox Modal -->
<div
	id="project-lightbox"
	class="fixed inset-0 z-[999] hidden"
	role="dialog"
	aria-modal="true"
	aria-hidden="true"
	aria-label="<?php echo esc_attr( rezume_t( 'نمایش بزرگ تصویر', 'Image viewer' ) ); ?>"
	data-lightbox-images="<?php echo esc_attr( wp_json_encode( $lightbox_payload ) ); ?>"
	data-is-rtl="<?php echo esc_attr( $is_rtl ? '1' : '0' ); ?>"
>
	<div class="absolute inset-0 bg-black/90 backdrop-blur-md" data-lightbox-close></div>

	<button type="button" class="absolute end-4 top-4 z-20 flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-myblack/70 text-white transition-colors hover:border-bn/60 hover:bg-bn/30" data-lightbox-close aria-label="<?php echo esc_attr( rezume_t( 'بستن', 'Close' ) ); ?>">
		<?php rezume_icon( 'x', 'h-5 w-5' ); ?>
	</button>

	<button type="button" class="absolute start-3 top-1/2 z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-myblack/70 text-white transition-colors hover:border-bn/60 hover:bg-bn/30" data-lightbox-prev aria-label="<?php echo esc_attr( rezume_t( 'تصویر قبلی', 'Previous image' ) ); ?>">
		<?php rezume_icon( $is_rtl ? 'chevron-right' : 'chevron-left', 'h-5 w-5' ); ?>
	</button>

	<button type="button" class="absolute end-3 top-1/2 z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-myblack/70 text-white transition-colors hover:border-bn/60 hover:bg-bn/30" data-lightbox-next aria-label="<?php echo esc_attr( rezume_t( 'تصویر بعدی', 'Next image' ) ); ?>">
		<?php rezume_icon( $is_rtl ? 'chevron-left' : 'chevron-right', 'h-5 w-5' ); ?>
	</button>

	<div id="lightbox-stage" class="absolute inset-0 z-10 flex items-center justify-center overflow-hidden p-4 pb-20 pt-16 sm:p-12">
		<img id="lightbox-image" class="max-h-[85vh] max-w-[92vw] select-none object-contain will-change-transform" draggable="false" alt="">
	</div>

	<div class="absolute bottom-5 start-1/2 z-20 flex -translate-x-1/2 items-center gap-2 rounded-full border border-white/15 bg-myblack/80 px-3 py-2 backdrop-blur-sm">
		<button type="button" class="flex h-8 w-8 items-center justify-center rounded-full text-white transition-colors hover:bg-bn/30" data-lightbox-zoom-out aria-label="<?php echo esc_attr( rezume_t( 'کوچک‌تر', 'Zoom out' ) ); ?>">
			<?php rezume_icon( 'minus', 'h-4 w-4' ); ?>
		</button>
		<button type="button" class="flex h-8 w-8 items-center justify-center rounded-full text-white transition-colors hover:bg-bn/30" data-lightbox-reset aria-label="<?php echo esc_attr( rezume_t( 'بازنشانی زوم', 'Reset zoom' ) ); ?>">
			<?php rezume_icon( 'minimize', 'h-4 w-4' ); ?>
		</button>
		<button type="button" class="flex h-8 w-8 items-center justify-center rounded-full text-white transition-colors hover:bg-bn/30" data-lightbox-zoom-in aria-label="<?php echo esc_attr( rezume_t( 'بزرگ‌تر', 'Zoom in' ) ); ?>">
			<?php rezume_icon( 'plus', 'h-4 w-4' ); ?>
		</button>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
	<?php
endwhile;
