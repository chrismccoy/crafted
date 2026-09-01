<?php
/**
 * A single download tile on the Downloads page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! isset( $crafted_item ) ) {
	$crafted_item = isset( $args['item'] ) ? $args['item'] : [];
}
if ( empty( $crafted_item['file_url'] ) ) {
	return;
}

$crafted_accent = ! empty( $crafted_item['accent'] ) ? $crafted_item['accent'] : 'zinc';
$crafted_tile   = crafted_accent_tile_classes( $crafted_accent, true );

$crafted_meta = array_filter(
	[
		$crafted_item['version'] ? 'v' . $crafted_item['version'] : '',
		$crafted_item['size'],
		$crafted_item['format'],
	]
);
?>
<div class="group flex flex-col rounded-2xl border border-zinc-200 bg-white p-5 hover:border-zinc-900 hover:shadow-soft transition">
	<div class="flex items-start justify-between gap-3">
		<span class="w-12 h-12 rounded-xl grid place-items-center shrink-0 <?php echo esc_attr( $crafted_tile ); ?>"><?php crafted_icon( 'box', 22 ); ?></span>
		<a href="<?php echo esc_url( $crafted_item['file_url'] ); ?>" download aria-label="<?php echo esc_attr( sprintf( __( 'Download %s', 'crafted' ), $crafted_item['title'] ) ); ?>" class="w-10 h-10 rounded-full bg-zinc-900 text-white grid place-items-center group-hover:bg-black transition shrink-0"><?php crafted_icon( 'download', 17 ); ?></a>
	</div>
	<span class="block font-semibold text-[15px] tracking-tight mt-4">
		<a href="<?php echo esc_url( get_permalink( $crafted_item['id'] ) ); ?>" class="hover:underline decoration-zinc-300 underline-offset-2"><?php echo esc_html( $crafted_item['title'] ); ?></a>
	</span>
	<?php if ( $crafted_item['excerpt'] ) : ?>
		<span class="block text-[13px] leading-6 text-zinc-500 mt-1"><?php echo esc_html( $crafted_item['excerpt'] ); ?></span>
	<?php endif; ?>
	<?php if ( ! empty( $crafted_meta ) ) : ?>
		<span class="mt-auto pt-4 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[11px] font-mono text-zinc-400">
			<?php
			$crafted_first = true;
			foreach ( $crafted_meta as $crafted_m ) :
				if ( ! $crafted_first ) :
					?><span class="text-zinc-300">·</span><?php
				endif;
				$crafted_first = false;
				?>
				<span><?php echo esc_html( $crafted_m ); ?></span>
			<?php endforeach; ?>
		</span>
	<?php endif; ?>
</div>
