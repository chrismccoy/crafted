<?php
/**
 * Product single body: breadcrumb, header, terminal preview, tabbed
 * Overview/Features/Changelog, and the buy-card + before-you-buy sidebar.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crafted_id     = get_the_ID();
$crafted_cats   = get_the_category();
$crafted_cat    = ! empty( $crafted_cats ) ? $crafted_cats[0] : null;
$crafted_accent = $crafted_cat ? crafted_get_category_accent( $crafted_cat->term_id ) : 'zinc';
$crafted_tile   = crafted_accent_tile_classes( $crafted_accent );

$crafted_version  = (string) get_post_meta( $crafted_id, 'crafted_version', true );
$crafted_subtitle = (string) get_post_meta( $crafted_id, 'crafted_subtitle', true );
$crafted_overview = (string) get_post_meta( $crafted_id, 'crafted_overview', true );
$crafted_price    = (string) get_post_meta( $crafted_id, 'crafted_price', true );
$crafted_terms    = (string) get_post_meta( $crafted_id, 'crafted_price_terms', true );

$crafted_terminal   = get_post_meta( $crafted_id, 'crafted_terminal', true );
$crafted_highlights = get_post_meta( $crafted_id, 'crafted_highlights', true );
$crafted_features   = get_post_meta( $crafted_id, 'crafted_features', true );
$crafted_changelog  = get_post_meta( $crafted_id, 'crafted_changelog', true );
$crafted_includes   = get_post_meta( $crafted_id, 'crafted_includes', true );

$crafted_buy_label  = (string) get_post_meta( $crafted_id, 'crafted_buy_label', true );
$crafted_buy_url    = (string) get_post_meta( $crafted_id, 'crafted_buy_url', true );
$crafted_demo_label = (string) get_post_meta( $crafted_id, 'crafted_demo_label', true );
$crafted_demo_url   = (string) get_post_meta( $crafted_id, 'crafted_demo_url', true );
$crafted_updates    = (string) get_post_meta( $crafted_id, 'crafted_updates', true );
$crafted_support    = (string) get_post_meta( $crafted_id, 'crafted_support', true );
$crafted_compat     = (string) get_post_meta( $crafted_id, 'crafted_compat', true );
?>
<article <?php post_class(); ?>>
	<section class="max-w-content mx-auto px-6 pt-10 pb-8">
		<?php crafted_breadcrumbs(); ?>

		<div class="mt-8 grid md:grid-cols-12 gap-8 items-start">
			<div class="md:col-span-8 min-w-0">
				<div class="flex items-start gap-4">
					<div class="w-14 h-14 rounded-2xl grid place-items-center border shrink-0 <?php echo esc_attr( $crafted_tile ); ?>"><?php crafted_icon( crafted_product_icon( $crafted_id ), 24 ); ?></div>
					<div class="min-w-0">
						<div class="flex flex-wrap items-center gap-2">
							<?php crafted_category_badge(); ?>
							<?php if ( $crafted_version ) : ?>
								<span class="text-[10px] font-mono px-2.5 py-1 rounded-full bg-white border border-zinc-200 uppercase tracking-widest">v<?php echo esc_html( $crafted_version ); ?></span>
							<?php endif; ?>
							<?php if ( crafted_show_updated( $crafted_id ) ) : ?>
								<span class="text-[10px] font-mono px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-700 uppercase tracking-widest">
									<?php
									printf(
										esc_html__( '● Updated %s ago', 'crafted' ),
										esc_html( human_time_diff( (int) get_post_modified_time( 'U', true, $crafted_id ) ) )
									);
									?>
								</span>
							<?php endif; ?>
						</div>
						<h1 class="mt-4 text-[36px] md:text-[48px] font-bold leading-[0.95] tracking-[-0.03em]"><?php the_title(); ?></h1>
						<?php if ( $crafted_subtitle ) : ?>
							<p class="mt-3 text-[18px] leading-7 text-zinc-500 max-w-[55ch]"><?php echo esc_html( $crafted_subtitle ); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( is_array( $crafted_terminal ) && ! empty( $crafted_terminal ) ) : ?>
					<div class="mt-10 rounded-card bg-white border border-zinc-200 overflow-hidden shadow-soft">
						<div class="h-10 border-b border-zinc-100 flex items-center gap-1.5 px-4 bg-surface-muted">
							<span class="w-3 h-3 rounded-full bg-zinc-200"></span>
							<span class="w-3 h-3 rounded-full bg-zinc-200"></span>
							<span class="w-3 h-3 rounded-full bg-zinc-200"></span>
							<span class="ml-4 text-[11px] font-mono text-zinc-500"><?php the_title(); ?></span>
							<?php if ( $crafted_version ) : ?><span class="text-[10px] font-mono px-1.5 py-0.5 rounded-full bg-zinc-100 border border-zinc-200 text-zinc-500">v<?php echo esc_html( $crafted_version ); ?></span><?php endif; ?>
						</div>
						<div class="p-6 md:p-8 bg-zinc-900 text-white">
							<div class="flex items-center justify-between mb-6">
								<div class="flex gap-6 text-[13px] font-mono text-zinc-400"><span class="text-white border-b border-white pb-1"><?php esc_html_e( 'Overview', 'crafted' ); ?></span></div>
								<span class="text-[11px] px-2 py-1 rounded bg-white/10"><?php esc_html_e( 'Status: Active', 'crafted' ); ?></span>
							</div>
							<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
								<?php
								foreach ( array_slice( $crafted_terminal, 0, 3 ) as $crafted_card ) :
									$crafted_color = ! empty( $crafted_card['color'] ) ? $crafted_card['color'] : 'emerald';
									$crafted_pct   = isset( $crafted_card['pct'] ) ? max( 0, min( 100, (int) $crafted_card['pct'] ) ) : 0;
									?>
									<div class="rounded-xl bg-white/[0.06] border border-white/10 p-4">
										<p class="text-[11px] font-mono uppercase text-zinc-400"><?php echo esc_html( $crafted_card['label'] ?? '' ); ?></p>
										<p class="mt-2 text-[13px]"><?php echo esc_html( $crafted_card['text'] ?? '' ); ?></p>
										<div class="mt-3 h-1.5 rounded-full bg-white/10"><div class="h-full rounded-full bg-<?php echo esc_attr( $crafted_color ); ?>-400" style="width:<?php echo esc_attr( $crafted_pct ); ?>%"></div></div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				<?php endif; ?>

				<div class="mt-10 border-b border-zinc-200 flex gap-6" role="tablist" aria-label="<?php esc_attr_e( 'Product information', 'crafted' ); ?>">
					<button id="tab-btn-overview" data-tab="overview" role="tab" aria-selected="true" aria-controls="tab-overview" class="tab-btn h-10 border-b-2 border-zinc-900 text-[13px] font-medium"><?php esc_html_e( 'Overview', 'crafted' ); ?></button>
					<button id="tab-btn-features" data-tab="features" role="tab" aria-selected="false" aria-controls="tab-features" class="tab-btn h-10 border-b-2 border-transparent text-[13px] font-medium text-zinc-500 hover:text-zinc-900"><?php esc_html_e( 'Features', 'crafted' ); ?></button>
					<button id="tab-btn-changelog" data-tab="changelog" role="tab" aria-selected="false" aria-controls="tab-changelog" class="tab-btn h-10 border-b-2 border-transparent text-[13px] font-medium text-zinc-500 hover:text-zinc-900"><?php esc_html_e( 'Changelog', 'crafted' ); ?></button>
				</div>

				<div id="tab-overview" role="tabpanel" aria-labelledby="tab-btn-overview" class="tab-panel mt-8 space-y-8">
					<?php if ( $crafted_overview ) : ?>
						<div class="rich max-w-none"><?php echo wp_kses_post( wpautop( $crafted_overview ) ); ?></div>
					<?php endif; ?>
					<?php if ( is_array( $crafted_highlights ) && ! empty( $crafted_highlights ) ) : ?>
						<div class="grid md:grid-cols-2 gap-4">
							<?php foreach ( $crafted_highlights as $crafted_h ) : ?>
								<div class="rounded-2xl bg-white border border-zinc-200 p-5">
									<p class="text-[12px] font-mono uppercase tracking-widest text-zinc-400"><?php echo esc_html( $crafted_h['label'] ?? '' ); ?></p>
									<p class="mt-2 text-[14px] leading-6 text-zinc-600"><?php echo esc_html( $crafted_h['text'] ?? '' ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div id="tab-features" role="tabpanel" aria-labelledby="tab-btn-features" class="tab-panel mt-8 hidden">
					<?php if ( is_array( $crafted_features ) && ! empty( $crafted_features ) ) : ?>
						<div class="grid gap-3">
							<?php foreach ( $crafted_features as $crafted_f ) : ?>
								<div class="flex gap-3 rounded-2xl bg-white border border-zinc-200 p-5">
									<div class="w-8 h-8 rounded-full bg-zinc-900 text-white grid place-items-center text-[12px]">✓</div>
									<div><p class="font-medium text-[14px]"><?php echo esc_html( $crafted_f['title'] ?? '' ); ?></p><p class="text-[13px] text-zinc-500 mt-1"><?php echo esc_html( $crafted_f['desc'] ?? '' ); ?></p></div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<p class="text-[14px] text-zinc-500"><?php esc_html_e( 'No features listed yet.', 'crafted' ); ?></p>
					<?php endif; ?>
				</div>

				<div id="tab-changelog" role="tabpanel" aria-labelledby="tab-btn-changelog" class="tab-panel mt-8 hidden">
					<?php if ( is_array( $crafted_changelog ) && ! empty( $crafted_changelog ) ) : ?>
						<div class="border-l border-zinc-200 ml-2 space-y-8">
							<?php
							foreach ( $crafted_changelog as $crafted_index => $crafted_c ) :
								$crafted_dot = 0 === $crafted_index ? 'bg-zinc-900' : 'bg-zinc-300';
								?>
								<div class="relative pl-8">
									<span class="absolute left-[-5px] top-1 w-2.5 h-2.5 rounded-full <?php echo esc_attr( $crafted_dot ); ?>"></span>
									<p class="text-[13px] font-mono"><?php echo esc_html( trim( ( $crafted_c['version'] ?? '' ) . ( ! empty( $crafted_c['date'] ) ? ' — ' . $crafted_c['date'] : '' ) ) ); ?></p>
									<p class="mt-1 text-[14px] text-zinc-600"><?php echo esc_html( $crafted_c['note'] ?? '' ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<p class="text-[14px] text-zinc-500"><?php esc_html_e( 'No changelog entries yet.', 'crafted' ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<aside class="md:col-span-4 md:sticky md:top-[88px]">
				<div class="rounded-card bg-white border border-zinc-200 p-6 shadow-soft">
					<?php if ( $crafted_price ) : ?>
						<div class="flex items-baseline justify-between">
							<p class="text-[28px] font-bold tracking-tight"><?php echo esc_html( $crafted_price ); ?></p>
							<?php if ( $crafted_terms ) : ?><p class="text-[12px] font-mono text-zinc-500"><?php echo esc_html( $crafted_terms ); ?></p><?php endif; ?>
						</div>
					<?php endif; ?>

					<div class="mt-5 grid gap-2.5">
						<?php if ( $crafted_buy_url ) : ?>
							<a href="<?php echo esc_url( $crafted_buy_url ); ?>" class="h-11 inline-flex items-center justify-center gap-2 rounded-full bg-zinc-900 text-white text-[14px] font-medium hover:bg-black transition">
								<?php crafted_icon( 'download', 16 ); ?><?php echo esc_html( $crafted_buy_label ? $crafted_buy_label : __( 'Buy License', 'crafted' ) ); ?>
							</a>
						<?php endif; ?>
						<?php if ( $crafted_demo_url ) : ?>
							<a href="<?php echo esc_url( $crafted_demo_url ); ?>" class="h-11 inline-flex items-center justify-center gap-2 rounded-full bg-white border border-zinc-200 text-[14px] font-medium hover:border-zinc-900 transition">
								<?php crafted_icon( 'play', 16 ); ?><?php echo esc_html( $crafted_demo_label ? $crafted_demo_label : __( 'Live Demo', 'crafted' ) ); ?>
							</a>
						<?php endif; ?>
					</div>

					<?php if ( $crafted_updates || $crafted_support || $crafted_compat ) : ?>
						<div class="mt-6 pt-6 border-t border-zinc-100 space-y-3 text-[13px]">
							<?php if ( $crafted_updates ) : ?>
								<div class="flex items-center justify-between"><span class="text-zinc-500 inline-flex items-center gap-1.5"><?php crafted_icon( 'refresh', 13, 'text-zinc-400' ); ?><?php esc_html_e( 'Updates', 'crafted' ); ?></span><span class="font-medium"><?php echo esc_html( $crafted_updates ); ?></span></div>
							<?php endif; ?>
							<?php if ( $crafted_support ) : ?>
								<div class="flex items-center justify-between"><span class="text-zinc-500 inline-flex items-center gap-1.5"><?php crafted_icon( 'headset', 13, 'text-zinc-400' ); ?><?php esc_html_e( 'Support', 'crafted' ); ?></span><span class="font-medium"><?php echo esc_html( $crafted_support ); ?></span></div>
							<?php endif; ?>
							<?php if ( $crafted_compat ) : ?>
								<div class="flex items-center justify-between"><span class="text-zinc-500 inline-flex items-center gap-1.5"><?php crafted_icon( 'check', 13, 'text-zinc-400' ); ?><?php esc_html_e( 'Compatible', 'crafted' ); ?></span><span class="font-medium"><?php echo esc_html( $crafted_compat ); ?></span></div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( is_array( $crafted_includes ) && ! empty( $crafted_includes ) ) : ?>
						<div class="mt-6 rounded-xl bg-surface-muted border border-zinc-100 p-4">
							<p class="text-[11px] font-mono uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'Includes', 'crafted' ); ?></p>
							<ul class="mt-2 space-y-1.5 text-[13px] text-zinc-600 list-disc pl-4">
								<?php foreach ( $crafted_includes as $crafted_inc ) : ?>
									<li><?php echo esc_html( $crafted_inc['text'] ?? '' ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>

				<?php get_template_part( 'template-parts/before-you-buy' ); ?>
			</aside>
		</div>
	</section>
</article>
