<footer class="footer"><div class="wrap">
    <div class="footer-grid">
        <div class="footer-brand">
            <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-trim.png'); ?>" alt=""><span class="brand-name">VICTORY ERA TRAVEL<small>Your journey, our mission.</small></span></a>
            <p><?php esc_html_e('Thoughtful journeys and memorable experiences across Vietnam.', 'victory-era-travel'); ?></p>
        </div>
        <div class="footer-nav"><h3><?php esc_html_e('Contact', 'victory-era-travel'); ?></h3><a href="tel:+840835261999">+84 835 261 999</a><a href="mailto:info@victoryeratravel.com">info@victoryeratravel.com</a><a href="https://maps.google.com/?q=21.04643686342489%2C105.87197152104956">No 19 Nguyen The Ruc Street, Bo De Ward, Ha Noi <svg class="arrow-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg></a><p>Mon–Sun: 8:00 – 21:00</p></div>
        <nav class="footer-nav" aria-label="<?php esc_attr_e('Explore', 'victory-era-travel'); ?>"><h3><?php esc_html_e('Explore', 'victory-era-travel'); ?></h3><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><a href="<?php echo esc_url(get_post_type_archive_link('product')); ?>"><?php esc_html_e('Tours & Cruises', 'victory-era-travel'); ?></a><?php if (vet_services_overview()) : ?><a href="<?php echo esc_url(get_permalink(vet_services_overview())); ?>"><?php echo esc_html(get_the_title(vet_services_overview())); ?></a><?php endif; ?><a href="<?php echo esc_url(vet_page_url('about-us', 45)); ?>"><?php esc_html_e('About Us', 'victory-era-travel'); ?></a><a href="<?php echo esc_url(vet_page_url('travel-guide', 49)); ?>"><?php esc_html_e('Travel Guide', 'victory-era-travel'); ?></a><a href="<?php echo esc_url(vet_page_url('booking-policy', 47)); ?>"><?php esc_html_e('Booking Policy', 'victory-era-travel'); ?></a><a href="<?php echo esc_url(vet_page_url('contact', 2)); ?>"><?php esc_html_e('Contact', 'victory-era-travel'); ?></a></nav>
    </div>
    <div class="footer-extras">
        <div class="footer-extra">
            <div><h3><?php esc_html_e('Find us on social', 'victory-era-travel'); ?></h3><p><?php esc_html_e('Stay inspired for your next journey.', 'victory-era-travel'); ?></p></div>
            <div class="footer-social" aria-label="<?php esc_attr_e('Social channels', 'victory-era-travel'); ?>">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/social1.png'); ?>" alt="Facebook">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/social2.png'); ?>" alt="Instagram">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/social3.png'); ?>" alt="YouTube">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/social4.png'); ?>" alt="LinkedIn">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/social5.png'); ?>" alt="Twitter">
            </div>
        </div>
        <div class="footer-extra">
            <div><h3><?php esc_html_e('Payment methods', 'victory-era-travel'); ?></h3><p><?php esc_html_e('Travel plans made simple.', 'victory-era-travel'); ?></p></div>
            <div class="footer-payments" aria-label="<?php esc_attr_e('Payment methods', 'victory-era-travel'); ?>">
                <span><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payment1.png'); ?>" alt="UnionPay"></span>
                <span><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payment2.png'); ?>" alt="Visa"></span>
                <span><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payment3.png'); ?>" alt="Mastercard"></span>
                <span><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/payment4.png'); ?>" alt="American Express"></span>
            </div>
        </div>
    </div>
    <div class="footer-bottom"><span>© <?php echo esc_html(wp_date('Y')); ?> Victory Era Travel Company</span><span><?php esc_html_e('Vietnam is waiting for you.', 'victory-era-travel'); ?> ✦</span></div>
</div></footer>
<nav class="quick-contact" aria-label="<?php esc_attr_e('Quick contact', 'victory-era-travel'); ?>">
    <input class="quick-contact__toggle" type="checkbox" id="quick-contact-toggle" aria-label="<?php esc_attr_e('Show contact options', 'victory-era-travel'); ?>" checked>
    <div class="quick-contact__bar"><div class="quick-contact__links">
        <a class="quick-contact__link quick-contact__link--zalo" href="https://zalo.me/+840835261999" aria-label="Contact us on Zalo"><span class="quick-contact__label" aria-hidden="true">Chat on Zalo</span><span class="quick-contact__zalo" aria-hidden="true">Zalo</span></a>
        <a class="quick-contact__link quick-contact__link--whatsapp" href="https://wa.me/+840835261999" aria-label="Contact us on WhatsApp"><span class="quick-contact__label" aria-hidden="true">Chat on WhatsApp</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 11.6a8.5 8.5 0 0 1-12.6 7.5L4 20l1-3.8A8.5 8.5 0 1 1 20.5 11.6Z"/><path d="M8.8 8.1c.3-.3.7-.2.9.2l.7 1.4c.1.3.1.5-.1.7l-.5.5c.6 1.3 1.6 2.3 2.9 2.9l.5-.5c.2-.2.5-.3.7-.1l1.4.7c.4.2.5.6.2.9l-.6.7c-.4.4-1 .6-1.6.4-2.8-.9-5-3.1-5.9-5.9-.2-.6 0-1.2.4-1.6l.5-.3Z"/></svg></a>
        <a class="quick-contact__link quick-contact__link--phone" href="tel:+840835261999" aria-label="Call +84 835 261 999"><span class="quick-contact__label" aria-hidden="true">Call us</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.7 3.8 9 3.3l1.4 3.8-1.8 1.5a15.7 15.7 0 0 0 6.8 6.8l1.5-1.8 3.8 1.4-.5 2.3c-.3 1.5-1.7 2.5-3.2 2.2C10.8 18.2 5.8 13.2 4.5 7c-.3-1.5.7-2.9 2.2-3.2Z"/></svg></a>
    </div><label class="quick-contact__handle" for="quick-contact-toggle" aria-label="<?php esc_attr_e('Toggle contact links', 'victory-era-travel'); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></label></div>
</nav>
<div class="back-to-top-region"><a class="back-to-top" href="#top" aria-label="<?php esc_attr_e('Back to top', 'victory-era-travel'); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 7-7 7 7M12 5v14"/></svg></a></div>
<?php wp_footer(); ?>
</body>
</html>
