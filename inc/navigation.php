<?php
/**
 * Navigation: a custom walker that renders a per-item icon, plus the admin menu-item icon field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Walker that outputs each menu item as an icon + label anchor.
 */
class Crafted_Walker_Nav extends Walker_Nav_Menu {

	/**
	 * Start a menu item element.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$link_class = isset( $args->link_class ) ? $args->link_class : '';
		$icon       = crafted_get_menu_item_icon( $item->ID );
		$classes    = empty( $item->classes ) ? [] : (array) $item->classes;
		$is_current = in_array( 'current-menu-item', $classes, true );

		$active_class = isset( $args->link_active_class ) ? $args->link_active_class : '';
		$atts         = [
			'href'  => ! empty( $item->url ) ? $item->url : '',
			'class' => trim( $link_class . ( $is_current && $active_class ? ' ' . $active_class : '' ) ),
		];
		if ( $is_current ) {
			$atts['aria-current'] = 'page';
		}

		$attributes = '';
		foreach ( $atts as $key => $value ) {
			if ( '' === $value ) {
				continue;
			}
			$attributes .= ' ' . $key . '="' . ( 'href' === $key ? esc_url( $value ) : esc_attr( $value ) ) . '"';
		}

		$icon_markup = '';
		if ( $icon ) {
			$icon_markup = '<i class="' . esc_attr( $icon ) . '" aria-hidden="true"></i>';
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		$output .= '<li>';
		$output .= '<a' . $attributes . '>' . $icon_markup . '<span>' . esc_html( $title ) . '</span></a>';
	}

	/**
	 * End a menu item element.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/**
 * Read a menu item's stored icon class.
 */
function crafted_get_menu_item_icon( $item_id ) {
	return (string) get_post_meta( $item_id, '_crafted_menu_icon', true );
}

/**
 * Reduce a raw value to a safe Font Awesome class list
 */
function crafted_normalize_menu_icon( $value ) {
	$value = is_string( $value ) ? $value : '';
	$value = preg_replace( '/[^A-Za-z0-9 _-]/', '', $value );
	$value = preg_replace( '/\s+/', ' ', $value );
	$value = sanitize_text_field( trim( $value ) );

	if ( '' === $value ) {
		return '';
	}

	$styles    = [ 'fa', 'fas', 'far', 'fab', 'fal', 'fad', 'fa-solid', 'fa-regular', 'fa-brands', 'fa-light', 'fa-thin', 'fa-duotone' ];
	$has_style = (bool) array_intersect( $styles, explode( ' ', $value ) );

	return $has_style ? $value : 'fa-solid ' . $value;
}

/**
 * Render the icon picker field in the menu editor for each item.
 */
function crafted_menu_item_icon_field( $item_id, $item, $depth, $args ) {
	$value = crafted_normalize_menu_icon( crafted_get_menu_item_icon( $item_id ) );
	?>
	<p class="field-crafted-icon description description-wide crafted-icon-field">
		<label class="crafted-icon-field-label" for="crafted-menu-icon-<?php echo esc_attr( $item_id ); ?>">
			<?php esc_html_e( 'Menu Icon', 'crafted' ); ?>
		</label>
		<span class="crafted-icon-field-row">
			<span class="crafted-icon-input-wrap<?php echo $value ? ' crafted-icon-has-icon' : ''; ?>">
				<i class="crafted-icon-preview <?php echo esc_attr( $value ); ?>" aria-hidden="true"></i>
				<input type="text"
					id="crafted-menu-icon-<?php echo esc_attr( $item_id ); ?>"
					name="crafted-menu-icon[<?php echo esc_attr( $item_id ); ?>]"
					value="<?php echo esc_attr( $value ); ?>"
					placeholder="<?php esc_attr_e( 'No icon selected', 'crafted' ); ?>"
					class="crafted-icon-input"
					readonly />
			</span>
			<button type="button" class="button button-primary crafted-icon-open" data-item-id="<?php echo esc_attr( $item_id ); ?>">
				<?php esc_html_e( 'Pick', 'crafted' ); ?>
			</button>
			<button type="button" class="button crafted-icon-clear" data-item-id="<?php echo esc_attr( $item_id ); ?>">
				<?php esc_html_e( 'Clear', 'crafted' ); ?>
			</button>
		</span>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'crafted_menu_item_icon_field', 10, 4 );

/**
 * Save the icon field for a menu item.
 */
function crafted_save_menu_item_icon( $menu_id, $menu_item_db_id ) {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	// Verify the menu-edit nonce (in addition to core's own check).
	if ( ! isset( $_POST['update-nav-menu-nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['update-nav-menu-nonce'] ) ), 'update-nav_menu' ) ) {
		return;
	}
	if ( ! isset( $_POST['crafted-menu-icon'][ $menu_item_db_id ] ) ) {
		return;
	}

	$icon = crafted_normalize_menu_icon( wp_unslash( $_POST['crafted-menu-icon'][ $menu_item_db_id ] ) );
	if ( '' === $icon ) {
		delete_post_meta( $menu_item_db_id, '_crafted_menu_icon' );
	} else {
		update_post_meta( $menu_item_db_id, '_crafted_menu_icon', $icon );
	}
}
add_action( 'wp_update_nav_menu_item', 'crafted_save_menu_item_icon', 10, 2 );

/**
 * Enqueue the icon picker assets on the Appearance > Menus screen only.
 */
function crafted_menu_icon_picker_assets( $hook ) {
	if ( 'nav-menus.php' !== $hook ) {
		return;
	}

	wp_enqueue_style(
		'crafted-fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
		[],
		'6.5.2'
	);

	wp_enqueue_style(
		'crafted-menu-icon-picker',
		CRAFTED_URI . '/assets/css/menu-icon-picker.css',
		[ 'crafted-fontawesome' ],
		crafted_asset_version( 'assets/css/menu-icon-picker.css' )
	);

	wp_enqueue_script(
		'crafted-menu-icon-picker',
		CRAFTED_URI . '/assets/js/menu-icon-picker.js',
		[ 'jquery' ],
		crafted_asset_version( 'assets/js/menu-icon-picker.js' ),
		true
	);

	wp_localize_script(
		'crafted-menu-icon-picker',
		'craftedMenuIcon',
		[
			'i18n' => [
				'noResults' => esc_html__( 'No icons found.', 'crafted' ),
			],
		]
	);
}
add_action( 'admin_enqueue_scripts', 'crafted_menu_icon_picker_assets' );

/**
 * Render the icon picker modal in the menus screen footer.
 */
function crafted_menu_icon_picker_modal() {
	?>
	<div id="crafted-icon-picker-modal" class="crafted-icon-modal-overlay" style="display:none;">
		<div class="crafted-icon-modal-box">
			<div class="crafted-icon-modal-header">
				<h3><?php esc_html_e( 'Select Icon', 'crafted' ); ?></h3>
				<button type="button" class="crafted-icon-modal-close" aria-label="<?php esc_attr_e( 'Close', 'crafted' ); ?>">&times;</button>
			</div>
			<div class="crafted-icon-modal-search">
				<input type="text" id="crafted-icon-search" placeholder="<?php esc_attr_e( 'Search icons... (e.g. home, user, cart)', 'crafted' ); ?>">
			</div>
			<div class="crafted-icon-modal-body">
				<div id="crafted-icon-grid" class="crafted-icon-grid"></div>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'admin_footer-nav-menus.php', 'crafted_menu_icon_picker_modal' );
