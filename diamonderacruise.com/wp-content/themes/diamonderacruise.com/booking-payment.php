<?php
// Online payment for the booking form. A ship/package with a price set under Appearance > Giá tour becomes
// payable: dec_handle_booking() creates a WooCommerce order and sends the guest to its order-pay page, where the
// 9Pay Gateway plugin (wp-content/plugins/9pay-gateway) takes over. Unpriced ships stay enquiry-only.
if (!defined('ABSPATH')) {
    exit;
}

const DEC_PAYMENT_GATEWAY = 'ninepay-gateway';

function dec_price_defaults()
{
    return array('adult' => 0, 'child' => 0, 'infant_extra' => 0);
}

// Prices per ship and package in the WooCommerce store currency; an adult price of 0 means "not sold online".
function dec_ship_prices($ship)
{
    $all = get_option('dec_tour_prices', array());
    $saved = isset($all[$ship]) && is_array($all[$ship]) ? $all[$ship] : array();
    $prices = array();
    foreach (array_keys(dec_packages()) as $package) {
        $prices[$package] = wp_parse_args(isset($saved[$package]) && is_array($saved[$package]) ? $saved[$package] : array(), dec_price_defaults());
    }
    return $prices;
}

// Lowest–highest adult price across a ship's packages, e.g. "$35–$47", shown on the itinerary page.
// Works without online payment; empty when no adult price is set.
function dec_adult_price_range($ship)
{
    $adult = array_filter(array_map('floatval', wp_list_pluck(dec_ship_prices($ship), 'adult')));
    if (!$adult) {
        return '';
    }
    $symbol = function_exists('get_woocommerce_currency_symbol') ? html_entity_decode(get_woocommerce_currency_symbol()) : '$';
    $format = function ($amount) use ($symbol) {
        return $symbol . number_format_i18n($amount, floor($amount) == $amount ? 0 : 2);
    };
    $min = min($adult);
    $max = max($adult);
    return $min === $max ? $format($min) : $format($min) . '–' . $format($max);
}

function dec_payment_gateway()
{
    if (!function_exists('WC') || !WC()->payment_gateways()) {
        return null;
    }
    $gateways = WC()->payment_gateways()->payment_gateways();
    $gateway = isset($gateways[DEC_PAYMENT_GATEWAY]) ? $gateways[DEC_PAYMENT_GATEWAY] : null;
    return $gateway && $gateway->enabled === 'yes' && $gateway->get_option('merchant_key') && $gateway->get_option('merchant_secret_key') ? $gateway : null;
}

// Ship => package => adult/child/infant prices, for the live total in site.js. Empty when nothing is payable.
function dec_payable_prices()
{
    if (!dec_payment_gateway()) {
        return array();
    }
    $payable = array();
    foreach (dec_visible_ships() as $ship => $info) {
        foreach (dec_ship_prices($ship) as $package => $prices) {
            if ($prices['adult'] > 0) {
                $payable[$ship]['packages'][$package] = array_map('floatval', $prices);
            }
        }
    }
    return $payable;
}

function dec_price_format()
{
    return array('symbol' => html_entity_decode(get_woocommerce_currency_symbol()), 'decimals' => wc_get_price_decimals(), 'thousand' => wc_get_price_thousand_separator(), 'decimal' => wc_get_price_decimal_separator(), 'position' => get_option('woocommerce_currency_pos', 'left'));
}

function dec_format_price($amount)
{
    return html_entity_decode(wp_strip_all_tags(wc_price($amount)));
}

