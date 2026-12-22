<?php
if ( post_password_required() ) { return; }
?>
<div id="comments" class="comments-area">
    <?php if ( have_comments() ) : ?>
        <h2><?php esc_html_e( 'Comments', 'arman-custom-theme' ); ?></h2>
        <ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?></ol>
        <?php the_comments_navigation(); ?>
    <?php endif; ?>
    <?php if ( ! comments_open() && get_comments_number() ) : ?><p><?php esc_html_e( 'Comments are closed.', 'arman-custom-theme' ); ?></p><?php endif; ?>
    <?php comment_form(); ?>
</div>
