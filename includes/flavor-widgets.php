<?php
function flavor_widgets_init() {
    // main sidebar
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar Principal', 'flavor' ),
        'id'            => 'primary-sidebar',
        'description'   => esc_html__( 'Área de widgets para la barra lateral principal.', 'flavor' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );

    // main menu sidebar
    register_sidebar( array(
        'name'          => esc_html__( 'Menú sidebar', 'flavor' ),
        'id'            => 'primary-menu-sidebar',
        'description'   => esc_html__( 'Área de widgets para el menú principal.', 'flavor' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );

    //footer content
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Content', 'flavor' ),
        'id'            => 'footer-content',
        'description'   => esc_html__( 'Área de widgets para el contenido del pie de página.', 'flavor' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    //footer 00
    register_sidebar( array(
        'name'          => esc_html__( 'Footer 00', 'flavor' ),
        'id'            => 'footer-00',
        'description'   => esc_html__( 'Área de widgets para el footer 00.', 'flavor' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    //footer 01
    register_sidebar( array(
        'name'          => esc_html__( 'Footer 01', 'flavor' ),
        'id'            => 'footer-01',
        'description'   => esc_html__( 'Área de widgets para el footer 01.', 'flavor' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    //footer 02
    register_sidebar( array(
        'name'          => esc_html__( 'Footer 02', 'flavor' ),
        'id'            => 'footer-02',
        'description'   => esc_html__( 'Área de widgets para el footer 02.', 'flavor' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    //footer 03
    register_sidebar( array(
        'name'          => esc_html__( 'Footer 03', 'flavor' ),
        'id'            => 'footer-03',
        'description'   => esc_html__( 'Área de widgets para el footer 03.', 'flavor' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    //footer 04
    register_sidebar( array(
        'name'          => esc_html__( 'Footer 04', 'flavor' ),
        'id'            => 'footer-04',
        'description'   => esc_html__( 'Área de widgets para el footer 04.', 'flavor' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'flavor_widgets_init' );