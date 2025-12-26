<?php
//main side bar
if ( ! is_active_sidebar( 'primary-sidebar' ) ) :
    return;
else :
    dynamic_sidebar( 'footer-content' );
endif;