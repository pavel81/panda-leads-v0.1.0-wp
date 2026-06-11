<?php
namespace PandaLeads\Admin;

use PandaLeads\Admin\Screens\LeadsList;

if (!defined('ABSPATH')) { exit; }

class Menu {
    public static function register() {
        add_menu_page(
            __('Panda Leads', 'panda-leads'),
            __('Panda Leads', 'panda-leads'),
            'manage_options',
            'panda-leads',
            [LeadsList::class, 'render'],
            'dashicons-groups',
            26
        );
    }
}
