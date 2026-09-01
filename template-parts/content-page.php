<?php
/**
 * Static page content: hero + rich body with an on-this-page TOC sidebar.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class(); ?>>
	<section class="max-w-content mx-auto px-6 pt-12 md:pt-20 pb-8 border-b border-zinc-200">
		<?php crafted_breadcrumbs(); ?>
		<div class="mt-8 max-w-[760px]">
			<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-zinc-200 bg-white text-[11px] font-mono uppercase tracking-wide">
				<span class="w-1.5 h-1.5 rounded-full accent-dot animate-pulse"></span>
				<span><?php esc_html_e( 'Page', 'crafted' ); ?></span>
			</div>
			<h1 class="mt-6 text-[44px] md:text-[64px] font-[700] leading-[0.95] tracking-[-0.04em]"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="mt-6 text-[19px] leading-8 text-zinc-500"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-[12px] font-mono text-zinc-400">
				<span>
					<?php
					printf(
						esc_html__( 'Last updated · %s', 'crafted' ),
						esc_html( get_the_modified_date() )
					);
					?>
				</span>
			</div>
		</div>
	</section>

	<section class="max-w-content mx-auto px-6 py-12 md:py-16">
		<div class="grid md:grid-cols-12 gap-10 lg:gap-16">
			<div id="content" class="rich md:col-span-8 max-w-[720px] min-w-0">
				<?php
				the_content();
				wp_link_pages(
					[
						'before' => '<div class="mt-8 flex flex-wrap gap-2 text-[13px]">',
						'after'  => '</div>',
					]
				);
				?>
			</div>

			<aside class="md:col-span-4 hidden md:block" aria-label="<?php esc_attr_e( 'On this page', 'crafted' ); ?>">
				<div class="sticky top-[88px]">
					<div class="rounded-panel bg-white border border-zinc-200 p-5 shadow-soft" id="crafted-toc" hidden>
						<div class="flex items-center justify-between">
							<p class="text-[12px] font-mono uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'On this page', 'crafted' ); ?></p>
							<span class="w-6 h-6 rounded-md accent-soft-bg grid place-items-center"><span class="w-1.5 h-1.5 rounded-full accent-dot"></span></span>
						</div>
						<nav class="mt-4 flex flex-col gap-1 text-[13px]" id="crafted-toc-list"></nav>
					</div>
				</div>
			</aside>
		</div>
	</section>
</article>
