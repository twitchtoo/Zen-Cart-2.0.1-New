<?php // Base8_wsPRO for ZC-2.0.1
/*
 * functions_twitch_ws_pro_admin.php
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

function zen_get_customer_tnt_group($customer_id) { // find tnt group based on customer setting
    global $db; // pass to live site as value
    
    // Find tnt_ws customer account type
    $cust_tnt_group = $db->Execute("SELECT tnt_ws
                                    FROM " . TABLE_CUSTOMERS . "
                                    WHERE customers_id = '" . (int)$customer_id . "'
                                    ");
    $found_cust_tnt_group = $cust_tnt_group->fields['tnt_ws'];
return $found_cust_tnt_group;
}


function zen_get_tnt_group_name($the_tnt_group_id) { // method to name tnt groups
    global $db;

    $tnt_group_find = $db->Execute("SELECT tnt_group_id, tnt_group_name
                                FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                WHERE tnt_group_id = '" .$the_tnt_group_id. "'
                                           " );
    $tnt_grp_id = $tnt_group_find->fields['tnt_group_id'];
    $tnt_grp_name = $tnt_group_find->fields['tnt_group_name'];

 // auto name groups with developer set conditions
 if ($tnt_grp_id =='' or $tnt_grp_id == 0 or $tnt_grp_id == 1 or $tnt_grp_id == 4) { $found_tnt_group_name = '<span class="twitch_ws_rt_orange">'.$tnt_grp_name.'</span>'; } // 'guest_retail'; }
    elseif ($tnt_grp_id == 5) { $found_tnt_group_name = '<span class="twitch_ws_rt_red">'.$tnt_grp_name.'</span>'; } // 'master'; }
    elseif ($tnt_grp_id >=10 && $tnt_grp_id <=19 ) { $found_tnt_group_name = '<span class="twitch_ws_rt_green">'.$tnt_grp_name.'</span>'; } // 'rt_g'; }
    elseif ($tnt_grp_id >=30 && $tnt_grp_id <=39 ) { $found_tnt_group_name = '<span class="twitch_ws_rt_blue">'.$tnt_grp_name.'</span>'; } // 'ws_g'; }
    elseif ($tnt_grp_id >=50 ) { $found_tnt_group_name = '<span class="twitch_ws_rt_purple">'.$tnt_grp_name; } // 'custom_g'; }
    else { $found_tnt_group_name = 'ERROR: None Defined';}
 
return $found_tnt_group_name;
}


function zen_get_tnt_group_details($the_tnt_group_id) { // method to name tnt groups
    global $db;
                    $the_group_query = $db->Execute("SELECT tnt_group_id, tnt_group_name, tnt_group_detail
                                                 FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                                 WHERE tnt_group_id = " . $the_tnt_group_id);
return $the_group_query->fields['tnt_group_id'] .' = '. $the_group_query->fields['tnt_group_name'] . '&nbsp; - ' . $the_group_query->fields['tnt_group_detail'];
}


function zen_check_tnt_acc_requested($tnt_acc_req) {

                if ($tnt_acc_req == 1) { // new retail_guest customer checked the tnt acc create box on create account
                $tnt_acc_msg = '<strong class="TAP_alert">'.TNT_ACC_REQUESTED.'</strong>';
                } else { // status has not been requested
                $tnt_acc_msg = TNT_ACC_REQUESTED_NOT;
                }

return $tnt_acc_msg;
}



function zen_get_customer_tnt_group_names($customer_id) { // method to name tnt groups from customer id
    global $db;

    $tnt_acc_check = zen_get_customer_tnt_group($customer_id);
    $get_tnt_group_details = $db->Execute("SELECT tnt_group_name
                                           FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                           WHERE tnt_group_id = '" .$tnt_acc_check. "'
                                           " );
    $tnt_g_name = $get_tnt_group_details->fields['tnt_group_name'];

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
    elseif ($tnt_acc_check == 5) { $tnt_acc_found = $tnt_g_name; } // 'master'; }
    elseif ($tnt_acc_check >=10 && $tnt_acc_check <=29 ) { $tnt_acc_found = $tnt_g_name; } // 'rt_g'; }
    elseif ($tnt_acc_check >=30 && $tnt_acc_check <=49 ) { $tnt_acc_found = $tnt_g_name; } // 'ws_g'; }
    elseif ($tnt_acc_check >=50 ) { $tnt_acc_found = $tnt_g_name; } // 'custom_g'; }
    else { $tnt_acc_found = 'ERROR: None Defined';}
 
return $tnt_acc_found;
}


function zen_get_customer_tnt_group_details($customer_id) { // get tnt group details/description
    global $db;
    
    $tnt_group_acc = zen_get_customer_tnt_group($customer_id);
    $get_tnt_group_details = $db->Execute("SELECT tnt_group_detail
                                           FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                           WHERE tnt_group_id = '" .$tnt_group_acc. "'
                                           " );
    $tnt_acc_details = $get_tnt_group_details->fields['tnt_group_detail'];
    
return $tnt_acc_details;
}

function zen_tnt_g_colour_three($tnt_id, $customer_id) { // Add more detail to tnt group colour display
    global $db;
    
    $tnt_g_three = zen_get_customer_tnt_group($customer_id);
    $tnt_g_names_three = zen_get_customer_tnt_group_names($customer_id);
    $tnt_g_details_three = zen_get_customer_tnt_group_details($customer_id);
    
if ($tnt_id =='' or $tnt_id == 0 or $tnt_id == 1) { // 'guest_retail'; }    
    $tnt_group_inked_three = '<span class="twitch_ws_rt_orange">'.$tnt_g_three.' = '.$tnt_g_names_three.' - '.$tnt_g_details_three.'</span>';}
    elseif ($tnt_id == 5) { // 'master'; }
    $tnt_group_inked_three = '<span class="twitch_ws_rt_red">'.$tnt_g_three.' = '.$tnt_g_names_three.' - '.$tnt_g_details_three.'</span>';}
    elseif ($tnt_id >=10 && $tnt_id <=19 ) { // 'rt_g'; }
    $tnt_group_inked_three = '<span class="twitch_ws_rt_green">'.$tnt_g_three.' = '.$tnt_g_names_three.' - '.$tnt_g_details_three.'</span>';}
    elseif ($tnt_id >=30 && $tnt_id <=39 ) { // 'ws_g'; }
    $tnt_group_inked_three = '<span class="twitch_ws_rt_blue">'.$tnt_g_three.' = '.$tnt_g_names_three.' - '.$tnt_g_details_three.'</span>';}
    elseif ($tnt_id >=50 ) { // 'custom_g'; }
    $tnt_group_inked_three = '<span class="twitch_ws_rt_purple">'.$tnt_g_three.' = '.$tnt_g_names_three.' - '.$tnt_g_details_three.'</span>';}
    else {
    $tnt_group_inked_three = $tnt_g_three.' = '.$tnt_g_names_three.' - '.$tnt_g_details_three;} // error (guest) or none
    
return $tnt_group_inked_three;
}


function zen_get_catgroup_name($the_catgroup_id) { // method to name tnt groups
    global $db;

    $catgroup_find = $db->Execute("SELECT cat_group_id, cat_group_name
                                FROM " . TABLE_CATEGORY_GROUPS . "
                                WHERE cat_group_id = '" .$the_catgroup_id. "'
                                           " );
    $catgrp_id = $catgroup_find->fields['cat_group_id'] ?? null;  // Raven error undefined array key
    $catgrp_name = $catgroup_find->fields['cat_group_name'] ?? null; // Raven error undefined array key

return $catgrp_name;
}

function zen_display_grey_owl($product_ws_rt_switch) {
    global $db;
    if (empty($product_ws_rt_switch)) { $grey_owl = 'Not Found';} // No data found
    if ($product_ws_rt_switch == 1) { $grey_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_orange">'.TEXT_P_IS_GUEST_RETAIL.'</span>';}
    if ($product_ws_rt_switch == 2) { $grey_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_green">'.TEXT_P_IS_RETAIL.'</span>';}
    if ($product_ws_rt_switch == 3) { $grey_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_blue">'.TEXT_P_IS_WHOLESALE.'</span>';}
    if ($product_ws_rt_switch == 4) { $grey_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_oranger">'.TEXT_P_IS_BOTH.'</span>';}
    if ($product_ws_rt_switch == 5) { $grey_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_red">'.TEXT_P_IS_ADMIN.'</span>';}
    // if ($product_ws_rt_switch >= 10) { $grey_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_purple">'.TEXT_P_IS_CATGROUP.'</span>';}
    if ($product_ws_rt_switch >= 10) { $grey_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_purple">'.zen_get_catgroup_name($product_ws_rt_switch).'</span>';}

return $grey_owl;
}

function zen_display_grey_owl_short($product_ws_rt_switch) {
    global $db;
    if (empty($product_ws_rt_switch)) { $grey_owl_short = 'Not Found';} // No data found
    if ($product_ws_rt_switch == 1) { $grey_owl_short = '<span class="twitch_ws_rt_orange">'.zen_get_catgroup_name($product_ws_rt_switch).' ['.$product_ws_rt_switch.'] '.'</span>';} // GUEST_RETAIL
    if ($product_ws_rt_switch == 2) { $grey_owl_short = '<span class="twitch_ws_rt_green">'.zen_get_catgroup_name($product_ws_rt_switch).' ['.$product_ws_rt_switch.'] '.'</span>';} // RETAIL
    if ($product_ws_rt_switch == 3) { $grey_owl_short = '<span class="twitch_ws_rt_blue">'.zen_get_catgroup_name($product_ws_rt_switch).' ['.$product_ws_rt_switch.'] '.'</span>';} // WHOLESALE
    if ($product_ws_rt_switch == 4) { $grey_owl_short = '<span class="twitch_ws_rt_oranger">'.zen_get_catgroup_name($product_ws_rt_switch).' ['.$product_ws_rt_switch.'] '.'</span>';} // BOTH
    if ($product_ws_rt_switch == 5) { $grey_owl_short = '<span class="twitch_ws_rt_red">'.zen_get_catgroup_name($product_ws_rt_switch).' ['.$product_ws_rt_switch.'] '.'</span>';} // ADMIN
    // if ($product_ws_rt_switch >= 10) { $grey_owl_short = '<span class="twitch_ws_rt_purple">'.TEXT_P_IS_CATGROUP_SHORT.' ['.$product_ws_rt_switch.'] '.'</span>';}
    if ($product_ws_rt_switch >= 10) { $grey_owl_short = '<span class="twitch_ws_rt_purple">'.zen_get_catgroup_name($product_ws_rt_switch).' ['.$product_ws_rt_switch.'] '.'</span>';}

    
return $grey_owl_short;
}

function zen_display_blue_owl($category_ws_rt_switch) {
    global $db;
    if (empty($category_ws_rt_switch)) { $blue_owl = 'Not Found';} // No data found
    if ($category_ws_rt_switch == 1) { $blue_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_orange">'.TEXT_P_IS_GUEST_RETAIL.'</span>';}
    if ($category_ws_rt_switch == 2) { $blue_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_green">'.TEXT_P_IS_RETAIL.'</span>';}
    if ($category_ws_rt_switch == 3) { $blue_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_blue">'.TEXT_P_IS_WHOLESALE.'</span>';}
    if ($category_ws_rt_switch == 4) { $blue_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_oranger">'.TEXT_P_IS_BOTH.'</span>';}
    if ($category_ws_rt_switch == 5) { $blue_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_red">'.TEXT_P_IS_ADMIN.'</span>';}
    // if ($category_ws_rt_switch >= 10) { $blue_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_purple">'.TEXT_P_IS_CATGROUP.'</span>';}
    if ($category_ws_rt_switch >= 10) { $blue_owl = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_purple">'.zen_get_catgroup_name($category_ws_rt_switch).'</span>';}
    

return $blue_owl;
}

function zen_display_blue_owl_short($category_ws_rt_switch) {
    global $db;
    if (empty($category_ws_rt_switch)) { $blue_owl_short = 'Not Found';} // No data found
    if ($category_ws_rt_switch == 1) { $blue_owl_short = '<span class="twitch_ws_rt_orange">'.zen_get_catgroup_name($category_ws_rt_switch).' ['.$category_ws_rt_switch.'] '.'</span>';} // GUEST_RETAIL
    if ($category_ws_rt_switch == 2) { $blue_owl_short = '<span class="twitch_ws_rt_green">'.zen_get_catgroup_name($category_ws_rt_switch).' ['.$category_ws_rt_switch.'] '.'</span>';} // RETAIL
    if ($category_ws_rt_switch == 3) { $blue_owl_short = '<span class="twitch_ws_rt_blue">'.zen_get_catgroup_name($category_ws_rt_switch).' ['.$category_ws_rt_switch.'] '.'</span>';} // WHOLESALE
    if ($category_ws_rt_switch == 4) { $blue_owl_short = '<span class="twitch_ws_rt_oranger">'.zen_get_catgroup_name($category_ws_rt_switch).' ['.$category_ws_rt_switch.'] '.'</span>';} // BOTH
    if ($category_ws_rt_switch == 5) { $blue_owl_short = '<span class="twitch_ws_rt_red">'.zen_get_catgroup_name($category_ws_rt_switch).' ['.$category_ws_rt_switch.'] '.'</span>';} // ADMIN
    // if ($category_ws_rt_switch >= 10) { $blue_owl_short = '<span class="twitch_ws_rt_purple">'.TEXT_P_IS_CATGROUP_SHORT.' ['.$category_ws_rt_switch.'] '.'</span>';}
    if ($category_ws_rt_switch >= 10) { $blue_owl_short = '<span class="twitch_ws_rt_purple">'.zen_get_catgroup_name($category_ws_rt_switch).' ['.$category_ws_rt_switch.'] '.'</span>';}

return $blue_owl_short;
}



function zen_get_prod_ws_rt_switch($products_id) {
    global $db;
    // Find ws_rt_switch position
    $p_ws_rt_find = $db->Execute("SELECT product_ws_rt_switch
                                    FROM " . TABLE_PRODUCTS . "
                                    WHERE products_id = '" . $products_id . "'
                                    ");
    $found_p_ws_rt_switch = $p_ws_rt_find->fields['product_ws_rt_switch'];
// var_dump ($found_p_ws_rt_switch); // Raven testing
    if (empty($found_p_ws_rt_switch)) { $found_p_ws_rt_switch = 'Not Found';} // No data found
    if ($found_p_ws_rt_switch == 1) { $found_p_ws_rt_switch = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_orange">'.TEXT_P_IS_GUEST_RETAIL.'</span>';}
    if ($found_p_ws_rt_switch == 2) { $found_p_ws_rt_switch = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_green">'.TEXT_P_IS_RETAIL.'</span>';}
    if ($found_p_ws_rt_switch == 3) { $found_p_ws_rt_switch = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_blue">'.TEXT_P_IS_WHOLESALE.'</span>';}
    if ($found_p_ws_rt_switch == 4) { $found_p_ws_rt_switch = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_oranger">'.TEXT_P_IS_BOTH.'</span>';}
    if ($found_p_ws_rt_switch == 5) { $found_p_ws_rt_switch = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_red">'.TEXT_P_IS_ADMIN.'</span>';}
    // if ($found_p_ws_rt_switch >= 10) { $found_p_ws_rt_switch = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_purple">'.TEXT_C_IS_CATGROUP.'</span>';}
    if ($found_p_ws_rt_switch >= 10) { $found_p_ws_rt_switch = TEXT_P_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_purple">'.zen_get_catgroup_name($found_p_ws_rt_switch).'</span>';}



return $found_p_ws_rt_switch;
}

function zen_get_cat_ws_rt_switch($categories_id) {
    global $db;
    // Find ws_rt_switch position
    $c_ws_rt_find = $db->Execute("SELECT category_ws_rt_switch
                                    FROM " . TABLE_CATEGORIES . "
                                    WHERE categories_id = '" . $categories_id . "'
                                    ");
    // $found_c_ws_rt_switch = $c_ws_rt_find->fields['category_ws_rt_switch'] ?? ''; // Raven pass empty to fix null error php 8+
    if (empty($found_c_ws_rt_switch)) { $found_c_ws_rt_switch = 'Not Found';} // No data found
    if ($found_c_ws_rt_switch == 1) { $found_c_ws_rt_switch = TEXT_C_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_orange">'.TEXT_C_IS_GUEST_RETAIL.'</span>';}
    if ($found_c_ws_rt_switch == 2) { $found_c_ws_rt_switch = TEXT_C_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_green">'.TEXT_C_IS_RETAIL.'</span>';}
    if ($found_c_ws_rt_switch == 3) { $found_c_ws_rt_switch = TEXT_C_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_blue">'.TEXT_C_IS_WHOLESALE.'</span>';}
    if ($found_c_ws_rt_switch == 4) { $found_c_ws_rt_switch = TEXT_C_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_oranger">'.TEXT_C_IS_BOTH.'</span>';}
    if ($found_c_ws_rt_switch == 5) { $found_c_ws_rt_switch = TEXT_C_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_red">'.TEXT_C_IS_ADMIN.'</span>';}
    // if ($found_c_ws_rt_switch >= 10) { $found_c_ws_rt_switch = TEXT_C_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_purple">'.TEXT_C_IS_CATGROUP.'</span>';}
    if ($found_c_ws_rt_switch >= 10) { $found_c_ws_rt_switch = TEXT_C_IS_CURRENT_SETTING.'<span class="twitch_ws_rt_purple">'.zen_get_catgroup_name($found_c_ws_rt_switch).'</span>';}

return $found_c_ws_rt_switch;
}

// bridge_manager custom pull down lists
function zen_bm_tnt_pull_down($default, $parameters, $selected = '') {
    global $db;
    $select_string = '<select ' . $parameters . '>';
    if ($default != '') {
      // load previous selection
        $select_string .= '<option value="'.$default.'">'.$default.'</option>';
        }
      // first option - None
      if ($default != 'None') { // do not repeat if already set
        $select_string .= '<option value="None">None - Not Linked</option>'; }
      // lookup values
    $classes = $db->Execute("SELECT tnt_group_id, tnt_group_name
                             FROM " . TABLE_TNT_WS_RT_GROUPS . "
                             ORDER BY tnt_group_id");

    while (!$classes->EOF) {
      $select_string .= '<option value="' . $classes->fields['tnt_group_name'] . '"';
      if ($selected == $classes->fields['tnt_group_id']) $select_string .= ' SELECTED';
      $select_string .= '>' . $classes->fields['tnt_group_name'] . '</option>';
      $classes->MoveNext();
    }
    $select_string .= '</select>';

return $select_string;
}

function zen_bm_category_pull_down($default, $parameters, $selected = '') {
    global $db;
    $select_string = '<select ' . $parameters . '>';
    if ($default != '') {
      // load previous selection
        $select_string .= '<option value="'.$default.'">'.$default.'</option>';
        }
      // first option - None
      if ($default != 'None') { // do not repeat if already set
        $select_string .= '<option value="None">None - Not Linked</option>'; }
      // lookup values
    $classes = $db->Execute("SELECT cat_group_id, cat_group_name
                             FROM " . TABLE_CATEGORY_GROUPS . "
                             ORDER BY cat_group_id");

    while (!$classes->EOF) {
      $select_string .= '<option value="' . $classes->fields['cat_group_name'] . '"';
      if ($selected == $classes->fields['cat_group_id']) $select_string .= ' SELECTED';
      $select_string .= '>' . $classes->fields['cat_group_name'] . '</option>';
      $classes->MoveNext();
    }
    $select_string .= '</select>';

return $select_string;
}

function zen_bm_geo_pull_down($default, $parameters, $selected = '') {
    global $db;
    /* $select_string = '<select ' . $parameters . '>';
    if ($default != '') {
      // load previous selection
        $select_string .= '<option value="'.$default.'">'.$default.'</option>';
        }
      // first option - None
      if ($default != 'None') { // do not repeat if already set
        $select_string .= '<option value="None">None - Not Linked</option>'; }
      // lookup values
    $classes = $db->Execute("SELECT geo_group_id, geo_group_name
                             FROM " . TABLE_GEO_GROUPS . "
                             ORDER BY geo_group_id");

    while (!$classes->EOF) {
      $select_string .= '<option value="' . $classes->fields['geo_group_name'] . '"';
      if ($selected == $classes->fields['geo_group_id']) $select_string .= ' SELECTED';
      $select_string .= '>' . $classes->fields['geo_group_name'] . '</option>';
      $classes->MoveNext();
    }
    $select_string .= '</select>'; */

