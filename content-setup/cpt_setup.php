<?php
/**
 * Plugin Name: Be The Solution CPTs
 * Description: Registers Custom Post Types for the Be The Solution Academy website.
 * Version: 1.0
 * Author: Jules
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Register Resource Custom Post Type.
 */
function bts_register_resource_cpt() {
    $labels = array(
        'name'                  => _x( 'Resources', 'Post Type General Name', 'bts-cpt' ),
        'singular_name'         => _x( 'Resource', 'Post Type Singular Name', 'bts-cpt' ),
        'menu_name'             => __( 'Biblio', 'bts-cpt' ),
        'archives'              => __( 'Resource Archives', 'bts-cpt' ),
    );
    $args = array(
        'label'                 => __( 'Resource', 'bts-cpt' ),
        'description'           => __( 'Resources for the digital library', 'bts-cpt' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-book',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => 'biblio',
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );
    register_post_type( 'resource', $args );
}
add_action( 'init', 'bts_register_resource_cpt', 0 );

/**
 * Register Mentor Custom Post Type.
 */
function bts_register_mentor_cpt() {
    $labels = array(
        'name'                  => _x( 'Mentors', 'Post Type General Name', 'bts-cpt' ),
        'singular_name'         => _x( 'Mentor', 'Post Type Singular Name', 'bts-cpt' ),
        'menu_name'             => __( 'Réseau', 'bts-cpt' ),
        'archives'              => __( 'Mentor Archives', 'bts-cpt' ),
    );
    $args = array(
        'label'                 => __( 'Mentor', 'bts-cpt' ),
        'description'           => __( 'Mentor profiles for the network section', 'bts-cpt' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-groups',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => 'reseau',
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );
    register_post_type( 'mentor', $args );
}
add_action( 'init', 'bts_register_mentor_cpt', 0 );

/**
 * Register Course Custom Post Type.
 */
function bts_register_course_cpt() {
    $labels = array(
        'name'                  => _x( 'Courses', 'Post Type General Name', 'bts-cpt' ),
        'singular_name'         => _x( 'Course', 'Post Type Singular Name', 'bts-cpt' ),
        'menu_name'             => __( 'MOOC', 'bts-cpt' ),
        'archives'              => __( 'Course Archives', 'bts-cpt' ),
    );
    $args = array(
        'label'                 => __( 'Course', 'bts-cpt' ),
        'description'           => __( 'Courses for the MOOC platform', 'bts-cpt' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-welcome-learn-more',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => 'mooc',
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );
    register_post_type( 'course', $args );
}
add_action( 'init', 'bts_register_course_cpt', 0 );
