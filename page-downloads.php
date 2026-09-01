<?php
/**
 * Downloads page template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$crafted_item_tpl = locate_template( 'template-parts/download-item.php' );

$crafted_groups = crafted_get_download_products();
$crafted_total  = 0;
$crafted_fmts   = [];
foreach ( $crafted_groups as $crafted_items ) {
	$crafted_total += count( $crafted_items );
	foreach ( $crafted_items as $crafted_i ) {
		if ( $crafted_i['format'] ) {
			$crafted_fmts[ $crafted_i['format'] ] = true;
		}
	}
}
?>
<main id="primary">
	<section class="max-w-content mx-auto px-6 pt-12 md:pt-20 pb-10">
		<div class="flex items-center gap-2 text-[12px] font-mono text-zinc-400">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-zinc-900"><?php esc_html_e( 'Home', 'crafted' ); ?></a>
			<span class="text-zinc-300">/</span>
			<span class="text-zinc-900"><?php the_title(); ?></span>
		</div>

		<div class="mt-8 grid md:grid-cols-12 gap-10 items-end">
			<div class="md:col-span-7">
				<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-zinc-200 bg-white text-[11px] font-mono uppercase tracking-wide">
					<span class="w-1.5 h-1.5 rounded-full accent-dot animate-pulse"></span>
					<span><?php esc_html_e( 'Downloads', 'crafted' ); ?></span>
				</div>
				<h1 class="mt-6 text-[42px] md:text-[60px] font-[700] leading-[0.92] tracking-[-0.04em]"><?php the_title(); ?></h1>
				<?php
				$crafted_lead = (string) get_post_meta( get_the_ID(), 'crafted_overview', true );
				if ( '' === trim( wp_strip_all_tags( $crafted_lead ) ) ) {
					$crafted_lead = __( 'Every plugin, theme, and library in one place. One click, one file — no accounts, no gates.', 'crafted' );
				}
				?>
				<p class="mt-6 text-[17px] leading-7 text-zinc-500 max-w-[52ch]"><?php echo esc_html( $crafted_lead ); ?></p>
			</div>

			<div class="md:col-span-5 md:pl-10">
				<div class="rounded-panel bg-white border border-zinc-200 p-5 shadow-soft">
					<div class="flex items-center justify-between">
						<p class="text-[12px] font-mono uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'Download index', 'crafted' ); ?></p>
						<span class="w-6 h-6 rounded-md accent-soft-bg grid place-items-center"><?php crafted_icon( 'download', 13 ); ?></span>
					</div>
					<div class="mt-5 flex items-baseline gap-2">
						<span class="text-[40px] font-bold tracking-tight leading-none"><?php echo esc_html( number_format_i18n( $crafted_total ) ); ?></span>
						<span class="text-[13px] text-zinc-400 font-mono"><?php esc_html_e( 'files available', 'crafted' ); ?></span>
					</div>
					<div class="mt-5 h-px accent-rule opacity-20"></div>
					<dl class="mt-4 space-y-2.5 text-[13px]">
						<div class="flex items-center justify-between"><dt class="text-zinc-500"><?php esc_html_e( 'Formats', 'crafted' ); ?></dt><dd class="font-medium font-mono"><?php echo esc_html( $crafted_fmts ? implode( ' · ', array_keys( $crafted_fmts ) ) : '—' ); ?></dd></div>
						<div class="flex items-center justify-between"><dt class="text-zinc-500"><?php esc_html_e( 'Categories', 'crafted' ); ?></dt><dd class="font-medium"><?php echo esc_html( number_format_i18n( count( $crafted_groups ) ) ); ?></dd></div>
					</dl>
					<div class="mt-5 h-px bg-zinc-100"></div>
					<p class="mt-4 text-[12px] leading-5 text-zinc-500"><?php esc_html_e( 'One click, one file — no accounts, no gates.', 'crafted' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="max-w-content mx-auto px-6 pb-24 space-y-12">
		<?php if ( empty( $crafted_groups ) ) : ?>
			<?php get_template_part( 'template-parts/content-none' ); ?>
		<?php else : ?>
			<?php if ( count( $crafted_groups ) > 1 ) : ?>
				<div class="flex flex-wrap gap-2" id="download-filter">
					<button type="button" data-filter="all" class="dl-chip chip-active h-9 px-4 inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-white text-[13px] font-medium transition">
						<?php crafted_icon( 'grid', 14 ); ?><?php esc_html_e( 'All', 'crafted' ); ?>
					</button>
					<?php foreach ( $crafted_groups as $crafted_group_name => $crafted_items ) : ?>
						<button type="button" data-filter="<?php echo esc_attr( sanitize_title( $crafted_group_name ) ); ?>" class="dl-chip h-9 px-4 inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-white text-[13px] font-medium transition hover:border-zinc-900">
							<?php crafted_icon( 'folder', 14 ); ?><?php echo esc_html( $crafted_group_name ); ?>
							<span class="text-[11px] font-mono text-zinc-400"><?php echo esc_html( number_format_i18n( count( $crafted_items ) ) ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php foreach ( $crafted_groups as $crafted_group_name => $crafted_items ) : ?>
				<div data-download-group="<?php echo esc_attr( sanitize_title( $crafted_group_name ) ); ?>">
					<div class="flex items-center justify-between mb-4">
						<h2 class="text-[12px] font-mono uppercase tracking-widest text-zinc-400 inline-flex items-center gap-2"><?php crafted_icon( 'folder', 13 ); ?><?php echo esc_html( $crafted_group_name ); ?></h2>
						<span class="text-[12px] font-mono text-zinc-400">
							<?php
							printf(
								esc_html( _n( '%s file', '%s files', count( $crafted_items ), 'crafted' ) ),
								esc_html( number_format_i18n( count( $crafted_items ) ) )
							);
							?>
						</span>
					</div>
					<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
						<?php
						if ( $crafted_item_tpl ) {
							foreach ( $crafted_items as $crafted_item ) {
								include $crafted_item_tpl;
							}
						}
						?>
					</div>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
