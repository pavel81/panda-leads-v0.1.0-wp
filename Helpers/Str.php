<?php
namespace PandaLeads\Helpers;

if (!defined('ABSPATH')) { exit; }

class Str {
    public static function truncate($text, $len = 120) {
        $text = wp_strip_all_tags($text);
        return mb_strlen($text) > $len ? mb_substr($text, 0, $len) . '…' : $text;
    }
}
