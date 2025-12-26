<?php
/**
 * Theme Header
 */

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' ) ) {
    // Elementor will render the Header template
} else {
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">    
    <?php wp_head(); ?>
    <?php 
    // if admin bar is showing, add top offset to sticky menu
    if ( is_admin_bar_showing() ) {
        ?>
        <style>
            @media screen and (min-width: 768px) {
                .sticky-header{
                    top:32px !important;
                }
            }        
        </style>
        <?php
    }
    ?>
</head>
<body <?php body_class('antialiased'); ?>>
    <?php wp_body_open(); ?>
    <header class="site-header" id="flavor-header">
        <div class="d-flex j-bw ai-center header-area">
            <div class="weblogo">
                <!-- display logo or  blog name -->
                <?php if ( has_custom_logo() ) : ?>
                    <div class="flavor-logo">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else : ?>
                    <div class="flavor-branding">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="flavor-title">
                            <span class="text-gradient"><?php bloginfo( 'name' ); ?></span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            <div>
                <div class="menu-btn">
                    <button class="menu-toggle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu w-5 h-5 text-slate-600" data-source-location="Layout:81:16" data-dynamic-content="false"><line x1="4" x2="20" y1="12" y2="12"></line><line x1="4" x2="20" y1="6" y2="6"></line><line x1="4" x2="20" y1="18" y2="18"></line></svg>
                    </button>
                </div>
                <div class="nav-container">
                    <nav class="site-navigation">
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'menu_class'     => 'flex',
                            'container'      => false,
                            'fallback_cb'    => false,
                        ) );
                        ?>
                    </nav>
                    <?php 
                    /** if no sisdebar display a regular button */
                    if ( ! is_active_sidebar( 'primary-menu-sidebar' ) ) : ?>
                        <div class="header-button-mobile">
                            <a href="#" class="btn btn-primary">Get Started</a>
                        </div>
                    <?php else :
                        echo '<div class="header-button-mobile"><hr class="divider">'; 
                            dynamic_sidebar( 'primary-menu-sidebar' );
                        echo '</div>';
                    endif;    
                    ?>                    
                </div>
            </div>
            <?php 
            /** if no sisdebar display a regular button */
            if ( ! is_active_sidebar( 'primary-menu-sidebar' ) ) : 
                return;
            else : 
                echo '<div class="header-button">'; 
                    dynamic_sidebar( 'primary-menu-sidebar' );
                echo '</div>';
            endif;    
            ?>            
        </div>
    </header>
    <?php
}