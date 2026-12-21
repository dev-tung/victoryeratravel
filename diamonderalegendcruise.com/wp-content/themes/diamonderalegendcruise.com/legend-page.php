<?php
$page = del_page();
$page_titles = array('cruise' => 'The Cruise', 'itinerary' => 'The itinerary', 'policy' => 'Cancellation policy', 'contact-us' => 'Get in touch', 'book-now' => 'Reserve the Legend');
$page_images = array('cruise' => 'aerial.jpg', 'itinerary' => 'golden-hour.jpg', 'policy' => 'sundeck.jpg', 'contact-us' => 'deck2-bar.jpg', 'book-now' => 'pool.jpg');
get_header();
?>
<main id="main">
    <section class="page-hero"><img src="<?php echo esc_url(del_media($page_images[$page])); ?>" alt=""><div class="page-hero-overlay"></div><div class="wrap page-hero-content"><p class="eyebrow eyebrow-light"><span></span> DIAMOND ERA LEGEND CRUISE · HA LONG BAY</p><h1><?php echo esc_html($page_titles[$page]); ?></h1><p>The signature cruise of the Diamond Era collection.</p></div><span class="light-line" aria-hidden="true"></span></section>
    <?php if ($page === 'cruise') : ?>
        <section class="section wrap split">
            <div class="image-frame"><img src="<?php echo esc_url(del_media('hero-day.jpg')); ?>" alt="Diamond Era Legend Cruise sailing in Ha Long Bay"><div class="image-label"><strong>Legend</strong><span>THE SIGNATURE<br>OF DIAMOND ERA</span></div></div>
            <div class="split-copy"><p class="eyebrow"><span></span> THE VESSEL</p><h2>Designed to be<br><em>remembered.</em></h2><p class="lead">Sculpted lines outside, quiet luxury within.</p><p>Diamond Era Legend Cruise carries the Diamond Era name to its highest level. A sweeping white hull traced with ribbons of warm light, a sculpted canopy over the sundeck and a glass-walled pool give the ship a silhouette all its own.</p><p>Inside, black marble, champagne brass, cognac leather and soft cove lighting create spaces that feel more like a fine hotel than a day boat.</p><a class="button button-dark" href="<?php echo esc_url(del_url('book-now')); ?>">Reserve the Legend <?php echo del_arrow_icon(); ?></a></div>
        </section>
        <section class="section pale decks">
            <div class="wrap">
                <div class="section-heading centered"><p class="eyebrow"><span></span> DECK BY DECK</p><h2>Every level,<br><em>its own world.</em></h2><p>3D renderings of Diamond Era Legend Cruise. Final finishes may vary.</p></div>
                <article class="deck-row" id="deck-1">
                    <div class="deck-media"><?php echo del_gallery_item('deck1-dining.jpg', 'Grand dining salon with cognac leather booths'); ?><?php echo del_gallery_item('deck1-buffet.jpg', 'Buffet counters in the grand dining salon'); ?><?php echo del_gallery_item('deck1-stage.jpg', 'Show stage with LED screen'); ?></div>
                    <div class="deck-copy"><span class="deck-number">01</span><p class="eyebrow"><span></span> DECK 1</p><h3>The grand dining salon</h3><p>The heart of the ship: a long salon lined with panoramic windows, cognac leather booths and a generous buffet beneath a mirrored, gold-lit ceiling. A show stage with a large screen sets the scene for celebrations and private events.</p><ul><li>Buffet with live-station counters</li><li>Show stage and LED screen</li><li>Bar corner with backlit shelving</li></ul></div>
                </article>
                <article class="deck-row deck-row--reverse" id="deck-2">
                    <div class="deck-media"><?php echo del_gallery_item('deck2-bar.jpg', 'Gold and black marble lounge bar on deck 2'); ?><?php echo del_gallery_item('deck2-lounge.jpg', 'Lounge seating and dining on deck 2'); ?><?php echo del_gallery_item('deck2-windows.jpg', 'Window tables on deck 2'); ?></div>
                    <div class="deck-copy"><span class="deck-number">02</span><p class="eyebrow"><span></span> DECK 2</p><h3>Lounge, bar &amp; dining</h3><p>An intimate level for unhurried afternoons. The lounge bar pairs black marble with champagne brass and glowing ginkgo-leaf panels, while dining tables line the windows for uninterrupted views of the bay.</p><ul><li>Gold-lit lounge bar</li><li>Dining room with window tables</li><li>Access to the pool terrace</li></ul></div>
                </article>
                <article class="deck-row" id="pool">
                    <div class="deck-media"><?php echo del_gallery_item('pool.jpg', 'Glass-walled pool between twin staircases'); ?><?php echo del_gallery_item('pool-deck.jpg', 'The pool terrace at dusk'); ?><?php echo del_gallery_item('golden-hour.jpg', 'The pool glowing at sunset'); ?></div>
                    <div class="deck-copy"><span class="deck-number">03</span><p class="eyebrow"><span></span> THE POOL TERRACE</p><h3>A pool above the bay</h3><p>The Legend's signature: a glass-walled pool set between twin grand staircases, crowned by the Diamond Era emblem. By day it shines turquoise against the sea; at dusk it glows like a jewel.</p><ul><li>Glass-walled pool</li><li>Twin grand staircases</li><li>Terrace seating facing the bay</li></ul></div>
                </article>
                <article class="deck-row deck-row--reverse" id="sundeck">
                    <div class="deck-media"><?php echo del_gallery_item('sundeck-bar.jpg', 'Emerald cocktail bar on the sundeck'); ?><?php echo del_gallery_item('sundeck-lounge.jpg', 'Sun loungers beside the illuminated ring'); ?><?php echo del_gallery_item('sundeck.jpg', 'Sundeck tables under the canopy'); ?></div>
                    <div class="deck-copy"><span class="deck-number">04</span><p class="eyebrow"><span></span> SUNDECK</p><h3>Sundeck &amp; sky bar</h3><p>Beneath a sculpted white canopy with a halo of light, the sundeck brings together an emerald cocktail bar, rattan lounge seating and sun loungers, all open to the breeze and the limestone islands.</p><ul><li>Emerald cocktail bar</li><li>Sun loungers and lounge seating</li><li>Shaded canopy with halo lighting</li></ul></div>
                </article>
            </div>
        </section>
        <section class="materials"><div class="wrap">
            <div class="section-heading centered"><p class="eyebrow eyebrow-light"><span></span> THE LEGEND PALETTE</p><h2>Crafted in<br><em>rich materials.</em></h2></div>
            <div class="material-grid">
                <div><span class="swatch swatch--marble"></span><h3>Nero marble</h3><p>Black marble veined in gold on bars and counters.</p></div>
                <div><span class="swatch swatch--brass"></span><h3>Champagne brass</h3><p>Polished trims, rails and backlit shelving.</p></div>
                <div><span class="swatch swatch--leather"></span><h3>Cognac leather</h3><p>Deep booths and chairs in warm, supple tones.</p></div>
                <div><span class="swatch swatch--emerald"></span><h3>Emerald lacquer</h3><p>The fluted sky bar on the sundeck.</p></div>
            </div>
        </div></section>
        <section class="section wrap gallery">
            <div class="section-heading between"><div><p class="eyebrow"><span></span> EXPLORE ON BOARD</p><h2>A closer <em>look.</em></h2></div><p>Select an image to view it larger.</p></div>
            <div class="gallery-grid">
                <?php
                echo del_gallery_item('hero-dusk.jpg', 'Diamond Era Legend Cruise lit up at dusk');
                echo del_gallery_item('deck1-bar.jpg', 'Bar corner on deck 1');
                echo del_gallery_item('sundeck-loungers.jpg', 'Sun loungers on the sundeck');
                echo del_gallery_item('restroom.jpg', 'Marble washroom with backlit mirrors');
                echo del_gallery_item('aerial.jpg', 'Aerial view of the Legend among the islands');
                echo del_gallery_item('cruising.jpg', 'The Legend cruising Ha Long Bay');
                ?>
            </div>
        </section>
    <?php elseif ($page === 'itinerary') : ?>
        <section class="section wrap itinerary-overview">
            <div class="itinerary-intro">
                <p class="eyebrow"><span></span> THE TOUR OVERVIEW · SIGNATURE DAY CRUISE</p>
                <h2>A day worth<br><em>remembering.</em></h2>
                <p>Spend a full day on Ha Long Bay aboard the Legend, with stops at Titop Island, Luon Cave and Sung Sot Cave, lunch on board and a sunset party on the return to port.</p>
                <p class="notice">This itinerary is indicative while the Legend's schedule is being finalised. Our team will confirm the route, timings and inclusions with your booking.</p>
                <div class="overview">
                    <div><strong>Day cruise</strong><span>HA LONG BAY</span></div>
                    <div><strong>Tuan Chau</strong><span>INTERNATIONAL MARINA</span></div>
                    <div><strong>From Hanoi</strong><span>TRANSFERS ON REQUEST</span></div>
                    <div><strong>Sunset</strong><span>PARTY ON THE RETURN</span></div>
                </div>
                <a class="button button-dark" href="<?php echo esc_url(del_url('book-now')); ?>">Enquire about this tour <?php echo del_arrow_icon(); ?></a>
            </div>
        </section>
        <section class="section pale itinerary-exploring"><div class="wrap">
            <div class="section-heading"><p class="eyebrow"><span></span> START EXPLORING</p><h2>A day on <em>the bay.</em></h2></div>
            <div class="timeline">
                <article><span>PART 1</span><div><small>MORNING – MIDDAY</small><h3>Transfer, boarding &amp; lunch</h3><p>Guests on a Hanoi package are collected in the morning and travel to Tuan Chau International Marina by expressway. On board, enjoy a welcome drink and a safety briefing, then lunch in the grand dining salon as the cruise passes Dog Rock, Duck Rock and Thumb Rock.</p></div></article>
                <article><span>PART 2</span><div><small>EARLY AFTERNOON</small><h3>Discovering Titop Island</h3><p>Climb Titop Mountain for a panoramic view across Ha Long Bay, relax on the white-sand beach or swim. You are also welcome to stay aboard and enjoy the pool and sundeck.</p></div></article>
                <article><span>PART 3</span><div><small>AFTERNOON</small><h3>Luon Cave · kayak or bamboo boat</h3><p>Explore the lagoon of Luon Cave by kayak or traditional bamboo boat.</p></div></article>
                <article><span>PART 4</span><div><small>LATE AFTERNOON</small><h3>Bo Hon Island · Sung Sot Cave</h3><p>Climb the steps of Bo Hon Island and explore Sung Sot (Surprising) Cave with your guide.</p></div></article>
                <article><span>PART 5</span><div><small>GOLDEN HOUR</small><h3>Sunset party &amp; return to harbour</h3><p>Tea, cakes and fresh fruit on the sundeck as the Legend lights up for the cruise back to port. Hanoi-package guests then return to the city by expressway.</p></div></article>
            </div>
        </div></section>
        <section class="section wrap before-book">
            <div><p class="eyebrow"><span></span> BEFORE YOU BOOK</p><h2>Plan your<br><em>visit.</em></h2></div>
            <div class="before-book-details">
                <?php $prices = del_published_prices(); ?>
                <?php if ($prices) : ?>
                    <p>Prices per person for Diamond Era Legend Cruise, by transfer package. The first child aged 0–4 travels free. Holiday surcharges and availability are confirmed by our team with your booking.</p>
                    <div class="policy-list"><?php foreach ($prices as $package => $price) : ?><div><strong><?php echo esc_html(del_packages()[$package]); ?></strong><span><?php echo esc_html('Adults ' . del_format_price($price['adult'])); ?><br><?php echo esc_html('Children 5–8 ' . ($price['child'] > 0 ? del_format_price($price['child']) : 'on request')); ?><br><?php echo esc_html('Additional children 0–4 ' . ($price['infant_extra'] > 0 ? del_format_price($price['infant_extra']) : 'on request')); ?></span></div><?php endforeach; ?></div>
                <?php else : ?>
                    <p>Prices, child rates, holiday surcharges and transfer options for Diamond Era Legend Cruise are confirmed individually by our team. Leave your details and preferred date and we will prepare a tailored quote.</p>
                <?php endif; ?>
                <ul><li>Children are welcome; tell us their ages when you enquire.</li><li>Choose a Ha Long package (meet at Tuan Chau Marina) or a Hanoi package with transfers.</li><li>Private events and group charters are available on request.</li></ul>
                <a class="text-link" href="<?php echo esc_url(del_url('book-now')); ?>">Leave your details for tour advice <?php echo del_arrow_icon(); ?></a>
            </div>
        </section>
    <?php elseif ($page === 'policy') : ?>
        <section class="section wrap narrow"><p class="eyebrow"><span></span> BEFORE YOU TRAVEL</p><h2>Cancellation <em>policy.</em></h2>
            <p>Across the Diamond Era collection, the following free cancellation periods are published. Please confirm with our team that they apply to your Diamond Era Legend Cruise booking:</p>
            <div class="policy-list"><div><strong>1–4 guests</strong><span>24 hours before departure</span></div><div><strong>5–8 guests</strong><span>3 days before departure</span></div><div><strong>9–20 guests</strong><span>7 days before departure</span></div><div><strong>21 guests or more</strong><span>14 days before departure</span></div><div><strong>Charter groups</strong><span>30 days before departure</span></div></div>
            <p>Your confirmation will include the cancellation and refund terms for your booking.</p><a class="button button-dark" href="<?php echo esc_url(del_url('contact-us')); ?>">Contact our team <?php echo del_arrow_icon(); ?></a></section>
    <?php elseif ($page === 'contact-us') : ?>
        <section class="section wrap contact-layout"><div><p class="eyebrow"><span></span> WE'RE HERE TO HELP</p><h2>Let's plan something <em>legendary.</em></h2><p>Questions about the Legend, your itinerary, a celebration or a group charter? Get in touch with our team.</p><a class="button button-dark" href="<?php echo esc_url(del_url('book-now')); ?>">Send an enquiry <?php echo del_arrow_icon(); ?></a></div><div class="contact-card"><h3>Contact details</h3><p><strong>Head office</strong><br>No 19 Nguyen The Ruc Street, Bo De Ward, Ha Noi</p><p><strong>Hotline</strong><br><a href="tel:+84824352222">+84 824 352 222</a></p><p><strong>Email</strong><br><a href="mailto:info@diamonderacruise.com">info@diamonderacruise.com</a></p><div class="contact-links"><a href="https://wa.me/84824352222">WhatsApp <?php echo del_arrow_icon(); ?></a><a href="https://zalo.me/84824352222">Zalo <?php echo del_arrow_icon(); ?></a></div></div></section>
    <?php else : ?>
        <section class="section wrap booking-layout" id="booking"><div><p class="eyebrow"><span></span> YOUR LEGEND STARTS HERE</p><h2>Let's make it <em>exceptional.</em></h2><p>Tell us about your plans and our team will contact you to confirm availability, pricing and payment arrangements. This form is an enquiry, not an instant booking.</p><?php if (del_before_first_departure()) : ?><p class="notice departure-notice"><?php echo esc_html('Now taking bookings for departures from ' . date('F j, Y', strtotime(del_first_departure())) . '.'); ?></p><?php endif; ?><div class="booking-contact"><span>Prefer to speak with us?</span><a href="tel:+84824352222">+84 824 352 222</a><a href="mailto:info@diamonderacruise.com">info@diamonderacruise.com</a></div></div>
            <form class="booking-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate>
                <h3>Booking enquiry</h3>
                <?php
                $status = isset($_GET['booking']) && is_string($_GET['booking']) ? sanitize_key(wp_unslash($_GET['booking'])) : '';
                $messages = del_booking_messages();
                if ($status === 'invalid') {
                    $field_labels = del_booking_field_labels();
                    $invalid_fields = isset($_GET['fields']) && is_string($_GET['fields']) ? array_intersect_key($field_labels, array_flip(explode(',', sanitize_text_field(wp_unslash($_GET['fields']))))) : array();
                    $messages['invalid'] = $invalid_fields ? 'Please check the following details and try again: ' . implode(', ', $invalid_fields) . '.' : 'Please check all required details and try again.';
                }
                if (isset($messages[$status])) : ?><p class="form-status <?php echo $status === 'sent' ? 'form-status--success' : 'form-status--error'; ?>" role="status"><?php echo esc_html($messages[$status]); ?></p><?php endif; ?>
                <input type="hidden" name="action" value="del_booking">
                <?php wp_nonce_field('del_booking', 'del_nonce'); ?>
                <div class="form-grid">
                    <p class="form-full form-cruise"><span>Your cruise</span><strong>Diamond Era Legend Cruise</strong></p>
                    <label>First name <input type="text" name="first_name" autocomplete="given-name" maxlength="120" required></label>
                    <label>Last name <input type="text" name="last_name" autocomplete="family-name" maxlength="120" required></label>
                    <label>Email <input type="email" name="email" autocomplete="email" maxlength="254" required></label>
                    <label>Phone number <input type="tel" name="phone" autocomplete="tel" maxlength="50" required></label>
                    <?php $before_first_departure = del_before_first_departure(); ?>
                    <label<?php echo $before_first_departure ? ' class="form-full"' : ''; ?>>Country of residence <input type="text" name="country" autocomplete="country-name" maxlength="120" required></label>
                    <?php // Before the first departure the picker allows every date (data-min instead of min) so an earlier choice can be announced in site.js. ?>
                    <label<?php echo $before_first_departure ? ' class="form-full"' : ''; ?>><?php if ($before_first_departure) : ?><span>Departure date <span class="field-hint"><?php echo esc_html('(Departures from ' . date('F j, Y', strtotime(del_first_departure())) . ')'); ?></span></span><?php else : ?>Departure date<?php endif; ?> <input type="date" name="date" <?php echo $before_first_departure ? 'data-min="' . esc_attr(del_first_departure()) . '" data-min-message="' . esc_attr(del_first_departure_message()) . '"' : 'min="' . esc_attr(current_time('Y-m-d')) . '"'; ?> required></label>
                    <div class="form-full guest-counts">
                        <label>Adults (age 9+) <input type="number" name="adults" min="1" max="130" value="2" required></label>
                        <label>Children aged 5–8 <input type="number" name="children" min="0" max="130" value="0" required></label>
                        <label>Children aged 0–4 <input type="number" name="infants" min="0" max="130" value="0" required></label>
                    </div>
                    <label class="form-full">Transfer preference <select name="package" required><?php foreach (del_packages() as $package_id => $package_name) : ?><option value="<?php echo esc_attr($package_id); ?>"><?php echo esc_html($package_name); ?></option><?php endforeach; ?></select></label>
                    <label class="form-full">Pickup address <input type="text" name="pickup" autocomplete="street-address" maxlength="300" placeholder="e.g. Hotel X, 94 Ma May, Hoan Kiem, Ha Noi"></label>
                    <label class="form-full">Other requests <textarea name="message" rows="4" maxlength="2000" placeholder="Celebrations, dietary needs, private events…"></textarea></label>
                    <label class="honeypot" aria-hidden="true">Leave this field empty <input name="del_hp" type="text" tabindex="-1" autocomplete="off"></label>
                </div>
                <button class="button button-gold" type="submit">Send booking enquiry <?php echo del_arrow_icon(); ?></button><p class="form-note">Your details will be used to respond to your enquiry. Payment is arranged separately after confirmation.</p>
            </form>
        </section>
    <?php endif; ?>
    <?php if ($page !== 'book-now') : ?>
    <section class="cta section"><div class="wrap"><p class="eyebrow eyebrow-light"><span></span> YOUR LEGEND AWAITS</p><h2>Ready to write<br><em>your own legend?</em></h2><p>Tell us your date and our team will plan an exceptional day on Ha Long Bay.</p><a class="button button-gold" href="<?php echo esc_url(del_url('book-now')); ?>">Reserve the Legend <span><?php echo del_arrow_icon(); ?></span></a></div></section>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
