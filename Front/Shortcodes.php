<?php
namespace PandaLeads\Front;

use PandaLeads\Security\Nonce;
use PandaLeads\Front\FormHandler;

if (!defined('ABSPATH')) { exit; }

class Shortcodes {
    public static function register() {
        add_shortcode('panda_lead_form', [__CLASS__, 'renderLeadForm']);
    }

    public static function renderLeadForm($atts = [], $content = '') {
        ob_start();
        $message = FormHandler::handlePost();
        $nonce = Nonce::create('panda_lead_submit');
        $action_url = esc_url($_SERVER['REQUEST_URI']);

        if (!empty($message)) {
            echo '<div class="panda-leads-message">' . esc_html($message) . '</div>';
        }
        ?>
        <form action="<?php echo $action_url; ?>" method="post" class="panda-leads-form">
            <input type="hidden" name="_panda_leads_nonce" value="<?php echo esc_attr($nonce); ?>" />
            <p>
                <label>Jméno a příjmení*</label><br/>
                <input type="text" name="pl_name" required />
            </p>
            <p>
                <label>Telefon</label><br/>
                <input type="tel" name="pl_phone" />
            </p>
            <p>
                <label>E‑mail</label><br/>
                <input type="email" name="pl_email" />
            </p>
            <p>
                <label>Lokalita (město/okres)</label><br/>
                <input type="text" name="pl_location" />
            </p>
            <p>
                <label>Popis zakázky</label><br/>
                <textarea name="pl_description" rows="5"></textarea>
            </p>
            <p>
                <label>
                    <input type="checkbox" name="pl_gdpr" value="1" required />
                    Souhlasím se zpracováním údajů pro účely zprostředkování zakázky.
                </label>
            </p>
            <p>
                <button type="submit" name="pl_submit" value="1">Odeslat tip</button>
            </p>
        </form>
        <?php
        return ob_get_clean();
    }
}
