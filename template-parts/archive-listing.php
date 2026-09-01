<?php
/**
 * Archive listing: product hero + product grid. Used by archive.php,
 * category.php, tag.php, search.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'template-parts/archive-hero' );
get_template_part( 'template-parts/loop-products' );
