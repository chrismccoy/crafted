<?php
/**
 * Template tags
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'crafted_icon' ) ) :
	/**
	 * Echo an inline icon
	 */
	function crafted_icon( $name, $size = 16, $class = '' ) {
		echo crafted_get_icon( $name, $size, $class );
	}
endif;

if ( ! function_exists( 'crafted_badge_classes' ) ) :
	/**
	 * Badge utility classes for a category accent slug
	 */
	function crafted_badge_classes( $slug ) {
		$map = [
			'emerald' => 'bg-emerald-600 text-white',
			'amber'   => 'bg-yellow-400 text-zinc-900',
			'blue'    => 'bg-blue-600 text-white',
			'rose'    => 'bg-rose-600 text-white',
			'teal'    => 'bg-teal-600 text-white',
		];

		return isset( $map[ $slug ] ) ? $map[ $slug ] : 'bg-zinc-900 text-white';
	}
endif;

if ( ! function_exists( 'crafted_category_badge' ) ) :
	/**
	 * Category badge pill linking to the category archive
	 */
	function crafted_category_badge( $post_id = null, $dark = false, $link = true ) {
		$post_id = $post_id ? $post_id : get_the_ID();
		$cats    = get_the_category( $post_id );
		if ( empty( $cats ) ) {
			return;
		}
		$cat     = $cats[0];
		$accent  = crafted_get_category_accent( $cat->term_id );
		$classes = $dark ? 'bg-white text-zinc-900' : crafted_badge_classes( $accent );
		$icon    = crafted_get_icon( 'folder', 11, '' );

		if ( $link ) {
			printf(
				'<a href="%1$s" class="inline-flex items-center gap-1.5 text-[10px] font-mono px-2.5 py-1 rounded-full %2$s uppercase tracking-widest hover:opacity-80 transition">%3$s%4$s</a>',
				esc_url( get_category_link( $cat->term_id ) ),
				esc_attr( $classes ),
				$icon,
				esc_html( $cat->name )
			);
		} else {
			printf(
				'<span class="inline-flex items-center gap-1.5 text-[10px] font-mono px-2.5 py-1 rounded-full %1$s uppercase tracking-widest">%2$s%3$s</span>',
				esc_attr( $classes ),
				$icon,
				esc_html( $cat->name )
			);
		}
	}
endif;

