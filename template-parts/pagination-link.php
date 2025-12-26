<?php
echo '<div class="pagination-links d-flex fd jc-center g-2 ai-center my-4">';
    if ( get_previous_posts_link() ) {
        echo '<span class="btn">';
            previous_posts_link();
        echo '</span>';
    }    
    if ( get_next_posts_link() ) {
        echo '<span class="btn">';
            next_posts_link();
        echo '</span>';
    }
                
echo '</div>';