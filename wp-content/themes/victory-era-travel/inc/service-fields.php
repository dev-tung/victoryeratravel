<?php

if (!defined('ABSPATH')) {
    exit;
}

// ACF fields for the "Service detail" page template. Each detail page is built from flexible sections, so the five
// services share one template while Visa, Hotels, Flights, Trains and Buses keep their own content.

function vet_service_layout($name, $label, $sub_fields)
{
    return array(
        'key' => 'layout_vet_svc_' . $name,
        'name' => $name,
        'label' => $label,
        'display' => 'block',
        'sub_fields' => array_merge(array(
            array('key' => 'field_vet_svc_' . $name . '_title', 'label' => __('Section title', 'victory-era-travel'), 'name' => 'title', 'type' => 'text', 'instructions' => __('Also used in the "On this page" menu.', 'victory-era-travel')),
            array('key' => 'field_vet_svc_' . $name . '_intro', 'label' => __('Intro text', 'victory-era-travel'), 'name' => 'intro', 'type' => 'textarea', 'rows' => 3, 'new_lines' => 'br'),
        ), $sub_fields),
    );
}

function vet_service_sub($layout, $name, $label, $type, $extra = array())
{
    return array_merge(array('key' => 'field_vet_svc_' . $layout . '_' . $name, 'label' => $label, 'name' => $name, 'type' => $type), $extra);
}

