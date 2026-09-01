<?php
/**
 * Mobile navigation panel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crafted_contact_url = crafted_contact_url();
?>
<div id="mobile-menu" class="md:hidden hidden border-t border-zinc-200 bg-canvas/95 backdrop-blur-xl">
	<div class="max-w-content mx-auto px-6 py-1">
		<div class="py-3 border-b border-zinc-100">
			<?php get_search_form(); ?>
		</div>
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				[
					'theme_location'      => 'primary',
					'container'           => 'nav',
					'container_aria_label' => esc_attr__( 'Mobile', 'crafted' ),
					'menu_class'          => 'flex flex-col text-[15px] font-medium text-zinc-700',
					'items_wrap'          => '<ul class="%2$s">%3$s</ul>',
					'depth'               => 1,
					'walker'              => new Crafted_Walker_Nav(),
					'link_class'          => 'flex items-center gap-2.5 py-3 border-b border-zinc-100 hover:text-zinc-900',
					'link_active_class'   => 'text-zinc-900',
					'fallback_cb'         => false,
				]
			);
		}
		?>
		<a href="<?php echo esc_url( $crafted_contact_url ); ?>" class="flex items-center gap-2.5 py-3 hover:text-zinc-900 text-[15px] font-medium text-zinc-700">
			<?php crafted_icon( 'mail', 17 ); ?><span><?php esc_html_e( 'Contact', 'crafted' ); ?></span>
		</a>
	</div>
</div>
