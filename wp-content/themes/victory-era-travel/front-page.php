<?php get_header(); ?>
<main>
    <section class="hero">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt="Ha Long Bay and its limestone islands">
        <div class="wrap hero-content">
            <p class="kicker"><?php esc_html_e('Discover Vietnam', 'victory-era-travel'); ?></p>
            <h1>Discover Vietnam,<br><span><?php esc_html_e('Beyond the Ordinary.', 'victory-era-travel'); ?></span></h1>
            <p class="hero-copy"><?php esc_html_e('From the magic of Ha Long Bay to the energy of our cities, discover Vietnam in a way that feels like you.', 'victory-era-travel'); ?></p>
            <div class="hero-actions"><a class="button button--sun" href="#best-sellers"><?php esc_html_e('Explore our journeys', 'victory-era-travel'); ?></a><a class="button button--outline" href="#destinations"><?php esc_html_e('Discover Vietnam', 'victory-era-travel'); ?></a></div>
        </div>
        <div class="hero-place"><strong>Ha Long Bay</strong><span>Vietnam, yours to discover</span></div>
    </section>
    <div class="trust wrap" aria-label="<?php esc_attr_e('Our services', 'victory-era-travel'); ?>"><div class="trust-inner">
        <div class="trust-item"><span class="trust-icon" aria-hidden="true">✦</span><div><strong><?php esc_html_e('Handpicked experiences', 'victory-era-travel'); ?></strong><small><?php esc_html_e('Tours & activities for your journey', 'victory-era-travel'); ?></small></div></div>
        <div class="trust-item"><span class="trust-icon" aria-hidden="true">✓</span><div><strong><?php esc_html_e('Easy booking', 'victory-era-travel'); ?></strong><small><?php esc_html_e('Guidance throughout the process', 'victory-era-travel'); ?></small></div></div>
        <div class="trust-item"><span class="trust-icon" aria-hidden="true">$</span><div><strong><?php esc_html_e('Tour prices', 'victory-era-travel'); ?></strong><small><?php esc_html_e('Explore prices per person', 'victory-era-travel'); ?></small></div></div>
        <div class="trust-item"><span class="trust-icon" aria-hidden="true">☏</span><div><strong><?php esc_html_e('Cancellation & support', 'victory-era-travel'); ?></strong><small><?php esc_html_e('Check tour terms and contact us', 'victory-era-travel'); ?></small></div></div>
    </div></div>
    <section class="section" id="best-sellers"><div class="wrap">
        <div class="section-head best-head"><div><p class="eyebrow"><?php esc_html_e('The journeys people love', 'victory-era-travel'); ?></p><h2><?php esc_html_e('Our best sellers', 'victory-era-travel'); ?></h2><p><?php esc_html_e('A little inspiration for your next great story.', 'victory-era-travel'); ?></p></div></div>
        <?php
        $best_seller_groups = function_exists('get_field') ? get_field('vet_home_best_sellers', 'option') : array();
        $best_seller_groups = is_array($best_seller_groups) ? array_values(array_filter($best_seller_groups, function ($group) {
            return is_array($group) && !empty($group['label']) && !empty($group['products']);
        })) : array();

        if (!$best_seller_groups) {
            $best = vet_product_query(array(
                'posts_per_page' => 4,
                'tax_query' => array(array('taxonomy' => 'product_category', 'field' => 'slug', 'terms' => array('best-seller'))),
            ));
            if (!$best->have_posts()) {
                $best = vet_product_query(array('posts_per_page' => 4));
            }
            $fallback_ids = wp_list_pluck($best->posts, 'ID');
            wp_reset_postdata();
            if ($fallback_ids) {
                $best_seller_groups[] = array(
                    'label' => __('Best sellers', 'victory-era-travel'),
                    'products' => $fallback_ids,
                );
            }
        }
        ?>
        <?php if ($best_seller_groups) : ?>
            <div class="best-tabs" role="tablist" aria-label="<?php esc_attr_e('Best-seller categories', 'victory-era-travel'); ?>" data-best-seller-tabs>
                <?php foreach ($best_seller_groups as $index => $group) : ?>
                    <button class="best-tabs__button" id="vet-best-seller-tab-<?php echo esc_attr($index); ?>" type="button" role="tab" aria-controls="vet-best-seller-panel-<?php echo esc_attr($index); ?>" aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>" tabindex="<?php echo $index === 0 ? '0' : '-1'; ?>">
                        <?php echo esc_html($group['label']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="best-seller-panels">
                <?php foreach ($best_seller_groups as $index => $group) : ?>
                    <?php
                    $product_ids = array_slice(array_filter(array_map('absint', (array) $group['products'])), 0, 4);
                    $best = $product_ids ? vet_product_query(array(
                        'posts_per_page' => 4,
                        'post__in' => $product_ids,
                        'orderby' => 'post__in',
                    )) : null;
                    ?>
                    <div class="best-seller-panel" id="vet-best-seller-panel-<?php echo esc_attr($index); ?>" role="tabpanel" aria-labelledby="vet-best-seller-tab-<?php echo esc_attr($index); ?>" <?php echo $index === 0 ? '' : 'hidden'; ?>>
                        <?php if ($best && $best->have_posts()) : ?>
                            <div class="cards">
                                <?php while ($best->have_posts()) : $best->the_post(); vet_product_card(); endwhile; ?>
                            </div>
                        <?php else : ?>
                            <p class="best-seller-empty"><?php esc_html_e('No published tours are selected for this category yet.', 'victory-era-travel'); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php wp_reset_postdata(); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="best-more"><a class="text-link" href="<?php echo esc_url(get_post_type_archive_link('product')); ?>"><?php esc_html_e('Explore Vietnam tours', 'victory-era-travel'); ?> <span aria-hidden="true">→</span></a></div>
    </div></section>
    <?php
    $regions = array(
        array('northern-vietnam', __('Northern tours', 'victory-era-travel'), __('Mountains, rivers and heritage in the north.', 'victory-era-travel'), 'ha-giang.jpeg', 'northern'),
        array('central-vietnam', __('Central tours', 'victory-era-travel'), __('Ancient towns and coastal charm in the centre.', 'victory-era-travel'), 'central.jpg', 'central'),
        array('southern-vietnam', __('Southern tours', 'victory-era-travel'), __('City life and green escapes in the south.', 'victory-era-travel'), 'southern.jpg', 'southern'),
    );
    foreach ($regions as $index => $region) :
        $query = vet_product_query(array(
            'posts_per_page' => 2,
            'tax_query' => array(array('taxonomy' => 'product_category', 'field' => 'slug', 'terms' => array($region[0]))),
        ));
        ?>
        <section class="section <?php echo $index % 2 ? 'section--pale' : ''; ?>" id="<?php echo esc_attr($region[4]); ?>"><div class="wrap">
            <div class="section-head"><div><p class="eyebrow"><?php esc_html_e('Discover Vietnam', 'victory-era-travel'); ?></p><h2><?php echo esc_html($region[1]); ?></h2><p><?php echo esc_html($region[2]); ?></p></div><a class="text-link" href="<?php echo esc_url(add_query_arg('category', $region[0], get_post_type_archive_link('product'))); ?>"><?php esc_html_e('Explore tours', 'victory-era-travel'); ?> <span aria-hidden="true">→</span></a></div>
            <div class="region-row">
                <div class="region-intro"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $region[3]); ?>" alt="" loading="lazy"><small><?php echo esc_html(sprintf('%02d / ', $index + 1)); ?><?php esc_html_e('Find your adventure', 'victory-era-travel'); ?></small><h3><?php echo esc_html($region[1]); ?></h3><p><?php echo esc_html($region[2]); ?></p><a class="button button--sun" href="<?php echo esc_url(add_query_arg('category', $region[0], get_post_type_archive_link('product'))); ?>"><?php esc_html_e('Discover tours', 'victory-era-travel'); ?></a></div>
                <div class="cards"><?php while ($query->have_posts()) : $query->the_post(); vet_product_card(); endwhile; ?></div>
            </div>
        </div></section>
        <?php wp_reset_postdata(); ?>
    <?php endforeach; ?>
    <section class="section section--pale" id="destinations"><div class="wrap"><div class="section-head"><div><p class="eyebrow"><?php esc_html_e('One country, endless possibilities', 'victory-era-travel'); ?></p><h2><?php esc_html_e('Top destinations in Vietnam', 'victory-era-travel'); ?></h2></div></div>
        <div class="destinations">
            <?php foreach (array(array('central-vietnam', 'Central Vietnam', 'central.jpg'), array('southern-vietnam', 'Southern Vietnam', 'southern.jpg'), array('northern-vietnam', 'Northern Vietnam', 'ha-giang.jpeg')) as $destination) : ?>
                <a class="destination" href="<?php echo esc_url(add_query_arg('category', $destination[0], get_post_type_archive_link('product'))); ?>"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $destination[2]); ?>" alt="" loading="lazy"><div><small><?php esc_html_e('Explore Vietnam', 'victory-era-travel'); ?></small><h3><?php echo esc_html($destination[1]); ?></h3></div></a>
            <?php endforeach; ?>
        </div>
    </div></section>
    <section class="cta-band"><div class="wrap"><div><p class="eyebrow"><?php esc_html_e("Let's make it happen", 'victory-era-travel'); ?></p><h2><?php esc_html_e('Ready to find your Vietnam?', 'victory-era-travel'); ?></h2><p><?php esc_html_e("Tell us what you dream of. We'll help you get there.", 'victory-era-travel'); ?></p></div><a class="button button--sun" href="tel:+840835261999"><?php esc_html_e('Talk to our team', 'victory-era-travel'); ?></a></div></section>
</main>
<?php get_footer(); ?>
