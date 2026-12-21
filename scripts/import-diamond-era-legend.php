<?php
/**
 * One-off import: adds the Diamond Era Legend Cruise tour (modelled on the Diamond Era Cruise
 * tour) and places it next to Diamond Era Cruise in the homepage best-seller tab, dropping the
 * tab's last tour so it keeps four.
 *
 * Run from the site root on the server, as the user that owns wp-content/uploads:
 *   php scripts/import-diamond-era-legend.php
 * Stops without changes if the tour already exists, so running it twice is safe.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('WP_USE_THEMES', false);
$_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
require dirname(__DIR__) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$slug = 'diamond-era-legend-cruise-ha-long-bay-day-tour';
$diamond_era_slug = 'diamond-era-cruise-ha-long-bay-day-tour';
$assets = ABSPATH . 'diamonderalegendcruise.com/wp-content/themes/diamonderalegendcruise.com/assets/';

if (get_page_by_path($slug, OBJECT, 'product')) {
    fwrite(STDERR, "Tour $slug already exists; nothing changed.\n");
    exit(1);
}
$diamond_era = get_page_by_path($diamond_era_slug, OBJECT, 'product');
if (!$diamond_era) {
    fwrite(STDERR, "Diamond Era Cruise tour ($diamond_era_slug) not found; nothing changed.\n");
    exit(1);
}
if (!is_dir($assets)) {
    fwrite(STDERR, "Legend images not found in $assets; pull the latest code first.\n");
    exit(1);
}

$content = <<<'HTML'
<p>Spend a full day on Ha Long Bay aboard Diamond Era Legend Cruise, the signature vessel of the Diamond Era collection. The published route includes Titop Island, a kayak or bamboo-boat visit to Luon Cave and a guided visit to Sung Sot Cave, with lunch on board and a sunset party on the return to port.</p>
<p>The Legend is described with a glass-walled pool between twin grand staircases, an open-air sundeck with an emerald cocktail bar and sun loungers, a gold-lit lounge bar in black marble and champagne brass, and a grand dining salon with a show stage and panoramic windows.</p>
<p>The cruise departs from Tuan Chau International Marina, with Hanoi transfers available on request. Children are welcome, and private events and group charters are available on request. Prices, child rates, holiday surcharges and transfer options are confirmed individually; contact us for a quote for your date.</p>
<p><em>Photos are 3D renderings of Diamond Era Legend Cruise; final finishes may vary.</em></p>
HTML;

$itinerary = <<<'HTML'
<p>This itinerary is indicative while the Legend's schedule is being finalised. The route, timings and inclusions will be confirmed with your booking.</p>
<h4>Morning – midday: Transfer, boarding and lunch</h4>
<p>Guests on a Hanoi package are collected in the morning and travel to Tuan Chau International Marina by expressway. On board, enjoy a welcome drink and a safety briefing, then lunch in the grand dining salon as the cruise passes Dog Rock, Duck Rock and Thumb Rock.</p>
<h4>Early afternoon: Titop Island</h4>
<p>Climb Titop Mountain for a panoramic view across Ha Long Bay, relax on the white-sand beach or swim. You are also welcome to stay aboard and enjoy the pool and sundeck.</p>
<h4>Afternoon: Luon Cave</h4>
<p>Explore the lagoon of Luon Cave by kayak or traditional bamboo boat.</p>
<h4>Late afternoon: Bo Hon Island and Sung Sot Cave</h4>
<p>Climb the steps of Bo Hon Island and explore Sung Sot (Surprising) Cave with your guide.</p>
<h4>Golden hour: Sunset party and return to harbour</h4>
<p>Tea, cakes and fresh fruit on the sundeck as the Legend lights up for the cruise back to port. Hanoi-package guests then return to the city by expressway.</p>
<p><em>Times and stops are indicative and may change. Confirm the current operating schedule, transfer arrangements and package details before booking.</em></p>
HTML;

$inclusions = <<<'HTML'
<p>The source itinerary mentions the following; confirm which items apply to the selected package.</p>
<ul>
    <li>Hanoi round-trip transfer by expressway when the Hanoi package is selected.</li>
    <li>Welcome drink and safety briefing on boarding.</li>
    <li>Lunch in the grand dining salon.</li>
    <li>Visits to Titop Island, Luon Cave and Sung Sot Cave, with a guide at Sung Sot Cave.</li>
    <li>Kayak or bamboo-boat activity at Luon Cave.</li>
    <li>Sunset party with tea, cakes and fresh fruit on the sundeck.</li>
    <li>Use of the on-board pool and sundeck.</li>
</ul>
HTML;

$exclusions = <<<'HTML'
<ul>
    <li>Hanoi transfers for guests choosing the Ha Long package (meet at Tuan Chau Marina).</li>
</ul>
<p><em>Child rates, holiday surcharges and any additional charges are confirmed individually; confirm them before booking.</em></p>
HTML;

$post_id = wp_insert_post(array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'post_author' => (int) $diamond_era->post_author,
    'post_title' => 'Diamond Era Legend Cruise - Ha Long Bay Day Tour',
    'post_name' => $slug,
    'post_content' => $content,
    'comment_status' => 'open',
), true);
if (is_wp_error($post_id)) {
    fwrite(STDERR, $post_id->get_error_message() . "\n");
    exit(1);
}

wp_set_object_terms($post_id, array('halong-day-cruise', 'northern-vietnam'), 'product_category');

update_field('field_665bfbf241ba6', $itinerary, $post_id); // tour_include
update_field('field_vet_tour_inclusions', $inclusions, $post_id);
update_field('field_vet_tour_exclusions', $exclusions, $post_id);
update_field('field_vet_price_type', 'range', $post_id); // price not published yet; empty min/max hides it
update_field('field_vet_cruise_stars', 5, $post_id);
update_field('field_vet_tour_details', array(
    array('icon' => 'clock', 'label' => 'Duration', 'value' => 'Full day; indicative schedule', 'show_on_card' => '1'),
    array('icon' => 'activity', 'label' => 'Tour style', 'value' => 'Luxury Tour', 'show_on_card' => '1'),
    array('icon' => 'location', 'label' => 'Destination', 'value' => 'Ha Long Bay, Viet Nam', 'show_on_card' => '1'),
    array('icon' => 'calendar', 'label' => 'Departure', 'value' => 'Tuan Chau International Marina', 'show_on_card' => '1'),
    array('icon' => 'bus', 'label' => 'Hanoi transfers', 'value' => 'Available on request with the Hanoi package', 'show_on_card' => '0'),
    array('icon' => 'utensils', 'label' => 'Meals', 'value' => 'Lunch on board; tea, cakes and fruit at sunset', 'show_on_card' => '0'),
), $post_id);

$images = array(
    'hero-day.jpg' => 'Diamond Era Legend Cruise sailing in Ha Long Bay',
    'hero-dusk.jpg' => 'Diamond Era Legend Cruise lit up at dusk',
    'pool.jpg' => 'Glass-walled pool between twin staircases',
    'sundeck-bar.jpg' => 'Emerald cocktail bar on the sundeck',
    'deck2-bar.jpg' => 'Gold and black marble lounge bar on deck 2',
    'deck1-dining.jpg' => 'Grand dining salon with cognac leather booths',
    'sundeck-lounge.jpg' => 'Sun loungers on the sundeck',
    'aerial.jpg' => 'Aerial view of the Legend among the islands',
);
$order = 0;
foreach ($images as $file => $alt) {
    $tmp = wp_tempnam($file);
    copy($assets . $file, $tmp);
    $attachment_id = media_handle_sideload(array('name' => 'diamond-era-legend-' . $file, 'tmp_name' => $tmp), $post_id, $alt);
    if (is_wp_error($attachment_id)) {
        @unlink($tmp);
        wp_delete_post($post_id, true);
        fwrite(STDERR, "$file: " . $attachment_id->get_error_message() . "\nRemoved the partially created tour #$post_id. Check that this user can write to wp-content/uploads.\n");
        exit(1);
    }
    update_post_meta($attachment_id, '_wp_attachment_image_alt', $alt);
    wp_update_post(array('ID' => $attachment_id, 'menu_order' => $order++));
    if ($file === 'hero-day.jpg') {
        set_post_thumbnail($post_id, $attachment_id);
    }
}

$placed = false;
for ($index = 0; $index < (int) get_option('options_vet_home_best_sellers'); $index++) {
    $ids = array_map('intval', (array) get_option("options_vet_home_best_sellers_{$index}_products"));
    $position = array_search((int) $diamond_era->ID, $ids, true);
    if ($position === false) {
        continue;
    }
    $removed = array_pop($ids);
    array_splice($ids, $position + 1, 0, array($post_id));
    update_option("options_vet_home_best_sellers_{$index}_products", array_map('strval', $ids));
    echo 'Best sellers, tab "' . get_option("options_vet_home_best_sellers_{$index}_label") . '": removed "' . get_the_title($removed) . '" (#' . $removed . '); now ' . implode(', ', $ids) . "\n";
    $placed = true;
}
if (!$placed) {
    echo "Diamond Era Cruise is not in any best-seller tab; best sellers unchanged.\n";
}

if (function_exists('w3tc_flush_all')) {
    w3tc_flush_all();
}
do_action('litespeed_purge_all');

echo "Created tour #$post_id: " . get_permalink($post_id) . "\n";
