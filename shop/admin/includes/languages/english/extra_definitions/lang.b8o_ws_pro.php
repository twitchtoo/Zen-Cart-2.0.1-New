<?php // Base8_Obsidian for ZC-2.0.1
/*
 *
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */
 
$define = [
// Install Twitch wsPRO page in Twitch Dashboard
  'BOX_CODESHOP_TWITCH_WS_PRO' => 'Twitch wsPRO',
  'BOX_CODESHOP_TNT_GROUP_MANAGER' => 'WS/RT Group Manager',
  'BOX_CODESHOP_CATGROUPS_MANAGER' => 'Category Groups',
  'BOX_CODESHOP_BRIDGE_MANAGER' => 'Bridge Manager',

/* english language display */
  'HEADING_TWITCH_WS_PRO' => 'Twitch WS PRO',
  'HEADING_TWITCH_WS_PRO_TITLE' => 'Twitch Wholesale Pro',

/* Twitch wsPRO Manager - Admin Configuration Menu */
  'TABLE_HEADING_CONFIGURATION_TITLE' => 'Title',
  'TABLE_HEADING_CONFIGURATION_VALUE' => 'Value',
  'TABLE_HEADING_ACTION' => 'Action',

  'TEXT_INFO_EDIT_INTRO' => 'Please make any necessary changes',
  'TEXT_INFO_DATE_ADDED' => 'Date Added:',
  'TEXT_INFO_LAST_MODIFIED' => 'Last Modified:',

// Define Pages menu name
  'BOX_TOOLS_DEFINE_WS_PAGE_1' => 'WS Page 1',
// Define Pages Editor dropdown list
  'TEXT_INFO_WS_PAGE_1' => 'WS Page 1',

// Twitch Base Cost
  'TABLE_HEADING_PRODUCTS_BASE_COST' => 'Base Cost',
  'TEXT_PRODUCTS_BASE_COST' => 'Products Base Cost:',
  'TABLE_HEADING_ATT_BASE_COST' => 'Base Cost',
  'TEXT_ATT_PRODUCT_DISPLAY_PRICE' => 'Product Price (Net) ',

  'TEXT_SHOW_COUNTS_ADMIN' => 'Count',

// Twitch List Price
  'TABLE_HEADING_PRODUCT_MLIST_PRICE' => 'List Price',
  'TEXT_PRODUCT_MLIST_PRICE' => 'Product List Price:',
  'HEADING_PRODUCT_MLIST_PRICE' => 'List Price: ',

// Twitch Hidden Model SPOON
// collect_info
  'TEXT_PRODUCTS_MODEL_SPOON' => 'Products Model Hidden/Searchable: ',
  'TEXT_SORT_PRODUCTS_MODEL_SPOON' => 'Products Hidden Model',
  'TEXT_SORT_PRODUCTS_MODEL_SPOON_DESC' => 'Products Hidden Model (desc)',
// orders.php
  'HEADING_TITLE_SEARCH_DETAIL_ORDERS_PRODUCTS_SPOON' => 'Search by Product Name or <strong>ID:XX</strong> or Model or Hidden Model ',  
//


// customers.php
  'WS_PRO_CORE_LOGIC' => '<b>Twitch Wholesale Core Logic</b> <br/>
    <span class="twitch_ws_rt_orange">1 = Guest/Retail </span><br/>
    <span class="twitch_ws_rt_red">5 = Admin Master Reserved </span><br/>
    <span class="twitch_ws_rt_green">10 - 29 = Retail Groups </span><br/>
    <span class="twitch_ws_rt_blue">30 - 49 = Wholesale Groups </span><br/>
    <span class="twitch_ws_rt_purple">50+ Custom Groups </span><br/>',
  'WS_PRO_CUSTOM_CORE_LOGIC' => 'NOTE: CUSTOM CORE LOGIC IN USE <br/> [click here to edit setting]',
  'WS_PRO_CUSTOM_CORE_LOGIC_OFF' => '<br/>Default TNT/Category Group Core Logic is <b>OFF</b>.',
  'TNT_GROUP_UPDATE_WARNING' => '<span class="twi_alert_red">WARNING - Customer WT/RT Group will be changed on UPDATE if no match exists!</span>',

  'TABLE_HEADING_WS_RT_GROUP' => 'WS/RT Group',
  'TEXT_WS_RT_GROUP' => 'WS/RT Group:',

  'TABLE_HEADING_TNT_ACC_REQUEST' => 'WS Acc Request',
  'HEADING_TNT_ACC_REQUEST' => 'WS Account Request Status: ',
  'TNT_ACC_REQUESTED' => ' ~ WS Acc Requested',
  'TNT_ACC_IS_SET' => ' - Group Set -',
  'TNT_ACC_IS_SET_WS' => ' - WS Group Set -',
  'TNT_ACC_REQUESTED_NOT' => '&nbsp;', // 'not requested'

// tnt_group_manager.php
  'TNT_GROUP_HEADING_TITLE' => 'Wholesale/Retail Customer Group Manager',

  'TABLE_HEADING_TNT_GROUP_ID' => 'TNT GROUP ID',
  'TABLE_HEADING_BRIDGE_MATRIX_SCION_ID' => 'Bridge Matrix Scion ID',
  'TABLE_HEADING_BRIDGE_MATRIX_SCION_NAME' => 'Bridge Matrix Scion Name',
  'TABLE_HEADING_TNT_GROUP_NAME' => 'TNT Group Name',
  'TABLE_HEADING_TNT_GROUP_DETAIL' => 'TNT Group Detail',
  'TABLE_HEADING_TNT_GROUP_PERCENT' => 'TNT Group Percentage',
  'TABLE_HEADING_TNT_GROUP_FIXED_AMOUNT' => 'TNT Group Fixed Amount',
  'TABLE_HEADING_TNT_GROUP_MIN_ORDER' => 'TNT Group Min Order',


  'TEXT_HEADING_NEW_TNT_GROUP' => 'Add New TNT Wholesale/Retail Group',
  'TEXT_NEW_TNT_GROUP_INTRO' => 'Please fill out the following information... <br><br/> Note: TNT Group ID is set to AUTO INCREMENT.',

  'TEXT_BRIDGE_MATRIX_SCION_ID' => 'Bridge Matrix Scion ID',
  'TEXT_BRIDGE_MATRIX_SCION_NAME' => 'Bridge Matrix Scion Name',
  'TEXT_TNT_GROUP_NAME' => 'TNT Group Name',
  'TEXT_TNT_GROUP_DETAIL' => 'TNT Group Detail',
  'TEXT_TNT_GROUP_PERCENT' => 'TNT Group Percentage',
  'TEXT_TNT_GROUP_FIXED' => 'TNT Group Fixed Amount',
  'TEXT_TNT_GROUP_MIN_ORDER' => 'TNT Group Minimum Order',

  'TEXT_HEADING_DELETE_TNT_GROUP' => 'Delete TNT Group',
  'TEXT_DELETE_TNT_GROUP' => 'Delete TNT Group',
  'TEXT_DELETE_INTRO' => 'Are you sure you want to delete this TNT Group?',
  'TEXT_DELETE_WARNING_TNT_GROUP_MEMBERS' => '<b>WARNING:</b> %s customer(s) still linked to this TNT Group! <br/> If deleted, all linked member records will be reset to 1 = guest_retail - default guest customer.',
  'ERROR_TNT_GROUP_CUSTOMERS_EXIST' => 'ERROR: Customers exist in this group. Please confirm that you wish to <b>remove all members from the group and delete it</b>.',


  'TEXT_DISPLAY_NUMBER_OF_TNT_GROUPS' => 'Displaying <b>%d</b> to <b>%d</b> (of <b>%d</b> TNT WS/RT Groups)',

  'TEXT_EDIT_INTRO' => 'Please make any necessary changes... <br><br/> Note: Only editable fields in each TNT Group are shown. Enable Admin Tools to make Bridge Rule changes.',
  'TEXT_HEADING_EDIT_TNT_GROUP' => 'Edit TNT Group',

  'TEXT_DATE_ADDED' => 'Date Added:',
  'TEXT_LAST_MODIFIED' => 'Date Modified:',
  'TEXT_CUSTOMERS' => 'Customers in TNT Group:',

  'TIER_CONTROL' => 'Product Tier Prices: ',
  'TIER_CONTROL_SETTING' => 'Tier Pricing Logic OFF [click here to edit setting]',
  'TIER_CONTROL_SETTING_OFF' => '<br/>- <em>Pricing Tiers do NOT follow BM Manager Settings</em> -',

  'TABLE_HEADING_TIER_PRICING_LEVEL' => 'Tier Pricing Products',
  'TABLE_HEADING_TIER_PRICING_LEVEL_ATT' => 'Tier Pricing Attributes',
  'TEXT_TIER_PRICING_LEVEL' => 'Tier Pricing Products',
  'TEXT_TIER_PRICING_LEVEL_ATT' => 'Tier Pricing Attributes',





// Twitch Base Cost
// attributes_controller.php
  'TABLE_HEADING_BASE_COST' => 'Base Price',
  'TEXT_A_TIER1' => 'aTier1 (RT 1) Price: ',
  'TEXT_A_TIER2' => 'aTier2 Price: ',
  'TEXT_A_TIER3' => 'aTier3 Price: ',
  'TEXT_A_TIER4' => 'aTier4 Price: ',
  'TEXT_A_TIER5' => 'aTier5 Price: ',
  'TEXT_A_TIER6' => 'aTier6 (WS 1) Price: ',
  'TEXT_A_TIER7' => 'aTier7 Price: ',
  'TEXT_A_TIER8' => 'aTier8 Price: ',
  'TEXT_A_TIER9' => 'aTier9 Price: ',
  'TEXT_A_TIER10' => 'aTier10 Price: ',
  'TABLE_HEADING_MLIST_PRICE_ATTRIB' => 'MSRP List Price',
  'TEXT_A_DISPLAY_PRICE' => 'Price: ',



// category_product_listing.php
//   'TABLE_HEADING_PRODUCTS_BASE_COST' => 'Base Cost',
  'TABLE_HEADING_PRODUCTS_PB_ATTRIBUTE' => 'Priced By Att',

  'TABLE_HEADING_TIER_PRICING' => 'Tier Price ',

  'CPL_TEXT_P_GUEST' => 'Guest ',
  'CPL_TEXT_P_TIER1' => 'Tier1 (RT 1) ',
  'CPL_TEXT_P_TIER2' => 'Tier2 ',
  'CPL_TEXT_P_TIER3' => 'Tier3 ',
  'CPL_TEXT_P_TIER4' => 'Tier4 ',
  'CPL_TEXT_P_TIER5' => 'Tier5 ',
  'CPL_TEXT_P_TIER6' => 'Tier6 (WS 1) ',
  'CPL_TEXT_P_TIER7' => 'Tier7 ',
  'CPL_TEXT_P_TIER8' => 'Tier8 ',
  'CPL_TEXT_P_TIER9' => 'Tier9 ',
  'CPL_TEXT_P_TIER10' => 'Tier10 ',
  'TABLE_HEADING_MODEL_SPOON' => 'Hidden Model',

  'CPL_TIER_PRICING_BASE_PRODUCT' => 'Live Site Priced by Product',
  'CPL_TIER_PRICING_BASE_TNT_GROUP' => 'Live Site Priced by TNT_Group',
  'CPL_TIER_PRICING_BASE_SPLIT_3_SCIONS' => 'Live Site Priced by Split_3_Scions',

  'TWI_PROD_TO_CAT_LINK' => '<b>wsPRO Note:</b> Linking this product to another category will bridge the product display in category groups potentially making them available to the public <br/><br/>',
  'TWI_TEXT_INFO_SEARCH_WSRT' => 'Restrict Search to WS RT Category Group',

// collect_info.php
  'TEXT_INV_PREV_QTY' => '<em>Previous Quantity:</em> ',
//   'TEXT_PRODUCTS_BASE_COST' => 'Products Base Cost: ',
  'TEXT_P_TIER1' => 'Product Tier1 (RT 1) Price: ',
  'TEXT_P_TIER2' => 'Product Tier2 Price: ',
  'TEXT_P_TIER3' => 'Product Tier3 Price: ',
  'TEXT_P_TIER4' => 'Product Tier4 Price: ',
  'TEXT_P_TIER5' => 'Product Tier5 Price: ',
  'TEXT_P_TIER6' => 'Product Tier6 (WS 1) Price: ',
  'TEXT_P_TIER7' => 'Product Tier7 Price: ',
  'TEXT_P_TIER8' => 'Product Tier8 Price: ',
  'TEXT_P_TIER9' => 'Product Tier9 Price: ',
  'TEXT_P_TIER10' => 'Product Tier10 Price: ',
  'TEXT_MLIST_PRICE' => 'MSRP List Price: ',

//   'TEXT_SHOW_COUNTS_ADMIN' => 'Count',

// WS RT Product Control Switch
  'TEXT_P_WS_RT_SWITCH' => 'WS RT Product Control:',
  'TEXT_C_WS_RT_SWITCH' => 'WS RT Category Control:',

  'TEXT_P_IS_GUEST_RETAIL' => 'GUEST/RETAIL Product',
  'TEXT_P_IS_RETAIL' => 'RETAIL Only Product',
  'TEXT_P_IS_WHOLESALE' => '<span class="twitch_ws_rt_blue">WHOLESALE Only Product</span>',
  'TEXT_P_IS_BOTH' => 'Product is available to BOTH Wholesale AND Retail',
  'TEXT_P_IS_ADMIN' => 'Admin Only',
  'TEXT_P_IS_CATGROUP' => 'Custom Category Group',

  'TEXT_C_IS_GUEST_RETAIL' => 'GUEST/RETAIl Category',
  'TEXT_C_IS_RETAIL' => 'RETAIL Only Category',
  'TEXT_C_IS_WHOLESALE' => 'WHOLESALE Only Category',
  'TEXT_C_IS_BOTH' => 'Product is available to BOTH Wholesale AND Retail',
  'TEXT_C_IS_ADMIN' => 'Admin Only',
  'TEXT_C_IS_CATGROUP' => 'Custom Category Group',

  'TEXT_P_IS_CURRENT_SETTING' => ' WS RT Product Group Current Setting  ',
  'TEXT_C_IS_CURRENT_SETTING' => '~ WS RT Category Group Current Setting ~ ',

  'TABLE_HEADING_WS_RT_PCONTROL' => 'Product Group',
  'TABLE_HEADING_WS_RT_CATCONTROL' => 'Category Group',


// bridge_manager.php
  'BRIDGE_MANAGER_HEADING_TITLE' => 'Bridge Matrix Manager',

  'TABLE_HEADING_BM_GROUP_ID' => 'BM ID',
  'TABLE_HEADING_BM_TRUNK_GROUP_NAME' => 'BM Trunk Name',

  'TABLE_HEADING_BM_SCION_ID' => 'Bridge Scion ID',
  'TABLE_HEADING_BM_SCION_NAME' => 'Bridge Scion Name',
  'TABLE_HEADING_BM_LINKED_GROUP' => 'Linked',

  'TABLE_HEADING_BM_TNT_GROUP' => 'TNT Group',
  'TABLE_HEADING_BM_CATEGORY_GROUP' => 'Category Group',
  'TABLE_HEADING_GM_GEO_GROUP' => 'Geo Group',
  'TABLE_HEADING_BM_REWARD_GROUP' => 'Reward Group',

  'TABLE_HEADING_BM_CUSTOM_GROUP' => 'Custom Group',
  'TABLE_HEADING_ZEN_CPG_GROUP' => 'Zen Group Pricing',


  'TEXT_HEADING_NEW_BMGROUP' => 'Add New BM Group',
  'TEXT_NEW_BMGROUP_INTRO' => 'Please fill out the following information... <br><br/> Note: BM Group ID is set to AUTO INCREMENT.',

  'TEXT_BMGROUP_NAME' => 'BM Trunk Name',
  'TEXT_BMGROUP_DETAIL' => 'BM Group Detail',

  'TEXT_BM_TNT_G' => 'TNT Group Name to Link',
  'TEXT_BM_CATEGORY_G' => 'Category Group Name to Link',
  'TEXT_BM_GEO_G' => 'Geo Group Name to Link',
  'TEXT_BM_REWARD_G' => 'Reward Group Name to Link',
  'TEXT_BM_CUSTOM_G' => 'Custom Group Name to Link',
  'TEXT_BM_ZEN_GROUP_PRICING' => 'Zen Group Pricing Name to Link',

  'TEXT_HEADING_EDIT_BMGROUP' => 'Edit Bridge Matrix Group',

  'TEXT_HEADING_DELETE_BMGROUP' => 'Delete BM Group',
  'TEXT_DELETE_BMGROUP_INTRO' => 'Are you sure you want to delete this BM Group?',

  'TEXT_DISPLAY_NUMBER_OF_BMGROUPS' => 'Displaying <b>%d</b> to <b>%d</b> (of <b>%d</b> BM Groups)',


  'TEXT_DELETE_BMGROUP' => 'Delete BM Group',

  'TEXT_EDIT_BM_INTRO' => 'Please make any necessary changes... <br><br/> Note: Only editable fields in each Bridge Rule are shown. Enable Admin Tools to make Bridge Rule changes.',






// category_groups.php
  'WS_PRO_CATGROUP_LOGIC' => '<b class="WhiteRaven">~ Twitch Wholesale Category Group Logic ~</b> <br/>
    <span class="twitch_ws_rt_orange">Guest/Retail [1]</span><br/>
    <span class="twitch_ws_rt_green">Retail [2]</span><br/>
    <span class="twitch_ws_rt_blue">Wholesale [3]</span><br/>
    <span class="twitch_ws_rt_oranger">BOTH Retail and Wholesale [4]</span><br/>
    <span class="twitch_ws_rt_red">Admin [5]</span><br/>
    <span class="twitch_ws_rt_purple">Custom Category Group [10+]</span><br/>',
  'WS_PRO_CUSTOM_CATGROUP_LOGIC' => 'NOTE: CUSTOM CATGROUP LOGIC IN USE <br/> [click here to edit setting]',
  'WS_PRO_CUSTOM_CATGROUP_LOGIC_OFF' => '<br/>Default catgroup logic is <b>OFF</b>.',

  'CATGROUP_HEADING_TITLE' => 'Category Group Manager',
  'CATGROUP_DESCRIPTION' => 'Manage Category Groups - \'Products in groups\' are \'Categories\' called Category Groups - which can contain mixed category groups for various restrictons and alternate applications.<br/>',

  'TABLE_HEADING_CATGROUP_ID' => 'Category Group ID',
//   'TABLE_HEADING_BRIDGE_MATRIX_SCION_ID' => 'Bridge Matrix Scion ID',
//   'TABLE_HEADING_BRIDGE_MATRIX_SCION_NAME' => 'Bridge Matrix Scion Name',
  'TABLE_HEADING_CATGROUP_NAME' => 'Category Group Name',
  'TABLE_HEADING_CATGROUP' => 'Category Group',
  'TABLE_HEADING_CATGROUP_DETAIL' => 'Category Group Detail',

  'TEXT_HEADING_NEW_CATGROUP' => 'Add New Category Group',
  'TEXT_NEW_CATGROUP_INTRO' => 'Please fill out the following information... <br><br/> Note: Category Group ID is set to AUTO INCREMENT.',

//   'TEXT_BRIDGE_MATRIX_SCION_ID' => 'Bridge Matrix Scion ID',
//   'TEXT_BRIDGE_MATRIX_SCION_NAME' => 'Bridge Matrix Scion Name',
  'TEXT_CATGROUP_NAME' => 'Category Group Name',
  'TEXT_CATGROUP_DETAIL' => 'Category Group Detail',

  'TEXT_HEADING_DELETE_CATGROUP' => 'Delete Category Group',
  'TEXT_DELETE_CATGROUP' => 'Delete Category Group',
  'TEXT_DELETE_CATGROUP_INTRO' => 'Are you sure you want to delete this Category Group?',
  'TEXT_DELETE_WARNING_CATGROUP_MEMBERS' => '<b>WARNING:</b> %s categories still linked to this Category Group! <br/> If deleted, all linked category records will be reset to 1 = guest_retail.',
  'ERROR_CATGROUP_CATEGORIES_EXIST' => 'ERROR: Categories exist in this group. Please confirm that you wish to <b>remove all categories from the group and delete it</b>.',
  'TEXT_DELETE_WARNING_P_CATGROUP_MEMBERS' => '<b>WARNING:</b> %s products still linked to this Category Group! <br/> If deleted, all linked product records will be reset to 1 = guest_retail.',
  'ERROR_P_CATGROUP_CATEGORIES_EXIST' => 'ERROR: Products exist in this group. Please confirm that you wish to <b>remove all products from the group and delete it</b>.',


  'TEXT_DISPLAY_NUMBER_OF_CATGROUPS' => 'Displaying <b>%d</b> to <b>%d</b> (of <b>%d</b> Category Groups)',

  'TEXT_EDIT_CATGROUP_INTRO' => 'Please make any necessary changes... <br><br/> Note: Only editable fields in each Category Group are shown. Enable Admin Tools to make Bridge Rule changes.',
  'TEXT_HEADING_EDIT_CATGROUP' => 'Edit Category Group',

//   'TEXT_DATE_ADDED' => 'Date Added:',
//   'TEXT_LAST_MODIFIED' => 'Date Modified:',
  'TEXT_CATEGORIES' => 'Categories in Category Group:',
  'TEXT_PRODUCTS' => 'Products in Category Group:',

  'ADMIN_TOOLS_TEXT' => 'Enable <b>Admin Tools</b> to make Bridge Scion changes.',


// specials.php
  'TEXT_SPECIALS_PRODUCT_IMAGE' => 'Product Image',


// collect info set
  'TEXT_PTYPE_PRODUCT_GENERAL' => 'Product: Product - General',
  'TEXT_PTYPE_DOCUMENT_GENERAL' => 'Product: Document - General',
  'TEXT_PTYPE_DOCUMENT_PRODUCT' => 'Product: Document - Product',
  'TEXT_PTYPE_PRODUCT_FREESHIP' => 'Product: Product - Free Shipping',
  'NEWPRODUCT_GROUP_DISPLAY' => 'New Product Detected - Please select WS RT Product Group',
  
  'TABLE_HEADING_PRODUCT_STATUS' => 'Product Status',
];

return $define;