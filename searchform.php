<?php
/**
 * Custom search form
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crafted_search_id = 'crafted-search-' . wp_unique_id();
?>
<form role="search" method="get" class="flex items-center gap-2 w-full max-w-md" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $crafted_search_id ); ?>" class="sr-only"><?php esc_html_e( 'Search for:', 'crafted' ); ?></label>
	<div class="relative flex-1">
		<span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-400"><?php crafted_icon( 'search', 16 ); ?></span>
		<input id="<?php echo esc_attr( $crafted_search_id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" class="w-full h-11 pl-10 pr-3.5 rounded-xl border border-zinc-200 text-[14px] placeholder:text-zinc-400 focus:border-zinc-900 transition" placeholder="<?php esc_attr_e( 'Search…', 'crafted' ); ?>" />
	</div>
	<button type="submit" class="h-11 px-5 rounded-full bg-zinc-900 text-white text-[13px] font-medium hover:bg-black transition shrink-0"><?php esc_html_e( 'Search', 'crafted' ); ?></button>
</form>
