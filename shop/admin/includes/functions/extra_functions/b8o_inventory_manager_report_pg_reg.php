<?php
/* 
 * Developed by proseLA - https://rossroberts.com
 * May 11.2022 Project: Twitch Inventory Manager
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 * Base8_Obsidian for ZC-2.0.1
*/
 
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (function_exists('zen_register_admin_page')) {
    if (!zen_page_key_exists('b8o_the_inventory_manager')) {
        zen_register_admin_page('b8o_the_inventory_manager', 'BOX_INVENTORY_MANAGER_REPORT','FILENAME_INVENTORY_MANAGER_REPORT', '', 'reports', 'Y', 55);
    }
}

// unlink(__FILE__);

// EOF
