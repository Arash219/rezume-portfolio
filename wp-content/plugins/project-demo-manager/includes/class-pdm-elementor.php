<?php
/**
 * Elementor Pro dynamic tags for project fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PDM_Elementor {

	/**
	 * Register hooks when Elementor is available.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'add_elementor_support' ), 25 );

		if ( did_action( 'elementor/loaded' ) ) {
			self::hook_dynamic_tags();
		} else {
			add_action( 'elementor/loaded', array( __CLASS__, 'hook_dynamic_tags' ) );
		}
	}

	/**
	 * Register dynamic tags hook after Elementor loads.
	 */
	public static function hook_dynamic_tags() {
		add_action( 'elementor/dynamic_tags/register', array( __CLASS__, 'register_dynamic_tags' ) );
	}

	/**
	 * Whether Elementor Pro dynamic tags are available.
	 *
	 * @return bool
	 */
	public static function is_available() {
		return did_action( 'elementor/loaded' )
			&& class_exists( '\Elementor\Plugin' )
			&& class_exists( '\Elementor\Core\DynamicTags\Tag' );
	}

	/**
	 * Enable Elementor editing for the project post type.
	 */
	public static function add_elementor_support() {
		if ( ! post_type_exists( 'project' ) ) {
			return;
		}

		add_post_type_support( 'project', 'elementor' );

		if ( ! post_type_supports( 'project', 'editor' ) ) {
			add_post_type_support( 'project', 'editor' );
		}
	}

	/**
	 * Register dynamic tag group and tags.
	 *
	 * @param \Elementor\Core\DynamicTags\Manager $dynamic_tags Dynamic tags manager.
	 */
	public static function register_dynamic_tags( $dynamic_tags ) {
		if ( ! self::is_available() ) {
			return;
		}

		if ( ! class_exists( '\Elementor\Core\DynamicTags\Data_Tag' ) ) {
			return;
		}

		require_once PDM_PLUGIN_DIR . 'includes/elementor/class-pdm-tag-base.php';
		require_once PDM_PLUGIN_DIR . 'includes/elementor/tags/class-pdm-tag-demo-url.php';
		require_once PDM_PLUGIN_DIR . 'includes/elementor/tags/class-pdm-tag-video-url.php';
		require_once PDM_PLUGIN_DIR . 'includes/elementor/tags/class-pdm-tag-gallery.php';
		require_once PDM_PLUGIN_DIR . 'includes/elementor/tags/class-pdm-tag-text.php';

		$dynamic_tags->register_group(
			PDM_Tag_Base::GROUP,
			array(
				'title' => 'فیلدهای پروژه',
			)
		);

		$dynamic_tags->register( new PDM_Tag_Demo_URL() );
		$dynamic_tags->register( new PDM_Tag_Video_URL() );
		$dynamic_tags->register( new PDM_Tag_Gallery() );
		$dynamic_tags->register( new PDM_Tag_Text( 'pdm-project-tech-stack', 'تکنولوژی‌ها', 'project_tech_stack' ) );
		$dynamic_tags->register( new PDM_Tag_Text( 'pdm-project-year', 'سال پروژه', 'project_year' ) );
		$dynamic_tags->register( new PDM_Tag_Text( 'pdm-project-role', 'نقش در پروژه', 'project_role' ) );
	}
}
