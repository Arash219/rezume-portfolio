<?php
/**
 * Base helpers for project Elementor dynamic tags.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class PDM_Tag_Base extends \Elementor\Core\DynamicTags\Tag {

	const GROUP = 'pdm-project-fields';

	/**
	 * @return string
	 */
	public function get_group() {
		return self::GROUP;
	}

	/**
	 * Post ID for current dynamic tag context.
	 *
	 * @return int
	 */
	protected function get_project_post_id() {
		$post_id = get_the_ID();

		if ( $post_id ) {
			return (int) $post_id;
		}

		$document = \Elementor\Plugin::$instance->documents->get_current();

		if ( $document ) {
			return (int) $document->get_main_id();
		}

		return 0;
	}
}

abstract class PDM_Data_Tag_Base extends \Elementor\Core\DynamicTags\Data_Tag {

	const GROUP = 'pdm-project-fields';

	/**
	 * @return string
	 */
	public function get_group() {
		return self::GROUP;
	}

	/**
	 * Post ID for current dynamic tag context.
	 *
	 * @return int
	 */
	protected function get_project_post_id() {
		$post_id = get_the_ID();

		if ( $post_id ) {
			return (int) $post_id;
		}

		$document = \Elementor\Plugin::$instance->documents->get_current();

		if ( $document ) {
			return (int) $document->get_main_id();
		}

		return 0;
	}
}
