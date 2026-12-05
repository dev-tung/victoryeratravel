<?php
$product_id = isset($_GET['product_id']) ? absint(wp_unslash($_GET['product_id'])) : 0;
$product = $product_id ? get_post($product_id) : null;
if (!$product || $product->post_type !== 'product' || $product->post_status !== 'publish') {
    $product = null;
}

$product_name = $product ? get_the_title($product) : __('Choose a tour or cruise', 'victory-era-travel');
$product_price = $product ? vet_price_display($product->ID) : '';
$display_price = $product_price;
if ($display_price !== '' && stripos($display_price, 'person') === false) {
    $display_price .= ' / person';
}
$product_image = $product ? vet_image_url($product->ID) : get_template_directory_uri() . '/assets/images/banner.jpg';

get_header();
?>
<main>
    <section class="page-hero">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner.jpg'); ?>" alt="">
        <div class="wrap">
            <nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumb', 'victory-era-travel'); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'victory-era-travel'); ?></a><span>/</span><span><?php esc_html_e('Booking Form', 'victory-era-travel'); ?></span></nav>
            <p class="eyebrow"><?php esc_html_e('Request your journey', 'victory-era-travel'); ?></p>
            <h1><?php esc_html_e('Booking Form', 'victory-era-travel'); ?></h1>
            <p><?php esc_html_e('Complete the details below and our team will confirm availability and the final price.', 'victory-era-travel'); ?></p>
        </div>
    </section>
    <section class="page-section"><div class="wrap">
        <div class="booking-layout">
            <aside class="booking-selected" aria-label="<?php esc_attr_e('Selected tour', 'victory-era-travel'); ?>">
                <img id="booking-product-image" src="<?php echo esc_url($product_image); ?>" alt="<?php echo esc_attr($product_name); ?>">
                <div class="booking-selected__body">
                    <p class="eyebrow"><?php esc_html_e('Your selection', 'victory-era-travel'); ?></p>
                    <h2 id="booking-product-name"><?php echo esc_html($product_name); ?></h2>
                    <p class="booking-selected__price"><?php esc_html_e('Price', 'victory-era-travel'); ?><strong id="booking-product-price"><?php echo $display_price !== '' ? esc_html($display_price) : esc_html__('To be confirmed', 'victory-era-travel'); ?></strong></p>
                </div>
            </aside>
            <form class="booking-form" id="booking-form">
                <div class="booking-form__head">
                    <p class="eyebrow"><?php esc_html_e('Traveller details', 'victory-era-travel'); ?></p>
                    <h2><?php esc_html_e('Send booking request', 'victory-era-travel'); ?></h2>
                </div>
                <div class="booking-form__grid">
                    <label><?php esc_html_e('First name', 'victory-era-travel'); ?><input type="text" name="first_name" autocomplete="given-name" required></label>
                    <label><?php esc_html_e('Last name', 'victory-era-travel'); ?><input type="text" name="last_name" autocomplete="family-name" required></label>
                    <label><?php esc_html_e('Email address', 'victory-era-travel'); ?><input type="email" name="email" autocomplete="email" required></label>
                    <label><?php esc_html_e('Phone number', 'victory-era-travel'); ?><input type="tel" name="phone" autocomplete="tel" required></label>
                    <label><?php esc_html_e('Number of adults', 'victory-era-travel'); ?><select name="adults" required><option value="1">1 adult</option><option value="2" selected>2 adults</option><option value="3">3 adults</option><option value="4">4 adults</option><option value="5">5 adults</option><option value="6">6 adults</option><option value="7">7 adults</option><option value="8">8 adults</option><option value="9">9+ adults</option></select></label>
                    <label><?php esc_html_e('Number of children', 'victory-era-travel'); ?><select name="children"><option value="0" selected>0 children</option><option value="1">1 child</option><option value="2">2 children</option><option value="3">3 children</option><option value="4">4 children</option><option value="5">5+ children</option></select></label>
                    <label class="booking-form__full"><?php esc_html_e('Departure date', 'victory-era-travel'); ?><input type="date" name="departure_date" required></label>
                    <label class="booking-form__full"><?php esc_html_e('Special request', 'victory-era-travel'); ?><textarea name="special_request" rows="5" placeholder="<?php esc_attr_e('Dietary requirements, pickup location, hotel name, room preference or other requests...', 'victory-era-travel'); ?>"></textarea></label>
                </div>
                <input type="hidden" name="product" value="<?php echo esc_attr($product_name); ?>">
                <input type="hidden" name="price" value="<?php echo esc_attr($product_price); ?>">
                <button class="button button--sun" type="submit"><?php esc_html_e('Request booking', 'victory-era-travel'); ?></button>
                <p class="booking-form__note" id="booking-status" aria-live="polite"><?php esc_html_e('We will use your details only to respond to this booking request.', 'victory-era-travel'); ?></p>
            </form>
        </div>
    </div></section>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('booking-form');
    var departureDate = form.querySelector('input[name="departure_date"]');
    departureDate.min = new Date().toISOString().split('T')[0];

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        var data = new FormData(form);
        var productName = data.get('product');
        var productPrice = data.get('price');
        var subject = 'Booking request - ' + productName;
        var body = [
            'Booking request',
            '',
            'Product: ' + productName,
            'Price: ' + (productPrice || 'To be confirmed'),
            'First name: ' + data.get('first_name'),
            'Last name: ' + data.get('last_name'),
            'Email: ' + data.get('email'),
            'Phone: ' + data.get('phone'),
            'Adults: ' + data.get('adults'),
            'Children: ' + data.get('children'),
            'Departure date: ' + data.get('departure_date'),
            'Special request: ' + (data.get('special_request') || 'None')
        ].join('\n');
        document.getElementById('booking-status').textContent = 'Opening your email app to send the booking request...';
        window.location.href = 'mailto:info@victoryeratravel.com?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);
    });
});
</script>
<?php get_footer(); ?>
