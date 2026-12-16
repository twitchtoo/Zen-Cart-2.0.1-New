<?php
/**
 * Side Box Template
 *
 * @package templateSystem
 * @copyright Copyright 2003-2018 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: Drbyte Sun Jan 7 21:28:50 2018 -0500 Modified in v1.5.6 $
 * Base8_wsPRO for ZC-2.0.1
 */

if (BASE8_MASTER_SWI == 'ON' && LR_NAVCAT_SIDEBOX_SALEMAKER_DISPLAY == 'Show') {
// BOF CUSTOM SALEMAKER CHECK FUNCTION
if (!function_exists('zen_check_category_salemaker')) {
    function zen_check_category_salemaker($cPath_string) {
        global $db;
        // Extract the target category ID from the cPath string (e.g., 'cPath=3_15' becomes 15)
        $path_parts = explode('_', str_replace('cPath=', '', $cPath_string));
        $current_category_id = (int)end($path_parts);
        
        if ($current_category_id <= 0) return false;

        $current_time = date('Y-m-d H:i:s');
        
        // Query active salemaker tables matching the category ID
        $salemaker_query = "SELECT COUNT(*) as total 
                            FROM " . TABLE_SALEMAKER_SALES . " 
                            WHERE sale_status = 1 
                            AND (sale_date_start <= '" . $current_time . "' OR sale_date_start = '0001-01-01 00:00:00')
                            AND (sale_date_end >= '" . $current_time . "' OR sale_date_end = '0001-01-01 00:00:00')
                            AND (
                                sale_categories_all LIKE '%," . $current_category_id . ",%' 
                                OR sale_categories_all LIKE '" . $current_category_id . ",%' 
                                OR sale_categories_all LIKE '%," . $current_category_id . "' 
                                OR sale_categories_all = '" . $current_category_id . "'
                            )";
        
        $result = $db->Execute($salemaker_query);
        return ($result->fields['total'] > 0);
    }
}
// EOF CUSTOM SALEMAKER CHECK FUNCTION
}
 
 if (LR_NAVCAT_SIDEBOX_SELECT == 'DrillDown') {
 // bof Twitch Categories Sidebox Heading Link
  $content = '';
  $content .= '<div id="' . str_replace('_', '-', $box_id . 'ContentDrillDown') . '" class="sideBoxContent"><ul class="list-links">' . "\n";
  for ($i=0, $j=sizeof($box_categories_array); $i<$j; $i++) {
  $catSelected = (isset($catSelected) ? $catSelected : '');
	  if ($box_categories_array[$i]['current'] == '1') {
	  	  // category has been selected // testing - echo ' run current 1 ' ;
		  $catSelected = 'yes'; }

	  if ($catSelected == '') {
	  	  // this is the first pass // testing - echo ' first pass ' ;
		  $catSelected = 'first pass'; }

	  if ($box_categories_array[$i]['top'] == 'true') {
	  	  // do nothing - for future use // testing - echo ' run top ' ;
    }
   $content .= '</ul></div>';
    }

  if (isset($catSelected) && $catSelected == 'first pass') {
  // First code pass block - Display all active categories found in $box_categories_array
  $content = '';
  $content .= '<div id="' . str_replace('_', '-', $box_id . 'CatDrillFirst') . '" class="sideBoxContent"><ul class="list-links">' . "\n";
  for ($i=0, $j=sizeof($box_categories_array); $i<$j; $i++) {
  switch(true) {
  // to make a specific category stand out define a new class in the stylesheet example: A.category-holiday
  // uncomment the select below and set the cPath=3 to the cPath= your_categories_id
  // many variations of this can be done
  //      case ($box_categories_array[$i]['path'] == 'cPath=3'):
  //        $new_style = 'category-holiday';
  //        break;
      case ($box_categories_array[$i]['top'] == 'true'):
        $new_style = 'category-top';
        break;
      case ($box_categories_array[$i]['has_sub_cat']):
        $new_style = 'category-subs';
        break;
      default:
        $new_style = 'category-products';
		break;
    }
         	$content .= '<li><a class="' . $new_style . '" href="' . zen_href_link(FILENAME_DEFAULT, $box_categories_array[$i]['path']) . '">';
        	$content .= $box_categories_array[$i]['name'];
            
if (BASE8_MASTER_SWI == 'ON' && LR_NAVCAT_SIDEBOX_SALEMAKER_DISPLAY == 'Show') {
            // Add Sale Banner - First Pass
            if (zen_check_category_salemaker($box_categories_array[$i]['path'])) {
                $content .= ' <span class="nav-sale-tag" style="color:red; font-weight:bold; margin-left:5px;">Sale!</span>';
            }
}

      // Twitch add category counts to first pass
      if (SHOW_COUNTS == 'true') {
        if ((CATEGORIES_COUNT_ZERO == '1' and $box_categories_array[$i]['count'] == 0) or $box_categories_array[$i]['count'] >= 1) {
          $content .= '<span class="notforward cat-count">' . CATEGORIES_COUNT_PREFIX . $box_categories_array[$i]['count'] . CATEGORIES_COUNT_SUFFIX . '</span>';
        }
      }

     		$content .= '</a>';
     		$content .= '</li>' . "\n";

	 		//$content .= '</ul>first pass complete</div>';
	}			
	 		//$content .= '</div>';
            
 	}

  if (isset($catSelected) && $catSelected == 'yes') {  // Twitch L/R Nav Cat Sidebox Select
  // Selected category code pass block - Display only selected category/sub categories/products
  // testing - echo ' run using yes ';
  $content = "";

  $content .= '<div id="' . str_replace('_', '-', $box_id . 'CatDrill') . '" class="sideBoxContent"><ul class="list-links">' . "\n";
  for ($i=0, $j=sizeof($box_categories_array); $i<$j; $i++) {
    switch(true) {
  // to make a specific category stand out define a new class in the stylesheet example: A.category-holiday
  // uncomment the select below and set the cPath=3 to the cPath= your_categories_id
  // many variations of this can be done
  //      case ($box_categories_array[$i]['path'] == 'cPath=3'):
  //        $new_style = 'category-holiday';
  //        break;
      case ($box_categories_array[$i]['top'] == 'true'):
        $new_style = 'category-top';
        break;
      case ($box_categories_array[$i]['has_sub_cat']):
        $new_style = 'category-subs';
        break;
      default:
        $new_style = 'category-products';
		break;
      }
     if (zen_get_product_types_to_category($box_categories_array[$i]['path']) == 3 or ($box_categories_array[$i]['top'] != 'true' and SHOW_CATEGORIES_SUBCATEGORIES_ALWAYS != 1)) {
        // skip if this is for the document box (==3)
      } else {
//        $content .= '<li><a class="' . $new_style . '" href="' . zen_href_link(FILENAME_DEFAULT, $box_categories_array[$i]['path']) . '">';

      if ($box_categories_array[$i]['current'] == '1') {
        if ($box_categories_array[$i]['has_sub_cat']) {
        	$content .= '<li><a class="' . $new_style . '" href="' . zen_href_link(FILENAME_DEFAULT, $box_categories_array[$i]['path']) . '">';
        	$content .= '<span class="category-subs-parent">' . $box_categories_array[$i]['name'] . '</span>';
        } else {
        	$content .= '<li><a class="' . $new_style . '" href="' . zen_href_link(FILENAME_DEFAULT, $box_categories_array[$i]['path']) . '">';
          	$content .= '<span class="category-subs-selected">' . $box_categories_array[$i]['name'] . '</span>';
        }
if (BASE8_MASTER_SWI == 'ON' && LR_NAVCAT_SIDEBOX_SALEMAKER_DISPLAY == 'Show') {
        // Add Sale Banner - Current Active Drill Down
        if (zen_check_category_salemaker($box_categories_array[$i]['path'])) {
            $content .= ' <span class="nav-sale-tag" style="color:red; font-weight:bold; margin-left:5px;">Sale!</span>';
        }
}
      } else {
	  if ($box_categories_array[$i]['top'] == 'true') {
	  } else {
        	$content .= '<li><a class="' . $new_style . '" href="' . zen_href_link(FILENAME_DEFAULT, $box_categories_array[$i]['path']) . '">';
        	$content .= $box_categories_array[$i]['name'] ;
if (BASE8_MASTER_SWI == 'ON' && LR_NAVCAT_SIDEBOX_SALEMAKER_DISPLAY == 'Show') {
        // Add Sale Banner - Non-Current Drill Down
        if (zen_check_category_salemaker($box_categories_array[$i]['path'])) {
            $content .= ' <span class="nav-sale-tag" style="color:red; font-weight:bold; margin-left:5px;">Sale!</span>';
        }
}
      // Twitch add category counts to last child
      if (SHOW_COUNTS == 'true') {
        if ((CATEGORIES_COUNT_ZERO == '1' and $box_categories_array[$i]['count'] == 0) or $box_categories_array[$i]['count'] >= 1) {
          $content .= '<span class="notforward cat-count">' . CATEGORIES_COUNT_PREFIX . $box_categories_array[$i]['count'] . CATEGORIES_COUNT_SUFFIX . '</span>';
        }
      }

      }}

      if ($box_categories_array[$i]['has_sub_cat']) {
        $content .= CATEGORIES_SEPARATOR;
      }


      $content .= '</a>';
      $content .= '</li>' . "\n";
    }
  }
}  // eof Twitch Categories Sidebox Heading Link
 
   $content .= '</ul></div>';
 
 } else { // stock

  $content = "";

  $content .= '<div id="' . str_replace('_', '-', $box_id . 'Content') . '" class="sideBoxContent"><ul class="list-links">' . "\n";
  for ($i=0, $j=sizeof($box_categories_array); $i<$j; $i++) {
    switch(true) {
// to make a specific category stand out define a new class in the stylesheet example: A.category-holiday
// uncomment the select below and set the cPath=3 to the cPath= your_categories_id
// many variations of this can be done
//      case ($box_categories_array[$i]['path'] == 'cPath=3'):
//        $new_style = 'category-holiday';
//        break;
      case ($box_categories_array[$i]['top'] == 'true'):
        $new_style = 'category-top';
        break;
      case ($box_categories_array[$i]['has_sub_cat']):
        $new_style = 'category-subs';
        break;
      default:
        $new_style = 'category-products';
      }
     if (zen_get_product_types_to_category($box_categories_array[$i]['path']) == 3 or ($box_categories_array[$i]['top'] != 'true' and SHOW_CATEGORIES_SUBCATEGORIES_ALWAYS != 1)) {
        // skip if this is for the document box (==3)
      } else {
        $content .= '<li><a class="' . $new_style . '" href="' . zen_href_link(FILENAME_DEFAULT, $box_categories_array[$i]['path']) . '">';

      if ($box_categories_array[$i]['current']) {
        if ($box_categories_array[$i]['has_sub_cat']) {
          $content .= '<span class="category-subs-parent">' . $box_categories_array[$i]['name'] . '</span>';
        } else {
          $content .= '<span class="category-subs-selected">' . $box_categories_array[$i]['name'] . '</span>';
        }
      } else {
        $content .= $box_categories_array[$i]['name'];
      }
if (BASE8_MASTER_SWI == 'ON' && LR_NAVCAT_SIDEBOX_SALEMAKER_DISPLAY == 'Show') {
      // Add Sale Banner - Stock Layout View
      if (zen_check_category_salemaker($box_categories_array[$i]['path'])) {
          $content .= ' <span class="nav-sale-tag" style="color:red; font-weight:bold; margin-left:5px;">Sale!</span>';
      }
}
      if ($box_categories_array[$i]['has_sub_cat']) {
        $content .= CATEGORIES_SEPARATOR;
      }


      if (SHOW_COUNTS == 'true') {
        if ((CATEGORIES_COUNT_ZERO == '1' and $box_categories_array[$i]['count'] == 0) or $box_categories_array[$i]['count'] >= 1) {
          $content .= '<span class="forward cat-count">' . CATEGORIES_COUNT_PREFIX . $box_categories_array[$i]['count'] . CATEGORIES_COUNT_SUFFIX . '</span>';
        }
      }

      $content .= '</a>';
      $content .= '</li>' . "\n";
    }
  }
  $content .= '</ul></div>';

}

