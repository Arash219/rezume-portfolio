<?php
/**
 * Smart Project Inquiry / Contact form with anti-spam, rate limiting, and WCAG a11y.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Available inquiry project types (bilingual).
 *
 * @return array<string, string>
 */
function rezume_get_inquiry_project_types() {
	return array(
		'website'   => rezume_t( 'طراحی سایت اختصاصی', 'Custom Website' ),
		'wordpress' => rezume_t( 'وردپرس و قالب اختصاصی', 'WordPress / Custom Theme' ),
		'uiux'      => rezume_t( 'طراحی رابط کاربری UI/UX', 'UI/UX Design' ),
		'optimize'  => rezume_t( 'بهینه‌سازی سرعت و سئو', 'Speed & SEO Optimization' ),
		'consult'   => rezume_t( 'مشاوره یا همکاری تیمی', 'Consulting / Collaboration' ),
	);
}

/**
 * Available optional budget/timeline presets.
 *
 * @return array<string, string>
 */
function rezume_get_inquiry_budgets() {
	return array(
		''         => rezume_t( 'انتخاب بازه بودجه / زمان (اختیاری)', 'Select budget / timeline (optional)' ),
		'small'    => rezume_t( 'پروژه کوچک / سریع (۱ تا ۲ هفته)', 'Quick / Small Scope (1–2 weeks)' ),
		'medium'   => rezume_t( 'سایت شرکتی یا فروشگاهی (۳ تا ۶ هفته)', 'Business / Storefront (3–6 weeks)' ),
		'custom'   => rezume_t( 'محصول اختصاصی / طولانی‌مدت', 'Custom Product / Long-Term' ),
		'undecided'=> rezume_t( 'نیاز به مشاوره و برآورد دارم', 'Need consultation & estimate' ),
	);
}

/**
 * Render accessible smart inquiry contact form.
 */
