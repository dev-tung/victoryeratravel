<?php
$insights_category = get_queried_object();
get_header();
?>
<main>
    <section class="page-hero page-hero--insights">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt="">
        <div class="wrap">
            <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><span><?php esc_html_e('Travel Insights', 'victory-era-travel'); ?></span></nav>
            <p class="eyebrow"><?php esc_html_e('Explore Vietnam', 'victory-era-travel'); ?></p>
            <h1><?php esc_html_e('Travel Insights', 'victory-era-travel'); ?></h1>
            <p><?php esc_html_e('Ideas and practical tips for planning your journey through Vietnam.', 'victory-era-travel'); ?></p>
        </div>
    </section>
    <section class="page-section"><div class="wrap insights-layout">
        <div class="insights-main">
            <?php if (have_posts()) : ?>
                <div class="insight-list">
                    <?php while (have_posts()) : the_post(); ?>
                        <article <?php post_class('insight-list__item'); ?>>
                            <a class="insight-list__image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large', array('alt' => '')); ?>
                                <?php else : ?>
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt="" loading="lazy">
                                <?php endif; ?>
                            </a>
                            <div class="insight-list__body">
                                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <div class="insight-list__meta">
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
                                    <span aria-hidden="true">&middot;</span>
                                    <a href="<?php echo esc_url(get_category_link($insights_category->term_id)); ?>"><?php echo esc_html($insights_category->name); ?></a>
                                </div>
                                <?php the_excerpt(); ?>
                                <a class="insight-list__link" href="<?php the_permalink(); ?>"><?php esc_html_e('Read article', 'victory-era-travel'); ?><span class="sr-only">: <?php the_title(); ?></span> &rarr;</a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <?php if ($wp_query->max_num_pages > 1) : ?>
                    <div class="pagination">
                        <nav aria-label="<?php esc_attr_e('Article results pages', 'victory-era-travel'); ?>">
                            <?php echo wp_kses_post(paginate_links(array('type' => 'list', 'prev_text' => __('Previous', 'victory-era-travel'), 'next_text' => __('Next', 'victory-era-travel')))); ?>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <p><?php esc_html_e('No articles found.', 'victory-era-travel'); ?></p>
            <?php endif; ?>
        </div>
        <?php require __DIR__ . '/template-parts/insights-sidebar.php'; ?>
    </div></section>
</main>
<?php get_footer(); ?>
