<?php
/**
 * The site header
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crafted_tagline = crafted_option( 'crafted_tagline_text', 'Tiny Tagline' );
$crafted_tag_ico = crafted_option( 'crafted_tagline_icon', 'fa-solid fa-bolt' );
$crafted_contact_url = crafted_contact_url();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-canvas text-zinc-900 antialiased selection:bg-zinc-900 selection:text-white' ); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'crafted' ); ?></a>

<header class="sticky top-0 z-50 backdrop-blur-xl bg-canvas/80 border-b border-zinc-200">
	<div class="max-w-content mx-auto px-6 h-[64px] flex items-center justify-between">
		<div class="flex items-center gap-3">
			<?php if ( has_custom_logo() ) : ?>
				<span class="crafted-logo inline-flex"><?php the_custom_logo(); ?></span>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="w-8 h-8 rounded-lg bg-zinc-900 text-white grid place-items-center font-bold text-[13px]"><?php echo esc_html( strtoupper( substr( get_bloginfo( 'name' ), 0, 1 ) ) . '/' ); ?></a>
			<?php endif; ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="font-semibold tracking-tight"><?php bloginfo( 'name' ); ?></a>
			<?php if ( '' !== $crafted_tagline ) : ?>
				<span class="hidden md:inline-flex items-center gap-1 ml-3 text-[11px] font-mono px-2 py-1 rounded-full bg-zinc-900 text-white uppercase tracking-widest">
					<?php if ( $crafted_tag_ico ) : ?><i class="<?php echo esc_attr( $crafted_tag_ico ); ?>" aria-hidden="true"></i><?php endif; ?>
					<?php echo esc_html( $crafted_tagline ); ?>
				</span>
			<?php endif; ?>
		</div>

		<div class="hidden md:flex items-center gap-8">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					[
						'theme_location'      => 'primary',
						'container'           => 'nav',
						'container_class'     => 'flex',
						'container_aria_label' => esc_attr__( 'Primary', 'crafted' ),
						'menu_class'          => 'flex items-center gap-8 text-[14px] font-medium text-zinc-500',
						'items_wrap'          => '<ul class="%2$s">%3$s</ul>',
						'depth'               => 1,
						'walker'              => new Crafted_Walker_Nav(),
						'link_class'          => 'hover:text-zinc-900 transition inline-flex items-center gap-1.5',
						'link_active_class'   => 'text-zinc-900',
						'fallback_cb'         => false,
					]
				);
			}
			?>
			<a href="<?php echo esc_url( $crafted_contact_url ); ?>" class="h-9 px-4 inline-flex items-center rounded-full bg-zinc-900 text-white text-[13px] font-medium hover:bg-black transition"><?php esc_html_e( 'Contact', 'crafted' ); ?></a>
		</div>

		<div class="flex items-center gap-3">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="hidden lg:flex items-center gap-2">
				<label for="crafted-nav-search" class="sr-only"><?php esc_html_e( 'Search products', 'crafted' ); ?></label>
				<div class="relative">
					<span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 pointer-events-none"><?php crafted_icon( 'search', 15 ); ?></span>
					<input id="crafted-nav-search" type="search" name="s" value="" placeholder="<?php esc_attr_e( 'Search products…', 'crafted' ); ?>" class="h-9 w-44 pl-9 pr-3 rounded-full border border-zinc-200 bg-white text-[13px] placeholder:text-zinc-400 focus:border-zinc-900 focus:outline-none transition" />
				</div>
				<button type="submit" class="h-9 px-4 inline-flex items-center rounded-full bg-zinc-900 text-white text-[13px] font-medium hover:bg-black transition shrink-0"><?php esc_html_e( 'Search', 'crafted' ); ?></button>
			</form>
			<button id="menu-toggle" type="button" class="md:hidden w-10 h-10 inline-flex items-center justify-center rounded-full border border-zinc-200 bg-white hover:border-zinc-900 transition" aria-label="<?php esc_attr_e( 'Open menu', 'crafted' ); ?>" aria-expanded="false" aria-controls="mobile-menu">
				<span id="menu-icon-open"><?php crafted_icon( 'menu', 18 ); ?></span>
				<span id="menu-icon-close" class="hidden"><?php crafted_icon( 'close', 18 ); ?></span>
			</button>
		</div>
	</div>

	<?php get_template_part( 'template-parts/mobile-menu' ); ?>
</header>
