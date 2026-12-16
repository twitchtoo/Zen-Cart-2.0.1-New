<?php // Base8_Obsidian for ZC-2.0.1
/*
 * A Blank Report for Testing 
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */
 
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (function_exists('zen_register_admin_page')) {
    if (!zen_page_key_exists('b8o_a_blank_report')) {
        zen_register_admin_page('b8o_a_blank_report', 'BOX_A_BLANK_REPORT','FILENAME_A_BLANK_REPORT', '', 'reports', 'Y', 50);
    }
}

// unlink(__FILE__);

// EOF
