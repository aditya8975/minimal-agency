<?php
/**
 * The Footer Template
 *
 * Closes the <main> element opened in header.php, then outputs the
 * site footer (widget columns + bottom bar), and closes </body></html>.
 * Called via get_footer() at the bottom of every template.
 *
 * @package Minimal_Agency
 */
?>
</main><!-- .site-main -->

<footer class="site-footer" role="contentinfo">
    <div class="container">

        <?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
            <div class="footer-widgets">
                <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                    <?php if ( is_active_sidebar( 'footer-' . $i ) ) : ?>
                        <?php dynamic_sidebar( 'footer-' . $i ); ?>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

        <?php
        wp_nav_menu( array(
            'theme_location' => 'footer',
            'container'      => 'nav',
            'container_class' => 'footer-navigation',
            'fallback_cb'    => false,
            'depth'          => 1,
        ) );

        minimal_agency_social_links();
        ?>

        <div class="footer-bottom">
            <p><?php echo wp_kses_post( get_theme_mod( 'footer_text', sprintf( '&copy; %s ' . get_bloginfo( 'name' ), date( 'Y' ) ) ) ); ?></p>
        </div>

    </div><!-- .container -->
</footer><!-- .site-footer -->

<?php
// wp_footer() is the counterpart to wp_head() — required for plugins,
// scripts enqueued with `true` (footer position), and the admin bar.
wp_footer();
?>
</body>
</html>
