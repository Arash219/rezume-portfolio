<?php
/**
 * Manual bilingual fields for dynamic posts (project, comment).
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'REZUME_META_TITLE_EN', '_rezume_title_en' );
define( 'REZUME_META_CONTENT_EN', '_rezume_content_en' );
define( 'REZUME_META_ROLE_EN', '_rezume_role_en' );

function rezume_i18n_post_types() {
	return array( 'project', 'comment' );
}

function rezume_get_localized_title( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( rezume_is_en() ) {
		$en = get_post_meta( $post_id, REZUME_META_TITLE_EN, true );
		if ( '' !== trim( (string) $en ) ) {
			return (string) $en;
		}
	}

	return get_the_title( $post_id );
}

function rezume_get_localized_content_raw( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( rezume_is_en() ) {
		$en = get_post_meta( $post_id, REZUME_META_CONTENT_EN, true );
		if ( '' !== trim( (string) $en ) ) {
			return (string) $en;
		}
	}

	$post = get_post( $post_id );
	return $post ? (string) $post->post_content : '';
}

function rezume_get_localized_plain_content( $post_id = 0 ) {
	return wp_strip_all_tags( rezume_get_localized_content_raw( $post_id ) );
}

/**
 * Localized client/employer role for testimonials.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function rezume_get_localized_comment_role( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( rezume_is_en() ) {
		$en = get_post_meta( $post_id, REZUME_META_ROLE_EN, true );
		if ( '' !== trim( (string) $en ) ) {
			return trim( (string) $en );
		}
	}

	$role = get_post_meta( $post_id, 'sub_title_comment', true );

	return is_string( $role ) ? trim( $role ) : '';
}

function rezume_add_i18n_meta_boxes() {
	foreach ( rezume_i18n_post_types() as $post_type ) {
		add_meta_box(
			'rezume_i18n_content',
			'محتوای انگلیسی (English Content)',
			'rezume_render_i18n_meta_box',
			$post_type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'rezume_add_i18n_meta_boxes' );

function rezume_render_i18n_meta_box( $post ) {
	wp_nonce_field( 'rezume_save_i18n_meta', 'rezume_i18n_nonce' );

	$title_en   = (string) get_post_meta( $post->ID, REZUME_META_TITLE_EN, true );
	$content_en = (string) get_post_meta( $post->ID, REZUME_META_CONTENT_EN, true );
	$role_fa    = (string) get_post_meta( $post->ID, 'sub_title_comment', true );
	$role_en    = (string) get_post_meta( $post->ID, REZUME_META_ROLE_EN, true );
	$is_comment = ( 'comment' === $post->post_type );
	?>
	<p class="description" style="margin-bottom:12px;">
		متن فارسی را در عنوان و ویرایشگر اصلی وارد کنید. نسخه انگلیسی را اینجا بنویسید — در حالت EN سایت نمایش داده می‌شود.
	</p>
	<?php if ( $is_comment ) : ?>
	<p>
		<label for="rezume_role_fa"><strong>عنوان شغلی / شرکت کارفرما (فارسی)</strong></label><br>
		<input type="text" id="rezume_role_fa" name="rezume_role_fa" value="<?php echo esc_attr( $role_fa ); ?>" class="widefat" placeholder="مدیر محصول، بنیان‌گذار استارتاپ و...">
	</p>
	<?php endif; ?>
	<p>
		<label for="rezume_title_en"><strong><?php echo esc_html( $is_comment ? 'نام انگلیسی کارفرما' : 'عنوان انگلیسی' ); ?></strong></label><br>
		<input type="text" id="rezume_title_en" name="rezume_title_en" value="<?php echo esc_attr( $title_en ); ?>" class="widefat" dir="ltr" placeholder="English title">
	</p>
	<p>
		<label for="rezume_content_en"><strong><?php echo esc_html( $is_comment ? 'متن انگلیسی نظر' : 'محتوای انگلیسی' ); ?></strong></label><br>
		<textarea id="rezume_content_en" name="rezume_content_en" rows="6" class="widefat" dir="ltr" placeholder="English content"><?php echo esc_textarea( $content_en ); ?></textarea>
	</p>
	<?php if ( $is_comment ) : ?>
	<p>
		<label for="rezume_role_en"><strong>عنوان شغلی انگلیسی (Role)</strong></label><br>
		<input type="text" id="rezume_role_en" name="rezume_role_en" value="<?php echo esc_attr( $role_en ); ?>" class="widefat" dir="ltr" placeholder="CEO, Product Manager, ...">
	</p>
	<?php endif; ?>
	<?php
}

function rezume_save_i18n_meta( $post_id ) {
	if ( ! isset( $_POST['rezume_i18n_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rezume_i18n_nonce'] ) ), 'rezume_save_i18n_meta' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$post_type = get_post_type( $post_id );
	if ( ! in_array( $post_type, rezume_i18n_post_types(), true ) ) {
		return;
	}

	if ( isset( $_POST['rezume_title_en'] ) ) {
		update_post_meta( $post_id, REZUME_META_TITLE_EN, sanitize_text_field( wp_unslash( $_POST['rezume_title_en'] ) ) );
	}

	if ( isset( $_POST['rezume_content_en'] ) ) {
		update_post_meta( $post_id, REZUME_META_CONTENT_EN, wp_kses_post( wp_unslash( $_POST['rezume_content_en'] ) ) );
	}

	if ( 'comment' === $post_type ) {
		if ( isset( $_POST['rezume_role_fa'] ) ) {
			update_post_meta( $post_id, 'sub_title_comment', sanitize_text_field( wp_unslash( $_POST['rezume_role_fa'] ) ) );
		}
		if ( isset( $_POST['rezume_role_en'] ) ) {
			update_post_meta( $post_id, REZUME_META_ROLE_EN, sanitize_text_field( wp_unslash( $_POST['rezume_role_en'] ) ) );
		}
	}
}
add_action( 'save_post', 'rezume_save_i18n_meta' );
