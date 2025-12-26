<?php
//footer 00
if ( ! is_active_sidebar( 'footer-00' ) ) :
    return;
else :
    echo '<div>';
        dynamic_sidebar( 'footer-00' );
    echo '</div>';
endif;

// footer 01
if ( ! is_active_sidebar( 'footer-01' ) ) :
    return;
else :
    echo '<div>';
        dynamic_sidebar( 'footer-01' );
    echo '</div>';
endif;

//footer 02
if ( ! is_active_sidebar( 'footer-02' ) ) :
    return;
else :
    echo '<div>';
        dynamic_sidebar( 'footer-02' );
    echo '</div>';
endif;

//footer 03
if ( ! is_active_sidebar( 'footer-03' ) ) :
    return;
else :
    echo '<div>';
        dynamic_sidebar( 'footer-03' );
    echo '</div>';
endif;

//footer 04
if ( ! is_active_sidebar( 'footer-04' ) ) :
    return;
else :
    echo '<div>';
        dynamic_sidebar( 'footer-04' );
    echo '</div>';
endif;