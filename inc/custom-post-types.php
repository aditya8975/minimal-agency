<?php
/**
 * Custom Post Types & Taxonomies
 *
 * register_post_type() creates a brand-new content type in wp-admin,
 * separate from Posts/Pages, with its own edit screen and (optionally)
 * its own front-end templates via the Template Hierarchy — see
 * single-portfolio.php / archive-portfolio.php.
 *
 * @package Minimal_Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registers the Portfolio, Team Member, and Testimonial post types.
 * Hooked to 'init' — the earliest safe point for CPT registration.
 */
function minimal_agency_register_post_types() {

    /* ---------------- Portfolio ---------------- */
    register_post_type( 'portfolio', array(
        'labels' => array(
            'name'               => __( 'Portfolio', 'minimal-agency' ),
            'singular_name'      => __( 'Project', 'minimal-agency' ),
            'add_new_item'       => __( 'Add New Project', 'minimal-agency' ),
            'edit_item'          => __( 'Edit Project', 'minimal-agency' ),
            'all_items'          => __( 'All Projects', 'minimal-agency' ),
            'menu_name'          => __( 'Portfolio', 'minimal-agency' ),
        ),
        'public'        => true,
        'has_archive'   => true,          // enables archive-portfolio.php / /portfolio/
        'rewrite'       => array( 'slug' => 'portfolio' ),
        'menu_icon'     => 'dashicons-portfolio',
        'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'  => true,          // block editor + REST API support
        'has_archive'   => true,
    ) );

    /* ---------------- Team Members ---------------- */
    register_post_type( 'team_member', array(
        'labels' => array(
            'name'          => __( 'Team Members', 'minimal-agency' ),
            'singular_name' => __( 'Team Member', 'minimal-agency' ),
            'add_new_item'  => __( 'Add New Team Member', 'minimal-agency' ),
            'edit_item'     => __( 'Edit Team Member', 'minimal-agency' ),
            'all_items'     => __( 'All Team Members', 'minimal-agency' ),
            'menu_name'     => __( 'Team', 'minimal-agency' ),
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'team' ),
        'menu_icon'    => 'dashicons-groups',
        'supports'     => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest' => true,
    ) );

    /* ---------------- Testimonials ---------------- */
    register_post_type( 'testimonial', array(
        'labels' => array(
            'name'          => __( 'Testimonials', 'minimal-agency' ),
            'singular_name' => __( 'Testimonial', 'minimal-agency' ),
            'add_new_item'  => __( 'Add New Testimonial', 'minimal-agency' ),
            'edit_item'     => __( 'Edit Testimonial', 'minimal-agency' ),
            'all_items'     => __( 'All Testimonials', 'minimal-agency' ),
            'menu_name'     => __( 'Testimonials', 'minimal-agency' ),
        ),
        'public'       => true,
        'has_archive'  => false, // testimonials are only ever shown embedded, not as standalone archive
        'rewrite'      => array( 'slug' => 'testimonial' ),
        'menu_icon'    => 'dashicons-format-quote',
        'supports'     => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest' => true,
    ) );
}
add_action( 'init', 'minimal_agency_register_post_types' );

/**
 * Custom taxonomy: Project Category — a Portfolio-specific classification
 * (e.g. "Web Design", "Branding", "Mobile App"), separate from blog
 * Categories so the two content types don't share unrelated terms.
 */
function minimal_agency_register_taxonomies() {
    register_taxonomy( 'project_category', 'portfolio', array(
        'labels' => array(
            'name'          => __( 'Project Categories', 'minimal-agency' ),
            'singular_name' => __( 'Project Category', 'minimal-agency' ),
        ),
        'hierarchical'      => true, // behaves like Categories (parent/child), not Tags
        'public'            => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'project-category' ),
    ) );
}
add_action( 'init', 'minimal_agency_register_taxonomies' );

/**
 * Flush rewrite rules once on theme activation so the new CPT/archive
 * URLs (e.g. /portfolio/) work immediately instead of 404ing until
 * someone manually re-saves Permalinks settings.
 */
function minimal_agency_rewrite_flush() {
    minimal_agency_register_post_types();
    minimal_agency_register_taxonomies();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'minimal_agency_rewrite_flush' );
