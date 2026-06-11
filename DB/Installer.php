<?php
namespace PandaLeads\DB;

if (!defined('ABSPATH')) { exit; }

class Installer {
    public static function install() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        $table = $wpdb->prefix . 'panda_leads';

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $sql = "CREATE TABLE {$table} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(190) NOT NULL,
            phone VARCHAR(50) DEFAULT NULL,
            email VARCHAR(190) DEFAULT NULL,
            location VARCHAR(190) DEFAULT NULL,
            description TEXT DEFAULT NULL,
            budget_min INT DEFAULT NULL,
            budget_max INT DEFAULT NULL,
            source VARCHAR(50) DEFAULT 'form',
            status VARCHAR(32) DEFAULT 'NEW',
            partner_id BIGINT UNSIGNED DEFAULT NULL,
            reward_type VARCHAR(16) DEFAULT NULL,
            reward_value DECIMAL(10,2) DEFAULT NULL,
            created_by BIGINT UNSIGNED DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY  (id),
            KEY status (status),
            KEY partner_id (partner_id),
            KEY created_at (created_at)
        ) {$charset_collate};";

        dbDelta($sql);

        add_option('panda_leads_db_version', PANDA_LEADS_VERSION);
    }
}
