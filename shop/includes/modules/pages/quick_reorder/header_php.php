<?php
/**
 * Twitch Quick Reorder
 *
 * @copyright Copyright 2021 Twitchtoo Media
 * @version $Id: Author: Twitch.
 * Base8_wsPRO for ZC-2.0.1
 */
 
// This should be first line of the script:
$zco_notifier->notify('NOTIFY_HEADER_START_REORDER_PRODUCTS');

$reorder_product_list = '';

if (!isset($_SESSION['customer_id'])) { // Raven no customer id - return to login
  $_SESSION['navigation']->set_snapshot();
  zen_redirect(zen_href_link(FILENAME_LOGIN, '', 'SSL'));
}

require(DIR_WS_MODULES . zen_get_module_directory('require_languages.php'));
$breadcrumb->add(NAVBAR_TITLE_1, zen_href_link(FILENAME_QUICK_REORDER, '', 'SSL'));
// $breadcrumb->add(NAVBAR_TITLE_2);

  if (isset($_SESSION['customer_id']) && (int)$_SESSION['customer_id'] != 0) {
// retrieve the last x products purchased
  $orders_history_query = "select distinct op.products_id, o.date_purchased
                   from " . TABLE_ORDERS . " o, " . TABLE_ORDERS_PRODUCTS . " op, " . TABLE_PRODUCTS . " p
                   where o.customers_id = '" . (int)$_SESSION['customer_id'] . "'
                   and o.orders_id = op.orders_id
                   and op.products_id = p.products_id
                   and p.products_status = 1
                   ".$_SESSION['prod_ws_rt_switch']."
                   group by p.products_id, o.date_purchased
                   order by o.date_purchased desc, p.products_id
                   limit " . MAX_DISPLAY_PRODUCTS_REORDER_PAGE_LIST;

    $orders_history = $db->Execute($orders_history_query);

    if ($orders_history->RecordCount() > 0) {
      $product_ids = '';
      while (!$orders_history->EOF) {
        $product_ids .= (int)$orders_history->fields['products_id'] . ',';
        $orders_history->MoveNext();
      }
      $product_ids = substr($product_ids, 0, -1);
      $rows=0;

      $products_history_query = "SELECT pd.products_id, pd.products_name
                         FROM " . TABLE_PRODUCTS_DESCRIPTION . " pd,
                              " . TABLE_PRODUCTS . " p
                         WHERE pd.products_id in (" . $product_ids . ")
                         AND pd.language_id = '" . (int)$_SESSION['languages_id'] . "'
                         AND p.products_id = pd.products_id
                         ".$_SESSION['prod_ws_rt_switch']."
                         ORDER BY products_name";

      $products_history = $db->Execute($products_history_query);

      while (!$products_history->EOF) {
        $rows++;
        $customer_orders[$rows]['id'] = $products_history->fields['products_id'];
        $customer_orders[$rows]['name'] = $products_history->fields['products_name'];
        $products_history->MoveNext();
      }

      /* Twitch - future use - require($template->get_template_dir('tpl_reorder_products_default.php',DIR_WS_TEMPLATE, $current_page_base,'sideboxes'). '/tpl_reorder_products_default.php');
      $title =  BOX_HEADING_CUSTOMER_ORDERS;
      $title_link = false;
      require($template->get_template_dir($column_box_default, DIR_WS_TEMPLATE, $current_page_base,'common') . '/' . $column_box_default); */
    }
  }
// Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI != 'ON' || SHOW_QUICK_REORDER_MOBILE != 'Show') { // Redirect if module turned off.  Redoc Note: order_history sidebox is not affected by this switch.
    zen_redirect(zen_href_link(FILENAME_PAGE_NOT_FOUND));
    // zen_redirect(zen_href_link(FILENAME_DEFAULT)); // Option to redirect to main index.
}
// This should be last line of the script:
$zco_notifier->notify('NOTIFY_HEADER_END_REORDER_PRODUCTS');
?>