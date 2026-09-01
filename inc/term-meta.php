<?php
/**
 * Category accent colour a term-meta field on the category sets the
 * badge/icon-tile colours across the theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The selectable accent slugs
 */
function crafted_accent_choices() {
	return [
		''        => esc_html__( 'Automatic (by order)', 'crafted' ),
		'violet'  => esc_html__( 'Violet', 'crafted' ),
		'emerald' => esc_html__( 'Emerald', 'crafted' ),
		'amber'   => esc_html__( 'Amber', 'crafted' ),
		'blue'    => esc_html__( 'Blue', 'crafted' ),
		'rose'    => esc_html__( 'Rose', 'crafted' ),
		'teal'    => esc_html__( 'Teal', 'crafted' ),
		'ink'     => esc_html__( 'Ink (neutral)', 'crafted' ),
	];
}

/**
 * Field on the "Add Category" screen.
 */
function crafted_category_add_accent_field( $taxonomy ) {
	?>
	<div class="form-field term-crafted-accent-wrap">
		<label for="crafted-accent"><?php esc_html_e( 'Accent colour', 'crafted' ); ?></label>
		<select name="crafted_accent" id="crafted-accent">
			<?php foreach ( crafted_accent_choices() as $slug => $label ) : ?>
				<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<p><?php esc_html_e( 'Colour used for this category on badges, cards, and icon tiles.', 'crafted' ); ?></p>
	</div>
	<div class="form-field term-crafted-headline-wrap">
		<label for="crafted-headline"><?php esc_html_e( 'Hero headline', 'crafted' ); ?></label>
		<input type="text" name="crafted_headline" id="crafted-headline" value="" />
		<p><?php esc_html_e( 'Optional custom headline for this category’s archive hero. Defaults to the category name. The category Description below fills the hero paragraph.', 'crafted' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'crafted_category_add_accent_field' );

/**
 * Field on the "Edit Category" screen.
 */
function crafted_category_edit_accent_field( $term, $taxonomy ) {
	$current = get_term_meta( $term->term_id, 'crafted_accent', true );
	?>
	<tr class="form-field term-crafted-accent-wrap">
		<th scope="row"><label for="crafted-accent"><?php esc_html_e( 'Accent colour', 'crafted' ); ?></label></th>
		<td>
			<select name="crafted_accent" id="crafted-accent">
				<?php foreach ( crafted_accent_choices() as $slug => $label ) : ?>
					<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $current, $slug ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
			<p class="description"><?php esc_html_e( 'Colour used for this category on badges, cards, and icon tiles.', 'crafted' ); ?></p>
		</td>
	</tr>
	<tr class="form-field term-crafted-headline-wrap">
		<th scope="row"><label for="crafted-headline"><?php esc_html_e( 'Hero headline', 'crafted' ); ?></label></th>
		<td>
			<input type="text" name="crafted_headline" id="crafted-headline" class="regular-text" value="<?php echo esc_attr( get_term_meta( $term->term_id, 'crafted_cat_headline', true ) ); ?>" />
			<p class="description"><?php esc_html_e( 'Optional custom headline for this category’s archive hero. Defaults to the category name. The category Description below fills the hero paragraph.', 'crafted' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'crafted_category_edit_accent_field', 10, 2 );

/**
 * Save the accent choice on create/edit.
 */
function crafted_save_category_accent( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	// Verify the add-tag or edit-tag nonce, whichever form posted.
	$verified = false;
	if ( isset( $_POST['_wpnonce_add-tag'] ) ) {
		$verified = (bool) wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce_add-tag'] ) ), 'add-tag' );
	} elseif ( isset( $_POST['_wpnonce'] ) ) {
		$verified = (bool) wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'update-tag_' . $term_id );
	}
	if ( ! $verified ) {
		return;
	}
	if ( ! isset( $_POST['crafted_accent'] ) ) {
		return;
	}
	$value   = sanitize_key( wp_unslash( $_POST['crafted_accent'] ) );
	$choices = crafted_accent_choices();
	if ( '' === $value || ! array_key_exists( $value, $choices ) ) {
		delete_term_meta( $term_id, 'crafted_accent' );
	} else {
		update_term_meta( $term_id, 'crafted_accent', $value );
	}

	// Hero headline.
	$headline = isset( $_POST['crafted_headline'] ) ? sanitize_text_field( wp_unslash( $_POST['crafted_headline'] ) ) : '';
	if ( '' === $headline ) {
		delete_term_meta( $term_id, 'crafted_cat_headline' );
	} else {
		update_term_meta( $term_id, 'crafted_cat_headline', $headline );
	}
}
add_action( 'created_category', 'crafted_save_category_accent' );
add_action( 'edited_category', 'crafted_save_category_accent' );
