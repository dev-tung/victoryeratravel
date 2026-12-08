<?php
get_header();
$category = isset($_GET['category']) ? sanitize_title(wp_unslash($_GET['category'])) : '';
if (!$category && isset($_GET['c'])) {
    $category = sanitize_title(wp_unslash($_GET['c']));
}
$category_term = $category ? get_term_by('slug', $category, 'product_category') : false;
$star_rating = isset($_GET['rating']) ? sanitize_text_field(wp_unslash($_GET['rating'])) : '';
$query_args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'posts_per_page' => 12,
    'paged' => max(1, get_query_var('paged')),
    's' => isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '',
);
if ($category_term && !is_wp_error($category_term)) {
    $query_args['tax_query'] = array(array('taxonomy' => 'product_category', 'field' => 'slug', 'terms' => $category_term->slug));
}
if (!in_array($star_rating, array('4', '5', '6'), true)) {
    $star_rating = '';
}
if ($star_rating) {
    $query_args['meta_query'] = array(
        array(
            'key' => 'vet_cruise_stars',
            'value' => $star_rating,
            'compare' => '='
        )
    );
}
$products = new WP_Query($query_args);
$is_search = $query_args['s'] !== '';
$archive_link = get_post_type_archive_link('product');
$current_filters = array_filter(array(
    'category' => $category,
    's' => $query_args['s'],
    'rating' => $star_rating,
), 'strlen');
$title = $is_search
    ? __('Search results', 'victory-era-travel')
    : ($category_term && !is_wp_error($category_term) ? $category_term->name : __('Tours in Vietnam', 'victory-era-travel'));
$hero_eyebrow = $is_search ? __('Tour search', 'victory-era-travel') : __('Find your journey', 'victory-era-travel');
$hero_description = $is_search
    ? sprintf(__('Showing tours matching "%s".', 'victory-era-travel'), $query_args['s'])
    : __('Day trips, cruises and multi-day journeys across Vietnam.', 'victory-era-travel');
