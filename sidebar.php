<?php
/**
 * The Sidebar Template
 * Renders the 'sidebar-primary' widget area registered in
 * inc/setup.php. Called via get_sidebar() from templates that opt in.
 *
 * @package Minimal_Agency
 */

if ( ! is_active_sidebar( 'sidebar-primary' ) ) {
    return;
}
?>
<aside id="secondary" class="widget-area" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'minimal-agency' ); ?>">
    <?php dynamic_sidebar( 'sidebar-primary' ); ?>
</aside>
