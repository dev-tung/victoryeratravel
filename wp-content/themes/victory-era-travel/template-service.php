<?php
/*
Template Name: Service detail
*/
// One service (Visa, Hotels, Flights, Trains, Buses...). Content comes from the ACF "Service page" fields in inc/service-fields.php.
$page_id = get_queried_object_id();
$sections = vet_field('vet_service_sections', $page_id);
$sections = is_array($sections) ? $sections : array();
$form_type = vet_field('vet_service_form', $page_id);
$forms = vet_service_forms();
$form_type = isset($forms[$form_type]) ? $form_type : '';
$overview = vet_services_overview();
$summary = vet_field('vet_service_summary', $page_id);
$eyebrow = vet_field('vet_service_eyebrow', $page_id);

// Section anchors for the "On this page" menu, and datalist suggestions for the form taken from the page's own data.
$suggestions = array('city' => array(), 'from' => array(), 'to' => array());
foreach ($sections as $index => $section) {
    $sections[$index]['anchor'] = sanitize_title(!empty($section['title']) ? $section['title'] : 'section-' . ($index + 1));
    if ($section['acf_fc_layout'] === 'hotels' && !empty($section['cities'])) {
        $suggestions['city'] = array_merge($suggestions['city'], wp_list_pluck($section['cities'], 'city'));
    }
    if ($section['acf_fc_layout'] === 'routes' && !empty($section['routes'])) {
        $suggestions['from'] = array_merge($suggestions['from'], wp_list_pluck($section['routes'], 'from'));
        $suggestions['to'] = array_merge($suggestions['to'], wp_list_pluck($section['routes'], 'to'));
    }
}
$suggestions = array_map(function ($values) {
    return array_values(array_unique(array_filter($values)));
}, $suggestions);
// Routes run both ways, so each end is a sensible suggestion for either field.
$suggestions['from'] = $suggestions['to'] = array_values(array_unique(array_merge($suggestions['from'], $suggestions['to'])));

