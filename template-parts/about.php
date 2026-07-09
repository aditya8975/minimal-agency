<?php
/**
 * Template part: About section.
 * Pulls content from a WordPress Page chosen in Customizer would be
 * a nice v2 enhancement; for v1 this pulls from static front-page
 * copy so the theme works immediately on a fresh install.
 *
 * @package Minimal_Agency
 */
?>
<section class="section section-alt" id="about">
    <div class="container grid grid-2" style="align-items:center;">
        <div>
            <h2><?php esc_html_e( 'About Minimal Agency', 'minimal-agency' ); ?></h2>
            <p><?php esc_html_e( 'We are a small, senior team of designers and engineers who believe great software is built, not assembled. Every project starts from a blank canvas and ships as hand-crafted, maintainable code — no drag-and-drop shortcuts, no unnecessary dependencies.', 'minimal-agency' ); ?></p>
            <p><?php esc_html_e( 'Since day one our focus has been simple: fast, accessible, secure websites that hold up under real-world traffic and real-world edits by non-technical teams.', 'minimal-agency' ); ?></p>
            <a class="btn btn-outline" href="#contact"><?php esc_html_e( 'Work With Us', 'minimal-agency' ); ?></a>
        </div>
        <div>
            <?php
            $about_image = get_theme_mod( 'about_image' );
            if ( $about_image ) {
                echo '<img src="' . esc_url( $about_image ) . '" alt="' . esc_attr__( 'Our team at work', 'minimal-agency' ) . '" loading="lazy" style="border-radius: var(--radius);">';
            } else {
                echo '<div class="card" style="min-height:280px;display:flex;align-items:center;justify-content:center;color:var(--color-text-muted);">' . esc_html__( 'Add an About image via a future Customizer setting', 'minimal-agency' ) . '</div>';
            }
            ?>
        </div>
    </div>
</section>
