<?php
/**
 * Custom Widgets
 *
 * Sidebar/footer widget AREAS are registered in inc/setup.php
 * (register_sidebar). This file defines an actual WIDGET — a
 * self-contained class extending WP_Widget — that users can then
 * drag into any of those areas.
 *
 * @package Minimal_Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Minimal_Agency_Recent_Portfolio_Widget
 *
 * Displays the N most recent Portfolio CPT entries with thumbnails.
 * Demonstrates: WP_Widget class structure, WP_Query inside a widget,
 * and proper escaping on output.
 */
class Minimal_Agency_Recent_Portfolio_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'minimal_agency_recent_portfolio', // base id
            __( 'Agency: Recent Portfolio', 'minimal-agency' ),
            array(
                'description' => __( 'Displays recent portfolio projects with thumbnails.', 'minimal-agency' ),
            )
        );
    }

    /** Front-end output. $args = sidebar wrapper markup, $instance = saved field values. */
    public function widget( $args, $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Recent Work', 'minimal-agency' );
        $count = ! empty( $instance['count'] ) ? absint( $instance['count'] ) : 3;

        echo $args['before_widget'];
        if ( $title ) {
            echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
        }

        $query = new WP_Query( array(
            'post_type'      => 'portfolio',
            'posts_per_page' => $count,
            'post_status'    => 'publish',
            'no_found_rows'  => true, // perf: skip SQL_CALC_FOUND_ROWS, we don't need pagination here
        ) );

        if ( $query->have_posts() ) {
            echo '<ul class="widget-portfolio-list">';
            while ( $query->have_posts() ) {
                $query->the_post();
                echo '<li><a href="' . esc_url( get_permalink() ) . '">';
                if ( has_post_thumbnail() ) {
                    the_post_thumbnail( 'thumbnail' );
                }
                echo '<span>' . esc_html( get_the_title() ) . '</span></a></li>';
            }
            echo '</ul>';
            wp_reset_postdata(); // CRITICAL: restores the global $post after a custom WP_Query loop
        }

        echo $args['after_widget'];
    }

    /** Admin form shown under Appearance > Widgets. */
    public function form( $instance ) {
        $title = isset( $instance['title'] ) ? $instance['title'] : __( 'Recent Work', 'minimal-agency' );
        $count = isset( $instance['count'] ) ? absint( $instance['count'] ) : 3;
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'minimal-agency' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text"
                   value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>"><?php esc_html_e( 'Number of items:', 'minimal-agency' ); ?></label>
            <input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'count' ) ); ?>" type="number" min="1" max="10"
                   value="<?php echo esc_attr( $count ); ?>">
        </p>
        <?php
    }

    /** Sanitizes form input before saving to the database. Never trust raw $new_instance. */
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = sanitize_text_field( $new_instance['title'] );
        $instance['count'] = absint( $new_instance['count'] );
        return $instance;
    }
}

function minimal_agency_register_widgets() {
    register_widget( 'Minimal_Agency_Recent_Portfolio_Widget' );
}
add_action( 'widgets_init', 'minimal_agency_register_widgets' );
