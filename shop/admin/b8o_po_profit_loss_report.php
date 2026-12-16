<?php
/* 
 * Products Ordered Profit Loss Report
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 * Base8_Obsidian for ZC-2.0.1
// Raven notes dropped the paginate causing too many problems on page load (it uses blank get_page)
// also raw query would not resolve with the correct display counts
// tier1 and tier6 are not completely installed as they were not added to this version of the orders_products table
// dropped old status - go button also not php 8 compatible
// use of get_page for retired paginate, status data handling could be optimized in newer versions Jan 29,2026 and beyond
*/

require('includes/application_top.php');
require(DIR_WS_CLASSES . 'currencies.php');


/* 
Report details
get_page handles page position when sorting (also for paginate)
get_cat for category selection (not used)
get_dir sort direction
get_mfg sort by manufacturer
get_csv scv output switch
status display and hold the order_status (year)
sel_year - use selected status for date purchased range (currently 4 digit year)

*/

$colSpan = 0;
    if (!isset($_GET['page'])) $_GET['page'] = '';
/* bof Raven Image Switch */
    if (isset($_GET['set_on_or_off'])) {
        $_SESSION['raven_on_off_switch'] = $_GET['set_on_or_off'];
    }
    if (!isset($_SESSION['raven_on_off_switch'])) {
        $_SESSION['raven_on_off_switch'] = 0;
    }
/* eof Raven Image Switch */

/* bof Print Compress Switch */
    if (isset($_GET['set_pcompress'])) {
        $_SESSION['print_compress_switch'] = $_GET['set_pcompress']; }
    if (!isset($_SESSION['print_compress_switch'])) { $_SESSION['print_compress_switch'] = 0; }
/* eof Print Compress Switch */
  
// See if a specific order-status has been requested.
$status = (isset($_GET['status']) && ctype_digit($_GET['status'])) ? $_GET['status'] : '0';


// Get a list of orders_status names for dropdown selection and capture the 'name' of any currently-selected order-status.
// Raven setup keys
$orders_status = [
    ['id' => '0', 'text' => '2026'],
    ['id' => '1', 'text' => '2025'],
    ['id' => '2', 'text' => '2024'],
/*    ['id' => '3', 'text' => '2023'],
    ['id' => '4', 'text' => '2022'],
    ['id' => '5', 'text' => '2021'],
    ['id' => '6', 'text' => '2020'],
    ['id' => '7', 'text' => '2019'],
    ['id' => '8', 'text' => '2018'], */
];
foreach ($orders_status as $next_status) {
    $orders_statuses[] = [
        'id' => $next_status['id'],
        'text' => $next_status['text']
    ];
    if ($next_status['id'] === $status) {
        $orders_status_name = $next_status['text'];
    }
}
unset($orders_status, $next_status);


// Note the current status being requested and use it only if it's a valid orders_status_id.
// echo 'osName - '.$orders_status_name . '||';
if ($orders_status_name === '') {
    $status = '0';
    unset($_GET['status']);
}

$currencies = new currencies();

$get_cat = zen_db_prepare_input($_GET['cat'] ?? '');
$get_dir = zen_db_prepare_input($_GET['dir'] ?? '');
$get_sort = zen_db_prepare_input($_GET['sort'] ?? '');

// if (isset($_GET['page'])) {
//   $_GET['page'] = (int)$_GET['page'];
// }

$get_page = zen_db_prepare_input($_GET['page'] ?? '');

// $get_page = 'all' ; // zen_db_prepare_input($_GET['page']);
// $get_page = 1 ; // zen_db_prepare_input($_GET['page']);

$get_mfg = zen_db_prepare_input($_GET['mfg'] ?? '');

// $sel_year = zen_db_prepare_input($_GET['year']);

$csv = zen_db_prepare_input($_GET['csv'] ?? '');

// echo $sel_year .' <- sel_year';
// echo $get_page . ' <- first page get';

$total = '0';
$profit = '0';

$cat = $get_cat;
$dir = $get_dir;
$mfg = $get_mfg;
$sort = $get_sort;

$cat = $cat == '0' ? '' : $cat;

// Twitch selected date_purchased time range filter
/* echo 'year - '. $_GET['year'];
echo ' <> status - '. $_GET['status'];
echo ' ordsatus name - '. $orders_status_name .'  -- --   ';
*/

