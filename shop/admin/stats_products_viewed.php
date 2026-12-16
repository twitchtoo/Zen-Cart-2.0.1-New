<?php
/**
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: neekfenwick 2023 Dec 09 Modified in v2.0.0-alpha1 $
 * Base8_Obsidian for ZC-2.0.1
 */

require 'includes/application_top.php';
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

/* $products_filter = (isset($_GET['products_filter']) ? $_GET['products_filter'] : (isset($products_filter) ? $products_filter : ''));
$products_filter = str_replace(' ', ',', $products_filter);
$products_filter = str_replace(',,', ',', $products_filter);
$products_filter_name_model = (isset($_GET['products_filter_name_model']) ? $_GET['products_filter_name_model'] : (isset($products_filter_name_model) ? $products_filter_name_model : ''));
*/

if (!function_exists('makeUnixTimestampFromDate')) {
    function makeUnixTimestampFromDate($input, $format)
    {
        if (strtolower($format) == 'mm/dd/yyyy') {
            // Use US date format (m/d/Y)
            return mktime(0, 0, 0, (int)substr($input, 0, 2), (int)substr($input, 3, 2), (int)substr($input, 6, 4));
        }
        if (strtolower($format) == 'dd/mm/yyyy') {
            // Use UK date format (d/m/Y)
            return mktime(0, 0, 0, (int)substr($input, 3, 2), (int)substr($input, 0, 2), (int)substr($input, 6, 4));
        }
        if (strtolower($format) == 'dd.mm.yyyy') {
            // Use CZ, SK date format (d/m/Y)
            return mktime(0, 0, 0, (int)substr($input, 3, 2), (int)substr($input, 0, 2), (int)substr($input, 6, 4));
        }
    }
}



$startdate = zen_db_input($_REQUEST['start_date'] ?? date('Y') . '-01-01');
$enddate = zen_db_input($_REQUEST['end_date'] ?? date('Y-m-d'));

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
$sort = $sort == '' ? 'total_views' : $sort;

$dir_products_id = $dir_products_name = $dir_product_base_cost = $dir_products_price = $dir_product_p_tier1 = $dir_product_p_tier6 = $dir_products_quantity = $dir_products_quantity_order_min = $dir_products_model = $dir_products_image = $dir_total_views = $dir_product_ws_rt_switch = 'DESC';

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
    case('products_quantity_order_min'):
        $dir_products_quantity_order_min = $op_dir;
        break;
    case('products_model'):
        $dir_products_model = $op_dir;
        break;
    case('products_image'):
        $dir_products_image = $op_dir;
        break;
    case('total_views'):
        $dir_total_views = $op_dir;
        break;
    case('product_ws_rt_switch'):
        $dir_product_ws_rt_switch = $op_dir;
        break;
}
// Twitch Sort System Basic ?>

<?php
$sql = "SELECT p.products_id, pd.products_name, sum(v.views) as total_views, l.name as language, p.products_type, pt.type_handler, pt.allow_add_to_cart, p.product_base_cost, p.products_price, p.products_model, p.products_image, p.product_ws_rt_switch
        FROM " . TABLE_PRODUCTS . " p
        LEFT JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd ON p.products_id = pd.products_id
        LEFT JOIN " . TABLE_LANGUAGES . " l ON l.languages_id = pd.language_id
        INNER JOIN " . TABLE_COUNT_PRODUCT_VIEWS . " v ON p.products_id = v.product_id AND v.language_id = l.languages_id
        LEFT JOIN " . TABLE_PRODUCT_TYPES . " pt ON p.products_type = pt.type_id
        WHERE date_viewed BETWEEN CAST(:startdate AS DATE) AND CAST(:enddate AS DATE)
        GROUP BY p.products_id, pd.products_name, language, p.products_type, pt.type_handler, pt.allow_add_to_cart
        ORDER BY " . $sort . " " . $dir;
$sql = $db->bindVars($sql, ':startdate', $startdate, 'string');
$sql = $db->bindVars($sql, ':enddate', $enddate, 'string');

