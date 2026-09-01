<?php
/**
 * Single product.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary"<?php echo crafted_accent_style_attr(); ?>>
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content-single-product' );
	endwhile;
	?>
</main>
<?php
get_footer();
