<?php
/**
 * Base8_wsPRO for ZC-2.0.1
 *
 * @copyright Copyright 2022 Twitchtoo Media
 * Author: Twitch.
 */

// All wsPRO defines here...

// Define New Database Tables
// category_groups.php
/* raven moved to twitch add tables define('TABLE_CATEGORY_GROUPS', DB_PREFIX . 'category_groups');
// tnt_group_manager.php
define('TABLE_TNT_WS_RT_GROUPS', DB_PREFIX . 'tnt_ws_rt_groups');
// bridge_manager.php
define('TABLE_BRIDGE_MATRIX_MANAGER', DB_PREFIX . 'bridge_matrix_manager');*/


$define = [
'TEXT_TOP' => 'Top',
'WS_PRO_TEXT_PRODUCT_NOT_FOUND', 'Sorry, the product was not found.  This product may be unavailable or you may need to <a href="' . zen_href_link(FILENAME_LOGIN, '', 'SSL') . '"><span class="pseudolink">Log In</span></a> to your account to see it.',
'FILENAME_DEFINE_MAIN_PAGE_WS' => 'define_main_page_ws',

/* raven moved to twitch add tables  // category_groups.php
'TABLE_CATEGORY_GROUPS', DB_PREFIX . 'category_groups',

// tnt_group_manager.php
'TABLE_TNT_WS_RT_GROUPS', DB_PREFIX . 'tnt_ws_rt_groups',

// bridge_manager.php
'TABLE_BRIDGE_MATRIX_MANAGER', DB_PREFIX . 'bridge_matrix_manager',*/

// Twitch TNT Account Request
'TNT_ACC_REQUEST_CHECKBOX' => 'Yes, I am a Business Owner and I would like to become a Wholesale Partner.<br/>',
'TNT_ACC_REQUEST_TEXT' => '<strong>As a Wholesale Partner you can buy direct from our warehouse at a discount - for quantity orders.</strong><br />Please include your company name below.<br/>',

// specials
'TEXT_NO_SPECIALS' => 'More specials will be added soon. Please check back later.',

// actual filename
'FILENAME_WS_PAGE_1' => 'ws_page_1',
// actual define filename
'FILENAME_DEFINE_WS_PAGE_1' => 'define_ws_page_1',

// more information sidebox title
'BOX_INFORMATION_WS_PAGE_1' => 'WS Page 1',


// Twitch List Price
'TABLE_HEADING_MLIST_PRICE' => 'List Price',
'TEXT_TITLE_MLIST_PRICE' => 'List Price: ',
'TABLE_HEADING_THE_LIST_PRICE' => 'List Price ',

// Twitch Advanced Search Plus
  'TEXT_DISPLAY_NUMBER_XX_OF_YY' => 'Displaying <strong>%d</strong> to <strong>%d</strong> (of <strong>%d</strong> found items)',
  'TEXT_DISPLAY_NOT_FOUND_IN_PRODUCTS' => '<strong>Text not found in products</strong>',
  'TEXT_DISPLAY_NOT_FOUND_IN_CATEGORIES' => '<strong>Text not found in categories</strong>',
  'TEXT_DISPLAY_NOT_FOUND_IN_EZPAGES' => '<strong>Text not found in other pages</strong>',
  
  'TEXT_DISPLAY_FOUND_PRODUCTS' => 'Product Search Results:',
  'TEXT_DISPLAY_FOUND_CATEGORIES' => 'Category Search Results:',
  'TEXT_DISPLAY_FOUND_EZPAGES' => 'Other Pages:',
  'TEXT_HEADING_FOUND_CATEGORIES' => 'Category Search Results',
    
  'TEXT_HEADING_TITLE_FOUND_EZPAGES' => 'Title',
  'TEXT_HEADING_TEXT_FOUND_EZPAGES' => 'Content',
  
  'TEXT_NOTHING_FOUND' => 'There is no item that matches the search criteria',

  'CATEGORY_PATH_TEXT' => 'Category Path: ',

];

return $define;
