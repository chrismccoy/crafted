<?php
/**
 * Main template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary"<?php echo crafted_accent_style_attr();?>>

	<?php get_template_part( 'template-parts/hero-filter' ); ?>

	<?php get_template_part( 'template-parts/loop-products' ); ?>

</main>
<?php
get_footer();
