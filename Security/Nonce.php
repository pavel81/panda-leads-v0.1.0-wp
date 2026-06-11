<?php
namespace PandaLeads\Security;

if (!defined('ABSPATH')) { exit; }

class Nonce {
    public static function create($action) {
        return wp_create_nonce($action);
    }
    public static function verify($nonce, $action) {
        return (bool) wp_verify_nonce($nonce, $action);
    }
}
