<?php
/**
 * Admin-only inbox CPT for contact & project inquiry messages.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rezume_register_message_cpt() {
	$labels = array(
		'name'               => 'صندوق ورودی',
		'singular_name'      => 'پیام',
		'menu_name'          => 'صندوق ورودی',
		'name_admin_bar'     => 'پیام',
		'add_new'            => 'افزودن پیام',
		'add_new_item'       => 'افزودن پیام جدید',
		'new_item'           => 'پیام جدید',
		'edit_item'          => 'مشاهده پیام',
		'view_item'          => 'مشاهده پیام',
		'all_items'          => 'همه پیام‌ها',
		'search_items'       => 'جستجو در پیام‌ها',
		'not_found'          => 'پیامی یافت نشد',
		'not_found_in_trash' => 'پیامی در زباله‌دان نیست',
	);

	$args = array(
		'labels'             => $labels,
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => false,
		'menu_icon'          => 'dashicons-email-alt',
		'menu_position'      => 25,
		'query_var'          => false,
		'rewrite'            => false,
		'map_meta_cap'       => false,
		'capabilities'       => array(
			'edit_post'          => 'manage_options',
			'read_post'          => 'manage_options',
			'delete_post'        => 'manage_options',
			'edit_posts'         => 'manage_options',
			'edit_others_posts'  => 'manage_options',
			'delete_posts'       => 'manage_options',
			'delete_others_posts'=> 'manage_options',
			'publish_posts'      => 'manage_options',
			'read_private_posts' => 'manage_options',
			'create_posts'       => 'do_not_allow',
		),
		'has_archive'        => false,
		'hierarchical'       => false,
		'supports'           => array( 'title' ),
	);

	register_post_type( 'message', $args );
}
add_action( 'init', 'rezume_register_message_cpt' );

function rezume_message_columns( $columns ) {
	return array(
		'cb'               => $columns['cb'],
		'title'            => 'موضوع',
		'msg_name'         => 'نام',
		'msg_email'        => 'ایمیل',
		'msg_project_type' => 'نوع پروژه / بودجه',
		'msg_excerpt'      => 'پیام',
		'date'             => 'تاریخ',
	);
}
add_filter( 'manage_message_posts_columns', 'rezume_message_columns' );

function rezume_message_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'msg_name':
			echo esc_html( (string) get_post_meta( $post_id, '_rezume_name', true ) );
			break;
		case 'msg_email':
			$email = (string) get_post_meta( $post_id, '_rezume_email', true );
			if ( $email ) {
				echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
			}
			break;
		case 'msg_project_type':
			$ptype  = (string) get_post_meta( $post_id, '_rezume_project_type', true );
			$budget = (string) get_post_meta( $post_id, '_rezume_budget', true );
			$parts  = array_filter( array( $ptype, $budget ) );
			echo esc_html( $parts ? implode( ' — ', $parts ) : '—' );
			break;
		case 'msg_excerpt':
			echo esc_html( wp_trim_words( (string) get_post_meta( $post_id, '_rezume_message', true ), 12, '…' ) );
			break;
	}
}
add_action( 'manage_message_posts_custom_column', 'rezume_message_column_content', 10, 2 );

function rezume_message_detail_metabox() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	add_meta_box( 'rezume_message_detail', 'جزئیات پیام و درخواست پروژه', 'rezume_message_detail_render', 'message', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'rezume_message_detail_metabox' );

function rezume_message_detail_render( $post ) {
	$name         = (string) get_post_meta( $post->ID, '_rezume_name', true );
	$email        = (string) get_post_meta( $post->ID, '_rezume_email', true );
	$subject      = (string) get_post_meta( $post->ID, '_rezume_subject', true );
	$project_type = (string) get_post_meta( $post->ID, '_rezume_project_type', true );
	$budget       = (string) get_post_meta( $post->ID, '_rezume_budget', true );
	$message      = (string) get_post_meta( $post->ID, '_rezume_message', true );
	$is_unread    = '1' === (string) get_post_meta( $post->ID, '_rezume_unread', true );
	?>
	<table class="form-table">
		<tr>
			<th style="text-align:right;">نام</th>
			<td><?php echo esc_html( $name ); ?></td>
		</tr>
		<tr>
			<th style="text-align:right;">ایمیل</th>
			<td><?php echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—'; ?></td>
		</tr>
		<?php if ( $project_type ) : ?>
		<tr>
			<th style="text-align:right;">نوع پروژه</th>
			<td><strong><?php echo esc_html( $project_type ); ?></strong></td>
		</tr>
		<?php endif; ?>
		<?php if ( $budget ) : ?>
		<tr>
			<th style="text-align:right;">بازه بودجه / زمان‌بندی</th>
			<td><?php echo esc_html( $budget ); ?></td>
		</tr>
		<?php endif; ?>
		<tr>
			<th style="text-align:right;">موضوع</th>
			<td><?php echo esc_html( $subject ); ?></td>
		</tr>
		<tr>
			<th style="text-align:right;vertical-align:top;">پیام</th>
			<td><?php echo wp_kses_post( nl2br( esc_html( $message ) ) ); ?></td>
		</tr>
	</table>
	<?php if ( $is_unread ) : ?>
		<p style="margin-top:12px;">
			<a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rezume_mark_message_read&post_id=' . (int) $post->ID ), 'rezume_mark_read_' . (int) $post->ID ) ); ?>">
				علامت‌گذاری به‌عنوان خوانده‌شده
			</a>
		</p>
	<?php endif; ?>
	<?php
}

/**
 * Mark message as read via nonce-protected admin-post handler.
 */
