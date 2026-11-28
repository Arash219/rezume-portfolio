<?php
/**
 * Codestar Framework Theme Options (preserves all existing `options` keys
 * and adds controls for Refined Deep Glass 2.0, GSAP, Availability, Metrics, Process & Experience).
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'CSF' ) ) {

	$prefix = 'options';

	CSF::createOptions(
		$prefix,
		array(
			'menu_title'      => 'تنظیمات قالب',
			'menu_slug'       => 'theme_option_hero',
			'framework_title' => 'تنظیمات قالب رزومه',
			'footer_text'     => 'توسعه داده شده توسط آرش هلاله',
		)
	);

	// 1. Profile & Hero Section.
	CSF::createSection(
		$prefix,
		array(
			'id'    => 'common_hero',
			'title' => 'تنظیمات پروفایل و هیرو',
		)
	);

	CSF::createSection(
		$prefix,
		array(
			'title'  => 'بیوگرافی و وضعیت همکاری',
			'parent' => 'common_hero',
			'fields' => array(
				array(
					'id'      => 'availability_status',
					'type'    => 'select',
					'title'   => 'وضعیت پذیرش پروژه (Availability Badge)',
					'options' => array(
						'available' => 'آماده همکاری در پروژه‌های جدید (سبز)',
						'limited'   => 'ظرفیت محدود (نارنجی)',
						'busy'      => 'مشغول پروژه فعلی (قرمز)',
						'hidden'    => 'عدم نمایش',
					),
					'default' => 'available',
				),
				array(
					'id'    => 'availability_text',
					'type'  => 'text',
					'title' => 'متن سفارشی وضعیت همکاری (فارسی - اختیاری)',
					'desc'  => 'در صورت خالی بودن، متن پیش‌فرض متناسب با وضعیت نمایش داده می‌شود.',
				),
				array(
					'id'    => 'availability_text_en',
					'type'  => 'text',
					'title' => 'متن سفارشی وضعیت همکاری (انگلیسی - اختیاری)',
				),
				array(
					'id'      => 'hero_subtitle',
					'type'    => 'text',
					'title'   => 'زیرعنوان هیرو (فارسی)',
					'default' => 'طراح رابط کاربری (UI/UX) و توسعه‌دهنده وب',
				),
				array(
					'id'      => 'hero_subtitle_en',
					'type'    => 'text',
					'title'   => 'زیرعنوان هیرو (انگلیسی)',
					'default' => 'Senior UI/UX & Web Developer',
				),
				array(
					'id'      => 'my-bio',
					'type'    => 'textarea',
					'title'   => 'متن بیوگرافی (فارسی)',
					'default' => '',
				),
				array(
					'id'      => 'my-bio_en',
					'type'    => 'textarea',
					'title'   => 'متن بیوگرافی (انگلیسی)',
					'default' => '',
				),
				array(
					'id'      => 'hero_badges',
					'type'    => 'group',
					'title'   => 'بج‌های شناور اطراف عکس پروفایل (حداکثر ۳ مورد)',
					'desc'    => 'چیپ‌های شیشه‌ای ظریف کنار قاب پروفایل (مانند +۵ سال تجربه، UI/UX Design و...).',
					'fields'  => array(
						array(
							'id'    => 'label',
							'type'  => 'text',
							'title' => 'عنوان (فارسی)',
						),
						array(
							'id'    => 'label_en',
							'type'  => 'text',
							'title' => 'عنوان (انگلیسی)',
						),
					),
					'default' => array(
						array(
							'label'    => '۵+ سال تجربه',
							'label_en' => '5+ Years Exp.',
						),
						array(
							'label'    => 'UI/UX Design',
							'label_en' => 'UI/UX Design',
						),
						array(
							'label'    => 'WordPress & Front-End',
							'label_en' => 'WordPress & Front-End',
						),
					),
				),
			),
		)
	);

	CSF::createSection(
		$prefix,
		array(
			'title'  => 'لینک دانلود رزومه',
			'parent' => 'common_hero',
			'fields' => array(
				array(
					'id'      => 'my_file_upload',
					'type'    => 'upload',
					'title'   => 'فایل رزومه',
					'preview' => true,
					'desc'    => 'فایل رزومه را آپلود کنید (PDF، PNG، JPG، WebP).',
				),
			),
		)
	);

	CSF::createSection(
		$prefix,
		array(
			'title'  => 'عکس پروفایل',
			'parent' => 'common_hero',
			'fields' => array(
				array(
					'id'      => 'my_pic_upload',
					'type'    => 'media',
					'title'   => 'عکس پروفایل',
					'library' => 'image',
					'desc'    => 'عکس پرتره استودیویی با نسبت ۴:۵ پیشنهاد می‌شود.',
				),
				array(
					'id'      => 'profile_pic_position',
					'type'    => 'select',
					'title'   => 'چیدمان عکس پروفایل در هیرو',
					'options' => array(
						'side'        => 'کنار متن در قاب شیشه‌ای (پیشنهادی — Deep Glass 2.0)',
						'below_title' => 'زیر عنوان اصلی',
					),
					'default' => 'side',
				),
			),
		)
	);

	// 2. Site Appearance & Motion.
	CSF::createSection(
		$prefix,
		array(
			'id'     => 'site_appearance',
			'title'  => 'تنظیمات ظاهری و انیمیشن GSAP',
			'fields' => array(
				array(
					'id'      => 'enable_gsap_animations',
					'type'    => 'switcher',
					'title'   => 'فعال‌سازی انیمیشن‌های GSAP و ScrollTrigger',
					'desc'    => 'در صورت غیرفعال‌سازی، تمام بخش‌ها بدون انیمیشن و به‌صورت کاملاً ایستا نمایش داده می‌شوند.',
					'default' => true,
				),
				array(
					'id'      => 'header_logo',
					'type'    => 'media',
					'title'   => 'لوگوی هدر (عکس)',
					'library' => 'image',
				),
				array(
					'id'      => 'header_title',
					'type'    => 'text',
					'title'   => 'متن برند هدر (فارسی)',
					'default' => 'رزومه',
				),
				array(
					'id'      => 'header_title_en',
					'type'    => 'text',
					'title'   => 'متن برند هدر (انگلیسی)',
					'default' => 'Rezume',
				),
				array(
					'id'    => 'header_link',
					'type'  => 'text',
					'title' => 'لینک برند / لوگو',
				),
				array(
					'id'      => 'site_favicon',
					'type'    => 'media',
					'title'   => 'فاویکون',
					'library' => 'image',
				),
				array(
					'id'      => 'site_bg_image',
					'type'    => 'media',
					'title'   => 'تصویر پس‌زمینه سایت (اختیاری)',
					'library' => 'image',
				),
				array(
					'id'      => 'site_bg_overlay',
					'type'    => 'slider',
					'title'   => 'تیرگی لایه روی پس‌زمینه',
					'unit'    => '%',
					'min'     => 0,
					'max'     => 90,
					'step'    => 5,
					'default' => 70,
				),
				array(
					'id'      => 'projects_cols_mobile',
					'type'    => 'spinner',
					'title'   => 'تعداد ستون پروژه‌ها (موبایل)',
					'min'     => 1,
					'max'     => 4,
					'step'    => 1,
					'default' => 1,
				),
				array(
					'id'      => 'projects_cols_laptop',
					'type'    => 'spinner',
					'title'   => 'تعداد ستون پروژه‌ها (لپ‌تاپ)',
					'min'     => 1,
					'max'     => 4,
					'step'    => 1,
					'default' => 2,
				),
				array(
					'id'      => 'projects_cols_desktop',
					'type'    => 'spinner',
					'title'   => 'تعداد ستون پروژه‌ها (دسکتاپ)',
					'min'     => 1,
					'max'     => 4,
					'step'    => 1,
					'default' => 3,
				),
			),
		)
	);

	// 3. Metrics & Collaboration Process.
	CSF::createSection(
		$prefix,
		array(
			'id'     => 'metrics_process_section',
			'title'  => 'آمار کلیدی و فرآیند همکاری',
			'fields' => array(
				array(
					'id'      => 'metrics_items',
					'type'    => 'group',
					'title'   => 'شاخص‌های عددی (شمارنده متحرک GSAP)',
					'fields'  => array(
						array(
							'id'    => 'number',
							'type'  => 'text',
							'title' => 'عدد (مثلاً 30)',
						),
						array(
							'id'      => 'suffix',
							'type'    => 'text',
							'title'   => 'پسوند (مثلاً + یا %)',
							'default' => '+',
						),
						array(
							'id'    => 'label',
							'type'  => 'text',
							'title' => 'عنوان (فارسی)',
						),
						array(
							'id'    => 'label_en',
							'type'  => 'text',
							'title' => 'عنوان (انگلیسی)',
						),
					),
					'default' => array(
						array(
							'number'   => '5',
							'suffix'   => '+',
							'label'    => 'سال تجربه تخصصی',
							'label_en' => 'Years Experience',
						),
						array(
							'number'   => '30',
							'suffix'   => '+',
							'label'    => 'پروژه موفق تحویلی',
							'label_en' => 'Projects Delivered',
						),
						array(
							'number'   => '98',
							'suffix'   => '%',
							'label'    => 'رضایت کارفرمایان',
							'label_en' => 'Client Satisfaction',
						),
						array(
							'number'   => '100',
							'suffix'   => '%',
							'label'    => 'کدنویسی استاندارد و سریع',
							'label_en' => 'Clean & Fast Code',
						),
					),
				),
				array(
					'id'      => 'process_title',
					'type'    => 'text',
					'title'   => 'عنوان بخش فرآیند همکاری (فارسی)',
					'default' => 'فرآیند انجام پروژه',
				),
				array(
					'id'      => 'process_title_en',
					'type'    => 'text',
					'title'   => 'عنوان بخش فرآیند همکاری (انگلیسی)',
					'default' => 'How We Work Together',
				),
				array(
					'id'     => 'process_steps',
					'type'   => 'group',
					'title'  => 'مراحل همکاری (۴ مرحله پیشنهادی)',
					'fields' => array(
						array(
							'id'    => 'title',
							'type'  => 'text',
							'title' => 'عنوان مرحله (فارسی)',
						),
						array(
							'id'    => 'title_en',
							'type'  => 'text',
							'title' => 'عنوان مرحله (انگلیسی)',
						),
						array(
							'id'    => 'desc',
							'type'  => 'textarea',
							'title' => 'توضیح (فارسی)',
						),
						array(
							'id'    => 'desc_en',
							'type'  => 'textarea',
							'title' => 'توضیح (انگلیسی)',
						),
					),
				),
			),
		)
	);

	// 4. Featured Project.
	CSF::createSection(
		$prefix,
		array(
			'id'     => 'featured_project_section',
			'title'  => 'پروژه شاخص',
			'fields' => array(
				array(
					'id'          => 'featured_project_id',
					'type'        => 'select',
					'title'       => 'انتخاب پروژه شاخص',
					'placeholder' => 'یک پروژه انتخاب کنید',
					'options'     => 'posts',
					'query_args'  => array(
						'post_type'      => 'project',
						'posts_per_page' => 50,
					),
				),
				array(
					'id'      => 'featured_project_image',
					'type'    => 'media',
					'title'   => 'تصویر اختصاصی پروژه شاخص',
					'library' => 'image',
				),
				array(
					'id'    => 'featured_project_role',
					'type'  => 'text',
					'title' => 'نقش در پروژه (فارسی)',
				),
				array(
					'id'    => 'featured_project_role_en',
					'type'  => 'text',
					'title' => 'نقش در پروژه (انگلیسی)',
				),
				array(
					'id'    => 'featured_case_study_url',
					'type'  => 'text',
					'title' => 'لینک مطالعه موردی (اختیاری — خالی = لینک صفحه پروژه)',
				),
			),
		)
	);

	// 5. Skills & Experience Timeline.
	CSF::createSection(
		$prefix,
		array(
			'id'     => 'skills_section',
			'title'  => 'مهارت‌ها و سوابق کاری',
			'fields' => array(
				array(
					'id'      => 'skills_cols_mobile',
					'type'    => 'spinner',
					'title'   => 'تعداد ستون مهارت‌ها (موبایل)',
					'min'     => 1,
					'max'     => 6,
					'step'    => 1,
					'default' => 2,
				),
				array(
					'id'      => 'skills_cols_laptop',
					'type'    => 'spinner',
					'title'   => 'تعداد ستون مهارت‌ها (لپ‌تاپ)',
					'min'     => 1,
					'max'     => 6,
					'step'    => 1,
					'default' => 4,
				),
				array(
					'id'      => 'skills_cols_desktop',
					'type'    => 'spinner',
					'title'   => 'تعداد ستون مهارت‌ها (دسکتاپ)',
					'min'     => 1,
					'max'     => 6,
					'step'    => 1,
					'default' => 4,
				),
				array(
					'id'      => 'skills_list',
					'type'    => 'group',
					'title'   => 'لیست مهارت‌ها',
					'fields'  => array(
						array(
							'id'    => 'skill_name',
							'type'  => 'text',
							'title' => 'نام مهارت',
						),
						array(
							'id'    => 'skill_name_en',
							'type'  => 'text',
							'title' => 'نام مهارت (انگلیسی)',
						),
						array(
							'id'      => 'skill_category',
							'type'    => 'select',
							'title'   => 'دسته‌بندی مهارت',
							'options' => array(
								'frontend'  => 'فرانت‌اند و انیمیشن',
								'wordpress' => 'وردپرس و بک‌اند',
								'design'    => 'طراحی UI/UX',
								'tools'     => 'ابزارها و بهینه‌سازی',
							),
							'default' => 'frontend',
						),
						array(
							'id'      => 'skill_icon',
							'type'    => 'media',
							'title'   => 'آیکون مهارت',
							'library' => 'image',
						),
					),
					'default' => array(
						array( 'skill_name' => 'HTML', 'skill_category' => 'frontend' ),
						array( 'skill_name' => 'CSS', 'skill_category' => 'frontend' ),
						array( 'skill_name' => 'Tailwind CSS', 'skill_category' => 'frontend' ),
						array( 'skill_name' => 'GSAP', 'skill_category' => 'frontend' ),
						array( 'skill_name' => 'WordPress', 'skill_category' => 'wordpress' ),
						array( 'skill_name' => 'PHP', 'skill_category' => 'wordpress' ),
						array( 'skill_name' => 'JavaScript', 'skill_category' => 'frontend' ),
						array( 'skill_name' => 'Figma', 'skill_category' => 'design' ),
					),
				),
				array(
					'id'      => 'experience_title',
					'type'    => 'text',
					'title'   => 'عنوان تایم‌لاین سوابق (فارسی)',
					'default' => 'مسیر حرفه‌ای و تجربه‌ها',
				),
				array(
					'id'      => 'experience_title_en',
					'type'    => 'text',
					'title'   => 'عنوان تایم‌لاین سوابق (انگلیسی)',
					'default' => 'Experience & Journey',
				),
				array(
					'id'     => 'experience_items',
					'type'   => 'group',
					'title'  => 'سوابق کاری و تحصیلی (اختیاری)',
					'desc'   => 'در صورت افزودن، به‌صورت خط زمانی شیشه‌ای زیر بخش مهارت‌ها نمایش داده می‌شود.',
					'fields' => array(
						array(
							'id'    => 'period',
							'type'  => 'text',
							'title' => 'بازه زمانی (فارسی - مثلاً ۱۴۰۱ تا اکنون)',
						),
						array(
							'id'    => 'period_en',
							'type'  => 'text',
							'title' => 'بازه زمانی (انگلیسی - e.g. 2022 – Present)',
						),
						array(
							'id'    => 'role',
							'type'  => 'text',
							'title' => 'سمت / عنوان (فارسی)',
						),
						array(
							'id'    => 'role_en',
							'type'  => 'text',
							'title' => 'سمت / عنوان (انگلیسی)',
						),
						array(
							'id'    => 'company',
							'type'  => 'text',
							'title' => 'شرکت / همکاری (فارسی)',
						),
						array(
							'id'    => 'company_en',
							'type'  => 'text',
							'title' => 'شرکت / همکاری (انگلیسی)',
						),
						array(
							'id'    => 'summary',
							'type'  => 'textarea',
							'title' => 'خلاصه دستاورد (فارسی)',
						),
						array(
							'id'    => 'summary_en',
							'type'  => 'textarea',
							'title' => 'خلاصه دستاورد (انگلیسی)',
						),
					),
				),
			),
		)
	);

	// 6. Why Me Section.
	CSF::createSection(
		$prefix,
		array(
			'id'     => 'whyme_section',
			'title'  => 'چرا من رو انتخاب کنید؟',
			'fields' => array(
				array(
					'id'      => 'whyme_title',
					'type'    => 'text',
					'title'   => 'عنوان بخش (فارسی)',
					'default' => 'چرا همکاری با من؟',
				),
				array(
					'id'      => 'whyme_title_en',
					'type'    => 'text',
					'title'   => 'عنوان بخش (انگلیسی)',
					'default' => 'Why Work With Me?',
				),
				array(
					'id'      => 'whyme_cols_mobile',
					'type'    => 'spinner',
					'title'   => 'تعداد ستون (موبایل)',
					'min'     => 1,
					'max'     => 4,
					'step'    => 1,
					'default' => 1,
				),
				array(
					'id'      => 'whyme_cols_laptop',
					'type'    => 'spinner',
					'title'   => 'تعداد ستون (لپ‌تاپ)',
					'min'     => 1,
					'max'     => 4,
					'step'    => 1,
					'default' => 2,
				),
				array(
					'id'      => 'whyme_cols_desktop',
					'type'    => 'spinner',
					'title'   => 'تعداد ستون (دسکتاپ)',
					'min'     => 1,
					'max'     => 4,
					'step'    => 1,
					'default' => 4,
				),
				array(
					'id'      => 'whyme_items',
					'type'    => 'group',
					'title'   => 'آیتم‌ها',
					'fields'  => array(
						array(
							'id'    => 'title',
							'type'  => 'text',
							'title' => 'عنوان',
						),
						array(
							'id'    => 'title_en',
							'type'  => 'text',
							'title' => 'عنوان (انگلیسی)',
						),
						array(
							'id'    => 'description',
							'type'  => 'textarea',
							'title' => 'توضیح',
						),
						array(
							'id'    => 'description_en',
							'type'  => 'textarea',
							'title' => 'توضیح (انگلیسی)',
						),
						array(
							'id'      => 'image',
							'type'    => 'media',
							'title'   => 'تصویر',
							'library' => 'image',
						),
					),
					'default' => array(
						array(
							'title'          => 'کمال‌گرا و جزئی‌نگر',
							'title_en'       => 'Detail-Oriented Perfectionist',
							'description'    => 'هیچ بخشی از پروژه برام بی‌اهمیت نیست. حتی کوچک‌ترین جزئیات هم باید درست، تمیز و دقیق باشن.',
							'description_en' => 'No part of a project is unimportant to me. Even the smallest details must be clean and precise.',
						),
						array(
							'title'          => 'روحیه تیمی و هم‌راستا با اهداف',
							'title_en'       => 'Team Player Aligned with Goals',
							'description'    => 'باور دارم بهترین نتایج از همکاری شفاف شکل می‌گیرن؛ همیشه در کنار تیم برای رسیدن به هدف پروژه هستم.',
							'description_en' => 'I believe the best results come from transparent collaboration toward shared business goals.',
						),
						array(
							'title'          => 'ارتباط‌گرا و شفاف',
							'title_en'       => 'Clear Communicator',
							'description'    => 'درک دقیق نیاز کارفرما و انتقال شفاف پیشرفت پروژه در هر مرحله، چه به زبان ساده و چه فنی.',
							'description_en' => 'Clear communication of ideas, progress, and technical trade-offs at every stage.',
						),
						array(
							'title'          => 'پرتلاش و به‌روز',
							'title_en'       => 'Always Moving Forward',
							'description'    => 'تمرکز بر تکنولوژی‌های مدرن، سرعت بالا، امنیت و استانداردهایی که سایت شما را یک سر و گردن بالاتر نگه می‌دارد.',
							'description_en' => 'Focused on modern standards, speed, security, and craft that sets your product apart.',
						),
					),
				),
			),
		)
	);

	// 7. Social Media.
	CSF::createSection(
		$prefix,
		array(
			'id'     => 'socialMedia',
			'title'  => 'شبکه‌های اجتماعی',
			'fields' => array(
				array(
					'id'      => 'social_linkedin',
					'type'    => 'text',
					'title'   => 'LinkedIn',
					'default' => 'https://www.linkedin.com/in/arashhelaleh',
				),
				array(
					'id'      => 'social_github',
					'type'    => 'text',
					'title'   => 'GitHub',
					'default' => '',
				),
				array(
					'id'      => 'social_whatsapp',
					'type'    => 'text',
					'title'   => 'WhatsApp',
					'default' => '',
				),
				array(
					'id'      => 'social_telegram',
					'type'    => 'text',
					'title'   => 'Telegram',
					'default' => '',
				),
				array(
					'id'      => 'social_email',
					'type'    => 'text',
					'title'   => 'Email',
					'default' => '',
				),
				array(
					'id'      => 'social_call',
					'type'    => 'text',
					'title'   => 'شماره تماس مستقیم',
					'default' => '',
				),
			),
		)
	);

	// 8. Footer.
	CSF::createSection(
		$prefix,
		array(
			'id'     => 'footer_section',
			'title'  => 'فوتر و راه‌های ارتباطی',
			'fields' => array(
				array(
					'id'      => 'footer_contact_title',
					'type'    => 'text',
					'title'   => 'عنوان بلوک راه‌های ارتباطی',
					'default' => 'راه‌های ارتباطی',
				),
				array(
					'id'      => 'footer_contact_title_en',
					'type'    => 'text',
					'title'   => 'عنوان بلوک راه‌های ارتباطی (انگلیسی)',
					'default' => 'Get in Touch',
				),
				array(
					'id'      => 'contact_phone',
					'type'    => 'text',
					'title'   => 'تلفن',
					'default' => '09338032866',
				),
				array(
					'id'      => 'contact_email',
					'type'    => 'text',
					'title'   => 'ایمیل نمایشی',
					'default' => 'arash.helaleh21@gmail.com',
				),
				array(
					'id'      => 'contact_address',
					'type'    => 'text',
					'title'   => 'آدرس (فارسی)',
					'default' => 'خوزستان - اهواز',
				),
				array(
					'id'      => 'contact_address_en',
					'type'    => 'text',
					'title'   => 'آدرس (انگلیسی)',
					'default' => 'Ahvaz, Iran',
				),
			),
		)
	);

	// 9. Contact Form Settings.
	CSF::createSection(
		$prefix,
		array(
			'id'    => 'contact_section',
			'title' => 'فرم تماس و صندوق ورودی',
		)
	);

	CSF::createSection(
		$prefix,
		array(
			'title'  => 'تنظیمات فرم',
			'parent' => 'contact_section',
			'fields' => array(
				array(
					'id'    => 'contact_recipient_email',
					'type'  => 'text',
					'title' => 'ایمیل دریافت پیام‌ها (اختیاری)',
					'desc'  => 'همیشه به ایمیل مدیر سایت (Settings → General) ایمیل می‌رود. اگر اینجا هم پر کنید، کپی ارسال می‌شود.',
				),
				array(
					'id'      => 'contact_form_title',
					'type'    => 'text',
					'title'   => 'عنوان فرم',
					'default' => 'شروع یک پروژه جدید',
				),
				array(
					'id'      => 'contact_form_title_en',
					'type'    => 'text',
					'title'   => 'عنوان فرم (انگلیسی)',
					'default' => 'Start a Project',
				),
				array(
					'id'      => 'contact_label_name',
					'type'    => 'text',
					'title'   => 'برچسب فیلد نام',
					'default' => 'نام و نام خانوادگی',
				),
				array(
					'id'      => 'contact_label_name_en',
					'type'    => 'text',
					'title'   => 'برچسب فیلد نام (انگلیسی)',
					'default' => 'Full Name',
				),
				array(
					'id'      => 'contact_label_email',
					'type'    => 'text',
					'title'   => 'برچسب فیلد ایمیل',
					'default' => 'ایمیل',
				),
				array(
					'id'      => 'contact_label_email_en',
					'type'    => 'text',
					'title'   => 'برچسب فیلد ایمیل (انگلیسی)',
					'default' => 'Email Address',
				),
				array(
					'id'      => 'contact_label_subject',
					'type'    => 'text',
					'title'   => 'برچسب فیلد موضوع',
					'default' => 'موضوع پیام',
				),
				array(
					'id'      => 'contact_label_subject_en',
					'type'    => 'text',
					'title'   => 'برچسب فیلد موضوع (انگلیسی)',
					'default' => 'Subject',
				),
				array(
					'id'      => 'contact_label_message',
					'type'    => 'text',
					'title'   => 'برچسب فیلد پیام',
					'default' => 'توضیحات پروژه یا پیام شما',
				),
				array(
					'id'      => 'contact_label_message_en',
					'type'    => 'text',
					'title'   => 'برچسب فیلد پیام (انگلیسی)',
					'default' => 'Tell me about your project',
				),
				array(
					'id'      => 'contact_label_submit',
					'type'    => 'text',
					'title'   => 'متن دکمه ارسال',
					'default' => 'ارسال درخواست',
				),
				array(
					'id'      => 'contact_label_submit_en',
					'type'    => 'text',
					'title'   => 'متن دکمه ارسال (انگلیسی)',
					'default' => 'Send Inquiry',
				),
				array(
					'id'      => 'contact_success_msg',
					'type'    => 'text',
					'title'   => 'پیام موفقیت',
					'default' => 'درخواست شما با موفقیت ثبت شد. به‌زودی با شما تماس می‌گیرم.',
				),
				array(
					'id'      => 'contact_success_msg_en',
					'type'    => 'text',
					'title'   => 'پیام موفقیت (انگلیسی)',
					'default' => 'Your inquiry was sent successfully. I will get back to you soon.',
				),
			),
		)
	);
}
