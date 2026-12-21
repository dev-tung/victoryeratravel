<?php
if (!defined('ABSPATH')) {
    exit;
}

function del_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action('after_setup_theme', 'del_setup');

function del_pages()
{
    return array('cruise' => 'The Cruise', 'itinerary' => 'The Itinerary', 'policy' => 'Cancellation Policy', 'contact-us' => 'Contact Us', 'book-now' => 'Book Now');
}

function del_routes()
{
    add_rewrite_rule('^(cruise|itinerary|policy|contact-us|book-now)/?$', 'index.php?del_page=$matches[1]', 'top');
    // Links from diamonderacruise.com used to point at /legend-cruise/ on that site.
    add_rewrite_rule('^legend-cruise/?$', 'index.php?del_page=legend-cruise', 'top');
}
add_action('init', 'del_routes');
add_action('after_switch_theme', function () {
    del_routes();
    flush_rewrite_rules();
    update_option('del_routes_version', '1');
});
add_action('init', function () {
    if (get_option('del_routes_version') !== '1') {
        flush_rewrite_rules(false);
        update_option('del_routes_version', '1');
    }
}, 20);
add_filter('query_vars', function ($vars) {
    $vars[] = 'del_page';
    return $vars;
});

function del_page()
{
    $page = get_query_var('del_page');
    return isset(del_pages()[$page]) ? $page : '';
}

add_action('template_redirect', function () {
    if (get_query_var('del_page') === 'legend-cruise') {
        wp_safe_redirect(del_url('cruise'), 301);
        exit;
    }
});

function del_url($page = '')
{
    if ($page === '') {
        return home_url('/');
    }
    if (!get_option('permalink_structure')) {
        return add_query_arg('del_page', $page, home_url('/'));
    }
    return home_url('/' . $page . '/');
}

// The sister site. Override with DEL_DIAMOND_URL in wp-config.php (e.g. for local Docker).
function del_diamond_url()
{
    return trailingslashit(del_config('DEL_DIAMOND_URL', 'https://diamonderacruise.com'));
}

add_filter('redirect_canonical', function ($redirect) {
    return del_page() ? false : $redirect;
});
add_filter('template_include', function ($template) {
    if (del_page()) {
        status_header(200);
        return get_template_directory() . '/legend-page.php';
    }
    return $template;
}, 99);
add_filter('pre_get_document_title', function ($title) {
    $page = del_page();
    return $page ? del_pages()[$page] . ' | Diamond Era Legend Cruise' : $title;
});

function del_assets()
{
    $dir = get_template_directory();
    $uri = get_template_directory_uri();
    wp_enqueue_style('del-design', $uri . '/assets/design.css', array(), (string) filemtime($dir . '/assets/design.css'));
    wp_enqueue_script('del-site', $uri . '/assets/site.js', array(), (string) filemtime($dir . '/assets/site.js'), true);
}
add_action('wp_enqueue_scripts', 'del_assets');

function del_media($file)
{
    return get_template_directory_uri() . '/assets/' . $file;
}

