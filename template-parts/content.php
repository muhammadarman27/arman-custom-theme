<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
    <a class="post-image" href="<?php the_permalink(); ?>">
        <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); else : ?>
            <div class="image-placeholder"><span><?php esc_html_e( 'Featured story', 'arman-custom-theme' ); ?></span></div>
        <?php endif; ?>
    </a>
    <div class="post-card-body">
        <div class="post-meta"><?php echo get_the_category_list( ', ' ); ?> <span>·</span> <?php echo esc_html( get_the_date() ); ?></div>
        <h2 class="post-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <p><?php echo esc_html( get_the_excerpt() ); ?></p>
        <a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read article', 'arman-custom-theme' ); ?> <span aria-hidden="true">→</span></a>
    </div>
</article>
