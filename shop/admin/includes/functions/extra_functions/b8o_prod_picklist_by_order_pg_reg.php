<?php
/*
 * Twitch Product Pick List by Order
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 * Base8_Obsidian for ZC-2.0.1
 */
 
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (function_exists('zen_register_admin_page')) {
    if (!zen_page_key_exists('b8o_prod_picklist_order_report')) {
        zen_register_admin_page('b8o_prod_picklist_order_report', 'BOX_PROD_PICKLIST_ORDER_REPORT','FILENAME_PROD_PICKLIST_ORDER_REPORT', '', 'reports', 'Y', 51);
    }
}

// unlink(__FILE__);

// EOF
