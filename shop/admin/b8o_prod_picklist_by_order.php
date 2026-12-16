<?php
/* 
 * Twitch Product Pick List by Order
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 * Base8_Obsidian for ZC-2.0.1
 * This pickList can be used as a part of a paperless picking/packing of products and orders
 * It could also be used to generate a packing slip or packing list to print and include with the order
 * print to pdf/file or print
*/

// We shall load the heading to show the menu item does work.
require('includes/application_top.php');
require(DIR_WS_CLASSES . 'currencies.php');
?>
<?php 
// prepare pass data parameters for Raven Image Switch (not currently in use on prodiuct pickList)
$cat = zen_db_prepare_input($_GET['cat'] ?? '');
$dir = zen_db_prepare_input($_GET['dir'] ?? '');
$sort = zen_db_prepare_input($_GET['sort'] ?? '');
$status = zen_db_prepare_input($_GET['status'] ?? '');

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
<style type="text/css">
/* bof Twitch stylish on/off CSS div switch - replacement for classic form checkbox */
*,*:after,*:before {
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  padding: 0;
  margin: 0;
}

.switch {
  margin: .5em auto; /* line height here 50px default */
  position: relative;
}

.switch label {
  width: 100%;
  height: 100%;
  position: relative;
  display: block;
}

.switch input {
  top: 0; 
  right: 0; 
  bottom: 0; 
  left: 0;
  opacity: 0;
  z-index: 100;
  position: absolute;
  width: 100%;
  height: 100%;
  cursor: pointer;
}

/* DEMO 3 */

.switch.demo3 {
  width: 180px;
  height: 50px;
}

.switch.demo3 label {
  display: block;
  width: 100%;
  height: 100%;
  background: #a5a39d;
  border-radius: 40px;
  box-shadow:
      inset 0 3px 8px 1px rgba(0,0,0,0.2),
      0 1px 0 rgba(255,255,255,0.5);
}

