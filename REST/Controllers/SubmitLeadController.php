<?php
namespace PandaLeads\REST\Controllers;

use WP_REST_Request;
use WP_REST_Response;
use PandaLeads\DB\LeadsRepository;

if (!defined('ABSPATH')) { exit; }

class SubmitLeadController {
    public static function handle(WP_REST_Request $request) {
        $params = $request->get_json_params();
        if (!$params) { $params = $request->get_params(); }

        $name = isset($params['name']) ? sanitize_text_field($params['name']) : '';
        if (empty($name)) {
            return new WP_REST_Response(['success' => false, 'message' => 'Name is required'], 400);
        }

        $data = [
            'name'        => $name,
            'phone'       => isset($params['phone']) ? sanitize_text_field($params['phone']) : null,
            'email'       => isset($params['email']) ? sanitize_email($params['email']) : null,
            'location'    => isset($params['location']) ? sanitize_text_field($params['location']) : null,
            'description' => isset($params['description']) ? sanitize_textarea_field($params['description']) : null,
            'source'      => 'api',
        ];

        $insert_id = LeadsRepository::insert($data);
        if (is_wp_error($insert_id)) {
            return new WP_REST_Response(['success' => false, 'message' => 'DB insert failed'], 500);
        }

        return new WP_REST_Response(['success' => true, 'id' => $insert_id], 200);
    }
}
