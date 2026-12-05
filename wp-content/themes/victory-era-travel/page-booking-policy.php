<?php get_header(); ?>
<main>
    <section class="page-hero">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt="">
        <div class="wrap">
            <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><span><?php esc_html_e('Booking Policy', 'victory-era-travel'); ?></span></nav>
            <p class="eyebrow"><?php esc_html_e('Clear plans, thoughtful journeys', 'victory-era-travel'); ?></p>
            <h1><?php esc_html_e('Booking Policy', 'victory-era-travel'); ?></h1>
            <p><?php esc_html_e('Important booking details for planning a trip with Victory Era Travel.', 'victory-era-travel'); ?></p>
        </div>
    </section>
    <section class="page-section"><div class="wrap"><article class="article-content">
        <h2><?php esc_html_e('Policy information is being updated', 'victory-era-travel'); ?></h2>
        <div class="policy-callout"><p><?php esc_html_e('Our current website indicates that booking policy details are being updated. To avoid relying on outdated terms, please confirm the latest conditions directly with our team before making a booking.', 'victory-era-travel'); ?></p></div>
        <h3><?php esc_html_e('Before you confirm a tour', 'victory-era-travel'); ?></h3>
        <p><?php esc_html_e('Contact us to verify availability, the final price, what is included, payment arrangements, and the applicable cancellation or amendment conditions for your specific tour.', 'victory-era-travel'); ?></p>
        <p><?php esc_html_e('Any confirmation provided by the team for your selected tour should take precedence over general information shown here.', 'victory-era-travel'); ?></p>
        <div class="page-cta"><h3><?php esc_html_e('Questions about a booking?', 'victory-era-travel'); ?></h3><p><?php esc_html_e('Our team is available every day from 8:00 to 21:00.', 'victory-era-travel'); ?></p><a class="button button--sun" href="tel:+840835261999"><?php esc_html_e('Call +84 835 261 999', 'victory-era-travel'); ?></a></div>
    </article></div></section>
</main>
<?php get_footer(); ?>
