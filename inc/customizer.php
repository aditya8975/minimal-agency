<?php
/**
 * Theme Customizer
 *
 * Registers panels/sections/settings/controls under Appearance > Customize.
 * WP_Customize_Manager ($wp_customize) is the object that owns all of this.
 *
 * Design decision: instead of writing values into <style> blocks manually,
 * we push them out as CSS custom properties (see minimal_agency_customizer_css)
 * so the same tokens defined in style.css are simply overridden — no
 * specificity wars, no duplicated selectors.
 *
 * @package Minimal_Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function minimal_agency_customize_register( $wp_customize ) {

    /* -----------------------------------------------------------
     * 1. Panel: Agency Options (groups our custom sections together)
     * ----------------------------------------------------------- */
    $wp_customize->add_panel( 'minimal_agency_panel', array(
        'title'    => __( 'Agency Theme Options', 'minimal-agency' ),
        'priority' => 30,
    ) );

    /* -----------------------------------------------------------
     * 2. Section: Hero
     * ----------------------------------------------------------- */
    $wp_customize->add_section( 'minimal_agency_hero', array(
        'title' => __( 'Hero Section', 'minimal-agency' ),
        'panel' => 'minimal_agency_panel',
    ) );

    $wp_customize->add_setting( 'hero_title', array(
        'default'           => __( 'We Build Digital Products That Matter', 'minimal-agency' ),
        'sanitize_callback' => 'sanitize_text_field', // strips tags/extra whitespace — plain text only
        'transport'         => 'postMessage', // enables live JS preview without full reload
    ) );
    $wp_customize->add_control( 'hero_title', array(
        'label' => __( 'Hero Title', 'minimal-agency' ),
        'section' => 'minimal_agency_hero',
        'type' => 'text',
    ) );

    $wp_customize->add_setting( 'hero_subtitle', array(
        'default'           => __( 'A design & development studio crafting fast, accessible websites.', 'minimal-agency' ),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'hero_subtitle', array(
        'label' => __( 'Hero Subtitle', 'minimal-agency' ),
        'section' => 'minimal_agency_hero',
        'type' => 'textarea',
    ) );

    $wp_customize->add_setting( 'hero_button_text', array(
        'default'           => __( 'Get In Touch', 'minimal-agency' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'hero_button_text', array(
        'label' => __( 'Hero Button Text', 'minimal-agency' ),
        'section' => 'minimal_agency_hero',
        'type' => 'text',
    ) );

    $wp_customize->add_setting( 'hero_button_url', array(
        'default'           => '#contact',
        'sanitize_callback' => 'esc_url_raw', // URL-specific sanitization
    ) );
    $wp_customize->add_control( 'hero_button_url', array(
        'label' => __( 'Hero Button URL', 'minimal-agency' ),
        'section' => 'minimal_agency_hero',
        'type' => 'url',
    ) );

    /* -----------------------------------------------------------
     * 3. Section: Colors & Typography
     * ----------------------------------------------------------- */
    $wp_customize->add_section( 'minimal_agency_colors', array(
        'title' => __( 'Colors & Typography', 'minimal-agency' ),
        'panel' => 'minimal_agency_panel',
    ) );

    $wp_customize->add_setting( 'primary_color', array(
        'default'           => '#1a1a2e',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize, 'primary_color', array(
            'label'   => __( 'Primary Color', 'minimal-agency' ),
            'section' => 'minimal_agency_colors',
        )
    ) );

    $wp_customize->add_setting( 'secondary_color', array(
        'default'           => '#e94560',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize, 'secondary_color', array(
            'label'   => __( 'Secondary / Accent Color', 'minimal-agency' ),
            'section' => 'minimal_agency_colors',
        )
    ) );

    $wp_customize->add_setting( 'heading_font', array(
        'default'           => 'Poppins',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'heading_font', array(
        'label'   => __( 'Heading Font (Google Font name)', 'minimal-agency' ),
        'section' => 'minimal_agency_colors',
        'type'    => 'text',
    ) );

    /* -----------------------------------------------------------
     * 4. Section: Footer
     * ----------------------------------------------------------- */
    $wp_customize->add_section( 'minimal_agency_footer', array(
        'title' => __( 'Footer', 'minimal-agency' ),
        'panel' => 'minimal_agency_panel',
    ) );

    $wp_customize->add_setting( 'footer_text', array(
        'default'           => sprintf( __( '&copy; %s Minimal Agency. All rights reserved.', 'minimal-agency' ), date( 'Y' ) ),
        'sanitize_callback' => 'wp_kses_post', // allows minimal safe HTML like &copy;/<a>
    ) );
    $wp_customize->add_control( 'footer_text', array(
        'label'   => __( 'Footer Text', 'minimal-agency' ),
        'section' => 'minimal_agency_footer',
        'type'    => 'textarea',
    ) );

    // Social links: one setting per network, all URL-sanitized.
    $socials = array(
        'social_twitter'   => 'Twitter / X URL',
        'social_linkedin'  => 'LinkedIn URL',
        'social_instagram' => 'Instagram URL',
        'social_github'    => 'GitHub URL',
    );
    foreach ( $socials as $id => $label ) {
        $wp_customize->add_setting( $id, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => __( $label, 'minimal-agency' ),
            'section' => 'minimal_agency_footer',
            'type'    => 'url',
        ) );
    }
}
add_action( 'customize_register', 'minimal_agency_customize_register' );

/**
 * Outputs Customizer values as CSS custom property overrides in <head>.
 * This is safer and more performant than looping through options on
 * every element — one small <style> block overrides the :root tokens
 * declared in style.css.
 */
function minimal_agency_customizer_css() {
    $primary   = get_theme_mod( 'primary_color', '#1a1a2e' );
    $secondary = get_theme_mod( 'secondary_color', '#e94560' );
    $heading_font = get_theme_mod( 'heading_font', 'Poppins' );
    ?>
    <style id="minimal-agency-customizer-css">
        :root {
            --color-primary: <?php echo esc_html( $primary ); ?>;
            --color-secondary: <?php echo esc_html( $secondary ); ?>;
            --font-heading: '<?php echo esc_html( $heading_font ); ?>', sans-serif;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'minimal_agency_customizer_css' );

/**
 * Loads a small JS file that live-updates postMessage-transport settings
 * (hero title/subtitle, colors) in the Customizer preview pane without
 * a full page reload.
 */
function minimal_agency_customize_preview_js() {
    wp_enqueue_script(
        'minimal-agency-customizer-preview',
        MINIMAL_AGENCY_URI . '/assets/js/customizer-preview.js',
        array( 'customize-preview' ),
        MINIMAL_AGENCY_VERSION,
        true
    );
}
add_action( 'customize_preview_init', 'minimal_agency_customize_preview_js' );
