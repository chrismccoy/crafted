<?php
/**
 * Reusable content block shortcodes
 *
 * [callout], [download], [product], [features] + [feature],
 * [proscons], [stats], [review]
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all shortcodes.
 */
function crafted_register_shortcodes() {
	add_shortcode( 'callout', 'crafted_sc_callout' );
	add_shortcode( 'download', 'crafted_sc_download' );
	add_shortcode( 'product', 'crafted_sc_product' );
	add_shortcode( 'features', 'crafted_sc_features' );
	add_shortcode( 'feature', 'crafted_sc_feature' );
	add_shortcode( 'proscons', 'crafted_sc_proscons' );
	add_shortcode( 'stats', 'crafted_sc_stats' );
	add_shortcode( 'review', 'crafted_sc_review' );
}
add_action( 'init', 'crafted_register_shortcodes' );

/**
 * Star rating markup (filled polygons).
 */
function crafted_stars_markup( $count, $size = 14 ) {
	$star = sprintf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
		(int) $size
	);

	return str_repeat( $star, max( 0, min( 5, (int) $count ) ) );
}

/**
 * [callout type="tip|info|warning" title=""]content[/callout]
 */
function crafted_sc_callout( $atts, $content = null ) {
	$atts = shortcode_atts(
		[
			'type'  => 'tip',
			'title' => '',
		],
		$atts,
		'callout'
	);

	$map = [
		'tip'     => [
			'border' => 'border-emerald-200',
			'bg'     => 'bg-emerald-50',
			'icon'   => 'text-emerald-600',
			'title'  => 'text-emerald-900',
			'body'   => 'text-emerald-800',
			'label'  => __( 'Tip', 'crafted' ),
			'svg'    => '<path d="M20 6 9 17l-5-5"/>',
		],
		'info'    => [
			'border' => 'border-blue-200',
			'bg'     => 'bg-blue-50',
			'icon'   => 'text-blue-600',
			'title'  => 'text-blue-900',
			'body'   => 'text-blue-800',
			'label'  => __( 'Good to know', 'crafted' ),
			'svg'    => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>',
		],
		'warning' => [
			'border' => 'border-amber-200',
			'bg'     => 'bg-amber-50',
			'icon'   => 'text-amber-600',
			'title'  => 'text-amber-900',
			'body'   => 'text-amber-800',
			'label'  => __( 'Heads up', 'crafted' ),
			'svg'    => '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/>',
		],
	];

	$type = isset( $map[ $atts['type'] ] ) ? $atts['type'] : 'tip';
	$c    = $map[ $type ];
	$title = '' !== $atts['title'] ? $atts['title'] : $c['label'];

	$icon = sprintf(
		'<svg class="%1$s shrink-0 mt-0.5" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
		esc_attr( $c['icon'] ),
		$c['svg']
	);

	return sprintf(
		'<div class="flex gap-3 rounded-2xl border %1$s %2$s p-4">%3$s<div><p class="text-[14px] font-semibold %4$s">%5$s</p><p class="mt-0.5 text-[13px] leading-6 %6$s">%7$s</p></div></div>',
		esc_attr( $c['border'] ),
		esc_attr( $c['bg'] ),
		$icon,
		esc_attr( $c['title'] ),
		esc_html( $title ),
		esc_attr( $c['body'] ),
		wp_kses_post( do_shortcode( (string) $content ) )
	);
}

/**
 * [download type="button|card" variant="solid|outline|accent" url="" label="" meta=""]
 */
function crafted_sc_download( $atts ) {
	$atts = shortcode_atts(
		[
			'type'    => 'button',
			'variant' => 'solid',
			'url'     => '#',
			'label'   => __( 'Download', 'crafted' ),
			'meta'    => '',
		],
		$atts,
		'download'
	);

	$tray = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg>';

	if ( 'card' === $atts['type'] ) {
		$file  = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>';
		$arrow = '<svg class="text-zinc-400 group-hover:text-zinc-900 transition shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg>';

		return sprintf(
			'<a href="%1$s" class="!no-underline group flex items-center gap-4 rounded-2xl border border-zinc-200 bg-white p-4 hover:border-zinc-900 hover:shadow-soft transition"><span class="w-11 h-11 rounded-xl bg-zinc-900 !text-white grid place-items-center shrink-0">%2$s</span><span class="min-w-0 flex-1"><span class="block !text-zinc-900 font-semibold text-[14px]">%3$s</span><span class="block text-[12px] text-zinc-500 font-mono">%4$s</span></span>%5$s</a>',
			esc_url( $atts['url'] ),
			$file,
			esc_html( $atts['label'] ),
			esc_html( $atts['meta'] ),
			$arrow
		);
	}

	$variants = [
		'solid'   => 'bg-zinc-900 !text-white hover:bg-black',
		'outline' => 'border border-zinc-200 bg-white !text-zinc-900 hover:border-zinc-900',
		'accent'  => 'bg-emerald-600 !text-white hover:bg-emerald-700',
	];
	$variant = isset( $variants[ $atts['variant'] ] ) ? $variants[ $atts['variant'] ] : $variants['solid'];

	return sprintf(
		'<a href="%1$s" class="!no-underline inline-flex items-center gap-2 h-11 px-5 rounded-full %2$s text-[14px] font-semibold transition">%3$s%4$s</a>',
		esc_url( $atts['url'] ),
		esc_attr( $variant ),
		$tray,
		esc_html( $atts['label'] )
	);
}

