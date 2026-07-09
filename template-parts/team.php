<?php
/**
 * Template part: Team section — queries the 'team_member' CPT.
 *
 * @package Minimal_Agency
 */

$team_query = new WP_Query( array(
    'post_type'      => 'team_member',
    'posts_per_page' => 4,
    'post_status'    => 'publish',
    'no_found_rows'  => true,
) );

if ( $team_query->have_posts() ) :
    ?>
    <section class="section section-alt" id="team">
        <div class="container">
            <div class="section-header">
                <h2><?php esc_html_e( 'Meet The Team', 'minimal-agency' ); ?></h2>
                <p><?php esc_html_e( 'The people behind the work.', 'minimal-agency' ); ?></p>
            </div>
            <div class="grid grid-4">
                <?php while ( $team_query->have_posts() ) : $team_query->the_post(); ?>
                    <div class="team-member">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'agency-team', array( 'loading' => 'lazy', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
                        <?php endif; ?>
                        <h3><?php the_title(); ?></h3>
                        <?php
                        $position = get_post_meta( get_the_ID(), '_position', true );
                        $company  = get_post_meta( get_the_ID(), '_company', true );
                        if ( $position ) :
                            ?>
                            <p class="position">
                                <?php echo esc_html( $position ); ?><?php echo $company ? ', ' . esc_html( $company ) : ''; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    <?php
    wp_reset_postdata();
endif;
