<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=checkout_payment.
 * Displays the allowed payment modules, for selection by customer.
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2023 Oct 05 Modified in v2.0.0-alpha1 $
 * Base8_Obsidian for ZC-2.0.1
 */
?>
<?php echo $payment_modules->javascript_validation(); ?>
<div class="centerColumn" id="checkoutPayment">
<?php
if (BASE8_MASTER_SWI == 'ON') { // Base8_Obsidian for ZC-2.0.1
/* bof Twitch Responsive Cart Steps */

// Redoc: Here we resolve the 5 position switch with a bit of php for control.
$cartstepsTEXT = '
        <div id="cartstepsHeadingTXT">
        <div id="checkoutPaymentHeading">' . HEADING_TITLE . '&nbsp;<i class="fa fa-money csheading" aria-hidden="true"></i>&nbsp;</div>
        </div><br />';
$cartstepsIMAGE = '
        <div id="cartstepsHeadingIMG"> ' . TWI_CART_STEPS_PAYMENT . '</div><br />';
?>

<?php // Operate the 5 position switch
    if (TWI_CARTSTEPS_HEADING_STATUS == '' or TWI_CARTSTEPS_HEADING_STATUS == 0) { // OFF 
    // echo '<div id="cartstepsNONE">Twitch Cart Steps OFF</div>';
    } else { 
    if (TWI_CARTSTEPS_HEADING_STATUS == 1 ) { echo $cartstepsTEXT; } // TEXT ONLY
    if (TWI_CARTSTEPS_HEADING_STATUS == 2 ) { echo $cartstepsIMAGE; } // IMAGE ONLY
    if (TWI_CARTSTEPS_HEADING_STATUS == 3 ) { echo $cartstepsTEXT . $cartstepsIMAGE; } // BOTH TEXT - IMAGE
    if (TWI_CARTSTEPS_HEADING_STATUS == 4 ) { echo $cartstepsIMAGE . $cartstepsTEXT; } // BOTH IMAGE - TEXT
    } ?>
<?php /* eof Twitch Responsive Cart Steps */ 
} else { ?>
<h1 id="checkoutPaymentHeading"><?php echo HEADING_TITLE; ?></h1>
<?php } ?>

<?php echo zen_draw_form('checkout_payment', zen_href_link(FILENAME_CHECKOUT_CONFIRMATION, '', 'SSL'), 'post'); ?>
<?php echo zen_draw_hidden_field('action', 'submit'); ?>

<?php if ($messageStack->size('redemptions') > 0) echo $messageStack->output('redemptions'); ?>
<?php if ($messageStack->size('checkout') > 0) echo $messageStack->output('checkout'); ?>
<?php if ($messageStack->size('checkout_payment') > 0) echo $messageStack->output('checkout_payment'); ?>

<?php // ** BEGIN PAYPAL EXPRESS CHECKOUT **
      if (!$payment_modules->in_special_checkout()) {
      // ** END PAYPAL EXPRESS CHECKOUT ** ?>

<?php if (BASE8_MASTER_SWI == 'ON') { 
if (TWI_SHOW_BILLING_ADDRESS_ON_CHECKOUT_PAYMENT == 'Show') { ?>
<h2 id="checkoutPaymentHeadingAddress"><?php echo TITLE_BILLING_ADDRESS; ?></h2>
<br>
<div id="billingDestinationText" class="notfloatingBox notimportant notforward"><?php echo TEXT_SELECTED_BILLING_DESTINATION; ?></div>
<div id="checkoutBillto" class="notfloatingBox notback">
<address><?php echo zen_address_label($_SESSION['customer_id'], $_SESSION['billto'], true, ' ', '<br />'); ?></address>
<?php if (MAX_ADDRESS_BOOK_ENTRIES >= 2) { ?>
<div class="buttonRow notforward"><?php echo '<a href="' . zen_href_link(FILENAME_CHECKOUT_PAYMENT_ADDRESS, '', 'SSL') . '">' . zen_image_button(BUTTON_IMAGE_CHANGE_ADDRESS, BUTTON_CHANGE_ADDRESS_ALT) . '</a>'; ?></div>
<?php } ?>

</div>
<br class="clearBoth">
<?php } else { // Hide  
if (MAX_ADDRESS_BOOK_ENTRIES >= 2) { ?>
<h2 id="checkoutPaymentHeadingAddress"><?php // Raven hide echo TITLE_BILLING_ADDRESS; ?></h2>
<div class="buttonRow notforward"><?php // Raven hide echo '<a href="' . zen_href_link(FILENAME_CHECKOUT_PAYMENT_ADDRESS, '', 'SSL') . '">' . zen_image_button(BUTTON_IMAGE_CHANGE_ADDRESS, BUTTON_CHANGE_ADDRESS_ALT) . '</a>'; ?><br/><br/></div>
<?php } 
} ?>
<?php } else { // stock ?>
<h2 id="checkoutPaymentHeadingAddress"><?php echo TITLE_BILLING_ADDRESS; ?></h2>

<div id="checkoutBillto" class="floatingBox back">
<?php if (MAX_ADDRESS_BOOK_ENTRIES >= 2) { ?>
<div class="buttonRow forward"><?php echo '<a href="' . zen_href_link(FILENAME_CHECKOUT_PAYMENT_ADDRESS, '', 'SSL') . '">' . zen_image_button(BUTTON_IMAGE_CHANGE_ADDRESS, BUTTON_CHANGE_ADDRESS_ALT) . '</a>'; ?></div>
<?php } ?>
<address><?php echo zen_address_label($_SESSION['customer_id'], $_SESSION['billto'], true, ' ', '<br>'); ?></address>
</div>

<div class="floatingBox important forward"><?php echo TEXT_SELECTED_BILLING_DESTINATION; ?></div>
<br class="clearBoth">
<br>
<?php } ?>

<?php // ** BEGIN PAYPAL EXPRESS CHECKOUT **
      }
      // ** END PAYPAL EXPRESS CHECKOUT ** ?>

