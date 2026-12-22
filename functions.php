<?php
/**
 * Theme setup and functionality.
 *
 * @package Arman_Custom_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function arman_theme_setup() {
    load_theme_textdomain( 'arman-custom-theme', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array(
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'
    ) );
    add_theme_support( 'custom-background', array(
        'default-color' => 'f6f7fb',
    ) );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'arman-custom-theme' ),
        'footer'  => __( 'Footer Menu', 'arman-custom-theme' ),
    ) );
}
add_action( 'after_setup_theme', 'arman_theme_setup' );

function arman_theme_assets() {
    wp_enqueue_style(
        'arman-theme-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );

    wp_enqueue_style(
        'arman-theme-custom',
        get_template_directory_uri() . '/assets/css/custom.css',
        array( 'arman-theme-style' ),
        wp_get_theme()->get( 'Version' )
    );

    wp_enqueue_script(
        'arman-theme-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'arman_theme_assets' );

function arman_theme_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Main Sidebar', 'arman-custom-theme' ),
        'id'            => 'main-sidebar',
        'description'   => __( 'Widgets displayed beside blog content.', 'arman-custom-theme' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Widget Area', 'arman-custom-theme' ),
        'id'            => 'footer-widgets',
        'description'   => __( 'Widgets displayed in the footer.', 'arman-custom-theme' ),
        'before_widget' => '<section id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'arman_theme_widgets_init' );

function arman_theme_excerpt_length( $length ) {
    return 22;
}
add_filter( 'excerpt_length', 'arman_theme_excerpt_length', 999 );

function arman_theme_excerpt_more( $more ) {
    return '…';
}
add_filter( 'excerpt_more', 'arman_theme_excerpt_more' );

function arman_theme_body_classes( $classes ) {
    if ( ! is_active_sidebar( 'main-sidebar' ) ) {
        $classes[] = 'no-sidebar';
    }
    return $classes;
}
add_filter( 'body_class', 'arman_theme_body_classes' );
