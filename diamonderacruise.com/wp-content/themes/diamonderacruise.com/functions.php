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
    return add_query_arg('ship', $ship, dec_url('book-now')) . '#booking';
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
                <p class="description">Thông tin tàu Legend hiện là nội dung tạm, cần cập nhật trước khi quảng bá.</p>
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
    if (in_array($page, array('cruise', 'itinerary'), true)) {
        return dec_ship_visible('diamond');
    }
    return $page !== 'legend-cruise' || dec_ship_visible('legend');
}

function dec_url($page = '')
{
    if ($page === '') {
        return home_url('/');
    }
    if (!get_option('permalink_structure')) {
        return add_query_arg('dec_page', $page, home_url('/'));
    }
    return home_url('/' . ($page === 'itinerary' ? 'itinerary.html' : $page . '/'));
}

add_filter('redirect_canonical', function ($redirect) {
    return dec_page() ? false : $redirect;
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
    $titles = array('itinerary' => 'The Itinerary', 'cruise' => 'Diamond Era Cruise', 'legend-cruise' => 'Diamond Era Legend Cruise', 'policy' => 'Cancellation Policy', 'contact-us' => 'Contact Us', 'book-now' => 'Book Now');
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
    return array('sent' => 'Your enquiry has been sent. Our team will be in touch.', 'failed' => 'Your enquiry could not be sent. Please contact us by phone or email.', 'expired' => 'The form expired. Please refresh the page and complete it again.', 'invalid' => 'Please correct the highlighted fields below.');
}

function dec_booking_field_labels()
{
    return array('ship' => 'Cruise', 'first_name' => 'First name', 'last_name' => 'Last name', 'email' => 'Email', 'phone' => 'Phone number', 'country' => 'Country of residence', 'date' => 'Departure date', 'adults' => 'Adults', 'children' => 'Children', 'package' => 'Transfer preference');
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
    if (!ctype_digit($values['children']) || (int) $values['children'] > 130) {
        $errors['children'] = 'Please enter a whole number from 0 to 130.';
    }
    if (!in_array($values['package'], array('With limousine transfer', 'Without limousine transfer'), true)) {
        $errors['package'] = 'Please choose a transfer preference.';
    }
    return $errors;
}

// Responds with JSON for the AJAX submit in site.js, or redirects back to the form without JS.
function dec_booking_respond($status, $errors = array())
{
    if (!empty($_POST['ajax'])) {
        $messages = dec_booking_messages();
        wp_send_json(array('status' => $status, 'message' => $messages[$status], 'errors' => (object) $errors));
    }
    wp_safe_redirect(dec_booking_url($status, array_keys($errors)));
    exit;
}

function dec_handle_booking()
{
    if (!isset($_POST['dec_nonce']) || !is_string($_POST['dec_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dec_nonce'])), 'dec_booking')) {
        dec_booking_respond('expired');
    }
    $fields = array('first_name', 'last_name', 'email', 'phone', 'country', 'date', 'adults', 'children', 'ship', 'package', 'message', 'dec_hp');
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
    $ships = dec_ships();
    $body = implode("\n", array(
        'Cruise: ' . $ships[$values['ship']]['name'],
        'Name: ' . $values['first_name'] . ' ' . $values['last_name'],
        'Email: ' . $values['email'],
        'Phone: ' . $values['phone'],
        'Country: ' . $values['country'],
        'Departure: ' . $values['date'],
        'Adults: ' . $values['adults'],
        'Children: ' . $values['children'],
        'Package: ' . $values['package'],
        'Request: ' . $values['message'],
    ));
    $sent = wp_mail(dec_config('DEC_BOOKING_EMAIL', 'booking@diamonderacruise.com'), 'Diamond Era Cruise booking enquiry', $body, array('Reply-To: ' . $values['email']));
    dec_booking_respond($sent ? 'sent' : 'failed');
}
add_action('admin_post_nopriv_dec_booking', 'dec_handle_booking');
add_action('admin_post_dec_booking', 'dec_handle_booking');

// Reads an optional setting defined as a constant in wp-config.php (not in git).
function dec_config($name, $default = '')
{
    return defined($name) ? constant($name) : $default;
}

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
