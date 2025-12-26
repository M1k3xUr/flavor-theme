<?php get_header(); ?>
    <?php get_template_part( 'template-parts/heros/home-hero', '' ); ?>
    <div id="primary" class="content-area">
        <main id="main" class="site-main">

        <?php
        // =========================================================================
        // LÓGICA DE COMPATIBILIDAD CON ELEMENTOR PRO THEME BUILDER PARA ARCHIVOS
        // Verifica si Elementor Pro Theme Builder está activo y ha reemplazado esta ubicación (archive).
        // Si elementor_theme_do_location('archive') devuelve true, Elementor ya ha renderizado el contenido.
        // =========================================================================
        if(function_exists('elementor_theme_do_location') && elementor_theme_do_location( 'archive' )) :
            // Si Elementor está activo y hay una plantilla de archivo, úsala
            // return;
        else :
            // Elementor NO está manejando el contenido. El tema usa su estructura por defecto.
            get_template_part('template-parts/parts/dynamic-catg');
            $flavor_query = new WP_Query([
                'post_type' => 'post',
                'post_per_page' => 12,
            ]);
            
            if ( $flavor_query->have_posts() ) :
                echo '<div id="post-container" class="d-grid gap-8 md:grid-cols-2 lg:grid-cols-3">';
                while ( $flavor_query->have_posts() ) : 
                    $flavor_query->the_post();
                    // Aquí se incluirá la plantilla para mostrar el contenido (ej. content.php)
                    get_template_part( 'template-parts/excerpt' );                    
                endwhile;
                echo '</div>'; // close post-container
                echo '<div class="divider my-4"></div>';

                the_posts_pagination( array(
                    'prev_text'          => '<span class="btn">' . esc_html__( 'Previous', 'flavor' ) . '</span>',
                    'next_text'          => '<span class="btn">' . esc_html__( 'Next', 'flavor' ) . '</span>',
                    'before_page_number' => '<span class="meta-nav screen-reader-text">' . esc_html__( 'Page', 'flavor' ) . ' </span>',
                ) );
            else :
                get_template_part( 'template-parts/content', 'none' );
            endif;
            wp_reset_postdata();         
        endif;
        ?>

        </main><!-- #main -->
    </div><!-- #primary -->

<?php get_sidebar(); ?>
<?php get_footer(); ?>