<?php
/**
 * Template part: single post/entry card used inside The Loop.
 * get_template_part( 'template-parts/content', get_post_type() ) will
 * look for content-{post_type}.php first, then fall back to this file —
 * this is WordPress's built-in template part hierarchy at work.
 *
 * @package Minimal_Agency
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-card card' ); ?>>

    <?php if ( has_post_thumbnail() ) : ?>
        <a href="<?php the_permalink(); ?>" class="post-thumbnail">
            <?php the_post_thumbnail( 'agency-blog-card', array( 'loading' => 'lazy', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
        </a>
    <?php endif; ?>

    <div class="entry-meta">
        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
        &middot; <?php minimal_agency_reading_time(); ?>
    </div>

    <h2 class="entry-title">
        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>

    <div class="entry-summary">
        <p><?php echo esc_html( minimal_agency_get_excerpt() ); ?></p>
    </div>

    <a class="btn btn-outline" href="<?php the_permalink(); ?>">
        <?php esc_html_e( 'Read More', 'minimal-agency' ); ?>
    </a>

</article>