$sel_year = $orders_status_name; // used selected status for sql search
$zeDaterange = " BETWEEN '" . $sel_year . "-01-01 00:00:00' AND '" . $sel_year . "-12-30 23:59:59'"; // sql search injection

$where_array = array();
if ($cat != '') {
    $where_array[] = " master_categories_id = '".$cat."' ";
}
if ($mfg != ''){
    $where_array[] = " manufacturers_id = '".$mfg."' ";
}
if(count($where_array) > 0){
    $db_category_where = " WHERE ".implode(" AND ", $where_array);
}
else {
    $db_category_where = '';
}

$dir = $dir == '' ? 'DESC' : $dir;
$op_dir = $dir == 'DESC' ? 'ASC' : 'DESC';
$sort = $sort == '' ? 'op.orders_id' : $sort; // default sort

$dir_orders_id = $dir_date_purchased = $dir_products_id = $dir_products_name = $dir_product_base_cost = $dir_products_price = $dir_product_p_tier1 = $dir_product_p_tier6 = $dir_products_quantity = $dir_total = $dir_profit = $dir_mfg_name = $dir_products_quantity_order_min = $dir_products_model = $dir_products_image = $dir_product_ws_rt_switch = 'ASC'; // default all the sortable columns to desc

switch ($sort) {
    case('orders_id'):
        $dir_orders_id = $op_dir;
    case('date_purchased'):
        $dir_date_purchased = $op_dir;
    case('products_id'):
        $dir_products_id = $op_dir;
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
    case('total'):
        $dir_total = $op_dir;
    case('profit'):
        $dir_profit = $op_dir;
        break;
    case('manufacturers_name'):
        $dir_mfg_name = $op_dir;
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
    case('product_ws_rt_switch'):
        $dir_product_ws_rt_switch = $op_dir;
        break;
}

$lang_id = $_SESSION['languages_id'] != '' ? intval($_SESSION['languages_id']) : 1;

// Raven this is where the tier1 and tier6 values do not have integration they are just pulled from the database
$products_query_raw = "SELECT op.orders_id, op.products_id, op.products_quantity, op.products_name, op.products_model, p.products_image, op.product_base_cost, op.products_price, p.product_p_tier1, p.product_p_tier6, p.products_type, p.master_categories_id as catId, (op.products_quantity * op.products_price) as total, (op.products_quantity * (op.products_price - op.product_base_cost)) as profit, cd.categories_name, m.manufacturers_name, o.date_purchased, p.product_ws_rt_switch
FROM " . TABLE_ORDERS_PRODUCTS . " op
LEFT JOIN " . TABLE_PRODUCTS . " p using(products_id)
LEFT JOIN " . TABLE_ORDERS . " o using(orders_id)
LEFT JOIN " . TABLE_CATEGORIES_DESCRIPTION . " cd ON(cd.categories_id = p.master_categories_id AND cd.language_id = '" . $lang_id . "') 
LEFT JOIN " . TABLE_MANUFACTURERS . " m using(manufacturers_id)
WHERE o.date_purchased ".$zeDaterange."
" . $db_category_where . "
ORDER BY " . $sort . " " . $dir;

// LEFT JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd using(products_id) not needed
// group by skipped some products on the order 
// GROUP BY op.products_id shows number of orders in op list found
// GROUP BY op.orders_id shows number of orders in op list found

 // var_dump($products_query_raw); // Raven useful for testing in this position

