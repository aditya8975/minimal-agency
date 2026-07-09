<?php
/**
 * Template part: Call-to-action band, sits between the blog section
 * and the contact form on the homepage.
 *
 * @package Minimal_Agency
 */
?>
<section class="section" style="background:var(--color-primary); color:#fff; text-align:center;">
    <div class="container">
        <h2 style="color:#fff;"><?php esc_html_e( 'Ready to start your project?', 'minimal-agency' ); ?></h2>
        <p style="color:rgba(255,255,255,0.75); max-width:520px; margin-inline:auto 19.5rem;">
            <?php esc_html_e( "Tell us what you're building — we'll get back to you within one business day.", 'minimal-agency' ); ?>
        </p>
        <a class="btn" href="#contact"><?php esc_html_e( 'Start a Conversation', 'minimal-agency' ); ?></a>
    </div>
</section>
