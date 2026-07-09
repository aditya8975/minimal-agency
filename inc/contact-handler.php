<?php
/**
 * Contact Form Handler
 *
 * A native contact form (no plugin dependency) submitted via
 * admin-post.php — WordPress's standard endpoint for handling
 * custom form POSTs from both logged-in and logged-out users.
 *
 * @package Minimal_Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Handles the contact form submission.
 * Registered for both logged-in ('admin_post_') and logged-out
 * ('admin_post_nopriv_') users since site visitors are typically
 * not authenticated.
 */
function minimal_agency_handle_contact_form() {

    // 1. Nonce check — protects against CSRF (a malicious site
    // tricking a logged-in user's browser into submitting this form).
    if ( ! isset( $_POST['minimal_agency_contact_nonce'] ) ||
         ! wp_verify_nonce( $_POST['minimal_agency_contact_nonce'], 'minimal_agency_contact_form' ) ) {
        wp_die( esc_html__( 'Security check failed. Please go back and try again.', 'minimal-agency' ) );
    }

    // 2. Honeypot check — a hidden field real users never fill in;
    // if it's populated, the submission is almost certainly a bot.
    if ( ! empty( $_POST['website'] ) ) {
        wp_die( esc_html__( 'Submission rejected.', 'minimal-agency' ) );
    }

    // 3. Sanitize every field — never trust raw $_POST data.
    $name    = isset( $_POST['contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
    $email   = isset( $_POST['contact_email'] ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
    $message = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

    // 4. Validate.
    $errors = array();
    if ( empty( $name ) ) {
        $errors[] = 'name';
    }
    if ( empty( $email ) || ! is_email( $email ) ) {
        $errors[] = 'email';
    }
    if ( empty( $message ) ) {
        $errors[] = 'message';
    }

    $redirect_url = wp_get_referer() ? wp_get_referer() : home_url( '/' );

    if ( ! empty( $errors ) ) {
        $redirect_url = add_query_arg( 'contact_error', implode( ',', $errors ), $redirect_url );
        wp_safe_redirect( $redirect_url . '#contact' );
        exit;
    }

    // 5. Send the email. For production, swap wp_mail()'s transport
    // for a real SMTP provider (e.g. via a mail plugin/host config) —
    // PHP's default mail() is unreliable and often lands in spam.
    $to      = get_option( 'admin_email' );
    $subject = sprintf( '[%s] New contact form submission', get_bloginfo( 'name' ) );
    $body    = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
    $headers = array( 'Content-Type: text/plain; charset=UTF-8', "Reply-To: {$name} <{$email}>" );

    wp_mail( $to, $subject, $body, $headers );

    $redirect_url = add_query_arg( 'contact', 'success', $redirect_url );
    wp_safe_redirect( $redirect_url . '#contact' );
    exit;
}
add_action( 'admin_post_minimal_agency_contact', 'minimal_agency_handle_contact_form' );
add_action( 'admin_post_nopriv_minimal_agency_contact', 'minimal_agency_handle_contact_form' );
