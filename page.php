<?php get_header(); ?>
<div class="container page-container">
    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'page-article' ); ?>>
            <header class="page-header"><h1><?php the_title(); ?></h1></header>
            <?php if ( has_post_thumbnail() ) : ?><div class="article-featured-image"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
            <div class="entry-content"><?php the_content(); ?></div>
        </article>
    <?php endwhile; ?>
</div>
<?php get_footer(); ?>
