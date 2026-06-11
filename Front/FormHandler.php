<?php
namespace PandaLeads\Front;

use PandaLeads\Security\Nonce;
use PandaLeads\DB\LeadsRepository;

if (!defined('ABSPATH')) { exit; }

class FormHandler {
    public static function handlePost() {
        if (!isset($_POST['pl_submit'])) {
            return '';
        }
        if (!isset($_POST['_panda_leads_nonce']) || !Nonce::verify($_POST['_panda_leads_nonce'], 'panda_lead_submit')) {
            return __('Bezpečnostní kontrola selhala. Zkuste to prosím znovu.', 'panda-leads');
        }
        if (empty($_POST['pl_name']) || empty($_POST['pl_gdpr'])) {
            return __('Vyplňte prosím povinná pole.', 'panda-leads');
        }

        $name = sanitize_text_field(wp_unslash($_POST['pl_name']));
        $phone = isset($_POST['pl_phone']) ? sanitize_text_field(wp_unslash($_POST['pl_phone'])) : null;
        $email = isset($_POST['pl_email']) ? sanitize_email(wp_unslash($_POST['pl_email'])) : null;
        $location = isset($_POST['pl_location']) ? sanitize_text_field(wp_unslash($_POST['pl_location'])) : null;
        $description = isset($_POST['pl_description']) ? sanitize_textarea_field(wp_unslash($_POST['pl_description'])) : null;

        $insert_id = LeadsRepository::insert([
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'location' => $location,
            'description' => $description,
            'source' => 'form',
        ]);

        if (is_wp_error($insert_id)) {
            return __('Nepodařilo se uložit tip. Zkuste to prosím později.', 'panda-leads');
        }

        return __('Děkujeme! Váš tip byl úspěšně odeslán.', 'panda-leads');
    }
}
