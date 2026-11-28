<?php
/**
 * Metrics strip (GSAP animated counters) + 4-step Collaboration Process (RTL-aware horizontal pin on desktop).
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$metrics       = rezume_get_metrics_items();
$process_steps = rezume_get_process_steps();
$process_title = rezume_opt( 'process_title', rezume_t( 'فرآیند انجام پروژه', 'How We Work Together' ) );
?>

<!-- Metrics Strip -->
<?php if ( ! empty( $metrics ) ) : ?>
<section class="px-4 py-6 sm:px-6 md:px-10" aria-label="<?php echo esc_attr( rezume_t( 'آمار و دستاوردها', 'Key metrics' ) ); ?>">
	<div class="glass-surface mx-auto max-w-6xl p-5 sm:p-7">
		<div class="relative z-[1] grid grid-cols-2 gap-6 sm:gap-8 lg:grid-cols-4">
			<?php foreach ( $metrics as $metric ) : ?>
				<div class="flex flex-col items-center gap-1 text-center lg:items-start lg:text-start">
					<div class="rezume-num flex items-baseline gap-0.5 text-3xl font-extrabold text-white sm:text-4xl" dir="ltr">
						<span data-gsap-counter="<?php echo esc_attr( (string) $metric['number'] ); ?>"><?php echo esc_html( (string) $metric['number'] ); ?></span>
						<?php if ( '' !== $metric['suffix'] ) : ?>
							<span class="text-bn-bright"><?php echo esc_html( $metric['suffix'] ); ?></span>
						<?php endif; ?>
					</div>
					<span class="text-xs font-medium text-mygray sm:text-sm"><?php echo esc_html( $metric['label'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 4-Step Collaboration Process (RTL-Aware GSAP Horizontal Track on Desktop) -->
<?php if ( ! empty( $process_steps ) ) : ?>
<section id="process" class="relative isolate px-4 py-12 sm:px-6 md:px-10 md:py-16" data-gsap-process>
	<div class="mx-auto max-w-6xl">
		<div class="mb-8 flex flex-col gap-2 text-start sm:mb-10 md:flex-row md:items-end md:justify-between">
			<div class="flex flex-col gap-2">
				<span class="text-xs font-semibold tracking-wider text-bn-soft uppercase">
					<?php echo esc_html( rezume_t( 'شفافیت در هر قدم', 'Transparent Workflow' ) ); ?>
				</span>
				<h2 class="text-2xl font-bold text-white sm:text-3xl lg:text-4xl">
					<?php echo esc_html( $process_title ); ?>
				</h2>
			</div>
			<p class="max-w-md text-sm text-mygray">
				<?php echo esc_html( rezume_t( 'از ایده اولیه تا استقرار نهایی، هر پروژه با مراحل مشخص و قابل پیگیری پیش می‌رود.', 'From initial discovery to final launch, every project follows clear, predictable milestones.' ) ); ?>
			</p>
		</div>

		<div class="rezume-process-viewport" data-process-viewport>
			<div class="rezume-process-track" data-process-track>
				<?php foreach ( $process_steps as $step ) : ?>
					<article class="rezume-process-card glass-card glass-card-hover flex flex-col justify-between gap-5 p-6">
						<div class="relative z-[1] flex items-center justify-between">
							<span class="flex h-11 w-11 items-center justify-center rounded-2xl border border-bn/30 bg-bn/15 text-bn-soft">
								<?php rezume_icon( $step['icon'], 'h-5 w-5' ); ?>
							</span>
							<span class="rezume-num text-2xl font-extrabold text-white/15" dir="ltr"><?php echo esc_html( $step['step'] ); ?></span>
						</div>

						<div class="relative z-[1] flex flex-col gap-2.5 text-start">
							<h3 class="text-lg font-bold text-white"><?php echo esc_html( $step['title'] ); ?></h3>
							<p class="text-sm leading-7 text-mygray"><?php echo esc_html( $step['desc'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>
