<?php get_header(); ?>
<div class="container content-layout">
    <section class="content-area">
        <div class="section-heading">
            <span class="eyebrow"><?php esc_html_e( 'Browse the collection', 'arman-custom-theme' ); ?></span>
            <h1><?php the_archive_title(); ?></h1>
            <?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
        </div>
        <?php if ( have_posts() ) : ?>
            <div class="post-grid"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', get_post_format() ); endwhile; ?></div>
            <div class="pagination"><?php the_posts_pagination(); ?></div>
        <?php else : ?><p><?php esc_html_e( 'Nothing has been published here yet.', 'arman-custom-theme' ); ?></p><?php endif; ?>
    </section>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