$products_split = new splitPageResults($_GET['page'], MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $sql, $products_query_numrows);
$products = $db->Execute($sql);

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
    echo '<a class="BlackRaven waffles noprint" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'set_b8obsidian=1'.'&sort='.$sort.'&dir='.$dir.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'). '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_FOR_BASE8_VIEW);
    echo CLICK_FOR_BASE8_VIEW;
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles noprint" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'set_b8obsidian=0'.'&sort='.$sort.'&dir='.$dir.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_FOR_STOCK_VIEW);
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
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'set_on_or_off=1'.'&sort='.$sort.'&dir='.$dir.'&start_date='.$startdate.'&end_date='.$enddate) . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_TO_HIDE_IMG);
    echo '&nbsp; <strong>hide</strong> images &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'set_on_or_off=0'.'&sort='.$sort.'&dir='.$dir.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_TO_SHOW_IMG);
    echo '&nbsp; <strong>Show</strong> Images &nbsp;';
    echo '</a>';
  } }
?>

<?php /* eof Raven Image Switch */ ?>

<?php /* bof Print Compress Switch */
  if ($_SESSION['print_compress_switch'] == 0) { 
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'set_pcompress=1'.'&sort='.$sort.'&dir='.$dir.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'preview.gif', CLICK_FOR_SCREENVIEW);
    echo '&nbsp; <strong>Screen</strong> View &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'set_pcompress=0'.'&sort='.$sort.'&dir='.$dir.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'file_download.gif', CLICK_FOR_PRINTVIEW);
    echo '&nbsp; <strong>Print</strong> View &nbsp;';
    echo '</a>';
  }
?>

<?php /* eof Print Compress Switch */ ?>

<?php echo '<a href="' . zen_href_link(FILENAME_BASE8_OTHER_MODULES, 'gID=' . '58').'" class="btn btn-primary noprint" role="button">'.'Settings'.'</a>&nbsp;'; ?>
&nbsp;&nbsp;|&nbsp;&nbsp;
<?php echo '<a href="' . zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED).'" class="btn btn-primary noprint" role="button">'.'Reset Report'.'</a>&nbsp;'; ?>
<a class="btn btn-info ml-3 noprint" href="javascript:window.print();" role="button" title="<?php echo PRINTBUTTON_TEXT; ?>"><?php echo TEXT_BUTTON_REPORT_PRINT; ?></a>
<br><br>
</div>

  
      <!-- body //-->

        <div class="row">
            <?php echo zen_draw_form('date_range', FILENAME_STATS_PRODUCTS_VIEWED, '', 'post', 'class="form-horizontal"'); ?>

            <div class="form-group">
                <?php echo zen_draw_label(TEXT_REPORT_START_DATE, 'start_date', 'class="col-sm-3 control-label BlackRaven"'); ?>
                <div class="col-sm-4 col-md-3">
                    <div class="date input-group" id="datepicker_start_date">
                <span class="input-group-addon datepicker_icon">
                  <?php echo zen_icon('calendar-days', size: 'lg') ?>
                </span>
                        <?php echo zen_draw_input_field('start_date', $startdate, 'class="form-control" id="start_date"'); ?>
                    </div>
                    <span class="BlackRaven">(<?php echo zen_datepicker_format_full(); ?>)</span>
                </div>
            </div>
            <div class="form-group">
                <?php echo zen_draw_label(TEXT_REPORT_END_DATE, 'end_date', 'class="col-sm-3 control-label BlackRaven"'); ?>
                <div class="col-sm-4 col-md-3">
                    <div class="date input-group" id="datepicker_end_date">
                <span class="input-group-addon datepicker_icon">
                  <?php echo zen_icon('calendar-days', size: 'lg') ?>
                </span>
                        <?php echo zen_draw_input_field('end_date', $enddate, 'class="form-control" id="end_date"'); ?>
                    </div>
                    <span class="BlackRaven">(<?php echo zen_datepicker_format_full(); ?>)</span>
                </div>
            </div>


            <div class="col-sm-7 col-md-6 text-right">
                <button type="submit" class="btn btn-primary noprint"><?php echo IMAGE_SUBMIT; ?></button>
            </div>

            <?php echo '</form>'; ?>
        </div>
      </div>
