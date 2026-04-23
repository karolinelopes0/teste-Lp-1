<?php
/**
 * Home Money — Theme Functions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Home Money
 */

if ( ! function_exists( 'homemoney_setup' ) ) {
    function homemoney_setup() {
        load_theme_textdomain( 'homemoney', get_template_directory() . '/languages' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_image_size( 'homemoney-thumb', 400, 225, true );
        add_image_size( 'homemoney-wide', 1200, 600, true );
        add_theme_support( 'custom-logo', array(
            'height'      => 60,
            'width'       => 180,
            'flex-height' => true,
            'flex-width'  => true,
        ) );
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ) );
        add_theme_support( 'responsive-embeds' );
        add_theme_support( 'align-wide' );
        add_theme_support( 'editor-styles' );

        register_nav_menus( array(
            'primary' => __( 'Menu Principal', 'homemoney' ),
            'footer'  => __( 'Menu do Rodapé', 'homemoney' ),
        ) );
    }
}
add_action( 'after_setup_theme', 'homemoney_setup' );

function homemoney_enqueue_assets() {
    wp_enqueue_style(
        'homemoney-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        '1.0.0'
    );

    wp_enqueue_script(
        'homemoney-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'homemoney_enqueue_assets' );

function homemoney_content_width() {
    $GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'homemoney_content_width', 0 );

function homemoney_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar Principal', 'homemoney' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Widgets exibidos na sidebar.', 'homemoney' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'homemoney_widgets_init' );