<?php
/**
 * Product archive hero
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_tag() ) {
	get_template_part( 'template-parts/archive-hero-tag' );
	return;
}

global $wp_query;
$crafted_total = (int) $wp_query->found_posts;
$crafted_obj   = get_queried_object();
$crafted_current_cat = is_category() ? (int) get_queried_object_id() : 0;

if ( is_category() ) {
	$crafted_cat_name = single_cat_title( '', false );
	$crafted_headline = get_term_meta( get_queried_object_id(), 'crafted_cat_headline', true );
	$crafted_eyebrow  = sprintf( __( 'Category — %s', 'crafted' ), $crafted_cat_name );
	$crafted_title    = $crafted_headline ? $crafted_headline : $crafted_cat_name;
	$crafted_desc     = term_description();
} elseif ( is_tag() ) {
	$crafted_eyebrow = sprintf( __( 'Tag — %s', 'crafted' ), single_tag_title( '', false ) );
	$crafted_title   = single_tag_title( '', false );
	$crafted_desc    = term_description();
} elseif ( is_search() ) {
	$crafted_eyebrow = __( 'Search', 'crafted' );
	$crafted_title   = sprintf(  __( 'Results for “%s”', 'crafted' ), get_search_query() );
	$crafted_desc    = '';
} else {
	$crafted_eyebrow = __( 'Archive', 'crafted' );
	$crafted_title   = wp_strip_all_tags( get_the_archive_title() );
	$crafted_desc    = '';
}

$crafted_seen = [];
$crafted_common_tags = [];
foreach ( $wp_query->posts as $crafted_p ) {
	foreach ( (array) get_the_terms( $crafted_p->ID, 'post_tag' ) as $crafted_t ) {
		if ( ! $crafted_t instanceof WP_Term ) {
			continue;
		}
		if ( ! isset( $crafted_seen[ $crafted_t->term_id ] ) ) {
			$crafted_seen[ $crafted_t->term_id ] = true;
			$crafted_common_tags[]               = $crafted_t;
		}
	}
}
$crafted_common_tags = array_slice( $crafted_common_tags, 0, 6 );

$crafted_switch = get_categories( [ 'hide_empty' => true, 'orderby' => 'name' ] );
?>
<section class="max-w-content mx-auto px-6 pt-12 md:pt-20 pb-10">
	<?php crafted_breadcrumbs(); ?>

	<div class="mt-8 grid md:grid-cols-12 gap-10 items-start">
		<div class="md:col-span-7">
			<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-zinc-200 bg-white text-[11px] font-mono uppercase tracking-wide">
				<span class="w-1.5 h-1.5 rounded-full accent-dot animate-pulse"></span>
				<span><?php echo esc_html( $crafted_eyebrow ); ?></span>
			</div>
			<h1 class="mt-6 text-[42px] md:text-[60px] font-[700] leading-[0.92] tracking-[-0.04em]"><?php echo esc_html( $crafted_title ); ?></h1>
			<?php if ( $crafted_desc ) : ?>
				<p class="mt-6 text-[17px] leading-7 text-zinc-500 max-w-[52ch]"><?php echo esc_html( wp_strip_all_tags( $crafted_desc ) ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $crafted_switch ) ) : ?>
				<div class="mt-8 flex flex-wrap items-center gap-2">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="h-9 px-4 inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-white text-[13px] font-medium transition hover:border-zinc-900">
						<?php crafted_icon( 'grid', 15 ); ?><?php esc_html_e( 'All', 'crafted' ); ?>
					</a>
					<?php foreach ( $crafted_switch as $crafted_sc ) : ?>
						<?php $crafted_is_active = ( $crafted_sc->term_id === $crafted_current_cat ); ?>
						<a href="<?php echo esc_url( get_category_link( $crafted_sc->term_id ) ); ?>" class="h-9 px-4 inline-flex items-center gap-1.5 rounded-full border text-[13px] font-medium transition <?php echo $crafted_is_active ? 'pill-active' : 'border-zinc-200 bg-white hover:border-zinc-900'; ?>"<?php echo $crafted_is_active ? ' aria-current="page"' : ''; ?>>
							<?php crafted_icon( 'folder', 15 ); ?><?php echo esc_html( $crafted_sc->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="md:col-span-5 md:pl-10">
			<div class="rounded-panel bg-white border border-zinc-200 p-5 shadow-soft">
				<div class="flex items-center justify-between">
					<p class="text-[12px] font-mono uppercase tracking-widest text-zinc-400"><?php echo is_category() ? esc_html__( 'Category readout', 'crafted' ) : esc_html__( 'Result readout', 'crafted' ); ?></p>
					<span class="w-6 h-6 rounded-md accent-soft-bg grid place-items-center"><span class="w-1.5 h-1.5 rounded-full accent-dot"></span></span>
				</div>
				<div class="mt-5 flex items-baseline gap-2">
					<span class="text-[40px] font-bold tracking-tight leading-none"><?php echo esc_html( number_format_i18n( $crafted_total ) ); ?></span>
					<span class="text-[13px] text-zinc-400 font-mono"><?php echo is_category() ? esc_html__( 'products in this category', 'crafted' ) : esc_html__( 'results', 'crafted' ); ?></span>
				</div>
				<div class="mt-5 h-px accent-rule opacity-20"></div>
				<?php if ( ! empty( $crafted_common_tags ) ) : ?>
					<div class="mt-4">
						<p class="text-[11px] font-mono uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'Common tags', 'crafted' ); ?></p>
						<div class="mt-2.5 flex flex-wrap gap-1.5">
							<?php foreach ( $crafted_common_tags as $crafted_t ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $crafted_t->term_id ) ); ?>" class="inline-flex items-center gap-1 text-[11px] px-2 py-1 rounded-full bg-zinc-50 border border-zinc-200 text-zinc-600 hover:border-zinc-900 transition">
									<?php crafted_icon( 'hashtag', 10, 'text-zinc-400' ); ?><?php echo esc_html( $crafted_t->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
				<?php $crafted_note = crafted_option( 'crafted_catalog_note', __( 'Every product runs locally. No external calls, no admin nags.', 'crafted' ) ); ?>
				<?php if ( $crafted_note ) : ?>
					<div class="mt-5 h-px bg-zinc-100"></div>
					<p class="mt-4 text-[12px] leading-5 text-zinc-500"><?php echo esc_html( $crafted_note ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
