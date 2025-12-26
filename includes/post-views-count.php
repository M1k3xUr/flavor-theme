<?php
function flavor_count_post_view(){
    if(is_singular()){
        $post_id = get_the_ID();
        $views = get_post_meta($post_id, 'post_views', true);
        $views = $views ? $views + 1 : 1;
        update_post_meta($post_id, 'post_views', $views);
    }
}
add_action('wp_head', 'flavor_count_post_view');

/******************
 * Get Post Views
 ******************/
function flavor_get_post_views($post_id){
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    $views = get_post_meta( $post_id, 'post_views', true );
    return $views ? $views : 0;
}