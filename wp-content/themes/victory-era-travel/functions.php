<?php

if (!defined('ABSPATH')) {
    exit;
}

require_once get_template_directory() . '/inc/admin-fields.php';
require_once get_template_directory() . '/inc/services.php';
require_once get_template_directory() . '/inc/service-fields.php';
require_once get_template_directory() . '/inc/service-content.php';

function vet_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
    register_nav_menus(array('primary' => __('Primary navigation', 'victory-era-travel')));

    register_taxonomy('product_category', array('product'), array(
        'labels' => array(
            'name' => __('Product categories', 'victory-era-travel'),
            'singular_name' => __('Product category', 'victory-era-travel'),
        ),
        'public' => true,
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'product'),
    ));

    register_post_type('product', array(
        'labels' => array(
            'name' => __('Tours & Cruises', 'victory-era-travel'),
            'singular_name' => __('Tour or Cruise', 'victory-era-travel'),
            'add_new_item' => __('Add tour or cruise', 'victory-era-travel'),
            'edit_item' => __('Edit tour or cruise', 'victory-era-travel'),
        ),
        'public' => true,
        'has_archive' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-palmtree',
        'supports' => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'custom-fields', 'comments', 'revisions', 'page-attributes'),
        'taxonomies' => array('product_category'),
        'rewrite' => array('slug' => 'product'),
    ));
}
add_action('after_setup_theme', 'vet_setup');
add_action('after_switch_theme', 'flush_rewrite_rules');

function vet_order_travel_insights($query)
{
    if (!is_admin() && $query->is_main_query() && $query->is_category('travel-insights')) {
        $query->set('orderby', array('date' => 'DESC', 'ID' => 'DESC'));
    }
}
add_action('pre_get_posts', 'vet_order_travel_insights');

function vet_insights_toc_enabled($enabled)
{
    return is_singular('post') && has_category('travel-insights', get_queried_object_id()) ? false : $enabled;
}
add_filter('eztoc_do_shortcode', 'vet_insights_toc_enabled');

function vet_insights_heading_anchors_enabled($enabled)
{
    return is_singular('post') && has_category('travel-insights', get_queried_object_id()) ? true : $enabled;
}
add_filter('ez_toc_get_option_generate_toc_link_ids', 'vet_insights_heading_anchors_enabled');

