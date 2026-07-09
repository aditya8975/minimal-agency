<?php
/**
 * The Header Template
 *
 * Every front-end template file calls get_header() as its first line,
 * which includes this file. Everything from <!DOCTYPE> down through the
 * opening of <main> lives here so it's never duplicated across templates.
 *
 * @package Minimal_Agency
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    // wp_head() is a hook — WordPress core, plugins, and inc/customizer.php
    // all attach <meta>, <style>, <script>, and SEO tags here. Removing
    // this call breaks admin bar styling, plugin functionality, and more.
    wp_head();
    ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); // fires right after <body>; the modern hook plugins use for tracking codes, etc. ?>

<a class="skip-link screen-reader-text" href="#primary">
    <?php esc_html_e( 'Skip to content', 'minimal-agency' ); ?>
</a>

<header class="site-header" role="banner">
    <div class="container header-inner">

        <div class="site-branding">
            <?php
            if ( has_custom_logo() ) {
                the_custom_logo();
            } else {
                ?>
                <p class="site-title">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                        <?php bloginfo( 'name' ); ?>
                    </a>
                </p>
                <?php
            }
            ?>
        </div><!-- .site-branding -->

        <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
            <span class="screen-reader-text"><?php esc_html_e( 'Menu', 'minimal-agency' ); ?></span>
            <span class="bar"></span><span class="bar"></span><span class="bar"></span>
        </button>

        <nav id="primary-menu" class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary', 'minimal-agency' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'fallback_cb'    => false, // no auto-generated fallback — force the admin to set up a real menu
                'depth'          => 2,
            ) );
            ?>
        </nav>

    </div><!-- .header-inner -->
</header><!-- .site-header -->

<main id="primary" class="site-main">
