<?php

if (!defined('ABSPATH')) {
    exit;
}

// Starter content for the Services module. The first time an editor opens wp-admin, the Services overview page and the
// five service pages are created with this content; after that everything is edited in wp-admin and this file is unused.
// Prices, hotels and travel times are a starting point and must be checked before going live.

// Attachment ID for an existing Media Library file (path relative to uploads), or 0.
function vet_service_media($file)
{
    $uploads = wp_get_upload_dir();
    return attachment_url_to_postid(trailingslashit($uploads['baseurl']) . $file);
}

function vet_service_starter_pages()
{
    $text = function ($title, $content, $intro = '') {
        return array('acf_fc_layout' => 'text', 'title' => $title, 'intro' => $intro, 'content' => $content);
    };
    $list = function ($title, $items, $intro = '') {
        return array('acf_fc_layout' => 'checklist', 'title' => $title, 'intro' => $intro, 'items' => array_map(function ($item) {
            return array('text' => $item);
        }, $items));
    };
    $routes = function ($title, $rows, $intro = '') {
        return array('acf_fc_layout' => 'routes', 'title' => $title, 'intro' => $intro, 'routes' => array_map(function ($row) {
            return array_combine(array('from', 'to', 'duration', 'price', 'note'), array_pad($row, 5, ''));
        }, $rows));
    };
    $cards = function ($title, $rows, $intro = '') {
        return array('acf_fc_layout' => 'cards', 'title' => $title, 'intro' => $intro, 'cards' => array_map(function ($row) {
            return array('title' => $row[0], 'meta' => $row[1], 'text' => $row[2], 'image' => '');
        }, $rows));
    };
    $hotel = function ($name, $stars, $address, $description) {
        return array('name' => $name, 'stars' => (string) $stars, 'image' => '', 'address' => $address, 'description' => $description);
    };

    return array(
        array(
            'title' => 'Vietnam Visa',
            'slug' => 'vietnam-visa',
            'image' => '2026/12/03-f473866864e3.webp',
            'form' => 'visa',
            'eyebrow' => 'Vietnam e-visa support',
            'summary' => 'Our Hanoi team prepares and checks your Vietnam e-visa application and sends the approved visa to your inbox, with normal or urgent processing.',
            'sections' => array(
                $text('Why apply with us', '<p>Vietnam issues e-visas to travellers of every nationality, with stays of up to 90 days and single or multiple entry. Applying yourself is possible, but a small mistake in a name, passport number or entry port can delay or block your trip.</p><p>We check every detail before submitting, follow your application until it is approved and stay in touch by email, WhatsApp or Zalo until you land.</p>'),
                array('acf_fc_layout' => 'prices', 'title' => 'Visa service fees', 'intro' => '', 'rows' => array(
                    array('option' => 'Normal', 'time' => '7–10 working days', 'price' => '$45 / person', 'note' => 'Single-entry e-visa, up to 90 days'),
                    array('option' => 'Urgent', 'time' => 'From 2 working days to same day', 'price' => '$120 / person', 'note' => 'For travellers leaving soon'),
                ), 'footnote' => 'Some nationalities need extra checks. Send us your passport details first and we will confirm the price.'),
                $list('Documents to prepare', array(
                    'A clear photo or scan of your passport information page, valid for at least 6 months after arrival',
                    'A recent portrait photo (white background, no glasses)',
                    'Your arrival date and the airport or border where you will enter Vietnam',
                    'Your first hotel address in Vietnam',
                    'Your flight ticket or travel plan, if you already have one',
                )),
                array('acf_fc_layout' => 'steps', 'title' => 'How it works', 'intro' => '', 'steps' => array(
                    array('title' => 'Send your request', 'text' => 'Fill in the form below with your nationality, arrival date and visa type.'),
                    array('title' => 'Share your documents', 'text' => 'We reply with the price and ask for your passport and photo by email or WhatsApp.'),
                    array('title' => 'We check and submit', 'text' => 'Our team reviews every detail and files the application for you.'),
                    array('title' => 'Receive your e-visa', 'text' => 'We email the approved visa. Print it and show it with your passport at immigration.'),
                )),
                array('acf_fc_layout' => 'faq', 'title' => 'Frequently asked questions', 'intro' => '', 'items' => array(
                    array('question' => 'Who can apply for a Vietnam e-visa?', 'answer' => 'Travellers of all nationalities can currently apply. Some passports are visa-exempt for short stays, so tell us your nationality and we will check whether you need a visa at all.'),
                    array('question' => 'How long can I stay?', 'answer' => 'The e-visa allows stays of up to 90 days, with single or multiple entry.'),
                    array('question' => 'When should I apply?', 'answer' => 'For normal processing, contact us at least two weeks before you travel. If your trip is sooner, choose urgent processing.'),
                    array('question' => 'Can I enter Vietnam at any airport or border?', 'answer' => 'Your e-visa names the entry point you choose when applying, so tell us exactly where you will arrive. We will advise if your plans change.'),
                )),
            ),
        ),
        array(
            'title' => 'Hotels',
            'slug' => 'hotels',
            'image' => '2026/12/08-e46b53b31e04.jpg',
            'form' => 'hotel',
            'eyebrow' => 'Hand-picked stays',
            'summary' => 'From Old Quarter boutique hotels in Hanoi to beach resorts in Da Nang, we recommend and book trusted 3, 4 and 5-star hotels for every budget.',
            'sections' => array(
                $text('How we book your hotel', '<p>Tell us your city, dates and budget. We suggest hotels that suit your plans, send you the options and final prices, and confirm your booking once you have chosen.</p><p>Need hotels in several cities? We can arrange them all in one request.</p>'),
                array('acf_fc_layout' => 'hotels', 'title' => 'Recommended hotels by city', 'intro' => 'A few of the hotels our guests enjoy. Ask us for more options in each city.', 'cities' => array(
                    array('city' => 'Hanoi', 'hotels' => array(
                        $hotel('Sofitel Legend Metropole Hanoi', 5, '15 Ngo Quyen, Hoan Kiem', 'Hanoi\'s historic grand hotel, opened in 1901, a short walk from Hoan Kiem Lake and the Opera House.'),
                        $hotel('Hotel de l\'Opera Hanoi – MGallery', 5, '29 Trang Tien, Hoan Kiem', 'A stylish hotel beside the Opera House, well placed for the French Quarter and the lake.'),
                        $hotel('La Siesta Classic Ma May', 4, '94 Ma May, Old Quarter', 'A boutique hotel on a lively Old Quarter street, close to cafés, markets and night walks.'),
                    )),
                    array('city' => 'Da Nang & Hoi An', 'hotels' => array(
                        $hotel('InterContinental Danang Sun Peninsula Resort', 5, 'Son Tra Peninsula, Da Nang', 'A hillside resort on a private bay, ideal for a relaxing beach stay.'),
                        $hotel('Hotel Royal Hoi An – MGallery', 5, '39 Dao Duy Tu, Hoi An', 'A riverside hotel within walking distance of Hoi An Ancient Town.'),
                    )),
                    array('city' => 'Ho Chi Minh City', 'hotels' => array(
                        $hotel('Hotel Majestic Saigon', 5, '1 Dong Khoi, District 1', 'A classic 1920s hotel on the Saigon River, steps from Dong Khoi Street.'),
                        $hotel('Liberty Central Saigon Riverside', 4, 'Ton Duc Thang, District 1', 'A modern hotel with river views, close to Nguyen Hue walking street.'),
                    )),
                )),
            ),
        ),
        array(
            'title' => 'Flight Tickets',
            'slug' => 'flight-tickets',
            'image' => '2026/12/10-3cc9d9e927b0.jpg',
            'form' => 'flight',
            'eyebrow' => 'Domestic & regional flights',
            'summary' => 'We find good-value flights around Vietnam and to nearby countries with Vietnam Airlines, Vietjet Air and Bamboo Airways, and send your e-ticket by email.',
            'sections' => array(
                $text('Flights made easy', '<p>Flying is the fastest way to connect Hanoi, Da Nang, Ho Chi Minh City and the islands. Tell us your route and dates and we will compare airlines, fares and baggage so you can choose with confidence.</p>'),
                $routes('Popular routes', array(
                    array('Hanoi', 'Ho Chi Minh City', 'about 2 h 10 min', '', 'Many flights every day'),
                    array('Hanoi', 'Da Nang', 'about 1 h 20 min', '', 'For Hoi An and Hue'),
                    array('Ho Chi Minh City', 'Da Nang', 'about 1 h 20 min'),
                    array('Hanoi', 'Phu Quoc', 'about 2 h 10 min'),
                    array('Ho Chi Minh City', 'Phu Quoc', 'about 1 h'),
                    array('Hanoi', 'Nha Trang (Cam Ranh)', 'about 1 h 50 min'),
                    array('Hanoi', 'Bangkok', 'about 2 h', '', 'International'),
                ), 'Flight times are approximate.'),
                $cards('Airlines we book', array(
                    array('Vietnam Airlines', 'Full-service national airline', 'Checked baggage and meals are usually included in the fare.'),
                    array('Vietjet Air', 'Low-cost airline', 'Very low fares and many routes; checked baggage is usually extra.'),
                    array('Bamboo Airways', 'Full-service airline', 'A good alternative on main domestic routes.'),
                )),
                $list('Good to know', array(
                    'Names must match your passport exactly',
                    'Foreign visitors need their passport for domestic flights too',
                    'Arrive at the airport about 2 hours before domestic flights and 3 hours before international flights',
                    'Low-cost fares usually include hand luggage only',
                    'Fares rise quickly around Tet (Lunar New Year) and public holidays, so book early',
                )),
            ),
        ),
        array(
            'title' => 'Train Tickets',
            'slug' => 'train-tickets',
            'image' => '2026/12/01-041e5f90424a.jpg',
            'form' => 'train',
            'eyebrow' => 'Scenic rail journeys',
            'summary' => 'Travel by train on the North–South railway or overnight to Sapa. We book seats, sleeper berths and private cabins on Vietnam Railways and partner carriages.',
            'sections' => array(
                $text('Travel Vietnam by train', '<p>The railway runs along the coast from Hanoi to Ho Chi Minh City, passing Hue, Da Nang and Nha Trang, with an overnight line from Hanoi to Lao Cai for Sapa. It is a relaxing way to travel and see the countryside.</p>'),
                $routes('Train routes', array(
                    array('Hanoi', 'Lao Cai (Sapa)', 'about 8 h', '', 'Overnight trains'),
                    array('Hanoi', 'Hue', 'about 13 h'),
                    array('Hanoi', 'Da Nang', 'about 16 h'),
                    array('Hue', 'Da Nang', 'about 3 h', '', 'Scenic Hai Van Pass'),
                    array('Da Nang', 'Nha Trang', 'about 9 h'),
                    array('Nha Trang', 'Ho Chi Minh City', 'about 8 h'),
                    array('Hanoi', 'Ho Chi Minh City', 'about 33 h', '', 'Reunification Express'),
                ), 'Travel times are approximate and depend on the train.'),
                $cards('Seat & berth classes', array(
                    array('Soft seat', 'Air-conditioned reclining seat', 'Good value for daytime and shorter journeys.'),
                    array('6-berth hard sleeper', '3 tiers · air-conditioned', 'The budget choice for overnight trips.'),
                    array('4-berth soft sleeper', '2 tiers · air-conditioned', 'The most popular choice for overnight trains.'),
                    array('Private / VIP cabin', '2 berths', 'Book the whole cabin for extra privacy, available on selected trains.'),
                )),
                $cards('Train operators', array(
                    array('Vietnam Railways', 'National operator', 'Runs all routes, including the SE trains between Hanoi and Ho Chi Minh City.'),
                    array('Private carriages to Sapa', 'Hanoi – Lao Cai', 'Several companies run upgraded sleeper carriages on Vietnam Railways trains. We will suggest the best current option.'),
                    array('The Vietage by Anantara', 'Da Nang – Quy Nhon', 'A luxury carriage with a meal served on board, for a special day on the coast.'),
                )),
            ),
        ),
        array(
            'title' => 'Bus Tickets',
            'slug' => 'bus-tickets',
            'image' => '2026/12/05-1b9f9ad79329.jpg',
            'form' => 'bus',
            'eyebrow' => 'Sleeper buses & limousines',
            'summary' => 'Comfortable sleeper buses and limousine vans to Sapa, Ha Giang, Ninh Binh and Ha Long, plus international buses to Laos and Cambodia.',
            'sections' => array(
                $text('Comfortable road travel', '<p>Buses reach many places trains and planes do not, from the mountains of the north to the Mekong Delta. We book reliable operators, help you choose between sleeper buses and limousine vans, and confirm pick-up points.</p>'),
                $routes('Domestic routes', array(
                    array('Hanoi', 'Sapa', 'about 5–6 h', '', 'Sleeper bus or limousine'),
                    array('Hanoi', 'Ha Giang', 'about 6–7 h'),
                    array('Hanoi', 'Ninh Binh', 'about 2 h'),
                    array('Hanoi', 'Ha Long', 'about 2.5–3 h'),
                    array('Ho Chi Minh City', 'Da Lat', 'about 7–8 h'),
                    array('Ho Chi Minh City', 'Mui Ne', 'about 4–5 h'),
                    array('Hoi An', 'Hue', 'about 3–4 h'),
                ), 'Travel times are approximate and depend on traffic.'),
                $routes('International routes', array(
                    array('Hanoi', 'Vientiane (Laos)', 'about 20–24 h'),
                    array('Hanoi', 'Luang Prabang (Laos)', 'about 24 h'),
                    array('Ho Chi Minh City', 'Phnom Penh (Cambodia)', 'about 6–7 h'),
                    array('Ho Chi Minh City', 'Siem Reap (Cambodia)', 'about 12–13 h'),
                ), 'Check the visa rules for your destination before you travel; we can advise.'),
                $cards('Vehicle types', array(
                    array('Sleeper bus', 'Reclining berths', 'Lie-flat berths for long and overnight trips.'),
                    array('Cabin bus', 'Private pods', 'A sleeper bus with curtained single or double cabins.'),
                    array('Limousine van', '9–11 seats', 'Spacious leather seats and door-to-door transfers on many routes.'),
                )),
                $list('Before you travel', array(
                    'Bring your passport, especially for international routes',
                    'Arrive at the pick-up point 15–30 minutes early',
                    'Large suitcases may need to go in the luggage hold',
                )),
            ),
        ),
    );
}

