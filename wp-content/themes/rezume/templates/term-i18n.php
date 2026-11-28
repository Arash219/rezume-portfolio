<?php
/**
 * English name field for project categories and tags.
 *
 * @package Rezume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Taxonomies that support name_en term meta.
 *
 * @return string[]
 */
function rezume_i18n_taxonomies() {
	return array( 'project_cat', 'post_tag' );
}

/**
 * Render English name field on add-term screen.
 *
 * @param string $taxonomy Taxonomy slug.
 */
function rezume_term_name_en_add_field( $taxonomy ) {
	if ( ! in_array( $taxonomy, rezume_i18n_taxonomies(), true ) ) {
		return;
	}
	wp_nonce_field( 'rezume_save_term_i18n', 'rezume_term_i18n_nonce' );
	?>
	<div class="form-field term-name-en-wrap">
		<label for="rezume_term_name_en"><?php echo esc_html( 'نام انگلیسی (English name)' ); ?></label>
		<input type="text" name="rezume_term_name_en" id="rezume_term_name_en" value="" class="regular-text" dir="ltr" placeholder="English name" />
		<p class="description"><?php echo esc_html( 'در حالت EN سایت نمایش داده می‌شود. اگر خالی باشد نام فارسی استفاده می‌شود.' ); ?></p>
	</div>
	<?php
}

/**
 * Render English name field on edit-term screen.
 *
 * @param WP_Term $term     Term object.
 * @param string  $taxonomy Taxonomy slug.
 */
function rezume_term_name_en_edit_field( $term, $taxonomy ) {
	if ( ! in_array( $taxonomy, rezume_i18n_taxonomies(), true ) ) {
		return;
	}

	wp_nonce_field( 'rezume_save_term_i18n', 'rezume_term_i18n_nonce' );
	$value = get_term_meta( (int) $term->term_id, 'name_en', true );
	?>
	<tr class="form-field term-name-en-wrap">
		<th scope="row"><label for="rezume_term_name_en"><?php echo esc_html( 'نام انگلیسی (English name)' ); ?></label></th>
		<td>
			<input type="text" name="rezume_term_name_en" id="rezume_term_name_en" value="<?php echo esc_attr( (string) $value ); ?>" class="regular-text" dir="ltr" placeholder="English name" />
			<p class="description"><?php echo esc_html( 'در حالت EN سایت نمایش داده می‌شود. اگر خالی باشد نام فارسی استفاده می‌شود.' ); ?></p>
		</td>
	</tr>
	<?php
}

/**
 * Save English term name.
 *
 * @param int $term_id Term ID.
 */
function rezume_save_term_name_en( $term_id ) {
	if ( ! isset( $_POST['rezume_term_i18n_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rezume_term_i18n_nonce'] ) ), 'rezume_save_term_i18n' ) ) {
		return;
	}

	if ( ! isset( $_POST['rezume_term_name_en'] ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	$name_en = sanitize_text_field( wp_unslash( $_POST['rezume_term_name_en'] ) );

	if ( '' === $name_en ) {
		delete_term_meta( $term_id, 'name_en' );
		return;
	}

	update_term_meta( $term_id, 'name_en', $name_en );
}

foreach ( rezume_i18n_taxonomies() as $taxonomy ) {
	add_action( "{$taxonomy}_add_form_fields", 'rezume_term_name_en_add_field' );
	add_action( "{$taxonomy}_edit_form_fields", 'rezume_term_name_en_edit_field', 10, 2 );
	add_action( "created_{$taxonomy}", 'rezume_save_term_name_en' );
	add_action( "edited_{$taxonomy}", 'rezume_save_term_name_en' );
}
