<?php
/**
 * Template part: Hero section
 * All text pulled from the Customizer (inc/customizer.php) so clients
 * can edit copy without touching code.
 *
 * @package Minimal_Agency
 */
?>
<section class="hero" id="hero">
    <div class="container">
        <h1><?php echo esc_html( get_theme_mod( 'hero_title', __( 'We Build Digital Products That Matter', 'minimal-agency' ) ) ); ?></h1>
        <p><?php echo esc_html( get_theme_mod( 'hero_subtitle', __( 'A design & development studio crafting fast, accessible websites.', 'minimal-agency' ) ) ); ?></p>
        <a class="btn" href="<?php echo esc_url( get_theme_mod( 'hero_button_url', '#contact' ) ); ?>">
            <?php echo esc_html( get_theme_mod( 'hero_button_text', __( 'Get In Touch', 'minimal-agency' ) ) ); ?>
        </a>
    </div>
</section>
