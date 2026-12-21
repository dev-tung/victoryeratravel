<?php
$dec_visible = dec_visible_ships();
$dec_single = count($dec_visible) === 1 ? key($dec_visible) : '';
get_header();
?>
<main id="main">
    <section class="hero">
        <?php if (dec_ship_visible('diamond')) : ?>
        <video class="hero-media" muted loop playsinline preload="none" poster="<?php echo esc_url(dec_media('hero.jpg')); ?>"><source src="<?php echo esc_url(dec_media('cruise-video.mp4')); ?>" type="video/mp4"></video>
        <?php else : ?>
        <img class="hero-media" src="<?php echo esc_url(dec_media($dec_single === 'legend' ? 'legend.jpg' : 'bay-illustration.svg')); ?>" alt="">
        <?php endif; ?>
        <div class="hero-overlay"></div>
        <div class="wrap hero-content">
            <p class="eyebrow eyebrow-light"><span></span> <?php echo $dec_single !== '' ? 'A LUXURY DAY CRUISE IN HA LONG BAY' : 'DISCOVER HA LONG BAY WITH DIAMOND ERA'; ?></p>
            <h1>Where the journey<br>becomes <em>the memory.</em></h1>
            <p>Discover the timeless beauty of Ha Long Bay aboard <?php echo esc_html($dec_single !== '' ? $dec_visible[$dec_single]['name'] : 'Diamond Era Cruise'); ?>.</p>
            <div class="hero-actions">
                <?php if ($dec_single === 'diamond') : ?>
                <a class="button button-gold" href="<?php echo esc_url(dec_url('itinerary')); ?>">Explore the itinerary <span><?php echo dec_arrow_icon(); ?></span></a>
                <?php elseif ($dec_single === 'legend') : ?>
                <a class="button button-gold" href="<?php echo esc_url(dec_url('legend-cruise')); ?>">Discover the cruise <span><?php echo dec_arrow_icon(); ?></span></a>
                <?php else : ?>
                <a class="button button-gold" href="#fleet">Explore our fleet <span><?php echo dec_arrow_icon(); ?></span></a>
                <?php endif; ?>
                <a class="button button-outline" href="<?php echo esc_url(dec_url('book-now')); ?>">Plan your visit</a>
            </div>
        </div>
        <div class="hero-bottom wrap"><span>SCROLL TO DISCOVER &nbsp; <?php echo dec_arrow_down_icon(); ?></span><span>20° 54' N &nbsp; / &nbsp; 107° 12' E</span></div>
    </section>
    <div class="intro-strip"><div class="wrap"><span>AN UNFORGETTABLE DAY ON THE WATER</span><span>HA LONG BAY · VIETNAM</span><span>YOUR JOURNEY, OUR MISSION</span></div></div>
    <section class="section wrap split" id="welcome">
        <?php if ($dec_single === 'diamond') : ?>
        <div class="image-frame"><img src="<?php echo esc_url(dec_media('hero.jpg')); ?>" alt="Diamond Era Cruise in Ha Long Bay" loading="lazy"><div class="image-label"><strong>2025</strong><span>THE YEAR OUR<br>JOURNEY BEGAN</span></div></div>
        <div class="split-copy"><p class="eyebrow"><span></span> WELCOME ABOARD</p><h2>A new way to<br><em>experience the bay.</em></h2><p class="lead">A remarkable landscape deserves a remarkable journey.</p><p>Set sail through Ha Long Bay's spectacular limestone islands with Diamond Era Cruise. With thoughtful service, beautiful spaces and the bay all around you, every moment is an invitation to slow down and take it all in.</p><p>From lunch on board to afternoon tea and the changing light over the water, discover the wonder of this UNESCO World Heritage site in comfort.</p><a class="text-link" href="<?php echo esc_url(dec_url('cruise')); ?>">Discover the cruise <span><?php echo dec_arrow_icon(); ?></span></a></div>
        <?php elseif ($dec_single === 'legend') : ?>
        <div class="image-frame legend-image"><img src="<?php echo esc_url(dec_media('legend.jpg')); ?>" alt="Diamond Era Legend Cruise in Ha Long Bay"><span>3D RENDERING</span></div>
        <div class="split-copy"><p class="eyebrow"><span></span> WELCOME ABOARD</p><h2>A new way to<br><em>experience the bay.</em></h2><p class="lead">A remarkable landscape deserves a remarkable journey.</p><p>Diamond Era Legend Cruise is the signature cruise of the Diamond Era collection, with a glass-walled pool, a sundeck cocktail bar and gold-lit salons.</p><p>Discover the ship and plan your day on the bay on the Legend website.</p><a class="text-link" href="<?php echo esc_url(dec_url('legend-cruise')); ?>">Discover the cruise <span><?php echo dec_arrow_icon(); ?></span></a></div>
        <?php else : ?>
        <div class="image-frame"><img src="<?php echo esc_url(dec_media('hero.jpg')); ?>" alt="Diamond Era Cruise in Ha Long Bay" loading="lazy"></div>
        <div class="split-copy"><p class="eyebrow"><span></span> WELCOME ABOARD</p><h2>A new way to<br><em>experience the bay.</em></h2><p class="lead">A remarkable landscape deserves a remarkable journey.</p><p>Discover Ha Long Bay's spectacular limestone islands with Diamond Era Cruise. We believe every journey should offer time to slow down, take in the scenery and create lasting memories.</p><p>Explore our collection and find the cruise that is right for you.</p><a class="text-link" href="#fleet">Discover our fleet <span><?php echo dec_arrow_icon(); ?></span></a></div>
        <?php endif; ?>
    </section>
    <?php if ($dec_single === '') : ?>
    <section class="fleet section" id="fleet"><div class="wrap"><div class="section-heading between"><div><p class="eyebrow"><span></span> THE DIAMOND ERA COLLECTION</p><h2>One bay, <em>your journey.</em></h2></div><p>Discover our cruises and find your own way to experience Ha Long Bay.</p></div><div class="fleet-grid">
        <article class="fleet-card"><a class="fleet-card-image" href="<?php echo esc_url(dec_url('cruise')); ?>"><img src="<?php echo esc_url(dec_media('hero.jpg')); ?>" alt="Diamond Era Cruise sailing in Ha Long Bay" loading="lazy"></a><div class="fleet-card-body"><p class="eyebrow"><span></span> HA LONG BAY · DAY CRUISE</p><h3>Diamond Era Cruise</h3><p>Discover the bay aboard our modern cruise, with a spacious sundeck and thoughtful hospitality.</p><div class="fleet-actions"><a class="text-link" href="<?php echo esc_url(dec_url('cruise')); ?>">Explore the cruise <span><?php echo dec_arrow_icon(); ?></span></a><a class="fleet-book" href="<?php echo esc_url(dec_booking_for_ship('diamond')); ?>">Enquire <?php echo dec_arrow_icon(); ?></a></div></div></article>
        <article class="fleet-card"><a class="fleet-card-image fleet-card-image--illustration" href="<?php echo esc_url(dec_url('legend-cruise')); ?>"><img src="<?php echo esc_url(dec_media('legend.jpg')); ?>" alt="Diamond Era Legend Cruise sailing in Ha Long Bay" loading="lazy"><span>3D RENDERING</span></a><div class="fleet-card-body"><p class="eyebrow"><span></span> THE SIGNATURE · HA LONG BAY</p><h3>Diamond Era Legend Cruise</h3><p>Our signature cruise, with a glass-walled pool, a sundeck cocktail bar and gold-lit salons.</p><div class="fleet-actions"><a class="text-link" href="<?php echo esc_url(dec_url('legend-cruise')); ?>">Explore the cruise <span><?php echo dec_arrow_icon(); ?></span></a><a class="fleet-book" href="<?php echo esc_url(dec_booking_for_ship('legend')); ?>">Enquire <?php echo dec_arrow_icon(); ?></a></div></div></article>
    </div></div></section>
    <?php endif; ?>
    <?php if (dec_ship_visible('diamond')) : ?>
    <section class="features section">
        <div class="wrap"><div class="section-heading centered"><p class="eyebrow"><span></span> <?php echo $dec_single === 'diamond' ? 'THE DIAMOND ERA EXPERIENCE' : 'ABOARD DIAMOND ERA CRUISE'; ?></p><h2>Thoughtful moments,<br><em>beautifully made.</em></h2><p><?php echo $dec_single === 'diamond' ? 'Everything you need for a memorable day on Ha Long Bay.' : 'A glimpse of the Diamond Era Cruise experience.'; ?></p></div>
            <div class="feature-grid">
                <article class="feature-card"><img src="<?php echo esc_url(dec_media('gallery-3.jpg')); ?>" alt="The sundeck of Diamond Era Cruise" loading="lazy"><div><span>01 / ON DECK</span><h3>Space to unwind</h3><p>Find your view and enjoy the extraordinary scenery from our spacious sundeck.</p></div></article>
                <article class="feature-card"><img src="<?php echo esc_url(dec_media('deck.jpg')); ?>" alt="Dining room aboard Diamond Era Cruise" loading="lazy"><div><span>02 / ON BOARD</span><h3>Dining with a view</h3><p>Enjoy lunch and afternoon tea as the islands pass by.</p></div></article>
                <article class="feature-card"><img src="<?php echo esc_url(dec_media('pool.jpg')); ?>" alt="Guests enjoying the cruise deck" loading="lazy"><div><span>03 / RELAXATION</span><h3>Time for yourself</h3><p>Relax on board and make the most of your time on the water.</p></div></article>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <section class="section transport" id="transportation"><div class="wrap">
        <div class="section-heading between"><div><p class="eyebrow"><span></span> TRANSPORTATION</p><h2>From Hanoi<br><em>to the bay.</em></h2></div><p>Travel between Hanoi and Tuan Chau International Marina by expressway aboard our Diamond Era coaches.</p></div>
        <div class="transport-layout">
            <img class="transport-main" src="<?php echo esc_url(dec_media('transport-fleet.jpg')); ?>" alt="Diamond Era Cruise coaches at Tuan Chau International Marina" loading="lazy">
            <div class="transport-copy">
                <p>Choose a Hanoi package when you book and we will collect you from your hotel in Hanoi's Old Quarter from 7:45 AM, then bring you back to the city after the cruise. Guests on the Ha Long package meet the cruise at Tuan Chau Marina.</p>
                <p>Our fleet of tourist transfer vehicles departing from Hanoi consists entirely of late-model, safe, and spacious coaches equipped with air conditioning, bright interior lighting, and USB/phone charging ports.</p>
                <p class="transport-options">Available options include:</p>
                <ul class="transport-list">
                    <li><strong>28-seat</strong> late-model tourist coach</li>
                    <li><strong>23-seat</strong> air-suspension limousine</li>
                </ul>
                <p>Please let us know your preferred vehicle type!</p>
                <a class="text-link" href="<?php echo esc_url(dec_url('book-now')); ?>">Choose your transfer <span><?php echo dec_arrow_icon(); ?></span></a>
            </div>
        </div>
        <div class="transport-gallery">
            <img src="<?php echo esc_url(dec_media('transport-coach.jpg')); ?>" alt="A Diamond Era Cruise coach at the marina" loading="lazy">
            <img src="<?php echo esc_url(dec_media('transport-seats.jpg')); ?>" alt="Leather reclining seats and ambient lighting inside a coach" loading="lazy">
            <img src="<?php echo esc_url(dec_media('transport-lounge.jpg')); ?>" alt="Rows of reclining seats with armrests and cup holders" loading="lazy">
            <img src="<?php echo esc_url(dec_media('transport-guests.jpg')); ?>" alt="Guests on board a Diamond Era Cruise coach" loading="lazy">
        </div>
    </div></section>
    <?php if ($dec_single === 'diamond') : ?>
    <section class="section wrap mission"><div><p class="eyebrow"><span></span> YOUR JOURNEY, OUR MISSION</p><h2>Made for moments<br><em>that stay with you.</em></h2><p>We believe a great journey is about more than the destination. Our team is here to make your day welcoming, seamless and full of memorable moments, while celebrating and respecting the natural beauty of Ha Long Bay.</p><a class="button button-dark" href="<?php echo esc_url(dec_url('itinerary')); ?>">Discover your journey <span><?php echo dec_arrow_icon(); ?></span></a></div><img src="<?php echo esc_url(dec_media('bay.jpg')); ?>" alt="The natural landscape of Ha Long Bay" loading="lazy"></section>
    <?php else : ?>
    <section class="section wrap mission"><div><p class="eyebrow"><span></span> YOUR JOURNEY, OUR MISSION</p><h2>Made for moments<br><em>that stay with you.</em></h2><p>We believe a great journey is about more than the destination. Our team is here to make your day welcoming, seamless and full of memorable moments, while celebrating and respecting the natural beauty of Ha Long Bay.</p><a class="button button-dark" href="<?php echo esc_url($dec_single === 'legend' ? dec_url('legend-cruise') : dec_url() . '#fleet'); ?>"><?php echo $dec_single === 'legend' ? 'Discover the cruise' : 'Discover our fleet'; ?> <span><?php echo dec_arrow_icon(); ?></span></a></div><img src="<?php echo esc_url(dec_media('bay-illustration.svg')); ?>" alt="Illustration of Ha Long Bay" loading="lazy"></section>
    <?php endif; ?>
    <?php if (dec_ship_visible('diamond')) : ?>
    <section class="facts"><div class="wrap facts-inner"><div><p class="eyebrow eyebrow-light"><span></span> THE FACTSHEET</p><h2>Meet Diamond<br><em>Era Cruise.</em></h2><a class="light-link" href="<?php echo esc_url(dec_url('cruise')); ?>">MORE ABOUT THE CRUISE <?php echo dec_arrow_icon(); ?></a></div><div class="facts-grid"><div><strong>2025</strong><span>LAUNCHED</span></div><div><strong>3</strong><span>DECKS</span></div><div><strong>2</strong><span>RESTAURANTS</span></div><div><strong>1</strong><span>JACUZZI</span></div></div></div></section>
    <section class="section wrap gallery" id="gallery"><div class="section-heading between"><div><p class="eyebrow"><span></span> A GLIMPSE OF THE EXPERIENCE</p><h2>Life on the <em>water.</em></h2></div><p>Discover a little of what awaits.</p></div><div class="gallery-grid"><a href="<?php echo esc_url(dec_media('cruise.jpg')); ?>"><img src="<?php echo esc_url(dec_media('cruise.jpg')); ?>" alt="Diamond Era Cruise gallery photograph 1" loading="lazy"></a><a href="<?php echo esc_url(dec_media('gallery-2.jpg')); ?>"><img src="<?php echo esc_url(dec_media('gallery-2.jpg')); ?>" alt="Diamond Era Cruise gallery photograph 2" loading="lazy"></a><a href="<?php echo esc_url(dec_media('gallery-3.jpg')); ?>"><img src="<?php echo esc_url(dec_media('gallery-3.jpg')); ?>" alt="Diamond Era Cruise gallery photograph 3" loading="lazy"></a><a href="<?php echo esc_url(dec_media('gallery-4.jpg')); ?>"><img src="<?php echo esc_url(dec_media('gallery-4.jpg')); ?>" alt="Diamond Era Cruise gallery photograph 4" loading="lazy"></a></div></section>
    <section class="testimonial"><div class="wrap"><p class="eyebrow eyebrow-light"><span></span> CUSTOMER FEEDBACK</p><blockquote>“The staff’s attention to detail and genuine warmth made every moment memorable. From the breathtaking views to the curated activities, it was an indulgence of the senses.”</blockquote><p class="testimonial-credit">A DIAMOND ERA CRUISE GUEST</p></div></section>
    <?php endif; ?>
    <section class="faq section"><div class="wrap faq-layout"><div><p class="eyebrow"><span></span> GOOD TO KNOW</p><h2>Before you<br><em>come aboard.</em></h2><p>Have another question? Our team is here to help.</p><a class="text-link" href="<?php echo esc_url(dec_url('contact-us')); ?>">Get in touch <span><?php echo dec_arrow_icon(); ?></span></a></div><div class="faq-list"><details><summary>Can I book directly with Diamond Era Cruise?<span>+</span></summary><p>Yes. Contact our team directly for current availability, prices and assistance with your booking.</p></details><details><summary>Why do prices vary between agencies?<span>+</span></summary><p>Offers may differ depending on booking dates and services. Please contact us for an up-to-date quote.</p></details><details><summary>Can you arrange transport from Hanoi?<span>+</span></summary><p>Yes. Choose a Hanoi package by Limousine Bus or Shuttle Bus when you book and we will collect you from your hotel.</p></details></div></div></section>
    <section class="cta section"><div class="wrap"><p class="eyebrow eyebrow-light"><span></span> YOUR JOURNEY AWAITS</p><h2>Ready to make<br><em>your own memories?</em></h2><p>Let us help you plan a beautiful day on Ha Long Bay.</p><a class="button button-gold" href="<?php echo esc_url(dec_url('book-now')); ?>">Enquire about your cruise <span><?php echo dec_arrow_icon(); ?></span></a></div></section>
</main>
<?php get_footer(); ?>
