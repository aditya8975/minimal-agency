<?php
/**
 * Enqueue Styles & Scripts
 *
 * WordPress rule #1: NEVER hardcode <link>/<script> tags in header.php.
 * Always use wp_enqueue_style()/wp_enqueue_script() so WP can manage
 * dependencies, avoid duplicate loads (if a plugin needs the same
 * library), and let users dequeue things safely via filters.
 *
 * @package Minimal_Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function minimal_agency_scripts() {

    // filemtime() returns the file's last-modified timestamp. Using it
    // as the version string means the browser cache automatically busts
    // every time you edit the file — no manual version bumping needed.
    $style_version = file_exists( MINIMAL_AGENCY_DIR . '/style.css' )
        ? filemtime( MINIMAL_AGENCY_DIR . '/style.css' )
        : MINIMAL_AGENCY_VERSION;

    // Main stylesheet — style.css doubles as the theme's required
    // metadata file (theme header) AND its primary stylesheet.
    wp_enqueue_style(
        'minimal-agency-style',
        get_stylesheet_uri(),
        array(),
        $style_version
    );

    // Google Fonts — loaded with display=swap to avoid invisible-text
    // flash (FOIT) and improve Core Web Vitals (CLS/LCP).
    wp_enqueue_style(
        'minimal-agency-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap',
        array(),
        null
    );

    $main_js_path = MINIMAL_AGENCY_DIR . '/assets/js/main.js';
    wp_enqueue_script(
        'minimal-agency-main',
        MINIMAL_AGENCY_URI . '/assets/js/main.js',
        array(), // no jQuery dependency — vanilla ES6 only, per project spec
        file_exists( $main_js_path ) ? filemtime( $main_js_path ) : MINIMAL_AGENCY_VERSION,
        true // load in footer — improves perceived load speed
    );

    // Threaded comment reply script — only load where actually needed.
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }

    // Pass PHP data to JS safely (never echo raw PHP into inline <script>).
    wp_localize_script( 'minimal-agency-main', 'minimalAgency', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'minimal_agency_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'minimal_agency_scripts' );

/**
 * Editor styles: makes the block editor preview text roughly match the
 * front-end typography, so what you write is closer to what you get.
 */
function minimal_agency_editor_styles() {
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'minimal_agency_editor_styles' );