// Price breakdown for validated form values, or null when the ship/package is not sold online. Keep in sync with site.js.
function dec_booking_quote($values)
{
    $payable = dec_payable_prices();
    if (!isset($payable[$values['ship']]['packages'][$values['package']])) {
        return null;
    }
    $rules = $payable[$values['ship']]['packages'][$values['package']];
    $adult = $rules['adult'];
    $child = $rules['child'];
    $adults = (int) $values['adults'];
    $children = (int) $values['children'];
    $infants = (int) $values['infants'];
    // The first child aged 0–4 travels free; each further one pays the infant supplement.
    $paid_infants = max(0, $infants - 1);
    $lines = array('Adults (9+)' => $adults . ' × ' . dec_format_price($adult));
    if ($children) {
        $lines['Children (5–8)'] = $children . ' × ' . dec_format_price($child);
    }
    if ($infants) {
        $lines['Children (0–4)'] = $paid_infants ? '1 free, ' . $paid_infants . ' × ' . dec_format_price($rules['infant_extra']) : '1 free';
    }
    return array('lines' => $lines, 'total' => $adults * $adult + $children * $child + $paid_infants * $rules['infant_extra']);
}

// Matches the free-text "Country of residence" to a WooCommerce country code, e.g. "vietnam" => VN.
function dec_country_code($country)
{
    $country = strtolower(trim($country));
    foreach (WC()->countries->get_countries() as $code => $name) {
        $name = strtolower(trim(preg_replace('/\s*\(.*\)$/', '', html_entity_decode($name))));
        if ($country === strtolower($code) || $country === $name) {
            return $code;
        }
    }
    return '';
}

// Creates the pending order the guest pays on the order-pay page. Returns the order or WP_Error.
function dec_create_booking_order($values, $quote)
{
    $ships = dec_ships();
    $order = wc_create_order(array('created_via' => 'dec_booking'));
    if (is_wp_error($order)) {
        return $order;
    }
    $item = new WC_Order_Item_Product();
    $item->set_name($ships[$values['ship']]['name'] . ' – Ha Long Bay day cruise');
    $item->set_quantity(1);
    $item->set_subtotal($quote['total']);
    $item->set_total($quote['total']);
    $item->add_meta_data('Departure date', date_i18n('j F Y', strtotime($values['date'])));
    $item->add_meta_data('Transfer', dec_packages()[$values['package']]);
    // Item meta shows on the admin order screen, the Order Received page and the order emails.
    if ($values['pickup'] !== '') {
        $item->add_meta_data('Pickup address', $values['pickup']);
    }
    foreach ($quote['lines'] as $label => $summary) {
        $item->add_meta_data($label, $summary);
    }
    $order->add_item($item);
    $order->set_billing_first_name($values['first_name']);
    $order->set_billing_last_name($values['last_name']);
    $order->set_billing_email($values['email']);
    $order->set_billing_phone($values['phone']);
    $order->set_billing_country(dec_country_code($values['country']));
    $order->set_customer_note($values['message']);
    $order->set_payment_method(dec_payment_gateway());
    $order->update_meta_data('_dec_booking', $values);
    $order->calculate_totals(false);
    $order->save();
    $order->add_order_note('Country of residence: ' . $values['country']);
    return $order;
}

// WooCommerce asks guests to re-enter their email on the pay/thank-you pages 10 minutes after the order is created;
// a 9Pay session can take longer than that.
add_filter('woocommerce_order_email_verification_grace_period', function ($grace, $order) {
    return $order instanceof WC_Order && $order->get_created_via() === 'dec_booking' ? max($grace, HOUR_IN_SECONDS) : $grace;
}, 10, 2);

// Paid bookings go to the same inbox as enquiries.
add_filter('woocommerce_email_recipient_new_order', function ($recipient, $order) {
    return $order instanceof WC_Order && $order->get_created_via() === 'dec_booking' ? dec_config('DEC_BOOKING_EMAIL', 'booking@diamonderacruise.com') : $recipient;
}, 10, 2);

// Most guests are international, so list the international card option first in 9Pay's method picker.
add_filter('woocommerce_form_field_args', function ($args, $key) {
    if ($key === 'ninepay_payment_method' && isset($args['options']['CREDIT_CARD'])) {
        $args['options'] = array('CREDIT_CARD' => $args['options']['CREDIT_CARD']) + $args['options'];
    }
    return $args;
}, 10, 2);

