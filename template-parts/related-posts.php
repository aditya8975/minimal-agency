<?php
/**
 * Template part: Related Posts, shown at the bottom of single.php.
 * Matches on shared categories; falls back to recent posts if the
 * current post has none.
 *
 * @package Minimal_Agency
 */

$categories = get_the_category();
$cat_ids    = wp_list_pluck( $categories, 'term_id' );

$related_args = array(
    'post_type'           => 'post',
    'posts_per_page'      => 3,
    'post__not_in'        => array( get_the_ID() ),
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
);

if ( ! empty( $cat_ids ) ) {
    $related_args['category__in'] = $cat_ids;
}

$related_query = new WP_Query( $related_args );

if ( $related_query->have_posts() ) :
    ?>
    <section class="related-posts">
        <h2><?php esc_html_e( 'Related Posts', 'minimal-agency' ); ?></h2>
        <div class="grid grid-3">
            <?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
                <?php get_template_part( 'template-parts/content' ); ?>
            <?php endwhile; ?>
        </div>
    </section>
    <?php
    wp_reset_postdata();
endif;
