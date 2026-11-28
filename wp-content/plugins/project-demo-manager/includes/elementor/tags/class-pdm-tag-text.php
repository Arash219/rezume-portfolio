<?php
/**
 * Dynamic tag: generic project text meta field.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PDM_Tag_Text extends PDM_Tag_Base {

	/**
	 * @var string
	 */
	private $meta_key;

	/**
	 * @var string
	 */
	private $tag_name;

	/**
	 * @var string
	 */
	private $tag_title;

	/**
	 * @param string $tag_name  Tag internal name.
	 * @param string $tag_title Tag label in Elementor UI.
	 * @param string $meta_key  Post meta key.
	 */
	public function __construct( $tag_name, $tag_title, $meta_key ) {
		$this->tag_name  = $tag_name;
		$this->tag_title = $tag_title;
		$this->meta_key  = $meta_key;

		parent::__construct();
	}

	public function get_name() {
		return $this->tag_name;
	}

	public function get_title() {
		return $this->tag_title;
	}

	public function get_categories() {
		return array( \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY );
	}

	public function render() {
		$value = get_post_meta( $this->get_project_post_id(), $this->meta_key, true );
		echo wp_kses_post( $value );
	}
}