function dec_sanitize_prices($value)
{
    $clean = array();
    foreach (array_keys(dec_ships()) as $ship) {
        foreach (array_keys(dec_packages()) as $package) {
            foreach (dec_price_defaults() as $key => $default) {
                $raw = isset($value[$ship][$package][$key]) ? $value[$ship][$package][$key] : null;
                $clean[$ship][$package][$key] = is_numeric($raw) ? max(0, (float) $raw) : $default;
            }
        }
    }
    return $clean;
}

add_action('admin_init', function () {
    register_setting('dec_price_settings', 'dec_tour_prices', array('type' => 'array', 'sanitize_callback' => 'dec_sanitize_prices', 'default' => array()));
});

function dec_price_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $labels = array(
        'adult' => 'Người lớn (từ 9 tuổi)',
        'child' => 'Trẻ 5–8 tuổi',
        'infant_extra' => 'Trẻ 0–4 tuổi, từ bé thứ hai trở đi (mỗi bé)',
    );
    $currency = function_exists('get_woocommerce_currency') ? get_woocommerce_currency() : '';
    ?>
    <div class="wrap">
        <h1>Diamond Era Cruise — Giá tour &amp; thanh toán online</h1>
        <p>Giá tính theo đơn vị tiền của WooCommerce<?php echo $currency ? ' (<strong>' . esc_html($currency) . '</strong>)' : ''; ?>. Bé 0–4 tuổi đầu tiên luôn miễn phí. Để giá người lớn = 0 thì gói đó chỉ nhận yêu cầu tư vấn, không thanh toán online.</p>
        <p>Giá người lớn thấp nhất – cao nhất của Diamond Era Cruise được hiển thị trên trang The Itinerary (ví dụ $35–$47); để tất cả bằng 0 thì ô giá được ẩn.</p>
        <?php if (!function_exists('WC')) : ?>
            <div class="notice notice-error inline"><p>WooCommerce chưa được kích hoạt nên khách chưa thể thanh toán online.</p></div>
        <?php elseif (!dec_payment_gateway()) : ?>
            <div class="notice notice-warning inline"><p>Cổng 9Pay chưa bật hoặc chưa nhập Mã đại lý / Mã bảo mật nên khách chưa thể thanh toán online. <a href="<?php echo esc_url(admin_url('admin.php?page=wc-settings&tab=checkout&section=' . DEC_PAYMENT_GATEWAY)); ?>">Cấu hình 9Pay</a></p></div>
        <?php endif; ?>
        <form action="options.php" method="post">
            <?php settings_fields('dec_price_settings'); ?>
            <?php foreach (dec_ships() as $ship => $info) : ?>
                <h2><?php echo esc_html($info['name']); ?><?php echo dec_ship_visible($ship) ? '' : ' <small>(đang ẩn trên website)</small>'; ?></h2>
                <?php foreach (dec_ship_prices($ship) as $package => $prices) : ?>
                    <h3><?php echo esc_html(dec_packages()[$package]); ?></h3>
                    <table class="form-table" role="presentation">
                        <?php foreach ($labels as $key => $label) : $id = 'dec-price-' . $ship . '-' . $package . '-' . $key; ?>
                            <tr><th scope="row"><label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label></th><td>
                                <input id="<?php echo esc_attr($id); ?>" name="dec_tour_prices[<?php echo esc_attr($ship); ?>][<?php echo esc_attr($package); ?>][<?php echo esc_attr($key); ?>]" type="number" min="0" step="any" class="regular-text" value="<?php echo esc_attr($prices[$key]); ?>">
                            </td></tr>
                        <?php endforeach; ?>
                    </table>
                <?php endforeach; ?>
            <?php endforeach; ?>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

add_action('admin_menu', function () {
    add_theme_page('Giá tour', 'Giá tour', 'manage_options', 'dec-prices', 'dec_price_settings_page');
});
