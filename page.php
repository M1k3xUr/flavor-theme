<?php get_header(); ?>
    <?php get_template_part( 'template-parts/heros/page-hero', '' ); ?>
    <div id="primary" class="content-area">
        <main id="main" class="site-main">
        <?php
        // =========================================================================
        // LÓGICA DE COMPATIBILIDAD CON ELEMENTOR PRO THEME BUILDER PARA ARCHIVOS
        // Verifica si Elementor Pro Theme Builder está activo y ha reemplazado esta ubicación (archive).
        // Si elementor_theme_do_location('archive') devuelve true, Elementor ya ha renderizado el contenido.
        // =========================================================================
        if(function_exists('elementor_theme_do_location') && elementor_theme_do_location( 'page' )) :
            // Elementor will handle the page template
        else :
            if ( have_posts() ) :
                while ( have_posts() ) : 
                    the_post();
                    // Aquí se incluirá la plantilla para mostrar el contenido (ej. content.php)
                    get_template_part( 'template-parts/content', get_post_type() );
                    wp_link_pages();
                    edit_post_link();
                endwhile;
            else :
                get_template_part( 'template-parts/content', 'none' );
            endif;
        endif;
        ?>

        </main><!-- #main -->
    </div><!-- #primary -->

<?php get_sidebar(); ?>
<?php get_footer(); ?>