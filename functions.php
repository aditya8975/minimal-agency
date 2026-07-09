<?php
/**
 * Minimal Agency Theme — Bootstrap File
 *
 * This file's ONLY job is to define theme constants and require the
 * modules inside /inc/. Keeping functions.php thin is a deliberate
 * architectural choice: it makes the codebase modular, testable, and
 * easy to navigate — instead of one 2,000-line functions.php.
 *
 * @package Minimal_Agency
 */

// Exit if accessed directly — prevents direct file access/security leaks.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme version — bump this on every release.
 * Used for cache-busting enqueued assets (see inc/enqueue.php).
 */
define( 'MINIMAL_AGENCY_VERSION', '1.0.0' );

/** Absolute path to the theme directory. */
define( 'MINIMAL_AGENCY_DIR', get_template_directory() );

/** URL to the theme directory (for enqueuing assets). */
define( 'MINIMAL_AGENCY_URI', get_template_directory_uri() );

/**
 * Module loader.
 *
 * Each file in /inc/ has a single responsibility (Single Responsibility
 * Principle from SOLID). require_once ensures each file loads exactly once
 * even if included from multiple places.
 */
require_once MINIMAL_AGENCY_DIR . '/inc/setup.php';            // Theme supports, menus, image sizes
require_once MINIMAL_AGENCY_DIR . '/inc/enqueue.php';          // CSS/JS registration
require_once MINIMAL_AGENCY_DIR . '/inc/customizer.php';       // Theme Customizer options
require_once MINIMAL_AGENCY_DIR . '/inc/widgets.php';          // Sidebar/footer widget areas + custom widget
require_once MINIMAL_AGENCY_DIR . '/inc/custom-post-types.php'; // Portfolio, Team, Testimonials
require_once MINIMAL_AGENCY_DIR . '/inc/meta-boxes.php';       // Custom fields for the CPTs above
require_once MINIMAL_AGENCY_DIR . '/inc/template-tags.php';    // Reusable output helpers (breadcrumbs, pagination, etc.)
require_once MINIMAL_AGENCY_DIR . '/inc/security.php';         // Hardening (see file for full list)
require_once MINIMAL_AGENCY_DIR . '/inc/helpers.php';          // Small generic utility functions
require_once MINIMAL_AGENCY_DIR . '/inc/contact-handler.php';  // Native contact form processing (no plugin needed)
