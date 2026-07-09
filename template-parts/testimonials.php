<?php
/**
 * Template part: Testimonials section — queries the 'testimonial' CPT.
 *
 * @package Minimal_Agency
 */

$testimonial_query = new WP_Query( array(
    'post_type'      => 'testimonial',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
    'no_found_rows'  => true,
) );

if ( $testimonial_query->have_posts() ) :
    ?>
    <section class="section" id="testimonials">
        <div class="container">
            <div class="section-header">
                <h2><?php esc_html_e( 'What Clients Say', 'minimal-agency' ); ?></h2>
            </div>
            <div class="grid grid-3">
                <?php while ( $testimonial_query->have_posts() ) : $testimonial_query->the_post(); ?>
                    <div class="testimonial card">
                        <blockquote><?php the_content(); ?></blockquote>
                        <p class="author"><?php the_title(); ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    <?php
    wp_reset_postdata();
endif;
