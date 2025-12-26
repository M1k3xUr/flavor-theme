<?php
function flavor_reading_time($post_id = null){
    if(!$post_id){
        $post_id = get_the_ID();
    }

    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(wp_strip_all_tags($content));

    $minutes = ceil($word_count / 200);

    return $minutes . 'min read';
}