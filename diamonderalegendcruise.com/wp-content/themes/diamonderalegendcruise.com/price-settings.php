<?php
// Tour prices entered under Appearance > Giá tour and listed on the itinerary page.
// The booking form stays enquiry-only: online payment (9Pay) is not connected on this site yet.
if (!defined('ABSPATH')) {
    exit;
}

function del_price_defaults()
{
    return array('adult' => 0, 'child' => 0, 'infant_extra' => 0);
}

// Package => adult/child/infant prices in USD; an adult price of 0 means the package has no published price.
function del_prices()
{
    $saved = get_option('del_tour_prices', array());
    $prices = array();
    foreach (array_keys(del_packages()) as $package) {
        $prices[$package] = wp_parse_args(isset($saved[$package]) && is_array($saved[$package]) ? $saved[$package] : array(), del_price_defaults());
    }
    return $prices;
}

// Only the packages with an adult price, for the public price list.
function del_published_prices()
{
    return array_filter(del_prices(), function ($prices) {
        return $prices['adult'] > 0;
    });
}

function del_format_price($amount)
{
    $amount = (float) $amount;
    return '$' . number_format_i18n($amount, floor($amount) == $amount ? 0 : 2);
}

function del_sanitize_prices($value)
{
    $clean = array();
    foreach (array_keys(del_packages()) as $package) {
        foreach (del_price_defaults() as $key => $default) {
            $raw = isset($value[$package][$key]) ? $value[$package][$key] : null;
            $clean[$package][$key] = is_numeric($raw) ? max(0, (float) $raw) : $default;
        }
    }
    return $clean;
}

add_action('admin_init', function () {
    register_setting('del_price_settings', 'del_tour_prices', array('type' => 'array', 'sanitize_callback' => 'del_sanitize_prices', 'default' => array()));
});

function del_price_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $labels = array(
        'adult' => 'Người lớn (từ 9 tuổi)',
        'child' => 'Trẻ 5–8 tuổi',
        'infant_extra' => 'Trẻ 0–4 tuổi, từ bé thứ hai trở đi (mỗi bé)',
    );
    ?>
    <div class="wrap">
        <h1>Diamond Era Legend Cruise — Giá tour</h1>
        <p>Giá tính theo <strong>USD</strong> cho mỗi khách. Bé 0–4 tuổi đầu tiên luôn miễn phí. Giá được hiển thị ở mục "Before you book" trên trang The Itinerary.</p>
        <p>Để giá người lớn = 0 thì gói đó không hiển thị giá; nếu tất cả các gói đều = 0, website giữ dòng "giá được báo riêng". Giá trẻ em = 0 sẽ hiện là "on request". Website chưa có thanh toán online, khách vẫn gửi yêu cầu đặt tour qua form.</p>
        <form action="options.php" method="post">
            <?php settings_fields('del_price_settings'); ?>
            <?php foreach (del_prices() as $package => $prices) : ?>
                <h2><?php echo esc_html(del_packages()[$package]); ?></h2>
                <table class="form-table" role="presentation">
                    <?php foreach ($labels as $key => $label) : $id = 'del-price-' . $package . '-' . $key; ?>
                        <tr><th scope="row"><label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label></th><td>
                            <input id="<?php echo esc_attr($id); ?>" name="del_tour_prices[<?php echo esc_attr($package); ?>][<?php echo esc_attr($key); ?>]" type="number" min="0" step="any" class="regular-text" value="<?php echo esc_attr($prices[$key]); ?>">
                        </td></tr>
                    <?php endforeach; ?>
                </table>
            <?php endforeach; ?>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

add_action('admin_menu', function () {
    add_theme_page('Giá tour', 'Giá tour', 'manage_options', 'del-prices', 'del_price_settings_page');
});
