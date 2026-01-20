<?php
/**
 * Plugin Name: PLB Post List Block
 * Description: Gutenberg block to display recent posts with filter.
 * Version: 1.0
 * Author: Shirish
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register block script + block type
 */
function plb_register_post_list_block() {

    wp_register_script(
        'plb-post-list-editor',
        plugins_url( 'build/index.js', __FILE__ ),
        array(
            'wp-blocks',
            'wp-element',
            'wp-i18n',
            'wp-components',
            'wp-block-editor',
        ),
        '1.0.0',
        true
    );

    register_block_type(
        __DIR__,
        array(
            'editor_script'   => 'plb-post-list-editor',
            'render_callback' => 'plb_render_posts_list',
        )
    );
}
add_action( 'init', 'plb_register_post_list_block' );

function plb_render_posts_list( $attributes ) {

    $count            = isset( $attributes['postsToShow'] ) ? intval( $attributes['postsToShow'] ) : 5;
    $event_filter     = isset( $attributes['eventDateFilter'] ) ? $attributes['eventDateFilter'] : 'all';
    $difficulty_filter = isset( $attributes['difficultyFilter'] ) ? $attributes['difficultyFilter'] : 'all';

    $meta_query = [];

    if ( ! empty( $attributes['eventStartDate'] ) ) {
        $meta_query[] = [
            'key'     => 'event_date',
            'value'   => $attributes['eventStartDate'],
            'compare' => '>=',
            'type'    => 'DATE',
        ];
    }

    // EVENT DATE — END DATE FILTER
    if ( ! empty( $attributes['eventEndDate'] ) ) {
        $meta_query[] = [
            'key'     => 'event_date',
            'value'   => $attributes['eventEndDate'],
            'compare' => '<=',
            'type'    => 'DATE',
        ];
    }

    // DIFFICULTY FILTER
    $difficulty_filter = isset( $attributes['difficultyFilter'] ) ? $attributes['difficultyFilter'] : 'all';

    if ( $difficulty_filter !== 'all' ) {
        
            $meta_query[] = [
                'key'     => 'difficulty_level',
                'value'   => $difficulty_filter,
                'compare' => 'LIKE'
            ];
    }


    $posts = get_posts([
        'post_type'      => 'post',
        'posts_per_page' => $count,
        'meta_query'     => $meta_query,
    ]);

    if ( empty( $posts ) ) {
        return '<p>No posts found based on selected filters.</p>';
    }

    $output = '<div class="plb-post-wrapper">';

    foreach ( $posts as $post ) {

        $title   = esc_html( get_the_title( $post ) );
        $excerpt = esc_html( wp_trim_words( get_the_excerpt( $post ), 20 ) );

        // EVENT DATE
        $event_date = get_field('event_date', $post->ID);
        if ( ! $event_date ) {
            $event_date = 'Not specified';
        }

        // DIFFICULTY LEVEL
        $difficulty_raw = get_field('difficulty_level', $post->ID);

        if ( ! $difficulty_raw ) {
            $difficulty_label = 'Not specified';
        } else {
            $parts = explode(':', $difficulty_raw);
            $difficulty_label = isset($parts[1]) ? $parts[1] : $difficulty_raw;
        }

        $output .= '<div class="plb-post-item">';
        $output .= '<h3><a href="' . get_permalink( $post ) . '">' . $title . '</a></h3>';
        $output .= '<p>' . $excerpt . '</p>';
        $output .= '<p><strong>Event Date:</strong> ' . esc_html( $event_date ) . '</p>';
        $output .= '<p><strong>Difficulty Level:</strong> ' . esc_html( $difficulty_label ) . '</p>';
        $output .= '</div>';
    }

    $output .= '</div>';

    return $output;
}
