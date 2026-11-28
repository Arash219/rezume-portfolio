<?php
/**
 * Register project category taxonomy.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function create_taxonomies_for_project() {
	$labels = array(
		'name'              => _x( 'دسته‌بندی پروژه', 'taxonomy general name', 'rezume' ),
		'singular_name'     => _x( 'دسته', 'taxonomy singular name', 'rezume' ),
		'search_items'      => __( 'جستجوی دسته', 'rezume' ),
		'all_items'         => __( 'همه دسته‌ها', 'rezume' ),
		'parent_item'       => __( 'دسته مادر', 'rezume' ),
		'parent_item_colon' => __( 'دسته مادر:', 'rezume' ),
		'edit_item'         => __( 'ویرایش دسته', 'rezume' ),
		'update_item'       => __( 'بروزرسانی دسته', 'rezume' ),
		'add_new_item'      => __( 'افزودن دسته جدید', 'rezume' ),
		'new_item_name'     => __( 'نام دسته جدید', 'rezume' ),
		'menu_name'         => __( 'دسته‌بندی پروژه‌ها', 'rezume' ),
	);

	$args = array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'query_var'         => true,
	);

	register_taxonomy( 'project_cat', 'project', $args );
}
add_action( 'init', 'create_taxonomies_for_project', 1 );
