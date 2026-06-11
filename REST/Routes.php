<?php
namespace PandaLeads\REST;

use PandaLeads\REST\Controllers\SubmitLeadController;

if (!defined('ABSPATH')) { exit; }

class Routes {
    public static function register() {
        register_rest_route('panda-leads/v1', '/submit', [
            'methods'  => 'POST',
            'callback' => [SubmitLeadController::class, 'handle'],
            'permission_callback' => '__return_true', // TODO: add proper auth/rate-limit
        ]);
    }
}
