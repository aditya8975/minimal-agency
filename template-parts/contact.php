<?php
/**
 * Template part: Contact section — native form posting to
 * inc/contact-handler.php via admin-post.php.
 *
 * @package Minimal_Agency
 */
?>
<section class="section" id="contact">
    <div class="container" style="max-width:640px;">
        <div class="section-header">
            <h2><?php esc_html_e( 'Get In Touch', 'minimal-agency' ); ?></h2>
            <p><?php esc_html_e( "Have a project in mind? We'd love to hear about it.", 'minimal-agency' ); ?></p>
        </div>

        <?php if ( isset( $_GET['contact'] ) && 'success' === $_GET['contact'] ) : ?>
            <div class="card" role="status" style="border-color: #16a34a; margin-bottom:1.5rem;">
                <?php esc_html_e( 'Thanks — your message has been sent. We\'ll be in touch soon.', 'minimal-agency' ); ?>
            </div>
        <?php elseif ( isset( $_GET['contact_error'] ) ) : ?>
            <div class="card" role="alert" style="border-color: var(--color-secondary); margin-bottom:1.5rem;">
                <?php esc_html_e( 'Please fill in all fields with a valid email address and try again.', 'minimal-agency' ); ?>
            </div>
        <?php endif; ?>

        <form class="comment-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="minimal_agency_contact">
            <?php wp_nonce_field( 'minimal_agency_contact_form', 'minimal_agency_contact_nonce' ); ?>

            <!-- Honeypot field: hidden from real users via CSS, bots often fill every input. -->
            <p style="position:absolute; left:-9999px;" aria-hidden="true">
                <label for="website">Website</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </p>

            <p>
                <label for="contact_name" class="screen-reader-text"><?php esc_html_e( 'Name', 'minimal-agency' ); ?></label>
                <input type="text" id="contact_name" name="contact_name" placeholder="<?php esc_attr_e( 'Your Name', 'minimal-agency' ); ?>" required>
            </p>
            <p>
                <label for="contact_email" class="screen-reader-text"><?php esc_html_e( 'Email', 'minimal-agency' ); ?></label>
                <input type="email" id="contact_email" name="contact_email" placeholder="<?php esc_attr_e( 'Your Email', 'minimal-agency' ); ?>" required>
            </p>
            <p>
                <label for="contact_message" class="screen-reader-text"><?php esc_html_e( 'Message', 'minimal-agency' ); ?></label>
                <textarea id="contact_message" name="contact_message" rows="5" placeholder="<?php esc_attr_e( 'Tell us about your project...', 'minimal-agency' ); ?>" required></textarea>
            </p>
            <button type="submit" class="btn"><?php esc_html_e( 'Send Message', 'minimal-agency' ); ?></button>
        </form>
    </div>
</section>