// not installed display
$select_string = '<select '.$parameters.'><option value="Not Installed">Not Installed - Contact Twitch to Install</option>'.'</select>';
//

return $select_string;
}

function zen_bm_reward_pull_down($default, $parameters, $selected = '') {
    global $db;
    /* $select_string = '<select ' . $parameters . '>';
    if ($default != '') {
      // load previous selection
        $select_string .= '<option value="'.$default.'">'.$default.'</option>';
        }
      // first option - None
      if ($default != 'None') { // do not repeat if already set
        $select_string .= '<option value="None">None - Not Linked</option>'; }
      // lookup values
    $classes = $db->Execute("SELECT reward_group_id, reward_group_name
                             FROM " . TABLE_REWARD_GROUPS . "
                             ORDER BY reward_group_id");

    while (!$classes->EOF) {
      $select_string .= '<option value="' . $classes->fields['reward_group_name'] . '"';
      if ($selected == $classes->fields['reward_group_id']) $select_string .= ' SELECTED';
      $select_string .= '>' . $classes->fields['reward_group_name'] . '</option>';
      $classes->MoveNext();
    }
    $select_string .= '</select>'; */

// not installed display
$select_string = '<select '.$parameters.'><option value="Not Installed">Not Installed - Contact Twitch to Install</option>'.'</select>';
//

return $select_string;
}

