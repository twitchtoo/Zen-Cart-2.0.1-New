<?php // Base8_wsPRO for ZC-2.0.1
/*
 * init_b_twitch_ws_pro.php
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */
if (!defined('IS_ADMIN_FLAG')) {
  die('Illegal Access');
}

// Twitch - not currently using a database table so no need to reference it - matching SQL statement should be added to install instructions when in use
// define('TABLE_TWITCH_WS_PRO', DB_PREFIX . 'b_twitch_ws_pro');
define('FILENAME_WS_PRO', 'b8o_ws_pro');
define('TWITCH_WS_PRO_V', 'twi_wsPRO_26i');


// tnt_group_manager.php
define('TABLE_TNT_WS_RT_GROUPS', DB_PREFIX . 'tnt_ws_rt_groups');
define('FILENAME_TNT_GROUP_MANAGER', 'b8o_tnt_group_manager');

// bridge_manager.php
define('TABLE_BRIDGE_MATRIX_MANAGER', DB_PREFIX . 'bridge_matrix_manager');
define('FILENAME_BRIDGE_MANAGER', 'b8o_bridge_manager');

// category_groups.php
define('TABLE_CATEGORY_GROUPS', DB_PREFIX . 'category_groups');
define('FILENAME_CATGROUPS', 'b8o_category_groups');

// define pages
// actual filename
define('FILENAME_WS_PAGE_1', 'ws_page_1');
// actual define filename
define('FILENAME_DEFINE_WS_PAGE_1', 'define_ws_page_1');


?>