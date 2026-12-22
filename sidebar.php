<?php
if ( ! is_active_sidebar( 'main-sidebar' ) ) { return; }
?>
<aside class="site-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'arman-custom-theme' ); ?>">
    <?php dynamic_sidebar( 'main-sidebar' ); ?>
</aside>
