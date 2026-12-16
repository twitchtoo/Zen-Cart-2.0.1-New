<?php
/*
 * @version $Id: Scott Wilson 2024 Apr 07 Modified in v2.0.1 $
 * Base8_Obsidian for ZC-2.0.1
 */
require('includes/application_top.php');
require(DIR_WS_CLASSES . 'currencies.php');

$colSpan = 0;
/* bof Raven Image Switch */
    if (!isset($_GET['page'])) $_GET['page'] = '';
    if (isset($_GET['set_on_or_off'])) {
        $_SESSION['raven_on_off_switch'] = $_GET['set_on_or_off'];
    }
    if (!isset($_SESSION['raven_on_off_switch'])) {
        $_SESSION['raven_on_off_switch'] = 0;
    }
/* eof Raven Image Switch */

/* bof Print Compress Switch */
    if (!isset($_GET['page'])) $_GET['page'] = '';
    if (isset($_GET['set_pcompress'])) {
        $_SESSION['print_compress_switch'] = $_GET['set_pcompress']; }
    if (!isset($_SESSION['print_compress_switch'])) { $_SESSION['print_compress_switch'] = 0; }
/* eof Print Compress Switch */

/* bof The Obsidian Switch */
    if (!isset($_GET['page'])) $_GET['page'] = '';
    if (isset($_GET['set_b8obsidian'])) {
        $_SESSION['The_Obsidian_Switch'] = $_GET['set_b8obsidian']; }
    if (!isset($_SESSION['The_Obsidian_Switch'])) { $_SESSION['The_Obsidian_Switch'] = 0; }
/* eof The Obsidian Switch */

if (BASE8_MASTER_SWI == 'ON' && $_SESSION['The_Obsidian_Switch'] == 0) {
$currencies = new currencies();
?>

<?php
$products_filter = (isset($_GET['products_filter']) ? $_GET['products_filter'] : (isset($products_filter) ? $products_filter : ''));
$products_filter = str_replace(' ', ',', $products_filter);
$products_filter = str_replace(',,', ',', $products_filter);
$products_filter_name_model = (isset($_GET['products_filter_name_model']) ? $_GET['products_filter_name_model'] : (isset($products_filter_name_model) ? $products_filter_name_model : ''));
?>

<?php
// Twitch Sort System Basic
$get_cat = zen_db_prepare_input($_GET['cat'] ?? '');
$get_dir = zen_db_prepare_input($_GET['dir'] ?? '');
$get_sort = zen_db_prepare_input($_GET['sort'] ?? '');

if (isset($_GET['page'])) {
  $_GET['page'] = (int)$_GET['page'];
}
$get_page = zen_db_prepare_input($_GET['page'] ?? 0);

$cat = $get_cat;
$dir = $get_dir;
$sort = $get_sort;

$cat = $cat == '0' ? '' : $cat;

$replace_dir = '';

$dir = $dir == '' ? 'DESC' : $dir;
$op_dir = $dir == 'DESC' ? 'ASC' : 'DESC';
$sort = $sort == '' ? 'products_ordered' : $sort;

$dir_id = $dir_products_name = $dir_product_base_cost = $dir_products_price = $dir_product_p_tier1 = $dir_product_p_tier6 = $dir_products_quantity = $dir_products_quantity_order_min = $dir_products_model = $dir_products_image = $dir_products_ordered = $dir_product_ws_rt_switch = 'DESC';

switch ($sort) {
    case('products_id'):
        $dir_id = $op_dir;
        break;
    case('products_name'):
        $dir_products_name = $op_dir;
        break;
    case('product_base_cost'):
        $dir_product_base_cost = $op_dir;
        break;
    case('products_price'):
        $dir_products_price = $op_dir;
        break;
    case('product_p_tier1'):
        $dir_product_p_tier1 = $op_dir;
        break;
    case('product_p_tier6'):
        $dir_product_p_tier6 = $op_dir;
        break;
    case('products_quantity'):
        $dir_products_quantity = $op_dir;
        break;
    case('products_quantity_order_min'):
        $dir_products_quantity_order_min = $op_dir;
        break;
    case('products_model'):
        $dir_products_model = $op_dir;
        break;
    case('products_image'):
        $dir_products_image = $op_dir;
        break;
    case('products_ordered'):
        $dir_products_ordered = $op_dir;
        break;
    case('product_ws_rt_switch'):
        $dir_product_ws_rt_switch = $op_dir;
        break;
}
// Twitch Sort System Basic ?>


<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
    <head>
    <?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
    <style>
        .fw-bold { font-weight: bold; }
        .mt-3 { margin-top: 1rem; }
        .ml-3 { margin-left: 1rem; }
        @media print {
            body > div:first-child, .headerBar, #footer { display: none; }
        }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=<?php echo CHARSET; ?>">
<title><?php echo TITLE; ?></title>
<link rel="stylesheet" type="text/css" href="includes/stylesheet.css">

<script type="text/javascript" src="includes/menu.js"></script>
<script type="text/javascript" src="includes/general.js"></script>
<script type="text/javascript">
  function init()
  {
    cssjsmenu('navbar');
    if (document.getElementById)
    {
      var kill = document.getElementById('hoverJS');
      kill.disabled = true;
    }
  }
</script>
    </head>
    <body onload="init()">
<a name="thetop"></a>
        <!-- header //-->
        <?php require(DIR_WS_INCLUDES . 'header.php'); ?>
        <!-- header_eof //-->
        <div class="twi_alert noprint"> <a href="#thebottom">scroll to bottom</a> </div>
        <!-- body //-->

<div class="container-fluid">

<!-- set title -->
<?php echo '<span class="BlackRaven heading">'.HEADING_TITLE.'</span><br/>'; ?>

<!-- paste after this line -->

<br><br>
<span class="BlackRaven">This report lists the most ordered product to the least. Click on column title to sort.
<br> Note: Deleted products ordered, are displayed - but only show data recorded in the order.

</span>
<br><br>

<?php /* bof The Obsidian Switch */
  if ($_SESSION['The_Obsidian_Switch'] == 0) { 
    echo '<a class="BlackRaven waffles noprint" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'set_b8obsidian=1'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_FOR_BASE8_VIEW);
    echo CLICK_FOR_BASE8_VIEW;
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles noprint" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'set_b8obsidian=0'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_FOR_STOCK_VIEW);
    echo CLICK_FOR_STOCK_VIEW;
    echo '</a>';
  }
?>
<?php /* eof The Obsidian Switch */ ?>


<?php /* bof Raven Image Switch */ ?>
<div class="row noprint">
<?php
  if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show') {
  if ($_SESSION['raven_on_off_switch'] == 0) { 
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'set_on_or_off=1'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_TO_HIDE_IMG);
    echo '&nbsp; <strong>hide</strong> images &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'set_on_or_off=0'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_TO_SHOW_IMG);
    echo '&nbsp; <strong>Show</strong> Images &nbsp;';
    echo '</a>';
  } }
