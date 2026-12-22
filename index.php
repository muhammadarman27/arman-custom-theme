<?php get_header(); ?>
<div class="container content-layout">
    <section class="content-area">
        <div class="section-heading">
            <span class="eyebrow"><?php esc_html_e( 'Discover stories', 'arman-custom-theme' ); ?></span>
            <h1><?php bloginfo( 'name' ); ?></h1>
            <p><?php bloginfo( 'description' ); ?></p>
        </div>
        <?php if ( have_posts() ) : ?>
            <div class="post-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/content', get_post_format() ); ?>
                <?php endwhile; ?>
            </div>
            <div class="pagination"><?php the_posts_pagination(); ?></div>
        <?php else : ?>
            <div class="empty-state"><h2><?php esc_html_e( 'No posts found', 'arman-custom-theme' ); ?></h2><p><?php esc_html_e( 'Publish your first post to see it here.', 'arman-custom-theme' ); ?></p></div>
        <?php endif; ?>
    </section>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
