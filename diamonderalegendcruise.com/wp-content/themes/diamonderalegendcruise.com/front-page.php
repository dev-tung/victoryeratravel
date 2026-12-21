<?php get_header(); ?>
<main id="main">
    <section class="hero">
        <video class="hero-media" muted loop playsinline preload="none" poster="<?php echo esc_url(del_media('legend-video-poster.jpg')); ?>"><source src="<?php echo esc_url(del_media('legend-video.mp4')); ?>" type="video/mp4"></video>
        <div class="hero-overlay"></div>
        <div class="wrap hero-content">
            <p class="hero-badge"><i aria-hidden="true">◆</i> THE SIGNATURE OF DIAMOND ERA</p>
            <h1>Ha Long Bay,<br>in <em>its finest light.</em></h1>
            <p>Diamond Era Legend Cruise is the most refined way to sail the bay: a glass-walled pool, a sundeck cocktail bar and gold-lit salons, all traced in light as the sun goes down.</p>
            <div class="hero-actions">
                <a class="button button-gold" href="<?php echo esc_url(del_url('cruise')); ?>">Discover the Legend <span><?php echo del_arrow_icon(); ?></span></a>
                <a class="button button-outline" href="<?php echo esc_url(del_url('book-now')); ?>">Reserve your day</a>
            </div>
        </div>
        <div class="hero-bottom wrap"><span>SCROLL TO DISCOVER &nbsp; <?php echo del_arrow_down_icon(); ?></span><span>20° 54' N &nbsp; / &nbsp; 107° 12' E</span></div>
    </section>
    <div class="marquee" aria-hidden="true"><div class="marquee-track">
        <?php for ($i = 0; $i < 2; $i++) : ?><span>GLASS-WALLED POOL</span><span>SUNDECK COCKTAIL BAR</span><span>GOLD-LIT LOUNGE</span><span>GRAND DINING SALON</span><span>MARBLE &amp; COGNAC LEATHER</span><span>HA LONG BAY · VIETNAM</span><?php endfor; ?>
    </div></div>
    <section class="section wrap split" id="welcome">
        <div class="image-frame"><img src="<?php echo esc_url(del_media('golden-hour.jpg')); ?>" alt="Diamond Era Legend Cruise at sunset in Ha Long Bay" loading="lazy"><div class="image-label"><strong>Legend</strong><span>THE SIGNATURE<br>OF DIAMOND ERA</span></div></div>
        <div class="split-copy">
            <p class="eyebrow"><span></span> THE NEXT CHAPTER</p>
            <h2>Not simply a cruise.<br><em>A legend on the water.</em></h2>
            <p class="lead">Everything we have learned aboard Diamond Era, raised to its finest expression.</p>
            <p>Diamond Era Legend Cruise is the signature vessel of the Diamond Era collection. Black marble and champagne brass, cognac leather and soft ribbons of light set the tone for a day on Ha Long Bay that feels truly exceptional.</p>
            <p>Swim above the bay in a glass-walled pool, linger over cocktails on the sundeck and dine in salons framed by panoramic windows, while limestone islands drift by.</p>
            <a class="text-link" href="<?php echo esc_url(del_url('cruise')); ?>">Step aboard <span><?php echo del_arrow_icon(); ?></span></a>
        </div>
    </section>
    <section class="signature section">
        <div class="wrap">
            <div class="section-heading between"><div><p class="eyebrow eyebrow-light"><span></span> SIGNATURE SPACES</p><h2>Four reasons to<br><em>choose the Legend.</em></h2></div><p>Spaces designed for the moments you will talk about long after the day is over.</p></div>
            <div class="signature-grid">
                <article class="signature-card signature-card--wide"><img src="<?php echo esc_url(del_media('pool.jpg')); ?>" alt="Glass-walled pool between twin staircases aboard Diamond Era Legend Cruise" loading="lazy"><div><span>01 / THE POOL</span><h3>A pool above the bay</h3><p>A glass-walled pool framed by twin grand staircases, glowing turquoise as evening falls.</p></div></article>
                <article class="signature-card"><img src="<?php echo esc_url(del_media('sundeck-bar.jpg')); ?>" alt="Emerald cocktail bar on the sundeck" loading="lazy"><div><span>02 / THE SUNDECK</span><h3>Sky-high cocktails</h3><p>An emerald cocktail bar under a sculpted canopy, open to the sea breeze.</p></div></article>
                <article class="signature-card"><img src="<?php echo esc_url(del_media('deck2-bar.jpg')); ?>" alt="Gold and black marble lounge bar" loading="lazy"><div><span>03 / THE LOUNGE</span><h3>Gold-lit lounge bar</h3><p>Black marble, champagne brass and backlit shelves for an elegant pause indoors.</p></div></article>
                <article class="signature-card signature-card--wide"><img src="<?php echo esc_url(del_media('deck1-dining.jpg')); ?>" alt="Grand dining salon with cognac leather booths" loading="lazy"><div><span>04 / THE SALON</span><h3>The grand dining salon</h3><p>Cognac leather booths, a generous buffet and floor-to-ceiling views of the islands.</p></div></article>
            </div>
        </div>
    </section>
    <section class="section wrap tiers">
        <div class="section-heading centered"><p class="eyebrow"><span></span> THE DIAMOND ERA COLLECTION</p><h2>Two cruises.<br><em>One elevated choice.</em></h2><p>Diamond Era Cruise is our much-loved classic. Diamond Era Legend is where every detail goes further.</p></div>
        <div class="tier-grid">
            <article class="tier-card">
                <p class="tier-label">THE CLASSIC</p>
                <h3>Diamond Era Cruise</h3>
                <p>A modern day cruise with warm wooden interiors, two restaurants, a covered sundeck and a Jacuzzi.</p>
                <ul><li>Modern day cruise on Ha Long Bay</li><li>Two restaurants across three decks</li><li>Covered sundeck and Jacuzzi</li></ul>
                <a class="text-link" href="<?php echo esc_url(del_diamond_url()); ?>">Visit Diamond Era Cruise <span><?php echo del_arrow_icon(); ?></span></a>
            </article>
            <article class="tier-card tier-card--legend">
                <p class="tier-label"><i aria-hidden="true">◆</i> THE SIGNATURE · YOU ARE HERE</p>
                <h3>Diamond Era Legend Cruise</h3>
                <p>The collection's most refined experience, designed for travellers who want the bay at its most beautiful.</p>
                <ul><li>Glass-walled pool between twin grand staircases</li><li>Open-air sundeck with an emerald cocktail bar and sun loungers</li><li>Gold-lit lounge bar in black marble and champagne brass</li><li>Grand dining salon with a show stage and panoramic windows</li><li>Ribbons of warm light tracing the ship after dark</li></ul>
                <a class="button button-gold" href="<?php echo esc_url(del_url('book-now')); ?>">Reserve the Legend <span><?php echo del_arrow_icon(); ?></span></a>
            </article>
        </div>
    </section>
    <section class="section daynight-section">
        <div class="wrap">
            <div class="section-heading between"><div><p class="eyebrow eyebrow-light"><span></span> DAY &amp; DUSK</p><h2>From turquoise noon<br><em>to golden dusk.</em></h2></div><p>Drag to watch the Legend come alive as the sun sets over the bay.</p></div>
            <div class="day-night" style="--reveal:50%">
                <img src="<?php echo esc_url(del_media('hero-day.jpg')); ?>" alt="Diamond Era Legend Cruise by day" loading="lazy">
                <img class="day-night-dusk" src="<?php echo esc_url(del_media('hero-dusk.jpg')); ?>" alt="Diamond Era Legend Cruise lit up at dusk" loading="lazy">
                <span class="day-night-tag day-night-tag--day">BY DAY</span><span class="day-night-tag day-night-tag--dusk">AFTER DARK</span>
                <span class="day-night-handle" aria-hidden="true"></span>
                <input type="range" min="0" max="100" value="50" aria-label="Compare the cruise by day and after dark">
            </div>
        </div>
    </section>
    <section class="section wrap decks-preview">
        <div class="section-heading between"><div><p class="eyebrow"><span></span> DECK BY DECK</p><h2>Every level,<br><em>its own world.</em></h2></div><a class="text-link" href="<?php echo esc_url(del_url('cruise')); ?>">Explore all decks <span><?php echo del_arrow_icon(); ?></span></a></div>
        <div class="deck-cards">
            <a class="deck-card" href="<?php echo esc_url(del_url('cruise') . '#deck-1'); ?>"><img src="<?php echo esc_url(del_media('deck1-buffet.jpg')); ?>" alt="Buffet in the grand dining salon" loading="lazy"><span>DECK 1</span><h3>Grand dining salon</h3><p>Buffet, show stage and cognac leather booths.</p></a>
            <a class="deck-card" href="<?php echo esc_url(del_url('cruise') . '#deck-2'); ?>"><img src="<?php echo esc_url(del_media('deck2-lounge.jpg')); ?>" alt="Lounge and dining room on deck 2" loading="lazy"><span>DECK 2</span><h3>Lounge &amp; dining</h3><p>Gold-lit bar, private dining and the pool terrace.</p></a>
            <a class="deck-card" href="<?php echo esc_url(del_url('cruise') . '#sundeck'); ?>"><img src="<?php echo esc_url(del_media('sundeck-lounge.jpg')); ?>" alt="Sun loungers on the sundeck" loading="lazy"><span>SUNDECK</span><h3>Sundeck &amp; sky bar</h3><p>Loungers, cocktails and the open sky.</p></a>
        </div>
    </section>
    <section class="section pale gallery" id="gallery"><div class="wrap">
        <div class="section-heading between"><div><p class="eyebrow"><span></span> A GLIMPSE ABOARD</p><h2>Life on <em>the Legend.</em></h2></div><p>3D renderings of Diamond Era Legend Cruise. Final finishes may vary.</p></div>
        <div class="gallery-grid">
            <?php
            echo del_gallery_item('aerial.jpg', 'Aerial view of Diamond Era Legend Cruise among the islands');
            echo del_gallery_item('pool-deck.jpg', 'The glass-walled pool at dusk');
            echo del_gallery_item('sundeck.jpg', 'Seating on the sundeck');
            echo del_gallery_item('deck2-dining.jpg', 'Dining room on deck 2');
            echo del_gallery_item('deck1-stage.jpg', 'Show stage in the grand dining salon');
            echo del_gallery_item('cruising.jpg', 'Diamond Era Legend Cruise sailing in Ha Long Bay');
            ?>
        </div>
    </div></section>
    <section class="journey section"><div class="wrap journey-layout">
        <div><p class="eyebrow eyebrow-light"><span></span> A DAY ABOARD</p><h2>A day that<br><em>ends in gold.</em></h2><p>From boarding at Tuan Chau to the sunset party on the return, your day unfolds at an unhurried pace.</p><a class="light-link" href="<?php echo esc_url(del_url('itinerary')); ?>">VIEW THE ITINERARY <?php echo del_arrow_icon(); ?></a></div>
        <ol class="journey-steps">
            <li><span>MIDDAY</span><h3>Welcome aboard</h3><p>Board at Tuan Chau Marina with a welcome drink, then lunch as the islands glide past.</p></li>
            <li><span>AFTERNOON</span><h3>Islands &amp; caves</h3><p>Titop Island, Luon Cave and Sung Sot Cave, with time to swim or simply stay aboard.</p></li>
            <li><span>GOLDEN HOUR</span><h3>Sunset on the sundeck</h3><p>Tea, cakes and fruit as the Legend lights up for the cruise back to harbour.</p></li>
        </ol>
    </div></section>
    <section class="section pale transport" id="transportation"><div class="wrap">
        <div class="section-heading between"><div><p class="eyebrow"><span></span> TRANSPORTATION</p><h2>From Hanoi<br><em>to the bay.</em></h2></div><p>Travel between Hanoi and Tuan Chau International Marina by expressway aboard the Diamond Era coaches.</p></div>
        <div class="transport-layout">
            <img class="transport-main" src="<?php echo esc_url(del_media('transport-fleet.jpg')); ?>" alt="Diamond Era coaches at Tuan Chau International Marina" loading="lazy">
            <div class="transport-copy">
                <p>Choose a Hanoi package when you book and we will collect you from your hotel in the morning, then bring you back to the city after the cruise. Guests on the Ha Long package meet the Legend at Tuan Chau Marina.</p>
                <p>Our fleet of tourist transfer vehicles departing from Hanoi consists entirely of late-model, safe, and spacious coaches equipped with air conditioning, bright interior lighting, and USB/phone charging ports.</p>
                <p class="transport-options">Available options include:</p>
                <ul class="transport-list">
                    <li><strong>28-seat</strong> late-model tourist coach</li>
                    <li><strong>23-seat</strong> air-suspension limousine</li>
                </ul>
                <p>Please let us know your preferred vehicle type!</p>
                <a class="text-link" href="<?php echo esc_url(del_url('book-now')); ?>">Choose your transfer <span><?php echo del_arrow_icon(); ?></span></a>
            </div>
        </div>
        <div class="transport-gallery">
            <img src="<?php echo esc_url(del_media('transport-coach.jpg')); ?>" alt="A Diamond Era coach at the marina" loading="lazy">
            <img src="<?php echo esc_url(del_media('transport-seats.jpg')); ?>" alt="Leather reclining seats and ambient lighting inside a coach" loading="lazy">
            <img src="<?php echo esc_url(del_media('transport-lounge.jpg')); ?>" alt="Rows of reclining seats with armrests and cup holders" loading="lazy">
            <img src="<?php echo esc_url(del_media('transport-guests.jpg')); ?>" alt="Guests on board a Diamond Era coach" loading="lazy">
        </div>
    </div></section>
    <section class="faq section"><div class="wrap faq-layout"><div><p class="eyebrow"><span></span> GOOD TO KNOW</p><h2>Before you<br><em>come aboard.</em></h2><p>Have another question? Our Legend team is here to help.</p><a class="text-link" href="<?php echo esc_url(del_url('contact-us')); ?>">Get in touch <span><?php echo del_arrow_icon(); ?></span></a></div><div class="faq-list">
        <details><summary>How is the Legend different from Diamond Era Cruise?<span>+</span></summary><p>Both belong to the Diamond Era collection. The Legend is our signature cruise, with a glass-walled pool, a sundeck cocktail bar, a gold-lit lounge and more refined interiors throughout.</p></details>
        <details><summary>Can I book directly with Diamond Era Legend Cruise?<span>+</span></summary><p>Yes. Send us an enquiry or call our team for current availability, prices and assistance with your booking.</p></details>
        <details><summary>Can I pay online?<span>+</span></summary><p>Not yet. Send an enquiry and our team will confirm availability and arrange payment with you directly.</p></details>
        <details><summary>Can you arrange transport from Hanoi?<span>+</span></summary><p>Yes. Choose a Hanoi package by Limousine Bus or Shuttle Bus when you book and we will collect you from your hotel.</p></details>
    </div></div></section>
    <section class="cta section"><div class="wrap"><p class="eyebrow eyebrow-light"><span></span> YOUR LEGEND AWAITS</p><h2>Ready to write<br><em>your own legend?</em></h2><p>Tell us your date and our team will plan an exceptional day on Ha Long Bay.</p><a class="button button-gold" href="<?php echo esc_url(del_url('book-now')); ?>">Reserve the Legend <span><?php echo del_arrow_icon(); ?></span></a></div></section>
</main>
<?php get_footer(); ?>
