<?php
/**
 * Portfolio Archive Template
 * Template Hierarchy match for the CPT archive at /portfolio/.
 *
 * @package Minimal_Agency
 */

get_header();
?>

<div class="container section">
    <header class="page-header section-header">
        <h1><?php esc_html_e( 'Our Portfolio', 'minimal-agency' ); ?></h1>
        <p><?php esc_html_e( 'A complete look at the projects we have shipped.', 'minimal-agency' ); ?></p>
    </header>

    <?php minimal_agency_breadcrumbs(); ?>

    <div class="grid grid-3">
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <div class="portfolio-item">
                    <a href="<?php the_permalink(); ?>">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'agency-portfolio', array( 'loading' => 'lazy' ) ); ?>
                        <?php endif; ?>
                    </a>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <?php get_template_part( 'template-parts/content', 'none' ); ?>
        <?php endif; ?>
    </div>

    <?php minimal_agency_pagination(); ?>
</div>

<?php
get_footer();
