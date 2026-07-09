<?php
/**
 * Security Hardening
 *
 * Theme-level security best practices. Note: a theme cannot replace
 * server-level security (firewalls, updates, strong passwords) — this
 * file only covers what's appropriate at the theme layer.
 *
 * @package Minimal_Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Removes the WordPress version number from <head>, RSS feeds, and
 * script/style query strings. Reduces information disclosure — an
 * outdated version number is a roadmap for attackers.
 */
remove_action( 'wp_head', 'wp_generator' );

function minimal_agency_remove_version_strings( $src ) {
    if ( strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) ) {
        $src = remove_query_arg( 'ver', $src );
    }
    return $src;
}
add_filter( 'style_loader_src', 'minimal_agency_remove_version_strings' );
add_filter( 'script_loader_src', 'minimal_agency_remove_version_strings' );

/**
 * Disables the file editor under Appearance > Theme File Editor /
 * Plugins > Plugin Editor. If an attacker gets into wp-admin, this
 * closes off the easiest path to executing arbitrary PHP.
 */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
    define( 'DISALLOW_FILE_EDIT', true );
}

/**
 * Disables the XML-RPC pingback methods, which are commonly abused for
 * DDoS amplification and brute-force attacks, while leaving the rest
 * of XML-RPC (used by the mobile app, if needed) untouched.
 */
function minimal_agency_disable_pingback( $methods ) {
    unset( $methods['pingback.ping'] );
    return $methods;
}
add_filter( 'xmlrpc_methods', 'minimal_agency_disable_pingback' );

/**
 * Adds security-relevant HTTP response headers.
 * X-Content-Type-Options prevents MIME-sniffing attacks.
 * Referrer-Policy limits how much of the URL is leaked to external sites.
 */
function minimal_agency_security_headers() {
    if ( ! is_admin() ) {
        header( 'X-Content-Type-Options: nosniff' );
        header( 'Referrer-Policy: strict-origin-when-cross-origin' );
    }
}
add_action( 'send_headers', 'minimal_agency_security_headers' );

/**
 * Hides login error details ("invalid username" vs "invalid password")
 * so brute-force scripts can't use error messages to enumerate valid
 * usernames.
 */
function minimal_agency_generic_login_error() {
    return __( 'Invalid login credentials.', 'minimal-agency' );
}
add_filter( 'login_errors', 'minimal_agency_generic_login_error' );

/**
 * Every dynamic front-end output in this theme's template files uses
 * the appropriate escaping function at the point of output:
 *   esc_html()   — plain text inside HTML elements
 *   esc_attr()   — text inside HTML attributes
 *   esc_url()    — URLs (href/src)
 *   wp_kses_post() — HTML that's allowed to contain a safe subset of tags
 * This is enforced by convention throughout template-parts/ and inc/
 * rather than centralized here — escape at the point of output, not
 * at the point of storage (input sanitization happens separately in
 * inc/meta-boxes.php via sanitize_text_field()/esc_url_raw()).
 */
