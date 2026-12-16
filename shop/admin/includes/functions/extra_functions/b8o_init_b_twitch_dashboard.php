<?php // Base8_Obsidian for ZC-2.0.1
/*
 * init_b_twitch_dashboard.php
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */
if (!defined('IS_ADMIN_FLAG')) {
  die('Illegal Access');
}

if (function_exists('zen_register_admin_page')) {
    if (!zen_page_key_exists ('twitchMenuDashboard')) {
        zen_register_admin_page('twitchMenuDashboard', 'BOX_CODESHOP_TWITCH_DASHBOARD', 'FILENAME_TWITCH_DASHBOARD', '', 'codeshop', 'Y', 1);
    }
}

if (function_exists('zen_register_admin_page')) {
  if (!zen_page_key_exists('twitchMenuRecord')) {
    zen_register_admin_page('twitchMenuRecord', 'BOX_CODESHOP_TWITCH_RECORD', 'FILENAME_TWITCH_RECORD','' , 'codeshop', 'Y', 2);
  }    
}
