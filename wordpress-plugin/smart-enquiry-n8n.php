<?php
/**
 * Plugin Name: SmartEnquiry - Divi n8n Integration
 * Description: Connects a selected Divi Contact Form to an authenticated n8n lead management webhook.
 * Version: 1.0.1
 * Author: Jayantha Kumara
 * Author URI: https://ssejayantha.com
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('et_pb_contact_form_submit', 'smartenquiry_send_to_n8n', 10, 3);

/**
 * Portfolio template. Configure SMARTENQUIRY_WEBHOOK_URL,
 * SMARTENQUIRY_WEBHOOK_KEY and SMARTENQUIRY_FORM_ID in wp-config.php.
 * Public submissions are disabled unless explicitly enabled by defining
 * SMARTENQUIRY_ALLOW_PUBLIC as the boolean true.
 */
function smartenquiry_send_to_n8n($processed_fields_values, $et_contact_error, $contact_form_info) {
    if (!empty($et_contact_error) || !is_array($contact_form_info) || !is_array($processed_fields_values)) {
        return;
    }

    if (!defined('SMARTENQUIRY_WEBHOOK_URL') ||
        !defined('SMARTENQUIRY_WEBHOOK_KEY') ||
        !defined('SMARTENQUIRY_FORM_ID')) {
        error_log('SmartEnquiry: Configuration missing.');
        return;
    }

    $form_id = $contact_form_info['contact_form_id'] ?? '';
    if (!is_string($form_id) || SMARTENQUIRY_FORM_ID === '' || $form_id !== SMARTENQUIRY_FORM_ID) {
        return;
    }

    if (!(defined('SMARTENQUIRY_ALLOW_PUBLIC') && SMARTENQUIRY_ALLOW_PUBLIC === true) &&
        !current_user_can('edit_pages')) {
        return;
    }

    // Only send to an HTTPS endpoint with a nonempty secret.
    if (wp_parse_url(SMARTENQUIRY_WEBHOOK_URL, PHP_URL_SCHEME) !== 'https' ||
        !is_string(SMARTENQUIRY_WEBHOOK_KEY) || SMARTENQUIRY_WEBHOOK_KEY === '') {
        error_log('SmartEnquiry: Invalid webhook configuration.');
        return;
    }

    $get_field = static function ($field_id) use ($processed_fields_values) {
        $value = $processed_fields_values[$field_id]['value'] ?? '';
        return is_string($value) ? wp_unslash($value) : '';
    };

    $payload = [
        'name'    => sanitize_text_field($get_field('name')),
        'email'   => sanitize_email($get_field('email')),
        'phone'   => sanitize_text_field($get_field('phone')),
        'company' => sanitize_text_field($get_field('company')),
        'service' => sanitize_text_field($get_field('service')),
        'budget'  => sanitize_text_field($get_field('budget')),
        'message' => sanitize_textarea_field($get_field('message')),
        'source'  => 'WordPress Divi Contact Form',
    ];

    if ($payload['name'] === '' || !is_email($payload['email']) ||
        $payload['service'] === '' || $payload['message'] === '') {
        error_log('SmartEnquiry: Required field validation failed.');
        return;
    }

    $json = wp_json_encode($payload);
    if ($json === false) {
        error_log('SmartEnquiry: JSON encoding failed.');
        return;
    }

    $response = wp_remote_post(SMARTENQUIRY_WEBHOOK_URL, [
        'timeout'     => 15,
        'redirection' => 0,
        'sslverify'   => true,
        'headers'     => [
            'Content-Type'      => 'application/json',
            'X-SmartEnquiry-Key' => SMARTENQUIRY_WEBHOOK_KEY,
        ],
        'body'        => $json,
    ]);

    if (is_wp_error($response)) {
        error_log('SmartEnquiry: Webhook connection failed.');
        return;
    }

    $status_code = (int) wp_remote_retrieve_response_code($response);
    if ($status_code < 200 || $status_code >= 300) {
        error_log('SmartEnquiry: Webhook HTTP error ' . $status_code);
    }
}
