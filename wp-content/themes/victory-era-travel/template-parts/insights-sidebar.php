<?php
$recent_posts = get_posts(array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'cat' => $insights_category->term_id,
    'posts_per_page' => 10,
    'orderby' => array('date' => 'DESC', 'ID' => 'DESC'),
    'ignore_sticky_posts' => true,
    'post__not_in' => is_singular('post') ? array(get_queried_object_id()) : array(),
));
?>
<aside class="insights-sidebar" aria-label="<?php esc_attr_e('Explore articles', 'victory-era-travel'); ?>">
    <?php if ($recent_posts) : ?>
        <section class="insights-sidebar__section">
            <h2><?php esc_html_e('Recent Posts', 'victory-era-travel'); ?></h2>
            <ul class="insights-recent">
                <?php foreach ($recent_posts as $recent_post) : ?>
                    <li>
                        <a class="insights-recent__image" href="<?php echo esc_url(get_permalink($recent_post)); ?>" tabindex="-1" aria-hidden="true">
                            <?php if (has_post_thumbnail($recent_post)) : ?>
                                <?php echo get_the_post_thumbnail($recent_post, 'thumbnail', array('alt' => '', 'loading' => 'lazy')); ?>
                            <?php else : ?>
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt="" loading="lazy">
                            <?php endif; ?>
                        </a>
                        <a href="<?php echo esc_url(get_permalink($recent_post)); ?>"><?php echo esc_html(get_the_title($recent_post)); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
</aside>
