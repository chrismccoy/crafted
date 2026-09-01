<?php
/**
 * "No results" state for empty loops.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mt-8 text-center py-16 rounded-card border border-dashed border-zinc-300 bg-white">
	<p class="font-mono text-[12px] uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'Nothing found', 'crafted' ); ?></p>
	<?php if ( is_search() ) : ?>
		<p class="mt-2 text-[14px] text-zinc-500"><?php esc_html_e( 'No results matched your search. Try different keywords.', 'crafted' ); ?></p>
		<div class="mt-6 flex justify-center"><?php get_search_form(); ?></div>
	<?php else : ?>
		<p class="mt-2 text-[14px] text-zinc-500"><?php esc_html_e( 'There’s nothing here yet. Check back soon.', 'crafted' ); ?></p>
	<?php endif; ?>
</div>