function rezume_render_contact_form() {
	$title         = rezume_opt( 'contact_form_title', rezume_t( 'شروع یک پروژه جدید', 'Start a Project' ) );
	$label_name    = rezume_opt( 'contact_label_name', rezume_t( 'نام و نام خانوادگی', 'Full Name' ) );
	$label_email   = rezume_opt( 'contact_label_email', rezume_t( 'ایمیل', 'Email Address' ) );
	$label_subj    = rezume_opt( 'contact_label_subject', rezume_t( 'موضوع پیام', 'Subject' ) );
	$label_msg     = rezume_opt( 'contact_label_message', rezume_t( 'توضیحات پروژه یا پیام شما', 'Tell me about your project' ) );
	$label_submit  = rezume_opt( 'contact_label_submit', rezume_t( 'ارسال درخواست', 'Send Inquiry' ) );
	$project_types = rezume_get_inquiry_project_types();
	$budgets       = rezume_get_inquiry_budgets();
	$rendered_at   = time();
	?>
	<div class="w-full" data-gsap-reveal>
		<div class="mb-6 flex flex-col gap-2 text-start">
			<span class="text-xs font-semibold tracking-wider text-bn-soft uppercase"><?php echo esc_html( rezume_t( 'فرم هوشمند سفارش و مشاوره', 'Smart Project Inquiry' ) ); ?></span>
			<h2 class="text-2xl font-bold text-white sm:text-3xl"><?php echo esc_html( $title ); ?></h2>
		</div>

		<form class="rezume-contact-form glass-surface flex flex-col gap-5 p-5 sm:p-7" novalidate>
			<input type="hidden" name="rendered_at" value="<?php echo esc_attr( (string) $rendered_at ); ?>">
			<div class="sr-only" aria-hidden="true">
				<label for="rezume_website_url">Website</label>
				<input type="text" id="rezume_website_url" name="website_url" tabindex="-1" autocomplete="off">
			</div>

			<fieldset class="relative z-[1] flex flex-col gap-2.5 border-0 p-0">
				<legend class="mb-1 text-xs font-medium text-white/75 sm:text-sm">
					<?php echo esc_html( rezume_t( 'به چه خدمتی نیاز دارید؟', 'What do you need help with?' ) ); ?>
				</legend>
				<div class="flex flex-wrap gap-2">
					<?php foreach ( $project_types as $slug => $label ) : ?>
						<label class="rezume-chip-label cursor-pointer">
							<input type="radio" name="project_type" value="<?php echo esc_attr( $slug ); ?>" class="peer sr-only">
							<span class="inline-flex items-center rounded-full border border-white/12 bg-white/[0.04] px-3.5 py-2 text-xs font-medium text-white/75 transition-colors hover:border-bn/50 hover:text-white peer-checked:border-bn peer-checked:bg-bn/25 peer-checked:text-white peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-bn">
								<?php echo esc_html( $label ); ?>
							</span>
						</label>
					<?php endforeach; ?>
				</div>
			</fieldset>

			<div class="relative z-[1] grid grid-cols-1 gap-4 sm:grid-cols-2">
				<div class="flex flex-col gap-1.5 text-start">
					<label for="rezume-contact-name" class="text-xs font-medium text-white/75">
						<?php echo esc_html( $label_name ); ?> <span class="text-bn" aria-hidden="true">*</span>
					</label>
					<input
						id="rezume-contact-name"
						type="text"
						name="name"
						required
						maxlength="100"
						autocomplete="name"
						placeholder="<?php echo esc_attr( $label_name ); ?>"
						class="rezume-input"
					>
				</div>
				<div class="flex flex-col gap-1.5 text-start">
					<label for="rezume-contact-email" class="text-xs font-medium text-white/75">
						<?php echo esc_html( $label_email ); ?> <span class="text-bn" aria-hidden="true">*</span>
					</label>
					<input
						id="rezume-contact-email"
						type="email"
						name="email"
						required
						maxlength="150"
						autocomplete="email"
						inputmode="email"
						dir="ltr"
						placeholder="name@example.com"
						class="rezume-input text-start"
					>
				</div>
			</div>

			<div class="relative z-[1] grid grid-cols-1 gap-4 sm:grid-cols-2">
				<div class="flex flex-col gap-1.5 text-start">
					<label for="rezume-contact-subject" class="text-xs font-medium text-white/75">
						<?php echo esc_html( $label_subj ); ?>
					</label>
					<input
						id="rezume-contact-subject"
						type="text"
						name="subject"
						maxlength="150"
						placeholder="<?php echo esc_attr( $label_subj ); ?>"
						class="rezume-input"
					>
				</div>
				<div class="flex flex-col gap-1.5 text-start">
					<label for="rezume-contact-budget" class="text-xs font-medium text-white/75">
						<?php echo esc_html( rezume_t( 'مقیاس و زمان‌بندی', 'Scope & Timeline' ) ); ?>
					</label>
					<select id="rezume-contact-budget" name="budget" class="rezume-input rezume-select">
						<?php foreach ( $budgets as $b_key => $b_label ) : ?>
							<option value="<?php echo esc_attr( $b_key ); ?>"><?php echo esc_html( $b_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="relative z-[1] flex flex-col gap-1.5 text-start">
				<label for="rezume-contact-message" class="text-xs font-medium text-white/75">
					<?php echo esc_html( $label_msg ); ?> <span class="text-bn" aria-hidden="true">*</span>
				</label>
				<textarea
					id="rezume-contact-message"
					name="message"
					rows="4"
					required
					maxlength="3000"
					placeholder="<?php echo esc_attr( $label_msg ); ?>"
					class="rezume-input resize-y"
				></textarea>
			</div>

			<div id="rezume-contact-status" class="rezume-form-status relative z-[1] hidden rounded-xl border px-4 py-3 text-sm" role="status" aria-live="polite"></div>

			<div class="relative z-[1] flex flex-wrap items-center justify-between gap-3 pt-1">
				<button
					type="submit"
					data-magnetic
					class="rezume-form-submit rezume-btn-primary"
				>
					<span class="rezume-form-submit-text"><?php echo esc_html( $label_submit ); ?></span>
					<?php rezume_icon( 'paper-plane', 'h-4 w-4' ); ?>
				</button>
				<span class="text-xs text-white/45">
					<?php echo esc_html( rezume_t( 'پاسخ‌گویی معمولاً زیر ۲۴ ساعت', 'Usually responds within 24h' ) ); ?>
				</span>
			</div>
		</form>
	</div>
	<?php
}

/**
 * Rate-limit key derived from hashed client IP.
 *
 * @return string
 */
function rezume_get_contact_rate_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	return 'rezume_msg_rl_' . substr( wp_hash( $ip ), 0, 20 );
}

