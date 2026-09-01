<?php
/**
 * Media output filters.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render [gallery] as the Crafted grid.
 */
function crafted_post_gallery( $output, $attr ) {
	$post = get_post();

	$atts = shortcode_atts(
		[
			'ids'     => '',
			'include' => '',
			'orderby' => 'menu_order ID',
			'order'   => 'ASC',
			'link'    => 'file',
			'size'    => 'crafted-gallery',
		],
		$attr,
		'gallery'
	);

	$ids = $atts['include'] ? $atts['include'] : $atts['ids'];
	if ( $ids ) {
		$include     = wp_parse_id_list( $ids );
		$attachments = get_posts(
			[
				'include'        => $include,
				'post_type'      => 'attachment',
				'post_mime_type' => 'image',
				'orderby'        => 'post__in',
				'posts_per_page' => count( $include ),
			]
		);
	} else {
		$attachments = get_children(
			[
				'post_parent'    => $post ? $post->ID : 0,
				'post_type'      => 'attachment',
				'post_mime_type' => 'image',
				'orderby'        => $atts['orderby'],
				'order'          => $atts['order'],
				'numberposts'    => 200,
			]
		);
	}

	if ( empty( $attachments ) ) {
		return $output;
	}

	$items = '';
	$index = 0;
	foreach ( $attachments as $id => $attachment ) {
		$att_id = is_object( $attachment ) ? $attachment->ID : $id;

		$eager = ( $index < 4 );
		$img   = wp_get_attachment_image(
			$att_id,
			$atts['size'],
			false,
			[
				'class'         => 'w-full h-full object-cover',
				'loading'       => $eager ? 'eager' : 'lazy',
				'decoding'      => 'async',
				'fetchpriority' => $eager ? 'high' : 'low',
			]
		);
		++$index;
		if ( ! $img ) {
			continue;
		}

		if ( 'none' === $atts['link'] ) {
			$items .= '<div class="block aspect-square rounded-xl overflow-hidden border border-zinc-200 bg-zinc-100">' . $img . '</div>';
			continue;
		}

		$href = ( 'file' === $atts['link'] )
			? (string) wp_get_attachment_url( $att_id )
			: (string) get_attachment_link( $att_id );

		$items .= sprintf(
			'<a href="%1$s" class="block aspect-square rounded-xl overflow-hidden border border-zinc-200 bg-zinc-100 hover:opacity-90 transition">%2$s</a>',
			esc_url( $href ),
			$img
		);
	}

	return '<div class="gallery grid grid-cols-2 sm:grid-cols-4 gap-3">' . $items . '</div>';
}
add_filter( 'post_gallery', 'crafted_post_gallery', 10, 2 );

/**
 * Restyle the self hosted video shortcode output to match the design.
 */
function crafted_video_shortcode( $output, $atts, $video, $post_id, $library ) {
	$output = preg_replace(
		'/class="wp-video-shortcode/',
		'class="wp-video-shortcode w-full h-auto rounded-2xl border border-zinc-200 bg-black',
		$output,
		1
	);

	return '<figure class="crafted-video">' . $output . '</figure>';
}
add_filter( 'wp_video_shortcode', 'crafted_video_shortcode', 10, 5 );
