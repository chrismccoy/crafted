<?php
/**
 * Contact page template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crafted_notice = '';
$crafted_ok     = false;
if ( isset( $_POST['crafted_contact_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['crafted_contact_nonce'] ) ), 'crafted_contact' ) ) {
	$crafted_result = crafted_process_contact(
		[
			'name'    => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
			'email'   => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
			'topic'   => isset( $_POST['topic'] ) ? sanitize_text_field( wp_unslash( $_POST['topic'] ) ) : '',
			'subject' => isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '',
			'message' => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
			'website' => isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '',
		]
	);
	if ( is_wp_error( $crafted_result ) ) {
		$crafted_notice = $crafted_result->get_error_message();
	} else {
		$crafted_notice = $crafted_result;
		$crafted_ok     = true;
	}
}

$crafted_topics = [
	'Support'        => 'headset',
	'Advertising'    => 'megaphone',
	'Paid work'      => 'briefcase',
	'Something else' => 'chat',
];

get_header();
?>
<main id="primary">
	<section class="max-w-content mx-auto px-6 pt-12 md:pt-20 pb-10">
		<div class="flex items-center gap-2 text-[12px] font-mono text-zinc-400">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-zinc-900"><?php esc_html_e( 'Home', 'crafted' ); ?></a>
			<span class="text-zinc-300">/</span>
			<span class="text-zinc-900"><?php the_title(); ?></span>
		</div>
		<h1 class="mt-6 text-[42px] md:text-[60px] font-[700] leading-[0.95] tracking-[-0.04em]"><?php the_title(); ?></h1>
		<?php
		while ( have_posts() ) :
			the_post();
			if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) :
				?>
				<div class="mt-6 text-[17px] leading-7 text-zinc-500 max-w-[52ch] rich"><?php the_content(); ?></div>
				<?php
			endif;
		endwhile;
		?>
	</section>

	<section class="max-w-content mx-auto px-6 pb-24">
		<div class="grid md:grid-cols-12 gap-10 lg:gap-14">

			<div class="md:col-span-7 min-w-0">
				<?php if ( $crafted_notice ) : ?>
					<div class="mb-4 rounded-2xl border p-4 text-[14px] <?php echo $crafted_ok ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-red-200 bg-red-50 text-red-700'; ?>">
						<?php echo esc_html( $crafted_notice ); ?>
					</div>
				<?php endif; ?>

				<form id="crafted-contact-form" action="<?php echo esc_url( get_permalink() ); ?>" method="post" class="rounded-card bg-white border border-zinc-200 p-6 md:p-8 shadow-soft">
					<?php wp_nonce_field( 'crafted_contact', 'crafted_contact_nonce' ); ?>

					<fieldset>
						<legend class="text-[12px] font-mono uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'What’s this about?', 'crafted' ); ?></legend>
						<div class="mt-3 flex flex-wrap gap-2">
							<?php
							$crafted_first = true;
							foreach ( $crafted_topics as $crafted_topic => $crafted_ico ) :
								$crafted_id = 'topic-' . sanitize_title( $crafted_topic );
								?>
								<input type="radio" name="topic" id="<?php echo esc_attr( $crafted_id ); ?>" value="<?php echo esc_attr( $crafted_topic ); ?>" class="topic-radio sr-only" <?php checked( $crafted_first ); ?> />
								<label for="<?php echo esc_attr( $crafted_id ); ?>" class="cursor-pointer h-9 px-4 inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-white text-[13px] font-medium hover:border-zinc-900 transition"><?php crafted_icon( $crafted_ico, 15 ); ?><?php echo esc_html( $crafted_topic ); ?></label>
								<?php
								$crafted_first = false;
							endforeach;
							?>
						</div>
					</fieldset>

					<div class="mt-6 grid sm:grid-cols-2 gap-4">
						<div>
							<label for="name" class="block text-[12px] font-medium text-zinc-600 mb-1.5"><?php esc_html_e( 'Name', 'crafted' ); ?> <span class="text-zinc-400">*</span></label>
							<input id="name" name="name" type="text" required class="w-full h-11 px-3.5 rounded-xl border border-zinc-200 text-[14px] placeholder:text-zinc-400 focus:border-zinc-900 transition" placeholder="<?php esc_attr_e( 'Your name', 'crafted' ); ?>" />
						</div>
						<div>
							<label for="email" class="block text-[12px] font-medium text-zinc-600 mb-1.5"><?php esc_html_e( 'Email', 'crafted' ); ?> <span class="text-zinc-400">*</span></label>
							<input id="email" name="email" type="email" required class="w-full h-11 px-3.5 rounded-xl border border-zinc-200 text-[14px] placeholder:text-zinc-400 focus:border-zinc-900 transition" placeholder="<?php esc_attr_e( 'you@example.com', 'crafted' ); ?>" />
						</div>
					</div>

					<div class="mt-4">
						<label for="subject" class="block text-[12px] font-medium text-zinc-600 mb-1.5"><?php esc_html_e( 'Subject', 'crafted' ); ?></label>
						<input id="subject" name="subject" type="text" class="w-full h-11 px-3.5 rounded-xl border border-zinc-200 text-[14px] placeholder:text-zinc-400 focus:border-zinc-900 transition" placeholder="<?php esc_attr_e( 'A short summary', 'crafted' ); ?>" />
					</div>

					<div class="mt-4">
						<label for="message" class="block text-[12px] font-medium text-zinc-600 mb-1.5"><?php esc_html_e( 'Message', 'crafted' ); ?> <span class="text-zinc-400">*</span></label>
						<textarea id="message" name="message" rows="6" required class="w-full rounded-xl border border-zinc-200 p-3.5 text-[14px] placeholder:text-zinc-400 focus:border-zinc-900 transition" placeholder="<?php esc_attr_e( 'What can I help with?', 'crafted' ); ?>"></textarea>
					</div>

					<!-- Honeypot: hidden from users, filled only by bots. -->
					<div class="hidden" aria-hidden="true">
						<label for="website"><?php esc_html_e( 'Leave this field empty', 'crafted' ); ?></label>
						<input id="website" name="website" type="text" tabindex="-1" autocomplete="off" />
					</div>

					<div class="mt-6 flex items-center justify-between gap-4">
						<p class="text-[12px] text-zinc-400" id="crafted-contact-status" role="status" aria-live="polite"><?php esc_html_e( 'Typically replies within a day.', 'crafted' ); ?></p>
						<button type="submit" class="h-11 px-6 rounded-full bg-zinc-900 text-white text-[14px] font-medium hover:bg-black transition shrink-0"><?php esc_html_e( 'Send message', 'crafted' ); ?></button>
					</div>
				</form>
			</div>

			<aside class="md:col-span-5 min-w-0">
				<div class="flex flex-col gap-5">
					<div class="rounded-card bg-white border border-zinc-200 p-6 shadow-soft">
						<p class="text-[12px] font-mono uppercase tracking-widest text-zinc-400"><?php esc_html_e( 'Reach out about', 'crafted' ); ?></p>
						<ul class="mt-4 space-y-4">
							<?php
							$crafted_reasons = [
								[ 'headset', __( 'Support', 'crafted' ), __( 'Bugs, install help, or questions about a product you own.', 'crafted' ) ],
								[ 'megaphone', __( 'Advertising', 'crafted' ), __( 'Sponsorships, newsletter placements, or partnerships.', 'crafted' ) ],
								[ 'briefcase', __( 'Paid work', 'crafted' ), __( 'Custom plugins, themes, or one-off development jobs.', 'crafted' ) ],
								[ 'chat', __( 'Something else', 'crafted' ), __( 'Anything that doesn’t fit the boxes above.', 'crafted' ) ],
							];
							foreach ( $crafted_reasons as $crafted_r ) :
								?>
								<li class="flex gap-3">
									<span class="w-9 h-9 rounded-xl bg-zinc-50 border border-zinc-200 grid place-items-center shrink-0"><?php crafted_icon( $crafted_r[0], 17 ); ?></span>
									<div>
										<p class="text-[14px] font-medium"><?php echo esc_html( $crafted_r[1] ); ?></p>
										<p class="text-[13px] leading-6 text-zinc-500"><?php echo esc_html( $crafted_r[2] ); ?></p>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			</aside>

		</div>
	</section>
</main>
<?php
get_footer();
