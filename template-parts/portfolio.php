<?php
/**
 * Template part: Portfolio section — queries the 'portfolio' CPT
 * registered in inc/custom-post-types.php.
 *
 * @package Minimal_Agency
 */

$portfolio_query = new WP_Query( array(
    'post_type'      => 'portfolio',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
    'no_found_rows'  => true,
) );

if ( $portfolio_query->have_posts() ) :
    ?>
    <section class="section" id="portfolio">
        <div class="container">
            <div class="section-header">
                <h2><?php esc_html_e( 'Selected Work', 'minimal-agency' ); ?></h2>
                <p><?php esc_html_e( 'A few recent projects we are proud of.', 'minimal-agency' ); ?></p>
            </div>
            <div class="grid grid-3">
                <?php while ( $portfolio_query->have_posts() ) : $portfolio_query->the_post(); ?>
                    <div class="portfolio-item">
                        <a href="<?php the_permalink(); ?>">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'agency-portfolio', array( 'loading' => 'lazy', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
                            <?php endif; ?>
                        </a>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <?php
                        $client = get_post_meta( get_the_ID(), '_client_name', true );
                        if ( $client ) {
                            echo '<p class="entry-meta">' . esc_html( $client ) . '</p>';
                        }
                        ?>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="text-center" style="margin-top:2.5rem;">
                <a class="btn btn-outline" href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ); ?>">
                    <?php esc_html_e( 'View All Projects', 'minimal-agency' ); ?>
                </a>
            </div>
        </div>
    </section>
    <?php
    wp_reset_postdata();
endif;
