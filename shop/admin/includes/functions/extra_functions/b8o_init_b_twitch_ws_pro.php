<?php // Base8_wsPRO for ZC-2.0.1
/*
 * init_b_twitch_ws_pro.php
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */
 
if (!defined('IS_ADMIN_FLAG')) {
  die('Illegal Access');
}


// Install Twitch wsPRO page in Twitch Dashboard Page
if (function_exists('zen_register_admin_page')) {
  if (!zen_page_key_exists('twitchMenuWSPRO')) {
    zen_register_admin_page('twitchMenuWSPRO', 'BOX_CODESHOP_TWITCH_WS_PRO', 'FILENAME_WS_PRO','' , 'codeshop', 'Y', 3);
  }    
}
// Install Twitch wsPRO - TNT Group Manager Page YOUR_ADMIN/tnt_group_manager.php
if (function_exists('zen_register_admin_page')) {
  if (!zen_page_key_exists('twitchMenuTNTGroupManager')) {
    zen_register_admin_page('twitchMenuTNTGroupManager', 'BOX_CODESHOP_TNT_GROUP_MANAGER', 'FILENAME_TNT_GROUP_MANAGER','' , 'codeshop', 'N', 4);
  }    
}

// Install Twitch wsPRO - Bridge Matrix Manager Page YOUR_ADMIN/bridge_manager.php
if (function_exists('zen_register_admin_page')) {
  if (!zen_page_key_exists('twitchMenuBridgeManager')) {
    zen_register_admin_page('twitchMenuBridgeManager', 'BOX_CODESHOP_BRIDGE_MANAGER', 'FILENAME_BRIDGE_MANAGER','' , 'codeshop', 'N', 5);
  }    
}

// Install Twitch wsPRO - Category Groups Page YOUR_ADMIN/category_groups.php
if (function_exists('zen_register_admin_page')) {
  if (!zen_page_key_exists('twitchMenuCatGroups')) {
    zen_register_admin_page('twitchMenuCatGroups', 'BOX_CODESHOP_CATGROUPS_MANAGER', 'FILENAME_CATGROUPS','' , 'codeshop', 'N', 6);
  }    
}

?>