/**
 * AJAX handler for contact/project inquiry submissions.
 */
function rezume_handle_contact_message() {
	check_ajax_referer( 'rezume_contact', 'nonce' );

	// 1. Honeypot trap — silently pretend success to bots.
	$honeypot = isset( $_POST['website_url'] ) ? trim( (string) wp_unslash( $_POST['website_url'] ) ) : '';
	if ( '' !== $honeypot ) {
		wp_send_json_success(
			array(
				'message' => rezume_t( 'پیام شما ثبت شد.', 'Your message has been received.' ),
			)
		);
	}

	// 2. Minimum form fill duration (blocks instant bot POSTs).
	$rendered_at = isset( $_POST['rendered_at'] ) ? absint( wp_unslash( $_POST['rendered_at'] ) ) : 0;
	if ( $rendered_at > 0 && ( time() - $rendered_at ) < 2 ) {
		wp_send_json_error(
			array(
				'message' => rezume_t( 'لطفاً چند ثانیه صبر کرده و دوباره ارسال کنید.', 'Please wait a moment before submitting.' ),
			),
			429
		);
	}

	// 3. IP-based transient rate limit (max 5 submissions per 15 minutes).
	$rate_key = rezume_get_contact_rate_key();
	$attempts = (int) get_transient( $rate_key );
	if ( $attempts >= 5 ) {
		wp_send_json_error(
			array(
				'message' => rezume_t( 'تعداد درخواست‌های شما بیش از حد مجاز است. لطفاً ۱۵ دقیقه دیگر تلاش کنید.', 'Too many submissions. Please try again in 15 minutes.' ),
			),
			429
		);
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	$name    = mb_substr( trim( $name ), 0, 100 );
	$subject = mb_substr( trim( $subject ), 0, 150 );
	$message = mb_substr( trim( $message ), 0, 3000 );

	$types_map   = rezume_get_inquiry_project_types();
	$budgets_map = rezume_get_inquiry_budgets();

	$ptype_key  = isset( $_POST['project_type'] ) ? sanitize_key( wp_unslash( $_POST['project_type'] ) ) : '';
	$budget_key = isset( $_POST['budget'] ) ? sanitize_key( wp_unslash( $_POST['budget'] ) ) : '';

	$project_type_label = isset( $types_map[ $ptype_key ] ) ? $types_map[ $ptype_key ] : '';
	$budget_label       = ( '' !== $budget_key && isset( $budgets_map[ $budget_key ] ) ) ? $budgets_map[ $budget_key ] : '';

	if ( '' === $name || '' === $message || ! is_email( $email ) ) {
		wp_send_json_error(
			array(
				'message' => rezume_t( 'لطفاً نام، ایمیل معتبر و متن پیام را کامل وارد کنید.', 'Please enter your name, a valid email, and a message.' ),
			),
			400
		);
	}

	set_transient( $rate_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );

	$post_title = $subject ? $subject : ( $project_type_label ? $project_type_label . ' — ' . $name : rezume_t( 'پیام از ', 'Message from ' ) . $name );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'message',
			'post_status' => 'publish',
			'post_title'  => $post_title,
		)
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_send_json_error(
			array(
				'message' => rezume_t( 'خطا در ذخیره پیام. لطفاً دوباره تلاش کنید.', 'Could not save your message. Please try again.' ),
			),
			500
		);
	}

	update_post_meta( $post_id, '_rezume_name', $name );
	update_post_meta( $post_id, '_rezume_email', $email );
	update_post_meta( $post_id, '_rezume_subject', $subject );
	update_post_meta( $post_id, '_rezume_project_type', $project_type_label );
	update_post_meta( $post_id, '_rezume_budget', $budget_label );
	update_post_meta( $post_id, '_rezume_message', $message );
	update_post_meta( $post_id, '_rezume_unread', '1' );

	rezume_notify_admin_new_message( $post_id, $name, $email, $subject, $message, $post_title, $project_type_label, $budget_label );

	$success = rezume_opt(
		'contact_success_msg',
		rezume_t( 'درخواست شما با موفقیت ثبت شد. به‌زودی با شما تماس می‌گیرم.', 'Your inquiry was sent successfully. I will get back to you soon.' )
	);

	wp_send_json_success( array( 'message' => $success ) );
}

