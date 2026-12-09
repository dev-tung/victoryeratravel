<footer class="footer">
    <div class="wrap footer-grid">
        <div><a class="footer-brand" href="<?php echo esc_url(dec_url()); ?>"><img src="<?php echo esc_url(dec_media('diamond-mark.png')); ?>" alt=""><span class="brand-text"><strong>DIAMOND ERA CRUISE</strong></span></a><p>Your journey. Our mission.<br>Discover the beauty of Ha Long Bay with us.</p></div>
        <div><h2>Explore</h2><?php $dec_footer_ships = dec_visible_ships(); ?><?php if (count($dec_footer_ships) > 1) : ?><a href="<?php echo esc_url(dec_url() . '#fleet'); ?>">Our fleet</a><?php endif; ?><?php foreach ($dec_footer_ships as $ship) : ?><a href="<?php echo esc_url(dec_url($ship['page'])); ?>"><?php echo esc_html($ship['name']); ?></a><?php endforeach; ?><?php if (dec_ship_visible('diamond')) : ?><a href="<?php echo esc_url(dec_url('itinerary')); ?>">The itinerary</a><?php endif; ?><a href="<?php echo esc_url(dec_url('policy')); ?>">Cancellation policy</a><a href="<?php echo esc_url(dec_url('book-now')); ?>">Book now</a></div>
        <div><h2>Get in touch</h2><p>No 26 Hong Tien, Long Bien,<br>Hanoi, Vietnam</p><p>Tuan Chau International Marina,<br>Ha Long, Vietnam</p><a href="tel:+84824352222">+84 824 352 222</a><a href="mailto:info@diamonderacruise.com">info@diamonderacruise.com</a></div>
    </div>
    <div class="wrap footer-bottom"><span>© <?php echo esc_html(wp_date('Y')); ?> Diamond Era Cruise</span><span>Ha Long Bay, Vietnam</span></div>
</footer>
<nav class="contact-float" aria-label="Quick contact">
    <div class="quick-contact-options" id="quick-contact-options">
        <a href="https://zalo.me/84824352222" aria-label="Contact us on Zalo" data-tooltip="Zalo"><span class="contact-icon" aria-hidden="true"><img src="<?php echo esc_url(dec_media('zalo.svg')); ?>" alt=""></span></a>
        <a href="https://wa.me/84824352222" aria-label="Contact us on WhatsApp" data-tooltip="WhatsApp"><span class="contact-icon" aria-hidden="true"><img src="<?php echo esc_url(dec_media('whatsapp.svg')); ?>" alt=""></span></a>
        <a href="tel:+84824352222" aria-label="Call us" data-tooltip="Call"><span class="contact-icon contact-icon--phone" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.56 3.58.56a1 1 0 011 1V20a1 1 0 01-1 1C10.61 21 3 13.39 3 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.19 2.46.56 3.58a1 1 0 01-.25 1.01l-2.19 2.2z"/></svg></span></a>
    </div>
    <button class="contact-toggle" type="button" aria-expanded="true" aria-controls="quick-contact-options" aria-label="Hide quick contact options"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>
</nav>
<a class="back-to-top" href="#top" aria-label="Back to top"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 7-7 7 7M12 5v14"/></svg></a>
<?php wp_footer(); ?>
</body>
</html>
