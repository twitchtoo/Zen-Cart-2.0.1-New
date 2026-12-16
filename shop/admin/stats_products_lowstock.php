<?php
/*
 * $Id: stats_products_lowstock.php 1969 2005-09-13 06:57:21Z drbyte $
 * Base8_Obsidian for ZC-2.0.1
 */

// We shall load the heading to show the menu item does work.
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

$dir = $dir == '' ? 'ASC' : $dir;
$op_dir = $dir == 'ASC' ? 'DESC' : 'ASC';
$sort = $sort == '' ? 'products_quantity' : $sort;

$dir_id = $dir_products_name = $dir_product_base_cost = $dir_products_price = $dir_product_p_tier1 = $dir_product_p_tier6 = $dir_products_quantity = $dir_products_quantity_order_min = $dir_products_model = $dir_products_image = $dir_product_ws_rt_switch = 'DESC';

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
<span class="BlackRaven">This report lists low stock products ordered by products_quantity. Click on column title to sort.</span>
<br><br>

<?php /* bof The Obsidian Switch */
  if ($_SESSION['The_Obsidian_Switch'] == 0) {
    echo '<a class="BlackRaven waffles noprint" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'set_b8obsidian=1'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_FOR_BASE8_VIEW);
    echo CLICK_FOR_BASE8_VIEW;
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles noprint"  href="' . zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'set_b8obsidian=0'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_FOR_STOCK_VIEW);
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
    echo '<a class="BlackRaven waffles " href="' . zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'set_on_or_off=1'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_TO_HIDE_IMG);
    echo '&nbsp; <strong>hide</strong> images &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'set_on_or_off=0'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_TO_SHOW_IMG);
    echo '&nbsp; <strong>Show</strong> Images &nbsp;';
    echo '</a>';
  } }
?>

<?php /* eof Raven Image Switch */ ?>

<?php /* bof Print Compress Switch */
  if ($_SESSION['print_compress_switch'] == 0) { 
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'set_pcompress=1'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'preview.gif', CLICK_FOR_SCREENVIEW);
    echo '&nbsp; <strong>Screen</strong> View &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'set_pcompress=0'.'&sort='.$sort.'&dir='.$dir.'&cat='.$cat, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'file_download.gif', CLICK_FOR_PRINTVIEW);
    echo '&nbsp; <strong>Print</strong> View &nbsp;';
    echo '</a>';
  }
?>

<?php /* eof Print Compress Switch */ ?>

<?php echo '<a href="' . zen_href_link(FILENAME_BASE8_OTHER_MODULES, 'gID=' . '58').'" class="btn btn-primary noprint" role="button">'.'Settings'.'</a>&nbsp;'; ?>
&nbsp;&nbsp;|&nbsp;&nbsp;
<?php echo '<a href="' . zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK).'" class="btn btn-primary noprint" role="button">'.'Reset Report'.'</a>&nbsp;'; ?>
<a class="btn btn-info ml-3 noprint" href="javascript:window.print();" role="button" title="<?php echo PRINTBUTTON_TEXT; ?>"><?php echo TEXT_BUTTON_REPORT_PRINT; ?></a>
<br><br>
</div>


      <!-- body //-->

