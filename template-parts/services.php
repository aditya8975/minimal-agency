<?php
/**
 * Template part: Services section.
 *
 * Kept as a simple hardcoded array rather than a CPT deliberately —
 * services rarely change and don't need their own admin edit screens,
 * dates, or archives. (Compare: Portfolio DOES get a CPT because it
 * grows over time and benefits from taxonomies/archives.) This is a
 * real architecture decision, not a shortcut — don't over-engineer
 * content that doesn't need it.
 *
 * @package Minimal_Agency
 */

$services = array(
    array(
        'title' => __( 'Web Design', 'minimal-agency' ),
        'desc'  => __( 'Custom, conversion-focused designs built around your brand and your users.', 'minimal-agency' ),
    ),
    array(
        'title' => __( 'Development', 'minimal-agency' ),
        'desc'  => __( 'Hand-coded, performant front-ends and WordPress builds — no bloated builders.', 'minimal-agency' ),
    ),
    array(
        'title' => __( 'Branding', 'minimal-agency' ),
        'desc'  => __( 'Logo, identity, and visual systems that hold up across every touchpoint.', 'minimal-agency' ),
    ),
    array(
        'title' => __( 'SEO & Performance', 'minimal-agency' ),
        'desc'  => __( 'Sites engineered for Core Web Vitals and search visibility from day one.', 'minimal-agency' ),
    ),
);
?>
<section class="section" id="services">
    <div class="container">
        <div class="section-header">
            <h2><?php esc_html_e( 'What We Do', 'minimal-agency' ); ?></h2>
            <p><?php esc_html_e( 'End-to-end digital services for ambitious brands.', 'minimal-agency' ); ?></p>
        </div>
        <div class="grid grid-4">
            <?php foreach ( $services as $service ) : ?>
                <div class="card">
                    <h3><?php echo esc_html( $service['title'] ); ?></h3>
                    <p><?php echo esc_html( $service['desc'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
