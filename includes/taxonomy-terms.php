<?php
function flavor_taxonomy_shortcode($atts){
    //Default attributes
    $atts = shortcode_atts( [
        'taxonomy'  => 'category',
        'post_id'   => get_the_ID(),
    ], $atts );

    //Get terms
    $terms = get_the_terms($atts['post_id'], $atts['taxonomy']);

    if(! $terms || is_wp_error( $terms )){
        return '';
    }

    // Start output buffer
    ob_start();
    ?>
    <style>
        .post-taxonomy-flex {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 1rem 0;
            align-items: center;
        }

        .post-taxonomy-flex .taxonomy-item {
            padding: 6px 12px;
            background: #f2f2f2;
            border-radius: 6px;
            font-size: 0.85rem;
            color: #333;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .post-taxonomy-flex .taxonomy-item:hover {
            background: #111;
            color: #fff;
        }

    </style>
    <div class="post-taxonomy-flex">
        <span>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5" data-source-location="pages/Post:246:22" data-dynamic-content="false"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"></path><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"></circle></svg>
        </span>
        <?php foreach($terms as $term) : ?>
            <a href="<?php echo esc_url(get_term_link($term)); ?>" class="taxonomy-item">
                <?php echo esc_html($term->name); ?>
            </a>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'post_taxonomy', 'flavor_taxonomy_shortcode' );