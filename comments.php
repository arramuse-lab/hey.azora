<?php
/**
 * Comments Template.
 *
 * Exits cleanly on password-protected posts and supports threaded replies and pagination.
 *
 * @package Azora
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="hey-azora-comments hey-azora-glass" aria-label="<?php esc_attr_e( 'Comments', 'hey-azora' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="hey-azora-comments-title">
			<?php
			$hey_azora_comment_count = get_comments_number();
			printf(
				/* translators: 1: comment count number, 2: post title. */
				esc_html( _n( '%1$s comment on “%2$s”', '%1$s comments on “%2$s”', (int) $hey_azora_comment_count, 'hey-azora' ) ),
				esc_html( number_format_i18n( (int) $hey_azora_comment_count ) ),
				esc_html( hey_azora_get_post_title() )
			);
			?>
		</h2>

		<ol class="hey-azora-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => __( 'Previous Comments', 'hey-azora' ),
				'next_text' => __( 'Next Comments', 'hey-azora' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="hey-azora-no-comments"><?php esc_html_e( 'Comments are closed.', 'hey-azora' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
			'title_reply_after'  => '</h3>',
			'class_submit'       => 'hey-azora-btn hey-azora-btn-primary',
		)
	);
	?>
</section>