function zen_bm_custom_pull_down($default, $parameters, $selected = '') {
    global $db;
    /* $select_string = '<select ' . $parameters . '>';
    if ($default != '') {
      // load previous selection
        $select_string .= '<option value="'.$default.'">'.$default.'</option>';
        }
      // first option - None
      if ($default != 'None') { // do not repeat if already set
        $select_string .= '<option value="None">None - Not Linked</option>'; }
      // lookup values
    $classes = $db->Execute("SELECT custom_group_id, custom_group_name
                             FROM " . TABLE_CUSTOM_GROUPS . "
                             ORDER BY custom_group_id");

    while (!$classes->EOF) {
      $select_string .= '<option value="' . $classes->fields['custom_group_name'] . '"';
      if ($selected == $classes->fields['custom_group_id']) $select_string .= ' SELECTED';
      $select_string .= '>' . $classes->fields['custom_group_name'] . '</option>';
      $classes->MoveNext();
    }
    $select_string .= '</select>'; */
    
// not installed display
$select_string = '<select '.$parameters.'><option value="Not Installed">Not Installed - Contact Twitch to Install</option>'.'</select>';
//

return $select_string;
}

function zen_bm_zen_group_pricing_pull_down($default, $parameters, $selected = '') {
    global $db;
    $select_string = '<select ' . $parameters . '>';
    if ($default != '') {
      // load previous selection
        $select_string .= '<option value="'.$default.'">'.$default.'</option>';
        }
      // first option - None
      if ($default != 'None') { // do not repeat if already set
        $select_string .= '<option value="None">None - Not Linked</option>'; }
      // lookup values
    $classes = $db->Execute("SELECT group_id, group_name
                             FROM " . TABLE_GROUP_PRICING . "
                             ORDER BY group_id");

    while (!$classes->EOF) {
      $select_string .= '<option value="' . $classes->fields['group_name'] . '"';
      if ($selected == $classes->fields['group_id']) $select_string .= ' SELECTED';
      $select_string .= '>' . $classes->fields['group_name'] . '</option>';
      $classes->MoveNext();
    }
    $select_string .= '</select>';

return $select_string;
}

function get_catlink_admin_tier_price($products_id) { // (the admin price octopus)
    global $db;

// Admin Tier Pricing starts here. Only TNT Core Logic Groups have been coded.
// Redoc Note: This code appears in both admin and live functions currently - it must remain mirrored to function in unison.

// Match Live Site - get_tnt_tier_price - fetch pricing tnt group pricing tier directly
    // This method - starting from the product level, allows BM Manager control of the TNT Group base point of pricing or None = p.products_price (default)
    $p_ws_rt_find = $db->Execute("SELECT product_ws_rt_switch
                                    FROM " . TABLE_PRODUCTS . "
                                    WHERE products_id = '" .$products_id. "'
                                  "); // 3          
    $p_ws_rt_found = $p_ws_rt_find->fields['product_ws_rt_switch'];
    
    $catgroup_finded = $db->Execute("SELECT cat_group_name
                                   FROM " . TABLE_CATEGORY_GROUPS . "
                                   WHERE cat_group_id = '" .$p_ws_rt_found. "' " );    
    $catgroup_founded = $catgroup_finded->fields['cat_group_name']; // WS
    
    $find_trunk = $db->Execute("SELECT link_tnt_g, bridge_scion_name
                                  FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                  WHERE link_category_g = '" .$catgroup_founded. "'
                                  ");
    $bm_link_cat = $find_trunk->fields['link_tnt_g'] ?? 'None Found'; // ws_g1 

    // tiered - match tnt_g to tiered price based on higher level group (the_wholesale_group instead of ws_g1)
    $bscion_link_cat = $find_trunk->fields['bridge_scion_name'] ?? 'None Found';  // the_wholesale_group
    
    // if BOTH is turned off in BM Manager
    if (empty($bm_link_cat)) { $bm_link_cat = 'None'; }
    $bm_link_scion_name = $find_trunk->fields['bridge_scion_name'] ?? 'None Found';  // the_wholesale_group 
// Match Live Site - get_tnt_tier_price - fetch pricing tnt group pricing tier directly


    if (WS_PRO_TIERED_MASTER == 'Split_3_Scions') { // use RT or WS only based on...
        // Twitch Wholesale Core Logic
        // Guest Customer uses Product Price (Net) - Only
        // - the_retail_group (ID: 10-29) use product_p_tier1 price - Only 
        // - the_wholesale_group (ID: 30-49) use product_p_tier6 price - Only
        // BOTH category found - price has been bridged - default guest_retail as BOTH group
        // [hard coded pricing bypasses CatGroup system]

        /* Add Scion options like this...
        if ($bm_link_scion_name == 'the_guest_retail') { 
        $catlink_admin_tier_price = 'p.product_p_tier1'; // force guest_retail to use RT 1 price tier */

        if ($bm_link_scion_name == 'the_retail_group') { 
        $catlink_admin_tier_price = 'p.product_p_tier1'; // force use of only RT 1 price tier
        
        } elseif ($bm_link_scion_name == 'the_wholesale_group') { 
        $catlink_admin_tier_price = 'p.product_p_tier6'; // force use of only WS 1 price tier
        
        } else { // Not included in 3 Scions (GUEST,RT,WS)
        $catlink_admin_tier_price = 'p.products_price'; // return safety if alternate or not defined - default guest_retail price if BOTH product/catgroup selected
        // alternate - $catlink_admin_tier_price = 'p.product_p_tier1'; // return safety if alternate or not defined - default retail tier1 price
        }

    } elseif (WS_PRO_TIERED_MASTER == 'Tiered') { // tiered switch based on...
        // Twitch Wholesale Core Logic
        // Guest Customer uses Product Price (Net) - Only
        // All Groups are paired inline with Tiers in WS/RT Group Manager
        // ? BOTH category found - price has been bridged - force guest_retail as BOTH group needs warning
        // [hard coded pricing bypasses CatGroup system]

        if ((empty($bm_link_cat)) or $bm_link_cat == 'None') { // not set - stock price displaying
            $catlink_admin_tier_price = 'p.products_price'; // return safety if alternate or not defined - default guest_retail price if BOTH product/catgroup selected

        } else { // linear match

            $find_tnt_tier = $db->Execute("SELECT tier_pricing_level
                                          FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                          WHERE tnt_group_name = '" .$bm_link_cat. "'
                                          ");
            $catlink_admin_tier_price = $find_tnt_tier->fields['tier_pricing_level'];
        }

        } else { // stock switch (bypasses CatGroup system)
            $catlink_admin_tier_price = 'p.products_price'; // stock price
    }

   // Twitch testing - force return WS - // $catlink_admin_tier_price = 'p.product_p_tier6';

return $catlink_admin_tier_price;
}


function get_catlink_admin_tier_price_att($products_id) { // (the admin attribute price octopus)
    global $db;
    // Admin Attribute Tier Pricing starts here. Only TNT Core Logic Groups have been coded.
    // Redoc Note: This code appears in both admin and live functions currently - it must remain mirrored to function in unison.


// Match Admin - get_catlink_admin_tier_price - fetch pricing tnt group pricing tier directly
    // This method - starting from the product level, allows BM Manager control of the TNT Group base point of pricing or None = p.products_price (default)
    $p_ws_rt_find_att = $db->Execute("SELECT product_ws_rt_switch
                                    FROM " . TABLE_PRODUCTS . "
                                    WHERE products_id = '" .$products_id. "'
                                  "); // 3          
    $p_ws_rt_found_att = $p_ws_rt_find_att->fields['product_ws_rt_switch'];
    
    $catgroup_finded_att = $db->Execute("SELECT cat_group_name
                                   FROM " . TABLE_CATEGORY_GROUPS . "
                                   WHERE cat_group_id = '" .$p_ws_rt_found_att. "' " );    
    $catgroup_founded_att = $catgroup_finded_att->fields['cat_group_name'];  // WS
    
    $find_trunk_att = $db->Execute("SELECT link_tnt_g, bridge_scion_name
                                  FROM " . TABLE_BRIDGE_MATRIX_MANAGER . "
                                  WHERE link_category_g = '" .$catgroup_founded_att. "'
                                  ");
    $bm_link_cat_att = $find_trunk_att->fields['link_tnt_g'];  // ws_g1
    
    // tiered - match tnt_g to tiered price based on higher level group (the_wholesale_group instead of ws_g1)
    $bscion_link_cat_att = $find_trunk_att->fields['bridge_scion_name'];  // the_wholesale_group
    
    // if BOTH is turned off in BM Manager
    if (empty($bm_link_cat_att)) { $bm_link_cat_att = 'None'; }
    $bm_link_scion_name_att = $find_trunk_att->fields['bridge_scion_name'];  // the_wholesale_group 
// Match Admin - get_catlink_admin_tier_price - fetch pricing tnt group pricing tier directly

    
    if (WS_PRO_TIERED_MASTER == 'Split_3_Scions') { // Attribute use RT or WS only based on...
        // Twitch Wholesale Core Logic
        // Guest Customer uses Product Price (Net) - Only
        // - the_retail_group (ID: 10-29) use product_p_tier1 price - Only 
        // - the_wholesale_group (ID: 30-49) use product_p_tier6 price - Only
        // BOTH category found - price has been bridged - default guest_retail as BOTH group
        // [hard coded pricing bypasses CatGroup system]

        /* Add more options like this...
        if (bm_link_scion_name_att == 'the_guest_retail') { 
        $catlink_admin_tier_price_att = 'pa.product_a_tier1'; // force guest_retail to use RT 1 price tier */

        if ($bm_link_scion_name_att == 'the_retail_group') { 
        $catlink_admin_tier_price_att = 'pa.product_a_tier1'; // force use of only RT 1 price tier
        
        } elseif ($bm_link_scion_name_att == 'the_wholesale_group') { 
        $catlink_admin_tier_price_att = 'pa.product_a_tier6'; // force use of only WS 1 price tier
        
        } else { // Not included in 3 Scions (GUEST,RT,WS)
        $catlink_admin_tier_price_att = 'pa.options_values_price'; // return safety if alternate or not defined - default guest_retail price
        // alternate - catlink_admin_tier_price_att = 'pa.product_a_tier1'; // return safety if alternate or not defined - default retail tier1 price
        }

    } elseif (WS_PRO_TIERED_MASTER == 'Tiered') { // Attribute tiered switch
        // Twitch Wholesale Core Logic
        // Guest Customer uses Product Price (Net) - Only
        // All Groups are paired inline with Tiers in WS/RT Group Manager
        // BOTH category found - price has been bridged - force guest_retail as BOTH group
        // [hard coded pricing bypasses CatGroup system]

        $find_tnt_tier_att = $db->Execute("SELECT tier_pricing_level_att
                                      FROM " . TABLE_TNT_WS_RT_GROUPS . "
                                      WHERE tnt_group_name = '" .$bm_link_cat_att. "'
                                      ");
        if ((empty($bm_link_cat_att)) or $bm_link_cat_att == 'None') {
         $catlink_admin_tier_price_att = 'pa.options_values_price'; // return safety if alternate or not defined - default guest_retail price if BOTH product/catgroup selected
        } else { // linear match
        $catlink_admin_tier_price_att = $find_tnt_tier_att->fields['tier_pricing_level_att'];
        }

    } else { // stock switch (bypasses CatGroup system)
        $catlink_admin_tier_price_att = 'pa.options_values_price'; // stock price
    }

   // Twitch testing - force return WS - // $catlink_admin_tier_price_att = 'pa.product_a_tier6';

return $catlink_admin_tier_price_att;
}


function get_product_id_for_special($specials_id) {
    global $db;
$get_products_id = $db->Execute("SELECT products_id
                                FROM " . TABLE_SPECIALS . "
                                WHERE specials_id = '" . $specials_id . "'
                                ");
$products_found = $get_products_id->fields['products_id'];                    
return $products_found;
}


function get_customer_tnt_ws_acc_request($tnt_ws, $tnt_ws_acc_request) {
    global $db;

            $check_tnt_acc = $tnt_ws;

        if ($check_tnt_acc == 1) { // guest account can request ws
            
            if (zen_check_tnt_acc_requested($tnt_ws_acc_request == 1)) { // wants ws acc
            $tnt_acc_set = zen_check_tnt_acc_requested($tnt_ws_acc_request);
            } else { $tnt_acc_set = TNT_ACC_REQUESTED_NOT; }
            
        } elseif ($check_tnt_acc >= 10 && $check_tnt_acc <= 29) { // retail groups can request ws
            if (zen_check_tnt_acc_requested($tnt_ws_acc_request == 1)) { // wants ws acc
            $tnt_acc_set = zen_check_tnt_acc_requested($tnt_ws_acc_request);
            } else { $tnt_acc_set = TNT_ACC_REQUESTED_NOT; }
            
        } elseif ($check_tnt_acc >= 30 && $check_tnt_acc <= 49) { // wholesale groups
            if (zen_check_tnt_acc_requested($tnt_ws_acc_request == 1)) { // wants ws acc
            $tnt_acc_set = TNT_ACC_IS_SET_WS; // has ws acc
            } else { $tnt_acc_set = TNT_ACC_REQUESTED_NOT; }
        
        } else {
            if (zen_check_tnt_acc_requested($tnt_ws_acc_request == 1)) { // wants ws acc
            $tnt_acc_set = zen_check_tnt_acc_requested($tnt_ws_acc_request); //'&nbsp;'.zen_get_tnt_group_name($tnt_ws).'&nbsp;'.TNT_ACC_IS_SET; // all other options/groups
            } else { $tnt_acc_set = TNT_ACC_REQUESTED_NOT; }

        }
return $tnt_acc_set;
}


function get_ptype_name($products_type) {
    global $db;
        $find_ptype_name = $db->Execute("SELECT type_name FROM " . TABLE_PRODUCT_TYPES . " WHERE type_id=" . $products_type);
        $ptype_name = $find_ptype_name->fields['type_name'];
return $ptype_name;
}


// EOF leave blank space below this line
