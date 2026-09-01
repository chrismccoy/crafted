<?php
/**
 * wp_list_comments() callback
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'crafted_comment' ) ) :
	/**
	 * Render a single comment.
	 */
	function crafted_comment( $comment, $args, $depth ) {
		$avatar_size = $depth > 1 ? 36 : 40;
		$is_author   = ( $comment->user_id && (int) $comment->user_id === (int) get_the_author_meta( 'ID' ) );

		$reply_icon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 14 4 9 9 4"/><path d="M20 20v-7a4 4 0 0 0-4-4H4"/></svg>';
		?>
		<li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment' ); ?>>
			<article class="comment-body" id="div-comment-<?php comment_ID(); ?>">
				<div class="flex gap-3">
					<span class="shrink-0"><?php echo get_avatar( $comment, $avatar_size, '', '', [ 'class' => 'rounded-full' ] ); ?></span>
					<div class="flex-1 min-w-0">
						<header class="comment-meta flex items-center gap-2 text-[13px]">
							<span class="comment-author font-medium text-zinc-900"><?php echo esc_html( get_comment_author( $comment ) ); ?></span>
							<?php if ( $is_author ) : ?>
								<span class="text-[9px] font-mono uppercase tracking-widest px-1.5 py-0.5 rounded-full bg-zinc-900 text-white"><?php esc_html_e( 'Author', 'crafted' ); ?></span>
							<?php endif; ?>
							<span class="text-zinc-300">·</span>
							<a href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>" class="comment-metadata text-zinc-400 font-mono text-[12px] hover:text-zinc-600">
								<time datetime="<?php echo esc_attr( get_comment_time( 'c' ) ); ?>"><?php echo esc_html( get_comment_date( '', $comment ) ); ?></time>
							</a>
						</header>
						<div class="comment-content mt-1.5 text-[14px] leading-6 text-zinc-600">
							<?php comment_text(); ?>
						</div>
						<?php if ( '0' === $comment->comment_approved ) : ?>
							<p class="text-[12px] text-amber-600 mt-2"><?php esc_html_e( 'Your comment is awaiting moderation.', 'crafted' ); ?></p>
						<?php endif; ?>
						<footer class="mt-2">
							<?php
							comment_reply_link(
								array_merge(
									$args,
									[
										'add_below' => 'div-comment',
										'depth'     => $depth,
										'max_depth' => $args['max_depth'],
										'reply_text' => $reply_icon . '<span>' . esc_html__( 'Reply', 'crafted' ) . '</span>',
									]
								),
								$comment
							);
							?>
						</footer>
					</div>
				</div>
			</article>
		<?php
		// No closing </li>: Walker_Comment appends children and the closing tag.
	}
endif;