if ($csv == '1') {
    $current_inventory = $db->Execute($products_query_raw);
    while (!$current_inventory->EOF) {
        $products[] = array(
            'orders_id' => $current_inventory->fields['orders_id'],
            'date_purchased' => $current_inventory->fields['date_purchased'],
            'products_id' => $current_inventory->fields['products_id'],
            'products_model' => $current_inventory->fields['products_model'],
            'products_image' => $current_inventory->fields['products_image'],
            'products_name' => $current_inventory->fields['products_name'],
            'product_ws_rt_switch' => $current_inventory->fields['product_ws_rt_switch'],
            // 'categories_name' => $current_inventory->fields['categories_name'],
            'manufacturers_name' => $current_inventory->fields['manufacturers_name'],
            'products_quantity' => $current_inventory->fields['products_quantity'],
            // 'products_quantity_order_min' => $current_inventory->fields['products_quantity_order_min'],
            'product_base_cost' => $currencies->format($current_inventory->fields['product_base_cost']),
            'product_p_tier1' => $currencies->format($current_inventory->fields['product_p_tier1']),
            'product_p_tier6' => $currencies->format($current_inventory->fields['product_p_tier6']),
            'products_price' => $currencies->format($current_inventory->fields['products_price']),
            'total' => $currencies->format($current_inventory->fields['total']),
            'profit' => $currencies->format($current_inventory->fields['profit']),
        );
        $current_inventory->MoveNext();
    }
    $filename = 'twi_profit_loss_report_' . date('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    $out = fopen('php://output', 'w');
    fputcsv($out, array_keys($products['0']));
    foreach ($products as $product) {
        fputcsv($out, $product);
    }
    fclose($out);
    die();
} // end of csv output
?>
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
<link rel="stylesheet" type="text/css" href="includes/cssjsmenuhover.css" media="all" id="hoverJS">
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
        <table id="firsttable" border="0" width="100%" cellspacing="2" cellpadding="2">
        <tr id="contentrow">
        <!-- body_text //-->
        <td width="100%" valign="top"><table id="secondtable" border="0" width="100%" cellspacing="0" cellpadding="0">
        <tr>
        <td class="pageHeading col-md-13">
        <span class="BlackRaven"><?php echo HEADING_TITLE_PO_PROFITLOSS; ?>&nbsp;
        <?php if ($orders_status_name !== '') {
              $subtitle_value = 'Year: '.$orders_status_name;
              echo $subtitle_value;
        } ?>
        &nbsp;</span>
        <?php if (BASE8_MASTER_SWI == 'ON') {  $tm_plugin = $db->Execute("SELECT status FROM " . TABLE_PLUGIN_CONTROL . " WHERE unique_key = 'InventoryManager'");
 		      $tmStatus = (isset($tm_plugin->fields['status']) == '1') ? 'on' : 'off'; if ($tmStatus == 'on') { echo '<a href="' . zen_href_link(FILENAME_INVENTORY_MANAGER) . '" class="btn btn-primary noprint" role="button">Inventory Manager</a>&nbsp;'; } ?>
        <?php 
        echo '<a href="' . zen_href_link(FILENAME_BASE8_OTHER_MODULES, 'gID=' . '58').'" class="btn btn-primary noprint" role="button">'.'Settings'.'</a>&nbsp;'; } 
        ?>
        <a class="btn btn-info ml-3 noprint" href="javascript:window.print();" role="button" title="<?php echo PRINTBUTTON_TEXT; ?>"><?php echo TEXT_BUTTON_REPORT_PRINT; ?></a>
        </td>
        </tr>
<tr><td>
<br><br>
<span class="BlackRaven">This report lists products ordered with profit/loss.  Use the dropdown to filter by year. Click on column title to sort.</span>
<br><br>
</td></tr>

<tr><td>
    <div class="row noprint">
            <?php /* Raven not working in base8 php 8+ environment echo zen_draw_form('status', FILENAME_TWI_PO_PROFIT_LOSS_REPORT, zen_get_all_get_params(['status', 'csv']), 'get', 'class="form-inline"'); ?>
            <?php // echo zen_draw_hidden_field('year', $sel_year); ?>
            <div class="form-group">
            <?php echo zen_draw_label(HEADING_TITLE_STATUS, 'selectstatus'); ?>
            <?php echo zen_draw_pull_down_menu('status', $orders_statuses, $status, 'class="form-control" id="selectstatus"'); ?>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo IMAGE_GO; ?></button>
        <?php echo '</form>'; */ ?>

<?php /* // Raven method to hijack $cat in place of $status and send the selected year through automatically on change.  This can be the standard auto select vs manual select and the go button */ ?> 
            <form method="get" action="b8o_po_profit_loss_report.php">
            <?php echo zen_draw_pull_down_menu('status', $orders_statuses, $status, 'onChange="this.form.submit();" class="btn btn-primary" id="selectstatus"' ); ?>
            </form>
<?php // */ ?>

            &nbsp;&nbsp;|&nbsp;&nbsp;
            
            <?php echo '<a href="' . zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT).'" class="btn btn-primary noprint" role="button">'.'Reset Report'.'</a>&nbsp;'; ?>
            <br><br>
