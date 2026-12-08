<?php

if (!defined('ABSPATH')) {
    exit;
}

function vet_register_product_fields()
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_vet_product_details',
        'title' => __('Tour & Cruise Details', 'victory-era-travel'),
        'fields' => array(
            array(
                'key' => 'field_vet_tour_inclusions',
                'label' => __('Inclusions', 'victory-era-travel'),
                'name' => 'vet_tour_inclusions',
                'type' => 'wysiwyg',
                'instructions' => __('Enter confirmed services included in the tour. This appears in a separate section from the itinerary.', 'victory-era-travel'),
                'tabs' => 'all',
                'toolbar' => 'basic',
                'media_upload' => 0,
            ),
            array(
                'key' => 'field_vet_tour_exclusions',
                'label' => __('Exclusions', 'victory-era-travel'),
                'name' => 'vet_tour_exclusions',
                'type' => 'wysiwyg',
                'instructions' => __('Enter confirmed services and costs excluded from the tour. This appears in a separate section from the itinerary.', 'victory-era-travel'),
                'tabs' => 'all',
                'toolbar' => 'basic',
                'media_upload' => 0,
            ),
            array(
                'key' => 'field_vet_price_type',
                'label' => __('Price display type', 'victory-era-travel'),
                'name' => 'vet_price_type',
                'type' => 'select',
                'instructions' => __('Choose fixed or range pricing. “Keep current price” continues to use the existing Price field without changing older product data.', 'victory-era-travel'),
                'choices' => array(
                    'existing' => __('Keep current price', 'victory-era-travel'),
                    'fixed' => __('Fixed price', 'victory-era-travel'),
                    'range' => __('Price range', 'victory-era-travel'),
                ),
                'default_value' => 'existing',
                'ui' => 1,
                'return_format' => 'value',
            ),
            array(
                'key' => 'field_vet_price_fixed',
                'label' => __('Fixed price', 'victory-era-travel'),
                'name' => 'vet_price_fixed',
                'type' => 'text',
                'instructions' => __('For example: $150 per person', 'victory-era-travel'),
                'conditional_logic' => array(array(array('field' => 'field_vet_price_type', 'operator' => '==', 'value' => 'fixed'))),
            ),
            array(
                'key' => 'field_vet_price_min',
                'label' => __('Minimum price', 'victory-era-travel'),
                'name' => 'vet_price_min',
                'type' => 'text',
                'instructions' => __('Use the lowest comparable per-person price, for example: $67. Do not mix per-person and per-cabin prices in one range.', 'victory-era-travel'),
                'conditional_logic' => array(array(array('field' => 'field_vet_price_type', 'operator' => '==', 'value' => 'range'))),
            ),
            array(
                'key' => 'field_vet_price_max',
                'label' => __('Maximum price', 'victory-era-travel'),
                'name' => 'vet_price_max',
                'type' => 'text',
                'instructions' => __('Use the highest comparable per-person price, for example: $350. Do not mix per-person and per-cabin prices in one range.', 'victory-era-travel'),
                'conditional_logic' => array(array(array('field' => 'field_vet_price_type', 'operator' => '==', 'value' => 'range'))),
            ),
            array(
                'key' => 'field_vet_cruise_stars',
                'label' => __('Cruise star rating', 'victory-era-travel'),
                'name' => 'vet_cruise_stars',
                'type' => 'number',
                'instructions' => __('Enter a verified 1–6 star rating. When set, it appears automatically on both the tour card and detail page. Leave blank if the rating is not verified.', 'victory-era-travel'),
                'min' => 1,
                'max' => 6,
                'step' => 1,
            ),
            array(
                'key' => 'field_vet_tour_details',
                'label' => __('Tour information (Label / Value)', 'victory-era-travel'),
                'name' => 'vet_tour_details',
                'type' => 'repeater',
                'instructions' => __('Use Add information row to enter facts such as Start / End, Departure, and Capacity. All rows appear in Tour information; choose which also appear on tour cards and in the “Ask about this tour” panel.', 'victory-era-travel'),
                'layout' => 'table',
                'button_label' => __('Add information row', 'victory-era-travel'),
                'sub_fields' => array(
                    array(
                        'key' => 'field_vet_tour_detail_icon',
                        'label' => __('Icon', 'victory-era-travel'),
                        'name' => 'icon',
                        'type' => 'select',
                        'instructions' => __('Optional icon shown beside this label on cards and detail pages.', 'victory-era-travel'),
                        'choices' => array(
                            'clock' => __('Duration / time', 'victory-era-travel'),
                            'calendar' => __('Date / departure', 'victory-era-travel'),
                            'location' => __('Location / destination', 'victory-era-travel'),
                            'globe' => __('Language', 'victory-era-travel'),
                            'users' => __('Group size / travelers', 'victory-era-travel'),
                            'bus' => __('Transportation', 'victory-era-travel'),
                            'utensils' => __('Meals', 'victory-era-travel'),
                            'bed' => __('Accommodation', 'victory-era-travel'),
                            'activity' => __('Activity', 'victory-era-travel'),
                            'guide' => __('Tour guide', 'victory-era-travel'),
                            'ticket' => __('Ticket / entrance', 'victory-era-travel'),
                        ),
                        'allow_null' => 1,
                        'ui' => 1,
                        'return_format' => 'value',
                    ),
                    array(
                        'key' => 'field_vet_tour_detail_label',
                        'label' => __('Label', 'victory-era-travel'),
                        'name' => 'label',
                        'type' => 'text',
                        'instructions' => __('For example: Start / End, Departure, or Capacity.', 'victory-era-travel'),
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_vet_tour_detail_value',
                        'label' => __('Value', 'victory-era-travel'),
                        'name' => 'value',
                        'type' => 'text',
                        'instructions' => __('For example: Hanoi / Ninh Binh, Daily, or 32 People.', 'victory-era-travel'),
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_vet_tour_detail_show_on_card',
                        'label' => __('Show on card', 'victory-era-travel'),
                        'name' => 'show_on_card',
                        'type' => 'select',
                        'instructions' => __('Choose whether this row appears on tour cards and in the “Ask about this tour” panel, or only on the detail page.', 'victory-era-travel'),
                        'choices' => array(
                            '1' => __('Show on card and booking panel', 'victory-era-travel'),
                            '0' => __('Detail page only', 'victory-era-travel'),
                        ),
                        'default_value' => '0',
                        'allow_null' => 0,
                        'ui' => 1,
                        'return_format' => 'value',
                    ),
                ),
            ),
            array(
                'key' => 'field_vet_room_source_benefits',
                'label' => __('Accommodation booking benefits (source reference)', 'victory-era-travel'),
                'name' => 'vet_room_source_benefits',
                'type' => 'textarea',
                'instructions' => __('Record the source and applicable conditions for reference only. This field is not displayed on the public website and does not establish Victory Era Travel booking terms.', 'victory-era-travel'),
                'rows' => 5,
            ),
            array(
                'key' => 'field_vet_room_types',
                'label' => __('Accommodation / Room Types', 'victory-era-travel'),
                'name' => 'vet_room_types',
                'type' => 'repeater',
                'instructions' => __('Manage each overnight cruise room separately. Drag rows to change their display order.', 'victory-era-travel'),
                'layout' => 'block',
                'button_label' => __('Add room type', 'victory-era-travel'),
                'sub_fields' => array(
                    array(
                        'key' => 'field_vet_room_name',
                        'label' => __('Room name', 'victory-era-travel'),
                        'name' => 'name',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_vet_room_image',
                        'label' => __('Room image', 'victory-era-travel'),
                        'name' => 'image',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'medium',
                        'library' => 'all',
                    ),
                    array(
                        'key' => 'field_vet_room_capacity',
                        'label' => __('Guest capacity', 'victory-era-travel'),
                        'name' => 'capacity',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_vet_room_area',
                        'label' => __('Area', 'victory-era-travel'),
                        'name' => 'area',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_vet_room_bed_type',
                        'label' => __('Bed type', 'victory-era-travel'),
                        'name' => 'bed_type',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_vet_room_amenities',
                        'label' => __('Amenities', 'victory-era-travel'),
                        'name' => 'amenities',
                        'type' => 'textarea',
                        'instructions' => __('Publicly displayed facilities, separated by commas or new lines.', 'victory-era-travel'),
                        'rows' => 3,
                        'new_lines' => '',
                    ),
                    array(
                        'key' => 'field_vet_room_source_highlights',
                        'label' => __('Room highlights (source reference)', 'victory-era-travel'),
                        'name' => 'source_highlights',
                        'type' => 'textarea',
                        'instructions' => __('Record the source and its room highlights for reference only. This field is not displayed publicly; source booking policies do not establish Victory Era Travel terms.', 'victory-era-travel'),
                        'rows' => 4,
                    ),
                    array(
                        'key' => 'field_vet_room_public_source_highlights',
                        'label' => __('Public source highlights', 'victory-era-travel'),
                        'name' => 'public_source_highlights',
                        'type' => 'textarea',
                        'instructions' => __('Enter one source-listed highlight per line. These appear publicly; include any applicable conditions.', 'victory-era-travel'),
                        'rows' => 4,
                    ),
                    array(
                        'key' => 'field_vet_room_highlights_source_url',
                        'label' => __('Highlights source URL', 'victory-era-travel'),
                        'name' => 'highlights_source_url',
                        'type' => 'url',
                        'instructions' => __('Record the source of the public highlights for reference; the link is not displayed publicly.', 'victory-era-travel'),
                    ),
                    array(
                        'key' => 'field_vet_room_description',
                        'label' => __('Room description', 'victory-era-travel'),
                        'name' => 'description',
                        'type' => 'textarea',
                        'rows' => 4,
                    ),
                ),
            ),
        ),
        'location' => array(array(array('param' => 'post_type', 'operator' => '==', 'value' => 'product'))),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
        'show_in_rest' => 0,
    ));
}
add_action('acf/init', 'vet_register_product_fields');

