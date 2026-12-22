<?php
/**
 * Site footer.
 *
 * @package Arman_Custom_Theme
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-about">
            <a class="footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
            <p><?php bloginfo( 'description' ); ?></p>
        </div>
        <div class="footer-widgets">
            <?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
                <?php dynamic_sidebar( 'footer-widgets' ); ?>
            <?php else : ?>
                <h3 class="footer-widget-title"><?php esc_html_e( 'Footer widgets', 'arman-custom-theme' ); ?></h3>
                <p><?php esc_html_e( 'Add widgets from Appearance → Widgets.', 'arman-custom-theme' ); ?></p>
            <?php endif; ?>
        </div>
        <div class="footer-navigation">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer',
                'container'      => 'nav',
                'fallback_cb'    => false,
            ) );
            ?>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'arman-custom-theme' ); ?></p>
        <a href="<?php echo esc_url( __( 'https://wordpress.org/', 'arman-custom-theme' ) ); ?>"><?php esc_html_e( 'Powered by WordPress', 'arman-custom-theme' ); ?></a>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