<?php /* 
            <a class="btn btn-info ml-3" href="./b8o_po_profit_loss_report.php?page=all&sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?>&cat=<?php echo $cat; ?>&status=<?php echo $status; ?>">Show All</a>
            <a class="btn btn-info ml-3" href="./b8o_po_profit_loss_report.php?sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?>&cat=<?php echo $cat; ?>&status=<?php echo $status; ?>">Paginate</a>
            </td>
*/ ?>
            <td align="right">
            <?php echo '<a class="BlackRaven noprint" href="'.zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, zen_get_all_get_params('page').'&csv=1', 'SSL').'">'.INVENTORY_REPORT_TEXT_CSV.'</a>'; ?>
            </td>
    </div>
</td>
</tr>



<?php // if ($get_page == 'all' ) { // Raven this won't load data on show all  echo 'Products Found: <strong>'.sizeof($products).'</strong>'; } ?>


<?php
/* bof Raven Image Switch */ ?>
<div class="row noprint">
<?php
  if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show') {
  if ($_SESSION['raven_on_off_switch'] == 0) { 
  
    // Twitch this returns to base category -     echo '<a href="' . zen_href_link(FILENAME_CATEGORIES, 'set_on_or_off=1' . (isset($_GET['cID']) ? '&cID=' . (int)$_GET['cID'] : '') . '&cPath=' . $cPath . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '')) . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', IMAGE_ICON_STATUS_OFF) . '</a>&nbsp;&nbsp;';
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'set_on_or_off=1' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_TO_HIDE_IMG);
    echo '&nbsp; <strong>hide</strong> images &nbsp;';
    echo '</a>';

  } else {

    // Twitch this returns to base category -     echo '<a href="' . zen_href_link(FILENAME_CATEGORIES, 'set_on_or_off=0' . (isset($_GET['cID']) ? '&cID=' . (int)$_GET['cID'] : '') . '&cPath=' . $cPath . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '')) . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', IMAGE_ICON_STATUS_ON) . '</a>&nbsp;&nbsp;';
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'set_on_or_off=0' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_TO_SHOW_IMG);
    echo '&nbsp; <strong>Show</strong> Images &nbsp;';
    echo '</a>';
  } }
?>

<!-- Twitch alternate checkbox classic style   -->
<!-- <input type="checkbox" name="<?php //echo 'twi_noform_checkbox' ?> " value="<?php //echo 'twi_no_form_checkbox' ?>"><span class="packedBox"></span> -->
<!-- Twitch alternate checkbox classic style -->

<?php
/* eof Raven Image Switch */
?>

<?php /* bof Print Compress Switch */
  if ($_SESSION['print_compress_switch'] == 0) { 
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'set_pcompress=1' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'preview.gif', CLICK_FOR_SCREENVIEW);
    echo '&nbsp; <strong>Screen</strong> View &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'set_pcompress=0' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'file_download.gif', CLICK_FOR_PRINTVIEW);
    echo '&nbsp; <strong>Print</strong> View &nbsp;';
    echo '</a>';
  }
