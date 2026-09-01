<?php
/**
 * Tag archive hero + readout
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;
$crafted_total   = (int) $wp_query->found_posts;
$crafted_current = (int) get_queried_object_id();
$crafted_name    = single_tag_title( '', false );
$crafted_desc    = term_description();
if ( '' === trim( wp_strip_all_tags( (string) $crafted_desc ) ) ) {
	$crafted_desc = __( 'Every product carrying this tag, across plugins, themes, and libraries.', 'crafted' );
}

$crafted_cat_counts = [];
$crafted_cat_objs   = [];
$crafted_rel_seen   = [];
$crafted_related    = [];

foreach ( $wp_query->posts as $crafted_p ) {
	foreach ( get_the_category( $crafted_p->ID ) as $crafted_c ) {
		$crafted_cat_counts[ $crafted_c->term_id ] = ( $crafted_cat_counts[ $crafted_c->term_id ] ?? 0 ) + 1;
		$crafted_cat_objs[ $crafted_c->term_id ]   = $crafted_c;
	}
	foreach ( (array) get_the_terms( $crafted_p->ID, 'post_tag' ) as $crafted_t ) {
		if ( ! $crafted_t instanceof WP_Term ) {
			continue;
		}
		if ( $crafted_t->term_id !== $crafted_current && ! isset( $crafted_rel_seen[ $crafted_t->term_id ] ) ) {
			$crafted_rel_seen[ $crafted_t->term_id ] = true;
			$crafted_related[]                        = $crafted_t;
		}
	}
}
arsort( $crafted_cat_counts );
$crafted_related = array_slice( $crafted_related, 0, 6 );

$crafted_popular = get_terms(
	[
		'taxonomy'   => 'post_tag',
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 7,
		'hide_empty' => true,
	]
);
?>
<section class="max-w-content mx-auto px-6 pt-12 md:pt-20 pb-10">
	<?php crafted_breadcrumbs(); ?>

	<div class="mt-8 grid md:grid-cols-12 gap-10 items-start">
		<div class="md:col-span-7">
			<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-zinc-200 bg-white text-[11px] font-mono uppercase tracking-wide">
				<span class="w-1.5 h-1.5 rounded-full accent-dot animate-pulse"></span>
				<span><?php esc_html_e( 'Tag', 'crafted' ); ?></span>
			</div>
			<h1 class="mt-6 text-[42px] md:text-[60px] font-[700] leading-[0.92] tracking-[-0.04em]"><span class="accent-text">#</span><?php echo esc_html( $crafted_name ); ?></h1>
			<?php if ( $crafted_desc ) : ?>
				<p class="mt-6 text-[17px] leading-7 text-zinc-500 max-w-[52ch]"><?php echo esc_html( wp_strip_all_tags( $crafted_desc ) ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $crafted_popular ) && ! is_wp_error( $crafted_popular ) ) : ?>
				<div class="mt-8">
					<p class="text-[11px] font-mono uppercase tracking-widest text-zinc-400 mb-2.5"><?php esc_html_e( 'Popular tags', 'crafted' ); ?></p>
					<div class="flex flex-wrap items-center gap-2">
						<?php foreach ( $crafted_popular as $crafted_pt ) : ?>
							<?php $crafted_active = ( $crafted_pt->term_id === $crafted_current ); ?>
							<a href="<?php echo esc_url( get_tag_link( $crafted_pt->term_id ) ); ?>" class="h-9 px-4 inline-flex items-center gap-1.5 rounded-full border text-[13px] font-medium transition <?php echo $crafted_active ? 'pill-active' : 'border-zinc-200 bg-white hover:border-zinc-900'; ?>"<?php echo $crafted_active ? ' aria-current="page"' : ''; ?>>
								<?php crafted_icon( 'hashtag', 14 ); ?><?php echo esc_html( $crafted_pt->name ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<div class="md:col-span-5 md:pl-10">
			<div class="rounded-panel bg-white border border-zinc-200 p-5 shadow-soft">
				<div class="flex items-center justify-between">
					<p class="text-[12px] font-mono uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'Tag readout', 'crafted' ); ?></p>
					<span class="w-6 h-6 rounded-md accent-soft-bg grid place-items-center"><span class="w-1.5 h-1.5 rounded-full accent-dot"></span></span>
				</div>
				<div class="mt-5 flex items-baseline gap-2">
					<span class="text-[40px] font-bold tracking-tight leading-none"><?php echo esc_html( number_format_i18n( $crafted_total ) ); ?></span>
					<span class="text-[13px] text-zinc-400 font-mono"><?php esc_html_e( 'products tagged', 'crafted' ); ?></span>
				</div>

				<?php if ( ! empty( $crafted_cat_counts ) ) : ?>
					<div class="mt-5 h-px accent-rule opacity-20"></div>
					<div class="mt-4">
						<p class="text-[11px] font-mono uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'Appears in', 'crafted' ); ?></p>
						<div class="mt-2.5 flex flex-wrap gap-1.5">
							<?php foreach ( $crafted_cat_counts as $crafted_cid => $crafted_cnt ) : ?>
								<a href="<?php echo esc_url( get_category_link( $crafted_cid ) ); ?>" class="inline-flex items-center gap-1 text-[11px] px-2 py-1 rounded-full bg-zinc-50 border border-zinc-200 text-zinc-600 hover:border-zinc-900 transition">
									<?php crafted_icon( 'folder', 10, 'opacity-70' ); ?><?php echo esc_html( $crafted_cat_objs[ $crafted_cid ]->name . ' · ' . number_format_i18n( $crafted_cnt ) ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $crafted_related ) ) : ?>
					<div class="mt-4">
						<p class="text-[11px] font-mono uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'Related tags', 'crafted' ); ?></p>
						<div class="mt-2.5 flex flex-wrap gap-1.5">
							<?php foreach ( $crafted_related as $crafted_rt ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $crafted_rt->term_id ) ); ?>" class="inline-flex items-center gap-1 text-[11px] px-2 py-1 rounded-full accent-soft-bg accent-text hover:opacity-80 transition">
									<?php crafted_icon( 'hashtag', 10, 'opacity-60' ); ?><?php echo esc_html( $crafted_rt->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