// Product Lists (stock)
$content .= '<div id="' . str_replace('_', '-', $box_id . 'ProductList') . '" class="sideBoxContent"><ul class="list-links">' . "\n";

if (SHOW_CATEGORIES_BOX_SPECIALS == 'true' or SHOW_CATEGORIES_BOX_PRODUCTS_NEW == 'true' or SHOW_CATEGORIES_BOX_FEATURED_PRODUCTS == 'true' or SHOW_CATEGORIES_BOX_PRODUCTS_ALL == 'true') {

// display a separator between categories and links
    if (SHOW_CATEGORIES_SEPARATOR_LINK == '1') {
      $content .= '' . "\n";
    }
    if (SHOW_CATEGORIES_BOX_SPECIALS == 'true') {
// Base8_wsPRO for ZC-2.0.1 Raven kicks filters updated for 2.01
if (WS_PRO_MASTER_SWI == 'ON') {
      $show_this = $db->Execute("SELECT s.products_id from " . TABLE_SPECIALS . " s, " . TABLE_PRODUCTS . " p JOIN ". TABLE_PRODUCTS_TO_CATEGORIES . " p2c, " . TABLE_CATEGORIES . " c WHERE p.products_id = s.products_id AND p.products_id = p2c.products_id AND p2c.categories_id = c.categories_id ".$_SESSION['the_cat_ws_rt_switch']." ".$_SESSION['prod_ws_rt_switch']." AND p.products_status= 1 AND s.status= 1 limit 1");
} else  { // stock
      $show_this = $db->Execute("select s.products_id from " . TABLE_SPECIALS . " s where s.status= 1 limit 1");
}
      if ($show_this->RecordCount() > 0) {
        $content .= '<li><a class="category-links" href="' . zen_href_link(FILENAME_SPECIALS) . '">' . CATEGORIES_BOX_HEADING_SPECIALS . '</a></li>' . "\n";
      }
    }


    if (SHOW_CATEGORIES_BOX_PRODUCTS_NEW == 'true') {
      // display limits
//      $display_limit = zen_get_products_new_timelimit();
      $display_limit = zen_get_new_date_range();
      
if (WS_PRO_MASTER_SWI == 'ON') {
      $show_this = $db->Execute("SELECT p.products_id from " . TABLE_PRODUCTS . " p JOIN ". TABLE_PRODUCTS_TO_CATEGORIES . " p2c, " . TABLE_CATEGORIES . " c WHERE p.products_id = p2c.products_id AND p2c.categories_id = c.categories_id ".$_SESSION['the_cat_ws_rt_switch']." ".$_SESSION['prod_ws_rt_switch']." AND p.products_status= 1 " . $display_limit . " limit 1");

} else  { // stock
      $show_this = $db->Execute("select p.products_id
                                 from " . TABLE_PRODUCTS . " p
                                 where p.products_status = 1 " . $display_limit . " limit 1");
}
      if ($show_this->RecordCount() > 0) {
        $content .= '<li><a class="category-links" href="' . zen_href_link(FILENAME_PRODUCTS_NEW) . '">' . CATEGORIES_BOX_HEADING_WHATS_NEW . '</a></li>' . "\n";
      }
    }
    if (SHOW_CATEGORIES_BOX_FEATURED_PRODUCTS == 'true') {
    
if (WS_PRO_MASTER_SWI == 'ON') {
      $show_this = $db->Execute("SELECT f.products_id from " . TABLE_FEATURED . " f, " . TABLE_PRODUCTS . " p JOIN ". TABLE_PRODUCTS_TO_CATEGORIES . " p2c, " . TABLE_CATEGORIES . " c WHERE p.products_id = f.products_id AND p.products_id = p2c.products_id AND p2c.categories_id = c.categories_id ".$_SESSION['the_cat_ws_rt_switch']." ".$_SESSION['prod_ws_rt_switch']." AND p.products_status= 1 AND f.status= 1 limit 1");
      
} else  { // stock
      $show_this = $db->Execute("select products_id from " . TABLE_FEATURED . " where status= 1 limit 1");
}
      if ($show_this->RecordCount() > 0) {
        $content .= '<li><a class="category-links" href="' . zen_href_link(FILENAME_FEATURED_PRODUCTS) . '">' . CATEGORIES_BOX_HEADING_FEATURED_PRODUCTS . '</a></li>' . "\n";
      }
    }
    if (SHOW_CATEGORIES_BOX_PRODUCTS_ALL == 'true') {
      $content .= '<li><a class="category-links" href="' . zen_href_link(FILENAME_PRODUCTS_ALL) . '">' . CATEGORIES_BOX_HEADING_PRODUCTS_ALL . '</a></li>' . "\n";
    }
  }
  $content .= '</ul></div>';