<?php // Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON' && TWI_SHOW_ORDER_DETAILS_ON_CHECKOUT_PAYMENT == 'Show') {
// bof Twitch Add Order Details Plus Attributes to Order Review on Checkout Payment Page ?>
<?php //print_r ($_SESSION); ?>
<fieldset id="checkoutProducts">
<legend id="checkoutProductsHeadingCart"><?php echo 'Your Shopping Cart Contents';//HEADING_PRODUCTS; ?></legend>
<div class="cssButton normal_button button_chkoutpay_edit notforward"><?php echo '<a href="' . zen_href_link(FILENAME_SHOPPING_CART, '', 'SSL') . '">' . zen_image_button(BUTTON_IMAGE_EDIT_SMALL, BUTTON_EDIT_SMALL_ALT) . '</a>'; ?></div>
<br class="clearBoth" />

<?php  if (isset($flagAnyOutOfStock) && ($flagAnyOutOfStock == true)) { ?>
<?php    if (STOCK_ALLOW_CHECKOUT == 'true') {  ?>
<div class="messageStackError"><?php echo OUT_OF_STOCK_CAN_CHECKOUT; ?></div>
<?php    } else { ?>
<div class="messageStackError"><?php echo OUT_OF_STOCK_CANT_CHECKOUT; ?></div>
<?php    } //endif STOCK_ALLOW_CHECKOUT ?>
<?php  } //endif flagAnyOutOfStock ?>


      <table  id="cartContentsDisplay" border="0" width="100%" cellspacing="0" cellpadding="0">
        <tr class="cartTableHeading">
        <th scope="col" id="ccQuantityHeading" width="30"><?php echo TABLE_HEADING_QUANTITY; ?></th>
        <th scope="col" id="myAccountModel" align="center">&nbsp;&nbsp;<?php echo 'Model'; ?></th>
        <th scope="col" id="ccProductsHeading"><?php echo TABLE_HEADING_PRODUCTS; ?></th>

<?php if (defined('WS_PRO_MASTER_SWI') && WS_PRO_MASTER_SWI == 'ON' && defined('SHOW_MLIST_PRICE') && SHOW_MLIST_PRICE == 'Show' && defined('SHOW_MLIST_PRICE_CHKOUT_PAYMENT') && SHOW_MLIST_PRICE_CHKOUT_PAYMENT == 'Show') { // Base8_wsPRO for ZC-2.0.1 ?>
        <th scope="col" id="myAccountCost"><?php echo 'Price'; ?></th>
        <th scope="col" id="myAccountList"><?php echo 'List'; ?></th>
        <?php } else { 
        echo '<th scope="col" id="myAccountCost">&nbsp;</th>';
        echo '<th scope="col" id="myAccountList">&nbsp;</th>';
} ?>
<?php
  // If there are tax groups, display the tax columns for price breakdown
  if (sizeof($order->info['tax_groups']) > 1) {
?>
          <th scope="col" id="ccTaxHeading"><?php echo HEADING_TAX; ?></th>
<?php
  }
