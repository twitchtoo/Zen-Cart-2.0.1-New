<?php // Base8_Obsidian for ZC-2.0.1
/*
 *
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */
 
$define = [
//  Twitch TAP Thumb
   'TABLE_HEADING_TAPTHUMB_IMG' => 'Image',
  
   'BUTTON_ADDITITONAL_ACTIONS' => 'Additional Actions',
   'TAPTHUMB_ATTRIBUTE_BUTTON' => 'Product Attributes: ',
 
 // categories
   'TAP_OUTPUT_DISPLAY_LOC' => 'Location: ',
   'TAP_OUTPUT_DISPLAY_LIV' => 'Online: ',
   'TAP_ACTUAL_IMG' => 'Actual Image: ',
 
   'TAP_MISSING_IMGFILE' => 'Image in database not found on server',
   'TAP_MISSING_IMGFILE_HELP' => 'To correct this problem delete the image record or upload a new file to the correct location on your server.',
   'TAP_NOIMG_FOUND' => 'No Legacy Image Found',
   'TAP_IMG_FOUND_LEGACY' => 'Legacy Image Found',
   'NOTICE_LEGACY_IMG_FOUND' => '<b>Notice:</b> Twitch Additional Images has found a legacy image on the server, check image filename ( _1, _2, _3.jpg )',
  
   'TAP_NOIMG_WARNING' => 'WARNING: ',
   'TAP_IMAGE_DELETE_CAT' => 'Remove Image Record?',
   'TAP_IMAGE_DELETE_CAT_TEXT' => 'Note: Removes image from category (image is NOT deleted/removed from server)',
   'TAP_IMAGE_DELETE_PRODUCT_TEXT' => 'Note: Removes image from product (image is NOT deleted/removed from server)',
 
 // from 1.57c stock
   'TEXT_CATEGORIES_IMAGE' => 'Category Image:',
   'TEXT_FILENAME' => 'Filename: %1$s (%2$upx x %3$upx / %4$ukB)',
 
// collect_info
  'TAP_CATIMG_TITLE' => 'Category Image',
  'TAP_PRODIMG_TITLE' => 'Main Product Image',
  'TAP_PRODID_TITLE' => 'Product ID: ',

  'TAP_ADD_ATTLINK' => 'Add Attribute', 
  'TAP_ATT_NOTFOUND' => '(No Attributes Found)', 
  'TAP_EDIT_ATTLINK' => 'Edit Attribute', 
  'TAP_EDIT_FOUND' => '(Attributes Found)', 
  'TAP_ATT_IMG_NOTFOUND' => '<b>Attribute Found</b> (Attribute Image Not Found)',

  'TAP_ATT_PRICE_BASE' => 'Base Price: ',
  'TAP_ATT_PRICE_RT' => 'Retail Price: ',
  'TAP_ATT_PRICE_WS' => 'Wholesale Price: ',

  'TAP_TEXT_FILELOCA' => '<b>Location:</b> %1$s (%2$upx x %3$upx / %4$ukB)',
  'TAP_ADDITIONAL_IMAGES_TITLE' => 'Additional Images (Legacy): ',

  'TAP_ADDITIONAL_IMAGES_ON' => 'Show Additional Images (Legacy)-> <b>ON</b>
  <br><br>Options available when primary image added to product.',
  
  'TAP_ADDITIONAL_IMAGES_ONTEXT' => '
  Show Additional Images (Legacy)-> <b>ON</b>
  <br/><br/>
  Images found within the same folder - that use the stock Zen Cart naming conventions - are displayed here as thumbnails.
  <br/><br/>
  <b>If found, the images you see here are displayed on the live site.</b>
  <br/><br/>
  Settings:
  <br><br>
  <b>Admin > Catalog > Product Types ></b> Product - General <b>> Edit Layout > Show Additional Images</b>',
  
  'TAP_ADDITIONAL_IMAGES_OFF_0' => '
  Show Additional Images -> <b>OFF</b>
  <br/><br/>
  To turn ON see - <b>Admin > Catalog > Product Types ></b> Product - General <b>> Edit Layout > Show Additional Images</b>',
  
  'TAP_ADDITIONAL_IMAGES_OFF' => 'add OFF - Show Additional Images -> <b>OFF</b><br/>- Options available when primary image added to product.<br/><br/>To turn ON see - Admin > Catalog > Product Types > Product - General > Edit Layout > Show Additional Images',
  
  'TAP_ADDITIONAL_IMAGES_OFFTEXT' => '
  Show Twitch Additional Images -> <b>ON</b>',
  
  'TAP_ADDITIONAL_IMAGES_OFFTEXT_2' => '
  Show Twitch Additional Images -> <b>ON</b>
  <br><br>
  Settings:
  <br><br>
  Admin > Catalog > Product Types > Product - General > Edit Layout > Show Additional Images
  <br><br>
  Admin > Base 8 Manager > Show Twitch Additional Product Images (live site)',
  
// preview_info
  'TAP_PQTY_SET_ERROR' => 'Product Quantity Setting: ',
  'TAP_PRODUCTS_TAX_NOTICE' => 'Tax Class Not Set',
  'TAP_P_SHIPPING_WEIGHT_NOTICE' => 'Shipping Weight Not Set',
];

return $define;