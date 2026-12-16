<?php
/*
Template Name: Services overview
*/
// Lists the published child pages of this page (the services) with their Featured image and ACF short description.
$services = vet_service_pages();
get_header();
?>
<main class="services-overview">
    <section class="page-hero">
        <img src="<?php echo esc_url(has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'full') : get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt="">
        <div class="wrap">
            <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><span><?php the_title(); ?></span></nav>
            <p class="eyebrow"><?php esc_html_e('Travel services', 'victory-era-travel'); ?></p>
            <h1><?php the_title(); ?></h1>
            <?php while (have_posts()) : the_post(); ?><div class="services-overview__intro"><?php the_content(); ?></div><?php endwhile; ?>
        </div>
    </section>
    <section class="page-section"><div class="wrap">
        <div class="service-list">
            <?php foreach ($services as $service) : $eyebrow = vet_field('vet_service_eyebrow', $service->ID); ?>
                <article class="service-row">
                    <a class="service-row__image" href="<?php echo esc_url(get_permalink($service)); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url(vet_service_image_url($service->ID)); ?>" alt="" loading="lazy"></a>
                    <div class="service-row__body">
                        <?php if ($eyebrow) : ?><p class="eyebrow"><?php echo esc_html($eyebrow); ?></p><?php endif; ?>
                        <h2><a href="<?php echo esc_url(get_permalink($service)); ?>"><?php echo esc_html(get_the_title($service)); ?></a></h2>
                        <p><?php echo esc_html(vet_field('vet_service_summary', $service->ID)); ?></p>
                        <a class="button" href="<?php echo esc_url(get_permalink($service)); ?>"><?php esc_html_e('View details', 'victory-era-travel'); ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div></section>
    <section class="cta-band"><div class="wrap">
        <div><p class="eyebrow"><?php esc_html_e('Planning the whole trip?', 'victory-era-travel'); ?></p><h2><?php esc_html_e('Combine services with a tour', 'victory-era-travel'); ?></h2><p><?php esc_html_e('Tell us your plans and we will arrange visas, hotels and transport around your itinerary.', 'victory-era-travel'); ?></p></div>
        <a class="button button--sun" href="<?php echo esc_url(vet_page_url('contact', 2)); ?>"><?php esc_html_e('Contact our team', 'victory-era-travel'); ?></a>
    </div></section>
</main>
<?php get_footer(); ?>
