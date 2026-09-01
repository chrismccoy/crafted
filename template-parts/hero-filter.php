<?php
/**
 * Home hero + browse panel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;
$crafted_total = (int) $wp_query->found_posts;

$crafted_cats = get_categories(
	[
		'hide_empty' => true,
		'orderby'    => 'name',
	]
);

$crafted_heading = crafted_option( 'crafted_hero_heading', '' );
if ( '' === trim( (string) $crafted_heading ) ) {
	$crafted_heading = get_bloginfo( 'name' );
}
$crafted_heading_muted = crafted_option( 'crafted_hero_heading_muted', '' );
$crafted_lead          = crafted_option( 'crafted_hero_lead', '' );
if ( '' === trim( (string) $crafted_lead ) ) {
	$crafted_lead = get_bloginfo( 'description' );
}
?>
<section class="max-w-content mx-auto px-6 pt-16 md:pt-28 pb-12">
	<div class="grid md:grid-cols-12 gap-10 items-start">
		<div class="md:col-span-7">
			<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-zinc-200 bg-white text-[11px] font-mono uppercase tracking-wide">
				<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
				<?php
				printf(
					esc_html( _n( '%s product — click to view details', '%s products — click to view details', $crafted_total, 'crafted' ) ),
					esc_html( number_format_i18n( $crafted_total ) )
				);
				?>
			</div>
			<h1 class="mt-6 text-[42px] md:text-[64px] font-[700] leading-[0.9] tracking-[-0.04em]">
				<?php echo esc_html( $crafted_heading ); ?>
				<?php if ( '' !== trim( (string) $crafted_heading_muted ) ) : ?>
					<br /><span class="text-zinc-400"><?php echo esc_html( $crafted_heading_muted ); ?></span>
				<?php endif; ?>
			</h1>
			<?php if ( $crafted_lead ) : ?>
				<p class="mt-6 text-[17px] leading-7 text-zinc-500 max-w-[48ch]"><?php echo esc_html( $crafted_lead ); ?></p>
			<?php endif; ?>
		</div>

		<div class="md:col-span-5 md:pl-10">
			<div class="rounded-panel bg-white border border-zinc-200 p-5 shadow-soft">
				<div class="flex items-center justify-between">
					<p class="text-[12px] font-mono uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'Browse', 'crafted' ); ?></p>
					<p class="text-[12px] font-mono text-zinc-900">
						<?php
						printf(
							esc_html__( '%s products', 'crafted' ),
							esc_html( number_format_i18n( $crafted_total ) )
						);
						?>
					</p>
				</div>
				<div class="mt-4 flex flex-wrap gap-2">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="h-9 px-4 inline-flex items-center gap-1.5 rounded-full border border-zinc-900 bg-zinc-900 text-white text-[13px] font-medium transition" aria-current="page">
						<?php crafted_icon( 'grid', 14 ); ?><?php esc_html_e( 'All', 'crafted' ); ?>
					</a>
					<?php foreach ( $crafted_cats as $crafted_cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $crafted_cat->term_id ) ); ?>" class="h-9 px-4 inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-white text-[13px] font-medium transition hover:border-zinc-900">
							<?php crafted_icon( 'folder', 14 ); ?><?php echo esc_html( $crafted_cat->name ); ?>
							<span class="text-[11px] font-mono text-zinc-400"><?php echo esc_html( number_format_i18n( $crafted_cat->count ) ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
				<div class="mt-4 h-px bg-zinc-100"></div>
				<div class="mt-4 text-[12px] leading-5 text-zinc-500">
					<?php esc_html_e( 'Pick a category to narrow the catalogue.', 'crafted' ); ?>
				</div>
			</div>
		</div>
	</div>
</section>
