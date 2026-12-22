<?php get_header(); ?>
<div class="container content-layout single-layout">
    <article class="content-area single-article">
        <?php while ( have_posts() ) : the_post(); ?>
            <div class="article-header">
                <div class="post-meta"><?php echo get_the_category_list( ', ' ); ?> <span>·</span> <?php echo esc_html( get_the_date() ); ?></div>
                <h1><?php the_title(); ?></h1>
                <p class="article-byline"><?php esc_html_e( 'By', 'arman-custom-theme' ); ?> <?php the_author(); ?></p>
            </div>
            <?php if ( has_post_thumbnail() ) : ?><div class="article-featured-image"><?php the_post_thumbnail( 'full' ); ?></div><?php endif; ?>
            <div class="entry-content"><?php the_content(); ?></div>
            <?php wp_link_pages(); ?>
            <div class="article-tags"><?php the_tags( '', ' ' ); ?></div>
            <div class="post-navigation"><?php the_post_navigation(); ?></div>
            <?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
        <?php endwhile; ?>
    </article>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
