<?php
/*
 * Twitch Negative Inventory Report
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 * Base8_Obsidian for ZC-2.0.1
 */

require('includes/application_top.php');
require(DIR_WS_CLASSES . 'currencies.php');
$currencies = new currencies();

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

$get_cat = zen_db_prepare_input($_GET['cat'] ?? '');
$get_dir = zen_db_prepare_input($_GET['dir'] ?? '');
$get_sort = zen_db_prepare_input($_GET['sort'] ?? '');

if (isset($_GET['page'])) {
  $_GET['page'] = (int)$_GET['page'];
}
$get_page = zen_db_prepare_input($_GET['page'] ?? 0);

$get_mfg = zen_db_prepare_input($_GET['mfg'] ?? '');
$status = zen_db_prepare_input($_GET['status'] ?? '');
$csv = zen_db_prepare_input($_GET['csv'] ?? '');
$total = '0';
$profit = '0';


$cat = $get_cat;
$dir = $get_dir;
$mfg = $get_mfg;
$sort = $get_sort;

$cat = $cat == '0' ? '' : $cat;

$where_array = array();
if ($cat != '') {
    $where_array[] = " master_categories_id = '".$cat."' ";
}
if ($status != ''){
    $where_array[] = " products_status = '".$status."' ";
}
if ($mfg != ''){
    $where_array[] = " manufacturers_id = '".$mfg."' ";
}
if(count($where_array) > 0){
    $db_category_where = " WHERE ".implode(" AND ", $where_array);
}
else{
    $db_category_where = '';
}


$dir = $dir == '' ? 'ASC' : $dir;
$op_dir = $dir == 'ASC' ? 'DESC' : 'ASC';
$sort = $sort == '' ? 'profit' : $sort; // default sort

$dir_products_id = $dir_products_name = $dir_product_base_cost = $dir_products_price = $dir_product_p_tier1 = $dir_product_p_tier6 = $dir_products_quantity = $dir_total = $dir_profit = $dir_mfg_name = $dir_categories_name = $dir_products_quantity_order_min = $dir_products_model = $dir_products_image = $dir_product_ws_rt_switch = 'DESC';

switch ($sort) {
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
    case('categories_name'):
        $dir_categories_name = $op_dir;
        break;
    case('products_quantity_order_min'):
        $dir_products_quantity_order_min = $op_dir;
        break;
    case('products_model'):
        $dir_products_model = $op_dir;
        break;
    case('products_image'):
        $dir_image = $op_dir;
        break;
    case('product_ws_rt_switch'):
        $dir_product_ws_rt_switch = $op_dir;
        break;
}

$lang_id = $_SESSION['languages_id'] != '' ? intval($_SESSION['languages_id']) : 1;
$products_query_raw = "select p.products_id, p.products_quantity, pd.products_name, p.products_model, p.products_image, p.product_base_cost, p.products_price, p.product_p_tier1, p.product_p_tier6, p.products_type, p.master_categories_id as catId, (p.products_quantity * p.products_price) as total, (p.products_quantity * (p.products_price - p.product_base_cost)) as profit, cd.categories_name, p.products_quantity_order_min, m.manufacturers_name, p.product_ws_rt_switch 
FROM " . TABLE_PRODUCTS . " p 
LEFT JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd using(products_id) 
LEFT JOIN " . TABLE_CATEGORIES_DESCRIPTION . " cd ON(cd.categories_id = p.master_categories_id AND cd.language_id = '" . $lang_id . "') 
LEFT JOIN " . TABLE_MANUFACTURERS . " m using(manufacturers_id) 
" . $db_category_where . " 
GROUP BY p.products_id 
ORDER BY " . $sort . " " . $dir;