?>
          <th scope="col" id="ccTotalHeading"><?php echo TABLE_HEADING_TOTAL; ?></th>
        </tr>
<?php // now loop thru all products to display quantity and price ?>
<?php for ($i=0, $n=sizeof($order->products); $i<$n; $i++) { ?>
        <tr class="<?php echo $order->products[$i]['rowClass']; ?>">
          <td  class="cartQuantity"><?php echo $order->products[$i]['qty']; ?>&nbsp;x</td>
        <td class="accountModelDisplay" align="center">&nbsp;&nbsp;<?php echo $order->products[$i]['model']; ?></td>
          <td class="cartProductDisplay"><?php echo '<strong>' . $order->products[$i]['name'] . '</strong>'; ?>
          <?php  echo ($stock_check[$i] ?? ''); ?>

<?php // if there are attributes, loop thru them and display one per line
    if (isset($order->products[$i]['attributes']) && sizeof($order->products[$i]['attributes']) > 0 ) {
    echo '<ul class="cartAttribsList">';
      for ($j=0, $n2=sizeof($order->products[$i]['attributes']); $j<$n2; $j++) {
?>

      <li><?php echo $order->products[$i]['attributes'][$j]['option'] . ': ' . nl2br(zen_output_string_protected($order->products[$i]['attributes'][$j]['value'])). ' [' . $order->products[$i]['attributes'][$j]['prefix'] . $currencies->format($order->products[$i]['attributes'][$j]['price'] * $order->products[$i]['qty'], true, $order->info['currency'], $order->info['currency_value']) . ']' ; ?>
      </li>

<?php
      } // end loop
      echo '</ul>';
    } // endif attribute-info
?>
        </td>

<?php if (defined('WS_PRO_MASTER_SWI') && WS_PRO_MASTER_SWI == 'ON' && defined('SHOW_MLIST_PRICE') && SHOW_MLIST_PRICE == 'Show' && defined('SHOW_MLIST_PRICE_CHKOUT_PAYMENT') && SHOW_MLIST_PRICE_CHKOUT_PAYMENT == 'Show') { // Base8_wsPRO for ZC-2.0.1 ?>
        <td id="accountBaseCost" style="text-align: center;"><?php echo $currencies->format($order->products[$i]['final_price'], true, $order->info['currency'], $order->info['currency_value']); ?> </td>
        <td id="accountListPrice" style="text-align: center;"><?php echo $currencies->format($order->products[$i]['product_mlist'], true, $order->info['currency'], $order->info['currency_value']); ?></td>        
        <?php } else { 
        echo '<td id="accountBaseCost" style="text-align: center;">&nbsp;</td>'; // Twitch Base Cost
        echo '<td id="accountListPrice" style="text-align: center;">&nbsp;</td>'; // Twitch List Price
} ?>    

<?php // display tax info if exists ?>
<?php if (sizeof($order->info['tax_groups']) > 1)  { ?>
        <td class="cartTotalDisplay">
          <?php echo zen_display_tax_value($order->products[$i]['tax']); ?>%</td>
<?php    }  // endif tax info display  ?>
        <td class="cartTotalDisplay">
          <?php echo $currencies->display_price($order->products[$i]['final_price'], $order->products[$i]['tax'], $order->products[$i]['qty']);
          if ($order->products[$i]['onetime_charges'] != 0 ) echo '<br /> ' . $currencies->display_price($order->products[$i]['onetime_charges'], $order->products[$i]['tax'], 1);
?>
        </td>
      </tr>
<?php  }  // end for loopthru all products ?>
      </table>

</fieldset>

<?php } // eof Twitch Add Order Details Plus Attributes to Order Review on Checkout Payment Page ?>

<fieldset id="checkoutOrderTotals">
<legend id="checkoutPaymentHeadingTotal"><?php echo TEXT_YOUR_TOTAL; ?></legend>
<div id="twi_OTBlock">
<?php
  if (MODULE_ORDER_TOTAL_INSTALLED) {
    $order_totals = $order_total_modules->process();
?>
<?php $order_total_modules->output(); ?>
<?php
  }
?>
</div>
</fieldset>

