<?php
/**
 * Template part for displaying single post content
 *
 * @package Flavor
 */
?>
<!-- content -->
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>    
    <!-- Header -->
    <header class="entry-header pos-relative">
        <?php
        //thumbnail
        if(has_post_thumbnail()){
            $featured_image_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
            ?>
            <div class="post-featured-image mb-4 b-radius-25" style="background-image: url('<?php echo esc_url(         $featured_image_url ); ?>'); height: 400px; background-size: cover; background-position: center;"></div>
            <?php
        }
        ?>
    </header><!-- .entry-header -->

    <!-- Content -->
    <div class="entry-content">
        <!-- Social Buttons -->
        <section class="post-social-btns">
            <div class="share">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-share2 w-4 h-4" data-source-location="pages/Post:200:22" data-dynamic-content="false"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"></line><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"></line></svg>
                <span><?php echo esc_html('Share', 'flavor'); ?></span>
            </div>
            <?php get_template_part('template-parts/social', ''); ?>
        </section>
        <section class="content">
        <?php        
        // edit_post_link();
        the_content( sprintf(
            wp_kses(
                /* translators: %s: Name of current post. Only visible to screen readers */
                __( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'flavor' ),
                array(
                    'span' => array(
                        'class' => array(),
                    ),
                )
            ),
            get_the_title()
        ) );        
        ?>
        <div class="divider my-4"></div> <!-- Divider -->
        <!-- Taxonomy -->
         <div class="my-8">
            <?php echo do_shortcode( '[post_taxonomy taxonomy="category"]' );?>
         </div>
        <!-- Author Card -->
        <div class="my-8">
            <?php $author_id = get_the_author_meta('ID'); ?>
            <div class="author-card">
                <div class="author-card-avatar">
                    <?php echo get_avatar($author_id, 96); ?>
                </div>
                <div class="author-card-info">
                    <h4 class="author-card-name">About <?php echo get_the_author_meta('display_name', $author_id); ?></h4>
                    <p class="author-card-desc">
                        <?php echo get_the_author_meta('description', $author_id); ?>
                    </p>
                </div>
            </div>
        </div>
        <?php
        wp_link_pages( array(
            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'flavor' ),
            'after'  => '</div>',
        ) );
        ?>
        </section>        
        <!-- tags -->
        <!-- Author Card -->
    </div><!-- .entry-content -->
    
</article><!-- #post-<?php the_ID(); ?> -->