.switch.demo3 label:after {
  content: "";
  position: absolute;
  z-index: -1;
  top: -8px; right: -8px; bottom: -8px; left: -8px;
  border-radius: inherit;
  background: #ababab;
  background: -moz-linear-gradient(#f2f2f2, #ababab);
  background: -ms-linear-gradient(#f2f2f2, #ababab);
  background: -o-linear-gradient(#f2f2f2, #ababab);
  background: -webkit-gradient(linear, 0 0, 0 100%, from(#f2f2f2), to(#ababab));
  background: -webkit-linear-gradient(#f2f2f2, #ababab);
  background: linear-gradient(#f2f2f2, #ababab);
  box-shadow: 0 0 10px rgba(0,0,0,0.3),
        0 1px 1px rgba(0,0,0,0.25);
}

.switch.demo3 label:before {
  content: "";
  position: absolute;
  z-index: -1;
  top: -18px; right: -18px; bottom: -18px; left: -18px;
  border-radius: inherit;
  background: #eee;
  background: -moz-linear-gradient(#e5e7e6, #eee);
  background: -ms-linear-gradient(#e5e7e6, #eee);
  background: -o-linear-gradient(#e5e7e6, #eee);
  background: -webkit-gradient(linear, 0 0, 0 100%, from(#e5e7e6), to(#eee));
  background: -webkit-linear-gradient(#e5e7e6, #eee);
  background: linear-gradient(#e5e7e6, #eee);
  box-shadow:
      0 1px 0 rgba(255,255,255,0.5);
  -webkit-filter: blur(1px);
  -moz-filter: blur(1px);
  -ms-filter: blur(1px);
  -o-filter: blur(1px);
  filter: blur(1px);
}

.switch.demo3 label i {
  display: block;
  height: 100%;
  width: 60%;
  border-radius: inherit;
  background: silver;
  position: absolute;
  z-index: 2;
  right: 40%;
  top: 0;
  background: #b2ac9e;
  background: -moz-linear-gradient(#f7f2f6, #b2ac9e);
  background: -ms-linear-gradient(#f7f2f6, #b2ac9e);
  background: -o-linear-gradient(#f7f2f6, #b2ac9e);
  background: -webkit-gradient(linear, 0 0, 0 100%, from(#f7f2f6), to(#b2ac9e));
  background: -webkit-linear-gradient(#f7f2f6, #b2ac9e);
  background: linear-gradient(#f7f2f6, #b2ac9e);
  box-shadow:
      inset 0 1px 0 white,
      0 0 8px rgba(0,0,0,0.3),
      0 5px 5px rgba(0,0,0,0.2);
}

.switch.demo3 label i:after {
  content: "";
  position: absolute;
  left: 15%;
  top: 25%;
  width: 70%;
  height: 50%;
  background: #d2cbc3;
  background: -moz-linear-gradient(#cbc7bc, #d2cbc3);
  background: -ms-linear-gradient(#cbc7bc, #d2cbc3);
  background: -o-linear-gradient(#cbc7bc, #d2cbc3);
  background: -webkit-gradient(linear, 0 0, 0 100%, from(#cbc7bc), to(#d2cbc3));
  background: -webkit-linear-gradient(#cbc7bc, #d2cbc3);
  background: linear-gradient(#cbc7bc, #d2cbc3);
  border-radius: inherit;
}

.switch.demo3 label i:before {
  content: "no";
  text-transform: uppercase;
  font-style: normal;
  font-weight: bold;
  color: rgba(0,0,0,0.4);
  text-shadow: 0 1px 0 #bcb8ae, 0 -1px 0 #97958e;
  font-family: Helvetica, Arial, sans-serif;
  font-size: 24px;
  position: absolute;
  top: 50%;
  margin-top: -12px;
  right: -50%;
}

.switch.demo3 input:checked ~ label {
  background: #9abb82;
}

.switch.demo3 input:checked ~ label i {
  right: -1%;
}

.switch.demo3 input:checked ~ label i:before {
  content: "yes";
  right: 115%;
  color: #82a06a;
  text-shadow: 
    0 1px 0 #afcb9b,
    0 -1px 0 #6b8659;
}
/* eof Twitch stylish on/off CSS div switch - replacement for classic form checkbox */

/* bof Twitch make checkbox larger */
input[type=checkbox] {
  transform: scale(1.5);
}
/* eof Twitch make checkbox larger */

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
        <!-- add page reset button -->
        <?php // echo '<div class="" style="display: block; margin: 0 auto; text-align: center;">
        // <a href="' . zen_href_link(FILENAME_PROD_PICKLIST_ORDER_REPORT).'" class="btn btn-primary center noprint" role="button">'.'Reset Report'.'</a>&nbsp;</div>'; ?>
        <!-- body //-->

<!-- a_blank page title -->
<?php // echo '<span class="">'.PAGE_TITLE_A_BLANK_REPORT.'</span><br/>'; ?>

<!-- set defines -->
<?php // define ('DIR_WS_CATALOG_IMAGES', '/images/'); ?> 
<?php // define ('THE_HEADING_TITLE', 'Twitch - Product - pickList by - Order'); ?>
<!-- set title -->
<?php echo '<span class="BlackRaven heading">'.THE_PICKLIST_HEADING_TITLE.'</span><br/>'; ?>

<!-- paste after this line -->



<tr><td>
<?php
/* bof Raven Image Switch */ ?>
<div class="row noprint">
<?php
  if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show') {
  if ($_SESSION['raven_on_off_switch'] == 0) { 
  
    // Twitch this returns to base category -     echo '<a href="' . zen_href_link(FILENAME_CATEGORIES, 'set_on_or_off=1' . (isset($_GET['cID']) ? '&cID=' . (int)$_GET['cID'] : '') . '&cPath=' . $cPath . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '')) . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', IMAGE_ICON_STATUS_OFF) . '</a>&nbsp;&nbsp;';
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_PROD_PICKLIST_ORDER_REPORT, 'set_on_or_off=1' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'cross.gif', CLICK_TO_HIDE_IMG);
    echo '&nbsp; <strong>hide</strong> images &nbsp;';
    echo '</a>';

  } else {

    // Twitch this returns to base category -     echo '<a href="' . zen_href_link(FILENAME_CATEGORIES, 'set_on_or_off=0' . (isset($_GET['cID']) ? '&cID=' . (int)$_GET['cID'] : '') . '&cPath=' . $cPath . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '')) . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', IMAGE_ICON_STATUS_ON) . '</a>&nbsp;&nbsp;';
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_PROD_PICKLIST_ORDER_REPORT, 'set_on_or_off=0' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'tick.gif', CLICK_TO_SHOW_IMG);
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
    echo '<a class="BlackRaven waffles" href="' . zen_href_link(FILENAME_PROD_PICKLIST_ORDER_REPORT, 'set_pcompress=1' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'preview.gif', CLICK_FOR_SCREENVIEW);
    echo '&nbsp; <strong>Screen</strong> View &nbsp;';
    echo '</a>';
  } else {
    echo '<a class="BlackRaven waffles"  href="' . zen_href_link(FILENAME_PROD_PICKLIST_ORDER_REPORT, 'set_pcompress=0' . '&cPath=' . $cPath . zen_get_all_get_params('page') . '&sort='. $sort .'&dir='. $dir .'&cat='. $cat .'&status='. $status) . '">' . zen_image(DIR_WS_ICONS . 'file_download.gif', CLICK_FOR_PRINTVIEW);
    echo '&nbsp; <strong>Print</strong> View &nbsp;';
    echo '</a>';
  }
?>
</div>
<?php /* eof Print Compress Switch */ ?>

</td></tr>

<!-- body //-->
<?php /* bof Twitch Product Pick List by Order */ ?>
<div class="BlackRaven"><br><br>
<!-- // Raven setup keys Status [2] Processing -->
Product pick list based on Orders with Status [1] Pending sorted by Order ID DESC (newest first) - Highlight CSA Orders <br>
Optimized for use on mobile devices.
<a class="btn btn-info ml-3 waffles noprint" href="javascript:window.print();" role="button" title="<?php echo PRINTBUTTON_TEXT; ?>"><?php echo TEXT_BUTTON_REPORT_PRINT; ?></a>
<br><br>
        <!-- add page reset button -->
        <?php echo '<div class="" style="display: block; margin: 0 auto; text-align: left;">
        <a href="' . zen_href_link(FILENAME_PROD_PICKLIST_ORDER_REPORT).'" class="btn btn-primary center noprint" role="button">'.'Reset Report'.'</a>&nbsp;</div>'; ?>
<br>


</div>
<?php (($_SESSION['print_compress_switch'] == 0) ? $pcompress = 'table' : $pcompress = ''); ?>
<table id="twiOrdersPro" width="100%" class="<?php echo $pcompress; ?> mt-3"> <!-- // Raven setup keys - finish class="table mt-3" -->

<?php 
// Look for orders with Status 2 'Processing'
    $find_o_status = "SELECT *
                           FROM " . TABLE_ORDERS . "
                           WHERE orders_status = 1
                           ORDER BY orders_id DESC
                           ";
                           
// Twitch maintain this order to keep loop operating correctly
    $o_status_query_numrows='';    
    $products_split = new splitPageResults($_GET['page'], MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $find_o_status, $o_status_query_numrows);

    $rows = 0;
    $find_o_status_array = $db->Execute($find_o_status);
 // $products = $db->Execute($products_query_raw);
 ?>

<tr>
    <td class="smallText" valign="top"><?php echo $products_split->display_count($o_status_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $_GET['page'], TEXT_DISPLAY_NUMBER_OF_ORDERS); ?></td>
    <td class="smallText" colspan="6" align="right"><?php echo $products_split->display_links($o_status_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, MAX_DISPLAY_PAGE_LINKS, $_GET['page']); ?>&nbsp;</td>
</tr>

<!-- body_text //-->

<?php // all products by name and quantity display ?>


  


<script> /* Twitch Show/Hide Uniquely Identified Table Rows - script must remain within the search loop */
$(document).ready(function(){
    $(".toggler").click(function(e){
        e.preventDefault();
        $('.cat'+$(this).attr('data-prod-cat')).toggle();
    });
});
</script>

<?php
  if (isset($_GET['page']) && ($_GET['page'] > 1)) $rows = $_GET['page'] * MAX_DISPLAY_SEARCH_RESULTS_REPORTS - MAX_DISPLAY_SEARCH_RESULTS_REPORTS;
 
$twiCount = 0; // counter for CLEAR button - unique restart counter on each page load
 
  while (!$find_o_status_array->EOF) {
    $rows++;

    if (strlen($rows) < 2) {
      $rows = '0' . $rows;
    }
?>

<tr class="DarkBack thebottomLine">

    <td class="BlackRaven heading"><?php echo 'Pick(ed)'; // Picked ?></td>
    <td>
      <div class="BlackRaven heading">Order 
      <?php echo $find_o_status_array->fields['orders_id'] ?>
      </div>
      <div class="BlackRaven">
      <?php 
      $theDate = $find_o_status_array->fields['date_purchased'];
      $datePurchased = zen_date_long($theDate); // use Zen date formatting function
      echo $datePurchased;
      ?>
      </div>
      <div class="twi_opProducts_orderTotal"> Total: <?php echo '&nbsp;' . '$' . number_format($find_o_status_array->fields['order_total'],2); ?></div>
    </td>
          <td class="dataTableHeadingContent downEh"><?php echo 'Product Name | Attribute Details'; ?></td>
        <?php if (WS_PRO_MASTER_SWI == 'ON') { ?>
              <td class="dataTableHeadingContent downEh"><?= TABLE_HEADING_WS_RT_GROUP; ?></td>
        <?php } ?>
          <td class="dataTableHeadingContent downEh"><?php echo 'Qty'; ?></td>
          <td class="dataTableHeadingContent downEh"><?php echo 'Packed'; ?></td>
          <td class="dataTableHeadingContent downEh"><?php echo 'Shipping Location'; ?></td>
</tr>
<?php 

// bof Twitch products lookup block
 // Find products in each order //sum(op.products_quantity) as products_ordered, 
    $ordered_products_query_raw = "SELECT o.orders_id, o.shipping_method, op.orders_id, pd.products_name, op.products_id, op.products_quantity, op.products_model, op.products_model_spoon, op.final_price, p.products_image, op.orders_products_id, opa.orders_products_id, opa.products_options_values, opa.products_options, p.product_ws_rt_switch
                            FROM ".TABLE_ORDERS." o
                            LEFT JOIN ".TABLE_ORDERS_PRODUCTS." op
                            ON (op.orders_id = o.orders_id)
                            LEFT JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd
                            ON (op.products_id = pd.products_id )
                            LEFT JOIN " . TABLE_PRODUCTS . " p
                                ON (op.products_id = p.products_id )
                            LEFT JOIN " . TABLE_ORDERS_PRODUCTS_ATTRIBUTES . " opa
                                ON (op.orders_products_id = opa.orders_products_id)
                            WHERE pd.language_id = '" . $_SESSION['languages_id']. "'
                            AND op.orders_id = '" . $find_o_status_array->fields['orders_id'] . "'
                            
                            ORDER BY op.orders_products_id ASC
                            ";
                            
    $find_products = $db->Execute($ordered_products_query_raw);

//echo $find_products->fields ['products_id'];

//print_r ($find_products);                            
// Twitch this is the products ordered loop



if ($find_products !=''){
  foreach($find_products as $k) {
$twiCount++; // Twitch Counter in action - this numerically separates the clear buttons - makes them unique
?>  

<tr class="cat<?php echo $twiCount; ?> largeRavenFont" style="display:table-row">
<?php // Column 1 ?>
<td class="dataTableContent"><button class="toggler btn btn-dark" data-prod-cat="<?php echo $twiCount; ?>">Soft Clear Product <?php echo $twiCount; ?></button></td>


<?php // Column 2 ?>
<td class="twi_ooProducts dataTableContent">
<?php if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_REPORT_IMAGES == 'Show' && $_SESSION['raven_on_off_switch'] == 0) {
    $products_image_name = $find_products->fields['products_image']; // pass to the zen_image function 

    if ($products_image_name != '') {
        echo zen_image(DIR_WS_CATALOG_IMAGES . $products_image_name, 100,100) . '&nbsp';
    } else {
        echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, 100,100) . '&nbsp';
    }
    echo '<br/>';
}
?>
</td>

<?php // Column 3 ?>
<td class="twi_ooProducts dataTableContent">
<?php 
if ($find_products->fields['products_model_spoon'] == 'CSA') {
echo '<strong class="redalert">CSA ORDERED</strong> - ' . '<strong>' . $find_products->fields['products_name'] . '</strong>&nbsp;';
} else {
echo '<strong>' . $find_products->fields['products_name'] .'</strong>&nbsp;'; 
}

?>
<?php 
if ($find_products->fields['products_options'] != '') { echo $find_products->fields['products_options'] .' - '. $find_products->fields['products_options_values']; }?>
</td>
<?php // Column 4 ?>
            <?php if (WS_PRO_MASTER_SWI == 'ON') { // product level ?>
            <td>
            <?php echo zen_display_grey_owl_short($find_products->fields['product_ws_rt_switch']); ?>
            </td>
            <?php } ?>
            
<?php // Column 5 ?>
<td class="twi_opProducts_quantity">
<?php echo $find_products->fields['products_quantity']; ?>
</td>

<?php // Column 6 ?>
<td class="twi_ooProducts dataTableContent">
<!-- Twitch alternate checkbox classic style   -->
<!-- <input type="checkbox" name="<?php //echo 'twi_noform_checkbox' ?> " value="<?php //echo 'twi_no_form_checkbox' ?>"><span class="packedBox"></span> -->

<!-- unchecked -->
<div class="switch demo3">
  <input type="checkbox">
  <label><i></i>
  </label>
</div>

<!-- checked
<div class="switch demo3">
  <input type="checkbox" checked>
  <label><i></i>
  </label>
</div>
-->
<!-- Twitch alternate checkbox classic style -->
</td>

<?php // Column 7 ?>
<td class="twi_ooProducts dataTableContent">
<?php echo $find_products->fields['shipping_method']; ?>
</td>

</tr>
<?php
  }
} 
// eof Twitch products lookup block
?>

<?php
    $find_o_status_array->MoveNext();
  }
?>

<tr>
    <td class="smallText" valign="top"><?php echo $products_split->display_count($o_status_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, $_GET['page'], TEXT_DISPLAY_NUMBER_OF_ORDERS); ?></td>
    <td class="smallText" colspan="6" align="right"><?php echo $products_split->display_links($o_status_query_numrows, MAX_DISPLAY_SEARCH_RESULTS_REPORTS, MAX_DISPLAY_PAGE_LINKS, $_GET['page']); ?>&nbsp;</td>
</tr>

<!-- body_text_eof //-->
</table>
<!-- body_eof //-->





<!-- paste before this line -->
        <!-- body_text_eof //-->

            
<div class="twi_alert"> <a href="#thetop">back to top</a> </div>
<a name="thebottom"></a>
        <!-- top_eof //-->

        <!-- footer //-->
        <?php echo '<div class="noprint"> Raven - disabled footer for click control - the space below is intentional for finshed reports'.'<br><br/><br><br/><br><br/><br><br/><br><br/> </div>';?>
        <?php // require(DIR_WS_INCLUDES . 'footer.php'); ?>
        <!-- footer_eof //-->
    </body>
</html>
<?php
require(DIR_WS_INCLUDES . 'application_bottom.php');

// EOF