if ( ! function_exists( 'crafted_breadcrumbs' ) ) :
	/**
	 * Context aware breadcrumb trail. Every crumb links except the current.
	 */
	function crafted_breadcrumbs() {
		$sep   = '<span class="text-zinc-300">/</span>';
		$items = [];

		$home = sprintf( '<a href="%s" class="hover:text-zinc-900">%s</a>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'crafted' ) );

		if ( is_singular( 'post' ) ) {
			$items[] = sprintf( '<a href="%s" class="hover:text-zinc-900">%s</a>', esc_url( home_url( '/' ) ), esc_html__( 'Products', 'crafted' ) );
			$cats    = get_the_category();
			if ( ! empty( $cats ) ) {
				$items[] = sprintf( '<a href="%s" class="text-zinc-900 hover:underline underline-offset-2">%s</a>', esc_url( get_category_link( $cats[0]->term_id ) ), esc_html( $cats[0]->name ) );
			}
			$items[] = sprintf( '<span class="text-zinc-900">%s</span>', esc_html( get_the_title() ) );
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$items[] = sprintf( '<a href="%s" class="hover:text-zinc-900">%s</a>', esc_url( home_url( '/' ) ), esc_html__( 'Products', 'crafted' ) );
			if ( is_tag() ) {
				$items[] = sprintf( '<span class="text-zinc-500">%s</span>', esc_html__( 'Tags', 'crafted' ) );
			}
			$items[] = sprintf( '<span class="text-zinc-900">%s</span>', esc_html( single_term_title( '', false ) ) );
		} elseif ( is_search() ) {
			$items[] = $home;
			$items[] = sprintf( '<span class="text-zinc-900">%s</span>', esc_html__( 'Search', 'crafted' ) );
		} elseif ( is_page() ) {
			$items[] = $home;
			$items[] = sprintf( '<span class="text-zinc-900">%s</span>', esc_html( get_the_title() ) );
		} else {
			$items[] = $home;
			$items[] = sprintf( '<span class="text-zinc-900">%s</span>', esc_html( get_the_archive_title() ) );
		}

		printf(
			'<nav class="flex items-center gap-2 text-[12px] font-mono text-zinc-400" aria-label="%s">%s</nav>',
			esc_attr__( 'Breadcrumb', 'crafted' ),
			implode( ' ' . $sep . ' ', $items ) 
		);
	}
endif;

if ( ! function_exists( 'crafted_pagination' ) ) :
	/**
	 * Numbered pagination for the current query
	 */
	function crafted_pagination( $query = null ) {
		if ( null === $query ) {
			$query = $GLOBALS['wp_query'];
		}

		$total = (int) $query->max_num_pages;
		if ( $total < 2 ) {
			return;
		}

		$current = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
		$range   = 2;

		$pill    = 'inline-flex items-center justify-center h-10 w-10 rounded-full border text-[13px] font-medium transition';
		$capsule = 'inline-flex items-center h-10 px-4 rounded-full border text-[13px] font-medium transition';

		echo '<nav class="mt-12 flex flex-wrap items-center justify-center gap-1.5" aria-label="' . esc_attr__( 'Pagination', 'crafted' ) . '">';

		if ( $current > 1 ) {
			printf(
				'<a href="%1$s" class="%2$s border-zinc-200 bg-white hover:border-zinc-900" rel="prev">%3$s</a>',
				esc_url( get_pagenum_link( $current - 1 ) ),
				esc_attr( $capsule ),
				esc_html__( '← Prev', 'crafted' )
			);
		} else {
			printf(
				'<span class="%1$s border-zinc-200 bg-white text-zinc-300 pointer-events-none">%2$s</span>',
				esc_attr( $capsule ),
				esc_html__( '← Prev', 'crafted' )
			);
		}

		$dots = false;
		for ( $page = 1; $page <= $total; $page++ ) {
			$in_range = ( $page <= 1 + $range ) || ( $page > $total - $range ) || ( abs( $page - $current ) <= $range );
			if ( $in_range ) {
				if ( $page === $current ) {
					printf(
						'<span aria-current="page" class="%1$s border-zinc-900 bg-zinc-900 text-white">%2$s</span>',
						esc_attr( $pill ),
						esc_html( number_format_i18n( $page ) )
					);
				} else {
					printf(
						'<a href="%1$s" class="%2$s border-zinc-200 bg-white hover:border-zinc-900">%3$s</a>',
						esc_url( get_pagenum_link( $page ) ),
						esc_attr( $pill ),
						esc_html( number_format_i18n( $page ) )
					);
				}
				$dots = true;
			} elseif ( $dots ) {
				echo '<span class="inline-flex items-center justify-center h-10 w-10 text-[13px] text-zinc-400" aria-hidden="true">…</span>';
				$dots = false;
			}
		}

		if ( $current < $total ) {
			printf(
				'<a href="%1$s" class="%2$s border-zinc-200 bg-white hover:border-zinc-900" rel="next">%3$s</a>',
				esc_url( get_pagenum_link( $current + 1 ) ),
				esc_attr( $capsule ),
				esc_html__( 'Next →', 'crafted' )
			);
		} else {
			printf(
				'<span class="%1$s border-zinc-200 bg-white text-zinc-300 pointer-events-none">%2$s</span>',
				esc_attr( $capsule ),
				esc_html__( 'Next →', 'crafted' )
			);
		}

		echo '</nav>';
	}
endif;