?>

<?php /* eof Raven Image Switch */ ?>

<?php /* bof Print Compress Switch */
  if ($_SESSION['print_compress_switch'] == 0) { 
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'set_pcompress=1'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'preview.gif', CLICK_FOR_SCREENVIEW);
    echo '&nbsp; <strong>Screen</strong> View &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'set_pcompress=0'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'file_download.gif', CLICK_FOR_PRINTVIEW);
    echo '&nbsp; <strong>Print</strong> View &nbsp;';
    echo '</a>';
  }
?>

<?php /* eof Print Compress Switch */ ?>

<?php echo '<a href="' . zen_href_link(FILENAME_BASE8_OTHER_MODULES, 'gID=' . '58').'" class="btn btn-primary noprint" role="button">'.'Settings'.'</a>&nbsp;'; ?>
&nbsp;&nbsp;|&nbsp;&nbsp;
<?php echo '<a href="' . zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED).'" class="btn btn-primary noprint" role="button">'.'Reset Report'.'</a>&nbsp;'; ?>
<a class="btn btn-info ml-3 noprint" href="javascript:window.print();" role="button" title="<?php echo PRINTBUTTON_TEXT; ?>"><?php echo TEXT_BUTTON_REPORT_PRINT; ?></a>
<br><br>
</div>

      
      <!-- body //-->


      <div class="row noprint">
        <div class="col-sm-offset-6 col-sm-6 BlackRaven">
            <?php echo zen_draw_form('search', FILENAME_STATS_PRODUCTS_PURCHASED, '', 'get', 'class="form-horizontal"', true); ?>
            <?php echo zen_hide_session_id(); ?>
            <?php echo zen_draw_label(HEADING_TITLE_SEARCH_DETAIL_REPORTS, 'products_filter', 'class="control-label col-sm-9"'); ?>
          <div class="col-sm-3"><?php echo zen_draw_input_field('products_filter', '', 'class="form-control"'); ?></div>
          <?php
          if (isset($products_filter) && zen_not_null($products_filter)) {
            $products_filter = preg_replace('/[^0-9,]/', '', $products_filter);
            $products_filter = zen_db_input(zen_db_prepare_input($products_filter));
            echo '&nbsp;' . TEXT_INFO_SEARCH_DETAIL_FILTER . '<strong>'. $products_filter .'</strong>';
            ?>
            &nbsp;<a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, '', 'NONSSL'); ?>" class="btn btn-default btn-xs noprint"><?php echo IMAGE_RESET; ?></a>
          <?php } ?>
          <?php echo '</form>'; ?>
          <br>
          <?php echo zen_draw_form('search', FILENAME_STATS_PRODUCTS_PURCHASED, '', 'get', 'class="form-horizontal"', true); ?>
          <?php echo zen_hide_session_id(); ?>
          <?php echo zen_draw_label(HEADING_TITLE_SEARCH_DETAIL_REPORTS_NAME_MODEL, 'products_filter', 'class="control-label col-sm-9"'); ?>
          <div class="col-sm-3"><?php echo zen_draw_input_field('products_filter_name_model', '', 'class="form-control"'); ?></div>
          <?php
          if (isset($products_filter_name_model) && zen_not_null($products_filter_name_model)) {
            $products_filter_name_model = zen_db_input(zen_db_prepare_input($products_filter_name_model));
            echo '&nbsp;' . TEXT_INFO_SEARCH_DETAIL_FILTER . '<strong>'. zen_db_prepare_input($products_filter_name_model) .'</strong>';
            ?>
            &nbsp;<a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, '', 'NONSSL'); ?>" class="btn btn-default btn-xs noprint"><?php echo IMAGE_RESET; ?></a>
          <?php } ?>
          <?php echo '</form>'; ?>
        </div>
      </div>
      <br>
      <?php
      if ($products_filter > 0 || $products_filter_name_model != '') {
        if ($products_filter > 0) {
          // by products_id
          $chk_orders_products_query = "SELECT o.customers_id, op.orders_id, op.products_id, op.products_quantity, op.products_name, op.products_model,
                                               o.customers_name, o.customers_company, o.customers_email_address, o.date_purchased
                                        FROM " . TABLE_ORDERS . " o,
                                             " . TABLE_ORDERS_PRODUCTS . " op
                                        WHERE op.products_id IN (" . $products_filter . ")
                                        AND op.orders_id = o.orders_id
                                        ORDER BY op.products_id, o.date_purchased DESC";
        } else {
          // by products name or model
          $chk_orders_products_query = "SELECT o.customers_id, op.orders_id, op.products_id, op.products_quantity, op.products_name, op.products_model,
                                               o.customers_name, o.customers_company, o.customers_email_address, o.date_purchased
                                        FROM " . TABLE_ORDERS . " o,
                                             " . TABLE_ORDERS_PRODUCTS . " op
                                        WHERE ((op.products_model LIKE '%" . $products_filter_name_model . "%')
                                          OR (op.products_name LIKE '%" . $products_filter_name_model . "%'))
                                        AND op.orders_id = o.orders_id
                                        ORDER BY op.products_id, o.date_purchased DESC";
        }
        $chk_orders_products_query_numrows = '';
        $chk_orders_products_split = new splitPageResults($_GET['page'], MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $chk_orders_products_query, $chk_orders_products_query_numrows);

        $chk_orders_products = $db->Execute($chk_orders_products_query);
        ?>
        <table class="table table-hover">
          <thead>
            <tr class="dataTableHeadingRow">
              <th class="dataTableHeadingContent text-center"><?php echo TABLE_HEADING_CUSTOMERS_ID; ?></th>
              <th class="dataTableHeadingContent text-center"><?php echo TABLE_HEADING_ORDERS_ID; ?></th>
              <th class="dataTableHeadingContent text-left"><?php echo TABLE_HEADING_ORDERS_DATE_PURCHASED; ?></th>
              <th class="dataTableHeadingContent text-left"><?php echo TABLE_HEADING_CUSTOMERS_INFO; ?></th>
              <th class="dataTableHeadingContent text-center"><?php echo TABLE_HEADING_PRODUCTS_QUANTITY; ?></th>
              <th class="dataTableHeadingContent text-left"><?php echo TABLE_HEADING_PRODUCTS_NAME; ?></th>
              <th class="dataTableHeadingContent text-center"><?php echo TABLE_HEADING_PRODUCTS_MODEL; ?></th>
            </tr>
          </thead>
          <tbody>
              <?php if ($chk_orders_products->EOF) { ?>
              <tr class="dataTableRowSelectedBot">
                <td colspan="7" class="dataTableContent text-center"><?php echo NONE; ?></td>
              </tr>
            <?php } ?>
            <?php
            foreach ($chk_orders_products as $orders_products) {
              if ($products_filter != '') {
                // products_id
                $cPath = zen_get_product_path($products_filter);
              } else {
                // products_name or products_model
                $cPath = zen_get_product_path($orders_products['products_id']);
              }
              $product_type = zen_get_products_type($orders_products['products_id']);
              $type_handler = $zc_products->get_admin_handler($product_type);
              ?>
              <tr class="dataTableRow">
                <td class="dataTableContent text-center"><a href="<?php echo zen_href_link(FILENAME_CUSTOMERS, zen_get_all_get_params(array('cID', 'action', 'page', 'products_filter')) . 'cID=' . $orders_products['customers_id'] . '&action=edit', 'NONSSL'); ?>"><?php echo $orders_products['customers_id']; ?></a></td>
                <td class="dataTableContent text-center"><a href="<?php echo zen_href_link(FILENAME_ORDERS, zen_get_all_get_params(array('oID', 'action', 'page', 'products_filter')) . 'oID=' . $orders_products['orders_id'] . '&action=edit', 'NONSSL'); ?>"><?php echo $orders_products['orders_id']; ?></a></td>
                <td class="dataTableContent text-left"><?php echo zen_date_short($orders_products['date_purchased']); ?></td>
                <td class="dataTableContent"><?php echo $orders_products['customers_name'] . ($orders_products['customers_company'] != '' ? '<br>' . zen_output_string_protected($orders_products['customers_company']) : '') . '<br>' . $orders_products['customers_email_address']; ?></td>
                <td class="dataTableContent text-center"><?php echo $orders_products['products_quantity']; ?></td>
                <td class="dataTableContent text-left"><a href="<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product_type . '&cPath=' . $cPath . '&pID=' . $orders_products['products_id'] . '&action=new_product'); ?>"><?php echo $orders_products['products_name']; ?></a></td>
                <td class="dataTableContent text-center"><?php echo $orders_products['products_model']; ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>

        <table class="table">
          <tr>
            <td><?php echo $chk_orders_products_split->display_count($chk_orders_products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $_GET['page'], TEXT_DISPLAY_NUMBER_OF_PRODUCTS); ?></td>
            <td class="text-right"><?php echo $chk_orders_products_split->display_links($chk_orders_products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, MAX_DISPLAY_PAGE_LINKS, $_GET['page'], zen_get_all_get_params(array('page', 'x', 'y'))); ?></td>
          </tr>
        </table>

        <?php
      } else {
// all products by name and quantity display
        ?>
<table id="dataoutput" border="0" width="100%" cellspacing="0" cellpadding="0" class="table table-striped table_twitched">
<tbody>
<tr><td valign="top">
<?php (($_SESSION['print_compress_switch'] == 0) ? $pcompress = 'table' : $pcompress = ''); ?>
      <table border="0" width="100%" cellspacing="0" cellpadding="2" class="<?php echo $pcompress; ?> mt-3"> <!-- // Raven setup keys - finish class="table mt-3" -->
      <tbody>
        <thead>
          <tr class="dataTableHeadingRow fw-bold">
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_id.'&sort=products_id', 'SSL'); ?>"><b><?php echo TABLE_HEADING_NUMBER; ?></b></a></th>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_model.'&sort=products_model', 'SSL'); ?>"><b><?php echo TABLE_HEADING_MODEL; ?></b></a></th>

        <?php if (SHOW_TWI_REPORT_IMAGES == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { ?>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_image.'&sort=products_image', 'SSL'); ?>"><b><?php echo TABLE_HEADING_IMAGE; ?></b></a></th>
        <?php } ?>
        
            <th class="dataTableHeadingContent"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_name.'&sort=products_name', 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRODUCTS; ?></b></a></th>
            <?php if (WS_PRO_MASTER_SWI == 'ON') { ?>
                  <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_ws_rt_switch.'&sort=product_ws_rt_switch', 'SSL'); ?>"><b><?php echo TABLE_HEADING_WS_RT_GROUP; ?></b></a></th>
            <?php } ?>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_ordered.'&sort=products_ordered', 'SSL'); ?>"><b><?php echo TABLE_HEADING_PURCHASED; ?></b></a></th>

        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_BASE_COST == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_base_cost.'&sort=product_base_cost', 'SSL'); ?>"><b><?php echo TABLE_HEADING_BASE_COST; ?></b></a></th>
        <?php } ?>
        <?php if (TWI_REPORTS_SHOW_PRODUCT_TIER1 == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_p_tier1.'&sort=product_p_tier1', 'SSL'); ?>"><b><?php echo CPL_TEXT_P_TIER1; ?></b></a></th>
        <?php } ?>
        <?php if (TWI_REPORTS_SHOW_PRODUCT_TIER6 == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_p_tier6.'&sort=product_p_tier6', 'SSL'); ?>"><b><?php echo CPL_TEXT_P_TIER6; ?></b></a></th>
        <?php } ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_price.'&sort=products_price', 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRICE; ?></b></a></th>

          </tr>
          </thead>
            <tbody>
          <?php

          $products_query_raw = "SELECT  op.products_id, SUM(op.products_quantity) AS products_ordered, op.products_name, op.product_base_cost, op.products_price, op.products_model, p.products_image, p.product_ws_rt_switch
                                 FROM " . TABLE_ORDERS_PRODUCTS . " op
                                 LEFT JOIN " . TABLE_PRODUCTS . " p ON (op.products_id = p.products_id)
                                 GROUP BY op.products_id
                                 ORDER BY " . $sort . " " . $dir;

          $products_query_numrows = '';
          $products_split = new splitPageResults($_GET['page'], MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $products_query_raw, $products_query_numrows);
          $products = $db->Execute($products_query_raw);
          foreach ($products as $product) {
            $cPath = zen_get_product_path($product['products_id']);
            $product_type = zen_get_products_type($product['products_id']);
            $type_handler = $zc_products->get_admin_handler($product_type);
            ?>

<tr class="dataTableRow" onmouseover="rowOverEffect(this)" onmouseout="rowOutEffect(this)" onclick="document.location.href = '<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product_type . '&cPath=' . $cPath . '&pID=' . $product['products_id'] . '&action=new_product'); ?>'">

              <td class="dataTableContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, zen_get_all_get_params(array('oID', 'action', 'page', 'products_filter')) . 'products_filter=' . $product['products_id']); ?>"><?php echo $product['products_id']; ?></a></td>
              
              <td class="dataTableContent text-center"><?php echo $product['products_model']; ?>&nbsp;</td>


<?php if (SHOW_TWI_REPORT_IMAGES == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { ?>
<td class="dataTableContent text-center"> 
<?php
    $products_image_name = $products->fields['products_image']; // pass to the zen_image function 

    if ($products_image_name != '') {
        echo zen_image(DIR_WS_CATALOG_IMAGES . $products_image_name, 100,100) . '&nbsp';
    } else {
        echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, 100,100) . '&nbsp';
    }
    echo '<br/></td>';

}
?>
              <td class="dataTableContent"><?php echo $product['products_name']; ?></a></td>
            <?php if (WS_PRO_MASTER_SWI == 'ON') { // product level ?>
                <td class="dataTableContent text-center">
                <?php echo zen_display_grey_owl_short($product['product_ws_rt_switch'] ?? 'Not Found'); ?>
                </td>
            <?php } ?>
              <td class="dataTableContent text-center boldRavenFont"><?php echo $product['products_ordered']; ?></td>

            <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_BASE_COST == 'Show') { ?>
                <td class="dataTableContent text-right"><?php echo $currencies->format($product['product_base_cost']); ?>&nbsp;</td>
                <?php } ?>
            <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER1 == 'Show') { ?>
                <td class="dataTableContent text-right"><?php echo $currencies->format($product['product_p_tier1']); ?>&nbsp;</td>
                <?php } ?>
            <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER6 == 'Show') { ?>
                <td class="dataTableContent text-right"><?php echo $currencies->format($product['product_p_tier6']); ?>&nbsp;</td>
                <?php } ?>
                <td class="dataTableContent text-right"><?php echo $currencies->format($product['products_price']); ?>&nbsp;</td>
        
