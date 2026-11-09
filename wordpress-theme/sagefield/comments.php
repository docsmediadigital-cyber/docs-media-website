<?php
/**
 * Comments.
 *
 * @package Sagefield
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$sagefield_count = get_comments_number();
			/* translators: %s: comment count. */
			echo esc_html( sprintf( _n( '%s comment', '%s comments', $sagefield_count, 'sagefield' ), number_format_i18n( $sagefield_count ) ) );
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'sagefield' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_submit' => 'sf-btn',
			'title_reply'  => esc_html__( 'Leave a comment', 'sagefield' ),
		)
	);
	?>
</section>