<?php
  $selection =  $order_total_modules->credit_selection();
  if (sizeof($selection)>0) {
    for ($i=0, $n=sizeof($selection); $i<$n; $i++) {
      if (isset($_GET['credit_class_error_code']) && ($_GET['credit_class_error_code'] == (isset($selection[$i]['id'])) ? $selection[$i]['id'] : 0)) {
?>
<div class="messageStackError"><?php echo zen_output_string_protected($_GET['credit_class_error']); ?></div>

<?php
      }
      for ($j=0, $n2=(isset($selection[$i]['fields']) ? sizeof($selection[$i]['fields']) : 0); $j<$n2; $j++) {
?>
<fieldset>
<legend><?php echo $selection[$i]['module']; ?></legend>
<?php // Base8_Obsidian for ZC-2.0.1 - gift certificate display theque ?>
<?php echo $selection[$i]['redeem_instructions']; // Twitch this is the text output ?>
<?php if (zen_user_has_gv_account($_SESSION['customer_id']) > 0.00 && $selection[$i]['fields'][$j]['title'] == TEXT_GV_REDEEM) { // use existing function (forces 0.00 return) on gv module only ?>
<div class="gvBal larger"><?php echo (isset($selection[$i]['checkbox'])) ? $selection[$i]['checkbox'] : ''; // Twitch this is the apply amount box ?></div>
<?php } // original code checks if there was ANY use of the gv by a customer - it needs to hide here unless there is a value. ?>
<label class="inputLabel"<?php echo ($selection[$i]['fields'][$j]['tag']) ? ' for="'.$selection[$i]['fields'][$j]['tag'].'"': ''; ?>><?php echo $selection[$i]['fields'][$j]['title']; ?></label>

<?php
 if (BASE8_MASTER_SWI == 'ON' && TWI_SHOW_DISCOUNT_COUPON_MSG == 'Show' & TWI_DISCOUNT_COUPON_MSG != '') { // Twitch Display Discount Coupon Message
     echo '<br><div id="twiDCmessage">'.TWI_DISCOUNT_COUPON_MSG.'</div><br>';
 }
  if (BASE8_MASTER_SWI == 'ON' && TWI_SHOW_DISCOUNT_COUPON_ON_CHECKOUT_PAYMENT == 'Show') { // Twitch add Discount Coupon to Checkout Payment Page
        echo $selection[$i]['fields'][$j]['field'] . '<br/><div class="applyDiscount">' . zen_image_submit(BUTTON_IMAGE_APPLY_DISCOUNT, BUTTON_IMAGE_APPLY_DISCOUNT_ALT, 'onclick="submitFunction('.zen_user_has_gv_account($_SESSION['customer_id']).','.$order->info['total'].')"') . '</div>';
} else { // stock ?>
<?php echo $selection[$i]['fields'][$j]['field']; ?>
<?php } ?>
</fieldset>
<?php
      }
    }
?>

<?php
    }
?>

