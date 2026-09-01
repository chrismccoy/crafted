<?php
/**
 * The site footer: copyright + footer menu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="border-t border-zinc-200 py-8 mt-16">
	<div class="max-w-content mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4 text-[13px] text-zinc-500">
		<p>
			<?php
			printf(
				esc_html__( '© %1$s %2$s. All rights reserved.', 'crafted' ),
				esc_html( date_i18n( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
		<?php
		if ( has_nav_menu( 'footer' ) ) {
			wp_nav_menu(
				[
					'theme_location'      => 'footer',
					'container'           => 'nav',
					'container_class'     => 'flex',
					'container_aria_label' => esc_attr__( 'Footer', 'crafted' ),
					'menu_class'          => 'flex items-center gap-6 font-mono text-[11px] uppercase tracking-widest',
					'items_wrap'          => '<ul class="%2$s">%3$s</ul>',
					'depth'               => 1,
					'walker'              => new Crafted_Walker_Nav(),
					'link_class'          => 'hover:text-zinc-900 inline-flex items-center gap-1.5',
					'link_active_class'   => 'text-zinc-900',
					'fallback_cb'         => false,
				]
			);
		}
		?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