function vet_enqueue_assets()
{
    $theme_uri = get_template_directory_uri();
    $theme_path = get_template_directory();
    $css_path = $theme_path . '/assets/css/style.css';
    wp_enqueue_style(
        'victory-era-prototype',
        $theme_uri . '/assets/css/style.css',
        array(),
        file_exists($css_path) ? (string) filemtime($css_path) : '1.0.0'
    );
    wp_enqueue_script('victory-era-mobile-menu', $theme_uri . '/assets/js/mobile-menu.js', array(), '1.0.0', true);
    if (is_front_page()) {
        $best_sellers_script = $theme_path . '/assets/js/best-sellers.js';
        wp_enqueue_script(
            'victory-era-best-sellers',
            $theme_uri . '/assets/js/best-sellers.js',
            array(),
            file_exists($best_sellers_script) ? (string) filemtime($best_sellers_script) : '1.0.0',
            true
        );
    }
    if (is_singular('product')) {
        $gallery_script = $theme_path . '/assets/js/gallery-lightbox.js';
        wp_enqueue_script(
            'victory-era-gallery-lightbox',
            $theme_uri . '/assets/js/gallery-lightbox.js',
            array(),
            file_exists($gallery_script) ? (string) filemtime($gallery_script) : '1.0.0',
            true
        );
    }
    if (is_page_template('template-service.php')) {
        $service_script = $theme_path . '/assets/js/service-form.js';
        wp_enqueue_script(
            'victory-era-service-form',
            $theme_uri . '/assets/js/service-form.js',
            array(),
            file_exists($service_script) ? (string) filemtime($service_script) : '1.0.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'vet_enqueue_assets');

function vet_field($name, $post_id = null)
{
    if (function_exists('get_field')) {
        return get_field($name, $post_id);
    }

    return get_post_meta($post_id ?: get_the_ID(), $name, true);
}

function vet_page_url($slug, $fallback_id)
{
    $page = get_page_by_path($slug, OBJECT, array('page', 'post'));
    if ($page) {
        return get_permalink($page);
    }

    return $slug === 'contact'
        ? add_query_arg('vet_static', 'contact', home_url('/'))
        : home_url('/?p=' . absint($fallback_id));
}

function vet_is_active_content_slug($slug)
{
    return get_query_var('vet_static') === $slug
        || (is_singular() && get_post_field('post_name', get_queried_object_id()) === $slug);
}

function vet_register_static_query_var($vars)
{
    $vars[] = 'vet_static';
    return $vars;
}
add_filter('query_vars', 'vet_register_static_query_var');

function vet_prototype_static_content_template($template)
{
    $templates = array(
        'about-us' => 'page-about-us.php',
        'booking-policy' => 'page-booking-policy.php',
        'travel-guide' => 'page-travel-guide.php',
        'contact' => 'page-contact.php',
    );
    $slug = get_query_var('vet_static');
    if ($slug !== 'contact' && is_singular('post')) {
        $slug = get_post_field('post_name', get_queried_object_id());
    }
    if (!isset($templates[$slug])) {
        return $template;
    }

    $static_template = get_template_directory() . '/' . $templates[$slug];
    return is_readable($static_template) ? $static_template : $template;
}
add_filter('template_include', 'vet_prototype_static_content_template', 99);

function vet_product_category_url($slug)
{
    return add_query_arg('category', $slug, get_post_type_archive_link('product'));
}

function vet_redirect_merged_day_cruise_category()
{
    if (is_admin()) {
        return;
    }

    $args = wp_unslash($_GET);
    $is_product_archive = is_post_type_archive('product')
        || (isset($args['post_type']) && $args['post_type'] === 'product')
        || (!isset($args['post_type']) && isset($args['s']) && is_string($args['s']) && $args['s'] !== '');
    $old_category = 'halong-day-cruise-2';
    $has_old_filter = $is_product_archive
        && ((isset($args['category']) && $args['category'] === $old_category)
            || (isset($args['c']) && $args['c'] === $old_category));
    $has_old_term = isset($args['product_category']) && $args['product_category'] === $old_category;

    if (!$has_old_filter && !$has_old_term) {
        return;
    }

    unset($args['c'], $args['product_category']);
    $args['category'] = 'halong-day-cruise';
    wp_safe_redirect(add_query_arg($args, get_post_type_archive_link('product')), 301);
    exit;
}
add_action('template_redirect', 'vet_redirect_merged_day_cruise_category', 0);

function vet_redirect_product_category_search()
{
    if (is_admin() || isset($_GET['post_type']) || !isset($_GET['category'], $_GET['s']) || !is_string($_GET['category']) || !is_string($_GET['s'])) {
        return;
    }

    $category = sanitize_title(wp_unslash($_GET['category']));
    $search = sanitize_text_field(wp_unslash($_GET['s']));
    if ($category === '' || $search === '') {
        return;
    }

    $term = get_term_by('slug', $category, 'product_category');
    $archive_url = get_post_type_archive_link('product');
    if (!$term || is_wp_error($term) || !$archive_url) {
        return;
    }

    $redirect_args = array('category' => $category, 's' => $search);
    if (isset($_GET['rating']) && is_string($_GET['rating']) && in_array($_GET['rating'], array('4', '5', '6'), true)) {
        $redirect_args['rating'] = $_GET['rating'];
    }

    wp_safe_redirect(add_query_arg($redirect_args, $archive_url), 302);
    exit;
}
add_action('template_redirect', 'vet_redirect_product_category_search', 1);

function vet_image_url($post_id = null)
{
    $post_id = $post_id ?: get_the_ID();
    $image = get_the_post_thumbnail_url($post_id, 'large');

    if ($image) {
        return $image;
    }

    $slides = vet_field('slide', $post_id);
    if (is_array($slides) && !empty($slides[0]['img'])) {
        return esc_url($slides[0]['img']);
    }

    return get_template_directory_uri() . '/assets/images/banner.jpg';
}

function vet_tour_detail_icon($icon)
{
    $icons = array(
        'users' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'area' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h18v18H3z"/></svg>',
        'bed' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l0 11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2l0-11M3 9l18 0M3 9l1.5-4.5h15l1.5 4.5"/><path d="M9 15v-4M15 15v-4"/></svg>',
        'clock' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 6 12 12 16 14"/></svg>',
        'calendar' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'location' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'globe' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 1 0 20 14.5 14.5 0 0 1 0-20"/><path d="M2 12h20"/></svg>',
        'bus' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h8M6 6h.01M18 6h.01M4 11v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5M7 19v1M17 19v1M7 16h10"/></svg>',
        'utensils' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4c1.1 0 2-.9 2-2V2M15 2v7c0 1.1.9 2 2 2h4c1.1 0 2-.9 2-2V2M3 20v-4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4"/></svg>',
        'activity' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
        'guide' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'ticket' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><line x1="8" y1="12" x2="16" y2="12"/></svg>',
    );
    if (!is_string($icon) || !isset($icons[$icon])) {
        return '';
    }

    return '<span class="tour-info-icon" aria-hidden="true">' . $icons[$icon] . '</span>';
}

function vet_cruise_rating($post_id = null)
{
    $post_id = $post_id ?: get_the_ID();
    $stars = absint(vet_field('vet_cruise_stars', $post_id));
    if ($stars < 1 || $stars > 6) {
        return;
    }
    $label = sprintf(__('%d-star cruise', 'victory-era-travel'), $stars);
    ?>
    <span class="cruise-rating" role="img" aria-label="<?php echo esc_attr($label); ?>"><span aria-hidden="true"><?php echo esc_html(str_repeat('★', $stars)); ?></span><?php echo esc_html($label); ?></span>
    <?php
}

function vet_product_card($post_id = null)
{
    $post_id = $post_id ?: get_the_ID();
    $title = get_the_title($post_id);
    $price = vet_price_display($post_id);
    $details = vet_field('vet_tour_details', $post_id);
    $terms = get_the_terms($post_id, 'product_category');
    $tag = '';
    if (is_array($terms) && !is_wp_error($terms) && !empty($terms)) {
        $tag = $terms[0]->name;
    }
    ?>
    <article class="card">
        <a class="card-image" href="<?php echo esc_url(get_permalink($post_id)); ?>">
            <img src="<?php echo esc_url(vet_image_url($post_id)); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
            <?php if ($tag) : ?><span class="tag"><?php echo esc_html($tag); ?></span><?php endif; ?>
        </a>
        <div class="card-body">
            <h3><a href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php echo esc_html($title); ?></a></h3>
            <?php vet_cruise_rating($post_id); ?>
            <?php if (is_array($details)) : ?>
                <?php
                $card_details = array_slice(array_filter($details, function ($detail) {
                    return !empty($detail['label']) && !empty($detail['value']) && !empty($detail['show_on_card']);
                }), 0, 4);
                ?>
                <?php if ($card_details) : ?><dl class="card-details"><?php foreach ($card_details as $detail) : ?><?php
                    $detail_icon = isset($detail['icon']) ? $detail['icon'] : '';
                    $detail_label = (string) $detail['label'];
                    $detail_class = $detail_icon === 'location'
                        || stripos($detail_label, 'Location') !== false
                        || stripos($detail_label, 'Dia diem') !== false
                        || stripos($detail_label, 'Địa điểm') !== false
                        ? ' card-detail--location'
                        : '';
                ?><div class="<?php echo esc_attr(trim($detail_class)); ?>"><dt><?php echo vet_tour_detail_icon($detail_icon); ?><?php echo esc_html($detail['label']); ?>:</dt> <dd title="<?php echo esc_attr($detail['value']); ?>"><?php echo esc_html($detail['value']); ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
            <?php endif; ?>
            <div class="card-bottom">
                <?php if ($price !== '') : ?><p class="price"><small><?php esc_html_e('Price / person', 'victory-era-travel'); ?></small><?php echo esc_html($price); ?></p><?php endif; ?>
                <a class="card-button" href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php esc_html_e('View Tour', 'victory-era-travel'); ?></a>
            </div>
        </div>
    </article>
    <?php
}

function vet_price_display($post_id = null)
{
    $post_id = $post_id ?: get_the_ID();
    $legacy_price = vet_field('price', $post_id);
    $price_type = vet_field('vet_price_type', $post_id);

    if ($price_type === 'fixed') {
        $fixed_price = vet_field('vet_price_fixed', $post_id);
        if ($fixed_price !== '' && $fixed_price !== null && $fixed_price !== false) {
            return $fixed_price;
        }
    }

    if ($price_type === 'range') {
        $min_price = vet_field('vet_price_min', $post_id);
        $max_price = vet_field('vet_price_max', $post_id);
        if ($min_price !== '' && $min_price !== null && $max_price !== '' && $max_price !== null) {
            return $min_price . ' – ' . $max_price;
        }
    }

    return $legacy_price !== false && $legacy_price !== null ? $legacy_price : '';
}

function vet_product_query($args = array())
{
    return new WP_Query(wp_parse_args($args, array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 4,
        'no_found_rows' => true,
    )));
}
