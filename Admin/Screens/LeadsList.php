<?php
namespace PandaLeads\Admin\Screens;

use PandaLeads\DB\LeadsRepository;

if (!defined('ABSPATH')) { exit; }

class LeadsList {
    public static function render() {
        if (!current_user_can('manage_options')) {
            wp_die(__('Nemáte oprávnění k zobrazení této stránky.', 'panda-leads'));
        }
        echo '<div class="wrap"><h1>Panda Leads — poslední tipy</h1>';
        $rows = LeadsRepository::latest(50);
        if (empty($rows)) {
            echo '<p>Zatím žádné tipy.</p></div>';
            return;
        }
        echo '<table class="widefat striped"><thead><tr>';
        echo '<th>ID</th><th>Datum</th><th>Jméno</th><th>Telefon</th><th>E‑mail</th><th>Lokalita</th><th>Status</th>';
        echo '</tr></thead><tbody>';
        foreach ($rows as $r) {
            printf(
                '<tr><td>%d</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>',
                intval($r['id']),
                esc_html($r['created_at']),
                esc_html($r['name']),
                esc_html($r['phone'] ?? ''),
                esc_html($r['email'] ?? ''),
                esc_html($r['location'] ?? ''),
                esc_html($r['status'] ?? 'NEW')
            );
        }
        echo '</tbody></table></div>';
    }
}
