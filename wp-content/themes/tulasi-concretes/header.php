<?php
/**
 * Header Template
 *
 * @package Tulasi_Concretes
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Security Meta Tags -->
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>">
    <meta name="author" content="Tulasi Concretes">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo esc_url( get_permalink() ); ?>">
    <meta property="og:title" content="<?php wp_title( '|', true, 'right' ); ?><?php bloginfo( 'name' ); ?>">
    <meta property="og:description" content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>">
    <?php if ( has_post_thumbnail() ) : ?>
    <meta property="og:image" content="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>">
    <?php endif; ?>
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    
    <!-- Favicon -->
    <?php if ( ! has_site_icon() ) : ?>
    <link rel="icon" type="image/png" href="<?php echo esc_url( TULASI_THEME_URI . '/assets/images/logo.png' ); ?>">
    <?php endif; ?>
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'tulasi-concretes' ); ?></a>

<header id="site-header" class="site-header">
    <!-- Top Bar -->
    <div class="header__top-bar">
        <div class="container">
            <div class="flex flex--between">
                <div class="header__top-left">
                    <?php 
                    $phone = tulasi_get_option( 'tulasi_phone', '+91 12345 67890' );
                    $email = tulasi_get_option( 'tulasi_email', 'info@tulasiconcretes.com' );
                    ?>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 5px;"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
                    </span>
                    <span style="margin-left: 20px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 5px;"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                    </span>
                </div>
                <div class="header__top-right">
                    <?php tulasi_social_icons( 'header__social' ); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="header__main">
        <div class="container">
            <div class="header__inner">
                <!-- Logo -->
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
                    <?php if ( has_custom_logo() ) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url( TULASI_THEME_URI . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="site-logo__img">
                        <span class="site-logo__text">
                            Tulasi <span>Concretes</span>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Navigation Toggle (Mobile) -->
                <button class="nav-toggle" aria-label="<?php esc_attr_e( 'Toggle navigation', 'tulasi-concretes' ); ?>" aria-expanded="false">
                    <span class="nav-toggle__bar"></span>
                    <span class="nav-toggle__bar"></span>
                    <span class="nav-toggle__bar"></span>
                </button>

                <!-- Main Navigation -->
                <nav class="main-nav" id="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'tulasi-concretes' ); ?>">
                    <?php
                    if ( has_nav_menu( 'primary' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'menu_class'     => 'nav-menu',
                            'container'      => false,
                            'fallback_cb'    => false,
                            'depth'          => 2,
                        ) );
                    } else {
                        // Default menu if none is set
                        ?>
                        <ul class="nav-menu">
                            <li class="nav-menu__item <?php echo is_front_page() ? 'nav-menu__item--current' : ''; ?>">
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-menu__link"><?php esc_html_e( 'Home', 'tulasi-concretes' ); ?></a>
                            </li>
                            <li class="nav-menu__item <?php echo is_page( 'about' ) || is_page( 'about-us' ) ? 'nav-menu__item--current' : ''; ?>">
                                <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="nav-menu__link"><?php esc_html_e( 'About Us', 'tulasi-concretes' ); ?></a>
                            </li>
                            <li class="nav-menu__item <?php echo is_page( 'services' ) || is_post_type_archive( 'service' ) ? 'nav-menu__item--current' : ''; ?>">
                                <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="nav-menu__link"><?php esc_html_e( 'Services', 'tulasi-concretes' ); ?></a>
                            </li>
                            <li class="nav-menu__item <?php echo is_page( 'projects' ) || is_post_type_archive( 'project' ) ? 'nav-menu__item--current' : ''; ?>">
                                <a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>" class="nav-menu__link"><?php esc_html_e( 'Projects', 'tulasi-concretes' ); ?></a>
                            </li>
                            <li class="nav-menu__item <?php echo is_page( 'contact' ) ? 'nav-menu__item--current' : ''; ?>">
                                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="nav-menu__link"><?php esc_html_e( 'Contact', 'tulasi-concretes' ); ?></a>
                            </li>
                        </ul>
                        <?php
                    }
                    ?>
                    
                    <!-- CTA Button -->
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary">
                        <?php esc_html_e( 'Get Quote', 'tulasi-concretes' ); ?>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>

<main id="main-content" class="site-main">
