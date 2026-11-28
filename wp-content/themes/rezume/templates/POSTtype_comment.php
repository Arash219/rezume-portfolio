<?php
/**
 * Register client testimonials custom post type.
 * Legacy CPT slug `comment` is preserved for existing DB records,
 * while public query, archive, and REST exposure are disabled.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function post_type_comment() {
	$labels = array(
		'name'               => __( 'نظرات مشتریان', 'rezume' ),
		'singular_name'      => __( 'نظر مشتری', 'rezume' ),
		'menu_name'          => __( 'نظرات مشتریان', 'rezume' ),
		'name_admin_bar'     => __( 'نظر مشتری', 'rezume' ),
		'add_new'            => __( 'افزودن نظر', 'rezume' ),
		'add_new_item'       => __( 'افزودن نظر مشتری جدید', 'rezume' ),
		'new_item'           => __( 'نظر جدید', 'rezume' ),
		'edit_item'          => __( 'ویرایش نظر', 'rezume' ),
		'view_item'          => __( 'مشاهده نظر', 'rezume' ),
		'all_items'          => __( 'همه نظرات', 'rezume' ),
		'search_items'       => __( 'جستجو در نظرات', 'rezume' ),
		'parent_item_colon'  => __( 'مادر', 'rezume' ),
		'not_found'          => __( 'نظری یافت نشد', 'rezume' ),
		'not_found_in_trash' => __( 'نظری در زباله‌دان یافت نشد', 'rezume' ),
	);

	$args = array(
		'labels'             => $labels,
		'description'        => __( 'نظرات مشتریان و کارفرمایان', 'rezume' ),
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => false,
		'rewrite'            => false,
		'show_in_rest'       => false,
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 22,
		'menu_icon'          => 'dashicons-format-quote',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	);

	register_post_type( 'comment', $args );
}
add_action( 'init', 'post_type_comment', 0 );
