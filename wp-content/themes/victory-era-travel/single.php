<?php
if (!has_category('travel-insights', get_queried_object_id())) {
    require __DIR__ . '/index.php';
    return;
}

$insights_category = get_category_by_slug('travel-insights');
$travel_insights_url = get_category_link($insights_category->term_id);
get_header();
?>
<main>
    <?php while (have_posts()) : the_post(); ?>
        <section class="page-section insight-page"><div class="wrap insights-layout">
            <div class="insights-main">
                <nav class="insight-breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span aria-hidden="true">/</span>
                    <?php if (!is_wp_error($travel_insights_url)) : ?><a href="<?php echo esc_url($travel_insights_url); ?>"><?php echo esc_html($insights_category->name); ?></a><span aria-hidden="true">/</span><?php endif; ?>
                    <span aria-current="page"><?php the_title(); ?></span>
                </nav>
                <article <?php post_class('insight-article'); ?>>
                    <header class="insight-article__header">
                        <p class="insight-article__eyebrow"><?php esc_html_e('Travel Insights', 'victory-era-travel'); ?></p>
                        <h1><?php the_title(); ?></h1>
                        <div class="insight-article__meta">
                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
                            <?php if (!is_wp_error($travel_insights_url)) : ?><span aria-hidden="true">&middot;</span><a href="<?php echo esc_url($travel_insights_url); ?>"><?php echo esc_html($insights_category->name); ?></a><?php endif; ?>
                        </div>
                    </header>
                    <div class="insight-content"><?php the_content(); ?></div>
                </article>
            </div>
            <?php require __DIR__ . '/template-parts/insights-sidebar.php'; ?>
        </div></section>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
