<?php
/**
 * Site header.
 *
 * @package Arman_Custom_Theme
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="container header-inner">
        <div class="site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
                <p class="site-tagline"><?php bloginfo( 'description' ); ?></p>
            <?php endif; ?>
        </div>
        <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
            <span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'arman-custom-theme' ); ?></span>
            <span></span><span></span><span></span>
        </button>
        <nav class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'arman-custom-theme' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'fallback_cb'    => 'wp_page_menu',
            ) );
            ?>
        </nav>
        <div class="header-search"><?php get_search_form(); ?></div>
    </div>
</header>
<main id="content" class="site-main">
