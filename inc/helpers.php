<?php
/**
 * Generic Helper Functions
 *
 * Small, reusable utilities that don't belong to a specific feature
 * module. Kept separate from template-tags.php, which is specifically
 * for functions that ECHO markup — these are pure logic/data helpers.
 *
 * @package Minimal_Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * minimal_agency_is_agency_page()
 * True on the front page or on any page using the front-page/homepage
 * sections template — used to conditionally load homepage-only assets.
 */
function minimal_agency_is_agency_page() {
    return is_front_page();
}

/**
 * minimal_agency_get_excerpt()
 * Returns a safely-trimmed excerpt of custom length, falling back to
 * post_content when no manual excerpt is set. wp_trim_words() already
 * strips tags and shortcodes, so this is XSS-safe for direct echo
 * with esc_html() at the call site.
 */
function minimal_agency_get_excerpt( $post_id = null, $word_count = 20 ) {
    $post_id = $post_id ? $post_id : get_the_ID();
    $excerpt = get_the_excerpt( $post_id );
    return wp_trim_words( $excerpt, $word_count, '&hellip;' );
}

/**
 * minimal_agency_svg_icon()
 * Returns inline SVG markup for a small fixed set of icons used in the
 * theme (menu, search, social). Avoids loading an entire icon font
 * (performance) and avoids uncontrolled dynamic file includes (security —
 * this is a hardcoded whitelist, never derived from user input).
 */
function minimal_agency_svg_icon( $name ) {
    $icons = array(
        'search' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
        'arrow-right' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
    );

    return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * minimal_agency_body_classes()
 * Adds a couple of useful conditional classes to <body> for CSS hooks
 * (e.g. styling the front page hero differently from interior pages).
 */
function minimal_agency_body_classes( $classes ) {
    if ( is_front_page() ) {
        $classes[] = 'is-front-page';
    }
    if ( ! is_active_sidebar( 'sidebar-primary' ) ) {
        $classes[] = 'no-sidebar';
    }
    return $classes;
}
add_filter( 'body_class', 'minimal_agency_body_classes' );

/**
 * minimal_agency_excerpt_length()
 * Overrides the default 55-word auto-excerpt with a shorter, card-friendly
 * length, applied globally via the standard 'excerpt_length' filter.
 */
function minimal_agency_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'minimal_agency_excerpt_length' );

function minimal_agency_excerpt_more( $more ) {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'minimal_agency_excerpt_more' );
