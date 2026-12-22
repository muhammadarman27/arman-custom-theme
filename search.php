<?php get_header(); ?>
<div class="container content-layout">
    <section class="content-area">
        <div class="section-heading">
            <span class="eyebrow"><?php esc_html_e( 'Search', 'arman-custom-theme' ); ?></span>
            <h1><?php printf( esc_html__( 'Results for: %s', 'arman-custom-theme' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1>
            <?php get_search_form(); ?>
        </div>
        <?php if ( have_posts() ) : ?>
            <div class="post-grid"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', get_post_format() ); endwhile; ?></div>
            <div class="pagination"><?php the_posts_pagination(); ?></div>
        <?php else : ?><div class="empty-state"><h2><?php esc_html_e( 'No matching articles', 'arman-custom-theme' ); ?></h2><p><?php esc_html_e( 'Try another search term.', 'arman-custom-theme' ); ?></p></div><?php endif; ?>
    </section>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
