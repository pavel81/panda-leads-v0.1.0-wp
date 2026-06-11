<?php
namespace PandaLeads\Domain;

if (!defined('ABSPATH')) { exit; }

class LeadStatus {
    const NEW = 'NEW';
    const VERIFYING = 'VERIFYING';
    const ASSIGNED = 'ASSIGNED';
    const NEGOTIATION = 'NEGOTIATION';
    const WON = 'WON';
    const LOST = 'LOST';
    const PAID = 'PAID';
}
