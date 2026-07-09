<?php
/**
 * The Front Page Template
 *
 * front-page.php takes priority over home.php/index.php specifically
 * for the site's designated homepage (Settings > Reading). It simply
 * stitches together the reusable template-parts in order — each
 * section is self-contained and independently testable.
 *
 * @package Minimal_Agency
 */

get_header();
?>

<?php get_template_part( 'template-parts/hero' ); ?>
<?php get_template_part( 'template-parts/services' ); ?>
<?php get_template_part( 'template-parts/about' ); ?>
<?php get_template_part( 'template-parts/portfolio' ); ?>
<?php get_template_part( 'template-parts/team' ); ?>
<?php get_template_part( 'template-parts/testimonials' ); ?>
<?php get_template_part( 'template-parts/latest-posts' ); ?>
<?php get_template_part( 'template-parts/cta' ); ?>
<?php get_template_part( 'template-parts/contact' ); ?>

<?php
get_footer();