if ($csv == '1') {
    $current_inventory = $db->Execute($products_query_raw);
    while (!$current_inventory->EOF) {
        $products[] = array(
            'products_id' => $current_inventory->fields['products_id'],
            'products_model' => $current_inventory->fields['products_model'],
            'products_image' => $current_inventory->fields['products_image'],
            'products_name' => $current_inventory->fields['products_name'],
            'categories_name' => $current_inventory->fields['categories_name'],
            'manufacturers_name' => $current_inventory->fields['manufacturers_name'],
            'products_quantity' => $current_inventory->fields['products_quantity'],
            'products_quantity_order_min' => $current_inventory->fields['products_quantity_order_min'],
            'product_base_cost' => $currencies->format($current_inventory->fields['product_base_cost']),
            'product_p_tier1' => $currencies->format($current_inventory->fields['product_p_tier1']),
            'product_p_tier6' => $currencies->format($current_inventory->fields['product_p_tier6']),
            'products_price' => $currencies->format($current_inventory->fields['products_price']),
            'total' => $currencies->format($current_inventory->fields['total']),
            'profit' => $currencies->format($current_inventory->fields['profit']),
        );
        $current_inventory->MoveNext();
    }
    $filename = 'twi_negative_inv_report_' . date('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    $out = fopen('php://output', 'w');
    fputcsv($out, array_keys($products['0']));
    foreach ($products as $product) {
        fputcsv($out, $product);
    }
    fclose($out);
    die();
}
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
        <table border="0" width="100%" cellspacing="2" cellpadding="2">
        <tr>
        <!-- body_text //-->
        <td width="100%" valign="top"><table border="0" width="100%" cellspacing="0" cellpadding="0">
        <tr>
        <td class="pageHeading col-md-13">
        <span class="BlackRaven"><?php echo HEADING_TITLE_NI; ?></span>&nbsp;&nbsp;
				<?php if (BASE8_MASTER_SWI == 'ON') {  $tm_plugin = $db->Execute("SELECT status FROM " . TABLE_PLUGIN_CONTROL . " WHERE unique_key = 'InventoryManager'");
 							$tmStatus = (isset($tm_plugin->fields['status']) == '1') ? 'on' : 'off'; if ($tmStatus == 'on') { echo '<a href="' . zen_href_link(FILENAME_INVENTORY_MANAGER) . '" class="btn btn-primary noprint" role="button">Inventory Manager</a>&nbsp;'; } ?>
        <?php echo '<a href="' . zen_href_link(FILENAME_BASE8_OTHER_MODULES, 'gID=' . '58').'" class="btn btn-primary noprint" role="button">'.'Settings'.'</a>&nbsp;'; } ?>
        <a class="btn btn-info ml-3 noprint" href="javascript:window.print();" role="button" title="<?php echo PRINTBUTTON_TEXT; ?>"><?php echo TEXT_BUTTON_REPORT_PRINT; ?></a>
        </td>
        </tr><tr>
            <td>
<br><br>
<span class="BlackRaven">This report lists products in inventory with negative profits displayed first.  Use the dropdown to filter by category. Click on column title to sort.</span>
<br><br>
</tr>

<tr class="noprint"><td>
            <a class="btn btn-info ml-3" href="./b8o_neg_inventory_report.php?page=all&sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?>&cat=<?php echo $cat; ?>">Show All</a>
            <a class="btn btn-info ml-3" href="./b8o_neg_inventory_report.php?sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?>&cat=<?php echo $cat; ?>">Paginate</a>
            &nbsp;&nbsp;|&nbsp;&nbsp;
            <?php echo '<a href="' . zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT).'" class="btn btn-primary noprint" role="button">'.'Reset Report'.'</a>&nbsp;'; ?>
            </td>
            <td align="right">
            <form method="get" action="b8o_neg_inventory_report.php"><?php echo zen_draw_pull_down_menu('cat', zen_get_category_tree(), $cat, 'onChange="this.form.submit();" class="form-control" id="cat"' ); ?></form>
            <br/>
            <?php echo '<a class="BlackRaven" href="'.zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, zen_get_all_get_params('page').'&csv=1', 'SSL').'">'.INVENTORY_REPORT_TEXT_CSV.'</a>'; ?>
            </td>
</td></tr>

<?php
/* bof Raven Image Switch */ ?>
<div class="row noprint">
<?php
  if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show') {
  if ($_SESSION['raven_on_off_switch'] == 0) { 
  
    // Twitch this returns to base category -     echo '<a href="' . zen_href_link(FILENAME_CATEGORIES, 'set_on_or_off=1' . (isset($_GET['cID']) ? '&cID=' . (int)$_GET['cID'] : '') . '&cPath=' . $cPath . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '')) . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', IMAGE_ICON_STATUS_OFF) . '</a>&nbsp;&nbsp;';
    echo '<a class="BlackRaven waffles " href="' . zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'set_on_or_off=1' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_TO_HIDE_IMG);
    echo '&nbsp; <strong>hide</strong> images &nbsp;';
    echo '</a>';

  } else {

    // Twitch this returns to base category -     echo '<a href="' . zen_href_link(FILENAME_CATEGORIES, 'set_on_or_off=0' . (isset($_GET['cID']) ? '&cID=' . (int)$_GET['cID'] : '') . '&cPath=' . $cPath . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '')) . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', IMAGE_ICON_STATUS_ON) . '</a>&nbsp;&nbsp;';
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'set_on_or_off=0' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_TO_SHOW_IMG);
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
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'set_pcompress=1' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'preview.gif', CLICK_FOR_SCREENVIEW);
    echo '&nbsp; <strong>Screen</strong> View &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'set_pcompress=0' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'file_download.gif', CLICK_FOR_PRINTVIEW);
    echo '&nbsp; <strong>Print</strong> View &nbsp;';
    echo '</a>';
  }
