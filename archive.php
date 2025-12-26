<?php
get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'archive' ) ) {
    // Elementor will render the Archive template
} else {
    // Fallback to default theme output
    if ( have_posts() ) :
        echo '<div class="archive-posts">';
        while ( have_posts() ) : the_post();
            // Example: show title + excerpt
            echo '<article>';
                the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' );
                the_excerpt();
            echo '</article>';
        endwhile;
        echo '</div>';

        // Add pagination if needed
        the_posts_pagination();
    else :
        echo '<p>No posts found.</p>';
    endif;
}

get_footer();
