<?php // Base8_Obsidian for ZC-2.0.1
/*
 * Twitch Negative Inventory Report
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */
 
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (function_exists('zen_register_admin_page')) {
    if (!zen_page_key_exists('twi_neg_inventory_report')) {
        zen_register_admin_page('twi_neg_inventory_report', 'BOX_TWI_NEG_INVENTORY_REPORT','FILENAME_TWI_NEG_INVENTORY_REPORT', '', 'reports', 'Y', 19);
    }
}

// unlink(__FILE__);

// EOF
