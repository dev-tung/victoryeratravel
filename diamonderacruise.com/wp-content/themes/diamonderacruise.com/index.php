<?php get_header(); ?>
<main id="main" class="section wrap">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="entry"><h1><?php the_title(); ?></h1><?php the_content(); ?></article>
    <?php endwhile; else : ?>
        <h1>Nothing found</h1><p>We could not find the page you requested.</p>
        <a class="button button-dark" href="<?php echo esc_url(dec_url()); ?>">Return home</a>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
