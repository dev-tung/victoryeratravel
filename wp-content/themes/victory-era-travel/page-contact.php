<?php get_header(); ?>
<main>
    <section class="page-hero">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt="">
        <div class="wrap">
            <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><span><?php esc_html_e('Contact', 'victory-era-travel'); ?></span></nav>
            <p class="eyebrow"><?php esc_html_e('Plan your Vietnam journey', 'victory-era-travel'); ?></p>
            <h1><?php esc_html_e('Let us help you travel better', 'victory-era-travel'); ?></h1>
            <p><?php esc_html_e('Talk with our local travel team about your destinations, preferred dates, interests and budget.', 'victory-era-travel'); ?></p>
        </div>
    </section>
    <section class="page-section"><div class="wrap">
        <div class="contact-layout">
            <aside class="contact-details" aria-label="<?php esc_attr_e('Contact information', 'victory-era-travel'); ?>">
                <p class="eyebrow"><?php esc_html_e('Get in touch', 'victory-era-travel'); ?></p>
                <h2><?php esc_html_e('We are here to help', 'victory-era-travel'); ?></h2>
                <p><?php esc_html_e('Send us a message or reach us directly by phone, email or WhatsApp.', 'victory-era-travel'); ?></p>
                <div class="contact-detail"><span class="contact-detail__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6.7 3.8 9 3.3l1.4 3.8-1.8 1.5a15.7 15.7 0 0 0 6.8 6.8l1.5-1.8 3.8 1.4-.5 2.3c-.3 1.5-1.7 2.5-3.2 2.2C10.8 18.2 5.8 13.2 4.5 7c-.3-1.5.7-2.9 2.2-3.2Z"/></svg></span><div><small><?php esc_html_e('Hotline', 'victory-era-travel'); ?></small><a href="tel:+840835261999">+84 835 261 999</a></div></div>
                <div class="contact-detail"><span class="contact-detail__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></span><div><small><?php esc_html_e('Email', 'victory-era-travel'); ?></small><a href="mailto:info@victoryeratravel.com">info@victoryeratravel.com</a></div></div>
                <div class="contact-detail"><span class="contact-detail__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><div><small><?php esc_html_e('Office', 'victory-era-travel'); ?></small><a href="https://maps.google.com/?q=21.04643686342489%2C105.87197152104956">No 19 Nguyen The Ruc Street, Bo De Ward, Ha Noi</a></div></div>
                <div class="contact-detail"><span class="contact-detail__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><div><small><?php esc_html_e('Working hours', 'victory-era-travel'); ?></small><span>Mon–Sun: 8:00 – 21:00</span></div></div>
            </aside>
            <form class="contact-form" action="mailto:info@victoryeratravel.com" method="post" enctype="text/plain">
                <div class="contact-form__head"><p class="eyebrow"><?php esc_html_e('Tell us about your trip', 'victory-era-travel'); ?></p><h2><?php esc_html_e('Send an enquiry', 'victory-era-travel'); ?></h2></div>
                <div class="contact-form__grid">
                    <label><?php esc_html_e('Full name', 'victory-era-travel'); ?><input type="text" name="name" autocomplete="name" required></label>
                    <label><?php esc_html_e('Email address', 'victory-era-travel'); ?><input type="email" name="email" autocomplete="email" required></label>
                    <label><?php esc_html_e('Phone number', 'victory-era-travel'); ?><input type="tel" name="phone" autocomplete="tel"></label>
                    <label><?php esc_html_e('Travel date', 'victory-era-travel'); ?><input type="date" name="travel_date"></label>
                    <label class="contact-form__full"><?php esc_html_e('How can we help?', 'victory-era-travel'); ?><textarea name="message" rows="6" placeholder="<?php esc_attr_e('Destinations, number of travelers, interests and preferred duration...', 'victory-era-travel'); ?>" required></textarea></label>
                </div>
                <button class="button button--sun" type="submit"><?php esc_html_e('Send enquiry', 'victory-era-travel'); ?></button>
                <p class="booking-form__note"><?php esc_html_e('Your email application will open to send this enquiry.', 'victory-era-travel'); ?></p>
            </form>
        </div>
        <div class="contact-map"><iframe title="<?php esc_attr_e('Victory Era Travel office location', 'victory-era-travel'); ?>" src="https://maps.google.com/maps?q=21.04643686342489,105.87197152104956&amp;z=15&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
    </div></section>
</main>
<?php get_footer(); ?>
