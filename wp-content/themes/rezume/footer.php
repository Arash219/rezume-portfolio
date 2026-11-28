<?php
/**
 * Footer with Smart Inquiry Form, direct contact card (copy-email, tel/mailto), and back-to-top.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_opts          = rezume_get_theme_options();
$footer_contact_title = rezume_opt( 'footer_contact_title', rezume_t( 'راه‌های ارتباطی مستقیم', 'Direct Contact' ) );
$footer_phone         = trim( (string) ( $footer_opts['contact_phone'] ?? '' ) );
$footer_phone_href    = $footer_phone ? 'tel:' . preg_replace( '/[^0-9+]/', '', rezume_to_ascii_digits( $footer_phone ) ) : '';
$footer_email         = trim( (string) ( $footer_opts['contact_email'] ?? '' ) );
$footer_address       = rezume_opt( 'contact_address', rezume_t( 'خوزستان - اهواز', 'Ahvaz, Iran' ) );

$footer_socials = array(
	array(
		'url'   => rezume_normalize_external_url( $footer_opts['social_linkedin'] ?? '' ),
		'icon'  => 'linkedin',
		'label' => rezume_t( 'لینکدین', 'LinkedIn' ),
	),
	array(
		'url'   => rezume_normalize_external_url( $footer_opts['social_github'] ?? '' ),
		'icon'  => 'github',
		'label' => 'GitHub',
	),
	array(
		'url'   => rezume_normalize_external_url( $footer_opts['social_whatsapp'] ?? '' ),
		'icon'  => 'whatsapp',
		'label' => rezume_t( 'واتساپ', 'WhatsApp' ),
	),
	array(
		'url'   => rezume_normalize_external_url( $footer_opts['social_telegram'] ?? '' ),
		'icon'  => 'telegram',
		'label' => rezume_t( 'تلگرام', 'Telegram' ),
	),
);
$footer_socials = array_values(
	array_filter(
		$footer_socials,
		static function ( $item ) {
			return ! empty( $item['url'] );
		}
	)
);
?>
<footer id="contact" class="relative isolate border-t border-white/10 px-4 pb-10 pt-14 sm:px-6 md:px-10 md:pt-20">
	<div class="mx-auto grid max-w-6xl grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">

		<div class="lg:col-span-7">
			<?php rezume_render_contact_form(); ?>
		</div>

		<div class="flex flex-col gap-6 lg:col-span-5" data-gsap-reveal>
			<div class="flex flex-col gap-2 text-start">
				<span class="text-xs font-semibold tracking-wider text-bn-soft uppercase">
					<?php echo esc_html( rezume_t( 'پاسخ‌گویی سریع', 'Direct Channels' ) ); ?>
				</span>
				<h2 class="text-2xl font-bold text-white sm:text-3xl">
					<?php echo esc_html( $footer_contact_title ); ?>
				</h2>
			</div>

			<div class="glass-surface flex flex-col gap-6 p-6 sm:p-7">
				<div class="relative z-[1] flex flex-col gap-5">
					<?php if ( $footer_phone ) : ?>
						<div class="flex items-center gap-3.5">
							<span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-bn/30 bg-bn/15 text-bn-soft">
								<?php rezume_icon( 'phone', 'h-4 w-4' ); ?>
							</span>
							<div class="flex flex-col text-start">
								<span class="text-xs text-mygray"><?php echo esc_html( rezume_t( 'تلفن تماس', 'Phone' ) ); ?></span>
								<a href="<?php echo esc_url( $footer_phone_href ); ?>" class="text-sm font-semibold text-white transition-colors hover:text-bn-soft sm:text-base">
									<bdi dir="ltr"><?php echo esc_html( $footer_phone ); ?></bdi>
								</a>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( $footer_email ) : ?>
						<div class="flex items-center justify-between gap-3">
							<div class="flex min-w-0 items-center gap-3.5">
								<span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-bn/30 bg-bn/15 text-bn-soft">
									<?php rezume_icon( 'mail', 'h-4 w-4' ); ?>
								</span>
								<div class="flex min-w-0 flex-col text-start">
									<span class="text-xs text-mygray"><?php echo esc_html( rezume_t( 'ایمیل', 'Email' ) ); ?></span>
									<a href="mailto:<?php echo esc_attr( $footer_email ); ?>" class="truncate text-sm font-semibold text-white transition-colors hover:text-bn-soft sm:text-base">
										<bdi dir="ltr"><?php echo esc_html( $footer_email ); ?></bdi>
									</a>
								</div>
							</div>
							<button
								type="button"
								class="glass-pill inline-flex shrink-0 items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-medium text-white/80 transition-colors hover:border-bn/50 hover:text-white"
								data-copy-email="<?php echo esc_attr( $footer_email ); ?>"
								aria-label="<?php echo esc_attr( rezume_t( 'کپی کردن آدرس ایمیل', 'Copy email address' ) ); ?>"
							>
								<?php rezume_icon( 'copy', 'h-3.5 w-3.5' ); ?>
								<span data-copy-label><?php echo esc_html( rezume_t( 'کپی ایمیل', 'Copy' ) ); ?></span>
							</button>
						</div>
					<?php endif; ?>

					<?php if ( $footer_address ) : ?>
						<div class="flex items-center gap-3.5">
							<span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-bn/30 bg-bn/15 text-bn-soft">
								<?php rezume_icon( 'map-pin', 'h-4 w-4' ); ?>
							</span>
							<div class="flex flex-col text-start">
								<span class="text-xs text-mygray"><?php echo esc_html( rezume_t( 'موقعیت', 'Location' ) ); ?></span>
								<span class="text-sm font-semibold text-white sm:text-base"><?php echo esc_html( $footer_address ); ?></span>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $footer_socials ) ) : ?>
					<div class="relative z-[1] flex flex-wrap items-center gap-2.5 border-t border-white/10 pt-5">
						<?php foreach ( $footer_socials as $social ) : ?>
							<a
								href="<?php echo esc_url( $social['url'] ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								aria-label="<?php echo esc_attr( $social['label'] ); ?>"
								class="glass-pill flex h-10 w-10 items-center justify-center rounded-full text-bn-soft transition-colors hover:border-bn/60 hover:bg-hoverbgbn hover:text-white"
							>
								<?php rezume_icon( $social['icon'], 'h-4 w-4' ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="mx-auto mt-14 flex max-w-6xl flex-wrap items-center justify-between gap-3 border-t border-white/10 pb-10 pe-16 pt-6 text-xs text-white/50 sm:pb-4">
		<p>
			<?php
			echo esc_html(
				sprintf(
					/* translators: %s: current year */
					rezume_t( '© %s آرش هلاله — تمامی حقوق محفوظ است.', '© %s Arash Helaleh — All rights reserved.' ),
					gmdate( 'Y' )
				)
			);
			?>
		</p>
		<p><?php echo esc_html( rezume_t( 'ساخته‌شده با استاندارد وردپرس، Tailwind CSS و GSAP', 'Built with WordPress, Tailwind CSS & GSAP' ) ); ?></p>
	</div>
</footer>

<button
	type="button"
	class="rezume-back-to-top"
	id="rezume-back-to-top"
	data-magnetic
	aria-label="<?php echo esc_attr( rezume_t( 'بازگشت به بالا', 'Back to top' ) ); ?>"
>
	<?php rezume_icon( 'arrow-up', 'h-5 w-5' ); ?>
</button>

<?php wp_footer(); ?>
</body>
</html>