function del_arrow_icon()
{
    return '<svg class="del-arrow-icon" aria-hidden="true" focusable="false" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 11 11 5M5 5h6v6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

function del_arrow_down_icon()
{
    return '<svg class="del-arrow-icon del-arrow-icon--down" aria-hidden="true" focusable="false" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 3v10m-3.5-3.5L8 13l3.5-3.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

// Gallery links open in the lightbox in site.js; without JavaScript they open the image itself.
function del_gallery_item($file, $alt)
{
    return '<a href="' . esc_url(del_media($file)) . '" data-caption="' . esc_attr($alt) . '"><img src="' . esc_url(del_media($file)) . '" alt="' . esc_attr($alt) . '" loading="lazy"></a>';
}

// Transfer preference options on the booking form; the key is what the form submits.
function del_packages()
{
    return array(
        'halong' => 'Ha Long Package (Tuan Chau International Marina Port)',
        'hanoi_limousine' => 'Ha Noi Package By Limousine Bus',
        'hanoi_shuttle' => 'Ha Noi Package By Shuttle Bus',
    );
}

function del_booking_url($status, $fields = array())
{
    $args = array('booking' => $status);
    if ($fields) {
        $args['fields'] = implode(',', $fields);
    }
    return add_query_arg($args, del_url('book-now')) . '#booking';
}

function del_booking_messages()
{
    return array('sent' => 'Your enquiry has been sent. Our Legend team will be in touch.', 'failed' => 'Your enquiry could not be sent. Please contact us by phone or email.', 'expired' => 'The form expired. Please refresh the page and complete it again.', 'invalid' => 'Please correct the highlighted fields below.');
}

function del_booking_field_labels()
{
    return array('first_name' => 'First name', 'last_name' => 'Last name', 'email' => 'Email', 'phone' => 'Phone number', 'country' => 'Country of residence', 'date' => 'Departure date', 'adults' => 'Adults (9+)', 'children' => 'Children (5–8)', 'infants' => 'Children (0–4)', 'package' => 'Transfer preference', 'pickup' => 'Pickup address');
}

// Ha Noi packages include hotel pick-up, so they need an address; Ha Long guests meet the boat at the marina.
function del_package_needs_pickup($package)
{
    return strpos((string) $package, 'hanoi_') === 0;
}

// The Legend takes bookings for departures from this date (Y-m-d); the booking form blocks earlier dates.
function del_first_departure()
{
    return '2027-03-01';
}

// True while the first departure is still ahead, so the booking page shows the opening-date notice.
function del_before_first_departure()
{
    return current_time('Y-m-d') < del_first_departure();
}

function del_first_departure_message()
{
    return 'Diamond Era Legend Cruise departures begin on ' . date('F j, Y', strtotime(del_first_departure())) . '. Please choose a date from then onwards.';
}

// Field => message for every field that fails validation. Keep in sync with the checks in site.js.
function del_booking_errors($values)
{
    $errors = array();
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
    if (!isset(del_packages()[$values['package']])) {
        $errors['package'] = 'Please choose a transfer preference.';
    } elseif (del_package_needs_pickup($values['package']) && !$values['pickup']) {
        $errors['pickup'] = 'Please enter your hotel name and address in Ha Noi for pick-up.';
    }
    return $errors;
}

// Responds with JSON for the AJAX submit in site.js, or redirects back to the form without JS.
function del_booking_respond($status, $errors = array())
{
    if (!empty($_POST['ajax'])) {
        $messages = del_booking_messages();
        wp_send_json(array('status' => $status, 'message' => $messages[$status], 'errors' => (object) $errors));
    }
    wp_safe_redirect(del_booking_url($status, array_keys($errors)));
    exit;
}

// Enquiry only: online payment (9Pay) is not connected on this site yet.
function del_handle_booking()
{
    if (!isset($_POST['del_nonce']) || !is_string($_POST['del_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['del_nonce'])), 'del_booking')) {
        del_booking_respond('expired');
    }
    $fields = array('first_name', 'last_name', 'email', 'phone', 'country', 'date', 'adults', 'children', 'infants', 'package', 'pickup', 'message', 'del_hp');
    $values = array();
    foreach ($fields as $field) {
        $values[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? sanitize_text_field(wp_unslash($_POST[$field])) : '';
    }
    $errors = del_booking_errors($values);
    // Honeypot for plain form posts only: browser autofill can fill the hidden field for real visitors,
    // and the AJAX submit already requires JavaScript, which most spam bots do not run.
    if ($values['del_hp'] !== '' && empty($_POST['ajax'])) {
        $errors['del_hp'] = 'Spam check failed.';
    }
    if ($errors) {
        error_log('del_booking invalid fields: ' . implode(', ', array_keys($errors)));
        del_booking_respond('invalid', $errors);
    }
    $body = implode("\n", array(
        'Cruise: Diamond Era Legend Cruise',
        'Name: ' . $values['first_name'] . ' ' . $values['last_name'],
        'Email: ' . $values['email'],
        'Phone: ' . $values['phone'],
        'Country: ' . $values['country'],
        'Departure: ' . $values['date'],
        'Adults (9+): ' . $values['adults'],
        'Children (5–8): ' . $values['children'],
        'Children (0–4): ' . $values['infants'],
        'Package: ' . del_packages()[$values['package']],
        'Pickup address: ' . ($values['pickup'] !== '' ? $values['pickup'] : '(not provided)'),
        'Request: ' . $values['message'],
    ));
    $sent = wp_mail(del_config('DEL_BOOKING_EMAIL', 'booking@diamonderacruise.com'), 'Diamond Era Legend Cruise booking enquiry', $body, array('Reply-To: ' . $values['email']));
    del_booking_respond($sent ? 'sent' : 'failed');
}
add_action('admin_post_nopriv_del_booking', 'del_handle_booking');
add_action('admin_post_del_booking', 'del_handle_booking');

// Reads an optional setting defined as a constant in wp-config.php (not in git).
function del_config($name, $default = '')
{
    return defined($name) ? constant($name) : $default;
}

// Define DEL_DISABLE_EMAIL as true in wp-config.php to stop all outgoing mail.
// wp_mail() still reports success so the form carries on; each skipped email is logged.
add_filter('pre_wp_mail', function ($return, $atts) {
    if (!del_config('DEL_DISABLE_EMAIL')) {
        return $return;
    }
    error_log('DEL_DISABLE_EMAIL: not sent to ' . implode(', ', (array) $atts['to']) . ': ' . $atts['subject']);
    return true;
}, 10, 2);

// Send mail through SMTP when SMTP_HOST is configured (the local Docker image has no sendmail).
add_action('phpmailer_init', function ($phpmailer) {
    $host = del_config('SMTP_HOST');
    if (!$host) {
        return;
    }
    $phpmailer->isSMTP();
    $phpmailer->Host = $host;
    $phpmailer->Port = (int) del_config('SMTP_PORT', 587);
    $phpmailer->SMTPSecure = del_config('SMTP_SECURE', 'tls');
    $phpmailer->SMTPAuth = true;
    $phpmailer->Username = del_config('SMTP_USER');
    $phpmailer->Password = del_config('SMTP_PASS');
});
// wp_mail validates the From address before phpmailer_init runs, and the default wordpress@localhost is rejected.
add_filter('wp_mail_from', function ($from) {
    return del_config('SMTP_HOST') && del_config('SMTP_USER') ? del_config('SMTP_USER') : $from;
});
add_filter('wp_mail_from_name', function ($name) {
    return del_config('SMTP_HOST') ? 'Diamond Era Legend Cruise' : $name;
});

require get_template_directory() . '/price-settings.php';
