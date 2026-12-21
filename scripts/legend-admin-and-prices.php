<?php
/**
 * diamonderalegendcruise.com: creates a new administrator and, optionally, sets the tour prices
 * shown on the itinerary page (Appearance > Giá tour). Pull the latest code first.
 *
 * Run from the victoryeratravel site root on the server:
 *   php scripts/legend-admin-and-prices.php --user=<new login> [--email=<email>]
 *       [--halong=adult,child,infant] [--hanoi_limousine=adult,child,infant] [--hanoi_shuttle=adult,child,infant]
 *       [--path=<Legend site root>]
 *
 * Prices are USD per person: adult (9+), child 5–8, each additional child 0–4 (the first is free).
 * Packages left out keep their current prices. The generated password is printed once; store it safely.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$packages = array('halong', 'hanoi_limousine', 'hanoi_shuttle');
$options = getopt('', array_merge(array('path:', 'user:', 'email:'), array_map(function ($package) {
    return $package . ':';
}, $packages)));

$fail = function ($message) {
    fwrite(STDERR, $message . "\n");
    exit(1);
};

$path = rtrim(isset($options['path']) ? $options['path'] : dirname(__DIR__) . '/diamonderalegendcruise.com', '/');
if (!is_file($path . '/wp-load.php')) {
    $fail("WordPress not found in $path; pass the Legend site root with --path=...");
}
if (empty($options['user'])) {
    $fail('Pass the new login name with --user=...');
}

define('WP_USE_THEMES', false);
$_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'diamonderalegendcruise.com';
require $path . '/wp-load.php';

if (!function_exists('del_sanitize_prices')) {
    $fail('The Legend theme with the Giá tour page is not active here; pull the latest code and check --path.');
}

// Validate everything before changing anything.
$login = sanitize_user($options['user'], true);
$email = isset($options['email']) ? sanitize_email($options['email']) : 'info@diamonderacruise.com';
if ($login === '' || $login !== $options['user']) {
    $fail('Use only letters, numbers, spaces and . _ - @ in --user.');
}
if (username_exists($login)) {
    $fail("User $login already exists; choose another --user. Nothing changed.");
}
if (!is_email($email)) {
    $fail('Pass a valid --email=...');
}
if (email_exists($email)) {
    $fail("Email $email already belongs to another user; pass a different --email. Nothing changed.");
}

$new_prices = array();
foreach ($packages as $package) {
    if (!isset($options[$package])) {
        continue;
    }
    $values = array_map('trim', explode(',', $options[$package]));
    if (count($values) !== 3 || array_filter($values, function ($value) {
        return !is_numeric($value) || $value < 0;
    })) {
        $fail("--$package needs three numbers: adult,child,infant (e.g. --$package=65,49,25).");
    }
    $new_prices[$package] = array_combine(array('adult', 'child', 'infant_extra'), $values);
}

$password = wp_generate_password(20, true, false);
$user_id = wp_insert_user(array(
    'user_login' => $login,
    'user_pass' => $password,
    'user_email' => $email,
    'role' => 'administrator',
));
if (is_wp_error($user_id)) {
    $fail($user_id->get_error_message());
}

echo "Administrator created\n";
echo "  Login URL: " . wp_login_url() . "\n";
echo "  Username:  $login\n";
echo "  Password:  $password\n";
echo "  Email:     $email\n";
echo "Store the password now; it is not saved anywhere else.\n\n";

if ($new_prices) {
    update_option('del_tour_prices', del_sanitize_prices(array_merge(del_prices(), $new_prices)));
    do_action('litespeed_purge_all');
    if (function_exists('w3tc_flush_all')) {
        w3tc_flush_all();
    }
}
echo $new_prices ? "Tour prices (USD per person):\n" : "Tour prices unchanged (set them under Appearance > Giá tour):\n";
$show = function ($amount) {
    return $amount > 0 ? del_format_price($amount) : 'on request';
};
foreach (del_prices() as $package => $price) {
    echo '  ' . del_packages()[$package] . ': ' . ($price['adult'] > 0 ? 'adult ' . $show($price['adult']) . ', child 5–8 ' . $show($price['child']) . ', extra child 0–4 ' . $show($price['infant_extra']) : 'not shown (adult price 0)') . "\n";
}
