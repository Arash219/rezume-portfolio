<?php
/**
 * Public-facing project meta fields for single project template.
 *
 * @package Project_Demo_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PDM_Project_Fields {

	const MIGRATION_OPTION = 'pdm_project_meta_migrated_v2';

	/**
	 * Meta key map: new_key => old_key (with leading underscore).
	 *
	 * @return array<string, string>
	 */
	public static function get_meta_map() {
		return array(
			'project_demo_url'       => '_project_demo_url',
			'project_source_url'     => '_project_source_url',
			'project_video_url'      => '_project_video_url',
			'project_gallery'        => '_project_gallery',
			'project_slider'         => '_project_slider',
			'project_skills'         => '_project_skills',
			'project_tech_stack'     => '_project_tech_stack',
			'project_year'           => '_project_year',
			'project_duration'       => '_project_duration',
			'project_role'           => '_project_role',
			'project_short_desc'     => '_project_short_desc',
			'project_full_desc'      => '_project_full_desc',
			'project_features'       => '_project_features',
			'project_features_title' => '_project_features_title',
		);
	}

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'maybe_migrate_meta_keys' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post_project', array( __CLASS__, 'save_meta_box' ), 20 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
	}

	/**
	 * Sanitize 0-based skill index array without dropping index 0.
	 *
	 * @param mixed $raw Raw array of indices.
	 * @return int[]
	 */
	public static function sanitize_skill_indices( $raw ) {
		if ( ! is_array( $raw ) ) {
			return array();
		}

		$clean = array();
		foreach ( $raw as $value ) {
			if ( is_numeric( $value ) && (int) $value >= 0 ) {
				$idx = (int) $value;
				if ( ! in_array( $idx, $clean, true ) ) {
					$clean[] = $idx;
				}
			}
		}

		return $clean;
	}

	/**
	 * One-time migration from underscore-prefixed meta keys.
	 */
	public static function maybe_migrate_meta_keys() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( get_option( self::MIGRATION_OPTION ) ) {
			return;
		}

		$post_ids = get_posts(
			array(
				'post_type'      => 'project',
				'post_status'    => 'any',
				'posts_per_page' => 200,
				'fields'         => 'ids',
			)
		);

		foreach ( $post_ids as $post_id ) {
			foreach ( self::get_meta_map() as $new_key => $old_key ) {
				$new_value = get_post_meta( $post_id, $new_key, true );
				$old_value = get_post_meta( $post_id, $old_key, true );

				if ( ( '' === $new_value || false === $new_value || null === $new_value || array() === $new_value )
					&& '' !== $old_value && false !== $old_value && null !== $old_value ) {
					update_post_meta( $post_id, $new_key, $old_value );
				}

				if ( metadata_exists( 'post', $post_id, $old_key ) ) {
					delete_post_meta( $post_id, $old_key );
				}
			}

			$pdm_demo = get_post_meta( $post_id, '_pdm_demo_url', true );
			if ( $pdm_demo && ! get_post_meta( $post_id, 'project_demo_url', true ) ) {
				update_post_meta( $post_id, 'project_demo_url', $pdm_demo );
			}

			self::maybe_seed_slider_from_legacy( $post_id );
		}

		update_option( self::MIGRATION_OPTION, 1 );
	}

	/**
	 * Build slider from legacy gallery + video if slider is empty.
	 *
	 * @param int $post_id Post ID.
	 */
	protected static function maybe_seed_slider_from_legacy( $post_id ) {
		$slider = get_post_meta( $post_id, 'project_slider', true );

		if ( is_array( $slider ) && ! empty( $slider ) ) {
			return;
		}

		$slides = array();
		$thumb  = get_post_thumbnail_id( $post_id );

		if ( $thumb ) {
			$slides[] = array(
				'type' => 'image',
				'id'   => $thumb,
			);
		}

		$gallery = get_post_meta( $post_id, 'project_gallery', true );
		if ( is_array( $gallery ) ) {
			foreach ( $gallery as $attachment_id ) {
				$attachment_id = absint( $attachment_id );
				if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
					$slides[] = array(
						'type' => 'image',
						'id'   => $attachment_id,
					);
				}
			}
		}

		$video_url = get_post_meta( $post_id, 'project_video_url', true );
		if ( $video_url ) {
			$slides[] = array(
				'type' => 'video',
				'url'  => esc_url_raw( $video_url ),
			);
		}

		if ( ! empty( $slides ) ) {
			update_post_meta( $post_id, 'project_slider', $slides );
		}
	}

	/**
	 * Register the project details meta box.
	 */
	public static function add_meta_boxes() {
		add_meta_box(
			'pdm_project_public_fields',
			'جزئیات نمایش پروژه و مطالعه موردی',
			array( __CLASS__, 'render_meta_box' ),
			'project',
			'normal',
			'default'
		);
	}

	/**
	 * Theme skills for checkbox list.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	protected static function get_theme_skills_for_admin() {
		if ( ! function_exists( 'rezume_get_theme_skills_list' ) ) {
			$opts = get_option( 'options', array() );
			return ! empty( $opts['skills_list'] ) && is_array( $opts['skills_list'] ) ? array_values( $opts['skills_list'] ) : array();
		}

		return rezume_get_theme_skills_list();
	}

	/**
	 * Render meta box fields.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_meta_box( $post ) {
		wp_nonce_field( 'pdm_project_fields_save', 'pdm_project_fields_nonce' );

		$demo_url  = get_post_meta( $post->ID, 'project_demo_url', true );
		$link_type = get_post_meta( $post->ID, 'project_link_type', true );
		$source_url = get_post_meta( $post->ID, 'project_source_url', true );

		if ( 'site' !== $link_type ) {
			$link_type = 'demo';
		}

		$short_desc        = get_post_meta( $post->ID, 'project_short_desc', true );
		$short_desc_en     = get_post_meta( $post->ID, 'project_short_desc_en', true );
		$full_desc         = get_post_meta( $post->ID, 'project_full_desc', true );
		$full_desc_en      = get_post_meta( $post->ID, 'project_full_desc_en', true );
		$challenge         = get_post_meta( $post->ID, 'project_challenge', true );
		$challenge_en      = get_post_meta( $post->ID, 'project_challenge_en', true );
		$solution          = get_post_meta( $post->ID, 'project_solution', true );
		$solution_en       = get_post_meta( $post->ID, 'project_solution_en', true );
		$result            = get_post_meta( $post->ID, 'project_result', true );
		$result_en         = get_post_meta( $post->ID, 'project_result_en', true );
		$result_metric     = get_post_meta( $post->ID, 'project_result_metric', true );
		$result_metric_en  = get_post_meta( $post->ID, 'project_result_metric_en', true );
		$year              = get_post_meta( $post->ID, 'project_year', true );
		$year_en           = get_post_meta( $post->ID, 'project_year_en', true );
		$duration          = get_post_meta( $post->ID, 'project_duration', true );
		$duration_en       = get_post_meta( $post->ID, 'project_duration_en', true );
		$role              = get_post_meta( $post->ID, 'project_role', true );
		$role_en           = get_post_meta( $post->ID, 'project_role_en', true );
		$features          = get_post_meta( $post->ID, 'project_features', true );
		$features_en       = get_post_meta( $post->ID, 'project_features_en', true );
		$features_title    = get_post_meta( $post->ID, 'project_features_title', true );
		$features_title_en = get_post_meta( $post->ID, 'project_features_title_en', true );
		$mobile_image_id   = absint( get_post_meta( $post->ID, 'project_mobile_image', true ) );
		$mobile_image_url  = $mobile_image_id ? wp_get_attachment_image_url( $mobile_image_id, 'thumbnail' ) : '';
		$gallery           = get_post_meta( $post->ID, 'project_gallery', true );
		$slider            = get_post_meta( $post->ID, 'project_slider', true );
		$skills            = self::sanitize_skill_indices( get_post_meta( $post->ID, 'project_skills', true ) );

		if ( ! is_array( $gallery ) ) {
			$gallery = array();
		}
		if ( ! is_array( $slider ) ) {
			$slider = array();
		}

		$gallery      = array_values( array_filter( array_map( 'absint', $gallery ) ) );
		$theme_skills = self::get_theme_skills_for_admin();
		?>
		<table class="form-table pdm-project-fields-table">
			<tr>
				<th><label for="pdm_project_short_desc">توضیح کوتاه (فارسی)</label></th>
				<td>
					<textarea name="pdm_project_short_desc" id="pdm_project_short_desc" rows="3" class="large-text"><?php echo esc_textarea( $short_desc ); ?></textarea>
					<p class="description">در بخش بالای صفحه پروژه و کارت‌های لیست نمایش داده می‌شود.</p>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_short_desc_en">توضیح کوتاه (English)</label></th>
				<td>
					<textarea name="pdm_project_short_desc_en" id="pdm_project_short_desc_en" rows="3" class="large-text" dir="ltr"><?php echo esc_textarea( $short_desc_en ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_full_desc">توضیح کامل (فارسی)</label></th>
				<td>
					<textarea name="pdm_project_full_desc" id="pdm_project_full_desc" rows="6" class="large-text"><?php echo esc_textarea( $full_desc ); ?></textarea>
					<p class="description">در بخش «درباره پروژه» نمایش داده می‌شود. اگر خالی باشد از محتوای ویرایشگر اصلی استفاده می‌شود.</p>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_full_desc_en">توضیح کامل (English)</label></th>
				<td>
					<textarea name="pdm_project_full_desc_en" id="pdm_project_full_desc_en" rows="6" class="large-text" dir="ltr"><?php echo esc_textarea( $full_desc_en ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th colspan="2"><h3 style="margin:8px 0 0;padding-top:12px;border-top:1px solid #dcdcde;">ساختار مطالعه موردی (Case Study — اختیاری)</h3></th>
			</tr>
			<tr>
				<th><label for="pdm_project_result_metric">شاخص نتیجه / دستاورد کوتاه (فارسی)</label></th>
				<td>
					<input type="text" name="pdm_project_result_metric" id="pdm_project_result_metric" value="<?php echo esc_attr( $result_metric ); ?>" class="regular-text" placeholder="مثلاً: ۶۰٪ افزایش سرعت لود" />
					<p class="description">به‌صورت بج برجسته در بالای صفحه پروژه و کارت مطالعه موردی نمایش داده می‌شود.</p>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_result_metric_en">شاخص نتیجه کوتاه (English)</label></th>
				<td>
					<input type="text" name="pdm_project_result_metric_en" id="pdm_project_result_metric_en" value="<?php echo esc_attr( $result_metric_en ); ?>" class="regular-text" dir="ltr" placeholder="e.g. +60% Faster Load Time" />
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_challenge">چالش پروژه (فارسی)</label></th>
				<td>
					<textarea name="pdm_project_challenge" id="pdm_project_challenge" rows="3" class="large-text" placeholder="مسئله یا نیاز اصلی کارفرما چه بود؟"><?php echo esc_textarea( $challenge ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_challenge_en">چالش پروژه (English)</label></th>
				<td>
					<textarea name="pdm_project_challenge_en" id="pdm_project_challenge_en" rows="3" class="large-text" dir="ltr" placeholder="What problem did the client face?"><?php echo esc_textarea( $challenge_en ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_solution">راه‌حل فنی و طراحی (فارسی)</label></th>
				<td>
					<textarea name="pdm_project_solution" id="pdm_project_solution" rows="3" class="large-text" placeholder="چگونه با طراحی و کدنویسی این چالش را حل کردید؟"><?php echo esc_textarea( $solution ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_solution_en">راه‌حل فنی (English)</label></th>
				<td>
					<textarea name="pdm_project_solution_en" id="pdm_project_solution_en" rows="3" class="large-text" dir="ltr" placeholder="How did you architect and design the solution?"><?php echo esc_textarea( $solution_en ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_result">نتیجه و تاثیر نهایی (فارسی)</label></th>
				<td>
					<textarea name="pdm_project_result" id="pdm_project_result" rows="3" class="large-text" placeholder="خروجی قابل اندازه‌گیری برای کسب‌وکار مشتری چه بود؟"><?php echo esc_textarea( $result ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_result_en">نتیجه و تاثیر نهایی (English)</label></th>
				<td>
					<textarea name="pdm_project_result_en" id="pdm_project_result_en" rows="3" class="large-text" dir="ltr" placeholder="What measurable business outcome was delivered?"><?php echo esc_textarea( $result_en ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th colspan="2"><h3 style="margin:8px 0 0;padding-top:12px;border-top:1px solid #dcdcde;">ویژگی‌ها، مشخصات و لینک‌ها</h3></th>
			</tr>
			<tr>
				<th><label for="pdm_project_features_title">عنوان بخش ویژگی‌ها (فارسی)</label></th>
				<td>
					<input type="text" name="pdm_project_features_title" id="pdm_project_features_title" value="<?php echo esc_attr( $features_title ); ?>" class="regular-text" placeholder="ویژگی‌های کلیدی" />
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_features_title_en">عنوان بخش ویژگی‌ها (English)</label></th>
				<td>
					<input type="text" name="pdm_project_features_title_en" id="pdm_project_features_title_en" value="<?php echo esc_attr( $features_title_en ); ?>" class="regular-text" dir="ltr" placeholder="Key Features" />
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_features">ویژگی‌های پروژه (فارسی)</label></th>
				<td>
					<textarea name="pdm_project_features" id="pdm_project_features" rows="5" class="large-text" placeholder="طراحی مدرن&#10;سرعت بالا&#10;واکنش‌گرا"><?php echo esc_textarea( $features ); ?></textarea>
					<p class="description">هر خط یک مورد — در بخش «درباره پروژه» به‌صورت چک‌لیست نمایش داده می‌شود.</p>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_features_en">ویژگی‌های پروژه (English)</label></th>
				<td>
					<textarea name="pdm_project_features_en" id="pdm_project_features_en" rows="5" class="large-text" dir="ltr" placeholder="Modern design&#10;High performance&#10;Responsive"><?php echo esc_textarea( $features_en ); ?></textarea>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_year">تاریخ پروژه (فارسی)</label></th>
				<td>
					<input type="text" name="pdm_project_year" id="pdm_project_year" value="<?php echo esc_attr( $year ); ?>" class="regular-text" placeholder="فروردین ۱۴۰۴" />
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_year_en">تاریخ پروژه (English)</label></th>
				<td>
					<input type="text" name="pdm_project_year_en" id="pdm_project_year_en" value="<?php echo esc_attr( $year_en ); ?>" class="regular-text" dir="ltr" placeholder="April 2025" />
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_duration">مدت پروژه (فارسی)</label></th>
				<td>
					<input type="text" name="pdm_project_duration" id="pdm_project_duration" value="<?php echo esc_attr( $duration ); ?>" class="regular-text" placeholder="۲ ماه" />
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_duration_en">مدت پروژه (English)</label></th>
				<td>
					<input type="text" name="pdm_project_duration_en" id="pdm_project_duration_en" value="<?php echo esc_attr( $duration_en ); ?>" class="regular-text" dir="ltr" placeholder="2 months" />
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_role">نقش من (فارسی)</label></th>
				<td>
					<input type="text" name="pdm_project_role" id="pdm_project_role" value="<?php echo esc_attr( $role ); ?>" class="large-text" placeholder="طراح رابط کاربری و توسعه‌دهنده فرانت‌اند" />
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_role_en">نقش من (English)</label></th>
				<td>
					<input type="text" name="pdm_project_role_en" id="pdm_project_role_en" value="<?php echo esc_attr( $role_en ); ?>" class="large-text" dir="ltr" placeholder="UI Designer & Frontend Developer" />
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_demo_url">لینک دمو / سایت</label></th>
				<td>
					<input type="url" name="pdm_project_demo_url" id="pdm_project_demo_url" value="<?php echo esc_attr( $demo_url ); ?>" class="large-text" dir="ltr" placeholder="https://..." />
					<p class="description">آدرس دمو زنده یا سایت خارجی پروژه.</p>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_link_type">نوع لینک</label></th>
				<td>
					<select name="pdm_project_link_type" id="pdm_project_link_type">
						<option value="demo" <?php selected( $link_type, 'demo' ); ?>>دمو زنده</option>
						<option value="site" <?php selected( $link_type, 'site' ); ?>>لینک سایت</option>
					</select>
				</td>
			</tr>
			<tr>
				<th><label for="pdm_project_source_url">لینک کد منبع (GitHub)</label></th>
				<td>
					<input type="url" name="pdm_project_source_url" id="pdm_project_source_url" value="<?php echo esc_attr( $source_url ); ?>" class="large-text" dir="ltr" placeholder="https://github.com/..." />
				</td>
			</tr>
			<tr>
				<th><label>اسکرین‌شات نمای موبایل (اختیاری)</label></th>
				<td>
					<input type="hidden" name="pdm_project_mobile_image" id="pdm_project_mobile_image" value="<?php echo esc_attr( (string) $mobile_image_id ); ?>" />
					<div id="pdm-mobile-image-preview" style="margin-bottom:8px;">
						<?php if ( $mobile_image_url ) : ?>
							<img src="<?php echo esc_url( $mobile_image_url ); ?>" alt="" style="max-height:110px;border-radius:8px;border:1px solid #dcdcde;" />
						<?php endif; ?>
					</div>
					<button type="button" class="button" id="pdm_pick_mobile_image_btn">انتخاب تصویر موبایل</button>
					<button type="button" class="button" id="pdm_clear_mobile_image_btn" <?php echo $mobile_image_id ? '' : 'style="display:none;"'; ?>>حذف</button>
					<p class="description">برای سوییچر نمای «دسکتاپ / موبایل» در صفحه پروژه استفاده می‌شود. در صورت خالی بودن، تصویر اول اسلایدر در قاب موبایل نمایش داده می‌شود.</p>
				</td>
			</tr>
			<tr>
				<th><label>اسلایدر پروژه</label></th>
				<td>
					<input type="hidden" name="pdm_project_slider_json" id="pdm_project_slider_json" value="<?php echo esc_attr( wp_json_encode( $slider ) ); ?>" />
					<ul id="pdm-slider-list" class="pdm-slider-list"></ul>
					<div class="pdm-slider-actions">
						<button type="button" class="button" id="pdm_add_slider_image_btn">افزودن تصویر</button>
						<button type="button" class="button" id="pdm_add_slider_video_btn">افزودن ویدیو (فایل)</button>
						<button type="button" class="button" id="pdm_add_slider_video_url_btn">افزودن ویدیو (لینک آپارات/یوتیوب)</button>
					</div>
					<p class="description">تصاویر و ویدیوهای بخش بالای صفحه پروژه. ترتیب با کشیدن تغییر می‌کند.</p>
				</td>
			</tr>
			<tr>
				<th><label>زبان‌ها و فناوری‌های استفاده‌شده</label></th>
				<td>
					<?php if ( empty( $theme_skills ) ) : ?>
						<p class="description">ابتدا مهارت‌ها را از <strong>تنظیمات قالب ← مهارت‌ها و فناوری‌ها</strong> تعریف کنید.</p>
					<?php else : ?>
						<div class="pdm-skills-checklist">
							<?php foreach ( $theme_skills as $index => $skill ) : ?>
								<?php
								$label = ! empty( $skill['skill_name'] ) ? $skill['skill_name'] : 'مهارت ' . ( $index + 1 );
								$icon  = '';

								if ( ! empty( $skill['skill_icon'] ) ) {
									if ( is_array( $skill['skill_icon'] ) && ! empty( $skill['skill_icon']['url'] ) ) {
										$icon = $skill['skill_icon']['url'];
									} elseif ( is_numeric( $skill['skill_icon'] ) ) {
										$icon = wp_get_attachment_url( (int) $skill['skill_icon'] ) ?: '';
									} elseif ( is_string( $skill['skill_icon'] ) ) {
										$icon = $skill['skill_icon'];
									}
								}
								?>
								<label class="pdm-skill-option">
									<input type="checkbox" name="pdm_project_skills[]" value="<?php echo esc_attr( (string) $index ); ?>" <?php checked( in_array( (int) $index, $skills, true ) ); ?> />
									<?php if ( $icon ) : ?>
										<img src="<?php echo esc_url( $icon ); ?>" alt="" class="pdm-skill-option-icon" />
									<?php endif; ?>
									<span><?php echo esc_html( $label ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</td>
			</tr>
			<tr>
				<th><label>گالری تصاویر</label></th>
				<td>
					<ul id="pdm-gallery-list" class="pdm-gallery-list">
						<?php foreach ( $gallery as $attachment_id ) : ?>
							<?php
							$thumb = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );
							if ( ! $thumb ) {
								continue;
							}
							?>
							<li class="pdm-gallery-item" data-id="<?php echo esc_attr( (string) $attachment_id ); ?>">
								<input type="hidden" name="pdm_project_gallery[]" value="<?php echo esc_attr( (string) $attachment_id ); ?>" />
								<img src="<?php echo esc_url( $thumb ); ?>" alt="" />
								<button type="button" class="button-link pdm-remove-gallery-item" aria-label="حذف">×</button>
							</li>
						<?php endforeach; ?>
					</ul>
					<button type="button" class="button" id="pdm_add_gallery_btn">افزودن تصویر</button>
					<p class="description">تصاویر بخش گالری پایین صفحه پروژه.</p>
				</td>
			</tr>
		</table>
		<?php
	}

	/**
	 * Save meta box values.
	 *
	 * @param int $post_id Post ID.
	 */
	public static function save_meta_box( $post_id ) {
		if ( ! isset( $_POST['pdm_project_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pdm_project_fields_nonce'] ) ), 'pdm_project_fields_save' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$url_fields = array(
			'project_demo_url'   => 'pdm_project_demo_url',
			'project_source_url' => 'pdm_project_source_url',
		);
		foreach ( $url_fields as $meta_key => $post_key ) {
			$raw_url = isset( $_POST[ $post_key ] ) ? trim( (string) wp_unslash( $_POST[ $post_key ] ) ) : '';
			$safe    = $raw_url ? esc_url_raw( $raw_url, array( 'http', 'https' ) ) : '';
			update_post_meta( $post_id, $meta_key, $safe );
		}

		$link_type = isset( $_POST['pdm_project_link_type'] ) ? sanitize_key( wp_unslash( $_POST['pdm_project_link_type'] ) ) : 'demo';
		update_post_meta( $post_id, 'project_link_type', ( 'site' === $link_type ) ? 'site' : 'demo' );

		$text_fields = array(
			'project_year'              => 'pdm_project_year',
			'project_year_en'           => 'pdm_project_year_en',
			'project_duration'          => 'pdm_project_duration',
			'project_duration_en'       => 'pdm_project_duration_en',
			'project_role'              => 'pdm_project_role',
			'project_role_en'           => 'pdm_project_role_en',
			'project_features_title'    => 'pdm_project_features_title',
			'project_features_title_en' => 'pdm_project_features_title_en',
			'project_result_metric'     => 'pdm_project_result_metric',
			'project_result_metric_en'  => 'pdm_project_result_metric_en',
		);
		foreach ( $text_fields as $meta_key => $post_key ) {
			update_post_meta(
				$post_id,
				$meta_key,
				isset( $_POST[ $post_key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) : ''
			);
		}

		$textarea_fields = array(
			'project_short_desc'   => 'pdm_project_short_desc',
			'project_short_desc_en' => 'pdm_project_short_desc_en',
			'project_full_desc'    => 'pdm_project_full_desc',
			'project_full_desc_en' => 'pdm_project_full_desc_en',
			'project_features'     => 'pdm_project_features',
			'project_features_en'  => 'pdm_project_features_en',
			'project_challenge'    => 'pdm_project_challenge',
			'project_challenge_en' => 'pdm_project_challenge_en',
			'project_solution'     => 'pdm_project_solution',
			'project_solution_en'  => 'pdm_project_solution_en',
			'project_result'       => 'pdm_project_result',
			'project_result_en'    => 'pdm_project_result_en',
		);
		foreach ( $textarea_fields as $meta_key => $post_key ) {
			update_post_meta(
				$post_id,
				$meta_key,
				isset( $_POST[ $post_key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $post_key ] ) ) : ''
			);
		}

		$mobile_image_id = isset( $_POST['pdm_project_mobile_image'] ) ? absint( wp_unslash( $_POST['pdm_project_mobile_image'] ) ) : 0;
		if ( $mobile_image_id && wp_attachment_is_image( $mobile_image_id ) ) {
			update_post_meta( $post_id, 'project_mobile_image', $mobile_image_id );
		} else {
			delete_post_meta( $post_id, 'project_mobile_image' );
		}

		$raw_skills = isset( $_POST['pdm_project_skills'] ) && is_array( $_POST['pdm_project_skills'] )
			? wp_unslash( $_POST['pdm_project_skills'] )
			: array();
		update_post_meta( $post_id, 'project_skills', self::sanitize_skill_indices( $raw_skills ) );

		$slider = array();
		if ( isset( $_POST['pdm_project_slider_json'] ) ) {
			$decoded = json_decode( (string) wp_unslash( $_POST['pdm_project_slider_json'] ), true );
			if ( is_array( $decoded ) ) {
				foreach ( $decoded as $slide ) {
					if ( ! is_array( $slide ) || empty( $slide['type'] ) ) {
						continue;
					}

					$type = sanitize_key( $slide['type'] );

					if ( 'image' === $type && ! empty( $slide['id'] ) ) {
						$img_id = absint( $slide['id'] );
						if ( $img_id > 0 ) {
							$slider[] = array(
								'type' => 'image',
								'id'   => $img_id,
							);
						}
						continue;
					}

					if ( 'video' === $type ) {
						if ( ! empty( $slide['id'] ) ) {
							$vid_id = absint( $slide['id'] );
							if ( $vid_id > 0 ) {
								$slider[] = array(
									'type' => 'video',
									'id'   => $vid_id,
								);
							}
						} elseif ( ! empty( $slide['url'] ) ) {
							$safe_video = esc_url_raw( (string) $slide['url'], array( 'http', 'https' ) );
							if ( $safe_video ) {
								$slider[] = array(
									'type' => 'video',
									'url'  => $safe_video,
								);
							}
						}
					}
				}
			}
		}
		update_post_meta( $post_id, 'project_slider', $slider );

		$gallery = array();
		if ( isset( $_POST['pdm_project_gallery'] ) && is_array( $_POST['pdm_project_gallery'] ) ) {
			$gallery = array_values(
				array_unique(
					array_filter(
						array_map( 'absint', wp_unslash( $_POST['pdm_project_gallery'] ) )
					)
				)
			);
		}
		update_post_meta( $post_id, 'project_gallery', $gallery );
	}

	/**
	 * Enqueue gallery picker script on project edit screens.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public static function enqueue_admin_assets( $hook ) {
		global $post;

		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		if ( ! $post || 'project' !== $post->post_type ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style(
			'pdm-admin',
			PDM_PLUGIN_URL . 'assets/admin.css',
			array(),
			PDM_VERSION
		);
		wp_enqueue_script(
			'pdm-project-fields',
			PDM_PLUGIN_URL . 'assets/project-fields.js',
			array( 'jquery', 'jquery-ui-sortable' ),
			PDM_VERSION,
			true
		);
	}

	/**
	 * Get gallery attachment IDs for a project.
	 *
	 * @param int $post_id Post ID.
	 * @return int[]
	 */
	public static function get_gallery_ids( $post_id ) {
		$gallery = get_post_meta( $post_id, 'project_gallery', true );

		if ( ! is_array( $gallery ) ) {
			return array();
		}

		return array_values( array_filter( array_map( 'absint', $gallery ) ) );
	}

	/**
	 * Format gallery items for Elementor gallery dynamic tag.
	 *
	 * @param int $post_id Post ID.
	 * @return array<int, array{id: int, url: string}>
	 */
	public static function get_gallery_for_elementor( $post_id ) {
		$items = array();
		foreach ( self::get_gallery_ids( $post_id ) as $attachment_id ) {
			$url = wp_get_attachment_url( $attachment_id );
			if ( $url ) {
				$items[] = array(
					'id'  => $attachment_id,
					'url' => $url,
				);
			}
		}

		return $items;
	}

	/**
	 * Convert a trusted Aparat or YouTube URL into a canonical HTTPS embed URL.
	 * Returns empty string for untrusted hosts or malformed paths.
	 *
	 * @param string $url Original video URL.
	 * @return string
	 */
	public static function get_video_embed_url( $url ) {
		$url = trim( (string) $url );

		if ( '' === $url ) {
			return '';
		}

		$parts = wp_parse_url( $url );
		if ( ! is_array( $parts ) || empty( $parts['host'] ) ) {
			return '';
		}

		$scheme = isset( $parts['scheme'] ) ? strtolower( (string) $parts['scheme'] ) : '';
		if ( ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
			return '';
		}

		$host = strtolower( (string) $parts['host'] );
		$path = isset( $parts['path'] ) ? (string) $parts['path'] : '';

		// Aparat allowlist: aparat.com / www.aparat.com.
		if ( in_array( $host, array( 'aparat.com', 'www.aparat.com' ), true ) ) {
			if ( preg_match( '#^/v/([a-zA-Z0-9_-]{3,32})/?$#', $path, $matches ) ) {
				return 'https://www.aparat.com/video/video/embed/videohash/' . $matches[1] . '/?t=0';
			}
			if ( preg_match( '#^/video/video/embed/videohash/([a-zA-Z0-9_-]{3,32})(?:/.*)?$#', $path, $matches ) ) {
				return 'https://www.aparat.com/video/video/embed/videohash/' . $matches[1] . '/?t=0';
			}
			return '';
		}

		// YouTube short link allowlist: youtu.be.
		if ( 'youtu.be' === $host ) {
			if ( preg_match( '#^/([a-zA-Z0-9_-]{6,20})/?$#', $path, $matches ) ) {
				return 'https://www.youtube-nocookie.com/embed/' . $matches[1];
			}
			return '';
		}

		// YouTube standard/nocookie allowlist.
		if ( in_array( $host, array( 'youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com' ), true ) ) {
			if ( preg_match( '#^/embed/([a-zA-Z0-9_-]{6,20})/?$#', $path, $matches ) ) {
				return 'https://www.youtube-nocookie.com/embed/' . $matches[1];
			}
			if ( '/watch' === $path && ! empty( $parts['query'] ) ) {
				parse_str( (string) $parts['query'], $query_vars );
				if ( ! empty( $query_vars['v'] ) && is_string( $query_vars['v'] ) && preg_match( '/^[a-zA-Z0-9_-]{6,20}$/', $query_vars['v'] ) ) {
					return 'https://www.youtube-nocookie.com/embed/' . $query_vars['v'];
				}
			}
			if ( preg_match( '#^/shorts/([a-zA-Z0-9_-]{6,20})/?$#', $path, $matches ) ) {
				return 'https://www.youtube-nocookie.com/embed/' . $matches[1];
			}
			return '';
		}

		return '';
	}

	/**
	 * Verify whether a URL is a canonical trusted embed URL.
	 *
	 * @param string $url URL to check.
	 * @return bool
	 */
	public static function is_trusted_video_embed_url( $url ) {
		$canonical = self::get_video_embed_url( $url );
		return '' !== $canonical && $canonical === trim( (string) $url );
	}
}
