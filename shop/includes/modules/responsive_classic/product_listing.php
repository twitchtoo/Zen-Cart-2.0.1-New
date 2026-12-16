<?php
/**
 * product_listing module
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 Feb 23 Modified in v2.0.0-beta1 $
 * Base8_Obsidian for ZC-2.0.1
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_PRODUCT_LISTING_ADVANCED == 'Show') {
// bof Twitch Product Listing Adv

if (!defined('PRODUCT_LISTING_LAYOUT_STYLE')) define('PRODUCT_LISTING_LAYOUT_STYLE',(isset($_GET['view']) ? $_GET['view'] : 'rows'));
if (!defined('TWI_PRODUCT_LISTING_IMAGE_DISPLAY')) define('TWI_PRODUCT_LISTING_IMAGE_DISPLAY',(isset($_GET['pl_image']) ? $_GET['pl_image'] : 'show_images'));
$pl_image_customer_control = isset($_GET['pl_image'])? $_GET['pl_image']: TWI_PRODUCT_LISTING_IMAGE_DISPLAY;

$row = 0;
$col = 0;
$list_box_contents = [];
$title = '';

$show_submit = zen_run_normal();

$columns_per_row = defined('PRODUCT_LISTING_COLUMNS_PER_ROW') ? (int)PRODUCT_LISTING_COLUMNS_PER_ROW : 1;
if ($columns_per_row < 1) $columns_per_row = 1;
    // rows selected
    $product_listing_layout_style = $columns_per_row > 1 ? 'columns' : 'rows';

if (PRODUCT_LISTING_LAYOUT_STYLE_CUSTOMER == 'Show') {
    // columns selected
    $product_listing_layout_style = isset($_GET['view'])? $_GET['view']: PRODUCT_LISTING_LAYOUT_STYLE;
    // Raven unhide the next line to force column min of 3, otherwise it will use stock Configuration > Product Listing > Rows = 1 or Set Columns Per Row
    // $columns_per_row = 3; // default customer view to 3 columns
}
$css_grid_suffix = '';

// Twitch testing echo $product_listing_layout_style;

$max_results = (int)MAX_DISPLAY_PRODUCTS_LISTING;
if ($product_listing_layout_style == 'columns' && $columns_per_row > 1) {
    $max_results = ($columns_per_row * (int)($max_results/$columns_per_row));
    $css_grid_suffix = '-grid';
}
if ($max_results < 1) $max_results = 1;

$listing_split = new splitPageResults($listing_sql, $max_results, 'p.products_id', 'page');
$zco_notifier->notify('NOTIFY_MODULE_PRODUCT_LISTING_RESULTCOUNT', $listing_split->number_of_rows);

// counter for how many items on the page can use add-to-cart, so we can decide what kinds of submit-buttons to offer in the template
$how_many = 0;


// Begin Row Headings
if ($product_listing_layout_style == 'rows') { // Base8_Obsidian for ZC-2.0.1
    $list_box_contents[0] = array('params' => 'class="productListing-rowheading trace"');
} else {
    $list_box_contents[0] = array(); // columns display using tpl_modules_product_listing.php $grid_sort
}

    $zc_col_count_description = 0;
    $lc_align = '';

// Hide Product Listing Sort Buttons - grid list from specific pages
$hidefromPage = ''; // add page names to the or || list
    if ($current_page_base == 'products_new' 
    || $current_page_base == 'featured_products'
    || $current_page_base == 'specials') {
        $hidefromPage = 'Hide';
    } else {
        $hidefromPage = 'Show';
    }

if (PRODUCT_LISTING_GRID_SORT == 'Show' && SHOW_TWI_PRODUCT_LISTING_ADVANCED == 'Show' && $hidefromPage == 'Show') {
    for ($col = 0, $n = count($column_list); $col < $n; $col++) {
        switch ($column_list[$col]) {
            case 'PRODUCT_LIST_MODEL':
                $lc_text = TABLE_HEADING_MODEL;
                $lc_align = '';
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_NAME':
                $lc_text = TABLE_HEADING_PRODUCTS;
                $lc_align = '';
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_MANUFACTURER':
                $lc_text = TABLE_HEADING_MANUFACTURER;
                $lc_align = '';
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_PRICE':
                $lc_text = TABLE_HEADING_PRICE;
                $lc_align = 'right' . (PRODUCTS_LIST_PRICE_WIDTH > 0 ? '" width="' . PRODUCTS_LIST_PRICE_WIDTH : '');
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_MLIST':
            $lc_text = TABLE_HEADING_THE_LIST_PRICE;
            $lc_align = '';
            $zc_col_count_description++;
            break;
            case 'PRODUCT_LIST_QUANTITY':
                $lc_text = TABLE_HEADING_QUANTITY;
                $lc_align = 'right';
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_WEIGHT':
                $lc_text = TABLE_HEADING_WEIGHT;
                $lc_align = 'right';
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_IMAGE':
                $lc_text = TABLE_HEADING_IMAGE;
                $lc_align = 'center';
                $zc_col_count_description++;
                break;
        }
        // don't count image column in sort
        if (($column_list[$col] != 'PRODUCT_LIST_IMAGE')) {
            $lc_text = zen_create_sort_heading($_GET['sort'] ?? '', $col + 1, $lc_text);
        }


        // this populates the product listing style for display columns
        $list_box_contents[0][$col] = array(
            'align' => $lc_align,
            'params' => 'class="productListing-heading column"',
            'text' => $lc_text
        );
    }
} // grid end
// } // rows end


// Twitch grid handover here
  if ($product_listing_layout_style == 'columns') { // grid sort option
    $grid_sort = $list_box_contents[0]; // Product Listing Adv - Products - Load Data
    $list_box_contents = [];
  }
/* header row above */


