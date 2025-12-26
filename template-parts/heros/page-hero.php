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
    </div>
</section>