?>
</div>
<?php /* eof Print Compress Switch */ ?>


</tr>
</table>
</table>
        </tr><tr>
<?php // if ($get_page == 'all' ) { // Raven this won't load data on show all  echo 'Products Found: <strong>'.sizeof($products).'</strong>'; } ?>





            <td id="dataouttd" colspan="2"><table id="dataoutput" border="0" width="100%" cellspacing="0" cellpadding="0" class="table table-striped table_twitched">
        <tr>
            <?php (($_SESSION['print_compress_switch'] == 0) ? $pcompress = 'table' : $pcompress = ''); ?>
            <td valign="top"><table border="0" width="100%" cellspacing="0" cellpadding="2" class="<?php echo $pcompress; ?> mt-3"> <!-- // Raven setup keys - finish class="table mt-3" -->
        <tr class="dataTableHeadingRow fw-bold">
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_id.'&sort=products_id', 'SSL'); ?>"><b><?php echo TABLE_HEADING_NUMBER; ?></b></a></th>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_model.'&sort=products_model', 'SSL'); ?>"><b><?php echo TABLE_HEADING_MODEL; ?></b></a></th>
        <?php if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { ?>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_image.'&sort=products_image', 'SSL'); ?>"><b><?php echo TABLE_HEADING_IMAGE; ?></b></a></th>
        <?php } ?>
            <th class="dataTableHeadingContent"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_name.'&sort=products_name', 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRODUCTS; ?></b></a></th>
        <?php if (WS_PRO_MASTER_SWI == 'ON') { ?>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_ws_rt_switch.'&sort=product_ws_rt_switch', 'SSL'); ?>"><b><?php echo TABLE_HEADING_WS_RT_GROUP; ?></b></th>
        <?php } ?>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_categories_name.'&sort=categories_name', 'SSL'); ?>"><b>Master Category</b></a></th>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_mfg_name.'&sort=manufacturers_name', 'SSL'); ?>"><b><?php echo TABLE_HEADING_MANUFACTURER; ?></b></a></th>                
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_quantity.'&sort=products_quantity', 'SSL'); ?>"><b><?php echo TABLE_HEADING_QUANTITY; ?></b></a></th>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_quantity_order_min.'&sort=products_quantity_order_min', 'SSL');  ?>"><b><?php echo TABLE_HEADING_MINIMUM_QUANTITY; ?></b></a></th>

        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_BASE_COST == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_base_cost.'&sort=product_base_cost', 'SSL'); ?>"><b><?php echo TABLE_HEADING_BASE_COST; ?></b></a></th>
        <?php } ?>
        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER1 == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_p_tier1.'&sort=product_p_tier1', 'SSL'); ?>"><b><?php echo CPL_TEXT_P_TIER1; ?></b></a></th>
        <?php } ?>
        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER6 == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_p_tier6.'&sort=product_p_tier6', 'SSL'); ?>"><b><?php echo CPL_TEXT_P_TIER6; ?></b></a></th>
        <?php } ?>

            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_price.'&sort=products_price', 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRICE; ?></b></a></th>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_total.'&sort=total', 'SSL');  ?>"><b><?php echo TABLE_HEADING_TOTAL; ?></b></a></th>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_TWI_NEG_INVENTORY_REPORT, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_profit.'&sort=profit', 'SSL');  ?>"><b><?php echo TABLE_HEADING_PROFIT; ?></b></a></th>
        </tr>
        <?php if (isset($get_page) && ($get_page > 1))
                $rows = $get_page * MAX_DISPLAY_SEARCH_RESULTS_REPORTS - MAX_DISPLAY_SEARCH_RESULTS_REPORTS;
                $rows = 0;

