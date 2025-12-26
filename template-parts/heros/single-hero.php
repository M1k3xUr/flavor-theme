<section class="hero">
    <div class="d-block a-left py-100 block-content">
        <?php
        // Title
        if ( is_singular() ) :
            the_title( '<h1>', '</h1>' );
        else :
            the_title( '<h2><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
        endif;
        ?>        
        <div class="article-info">
            <div class="author-article">
                <div>
                    <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta( 'ID' ))); ?>">
                        <?php echo get_avatar(get_the_author_meta('ID'), 96); ?>
                    </a>
                </div>            
                <div>
                    <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta( 'ID' ))); ?>"><strong><?php echo get_the_author_meta( 'display_name', get_post_field( 'post_author', get_the_ID() ) ); ?></strong></a><br>
                    <small>Author</small>
                </div>
            </div>
            <div class="post-date">
                <span class="icon">📅</span>
                <?php 
                $post_id = get_queried_object_id(); 
                echo get_the_date('', $post_id); 
                ?>
            </div>
            <div class="readers-time">
                <span class="icon">⏱️</span>
                <?php 
                $post_id = get_queried_object_id(); 
                echo flavor_reading_time($post_id); 
                ?>
            </div>
            <div class="view-count">
                <span class="icon">👁️</span>
                <?php
                $post_id = get_queried_object_id();
                echo flavor_get_post_views( $post_id ) . ' views';
                ?>
            </div>
        </div>
    </div>
</section>