<?php
$page = dec_page();
$page_titles = array('itinerary' => 'The itinerary', 'cruise' => 'Diamond Era Cruise', 'legend-cruise' => 'Diamond Era Legend Cruise', 'policy' => 'Cancellation policy', 'contact-us' => 'Get in touch', 'book-now' => 'Plan your journey');
get_header();
?>
<main id="main">
    <section class="page-hero"><img src="<?php echo esc_url(dec_media($page === 'legend-cruise' ? 'bay-illustration.svg' : (in_array($page, array('cruise', 'itinerary'), true) ? 'cruise.jpg' : 'bay.jpg'))); ?>" alt=""><div class="page-hero-overlay"></div><div class="wrap page-hero-content"><p class="eyebrow eyebrow-light"><span></span> DIAMOND ERA CRUISE · HA LONG BAY</p><h1><?php echo esc_html($page_titles[$page]); ?></h1><p>A beautiful day on the water begins here.</p></div></section>
    <?php if ($page === 'itinerary') : ?>
        <section class="section wrap itinerary-overview">
            <div class="itinerary-intro">
                <p class="eyebrow"><span></span> THE TOUR OVERVIEW · LUXURY DAY CRUISE</p>
                <h2>A day worth<br><em>remembering.</em></h2>
                <p>Spend a full day exploring Ha Long Bay by cruise, with stops at Titop Island, Luon Cave and Sung Sot Cave, lunch on board and afternoon tea on the return to port.</p>
                <div class="overview">
                    <div><strong>Daily</strong><span>DEPARTURES</span></div>
                    <div><strong>8:00 AM</strong><span>DEPARTURE</span></div>
                    <div><strong>Hanoi</strong><span>PICK-UP 7:45–8:30 AM</span></div>
                    <div><strong>9:00 PM</strong><span>EST. HANOI RETURN</span></div>
                    <div><strong>All-in-one</strong><span>TOUR SERVICES</span></div>
                    <div><strong>$43 / $54</strong><span>USD · PRICES SHOWN ON SOURCE</span></div>
                </div>
                <a class="button button-dark" href="<?php echo esc_url(dec_booking_for_ship('diamond')); ?>">Enquire about this tour <?php echo dec_arrow_icon(); ?></a>
                <p class="form-note">The source page displays both $43 and $54. Confirm the current fare and package details with the cruise team.</p>
            </div>
        </section>
        <section class="section pale">
            <div class="wrap tour-highlights">
                <div><p class="eyebrow"><span></span> HIGHLIGHT</p><h2>Memorable stops<br><em>on the journey.</em></h2></div>
                <ul class="highlight-list">
                    <li>The source describes Diamond Era Cruise as carrying more than 100 guests; confirm the vessel's current capacity with the operator.</li>
                    <li>Enjoy a Ha Long Bay day trip aboard a luxury cruise with family and friends.</li>
                    <li>Pass scenic spots including Surprising Cave, Luon Cave and other limestone formations.</li>
                    <li>Visit Titop Island, its sandy beach and the mountain viewpoint.</li>
                    <li>Relax on the white-sand beach, swim or stay aboard the boat.</li>
                    <li>Take photos while sailing through Ha Long Bay.</li>
                </ul>
                <img src="<?php echo esc_url(dec_media('itinerary-highlight.jpg')); ?>" alt="Diamond Era Cruise sailing through Ha Long Bay" loading="lazy">
            </div>
        </section>
        <section class="section wrap before-book">
            <div><p class="eyebrow"><span></span> BEFORE YOU BOOK</p><h2>Plan your<br><em>visit.</em></h2></div>
            <div class="before-book-details">
                <p><strong>CHILD POLICY:</strong></p>
                <ul>
                    <li>Free for the first child aged 0–4 when sharing services with parents; a second child is listed at 550,000 VND.</li>
                    <li>Ages 5–8: 75% of the adult rate.</li>
                    <li>Ages 9 and above: adult rate.</li>
                    <li>Child age is calculated by birth year, regardless of month or day.</li>
                </ul>
                <p><strong>HOLIDAY SURCHARGE:</strong></p>
                <ul><li>Source-listed supplement: 200,000 VND per person on 1 January, 17–19 February 2026 and 2 September 2026, payable directly on site. These listed 2026 dates have passed; confirm the current surcharge before booking.</li></ul>
                <a class="text-link" href="<?php echo esc_url(dec_url('book-now')); ?>">Leave your details for tour advice <?php echo dec_arrow_icon(); ?></a>
            </div>
        </section>
        <section class="section wrap itinerary-exploring">
            <div class="section-heading"><p class="eyebrow"><span></span> START EXPLORING</p><h2>A day on <em>the bay.</em></h2></div>
            <div class="timeline">
                <article><span>PART 1</span><div><small>8:00 AM – 1:00 PM</small><h3>Hotel pick-up, boarding &amp; lunch</h3><p>Pick-up from Hanoi Old Quarter hotels runs from 7:45–8:30 AM. Guests staying outside the Old Quarter meet at Hanoi Opera House at 8:30 AM. Pick-up timing may vary with traffic and weekend walking-street restrictions. Stop for a short rest around 10:00–10:20 AM to use the facilities or get a snack, then board at Tuan Chau Marina between 11:20 AM and 12:30 PM for a welcome drink and the captain's cruise briefing. Lunch is served from about 12:00–1:15 PM while sailing past Dog Rock, Duck Rock and Thumb Rock. The buffet features seafood, Vietnamese and Western dishes; a vegetarian option is also listed.</p></div></article>
                <article><span>PART 2</span><div><small>1:30 PM – 2:15 PM</small><h3>Discovering Titop Island</h3><p>Climb halfway up Titop Mountain for a panoramic view across Ha Long Bay, relax on the white-sand beach or swim. Guests may also stay on the boat and enjoy the scenery.</p></div></article>
                <article><span>PART 3</span><div><small>2:30 PM – 3:15 PM</small><h3>Luon Cave · kayak or bamboo boat</h3><p>Visit Luon Cave and explore its beautiful lagoon by kayak or traditional bamboo boat.</p></div></article>
                <article><span>PART 4</span><div><small>3:30 PM – 4:30 PM</small><h3>Bo Hon Island · Sung Sot Cave</h3><p>Stop at Bo Hon Island, climb the steps and explore Sung Sot (Surprising) Cave with your guide. There is time for sightseeing and photos.</p></div></article>
                <article><span>PART 5</span><div><small>4:30 PM – 6:00 PM · HANOI ARRIVAL AROUND 9:00–9:30 PM</small><h3>Afternoon tea &amp; cruise back to harbor</h3><p>Enjoy the sunset party with tea, juice, cakes and fresh fruit as the cruise returns to port around 5:45–6:00 PM. Hanoi-package guests then travel back by expressway, arriving in Hanoi's Old Quarter around 9:00–9:30 PM.</p></div></article>
            </div>
        </section>
        <section class="section pale">
            <div class="wrap inclusions">
                <div><p class="eyebrow"><span></span> TOUR DETAILS</p><h2>What's <em>included.</em></h2><p>Services and rates may vary by package. Please confirm availability, current prices, schedules and charges with our team before booking.</p><a class="text-link" href="<?php echo esc_url(dec_url('book-now')); ?>">Ask our team <?php echo dec_arrow_icon(); ?></a></div>
                <div><h3>Included</h3><ul><li>Round-trip transfers to and from the meeting point with the Hanoi package</li><li>Buffet lunch with seafood, Vietnamese dishes and a vegetarian option</li><li>Sightseeing tickets for Sung Sot Cave and Titop Island</li><li>Kayaking or bamboo boat activity</li><li>Professional English-speaking tour guide</li><li>Welcome tea, bottled drinking water on the bus and sunset party with tea, juice, cakes and fresh fruit</li><li>On-board facilities: large sundeck, music, Jacuzzi, Wi-Fi and life jackets</li></ul></div>
                <div><h3>Not included</h3><ul><li>Pick-up and drop-off service with the Ha Long package</li><li>Beverages</li><li>Personal expenses</li><li>Tips and gratuities</li></ul></div>
            </div>
        </section>
    <?php elseif ($page === 'cruise') : ?>
        <section class="section wrap split"><div class="image-frame"><img src="<?php echo esc_url(dec_media('hero.jpg')); ?>" alt="Diamond Era Cruise sailing in Ha Long Bay"></div><div class="split-copy"><p class="eyebrow"><span></span> THE VESSEL</p><h2>Welcome to<br><em>Diamond Era.</em></h2><p class="lead">Modern comfort, timeless scenery.</p><p>Launched in December 2025, Diamond Era Cruise brings together contemporary design, warm wooden interiors and generous views over Ha Long Bay.</p><p>Across three decks, guests can enjoy two restaurants, a covered sundeck and a Jacuzzi, with a dedicated team on hand throughout the journey.</p><a class="button button-dark" href="<?php echo esc_url(dec_url('itinerary')); ?>">View the itinerary <?php echo dec_arrow_icon(); ?></a></div></section>
        <section class="facts"><div class="wrap facts-inner"><div><p class="eyebrow eyebrow-light"><span></span> THE FACTSHEET</p><h2>Designed for<br><em>the journey.</em></h2></div><div class="facts-grid"><div><strong>39.45m</strong><span>LENGTH</span></div><div><strong>9.29m</strong><span>WIDTH</span></div><div><strong>3</strong><span>DECKS</span></div><div><strong>1</strong><span>JACUZZI</span></div></div></div></section>
        <section class="section wrap gallery"><div class="section-heading"><p class="eyebrow"><span></span> EXPLORE ON BOARD</p><h2>A closer <em>look.</em></h2></div><div class="gallery-grid"><a href="<?php echo esc_url(dec_media('cruise.jpg')); ?>"><img src="<?php echo esc_url(dec_media('cruise.jpg')); ?>" alt="Diamond Era Cruise" loading="lazy"></a><a href="<?php echo esc_url(dec_media('deck.jpg')); ?>"><img src="<?php echo esc_url(dec_media('deck.jpg')); ?>" alt="Cruise dining room" loading="lazy"></a><a href="<?php echo esc_url(dec_media('pool.jpg')); ?>"><img src="<?php echo esc_url(dec_media('pool.jpg')); ?>" alt="Guests on the cruise deck" loading="lazy"></a><a href="<?php echo esc_url(dec_media('gallery-4.jpg')); ?>"><img src="<?php echo esc_url(dec_media('gallery-4.jpg')); ?>" alt="Diamond Era Cruise seen from above" loading="lazy"></a></div></section>
    <?php elseif ($page === 'legend-cruise') : ?>
        <section class="section wrap split"><div class="image-frame legend-image"><img src="<?php echo esc_url(dec_media('bay-illustration.svg')); ?>" alt="Illustration of Ha Long Bay"><span>ILLUSTRATION · SHIP PHOTOGRAPH COMING SOON</span></div><div class="split-copy"><p class="eyebrow"><span></span> THE DIAMOND ERA COLLECTION</p><h2>Introducing<br><em>Diamond Era Legend.</em></h2><p class="lead">Another way to discover Ha Long Bay.</p><p>Diamond Era Legend Cruise is part of the Diamond Era collection. Photographs, facilities, itineraries and pricing for this vessel are being prepared and will be shared when available.</p><p>Contact our team for the latest information and to discuss your plans.</p><a class="button button-dark" href="<?php echo esc_url(dec_booking_for_ship('legend')); ?>">Enquire about Legend <?php echo dec_arrow_icon(); ?></a></div></section>
        <section class="section pale"><div class="wrap narrow"><p class="eyebrow"><span></span> THE JOURNEY</p><h2>Itinerary <em>coming soon.</em></h2><p>The route, departure schedule and included services have not yet been published for Diamond Era Legend Cruise. Please contact our team for the latest details.</p><a class="text-link" href="<?php echo esc_url(dec_booking_for_ship('legend')); ?>">Ask about this cruise <?php echo dec_arrow_icon(); ?></a></div></section>
    <?php elseif ($page === 'policy') : ?>
        <section class="section wrap narrow"><p class="eyebrow"><span></span> BEFORE YOU TRAVEL</p><h2>Cancellation <em>policy.</em></h2>
        <?php if (dec_ship_visible('diamond')) : ?><p>For Diamond Era Cruise, the following free cancellation periods are listed on our original website:</p><div class="policy-list"><div><strong>1–4 guests</strong><span>24 hours before departure</span></div><div><strong>5–8 guests</strong><span>3 days before departure</span></div><div><strong>9–20 guests</strong><span>7 days before departure</span></div><div><strong>21 guests or more</strong><span>14 days before departure</span></div><div><strong>Charter groups</strong><span>30 days before departure</span></div></div><?php endif; ?>
        <p>Please contact us to confirm the cancellation and refund terms for your selected cruise and booking.</p><a class="button button-dark" href="<?php echo esc_url(dec_url('contact-us')); ?>">Contact our team <?php echo dec_arrow_icon(); ?></a></section>
    <?php elseif ($page === 'contact-us') : ?>
        <section class="section wrap contact-layout"><div><p class="eyebrow"><span></span> WE'RE HERE TO HELP</p><h2>Let's plan something <em>special.</em></h2><p>Questions about the cruise, your itinerary or a group booking? Get in touch with our team.</p><a class="button button-dark" href="<?php echo esc_url(dec_url('book-now')); ?>">Send an enquiry <?php echo dec_arrow_icon(); ?></a></div>        <div class="contact-card"><h3>Contact details</h3><p><strong>Head office</strong><br>No 19 Nguyen The Ruc Street, Bo De Ward, Ha Noi</p><p><strong>Hotline</strong><br><a href="tel:+84824352222">+84 824 352 222</a></p><p><strong>Email</strong><br><a href="mailto:info@diamonderacruise.com">info@diamonderacruise.com</a></p><div class="contact-links"><a href="https://wa.me/84824352222">WhatsApp <?php echo dec_arrow_icon(); ?></a><a href="https://zalo.me/84824352222">Zalo <?php echo dec_arrow_icon(); ?></a></div></div></section>
    <?php else : $payable = dec_payable_prices(); ?>
        <section class="section wrap booking-layout" id="booking"><div><p class="eyebrow"><span></span> YOUR JOURNEY STARTS HERE</p><h2>Let's make it <em>memorable.</em></h2><?php if ($payable) : ?><p>Choose your cruise, date and guests to see the total, then pay securely online by card, ATM or e-wallet. Our team will email you to confirm once payment is received.</p><?php else : ?><p>Tell us about your plans and our team will contact you to confirm availability, pricing and payment arrangements. This form is an enquiry, not an instant booking.</p><?php endif; ?><div class="booking-contact"><span>Prefer to speak with us?</span><a href="tel:+84824352222">+84 824 352 222</a><a href="mailto:info@diamonderacruise.com">info@diamonderacruise.com</a></div></div>
            <form class="booking-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate<?php if ($payable) : ?> data-prices="<?php echo esc_attr(wp_json_encode($payable)); ?>" data-price-format="<?php echo esc_attr(wp_json_encode(dec_price_format())); ?>"<?php endif; ?>>
                <h3><?php echo $payable ? 'Book your cruise' : 'Booking enquiry'; ?></h3>
                <?php
                $status = isset($_GET['booking']) && is_string($_GET['booking']) ? sanitize_key(wp_unslash($_GET['booking'])) : '';
                $messages = dec_booking_messages();
                if ($status === 'invalid') {
                    $field_labels = dec_booking_field_labels();
                    $invalid_fields = isset($_GET['fields']) && is_string($_GET['fields']) ? array_intersect_key($field_labels, array_flip(explode(',', sanitize_text_field(wp_unslash($_GET['fields']))))) : array();
                    $messages['invalid'] = $invalid_fields ? 'Please check the following details and try again: ' . implode(', ', $invalid_fields) . '.' : 'Please check all required details and try again.';
                }
                if (isset($messages[$status])) : ?><p class="form-status <?php echo $status === 'sent' ? 'form-status--success' : 'form-status--error'; ?>" role="status"><?php echo esc_html($messages[$status]); ?></p><?php endif; ?>
                <input type="hidden" name="action" value="dec_booking">
                <?php wp_nonce_field('dec_booking', 'dec_nonce'); ?>
                <div class="form-grid">
                    <?php
                    $visible_ships = dec_visible_ships();
                    $requested_ship = isset($_GET['ship']) && is_string($_GET['ship']) ? sanitize_key(wp_unslash($_GET['ship'])) : '';
                    $selected_ship = isset($visible_ships[$requested_ship]) ? $requested_ship : key($visible_ships);
                    ?>
                    <label class="form-full">Choose your cruise <select name="ship" required><?php foreach ($visible_ships as $ship_id => $ship) : ?><option value="<?php echo esc_attr($ship_id); ?>" <?php selected($selected_ship, $ship_id); ?>><?php echo esc_html($ship['name']); ?></option><?php endforeach; ?></select></label>
                    <label>First name <input type="text" name="first_name" autocomplete="given-name" maxlength="120" required></label>
                    <label>Last name <input type="text" name="last_name" autocomplete="family-name" maxlength="120" required></label>
                    <label>Email <input type="email" name="email" autocomplete="email" maxlength="254" required></label>
                    <label>Phone number <input type="tel" name="phone" autocomplete="tel" maxlength="50" required></label>
                    <label>Country of residence <input type="text" name="country" autocomplete="country-name" maxlength="120" required></label>
                    <label>Departure date <input type="date" name="date" min="<?php echo esc_attr(current_time('Y-m-d')); ?>" required></label>
                    <div class="form-full guest-counts">
                        <label>Adults (age 9+) <input type="number" name="adults" min="1" max="130" value="2" required></label>
                        <label>Children aged 5–8 <input type="number" name="children" min="0" max="130" value="0" required></label>
                        <label>Children aged 0–4 <input type="number" name="infants" min="0" max="130" value="0" required></label>
                    </div>
                    <label class="form-full">Transfer preference <select name="package" required><?php foreach (dec_packages() as $package_id => $package_name) : ?><option value="<?php echo esc_attr($package_id); ?>"><?php echo esc_html($package_name); ?></option><?php endforeach; ?></select></label>
                    <label class="form-full">Other requests <textarea name="message" rows="4" maxlength="2000"></textarea></label>
                    <label class="honeypot" aria-hidden="true">Leave this field empty <input name="dec_hp" type="text" tabindex="-1" autocomplete="off"></label>
                </div>
                <?php if ($payable) : ?><div class="booking-total" aria-live="polite" hidden><dl></dl><p><span>Total</span><strong></strong></p></div><?php endif; ?>
                <button class="button button-dark" type="submit"><?php echo $payable ? 'Continue to payment' : 'Send booking enquiry'; ?> <?php echo dec_arrow_icon(); ?></button><p class="form-note"><?php echo $payable ? 'Payments are processed securely by 9Pay. Holiday surcharges, where they apply, are paid on site.' : 'Your details will be used to respond to your enquiry. Payment is arranged separately after confirmation.'; ?></p>
            </form>
        </section>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
