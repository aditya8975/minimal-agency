<?php
/**
 * Template part: Latest Blog Posts section for the homepage.
 *
 * @package Minimal_Agency
 */

$latest_query = new WP_Query( array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
    'no_found_rows'  => true,
) );

if ( $latest_query->have_posts() ) :
    ?>
    <section class="section section-alt" id="blog">
        <div class="container">
            <div class="section-header">
                <h2><?php esc_html_e( 'From The Blog', 'minimal-agency' ); ?></h2>
            </div>
            <div class="grid grid-3">
                <?php while ( $latest_query->have_posts() ) : $latest_query->the_post(); ?>
                    <?php get_template_part( 'template-parts/content' ); ?>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    <?php
    wp_reset_postdata();
endif;
