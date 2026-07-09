<?php
/**
 * The Blog Posts Index Template
 *
 * home.php governs the "Posts page" (Settings > Reading > Posts page)
 * when a static front page is also configured. It's distinct from
 * front-page.php: front-page.php is the homepage; home.php is
 * wherever the blog listing lives if it's not the homepage.
 *
 * @package Minimal_Agency
 */

get_header();
?>

<div class="container section">
    <?php if ( is_home() && ! is_front_page() ) : ?>
        <header class="page-header section-header">
            <h1><?php single_post_title(); ?></h1>
        </header>
    <?php endif; ?>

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
