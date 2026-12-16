<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 Feb 17 Modified in v2.0.0-beta1 $
 * Base8_Obsidian for ZC-2.0.1
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

if (isset($_GET['pID'])) {
  $products_id = zen_db_prepare_input($_GET['pID']);
}

$redirect_page = (isset($_GET['page'])) ? '&page=' . $_GET['page'] : '';
$redirect_search = (isset($_POST['search'])) ? '&search=' . $_POST['search'] : '';

// Base8_Obsidian for ZC-2.0.1 - Product Traits
if (isset($_POST['edit']) && $_POST['edit'] === 'edit') {
    $action = 'new_product';
// Raven kicks - not working...
// } elseif (($_POST['products_model'] ?? '') . ($_POST['products_model_spoon'] ?? '') . implode('', $_POST['products_url'] ?? '') . implode('', $_POST['products_name'] ?? '') . implode('', $_POST['product_trait_one'] ?? '') . implode('', $_POST['product_trait_two'] ?? '') . implode('', $_POST['product_trait_three'] ?? '') . implode('', $_POST['products_description'] ?? '') === '') {

// stock
} elseif (($_POST['products_model'] ?? '') . implode('', $_POST['products_url'] ?? '') . implode('', $_POST['products_name'] ?? '') . implode('', $_POST['products_description'] ?? '') === '') {
    $messageStack->add_session(ERROR_NO_DATA_TO_SAVE, 'error');
    zen_redirect(zen_href_link(FILENAME_CATEGORY_PRODUCT_LISTING, 'cPath=' . $cPath . '&pID=' . $products_id . $redirect_page . $redirect_search));
} else {
    $products_date_available = zen_db_prepare_input($_POST['products_date_available']);
    if (DATE_FORMAT_DATE_PICKER !== 'yy-mm-dd' && !empty($products_date_available)) {
        $local_fmt = zen_datepicker_format_fordate();
        $dt = DateTime::createFromFormat($local_fmt, $products_date_available);
        $products_date_available = 'null';
        if (!empty($dt)) {
            $products_date_available = $dt->format('Y-m-d');
        }
    }
    $products_date_available = (date('Y-m-d') < $products_date_available) ? $products_date_available : 'null';

    if (!empty($products_id)) { 
        $zco_notifier->notify('NOTIFY_MODULES_UPDATE_PRODUCT_START', ['action' => $action, 'products_id' => $products_id]);
    }

    // Data-cleaning to prevent data-type mismatch errors:
    $products_price_w = $_POST['products_price_w'] ?? '0';  //- Won't be present if wholesale pricing is disabled for the site!
    $products_price_w = ($products_price_w !== '') ? $products_price_w : '0';   //- Don't allow a blank entry
    $sql_data_array = [
        'products_quantity' => convertToFloat($_POST['products_quantity']),
          'inv_prev_qty' => convertToFloat($_POST['inv_prev_qty'] ?? ''),
        'products_type' => (int)$_POST['product_type'],
        'products_model' => zen_db_prepare_input($_POST['products_model']),
        'products_model_spoon' => zen_db_prepare_input($_POST['products_model_spoon'] ?? ''),
          'product_base_cost' => convertToFloat($_POST['product_base_cost'] ?? ''),
        'products_price' => convertToFloat($_POST['products_price']),
        'products_price_w' => zen_db_prepare_input($products_price_w),
          'product_p_tier1' => convertToFloat($_POST['product_p_tier1'] ?? ''),
          'product_p_tier2' => convertToFloat($_POST['product_p_tier2'] ?? ''),
          'product_p_tier3' => convertToFloat($_POST['product_p_tier3'] ?? ''),
          'product_p_tier4' => convertToFloat($_POST['product_p_tier4'] ?? ''),
          'product_p_tier5' => convertToFloat($_POST['product_p_tier5'] ?? ''),
          'product_p_tier6' => convertToFloat($_POST['product_p_tier6'] ?? ''),
          'product_p_tier7' => convertToFloat($_POST['product_p_tier7'] ?? ''),
          'product_p_tier8' => convertToFloat($_POST['product_p_tier8'] ?? ''),
          'product_p_tier9' => convertToFloat($_POST['product_p_tier9'] ?? ''),
          'product_p_tier10' => convertToFloat($_POST['product_p_tier10'] ?? ''),
          'product_mlist' => convertToFloat($_POST['product_mlist'] ?? ''),
        'products_date_available' => $products_date_available,

        'products_weight' => convertToFloat($_POST['products_weight']),
        'products_length' => convertToFloat($_POST['products_length']),
        'products_width' => convertToFloat($_POST['products_width']),
        'products_height' => convertToFloat($_POST['products_height']),
        'product_ships_in_own_box' => (int)($_POST['product_ships_in_own_box'] ?? 0),

        'products_status' => (int)$_POST['products_status'],
        'products_virtual' => (int)$_POST['products_virtual'],
        'products_tax_class_id' => (int)$_POST['products_tax_class_id'],
        'manufacturers_id' => (int)$_POST['manufacturers_id'],
        'products_quantity_order_min' => convertToFloat($_POST['products_quantity_order_min']) == 0 ? 1 : convertToFloat($_POST['products_quantity_order_min']),
        'products_quantity_order_units' => convertToFloat($_POST['products_quantity_order_units']) == 0 ? 1 : convertToFloat($_POST['products_quantity_order_units']),
        'products_priced_by_attribute' => (int)$_POST['products_priced_by_attribute'],
        'product_is_free' => (int)$_POST['product_is_free'],
        'product_is_call' => (int)$_POST['product_is_call'],
        'products_quantity_mixed' => (int)$_POST['products_quantity_mixed'],
        'product_is_always_free_shipping' => (int)$_POST['product_is_always_free_shipping'],
        'products_qty_box_status' => (int)$_POST['products_qty_box_status'],
        'products_quantity_order_max' => convertToFloat($_POST['products_quantity_order_max']),
        'products_sort_order' => (int)$_POST['products_sort_order'],
        'products_discount_type' => (int)$_POST['products_discount_type'],
        'products_discount_type_from' => (int)$_POST['products_discount_type_from'],
        'products_price_sorter' => convertToFloat($_POST['products_price_sorter']),
          'product_ws_rt_switch' => (int)$_POST['product_ws_rt_switch'],
    ];

    $db_filename = zen_limit_image_filename($_POST['products_image'], TABLE_PRODUCTS, 'products_image');
    $sql_data_array['products_image'] = zen_db_prepare_input($db_filename);

// Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2) {
// bof Twitch Additional Product Images
  $db_filename1 = zen_limit_image_filename($_POST['products_image1'], TABLE_PRODUCTS, 'products_image1');
  $sql_data_array['products_image1'] = zen_db_prepare_input($db_filename1);
  
  $db_filename2 = zen_limit_image_filename($_POST['products_image2'], TABLE_PRODUCTS, 'products_image2');
  $sql_data_array['products_image2'] = zen_db_prepare_input($db_filename2);  
  $db_filename3 = zen_limit_image_filename($_POST['products_image3'], TABLE_PRODUCTS, 'products_image3');
  $sql_data_array['products_image3'] = zen_db_prepare_input($db_filename3);
  $db_filename4 = zen_limit_image_filename($_POST['products_image4'], TABLE_PRODUCTS, 'products_image4');
  $sql_data_array['products_image4'] = zen_db_prepare_input($db_filename4);
  $db_filename5 = zen_limit_image_filename($_POST['products_image5'], TABLE_PRODUCTS, 'products_image5');
  $sql_data_array['products_image5'] = zen_db_prepare_input($db_filename5);
  $db_filename6 = zen_limit_image_filename($_POST['products_image6'], TABLE_PRODUCTS, 'products_image6');
  $sql_data_array['products_image6'] = zen_db_prepare_input($db_filename6);
  $db_filename7 = zen_limit_image_filename($_POST['products_image7'], TABLE_PRODUCTS, 'products_image7');
  $sql_data_array['products_image7'] = zen_db_prepare_input($db_filename7);
  $db_filename8 = zen_limit_image_filename($_POST['products_image8'], TABLE_PRODUCTS, 'products_image8');
  $sql_data_array['products_image8'] = zen_db_prepare_input($db_filename8);
// eof Twitch Additional Product Images
}
    $new_image = 'true';

    // when set to none remove from database
    // is out dated for browsers use radio only
    if (isset($_POST['image_delete']) && $_POST['image_delete'] === '1') {
        $sql_data_array['products_image'] = '';
        $new_image = 'false';
    }
// Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2) {
// bof Twitch Additional Product Images
  if (isset($_POST['image_delete1']) && $_POST['image_delete1'] == '1') {
    $sql_data_array['products_image1'] = '';
    $new_image = 'false';
  }
  if (isset($_POST['image_delete2']) && $_POST['image_delete2'] == '1') {
    $sql_data_array['products_image2'] = '';
    $new_image = 'false';
  }
  if (isset($_POST['image_delete3']) && $_POST['image_delete3'] == '1') {
    $sql_data_array['products_image3'] = '';
    $new_image = 'false';
  }
  if (isset($_POST['image_delete4']) && $_POST['image_delete4'] == '1') {
    $sql_data_array['products_image4'] = '';
    $new_image = 'false';
  }
  if (isset($_POST['image_delete5']) && $_POST['image_delete5'] == '1') {
    $sql_data_array['products_image5'] = '';
    $new_image = 'false';
  }
  if (isset($_POST['image_delete6']) && $_POST['image_delete6'] == '1') {
    $sql_data_array['products_image6'] = '';
    $new_image = 'false';
  }
  if (isset($_POST['image_delete7']) && $_POST['image_delete7'] == '1') {
    $sql_data_array['products_image7'] = '';
    $new_image = 'false';
  }
  if (isset($_POST['image_delete8']) && $_POST['image_delete8'] == '1') {
    $sql_data_array['products_image8'] = '';
    $new_image = 'false';
  }
