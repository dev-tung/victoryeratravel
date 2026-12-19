<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#36261b">
    <script>document.documentElement.classList.add('js');</script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> id="top">
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="topbar"><div class="wrap topbar-inner"><span><i aria-hidden="true">◆</i> THE SIGNATURE CRUISE OF THE DIAMOND ERA COLLECTION</span><a href="tel:+84824352222">Legend reservations &nbsp; +84 824 352 222</a></div></div>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="<?php echo esc_url(del_url()); ?>" aria-label="Diamond Era Legend Cruise home"><img src="<?php echo esc_url(del_media('diamond-mark.png')); ?>" alt=""><span class="brand-text"><strong>DIAMOND ERA LEGEND CRUISE</strong><small>SIGNATURE COLLECTION</small></span></a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav"><span></span><span></span><span class="sr-only">Toggle navigation</span></button>
        <nav class="navigation" id="primary-nav" aria-label="Main navigation">
            <a href="<?php echo esc_url(del_url()); ?>">Home</a>
            <a href="<?php echo esc_url(del_url('cruise')); ?>">The Cruise</a>
            <a href="<?php echo esc_url(del_url('itinerary')); ?>">The Itinerary</a>
            <a href="<?php echo esc_url(del_url('policy')); ?>">Policy</a>
            <a href="<?php echo esc_url(del_url('contact-us')); ?>">Contact</a>
            <a class="nav-button" href="<?php echo esc_url(del_url('book-now')); ?>">Reserve the Legend <span aria-hidden="true"><?php echo del_arrow_icon(); ?></span></a>
        </nav>
    </div>
</header>
