<?php
/**
 * The Single Post Template
 * Governs individual blog post URLs (/blog/post-slug/). WordPress's
 * Template Hierarchy checks for single-{post_type}-{slug}.php, then
 * single-{post_type}.php, then falls back to this generic single.php.
 *
 * @package Minimal_Agency
 */

get_header();
?>

<div class="container section">
    <div class="content-layout <?php echo is_active_sidebar( 'sidebar-primary' ) ? 'has-sidebar' : ''; ?>">

        <div class="content-area">
            <?php minimal_agency_breadcrumbs(); ?>

            <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                        <div class="entry-meta">
                            <?php
                            printf(
                                /* translators: 1: publish date, 2: author name */
                                esc_html__( 'Published %1$s by %2$s', 'minimal-agency' ),
                                '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>',
                                '<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>'
                            );
                            ?>
                            &middot; <?php minimal_agency_reading_time(); ?>
                        </div>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); // eager: LCP element, don't lazy-load it ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content">
                        <?php
                        the_content();
                        wp_link_pages( array(
                            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'minimal-agency' ),
                            'after'  => '</div>',
                        ) );
                        ?>
                    </div>

                    <footer class="entry-footer">
                        <?php
                        $tags = get_the_tag_list( '', ', ' );
                        if ( $tags ) {
                            echo '<div class="entry-tags">' . wp_kses_post( $tags ) . '</div>';
                        }
                        ?>
                    </footer>
                </article>

                <?php get_template_part( 'template-parts/related-posts' ); ?>

                <?php if ( comments_open() || get_comments_number() ) : ?>
                    <?php comments_template(); ?>
                <?php endif; ?>

            <?php endwhile; ?>
        </div>

        <?php if ( is_active_sidebar( 'sidebar-primary' ) ) : ?>
            <?php get_sidebar(); ?>
        <?php endif; ?>

    </div>
</div>

<?php
get_footer();
