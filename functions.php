<?php

/* ==============================
   テーマの初期設定
============================== */

function theme_setup() {
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'theme_setup');


/* ==============================
   CSS / JS
============================== */

function add_styles()
{
    // google fonts
    wp_register_style(
        'google-fonts_style',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&display=swap',
        array(),
        '1.0'
    );

    // reset
    wp_register_style(
        'reset_style',
        get_template_directory_uri() . '/css/reset.css',
        array(),
        '1.0'
    );

    // main
    wp_enqueue_style(
        'main_style',
        get_template_directory_uri() . '/css/main.css',
        array('reset_style', 'google-fonts_style'),
        '1.0'
    );

    // jQuery
    wp_deregister_script('jquery');
    wp_register_script(
        'jquery_script',
        'https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js',
        array(),
        '1.0',
        true
    );

    wp_enqueue_script(
        'main_script',
        get_template_directory_uri() . '/js/main.js',
        array('jquery_script'),
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'add_styles');
