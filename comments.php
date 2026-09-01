<?php
/**
 * Comments template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}

require_once get_template_directory() . '/template-parts/comment.php';

$crafted_input_class    = 'w-full h-11 px-3.5 rounded-xl border border-zinc-200 text-[14px] placeholder:text-zinc-400 focus:border-zinc-900 transition';
$crafted_label_class    = 'block text-[12px] font-medium text-zinc-600 mb-1.5';
$crafted_required_mark  = ' <span class="text-zinc-400">*</span>';

$crafted_comment_fields = [
	'author' => '<div class="mt-4 grid sm:grid-cols-2 gap-3"><div class="comment-form-author">'
		. '<label for="author" class="' . esc_attr( $crafted_label_class ) . '">' . esc_html__( 'Name', 'crafted' ) . $crafted_required_mark . '</label>'
		. '<input id="author" name="author" type="text" required class="' . esc_attr( $crafted_input_class ) . '" placeholder="' . esc_attr__( 'Your name', 'crafted' ) . '" value="" /></div>',
	'email'  => '<div class="comment-form-email">'
		. '<label for="email" class="' . esc_attr( $crafted_label_class ) . '">' . esc_html__( 'Email', 'crafted' ) . $crafted_required_mark . '</label>'
		. '<input id="email" name="email" type="email" required class="' . esc_attr( $crafted_input_class ) . '" placeholder="' . esc_attr__( 'you@example.com', 'crafted' ) . '" value="" /></div></div>',
	'url'    => '<div class="comment-form-url mt-3">'
		. '<label for="url" class="' . esc_attr( $crafted_label_class ) . '">' . esc_html__( 'Website', 'crafted' ) . '</label>'
		. '<input id="url" name="url" type="url" class="' . esc_attr( $crafted_input_class ) . '" placeholder="https://" value="" /></div>',
	'cookies' => '<div class="comment-form-cookies-consent mt-3 flex items-start gap-2.5">'
		. '<input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes" class="mt-0.5 h-4 w-4 rounded border-zinc-300 accent-zinc-900" />'
		. '<label for="wp-comment-cookies-consent" class="text-[13px] leading-5 text-zinc-500">' . esc_html__( 'Save my name, email, and website in this browser for the next time I comment.', 'crafted' ) . '</label></div>',
];

$crafted_comment_form_args = [
	'class_form'           => 'comment-form rounded-[20px] bg-white border border-zinc-200 p-6 shadow-soft',
	'title_reply'          => esc_html__( 'Leave a response', 'crafted' ),
	'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title mt-4 text-[18px] font-semibold tracking-tight">',
	'title_reply_after'    => '</h3>',
	'fields'               => $crafted_comment_fields,
	'comment_field'        => '<div class="comment-form-comment mt-3"><label for="comment" class="' . esc_attr( $crafted_label_class ) . '">' . esc_html__( 'Comment', 'crafted' ) . $crafted_required_mark . '</label>'
		. '<textarea id="comment" name="comment" rows="4" required class="w-full rounded-xl border border-zinc-200 p-3.5 text-[14px] placeholder:text-zinc-400 focus:border-zinc-900 transition" placeholder="' . esc_attr__( 'Write a comment…', 'crafted' ) . '"></textarea></div>',
	'logged_in_as'         => '<p class="logged-in-as mt-3 text-[13px] text-zinc-500">' . sprintf(
		wp_kses_post( __( 'Logged in as <a href="%1$s" class="font-medium text-zinc-900 hover:underline underline-offset-2">%2$s</a>. <a href="%3$s" class="hover:underline underline-offset-2">Log out?</a>', 'crafted' ) ),
		esc_url( get_edit_user_link() ),
		esc_html( wp_get_current_user()->display_name ),
		esc_url( wp_logout_url( get_permalink() ) )
	) . '</p>',
	'comment_notes_before' => '',
	'comment_notes_after'  => '',
	'submit_button'        => '<button type="submit" name="%1$s" id="%2$s" class="%3$s">%4$s</button>',
	'submit_field'         => '<div class="form-submit mt-5 flex items-center justify-between gap-4"><p class="text-[12px] text-zinc-400">' . esc_html__( 'Your email address will not be published.', 'crafted' ) . '</p><span>%1$s %2$s</span></div>',
	'class_submit'         => 'h-10 px-5 rounded-full bg-zinc-900 text-white text-[13px] font-medium hover:bg-black transition shrink-0',
	'label_submit'         => esc_html__( 'Post comment', 'crafted' ),
];
?>
<section class="max-w-content mx-auto px-6 pb-24" id="comments">
	<div class="max-w-[760px]">

		<?php if ( have_comments() ) : ?>
			<h2 class="text-[22px] font-bold tracking-tight">
				<?php
				$crafted_count = get_comments_number();
				printf(
					esc_html__( 'Responses %s', 'crafted' ),
					'<span class="text-zinc-400 font-normal">(' . esc_html( number_format_i18n( $crafted_count ) ) . ')</span>'
				);
				?>
			</h2>

			<ol class="comment-list mt-8 space-y-8">
				<?php
				wp_list_comments(
					[
						'callback'    => 'crafted_comment',
						'style'       => 'ol',
						'avatar_size' => 40,
					]
				);
				?>
			</ol>

			<?php
			the_comments_pagination(
				[
					'prev_text' => esc_html__( 'Older comments', 'crafted' ),
					'next_text' => esc_html__( 'Newer comments', 'crafted' ),
					'class'     => 'pagination',
				]
			);
			?>
		<?php endif; ?>

		<?php if ( comments_open() ) : ?>
			<?php comment_form( $crafted_comment_form_args ); ?>
		<?php elseif ( have_comments() ) : ?>
			<p class="mt-8 text-[13px] text-zinc-500"><?php esc_html_e( 'Comments are closed.', 'crafted' ); ?></p>
		<?php endif; ?>

	</div>
</section>
