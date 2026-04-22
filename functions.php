<?php
function zoo_style(){

    wp_enqueue_style(
        'zoo-style',
        get_template_directory_uri().'/style.css',
        array(),
        '1.0.0'
    );
}

add_action( 'wp_enqueue_scripts', 'zoo_style' );

function mis_menus(){
    register_nav_menus(array(
        'menu-principal' => __('Menu Principal', 'zooeag')
    ));
}
add_action('after_setup_theme', 'mis_menus');

function mis_scripts(){
    wp_enqueue_script('jquery');
    wp_enqueue_script(
        'zoo-script',
        get_template_directory_uri().'/js/script.js',
        array('jquery'),
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'mis_scripts');

function img_destacada(){
    add_theme_support('post-thumbnails');
}

add_action('after_setup_theme', 'img_destacada');

function zoo_widgets_init(){
    register_sidebar(array(
        'name' => __('Pie de página', 'zooeag'),
        'id' => 'footer-1',
        'description' => __('Widgets para el pie de página', 'zooeag'),
        'before_widget' => '<div class="widget">',
        'after_widget' => '</div>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>'
    ));
}

add_action('widgets_init', 'zoo_widgets_init');