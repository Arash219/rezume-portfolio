<?php
/**
 * Client Testimonials section — Lightweight Vanilla JS RTL Slider (zero jQuery / Owl Carousel).
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_rtl = ! rezume_is_en();
$args   = array(
	'post_type'      => 'comment',
	'post_status'    => 'publish',
	'posts_per_page' => 12,
	'no_found_rows'  => true,
);

$the_query = new WP_Query( $args );
?>
<section id="testimonials" class="relative isolate px-4 py-12 sm:px-6 md:px-10 md:py-16" data-gsap-reveal>
	<div class="mx-auto flex w-full max-w-6xl flex-col gap-8">
		<div class="flex flex-wrap items-end justify-between gap-4">
			<div class="flex flex-col gap-2 text-start">
				<span class="text-xs font-semibold tracking-wider text-bn-soft uppercase">
					<?php echo esc_html( rezume_t( 'اعتماد کارفرمایان', 'Client Feedback' ) ); ?>
				</span>
				<h2 class="text-2xl font-bold text-white sm:text-3xl lg:text-4xl">
					<?php echo esc_html( rezume_t( 'نظرات مشتریان', 'Client Testimonials' ) ); ?>
				</h2>
			</div>

			<?php if ( $the_query->post_count > 1 ) : ?>
				<div class="flex items-center gap-2">
					<button
						type="button"
						class="rezume-slider-nav-btn"
						data-slider-prev="testimonials-slider"
						aria-label="<?php echo esc_attr( rezume_t( 'نظر قبلی', 'Previous testimonial' ) ); ?>"
					>
						<?php rezume_icon( $is_rtl ? 'chevron-right' : 'chevron-left', 'h-5 w-5' ); ?>
					</button>
					<button
						type="button"
						class="rezume-slider-nav-btn"
						data-slider-next="testimonials-slider"
						aria-label="<?php echo esc_attr( rezume_t( 'نظر بعدی', 'Next testimonial' ) ); ?>"
					>
						<?php rezume_icon( $is_rtl ? 'chevron-left' : 'chevron-right', 'h-5 w-5' ); ?>
					</button>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $the_query->have_posts() ) : ?>
			<div
				id="testimonials-slider"
				class="rezume-slider rezume-slider--cards"
				data-rezume-slider
				role="region"
				aria-roledescription="carousel"
				aria-label="<?php echo esc_attr( rezume_t( 'اسلایدر نظرات مشتریان', 'Client testimonials slider' ) ); ?>"
			>
				<div class="rezume-slider-viewport">
					<div class="rezume-slider-track" data-slider-track tabindex="0">
						<?php
						while ( $the_query->have_posts() ) :
							$the_query->the_post();
							$post_id      = get_the_ID();
							$avatar       = get_the_post_thumbnail_url( $post_id, 'comment-thumbnail' );
							$role         = rezume_get_localized_comment_role( $post_id );
							$client_name  = rezume_get_localized_title( $post_id );
							$full_content = rezume_get_localized_plain_content( $post_id );
							$excerpt      = wp_trim_words( $full_content, 30, '…' );
							$needs_expand = '' !== $full_content && $full_content !== $excerpt;
							?>
							<div class="rezume-slider-slide">
								<article class="glass-card glass-card-hover flex h-full flex-col justify-between gap-6 p-6 text-start">
									<div class="relative z-[1] flex flex-col gap-4">
										<span class="text-bn/60">
											<?php rezume_icon( 'quote', 'h-6 w-6' ); ?>
										</span>

										<?php if ( '' !== $full_content ) : ?>
											<div
												class="comment-desc-wrap"
												data-short="<?php echo esc_attr( $excerpt ); ?>"
												data-full="<?php echo esc_attr( $full_content ); ?>"
											>
												<p class="comment-desc text-sm leading-8 text-white/75">
													<span class="comment-desc-text"><?php echo esc_html( $excerpt ); ?></span>
													<?php if ( $needs_expand ) : ?>
														<button
															type="button"
															class="comment-desc-toggle ms-1 inline cursor-pointer border-0 bg-transparent p-0 text-xs font-semibold text-bn-soft hover:text-white"
															aria-expanded="false"
															aria-label="<?php echo esc_attr( sprintf( rezume_t( 'نمایش کامل نظر %s', 'Toggle full testimonial from %s' ), $client_name ) ); ?>"
															data-expand="<?php echo esc_attr( rezume_t( 'بیشتر', 'More' ) ); ?>"
															data-collapse="<?php echo esc_attr( rezume_t( 'کمتر', 'Less' ) ); ?>"
														>
															<?php echo esc_html( rezume_t( 'بیشتر', 'More' ) ); ?>
														</button>
													<?php endif; ?>
												</p>
											</div>
										<?php endif; ?>
									</div>

									<div class="relative z-[1] flex items-center gap-3.5 border-t border-white/10 pt-4">
										<div class="h-12 w-12 shrink-0 overflow-hidden rounded-full border border-bn/50 bg-bgblack p-0.5">
											<?php if ( $avatar ) : ?>
												<img
													src="<?php echo esc_url( $avatar ); ?>"
													alt="<?php echo esc_attr( $client_name ); ?>"
													class="h-full w-full rounded-full object-cover"
													width="48"
													height="48"
													loading="lazy"
													decoding="async"
												>
											<?php else : ?>
												<div class="flex h-full w-full items-center justify-center rounded-full bg-bn/15 text-base font-bold text-bn-soft">
													<?php echo esc_html( mb_substr( $client_name, 0, 1 ) ); ?>
												</div>
											<?php endif; ?>
										</div>
										<div class="flex flex-col">
											<h3 class="text-sm font-bold text-white sm:text-base"><?php echo esc_html( $client_name ); ?></h3>
											<?php if ( $role ) : ?>
												<p class="text-xs text-mygray"><?php echo esc_html( $role ); ?></p>
											<?php endif; ?>
										</div>
									</div>
								</article>
							</div>
							<?php
						endwhile;
						?>
					</div>
				</div>
				<div class="mt-6 flex items-center justify-center gap-2" data-slider-dots></div>
			</div>
		<?php else : ?>
			<div class="glass-surface py-10 text-center">
				<p class="text-sm text-mygray"><?php echo esc_html( rezume_t( 'هنوز نظری ثبت نشده است. اولین نظرات مشتریان را از بخش «نظرات مشتریان» در پیشخوان اضافه کنید.', 'No testimonials yet.' ) ); ?></p>
			</div>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>
