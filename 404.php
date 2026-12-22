<?php get_header(); ?>
<div class="container error-page">
    <span class="error-code">404</span>
    <h1><?php esc_html_e( 'Well, this is unexpected.', 'arman-custom-theme' ); ?></h1>
    <p><?php esc_html_e( 'The page you are looking for may have moved or no longer exists.', 'arman-custom-theme' ); ?></p>
    <?php get_search_form(); ?>
    <a class="button-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'arman-custom-theme' ); ?></a>
</div>
<?php get_footer(); ?>