// This query can pull specials prices
// $products_query_raw = "select p.products_id, products_quantity, pd.products_name, p.products_price, (products_quantity * p.products_price) as total, specials_new_products_price, (products_quantity * specials_new_products_price) as total_special, categories_name FROM ".TABLE_PRODUCTS." p LEFT JOIN ".TABLE_PRODUCTS_DESCRIPTION." pd using(products_id) LEFT JOIN ".TABLE_SPECIALS." s using(products_id) $db_category_join LEFT JOIN ".TABLE_CATEGORIES_DESCRIPTION." cd ON(cd.categories_id = p.master_categories_id AND cd.language_id = '1') $db_category_where group by p.products_id order by $sort $dir";
        // $products_query_raw = "select p.products_id, products_quantity, pd.products_name, p.products_price, (products_quantity * p.products_price) as total, categories_name, p.products_quantity_order_min, m.manufacturers_name from " . TABLE_PRODUCTS . " p LEFT JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd using(products_id) LEFT JOIN " . TABLE_CATEGORIES_DESCRIPTION . " cd ON(cd.categories_id = p.master_categories_id AND cd.language_id = '" . $lang_id . ") LEFT JOIN " . TABLE_MANUFACTURERS . " m using(manufacturers_id) " . $db_category_where . " group by p.products_id order by " . $sort . " " . $dir;

                if ($get_page != 'all')
                $products_split = new splitPageResults($get_page, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $products_query_raw, $products_query_numrows);
                $products = $db->Execute($products_query_raw);
                while (!$products->EOF) {
// prefilter all products then print 
//if ($products->fields['profit'] < 0) {
//} else {
// $products->EOF;
//}
// only show low stock on products that can be added to the cart
                if ($zc_products->get_allow_add_to_cart($products->fields['products_id']) == 'Y') {
                    $rows++;

                    if (strlen($rows) < 2) { $rows = '0' . $rows; }
                    $cPath = zen_get_product_path($products->fields['products_id']);
                    $total += $products->fields['total'];
                    $profit += $products->fields['profit'];
        ?>
             <tr class="dataTableRow" onmouseover="rowOverEffect(this)" onmouseout="rowOutEffect(this)" onclick="document.location.href='<?= zen_href_link(FILENAME_PRODUCT, '&action=new_product' . '&cPath=' . $cPath. '&pID=' . $products->fields['products_id'] . '&product_type=' . zen_get_products_type($products->fields['products_id'])); ?> '">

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
                <td class="dataTableContent text-center"><?php echo $products->fields['categories_name']; ?>&nbsp;</td>
                <td class="dataTableContent text-center"><?php echo $products->fields['manufacturers_name']; ?>&nbsp;</td>
                
                <td class="dataTableContent text-center"><?php echo $products->fields['products_quantity']; ?>&nbsp;</td>
                <td class="dataTableContent text-center"><?php echo $products->fields['products_quantity_order_min']; ?>&nbsp;</td>
                
            <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_BASE_COST == 'Show') { ?>
                <td class="dataTableContent text-right"><?php echo $currencies->format($products->fields['product_base_cost']); ?>&nbsp;</td>
                <?php } ?>
            <?php if (TWI_REPORTS_SHOW_PRODUCT_TIER1 == 'Show') { ?>
                <td class="dataTableContent text-right"><?php echo $currencies->format($products->fields['product_p_tier1']); ?>&nbsp;</td>
                <?php } ?>
            <?php if (TWI_REPORTS_SHOW_PRODUCT_TIER6 == 'Show') { ?>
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
<?php } $products->MoveNext(); } ?>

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
                <td class="dataTableHeadingContent text-right" colspan="<?php echo $colSpan ?>"><?php echo $currencies->format($total); ?></td>

                <?php if ($currencies->format($profit) < $currencies->format(0) ) {?>
                <td class="dataTableHeadingContent text-right boldRavenFont" colspan="<?php echo $colSpan ?>"><span class="TAP_alert"><?php echo $currencies->format($profit); ?></span></td>
                <?php } else { ?>
                <td class="dataTableHeadingContent text-right boldRavenFont" colspan="<?php echo $colSpan ?>"><span class="TAP_green"><?php echo $currencies->format($profit); ?></span></td>
                <?php } ?>
        </tr> 
<?php // echo 'here after - '.$colSpan; ?>

</table></td></tr>
        <?php if (is_object($products_split)) { ?>          
        <tr>
            <td colspan="3">
                <div class"display_count_links">
                <span class="smallText" valign="top"><?php echo $products_split->display_count($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $get_page, TEXT_DISPLAY_NUMBER_OF_PRODUCTS); ?> </span>
                <span class="smallText waffles text-right"><?php echo $products_split->display_links($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, MAX_DISPLAY_PAGE_LINKS, $get_page, "sort=$sort&dir=$dir&cat=$cat"); ?> </span>
                </div>
            </td>
        </tr>
        <?php } ?>                   
        </table></td>
        </tr>
        </table></td>
        <!-- body_text_eof //-->
        </tr>
        </table>
<div class="twi_alert"> <a href="#thetop">back to top</a> </div>
<a name="thebottom"></a>
        <!-- body_eof //-->

        <!-- footer //-->
        <?php require(DIR_WS_INCLUDES . 'footer.php'); ?>
        <!-- footer_eof //-->
    </body>
</html>
<?php
require(DIR_WS_INCLUDES . 'application_bottom.php');

// EOF