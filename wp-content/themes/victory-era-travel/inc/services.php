<?php

if (!defined('ABSPATH')) {
    exit;
}

// Services module: the Services overview page (template-services.php) lists its child pages, each a
// template-service.php page with ACF sections (inc/service-fields.php) and one of the request forms below.
// Submissions are saved as "Service requests" in wp-admin and emailed to the address under Service requests > Settings.

const VET_SERVICE_REQUEST = 'vet_service_request';

// Fields shared by every form; the service-specific fields go between contact details and notes.
function vet_service_common_fields()
{
    return array(
        'full_name' => array('label' => __('Full name', 'victory-era-travel'), 'type' => 'text', 'required' => true, 'autocomplete' => 'name'),
        'email' => array('label' => __('Email address', 'victory-era-travel'), 'type' => 'email', 'required' => true, 'autocomplete' => 'email'),
        'whatsapp' => array('label' => __('WhatsApp / Zalo number', 'victory-era-travel'), 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel', 'placeholder' => __('Include country code, e.g. +44 7700 900123', 'victory-era-travel')),
    );
}

function vet_service_forms()
{
    $passengers = array('label' => __('Number of passengers', 'victory-era-travel'), 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 50, 'default' => 1);
    $from = array('label' => __('From', 'victory-era-travel'), 'type' => 'text', 'required' => true, 'suggest' => 'from');
    $to = array('label' => __('To', 'victory-era-travel'), 'type' => 'text', 'required' => true, 'suggest' => 'to');
    $date = array('label' => __('Travel date', 'victory-era-travel'), 'type' => 'date', 'required' => true, 'future' => true);

    return array(
        'visa' => array(
            'label' => __('Visa application', 'victory-era-travel'),
            'title' => __('Apply for your visa', 'victory-era-travel'),
            'button' => __('Send visa request', 'victory-era-travel'),
            'fields' => array(
                'nationality' => array('label' => __('Nationality', 'victory-era-travel'), 'type' => 'text', 'required' => true, 'autocomplete' => 'country-name'),
                'arrival_date' => array('label' => __('Arrival date in Vietnam', 'victory-era-travel'), 'type' => 'date', 'required' => true, 'future' => true),
                'visa_type' => array('label' => __('Visa type', 'victory-era-travel'), 'type' => 'select', 'required' => true, 'options' => array('Normal' => __('Normal', 'victory-era-travel'), 'Urgent' => __('Urgent', 'victory-era-travel'))),
                'travellers' => array_merge($passengers, array('label' => __('Number of applicants', 'victory-era-travel'))),
            ),
        ),
        'hotel' => array(
            'label' => __('Hotel booking', 'victory-era-travel'),
            'title' => __('Request a hotel booking', 'victory-era-travel'),
            'button' => __('Send hotel request', 'victory-era-travel'),
            'fields' => array(
                'city' => array('label' => __('City', 'victory-era-travel'), 'type' => 'text', 'required' => true, 'suggest' => 'city'),
                'stars' => array('label' => __('Hotel class', 'victory-era-travel'), 'type' => 'select', 'required' => true, 'options' => array('Any' => __('Any', 'victory-era-travel'), '3 stars' => __('3 stars', 'victory-era-travel'), '4 stars' => __('4 stars', 'victory-era-travel'), '5 stars' => __('5 stars', 'victory-era-travel'))),
                'check_in' => array('label' => __('Check-in date', 'victory-era-travel'), 'type' => 'date', 'required' => true, 'future' => true),
                'check_out' => array('label' => __('Check-out date', 'victory-era-travel'), 'type' => 'date', 'required' => true, 'after' => 'check_in', 'strict' => true),
                'adults' => array('label' => __('Adults', 'victory-era-travel'), 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 50, 'default' => 2),
                'children' => array('label' => __('Children', 'victory-era-travel'), 'type' => 'number', 'required' => true, 'min' => 0, 'max' => 50, 'default' => 0),
            ),
        ),
        'flight' => array(
            'label' => __('Flight ticket', 'victory-era-travel'),
            'title' => __('Request a flight ticket', 'victory-era-travel'),
            'button' => __('Send flight request', 'victory-era-travel'),
            'fields' => array(
                'from' => $from,
                'to' => $to,
                'trip' => array('label' => __('Trip type', 'victory-era-travel'), 'type' => 'select', 'required' => true, 'options' => array('One way' => __('One way', 'victory-era-travel'), 'Return' => __('Return', 'victory-era-travel'))),
                'passengers' => $passengers,
                'departure_date' => array_merge($date, array('label' => __('Departure date', 'victory-era-travel'))),
                'return_date' => array('label' => __('Return date (for return trips)', 'victory-era-travel'), 'type' => 'date', 'after' => 'departure_date'),
            ),
        ),
        'train' => array(
            'label' => __('Train ticket', 'victory-era-travel'),
            'title' => __('Request a train ticket', 'victory-era-travel'),
            'button' => __('Send train request', 'victory-era-travel'),
            'fields' => array(
                'from' => array_merge($from, array('label' => __('Departure station', 'victory-era-travel'))),
                'to' => array_merge($to, array('label' => __('Arrival station', 'victory-era-travel'))),
                'travel_date' => $date,
                'seat_class' => array('label' => __('Seat / berth class', 'victory-era-travel'), 'type' => 'select', 'required' => true, 'options' => array(
                    'Soft seat' => __('Soft seat', 'victory-era-travel'),
                    '4-berth soft sleeper' => __('4-berth soft sleeper', 'victory-era-travel'),
                    '6-berth hard sleeper' => __('6-berth hard sleeper', 'victory-era-travel'),
                    'Private / VIP cabin' => __('Private / VIP cabin', 'victory-era-travel'),
                    'Not sure' => __('Not sure – please advise', 'victory-era-travel'),
                )),
                'passengers' => $passengers,
            ),
        ),
        'bus' => array(
            'label' => __('Bus ticket', 'victory-era-travel'),
            'title' => __('Request a bus ticket', 'victory-era-travel'),
            'button' => __('Send bus request', 'victory-era-travel'),
            'fields' => array(
                'from' => $from,
                'to' => $to,
                'travel_date' => $date,
                'passengers' => $passengers,
            ),
        ),
    );
}

function vet_service_form_fields($type)
{
    $forms = vet_service_forms();
    return vet_service_common_fields() + $forms[$type]['fields'] + array(
        'notes' => array('label' => __('Notes', 'victory-era-travel'), 'type' => 'textarea', 'placeholder' => __('Anything we should know: preferred times, hotel area, special requests...', 'victory-era-travel')),
    );
}

// Field => message for every field that fails validation.
function vet_service_request_errors($type, $values)
{
    $errors = array();
    $today = current_time('Y-m-d');
    foreach (vet_service_form_fields($type) as $name => $field) {
        $value = $values[$name];
        if ($value === '') {
            if (!empty($field['required'])) {
                $errors[$name] = $field['type'] === 'select' || $field['type'] === 'date' ? __('Please choose an option.', 'victory-era-travel') : __('Please fill in this field.', 'victory-era-travel');
            }
            continue;
        }
        if ($field['type'] === 'email' && !is_email($value)) {
            $errors[$name] = __('Please enter a valid email address.', 'victory-era-travel');
        } elseif ($field['type'] === 'tel' && !preg_match('/^\+?[0-9 ().-]{6,30}$/', $value)) {
            $errors[$name] = __('Please enter a valid phone number, e.g. +84 835 261 999.', 'victory-era-travel');
        } elseif ($field['type'] === 'number' && (!ctype_digit($value) || (int) $value < $field['min'] || (int) $value > $field['max'])) {
            $errors[$name] = sprintf(__('Please enter a number from %1$d to %2$d.', 'victory-era-travel'), $field['min'], $field['max']);
        } elseif ($field['type'] === 'select' && !isset($field['options'][$value])) {
            $errors[$name] = __('Please choose an option.', 'victory-era-travel');
        } elseif ($field['type'] === 'date') {
            $date = DateTime::createFromFormat('!Y-m-d', $value);
            if (!$date || $date->format('Y-m-d') !== $value) {
                $errors[$name] = __('Please choose a valid date.', 'victory-era-travel');
            } elseif (!empty($field['future']) && $value < $today) {
                $errors[$name] = __('The date cannot be in the past.', 'victory-era-travel');
            } elseif (!empty($field['after']) && $values[$field['after']] !== '' && ($value < $values[$field['after']] || (!empty($field['strict']) && $value === $values[$field['after']]))) {
                $errors[$name] = __('This date must be after the first date.', 'victory-era-travel');
            }
        }
    }
    if ($type === 'flight' && $values['trip'] === 'Return' && $values['return_date'] === '' && !isset($errors['return_date'])) {
        $errors['return_date'] = __('Please choose a return date.', 'victory-era-travel');
    }
    return $errors;
}

function vet_service_request_messages()
{
    return array(
        'sent' => __('Thank you! Your request has been received. Our team will contact you shortly by email or WhatsApp / Zalo.', 'victory-era-travel'),
        'invalid' => __('Please check the highlighted fields and try again.', 'victory-era-travel'),
        'failed' => __('Your request could not be sent. Please contact us by WhatsApp, Zalo or email.', 'victory-era-travel'),
    );
}

// JSON for the AJAX submit in service-form.js, or a redirect back to the form without JS.
function vet_service_request_respond($status, $page_id, $errors = array())
{
    if (!empty($_POST['ajax'])) {
        $messages = vet_service_request_messages();
        wp_send_json(array('status' => $status, 'message' => $messages[$status], 'errors' => (object) $errors));
    }
    $url = $page_id ? get_permalink($page_id) : home_url('/');
    wp_safe_redirect(add_query_arg('request', $status, $url) . '#service-request');
    exit;
}

// No nonce: the form is public and W3 Total Cache can serve the page long after a nonce expires.
function vet_handle_service_request()
{
    $type = isset($_POST['vet_service']) && is_string($_POST['vet_service']) ? sanitize_key(wp_unslash($_POST['vet_service'])) : '';
    $page_id = isset($_POST['vet_page']) ? absint($_POST['vet_page']) : 0;
    $forms = vet_service_forms();
    if (!isset($forms[$type])) {
        vet_service_request_respond('failed', $page_id);
    }
    // Honeypot: bots that fill the hidden field get a normal-looking reply and nothing is saved.
    if (!empty($_POST['vet_hp'])) {
        vet_service_request_respond('sent', $page_id);
    }
    $fields = vet_service_form_fields($type);
    $values = array();
    foreach ($fields as $name => $field) {
        $raw = isset($_POST[$name]) && is_string($_POST[$name]) ? wp_unslash($_POST[$name]) : '';
        $values[$name] = $field['type'] === 'textarea' ? sanitize_textarea_field($raw) : sanitize_text_field($raw);
    }
    $errors = vet_service_request_errors($type, $values);
    if ($errors) {
        vet_service_request_respond('invalid', $page_id, $errors);
    }

    $request_id = wp_insert_post(array(
        'post_type' => VET_SERVICE_REQUEST,
        'post_status' => 'publish',
        'post_title' => $forms[$type]['label'] . ' – ' . $values['full_name'],
    ), true);
    if (is_wp_error($request_id)) {
        error_log('vet_service_request not saved: ' . $request_id->get_error_message());
        vet_service_request_respond('failed', $page_id);
    }
    update_post_meta($request_id, '_vet_request_type', $type);
    update_post_meta($request_id, '_vet_request_values', $values);
    update_post_meta($request_id, '_vet_request_page', $page_id);

    $lines = array();
    foreach ($fields as $name => $field) {
        $lines[] = $field['label'] . ': ' . ($values[$name] !== '' ? $values[$name] : '–');
    }
    $lines[] = '';
    $lines[] = __('Sent from:', 'victory-era-travel') . ' ' . ($page_id ? get_permalink($page_id) : home_url('/'));
    $lines[] = __('View in admin:', 'victory-era-travel') . ' ' . admin_url('post.php?post=' . $request_id . '&action=edit');
    $mailed = wp_mail(vet_service_request_email(), '[' . $forms[$type]['label'] . '] ' . $values['full_name'], implode("\n", $lines), array('Reply-To: ' . $values['full_name'] . ' <' . $values['email'] . '>'));
    update_post_meta($request_id, '_vet_request_mailed', $mailed ? 1 : 0);

    // The request is saved either way, so the visitor always gets the success message.
    vet_service_request_respond('sent', $page_id);
}
add_action('admin_post_nopriv_vet_service_request', 'vet_handle_service_request');
add_action('admin_post_vet_service_request', 'vet_handle_service_request');

function vet_service_request_email()
{
    $email = get_option('vet_service_request_email', '');
    return is_email($email) ? $email : 'info@victoryeratravel.com';
}

function vet_register_service_requests()
{
    register_post_type(VET_SERVICE_REQUEST, array(
        'labels' => array(
            'name' => __('Service requests', 'victory-era-travel'),
            'singular_name' => __('Service request', 'victory-era-travel'),
            'edit_item' => __('Service request', 'victory-era-travel'),
            'search_items' => __('Search requests', 'victory-era-travel'),
            'not_found' => __('No requests yet.', 'victory-era-travel'),
        ),
        'public' => false,
        'show_ui' => true,
        'menu_position' => 26,
        'menu_icon' => 'dashicons-email-alt',
        'supports' => array('title'),
        'capability_type' => 'post',
        'capabilities' => array('create_posts' => 'do_not_allow'),
        'map_meta_cap' => true,
    ));
}
add_action('init', 'vet_register_service_requests');

add_filter('manage_' . VET_SERVICE_REQUEST . '_posts_columns', function ($columns) {
    return array(
        'cb' => $columns['cb'],
        'title' => __('Request', 'victory-era-travel'),
        'vet_service' => __('Service', 'victory-era-travel'),
        'vet_email' => __('Email', 'victory-era-travel'),
        'vet_whatsapp' => __('WhatsApp / Zalo', 'victory-era-travel'),
        'vet_mailed' => __('Email notification', 'victory-era-travel'),
        'date' => $columns['date'],
    );
});

add_action('manage_' . VET_SERVICE_REQUEST . '_posts_custom_column', function ($column, $post_id) {
    $values = (array) get_post_meta($post_id, '_vet_request_values', true);
    $forms = vet_service_forms();
    $type = get_post_meta($post_id, '_vet_request_type', true);
    if ($column === 'vet_service') {
        echo esc_html(isset($forms[$type]) ? $forms[$type]['label'] : $type);
    } elseif ($column === 'vet_email' && !empty($values['email'])) {
        echo '<a href="mailto:' . esc_attr($values['email']) . '">' . esc_html($values['email']) . '</a>';
    } elseif ($column === 'vet_whatsapp' && !empty($values['whatsapp'])) {
        echo esc_html($values['whatsapp']);
    } elseif ($column === 'vet_mailed') {
        echo get_post_meta($post_id, '_vet_request_mailed', true) ? esc_html__('Sent', 'victory-era-travel') : '<span style="color:#b32d2e">' . esc_html__('Not sent', 'victory-era-travel') . '</span>';
    }
}, 10, 2);

// "All services" filter above the request list.
add_action('restrict_manage_posts', function ($post_type) {
    if ($post_type !== VET_SERVICE_REQUEST) {
        return;
    }
    $current = isset($_GET['vet_service']) && is_string($_GET['vet_service']) ? sanitize_key(wp_unslash($_GET['vet_service'])) : '';
    echo '<select name="vet_service"><option value="">' . esc_html__('All services', 'victory-era-travel') . '</option>';
    foreach (vet_service_forms() as $type => $form) {
        echo '<option value="' . esc_attr($type) . '"' . selected($current, $type, false) . '>' . esc_html($form['label']) . '</option>';
    }
    echo '</select>';
});

add_action('pre_get_posts', function ($query) {
    if (is_admin() && $query->is_main_query() && $query->get('post_type') === VET_SERVICE_REQUEST && !empty($_GET['vet_service']) && is_string($_GET['vet_service'])) {
        $query->set('meta_key', '_vet_request_type');
        $query->set('meta_value', sanitize_key(wp_unslash($_GET['vet_service'])));
    }
});

add_action('add_meta_boxes_' . VET_SERVICE_REQUEST, function ($post) {
    add_meta_box('vet-request-details', __('Request details', 'victory-era-travel'), function ($post) {
        $type = get_post_meta($post->ID, '_vet_request_type', true);
        $values = (array) get_post_meta($post->ID, '_vet_request_values', true);
        $page_id = (int) get_post_meta($post->ID, '_vet_request_page', true);
        if (!isset(vet_service_forms()[$type])) {
            return;
        }
        echo '<table class="widefat striped"><tbody>';
        foreach (vet_service_form_fields($type) as $name => $field) {
            $value = isset($values[$name]) && $values[$name] !== '' ? $values[$name] : '–';
            echo '<tr><th style="width:220px">' . esc_html($field['label']) . '</th><td>' . nl2br(esc_html($value)) . '</td></tr>';
        }
        if ($page_id) {
            echo '<tr><th>' . esc_html__('Sent from', 'victory-era-travel') . '</th><td><a href="' . esc_url(get_permalink($page_id)) . '" target="_blank">' . esc_html(get_the_title($page_id)) . '</a></td></tr>';
        }
        echo '</tbody></table>';
        if (!empty($values['email'])) {
            echo '<p><a class="button button-primary" href="mailto:' . esc_attr($values['email']) . '">' . esc_html__('Reply by email', 'victory-era-travel') . '</a></p>';
        }
    }, null, 'normal', 'high');
});

add_action('admin_init', function () {
    register_setting('vet_service_settings', 'vet_service_request_email', array('type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => ''));
});

add_action('admin_menu', function () {
    add_submenu_page('edit.php?post_type=' . VET_SERVICE_REQUEST, __('Service request settings', 'victory-era-travel'), __('Settings', 'victory-era-travel'), 'manage_options', 'vet-service-settings', function () {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Service request settings', 'victory-era-travel'); ?></h1>
            <form action="options.php" method="post">
                <?php settings_fields('vet_service_settings'); ?>
                <table class="form-table" role="presentation"><tr><th scope="row"><label for="vet-service-request-email"><?php esc_html_e('Send new requests to', 'victory-era-travel'); ?></label></th><td>
                    <input id="vet-service-request-email" name="vet_service_request_email" type="email" class="regular-text" value="<?php echo esc_attr(get_option('vet_service_request_email', '')); ?>" placeholder="info@victoryeratravel.com">
                    <p class="description"><?php esc_html_e('Every request is also saved under Service requests, even if the email cannot be sent.', 'victory-era-travel'); ?></p>
                </td></tr></table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    });
});

// The Services overview page and its service pages, ordered by the page "Order" attribute.
function vet_services_overview()
{
    static $page = false;
    if ($page === false) {
        $pages = get_posts(array('post_type' => 'page', 'post_status' => 'publish', 'posts_per_page' => 1, 'meta_key' => '_wp_page_template', 'meta_value' => 'template-services.php', 'orderby' => 'ID', 'order' => 'ASC'));
        $page = $pages ? $pages[0] : null;
    }
    return $page;
}

function vet_service_pages()
{
    static $pages = null;
    if ($pages === null) {
        $overview = vet_services_overview();
        $pages = $overview ? get_posts(array('post_type' => 'page', 'post_status' => 'publish', 'post_parent' => $overview->ID, 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC')) : array();
    }
    return $pages;
}

function vet_service_image_url($page_id, $size = 'large')
{
    $image = get_the_post_thumbnail_url($page_id, $size);
    return $image ? $image : get_template_directory_uri() . '/assets/images/banner.jpg';
}

function vet_is_services_section()
{
    if (!is_page()) {
        return false;
    }
    $overview = vet_services_overview();
    return $overview && (get_queried_object_id() === $overview->ID || wp_get_post_parent_id(get_queried_object_id()) === $overview->ID);
}
