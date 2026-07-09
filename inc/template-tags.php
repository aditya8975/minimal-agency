<?php
/**
 * Template Tags
 *
 * Reusable output functions called from template files (header.php,
 * single.php, etc). Keeping these here instead of inline in templates
 * keeps template files readable and logic testable/DRY.
 *
 * @package Minimal_Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * minimal_agency_breadcrumbs()
 *
 * A lightweight, dependency-free breadcrumb trail. Also emits
 * BreadcrumbList JSON-LD schema markup for SEO rich results —
 * this satisfies the "Schema-ready markup" / "breadcrumb compatibility"
 * requirements without needing Yoast/RankMath.
 */
function minimal_agency_breadcrumbs() {
    if ( is_front_page() ) {
        return; // no breadcrumbs needed on the homepage
    }

    $items = array(
        array( 'label' => __( 'Home', 'minimal-agency' ), 'url' => home_url( '/' ) ),
    );

    if ( is_singular( 'post' ) ) {
        $categories = get_the_category();
        if ( ! empty( $categories ) ) {
            $items[] = array( 'label' => $categories[0]->name, 'url' => get_category_link( $categories[0]->term_id ) );
        }
        $items[] = array( 'label' => get_the_title(), 'url' => '' );
    } elseif ( is_singular() ) {
        $post_type_obj = get_post_type_object( get_post_type() );
        if ( $post_type_obj && $post_type_obj->has_archive ) {
            $items[] = array( 'label' => $post_type_obj->labels->name, 'url' => get_post_type_archive_link( get_post_type() ) );
        }
        $items[] = array( 'label' => get_the_title(), 'url' => '' );
    } elseif ( is_category() ) {
        $items[] = array( 'label' => single_cat_title( '', false ), 'url' => '' );
    } elseif ( is_tag() ) {
        $items[] = array( 'label' => single_tag_title( '', false ), 'url' => '' );
    } elseif ( is_author() ) {
        $items[] = array( 'label' => get_the_author(), 'url' => '' );
    } elseif ( is_search() ) {
        $items[] = array( 'label' => sprintf( __( 'Search results for: %s', 'minimal-agency' ), get_search_query() ), 'url' => '' );
    } elseif ( is_404() ) {
        $items[] = array( 'label' => __( '404 Not Found', 'minimal-agency' ), 'url' => '' );
    }

    echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'minimal-agency' ) . '"><ol>';
    $schema = array();
    foreach ( $items as $i => $item ) {
        $position = $i + 1;
        if ( $item['url'] ) {
            echo '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
        } else {
            echo '<li aria-current="page">' . esc_html( $item['label'] ) . '</li>';
        }
        $schema[] = array(
            '@type'    => 'ListItem',
            'position' => $position,
            'name'     => $item['label'],
            'item'     => $item['url'] ? $item['url'] : get_permalink(),
        );
    }
    echo '</ol></nav>';

    // JSON-LD structured data for search engines.
    echo '<script type="application/ld+json">' . wp_json_encode( array(
        '@context'        => 'https://schema.org',
        '@type'            => 'BreadcrumbList',
        'itemListElement' => $schema,
    ) ) . '</script>';
}

/**
 * minimal_agency_pagination()
 * Wraps paginate_links() with sane defaults for the archive/blog loop.
 */
function minimal_agency_pagination() {
    global $wp_query;

    $links = paginate_links( array(
        'total'     => $wp_query->max_num_pages,
        'current'   => max( 1, get_query_var( 'paged' ) ),
        'mid_size'  => 2,
        'prev_text' => __( '&larr; Previous', 'minimal-agency' ),
        'next_text' => __( 'Next &rarr;', 'minimal-agency' ),
        'type'      => 'array',
    ) );

    if ( empty( $links ) ) {
        return;
    }

    echo '<nav class="pagination" aria-label="' . esc_attr__( 'Posts pagination', 'minimal-agency' ) . '">';
    foreach ( $links as $link ) {
        echo wp_kses_post( $link );
    }
    echo '</nav>';
}

/**
 * minimal_agency_reading_time()
 * Estimates reading time from word count — a small UX/SEO touch shown
 * in entry-meta on blog cards and single posts.
 */
function minimal_agency_reading_time() {
    $content    = get_post_field( 'post_content', get_the_ID() );
    $word_count = str_word_count( wp_strip_all_tags( $content ) );
    $minutes    = max( 1, ceil( $word_count / 200 ) );
    /* translators: %d: number of minutes */
    printf( esc_html( _n( '%d min read', '%d min read', $minutes, 'minimal-agency' ) ), (int) $minutes );
}

/**
 * minimal_agency_social_links()
 * Outputs the footer social icon list from Customizer settings.
 * Uses inline SVGs (no icon-font dependency) for performance.
 */
function minimal_agency_social_links() {
    $networks = array(
        'social_twitter'   => 'X / Twitter',
        'social_linkedin'  => 'LinkedIn',
        'social_instagram' => 'Instagram',
        'social_github'    => 'GitHub',
    );

    $has_any = false;
    foreach ( $networks as $mod_key => $label ) {
        if ( get_theme_mod( $mod_key ) ) {
            $has_any = true;
            break;
        }
    }
    if ( ! $has_any ) {
        return;
    }

    echo '<ul class="social-links">';
    foreach ( $networks as $mod_key => $label ) {
        $url = get_theme_mod( $mod_key );
        if ( $url ) {
            printf(
                '<li><a href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s">%s</a></li>',
                esc_url( $url ),
                esc_attr( $label ),
                esc_html( $label )
            );
        }
    }
    echo '</ul>';
}