function vet_services_install()
{
    if (get_option('vet_services_installed') || !current_user_can('edit_pages') || !function_exists('update_field')) {
        return;
    }
    if (vet_services_overview()) {
        update_option('vet_services_installed', 1);
        return;
    }
    $overview_id = wp_insert_post(array(
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_title' => 'Services',
        'post_name' => 'services',
        'post_content' => '<p>Visas, hotels, flights, trains and buses, arranged by our Hanoi team so you can travel Vietnam with ease.</p>',
        'page_template' => 'template-services.php',
    ), true);
    if (is_wp_error($overview_id)) {
        return;
    }
    set_post_thumbnail($overview_id, vet_service_media('2026/12/01-73f03c321438.jpg'));
    foreach (vet_service_starter_pages() as $order => $page) {
        $page_id = wp_insert_post(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => $page['title'],
            'post_name' => $page['slug'],
            'post_parent' => $overview_id,
            'menu_order' => $order + 1,
            'page_template' => 'template-service.php',
        ), true);
        if (is_wp_error($page_id)) {
            continue;
        }
        set_post_thumbnail($page_id, vet_service_media($page['image']));
        update_field('field_vet_service_eyebrow', $page['eyebrow'], $page_id);
        update_field('field_vet_service_summary', $page['summary'], $page_id);
        update_field('field_vet_service_form', $page['form'], $page_id);
        update_field('field_vet_service_sections', $page['sections'], $page_id);
    }
    update_option('vet_services_installed', 1);
}
add_action('admin_init', 'vet_services_install');