/**
 * [product image="" title="" category="" price="" rating="5" reviews="" url="" ]
 */
function crafted_sc_product( $atts ) {
	$atts = shortcode_atts(
		[
			'image'    => '',
			'title'    => __( 'Product name', 'crafted' ),
			'category' => '',
			'price'    => '',
			'rating'   => '5',
			'reviews'  => '',
			'url'      => '#',
		],
		$atts,
		'product'
	);

	// width/height reserve the box before the image loads, so the card does not
	// shift once it arrives (CLS). Values match the rendered 170x176 tile.
	$image = $atts['image']
		? sprintf( '<img src="%s" alt="" width="170" height="176" class="w-full h-44 sm:h-full object-cover" loading="lazy" decoding="async" />', esc_url( $atts['image'] ) )
		: '<span class="w-full h-44 sm:h-full bg-zinc-100"></span>';

	$badge = '';
	if ( $atts['category'] ) {
		$badge = sprintf(
			'<span class="inline-flex items-center gap-1.5 text-[10px] font-mono px-2.5 py-1 rounded-full bg-zinc-900 !text-white uppercase tracking-widest">%1$s%2$s</span>',
			crafted_get_icon( 'folder', 11, '' ),
			esc_html( $atts['category'] )
		);
	}

	$rating_row = sprintf(
		'<div class="mt-1.5 flex items-center gap-2"><span class="inline-flex text-amber-500">%1$s</span><span class="text-[12px] text-zinc-500">%2$s</span></div>',
		crafted_stars_markup( (int) $atts['rating'], 14 ),
		esc_html( trim( $atts['rating'] . ( $atts['reviews'] ? ' · ' . $atts['reviews'] : '' ) ) )
	);

	return sprintf(
		'<div class="rounded-3xl border border-zinc-200 bg-white overflow-hidden grid sm:grid-cols-[170px_1fr]">%1$s<div class="p-5">%2$s<p class="mt-3 text-[18px] font-bold tracking-tight">%3$s</p>%4$s<div class="mt-4 flex items-center justify-between gap-4"><span class="text-[22px] font-bold tracking-tight">%5$s</span><a href="%6$s" class="!no-underline inline-flex items-center gap-2 h-10 px-4 rounded-full bg-zinc-900 !text-white text-[13px] font-semibold hover:bg-black transition">%7$s</a></div></div></div>',
		$image,
		$badge,
		esc_html( $atts['title'] ),
		$rating_row,
		esc_html( $atts['price'] ),
		esc_url( $atts['url'] ),
		esc_html__( 'Buy now', 'crafted' )
	);
}

/**
 * [features] wrapper - two-up grid of [feature] items.
 */
function crafted_sc_features( $atts, $content = null ) {
	return '<div class="grid sm:grid-cols-2 gap-3">' . do_shortcode( (string) $content ) . '</div>';
}

/**
 * [feature icon="bolt" title=""]description[/feature]
 */
function crafted_sc_feature( $atts, $content = null ) {
	$atts = shortcode_atts(
		[
			'icon'  => 'bolt',
			'title' => '',
		],
		$atts,
		'feature'
	);

	$icon = crafted_get_icon( $atts['icon'], 17, '' );
	if ( '' === $icon ) {
		$icon = crafted_get_icon( 'check', 17, '' );
	}

	return sprintf(
		'<div class="rounded-2xl border border-zinc-200 bg-white p-5"><span class="w-9 h-9 rounded-xl bg-zinc-50 border border-zinc-200 grid place-items-center">%1$s</span><p class="mt-3 text-[14px] font-semibold">%2$s</p><p class="mt-1 text-[13px] leading-6 text-zinc-500">%3$s</p></div>',
		$icon,
		esc_html( $atts['title'] ),
		esc_html( wp_strip_all_tags( (string) $content ) )
	);
}

