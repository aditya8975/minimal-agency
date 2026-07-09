<?php
/**
 * The Main Template File (fallback)
 *
 * index.php is the ONE required file in the Template Hierarchy — if no
 * more specific template matches (front-page.php, single.php, etc.),
 * WordPress falls back to this file. Here it renders a standard blog
 * loop, since that's the most common fallback scenario.
 *
 * @package Minimal_Agency
 */

get_header();
?>

<div class="container section">
    <div class="content-layout <?php echo is_active_sidebar( 'sidebar-primary' ) ? 'has-sidebar' : ''; ?>">

        <div class="content-area">
            <?php if ( have_posts() ) : ?>

                <?php while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/content', get_post_type() ); ?>
                <?php endwhile; ?>

                <?php minimal_agency_pagination(); ?>

            <?php else : ?>
                <?php get_template_part( 'template-parts/content', 'none' ); ?>
            <?php endif; ?>
        </div><!-- .content-area -->

        <?php if ( is_active_sidebar( 'sidebar-primary' ) ) : ?>
            <?php get_sidebar(); ?>
        <?php endif; ?>

    </div><!-- .content-layout -->
</div><!-- .container -->

<?php
get_footer();
