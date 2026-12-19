<?php
if (!defined('ABSPATH')) {
    exit;
}

function dec_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action('after_setup_theme', 'dec_setup');

function dec_routes()
{
    add_rewrite_rule('^itinerary\.html/?$', 'index.php?dec_page=itinerary', 'top');
    add_rewrite_rule('^contact-us/cruise/?$', 'index.php?dec_page=cruise', 'top');
    add_rewrite_rule('^(cruise|legend-cruise|policy|contact-us|book-now)/?$', 'index.php?dec_page=$matches[1]', 'top');
}
add_action('init', 'dec_routes');
add_action('after_switch_theme', function () {
    dec_routes();
    flush_rewrite_rules();
    update_option('dec_routes_version', '2');
});
add_action('init', function () {
    if (get_option('dec_routes_version') !== '2') {
        flush_rewrite_rules(false);
        update_option('dec_routes_version', '2');
    }
}, 20);
add_filter('query_vars', function ($vars) {
    $vars[] = 'dec_page';
    return $vars;
});

function dec_page()
{
    $page = get_query_var('dec_page');
    return in_array($page, array('itinerary', 'cruise', 'legend-cruise', 'policy', 'contact-us', 'book-now'), true) ? $page : '';
}

function dec_ships()
{
    return array(
        'diamond' => array('name' => 'Diamond Era Cruise', 'page' => 'cruise'),
        'legend' => array('name' => 'Diamond Era Legend Cruise', 'page' => 'legend-cruise'),
    );
}

// Transfer preference options on the booking form; the key is what the form submits.
function dec_packages()
{
    return array(
        'halong' => 'Ha Long Package (Tuan Chau International Marina Port)',
        'hanoi_limousine' => 'Ha Noi Package By Limousine Bus',
        'hanoi_shuttle' => 'Ha Noi Package By Shuttle Bus',
    );
}

function dec_visible_ships()
{
    $selection = get_option('dec_ship_visibility', 'diamond');
    $ships = dec_ships();
    return $selection === 'both' ? $ships : array_intersect_key($ships, array($selection => true));
}

function dec_ship_visible($ship)
{
    $ships = dec_visible_ships();
    return isset($ships[$ship]);
}

function dec_booking_for_ship($ship)
{
    if ($ship === 'legend') {
        return dec_legend_url('book-now/') . '#booking';
    }
    return add_query_arg('ship', $ship, dec_url('book-now')) . '#booking';
}

// Diamond Era Legend Cruise has its own website. Override with DEC_LEGEND_URL in wp-config.php (e.g. for local Docker).
function dec_legend_url($path = '')
{
    return trailingslashit(dec_config('DEC_LEGEND_URL', 'https://diamonderalegendcruise.com')) . $path;
}

function dec_sanitize_visibility($value)
{
    if (is_string($value) && in_array($value, array('both', 'diamond', 'legend'), true)) {
        return $value;
    }
    add_settings_error('dec_ship_visibility', 'invalid_visibility', __('Please select a valid display option.', 'diamond-era-cruise'));
    return get_option('dec_ship_visibility', 'diamond');
}

function dec_register_settings()
{
    register_setting('dec_fleet_settings', 'dec_ship_visibility', array(
        'type' => 'string',
        'sanitize_callback' => 'dec_sanitize_visibility',
        'default' => 'diamond',
    ));
}
add_action('admin_init', 'dec_register_settings');

function dec_fleet_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $selection = get_option('dec_ship_visibility', 'diamond');
    ?>
    <div class="wrap">
        <h1>Diamond Era Cruise — Hiển thị tàu</h1>
        <p>Chọn tàu hiển thị trên toàn website. Tàu bị ẩn sẽ không xuất hiện trong form đặt tour và trang chi tiết sẽ không truy cập được.</p>
        <form action="options.php" method="post">
            <?php settings_fields('dec_fleet_settings'); ?>
            <table class="form-table" role="presentation"><tr><th scope="row"><label for="dec-ship-visibility">Tàu hiển thị</label></th><td>
                <select id="dec-ship-visibility" name="dec_ship_visibility">
                    <option value="both" <?php selected($selection, 'both'); ?>>Cả hai tàu</option>
                    <option value="diamond" <?php selected($selection, 'diamond'); ?>>Chỉ Diamond Era Cruise</option>
                    <option value="legend" <?php selected($selection, 'legend'); ?>>Chỉ Diamond Era Legend Cruise</option>
                </select>
                <p class="description">Diamond Era Legend Cruise có website riêng (<?php echo esc_html(dec_legend_url()); ?>); các link Legend trên website này đều dẫn sang đó.</p>
            </td></tr></table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

