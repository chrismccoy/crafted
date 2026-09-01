<?php
/**
 * Date/author archive and archive fallback
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary"<?php echo crafted_accent_style_attr(); ?>>
	<?php get_template_part( 'template-parts/archive-listing' ); ?>
</main>
<?php
get_footer();