?>
</div>
<?php /* eof Print Compress Switch */ ?>




            <td id="dataouttd" colspan="2"><table id="dataoutput" border="0" width="100%" cellspacing="0" cellpadding="0" class="table table-striped table_twitched">
        <tr>
            <?php (($_SESSION['print_compress_switch'] == 0) ? $pcompress = 'table' : $pcompress = ''); ?>
            <td valign="top"><table border="0" width="100%" cellspacing="0" cellpadding="2" class="<?php echo $pcompress; ?> mt-3"> <!-- // Raven setup keys - finish class="table mt-3" -->
        <tr class="dataTableHeadingRow fw-bold">
            <td class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_orders_id.'&sort=orders_id'.'&status='.$status, 'SSL'); ?>"><b><?php echo TABLE_HEADING_ORDER_ID; ?></b></a></td>
            
            <td class="dataTableHeadingContent text-center">
            <a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_date_purchased.'&sort=date_purchased'.'&status='.$status, 'SSL');  ?>"><b><?php echo TABLE_HEADING_DATE_ORDERED; ?></b></a>
            <?php // echo 'here - '.$sort.'  '.$dir; ?>
            </td>
            
            <td class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_id.'&sort=products_id'.'&status='.$status, 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRODUCT_ID; ?></b></a></td>
            <td class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_model.'&sort=products_model'.'&status='.$status, 'SSL'); ?>"><b><?php echo TABLE_HEADING_MODEL; ?></b></a></td>
        <?php if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { ?>
            <td class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_image.'&sort=products_image'.'&status='.$status, 'SSL'); ?>"><b><?php echo TABLE_HEADING_IMAGE; ?></b></a></td>
        <?php } ?>
            <td class="dataTableHeadingContent"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_name.'&sort=products_name'.'&status='.$status, 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRODUCTS; ?></b></a></td>
        <?php if (WS_PRO_MASTER_SWI == 'ON') { ?>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_ws_rt_switch.'&sort=product_ws_rt_switch'.'&status='.$status, 'SSL'); ?>"><b><?php echo TABLE_HEADING_WS_RT_GROUP; ?></b></th>
        <?php } ?>
            <!-- Raven we don't need it so we hide it <td class="dataTableHeadingContent text-center"><a href="<?php // echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_categories_name.'&sort=categories_name'.'&status='.$status, 'SSL'); ?>"><b>Master Category</b></a></td> -->
            <td class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_mfg_name.'&sort=manufacturers_name'.'&status='.$status, 'SSL'); ?>"><b><?php echo TABLE_HEADING_MANUFACTURER; ?></b></a></td>                
            <td class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_quantity.'&sort=products_quantity'.'&status='.$status, 'SSL'); ?>"><b><?php echo TABLE_HEADING_QUANTITY; ?></b></a></td>
            <!-- <td class="dataTableHeadingContent text-center"><a href="<?php // echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_quantity_order_min.'&sort=products_quantity_order_min'.'&status='.$status, 'SSL');  ?>"><b><?php // echo TABLE_HEADING_MINIMUM_QUANTITY; ?></b></a></td> -->

        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_BASE_COST == 'Show') { ?>
            <td class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_base_cost.'&sort=product_base_cost', 'SSL'); ?>"><b><?php echo TABLE_HEADING_BASE_COST; ?></b></a></td>
        <?php } ?>
        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER1 == 'Show') { ?>
            <td class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_p_tier1.'&sort=product_p_tier1', 'SSL'); ?>"><b><?php echo CPL_TEXT_P_TIER1; ?></b></a></td>
        <?php } ?>
        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER6 == 'Show') { ?>
            <td class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_p_tier6.'&sort=product_p_tier6', 'SSL'); ?>"><b><?php echo CPL_TEXT_P_TIER6; ?></b></a></td>
        <?php } ?>

            <td class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_price.'&sort=products_price'.'&status='.$status, 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRICE_SOLD; ?></b></a></td>
            <td class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_total.'&sort=total'.'&status='.$status, 'SSL');  ?>"><b><?php echo TABLE_HEADING_TOTAL; ?></b></a></td>
            <td class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_PO_PROFIT_LOSS_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_profit.'&sort=profit'.'&status='.$status, 'SSL');  ?>"><b><?php echo TABLE_HEADING_PROFIT; ?></b></a></td>
        </tr>

        <?php if (isset($get_page) && ($get_page > 1))
                $rows = (int)$get_page * MAX_DISPLAY_SEARCH_RESULTS_REPORTS - MAX_DISPLAY_SEARCH_RESULTS_REPORTS;
                $rows = 0;

//                $rows = is_numeric($get_page) * MAX_DISPLAY_SEARCH_RESULTS_REPORTS - MAX_DISPLAY_SEARCH_RESULTS_REPORTS; // alternate fix for get

// Raven Lookup orders to count
$orders_query_raw = "SELECT o.orders_id
FROM " . TABLE_ORDERS . " o
WHERE o.date_purchased ".$zeDaterange." ";

$orders = $db->Execute($orders_query_raw);