/**
 * [proscons pros="a|b|c" cons="x|y"]
 */
function crafted_sc_proscons( $atts ) {
	$atts = shortcode_atts(
		[
			'pros' => '',
			'cons' => '',
		],
		$atts,
		'proscons'
	);

	$check = '<svg class="text-emerald-500 shrink-0 mt-0.5" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
	$cross = '<svg class="text-red-400 shrink-0 mt-0.5" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>';

	$rows = function ( $list, $icon ) {
		$out = '';
		foreach ( array_filter( array_map( 'trim', explode( '|', $list ) ) ) as $item ) {
			$out .= '<div class="flex gap-2">' . $icon . esc_html( $item ) . '</div>';
		}
		return $out;
	};

	return sprintf(
		'<div class="grid sm:grid-cols-2 gap-3"><div class="rounded-2xl border border-zinc-200 bg-white p-5"><p class="text-[12px] font-mono uppercase tracking-widest text-emerald-600">%1$s</p><div class="mt-3 space-y-2 text-[13px] text-zinc-600">%2$s</div></div><div class="rounded-2xl border border-zinc-200 bg-white p-5"><p class="text-[12px] font-mono uppercase tracking-widest text-red-500">%3$s</p><div class="mt-3 space-y-2 text-[13px] text-zinc-600">%4$s</div></div></div>',
		esc_html__( 'Pros', 'crafted' ),
		$rows( $atts['pros'], $check ),
		esc_html__( 'Cons', 'crafted' ),
		$rows( $atts['cons'], $cross )
	);
}

/**
 * [stats items="2.4kb:gzipped, 0:dependencies, 100:Lighthouse"]
 */
function crafted_sc_stats( $atts ) {
	$atts = shortcode_atts( [ 'items' => '' ], $atts, 'stats' );

	$cells = '';
	foreach ( array_filter( array_map( 'trim', explode( ',', $atts['items'] ) ) ) as $pair ) {
		$parts = array_map( 'trim', explode( ':', $pair, 2 ) );
		$value = $parts[0];
		$label = isset( $parts[1] ) ? $parts[1] : '';
		$cells .= sprintf(
			'<div class="p-5"><p class="text-[26px] font-bold tracking-tight">%1$s</p><p class="text-[12px] text-zinc-500 mt-0.5">%2$s</p></div>',
			esc_html( $value ),
			esc_html( $label )
		);
	}

	return '<div class="grid grid-cols-3 rounded-2xl border border-zinc-200 bg-white divide-x divide-zinc-100 text-center">' . $cells . '</div>';
}

/**
 * [review name="" rating="5" avatar=""]quote[/review]
 */
function crafted_sc_review( $atts, $content = null ) {
	$atts = shortcode_atts(
		[
			'name'   => '',
			'rating' => '5',
			'avatar' => '',
		],
		$atts,
		'review'
	);

	$parts    = preg_split( '/\s+/', trim( $atts['name'] ) );
	$monogram = strtoupper( substr( $parts[0], 0, 1 ) . ( isset( $parts[1] ) ? substr( $parts[1], 0, 1 ) : '' ) );
	$avatar   = $atts['avatar']
		? sprintf( '<span class="w-9 h-9 rounded-full overflow-hidden shrink-0"><img src="%s" alt="" width="36" height="36" class="w-full h-full object-cover" loading="lazy" decoding="async" /></span>', esc_url( $atts['avatar'] ) )
		: sprintf( '<span class="w-9 h-9 rounded-full bg-zinc-200 text-zinc-600 grid place-items-center text-[12px] font-semibold">%s</span>', esc_html( $monogram ) );

	return sprintf(
		'<div class="rounded-2xl border border-zinc-200 bg-white p-5"><div class="flex items-center gap-3">%1$s<div class="leading-tight"><p class="text-[14px] font-medium text-zinc-900">%2$s</p><span class="inline-flex text-amber-500 mt-0.5">%3$s</span></div></div><p class="mt-3 text-[14px] leading-6 text-zinc-600">%4$s</p></div>',
		$avatar,
		esc_html( $atts['name'] ),
		crafted_stars_markup( (int) $atts['rating'], 12 ),
		esc_html( wp_strip_all_tags( (string) $content ) )
	);
}
