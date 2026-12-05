<?php

if (!defined('ABSPATH')) {
    exit;
}

require_once get_template_directory() . '/inc/admin-fields.php';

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

    wp_safe_redirect(add_query_arg(array('category' => $category, 's' => $search), $archive_url), 302);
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
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'location' => '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 4 6 4 9s-1 6-4 9c-3-3-4-6-4-9s1-6 4-9Z"/>',
        'users' => '<circle cx="9" cy="8" r="3"/><path d="M3 19v-1a6 6 0 0 1 12 0v1M16 5a3 3 0 0 1 0 6M17 13a5 5 0 0 1 4 5v1"/>',
        'bus' => '<path d="M5 16V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v11M5 10h14M5 16h14l2 3H3l2-3Z"/><circle cx="7.5" cy="19" r="1"/><circle cx="16.5" cy="19" r="1"/>',
        'utensils' => '<path d="M7 3v7M4 3v4a3 3 0 0 0 6 0V3M7 10v11M16 3v18M16 3c3 2 4 6 0 9"/>',
        'bed' => '<path d="M3 19V5M3 15h18v4M3 10h7a3 3 0 0 1 3 3v2M13 11h5a3 3 0 0 1 3 3v1"/>',
        'activity' => '<path d="m3 19 6-9 4 4 3-5 5 10H3Z"/>',
        'guide' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'ticket' => '<path d="M4 6h16v4a2 2 0 0 0 0 4v4H4v-4a2 2 0 0 0 0-4V6Z"/><path d="M12 8v2m0 4v2"/>',
    );
    if (!is_string($icon) || !isset($icons[$icon])) {
        return '';
    }

    return '<span class="tour-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $icons[$icon] . '</svg></span>';
}

function vet_cruise_rating($post_id = null)
{
    $post_id = $post_id ?: get_the_ID();
    $stars = absint(vet_field('vet_cruise_stars', $post_id));
    if ($stars < 1 || $stars > 5) {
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
                <?php if ($card_details) : ?><dl class="card-details"><?php foreach ($card_details as $detail) : ?><div><dt><?php echo vet_tour_detail_icon(isset($detail['icon']) ? $detail['icon'] : ''); ?><?php echo esc_html($detail['label']); ?>:</dt> <dd><?php echo esc_html($detail['value']); ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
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