function vet_register_homepage_fields()
{
    if (!function_exists('acf_add_options_page') || !function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_options_page(array(
        'page_title' => __('Homepage Best Sellers', 'victory-era-travel'),
        'menu_title' => __('Homepage Best Sellers', 'victory-era-travel'),
        'menu_slug' => 'vet-homepage-best-sellers',
        'capability' => 'edit_posts',
        'redirect' => false,
    ));

    acf_add_local_field_group(array(
        'key' => 'group_vet_homepage_best_sellers',
        'title' => __('Homepage Best Sellers', 'victory-era-travel'),
        'fields' => array(
            array(
                'key' => 'field_vet_home_best_sellers',
                'label' => __('Best-seller categories', 'victory-era-travel'),
                'name' => 'vet_home_best_sellers',
                'type' => 'repeater',
                'instructions' => __('Add a tab for each category. Choose exactly four products per tab; their order here determines how they appear on the homepage.', 'victory-era-travel'),
                'layout' => 'block',
                'button_label' => __('Add category', 'victory-era-travel'),
                'min' => 1,
                'sub_fields' => array(
                    array(
                        'key' => 'field_vet_home_best_seller_label',
                        'label' => __('Category / tab name', 'victory-era-travel'),
                        'name' => 'label',
                        'type' => 'text',
                        'instructions' => __('For example: Ha Long & Lan Ha, Hanoi, or Ninh Binh.', 'victory-era-travel'),
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_vet_home_best_seller_products',
                        'label' => __('Select 4 products', 'victory-era-travel'),
                        'name' => 'products',
                        'type' => 'relationship',
                        'instructions' => __('Select exactly four published tours. Drag them to set the display order.', 'victory-era-travel'),
                        'post_type' => array('product'),
                        'filters' => array('search'),
                        'elements' => array('featured_image'),
                        'min' => 4,
                        'max' => 4,
                        'return_format' => 'id',
                        'required' => 1,
                    ),
                ),
            ),
        ),
        'location' => array(array(array('param' => 'options_page', 'operator' => '==', 'value' => 'vet-homepage-best-sellers'))),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
        'show_in_rest' => 0,
    ));
}
add_action('acf/init', 'vet_register_homepage_fields', 20);
