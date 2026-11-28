<?php
/**
 * "Why Work With Me?" value propositions section.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$whyme_defaults = array(
	array(
		'title'          => 'کمال‌گرا و جزئی‌نگر',
		'title_en'       => 'Detail-Oriented Perfectionist',
		'description'    => 'هیچ بخشی از پروژه برام بی‌اهمیت نیست. حتی کوچک‌ترین جزئیات هم باید درست، تمیز و دقیق باشن.',
		'description_en' => 'No part of a project is unimportant to me. Even the smallest details must be clean and precise.',
		'image'          => get_template_directory_uri() . '/src/photos/why4.svg',
	),
	array(
		'title'          => 'روحیه تیمی و هم‌راستا با اهداف',
		'title_en'       => 'Team Player Aligned with Goals',
		'description'    => 'باور دارم بهترین نتایج از همکاری شفاف شکل می‌گیرن؛ همیشه در کنار تیم برای رسیدن به هدف پروژه هستم.',
		'description_en' => 'I believe the best results come from transparent collaboration toward shared business goals.',
		'image'          => get_template_directory_uri() . '/src/photos/why3.svg',
	),
	array(
		'title'          => 'ارتباط‌گرا و شفاف',
		'title_en'       => 'Clear Communicator',
		'description'    => 'درک دقیق نیاز کارفرما و انتقال شفاف پیشرفت پروژه در هر مرحله، چه به زبان ساده و چه فنی.',
		'description_en' => 'Clear communication of ideas, progress, and technical trade-offs at every stage.',
		'image'          => get_template_directory_uri() . '/src/photos/why2.svg',
	),
	array(
		'title'          => 'پرتلاش و به‌روز',
		'title_en'       => 'Always Moving Forward',
		'description'    => 'تمرکز بر تکنولوژی‌های مدرن، سرعت بالا، امنیت و استانداردهایی که سایت شما را یک سر و گردن بالاتر نگه می‌دارد.',
		'description_en' => 'Focused on modern standards, speed, security, and craft that sets your product apart.',
		'image'          => get_template_directory_uri() . '/src/photos/why1.svg',
	),
);

$opts           = rezume_get_theme_options();
$whyme_title_fa = ! empty( trim( (string) ( $opts['whyme_title'] ?? '' ) ) ) ? (string) $opts['whyme_title'] : 'چرا همکاری با من؟';
$whyme_title_en = ! empty( trim( (string) ( $opts['whyme_title_en'] ?? '' ) ) ) ? (string) $opts['whyme_title_en'] : 'Why Work With Me?';
$whyme_title    = rezume_is_en() ? $whyme_title_en : $whyme_title_fa;
$whyme_items    = ! empty( $opts['whyme_items'] ) && is_array( $opts['whyme_items'] ) ? $opts['whyme_items'] : $whyme_defaults;
$whyme_cols     = rezume_get_grid_cols(
	'whyme',
	array(
		'mobile'  => 1,
		'laptop'  => 2,
		'desktop' => 4,
	)
);
?>
<section id="whyme" class="relative isolate px-4 py-12 sm:px-6 md:px-10 md:py-16">
	<div class="mx-auto flex w-full max-w-6xl flex-col gap-8">
		<div class="flex flex-col gap-2 text-start">
			<span class="text-xs font-semibold tracking-wider text-bn-soft uppercase">
				<?php echo esc_html( rezume_t( 'ارزش پیشنهادی', 'Why Choose Me' ) ); ?>
			</span>
			<h2 class="text-2xl font-bold text-white sm:text-3xl lg:text-4xl">
				<?php echo esc_html( $whyme_title ); ?>
			</h2>
		</div>

		<div <?php rezume_print_grid_attrs( $whyme_cols['mobile'], $whyme_cols['laptop'], $whyme_cols['desktop'] ); ?> data-gsap-batch-grid>
			<?php foreach ( $whyme_items as $index => $item ) : ?>
				<?php
				$fallback = $whyme_defaults[ $index % count( $whyme_defaults ) ];

				$title = ! empty( $item['title'] ) ? (string) $item['title'] : $fallback['title'];
				if ( rezume_is_en() ) {
					$title = ! empty( $item['title_en'] ) ? (string) $item['title_en'] : ( ! empty( $fallback['title_en'] ) ? $fallback['title_en'] : $title );
				}

				$description = ! empty( $item['description'] ) ? (string) $item['description'] : $fallback['description'];
				if ( rezume_is_en() ) {
					$description = ! empty( $item['description_en'] ) ? (string) $item['description_en'] : ( ! empty( $fallback['description_en'] ) ? $fallback['description_en'] : $description );
				}

				$image = rezume_get_media_url( $item['image'] ?? '' );
				if ( ! $image ) {
					$image = $fallback['image'];
				}
				?>
				<article class="glass-card glass-card-hover flex flex-col items-start gap-4 p-6 text-start" data-gsap-batch-item>
					<div class="relative z-[1] flex h-14 w-14 items-center justify-center rounded-2xl border border-bn/25 bg-bn/10 p-2.5">
						<img
							src="<?php echo esc_url( $image ); ?>"
							alt=""
							aria-hidden="true"
							class="h-full w-full object-contain"
							width="40"
							height="40"
							loading="lazy"
							decoding="async"
						>
					</div>
					<h3 class="relative z-[1] text-base font-bold text-white sm:text-lg"><?php echo esc_html( $title ); ?></h3>
					<p class="relative z-[1] text-sm leading-7 text-mygray"><?php echo esc_html( $description ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
