<?php // Base8_Obsidian for ZC-2.0.1
/*
 * functions_twitch_base8_admin.php
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
} 

// Twitch Base8_wsPRO for ZC-2.0.1 - Product Traits - secondary tracer: products_url
  function zen_get_product_trait_one($product_id, $language_id) {
    global $db;
    $product = $db->Execute("SELECT product_trait_one
                             FROM " . TABLE_PRODUCTS_DESCRIPTION . "
                             WHERE products_id = " . (int)$product_id . "
                             AND language_id = " . (int)$language_id);
    if ($product->EOF) return '';
    return $product->fields['product_trait_one'];
  }

  function zen_get_product_trait_two($product_id, $language_id) {
    global $db;
    $product = $db->Execute("SELECT product_trait_two
                             FROM " . TABLE_PRODUCTS_DESCRIPTION . "
                             WHERE products_id = " . (int)$product_id . "
                             AND language_id = " . (int)$language_id);
    if ($product->EOF) return '';
    return $product->fields['product_trait_two'];
  }

  function zen_get_product_trait_three($product_id, $language_id) {
    global $db;
    $product = $db->Execute("SELECT product_trait_three
                             FROM " . TABLE_PRODUCTS_DESCRIPTION . "
                             WHERE products_id = " . (int)$product_id . "
                             AND language_id = " . (int)$language_id);
    if ($product->EOF) return '';
    return $product->fields['product_trait_three'];
  }

// EOF leave blank space below this line
