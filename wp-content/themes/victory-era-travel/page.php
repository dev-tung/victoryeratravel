<?php get_header(); ?>
<main>
    <?php while (have_posts()) : the_post(); ?>
        <section class="page-hero"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt=""><div class="wrap">
            <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><span><?php the_title(); ?></span></nav>
            <p class="eyebrow"><?php esc_html_e('Victory Era Travel', 'victory-era-travel'); ?></p><h1><?php the_title(); ?></h1>
        </div></section>
        <section class="page-section"><div class="wrap article-content"><?php the_content(); ?></div></section>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
