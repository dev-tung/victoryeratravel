<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d2735">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> id="top">
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="topbar"><div class="wrap topbar-inner"><span>HA LONG BAY, VIETNAM</span><a href="tel:+84824352222">Reservations &nbsp; +84 824 352 222</a></div></div>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="<?php echo esc_url(dec_url()); ?>" aria-label="Diamond Era Cruise home"><img src="<?php echo esc_url(dec_media('diamond-mark.png')); ?>" alt=""><span class="brand-text"><strong>DIAMOND ERA CRUISE</strong></span></a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav"><span></span><span></span><span class="sr-only">Toggle navigation</span></button>
        <nav class="navigation" id="primary-nav" aria-label="Main navigation">
            <?php $dec_nav_ships = dec_visible_ships(); ?>
            <a href="<?php echo esc_url(dec_url()); ?>">Home</a>
            <?php if (count($dec_nav_ships) > 1) : ?>
            <a href="<?php echo esc_url(dec_url() . '#fleet'); ?>">Our fleet</a>
            <?php else : $dec_nav_ship = reset($dec_nav_ships); ?>
            <a href="<?php echo esc_url(dec_url($dec_nav_ship['page'])); ?>">The Cruise</a>
            <?php endif; ?>
            <?php if (dec_ship_visible('diamond')) : ?><a href="<?php echo esc_url(dec_url('itinerary')); ?>">The Itinerary</a><?php endif; ?>
            <a href="<?php echo esc_url(dec_url('policy')); ?>">Policy</a>
            <a href="<?php echo esc_url(dec_url('contact-us')); ?>">Contact</a>
            <a class="nav-button" href="<?php echo esc_url(dec_url('book-now')); ?>">Book your journey <span aria-hidden="true"><?php echo dec_arrow_icon(); ?></span></a>
        </nav>
    </div>
</header>
