<?php
/**
 * Register internal testimonial category taxonomy.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function create_taxonomies_for_comment() {
	$labels = array(
		'name'              => _x( 'دسته‌بندی نظرات', 'taxonomy general name', 'rezume' ),
		'singular_name'     => _x( 'دسته', 'taxonomy singular name', 'rezume' ),
		'search_items'      => __( 'جستجوی دسته', 'rezume' ),
		'all_items'         => __( 'همه دسته‌ها', 'rezume' ),
		'parent_item'       => __( 'دسته مادر', 'rezume' ),
		'parent_item_colon' => __( 'دسته مادر:', 'rezume' ),
		'edit_item'         => __( 'ویرایش دسته', 'rezume' ),
		'update_item'       => __( 'بروزرسانی دسته', 'rezume' ),
		'add_new_item'      => __( 'افزودن دسته جدید', 'rezume' ),
		'new_item_name'     => __( 'نام دسته جدید', 'rezume' ),
		'menu_name'         => __( 'دسته‌بندی نظرات', 'rezume' ),
	);

	$args = array(
		'hierarchical'       => true,
		'labels'             => $labels,
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_admin_column'  => true,
		'show_in_rest'       => false,
		'query_var'          => false,
	);

	register_taxonomy( 'comment_cat', 'comment', $args );
}
add_action( 'init', 'create_taxonomies_for_comment', 1 );
