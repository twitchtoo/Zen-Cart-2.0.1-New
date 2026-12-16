<?php
/**
 * categories sidebox - prepares content for the main categories sidebox
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2020 Jul 10 Modified in v1.5.8-alpha $
 * Base8_Obsidian for ZC-2.0.1
 
 */

    $main_category_tree = new category_tree;
    $row = 0;
if (BASE8_MASTER_SWI == 'ON' && LR_NAVCAT_SIDEBOX_SELECT == 'DrillDown') { // Base8_Obsidian for ZC-2.0.1
	$catSelected = ''; // Twitch Categories Sidebox Heading Link
}
    $box_categories_array = array();

// don't build a tree when no categories
// Base8_wsPRO for ZC-2.0.1
if (WS_PRO_MASTER_SWI == 'OFF') {$_SESSION['the_cat_ws_rt_switch'] = '';} // Raven - when master is off

if (WS_PRO_MASTER_SWI == 'ON') {
    $check_categories = $db->Execute("SELECT c.categories_id FROM " . TABLE_CATEGORIES . " c WHERE c.categories_status=1 ".$_SESSION['the_cat_ws_rt_switch']." LIMIT 1");
    } else { // stock
    $check_categories = $db->Execute("select categories_id from " . TABLE_CATEGORIES . " where categories_status=1 limit 1");
}
    if ($check_categories->RecordCount() > 0) {
      $box_categories_array = $main_category_tree->zen_category_tree();
    }

    require($template->get_template_dir('tpl_categories.php',DIR_WS_TEMPLATE, $current_page_base,'sideboxes'). '/tpl_categories.php');

if (BASE8_MASTER_SWI == 'ON' && (LR_NAVCAT_SIDEBOX_SELECT == 'Stock' || LR_NAVCAT_SIDEBOX_SELECT == 'DrillDown' || LR_NAVCAT_SIDEBOX_SELECT == 'ShowAll')) {
    $title = '<a href="' . HTTP_SERVER . DIR_WS_CATALOG . '">' . BOX_HEADING_CATEGORIES . '</a>'; // Twitch add link back to reset categories (goes to index)
} else {
    $title = BOX_HEADING_CATEGORIES;
}
    $title_link = false;

    require($template->get_template_dir($column_box_default, DIR_WS_TEMPLATE, $current_page_base,'common') . '/' . $column_box_default);
?>