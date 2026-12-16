<?php
/**
 * Base8_wsPRO for ZC-2.0.1
 *
 * @copyright Copyright 2022 Twitchtoo Media
 * Author: Twitch.
 */
 
if (WS_PRO_MASTER_SWI == 'ON') { // Master off

function zen_tnt_account_check($customer_id) { // method to name tnt groups
    global $db; // pass to live site as value

    // find tnt_ws customer account type
    $tnt_acc_type = $db->Execute("SELECT customers_id, tnt_ws
                                  FROM " . TABLE_CUSTOMERS . "
                                  WHERE customers_id = '" . (int)$_SESSION['customer_id'] . "'
                                  ");
    $tnt_acc_check = $tnt_acc_type->fields['tnt_ws'] ?? 1; // if there is no $customer_id found set acc for 1 Guest/Retail

    // auto lookup tnt groups from db
    $get_tnt_group = $db->Execute("SELECT tnt_group_id, tnt_group_name, tnt_group_detail
                                           FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                           WHERE tnt_group_id = '" .$tnt_acc_check. "'
                                           " );
    $tnt_g_name = $get_tnt_group->fields['tnt_group_name'] ?? 'Not Found';

    /* Twitch Wholesale Core Logic...
    $_SESSION['tnt_ws'] = '1'; // Set by default during account create
    // '' or 0 or 1 = guest/retail
    // 5 = admin master reserved
    // 10 reserved to 29 = retail groups 
    // 30 reserved to 49 = wholesale groups
    // 50+ all custom groups
    */
 // auto name groups with developer set conditions
 if ($tnt_acc_check =='' or $tnt_acc_check == 0 or $tnt_acc_check == 1) { $tnt_acc_found = $tnt_g_name; } // 'guest_retail'; }
    elseif ($tnt_acc_check == 5) { $tnt_acc_found = $tnt_g_name; } // 'master'; this defaults all admin set products and categories to guest_retail for base level testing }
    elseif ($tnt_acc_check >=10 && $tnt_acc_check <=29 ) { $tnt_acc_found = $tnt_g_name; } // 'rt_g'; }
    elseif ($tnt_acc_check >=30 && $tnt_acc_check <=49 ) { $tnt_acc_found = $tnt_g_name; } // 'ws_g'; }
    elseif ($tnt_acc_check >=50 ) { $tnt_acc_found = $tnt_g_name; } // 'custom_g'; }
 else { $tnt_acc_found = 'none';}

return $tnt_acc_found.' - '.$tnt_acc_check; // show both
// return $tnt_acc_check; // show ID
}

/* tpl header display only
function zen_get_customer_tnt_group_details_select($customer_id) {
    global $db; // pass to live site as value
    
    // Find tnt_ws customer account type
    $tnt_acc_find = $db->Execute("SELECT customers_id, tnt_ws
                                  FROM " . TABLE_CUSTOMERS . "
                                  WHERE customers_id = '" . (int)$customer_id . "'
                                  ");
    $tnt_group_acc = $tnt_acc_find->fields['tnt_ws'];
    
    // auto lookup tnt groups from db
    $get_tnt_group_details = $db->Execute("SELECT tnt_group_name, tnt_group_detail
                                           FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                           WHERE tnt_group_id = '" .$tnt_group_acc. "'
                                           " );
    $tnt_acc_name = $get_tnt_group_details->fields['tnt_group_name'];
    $tnt_acc_details = $get_tnt_group_details->fields['tnt_group_detail'];

return $tnt_acc_name; // .' - '. $tnt_acc_details;
} */

// customer pull bm relational data ($customer_id)
function get_tnt_member_id($customer_id) {
    global $db;
    // find customer tnt_ws id
    $tnt_acc_lookup = $db->Execute("SELECT customers_id, tnt_ws
                                  FROM " . TABLE_CUSTOMERS . "
                                  WHERE customers_id = '" . ((int)$customer_id) . "'
                                  ");
    // check against tnt manager
    $get_tnt_group_data = $db->Execute("SELECT tnt_group_id, tnt_group_name, tnt_group_detail
                                           FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                           WHERE tnt_group_id = '" .($tnt_acc_lookup->fields['tnt_ws'] ?? '') ."'
                                           " );
    $tnt_g_id = ($get_tnt_group_data->fields['tnt_group_id'] ?? '');

return $tnt_g_id; // return tnt group ID relative to customer ID tnt_ws set
}

// bridge match - top level
function match_to_bridge_tnt($tnt_g_id) {
    global $db;
    // tnt scion name
    $find_tnt_scion = $db->Execute("SELECT bridge_scion_name
                                  FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                  WHERE tnt_group_id = '" .$tnt_g_id. "'
                                  ");
    $tnt_scion_name = ($find_tnt_scion->fields['bridge_scion_name'] ?? '');

    // return top level bridge matrix trunk group
    $find_trunk_tnt = $db->Execute("SELECT bm_trunk_group_name
                                  FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                  WHERE bridge_scion_name = '" .$tnt_scion_name. "'
                                  ");
    $bm_trunk_found_tnt = ($find_trunk_tnt->fields['bm_trunk_group_name'] ?? '');

return $bm_trunk_found_tnt; // returns bm group name (trunk name) based on tnt group pulled from cust id
}

// bridge rule match - top level
function match_to_bridge_rule($page_identity) {
    global $db;
    // tnt scion name
    $find_trunk_scion = $db->Execute("SELECT bridge_scion_name
                                  FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                  WHERE bm_trunk_group_name = '" .$page_identity. "'
                                  ");
    $trunk_scion_found = ($find_trunk_scion->fields['bridge_scion_name']);


return $trunk_scion_found; // match tnt group name with trunk to scion name
}

//  ******************* 
// bridge rule match - top level
function match_to_bridge_split_rule($match_split_rule, $tnt_acc) {
    global $db;
    // return top level bridge matrix trunk group
    $find_split_rule = $db->Execute("SELECT bridge_scion_name
                                  FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                  WHERE bm_trunk_group_name = '" .$match_split_rule. "'
                                  AND bridge_scion_name = '" .$tnt_acc. "'
                                  LIMIT 1
                                  ");
    $found_split_rule = ($find_split_rule->fields['bridge_scion_name'] ?? '');

return $found_split_rule;
}
//  ******************* 

// groups associated with the bridge rule
// return data relative to group found
function get_bm_linked_groups($trunk_name) {
    global $db;
    //
    $find_trunk = $db->Execute("SELECT link_tnt_g, link_category_g, link_custom_g
                                  FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                  WHERE bm_trunk_group_name = '" .$trunk_name. "'
                                  ");
    $bm_link_tnt = $find_trunk->fields['link_tnt_g'];
    $bm_link_cat = $find_trunk->fields['link_category_g'];
    $bm_link_custom = $find_trunk->fields['link_custom_g'];

return '<b>'.$bm_link_tnt .'&nbsp;| '. $bm_link_cat .'&nbsp;| '. $bm_link_custom.'</b>';
}


function get_catgroup_filter($tnt_acc) { // bm_trunk_group_name (the category octopus)
    global $db, $the_cat_ws_rt_switch, $catgroup_scion_match;

// This category filter is based on the Bridge Scion Name Groups (as highest searched)
// Output changes based on switch positions, GUEST_RT and BOTH category function can be found in related switches WS_PRO_CUSTOMER_CAT_DISPLAY and WS_PRO_TIERED_MASTER
// Redoc note: Additional filter names have been added for Twitch and 3rd party module integration.

// Prepare for Switch Rules
    // block 0 - when there's nothing
    // check switch position for display when customer not logged in
    $gt_sans_check = $db->Execute("SELECT bridge_scion_name, link_tnt_g, link_category_g
                                   FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                   WHERE bm_group_id = 1
                                   ");
    $gt_g_name = $gt_sans_check->fields['bridge_scion_name'];  // the_guest_retail
    $gt_tntg_name = $gt_sans_check->fields['link_tnt_g'];  // guest_retail
    $gt_catg_name = $gt_sans_check->fields['link_category_g'];  // GUEST_RT

    $bt_sans_check = $db->Execute("SELECT bridge_scion_name, link_tnt_g, link_category_g
                                   FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                   WHERE bm_group_id = 4
                                   ");
    $bt_g_name = $bt_sans_check->fields['bridge_scion_name'];  // both_ws_rt
    $bt_tntg_name = $bt_sans_check->fields['link_tnt_g'];  // default both - tnt group price to use (None default is 1 - guest_retail)
    $bt_catg_name = $bt_sans_check->fields['link_category_g'];  // BOTH
    // block 0 - when there's nothing
    // block 1
    // category access based on bridge scion found
    $catgroup_find = $db->Execute("SELECT cat_group_id, cat_group_name, bridge_scion_name
                                   FROM " . TABLE_CATEGORY_GROUPS . "
                                   WHERE bridge_scion_name = '" .$tnt_acc. "' 
                                   ");
    $scion_name_check = $catgroup_find->fields['bridge_scion_name'];  // the_wholesale_group
    $catgroup_scion_match = $catgroup_find->fields['cat_group_id'];  // 3
    $trace_catgroup = $catgroup_find->fields['cat_group_name'];  // WS
    // block 1
    // block 2
    // get TNT Group name and TNT Group ID
    $tntgroup_find = $db->Execute("SELECT bridge_scion_name, tnt_group_name, tnt_group_id
                                   FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                   WHERE bridge_scion_name = '" .$scion_name_check. "' 
                                   ");
    $tnt_scion_name_check = $tntgroup_find->fields['bridge_scion_name'];  // the_wholesale_group
    $tnt_name_check = $tntgroup_find->fields['tnt_group_name'];  // ws_g1
    $tnt_id_check = $tntgroup_find->fields['tnt_group_id'];  // 30
    // block 2
    
    // block 3
    // check found against allowed in BM Manager
    $bm_rule_check = $db->Execute("SELECT link_category_g
                                   FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                   WHERE bridge_scion_name = '" .$tnt_scion_name_check. "' 
                                   ");
    $rule_found = $bm_rule_check->fields['link_category_g'];  // WS
    // block 3

// Switch Rules Applied
if (WS_PRO_CUSTOMER_CAT_DISPLAY == 'Common') {

        // Show guest_retail for all customers BOTH used as extra group available to guest, retail and wholesale groups (after logged in)
        if ($gt_catg_name == 'GUEST_RT') {
        $the_cat_ws_rt_switch = 'AND (c.category_ws_rt_switch = 1 '; // show guest_retail group 1
            //
            if (WS_PRO_SHOW_LIVE_BOTH_CAT == 'Show' && $bt_catg_name == 'BOTH') {
            $the_cat_ws_rt_switch .= 'OR c.category_ws_rt_switch = 4 ';} // show both group 4
            //
        } else { $the_cat_ws_rt_switch = 'AND (c.category_ws_rt_switch = 0 '; } // OFF for all other options

      if ((empty($rule_found)) or $rule_found == 'None') { // NOT logged in - no scion group to find yet
      // add special category settings for - guest - customers here
        // default (none added)
        $the_cat_ws_rt_switch .= ')';

      } else { // LOGGED IN - force Common behaviour based on switch guide
      // add special category settings for - logged in - customers here
      // places to hide duplicate (linked) products
        $the_cat_ws_rt_switch .= 'OR c.category_ws_rt_switch = '.$catgroup_scion_match.' )'; // match LOGGED IN customer tnt group
        // $the_cat_ws_rt_switch .= 'AND c.category_ws_rt_switch != '.$catgroup_scion_match.' )'; // drop duplicates
        // Twitch not needed for core 7 - use for special filters
        // Show both (as a category) only if turned on
            // if (WS_PRO_SHOW_LIVE_BOTH_CAT == 'Show' && $bt_catg_name == 'BOTH') {
            // $the_cat_ws_rt_switch .= 'OR c.category_ws_rt_switch = 4)'; // show both group 4
            // } else { $the_cat_ws_rt_switch .= ')'; } // OFF for all other options
        // Twitch not needed for core 7 - use for special filters
      } 

} elseif (WS_PRO_CUSTOMER_CAT_DISPLAY == 'MultiSite') {

      if ((empty($rule_found)) or $rule_found == 'None') { // NOT logged in - no scion group to find yet
      // add special category settings for - guest - customers here
      // default (none added)
      $the_cat_ws_rt_switch = 'AND (c.category_ws_rt_switch = 0) '; // OFF for all other options

      } else { // LOGGED IN - force Common behaviour based on switch guide
      // Show only logged in group - dynamic
      $the_cat_ws_rt_switch = 'AND (c.category_ws_rt_switch = '.$catgroup_scion_match.')'; // match LOGGED IN customer tnt group
      }
}

$_SESSION['the_cat_ws_rt_switch'] = $the_cat_ws_rt_switch; // pass to live site

return $the_cat_ws_rt_switch;
}


function get_prod_filter($tnt_acc) { // bm_trunk_group_name (the product octopus)
    global $db, $the_prod_ws_rt_switch, $de_found_it_cat, $de_found_it_prod, $prodgroup_scion_match; // $de_found_it_cat, $de_found_it_prod added for testing display tpl_header.php

// This product filter is based on the Bridge Scion Name Groups (as highest searched)
// Output changes based on switch positions, GUEST_RT and BOTH category function can be found in related switches WS_PRO_CUSTOMER_CAT_DISPLAY and WS_PRO_TIERED_MASTER
// Redoc note: Additional filter names have been added for Twitch and 3rd party module integration.

// Prepare for Switch Rules
    // block 0 - when there's nothing
    // check switch position for display when customer not logged in
    $prodgroup_gt_sans_check = $db->Execute("SELECT bridge_scion_name, link_tnt_g, link_category_g
                                   FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                   WHERE bm_group_id = 1 
                                   ");
    $prodgroup_gt_g_name = $prodgroup_gt_sans_check->fields['bridge_scion_name'];  // the_guest_retail
    $prodgroup_gt_tntg_name = $prodgroup_gt_sans_check->fields['link_tnt_g'];  // guest_retail
    $gt_prodg_name = $prodgroup_gt_sans_check->fields['link_category_g'];  // GUEST_RT

    $prodgroup_bt_sans_check = $db->Execute("SELECT bridge_scion_name, link_tnt_g, link_category_g
                                   FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                   WHERE bm_group_id = 4
                                   ");
    $prodgroup_bt_g_name = $prodgroup_bt_sans_check->fields['bridge_scion_name'];  // both_ws_rt
    $prodgroup_bt_tntg_name = $prodgroup_bt_sans_check->fields['link_tnt_g'];  // default both - tnt group price to use (None default is 1 - guest_retail)
    $bt_prodg_name = $prodgroup_bt_sans_check->fields['link_category_g'];  // BOTH
    // block 0 - when there's nothing
    // block 1
    // product access based on bridge scion found
    $prodgroup_find = $db->Execute("SELECT cat_group_id, cat_group_name, bridge_scion_name
                                   FROM " . TABLE_CATEGORY_GROUPS . "
                                   WHERE bridge_scion_name = '" .$tnt_acc. "' 
                                   ");
    $prodgroup_scion_name_check = $prodgroup_find->fields['bridge_scion_name'];  // the_wholesale_group
    $prodgroup_scion_match = $prodgroup_find->fields['cat_group_id'];  // 3
    $trace_prodgroup = $prodgroup_find->fields['cat_group_name'];  // WS
    // block 1
    // block 2
    // get TNT Group name and TNT Group ID
    $prodgroup_tntgroup_find = $db->Execute("SELECT bridge_scion_name, tnt_group_name, tnt_group_id
                                   FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                   WHERE bridge_scion_name = '" .$prodgroup_scion_name_check. "' 
                                   ");
    $prodgroup_tnt_scion_name_check = $prodgroup_tntgroup_find->fields['bridge_scion_name'];  // the_wholesale_group
    $prodgroup_tnt_name_check = $prodgroup_tntgroup_find->fields['tnt_group_name'];  // ws_g1
    $prodgroup_tnt_id_check = $prodgroup_tntgroup_find->fields['tnt_group_id'];  // 30
    // block 2
    // block 3
    // check found against allowed in BM Manager
    $prodgroup_bm_rule_check = $db->Execute("SELECT link_category_g
                                   FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                   WHERE bridge_scion_name = '" .$prodgroup_tnt_scion_name_check. "' 
                                   ");
    $prodgroup_rule_found = $prodgroup_bm_rule_check->fields['link_category_g'];  // WS
    // block 3

// Twitch Product to Category Linked Products
// TWI_PROD_TO_CAT_LINK Associate products to their higher level categories for proper restriction (this stops direct access or guessed link access to restricted products)
// by default this forces stock code to consider linked products (stock behaviour)
// Access Restriction Core v2 - consider linked products
    $find_de_prodID = $db->Execute("SELECT p.master_categories_id, c.categories_id, p.product_ws_rt_switch, c.category_ws_rt_switch
                                    FROM " . TABLE_PRODUCTS . " p
                                    LEFT JOIN  " . TABLE_CATEGORIES . " c
                                    ON p.master_categories_id = c.categories_id
                                    WHERE '".(!isset($_GET['products_id']))."' = p.products_id
                                    ");
    $de_found_it_cat = (!isset($find_de_prodID->fields['category_ws_rt_switch']));
    $de_found_it_prod = (!isset($find_de_prodID->fields['product_ws_rt_switch']));
// Access Restriction Core v2 - consider linked products

// Switch Rules Applied
if (WS_PRO_CUSTOMER_CAT_DISPLAY == 'Common') {

    // prevent direct access or guessed link access to restricted products
    if ( ($de_found_it_cat == $de_found_it_prod) or ($bt_prodg_name == 'BOTH' && $de_found_it_cat == 4) or ($de_found_it_prod == $prodgroup_scion_match) ) { 
    // this filter allows BOTH to be available publicly when the BM link_category_g is set to BOTH only

            // Show guest_retail for all customers BOTH used as extra group available to guest, retail and wholesale groups (after logged in)
            if ($gt_prodg_name == 'GUEST_RT') {
            $the_prod_ws_rt_switch = ' AND (p.product_ws_rt_switch = 1 '; // show guest_retail group 1

                if ($bt_prodg_name == 'BOTH') {
                $the_prod_ws_rt_switch .= ' OR p.product_ws_rt_switch = 4 '; // show both group 4
                }

            } else { $the_prod_ws_rt_switch = ' AND (p.product_ws_rt_switch = 0 '; } // OFF for all other options

        if ((empty($prodgroup_rule_found)) or $prodgroup_rule_found == 'None') { // NOT logged in - no scion group to find yet
        // add special category settings for - guest - customers here
        // default (none added)
        $the_prod_ws_rt_switch .= ')';

        } else { // LOGGED IN - force Common behaviour based on switch guide
        // add special category settings for - logged in - customers here
        
        $the_prod_ws_rt_switch .= ' OR p.product_ws_rt_switch = '.$prodgroup_scion_match.' )'; // match LOGGED IN customer tnt group
        // $the_prod_ws_rt_switch .= 'AND p.product_ws_rt_switch != '.$prodgroup_scion_match.' )'; // drop duplicates
        // Twitch not needed for core 7 - use for special filters
        // Show both (as a category) only if turned on
            // if ($bt_prodg_name == 'BOTH') {
            // $the_prod_ws_rt_switch .= 'OR p.product_ws_rt_switch = 4)'; // show both group 4
            // } else { $the_prod_ws_rt_switch .= ')'; } // OFF for all other options
        // Twitch not needed for core 7 - use for special filters
        }

    // prevent direct access or guessed link access to restricted products
    } else {
    $the_prod_ws_rt_switch = ' AND (p.product_ws_rt_switch = 0)'; }


    } elseif (WS_PRO_CUSTOMER_CAT_DISPLAY == 'MultiSite') {
    
        if ((empty($prodgroup_rule_found)) or $prodgroup_rule_found == 'None') { // NOT logged in - no scion group to find yet
        // add special category settings for - guest - customers here
        // default (none added)
        $the_prod_ws_rt_switch = ' AND (p.product_ws_rt_switch = 0) '; // OFF for all other options

        } else { // LOGGED IN - force Common behaviour based on switch guide
        // Show only logged in group - dynamic
        $the_prod_ws_rt_switch = ' AND (p.product_ws_rt_switch = '.$prodgroup_scion_match.')'; // match LOGGED IN customer tnt group
        }
}

$_SESSION['prod_ws_rt_switch'] = $the_prod_ws_rt_switch; // pass to live site

return $the_prod_ws_rt_switch;
}


function get_tnt_tier_price($product_id) { // (the price octopus)
    global $db;

// Tier Pricing starts here. Only TNT Core Logic Groups have been coded. 
// Redoc Note: This code appears in both admin and live functions currently - it must remain mirrored to function in unison.

// Match Admin - get_catlink_admin_tier_price - fetch pricing tnt group pricing tier directly
    // This method - starting from the product level, allows BM Manager control of the TNT Group base point of pricing or None = p.products_price (default)
    $p_ws_rt_find = $db->Execute("SELECT product_ws_rt_switch
                                    FROM " . TABLE_PRODUCTS . "
                                    WHERE products_id = '" .$product_id. "'
                                  "); // 3
    // $p_ws_rt_found = $p_ws_rt_find->fields['product_ws_rt_switch'];
    $p_ws_rt_found = $p_ws_rt_find->fields['product_ws_rt_switch'] ?? 0;
    
    $catgroup_finded = $db->Execute("SELECT cat_group_name
                                   FROM " . TABLE_CATEGORY_GROUPS . "
                                   WHERE cat_group_id = '" .$p_ws_rt_found. "' " );    
    // $catgroup_founded = $catgroup_finded->fields['cat_group_name'];  // WS
if (isset($catgroup_finded->fields) && is_array($catgroup_finded->fields)) {
    $catgroup_founded = $catgroup_finded->fields['cat_group_name'] ?? '';
} else {
    $catgroup_founded = ''; 
}
    
    $find_trunk = $db->Execute("SELECT link_tnt_g, bridge_scion_name
                                  FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                  WHERE link_category_g = '" .$catgroup_founded. "'
                                  ");
    // $bm_link_cat = $find_trunk->fields['link_tnt_g'];  // ws_g1
    $bm_link_cat = (is_array($find_trunk->fields) && isset($find_trunk->fields['link_tnt_g'])) 
               ? $find_trunk->fields['link_tnt_g'] 
               : '';
    
    // tiered - match tnt_g to tiered price based on higher level group (the_wholesale_group instead of ws_g1)
    // $bscion_link_cat = $find_trunk->fields['bridge_scion_name'];  // the_wholesale_group
    $bscion_link_cat = $find_trunk->fields['bridge_scion_name'] ?? '';
    
    // if BOTH is turned off in BM Manager
    if (empty($bm_link_cat)) { $bm_link_cat = 'None'; }
    // $bm_link_scion_name = $find_trunk->fields['bridge_scion_name'];  // the_wholesale_group 
    $bm_link_scion_name = $find_trunk->fields['bridge_scion_name'] ?? '';
// Match Admin - get_catlink_admin_tier_price - fetch pricing tnt group pricing tier directly


    if (WS_PRO_TIERED_MASTER == 'Split_3_Scions') { // split guest_retail uses products_price/options_values_price, wholesale uses ws_g1 tier6
        // Twitch Wholesale Core Logic
        // Guest Customer uses Product Price (Net) - Only
        // - the_retail_group (ID: 10-29) use product_p_tier1 price - Only 
        // - the_wholesale_group (ID: 30-49) use product_p_tier6 price - Only
        // BOTH category found - price has been bridged - default guest_retail as BOTH group
        // [hard coded pricing bypasses CatGroup system]

        // Get Bridge Scion Name from customer ID - match against allowed or existing scion product table?
        $find_tnt_tier = $db->Execute("SELECT bridge_scion_name
                                      FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                      WHERE tnt_group_id = '" .$_SESSION['tnt_ws']. "'
                                      ");
        $bm_link_scion_name = $find_tnt_tier->fields['bridge_scion_name'];

        /* Add Scion options like this...
        if ($bm_link_scion_name == 'the_guest_retail') { 
        tnt_tier_price = 'p.product_p_tier1'; // force guest_retail to use RT 1 price tier */

        if ($bm_link_scion_name == 'the_retail_group') { 
        $tnt_tier_price = 'p.product_p_tier1'; // force use of only RT 1 price tier
        
        } elseif ($bm_link_scion_name == 'the_wholesale_group') { 
        $tnt_tier_price = 'p.product_p_tier6'; // force use of only WS 1 price tier
        
        } else { // Not included in 3 Scions (GUEST,RT,WS)
        $tnt_tier_price = 'p.products_price'; // return safety if alternate or not defined - default guest_retail price
        // alternate - tnt_tier_price = 'p.product_p_tier1'; // return safety if alternate or not defined - default retail tier1 price
        }


    } elseif (WS_PRO_TIERED_MASTER == 'Tiered') { // guest_retail uses products_price/options_values_price, ws and rt groups are paired to their tnt settings directly
        // Twitch Wholesale Core Logic
        // Guest Customer uses Product Price (Net) - Only
        // All Groups are paired inline with Tiers in WS/RT Group Manager
        // BOTH category found - price has been bridged - force guest_retail as BOTH group
        // [hard coded pricing bypasses CatGroup system]

        if ((empty($bm_link_cat)) or $bm_link_cat == 'None') { // not set - stock price displaying
        $tnt_tier_price = 'p.products_price'; // return safety if alternate or not defined - default guest_retail price if BOTH product/catgroup selected
        } else {
        // need to deal with BOTH using/finding None - default to price and alternate dynamic to check if the two tnt groups match to then match the tiered price
        // force BOTH to use selected TNT Group or None (p.products_price)
        
            if (WS_PRO_TIER_PRICING_BASE == 'TNT_Group') { // Add Tier Pricing Based on Product or TNT_Group
                    $find_tnt_tier = $db->Execute("SELECT tier_pricing_level
                                                  FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                                  WHERE tnt_group_id = '" .$_SESSION['tnt_ws']. "'
                                                  ");
                    $tnt_tier_price = $find_tnt_tier->fields['tier_pricing_level'];
            } else { // Product (default)
                    // linear match
                    $find_tnt_tier = $db->Execute("SELECT tier_pricing_level
                                                  FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                                  WHERE tnt_group_name = '" .$bm_link_cat. "'
                                                  ");
                    $tnt_tier_price = $find_tnt_tier->fields['tier_pricing_level'];
            }
        }

    } else { // stock switch (bypasses CatGroup system)
        $tnt_tier_price = 'p.products_price'; // stock price
    }

return $tnt_tier_price;
}


function get_tnt_tier_price_att($product_id) { // (the attribute price octopus)
    global $db;

// Attribute Tier Pricing starts here. Only TNT Core Logic Groups have been coded. 
// Redoc Note: This code appears in both admin and live functions currently - it must remain mirrored to function in unison.


// Match Admin - get_catlink_admin_tier_price - fetch pricing tnt group pricing tier directly
    // This method - starting from the product level, allows BM Manager control of the TNT Group base point of pricing or None = p.products_price (default)
    $p_ws_rt_find_att = $db->Execute("SELECT product_ws_rt_switch
                                    FROM " . TABLE_PRODUCTS . "
                                    WHERE products_id = '" .$product_id. "'
                                  "); // 3          
    // $p_ws_rt_found_att = $p_ws_rt_find_att->fields['product_ws_rt_switch'] ?? 0; // $p_ws_rt_found_att = $p_ws_rt_find_att->fields['product_ws_rt_switch'];
    // Check if fields is an array and the key exists
if (isset($p_ws_rt_find_att->fields['product_ws_rt_switch'])) {
    $p_ws_rt_found_att = $p_ws_rt_find_att->fields['product_ws_rt_switch'];
} else {
    $p_ws_rt_found_att = 0; // Or a sensible default value
}
    
    $catgroup_finded_att = $db->Execute("SELECT cat_group_name
                                   FROM " . TABLE_CATEGORY_GROUPS . "
                                   WHERE cat_group_id = '" .$p_ws_rt_found_att. "' " );    
//    $catgroup_founded_att = $catgroup_finded_att->fields['cat_group_name'];  // WS
if (isset($catgroup_finded_att->fields['cat_group_name'])) {
    $catgroup_founded_att = $catgroup_finded_att->fields['cat_group_name'];
} else {
    $catgroup_founded_att = 'GUEST_RT'; // Fallback value Default Group
}
    
    $find_trunk_att = $db->Execute("SELECT link_tnt_g, bridge_scion_name
                                  FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                  WHERE link_category_g = '" .$catgroup_founded_att. "'
                                  ");
    // $bm_link_cat_att = $find_trunk_att->fields['link_tnt_g'];  // ws_g1
    $bm_link_cat_att = isset($find_trunk_att->fields['link_tnt_g']) ? $find_trunk_att->fields['link_tnt_g'] : 0;

    // tiered - match tnt_g to tiered price based on higher level group (the_wholesale_group instead of ws_g1)
    $bscion_link_cat_att = $find_trunk_att->fields['bridge_scion_name'];  // the_wholesale_group
    
    // if BOTH is turned off in BM Manager
    if (empty($bm_link_cat_att)) { $bm_link_cat_att = 'None'; }
    $bm_link_scion_name_att = $find_trunk_att->fields['bridge_scion_name'];  // the_wholesale_group 
// Match Admin - get_catlink_admin_tier_price - fetch pricing tnt group pricing tier directly


    if (WS_PRO_TIERED_MASTER == 'Split_3_Scions') { // split guest_retail uses products_price/options_values_price, wholesale uses ws_g1 tier6
        // Twitch Wholesale Core Logic
        // Guest Customer uses Product Price (Net) - Only
        // - the_retail_group (ID: 10-29) use product_p_tier1 price - Only 
        // - the_wholesale_group (ID: 30-49) use product_p_tier6 price - Only
        // BOTH category found - price has been bridged - default guest_retail as BOTH group
        // [hard coded pricing bypasses CatGroup system]

        // Get Bridge Scion Name from customer ID - match against allowed or existing scion product table?
        $find_tnt_tier_att = $db->Execute("SELECT bridge_scion_name
                                      FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                      WHERE tnt_group_id = '" .$_SESSION['tnt_ws']. "'
                                      ");
        $bm_link_scion_name_att = $find_tnt_tier_att->fields['bridge_scion_name'];

        /* Add Scion options like this...
        if ($bm_link_scion_name_att == 'the_guest_retail') { 
        tnt_tier_price_att = 'pa.product_a_tier1'; // force guest_retail to use RT 1 price tier */

        if ($bm_link_scion_name_att == 'the_retail_group') { 
        $tnt_tier_price_att = 'pa.product_a_tier1'; // force use of only RT 1 price tier
        
        } elseif ($bm_link_scion_name_att == 'the_wholesale_group') { 
        $tnt_tier_price_att = 'pa.product_a_tier6'; // force use of only WS 1 price tier
        
        } else { // Not included in 3 Scions (GUEST,RT,WS)
        $tnt_tier_price_att = 'pa.options_values_price'; // return safety if alternate or not defined - default guest_retail price
        // alternate - tnt_tier_price_att = 'pa.product_a_tier1'; // return safety if alternate or not defined - default retail tier1 price
        }

    } elseif (WS_PRO_TIERED_MASTER == 'Tiered') { // guest_retail uses products_price/options_values_price, ws and rt groups are paired to their tnt settings directly
        // Twitch Wholesale Core Logic
        // Guest Customer uses Product Price (Net) - Only
        // All Groups are paired inline with Tiers in WS/RT Group Manager
        // BOTH category found - price has been bridged - force guest_retail as BOTH group
        // [hard coded pricing bypasses CatGroup system]

        if ((empty($bm_link_cat_att)) or $bm_link_cat_att == 'None') { // not set - stock price displaying
        $tnt_tier_price_att = 'pa.options_values_price'; // return safety if alternate or not defined - default guest_retail price if BOTH product/catgroup selected
        } else {
        // need to deal with BOTH using/finding None - default to price and alternate dynamic to check if the two tnt groups match to then match the tiered price
        // force BOTH to use selected TNT Group or None (pa.options_values_price)

            if (WS_PRO_TIER_PRICING_BASE == 'TNT_Group') { // Add Tier Pricing Based on Product or TNT_Group
                    $find_tnt_tier_att = $db->Execute("SELECT tier_pricing_level_att
                                                  FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                                  WHERE tnt_group_id = '" .$_SESSION['tnt_ws']. "'
                                                  ");
                    $tnt_tier_price_att = $find_tnt_tier_att->fields['tier_pricing_level_att'];
            } else { // Product (default)
                    // linear match
                    $find_tnt_tier_att = $db->Execute("SELECT tier_pricing_level_att
                                                  FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                                  WHERE tnt_group_name = '" .$bm_link_cat_att. "'
                                                  ");
                    $tnt_tier_price_att = $find_tnt_tier_att->fields['tier_pricing_level_att'];
            }
        }

    } else { // stock switch (bypasses CatGroup system)
        $tnt_tier_price_att = 'pa.options_values_price'; // stock price
    }

return $tnt_tier_price_att;
}

// Raven 2025 additions




// Raven 2025 additions


} // Master OFF

// EOF leave blank space below this line
