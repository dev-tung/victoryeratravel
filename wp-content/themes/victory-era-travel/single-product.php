<?php
get_header();
while (have_posts()) :
    the_post();
    $post_id = get_the_ID();
    $price = vet_price_display($post_id);
    $booking_url = add_query_arg('product_id', $post_id, vet_page_url('booking-form', 29));
    $slides = vet_field('slide', $post_id);
    $details = vet_field('vet_tour_details', $post_id);
    $rooms = vet_field('vet_room_types', $post_id);
    $rooms = is_array($rooms) ? array_filter($rooms, function ($room) {
        return !empty($room['name']);
    }) : array();
    $include = vet_field('tour_include', $post_id);
    $inclusions = vet_field('vet_tour_inclusions', $post_id);
    $exclusions = vet_field('vet_tour_exclusions', $post_id);
    $map = vet_field('tour_map', $post_id);
    $detail_rows = is_array($details)
        ? array_filter($details, function ($detail) {
            return !empty($detail['label']) && !empty($detail['value']);
        })
        : array();
    $icon_details = array_filter($detail_rows, function ($detail) {
        return !empty($detail['icon']);
    });
    $plain_details = array_filter($detail_rows, function ($detail) {
        return empty($detail['icon']);
    });
    $booking_facts = array_slice(array_filter($detail_rows, function ($detail) {
        return !empty($detail['show_on_card']);
    }), 0, 3);
    $images = array();
    if (has_post_thumbnail($post_id)) {
        $images[] = get_the_post_thumbnail_url($post_id, 'large');
    }
    if (is_array($slides)) {
        foreach ($slides as $slide) {
            if (!empty($slide['img'])) {
                $images[] = $slide['img'];
            }
        }
    }
    if (count($images) < 2) {
        $attachments = get_children(array(
            'post_parent' => $post_id,
            'post_type' => 'attachment',
            'post_mime_type' => 'image',
            'post_status' => 'inherit',
            'numberposts' => -1,
            'orderby' => 'menu_order ID',
            'order' => 'ASC',
        ));
        foreach ($attachments as $attachment) {
            $attachment_image = wp_get_attachment_image_url($attachment->ID, 'large');
            if ($attachment_image) {
                $images[] = $attachment_image;
            }
        }
    }
    $images = array_values(array_unique(array_filter($images)));
    if (!$images) {
        $images[] = vet_image_url($post_id);
    }
    ?>
    <main>
        <section class="product-title-band"><div class="wrap">
            <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><a href="<?php echo esc_url(get_post_type_archive_link('product')); ?>"><?php esc_html_e('Tours & Cruises', 'victory-era-travel'); ?></a><span>/</span><span><?php the_title(); ?></span></nav>
            <p class="eyebrow"><?php esc_html_e('Discover Vietnam', 'victory-era-travel'); ?></p><h1><?php the_title(); ?></h1><?php vet_cruise_rating($post_id); ?>
        </div></section>
        <div class="tour-detail-wrapper">
            <div class="tour-detail-left">
                <figure class="product-gallery"><div class="gallery-container"><div class="gallery-main"><img class="gallery-image" id="gallery-image" src="<?php echo esc_url($images[0]); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                    <?php if (count($images) > 1) : ?><button class="gallery-arrow gallery-arrow--previous" type="button" id="gallery-prev" aria-label="<?php esc_attr_e('Previous photo', 'victory-era-travel'); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg></button><button class="gallery-arrow gallery-arrow--next" type="button" id="gallery-next" aria-label="<?php esc_attr_e('Next photo', 'victory-era-travel'); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></button><?php endif; ?>
                </div>
                <?php if (count($images) > 1) : ?><div class="gallery-thumbnails" id="gallery-thumbs"><?php foreach ($images as $index => $image) : ?><button class="gallery-thumbnail<?php echo $index === 0 ? ' is-active' : ''; ?>" type="button" aria-label="<?php echo esc_attr(sprintf(__('Show photo %d', 'victory-era-travel'), $index + 1)); ?>"><img src="<?php echo esc_url($image); ?>" alt=""></button><?php endforeach; ?></div><?php endif; ?>
                </div></figure>
                <div class="product-tabs-shell"><ul class="product-tabs"><li><a href="#overview"><?php esc_html_e('Overview', 'victory-era-travel'); ?></a></li><?php if ($include) : ?><li><a href="#itinerary"><?php esc_html_e('Itinerary', 'victory-era-travel'); ?></a></li><?php endif; ?><?php if ($inclusions) : ?><li><a href="#tour-inclusions"><?php esc_html_e('Inclusions', 'victory-era-travel'); ?></a></li><?php endif; ?><?php if ($exclusions) : ?><li><a href="#tour-exclusions"><?php esc_html_e('Exclusions', 'victory-era-travel'); ?></a></li><?php endif; ?><?php if ($map) : ?><li><a href="#includes"><?php esc_html_e('Map & details', 'victory-era-travel'); ?></a></li><?php endif; ?><?php if ($rooms) : ?><li><a href="#rooms"><?php esc_html_e('Accommodation', 'victory-era-travel'); ?></a></li><?php endif; ?></ul></div>
                <section class="product-section" id="overview"><div class="article-content"><h2><?php esc_html_e('Tour information', 'victory-era-travel'); ?></h2>
                    <?php if ($detail_rows) : ?><div class="product-facts-section product-facts-section--overview">
                        <?php if ($icon_details) : ?><dl class="product-facts product-facts--icons product-facts--acf-icons"><?php foreach ($icon_details as $detail) : ?><div><dt><?php echo vet_tour_detail_icon($detail['icon']); ?><?php echo esc_html($detail['label']); ?></dt><dd><?php echo esc_html($detail['value']); ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
                        <?php if ($plain_details) : ?><dl class="product-facts product-facts--plain<?php echo $icon_details ? ' product-facts--plain-after-icons' : ''; ?>"><?php foreach ($plain_details as $detail) : ?><div><dt><?php echo esc_html($detail['label']); ?></dt><dd><?php echo esc_html($detail['value']); ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
                    </div><?php endif; ?>
                    <?php the_content(); ?>
                </div></section>
                <?php if ($include) : ?><section class="product-section product-section--pale" id="itinerary"><div class="article-content"><h2><?php esc_html_e('Itinerary', 'victory-era-travel'); ?></h2><?php echo wp_kses_post($include); ?></div></section><?php endif; ?>
                <?php if ($inclusions || $exclusions) : ?><section class="product-section product-section--pale product-service-details"><div class="article-content">
                    <?php if ($inclusions) : ?><section id="tour-inclusions"><h2><?php esc_html_e('Inclusions', 'victory-era-travel'); ?></h2><?php echo wp_kses_post($inclusions); ?></section><?php endif; ?>
                    <?php if ($exclusions) : ?><section id="tour-exclusions"><h2><?php esc_html_e('Exclusions', 'victory-era-travel'); ?></h2><?php echo wp_kses_post($exclusions); ?></section><?php endif; ?>
                </div></section><?php endif; ?>
                <?php if ($map) : ?><section class="product-section" id="includes"><div class="article-content"><h2><?php esc_html_e('Map & details', 'victory-era-travel'); ?></h2><?php echo wp_kses_post($map); ?></div></section><?php endif; ?>
                <?php if ($rooms) : ?><section class="product-section product-section--pale" id="rooms"><div class="article-content"><h2><?php esc_html_e('Accommodation', 'victory-era-travel'); ?></h2></div><div class="cabin-list">
                    <?php foreach ($rooms as $room) : $room_image = is_array($room['image']) ? ($room['image']['url'] ?? '') : $room['image']; ?>
                        <article class="cabin-card<?php echo $room_image ? '' : ' cabin-card--no-image'; ?>">
                            <?php if ($room_image) : ?><img src="<?php echo esc_url($room_image); ?>" alt="<?php echo esc_attr($room['name']); ?>" loading="lazy"><?php endif; ?>
                            <div class="cabin-body"><h3><?php echo esc_html($room['name']); ?></h3>
                                <div class="cabin-meta"><?php foreach (array('capacity' => array(__('Guests', 'victory-era-travel'), 'users'), 'area' => array(__('Area', 'victory-era-travel'), 'area'), 'bed_type' => array(__('Bed type', 'victory-era-travel'), 'bed')) as $key => $meta) : if (!empty($room[$key])) : ?><div class="detail-fact"><?php echo vet_tour_detail_icon($meta[1]); ?><small><?php echo esc_html($meta[0]); ?></small><strong><?php echo esc_html($room[$key]); ?></strong></div><?php endif; endforeach; ?></div>
                                <?php if (!empty($room['amenities'])) : ?><ul class="cabin-amenities"><?php foreach (preg_split('/[\r\n,]+/', $room['amenities']) as $amenity) : if (trim($amenity) !== '') : ?><li><?php echo esc_html(trim($amenity)); ?></li><?php endif; endforeach; ?></ul><?php endif; ?>
                                <?php if (!empty($room['public_source_highlights'])) : ?>
                                    <div class="cabin-source-highlights">
                                        <ul class="cabin-amenities"><?php foreach (preg_split('/[\r\n]+/', $room['public_source_highlights']) as $highlight) : if (trim($highlight) !== '') : ?><li><?php echo esc_html(trim($highlight)); ?></li><?php endif; endforeach; ?></ul>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($room['description'])) : ?><p><?php echo nl2br(esc_html($room['description'])); ?></p><?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div></section><?php endif; ?>
            </div>
            <aside class="tour-detail-right"><div class="booking-card"><h2><?php esc_html_e('Ask about this tour', 'victory-era-travel'); ?></h2>
                <?php if ($price !== '' && $price !== null) : ?><div class="booking-price-section"><p class="price-label"><?php esc_html_e('Price / person', 'victory-era-travel'); ?></p><p class="price"><?php echo esc_html($price); ?></p><p class="price-note"><?php esc_html_e('Final price confirmed at booking', 'victory-era-travel'); ?></p></div><?php endif; ?>
                <?php if ($booking_facts) : ?><div class="booking-facts"><?php foreach ($booking_facts as $fact) : ?><div class="detail-fact"><?php echo vet_tour_detail_icon(isset($fact['icon']) ? $fact['icon'] : ''); ?><small><?php echo esc_html($fact['label']); ?></small><strong><?php echo esc_html($fact['value']); ?></strong></div><?php endforeach; ?></div><?php endif; ?>
                <a class="button button--sun" href="<?php echo esc_url($booking_url); ?>"><?php esc_html_e('Request information', 'victory-era-travel'); ?></a>
                <a class="button-link" href="tel:+840835261999">Call +84 835 261 999</a>
                <div class="booking-trust"><p class="trust-badge"><span class="badge-label"><?php esc_html_e('Need help?', 'victory-era-travel'); ?></span>Mon–Sun · 8:00 – 21:00</p></div>
            </div></aside>
        </div>
    </main>
    <?php
endwhile;
get_footer();
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var image = document.getElementById('gallery-image');
    var thumbs = Array.prototype.slice.call(document.querySelectorAll('.gallery-thumbnail'));
    if (!image || !thumbs.length) return;
    var current = 0;
    function show(index) {
        current = (index + thumbs.length) % thumbs.length;
        image.src = thumbs[current].querySelector('img').src;
        thumbs.forEach(function (thumb, i) { thumb.classList.toggle('is-active', i === current); });
        thumbs[current].scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'smooth' });
    }
    thumbs.forEach(function (thumb, index) { thumb.addEventListener('click', function () { show(index); }); });
    var previous = document.getElementById('gallery-prev');
    var next = document.getElementById('gallery-next');
    if (previous) previous.addEventListener('click', function () { show(current - 1); });
    if (next) next.addEventListener('click', function () { show(current + 1); });
});
</script>
