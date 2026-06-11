<?php
namespace PandaLeads\DB;

if (!defined('ABSPATH')) { exit; }

class LeadsRepository {
    protected static function table() {
        global $wpdb;
        return $wpdb->prefix . 'panda_leads';
    }

    public static function insert(array $data) {
        global $wpdb;
        $table = self::table();
        $defaults = [
            'name' => '',
            'phone' => null,
            'email' => null,
            'location' => null,
            'description' => null,
            'budget_min' => null,
            'budget_max' => null,
            'source' => 'form',
            'status' => 'NEW',
            'partner_id' => null,
            'reward_type' => null,
            'reward_value' => null,
            'created_by' => null,
            'created_at' => current_time('mysql'),
            'updated_at' => current_time('mysql'),
        ];
        $row = array_merge($defaults, $data);
        $res = $wpdb->insert($table, $row);
        if ($res === false) {
            return new \WP_Error('db_insert_error', 'Failed to insert lead.');
        }
        return (int) $wpdb->insert_id;
    }

    public static function latest($limit = 20) {
        global $wpdb;
        $table = self::table();
        $limit = intval($limit);
        return $wpdb->get_results("SELECT * FROM {$table} ORDER BY created_at DESC LIMIT {$limit}", ARRAY_A);
    }
}
