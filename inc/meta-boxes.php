<?php
/**
 * Custom Meta Boxes
 *
 * Native WordPress meta boxes (add_meta_box) so the theme has zero
 * plugin dependencies (no ACF required) — everything works out of
 * the box on a fresh WP install, which matters for a portfolio piece
 * meant to be judged on its own merits.
 *
 * Fields:
 *  - Portfolio:   Client Name, Project URL, Completion Date
 *  - Team Member: Position, Company (LinkedIn optional)
 *
 * @package Minimal_Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registers the meta boxes on the relevant CPT edit screens.
 */
function minimal_agency_add_meta_boxes() {
    add_meta_box(
        'minimal_agency_portfolio_details',
        __( 'Project Details', 'minimal-agency' ),
        'minimal_agency_render_portfolio_meta_box',
        'portfolio',
        'side',
        'default'
    );

    add_meta_box(
        'minimal_agency_team_details',
        __( 'Team Member Details', 'minimal-agency' ),
        'minimal_agency_render_team_meta_box',
        'team_member',
        'side',
        'default'
    );
}
add_action( 'add_meta_boxes', 'minimal_agency_add_meta_boxes' );

/**
 * Renders the Portfolio meta box fields.
 * A nonce field is REQUIRED here — without it, save_post has no way
 * to verify the request actually came from this form (CSRF protection).
 */
function minimal_agency_render_portfolio_meta_box( $post ) {
    wp_nonce_field( 'minimal_agency_save_portfolio_meta', 'minimal_agency_portfolio_nonce' );

    $client_name      = get_post_meta( $post->ID, '_client_name', true );
    $project_url      = get_post_meta( $post->ID, '_project_url', true );
    $completion_date  = get_post_meta( $post->ID, '_completion_date', true );
    ?>
    <p>
        <label for="client_name"><strong><?php esc_html_e( 'Client Name', 'minimal-agency' ); ?></strong></label><br>
        <input type="text" id="client_name" name="client_name" class="widefat"
               value="<?php echo esc_attr( $client_name ); ?>">
    </p>
    <p>
        <label for="project_url"><strong><?php esc_html_e( 'Project URL', 'minimal-agency' ); ?></strong></label><br>
        <input type="url" id="project_url" name="project_url" class="widefat"
               value="<?php echo esc_attr( $project_url ); ?>" placeholder="https://">
    </p>
    <p>
        <label for="completion_date"><strong><?php esc_html_e( 'Completion Date', 'minimal-agency' ); ?></strong></label><br>
        <input type="date" id="completion_date" name="completion_date" class="widefat"
               value="<?php echo esc_attr( $completion_date ); ?>">
    </p>
    <?php
}

/**
 * Renders the Team Member meta box fields.
 */
function minimal_agency_render_team_meta_box( $post ) {
    wp_nonce_field( 'minimal_agency_save_team_meta', 'minimal_agency_team_nonce' );

    $position = get_post_meta( $post->ID, '_position', true );
    $company  = get_post_meta( $post->ID, '_company', true );
    $linkedin = get_post_meta( $post->ID, '_linkedin_url', true );
    ?>
    <p>
        <label for="position"><strong><?php esc_html_e( 'Position', 'minimal-agency' ); ?></strong></label><br>
        <input type="text" id="position" name="position" class="widefat"
               value="<?php echo esc_attr( $position ); ?>" placeholder="e.g. Lead Designer">
    </p>
    <p>
        <label for="company"><strong><?php esc_html_e( 'Company', 'minimal-agency' ); ?></strong></label><br>
        <input type="text" id="company" name="company" class="widefat"
               value="<?php echo esc_attr( $company ); ?>">
    </p>
    <p>
        <label for="linkedin_url"><strong><?php esc_html_e( 'LinkedIn URL', 'minimal-agency' ); ?></strong></label><br>
        <input type="url" id="linkedin_url" name="linkedin_url" class="widefat"
               value="<?php echo esc_attr( $linkedin ); ?>" placeholder="https://">
    </p>
    <?php
}

/**
 * Saves meta box data on post save.
 *
 * Security checklist applied here (all four are mandatory, in order):
 *  1. Nonce verification  — proves the request came from our own form
 *  2. Autosave check       — don't run our save logic during WP autosaves
 *  3. Capability check     — proves the current user is allowed to edit this post
 *  4. Sanitize every value — never trust $_POST, even from a logged-in admin
 */
function minimal_agency_save_meta_boxes( $post_id ) {

    // --- Portfolio fields ---
    if ( isset( $_POST['minimal_agency_portfolio_nonce'] ) &&
         wp_verify_nonce( $_POST['minimal_agency_portfolio_nonce'], 'minimal_agency_save_portfolio_meta' ) ) {

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        if ( isset( $_POST['client_name'] ) ) {
            update_post_meta( $post_id, '_client_name', sanitize_text_field( wp_unslash( $_POST['client_name'] ) ) );
        }
        if ( isset( $_POST['project_url'] ) ) {
            update_post_meta( $post_id, '_project_url', esc_url_raw( wp_unslash( $_POST['project_url'] ) ) );
        }
        if ( isset( $_POST['completion_date'] ) ) {
            update_post_meta( $post_id, '_completion_date', sanitize_text_field( wp_unslash( $_POST['completion_date'] ) ) );
        }
    }

    // --- Team member fields ---
    if ( isset( $_POST['minimal_agency_team_nonce'] ) &&
         wp_verify_nonce( $_POST['minimal_agency_team_nonce'], 'minimal_agency_save_team_meta' ) ) {

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        if ( isset( $_POST['position'] ) ) {
            update_post_meta( $post_id, '_position', sanitize_text_field( wp_unslash( $_POST['position'] ) ) );
        }
        if ( isset( $_POST['company'] ) ) {
            update_post_meta( $post_id, '_company', sanitize_text_field( wp_unslash( $_POST['company'] ) ) );
        }
        if ( isset( $_POST['linkedin_url'] ) ) {
            update_post_meta( $post_id, '_linkedin_url', esc_url_raw( wp_unslash( $_POST['linkedin_url'] ) ) );
        }
    }
}
add_action( 'save_post', 'minimal_agency_save_meta_boxes' );
