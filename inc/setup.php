<?php
/**
 * Theme Setup
 *
 * Registers everything WordPress needs to know about this theme's
 * capabilities: add_theme_support() flags, nav menu locations,
 * image sizes, and content width.
 *
 * @package Minimal_Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * minimal_agency_setup()
 * Hooked to 'after_setup_theme' — this hook fires before WP starts
 * loading translations, so theme supports must be registered here,
 * not directly in functions.php top-level scope.
 */
function minimal_agency_setup() {

    // Makes the theme translation-ready. Text domain must match style.css.
    load_theme_textdomain( 'minimal-agency', MINIMAL_AGENCY_DIR . '/languages' );

    // Let WordPress manage the <title> tag (SEO best practice — avoids
    // hardcoding <title> in header.php).
    add_theme_support( 'title-tag' );

    // Enables featured images (post thumbnails) for posts and CPTs.
    add_theme_support( 'post-thumbnails' );

    // Allows users to set a logo via Customizer > Site Identity.
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Cleaner markup (uses <nav>, <figure> etc. instead of WP's default divs).
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Custom background color/image via Customizer.
    add_theme_support( 'custom-background', array(
        'default-color' => 'ffffff',
    ) );

    // Custom header image support (optional hero banner via Customizer).
    add_theme_support( 'custom-header', array(
        'width'  => 1600,
        'height' => 500,
        'flex-height' => true,
    ) );

    // RSS feed <link> auto-discovery in <head>.
    add_theme_support( 'automatic-feed-links' );

    // Responsive embeds for oEmbed content (YouTube, Twitter, etc.).
    add_theme_support( 'responsive-embeds' );

    // Full Customizer selective refresh (faster live-preview, no full reload).
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Opt in to wide/full alignment support if block editor is used on pages.
    add_theme_support( 'align-wide' );

    // Register navigation menu locations. Locations are then assigned
    // by the admin under Appearance > Menus.
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'minimal-agency' ),
        'footer'  => __( 'Footer Menu', 'minimal-agency' ),
    ) );

    // Custom image sizes used throughout template-parts/.
    add_image_size( 'agency-portfolio', 600, 450, true );
    add_image_size( 'agency-team', 400, 400, true );
    add_image_size( 'agency-blog-card', 800, 500, true );
}
add_action( 'after_setup_theme', 'minimal_agency_setup' );

/**
 * Sets the $content_width global, used by WP core/oEmbed to constrain
 * embedded media (e.g. YouTube iframes) to the theme's content column.
 */
function minimal_agency_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'minimal_agency_content_width', 800 );
}
add_action( 'after_setup_theme', 'minimal_agency_content_width', 0 );

/**
 * Register the primary widget area (sidebar) and three footer widget
 * columns. register_sidebar() just defines the *area*; users still need
 * to drag widgets into it under Appearance > Widgets.
 */
function minimal_agency_widgets_init() {

    register_sidebar( array(
        'name'          => __( 'Primary Sidebar', 'minimal-agency' ),
        'id'            => 'sidebar-primary',
        'description'   => __( 'Appears on blog archive and single post pages.', 'minimal-agency' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    for ( $i = 1; $i <= 3; $i++ ) {
        register_sidebar( array(
            /* translators: %d: footer column number */
            'name'          => sprintf( __( 'Footer Column %d', 'minimal-agency' ), $i ),
            'id'            => 'footer-' . $i,
            'description'   => __( 'Footer widget column.', 'minimal-agency' ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ) );
    }
}
add_action( 'widgets_init', 'minimal_agency_widgets_init' );
