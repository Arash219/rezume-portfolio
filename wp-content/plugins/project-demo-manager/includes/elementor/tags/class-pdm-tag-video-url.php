<?php
/**
 * Dynamic tag: project video URL (embed-ready for Aparat/YouTube).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PDM_Tag_Video_URL extends PDM_Tag_Base {

	public function get_name() {
		return 'pdm-project-video-url';
	}

	public function get_title() {
		return 'لینک ویدیو (embed)';
	}

	public function get_categories() {
		return array( \Elementor\Modules\DynamicTags\Module::URL_CATEGORY );
	}

	public function render() {
		$url = get_post_meta( $this->get_project_post_id(), 'project_video_url', true );
		echo esc_url( PDM_Project_Fields::get_video_embed_url( $url ) );
	}
}
