<?php // Base8_Obsidian for ZC-2.0.1
/*
 * init_base8.php
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
} 

// Install Twitch Base8 page in Twitch Dashboard Page
if (function_exists('zen_register_admin_page')) {
  if (!zen_page_key_exists('twitchMenuBASE8')) {
    zen_register_admin_page('twitchMenuBASE8', 'BOX_CODESHOP_TWITCH_BASE8', 'FILENAME_BASE8_CONFIGURATION','' , 'codeshop', 'Y', 10);
  }    
}

// Install Twitch Manual Restrict Categories (MRC) Display Banner
if (function_exists('zen_register_admin_page')) {
  if (!zen_page_key_exists('categories_mrc')) {
    zen_register_admin_page('categories_mrc', 'BOX_CATALOG_CATEGORIES_MRC', 'FILENAME_CATEGORIES_MRC','' , 'codeshop', 'Y', 12);
  }    
}
 
// Install Twitch Other Modules Page YOUR_ADMIN/b8o_other_modules.php
if (function_exists('zen_register_admin_page')) {
  if (!zen_page_key_exists('b8o_other_modules')) {
    zen_register_admin_page('b8o_other_modules', 'BOX_BASE8_OTHER_MODULES', 'FILENAME_BASE8_OTHER_MODULES','gID=58' , 'codeshop', 'Y', 14);
  }    
}

/*
// Install Twitch Base8 - Category Groups Page YOUR_ADMIN/category_groups.php
if (function_exists('zen_register_admin_page')) {
  if (!zen_page_key_exists('twitchMenuCatGroups')) {
    zen_register_admin_page('twitchMenuCatGroups', 'BOX_CODESHOP_CATGROUPS_MANAGER', 'FILENAME_CATGROUPS','' , 'codeshop', 'N', 16);
  }    
}
*/
?>