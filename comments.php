<?php
/**
 * The Comments Template
 *
 * Handles both the comment list and the comment submission form.
 * Included via comments_template() from single.php/page.php. WordPress
 * requires an is_single()/password check guard at the top of this file
 * — omitting it is a common security/UX bug (leaks comments on
 * password-protected posts).
 *
 * @package Minimal_Agency
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">

    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title">
            <?php
            $comment_count = get_comments_number();
            printf(
                /* translators: %d: number of comments */
                esc_html( _n( '%d Comment', '%d Comments', $comment_count, 'minimal-agency' ) ),
                (int) $comment_count
            );
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size' => 48,
            ) );
            ?>
        </ol>

        <?php the_comments_pagination(); ?>

    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() ) : ?>
        <p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'minimal-agency' ); ?></p>
    <?php endif; ?>

    <?php
    comment_form( array(
        'class_form'   => 'comment-form',
        'title_reply'  => __( 'Leave a Comment', 'minimal-agency' ),
        'label_submit' => __( 'Post Comment', 'minimal-agency' ),
    ) );
    ?>

</div><!-- .comments-area -->