<table id="dataoutput" border="0" width="100%" cellspacing="0" cellpadding="0" class="table table-striped table_twitched">
<tbody>
<tr><td valign="top">
<?php (($_SESSION['print_compress_switch'] == 0) ? $pcompress = 'table' : $pcompress = ''); ?>
      <table border="0" width="100%" cellspacing="0" cellpadding="2" class="<?php echo $pcompress; ?> mt-3"> <!-- // Raven setup keys - finish class="table mt-3" -->
      <tbody>
        <thead>
          <tr class="dataTableHeadingRow fw-bold">
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_id.'&sort=products_id', 'SSL'); ?>"><b><?php echo TABLE_HEADING_NUMBER; ?></b></a></th>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_model.'&sort=products_model', 'SSL'); ?>"><b><?php echo TABLE_HEADING_MODEL; ?></b></a></th>

        <?php if (SHOW_TWI_REPORT_IMAGES == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { ?>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_image.'&sort=products_image', 'SSL'); ?>"><b><?php echo TABLE_HEADING_IMAGE; ?></b></a></th>
        <?php } ?>
        


            <th class="dataTableHeadingContent"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_name.'&sort=products_name', 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRODUCTS_NAME; ?></b></a></th>
            <?php if (WS_PRO_MASTER_SWI == 'ON') { ?>
                  <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_ws_rt_switch.'&sort=product_ws_rt_switch', 'SSL'); ?>"><b><?php echo TABLE_HEADING_WS_RT_GROUP; ?></b></a></th>
            <?php } ?>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_quantity.'&sort=products_quantity', 'SSL'); ?>"><b><?php echo TABLE_HEADING_QUANTITY; ?></b></a></th>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_quantity_order_min.'&sort=products_quantity_order_min', 'SSL');  ?>"><b><?php echo TABLE_HEADING_MINIMUM_QUANTITY; ?></b></a></th>

        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_BASE_COST == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_base_cost.'&sort=product_base_cost', 'SSL'); ?>"><b><?php echo TABLE_HEADING_BASE_COST; ?></b></a></th>
        <?php } ?>
        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER1 == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_p_tier1.'&sort=product_p_tier1', 'SSL'); ?>"><b><?php echo CPL_TEXT_P_TIER1; ?></b></a></th>
        <?php } ?>
        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER6 == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_p_tier6.'&sort=product_p_tier6', 'SSL'); ?>"><b><?php echo CPL_TEXT_P_TIER6; ?></b></a></th>
        <?php } ?>

            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_price.'&sort=products_price', 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRICE; ?></b></a></th>
          </tr>
        </thead>