// eof Twitch Additional Product Images
}

    if ($action === 'insert_product') {
        $sql_data_array['products_date_added'] = 'now()';
        $sql_data_array['master_categories_id'] = (int)$current_category_id;

        zen_db_perform(TABLE_PRODUCTS, $sql_data_array);
        $products_id = zen_db_insert_id();

        // reset products_price_sorter for searches etc.
        zen_update_products_price_sorter($products_id);

        $db->Execute(
            "INSERT INTO " . TABLE_PRODUCTS_TO_CATEGORIES . "
                (products_id, categories_id)
             VALUES
                (" . (int)$products_id . ", " . (int)$current_category_id . ")"
        );

        zen_record_admin_activity('New product ' . (int)$products_id . ' added via admin console.', 'info');

        ///////////////////////////////////////////////////////
        //// INSERT PRODUCT-TYPE-SPECIFIC *INSERTS* HERE //////
        ////    *END OF PRODUCT-TYPE-SPECIFIC INSERTS* ////////
        ///////////////////////////////////////////////////////
    } elseif ($action === 'update_product') {
        $sql_data_array['products_last_modified'] = 'now()';
        $sql_data_array['master_categories_id'] = (!empty($_POST['master_category']) && (int)$_POST['master_category'] > 0 ? (int)$_POST['master_category'] : (int)$_POST['master_categories_id']);

        zen_db_perform(TABLE_PRODUCTS, $sql_data_array, 'update', 'products_id = ' . (int)$products_id);

        zen_record_admin_activity('Updated product ' . (int)$products_id . ' via admin console.', 'info');

        // reset products_price_sorter for searches etc.
        zen_update_products_price_sorter((int)$products_id);

        ///////////////////////////////////////////////////////
        //// INSERT PRODUCT-TYPE-SPECIFIC *UPDATES* HERE //////


        ////    *END OF PRODUCT-TYPE-SPECIFIC UPDATES* ////////
        ///////////////////////////////////////////////////////
    }

    $languages = zen_get_languages();
    for ($i = 0, $n = count($languages); $i < $n; $i++) {
        $language_id = $languages[$i]['id'];


// Base8_Obsidian for ZC-2.0.1 - Product Traits
if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') {
    	  $sql_data_array = [
      		'products_name' => zen_db_prepare_input($_POST['products_name'][$language_id]),
      		'products_description' => zen_db_prepare_input($_POST['products_description'][$language_id]),
      		'products_url' => zen_db_prepare_input($_POST['products_url'][$language_id]),
            
      		'product_trait_one' => (isset($_POST['product_trait_one']) ? ((PRODUCT_TRAITS_ONE_TYPE == 'link') ? zen_db_prepare_input($_POST['product_trait_one'][$language_id]) : zen_db_prepare_input($_POST['product_trait_one'])) : ''),
            
      		'product_trait_two' => (isset($_POST['product_trait_two']) ? ((PRODUCT_TRAITS_TWO_TYPE == 'link') ? zen_db_prepare_input($_POST['product_trait_two'][$language_id]) : zen_db_prepare_input($_POST['product_trait_two'])) : ''),
            
       		'product_trait_three' => (isset($_POST['product_trait_three']) ? ((PRODUCT_TRAITS_THREE_TYPE == 'link') ? zen_db_prepare_input($_POST['product_trait_three'][$language_id]) : zen_db_prepare_input($_POST['product_trait_three'])) : ''),
      	];
} else { // stock
        $sql_data_array = [
          'products_name' => zen_db_prepare_input($_POST['products_name'][$language_id]),
          'products_description' => zen_db_prepare_input($_POST['products_description'][$language_id]),
          'products_url' => zen_db_prepare_input($_POST['products_url'][$language_id])
        ];
}
        if ($action === 'insert_product') {
            $insert_sql_data = [
                'products_id' => (int)$products_id,
                'language_id' => (int)$language_id,
            ];

            $sql_data_array = array_merge($sql_data_array, $insert_sql_data);

            zen_db_perform(TABLE_PRODUCTS_DESCRIPTION, $sql_data_array);
        } elseif ($action === 'update_product') {
            zen_db_perform(TABLE_PRODUCTS_DESCRIPTION, $sql_data_array, 'update', 'products_id = ' . (int)$products_id . ' AND language_id = ' . (int)$language_id);
        }
    }

    $zco_notifier->notify('NOTIFY_MODULES_UPDATE_PRODUCT_END', ['action' => $action, 'products_id' => $products_id]);

    zen_redirect(zen_href_link(FILENAME_CATEGORY_PRODUCT_LISTING, 'cPath=' . $cPath . '&pID=' . $products_id . $redirect_page . $redirect_search));
}
