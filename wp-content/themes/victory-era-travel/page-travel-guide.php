<?php get_header(); ?>
<main>
    <section class="page-hero">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt="">
        <div class="wrap">
            <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><span><?php esc_html_e('Travel Guide', 'victory-era-travel'); ?></span></nav>
            <p class="eyebrow"><?php esc_html_e('Plan with confidence', 'victory-era-travel'); ?></p>
            <h1><?php esc_html_e('Your Vietnam travel guide', 'victory-era-travel'); ?></h1>
            <p><?php esc_html_e('Destination inspiration and practical starting points for planning a journey through Vietnam.', 'victory-era-travel'); ?></p>
        </div>
    </section>
    <section class="page-section"><div class="wrap content-layout">
        <nav class="content-toc" aria-label="<?php esc_attr_e('On this page', 'victory-era-travel'); ?>">
            <h2><?php esc_html_e('Explore the guide', 'victory-era-travel'); ?></h2>
            <a href="#destinations"><?php esc_html_e('Destinations', 'victory-era-travel'); ?></a>
            <a href="#essentials"><?php esc_html_e('Essential guide', 'victory-era-travel'); ?></a>
            <a href="#getting-around"><?php esc_html_e('Getting around', 'victory-era-travel'); ?></a>
            <a href="#weather"><?php esc_html_e('Vietnam weather', 'victory-era-travel'); ?></a>
            <a href="#culture"><?php esc_html_e('Culture & inspiration', 'victory-era-travel'); ?></a>
        </nav>
        <article class="article-content">
            <p><?php esc_html_e('Vietnam is a country of varied landscapes, historic cities and regional cultures. Use this guide as a starting point, then shape your route around the places and experiences that matter most to you.', 'victory-era-travel'); ?></p>
            <h2 id="destinations"><?php esc_html_e('Destinations to discover', 'victory-era-travel'); ?></h2>
            <p><?php esc_html_e('From the mountains in the north to the river life of the south, each region offers a different pace and character.', 'victory-era-travel'); ?></p>
            <div class="guide-topics">
                <section class="guide-topic"><h3><?php esc_html_e('Northern Vietnam', 'victory-era-travel'); ?></h3><p><?php esc_html_e('Explore Hanoi, Ha Giang, Sapa, Ha Long Bay and the karst landscapes of Ninh Binh.', 'victory-era-travel'); ?></p><a href="<?php echo esc_url(vet_product_category_url('northern-vietnam')); ?>"><?php esc_html_e('Browse Northern tours', 'victory-era-travel'); ?></a></section>
                <section class="guide-topic"><h3><?php esc_html_e('Central Vietnam', 'victory-era-travel'); ?></h3><p><?php esc_html_e('Discover the heritage, coast and historic cities around Hue, Da Nang and Hoi An.', 'victory-era-travel'); ?></p><a href="<?php echo esc_url(vet_product_category_url('central-vietnam')); ?>"><?php esc_html_e('Browse Central tours', 'victory-era-travel'); ?></a></section>
                <section class="guide-topic"><h3><?php esc_html_e('Southern Vietnam', 'victory-era-travel'); ?></h3><p><?php esc_html_e('Plan time for Ho Chi Minh City, the Mekong Delta and the cooler highlands around Da Lat.', 'victory-era-travel'); ?></p><a href="<?php echo esc_url(vet_product_category_url('southern-vietnam')); ?>"><?php esc_html_e('Browse Southern tours', 'victory-era-travel'); ?></a></section>
            </div>
            <h2 id="essentials"><?php esc_html_e('Before you travel', 'victory-era-travel'); ?></h2>
            <p><?php esc_html_e('Entry requirements depend on your nationality and travel dates. Check current visa and passport rules with official government sources before booking flights. Keep copies of key travel documents and confirm what is included in each tour.', 'victory-era-travel'); ?></p>
            <p><?php esc_html_e('The local currency is the Vietnamese dong (VND). Payment methods can vary between cities and smaller destinations, so check your plans in advance and carry a suitable way to pay for day-to-day expenses.', 'victory-era-travel'); ?></p>
            <h2 id="getting-around"><?php esc_html_e('Getting around', 'victory-era-travel'); ?></h2>
            <p><?php esc_html_e('Domestic flights, trains, coaches, taxis and private transfers connect major destinations. Travel time can vary with traffic, road conditions and season; allow a comfortable buffer when connecting between services.', 'victory-era-travel'); ?></p>
            <h2 id="weather"><?php esc_html_e('Vietnam weather by month', 'victory-era-travel'); ?></h2>
            <p><?php esc_html_e('Weather differs across the country and between regions. When planning a multi-region itinerary, check local forecasts for each stop and pack for changing conditions rather than relying on a single national forecast.', 'victory-era-travel'); ?></p>
            <h2 id="culture"><?php esc_html_e('Culture & inspiration', 'victory-era-travel'); ?></h2>
            <p><?php esc_html_e('Respectful travel starts with curiosity: learn a few local greetings, follow guidance at cultural and religious sites, and ask before photographing people. Leave space in your itinerary for local food, markets and everyday life along the way.', 'victory-era-travel'); ?></p>
            <div class="page-cta"><h3><?php esc_html_e('Ready to explore?', 'victory-era-travel'); ?></h3><p><?php esc_html_e('Find a route that fits your interests and travel pace.', 'victory-era-travel'); ?></p><a class="button button--sun" href="<?php echo esc_url(vet_product_category_url('vietnam-package')); ?>"><?php esc_html_e('Browse Vietnam tours', 'victory-era-travel'); ?></a></div>
        </article>
    </div></section>
</main>
<?php get_footer(); ?>
