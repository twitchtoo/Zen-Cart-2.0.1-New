<?php // Base8_Obsidian for ZC-2.0.1
/*
 * b8o_base8.php
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */
 
if (!defined('IS_ADMIN_FLAG')) {
  die('Illegal Access');
}

// Twitch - not currently using a database table so no need to reference it - matching SQL statement should be added to install instructions when in use
// define('TABLE_TWITCH_WS_PRO', DB_PREFIX . 'b_twitch_ws_pro');
define('FILENAME_BASE8_CONFIGURATION', 'b8o_base8_configuration');
define('TWITCH_BASE8_V', 'twi_base8_24a');

// other modules
define('FILENAME_BASE8_OTHER_MODULES', 'b8o_other_modules');

// Twitch Manual Restrict Categories (MRC) Display Banner
// categories_mrc.php
define('FILENAME_CATEGORIES_MRC', 'b8o_categories_mrc');

/*
// category_groups.php
define('TABLE_CATEGORY_GROUPS', DB_PREFIX . 'category_groups');
define('FILENAME_CATGROUPS', 'category_groups');

// define pages
// actual filename
define('FILENAME_WS_PAGE_1', 'ws_page_1');
// actual define filename
define('FILENAME_DEFINE_WS_PAGE_1', 'define_ws_page_1');
*/

// Blank Report for R & D
define('BOX_A_BLANK_REPORT', 'Blank Report for Testing');
define('FILENAME_A_BLANK_REPORT', 'b8o_a_blank_report');

// Twitch Inventory Report Advanced
define('BOX_TWI_INVENTORY_REPORT', 'Inventory Report Advanced');
define('FILENAME_TWI_INVENTORY_REPORT', 'b8o_inventory_report');

define('BOX_TWI_NEG_INVENTORY_REPORT', 'Negative Inventory Report');
define('FILENAME_TWI_NEG_INVENTORY_REPORT', 'b8o_neg_inventory_report');

define('BOX_TWI_PO_PROFIT_LOSS_REPORT', 'Products Ordered Profit Loss Report');
define('FILENAME_TWI_PO_PROFIT_LOSS_REPORT', 'b8o_po_profit_loss_report');

define('BOX_PROD_PICKLIST_ORDER_REPORT', 'Product pickList by Order');
define('FILENAME_PROD_PICKLIST_ORDER_REPORT', 'b8o_prod_picklist_by_order');

define('BOX_INVENTORY_MANAGER_REPORT', 'the Inventory Manager');
define('FILENAME_INVENTORY_MANAGER_REPORT', 'b8o_the_inventory_manager');

?>