function rezume_handle_mark_message_read() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'دسترسی مجاز نیست.', 'rezume' ), 403 );
	}

	$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
	if ( ! $post_id || 'message' !== get_post_type( $post_id ) ) {
		wp_safe_redirect( admin_url( 'edit.php?post_type=message' ) );
		exit;
	}

	check_admin_referer( 'rezume_mark_read_' . $post_id );

	update_post_meta( $post_id, '_rezume_unread', '0' );

	wp_safe_redirect( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) );
	exit;
}
add_action( 'admin_post_rezume_mark_message_read', 'rezume_handle_mark_message_read' );

/**
 * Count unread inbox messages.
 *
 * @return int
 */
function rezume_unread_messages_count() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return 0;
	}

	$q = new WP_Query(
		array(
			'post_type'      => 'message',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'   => '_rezume_unread',
					'value' => '1',
				),
			),
			'no_found_rows'  => false,
		)
	);

	return (int) $q->found_posts;
}

/**
 * Badge count on «صندوق ورودی» menu item.
 */
function rezume_message_menu_badge() {
	global $menu;

	if ( ! current_user_can( 'manage_options' ) || empty( $menu ) || ! is_array( $menu ) ) {
		return;
	}

	$count = rezume_unread_messages_count();

	if ( $count < 1 ) {
		return;
	}

	$badge = ' <span class="awaiting-mod rezume-msg-badge">' . (int) $count . '</span>';

	foreach ( $menu as $key => $item ) {
		if ( isset( $item[2] ) && 'edit.php?post_type=message' === $item[2] ) {
			$menu[ $key ][0] .= $badge;
			break;
		}
	}
}
add_action( 'admin_menu', 'rezume_message_menu_badge', 999 );

/**
 * Admin notice when there are unread contact messages.
 */
function rezume_unread_messages_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( $screen && 'message' === $screen->post_type ) {
		return;
	}

	$count = rezume_unread_messages_count();

	if ( $count < 1 ) {
		return;
	}

	$url  = admin_url( 'edit.php?post_type=message' );
	$text = sprintf(
		/* translators: %d: number of unread inbox messages */
		_n(
			'شما %d پیام خوانده‌نشده در صندوق ورودی دارید.',
			'شما %d پیام خوانده‌نشده در صندوق ورودی دارید.',
			$count,
			'rezume'
		),
		$count
	);

	echo '<div class="notice notice-info is-dismissible"><p>';
	echo esc_html( $text ) . ' ';
	echo '<a href="' . esc_url( $url ) . '">مشاهده صندوق ورودی</a>';
	echo '</p></div>';
}
add_action( 'admin_notices', 'rezume_unread_messages_admin_notice' );

/**
 * Highlight unread rows in the messages list table.
 */
function rezume_message_unread_row_class( $classes, $class, $post_id ) {
	if ( 'message' === get_post_type( $post_id ) && '1' === (string) get_post_meta( $post_id, '_rezume_unread', true ) ) {
		$classes[] = 'rezume-message-unread';
	}

	return $classes;
}
add_filter( 'post_class', 'rezume_message_unread_row_class', 10, 3 );

function rezume_message_admin_styles() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || 'message' !== $screen->post_type ) {
		return;
	}
	?>
	<style>
		.rezume-message-unread { font-weight: 700; background: #f0f6fc !important; }
		.rezume-message-unread td, .rezume-message-unread th { border-inline-start: 3px solid #7456ff; }
		.rezume-msg-badge { display: inline-block; vertical-align: top; margin-inline-start: 4px; padding: 0 6px; min-width: 18px; height: 18px; border-radius: 9px; background: #d63638; color: #fff; font-size: 11px; line-height: 1.6; text-align: center; }
	</style>
	<?php
}
add_action( 'admin_head', 'rezume_message_admin_styles' );
