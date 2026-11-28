<?php
/**
 * Dynamic tag: project site URL.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PDM_Tag_Demo_URL extends PDM_Tag_Base {

	public function get_name() {
		return 'pdm-project-demo-url';
	}

	public function get_title() {
		return 'لینک سایت';
	}

	public function get_categories() {
		return array( \Elementor\Modules\DynamicTags\Module::URL_CATEGORY );
	}

	public function render() {
		$url = get_post_meta( $this->get_project_post_id(), 'project_demo_url', true );
		echo esc_url( $url );
	}
}
