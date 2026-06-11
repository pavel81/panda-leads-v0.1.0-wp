<?php
/**
 * Plugin Name: Panda Leads
 * Description: Lead management for tipař — sběr a předávání stavebních zakázek (Praha + Středočeský kraj). MVP skeleton.
 * Version: 0.1.0
 * Author: Panda Dev
 * Text Domain: panda-leads
 * Domain Path: /includes/i18n/languages
 */

if (!defined('ABSPATH')) { exit; }

define('PANDA_LEADS_VERSION', '0.1.0');
define('PANDA_LEADS_PATH', plugin_dir_path(__FILE__));
define('PANDA_LEADS_URL', plugin_dir_url(__FILE__));

require_once PANDA_LEADS_PATH . 'src/bootstrap.php';

// Activation: create DB tables, roles, defaults
register_activation_hook(__FILE__, function () {
    if (class_exists('\PandaLeads\DB\Installer')) {
        \PandaLeads\DB\Installer::install();
    }
});

// Load textdomain
add_action('plugins_loaded', function () {
    load_plugin_textdomain('panda-leads', false, dirname(plugin_basename(__FILE__)) . '/includes/i18n/languages');
});

// Admin menu
add_action('admin_menu', function () {
    if (class_exists('\PandaLeads\Admin\Menu')) {
        \PandaLeads\Admin\Menu::register();
    }
});

// Shortcodes / Front
add_action('init', function () {
    if (class_exists('\PandaLeads\Front\Shortcodes')) {
        \PandaLeads\Front\Shortcodes::register();
    }
});

// REST API
add_action('rest_api_init', function () {
    if (class_exists('\PandaLeads\REST\Routes')) {
        \PandaLeads\REST\Routes::register();
    }
});
