<?php
/**
 * 404 not found template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary">
	<section class="max-w-content mx-auto px-6 pt-20 md:pt-28 pb-24">
		<div class="max-w-[560px]">
			<p class="text-[12px] font-mono uppercase tracking-widest text-zinc-400">404</p>
			<h1 class="mt-4 text-[42px] md:text-[60px] font-[700] leading-[0.92] tracking-[-0.04em]"><?php esc_html_e( 'Page not found', 'crafted' ); ?></h1>
			<p class="mt-6 text-[17px] leading-7 text-zinc-500"><?php esc_html_e( 'The page you’re after moved or never existed. Try a search, or head back to the catalogue.', 'crafted' ); ?></p>

			<div class="mt-8"><?php get_search_form(); ?></div>

			<div class="mt-8 flex flex-wrap items-center gap-2">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="h-11 px-5 inline-flex items-center gap-2 rounded-full bg-zinc-900 text-white text-[14px] font-medium hover:bg-black transition">
					<?php crafted_icon( 'grid', 16 ); ?><?php esc_html_e( 'All products', 'crafted' ); ?>
				</a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
