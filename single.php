<?php get_header(); ?>
    <?php get_template_part( 'template-parts/heros/single-hero', '' ); ?>
    <div id="primary" class="content-area">
        <main id="main" class="site-main">

        <?php
        // =========================================================================
        // LÓGICA DE COMPATIBILIDAD CON ELEMENTOR PRO THEME BUILDER PARA ARCHIVOS
        // Verifica si Elementor Pro Theme Builder está activo y ha reemplazado esta ubicación (archive).
        // Si elementor_theme_do_location('archive') devuelve true, Elementor ya ha renderizado el contenido.
        // =========================================================================
        if(function_exists('elementor_theme_do_location') && elementor_theme_do_location( 'single' )) :
            // Elementor will handle the page template
        else :
            // Elementor NO está manejando el contenido. El tema usa su estructura por defecto.
            if ( have_posts() ) :
                while ( have_posts() ) : 
                    the_post();
                    // Aquí se incluirá la plantilla para mostrar el contenido (ej. content.php)
                    get_template_part( 'template-parts/content', 'single' );
                    wp_link_pages();
                    edit_post_link();
                endwhile;
                // echo '<div class="divider my-4"></div>';
                // get_template_part( 'template-parts/pagination-link' );
                // paginación (next_posts_link, previous_posts_link)
                the_posts_pagination( array(
                    'prev_text'          => '<span class="btn">' . esc_html__( 'Previous', 'flavor' ) . '</span>',
                    'next_text'          => '<span class="btn">' . esc_html__( 'Next', 'flavor' ) . '</span>',
                    'before_page_number' => '<span class="meta-nav screen-reader-text">' . esc_html__( 'Page', 'flavor' ) . ' </span>',
                ) );
            else :
                get_template_part( 'template-parts/content', 'none' );
            endif;
        endif;
        ?>

        </main><!-- #main -->
    </div><!-- #primary -->

<?php get_sidebar(); ?>
<?php get_footer(); ?>