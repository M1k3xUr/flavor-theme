<?php
function flavor_theme_scripts() {
    wp_enqueue_style( 'flavor-style', get_stylesheet_uri() );
    wp_enqueue_style( 'flavor-global', get_template_directory_uri() . '/public/css/global.css', array(), '1.0', 'all' );
    wp_enqueue_style( 'flavor-main', get_template_directory_uri() . '/public/css/main.css', array(), '1.0', 'all' );
    wp_enqueue_style( 'flavor-header', get_template_directory_uri() . '/public/css/header.css', array(), '1.0', 'all' );
    wp_enqueue_style( 'flavor-footer', get_template_directory_uri() . '/public/css/footer.css', array(), '1.0', 'all' );
    wp_enqueue_style('home-hero', get_template_directory_uri() . '/public/css/home-hero.css', array(), '1.0', 'all');
    wp_enqueue_style('hero', get_template_directory_uri() . '/public/css/hero.css', array(), '1.0', 'all');
    wp_enqueue_style( 'flavor-single', get_template_directory_uri() . '/public/css/single.css', array(), '1.0', 'all' );
    wp_enqueue_style( 'flavor-search', get_template_directory_uri() . '/public/css/search.css', array(), '1.0', 'all' );
    // Añade aquí otros scripts y estilos, por ejemplo para WooCommerce o un constructor de páginas.

    /** javascript */
    wp_enqueue_script( 'flavor-main-js', get_template_directory_uri() . '/public/js/main.js', array('jquery'), '1.0', true );
    wp_enqueue_script( 'flavor-header-js', get_template_directory_uri() . '/public/js/header.js', array(), '1.0', true );
    wp_enqueue_script( 'flavor-search', get_template_directory_uri() . '/public/js/search.js', array('jquery'), '1.0', true );

    /** localized ajax */
    wp_localize_script( 'flavor-search', 'flavor_ajax_object', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        // 'nonce'    => wp_create_nonce( 'flavor-ajax-search-nonce' ),
    ) );

    /** File and ajax for dynamic cat */
    wp_enqueue_script('cat-ajax-filter', get_template_directory_uri() . '/public/js/cat-ajax-filter.js', ['jquery'], null, true );
    wp_localize_script('cat-ajax-filter', 'catajaxfilter', ['ajaxurl' => admin_url('admin-ajax.php'),]);
}
add_action( 'wp_enqueue_scripts', 'flavor_theme_scripts' );