<?php
/**
 * Schema.org JSON-LD output.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print a JSON-LD script block.
 */
function crafted_print_jsonld( $data ) {
	if ( empty( $data ) ) {
		return;
	}
	echo '<script type="application/ld+json">'
		. wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
		. '</script>' . "\n";
}

/**
 * Output structured data for the current view.
 */
function crafted_output_schema() {
	if ( is_front_page() || is_home() ) {
		crafted_print_jsonld(
			[
				'@context' => 'https://schema.org',
				'@type'    => 'WebSite',
				'name'     => get_bloginfo( 'name' ),
				'url'      => home_url( '/' ),
				'description' => get_bloginfo( 'description' ),
				'potentialAction' => [
					'@type'       => 'SearchAction',
					'target'      => [
						'@type'       => 'EntryPoint',
						'urlTemplate' => home_url( '/?s={search_term_string}' ),
					],
					'query-input' => 'required name=search_term_string',
				],
			]
		);
		return;
	}

	if ( ! is_singular( 'post' ) ) {
		return;
	}

	$post_id   = get_the_ID();
	$thumbnail = get_the_post_thumbnail_url( $post_id, 'full' );

	$price = preg_replace( '/[^0-9.]/', '', (string) get_post_meta( $post_id, 'crafted_price', true ) );
	$node  = [
		'@context'            => 'https://schema.org',
		'@type'               => 'SoftwareApplication',
		'name'                => get_the_title(),
		'description'         => wp_strip_all_tags( get_the_excerpt() ),
		'url'                 => get_permalink(),
		'applicationCategory' => 'DeveloperApplication',
		'softwareVersion'     => (string) get_post_meta( $post_id, 'crafted_version', true ),
		'operatingSystem'     => 'WordPress',
	];
	if ( $thumbnail ) {
		$node['image'] = $thumbnail;
	}
	if ( $price ) {
		$node['offers'] = [
			'@type'         => 'Offer',
			'price'         => $price,
			'priceCurrency' => 'USD',
			'url'           => get_permalink(),
		];
	}
	crafted_print_jsonld( $node );

	crafted_print_breadcrumb_schema( $post_id );
}
add_action( 'wp_head', 'crafted_output_schema', 20 );

/**
 * Output a BreadcrumbList node for a single post.
 */
function crafted_print_breadcrumb_schema( $post_id ) {
	$items = [];
	$pos   = 1;

	$items[] = [
		'@type'    => 'ListItem',
		'position' => $pos++,
		'name'     => __( 'Products', 'crafted' ),
		'item'     => home_url( '/' ),
	];

	$cats = get_the_category( $post_id );
	if ( ! empty( $cats ) ) {
		$items[] = [
			'@type'    => 'ListItem',
			'position' => $pos++,
			'name'     => $cats[0]->name,
			'item'     => get_category_link( $cats[0]->term_id ),
		];
	}

	$items[] = [
		'@type'    => 'ListItem',
		'position' => $pos,
		'name'     => get_the_title( $post_id ),
		'item'     => get_permalink( $post_id ),
	];

	crafted_print_jsonld(
		[
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		]
	);
}
