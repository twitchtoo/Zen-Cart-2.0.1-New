<?php
/**
 * order_history sidebox - if enabled, shows customers' most recent orders
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2020 Jul 10 Modified in v1.5.8-alpha $
 * Base8_wsPRO for ZC-2.0.1
 */

if (!zen_is_logged_in() || zen_in_guest_checkout()) {
    return;
}
// retrieve the last x products purchased
// @TODO - future enhancement could be to weight the results by frequency of times a product has been purchased

// Base8_wsPRO for ZC-2.0.1 - boots fixed
if (WS_PRO_MASTER_SWI == 'ON') { // Raven - when master is off
$sql = "SELECT op.products_id, max(date_purchased) as date_purchased
        FROM " . TABLE_ORDERS . " o, " . TABLE_ORDERS_PRODUCTS . " op, " . TABLE_PRODUCTS . " p
        WHERE o.customers_id = " . (int)$_SESSION['customer_id'] . "
        AND o.orders_id = op.orders_id
        AND op.products_id = p.products_id
        AND p.products_status = 1
		".$_SESSION['prod_ws_rt_switch']."
        GROUP BY p.products_id
        ORDER BY date_purchased desc, p.products_id
        LIMIT " . MAX_DISPLAY_PRODUCTS_IN_ORDER_HISTORY_BOX;

} else { // stock

$sql = "SELECT op.products_id, max(date_purchased) as date_purchased
        FROM " . TABLE_ORDERS . " o, " . TABLE_ORDERS_PRODUCTS . " op, " . TABLE_PRODUCTS . " p
        WHERE o.customers_id = " . (int)$_SESSION['customer_id'] . "
        AND o.orders_id = op.orders_id
        AND op.products_id = p.products_id
        AND p.products_status = 1
        GROUP BY p.products_id
        ORDER BY date_purchased desc, p.products_id
        LIMIT " . MAX_DISPLAY_PRODUCTS_IN_ORDER_HISTORY_BOX;
}

$results = $db->Execute($sql);

if ($results->RecordCount() === 0) {
    return;
}

foreach($results as $result) {
    $customer_orders[] = [
        'id' => $result['products_id'],
        'name' => zen_get_products_name($result['products_id']),
    ];
}

// Twitch Quick Reorder
 if ($current_page != FILENAME_QUICK_REORDER) { // Twitch do not show sidebox on reorder page
require($template->get_template_dir('tpl_order_history.php', DIR_WS_TEMPLATE, $current_page_base, 'sideboxes') . '/tpl_order_history.php');
$title = BOX_HEADING_CUSTOMER_ORDERS;
$title_link = false;
      $title_link = FILENAME_QUICK_REORDER;
require($template->get_template_dir($column_box_default, DIR_WS_TEMPLATE, $current_page_base, 'common') . '/' . $column_box_default);
}