// Build row/cell content
$num_products_count = $listing_split->number_of_rows;

if ($num_products_count > 0) {
  $rows = 0;
  $column = 0;
  if ($product_listing_layout_style == 'columns') {
    if ($num_products_count < $columns_per_row || $columns_per_row == 0 ) {
      $col_width = floor(100/$num_products_count) - 0.5;
    } else {
      $col_width = floor(100/$columns_per_row) - 0.5;
    }
  }
  $listing = $db->Execute($listing_split->sql_query);
  $extra_row = 0;
  while (!$listing->EOF) {
    if ($product_listing_layout_style == 'rows') {
        $rows++;

        if ((($rows - $extra_row) / 2) == floor(($rows - $extra_row) / 2)) {
            $list_box_contents[$rows] = array('params' => 'class="productListing-even"');
        } else {
            $list_box_contents[$rows] = array('params' => 'class="productListing-odd"');
        }

        $cur_row = count($list_box_contents) - 1;
// Base8_Obsidian for ZC-2.0.1
      if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_PRODUCT_LISTING_ADVANCED == 'Show') { // Twitch add category path to display output
      $categoryBreadCrumb = zen_output_generated_category_path($listing->fields['master_categories_id']);
      }
    }

    $product_contents = [];

    // Raven Use null coalescing to prevent undefined array key warning
    $linkCpath = $listing->fields['master_categories_id'] ?? '';

    if (!empty($_GET['cPath'])) $linkCpath = $_GET['cPath'];
    if (!empty($_GET['manufacturers_id']) && !empty($_GET['filter_id'])) $linkCpath = $_GET['filter_id'];

    for ($col=0, $n=count($column_list); $col<$n; $col++) {
      $lc_align = '';
      switch ($column_list[$col]) {
        case 'PRODUCT_LIST_MODEL':
        $lc_align = '';
        if ($product_listing_layout_style == 'columns') $lc_align = 'center';
        $lc_text = '<div class="list-model">' . $listing->fields['products_model'] . '</div>';
        break;
        case 'PRODUCT_LIST_NAME':
        $lc_align = '';
        if ($product_listing_layout_style == 'columns') $lc_align = 'center';
        $lc_text = '<h3 class="itemTitle">
            <a href="' . zen_href_link(zen_get_info_page($listing->fields['products_id']), 'cPath=' . zen_get_generated_category_path_rev($linkCpath) . '&products_id=' . $listing->fields['products_id']) . '">' . $listing->fields['products_name'] . '</a>
            </h3>';
        if ((int)PRODUCT_LIST_DESCRIPTION > 0) {
            $lc_text .= '
            <div class="listingDescription">' . zen_trunc_string(zen_clean_html(stripslashes(zen_get_products_description($listing->fields['products_id'], $_SESSION['languages_id']))), PRODUCT_LIST_DESCRIPTION) . '</div>';
        }
        break;
        case 'PRODUCT_LIST_MANUFACTURER':
        $lc_align = '';
        if ($product_listing_layout_style == 'columns') $lc_align = 'center';
        $lc_text = '<a class="list-man" href="' . zen_href_link(FILENAME_DEFAULT, 'manufacturers_id=' . $listing->fields['manufacturers_id']) . '">' . $listing->fields['manufacturers_name'] . '</a>';
        break;
        case 'PRODUCT_LIST_PRICE':
        $lc_price = '<div class="product-price">' . zen_get_products_display_price($listing->fields['products_id']) . '</div>'; // Twitch List Price
        $lc_align = 'right';
        if ($product_listing_layout_style == 'columns') $lc_align = 'center';
        $lc_text =  $lc_price;

        // more info in place of buy now
// bof Twitch Manual Restrict Categories (MRC) Display Banner
// Adjust for advanced search result inverted lookup - advanced search does not handle the cPath during ouput loop
// - this empties the cPath variable as it needs to load this data line by line not by page.

// find the ID relative to the product being displayed in the product listing and advanced search result display
$advsr_mrcCategory = zen_get_generated_category_path_rev($listing->fields['master_categories_id'] ?? '');

    // $found_mrc_category is local but also used within the header which loads first - reset to 0 before db search
    $found_mrc_category = 0; // (cPath replacement/MRC status switch position 0=OFF, 1=ON)
    // find mrc status for this category $categories_query tracer
    // 1 = default ON - this will output live categories with disabled MRC status

    $find_mrcPL = "SELECT c.categories_id, cd.categories_name, c.parent_id, c.categories_image, c.categories_mrc_status
             FROM " . TABLE_CATEGORIES . " c, " . TABLE_CATEGORIES_DESCRIPTION . " cd
             WHERE c.parent_id = 0
             and c.categories_id = cd.categories_id
             and c.categories_status= 1
             and c.categories_mrc_status = 0
             AND c.categories_id = '" . $advsr_mrcCategory . "'
             ".$_SESSION['the_cat_ws_rt_switch']."
             order by c.categories_id";
                   
    $MRC_statusOFF_PL = $db->Execute($find_mrcPL);
if (isset($MRC_statusOFF_PL->fields['categories_id'])) { // if it can't find a category do nothing or find and show
$found_mrc_category = (int)$MRC_statusOFF_PL->fields['categories_id']; } // 1;
// Twitch testing display  echo ' cPath found = '. $advsr_mrcCategory . ' mrc_found = ' . $found_mrc_category . ' <br/>';

// Use this to manually control add to cart display
 if (BASE8_MASTER_SWI == 'ON' && (TWI_MRC_CONTROL_SWITCH == 'Show' && TWI_MRC_SHOW_ADDTOCART == 'Hide')) { 

// Use this to bind banner display with switch position - hide add to cart on product listing when banner showing
 // if (BASE8_MASTER_SWI == 'ON' && ((TWI_MRC_CONTROL_SWITCH == 'Show' && (SHOW_BANNERS_GROUP_SET32 != '' && $banner = zen_banner_exists('dynamic', SHOW_BANNERS_GROUP_SET32) && ($advsr_mrcCategory == $found_mrc_category))) )) { 

        // do not show add-to-cart button on these category landing pages
        $lc_button = '';
        
} else { // stock
// Raven Test  echo $listing->fields['products_qty_box_status']. $listing->fields['product_is_call'] .'<-- deez'; ;
// show add to cart button
        if (zen_requires_attribute_selection($listing->fields['products_id']) or PRODUCT_LIST_PRICE_BUY_NOW == '0') {
          $lc_button = '<a class="list-more" href="' . zen_href_link(zen_get_info_page($listing->fields['products_id']), 'cPath=' . zen_get_generated_category_path_rev($linkCpath) . '&products_id=' . $listing->fields['products_id']) . '">' . MORE_INFO_TEXT . '</a>';
        } else {
          if (PRODUCT_LISTING_MULTIPLE_ADD_TO_CART != 0) {
            if (
                // not a hide qty box product
                $listing->fields['products_qty_box_status'] != 0 &&
                // product type can be added to cart
                zen_get_products_allow_add_to_cart($listing->fields['products_id']) != 'N'
                &&
                // product is not call for price
                $listing->fields['product_is_call'] == 0
                &&
                // product is in stock or customers may add it to cart anyway
                ($listing->fields['products_quantity'] > 0 || SHOW_PRODUCTS_SOLD_OUT_IMAGE == 0) )
            {
              $how_many++;
            }
            // hide quantity box
            if ($listing->fields['products_qty_box_status'] == 0) {
              $lc_button = '<a href="' . zen_href_link($_GET['main_page'], zen_get_all_get_params(array('action')) . 'action=buy_now&products_id=' . $listing->fields['products_id']) . '">' . zen_image_button(BUTTON_IMAGE_BUY_NOW, BUTTON_BUY_NOW_ALT) . '</a>';
            } else {
              $lc_button = '<div class="list-input"><span class="list-addtext">' . TEXT_PRODUCT_LISTING_MULTIPLE_ADD_TO_CART . '</span><input type="text" name="products_id[' . $listing->fields['products_id'] . ']" value="0" size="4" aria-label="' . ARIA_QTY_ADD_TO_CART . '"></div>';
            }
          } else {
// qty box with add to cart button
            if (PRODUCT_LIST_PRICE_BUY_NOW == '2' && $listing->fields['products_qty_box_status'] != 0) {
              $lc_button= '<div class="cart-add">' . zen_draw_form('cart_quantity', zen_href_link($_GET['main_page'], zen_get_all_get_params(array('action')) . 'action=add_product&products_id=' . $listing->fields['products_id']), 'post', 'enctype="multipart/form-data"') . '<input type="text" name="cart_quantity" value="' . (zen_get_buy_now_qty($listing->fields['products_id'])) . '" maxlength="6" size="4" aria-label="' . ARIA_QTY_ADD_TO_CART . '">' . zen_draw_hidden_field('products_id', $listing->fields['products_id']) . zen_image_submit(BUTTON_IMAGE_IN_CART, BUTTON_IN_CART_ALT) . '</form></div>';
            } else {
              $lc_button = '<div class="cart-add"><a href="' . zen_href_link($_GET['main_page'], zen_get_all_get_params(array('action')) . 'action=buy_now&products_id=' . $listing->fields['products_id']) . '">' . zen_image_button(BUTTON_IMAGE_BUY_NOW, BUTTON_BUY_NOW_ALT, 'class="listingBuyNowButton"') . '</a></div>';
            }
          }
        }

        $zco_notifier->notify('NOTIFY_MODULES_PRODUCT_LISTING_PRODUCTS_BUTTON', array(), $listing->fields, $lc_button);

        $the_button = $lc_button;
        $products_link = '<a class="list-more" href="' . zen_href_link(zen_get_info_page($listing->fields['products_id']), 'cPath=' . zen_get_generated_category_path_rev($linkCpath) . '&products_id=' . $listing->fields['products_id']) . '">' . MORE_INFO_TEXT . '</a>';
        $lc_text .= '' . zen_get_buy_now_button($listing->fields['products_id'], $the_button, $products_link) . '' . zen_get_products_quantity_min_units_display($listing->fields['products_id']);
        $lc_text .= '' . (zen_get_show_product_switch($listing->fields['products_id'], 'ALWAYS_FREE_SHIPPING_IMAGE_SWITCH') ? (zen_get_product_is_always_free_shipping($listing->fields['products_id']) ? TEXT_PRODUCT_FREE_SHIPPING_ICON . '' : '') : '') . '<br>';
// Redoc Note: this switch is designed to publish if the initial MRC switches fail to prevent lost sales
} // eof Twitch Manual Restrict Categories (MRC) Display Banner

        break;
        case 'PRODUCT_LIST_MLIST':
        $lc_align = '';
        $lc_text = '<span class="mlist-price">' . TABLE_HEADING_THE_LIST_PRICE . $currencies->format($listing->fields['product_mlist']) . '</span>';
        break;
        case 'PRODUCT_LIST_QUANTITY':
        $lc_align = 'right';
        if ($product_listing_layout_style == 'columns') $lc_align = 'center';
        $lc_text = '<div class="list-quantity">' . $listing->fields['products_quantity'] . '</div>';
        break;
        case 'PRODUCT_LIST_WEIGHT':
        $lc_align = 'right';
        if ($product_listing_layout_style == 'columns') $lc_align = 'center';
        $lc_text = '<div class="list-weight">' . $listing->fields['products_weight'] . '</div>';
        break;
        case 'PRODUCT_LIST_IMAGE':
        $lc_align = 'center';
        if ($listing->fields['products_image'] == '' and PRODUCTS_IMAGE_NO_IMAGE_STATUS == 0) {
          $lc_text = '';
        } else {
          if ($pl_image_customer_control == 'show_images') { 
          $lc_text = '<div class="list-image"><a href="' . zen_href_link(zen_get_info_page($listing->fields['products_id']), 'cPath=' . zen_get_generated_category_path_rev($linkCpath) . '&products_id=' . $listing->fields['products_id']) . '">' . zen_image(DIR_WS_IMAGES . $listing->fields['products_image'], $listing->fields['products_name'], IMAGE_PRODUCT_LISTING_WIDTH, IMAGE_PRODUCT_LISTING_HEIGHT, 'class="listingProductImage"') . '</a></div>';
          } else { $lc_text = ''; } // Raven solved for no images display

//          $lc_text = '<div class="list-image' . $css_grid_suffix . '"><a href="' . zen_href_link(zen_get_info_page($listing->fields['products_id']), 'cPath=' . zen_get_generated_category_path_rev($linkCpath) . '&products_id=' . $listing->fields['products_id']) . '">' . zen_image(DIR_WS_IMAGES . $listing->fields['products_image'], $listing->fields['products_name'], IMAGE_PRODUCT_LISTING_WIDTH, IMAGE_PRODUCT_LISTING_HEIGHT, 'class="listingProductImage"') . '</a></div>';
        }
        break;
      }

      $product_contents[] = $lc_text; // (used in column mode)

      if ($product_listing_layout_style == 'rows') {
        $list_box_contents[$rows][$col] = array('align' => $lc_align,
                                                'params' => 'class="productListing-data"',
                                                'text'  => $lc_text);
//        // add description and match alternating colors
//        if (PRODUCT_LIST_DESCRIPTION > 0) {
//          $rows++;
//          if ($extra_row == 1) {
//            $list_box_description = "productListing-data-description-even";
//            $extra_row=0;
//          } else {
//            $list_box_description = "productListing-data-description-odd";
//            $extra_row=1;
//          }
//          $list_box_contents[$rows][] = array('params' => 'class="' . $list_box_description . '" colspan="' . $zc_col_count_description . '"',
//                                              'text' => zen_trunc_string(zen_clean_html(stripslashes(zen_get_products_description($listing->fields['products_id'], $_SESSION['languages_id']))), PRODUCT_LIST_DESCRIPTION));
//        }
      }
    }

    if ($product_listing_layout_style == 'columns') { // columns selected
      $lc_text = implode('<br>', $product_contents);
      $list_box_contents[$rows][$column] = array('params' => 'class="centerBoxContentsProducts centeredContent back gridlayout"' . ' ' . 'style="width:' . $col_width . '%;"',
                                                 'text'  => $lc_text);
      $column ++;
      if ($column >= $columns_per_row) {
        $column = 0;
        $rows ++;
      }
    }

    $listing->MoveNext();
  }
  $error_categories = false;

} else {

  $list_box_contents = array();

  $list_box_contents[0] = array('params' => 'class="productListing-odd"');
  $list_box_contents[0][] = array('params' => 'class="productListing-data"',
                                              'text' => TEXT_NO_PRODUCTS);

  $error_categories = true;
}