?>
<main>
    <section class="page-hero<?php echo $is_search ? ' page-hero--search' : ''; ?>"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt=""><div class="wrap">
        <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><span><?php echo esc_html($title); ?></span></nav>
        <p class="eyebrow"><?php echo esc_html($hero_eyebrow); ?></p><h1><?php echo esc_html($title); ?></h1><p><?php echo esc_html($hero_description); ?></p>
    </div></section>
    <section class="page-section"><div class="wrap listing-layout">
        <aside class="listing-sidebar" aria-label="<?php esc_attr_e('Tour filters', 'victory-era-travel'); ?>"><div class="sidebar-group"><h2><?php esc_html_e('Categories', 'victory-era-travel'); ?></h2>
            <?php
            $best_seller = get_term_by('slug', 'best-seller', 'product_category');
            $exclude = $best_seller && !is_wp_error($best_seller) ? array($best_seller->term_id) : array();
            $vietnam_package = get_term_by('slug', 'vietnam-package', 'product_category');
            $show_vietnam_package = (bool) apply_filters('vet_show_vietnam_package_navigation', true);
            if (!$show_vietnam_package && $vietnam_package && !is_wp_error($vietnam_package)) {
                $exclude[] = $vietnam_package->term_id;
            }
            $terms = get_terms(array('taxonomy' => 'product_category', 'hide_empty' => true, 'exclude_tree' => $exclude));
            if (!is_wp_error($terms)) :
                if ($show_vietnam_package && $vietnam_package && !is_wp_error($vietnam_package) && !in_array($vietnam_package->term_id, wp_list_pluck($terms, 'term_id'), true)) {
                    $terms[] = $vietnam_package;
                }
                foreach ($terms as $term) :
                    ?>
                    <a href="<?php echo esc_url(add_query_arg(array_merge(array_diff_key($current_filters, array('category' => '')), array('category' => $term->slug)), $archive_link)); ?>" <?php echo $category === $term->slug ? 'aria-current="page"' : ''; ?>><?php echo esc_html($term->name); ?></a>
                    <?php
                endforeach;
            endif;
            ?>
        </div>
        <div class="sidebar-group"><h2><?php esc_html_e('Star Rating', 'victory-era-travel'); ?></h2>
            <?php for ($i = 6; $i >= 4; $i--) : ?>
                <label class="filter-rating-label">
                    <input type="radio" name="rating" value="<?php echo esc_attr((string)$i); ?>" <?php checked($star_rating, (string)$i); ?> onchange="window.location.href='<?php echo esc_url(add_query_arg(array_merge(array_diff_key($current_filters, array('rating' => '')), array('rating' => (string)$i)), $archive_link)); ?>'">
                    <span class="rating-stars" aria-hidden="true"><?php echo str_repeat('★', $i); ?></span>
                    <span class="rating-label"><?php echo esc_html($i); ?>-<?php esc_html_e('star', 'victory-era-travel'); ?></span>
                </label>
            <?php endfor; ?>
            <?php if ($star_rating) : ?>
                <a href="<?php echo esc_url(add_query_arg(array_diff_key($current_filters, array('rating' => '')), $archive_link)); ?>" class="filter-clear"><?php esc_html_e('Clear filter', 'victory-era-travel'); ?></a>
            <?php endif; ?>
        </div>
        </aside>
        <div class="listing-main">
            <form class="listing-toolbar<?php echo $is_search ? ' listing-toolbar--search' : ''; ?>" method="get" action="<?php echo esc_url(get_post_type_archive_link('product')); ?>">
                <p class="listing-result-count"><?php echo esc_html(sprintf(_n('%s tour found', '%s tours found', $products->found_posts, 'victory-era-travel'), number_format_i18n($products->found_posts))); ?></p>
                <input type="hidden" name="post_type" value="product">
                <?php if ($category) : ?><input type="hidden" name="category" value="<?php echo esc_attr($category); ?>"><?php endif; ?>
                <?php if ($star_rating) : ?><input type="hidden" name="rating" value="<?php echo esc_attr($star_rating); ?>"><?php endif; ?>
                <div class="listing-search-control"><label class="sr-only" for="tour-search"><?php esc_html_e('Search tours', 'victory-era-travel'); ?></label><input class="listing-search" id="tour-search" name="s" type="search" value="<?php echo esc_attr($query_args['s']); ?>" placeholder="<?php esc_attr_e('Search by name or destination', 'victory-era-travel'); ?>"><button class="listing-search-submit" type="submit"><?php esc_html_e('Search', 'victory-era-travel'); ?></button></div>
            </form>
            <?php if ($products->have_posts()) : ?><div class="cards tour-grid"><?php while ($products->have_posts()) : $products->the_post(); vet_product_card(); endwhile; ?></div>
            <?php else : ?><div class="listing-empty listing-empty--visible" role="status"><span class="listing-empty__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg></span><h2><?php esc_html_e('No tours found', 'victory-era-travel'); ?></h2><p><?php echo $is_search ? esc_html(sprintf(__('We could not find tours matching "%s". Try another search.', 'victory-era-travel'), $query_args['s'])) : esc_html__('There are no tours in this category yet.', 'victory-era-travel'); ?></p><a class="button button--sun" href="<?php echo esc_url(get_post_type_archive_link('product')); ?>"><?php esc_html_e('Browse all tours', 'victory-era-travel'); ?></a></div><?php endif; ?>
            <?php if ($products->max_num_pages > 1) : ?>
                <?php
                $pagination_args = array(
                    'current' => $query_args['paged'],
                    'total' => $products->max_num_pages,
                    'type' => 'list',
                    'mid_size' => 1,
                    'end_size' => 1,
                    'prev_next' => true,
                    'prev_text' => '<span aria-hidden="true">&larr;</span><span>' . esc_html__('Previous', 'victory-era-travel') . '</span>',
                    'next_text' => '<span>' . esc_html__('Next', 'victory-era-travel') . '</span><span aria-hidden="true">&rarr;</span>',
                    'add_args' => array_filter(array(
                        'category' => $category,
                        's' => $query_args['s'],
                        'rating' => $star_rating,
                    ), 'strlen'),
                );
                ?>
                <div class="pagination">
                    <p class="pagination__summary"><?php echo esc_html(sprintf(__('Page %1$s of %2$s', 'victory-era-travel'), number_format_i18n($query_args['paged']), number_format_i18n($products->max_num_pages))); ?></p>
                    <nav aria-label="<?php esc_attr_e('Tour results pages', 'victory-era-travel'); ?>">
                        <?php echo wp_kses_post(paginate_links($pagination_args)); ?>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div></section>
</main>
<?php wp_reset_postdata(); get_footer(); ?>