get_header();
?>
<main class="service-page">
    <section class="page-hero">
        <img src="<?php echo esc_url(vet_service_image_url($page_id, 'full')); ?>" alt="">
        <div class="wrap">
            <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><?php if ($overview) : ?><a href="<?php echo esc_url(get_permalink($overview)); ?>"><?php echo esc_html(get_the_title($overview)); ?></a><span>/</span><?php endif; ?><span><?php the_title(); ?></span></nav>
            <?php if ($eyebrow) : ?><p class="eyebrow"><?php echo esc_html($eyebrow); ?></p><?php endif; ?>
            <h1><?php the_title(); ?></h1>
            <?php if ($summary) : ?><p><?php echo esc_html($summary); ?></p><?php endif; ?>
            <?php if ($form_type) : ?><a class="button button--sun service-hero__button" href="#service-request"><?php echo esc_html($forms[$form_type]['title']); ?></a><?php endif; ?>
        </div>
    </section>
    <section class="page-section"><div class="wrap content-layout">
        <nav class="content-toc" aria-label="<?php esc_attr_e('On this page', 'victory-era-travel'); ?>">
            <h2><?php esc_html_e('On this page', 'victory-era-travel'); ?></h2>
            <?php foreach ($sections as $section) : ?><?php if (!empty($section['title'])) : ?><a href="#<?php echo esc_attr($section['anchor']); ?>"><?php echo esc_html($section['title']); ?></a><?php endif; ?><?php endforeach; ?>
            <?php if ($form_type) : ?><a class="content-toc__cta" href="#service-request"><?php echo esc_html($forms[$form_type]['title']); ?></a><?php endif; ?>
        </nav>
        <div class="service-main">
            <?php if ($sections) : ?><article class="article-content service-sections">
                <?php foreach ($sections as $section) : $layout = $section['acf_fc_layout']; ?>
                    <section class="service-section service-section--<?php echo esc_attr($layout); ?>" id="<?php echo esc_attr($section['anchor']); ?>">
                        <?php if (!empty($section['title'])) : ?><h2><?php echo esc_html($section['title']); ?></h2><?php endif; ?>
                        <?php if (!empty($section['intro'])) : ?><p class="service-section__intro"><?php echo wp_kses($section['intro'], array('br' => array())); ?></p><?php endif; ?>

                        <?php if ($layout === 'text' && !empty($section['content'])) : ?>
                            <div class="service-text"><?php echo wp_kses_post($section['content']); ?></div>

                        <?php elseif ($layout === 'prices' && !empty($section['rows'])) : ?>
                            <div class="service-table-wrap"><table class="service-table">
                                <thead><tr><th><?php esc_html_e('Option', 'victory-era-travel'); ?></th><th><?php esc_html_e('Processing time', 'victory-era-travel'); ?></th><th><?php esc_html_e('Price', 'victory-era-travel'); ?></th><th><?php esc_html_e('Note', 'victory-era-travel'); ?></th></tr></thead>
                                <tbody><?php foreach ($section['rows'] as $row) : ?><tr><th scope="row"><?php echo esc_html($row['option']); ?></th><td><?php echo esc_html($row['time']); ?></td><td class="service-table__price"><?php echo esc_html($row['price']); ?></td><td><?php echo esc_html($row['note']); ?></td></tr><?php endforeach; ?></tbody>
                            </table></div>
                            <?php if (!empty($section['footnote'])) : ?><p class="service-table__note"><?php echo esc_html($section['footnote']); ?></p><?php endif; ?>

                        <?php elseif ($layout === 'checklist' && !empty($section['items'])) : ?>
                            <ul class="service-checklist"><?php foreach ($section['items'] as $item) : ?><li><?php echo esc_html($item['text']); ?></li><?php endforeach; ?></ul>

                        <?php elseif ($layout === 'steps' && !empty($section['steps'])) : ?>
                            <ol class="service-steps"><?php foreach ($section['steps'] as $step) : ?><li><strong><?php echo esc_html($step['title']); ?></strong><?php if (!empty($step['text'])) : ?><span><?php echo esc_html($step['text']); ?></span><?php endif; ?></li><?php endforeach; ?></ol>

                        <?php elseif ($layout === 'faq' && !empty($section['items'])) : ?>
                            <div class="service-faq"><?php foreach ($section['items'] as $item) : ?><details><summary><?php echo esc_html($item['question']); ?></summary><p><?php echo wp_kses($item['answer'], array('br' => array())); ?></p></details><?php endforeach; ?></div>

                        <?php elseif ($layout === 'hotels' && !empty($section['cities'])) : ?>
                            <?php foreach ($section['cities'] as $city) : ?>
                                <div class="hotel-city">
                                    <h3><?php echo esc_html($city['city']); ?></h3>
                                    <?php if (!empty($city['hotels'])) : ?><div class="hotel-list"><?php foreach ($city['hotels'] as $hotel) : $stars = absint($hotel['stars']); ?>
                                        <article class="hotel-card">
                                            <div class="hotel-card__image"><?php echo $hotel['image'] ? wp_get_attachment_image($hotel['image'], 'medium_large', false, array('loading' => 'lazy', 'alt' => esc_attr($hotel['name']))) : ''; ?></div>
                                            <div class="hotel-card__body">
                                                <?php if ($stars) : ?><span class="hotel-card__stars" role="img" aria-label="<?php echo esc_attr(sprintf(__('%d-star hotel', 'victory-era-travel'), $stars)); ?>"><?php echo esc_html(str_repeat('★', $stars)); ?></span><?php endif; ?>
                                                <h4><?php echo esc_html($hotel['name']); ?></h4>
                                                <?php if (!empty($hotel['address'])) : ?><p class="hotel-card__address"><?php echo vet_tour_detail_icon('location'); ?><?php echo esc_html($hotel['address']); ?></p><?php endif; ?>
                                                <?php if (!empty($hotel['description'])) : ?><p><?php echo esc_html($hotel['description']); ?></p><?php endif; ?>
                                            </div>
                                        </article>
                                    <?php endforeach; ?></div><?php endif; ?>
                                </div>
                            <?php endforeach; ?>

                        <?php elseif ($layout === 'routes' && !empty($section['routes'])) : ?>
                            <?php $has_price = array_filter(wp_list_pluck($section['routes'], 'price')); $has_note = array_filter(wp_list_pluck($section['routes'], 'note')); ?>
                            <div class="service-table-wrap"><table class="service-table">
                                <thead><tr><th><?php esc_html_e('Route', 'victory-era-travel'); ?></th><th><?php esc_html_e('Travel time', 'victory-era-travel'); ?></th><?php if ($has_price) : ?><th><?php esc_html_e('Price', 'victory-era-travel'); ?></th><?php endif; ?><?php if ($has_note) : ?><th><?php esc_html_e('Note', 'victory-era-travel'); ?></th><?php endif; ?></tr></thead>
                                <tbody><?php foreach ($section['routes'] as $route) : ?><tr><th scope="row"><?php echo esc_html($route['from']); ?> <span class="service-table__arrow" aria-label="<?php esc_attr_e('to', 'victory-era-travel'); ?>">→</span> <?php echo esc_html($route['to']); ?></th><td><?php echo esc_html($route['duration']); ?></td><?php if ($has_price) : ?><td class="service-table__price"><?php echo esc_html($route['price']); ?></td><?php endif; ?><?php if ($has_note) : ?><td><?php echo esc_html($route['note']); ?></td><?php endif; ?></tr><?php endforeach; ?></tbody>
                            </table></div>

                        <?php elseif ($layout === 'cards' && !empty($section['cards'])) : ?>
                            <div class="service-cards"><?php foreach ($section['cards'] as $card) : ?>
                                <article class="service-card-item">
                                    <?php if (!empty($card['image'])) : ?><?php echo wp_get_attachment_image($card['image'], 'medium', false, array('loading' => 'lazy', 'alt' => '')); ?><?php endif; ?>
                                    <h3><?php echo esc_html($card['title']); ?></h3>
                                    <?php if (!empty($card['meta'])) : ?><p class="service-card-item__meta"><?php echo esc_html($card['meta']); ?></p><?php endif; ?>
                                    <?php if (!empty($card['text'])) : ?><p><?php echo esc_html($card['text']); ?></p><?php endif; ?>
                                </article>
                            <?php endforeach; ?></div>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
            </article><?php endif; ?>
            <?php if ($form_type) : ?><?php get_template_part('template-parts/service-form', null, array('type' => $form_type, 'page_id' => $page_id, 'suggestions' => $suggestions)); ?><?php endif; ?>
        </div>
    </div></section>
    <?php $others = array_filter(vet_service_pages(), function ($page) use ($page_id) {
        return $page->ID !== $page_id;
    }); ?>
    <?php if ($others) : ?><section class="section service-others"><div class="wrap">
        <div class="section-head"><div><p class="eyebrow"><?php esc_html_e('More travel services', 'victory-era-travel'); ?></p><h2><?php esc_html_e('We can also help with', 'victory-era-travel'); ?></h2></div></div>
        <div class="service-others__grid"><?php foreach ($others as $other) : ?>
            <a class="service-others__item" href="<?php echo esc_url(get_permalink($other)); ?>"><img src="<?php echo esc_url(vet_service_image_url($other->ID, 'medium_large')); ?>" alt="" loading="lazy"><span><?php echo esc_html(get_the_title($other)); ?></span></a>
        <?php endforeach; ?></div>
    </div></section><?php endif; ?>
</main>
<?php get_footer(); ?>
