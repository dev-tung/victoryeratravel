<?php get_header(); ?>
<main>
    <section class="page-hero">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt="">
        <div class="wrap">
            <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><span><?php esc_html_e('About Us', 'victory-era-travel'); ?></span></nav>
            <p class="eyebrow"><?php esc_html_e('Your journey, our mission', 'victory-era-travel'); ?></p>
            <h1><?php esc_html_e('Welcome to beautiful Vietnam', 'victory-era-travel'); ?></h1>
            <p><?php esc_html_e('Meet the local team helping travelers discover Vietnam through thoughtful, customized journeys.', 'victory-era-travel'); ?></p>
        </div>
    </section>
    <section class="page-section"><div class="wrap"><article class="article-content">
        <h2><?php esc_html_e('Welcome to Victory Era Travel Company', 'victory-era-travel'); ?></h2>
        <p><?php esc_html_e("We are a local tour operator in Vietnam, providing private package tours across the country's best-known destinations and helping travelers customize a holiday around their interests and budget.", 'victory-era-travel'); ?></p>
        <div class="about-highlight">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/ha-giang.jpeg'); ?>" alt="<?php esc_attr_e('Mountain landscape in Northern Vietnam', 'victory-era-travel'); ?>" loading="lazy">
            <div><h2><?php esc_html_e('Local knowledge, personal journeys', 'victory-era-travel'); ?></h2><p><?php esc_html_e('Our team brings years of experience working with international travelers. We use our knowledge of the destinations to help guests plan memorable experiences and find options that suit their trip.', 'victory-era-travel'); ?></p><p><?php esc_html_e('From the first question to the details of your itinerary, our team is here to help you travel with confidence.', 'victory-era-travel'); ?></p></div>
        </div>
        <h2><?php esc_html_e('Here to help you plan', 'victory-era-travel'); ?></h2>
        <p><?php esc_html_e('Every journey is different. Tell us where you hope to go, what you would like to experience and the budget you have in mind. We will help you explore suitable tours and services.', 'victory-era-travel'); ?></p>
        <div class="page-cta"><h3><?php esc_html_e('Let us help shape your holiday', 'victory-era-travel'); ?></h3><p><?php esc_html_e('Reach out to our team to start planning your Vietnam journey.', 'victory-era-travel'); ?></p><a class="button button--sun" href="tel:+840835261999"><?php esc_html_e('Contact Victory Era Travel', 'victory-era-travel'); ?></a></div>
    </article></div></section>
</main>
<?php get_footer(); ?>
