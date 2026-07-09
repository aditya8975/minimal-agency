<?php
/**
 * Search Results Template
 *
 * @package Minimal_Agency
 */

get_header();
?>

<div class="container section">
    <header class="page-header section-header">
        <h1>
            <?php
            printf(
                /* translators: %s: search query */
                esc_html__( 'Search Results for: %s', 'minimal-agency' ),
                '<span>' . esc_html( get_search_query() ) . '</span>'
            );
            ?>
        </h1>
    </header>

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
