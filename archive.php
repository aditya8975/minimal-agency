<?php
/**
 * The Generic Archive Template
 * Handles date archives and any post type archive that doesn't have
 * its own archive-{post_type}.php (Template Hierarchy fallback).
 *
 * @package Minimal_Agency
 */

get_header();
?>

<div class="container section">
    <header class="page-header section-header">
        <h1><?php the_archive_title(); ?></h1>
        <?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
    </header>

    <?php minimal_agency_breadcrumbs(); ?>

    <div class="content-layout <?php echo is_active_sidebar( 'sidebar-primary' ) ? 'has-sidebar' : ''; ?>">
        <div class="content-area grid grid-3">
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/content', get_post_type() ); ?>
                <?php endwhile; ?>
            <?php else : ?>
                <?php get_template_part( 'template-parts/content', 'none' ); ?>
            <?php endif; ?>
        </div>

        <?php if ( is_active_sidebar( 'sidebar-primary' ) ) : ?>
            <?php get_sidebar(); ?>
        <?php endif; ?>
    </div>

    <?php minimal_agency_pagination(); ?>
</div>

<?php
get_footer();
