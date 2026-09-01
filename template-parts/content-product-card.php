<?php
/**
 * Product card for catalogue grids (index, archives, search).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crafted_cats   = get_the_category();
$crafted_cat    = ! empty( $crafted_cats ) ? $crafted_cats[0] : null;
$crafted_slug   = ! empty( $crafted_cats ) ? implode( ' ', wp_list_pluck( $crafted_cats, 'slug' ) ) : '';
$crafted_accent = $crafted_cat ? crafted_get_category_accent( $crafted_cat->term_id ) : 'zinc';
$crafted_dark   = '1' === get_post_meta( get_the_ID(), 'crafted_featured', true );

$crafted_tile = $crafted_dark
	? 'bg-white/10 border-white/10 text-white'
	: crafted_accent_tile_classes( $crafted_accent );

$crafted_price = (string) get_post_meta( get_the_ID(), 'crafted_price', true );
$crafted_note  = (string) get_post_meta( get_the_ID(), 'crafted_price_note', true );
$crafted_sub   = (string) get_post_meta( get_the_ID(), 'crafted_subtitle', true );
if ( '' === $crafted_sub ) {
	$crafted_sub = get_the_excerpt();
}
$crafted_tags = get_the_tags();

$crafted_card_cls  = $crafted_dark ? 'bg-zinc-900 border-zinc-800 text-white' : 'bg-white border-zinc-200 hover:border-zinc-300';
$crafted_title_cls = $crafted_dark ? 'text-white hover:underline decoration-zinc-500 underline-offset-2' : 'hover:underline decoration-zinc-300 underline-offset-2';
$crafted_desc_cls  = $crafted_dark ? 'text-zinc-400' : 'text-zinc-500';
$crafted_chip_cls  = $crafted_dark ? 'bg-white/5 border-white/10 text-white hover:border-white/30' : 'bg-zinc-50 border-zinc-200 hover:border-zinc-900';
$crafted_foot_cls  = $crafted_dark ? 'bg-white/[0.04] border-white/10' : 'bg-surface-muted border-zinc-100';
$crafted_cta_cls   = $crafted_dark
	? 'border-white/20 text-white group-hover:bg-white group-hover:text-zinc-900 group-hover:border-white'
	: 'border-zinc-200 text-zinc-900 group-hover:bg-zinc-900 group-hover:text-white group-hover:border-zinc-900';
?>
<article data-category="<?php echo esc_attr( $crafted_slug ); ?>" class="group relative rounded-card border overflow-hidden hover:shadow-soft transition-all duration-300 <?php echo esc_attr( $crafted_card_cls ); ?>">
	<div class="p-6">
		<div class="flex items-start justify-between">
			<div class="w-11 h-11 rounded-xl grid place-items-center border <?php echo esc_attr( $crafted_tile ); ?>">
				<?php crafted_icon( crafted_product_icon(), 20 ); ?>
			</div>
			<?php crafted_category_badge( null, $crafted_dark, true ); ?>
		</div>
		<h3 class="mt-6 text-[18px] font-semibold tracking-tight">
			<a href="<?php the_permalink(); ?>" class="<?php echo esc_attr( $crafted_title_cls ); ?>"><?php the_title(); ?></a>
		</h3>
		<?php if ( $crafted_sub ) : ?>
			<p class="mt-2 text-[14px] leading-6 <?php echo esc_attr( $crafted_desc_cls ); ?>"><?php echo esc_html( $crafted_sub ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $crafted_tags ) ) : ?>
			<div class="mt-4 flex flex-wrap gap-1.5">
				<?php foreach ( array_slice( $crafted_tags, 0, 2 ) as $crafted_tag ) : ?>
					<a href="<?php echo esc_url( get_tag_link( $crafted_tag->term_id ) ); ?>" class="text-[11px] px-2 py-1 rounded-full border inline-flex items-center gap-1 transition <?php echo esc_attr( $crafted_chip_cls ); ?>">
						<?php crafted_icon( 'hashtag', 10, 'opacity-60' ); ?><?php echo esc_html( $crafted_tag->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<div class="px-6 py-4 border-t flex items-center justify-between <?php echo esc_attr( $crafted_foot_cls ); ?>">
		<span class="text-[13px] font-medium">
			<?php echo esc_html( $crafted_price ); ?>
			<?php if ( $crafted_note ) : ?><span class="text-zinc-400 font-normal">/ <?php echo esc_html( $crafted_note ); ?></span><?php endif; ?>
		</span>
		<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1 h-8 pl-3.5 pr-3 rounded-full border text-[12px] font-medium transition <?php echo esc_attr( $crafted_cta_cls ); ?>">
			<?php esc_html_e( 'View details', 'crafted' ); ?> <?php crafted_icon( 'arrow', 13, 'group-hover:translate-x-0.5 transition' ); ?>
		</a>
	</div>
</article>