add_action('admin_menu', function () {
    add_theme_page('Hiển thị tàu', 'Hiển thị tàu', 'manage_options', 'dec-fleet', 'dec_fleet_settings_page');
});

function dec_page_available($page)
{
    return !in_array($page, array('cruise', 'itinerary'), true) || dec_ship_visible('diamond');
}

function dec_url($page = '')
{
    if ($page === '') {
        return home_url('/');
    }
    if ($page === 'legend-cruise') {
        return dec_legend_url();
    }
    if (!get_option('permalink_structure')) {
        return add_query_arg('dec_page', $page, home_url('/'));
    }
    return home_url('/' . ($page === 'itinerary' ? 'itinerary.html' : $page . '/'));
}

add_filter('redirect_canonical', function ($redirect) {
    return dec_page() ? false : $redirect;
});
// The old /legend-cruise/ page now lives on the Legend website.
add_action('template_redirect', function () {
    if (dec_page() === 'legend-cruise') {
        wp_redirect(dec_legend_url(), 301);
        exit;
    }
});
add_filter('template_include', function ($template) {
    if (dec_page()) {
        if (!dec_page_available(dec_page())) {
            global $wp_query;
            $wp_query->set_404();
            status_header(404);
            nocache_headers();
            $not_found = get_404_template();
            return $not_found ? $not_found : get_template_directory() . '/index.php';
        }
        status_header(200);
        return get_template_directory() . '/cruise-page.php';
    }
    return $template;
}, 99);
add_filter('pre_get_document_title', function ($title) {
    $titles = array('itinerary' => 'The Itinerary', 'cruise' => 'Diamond Era Cruise', 'policy' => 'Cancellation Policy', 'contact-us' => 'Contact Us', 'book-now' => 'Book Now');
    $page = dec_page();
    return $page ? $titles[$page] . ' | Diamond Era Cruise' : $title;
});

function dec_assets()
{
    $dir = get_template_directory();
    $uri = get_template_directory_uri();
    wp_enqueue_style('dec-design', $uri . '/assets/design.css', array(), (string) filemtime($dir . '/assets/design.css'));
    wp_enqueue_script('dec-site', $uri . '/assets/site.js', array(), (string) filemtime($dir . '/assets/site.js'), true);
}
add_action('wp_enqueue_scripts', 'dec_assets');

function dec_media($file)
{
    return get_template_directory_uri() . '/assets/' . $file;
}

