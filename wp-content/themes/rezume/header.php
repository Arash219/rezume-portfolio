<?php
/**
 * Site header — Refined Deep Glass 2.0 with mobile drawer, scroll progress, and zero external CDNs.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$header_opts     = rezume_get_theme_options();
$header_logo     = rezume_get_media_url( $header_opts['header_logo'] ?? '' );
$header_title_fa = ! empty( trim( (string) ( $header_opts['header_title'] ?? '' ) ) ) ? (string) $header_opts['header_title'] : 'رزومه';
$header_title_en = ! empty( trim( (string) ( $header_opts['header_title_en'] ?? '' ) ) ) ? (string) $header_opts['header_title_en'] : 'Rezume';
$header_title    = rezume_is_en() ? $header_title_en : $header_title_fa;
$header_link     = ! empty( $header_opts['header_link'] ) ? (string) $header_opts['header_link'] : rezume_url_with_lang( home_url( '/' ) );
$gsap_enabled    = rezume_is_gsap_enabled() ? 'yes' : 'no';

$nav_items = array(
	array(
		'id'    => 'hero',
		'href'  => rezume_home_anchor( 'hero' ),
		'label' => rezume_t( 'خانه', 'Home' ),
	),
	array(
		'id'    => 'projects',
		'href'  => rezume_home_anchor( 'projects' ),
		'label' => rezume_t( 'پروژه‌ها', 'Projects' ),
	),
	array(
		'id'    => 'process',
		'href'  => rezume_home_anchor( 'process' ),
		'label' => rezume_t( 'فرآیند کار', 'Process' ),
	),
	array(
		'id'    => 'skills',
		'href'  => rezume_home_anchor( 'skills' ),
		'label' => rezume_t( 'مهارت‌ها', 'Skills' ),
	),
	array(
		'id'    => 'testimonials',
		'href'  => rezume_home_anchor( 'testimonials' ),
		'label' => rezume_t( 'نظرات', 'Testimonials' ),
	),
);
?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr( rezume_is_en() ? 'en' : 'fa-IR' ); ?>" dir="<?php echo esc_attr( rezume_is_en() ? 'ltr' : 'rtl' ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-gsap-enabled="<?php echo esc_attr( $gsap_enabled ); ?>">
<?php wp_body_open(); ?>

<a class="rezume-skip-link" href="#main-content">
	<?php echo esc_html( rezume_t( 'رفتن به محتوای اصلی', 'Skip to main content' ) ); ?>
</a>

<div class="rezume-scroll-progress" id="rezume-scroll-progress" aria-hidden="true"></div>
<div class="rezume-ambient-bg" aria-hidden="true"></div>

<header class="site-header px-4 py-3.5 sm:px-6 md:px-10">
	<div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
		<div class="flex items-center">
			<a href="<?php echo esc_url( $header_link ); ?>" class="inline-flex items-center gap-2 text-2xl font-extrabold tracking-tight text-bn-bright no-underline transition-opacity hover:opacity-90 lg:text-3xl">
				<?php if ( $header_logo ) : ?>
					<img src="<?php echo esc_url( $header_logo ); ?>" alt="<?php echo esc_attr( $header_title ); ?>" class="h-9 w-auto max-w-[160px] object-contain lg:h-11" width="160" height="44">
				<?php else : ?>
					<span><?php echo esc_html( $header_title ); ?></span>
					<span class="h-2 w-2 rounded-full bg-bn shadow-[0_0_12px_#7456FF]" aria-hidden="true"></span>
				<?php endif; ?>
			</a>
		</div>

		<nav class="hidden items-center gap-6 md:flex lg:gap-8" aria-label="<?php echo esc_attr( rezume_t( 'منوی اصلی', 'Primary navigation' ) ); ?>">
			<?php foreach ( $nav_items as $item ) : ?>
				<a href="<?php echo esc_url( $item['href'] ); ?>" class="nav-link" data-nav-section="<?php echo esc_attr( $item['id'] ); ?>">
					<?php echo esc_html( $item['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<div class="flex items-center gap-2.5 sm:gap-3">
			<div class="glass-pill flex items-center gap-1 rounded-full p-1 text-xs font-semibold" role="group" aria-label="<?php echo esc_attr( rezume_t( 'تغییر زبان', 'Language switcher' ) ); ?>">
				<a href="<?php echo esc_url( rezume_lang_switch_url( 'fa' ) ); ?>" class="rounded-full px-2.5 py-1 transition-colors <?php echo rezume_is_en() ? 'text-white/80 hover:text-white' : 'bg-bn text-white'; ?>" aria-current="<?php echo rezume_is_en() ? 'false' : 'page'; ?>">فا</a>
				<a href="<?php echo esc_url( rezume_lang_switch_url( 'en' ) ); ?>" class="rounded-full px-2.5 py-1 transition-colors <?php echo rezume_is_en() ? 'bg-bn text-white' : 'text-white/80 hover:text-white'; ?>" aria-current="<?php echo rezume_is_en() ? 'page' : 'false'; ?>">EN</a>
			</div>

			<a href="<?php echo esc_url( rezume_home_anchor( 'contact' ) ); ?>" class="rezume-btn-primary max-sm:!hidden !px-4 !py-2 text-xs sm:inline-flex sm:text-sm" data-magnetic>
				<?php echo esc_html( rezume_t( 'تماس با من', 'Contact Me' ) ); ?>
			</a>

			<button
				type="button"
				id="rezume-mobile-menu-open"
				class="glass-pill inline-flex h-10 w-10 items-center justify-center rounded-xl text-white transition-colors hover:border-bn/60 md:hidden"
				aria-label="<?php echo esc_attr( rezume_t( 'باز کردن منو', 'Open navigation menu' ) ); ?>"
				aria-expanded="false"
				aria-controls="rezume-mobile-drawer"
			>
				<?php rezume_icon( 'menu', 'h-5 w-5' ); ?>
			</button>
		</div>
	</div>
</header>

<!-- Accessible Mobile Slide-In Drawer -->
<div id="rezume-mobile-drawer" class="rezume-mobile-drawer" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php echo esc_attr( rezume_t( 'منوی موبایل', 'Mobile navigation' ) ); ?>">
	<div class="absolute inset-0 bg-black/70 backdrop-blur-sm" data-drawer-close></div>
	<div class="rezume-mobile-drawer-panel relative z-10 flex flex-col justify-between p-6">
		<div class="flex flex-col gap-6">
			<div class="flex items-center justify-between border-b border-white/10 pb-4">
				<span class="text-xl font-bold text-bn-bright"><?php echo esc_html( $header_title ); ?></span>
				<button
					type="button"
					class="glass-pill flex h-9 w-9 items-center justify-center rounded-full text-white"
					data-drawer-close
					aria-label="<?php echo esc_attr( rezume_t( 'بستن منو', 'Close navigation menu' ) ); ?>"
				>
					<?php rezume_icon( 'x', 'h-4 w-4' ); ?>
				</button>
			</div>

			<nav class="flex flex-col gap-2" aria-label="<?php echo esc_attr( rezume_t( 'ناوبری موبایل', 'Mobile links' ) ); ?>">
				<?php foreach ( $nav_items as $item ) : ?>
					<a href="<?php echo esc_url( $item['href'] ); ?>" class="rounded-xl px-4 py-3 text-base font-medium text-white/80 transition-colors hover:bg-white/[0.06] hover:text-white" data-drawer-link>
						<?php echo esc_html( $item['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
		</div>

		<div class="flex flex-col gap-3 border-t border-white/10 pt-5">
			<a href="<?php echo esc_url( rezume_home_anchor( 'contact' ) ); ?>" class="rezume-btn-primary w-full" data-drawer-link>
				<?php echo esc_html( rezume_t( 'شروع همکاری / تماس', 'Start a Project' ) ); ?>
				<?php rezume_icon( 'paper-plane', 'h-4 w-4' ); ?>
			</a>
		</div>
	</div>
</div>
