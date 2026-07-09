<?php
/**
 * Single Portfolio Project Template
 * Template Hierarchy match: single-portfolio.php overrides the
 * generic single.php specifically for the 'portfolio' CPT.
 *
 * @package Minimal_Agency
 */

get_header();
?>

<div class="container section">
    <?php minimal_agency_breadcrumbs(); ?>

    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <header class="entry-header">
                <h1 class="entry-title"><?php the_title(); ?></h1>
            </header>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="post-thumbnail">
                    <?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-3" style="margin:2rem 0;">
                <?php
                $client   = get_post_meta( get_the_ID(), '_client_name', true );
                $url      = get_post_meta( get_the_ID(), '_project_url', true );
                $date     = get_post_meta( get_the_ID(), '_completion_date', true );
                ?>
                <?php if ( $client ) : ?>
                    <div class="card">
                        <strong><?php esc_html_e( 'Client', 'minimal-agency' ); ?></strong>
                        <p><?php echo esc_html( $client ); ?></p>
                    </div>
                <?php endif; ?>
                <?php if ( $date ) : ?>
                    <div class="card">
                        <strong><?php esc_html_e( 'Completed', 'minimal-agency' ); ?></strong>
                        <p><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $date ) ) ); ?></p>
                    </div>
                <?php endif; ?>
                <?php if ( $url ) : ?>
                    <div class="card">
                        <strong><?php esc_html_e( 'Live Site', 'minimal-agency' ); ?></strong>
                        <p><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $url ); ?></a></p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>

            <?php
            $terms = get_the_terms( get_the_ID(), 'project_category' );
            if ( $terms && ! is_wp_error( $terms ) ) {
                echo '<div class="entry-tags">';
                foreach ( $terms as $term ) {
                    echo '<a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a> ';
                }
                echo '</div>';
            }
            ?>
        </article>
    <?php endwhile; ?>
</div>

<?php
get_footer();
