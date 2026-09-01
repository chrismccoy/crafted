<?php
/**
 * Product grid loop with client filter empty state and pagination.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="max-w-content mx-auto px-6 pb-24">
	<?php if ( have_posts() ) : ?>

		<?php if ( ! is_front_page() && ! is_home() ) : ?>
			<?php
			if ( is_tag() ) {
				$crafted_grid_label = esc_html__( 'Tagged products', 'crafted' );
			} elseif ( is_category() ) {
				$crafted_grid_label = sprintf( esc_html__( 'In %s', 'crafted' ), esc_html( single_cat_title( '', false ) ) );
			} elseif ( is_search() ) {
				$crafted_grid_label = esc_html__( 'Search results', 'crafted' );
			} else {
				$crafted_grid_label = sprintf( esc_html__( 'In %s', 'crafted' ), esc_html( wp_strip_all_tags( get_the_archive_title() ) ) );
			}
			?>
			<div class="flex items-center justify-between mb-5">
				<p class="text-[12px] font-mono uppercase tracking-widest text-zinc-400">
					<?php echo esc_html( $crafted_grid_label ); ?>
				</p>
				<p class="text-[12px] font-mono text-zinc-500">
					<?php
					printf(
						esc_html__( '%s shown', 'crafted' ),
						esc_html( number_format_i18n( $GLOBALS['wp_query']->post_count ) )
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content-product-card' );
			endwhile;
			?>
		</div>

		<?php crafted_pagination(); ?>

	<?php else : ?>
		<?php get_template_part( 'template-parts/content-none' ); ?>
	<?php endif; ?>
</section>