function vet_register_service_fields()
{
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_vet_service_page',
        'title' => __('Service page', 'victory-era-travel'),
        'position' => 'acf_after_title',
        'fields' => array(
            array(
                'key' => 'field_vet_service_eyebrow',
                'label' => __('Small heading above the title', 'victory-era-travel'),
                'name' => 'vet_service_eyebrow',
                'type' => 'text',
                'placeholder' => __('e.g. Vietnam e-visa made simple', 'victory-era-travel'),
            ),
            array(
                'key' => 'field_vet_service_summary',
                'label' => __('Short description', 'victory-era-travel'),
                'name' => 'vet_service_summary',
                'type' => 'textarea',
                'rows' => 3,
                'instructions' => __('Shown under the page title and on the Services overview card. The card image is the page\'s Featured image.', 'victory-era-travel'),
            ),
            array(
                'key' => 'field_vet_service_form',
                'label' => __('Request form', 'victory-era-travel'),
                'name' => 'vet_service_form',
                'type' => 'select',
                'instructions' => __('The form shown at the bottom of this page. Submissions are saved under Service requests.', 'victory-era-travel'),
                'choices' => array_merge(array('' => __('No form', 'victory-era-travel')), wp_list_pluck(vet_service_forms(), 'label')),
                'return_format' => 'value',
            ),
            array(
                'key' => 'field_vet_service_sections',
                'label' => __('Page sections', 'victory-era-travel'),
                'name' => 'vet_service_sections',
                'type' => 'flexible_content',
                'instructions' => __('Add, remove and drag sections to build the page.', 'victory-era-travel'),
                'button_label' => __('Add section', 'victory-era-travel'),
                'layouts' => array(
                    vet_service_layout('text', __('Text', 'victory-era-travel'), array(
                        vet_service_sub('text', 'content', __('Content', 'victory-era-travel'), 'wysiwyg', array('tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0)),
                    )),
                    vet_service_layout('prices', __('Price table', 'victory-era-travel'), array(
                        vet_service_sub('prices', 'rows', __('Prices', 'victory-era-travel'), 'repeater', array('layout' => 'table', 'button_label' => __('Add price', 'victory-era-travel'), 'sub_fields' => array(
                            vet_service_sub('prices', 'option', __('Option', 'victory-era-travel'), 'text'),
                            vet_service_sub('prices', 'time', __('Processing time', 'victory-era-travel'), 'text'),
                            vet_service_sub('prices', 'price', __('Price', 'victory-era-travel'), 'text'),
                            vet_service_sub('prices', 'note', __('Note', 'victory-era-travel'), 'text'),
                        ))),
                        vet_service_sub('prices', 'footnote', __('Note under the table', 'victory-era-travel'), 'text'),
                    )),
                    vet_service_layout('checklist', __('Checklist', 'victory-era-travel'), array(
                        vet_service_sub('checklist', 'items', __('Items', 'victory-era-travel'), 'repeater', array('layout' => 'table', 'button_label' => __('Add item', 'victory-era-travel'), 'sub_fields' => array(
                            vet_service_sub('checklist', 'text', __('Item', 'victory-era-travel'), 'text'),
                        ))),
                    )),
                    vet_service_layout('steps', __('Process steps', 'victory-era-travel'), array(
                        vet_service_sub('steps', 'steps', __('Steps', 'victory-era-travel'), 'repeater', array('layout' => 'block', 'button_label' => __('Add step', 'victory-era-travel'), 'sub_fields' => array(
                            vet_service_sub('steps_item', 'title', __('Step', 'victory-era-travel'), 'text'),
                            vet_service_sub('steps_item', 'text', __('Description', 'victory-era-travel'), 'textarea', array('rows' => 2)),
                        ))),
                    )),
                    vet_service_layout('faq', __('FAQ', 'victory-era-travel'), array(
                        vet_service_sub('faq', 'items', __('Questions', 'victory-era-travel'), 'repeater', array('layout' => 'block', 'button_label' => __('Add question', 'victory-era-travel'), 'sub_fields' => array(
                            vet_service_sub('faq', 'question', __('Question', 'victory-era-travel'), 'text'),
                            vet_service_sub('faq', 'answer', __('Answer', 'victory-era-travel'), 'textarea', array('rows' => 3, 'new_lines' => 'br')),
                        ))),
                    )),
                    vet_service_layout('hotels', __('Hotels by city', 'victory-era-travel'), array(
                        vet_service_sub('hotels', 'cities', __('Cities', 'victory-era-travel'), 'repeater', array('layout' => 'block', 'button_label' => __('Add city', 'victory-era-travel'), 'sub_fields' => array(
                            vet_service_sub('hotels', 'city', __('City', 'victory-era-travel'), 'text'),
                            vet_service_sub('hotels', 'hotels', __('Hotels', 'victory-era-travel'), 'repeater', array('layout' => 'block', 'button_label' => __('Add hotel', 'victory-era-travel'), 'sub_fields' => array(
                                vet_service_sub('hotels', 'name', __('Hotel name', 'victory-era-travel'), 'text'),
                                vet_service_sub('hotels', 'stars', __('Star rating', 'victory-era-travel'), 'select', array('choices' => array('3' => '3★', '4' => '4★', '5' => '5★'), 'default_value' => '4', 'return_format' => 'value')),
                                vet_service_sub('hotels', 'image', __('Image', 'victory-era-travel'), 'image', array('return_format' => 'id', 'preview_size' => 'medium')),
                                vet_service_sub('hotels', 'address', __('Area / address', 'victory-era-travel'), 'text'),
                                vet_service_sub('hotels', 'description', __('Description', 'victory-era-travel'), 'textarea', array('rows' => 3)),
                            ))),
                        ))),
                    )),
                    vet_service_layout('routes', __('Routes table', 'victory-era-travel'), array(
                        vet_service_sub('routes', 'routes', __('Routes', 'victory-era-travel'), 'repeater', array('layout' => 'table', 'button_label' => __('Add route', 'victory-era-travel'), 'sub_fields' => array(
                            vet_service_sub('routes', 'from', __('From', 'victory-era-travel'), 'text'),
                            vet_service_sub('routes', 'to', __('To', 'victory-era-travel'), 'text'),
                            vet_service_sub('routes', 'duration', __('Travel time', 'victory-era-travel'), 'text'),
                            vet_service_sub('routes', 'price', __('Price', 'victory-era-travel'), 'text', array('instructions' => __('Optional, e.g. From $25', 'victory-era-travel'))),
                            vet_service_sub('routes', 'note', __('Note', 'victory-era-travel'), 'text'),
                        ))),
                    )),
                    vet_service_layout('cards', __('Cards', 'victory-era-travel'), array(
                        vet_service_sub('cards', 'cards', __('Cards', 'victory-era-travel'), 'repeater', array('layout' => 'block', 'button_label' => __('Add card', 'victory-era-travel'), 'instructions' => __('For seat classes, operators, airlines and similar.', 'victory-era-travel'), 'sub_fields' => array(
                            vet_service_sub('cards_item', 'title', __('Title', 'victory-era-travel'), 'text'),
                            vet_service_sub('cards_item', 'meta', __('Highlight', 'victory-era-travel'), 'text', array('instructions' => __('Optional short line, e.g. 4 berths · air-conditioned', 'victory-era-travel'))),
                            vet_service_sub('cards_item', 'text', __('Description', 'victory-era-travel'), 'textarea', array('rows' => 2)),
                            vet_service_sub('cards_item', 'image', __('Image', 'victory-era-travel'), 'image', array('return_format' => 'id', 'preview_size' => 'thumbnail')),
                        ))),
                    )),
                ),
            ),
        ),
        'location' => array(array(array('param' => 'page_template', 'operator' => '==', 'value' => 'template-service.php'))),
        'hide_on_screen' => array('the_content'),
    ));
}
add_action('acf/init', 'vet_register_service_fields');