// var_dump($orders_query_raw); // Raven useful for testing in this position
// var_dump($orders);

                // if ($get_page != 'all')
                // $products_split = new splitPageResults($get_page, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $products_query_raw, $products_query_numrows);
                $products = $db->Execute($products_query_raw);
            // if ($get_page === 'all') {

                $find_prods = sizeof($products);
                $find_ordes = sizeof($orders);
                $prodper_order = round(($find_prods / (int)$find_ordes), 1);

         echo 'Found <strong>'.$find_prods.'</strong> Products in <strong>'.$find_ordes.'</strong> Orders.  Average of <strong>'.$prodper_order.'</strong> Products Per Order'; // -> after split below not page all';
            // }


                while (!$products->EOF) {

// Raven testing prefilter all products then print 
//if ($products->fields['profit'] < 0) {
//} else {
// $products->EOF;
//}

                // only show low stock on products that can be added to the cart
                // if ($zc_products->get_allow_add_to_cart($products->fields['products_id']) == 'Y') {
                    $rows++;

                // if (strlen($rows) < 2) { $rows = '0' . $rows; }
                    $cPath = zen_get_product_path($products->fields['products_id']);
                    $total += $products->fields['total'];
                    $profit += $products->fields['profit'];


// Last line calculation before table output begins // ?>

<tr class="dataTableRow" onmouseover="rowOverEffect(this)" onmouseout="rowOutEffect(this)" onclick="document.location.href='<?= zen_href_link(FILENAME_PRODUCT, '&action=new_product' . '&cPath=' . $cPath. '&pID=' . $products->fields['products_id'] . '&product_type=' . zen_get_products_type($products->fields['products_id'])); ?> '">

<?php // Assume $mysqlDateString contains the value from your database, e.g., "2025-01-24 09:19:00"
$mysqlDateString = $products->fields['date_purchased']; // Create a DateTime object from the database string
try {
    $date = new DateTime($mysqlDateString);
} catch (Exception $e) {
    // Handle exception if the date string is invalid
    die("Invalid date format from database: " . $e->getMessage());
}
// Format the date to your desired display format (e.g., "Jan 24, 2025 9:19 AM") M d, Y g:i A
$formattedDate = $date->format('M d, Y'); // Output the result
?>
        <td class="dataTableContent text-center"><?php echo $products->fields['orders_id']; ?>&nbsp;</td>
        <td class="dataTableContent text-center"><?php echo $formattedDate; ?>&nbsp;</td>
        <td class="dataTableContent text-center"><?php echo $products->fields['products_id']; ?>&nbsp;</td>
        <td class="dataTableContent text-center"><?php echo $products->fields['products_model']; ?>&nbsp;</td>

<?php
if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show' && $_SESSION['raven_on_off_switch'] == 0) {
    if (TWI_INV_REPORT_IMAGE_ADVANCED == 'Check Images') { ?>
    <?php // Built in product image checker - use file_exists() function
    $tappie = $db->Execute("SELECT products_image FROM " . TABLE_PRODUCTS . " WHERE products_id = " . (int)$product['products_id']);
    if ($products->fields['products_image'] != '') { // this filter fixes - file_exists will report the blank directory as true
        $tap_find_p_imgfile = DIR_FS_CATALOG_IMAGES . $products->fields['products_image'];
        $tap_display_p_imgfile = DIR_WS_CATALOG_IMAGES . $products->fields['products_image']; // Display direct web path
      // Image Check
      if (file_exists($tap_find_p_imgfile)) { // found image file
        $tap_p_image_found = 'true'; 
        } else { // image file does not exist
        $tap_p_image_found = 'false'; }
      } ?>
            <td class="text-center hidden-sm hidden-xs">
    <?php // Output switch
      if ($products->fields['products_image'] != '' && $tap_p_image_found == 'true') { // Image recorded in database image file found on server
        echo zen_image(DIR_WS_CATALOG_IMAGES . $products->fields['products_image'], $products->fields['products_image'], ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
      } elseif ($products->fields['products_image'] != '' && $tap_p_image_found == 'false') { // image in db - not found on server
        echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_display_p_imgfile;
      } else { // no image found show - no_picture image
        echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $products->fields['products_image'], ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
      } ?>
            </td>
    <?php } else { ?>
    <td class="dataTableContent text-center"><?php echo zen_image(DIR_WS_CATALOG_IMAGES. $products->fields['products_image'], ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>&nbsp;</td>
<?php } } ?>

                <td class="dataTableContent"><?php echo $products->fields['products_name']; ?></td>
            <?php if (WS_PRO_MASTER_SWI == 'ON') { // product level ?>
                <td class="dataTableContent text-center">
                <?php echo zen_display_grey_owl_short($products->fields['product_ws_rt_switch'] ?? 'Not Found'); ?>
                </td>
            <?php } ?>
                <!-- Raven we don't need it so we hides it <td class="dataTableContent text-center"><?php // echo $products->fields['categories_name']; ?>&nbsp;</td> -->
                <td class="dataTableContent text-center"><?php echo $products->fields['manufacturers_name']; ?>&nbsp;</td>
                
                <td class="dataTableContent text-center"><?php echo $products->fields['products_quantity']; ?>&nbsp;</td>
                <!-- <td class="dataTableContent text-center"><?php // echo $products->fields['products_quantity_order_min']; ?>&nbsp;</td> -->
                
            <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_BASE_COST == 'Show') { ?>
                <td class="dataTableContent text-right"><?php echo $currencies->format($products->fields['product_base_cost']); ?>&nbsp;</td>
                <?php } ?>
            <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER1 == 'Show') { ?>
                <td class="dataTableContent text-right"><?php echo $currencies->format($products->fields['product_p_tier1']); ?>&nbsp;</td>
                <?php } ?>
            <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER6 == 'Show') { ?>
                <td class="dataTableContent text-right"><?php echo $currencies->format($products->fields['product_p_tier6']); ?>&nbsp;</td>
                <?php } ?>

                <td class="dataTableContent text-right"><?php echo $currencies->format($products->fields['products_price']); ?>&nbsp;</td>
                
                <td class="dataTableContent text-right"><?php echo $currencies->format($products->fields['total']); ?>&nbsp;</td>
                <?php if ($currencies->format($products->fields['profit']) < $currencies->format(0) ) {?>
                <td class="dataTableContent text-right"><span class="TAP_alert"><?php echo $currencies->format($products->fields['profit']); ?>&nbsp;</span></td>
                <?php } else { ?>
                <td class="dataTableContent text-right"><?php echo $currencies->format($products->fields['profit']); ?>&nbsp;</td>
                <?php } ?>
    </tr>
    
