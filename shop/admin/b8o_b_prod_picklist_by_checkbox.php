<?php
/* 
* Twitch Product Pick List by Order 
* Base8_Obsidian for ZC-2.0.1
* Use the space below to drop in code and test with a live report menu item
*/

// We shall load the heading to show the menu item does work.
require('includes/application_top.php');
require(DIR_WS_CLASSES . 'currencies.php');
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

<!-- a_blank page title -->
<?php echo '<span class="">'.PAGE_TITLE_A_BLANK_REPORT.'</span><br/>'; ?>

<!-- set defines -->
<?php // define ('DIR_WS_CATALOG_IMAGES', '/images/'); ?>
<?php define ('THE_HEADING_TITLE', 'Twitch - Product - pickList by - Checkbox'); ?>
<!-- set title -->
<?php echo '<span class="BlackRaven heading">'.THE_HEADING_TITLE.'</span><br/>'; ?>
<!-- paste after this line -->





<style type="text/css">
/* bof Twitch make checkbox larger */
input[type=checkbox] {
  transform: scale(1.5);
}
/* eof Twitch make checkbox larger */
</style>

<?php
/**
 * Twitch Product Pick List by Checkbox - Matchbox Origin - 1.55f May 13.2020
 */



/* bof Twitch Product Pick List by Checkbox  */ ?>
        
        
<div>
<!-- // Raven setup keys Status [2] Processing -->
This is a Product pick list based on Orders with Status [1] Pending sorted by Order ID DESC (newest first) - Highlight CSA Orders <br><br>
</div>
<table id="twiOrdersPro" width="100%">
<?php /* eof Twitch Product Pick List by Order  */ ?>


<?php 
// Look for orders with Status 2 'Processing'
// Twitch removed seearch by order after WHERE clause -  ORDER BY orders_id ASC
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
<?php
  if (isset($_GET['page']) && ($_GET['page'] > 1)) $rows = $_GET['page'] * MAX_DISPLAY_SEARCH_RESULTS_REPORTS - MAX_DISPLAY_SEARCH_RESULTS_REPORTS;
 
  while (!$find_o_status_array->EOF) {
    $rows++;

    if (strlen($rows) < 2) {
      $rows = '0' . $rows;
    }
// Twitch cpath not used -     $cPath = zen_get_product_path($find_o_status_array->fields['orders_id']);
?>
<!-- Twitch Working Hidden            <tr class="dataTableHeadingRow">
                <td class="dataTableHeadingContent"><?php //echo 'Customer Name'; ?></td>
                <td class="dataTableHeadingContent" align="center" colspan="2"><?php //echo TABLE_HEADING_ORDER_TOTAL; ?>&nbsp;</td>
                <td class="dataTableHeadingContent" align="center"><?php //echo TABLE_HEADING_PAYMENT_METHOD; ?>&nbsp;</td>
                <td>&nbsp;</td>
                <td class="dataTableHeadingContent" align="center"><?php //echo TABLE_HEADING_PURCHASED; ?>&nbsp;</td>

            </tr>   -->
<!-- Twitch Working Hidden            <tr class="dataTableRow"> 
              
                <td class="dataTableContent">
                
                <?php // echo $find_o_status_array->fields['customers_name']; ?>
                
                </td>
                <td class="twi_opProducts_orderTotal dataTableContent" align="center" colspan="2"><?php //echo $find_o_status_array->fields['order_total']; ?></td>                
                <td class="dataTableContent" align="center"><?php //echo $find_o_status_array->fields['payment_method']; ?></td>
                <td>&nbsp;</td>
                <td class="dataTableContent" align="center"><?php //echo $find_o_status_array->fields['date_purchased']; ?></td>
              </tr> -->
              
  <td class="pageHeading" align="center"><?php echo zen_draw_separator('pixel_trans.gif', 1, '21'); ?></td>

<tr>
<td>
  <div class="dataTableHeadingContent"> Order 
  <?php echo $find_o_status_array->fields['orders_id'] ?>
  </div>
  <div class="dataTableContent">
  <?php 
  $theDate = $find_o_status_array->fields['date_purchased'];
  $datePurchased = zen_date_long($theDate); // use Zen date formatting function
  echo $datePurchased;
  ?>
  </div>
  <div class="twi_opProducts_orderTotal dataTableContent"> Total: <?php echo '&nbsp;' . '$' . $find_o_status_array->fields['order_total']; ?></div>
</td>

  <td class="dataTableHeadingContent"><?php echo 'Product Name | Attribute Details'; ?></td>
  <td class="dataTableHeadingContent"><?php echo 'Quantity'; ?></td>
  <td class="dataTableHeadingContent"><?php echo 'Packed'; ?></td>
  <td class="dataTableHeadingContent"><?php echo 'Final Price'; ?></td>
  </tr>
  
<?php 
/*
AND (opa.products_options = 'Ripeness' OR opa.products_options = 'Desired Substitution' OR opa.products_options = 'Single Source'  OR opa.products_options = 'Availability' OR opa.products_options = 'if not available substitute with')
                                AND (opa.products_options_values != 'This product may not be available')
*/

// bof Twitch products lookup block
 // Find products in each order //sum(op.products_quantity) as products_ordered, 
    $ordered_products_query_raw = "SELECT op.orders_id, pd.products_name, op.products_id, op.products_quantity, op.products_model, op.products_model_spoon, op.final_price, p.products_image, op.orders_products_id, opa.orders_products_id, opa.products_options_values, opa.products_options
                            FROM ".TABLE_ORDERS_PRODUCTS." op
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
// Lookup the data needed for the pull down
//Twitch did this already for products lets just use it $school_grade_list = $db->Execute("SELECT * FROM   " . TABLE_SCHOOL_GRADE_LIST . " order by grade_id ");

// Redoc - read dynamically and load with what has been found


if ($find_products !=''){
  foreach($find_products as $k) {
?>  


  
<?php // Column 1 ?>
<?php
  $products_image_name = $find_products->fields['products_image']; // pass to the zen_image function ?>
<tr><td class="twi_ooProducts dataTableContent">
<?php
  if ($products_image_name != '') {
    echo zen_image(DIR_WS_CATALOG_IMAGES . $products_image_name, 100,100) . '&nbsp';
  } else {
    echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, 100,100) . '&nbsp';
  }
  echo '<br/>';
?>

<?php // Column 2 ?>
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

<?php // Column 3 ?>
<td class="twi_opProducts_quantity dataTableContent">
<?php echo $find_products->fields['products_quantity']; ?>
</td>

<?php // Column 4 ?>
<td class="twi_ooProducts dataTableContent">
<!-- Twitch alternate checkbox classic style   -->
<input type="checkbox" name="<?php echo 'twi_noform_checkbox' ?> " value="<?php echo 'twi_no_form_checkbox' ?>"><span class="packedBox"></span>
</td>

<?php // Column 5 ?>
<td class="twi_ooProducts dataTableContent">
<?php echo '$' . number_format($find_products->fields['final_price'], 2, '.', ''); ?>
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