</tr>

<?php } ?>

<?php 
// echo 'here - '.$colSpan;
$colSpan = 10; // all default columns turned on
// add extra data columns
if (SHOW_TWI_REPORT_IMAGES == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { $colSpan++;}
if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_BASE_COST == 'Show') { $colSpan++; }
if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER1 == 'Show') { $colSpan++; }
if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER6 == 'Show') { $colSpan++; }

?>
        <tr class="dataTableHeadingRow">
        
        <td class="dataTableHeadingContent text-right boldRavenFont" colspan="<?php echo $colSpan ?>">&nbsp;</td>
        </tr> 
<?php // echo 'here after - '.$colSpan; ?>

        </tbody>
</table> <!-- dataoutput table ends -->

                <div class"display_count_links">
                <span class="smallText" valign="top"><?php echo $products_split->display_count($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $_GET['page'], TEXT_DISPLAY_NUMBER_OF_PRODUCTS); ?></span>
                <span class="smallText waffles text-right"><?php echo $products_split->display_links($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, MAX_DISPLAY_PAGE_LINKS, $_GET['page'], "sort=$sort&dir=$dir&cat=$cat"); ?></span>
                </div>
<?php
      } // $products_filter > 0
?>

</td>
</table>

    </div>

    <!-- body_eof //-->




