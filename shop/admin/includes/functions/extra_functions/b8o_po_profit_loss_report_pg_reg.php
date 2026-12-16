<?php
/* 
 * Products Ordered Profit Loss Report
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 * Base8_Obsidian for ZC-2.0.1
*/
 
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (function_exists('zen_register_admin_page')) {
    if (!zen_page_key_exists('b8o_po_profit_loss_report')) {
        zen_register_admin_page('b8o_po_profit_loss_report', 'BOX_TWI_PO_PROFIT_LOSS_REPORT','FILENAME_TWI_PO_PROFIT_LOSS_REPORT', '', 'reports', 'Y', 49);
    }
}

// unlink(__FILE__);

// EOF
