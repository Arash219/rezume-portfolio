<?php
/**
 * Register project custom post type.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function post_type_project() {
	$labels = array(
		'name'               => __( 'پروژه‌ها', 'rezume' ),
		'singular_name'      => __( 'پروژه', 'rezume' ),
		'menu_name'          => __( 'پروژه‌ها', 'rezume' ),
		'name_admin_bar'     => __( 'پروژه', 'rezume' ),
		'add_new'            => __( 'افزودن پروژه', 'rezume' ),
		'add_new_item'       => __( 'افزودن پروژه جدید', 'rezume' ),
		'new_item'           => __( 'پروژه جدید', 'rezume' ),
		'edit_item'          => __( 'ویرایش پروژه', 'rezume' ),
		'view_item'          => __( 'مشاهده پروژه', 'rezume' ),
		'all_items'          => __( 'همه پروژه‌ها', 'rezume' ),
		'search_items'       => __( 'جستجو در پروژه‌ها', 'rezume' ),
		'parent_item_colon'  => __( 'مادر', 'rezume' ),
		'not_found'          => __( 'پروژه‌ای یافت نشد', 'rezume' ),
		'not_found_in_trash' => __( 'پروژه‌ای در زباله‌دان یافت نشد', 'rezume' ),
	);

	$args = array(
		'labels'             => $labels,
		'description'        => __( 'پروژه‌های نمونه‌کار', 'rezume' ),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'show_in_rest'       => true,
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-portfolio',
		'taxonomies'         => array( 'post_tag' ),
		'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt' ),
		'rewrite'            => array(
			'slug'       => 'project',
			'with_front' => true,
		),
	);

	register_post_type( 'project', $args );
}
add_action( 'init', 'post_type_project' );

/**
 * Flush rewrite rules once after CPT rewrite fix.
 */
function rezume_maybe_flush_project_rewrites() {
	if ( '2' === get_option( 'rezume_project_rewrite_version' ) ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'rezume_project_rewrite_version', '2' );
}
add_action( 'init', 'rezume_maybe_flush_project_rewrites', 99 );
