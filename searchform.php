<?php
/**
 * Custom Search Form
 * Overrides WP's default get_search_form() markup so it matches the
 * theme's design system and uses a proper <label> for accessibility.
 *
 * @package Minimal_Agency
 */
$unique_id = wp_unique_id( 'search-form-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label for="<?php echo esc_attr( $unique_id ); ?>" class="screen-reader-text">
        <?php esc_html_e( 'Search for:', 'minimal-agency' ); ?>
    </label>
    <input type="search" id="<?php echo esc_attr( $unique_id ); ?>" class="search-field"
           placeholder="<?php esc_attr_e( 'Search &hellip;', 'minimal-agency' ); ?>"
           value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
    <button type="submit" class="btn search-submit">
        <?php echo minimal_agency_svg_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput -- hardcoded trusted SVG whitelist, see inc/helpers.php ?>
        <span class="screen-reader-text"><?php esc_html_e( 'Search', 'minimal-agency' ); ?></span>
    </button>
</form>