/**
 * Send email notification(s) to site admin / configured recipient.
 */
function rezume_notify_admin_new_message( $post_id, $name, $email, $subject, $message, $post_title, $project_type = '', $budget = '' ) {
	$opts       = rezume_get_theme_options();
	$admin      = get_option( 'admin_email' );
	$custom     = ! empty( $opts['contact_recipient_email'] ) ? sanitize_email( $opts['contact_recipient_email'] ) : '';
	$recipients = array();

	if ( is_email( $admin ) ) {
		$recipients[] = $admin;
	}
	if ( is_email( $custom ) && ! in_array( $custom, $recipients, true ) ) {
		$recipients[] = $custom;
	}

	if ( empty( $recipients ) ) {
		return;
	}

	$site_name  = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$edit_link  = admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' );
	$inbox_link = admin_url( 'edit.php?post_type=message' );
	$subj_line  = $subject ? $subject : $post_title;

	$safe_header_name = preg_replace( '/[\r\n"<>:,;\\\\]+/', ' ', $name );
	$safe_header_name = trim( (string) $safe_header_name );
	$mail_subject     = sprintf( '[%s] پیام جدید از %s', $site_name, $safe_header_name );

	$safe_name    = esc_html( $name );
	$safe_email   = esc_html( $email );
	$safe_subject = esc_html( $subj_line );
	$safe_type    = esc_html( $project_type );
	$safe_budget  = esc_html( $budget );
	$safe_message = nl2br( esc_html( $message ) );

	$html  = '<div dir="rtl" style="font-family:Tahoma,Arial,sans-serif;font-size:14px;line-height:1.8;color:#222;max-width:640px;">';
	$html .= '<p style="margin:0 0 16px;">پیام جدید از فرم سایت <strong>' . esc_html( $site_name ) . '</strong> دریافت شد.</p>';
	$html .= '<table style="border-collapse:collapse;width:100%;margin-bottom:20px;">';
	$html .= '<tr><td style="padding:8px 12px;background:#f5f5f5;width:130px;"><strong>نام</strong></td><td style="padding:8px 12px;border-bottom:1px solid #eee;">' . $safe_name . '</td></tr>';
	$html .= '<tr><td style="padding:8px 12px;background:#f5f5f5;"><strong>ایمیل</strong></td><td style="padding:8px 12px;border-bottom:1px solid #eee;"><a href="mailto:' . esc_attr( $email ) . '">' . $safe_email . '</a></td></tr>';
	if ( $safe_type ) {
		$html .= '<tr><td style="padding:8px 12px;background:#f5f5f5;"><strong>نوع پروژه</strong></td><td style="padding:8px 12px;border-bottom:1px solid #eee;">' . $safe_type . '</td></tr>';
	}
	if ( $safe_budget ) {
		$html .= '<tr><td style="padding:8px 12px;background:#f5f5f5;"><strong>بازه بودجه/زمان</strong></td><td style="padding:8px 12px;border-bottom:1px solid #eee;">' . $safe_budget . '</td></tr>';
	}
	$html .= '<tr><td style="padding:8px 12px;background:#f5f5f5;"><strong>موضوع</strong></td><td style="padding:8px 12px;border-bottom:1px solid #eee;">' . $safe_subject . '</td></tr>';
	$html .= '<tr><td style="padding:8px 12px;background:#f5f5f5;vertical-align:top;"><strong>پیام</strong></td><td style="padding:8px 12px;">' . $safe_message . '</td></tr>';
	$html .= '</table>';
	$html .= '<p style="margin:0 0 10px;"><a href="' . esc_url( $edit_link ) . '" style="display:inline-block;background:#7456ff;color:#fff;text-decoration:none;padding:10px 18px;border-radius:8px;">مشاهده در پنل</a></p>';
	$html .= '<p style="margin:0;color:#666;font-size:12px;"><a href="' . esc_url( $inbox_link ) . '">صندوق ورودی</a></p>';
	$html .= '</div>';

	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'Reply-To: ' . $email,
	);

	foreach ( $recipients as $to ) {
		wp_mail( $to, $mail_subject, $html, $headers );
	}
}
add_action( 'wp_ajax_rezume_send_message', 'rezume_handle_contact_message' );
add_action( 'wp_ajax_nopriv_rezume_send_message', 'rezume_handle_contact_message' );
