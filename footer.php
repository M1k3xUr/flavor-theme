<?php
/**
 * Theme Footer
 */

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' ) ) {
    // Elementor will render the Footer template
} else {
    // Fallback footer markup
    ?>
<footer class="">
    <div class="footer-content footer-area">
        <div>
            <?php 
            /** if no sisdebar display a default text */
            if ( ! is_active_sidebar( 'footer-content' ) ) : ?>
                <p>Thank you for visiting <?php bloginfo('name'); ?>. Follow us on social media for the latest updates!</p>
            <?php else : 
                dynamic_sidebar( 'footer-content' ); 
            endif;    
            ?>
        </div>
        <section class="footer-widgets d-flex jc-sa">
            <?php get_template_part( 'template-parts/footer-widget', '' ); ?>
        </section>
        <hr class="divider">
        <div class="d-flex fd j-bw ai-center">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
            <nav class="footer-navigation">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'menu_id'        => 'footer-menu',
                    'menu_class'     => 'footer-menu d-flex fd',
                    'container'      => false,
                ) );
                ?>
            </nav>
        </div>
    </div> 
</footer>
<?php wp_footer(); ?>
</body>
</html>
 <?php
}