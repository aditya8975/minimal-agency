<?php
/**
 * Author Archive Template
 * Shows a bio card for the author plus their posts.
 *
 * @package Minimal_Agency
 */

get_header();
$author_id = get_query_var( 'author' );
?>

<div class="container section">
    <header class="page-header section-header author-header">
        <?php echo get_avatar( $author_id, 96 ); ?>
        <h1><?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?></h1>
        <?php
        $bio = get_the_author_meta( 'description', $author_id );
        if ( $bio ) {
            echo '<p class="archive-description">' . esc_html( $bio ) . '</p>';
        }
        ?>
    </header>

    <?php minimal_agency_breadcrumbs(); ?>

    <div class="content-area grid grid-3">
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <?php get_template_part( 'template-parts/content', get_post_type() ); ?>
            <?php endwhile; ?>
        <?php else : ?>
            <?php get_template_part( 'template-parts/content', 'none' ); ?>
        <?php endif; ?>
    </div>

    <?php minimal_agency_pagination(); ?>
</div>

<?php
get_footer();
