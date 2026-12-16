<?php // Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON') {
if (TWI_SHOPPING_CART_DEFINE_BLOCK == 'Show') {
// Admins can edit text within the <div> ?>

<div id="defineShoppingCartBlock">
define_shopping_cart.php - your message here
<br/><br/>
</div>

<?php } else { // hide
} ?>

<?php } else { // stock ?>
<p>This file is found in includes/languages/english/html_includes/define_shopping_cart.php</p>
<p>Edit this text (the one you are reading now) in Admin > Tools > Define Pages Editor to write your personal shopping cart message here</p>

<p>
    Your shopping cart contents are shown below. You may update quantities or remove items by clicking on the related buttons.
    
    If relevant, Shipping, Taxes and Discounts will be determined and displayed during Checkout.
    
    You may of course add more items to your cart!
</p>

<?php } ?>


