<?php
/**
 * Plugin Name: Project Demo Manager
 * Plugin URI:  https://arash-h.ir/
 * Description: فیلدهای نمایش پروژه، مطالعه موردی (چالش/راه‌حل/نتیجه) و نمای موبایل برای قالب Rezume
 * Version:     2.2.0
 * Author:      Arash Helaleh
 * Text Domain: project-demo-manager
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PDM_VERSION', '2.2.0' );
define( 'PDM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'PDM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once PDM_PLUGIN_DIR . 'includes/class-pdm-project-fields.php';
require_once PDM_PLUGIN_DIR . 'includes/class-pdm-elementor.php';

/**
 * Bootstrap plugin components.
 */
function pdm_init() {
	PDM_Project_Fields::init();
	PDM_Elementor::init();
}
add_action( 'plugins_loaded', 'pdm_init' );