// Base8_Obsidian for ZC-2.0.1
// eof Twitch Product Listing Adv



} else { // stock

$row = 0;
$col = 0;
$list_box_contents = [];
$title = '';
$show_top_submit_button = false;
$show_bottom_submit_button = false;
$error_categories = false;

$show_submit = zen_run_normal();

$columns_per_row = defined('PRODUCT_LISTING_COLUMNS_PER_ROW') ? (int)PRODUCT_LISTING_COLUMNS_PER_ROW : 1;
if (empty($product_listing_layout_style) || !in_array($product_listing_layout_style, ['columns', 'table', 'fluid'])) {
    $product_listing_layout_style = $columns_per_row > 1 ? 'columns' : 'table';
    if (empty($columns_per_row)) {
        $product_listing_layout_style = 'fluid';
    }
}

$max_results = (int)($product_listing_max_results ?? MAX_DISPLAY_PRODUCTS_LISTING);
if ($product_listing_layout_style === 'columns' && $columns_per_row > 1) {
    $max_results = ($columns_per_row * (int)($max_results / $columns_per_row));
}
if ($max_results < 1) $max_results = 1;

$listing_split = new splitPageResults($listing_sql, $max_results, 'p.products_id', 'page');
$zco_notifier->notify('NOTIFY_MODULE_PRODUCT_LISTING_RESULTCOUNT', $listing_split->number_of_rows);

// counter for how many items on the page can use add-to-cart, so we can decide what kinds of submit-buttons to offer in the template
$how_many = 0;

// Begin Row Headings
if ($product_listing_layout_style === 'table' && !empty($show_table_header_row)) {
    $list_box_contents[0] = ['params' => 'class="productListing-rowheading"'];

    $zc_col_count_description = 0;
    for ($col = 0, $n = count($column_list); $col < $n; $col++) {
        $lc_align = '';
        $lc_text = '';
        switch ($column_list[$col]) {
            case 'PRODUCT_LIST_MODEL':
                $lc_text = TABLE_HEADING_MODEL;
                $lc_align = '';
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_NAME':
                $lc_text = TABLE_HEADING_PRODUCTS;
                $lc_align = '';
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_MANUFACTURER':
                $lc_text = TABLE_HEADING_MANUFACTURER;
                $lc_align = '';
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_PRICE':
                $lc_text = TABLE_HEADING_PRICE;
                $lc_align = 'right' . (PRODUCTS_LIST_PRICE_WIDTH > 0 ? '" width="' . PRODUCTS_LIST_PRICE_WIDTH : '');
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_QUANTITY':
                $lc_text = TABLE_HEADING_QUANTITY;
                $lc_align = 'right';
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_WEIGHT':
                $lc_text = TABLE_HEADING_WEIGHT;
                $lc_align = 'right';
                $zc_col_count_description++;
                break;
            case 'PRODUCT_LIST_IMAGE':
                $lc_text = TABLE_HEADING_IMAGE;
                $lc_align = 'center';
                $zc_col_count_description++;
                break;
            default:
                break;
        }

        // Add clickable "sort" links to column headings
        if ($column_list[$col] !== 'PRODUCT_LIST_IMAGE') {
            $lc_text = zen_create_sort_heading($_GET['sort'] ?? '', $col + 1, $lc_text);
        }


        $list_box_contents[0][$col] = [
            'align' => $lc_align,
            'params' => 'class="productListing-heading stock"',
            'text' => $lc_text,
        ];
    }
}


// Build row/cell content

$num_products_count = $listing_split->number_of_rows;

$rows = 0;
$column = 0;
$extra_row = 0;
$skip_sort = false;

if ($num_products_count > 0) {

    // if in fixed-columns mode, calculate column width
    if ($product_listing_layout_style === 'columns') {
        $calc_value = $columns_per_row;
        if ($num_products_count < $columns_per_row || $columns_per_row == 0) {
            $calc_value = $num_products_count;
        }
        $col_width = floor(100 / $calc_value) - 0.5;
    }

    $listing = $db->Execute($listing_split->sql_query);

    // Retrieve all records into an array to allow for sorting and insertion of additional data if needed
    $records = [];
    foreach ($listing as $record) {
        $category_id = !empty($record['categories_id']) ? $record['categories_id'] : $record['master_categories_id'];
        $parent_category_name = trim(zen_get_categories_parent_name($category_id));
        $category_name = trim(zen_get_category_name($category_id, (int)$_SESSION['languages_id']));
        $records[] = array_merge($record,
            [
                'parent_category_name' => (!empty($parent_category_name)) ? $parent_category_name : $category_name,
                'category_name' => $category_name,
//                'products_name' => $record['products_name'],
//                'master_categories_id' => $record['master_categories_id'],
//                'products_sort_order' => $record['products_sort_order'],
            ]);
    }

    if (!empty($_GET['keyword'])) $skip_sort = true;
    // add additional criteria for sort exclusions here if needed

    // SORT ACCORDING TO SPECIAL NEEDS
    if (empty($skip_sort)) {
        // add custom array_multisort code here if needed; otherwise the sort is based on the db query, whose sort order is influenced by index_filters and $_GET parameters
    }
    foreach ($records as $record) {
        if ($product_listing_layout_style === 'table') {
            $rows++;
            // handle even/odd striping if not set already with CSS
            $list_box_contents[$rows] = ['params' => 'class="productListing-' . ((($rows - $extra_row) % 2 == 0) ? 'even' : 'odd') . '"'];
        }

//        if ($product_listing_layout_style !== 'table') {
//            // insert breaks when the category changes
//            if (empty($_GET['manufacturers_id']) || !in_array($current_page_base, ['advanced_search_result'])) {
//                if (!isset($listing_prev_cat)) $listing_prev_cat = '';
//                $listing_current_cat = $record['category_name'];
//                if ($listing_current_cat !== $listing_prev_cat) {
//                    $listing_prev_cat = $listing_current_cat;
//
//                    // category divider
//                    if ($product_listing_layout_style == 'columns') $column = 0;
//                    $rows++;
//                    $list_box_contents[$rows][] = [
//                        'params' => 'class="h3 categoryHeader row row-cols-1 text-left"',
//                        'text' => $listing_current_cat,
//                    ];
//                    $column = 0;
//                    $rows++;
//                }
//            }
//        }

        // Set css classes for "row" wrapper, to allow for fluid grouping of cells based on viewport
        // these defaults are inspired by Bootstrap4, but can be customized to suit your own framework
        if ($product_listing_layout_style === 'fluid') {
            $grid_cards_classes = $grid_product_cards_classes ?? 'row row-clmns-3';
            if (!isset($grid_product_classes_matrix)) {
                // this array is intentionally in reverse order, with largest index first
                $grid_product_classes_matrix = [
                    // for responsive_classic the array index here is in 'pixels', because $center_column_width is in pixels. See tpl_main_page.php
                    '480' => 'row row-clms-1 row-clms-sm-2 row-clms-md-3 row-clms-lg-4 row-clms-xl-6',
                ];
            }

            // determine classes to use based on number of grid-columns used by "center" column. See tpl_main_page.php
            if (isset($center_column_width)) {
                foreach ($grid_product_classes_matrix as $width => $classes) {
                    if ($center_column_width >= $width) {
                        $grid_cards_classes = $classes;
                        break;
                    }
                }
            }
            $list_box_contents[$rows]['params'] = 'class="' . $grid_cards_classes . ' text-center"';
        }

        $product_contents = [];

        $linkCpath = $record['master_categories_id'];
        if (!empty($_GET['cPath'])) $linkCpath = $_GET['cPath'];
        if (!empty($_GET['manufacturers_id']) && !empty($_GET['filter_id'])) $linkCpath = $_GET['filter_id'];

        for ($col = 0, $n = count($column_list); $col < $n; $col++) {
            $lc_align = '';
            $lc_text = '';

            $href = zen_href_link(zen_get_info_page($record['products_id']), 'cPath=' . zen_get_generated_category_path_rev($linkCpath) . '&products_id=' . $record['products_id']);
            $listing_product_name = $record['products_name'] ?? '';
            $listing_description = '';
            if ((int)PRODUCT_LIST_DESCRIPTION > 0) {
                $listing_description = zen_trunc_string(zen_clean_html(stripslashes(zen_get_products_description($record['products_id'], $_SESSION['languages_id']))), PRODUCT_LIST_DESCRIPTION);
                $lc_text .= '<div class="listingDescription">' . $listing_description . '</div>';
            }
            $listing_model = $record['products_model'] ?? '';
            $listing_mfg_name = $record['manufacturers_name'] ?? '';
            $listing_quantity = $record['products_quantity'] ?? 0;
            $listing_weight = $record['products_weight'] ?? 0;
            $listing_mfg_link = zen_href_link(FILENAME_DEFAULT, 'manufacturers_id=' . (int)$record['manufacturers_id']);
            $listing_price = zen_get_products_display_price($record['products_id']);
            $more_info_button = '<a class="moreinfoLink list-more" href="' . $href . '" title="' . $record['products_id'] . '">' . MORE_INFO_TEXT . '</a>';
            $buy_now_link = zen_href_link($_GET['main_page'], zen_get_all_get_params(['action']) . 'action=buy_now&products_id=' . $record['products_id']);
            $buy_now_button = '<a class="" href="' . $buy_now_link . '">' . zen_image_button(BUTTON_IMAGE_BUY_NOW, BUTTON_BUY_NOW_ALT, 'class="listingBuyNowButton"') . '</a>';
            $listing_qty_input_form = zen_draw_form('cart_quantity', zen_href_link($_GET['main_page'], zen_get_all_get_params(array('action')) . 'action=add_product&products_id=' . $record['products_id']), 'post', 'enctype="multipart/form-data"')
                . '<input class="" type="text" name="cart_quantity" value="' . (zen_get_buy_now_qty($record['products_id'])) . '" maxlength="6" size="4" aria-label="' . ARIA_QTY_ADD_TO_CART . '">'
                . '<br>'
                . zen_draw_hidden_field('products_id', $record['products_id'])
                . zen_image_submit(BUTTON_IMAGE_IN_CART, BUTTON_IN_CART_ALT)
                . '</form>';

            $lc_button = '';
            if (zen_requires_attribute_selection($record['products_id']) || PRODUCT_LIST_PRICE_BUY_NOW == '0') {
                // more info in place of buy now
                $lc_button = $more_info_button;
            } else {
                if (PRODUCT_LISTING_MULTIPLE_ADD_TO_CART != 0) {
                    if (
                        // not a hide qty box product
                        $record['products_qty_box_status'] != 0 &&
                        // product type can be added to cart
                        zen_get_products_allow_add_to_cart($record['products_id']) !== 'N'
                        &&
                        // product is not call for price
                        $record['product_is_call'] == 0
                        &&
                        // product is in stock or customers may add it to cart anyway
                        ($listing_quantity > 0 || SHOW_PRODUCTS_SOLD_OUT_IMAGE == 0)
                    ) {
                        $how_many++;
                    }
                    // hide quantity box
                    if ($record['products_qty_box_status'] == 0) {
                        $lc_button = '';
                        $lc_button .= '<div class="cart-add">';
                        $lc_button .= $buy_now_button;
                        $lc_button .= '</div>';
                    } else {
                        $lc_button = '';
                        $lc_button .= '<div class="list-input">';
                        $lc_button .= '<span class="list-addtext">';
                        $lc_button .= TEXT_PRODUCT_LISTING_MULTIPLE_ADD_TO_CART;
                        $lc_button .= '</span>';
                        $lc_button .= '<input class="" type="text" name="products_id[' . $record['products_id'] . ']" value="0" size="4" aria-label="' . ARIA_QTY_ADD_TO_CART . '">';
                        $lc_button .= '</div>';
                    }
                } else {
                    // qty box with add to cart button
                    if (PRODUCT_LIST_PRICE_BUY_NOW == '2' && $record['products_qty_box_status'] != 0) {
                        $lc_button = '';
                        $lc_button .= '<div class="cart-add">';
                        $lc_button .= $listing_qty_input_form;
                        $lc_button .= '</div>';
                    } else {
                        $lc_button = '';
                        $lc_button .= '<div class="cart-add">';
                        $lc_button .= $buy_now_button;
                        $lc_button .= '</div>';
                    }
                }
            }
            $zco_notifier->notify('NOTIFY_MODULES_PRODUCT_LISTING_PRODUCTS_BUTTON', [], $record, $lc_button);


            switch ($column_list[$col]) {
                case 'PRODUCT_LIST_MODEL':
                    $lc_align = 'center';
                    if ($product_listing_layout_style === 'table') $lc_align = '';
                    $lc_text = '';
                    $lc_text .= '<div class="list-model">';
                    //if ($product_listing_layout_style === 'columns') $lc_text .= '<label>' . TABLE_HEADING_MODEL . '</label>';
                    $lc_text .= $listing_model;
                    $lc_text .= '</div>';
                    break;

                case 'PRODUCT_LIST_NAME':
                    $lc_align = 'center';
                    if ($product_listing_layout_style === 'table') $lc_align = '';
                    $lc_text = '<h3 class="itemTitle">
                        <a class="" href="' . $href . '">' . $listing_product_name . '</a>
                        </h3>';

                    if (!empty($listing_description)) {
                        $lc_text .= '<div class="listingDescription">' . $listing_description . '</div>';
                    }
                    break;

                case 'PRODUCT_LIST_MANUFACTURER':
                    $lc_align = 'center';
                    if ($product_listing_layout_style === 'table') $lc_align = '';
                    $lc_text = '';
                    //if ($product_listing_layout_style === 'columns') $lc_text .= '<label>' . TABLE_HEADING_MANUFACTURER . '</label>';
                    $lc_text .= '<a class="mfgLink list-mfg" href="' . $listing_mfg_link . '">' . $listing_mfg_name . '</a>';
                    break;

                case 'PRODUCT_LIST_PRICE':
                    $lc_align = 'center';
                    if ($product_listing_layout_style === 'table') $lc_align = 'right';
                    $lc_text = '';
                    // if ($product_listing_layout_style === 'columns') $lc_text .= '<label>' . TABLE_HEADING_PRICE . '</label>';
                    $lc_text .= '<div class="list-price">';
                    $lc_text .= $listing_price;
                    $lc_text .= '</div>';
//                    $lc_text .= '<br><br>';
                    $lc_text .= zen_get_buy_now_button($record['products_id'], $lc_button, $more_info_button);
//                    $lc_text .= '<br>';
                    $lc_text .= zen_get_products_quantity_min_units_display($record['products_id']);
//                    $lc_text .= '<br>';
                    if (zen_get_show_product_switch($record['products_id'], 'ALWAYS_FREE_SHIPPING_IMAGE_SWITCH')) {
                        if (zen_get_product_is_always_free_shipping($record['products_id'])) {
                            $lc_text .= '<br>';
                            $lc_text .= TEXT_PRODUCT_FREE_SHIPPING_ICON;
//                            $lc_text .= '<br>';
                        }
                    }
                    break;

                case 'PRODUCT_LIST_QUANTITY':
                    $lc_align = 'center';
                    if ($product_listing_layout_style === 'table') $lc_align = 'right';
                    $lc_text = '';
                    $lc_text .= '<div class="list-quantity">';
                    //if ($product_listing_layout_style === 'columns') $lc_text .= '<label>' . TABLE_HEADING_QUANTITY . '</label>';
                    $lc_text .= TEXT_PRODUCTS_QUANTITY . $listing_quantity;
                    $lc_text .= '</div>';
                    break;

                case 'PRODUCT_LIST_WEIGHT':
                    $lc_align = 'center';
                    if ($product_listing_layout_style === 'table') $lc_align = 'right';
                    $lc_text = '';
                    $lc_text .= '<div class="list-weight">';
                    //if ($product_listing_layout_style === 'columns') $lc_text .= '<label>' . TABLE_HEADING_WEIGHT . '</label>';
                    $lc_text .= $listing_weight;
                    $lc_text .= '</div>';
                    break;

                case 'PRODUCT_LIST_IMAGE':
                    $lc_align = 'center';
                    $lc_text = '';
                    if (!empty($record['products_image']) || PRODUCTS_IMAGE_NO_IMAGE_STATUS > 0) {
                        $lc_text .= '<div class="list-image">';
                        $lc_text .= '<a href="' . $href . '" title="' . zen_output_string_protected($listing_product_name) . '">';
                        $lc_text .= zen_image(DIR_WS_IMAGES . $record['products_image'], $listing_product_name, IMAGE_PRODUCT_LISTING_WIDTH, IMAGE_PRODUCT_LISTING_HEIGHT, 'loading="lazy" class="listingProductImage"');
                        $lc_text .= '</a>';
                        $lc_text .= '</div>';
                    }
                    break;
            }

            $product_contents[] = $lc_text; // (used in column/fluid modes)

            if ($product_listing_layout_style === 'table') {
                $list_box_contents[$rows][] = [
                    'align' => $lc_align,
                    'params' => 'class="productListing-data"',
                    'category' => $record['master_categories_id'],
                    'parent_category_name' => $record['parent_category_name'],
                    'category_name' => $record['category_name'],
                    'manufacturers_id' => $record['manufacturers_id'],
                    'manufacturers_name' => $listing_mfg_name,
                    'text' => $lc_text,
                ];
//                // add description
//                if (!empty($listing_description)) {
//                    $rows++;
//                    // match alternating colors
//                    if ($extra_row == 1) {
//                        $tmp_class_name = "productListing-data-description-even";
//                        $extra_row = 0;
//                    } else {
//                        $tmp_class_name = "productListing-data-description-odd";
//                        $extra_row = 1;
//                    }
//                    $list_box_contents[$rows][] = [
//                        'params' => 'class="' . $tmp_class_name . '" colspan="' . $zc_col_count_description . '"',
//                        'text' => $listing_description
//                    ];
//                }
            }
        }

        if ($product_listing_layout_style === 'columns' || $product_listing_layout_style === 'fluid') {
            $lc_text = implode('<br>', $product_contents);
            $style = '';
            if ($product_listing_layout_style === 'columns') {
                $style = ' style="width:' . $col_width . '%;"';
            }
            $grid_product_card_params = $grid_product_card_params ?? 'centerBoxContentsProducts centeredContent back gridlayout';
            $grid_product_wrap_classes = $grid_product_wrap_classes ?? '';
            $list_box_contents[$rows][] = [
                'params' => 'class="' . $grid_product_card_params . '"' . $style,
                'text' => $lc_text,
                'wrap_with_classes' => $grid_product_wrap_classes,
                'card_type' => $product_listing_layout_style,
                'category' => $record['master_categories_id'],
                'parent_category_name' => $record['parent_category_name'],
                'category_name' => $record['category_name'],
                'manufacturers_id' => $record['manufacturers_id'],
                'manufacturers_name' => $listing_mfg_name,
            ];
            if ($product_listing_layout_style === 'columns') {
                $column++;
                if ($column >= $columns_per_row) {
                    $column = 0;
                    $rows++;
                }
            }
        }
    }
} else {
    $list_box_contents = [];
    $list_box_contents[0][] = [
        'params' => 'class="productListing-data"',
        'text' => defined('TEXT_NO_PRODUCTS') ? TEXT_NO_PRODUCTS : 'No products to show.',
    ];
    $error_categories = true;
}
}

if (($how_many > 0 && $show_submit && $num_products_count > 0) && (PRODUCT_LISTING_MULTIPLE_ADD_TO_CART == 1 || PRODUCT_LISTING_MULTIPLE_ADD_TO_CART == 3)) {
    $show_top_submit_button = true;
}
if ($how_many > 0 && $show_submit && $num_products_count > 0 && PRODUCT_LISTING_MULTIPLE_ADD_TO_CART >= 2) {
    $show_bottom_submit_button = true;
}

$zco_notifier->notify('NOTIFY_PRODUCT_LISTING_END', $current_page_base, $list_box_contents, $listing_split, $show_top_submit_button, $show_bottom_submit_button, $show_submit, $how_many);

if ($how_many > 0 && PRODUCT_LISTING_MULTIPLE_ADD_TO_CART != 0 && $show_submit && $num_products_count > 0) {
    // bof: multiple products
    echo zen_draw_form('multiple_products_cart_quantity', zen_href_link(FILENAME_DEFAULT, zen_get_all_get_params(['action']) . 'action=multiple_products_add_product', $request_type), 'post', 'enctype="multipart/form-data"');
}

