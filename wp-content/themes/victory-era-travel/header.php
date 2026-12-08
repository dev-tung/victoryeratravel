<?php
// Set this filter to true to restore Vietnam Package in navigation and category filters.
$show_vietnam_package = (bool) apply_filters('vet_show_vietnam_package_navigation', false);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0051a3">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> id="top">
<?php wp_body_open(); ?>
<div class="topline"><div class="wrap"><span><?php esc_html_e('Discover Vietnam, one journey at a time.', 'victory-era-travel'); ?></span><div><?php esc_html_e('Need a hand planning?', 'victory-era-travel'); ?> &nbsp; <a href="tel:+840835261999">+84 835 261 999</a></div></div></div>
<header class="header">
    <div class="wrap header-inner">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Victory Era Travel home', 'victory-era-travel'); ?>">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-trim.png'); ?>" alt="">
            <span class="brand-name">VICTORY ERA TRAVEL<small>Your journey, our mission.</small></span>
        </a>
        <nav class="navigation" aria-label="<?php esc_attr_e('Main navigation', 'victory-era-travel'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>><?php esc_html_e('Home', 'victory-era-travel'); ?></a>
            <?php if ($show_vietnam_package) : ?><div class="nav-group"><details><summary aria-controls="vietnam-menu"><?php esc_html_e('Tours in Vietnam', 'victory-era-travel'); ?></summary></details><div class="dropdown" id="vietnam-menu"><a href="<?php echo esc_url(vet_product_category_url('vietnam-package')); ?>"><?php esc_html_e('Vietnam Package', 'victory-era-travel'); ?></a></div></div><?php endif; ?>
            <div class="nav-group"><details><summary aria-controls="halong-menu"><?php esc_html_e('Tours in Ha Long', 'victory-era-travel'); ?></summary></details><div class="dropdown" id="halong-menu"><a href="<?php echo esc_url(vet_product_category_url('halong-day-cruise')); ?>"><?php esc_html_e('Halong Day Cruises', 'victory-era-travel'); ?></a><a href="<?php echo esc_url(vet_product_category_url('halong-2n1d')); ?>"><?php esc_html_e('Halong Overnight Cruises', 'victory-era-travel'); ?></a></div></div>
            <div class="nav-group"><details><summary aria-controls="region-menu"><?php esc_html_e('Tours by Region', 'victory-era-travel'); ?></summary></details><div class="dropdown" id="region-menu"><a href="<?php echo esc_url(vet_product_category_url('southern-vietnam')); ?>"><?php esc_html_e('Southern Tours', 'victory-era-travel'); ?></a><a href="<?php echo esc_url(vet_product_category_url('northern-vietnam')); ?>"><?php esc_html_e('Northern Tours', 'victory-era-travel'); ?></a><a href="<?php echo esc_url(vet_product_category_url('central-vietnam')); ?>"><?php esc_html_e('Central Tours', 'victory-era-travel'); ?></a></div></div>
            <a href="<?php echo esc_url(vet_page_url('travel-guide', 49)); ?>"<?php echo vet_is_active_content_slug('travel-guide') ? ' aria-current="page"' : ''; ?>><?php esc_html_e('Travel Guide', 'victory-era-travel'); ?></a>
            <a href="<?php echo esc_url(vet_page_url('about-us', 45)); ?>"<?php echo vet_is_active_content_slug('about-us') ? ' aria-current="page"' : ''; ?>><?php esc_html_e('About Us', 'victory-era-travel'); ?></a>
            <a href="<?php echo esc_url(vet_page_url('contact', 2)); ?>"<?php echo vet_is_active_content_slug('contact') ? ' aria-current="page"' : ''; ?>><?php esc_html_e('Contact', 'victory-era-travel'); ?></a>
        </nav>
        <details class="mobile-nav">
            <summary aria-label="<?php esc_attr_e('Navigation menu', 'victory-era-travel'); ?>"><span class="menu-icon" aria-hidden="true"></span></summary>
            <nav class="mobile-panel" aria-label="<?php esc_attr_e('Mobile navigation', 'victory-era-travel'); ?>">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a>
                <?php if ($show_vietnam_package) : ?><details><summary><?php esc_html_e('Tours in Vietnam', 'victory-era-travel'); ?></summary><a href="<?php echo esc_url(vet_product_category_url('vietnam-package')); ?>"><?php esc_html_e('Vietnam Package', 'victory-era-travel'); ?></a></details><?php endif; ?>
                <details><summary><?php esc_html_e('Tours in Ha Long', 'victory-era-travel'); ?></summary><a href="<?php echo esc_url(vet_product_category_url('halong-day-cruise')); ?>"><?php esc_html_e('Halong Day Cruises', 'victory-era-travel'); ?></a><a href="<?php echo esc_url(vet_product_category_url('halong-2n1d')); ?>"><?php esc_html_e('Halong Overnight Cruises', 'victory-era-travel'); ?></a></details>
                <details><summary><?php esc_html_e('Tours by Region', 'victory-era-travel'); ?></summary><a href="<?php echo esc_url(vet_product_category_url('southern-vietnam')); ?>"><?php esc_html_e('Southern Tours', 'victory-era-travel'); ?></a><a href="<?php echo esc_url(vet_product_category_url('northern-vietnam')); ?>"><?php esc_html_e('Northern Tours', 'victory-era-travel'); ?></a><a href="<?php echo esc_url(vet_product_category_url('central-vietnam')); ?>"><?php esc_html_e('Central Tours', 'victory-era-travel'); ?></a></details>
                <a href="<?php echo esc_url(vet_page_url('travel-guide', 49)); ?>"><?php esc_html_e('Travel Guide', 'victory-era-travel'); ?></a>
                <a href="<?php echo esc_url(vet_page_url('about-us', 45)); ?>"><?php esc_html_e('About Us', 'victory-era-travel'); ?></a>
                <a href="<?php echo esc_url(vet_page_url('contact', 2)); ?>"><?php esc_html_e('Contact', 'victory-era-travel'); ?></a>
            </nav>
        </details>
    </div>
</header>
