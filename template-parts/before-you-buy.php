<?php
/**
 * "Before you buy" dark card on product singles.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crafted_title = crafted_option( 'crafted_byb_title', __( 'Before you buy', 'crafted' ) );
$crafted_text  = crafted_option( 'crafted_byb_text', '' );

if ( '' === trim( (string) $crafted_title ) && '' === trim( (string) $crafted_text ) ) {
	return;
}

$crafted_contact_url = crafted_option( 'crafted_byb_contact_url', '' );
if ( '' === $crafted_contact_url ) {
	$crafted_contact_url = crafted_contact_url();
}
$crafted_contact_label = crafted_option( 'crafted_byb_contact_label', __( 'Contact', 'crafted' ) );

$crafted_other_url   = crafted_option( 'crafted_byb_other_url', '' );
$crafted_other_url   = '' !== $crafted_other_url ? $crafted_other_url : home_url( '/' );
$crafted_other_label = crafted_option( 'crafted_byb_other_label', __( 'Other Products', 'crafted' ) );
?>
<div class="mt-4 rounded-2xl bg-zinc-900 text-white p-5">
	<div class="flex items-center gap-2">
		<span class="w-8 h-8 rounded-lg bg-white/10 border border-white/10 grid place-items-center"><?php crafted_icon( 'chat', 16 ); ?></span>
		<p class="text-[12px] font-mono uppercase tracking-widest text-zinc-400"><?php echo esc_html( $crafted_title ); ?></p>
	</div>
	<?php if ( $crafted_text ) : ?>
		<p class="mt-3 text-[13px] leading-6 text-zinc-300"><?php echo esc_html( $crafted_text ); ?></p>
	<?php endif; ?>
	<div class="mt-4 flex items-center gap-2">
		<?php if ( $crafted_contact_label ) : ?>
			<a href="<?php echo esc_url( $crafted_contact_url ); ?>" class="h-9 px-4 inline-flex items-center rounded-full bg-white text-zinc-900 text-[13px] font-medium hover:bg-zinc-100 transition"><?php echo esc_html( $crafted_contact_label ); ?></a>
		<?php endif; ?>
		<?php if ( $crafted_other_label ) : ?>
			<a href="<?php echo esc_url( $crafted_other_url ); ?>" class="h-9 px-4 inline-flex items-center rounded-full border border-white/15 text-[13px] font-medium text-white hover:bg-white/5 transition"><?php echo esc_html( $crafted_other_label ); ?></a>
		<?php endif; ?>
	</div>
</div>
