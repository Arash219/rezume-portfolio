<?php
/**
 * Hero section — Refined Deep Glass 2.0 (Option C).
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_opts            = rezume_get_theme_options();
$hero_subtitle_fa     = ! empty( trim( (string) ( $hero_opts['hero_subtitle'] ?? '' ) ) ) ? (string) $hero_opts['hero_subtitle'] : 'طراح رابط کاربری (UI/UX) و توسعه‌دهنده وب';
$hero_subtitle_en     = ! empty( trim( (string) ( $hero_opts['hero_subtitle_en'] ?? '' ) ) ) ? (string) $hero_opts['hero_subtitle_en'] : 'Senior UI/UX & Web Developer';
$hero_subtitle        = rezume_is_en() ? $hero_subtitle_en : $hero_subtitle_fa;
$hero_bio             = trim( (string) rezume_opt( 'my-bio', '' ) );
$resume_url           = rezume_get_media_url( $hero_opts['my_file_upload'] ?? '' );
$profile_pic          = rezume_get_media_url( $hero_opts['my_pic_upload'] ?? '' );
$profile_pic_position = ! empty( $hero_opts['profile_pic_position'] ) ? (string) $hero_opts['profile_pic_position'] : 'side';
$availability         = rezume_get_availability_status();
$hero_badges          = rezume_get_hero_badges();

$tone_classes = array(
	'emerald' => 'bg-emerald-400',
	'amber'   => 'bg-amber-400',
	'rose'    => 'bg-rose-400',
);
$dot_class = $tone_classes[ $availability['tone'] ] ?? 'bg-emerald-400';

$socials = array(
	array(
		'url'   => rezume_normalize_external_url( $hero_opts['social_linkedin'] ?? '' ),
		'icon'  => 'linkedin',
		'label' => rezume_t( 'لینکدین', 'LinkedIn' ),
		'ext'   => true,
	),
	array(
		'url'   => rezume_normalize_external_url( $hero_opts['social_github'] ?? '' ),
		'icon'  => 'github',
		'label' => 'GitHub',
		'ext'   => true,
	),
	array(
		'url'   => rezume_normalize_external_url( $hero_opts['social_telegram'] ?? '' ),
		'icon'  => 'telegram',
		'label' => rezume_t( 'تلگرام', 'Telegram' ),
		'ext'   => true,
	),
	array(
		'url'   => rezume_normalize_external_url( $hero_opts['social_whatsapp'] ?? '' ),
		'icon'  => 'whatsapp',
		'label' => rezume_t( 'واتساپ', 'WhatsApp' ),
		'ext'   => true,
	),
	array(
		'url'   => ! empty( trim( (string) ( $hero_opts['social_email'] ?? '' ) ) )
			? ( 0 === stripos( trim( (string) $hero_opts['social_email'] ), 'mailto:' ) ? trim( (string) $hero_opts['social_email'] ) : 'mailto:' . sanitize_email( (string) $hero_opts['social_email'] ) )
			: '',
		'icon'  => 'mail',
		'label' => rezume_t( 'ایمیل', 'Email' ),
		'ext'   => false,
	),
	array(
		'url'   => ! empty( trim( (string) ( $hero_opts['social_call'] ?? '' ) ) ) ? 'tel:' . preg_replace( '/[^0-9+]/', '', rezume_to_ascii_digits( (string) $hero_opts['social_call'] ) ) : '',
		'icon'  => 'phone',
		'label' => rezume_t( 'تماس تلفنی', 'Call phone' ),
		'ext'   => false,
	),
);
$socials = array_values(
	array_filter(
		$socials,
		static function ( $item ) {
			return ! empty( $item['url'] ) && 'tel:' !== $item['url'] && 'mailto:' !== $item['url'];
		}
	)
);
?>
<section id="hero" class="relative isolate px-4 pb-12 pt-10 sm:px-6 md:px-10 md:pb-16 md:pt-14" data-gsap-hero>
	<div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-10">

		<!-- Text & CTA Column -->
		<div class="custom-btn-of flex flex-col items-center text-center lg:col-span-7 lg:items-start lg:text-start">
			<?php if ( 'hidden' !== $availability['status'] && '' !== $availability['label'] ) : ?>
				<div class="glass-pill mb-6 inline-flex items-center gap-2.5 rounded-full px-4 py-1.5 text-xs font-medium text-white/90 sm:text-sm" data-hero-item>
					<span class="rezume-status-dot <?php echo esc_attr( $dot_class ); ?>" aria-hidden="true"></span>
					<span><?php echo esc_html( $availability['label'] ); ?></span>
				</div>
			<?php endif; ?>

			<h1 class="text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-[3.35rem]">
				<span class="rezume-line-mask">
					<span class="rezume-line-inner" data-hero-line>
						<?php if ( rezume_is_en() ) : ?>
							I'm <span class="bg-gradient-to-l from-bn-soft via-bn-bright to-bn bg-clip-text text-transparent">Arash Helaleh</span>
						<?php else : ?>
							من <span class="bg-gradient-to-l from-bn-soft via-bn-bright to-bn bg-clip-text text-transparent">آرش هلاله</span> هستم
						<?php endif; ?>
					</span>
				</span>
			</h1>

			<p class="mt-4 text-lg font-medium text-white/80 sm:text-xl" data-hero-item>
				<?php echo esc_html( $hero_subtitle ); ?>
			</p>

			<span class="mt-5 block h-0.5 w-16 rounded-full bg-gradient-to-l from-bn to-bn-soft/40" aria-hidden="true" data-hero-item></span>

			<?php if ( $hero_bio ) : ?>
				<div class="mt-5 max-w-xl" data-hero-item>
					<p class="mytextINproject line-clamp-3 text-sm leading-8 text-mygray sm:text-base sm:leading-8">
						<?php echo esc_html( $hero_bio ); ?>
					</p>
					<?php if ( mb_strlen( $hero_bio ) > 180 ) : ?>
						<button
							type="button"
							class="more mt-2 inline-flex items-center gap-1 text-xs font-semibold text-bn-soft transition-colors hover:text-white sm:text-sm"
							aria-expanded="false"
							data-more="<?php echo esc_attr( rezume_t( 'نمایش بیشتر', 'Show more' ) ); ?>"
							data-less="<?php echo esc_attr( rezume_t( 'نمایش کمتر', 'Show less' ) ); ?>"
						>
							<?php echo esc_html( rezume_t( 'نمایش بیشتر', 'Show more' ) ); ?>
						</button>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<p class="mt-5 max-w-xl text-sm leading-8 text-mygray sm:text-base sm:leading-8" data-hero-item>
					<?php echo esc_html( rezume_t( 'طراحی و توسعه وب‌سایت‌های مدرن، سریع و اختصاصی با تمرکز بر تجربه کاربری، امنیت، جزئیات بصری و انیمیشن‌های روان.', 'Designing and building fast, modern, high-craft websites focused on UX, security, visual precision, and fluid motion.' ) ); ?>
				</p>
			<?php endif; ?>

			<div class="mt-8 flex flex-wrap items-center justify-center gap-3.5 lg:justify-start" data-hero-item>
				<?php if ( $resume_url ) : ?>
					<a href="<?php echo esc_url( $resume_url ); ?>" target="_blank" rel="noopener noreferrer" class="rezume-btn-primary" data-magnetic>
						<?php echo esc_html( rezume_t( 'دانلود رزومه', 'Download Resume' ) ); ?>
						<?php rezume_icon( 'download', 'h-4 w-4' ); ?>
					</a>
				<?php else : ?>
					<a href="<?php echo esc_url( rezume_home_anchor( 'contact' ) ); ?>" class="rezume-btn-primary" data-magnetic>
						<?php echo esc_html( rezume_t( 'شروع همکاری', 'Start a Project' ) ); ?>
						<?php rezume_icon( 'paper-plane', 'h-4 w-4' ); ?>
					</a>
				<?php endif; ?>

				<a href="<?php echo esc_url( rezume_home_anchor( 'projects' ) ); ?>" class="rezume-btn-glass" data-magnetic>
					<?php echo esc_html( rezume_t( 'مشاهده پروژه‌ها', 'View Projects' ) ); ?>
					<?php rezume_icon( rezume_is_en() ? 'arrow-right' : 'arrow-left', 'h-4 w-4' ); ?>
				</a>
			</div>

			<?php if ( ! empty( $socials ) ) : ?>
				<div class="mt-8 flex flex-wrap items-center justify-center gap-3 lg:justify-start" data-hero-item>
					<span class="me-1 text-xs font-medium text-white/50">
						<?php echo esc_html( rezume_t( 'ارتباط سریع:', 'Connect:' ) ); ?>
					</span>
					<?php foreach ( $socials as $social ) : ?>
						<a
							href="<?php echo esc_url( $social['url'] ); ?>"
							<?php echo $social['ext'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
							aria-label="<?php echo esc_attr( $social['label'] ); ?>"
							class="glass-pill flex h-10 w-10 items-center justify-center rounded-full text-bn-soft transition-colors hover:border-bn/60 hover:bg-hoverbgbn hover:text-white"
						>
							<?php rezume_icon( $social['icon'], 'h-4 w-4' ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<!-- Sculptural VisionOS Glass Portrait Column (Option C Signature) -->
		<div class="flex flex-col items-center justify-center lg:col-span-5 <?php echo 'below_title' === $profile_pic_position ? 'order-first lg:order-none' : ''; ?>">
			<div class="rezume-portrait-shell px-4 sm:px-8" data-hero-portrait>
				<div class="rezume-portrait-glow" aria-hidden="true"></div>

				<div class="rezume-portrait-frame">
					<div class="relative h-full w-full overflow-hidden rounded-[1.5rem] bg-bgblack">
						<?php if ( $profile_pic ) : ?>
							<img
								src="<?php echo esc_url( $profile_pic ); ?>"
								alt="<?php echo esc_attr( rezume_t( 'آرش هلاله — عکس پروفایل', 'Arash Helaleh — Profile portrait' ) ); ?>"
								class="h-full w-full object-cover"
								width="400"
								height="500"
								fetchpriority="high"
								decoding="async"
							>
						<?php else : ?>
							<div class="flex h-full w-full flex-col items-center justify-center gap-4 bg-[radial-gradient(circle_at_50%_30%,rgba(116,86,255,0.28),rgba(11,11,16,0.95)_75%)] p-6 text-center">
								<div class="flex h-24 w-24 items-center justify-center rounded-full border border-bn/40 bg-bn/15 text-3xl font-extrabold text-bn-soft shadow-[0_0_32px_rgba(116,86,255,0.35)]">
									AH
								</div>
								<div class="flex flex-col gap-1">
									<span class="text-lg font-bold text-white"><?php echo esc_html( rezume_t( 'آرش هلاله', 'Arash Helaleh' ) ); ?></span>
									<span class="text-xs text-white/55"><?php echo esc_html( rezume_t( 'عکس پروفایل را از تنظیمات قالب بارگذاری کنید', 'Upload portrait in Theme Options' ) ); ?></span>
								</div>
							</div>
						<?php endif; ?>
						<div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-myblack/70 to-transparent" aria-hidden="true"></div>
					</div>
				</div>

				<?php if ( isset( $hero_badges[0] ) ) : ?>
					<div class="rezume-float-pill hidden top-5 -end-2 sm:inline-flex sm:top-7 sm:-end-6" data-hero-float>
						<span class="inline-flex items-center gap-1.5">
							<?php rezume_icon( 'sparkles', 'h-3.5 w-3.5 text-bn-bright' ); ?>
							<span><?php echo esc_html( $hero_badges[0] ); ?></span>
						</span>
					</div>
				<?php endif; ?>

				<?php if ( isset( $hero_badges[1] ) ) : ?>
					<div class="rezume-float-pill hidden bottom-20 -end-2 sm:inline-flex sm:bottom-24 sm:-end-7" data-hero-float>
						<span dir="ltr"><?php echo esc_html( $hero_badges[1] ); ?></span>
					</div>
				<?php endif; ?>

				<?php if ( isset( $hero_badges[2] ) ) : ?>
					<div class="rezume-float-pill hidden -bottom-3 -start-2 sm:inline-flex sm:-bottom-3 sm:-start-6" data-hero-float>
						<span dir="ltr"><?php echo esc_html( $hero_badges[2] ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
