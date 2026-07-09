<?php
/**
 * 404 Not Found Template
 *
 * @package Minimal_Agency
 */

get_header();
?>

<div class="container section text-center">
    <h1 style="font-size:5rem; margin-bottom:0;">404</h1>
    <h2><?php esc_html_e( 'Page Not Found', 'minimal-agency' ); ?></h2>
    <p><?php esc_html_e( "The page you're looking for doesn't exist or has been moved.", 'minimal-agency' ); ?></p>

    <div style="max-width:480px; margin:2rem auto;">
        <?php get_search_form(); ?>
    </div>

    <a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <?php esc_html_e( 'Back to Homepage', 'minimal-agency' ); ?>
    </a>
</div>

<?php
get_footer();