<?php
        $products_query_raw = "SELECT p.products_id, products_quantity, pd.products_name, p.products_model, p.products_image, p.product_base_cost, p.products_price, p.product_p_tier1, p.product_p_tier6, p.products_type, p.products_quantity_order_min, p.product_ws_rt_switch
                               FROM " . TABLE_PRODUCTS . " p,
                                    " . TABLE_PRODUCTS_DESCRIPTION . " pd
                               WHERE p.products_id = pd.products_id
                               AND pd.language_id = " . (int)$_SESSION['languages_id'] . "
                               ORDER BY " . $sort . " " . $dir;

            $products_split = new splitPageResults($_GET['page'], MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $products_query_raw, $products_query_numrows);
            $products = $db->Execute($products_query_raw);

            foreach ($products as $product) {
// only show low stock on products that can be added to the cart
              if ($zc_products->get_allow_add_to_cart($product['products_id']) == 'Y') {
                $type_handler = $zc_products->get_admin_handler($product['products_type']);
                $cPath = zen_get_product_path($product['products_id']);
?>

<tr class="dataTableRow" onmouseover="rowOverEffect(this)" onmouseout="rowOutEffect(this)" onclick="document.location.href = '<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product['products_type'] . '&cPath=' . $cPath . '&pID=' . $product['products_id'] . '&action=new_product'); ?>'">

        <td class="dataTableContent text-center"><?php echo $products->fields['products_id']; ?>&nbsp;</td>
        <td class="dataTableContent text-center"><?php echo $products->fields['products_model']; ?>&nbsp;</td>


<?php if (SHOW_TWI_REPORT_IMAGES == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { ?>
<td class="dataTableContent text-center"> 
<?php
    $products_image_name = $product['products_image']; // pass to the zen_image function 

    if ($products_image_name != '') {
        echo zen_image(DIR_WS_CATALOG_IMAGES . $products_image_name, 100,100) . '&nbsp';
    } else {
        echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, 100,100) . '&nbsp';
    }
    echo '<br/></td>';

}
?>
                <td class="dataTableContent" ><a href="<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product['products_type'] . '&cPath=' . $cPath . '&pID=' . $product['products_id'] . '&action=new_product'); ?>"><?php echo $product['products_name']; ?></a></td>
            <?php if (WS_PRO_MASTER_SWI == 'ON') { // product level ?>
                <td class="dataTableContent text-center">
                <?php echo zen_display_grey_owl_short($product['product_ws_rt_switch'] ?? 'Not Found'); ?>
                </td>
            <?php } ?>
                <td class="dataTableContent text-center"><strong><?php echo $product['products_quantity']; ?></strong>&nbsp;</td>
                <td class="dataTableContent text-center"><?php echo $product['products_quantity_order_min']; ?>&nbsp;</td>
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
<?php } } ?>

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

} else { // stock
?>

<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
  <head>
      <?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
  </head>
  <body>
    <!-- header //-->
    <?php require(DIR_WS_INCLUDES . 'header.php'); ?>
    <!-- header_eof //-->
    <div class="container-fluid">
      <h1 class="pageHeading"><?php echo HEADING_TITLE; ?></h1>

<?php /* bof The Obsidian Switch */
if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show') {
  if ($_SESSION['The_Obsidian_Switch'] == 0) { 
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'set_b8obsidian=1') . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_FOR_BASE8_VIEW);
    echo CLICK_FOR_BASE8_VIEW;
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_STATS_PRODUCTS_LOWSTOCK, 'set_b8obsidian=0') . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_FOR_STOCK_VIEW);
    echo CLICK_FOR_STOCK_VIEW;
    echo '</a>';
  }
}
/* eof The Obsidian Switch */ ?>

      <!-- body //-->
      <table class="table table-hover">
        <thead>
          <tr class="dataTableHeadingRow">
            <th class="dataTableHeadingContent right"><?php echo TABLE_HEADING_NUMBER; ?></th>
            <th class="dataTableHeadingContent"><?php echo TABLE_HEADING_PRODUCTS_NAME; ?></th>
            <th class="dataTableHeadingContent text-center"><?php echo TABLE_HEADING_VIEWED; ?></th>
          </tr>
        </thead>
        <tbody>
            <?php
            $products_query_raw = "SELECT p.products_id, pd.products_name, p.products_quantity, p.products_type
                                   FROM " . TABLE_PRODUCTS . " p,
                                        " . TABLE_PRODUCTS_DESCRIPTION . " pd
                                   WHERE p.products_id = pd.products_id
                                   AND pd.language_id = " . (int)$_SESSION['languages_id'] . "
                                   ORDER BY p.products_quantity, pd.products_name";
            $products_split = new splitPageResults($_GET['page'], MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $products_query_raw, $products_query_numrows);
            $products = $db->Execute($products_query_raw);
            foreach ($products as $product) {
// only show low stock on products that can be added to the cart
              if ($zc_products->get_allow_add_to_cart($product['products_id']) == 'Y') {
                $type_handler = $zc_products->get_admin_handler($product['products_type']);
                $cPath = zen_get_product_path($product['products_id']);
                ?>
              <tr class="dataTableRow" onclick="document.location.href = '<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product['products_type'] . '&cPath=' . $cPath . '&pID=' . $product['products_id'] . '&action=new_product'); ?>'">
                <td class="dataTableContent text-right"><?php echo $product['products_id']; ?></td>
                <td class="dataTableContent"><a href="<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product['products_type'] . '&cPath=' . $cPath . '&pID=' . $product['products_id'] . '&action=new_product'); ?>"><?php echo $product['products_name']; ?></a></td>
                <td class="dataTableContent text-center"><?php echo $product['products_quantity']; ?></td>
              </tr>
              <?php
            }
          }
          ?>
        </tbody>
      </table>
      <table class="table">
        <tr>
          <td><?php echo $products_split->display_count($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $_GET['page'], TEXT_DISPLAY_NUMBER_OF_PRODUCTS); ?></td>
          <td class="text-right"><?php echo $products_split->display_links($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, MAX_DISPLAY_PAGE_LINKS, $_GET['page']); ?></td>
        </tr>
      </table>
      <!-- body_text_eof //-->
    </div>
    <!-- body_eof //-->

    <!-- footer //-->
    <?php require(DIR_WS_INCLUDES . 'footer.php'); ?>
    <!-- footer_eof //-->
  </body>
</html>
<?php require(DIR_WS_INCLUDES . 'application_bottom.php'); ?>
<?php } // Base 8 Master ?>