<?php // ** BEGIN PAYPAL EXPRESS CHECKOUT **
      if (!$payment_modules->in_special_checkout()) {
      // ** END PAYPAL EXPRESS CHECKOUT ** ?>
<fieldset class="payment">
<legend><?php echo HEADING_PAYMENT_METHOD; ?></legend>

<?php if (BASE8_MASTER_SWI == 'ON') { ?>
<!-- Raven hide    <div id="footer_paymentsAccepted">
    <?php // echo TEXT_ACCEPTED_CREDIT_CARDS . '&nbsp;'; ?>
    <!-- Optional Image-Only <img src="images/icons/payments.png" alt="Accepted Payments" class="paymentsIMG"> -->
    <!-- Optional Text-Only <small>E-Transfer, MasterCard, VISA</small> -->
    <!-- <br /></div> -->
<?php } else { // stock ?>
<?php
  if (SHOW_ACCEPTED_CREDIT_CARDS != '0') {
?>

<?php
    if (SHOW_ACCEPTED_CREDIT_CARDS == '1') {
      echo TEXT_ACCEPTED_CREDIT_CARDS . zen_get_cc_enabled();
    }
    if (SHOW_ACCEPTED_CREDIT_CARDS == '2') {
      echo TEXT_ACCEPTED_CREDIT_CARDS . zen_get_cc_enabled('IMAGE_');
    }
?>
<br class="clearBoth">
<?php }  } ?>

<?php
  $selection = $payment_modules->selection();

  if (sizeof($selection) > 1) {
?>
<p class="important"><?php echo TEXT_SELECT_PAYMENT_METHOD; ?></p>
<?php
  } elseif (sizeof($selection) == 0) {
?>
<p class="important"><?php echo TEXT_NO_PAYMENT_OPTIONS_AVAILABLE; ?></p>

<?php
  }
?>

<?php
  $radio_buttons = 0;
  for ($i=0, $n=sizeof($selection); $i<$n; $i++) {
?>
<?php
    if (sizeof($selection) > 1) {
        if (empty($selection[$i]['noradio'])) {
 ?>
<?php echo zen_draw_radio_field('payment', $selection[$i]['id'], ($selection[$i]['id'] == ($_SESSION['payment'] ?? '')), 'id="pmt-'.$selection[$i]['id'].'"'); ?>
<?php   } ?>
<?php
    } else {

?>
<?php echo zen_draw_hidden_field('payment', $selection[$i]['id'], 'id="pmt-'.$selection[$i]['id'].'"'); ?>
<?php
    }
?>
<label for="pmt-<?php echo $selection[$i]['id']; ?>" class="radioButtonLabel"><?php echo $selection[$i]['module']; ?></label>

<?php
    if (defined('MODULE_ORDER_TOTAL_COD_STATUS') && MODULE_ORDER_TOTAL_COD_STATUS == 'true' and $selection[$i]['id'] == 'cod') {
?>
<div class="alert"><?php echo TEXT_INFO_COD_FEES; ?></div>
<?php
    } else {
      // echo 'WRONG ' . $selection[$i]['id'];
?>
<?php
    }
?>
<br class="clearBoth">

<?php
    if (isset($selection[$i]['error'])) {
?>
    <div><?php echo $selection[$i]['error']; ?></div>

<?php
    } elseif (isset($selection[$i]['fields']) && is_array($selection[$i]['fields'])) {
?>

<div class="ccinfo">
<?php
      for ($j=0, $n2=sizeof($selection[$i]['fields']); $j<$n2; $j++) {
?>
<label <?php echo (isset($selection[$i]['fields'][$j]['tag']) ? 'for="'.$selection[$i]['fields'][$j]['tag'] . '" ' : ''); ?>class="inputLabelPayment"><?php echo $selection[$i]['fields'][$j]['title']; ?></label><?php echo $selection[$i]['fields'][$j]['field']; ?>
<br class="clearBoth">
<?php
      }
?>
</div>
<br class="clearBoth">
<?php
    }
    $radio_buttons++;
?>
<br class="clearBoth">
<?php
  }
?>

</fieldset>
<?php // ** BEGIN PAYPAL EXPRESS CHECKOUT **
      } else {
        ?><input type="hidden" name="payment" value="<?php echo $_SESSION['payment']; ?>"><?php
      }
      // ** END PAYPAL EXPRESS CHECKOUT ** ?>
<fieldset>
<legend><?php echo HEADING_ORDER_COMMENTS; ?></legend>
<?php echo zen_draw_textarea_field('comments', '45', '3', (isset($comments) ? $comments : ''), 'aria-label="' . HEADING_ORDER_COMMENTS . '"'); ?>
</fieldset>

<?php
  if (DISPLAY_CONDITIONS_ON_CHECKOUT == 'true') {
?>
<fieldset>
<legend><?php echo TABLE_HEADING_CONDITIONS; ?></legend>
<div><?php echo TEXT_CONDITIONS_DESCRIPTION;?></div>
<?php echo  zen_draw_checkbox_field('conditions', '1', (isset($_SESSION['conditions']) && ($_SESSION['conditions'] === '1')), 'id="conditions" required  oninput="this.setCustomValidity(\'\')" oninvalid="this.setCustomValidity(\'' . ERROR_CONDITIONS_NOT_ACCEPTED . '\')"');?>
<label class="checkboxLabel" for="conditions"><?php echo TEXT_CONDITIONS_CONFIRM; ?></label>
</fieldset>
<?php
  }
?>

<div class="buttonRow notforward" id="paymentSubmit"><?php echo zen_image_submit(BUTTON_IMAGE_CONTINUE_CHECKOUT, BUTTON_CONTINUE_ALT, 'onclick="submitFunction('. $gv_balance .','.$order->info['total'].')"'); ?></div>

<div class="buttonRow notback"><?php echo '<strong>' . TITLE_CONTINUE_CHECKOUT_PROCEDURE . '</strong>' . TEXT_CONTINUE_CHECKOUT_PROCEDURE; ?></div>

</form>
</div>
