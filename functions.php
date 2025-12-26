<?php
// Habilitar funcionalidades del tema
function flavor_theme_setup() {
    add_theme_support( 'title-tag' ); // Soporte para el título de la página
    add_theme_support( 'post-thumbnails' ); // Soporte para imágenes destacadas
    add_theme_support( 'custom-header' ); // Soporte para encabezado personalizado
    add_theme_support( 'custom-logo' ); // Soporte para logo personalizado
    // Registra menús de navegación
    register_nav_menus( array(
        'primary' => esc_html__( 'Menú Principal', 'flavor' ),
        'footer'  => esc_html__( 'Menú de Pie de Página', 'flavor' ),
    ) );

    // === COMPATIBILIDAD CON ELEMENTOR (IMPORTANTE) ===
    add_theme_support('elementor');
    // Optional: declare support for Elementor locations explicitly
    if ( function_exists( 'elementor_theme_do_location' ) ) {
        add_theme_support( 'elementor-pro' );
    }
    // Para que Elementor reconozca la estructura del tema
    add_theme_support( 'post-formats', array( 'aside', 'gallery', 'link', 'image', 'quote', 'status', 'video', 'audio', 'chat' ) );
    add_theme_support( 'align-wide' );
        
    // Soporte para WooCommerce
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'flavor_theme_setup' );

/*************************************
 * Enqueue styles and scripts
 *************************************/
get_template_part('includes/theme-enqueue', '');

/**************************************
 * Add sidebars 
 **************************************/
get_template_part('includes/flavor-widgets', '');

/***************************************
 * Social Fields
 ***************************************/
get_template_part('includes/social-fields', '');

/***********************************
 * Count POST VIEWS
 ***********************************/
get_template_part('includes/post-views-count', '');

/***************************************
 * TIME READ
 ***************************************/
get_template_part('includes/time-read', '');

/***************************************
 * Display Taxonomy terms
 ***************************************/
get_template_part('includes/taxonomy-terms');


/***************************
 * AJAX For searching posts
 ***************************/
function flavor_ajax_search_posts() {
    // Verifica el nonce para seguridad
    // check_ajax_referer( 'flavor-ajax-search-nonce', 'security' );

    $search_query = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';

    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 12,
    );

    if ( ! empty( $search_query ) ) {
        $args['s'] = $search_query;
    }

    $query = new WP_Query( $args );

    // $results = array();

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            get_template_part( 'template-parts/excerpt' );
        }
        // wp_reset_postdata();
    } else{
        echo '<p>' . esc_html__( 'No se encontraron resultados.', 'flavor' ) . '</p>';
    }

    wp_die();
}
add_action( 'wp_ajax_flavor_ajax_search_posts', 'flavor_ajax_search_posts' );
add_action( 'wp_ajax_nopriv_flavor_ajax_search_posts', 'flavor_ajax_search_posts' );

/******************************
 * AJAX for Dynamic Caregories
 ******************************/
function flavor_filter_posts(){
    $cat = intval($_POST['category']);
    $args = [
        'post_type' => 'post',
        'posts_per_page'    => 10
    ];

    if($cat !== 0){
        $args['cat'] = $cat;
    }
    
    $catquery = new WP_Query($args);

    if($catquery->have_posts()) :
        while ($catquery->have_posts()) : $catquery->the_post();
            get_template_part( 'template-parts/excerpt' ); 
        endwhile;
    else :
        echo '<p>No post found.</p>';
    endif;

    wp_die();
}
add_action('wp_ajax_filter_posts', 'flavor_filter_posts');
add_action('wp_ajax_nopriv_filter_posts', 'flavor_filter_posts');


