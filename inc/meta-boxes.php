<?php
/**
 * Product metaboxes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register metaboxes on the post editor.
 */
function crafted_add_meta_boxes() {
	add_meta_box( 'crafted_product', esc_html__( 'Product Details', 'crafted' ), 'crafted_product_box', 'post', 'normal', 'high' );
	add_meta_box( 'crafted_pricing', esc_html__( 'Pricing & Actions', 'crafted' ), 'crafted_pricing_box', 'post', 'normal', 'default' );
	add_meta_box( 'crafted_download', esc_html__( 'Download File', 'crafted' ), 'crafted_download_box', 'post', 'normal', 'low' );
	add_meta_box( 'crafted_page_overview', esc_html__( 'Page Overview', 'crafted' ), 'crafted_page_overview_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'crafted_add_meta_boxes' );

/**
 * Page Overview metabox: an intro paragraph shown in the page hero.
 */
function crafted_page_overview_box( $post ) {
	wp_nonce_field( 'crafted_page_meta', 'crafted_page_nonce' );
	$value = get_post_meta( $post->ID, 'crafted_overview', true );
	echo '<p class="description">' . esc_html__( 'Intro paragraph shown in the page hero. Used by the Downloads page template; falls back to the excerpt.', 'crafted' ) . '</p>';
	printf( '<textarea name="crafted_overview" rows="3" class="widefat" style="margin-top:6px;">%s</textarea>', esc_textarea( $value ) );
}

/**
 * Save the Page Overview field.
 */
function crafted_save_page_meta( $post_id ) {
	if ( ! isset( $_POST['crafted_page_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['crafted_page_nonce'] ) ), 'crafted_page_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$overview = isset( $_POST['crafted_overview'] ) ? sanitize_textarea_field( wp_unslash( $_POST['crafted_overview'] ) ) : '';
	if ( '' !== $overview ) {
		update_post_meta( $post_id, 'crafted_overview', $overview );
	} else {
		delete_post_meta( $post_id, 'crafted_overview' );
	}
}
add_action( 'save_post_page', 'crafted_save_page_meta' );

/**
 * Store a meta value, or delete the row when the value is empty.
 */
function crafted_set_or_delete_meta( $post_id, $key, $value ) {
	if ( '' === $value || null === $value ) {
		delete_post_meta( $post_id, $key );

		return;
	}

	update_post_meta( $post_id, $key, $value );
}

/**
 * Text input row helper.
 */
function crafted_field_text( $post_id, $key, $label, $type = 'text', $ph = '' ) {
	$value = get_post_meta( $post_id, $key, true );
	printf(
		'<p class="crafted-field"><label for="%1$s">%2$s</label><input type="%3$s" id="%1$s" name="%1$s" value="%4$s" class="widefat" placeholder="%5$s" /></p>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( $type ),
		esc_attr( $value ),
		esc_attr( $ph )
	);
}

/**
 * Render a repeater control.
 */
function crafted_field_repeater( $post_id, $key, $columns, $add, $sortable = true ) {
	$rows = get_post_meta( $post_id, $key, true );
	$rows = is_array( $rows ) ? $rows : [];

	echo '<div class="crafted-repeater" data-repeater="' . esc_attr( $key ) . '">';
	echo '<div class="crafted-repeater-items' . ( $sortable ? ' crafted-sortable' : '' ) . '">';

	$render_row = function ( $index, $data ) use ( $key, $columns, $sortable ) {
		echo '<div class="crafted-repeater-row">';
		if ( $sortable ) {
			echo '<span class="crafted-repeater-handle dashicons dashicons-menu" aria-hidden="true" title="' . esc_attr__( 'Drag to reorder', 'crafted' ) . '"></span>';
		}
		echo '<div class="crafted-repeater-fields">';
		foreach ( $columns as $col ) {
			list( $fkey, $flabel, $control ) = $col;
			$name  = $key . '[' . $index . '][' . $fkey . ']';
			$value = isset( $data[ $fkey ] ) ? $data[ $fkey ] : '';
			echo '<p class="crafted-field"><label>' . esc_html( $flabel );
			if ( 'textarea' === $control ) {
				printf( '<textarea name="%1$s" rows="2" class="widefat">%2$s</textarea>', esc_attr( $name ), esc_textarea( $value ) );
			} else {
				printf( '<input type="%3$s" name="%1$s" value="%2$s" class="widefat" />', esc_attr( $name ), esc_attr( $value ), esc_attr( 'number' === $control ? 'number' : 'text' ) );
			}
			echo '</label></p>';
		}
		echo '</div>';
		echo '<button type="button" class="button crafted-repeater-remove crafted-btn-delete" title="' . esc_attr__( 'Remove', 'crafted' ) . '">' . esc_html__( 'Remove', 'crafted' ) . '</button>';
		echo '</div>';
	};

	foreach ( $rows as $i => $row ) {
		$render_row( (int) $i, (array) $row );
	}
	echo '</div>';

	echo '<script type="text/html" class="crafted-repeater-tpl">';
	$render_row( '__i__', [] );
	echo '</script>';

	echo '<button type="button" class="button crafted-repeater-add">' . esc_html( $add ) . '</button>';
	echo '</div>';
}

/**
 * Pricing & actions metabox.
 */
function crafted_pricing_box( $post ) {
	echo '<div class="crafted-grid crafted-grid-4">';
	crafted_field_text( $post->ID, 'crafted_price', esc_html__( 'Price (e.g. $89)', 'crafted' ), 'text', '$89' );
	crafted_field_text( $post->ID, 'crafted_price_note', esc_html__( 'Card suffix (e.g. lifetime)', 'crafted' ), 'text', 'lifetime' );
	crafted_field_text( $post->ID, 'crafted_price_terms', esc_html__( 'Single terms line', 'crafted' ), 'text', 'one-time / unlimited sites' );
	crafted_field_text( $post->ID, 'crafted_version', esc_html__( 'Version (e.g. 1.0.0)', 'crafted' ), 'text', '1.0.0' );
	echo '</div>';
	printf(
		'<p class="crafted-field"><label><input type="checkbox" name="crafted_featured" value="1" %1$s /> %2$s</label></p>',
		checked( get_post_meta( $post->ID, 'crafted_featured', true ), '1', false ),
		esc_html__( 'Featured — invert this product to the dark focal card in the catalogue', 'crafted' )
	);
	echo '<div class="crafted-grid crafted-grid-2">';
	crafted_field_text( $post->ID, 'crafted_buy_label', esc_html__( 'Buy button label', 'crafted' ), 'text', 'Buy License — Instant Download' );
	crafted_field_text( $post->ID, 'crafted_buy_url', esc_html__( 'Buy URL', 'crafted' ), 'url', 'https://' );
	crafted_field_text( $post->ID, 'crafted_demo_label', esc_html__( 'Demo button label', 'crafted' ), 'text', 'Live Demo' );
	crafted_field_text( $post->ID, 'crafted_demo_url', esc_html__( 'Demo URL', 'crafted' ), 'url', 'https://' );
	echo '</div>';
}

/**
 * Download file metabox (media picker storing an attachment ID).
 */
function crafted_download_box( $post ) {
	$attachment_id = (int) get_post_meta( $post->ID, 'crafted_filename', true );
	$file_name     = $attachment_id ? basename( (string) get_attached_file( $attachment_id ) ) : '';
	?>
	<p><?php esc_html_e( 'Attach a downloadable file to list this product on the Downloads page.', 'crafted' ); ?></p>
	<input type="hidden" id="crafted_filename" name="crafted_filename" value="<?php echo esc_attr( $attachment_id ); ?>" />
	<p><span id="crafted-filename-label" class="description"><?php echo $file_name ? esc_html( $file_name ) : esc_html__( 'No file selected.', 'crafted' ); ?></span></p>
	<p>
		<button type="button" class="button button-primary" id="crafted-filename-pick"><?php esc_html_e( 'Select file', 'crafted' ); ?></button>
		<button type="button" class="button crafted-btn-delete" id="crafted-filename-clear"><?php esc_html_e( 'Clear', 'crafted' ); ?></button>
	</p>
	<?php
}

/**
 * Product details metabox (subtitle, overview, repeaters, sidebar meta).
 */
function crafted_product_box( $post ) {
	wp_nonce_field( 'crafted_save_meta', 'crafted_meta_nonce' );
	crafted_field_text( $post->ID, 'crafted_subtitle', esc_html__( 'Subtitle (one-line description)', 'crafted' ) );

	$crafted_icon_raw = (string) get_post_meta( $post->ID, 'crafted_icon', true );
	echo '<p class="crafted-field"><label for="crafted_icon">' . esc_html__( 'Icon', 'crafted' ) . '</label>';
	echo '<select id="crafted_icon" name="crafted_icon" class="widefat">';
	echo '<option value="">' . esc_html__( 'Automatic (category folder)', 'crafted' ) . '</option>';
	foreach ( crafted_icon_keys() as $crafted_key ) {
		printf( '<option value="%1$s" %2$s>%1$s</option>', esc_attr( $crafted_key ), selected( $crafted_icon_raw, $crafted_key, false ) );
	}
	echo '</select></p>';

	echo '<h4>' . esc_html__( 'Overview', 'crafted' ) . '</h4>';
	$overview = get_post_meta( $post->ID, 'crafted_overview', true );
	printf( '<p><textarea name="crafted_overview" rows="3" class="widefat">%s</textarea></p>', esc_textarea( $overview ) );

	echo '<h4>' . esc_html__( 'Highlight boxes', 'crafted' ) . '</h4>';
	crafted_field_repeater(
		$post->ID,
		'crafted_highlights',
		[
			[ 'label', esc_html__( 'Label', 'crafted' ), 'text' ],
			[ 'text', esc_html__( 'Text', 'crafted' ), 'text' ],
		],
		esc_html__( 'Add highlight', 'crafted' )
	);

	echo '<h4>' . esc_html__( 'Terminal preview cards (3)', 'crafted' ) . '</h4>';
	crafted_field_repeater(
		$post->ID,
		'crafted_terminal',
		[
			[ 'label', esc_html__( 'Label', 'crafted' ), 'text' ],
			[ 'text', esc_html__( 'Text', 'crafted' ), 'text' ],
			[ 'pct', esc_html__( 'Bar %', 'crafted' ), 'number' ],
			[ 'color', esc_html__( 'Bar colour (emerald/blue/red/...)', 'crafted' ), 'text' ],
		],
		esc_html__( 'Add card', 'crafted' )
	);

	echo '<h4>' . esc_html__( 'Features', 'crafted' ) . '</h4>';
	crafted_field_repeater(
		$post->ID,
		'crafted_features',
		[
			[ 'title', esc_html__( 'Title', 'crafted' ), 'text' ],
			[ 'desc', esc_html__( 'Description', 'crafted' ), 'text' ],
		],
		esc_html__( 'Add feature', 'crafted' )
	);

	echo '<h4>' . esc_html__( 'Changelog', 'crafted' ) . '</h4>';
	crafted_field_repeater(
		$post->ID,
		'crafted_changelog',
		[
			[ 'version', esc_html__( 'Version', 'crafted' ), 'text' ],
			[ 'date', esc_html__( 'Date', 'crafted' ), 'text' ],
			[ 'note', esc_html__( 'Note', 'crafted' ), 'text' ],
		],
		esc_html__( 'Add entry', 'crafted' )
	);

	echo '<h4>' . esc_html__( 'Sidebar details', 'crafted' ) . '</h4>';
	echo '<div class="crafted-grid crafted-grid-2">';
	crafted_field_text( $post->ID, 'crafted_updates', esc_html__( 'Updates', 'crafted' ), 'text', '1 year included' );
	crafted_field_text( $post->ID, 'crafted_support', esc_html__( 'Support', 'crafted' ), 'text', 'Email + Private Slack' );
	crafted_field_text( $post->ID, 'crafted_compat', esc_html__( 'Compatible', 'crafted' ), 'text', 'WP 6.4+ / PHP 8.1+' );
	echo '</div>';

	echo '<h4>' . esc_html__( 'Includes', 'crafted' ) . '</h4>';
	crafted_field_repeater(
		$post->ID,
		'crafted_includes',
		[ [ 'text', esc_html__( 'Item', 'crafted' ), 'text' ] ],
		esc_html__( 'Add item', 'crafted' )
	);
}

/**
 * Save all metabox fields.
 */
function crafted_save_meta( $post_id ) {
	if ( ! isset( $_POST['crafted_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['crafted_meta_nonce'] ) ), 'crafted_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['crafted_featured'] ) ) {
		update_post_meta( $post_id, 'crafted_featured', '1' );
	} else {
		delete_post_meta( $post_id, 'crafted_featured' );
	}

	$icon = isset( $_POST['crafted_icon'] ) ? sanitize_key( wp_unslash( $_POST['crafted_icon'] ) ) : '';
	if ( $icon && in_array( $icon, crafted_icon_keys(), true ) ) {
		update_post_meta( $post_id, 'crafted_icon', $icon );
	} else {
		delete_post_meta( $post_id, 'crafted_icon' );
	}

	$text_fields = [
		'crafted_price', 'crafted_price_note', 'crafted_price_terms', 'crafted_version',
		'crafted_buy_label', 'crafted_demo_label',
		'crafted_subtitle', 'crafted_updates', 'crafted_support', 'crafted_compat',
	];
	foreach ( $text_fields as $key ) {
		$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		crafted_set_or_delete_meta( $post_id, $key, $value );
	}

	foreach ( [ 'crafted_buy_url', 'crafted_demo_url' ] as $key ) {
		$value = isset( $_POST[ $key ] ) ? esc_url_raw( wp_unslash( $_POST[ $key ] ) ) : '';
		crafted_set_or_delete_meta( $post_id, $key, $value );
	}

	$overview = isset( $_POST['crafted_overview'] ) ? wp_kses_post( wp_unslash( $_POST['crafted_overview'] ) ) : '';
	crafted_set_or_delete_meta( $post_id, 'crafted_overview', $overview );

	$attachment = isset( $_POST['crafted_filename'] ) ? absint( $_POST['crafted_filename'] ) : 0;
	if ( $attachment ) {
		update_post_meta( $post_id, 'crafted_filename', $attachment );
		$path = get_attached_file( $attachment );
		if ( $path && file_exists( $path ) ) {
			update_post_meta( $post_id, 'crafted_file_size', size_format( (int) filesize( $path ) ) );
			update_post_meta( $post_id, 'crafted_file_format', strtoupper( pathinfo( $path, PATHINFO_EXTENSION ) ) );
		}
	} else {
		delete_post_meta( $post_id, 'crafted_filename' );
		delete_post_meta( $post_id, 'crafted_file_size' );
		delete_post_meta( $post_id, 'crafted_file_format' );
	}

	$repeaters = [
		'crafted_highlights' => [ 'label' => 'text', 'text' => 'textarea' ],
		'crafted_terminal'   => [ 'label' => 'text', 'text' => 'textarea', 'pct' => 'int', 'color' => 'key' ],
		'crafted_features'   => [ 'title' => 'text', 'desc' => 'textarea' ],
		'crafted_changelog'  => [ 'version' => 'text', 'date' => 'text', 'note' => 'textarea' ],
		'crafted_includes'   => [ 'text' => 'text' ],
	];
	foreach ( $repeaters as $key => $subfields ) {
		$raw   = isset( $_POST[ $key ] ) && is_array( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : [];
		$clean = [];
		foreach ( $raw as $row ) {
			$out      = [];
			$has_data = false;
			foreach ( $subfields as $fkey => $sanitizer ) {
				$val = isset( $row[ $fkey ] ) ? $row[ $fkey ] : '';
				switch ( $sanitizer ) {
					case 'textarea':
						$out[ $fkey ] = sanitize_textarea_field( $val );
						break;
					case 'int':
						$out[ $fkey ] = max( 0, min( 100, absint( $val ) ) );
						break;
					case 'key':
						$out[ $fkey ] = sanitize_key( $val );
						break;
					default:
						$out[ $fkey ] = sanitize_text_field( $val );
				}
				if ( '' !== trim( (string) $out[ $fkey ] ) ) {
					$has_data = true;
				}
			}
			if ( $has_data ) {
				$clean[] = $out;
			}
		}
		if ( $clean ) {
			update_post_meta( $post_id, $key, $clean );
		} else {
			delete_post_meta( $post_id, $key );
		}
	}
}
add_action( 'save_post_post', 'crafted_save_meta' );

/**
 * Enqueue the repeater script and media modal on the post editor.
 */
function crafted_admin_assets( $hook ) {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'post' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style(
		'crafted-admin',
		CRAFTED_URI . '/assets/css/admin.css',
		[],
		crafted_asset_version( 'assets/css/admin.css' )
	);
	wp_enqueue_script(
		'crafted-repeater',
		CRAFTED_URI . '/assets/js/repeater.js',
		[ 'jquery', 'jquery-ui-sortable' ],
		crafted_asset_version( 'assets/js/repeater.js' ),
		true
	);
	wp_localize_script(
		'crafted-repeater',
		'craftedAdmin',
		[
			'chooseFile' => esc_html__( 'Choose download file', 'crafted' ),
			'useFile'    => esc_html__( 'Use this file', 'crafted' ),
			'noFile'     => esc_html__( 'No file selected.', 'crafted' ),
		]
	);
}
add_action( 'admin_enqueue_scripts', 'crafted_admin_assets' );
