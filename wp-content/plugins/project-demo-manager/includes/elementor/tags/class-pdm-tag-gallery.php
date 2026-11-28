<?php
/**
 * Dynamic tag: project image gallery.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PDM_Tag_Gallery extends PDM_Data_Tag_Base {

	public function get_name() {
		return 'pdm-project-gallery';
	}

	public function get_title() {
		return 'گالری پروژه';
	}

	public function get_categories() {
		return array( \Elementor\Modules\DynamicTags\Module::GALLERY_CATEGORY );
	}

	public function get_value( array $options = array() ) {
		return PDM_Project_Fields::get_gallery_for_elementor( $this->get_project_post_id() );
	}
}