<!-- paste before this line -->
        <!-- body_text_eof //-->

            
<div class="twi_alert"> <a href="#thetop">back to top</a> </div>
<a name="thebottom"></a>
        <!-- top_eof //-->

        <!-- footer //-->
        <?php // echo '<div class="noprint"> Raven - disabled footer for click control - the space below is intentional for finshed reports'.'<br><br/><br><br/><br><br/><br><br/><br><br/> </div>';?>
        <?php require(DIR_WS_INCLUDES . 'footer.php'); ?>
        <!-- footer_eof //-->
    </body>
</html>
<?php
require(DIR_WS_INCLUDES . 'application_bottom.php');

// EOF


} else { // stock ?>

<?php
$products_filter = (isset($_GET['products_filter']) ? $_GET['products_filter'] : (isset($products_filter) ? $products_filter : ''));
$products_filter = str_replace(' ', ',', $products_filter);
$products_filter = str_replace(',,', ',', $products_filter);
$products_filter_name_model = (isset($_GET['products_filter_name_model']) ? $_GET['products_filter_name_model'] : (isset($products_filter_name_model) ? $products_filter_name_model : ''));
?>
<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
  <head>
      <?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
    <link rel="stylesheet" media="print" href="includes/css/stylesheet_print.css">
  </head>
  <body>
    <!-- header //-->
    <?php require(DIR_WS_INCLUDES . 'header.php'); ?>
    <!-- header_eof //-->
    <div class="container-fluid">
      <!-- body //-->
      <h1 class="pageHeading"><?php echo HEADING_TITLE; ?></h1>

<?php /* bof The Obsidian Switch */
if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show') {
  if ($_SESSION['The_Obsidian_Switch'] == 0) { 
    echo '<a class="BlackRaven waffles noprint" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'set_b8obsidian=1') . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_FOR_BASE8_VIEW);
    echo CLICK_FOR_BASE8_VIEW;
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles noprint" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, 'set_b8obsidian=0') . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_FOR_STOCK_VIEW);
    echo CLICK_FOR_STOCK_VIEW;
    echo '</a>';
  }
}
/* eof The Obsidian Switch */ ?>

      <!-- body_text //-->
      <div class="row">
        <div class="col-sm-offset-6 col-sm-6">
            <?php echo zen_draw_form('search', FILENAME_STATS_PRODUCTS_PURCHASED, '', 'get', 'class="form-horizontal"', true); ?>
            <?php echo zen_hide_session_id(); ?>
            <?php echo zen_draw_label(HEADING_TITLE_SEARCH_DETAIL_REPORTS, 'products_filter', 'class="control-label col-sm-9"'); ?>
          <div class="col-sm-3"><?php echo zen_draw_input_field('products_filter', '', 'class="form-control"'); ?></div>
          <?php
          if (isset($products_filter) && zen_not_null($products_filter)) {
            $products_filter = preg_replace('/[^0-9,]/', '', $products_filter);
            $products_filter = zen_db_input(zen_db_prepare_input($products_filter));
            echo '<br>' . TEXT_INFO_SEARCH_DETAIL_FILTER . $products_filter;
            ?>
            <br><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, '', 'NONSSL'); ?>" class="btn btn-default btn-xs"><?php echo IMAGE_RESET; ?></a>
          <?php } ?>
          <?php echo '</form>'; ?>
          <br>
          <?php echo zen_draw_form('search', FILENAME_STATS_PRODUCTS_PURCHASED, '', 'get', 'class="form-horizontal"', true); ?>
          <?php echo zen_hide_session_id(); ?>
          <?php echo zen_draw_label(HEADING_TITLE_SEARCH_DETAIL_REPORTS_NAME_MODEL, 'products_filter', 'class="control-label col-sm-9"'); ?>
          <div class="col-sm-3"><?php echo zen_draw_input_field('products_filter_name_model', '', 'class="form-control"'); ?></div>
          <?php
          if (isset($products_filter_name_model) && zen_not_null($products_filter_name_model)) {
            $products_filter_name_model = zen_db_input(zen_db_prepare_input($products_filter_name_model));
            echo '<br>' . TEXT_INFO_SEARCH_DETAIL_FILTER . zen_db_prepare_input($products_filter_name_model);
            ?>
            <br><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, '', 'NONSSL'); ?>" class="btn btn-default btn-xs"><?php echo IMAGE_RESET; ?></a>
          <?php } ?>
          <?php echo '</form>'; ?>
        </div>
      </div>
      <?php
      if ($products_filter > 0 || $products_filter_name_model != '') {
        if ($products_filter > 0) {
          // by products_id
          $chk_orders_products_query = "SELECT o.customers_id, op.orders_id, op.products_id, op.products_quantity, op.products_name, op.products_model,
                                               o.customers_name, o.customers_company, o.customers_email_address, o.date_purchased
                                        FROM " . TABLE_ORDERS . " o,
                                             " . TABLE_ORDERS_PRODUCTS . " op
                                        WHERE op.products_id IN (" . $products_filter . ")
                                        AND op.orders_id = o.orders_id
                                        ORDER BY op.products_id, o.date_purchased DESC";
        } else {
          // by products name or model
          $chk_orders_products_query = "SELECT o.customers_id, op.orders_id, op.products_id, op.products_quantity, op.products_name, op.products_model,
                                               o.customers_name, o.customers_company, o.customers_email_address, o.date_purchased
                                        FROM " . TABLE_ORDERS . " o,
                                             " . TABLE_ORDERS_PRODUCTS . " op
                                        WHERE ((op.products_model LIKE '%" . $products_filter_name_model . "%')
                                          OR (op.products_name LIKE '%" . $products_filter_name_model . "%'))
                                        AND op.orders_id = o.orders_id
                                        ORDER BY op.products_id, o.date_purchased DESC";
        }
        $chk_orders_products_query_numrows = '';
        $chk_orders_products_split = new splitPageResults($_GET['page'], MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $chk_orders_products_query, $chk_orders_products_query_numrows);

        $chk_orders_products = $db->Execute($chk_orders_products_query);
        ?>
        <table class="table table-hover">
          <thead>
            <tr class="dataTableHeadingRow">
              <th class="dataTableHeadingContent right"><?php echo TABLE_HEADING_CUSTOMERS_ID; ?></th>
              <th class="dataTableHeadingContent"><?php echo TABLE_HEADING_ORDERS_ID; ?></th>
              <th class="dataTableHeadingContent"><?php echo TABLE_HEADING_ORDERS_DATE_PURCHASED; ?></th>
              <th class="dataTableHeadingContent"><?php echo TABLE_HEADING_CUSTOMERS_INFO; ?></th>
              <th class="dataTableHeadingContent text-center"><?php echo TABLE_HEADING_PRODUCTS_QUANTITY; ?></th>
              <th class="dataTableHeadingContent text-center"><?php echo TABLE_HEADING_PRODUCTS_NAME; ?></th>
              <th class="dataTableHeadingContent text-center"><?php echo TABLE_HEADING_PRODUCTS_MODEL; ?></th>
            </tr>
          </thead>
          <tbody>
              <?php if ($chk_orders_products->EOF) { ?>
              <tr class="dataTableRowSelectedBot">
                <td colspan="7" class="dataTableContent text-center"><?php echo NONE; ?></td>
              </tr>
            <?php } ?>
            <?php
            foreach ($chk_orders_products as $orders_products) {
              if ($products_filter != '') {
                // products_id
                $cPath = zen_get_product_path($products_filter);
              } else {
                // products_name or products_model
                $cPath = zen_get_product_path($orders_products['products_id']);
              }
              $product_type = zen_get_products_type($orders_products['products_id']);
              $type_handler = $zc_products->get_admin_handler($product_type);
              ?>
              <tr class="dataTableRow">
                <td class="dataTableContent"><a href="<?php echo zen_href_link(FILENAME_CUSTOMERS, zen_get_all_get_params(array('cID', 'action', 'page', 'products_filter')) . 'cID=' . $orders_products['customers_id'] . '&action=edit', 'NONSSL'); ?>"><?php echo $orders_products['customers_id']; ?></a></td>
                <td class="dataTableContent"><a href="<?php echo zen_href_link(FILENAME_ORDERS, zen_get_all_get_params(array('oID', 'action', 'page', 'products_filter')) . 'oID=' . $orders_products['orders_id'] . '&action=edit', 'NONSSL'); ?>"><?php echo $orders_products['orders_id']; ?></a></td>
                <td class="dataTableContent"><?php echo zen_date_short($orders_products['date_purchased']); ?></td>
                <td class="dataTableContent"><?php echo $orders_products['customers_name'] . ($orders_products['customers_company'] != '' ? '<br>' . zen_output_string_protected($orders_products['customers_company']) : '') . '<br>' . $orders_products['customers_email_address']; ?></td>
                <td class="dataTableContent text-center"><?php echo $orders_products['products_quantity']; ?></td>
                <td class="dataTableContent text-center"><a href="<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product_type . '&cPath=' . $cPath . '&pID=' . $orders_products['products_id'] . '&action=new_product'); ?>"><?php echo $orders_products['products_name']; ?></a></td>
                <td class="dataTableContent text-center"><?php echo $orders_products['products_model']; ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>

        <table class="table">
          <tr>
            <td><?php echo $chk_orders_products_split->display_count($chk_orders_products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $_GET['page'], TEXT_DISPLAY_NUMBER_OF_PRODUCTS); ?></td>
            <td class="text-right"><?php echo $chk_orders_products_split->display_links($chk_orders_products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, MAX_DISPLAY_PAGE_LINKS, $_GET['page'], zen_get_all_get_params(array('page', 'x', 'y'))); ?></td>
          </tr>
        </table>

        <?php
      } else {
// all products by name and quantity display
        ?>
        <table class="table">
          <tr class="dataTableHeadingRow">
            <th class="dataTableHeadingContent right"><?php echo TABLE_HEADING_NUMBER; ?></th>
            <th class="dataTableHeadingContent"><?php echo TABLE_HEADING_PRODUCTS; ?></th>
            <th class="dataTableHeadingContent text-center"><?php echo TABLE_HEADING_PURCHASED; ?>&nbsp;</th>
          </tr>
          <?php
          $products_query_raw = "SELECT SUM(products_quantity) AS products_ordered, products_name, products_id
                                 FROM " . TABLE_ORDERS_PRODUCTS . "
                                 GROUP BY products_id, products_name
                                 ORDER BY products_ordered DESC, products_name";

          $products_query_numrows = '';
          $products_split = new splitPageResults($_GET['page'], MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $products_query_raw, $products_query_numrows);
          $products = $db->Execute($products_query_raw);
          foreach ($products as $product) {
            $cPath = zen_get_product_path($product['products_id']);
            $product_type = zen_get_products_type($product['products_id']);
            $type_handler = $zc_products->get_admin_handler($product_type);
            ?>
            <tr class="dataTableRow" onclick="document.location.href = '<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product_type . '&cPath=' . $cPath . '&pID=' . $product['products_id'] . '&action=new_product'); ?>'">
              <td class="dataTableContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_PURCHASED, zen_get_all_get_params(array('oID', 'action', 'page', 'products_filter')) . 'products_filter=' . $product['products_id']); ?>"><?php echo $product['products_id']; ?></a></td>
              <td class="dataTableContent"><a href="<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product_type . '&cPath=' . $cPath . '&pID=' . $product['products_id'] . '&action=new_product'); ?>"><?php echo $product['products_name']; ?></a></td>
              <td class="dataTableContent text-center"><?php echo $product['products_ordered']; ?></td>
            </tr>
          <?php } ?>
        </table>
        <table class="table">
          <tr>
            <td><?php echo $products_split->display_count($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $_GET['page'], TEXT_DISPLAY_NUMBER_OF_PRODUCTS); ?></td>
            <td class="text-right"><?php echo $products_split->display_links($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, MAX_DISPLAY_PAGE_LINKS, $_GET['page']); ?></td>
          </tr>
        </table>
        <?php
      } // $products_filter > 0
      ?>
      <!-- body_text_eof //-->
      <!-- body_eof //-->
    </div>
    <!-- footer //-->
    <?php require(DIR_WS_INCLUDES . 'footer.php'); ?>
    <!-- footer_eof //-->
  </body>
</html>
<?php require(DIR_WS_INCLUDES . 'application_bottom.php'); ?>

<?php } ?>
