<?php
/**
 * Twitch Quick Reorder
 *
 * @copyright Copyright 2021 Twitchtoo Media
 * @version $Id: Author: Twitch.
 */

// Base8_Obsidian for ZC-2.0.1

?>
<div id="reorderHistInfo" class="centerColumn">
<br class="clearBoth" />

<?php
if (SHOW_QUICK_REORDER_MOBILE == 'Show' && isset($customer_orders)) {
  if (isset($_SESSION['customer_id']) && (int)$_SESSION['customer_id'] != 0) {

  $ohist_box_status = $db->Execute("select layout_box_name from " . TABLE_LAYOUT_BOXES . " where (layout_box_status=1 or layout_box_status_single=1) and layout_template ='" . $template_dir . "' and layout_box_name='order_history.php'");

  if ($ohist_box_status->RecordCount() == 1) { // Only show if sidebox enabled
?>
<?php if (QUICK_REORDER_SPLIT_LINK == 'Text Link') { echo REORDER_PAGE_TEXT_LINK; } elseif (QUICK_REORDER_SPLIT_LINK == 'Image Link') { echo REORDER_PAGE_TEXT_IMAGE; } ?>
<br/><br/>

<div id="reorderHeading"><?php echo REORDER_TITLE; ?></div>
<br/>
<div id="reorderList">
<ul class="reorderHistList">
<?php $max = count($customer_orders);
    for ($i=1; $i<=$max; $i++) {
      if (QUICK_REORDER_SPLIT_LINK == 'Text Link') {
    // Product link + direct add to cart link 
        $reorder_product_list .= '<li><a href="' . zen_href_link(zen_get_info_page($customer_orders[$i]['id']), 'products_id=' . $customer_orders[$i]['id']) . '">' . $customer_orders[$i]['name'] . '</a><a href="' . zen_href_link($_GET['main_page'], zen_get_all_get_params(array('action')) . 'action=cust_order&pid=' . $customer_orders[$i]['id']) . '">&nbsp;<i class="fa fa-cart-arrow-down"></i></a></li>' . "\n" ;
    } elseif (QUICK_REORDER_SPLIT_LINK == 'Image Link') {
    // Image Link add to cart
        $reorder_image = zen_get_products_image($customer_orders[$i]['id'], IMAGE_PRODUCT_LISTING_WIDTH, IMAGE_PRODUCT_LISTING_HEIGHT); // Twitch Fast Image Lookup
        $reorder_product_list .= '<li><a href="' . zen_href_link($_GET['main_page'], zen_get_all_get_params(array('action')) . 'action=cust_order&pid=' . $customer_orders[$i]['id']) . '">
        '.$reorder_image.'<br>' . $customer_orders[$i]['name'] .'&nbsp;<i class="fa fa-cart-arrow-down"></i></a></li>' . "\n" ;
    } }
        echo $reorder_product_list; 
?>
</ul></div>

<br class="clearBoth" />
<div id="reorderEndTEXT"><?php echo REORDER_END_TEXT; ?></div>

<?php } } } else {
echo ORDERS_NOTFOUND.'<br>'; } ?>

<br class="clearBoth" />

<div class="buttonRow notback"><?php echo zen_back_link() . zen_image_button(BUTTON_IMAGE_BACK, BUTTON_BACK_ALT) . '</a>'; ?></div>
</div>
