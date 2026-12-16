<?php
// Request form for one service. $args: type (key of vet_service_forms()), page_id, suggestions (field name => values for a datalist).
$type = $args['type'];
$forms = vet_service_forms();
$form = $forms[$type];
$suggestions = isset($args['suggestions']) ? $args['suggestions'] : array();
$status = isset($_GET['request']) && is_string($_GET['request']) ? sanitize_key(wp_unslash($_GET['request'])) : '';
$messages = vet_service_request_messages();
$today = current_time('Y-m-d');
?>
<section class="service-request" id="service-request">
    <form class="booking-form service-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <div class="booking-form__head">
            <p class="eyebrow"><?php esc_html_e('Free, no-obligation request', 'victory-era-travel'); ?></p>
            <h2><?php echo esc_html($form['title']); ?></h2>
            <p><?php esc_html_e('Tell us what you need and our team will reply with options and the final price.', 'victory-era-travel'); ?></p>
        </div>
        <p class="service-form__status<?php echo $status === 'sent' ? ' is-success' : ''; ?>" role="status" aria-live="polite"<?php echo isset($messages[$status]) ? '' : ' hidden'; ?>><?php echo isset($messages[$status]) ? esc_html($messages[$status]) : ''; ?></p>
        <input type="hidden" name="action" value="vet_service_request">
        <input type="hidden" name="vet_service" value="<?php echo esc_attr($type); ?>">
        <input type="hidden" name="vet_page" value="<?php echo esc_attr($args['page_id']); ?>">
        <div class="booking-form__grid">
            <?php foreach (vet_service_form_fields($type) as $name => $field) :
                $id = 'svc-' . $type . '-' . $name;
                $list = !empty($field['suggest']) && !empty($suggestions[$field['suggest']]) ? $id . '-list' : '';
                $attrs = !empty($field['required']) ? ' required' : '';
                if (!empty($field['autocomplete'])) {
                    $attrs .= ' autocomplete="' . esc_attr($field['autocomplete']) . '"';
                }
                if (!empty($field['placeholder'])) {
                    $attrs .= ' placeholder="' . esc_attr($field['placeholder']) . '"';
                }
                if ($field['type'] === 'date' && (!empty($field['future']) || !empty($field['after']))) {
                    $attrs .= ' min="' . esc_attr($today) . '"';
                }
                if (!empty($field['after'])) {
                    $attrs .= ' data-after="' . esc_attr('svc-' . $type . '-' . $field['after']) . '"';
                }
                ?>
                <label class="<?php echo $field['type'] === 'textarea' ? 'booking-form__full' : ''; ?>" for="<?php echo esc_attr($id); ?>" data-field="<?php echo esc_attr($name); ?>">
                    <span><?php echo esc_html($field['label']); ?><?php echo !empty($field['required']) ? ' <abbr title="' . esc_attr__('required', 'victory-era-travel') . '">*</abbr>' : ''; ?></span>
                    <?php if ($field['type'] === 'select') : ?>
                        <select id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>"<?php echo $attrs; ?>><?php foreach ($field['options'] as $value => $label) : ?><option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option><?php endforeach; ?></select>
                    <?php elseif ($field['type'] === 'textarea') : ?>
                        <textarea id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" rows="4" maxlength="2000"<?php echo $attrs; ?>></textarea>
                    <?php elseif ($field['type'] === 'number') : ?>
                        <input id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" type="number" min="<?php echo esc_attr($field['min']); ?>" max="<?php echo esc_attr($field['max']); ?>" value="<?php echo esc_attr($field['default']); ?>" inputmode="numeric"<?php echo $attrs; ?>>
                    <?php else : ?>
                        <input id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" type="<?php echo esc_attr($field['type']); ?>" maxlength="200"<?php echo $list ? ' list="' . esc_attr($list) . '"' : ''; ?><?php echo $attrs; ?>>
                        <?php if ($list) : ?><datalist id="<?php echo esc_attr($list); ?>"><?php foreach ($suggestions[$field['suggest']] as $suggestion) : ?><option value="<?php echo esc_attr($suggestion); ?>"></option><?php endforeach; ?></datalist><?php endif; ?>
                    <?php endif; ?>
                </label>
            <?php endforeach; ?>
            <label class="service-form__hp" aria-hidden="true"><?php esc_html_e('Leave this field empty', 'victory-era-travel'); ?><input type="text" name="vet_hp" tabindex="-1" autocomplete="off"></label>
        </div>
        <button class="button button--sun" type="submit"><?php echo esc_html($form['button']); ?></button>
        <p class="booking-form__note"><?php esc_html_e('We use your details only to reply to this request. Prefer to chat? Message us on WhatsApp or Zalo at +84 835 261 999.', 'victory-era-travel'); ?></p>
    </form>
</section>