<br>
<?php
//      if ($products_filter > 0 || $products_filter_name_model != '') {
//        if ($products_filter > 0) {
?>
<table id="dataoutput" border="0" width="100%" cellspacing="0" cellpadding="0" class="table table-striped table_twitched">
<tbody>
<tr><td valign="top">
<?php (($_SESSION['print_compress_switch'] == 0) ? $pcompress = 'table' : $pcompress = ''); ?>
      <table border="0" width="100%" cellspacing="0" cellpadding="2" class="<?php echo $pcompress; ?> mt-3"> <!-- // Raven setup keys - finish class="table mt-3" -->
      <tbody>
        <thead>
          <tr class="dataTableHeadingRow fw-bold">
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_id.'&sort=products_id'.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRODUCTS_ID; ?></b></a></th>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_model.'&sort=products_model'.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'); ?>"><b><?php echo TABLE_HEADING_MODEL; ?></b></a></th>

        <?php if (SHOW_TWI_REPORT_IMAGES == 'Show' && $_SESSION['raven_on_off_switch'] == 0) { ?>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_image.'&sort=products_image'.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'); ?>"><b><?php echo TABLE_HEADING_IMAGE; ?></b></a></th>
        <?php } ?>
        
            <th class="dataTableHeadingContent"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_name.'&sort=products_name'.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRODUCTS_NAME; ?></b></th>
            <?php if (WS_PRO_MASTER_SWI == 'ON') { ?>
                  <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'page='.$_GET['page'].'&cat='.$cat.'&dir='.$dir_product_ws_rt_switch.'&sort=product_ws_rt_switch'.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'); ?>"><b><?php echo TABLE_HEADING_WS_RT_GROUP; ?></b></a></th>
            <?php } ?>
            <th class="dataTableHeadingContent text-center"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_total_views.'&sort=total_views'.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'); ?>"><b><?php echo TABLE_HEADING_VIEWED; ?></b></th>

        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_BASE_COST == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_base_cost.'&sort=product_base_cost'.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'); ?>"><b><?php echo TABLE_HEADING_BASE_COST; ?></b></a></th>
        <?php } ?>
        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER1 == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_p_tier1.'&sort=product_p_tier1'.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'); ?>"><b><?php echo CPL_TEXT_P_TIER1; ?></b></a></th>
        <?php } ?>
        <?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_REPORTS_SHOW_PRODUCT_TIER6 == 'Show') { ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_product_p_tier6.'&sort=product_p_tier6'.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'); ?>"><b><?php echo CPL_TEXT_P_TIER6; ?></b></a></th>
        <?php } ?>
            <th class="dataTableHeadingContent text-right"><a href="<?php echo zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'page='.$get_page.'&cat='.$cat.'&dir='.$dir_products_price.'&sort=products_price'.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL'); ?>"><b><?php echo TABLE_HEADING_PRICE; ?></b></a></th>

          </tr>
          </thead>
            <tbody>
            <?php
            foreach ($products as $product) {
                $cPath = zen_get_product_path($product['products_id']);
            $product_type = zen_get_products_type($product['products_id']);
                $type_handler = $product['type_handler'] . '.php';
                ?>



<tr class="dataTableRow" onmouseover="rowOverEffect(this)" onmouseout="rowOutEffect(this)" onclick="document.location.href = '<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product['products_type'] . '&cPath=' . $cPath . '&pID=' . $product['products_id'] . '&action=new_product'); ?>'">

              <td class="dataTableContent text-center"><?php echo $product['products_id']; ?></td>
              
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
              <td class="dataTableContent"><?php echo $product['products_name']; ?></td>
            <?php if (WS_PRO_MASTER_SWI == 'ON') { // product level ?>
                <td class="dataTableContent text-center">
                <?php echo zen_display_grey_owl_short($product['product_ws_rt_switch'] ?? 'Not Found'); ?>
                </td>
            <?php } ?>
              <td class="dataTableContent text-center boldRavenFont"><strong><?php echo $product['total_views']; ?></strong></td>
                    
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
//       } // $products_filter > 0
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
    <!-- script for datepicker -->
    <script>
        $(function () {
            $('input[name="start_date"]').datepicker({
                maxDate: 0
            });
            $('input[name="end_date"]').datepicker({
                maxDate: 0
            });
        })
    </script>
    </body>
</html>
<?php
require(DIR_WS_INCLUDES . 'application_bottom.php');

// EOF



} else { // stock



if (!function_exists('makeUnixTimestampFromDate')) {
    function makeUnixTimestampFromDate($input, $format)
    {
        if (strtolower($format) == 'mm/dd/yyyy') {
            // Use US date format (m/d/Y)
            return mktime(0, 0, 0, (int)substr($input, 0, 2), (int)substr($input, 3, 2), (int)substr($input, 6, 4));
        }
        if (strtolower($format) == 'dd/mm/yyyy') {
            // Use UK date format (d/m/Y)
            return mktime(0, 0, 0, (int)substr($input, 3, 2), (int)substr($input, 0, 2), (int)substr($input, 6, 4));
        }
        if (strtolower($format) == 'dd.mm.yyyy') {
            // Use CZ, SK date format (d/m/Y)
            return mktime(0, 0, 0, (int)substr($input, 3, 2), (int)substr($input, 0, 2), (int)substr($input, 6, 4));
        }
    }
}

$startdate = zen_db_input($_REQUEST['start_date'] ?? date('Y') . '-01-01');
$enddate = zen_db_input($_REQUEST['end_date'] ?? date('Y-m-d'));

$sql = "SELECT p.products_id, pd.products_name, sum(v.views) as total_views, l.name as language, p.products_type, pt.type_handler, pt.allow_add_to_cart
        FROM " . TABLE_PRODUCTS . " p
        LEFT JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd ON p.products_id = pd.products_id
        LEFT JOIN " . TABLE_LANGUAGES . " l ON l.languages_id = pd.language_id
        INNER JOIN " . TABLE_COUNT_PRODUCT_VIEWS . " v ON p.products_id = v.product_id AND v.language_id = l.languages_id
        LEFT JOIN " . TABLE_PRODUCT_TYPES . " pt ON p.products_type = pt.type_id
        WHERE date_viewed BETWEEN CAST(:startdate AS DATE) AND CAST(:enddate AS DATE)
        GROUP BY p.products_id, pd.products_name, language, p.products_type, pt.type_handler, pt.allow_add_to_cart
        ORDER BY total_views DESC";
$sql = $db->bindVars($sql, ':startdate', $startdate, 'string');
$sql = $db->bindVars($sql, ':enddate', $enddate, 'string');

$products_split = new splitPageResults($_GET['page'], MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $sql, $products_query_numrows);
$products = $db->Execute($sql);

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
        <!-- body //-->
        <h1 class="pageHeading"><?php echo HEADING_TITLE; ?></h1>

<?php /* bof The Obsidian Switch */
if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show') {
  if ($_SESSION['The_Obsidian_Switch'] == 0) { 
    echo '<a class="BlackRaven waffles noprint" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'set_b8obsidian=1'.'&sort='.$sort.'&dir='.$dir.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_FOR_BASE8_VIEW);
    echo CLICK_FOR_BASE8_VIEW;
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles noprint" href="' . zen_href_link(FILENAME_STATS_PRODUCTS_VIEWED, 'set_b8obsidian=0'.'&sort='.$sort.'&dir='.$dir.'&start_date='.$startdate.'&end_date='.$enddate, 'SSL') . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_FOR_STOCK_VIEW);
    echo CLICK_FOR_STOCK_VIEW;
    echo '</a>';
  }
}
/* eof The Obsidian Switch */ ?>

        <div class="row">
            <?php echo zen_draw_form('date_range', FILENAME_STATS_PRODUCTS_VIEWED, '', 'post', 'class="form-horizontal"'); ?>

            <div class="form-group">
                <?php echo zen_draw_label(TEXT_REPORT_START_DATE, 'start_date', 'class="col-sm-3 control-label"'); ?>
                <div class="col-sm-4 col-md-3">
                    <div class="date input-group" id="datepicker_start_date">
                <span class="input-group-addon datepicker_icon">
                  <?php echo zen_icon('calendar-days', size: 'lg') ?>
                </span>
                        <?php echo zen_draw_input_field('start_date', $startdate, 'class="form-control" id="start_date"'); ?>
                    </div>
                    <span class="help-block errorText">(<?php echo zen_datepicker_format_full(); ?>)</span>
                </div>
            </div>
            <div class="form-group">
                <?php echo zen_draw_label(TEXT_REPORT_END_DATE, 'end_date', 'class="col-sm-3 control-label"'); ?>
                <div class="col-sm-4 col-md-3">
                    <div class="date input-group" id="datepicker_end_date">
                <span class="input-group-addon datepicker_icon">
                  <?php echo zen_icon('calendar-days', size: 'lg') ?>
                </span>
                        <?php echo zen_draw_input_field('end_date', $enddate, 'class="form-control" id="end_date"'); ?>
                    </div>
                    <span class="help-block errorText">(<?php echo zen_datepicker_format_full(); ?>)</span>
                </div>
            </div>


            <div class="col-sm-7 col-md-6 text-right">
                <button type="submit" class="btn btn-primary"><?php echo IMAGE_SUBMIT; ?></button>
            </div>

            <?php echo '</form>'; ?>
        </div>