function dec_arrow_icon()
{
    return '<svg class="dec-arrow-icon" aria-hidden="true" focusable="false" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 11 11 5M5 5h6v6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

function dec_arrow_down_icon()
{
    return '<svg class="dec-arrow-icon dec-arrow-icon--down" aria-hidden="true" focusable="false" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 3v10m-3.5-3.5L8 13l3.5-3.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

function dec_booking_url($status, $fields = array())
{
    $args = array('booking' => $status);
    if ($fields) {
        $args['fields'] = implode(',', $fields);
    }
    return add_query_arg($args, dec_url('book-now')) . '#booking';
}

function dec_booking_messages()
{
    return array('sent' => 'Your enquiry has been sent. Our team will be in touch.', 'payment' => 'Taking you to secure payment…', 'failed' => 'Your enquiry could not be sent. Please contact us by phone or email.', 'expired' => 'The form expired. Please refresh the page and complete it again.', 'invalid' => 'Please correct the highlighted fields below.');
}

function dec_booking_field_labels()
{
    return array('ship' => 'Cruise', 'first_name' => 'First name', 'last_name' => 'Last name', 'email' => 'Email', 'phone' => 'Phone number', 'country' => 'Country of residence', 'date' => 'Departure date', 'adults' => 'Adults (9+)', 'children' => 'Children (5–8)', 'infants' => 'Children (0–4)', 'package' => 'Transfer preference', 'pickup' => 'Pickup address');
}

// Ha Noi packages include hotel pick-up, so they need an address; Ha Long guests meet the boat at the marina.
function dec_package_needs_pickup($package)
{
    return strpos((string) $package, 'hanoi_') === 0;
}

// Field => message for every field that fails validation. Keep in sync with the checks in site.js.
function dec_booking_errors($values)
{
    $errors = array();
    if (!dec_ship_visible($values['ship'])) {
        $errors['ship'] = 'Please choose a cruise.';
    }
    if (!$values['first_name']) {
        $errors['first_name'] = 'Please enter your first name.';
    }
    if (!$values['last_name']) {
        $errors['last_name'] = 'Please enter your last name.';
    }
    if (!$values['email']) {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!is_email($values['email'])) {
        $errors['email'] = 'Please enter a valid email address, e.g. name@example.com.';
    }
    if (!$values['phone']) {
        $errors['phone'] = 'Please enter your phone number.';
    } elseif (!preg_match('/^\+?[0-9 ().-]{6,50}$/', $values['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number (at least 6 digits), e.g. +84 824 352 222.';
    }
    if (!$values['country']) {
        $errors['country'] = 'Please enter your country of residence.';
    }
    $date = DateTime::createFromFormat('!Y-m-d', $values['date']);
    if (!$values['date']) {
        $errors['date'] = 'Please choose a departure date.';
    } elseif (!$date || $date->format('Y-m-d') !== $values['date']) {
        $errors['date'] = 'Please choose a valid departure date.';
    } elseif ($values['date'] < current_time('Y-m-d')) {
        $errors['date'] = 'The departure date cannot be in the past.';
    }
    if (!ctype_digit($values['adults']) || (int) $values['adults'] < 1 || (int) $values['adults'] > 130) {
        $errors['adults'] = 'Please enter a whole number from 1 to 130.';
    }
    foreach (array('children', 'infants') as $field) {
        if (!ctype_digit($values[$field]) || (int) $values[$field] > 130) {
            $errors[$field] = 'Please enter a whole number from 0 to 130.';
        }
    }
    if (!isset(dec_packages()[$values['package']])) {
        $errors['package'] = 'Please choose a transfer preference.';
    } elseif (dec_package_needs_pickup($values['package']) && !$values['pickup']) {
        $errors['pickup'] = 'Please enter your hotel name and address in Ha Noi for pick-up.';
    }
    return $errors;
}

// Responds with JSON for the AJAX submit in site.js, or redirects without JS: to $redirect (the payment page) or back to the form.
function dec_booking_respond($status, $errors = array(), $redirect = '')
{
    if (!empty($_POST['ajax'])) {
        $messages = dec_booking_messages();
        wp_send_json(array('status' => $status, 'message' => $messages[$status], 'errors' => (object) $errors, 'redirect' => $redirect));
    }
    wp_safe_redirect($redirect ? $redirect : dec_booking_url($status, array_keys($errors)));
    exit;
}

function dec_handle_booking()
{
    if (!isset($_POST['dec_nonce']) || !is_string($_POST['dec_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dec_nonce'])), 'dec_booking')) {
        dec_booking_respond('expired');
    }
    $fields = array('first_name', 'last_name', 'email', 'phone', 'country', 'date', 'adults', 'children', 'infants', 'ship', 'package', 'pickup', 'message', 'dec_hp');
    $values = array();
    foreach ($fields as $field) {
        $values[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? sanitize_text_field(wp_unslash($_POST[$field])) : '';
    }
    $errors = dec_booking_errors($values);
    // Honeypot for plain form posts only: browser autofill can fill the hidden field for real visitors,
    // and the AJAX submit already requires JavaScript, which most spam bots do not run.
    if ($values['dec_hp'] !== '' && empty($_POST['ajax'])) {
        $errors['dec_hp'] = 'Spam check failed.';
    }
    if ($errors) {
        error_log('dec_booking invalid fields: ' . implode(', ', array_keys($errors)));
        dec_booking_respond('invalid', $errors);
    }
    // Priced ship/package: create an order and send the guest to pay. If that fails, fall back to a plain enquiry.
    $quote = dec_booking_quote($values);
    $order = $quote ? dec_create_booking_order($values, $quote) : null;
    if (is_wp_error($order)) {
        error_log('dec_booking order failed: ' . $order->get_error_message());
        $order = null;
    }
    $ships = dec_ships();
    $body = implode("\n", array(
        'Cruise: ' . $ships[$values['ship']]['name'],
        'Name: ' . $values['first_name'] . ' ' . $values['last_name'],
        'Email: ' . $values['email'],
        'Phone: ' . $values['phone'],
        'Country: ' . $values['country'],
        'Departure: ' . $values['date'],
        'Adults (9+): ' . $values['adults'],
        'Children (5–8): ' . $values['children'],
        'Children (0–4): ' . $values['infants'],
        'Package: ' . dec_packages()[$values['package']],
        'Pickup address: ' . ($values['pickup'] !== '' ? $values['pickup'] : '(not provided)'),
        'Request: ' . $values['message'],
    ));
    if ($order) {
        $body .= "\n\nOnline payment: order #" . $order->get_order_number() . ', total ' . dec_format_price($order->get_total()) . ", awaiting payment.\nYou will receive a separate WooCommerce email when it is paid.\n" . $order->get_edit_order_url();
    }
    $sent = wp_mail(dec_config('DEC_BOOKING_EMAIL', 'booking@diamonderacruise.com'), $order ? 'Diamond Era Cruise booking #' . $order->get_order_number() . ' (awaiting payment)' : 'Diamond Era Cruise booking enquiry', $body, array('Reply-To: ' . $values['email']));
    if ($order) {
        dec_booking_respond('payment', array(), $order->get_checkout_payment_url());
    }
    dec_booking_respond($sent ? 'sent' : 'failed');
}
add_action('admin_post_nopriv_dec_booking', 'dec_handle_booking');
add_action('admin_post_dec_booking', 'dec_handle_booking');

require get_template_directory() . '/booking-payment.php';

// Reads an optional setting defined as a constant in wp-config.php (not in git).
function dec_config($name, $default = '')
{
    return defined($name) ? constant($name) : $default;
}

// Define DEC_DISABLE_EMAIL as true in wp-config.php to stop all outgoing mail (booking and WooCommerce emails).
// wp_mail() still reports success so forms and orders carry on; each skipped email is logged.
add_filter('pre_wp_mail', function ($return, $atts) {
    if (!dec_config('DEC_DISABLE_EMAIL')) {
        return $return;
    }
    error_log('DEC_DISABLE_EMAIL: not sent to ' . implode(', ', (array) $atts['to']) . ': ' . $atts['subject']);
    return true;
}, 10, 2);

// Send mail through SMTP when SMTP_HOST is configured (the local Docker image has no sendmail).
add_action('phpmailer_init', function ($phpmailer) {
    $host = dec_config('SMTP_HOST');
    if (!$host) {
        return;
    }
    $phpmailer->isSMTP();
    $phpmailer->Host = $host;
    $phpmailer->Port = (int) dec_config('SMTP_PORT', 587);
    $phpmailer->SMTPSecure = dec_config('SMTP_SECURE', 'tls');
    $phpmailer->SMTPAuth = true;
    $phpmailer->Username = dec_config('SMTP_USER');
    $phpmailer->Password = dec_config('SMTP_PASS');
});
// wp_mail validates the From address before phpmailer_init runs, and the default wordpress@localhost is rejected.
add_filter('wp_mail_from', function ($from) {
    return dec_config('SMTP_HOST') && dec_config('SMTP_USER') ? dec_config('SMTP_USER') : $from;
});
add_filter('wp_mail_from_name', function ($name) {
    return dec_config('SMTP_HOST') ? 'Diamond Era Cruise' : $name;
});