<?php // } // see $zc_products->get_allow_add_to_cart above
$products->MoveNext();
} ?>


<?php // Raven this is where the total line prints - last line of the table ?>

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
                <td class="dataTableHeadingContent text-right boldRavenFont" colspan="<?php echo $colSpan ?>"><?php echo $currencies->format($total); ?></td>

                <?php if ($currencies->format($profit) < $currencies->format(0) ) {?>
                <td class="dataTableHeadingContent text-right boldRavenFont" colspan="<?php echo $colSpan ?>"><span class="TAP_alert"><?php echo $currencies->format($profit); ?></span></td>
                <?php } else { ?>
                <td class="dataTableHeadingContent text-right boldRavenFont" colspan="<?php echo $colSpan ?>"><span class="TAP_green"><?php echo $currencies->format($profit); ?></span></td>
                <?php } ?>
        </tr> 
<?php // echo 'here after - '.$colSpan; ?>

</table>




<?php // Raven this is where the total line prints - last line of the table ?>


<?php // Raven this is where the paginate page details are printed - also last line of the split page ?>
        <?php /* if (is_object($products_split)) { // echo $get_page . ' <- paginate page get'; ?>          
        <tr>
            <td colspan="3">
                <div class"display_count_links">
                <span class="smallText" valign="top"><?php echo $products_split->display_count($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $get_page, TEXT_DISPLAY_NUMBER_OF_PRODUCTS); ?> </span>
                <span class="smallText waffles text-right"><?php echo $products_split->display_links($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, MAX_DISPLAY_PAGE_LINKS, $get_page, "sort=$sort&dir=$dir&cat=$cat"); ?> </span>
                </div>
            </td>
        </tr>
        <?php } */ ?>
    
        <?php // if ($get_page === 'all') {
        echo 'Found <strong>'.$find_prods.'</strong> Products in <strong>'.$find_ordes.'</strong> Orders.  Average of <strong>'.$prodper_order.'</strong> Products Per Order'; // -> bottom
        // } ?>
        </td>
    </tr>

    </tr> <!-- end inner tr second table -->
    </table>

</td>
</table> <!-- eof second -->

</td> <!-- valign -->
</tr> <!-- content row -->

</table> <!-- eof firsttable -->

        <!-- body_text_eof //-->

            
<div class="twi_alert"> <a href="#thetop">back to top</a> </div>
<a name="thebottom"></a>
        <!-- top_eof //-->

        <!-- footer //-->
        <?php require(DIR_WS_INCLUDES . 'footer.php'); ?>
        <!-- footer_eof //-->
    </body>
</html>
<?php
require(DIR_WS_INCLUDES . 'application_bottom.php');

// EOF