<br>

        <table class="table table-hover">
            <thead>
            <tr class="dataTableHeadingRow">
                <th class="dataTableHeadingContent right"><?php echo TABLE_HEADING_PRODUCTS_ID; ?></th>
                <th class="dataTableHeadingContent"><?php echo TABLE_HEADING_PRODUCTS_NAME; ?></th>
                <th class="dataTableHeadingContent text-center"><?php echo TABLE_HEADING_VIEWED; ?></th>
            </tr>
            </thead>
            <tbody>
            <?php
            foreach ($products as $product) {
                $cPath = zen_get_product_path($product['products_id']);
                $type_handler = $product['type_handler'] . '.php';
                ?>
                <tr class="dataTableRow"
                    onclick="document.location.href = '<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product['products_type'] . '&cPath=' . $cPath . '&pID=' . $product['products_id'] . '&action=new_product'); ?>'">
                    <td class="dataTableContent text-right"><?php echo $product['products_id']; ?></td>
                    <td class="dataTableContent">
                        <a href="<?php echo zen_href_link(FILENAME_PRODUCT, '&product_type=' . $product['products_type'] . '&cPath=' . $cPath . '&pID=' . $product['products_id'] . '&action=new_product'); ?>"><?php echo $product['products_name']; ?></a>
                        (<?php echo $product['language']; ?>)
                    </td>
                    <td class="dataTableContent text-center"><?php echo $product['total_views']; ?></td>
                </tr>
                <?php
            }
            ?>
            </tbody>
        </table>
        <table class="table">
            <tr>
                <td><?php echo $products_split->display_count($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $_GET['page'], TEXT_DISPLAY_NUMBER_OF_PRODUCTS); ?></td>
                <td class="text-right"><?php echo $products_split->display_links($products_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, MAX_DISPLAY_PAGE_LINKS, $_GET['page'], 'start_date=' . $startdate . '&end_date=' . $enddate); ?></td>
            </tr>
        </table>
        <!-- body_text_eof //-->
        <!-- body_eof //-->
    </div>
    <!-- footer //-->
    <?php require(DIR_WS_INCLUDES . 'footer.php'); ?>
    <!-- footer_eof //-->
    <!-- script for datepicker -->
    <script>
        $(function () {
            $('input[name="start_date"]').datepicker({
                maxDate: 0
            });
            $('input[name="end_date"]').datepicker({
                maxDate: 0
            });
        })
    </script>
    </body>
    </html>
<?php require(DIR_WS_INCLUDES . 'application_bottom.php');
}