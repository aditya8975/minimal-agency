<?php
/**
 * Template part shown when a query returns no posts
 * (empty archive, empty search results, etc).
 *
 * @package Minimal_Agency
 */
?>
<div class="no-results">
    <h2><?php esc_html_e( 'Nothing Found', 'minimal-agency' ); ?></h2>

    <?php if ( is_search() ) : ?>
        <p><?php esc_html_e( 'Sorry, no results matched your search. Try different keywords below.', 'minimal-agency' ); ?></p>
        <?php get_search_form(); ?>
    <?php else : ?>
        <p><?php esc_html_e( 'It looks like nothing has been published here yet.', 'minimal-agency' ); ?></p>
    <?php endif; ?>
</div>
