<?php // Base8_Obsidian for ZC-2.0.1
/*
 * Note these load first before the automated language pagefiles
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */
 
$define = [
// All Twitch Base8 admin language definitions here...

// Install Twitch Base8 page in Twitch Dashboard
  'BOX_CODESHOP_TWITCH_BASE8' => 'Twitch Base 8',
//   'BOX_CODESHOP_TNT_GROUP_MANAGER' => 'WS/RT Group Manager',
//   'BOX_CODESHOP_CATGROUPS_MANAGER' => 'Category Groups',

// other modules
  'BOX_BASE8_OTHER_MODULES' => 'Other Modules',

// Twitch Manual Restrict Categories Display Banner
  'BOX_CATALOG_CATEGORIES_MRC' => 'Twitch MRC Categories',
  'SUCCESS_CATEGORIES_MRC_STATUS_UPDATED' => 'Success: MRC Category Status Updated.',

// category_product_listing_mrc defines
  'TWI_MRC_TITLE' => 'Manual Restrict Categories Display Banner - Category Control',
  'TABLE_HEADING_ID' => 'ID',
  'TABLE_HEADING_TWITCH_WS_RT_SWITCH' => 'WS | RT', // twi_ws
  'MRC_TABLE_HEADING_CATEGORIES_PRODUCTS' => 'MRC Parent Categories',
  'MRC_TABLE_HEADING_STATUS' => 'Category Status',
  'TABLE_HEADING_MRC_BANNER_LOCATION' => 'Current Location',
  'TEXT_CATEGORIES_MRC' => 'MRC Categories Found:',
  'MRC_TITLE_DESCRIPTION' => 'The MRC Banner is often used to display special instructions or a promotion when the header has been hidden (Example: mobile display).<br/><br/><b>First:</b> Select where to display the MRC Banner - in the main page header (all pages) <b>OR</b> at the top of the selected <strong>parent</strong> category page (NOT in the header of the category selected).<br/><br/><b>Second:</b> Update and <b>Enable</b> the MRC Banner here: Admin > Tools > <b>Banner Manager</b> > Twitch - MRC Banner<br/><br/><b>Finally:</b> Check the <b>MRC</b> settings in - <b>Base8 Master Switches</b><br/><br/>',
  
  'MRC_DEVELOPER_NOTES' => '<br/><br/><b>Developers:</b> Click to change MRC Banner <b>display location</b> in Categories listed.  <br/><br/> This module uses SHOW_BANNERS_GROUP_SET32 as <b>twi_MRC_switch</b> installed in Admin > Tools > <b>Banner Manager > Twitch - MRC Banner</b> <br/><br/> <b>Redoc Note: </b>This module creates a matrix of potential display options, Category Status, Master MRC Banner Switches will also affect customer display.<br/><br/>',
  
// Twitch CASL
  'TABLE_CUST_CASL' => DB_PREFIX . 'cust_casl',
  'TWI_CASL_ADV' => 'CASL Advanced:',


// Twitch Delivery Information Additional Input Fields
  'TITLE_DELIVERY_INFORMATION' => 'Shipping Details:',

  // Raven discontinued for 2.0.0 'HEADING_DELIVERY_INFO_RES_COM' => 'Address Type',
  'RES_COM_TEXT_LABEL' => 'Address Type: ',
  'RESI' => 'Residential',
  'COMERC' => 'Commercial',
  'ERROR_DELIVERY_INFORMATION' => 'Please Select Address Type',

  'HEADING_THE_DELIVERY_INFO' => 'Delivery Information',

  'DELIVERY_INFO_DATE_TEXT' => 'Select Your Preferred Delivery Date: ',
  'DELIVERY_INFO_DATE_TEXT_LABEL' => 'Preferred Delivery Date: ',
  'DELIVERY_INFO_TIMEAMPM_TEXT' => 'Preferred Delivery Time: ',

  'RECIPIENT_PHONE_TEXT' => 'Recipient\'s 10 digit phone number <em>(Ex: 519-123-4567)</em>',
  'RECIPIENT_PHONE_TEXT_LABEL' => 'Recipient\'s Phone Number: ',
  'RECIPIENT_PHONE_TEXT_REQUIRED' => '<span class="alert">* Required Field </span> <span class="exampleText"> to ensure the recipient is available to accept the delivery.</span>',

  'GIFT_MSG_TEXT' => 'Gift message to recipient: ',
  'GIFT_MSG_TEXT_LABEL' => 'Gift message: ',

  'TEXT_REQ_CHOOSE' => '* Required - Please Choose',
  'TEXT_NOTREQ_CHOOSE' => '* Please Choose',

  'TEXT_NOT_SELECTED' => 'NOT SELECTED',
  'NO_COMMENTS_TEXT' => 'None',


// bof Twitch Product Traits
  'PRODUCT_TRAITS_TYPE_SET' => 'Field type: ',

  'TEXT_PRODUCT_TRAIT_NOTE' => 'Twitch Product Traits Note: ',
  'TEXT_PRODUCT_TRAIT_NOTE_MSG' => 'You can control the html output using the live site define page: includes/languages/english/twitch_base8_defines.php<br><br><b>image</b> - Example: images/no_picture.gif or images/logo.png <br><br><b>link</b> - Example: twitchtoo.com/ (without http) <br><br><b>text</b> Enter plain text (see define page to customize HTML - hard code)',
// eof Twitch Product Traits


// Twitch Canada Post Shipping Fields
// See all instances of 'Twitch Canada Post Shipping Fields admin change system' to change Zen Cart standard imperial/metric use throughout the cart
  'SYSTEM_WEIGHT_UNITS' => 'kgs', // Twitch admin change system weight here kgs or lbs
  'SYSTEM_DIMENSION_UNITS' => 'cm', // Twitch admin change system dimension here cm or in

  'UNITS_KGS' => 'kgs',
  'UNITS_LBS' => 'lbs',
  'UNITS_CM' => 'cm',
  'UNITS_IN' => 'in',

  'TEXT_PRODUCTS_DIM_UNITS' => 'Select Dimensional Units: ',
  'TEXT_PRODUCTS_WEIGHT_UNITS' => 'Select Weight Units: ',
  'TEXT_PRODUCTS_DIM_TYPE' => 'Centimetres or Inches', // centimeters version
  'TEXT_PRODUCTS_WEIGHT_TYPE' => 'Kilograms or Pounds', // kgs version

  'TEXT_PRODUCTS_LENGTH' => 'Length',
  'TEXT_PRODUCTS_WIDTH' => 'Width',
  'TEXT_PRODUCTS_HEIGHT' => 'Height',

  'TABLE_HEADING_PRODUCTS_WEIGHT' => 'Weight',

  'TEXT_PRODUCTS_READY_TO_SHIP' => 'Ready to Ship',
  'TEXT_PRODUCTS_READY_TO_SHIP_SELECTION' => 'Item ships in its original box? (ie: will not be combined in another box for shipping, and no additional packaging costs to be added)',
// Twitch Canada Post Shipping Fields

// Raven removed module
// Twitch Monthly Sales Report
//   'BOX_TWI_MONTHLY_SALES_REPORT' => 'Twitch Monthly Sales',
//   'FILENAME_TWI_MONTHLY_SALES_REPORT' => 'c_twi_monthly_sales_report',


 'TEXT_BANNER_DISPLAY_ORDER' => 'Banner Display Order By: Group, Sort Order ASC',
 
 'MRC_BUTTON_TEXT_CONFIGURATION' => 'Base 8 Master Switches',
 'MRC_BUTTON_TEXT_BMANAGER' => 'Banner Manager',
 'MRC_BUTTON_TEXT_CATEGORIES' => 'Categories',

 'TEXT_BUTTON_REPORT_PRINT' => 'Print',
 'PRINTBUTTON_TEXT' => 'Print Report',
 'TEXT_BUTTON_RESET_REPORT' => 'Reset Report',
 
 'CLICK_TO_SHOW_IMG' => 'Click to Show Images',
 'CLICK_TO_HIDE_IMG' => 'Click to Hide Images',
 
 'CLICK_FOR_SCREENVIEW' => 'Screen View',
 'CLICK_FOR_PRINTVIEW' => 'Print View',

 'CLICK_FOR_BASE8_VIEW' => '&nbsp; <strong>Base 8</strong> Enhanced &nbsp;',
 'CLICK_FOR_STOCK_VIEW' => '&nbsp; <strong>Stock</strong> View &nbsp;',

 'TABLE_HEADING_PRICED_BY_ATT' => 'Priced By Att',

];

return $define;