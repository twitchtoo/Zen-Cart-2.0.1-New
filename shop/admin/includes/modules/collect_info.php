<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 Feb 23 Modified in v2.0.0-beta1 $
 * Base8_Obsidian for ZC-2.0.1
 */
if (!defined('IS_ADMIN_FLAG')) {
  die('Illegal Access');
}
$parameters = [
  'products_name' => '',
  'products_description' => '',
  'products_url' => '',
  'product_trait_one' => '',
  'product_trait_two' => '',
  'product_trait_three' => '',
  'products_id' => '',
  'products_quantity' => '0',
  'inv_prev_qty' => '0',
  'products_model' => '',
  'products_model_spoon' => '',
  'products_image' => '',
  'products_image1' => '',
  'products_image2' => '',
  'products_image3' => '',
  'products_image4' => '',
  'products_image5' => '',
  'products_image6' => '',
  'products_image7' => '',
  'products_image8' => '',
  'product_base_cost' => '0.0000',
  'products_price' => '0.0000',
  'product_p_tier1' => '0.0000',
  'product_p_tier2' => '0.0000',
  'product_p_tier3' => '0.0000',
  'product_p_tier4' => '0.0000',
  'product_p_tier5' => '0.0000',
  'product_p_tier6' => '0.0000',
  'product_p_tier7' => '0.0000',
  'product_p_tier8' => '0.0000',
  'product_p_tier9' => '0.0000',
  'product_p_tier10' => '0.0000',
  'product_mlist' => '0.0000',
  'products_price_w' => '0',
  'products_virtual' => DEFAULT_PRODUCT_PRODUCTS_VIRTUAL,
  'products_weight' => '0',
   'products_weight_type' => SYSTEM_WEIGHT_UNITS,
   'products_dim_type' => SYSTEM_DIMENSION_UNITS,
  'products_length' => '',
  'products_width' => '',
  'products_height' => '',
  'product_ships_in_own_box' => '',
  'products_date_added' => '',
  'products_last_modified' => '',
  'products_date_available' => '',
  'products_status' => '1',
  'products_tax_class_id' => DEFAULT_PRODUCT_TAX_CLASS_ID,
  'manufacturers_id' => '',
  'products_quantity_order_min' => '1',
  'products_quantity_order_units' => '1',
  'products_priced_by_attribute' => '0',
  'product_is_free' => '0',
  'product_is_call' => '0',
  'products_quantity_mixed' => '1',
  'product_is_always_free_shipping' => DEFAULT_PRODUCT_PRODUCTS_IS_ALWAYS_FREE_SHIPPING,
  'products_qty_box_status' => PRODUCTS_QTY_BOX_STATUS,
  'products_quantity_order_max' => '0',
  'products_sort_order' => '0',
  'products_discount_type' => '0',
  'products_discount_type_from' => '0',
  'products_price_sorter' => '0',
  'master_categories_id' => '',
];

$pInfo = new objectInfo($parameters);

if (isset($_GET['pID']) && empty($_POST)) {
  $product = $db->Execute("SELECT pd.products_name, pd.products_description, pd.products_url,
								  pd.product_trait_one, pd.product_trait_two, pd.product_trait_three,
                                  p.*,
                                  date_format(p.products_date_available, '" .  zen_datepicker_format_forsql() . "') as products_date_available
                           FROM " . TABLE_PRODUCTS . " p,
                                " . TABLE_PRODUCTS_DESCRIPTION . " pd
                           WHERE p.products_id = " . (int)$_GET['pID'] . "
                           AND p.products_id = pd.products_id
                           AND pd.language_id = " . (int)$_SESSION['languages_id']);

  $pInfo->updateObjectInfo($product->fields);
  $pInfo->product_type = $pInfo->products_type;
} elseif (!empty($_POST)) {
  $pInfo->updateObjectInfo($_POST);
  if (isset($_GET['pID'])) {
     $pInfo->products_id = (int)$_GET['pID'];
  }
  if (isset($pInfo->cPath)) {
      $pInfo->master_categories_id = $pInfo->cPath;
  }
  $products_name = $_POST['products_name'] ?? '';
  $products_description = $_POST['products_description'] ?? '';
  $products_url = $_POST['products_url'] ?? '';
  if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') {
      if (PRODUCT_TRAITS_ONE_TYPE == 'link') { $product_trait_one = $_POST['product_trait_one'] ?? ''; } else { $_POST['product_trait_one'] ?? ''; }
      if (PRODUCT_TRAITS_TWO_TYPE == 'link') { $product_trait_two = $_POST['product_trait_two'] ?? ''; } else { $_POST['product_trait_two'] ?? ''; }
      if (PRODUCT_TRAITS_THREE_TYPE == 'link') { $product_trait_three = $_POST['product_trait_three'] ?? '' ; } else { $_POST['product_trait_three'] ?? ''; }
  }
}

$category_lookup = $db->Execute("SELECT *
                                 FROM " . TABLE_CATEGORIES . " c,
                                      " . TABLE_CATEGORIES_DESCRIPTION . " cd
                                 WHERE c.categories_id = " . (int)$current_category_id . "
                                 AND c.categories_id = cd.categories_id
                                 AND cd.language_id = " . (int)$_SESSION['languages_id']);
if (!$category_lookup->EOF) {
  $cInfo = new objectInfo($category_lookup->fields);
} else {
  $cInfo = new objectInfo([]);
}

$manufacturers_array = [
    [
    'id' => '',
    'text' => TEXT_NONE,
    ]
];

if (empty($_POST)) { // FAST TRACK: Bypasses compiling inventory selector lists on page validation transitions
    $manufacturers = $db->Execute("SELECT manufacturers_id, manufacturers_name
                                   FROM " . TABLE_MANUFACTURERS . "
                                   ORDER BY manufacturers_name");
    foreach ($manufacturers as $manufacturer) {
      $manufacturers_array[] = [
        'id' => $manufacturer['manufacturers_id'],
        'text' => $manufacturer['manufacturers_name'],
      ];
    }
}
/* $manufacturers_array = [
    [
    'id' => '',
    'text' => TEXT_NONE,
    ]
];
$manufacturers = $db->Execute("SELECT manufacturers_id, manufacturers_name
                               FROM " . TABLE_MANUFACTURERS . "
                               ORDER BY manufacturers_name");
foreach ($manufacturers as $manufacturer) {
  $manufacturers_array[] = [
    'id' => $manufacturer['manufacturers_id'],
    'text' => $manufacturer['manufacturers_name'],
  ];
} */

// set to out of stock if categories_status is off and new product or existing products_status is off
if (zen_get_categories_status($current_category_id) == 0 && $pInfo->products_status != 1) {
  $pInfo->products_status = 0;
}
?>
<div class="container-fluid BlackRaven">
<?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_TAP_THUMB == 'Show') { // Base8_wsPRO for ZC-2.0.1 - product additional actions button ?>
    <div class="row">
        <div class="text-center">
        <h2 class="BlackRaven"><?php echo TEXT_PTYPE_PRODUCT_GENERAL; ?></h2>
        </div>
    </div>
    <?php if (isset($_GET['pID'])) { ?>
    <div class="row">
        <div class="col-sm-3 text-left">
        <div class="dropdown">
            <button class="btn btn-default dropdown-toggle" type="button" id="menu1" data-toggle="dropdown">
            <?php echo BUTTON_ADDITITONAL_ACTIONS; ?>
            <span class="caret"></span>
            </button>
            <ul class="dropdown-menu" role="menu" aria-labelledby="menu1">
                <li role="presentation"><a role="menuitem" href="<?php echo zen_href_link (FILENAME_ATTRIBUTES_CONTROLLER, '&products_filter=' . $_GET['pID'] . '&current_category_id=' . $current_category_id, 'NONSSL'); ?>"><?php echo IMAGE_EDIT_ATTRIBUTES; ?></a></li>
                <li role="presentation"><a role="menuitem" href="<?php echo zen_href_link(FILENAME_PRODUCTS_TO_CATEGORIES, '&products_filter=' . $_GET['pID']); ?>"><?php echo IMAGE_PRODUCTS_TO_CATEGORIES; ?></a></li>
            </ul>
        </div>
        </div>
    </div>
    <?php } ?>
<?php } ?>
    <?php
    echo zen_draw_form('new_product', FILENAME_PRODUCT, 'cPath=' . $current_category_id . (isset($_GET['pID']) ? '&pID=' . $_GET['pID'] : '') . '&action=new_product_preview' . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '') . ( (isset($_GET['search']) && !empty($_GET['search'])) ? '&search=' . $_GET['search'] : '') . ( (isset($_POST['search']) && !empty($_POST['search']) && empty($_GET['search'])) ? '&search=' . $_POST['search'] : ''), 'post', 'enctype="multipart/form-data" class="form-horizontal"');
    if (isset($product_type)) {
      echo zen_draw_hidden_field('product_type', $product_type);
    }
    ?>




<?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_TAP_THUMB == 'Show') { // Category and Product Image Heading
    $tap_display_p_imgfile = DIR_WS_CATALOG_IMAGES . $pInfo->products_image; 
    
    // FAST TRACK: If it's a form post submission to preview, skip hitting the physical server storage links entirely
    if (!empty($_POST)) {
        $tap_p_image_found = ($pInfo->products_image != '') ? 'true' : 'false';
    } else {
        // Only verify exact storage tracks on fresh editing layout loads
        $tap_find_p_imgfile = DIR_FS_CATALOG_IMAGES . $pInfo->products_image;
        $tap_p_image_found = (!empty($pInfo->products_image) && is_file($tap_find_p_imgfile)) ? 'true' : 'false';
    }

    // Base8_Obsidian - Fast execution track for additional slots
    if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2 && ADDITIONAL_IMAGES_ADMIN_EDITPRODUCT == 'Show') {
        for ($imgNum = 1; $imgNum <= 8; $imgNum++) {
            $propName = "products_image" . $imgNum;
            $foundFlag = "tap_p_image_found" . $imgNum;
            
            if (!empty($_POST)) {
                $$foundFlag = ($pInfo->$propName != '') ? 'true' : 'false';
            } else {
                $fsPath = DIR_FS_CATALOG_IMAGES . $pInfo->$propName;
                $$foundFlag = (!empty($pInfo->$propName) && is_file($fsPath)) ? 'true' : 'false';
            }
        }
    } // End Twitch Additional Product Images
?>
<div class="form-group">
    <div class="col-sm-3 text-right">
    <?php echo TAP_CATIMG_TITLE.'&nbsp;'.($cInfo->categories_image != '' ? zen_image(DIR_WS_CATALOG_IMAGES . $cInfo->categories_image, $cInfo->categories_name, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) : zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $cInfo->categories_name, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) ); ?>
    </div>
    <div class="col-sm-4">
        <h3><?php echo sprintf(TEXT_NEW_PRODUCT, zen_output_generated_category_path($current_category_id)); ?></h3>
        <?php if (isset($_GET['pID'])) { echo '<h3 class="BlackRaven">'.TAP_PRODID_TITLE. (int)$_GET['pID'] .'</h3>'; } ?>
    </div>
    <div class="col-sm-4 text-right">
<?php 
      if ($pInfo->products_image != '' && $tap_p_image_found == 'true') { 
        echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT);
        echo '<br/>' . $tap_display_p_imgfile;  
      } elseif ($pInfo->products_image != '' && $tap_p_image_found == 'false') { 
        echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_display_p_imgfile;
      } else { 
        echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, '', ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT);
      } 
?>
    </div>
</div>










<?php } else { // stock ?>
  <h3 class="col-sm-11 BlackRaven"><?php echo sprintf(TEXT_NEW_PRODUCT, zen_output_generated_category_path($current_category_id)); ?></h3>
  <div class="col-sm-1"><?php echo zen_info_image($cInfo->categories_image, $cInfo->categories_name, HEADING_IMAGE_WIDTH, HEADING_IMAGE_HEIGHT); ?></div>
<?php } ?>
    <div class="floatButton text-right">
      <button type="submit" class="btn btn-primary"><?php echo IMAGE_PREVIEW; ?></button>&nbsp;&nbsp;<a href="<?php echo zen_href_link(FILENAME_CATEGORY_PRODUCT_LISTING, 'cPath=' . $current_category_id . (isset($_GET['pID']) ? '&pID=' . $_GET['pID'] : '') . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '') . ( (isset($_GET['search']) && !empty($_GET['search'])) ? '&search=' . $_GET['search'] : '') . ( (isset($_POST['search']) && !empty($_POST['search']) && empty($_GET['search'])) ? '&search=' . $_POST['search'] : '')); ?>" class="btn btn-default" role="button"><i class="fa-solid fa-xmark"></i>&nbsp;<?php echo IMAGE_CANCEL; ?></a>
    </div>
<?php if (WS_PRO_MASTER_SWI == 'ON' && WS_PRO_WS_RT_PCONTROL == 'Show') { ?>
  <div class="form-group p_grey_owl DarkBack"> 
      <?php if (isset($_GET['pID'])) {
            echo zen_get_prod_ws_rt_switch($_GET['pID']); // show current setting
            } else {
            echo NEWPRODUCT_GROUP_DISPLAY; } // new product ?>
  </div>
    <div class="form-group">
      <?php echo zen_draw_label(TEXT_P_WS_RT_SWITCH, 'product_ws_rt_switch', 'class="col-sm-3 control-label"'); ?> 
    <div class="col-sm-9 col-md-6">
        <!-- Twitch optional static radio buttons
        <label class="radio-inline"><?php // echo zen_draw_radio_field('product_ws_rt_switch', '1', ($pInfo->product_ws_rt_switch == 1)) . TEXT_P_IS_RETAIL; ?></label>
        <label class="radio-inline"><?php // echo zen_draw_radio_field('product_ws_rt_switch', '2', ($pInfo->product_ws_rt_switch == 2)) . TEXT_P_IS_WHOLESALE; ?></label>
        <label class="radio-inline"><?php // echo zen_draw_radio_field('product_ws_rt_switch', '3', ($pInfo->product_ws_rt_switch == 3)) . TEXT_P_IS_BOTH; ?></label>
        <label class="radio-inline"><?php // echo zen_draw_radio_field('product_ws_rt_switch', '4', ($pInfo->product_ws_rt_switch == 4)) . TEXT_P_IS_ADMIN; ?></label>
        <label class="radio-inline"><?php // echo zen_draw_radio_field('product_ws_rt_switch', '10', ($pInfo->product_ws_rt_switch == 10)) . TEXT_P_IS_CATGROUP; ?></label> -->


<?php // Raven - upgrades.
// 1. Build the list (Always needed, otherwise the menu is empty on refresh)
$category_array = array(array('id' => '0', 'text' => 'Please Select'));
$catgroup_name_query = (WS_PRO_USE_DEFAULT_CORE_LOGIC == 'ON') 
    ? "SELECT cat_group_id, cat_group_name FROM " . TABLE_CATEGORY_GROUPS 
    : "SELECT cat_group_id, cat_group_name FROM " . TABLE_CATEGORY_GROUPS . " WHERE cat_group_id >= 10";

$catgroups_found = $db->Execute($catgroup_name_query);
while (!$catgroups_found->EOF) {
    $category_array[] = array(
        'id'   => $catgroups_found->fields['cat_group_id'], 
        'text' => $catgroups_found->fields['cat_group_name'] . '&nbsp;' . $catgroups_found->fields['cat_group_id']
    );
    $catgroups_found->MoveNext();
}

// 2. Determine the persistent value
// We check $_POST first. If it's a new product, it falls back to $pInfo
$selected_val = isset($_POST['product_ws_rt_switch']) ? $_POST['product_ws_rt_switch'] : $pInfo->product_ws_rt_switch;

// 3. Render
// If you are on the preview page, we display the dropdown, 
// but we MUST ensure the hidden field is named differently or handled 
// if you want to avoid duplicate POST keys. 
// However, in Zen Cart, you usually just need the pull_down_menu.
echo zen_draw_pull_down_menu('product_ws_rt_switch', $category_array, $selected_val, 'class="form-control"');

// Only render hidden field if it's NOT a POST request (if that's your goal)
// Or, if you need it for the form submission, ensure it doesn't duplicate the name 'product_ws_rt_switch'
if (empty($_POST)) {
    echo zen_draw_hidden_field('product_ws_rt_switch_hidden', $selected_val);
}
?>



<?php /* if (WS_PRO_USE_DEFAULT_CORE_LOGIC == 'ON') {
        $catgroup_name_query = "SELECT cat_group_id, cat_group_name FROM " . TABLE_CATEGORY_GROUPS; // use wsPRO core logic
      } else { 
        $catgroup_name_query = "SELECT cat_group_id, cat_group_name FROM " . TABLE_CATEGORY_GROUPS . " WHERE cat_group_id >= 10";
        // show previous catgroup if core logic switch has changed
        $find_current_catgroup = "SELECT cat_group_id, cat_group_name FROM " . TABLE_CATEGORY_GROUPS . " WHERE cat_group_id = $pInfo->product_ws_rt_switch ";
        $current_catgroup = $db->Execute($find_current_catgroup);
        $category_array[] = array('id' => $pInfo->product_ws_rt_switch, 'text' => $current_catgroup->fields['cat_group_name'].'&nbsp;'.$current_catgroup->fields['cat_group_id'] );
      }
        $catgroups_found = $db->Execute($catgroup_name_query);

        while (!$catgroups_found->EOF) {
        $category_array[] = array('id' => $catgroups_found->fields['cat_group_id'], 'text' => $catgroups_found->fields['cat_group_name'].'&nbsp;'.$catgroups_found->fields['cat_group_id']);
        $catgroups_found->MoveNext();
        }

        echo zen_draw_pull_down_menu('product_ws_rt_switch', $category_array, $pInfo->product_ws_rt_switch, 'class="form-control"');
*/ ?>

<br/>
    <?php if (WS_PRO_USE_DEFAULT_CORE_LOGIC == 'ON') { echo '<div class="logic_block">'.WS_PRO_CATGROUP_LOGIC.'</div><br/>'; 
    } else { echo '<div class="logic_block text-right"><a href="'.zen_href_link(FILENAME_B_TWITCH_WS_PRO, 'gID=' . '41') . '" class="twi_alert_red">'.WS_PRO_CUSTOM_CATGROUP_LOGIC.'</a>'.WS_PRO_CUSTOM_CATGROUP_LOGIC_OFF.'</div>'; } ?>
    </div></div>
<?php } else { // if switch is off pass data to prevent erasing it
      if (!isset($_GET['pID'])) { // set document_general text on new product
      echo zen_draw_hidden_field('product_ws_rt_switch', '1'); // force default guest_rt 1 (fail safe)
      } else {
      echo zen_draw_hidden_field('product_ws_rt_switch', $pInfo->product_ws_rt_switch); 
      } }
?>
  <div class="form-group">
      <?php
// show when product is linked
      if (isset($_GET['pID']) && zen_get_product_is_linked($_GET['pID']) == 'true' && (int)$_GET['pID'] > 0) {
        ?>
        <?php echo zen_draw_label(TEXT_MASTER_CATEGORIES_ID, 'master_category', 'class="col-sm-3 control-label"'); ?>
      <div class="col-sm-9 col-md-6">
        <div class="input-group">
          <span class="input-group-addon">
              <?php
              echo zen_icon('linked', IMAGE_ICON_LINKED) . '&nbsp;&nbsp;';
              ?>
          </span>
          <?php
          echo zen_draw_pull_down_menu('master_category', zen_get_master_categories_pulldown($_GET['pID']), $pInfo->master_categories_id, 'class="form-control" id="master_category"');
          ?>
        </div>
      </div>
    <?php } else { ?>
      <div class="col-sm-3 text-right">
        <strong>
            <?php echo TEXT_MASTER_CATEGORIES_ID; ?>
        </strong>
      </div>
      <div class="col-sm-9 col-md-6"><?php echo TEXT_INFO_ID . (!empty($_GET['pID']) ? $pInfo->master_categories_id . ' ' . zen_get_category_name($pInfo->master_categories_id, $_SESSION['languages_id']) : $current_category_id . ' ' . zen_get_category_name($current_category_id, $_SESSION['languages_id'])); ?></div>
    <?php } ?>
  </div>
  <div class="form-group">
    <div class="col-sm-offset-3 col-sm-9 col-md-6">
        <?php echo TEXT_INFO_MASTER_CATEGORIES_ID; ?>
    </div>
  </div>
  <?php
// hidden fields not changeable on products page
  echo zen_draw_hidden_field('master_categories_id', $pInfo->master_categories_id);
  echo zen_draw_hidden_field('products_discount_type', $pInfo->products_discount_type);
  echo zen_draw_hidden_field('products_discount_type_from', $pInfo->products_discount_type_from);
  echo zen_draw_hidden_field('products_price_sorter', $pInfo->products_price_sorter);
  ?>
  <div class="col-sm-12 text-center"><?php echo (zen_get_categories_status($current_category_id) == '0' ? TEXT_CATEGORIES_STATUS_INFO_OFF : '') . (isset($out_status) && $out_status ? ' ' . TEXT_PRODUCTS_STATUS_INFO_OFF : ''); ?></div>
  <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCTS_STATUS; ?></p>
    <div class="col-sm-9 col-md-6">
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_status', '1', ($pInfo->products_status == 1)) . TEXT_PRODUCT_AVAILABLE; ?></label>
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_status', '0', ($pInfo->products_status == 0)) . TEXT_PRODUCT_NOT_AVAILABLE; ?></label>
    </div>
  </div>
  <div class="form-group">
      <?php echo zen_draw_label(TEXT_PRODUCTS_DATE_AVAILABLE, 'products_date_available', 'class="col-sm-3 control-label"'); ?>
    <div class="col-sm-9 col-md-6">
      <div class="date input-group" id="datepicker">
        <span class="input-group-addon datepicker_icon">
          <i class="fa-regular fa-calendar-days fa-lg">&nbsp;</i>
        </span>
        <?php echo zen_draw_input_field('products_date_available', $pInfo->products_date_available, 'class="form-control" id="products_date_available" autocomplete="off"'); ?>
      </div>
        <span class="help-block TAP_alert">(<?php echo zen_datepicker_format_full();?>)</span>
    </div>
  </div>
  <div class="form-group">
      <?php echo zen_draw_label(TEXT_PRODUCTS_MANUFACTURER, 'manufacturers_id', 'class="col-sm-3 control-label"'); ?>
    <div class="col-sm-9 col-md-6">
        <?php echo zen_draw_pull_down_menu('manufacturers_id', $manufacturers_array, $pInfo->manufacturers_id, 'class="form-control" id="manufacturers_id"'); ?>
    </div>
  </div>
  <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCTS_NAME; ?></p>
    <div class="col-sm-9 col-md-6">
        <?php
        for ($i = 0, $n = count($languages); $i < $n; $i++) {
          ?>
        <div class="input-group">
          <span class="input-group-addon">
              <?php echo zen_image(DIR_WS_CATALOG_LANGUAGES . $languages[$i]['directory'] . '/images/' . $languages[$i]['image'], $languages[$i]['name']); ?>
          </span>
          <?php echo zen_draw_input_field('products_name[' . $languages[$i]['id'] . ']', htmlspecialchars(isset($products_name[$languages[$i]['id']]) ? stripslashes($products_name[$languages[$i]['id']]) : zen_get_products_name($pInfo->products_id, $languages[$i]['id']), ENT_COMPAT, CHARSET, TRUE), zen_set_field_length(TABLE_PRODUCTS_DESCRIPTION, 'products_name') . ' class="form-control"'); ?>
        </div>
        <br>
        <?php
      }
      ?>
    </div>
  </div>
<?php
    // -----
    // Give an observer the chance to supply some additional product-related inputs.  Each
    // entry in the $extra_product_inputs returned contains:
    //
    // array(
    //    'label' => array(
    //        'text' => 'The label text',   (required)
    //        'field_name' => 'The name of the field associated with the label', (required)
    //        'addl_class' => {Any additional class to be applied to the label} (optional)
    //        'parms' => {Any additional parameters for the label, e.g. 'style="font-weight: 700;"} (optional)
    //    ),
    //    'input' => 'The HTML to be inserted' (required)
    // )
    //
    // Note: The product's type can be found in the 'product_type' element of the passed $pInfo object.
    //
    $extra_product_inputs = [];
    $zco_notifier->notify('NOTIFY_ADMIN_PRODUCT_COLLECT_INFO_EXTRA_INPUTS', $pInfo, $extra_product_inputs);
    if (!empty($extra_product_inputs)) {
        foreach ($extra_product_inputs as $extra_input) {
            $addl_class = (isset($extra_input['label']['addl_class'])) ? (' ' . $extra_input['label']['addl_class']) : '';
            $parms = (isset($extra_input['label']['parms'])) ? (' ' . $extra_input['label']['parms']) : '';
?>
            <div class="form-group">
                <?php echo zen_draw_label($extra_input['label']['text'], $extra_input['label']['field_name'], 'class="col-sm-3 control-label' . $addl_class . '"' . $parms); ?>
                <div class="col-sm-9 col-md-6"><?php echo $extra_input['input']; ?></div>
            </div>
<?php
        }
    }
?>
  <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCT_IS_FREE; ?></p>
    <div class="col-sm-9 col-md-6">
      <label class="radio-inline"><?php echo zen_draw_radio_field('product_is_free', '1', ($pInfo->product_is_free == 1)) . TEXT_YES; ?></label>
      <label class="radio-inline"><?php echo zen_draw_radio_field('product_is_free', '0', ($pInfo->product_is_free == 0)) . TEXT_NO; ?></label>
      <?php echo ($pInfo->product_is_free == 1 ? '<span class="help-block errorText">' . TEXT_PRODUCTS_IS_FREE_EDIT . '</span>' : ''); ?>
    </div>
  </div>
  <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCT_IS_CALL; ?></p>
    <div class="col-sm-9 col-md-6">
      <label class="radio-inline"><?php echo zen_draw_radio_field('product_is_call', '1', ($pInfo->product_is_call == 1)) . TEXT_YES; ?></label>
      <label class="radio-inline"><?php echo zen_draw_radio_field('product_is_call', '0', ($pInfo->product_is_call == 0)) . TEXT_NO; ?></label>
      <?php echo ($pInfo->product_is_call == 1 ? '<span class="help-block errorText">' . TEXT_PRODUCTS_IS_CALL_EDIT . '</span>' : ''); ?>
    </div>
  </div>
  <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCTS_PRICED_BY_ATTRIBUTES; ?></p>
    <div class="col-sm-9 col-md-6">
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_priced_by_attribute', '1', ($pInfo->products_priced_by_attribute == 1)) . TEXT_PRODUCT_IS_PRICED_BY_ATTRIBUTE; ?></label>
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_priced_by_attribute', '0', ($pInfo->products_priced_by_attribute == 0)) . TEXT_PRODUCT_NOT_PRICED_BY_ATTRIBUTE; ?></label>
      <?php echo ($pInfo->products_priced_by_attribute == 1 ? '<br><br><span class="help-block errorText LightBack SomePadding">' . TEXT_PRODUCTS_PRICED_BY_ATTRIBUTES_EDIT . '</span>' : ''); ?>
    </div>
  </div>
  <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_TAP_THUMB == 'Show') { ?>
<?php if (isset($_GET['pID'])) { // hide attribute features on new_product ?>
    <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TAPTHUMB_ATTRIBUTE_BUTTON; ?>
        <?php if (zen_has_product_attributes($_GET['pID'], 'false')) { ?>
            <a href="<?php echo zen_href_link(FILENAME_CATEGORY_PRODUCT_LISTING, 'cPath=' . $cPath . '&pID=' . $_GET['pID'] . '&action=attribute_features' . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '')); ?>" class="btn btn-sm btn-default btn-attributes-on" role="button" title="<?php echo BOX_CATALOG_CATEGORIES_ATTRIBUTES_CONTROLLER; ?>"><strong>A</strong></a>
        <?php } else { ?>
            <a href="<?php echo zen_href_link(FILENAME_ATTRIBUTES_CONTROLLER, 'products_filter=' . $_GET['pID'] . '&current_category_id=' . $current_category_id); ?>" class="btn btn-sm btn-default btn-attributes-off" role="button" title="<?php echo BOX_CATALOG_CATEGORIES_ATTRIBUTES_CONTROLLER; ?>"><strong>A</strong></a>
        <?php } ?>
      </p>
    <?php if (isset($_GET['pID']) && zen_has_product_attributes($_GET['pID'], 'false')) { ?>
    <div class="form-group">
        <div class="col-sm-9 col-md-6">
            <?php echo '<br/><a class="LightBack SomePadding" href="' . zen_href_link(FILENAME_ATTRIBUTES_CONTROLLER, 'products_filter=' . $_GET['pID'] . '&current_category_id=' . $current_category_id) . '">' .TAP_EDIT_ATTLINK.'</a>&nbsp;'.TAP_EDIT_FOUND; ?>
        </div>
    </div>
    <?php // Show attributes if there are attributes to show
    // Simple lookup to find all associated attribute images of the selected product
    ?>
<?php if (isset($_GET['pID']) && zen_has_product_attributes($_GET['pID'], 'false')) {

 // FAST TRACK: Skip rendering the inline attribute list if we are submitting to preview anyway
 if (empty($_POST)) {
     $find_all_attrib_imgs = $db->Execute("SELECT attributes_image, options_values_price, price_prefix FROM " . TABLE_PRODUCTS_ATTRIBUTES . " WHERE products_id=" . (int)$_GET['pID'] . " ORDER BY products_options_sort_order");
     
     foreach ($find_all_attrib_imgs as $attrib_row) { 
         $found_attrib_img = $attrib_row['attributes_image']; 
         ?>
         <div class="form-group">
             <p class="col-sm-3 control-label"></p>
             <div class="col-sm-9 col-md-6">
             <?php if (!empty($found_attrib_img)) { 
                 echo zen_image(DIR_WS_CATALOG_IMAGES . $found_attrib_img, $found_attrib_img, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT).'&nbsp;';
                 if (isset($twitchWSAtt)) { 
                     // Kept intact for future Twitch WS overrides
                 } 
                 echo '<b> ['.TAP_ATT_PRICE_RT.$attrib_row['price_prefix'].number_format($attrib_row['options_values_price'], 2) .'] </b><br>'.$found_attrib_img;
             } else { 
                 echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, '', ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT).'&nbsp;'.TAP_ATT_IMG_NOTFOUND;
             } ?>
             </div>
         </div>
         <?php 
     } 
 } // End fast track
}
?>

    
    
<?php /*    
      $find_all_attrib_imgs = $db->Execute("SELECT attributes_image, options_values_price, price_prefix FROM " . TABLE_PRODUCTS_ATTRIBUTES . " WHERE products_id=" . $_GET['pID'] . " ORDER BY products_options_sort_order");

    foreach ($find_all_attrib_imgs as $found_attrib_img) { // extract the existing array data - assign to a new variable
        $found_attrib_img = $find_all_attrib_imgs->fields['attributes_image']; ?> 
    <div class="form-group">
    <p class="col-sm-3 control-label"></p>
        <div class="col-sm-9 col-md-6"> 
        <?php if ($found_attrib_img != '') {
         // display att image
        echo zen_image(DIR_WS_CATALOG_IMAGES . $found_attrib_img, $found_attrib_img, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT).'&nbsp;';
         // Twitch WS PRO 
        if (isset($twitchWSAtt)) {	// display att base + wholesale price
         // Base8_Obsidian for ZC-2.0.1 - echo ' ['.TAP_ATT_PRICE_BASE.'<b>'.$find_all_attrib_imgs->fields['price_prefix'].number_format($find_all_attrib_imgs->fields['value_price_base'], 2) .'</b>] ';
         // echo ' ['.TAP_ATT_PRICE_BASE.'<b>'.$find_all_attrib_imgs->fields['price_prefix'].number_format($find_all_attrib_imgs->fields['abase_cost'], 2) .'</b>] ';            
         // echo ' ['.TAP_ATT_PRICE_WS.'<b>'.$find_all_attrib_imgs->fields['price_prefix'].number_format($find_all_attrib_imgs->fields['options_values_price'], 2) .'</b>] ';
        } 
         // display att retail price
        echo '<b> ['.TAP_ATT_PRICE_RT.$find_all_attrib_imgs->fields['price_prefix'].number_format($find_all_attrib_imgs->fields['options_values_price'], 2) .'] </b><br>'.$found_attrib_img;
        } else { // att found - image not found
        echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $found_attrib_img, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT).'&nbsp;'.$found_attrib_img.'&nbsp;'.TAP_ATT_IMG_NOTFOUND;
        } ?> 
    </div></div> 
    <?php } // end foreach ?>
    </div>
  */      
?>





<?php } else { // no associated attributes found ?>
        <div class="col-sm-9 col-md-6">
        <?php echo '<br/><a class="LightBack SomePadding" href="' . zen_href_link(FILENAME_ATTRIBUTES_CONTROLLER, 'products_filter=' . $_GET['pID'] . '&current_category_id=' . $current_category_id) . '">'.TAP_ADD_ATTLINK.'</a>&nbsp;'.TAP_ATT_NOTFOUND; ?>
        </div>
    </div>
    <?php } ?>
<?php } } ?>
     <?php if (WS_PRO_MASTER_SWI == 'ON' && THE_MARGIN_CALC == 'Show') { ?>
  <div class="well" style="color: #3F3F3F;background-color: #d9edf7;border-color: #bce8f1;padding: 10px 10px 0 0;margin:0 auto;width:65%;">
  <div class="well product-tax-prices">
    <!-- Bootstrap Row for Side-by-Side Layout -->
    <div class="row">
      
      <!-- LEFT COLUMN: Pricing Inputs & Tiers -->
      <div class="col-md-7">

     <?php } else { ?>
  <div class="well" style="color: #3F3F3F;background-color: #d9edf7;border-color: #bce8f1;padding: 10px 10px 0 0;">
  <div class="well product-tax-prices">
    <!-- Bootstrap Row for Side-by-Side Layout -->
    <div class="row">
      
      <!-- LEFT COLUMN: Pricing Inputs & Tiers -->
      <div class="col-md-9">
     <?php } ?>
     

        <div class="form-group">
            <?php echo zen_draw_label(TEXT_PRODUCTS_TAX_CLASS, 'products_tax_class_id', 'class="col-sm-4 control-label"'); ?>
          <div class="col-sm-8">
              <?php echo zen_draw_pull_down_menu('products_tax_class_id', $tax_class_array, $pInfo->products_tax_class_id, 'onchange="updateGross()" class="form-control" id="products_tax_class_id"'); ?>
          </div>
        </div>

        <?php if (WS_PRO_MASTER_SWI == 'ON' && WS_PRO_BASE_COST == 'Show' && SHOW_BASE_COST_ADMIN_EDITPRODUCT == 'Show') { ?>
            <div class="form-group" style="background: #AFBBA0; border: solid thin white;padding: .5em;">
                <?php echo zen_draw_label(TEXT_PRODUCTS_BASE_COST, 'product_base_cost', 'class="col-sm-4 control-label"'); ?>
              <div class="col-sm-8">
                  <?php echo zen_draw_input_field('product_base_cost', $pInfo->product_base_cost, 'class="form-control" id="product_base_cost"'); ?>
              </div>
            </div>
<?php } else { echo zen_draw_hidden_field('product_base_cost', $pInfo->product_base_cost); } // pass any existing data when hidden ?>

        <div class="form-group" style="background: #337AB7; border: solid thin white;padding: .5em; color:#333;">
            <?php echo zen_draw_label(TEXT_PRODUCTS_PRICE_NET, 'products_price', 'class="col-sm-4 control-label"'); ?>
          <div class="col-sm-8">
              <?php echo zen_draw_input_field('products_price', $pInfo->products_price, 'onkeyup="updateGross()" class="form-control" id="products_price" inputmode="decimal"'); ?>
              <?php echo ($pInfo->products_priced_by_attribute == 1 ? '<span class="errorText LightBack SomePadding"> ^ this value added when priced by attributes </span>' : ''); ?>
          </div>
        </div>
        <div class="form-group">
            <?php echo zen_draw_label(TEXT_PRODUCTS_PRICE_GROSS, 'products_price_gross', 'class="col-sm-4 control-label"'); ?>
          <div class="col-sm-8">
              <?php echo zen_draw_input_field('products_price_gross', $pInfo->products_price, 'onkeyup="updateNet()" class="form-control" id="products_price_gross" inputmode="decimal"'); ?>
          </div>
        </div>
        <?php if (WS_PRO_MASTER_SWI == 'ON') { ?>

        <?php if (WS_PRO_P_TIER6 == 'Tier6') { ?> <div class="form-group" style="background: #D7D6CC; border: solid thin white;padding: .5em;">
        <?php echo zen_draw_label(TEXT_P_TIER6, 'product_p_tier6', 'class="col-sm-4 control-label"'); ?> <div class="col-sm-8">
        <?php echo zen_draw_input_field('product_p_tier6', $pInfo->product_p_tier6, 'class="form-control"'); ?>
        <?php echo ($pInfo->products_priced_by_attribute == 1 ? '<span class="errorText LightBack SomePadding"> ^ this value added when priced by attributes </span>' : ''); ?>
        </div> </div>

            <?php } else { echo zen_draw_hidden_field('product_p_tier6', $pInfo->product_p_tier6); }?>

<?php         if (WS_PRO_P_TIER1 == 'Tier1') { ?> <div class="form-group" style="color: white; background: #3F3F3F; border: solid thin white;padding: .5em;">
        <?php echo zen_draw_label(TEXT_P_TIER1, 'product_p_tier1', 'class="col-sm-4 control-label"'); ?> <div class="col-sm-8">
        <?php echo zen_draw_input_field('product_p_tier1', $pInfo->product_p_tier1, 'class="form-control"'); ?> 
        <?php echo ($pInfo->products_priced_by_attribute == 1 ? '<span class="errorText LightBack SomePadding"> ^ this value added when priced by attributes </span>' : ''); ?>
        </div> </div> 

            <?php } else { echo zen_draw_hidden_field('product_p_tier1', $pInfo->product_p_tier1); }?>
        <?php if (WS_PRO_P_TIER2 == 'Tier2') { ?> <div class="form-group" style="color: #3F3F3F; background: #4373D3; border: solid thin white;padding: .5em;">
        <?php echo zen_draw_label(TEXT_P_TIER2, 'product_p_tier2', 'class="col-sm-4 control-label"'); ?> <div class="col-sm-8">
        <?php echo zen_draw_input_field('product_p_tier2', $pInfo->product_p_tier2, 'class="form-control"'); ?> </div> </div>
            <?php } else { echo zen_draw_hidden_field('product_p_tier2', $pInfo->product_p_tier2); }?>
        <?php if (WS_PRO_P_TIER3 == 'Tier3') { ?> <div class="form-group" style="background: #6BA659; border: solid thin white;padding: .5em;">
        <?php echo zen_draw_label(TEXT_P_TIER3, 'product_p_tier3', 'class="col-sm-4 control-label"'); ?> <div class="col-sm-8">
        <?php echo zen_draw_input_field('product_p_tier3', $pInfo->product_p_tier3, 'class="form-control"'); ?> </div> </div>
            <?php } else { echo zen_draw_hidden_field('product_p_tier3', $pInfo->product_p_tier3); }?>
        <?php if (WS_PRO_P_TIER4 == 'Tier4') { ?> <div class="form-group" style="background: #D7D6CC; border: solid thin white;padding: .5em;">
        <?php echo zen_draw_label(TEXT_P_TIER4, 'product_p_tier4', 'class="col-sm-4 control-label"'); ?> <div class="col-sm-8">
        <?php echo zen_draw_input_field('product_p_tier4', $pInfo->product_p_tier4, 'class="form-control"'); ?> </div> </div>
            <?php } else { echo zen_draw_hidden_field('product_p_tier4', $pInfo->product_p_tier4); }?>
        <?php if (WS_PRO_P_TIER5 == 'Tier5') { ?> <div class="form-group" style="background: #D7D6CC; border: solid thin white;padding: .5em;">
        <?php echo zen_draw_label(TEXT_P_TIER5, 'product_p_tier5', 'class="col-sm-4 control-label"'); ?> <div class="col-sm-8">
        <?php echo zen_draw_input_field('product_p_tier5', $pInfo->product_p_tier5, 'class="form-control"'); ?> </div> </div>
            <?php } else { echo zen_draw_hidden_field('product_p_tier5', $pInfo->product_p_tier5); }?>



        <?php if (WS_PRO_P_TIER7 == 'Tier7') { ?> <div class="form-group" style="background: #D7D6CC; border: solid thin white;padding: .5em;">
        <?php echo zen_draw_label(TEXT_P_TIER7, 'product_p_tier7', 'class="col-sm-4 control-label"'); ?> <div class="col-sm-8">
        <?php echo zen_draw_input_field('product_p_tier7', $pInfo->product_p_tier7, 'class="form-control"'); ?> </div> </div>
            <?php } else { echo zen_draw_hidden_field('product_p_tier7', $pInfo->product_p_tier7); }?>
        <?php if (WS_PRO_P_TIER8 == 'Tier8') { ?> <div class="form-group" style="background: #D7D6CC; border: solid thin white;padding: .5em;">
        <?php echo zen_draw_label(TEXT_P_TIER8, 'product_p_tier8', 'class="col-sm-4 control-label"'); ?> <div class="col-sm-8">
        <?php echo zen_draw_input_field('product_p_tier8', $pInfo->product_p_tier8, 'class="form-control"'); ?> </div> </div>
            <?php } else { echo zen_draw_hidden_field('product_p_tier8', $pInfo->product_p_tier8); }?>    
        <?php if (WS_PRO_P_TIER9 == 'Tier9') { ?> <div class="form-group" style="background: #D7D6CC; border: solid thin white;padding: .5em;">
        <?php echo zen_draw_label(TEXT_P_TIER9, 'product_p_tier9', 'class="col-sm-4 control-label"'); ?> <div class="col-sm-8">
        <?php echo zen_draw_input_field('product_p_tier9', $pInfo->product_p_tier9, 'class="form-control"'); ?> </div> </div>
            <?php } else { echo zen_draw_hidden_field('product_p_tier9', $pInfo->product_p_tier9); }?>
        <?php if (WS_PRO_P_TIER10 == 'Tier10') { ?> <div class="form-group" style="background: #D7D6CC; border: solid thin white;padding: .5em;">
        <?php echo zen_draw_label(TEXT_P_TIER10, 'product_p_tier10', 'class="col-sm-4 control-label"'); ?> <div class="col-sm-8">
        <?php echo zen_draw_input_field('product_p_tier10', $pInfo->product_p_tier10, 'class="form-control"'); ?> </div> </div>
            <?php } else { echo zen_draw_hidden_field('product_p_tier10', $pInfo->product_p_tier10); }?>
    <?php } else { // if switch is off pass data to prevent erasing it
            echo zen_draw_hidden_field('product_p_tier1', $pInfo->product_p_tier1);
            echo zen_draw_hidden_field('product_p_tier2', $pInfo->product_p_tier2);
            echo zen_draw_hidden_field('product_p_tier3', $pInfo->product_p_tier3);
            echo zen_draw_hidden_field('product_p_tier4', $pInfo->product_p_tier4);
            echo zen_draw_hidden_field('product_p_tier5', $pInfo->product_p_tier5);
            echo zen_draw_hidden_field('product_p_tier6', $pInfo->product_p_tier6);
            echo zen_draw_hidden_field('product_p_tier7', $pInfo->product_p_tier7);
            echo zen_draw_hidden_field('product_p_tier8', $pInfo->product_p_tier8);    
            echo zen_draw_hidden_field('product_p_tier9', $pInfo->product_p_tier9);
            echo zen_draw_hidden_field('product_p_tier10', $pInfo->product_p_tier10);
        } ?>

        <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_MLIST_PRICE == 'Show' && SHOW_MLIST_PRICE_ADMIN_EDITPRODUCT == 'Show') { ?>
            <div class="form-group" style="background: #F0AD4E; border: solid thin white;padding: .5em;">
                <?php echo zen_draw_label(TEXT_PRODUCT_MLIST_PRICE, 'product_mlist', 'class="col-sm-4 control-label"'); ?>
              <div class="col-sm-8">
                  <?php echo zen_draw_input_field('product_mlist', $pInfo->product_mlist, 'class="form-control" id="product_mlist"'); ?>
              </div>
            </div>
          <?php } else { echo zen_draw_hidden_field('product_mlist', $pInfo->product_mlist); } ?>

        <?php
            if (WHOLESALE_PRICING_CONFIG !== 'false') {
        ?>
            <div class="form-group">
                <?php echo zen_draw_label(TEXT_PRODUCTS_WHOLESALE_PRICE, 'products-price-w', 'class="col-sm-4 control-label"'); ?>
              <div class="col-sm-8">
                  <?php echo zen_draw_input_field('products_price_w', $pInfo->products_price_w, 'class="form-control" id="products-price-w"'); ?>
                  <span class="help-block"><?php echo HELPTEXT_WHOLESALE_PRICES; ?></span>
              </div>
            </div>
        <?php
            }
        ?>
      </div> <!-- /.col-md-7 -->
      
      <!-- RIGHT COLUMN: Raven Margin Calculator -->
     <?php if (WS_PRO_MASTER_SWI == 'ON' && THE_MARGIN_CALC == 'Show') { ?>
      <div class="col-md-5">
      <?php require_once __DIR__ . '/margin_calculator.php'; ?>
      </div> <!-- /.col-md-5 -->
     <?php } ?>

    </div> <!-- /.row -->

  </div>
  <script>
    updateGross();

    // Live update hook for margin calculator inputs
    document.addEventListener("DOMContentLoaded", function() {
        const priceInputs = document.querySelectorAll('#product_base_cost, #products-price-w, #products_price, #product_mlist, #products_quantity');

        priceInputs.forEach(input => {
            input.addEventListener('input', function() {
                // Grab live values
                let baseCost  = parseFloat(document.getElementById('product_base_cost')?.value) || 0;
                let wsPrice   = parseFloat(document.getElementById('products-price-w')?.value) || 0;
                let rtPrice   = parseFloat(document.getElementById('products_price')?.value) || 0;
                let listPrice = parseFloat(document.getElementById('product_mlist')?.value) || 0;
                let qty       = parseInt(document.getElementById('products_quantity')?.value) || 0;

                // Hook point for real-time recalculations inside your margin calculator elements
                if (typeof updateMarginCalculatorValues === 'function') {
                    updateMarginCalculatorValues(baseCost, wsPrice, rtPrice, listPrice, qty);
                }
            });
        });
    });
  </script>
</div>
  <div class="form-group">
    <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCTS_VIRTUAL; ?></p>
    <div class="col-sm-9 col-md-6">
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_virtual', '1', ($pInfo->products_virtual == 1)) . TEXT_PRODUCT_IS_VIRTUAL; ?></label>
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_virtual', '0', ($pInfo->products_virtual == 0)) . TEXT_PRODUCT_NOT_VIRTUAL; ?></label>
      <?php echo ($pInfo->products_virtual == 1 ? '<span class="help-block errorText">' . TEXT_VIRTUAL_EDIT . '</span>' : ''); ?>
    </div>
  </div>
  <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCTS_IS_ALWAYS_FREE_SHIPPING; ?></p>
    <div class="col-sm-9 col-md-6">
      <label class="radio-inline"><?php echo zen_draw_radio_field('product_is_always_free_shipping', '1', ($pInfo->product_is_always_free_shipping == 1)) . TEXT_PRODUCT_IS_ALWAYS_FREE_SHIPPING; ?></label>
      <label class="radio-inline"><?php echo zen_draw_radio_field('product_is_always_free_shipping', '0', ($pInfo->product_is_always_free_shipping == 0)) . TEXT_PRODUCT_NOT_ALWAYS_FREE_SHIPPING; ?></label>
      <label class="radio-inline"><?php echo zen_draw_radio_field('product_is_always_free_shipping', '2', ($pInfo->product_is_always_free_shipping == 2)) . TEXT_PRODUCT_SPECIAL_ALWAYS_FREE_SHIPPING; ?></label>
      <?php echo ($pInfo->product_is_always_free_shipping == 1 ? '<span class="help-block errorText">' . TEXT_FREE_SHIPPING_EDIT . '</span>' : ''); ?>
    </div>
  </div>
  <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCTS_QTY_BOX_STATUS; ?></p>
    <div class="col-sm-9 col-md-6">
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_qty_box_status', '1', $pInfo->products_qty_box_status == 1) . TEXT_PRODUCTS_QTY_BOX_STATUS_ON; ?></label>
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_qty_box_status', '0', $pInfo->products_qty_box_status == 0) . TEXT_PRODUCTS_QTY_BOX_STATUS_OFF; ?></label>
      <?php echo ($pInfo->products_qty_box_status == 0 ? '<span class="help-block errorText">' . TEXT_PRODUCTS_QTY_BOX_STATUS_EDIT . '</span>' : ''); ?>
    </div>
  </div>
  <div class="form-group">
      <?php echo zen_draw_label(TEXT_PRODUCTS_QUANTITY_MIN_RETAIL, 'products_quantity_order_min', 'class="col-sm-3 control-label"'); ?>
    <div class="col-sm-9 col-md-6">
        <?php echo zen_draw_input_field('products_quantity_order_min', ($pInfo->products_quantity_order_min == 0 ? 1 : $pInfo->products_quantity_order_min), 'class="form-control" id="products_quantity_order_min" inputmode="decimal"'); ?>
    </div>
  </div>
  <div class="form-group">
      <?php echo zen_draw_label(TEXT_PRODUCTS_QUANTITY_MAX_RETAIL, 'products_quantity_order_max', 'class="col-sm-3 control-label"'); ?>
    <div class="col-sm-9 col-md-6">
      <?php echo zen_draw_input_field('products_quantity_order_max', $pInfo->products_quantity_order_max, 'class="form-control" id="products_quantity_order_max" inputmode="decimal"'); ?>&nbsp;&nbsp;<?php echo TEXT_PRODUCTS_QUANTITY_MAX_RETAIL_EDIT; ?>
    </div>
  </div>
  <div class="form-group">
      <?php echo zen_draw_label(TEXT_PRODUCTS_QUANTITY_UNITS_RETAIL, 'products_quantity_order_units', 'class="col-sm-3 control-label"'); ?>
    <div class="col-sm-9 col-md-6">
        <?php echo zen_draw_input_field('products_quantity_order_units', ($pInfo->products_quantity_order_units == 0 ? 1 : $pInfo->products_quantity_order_units), 'class="form-control" id="products_quantity_order_units" inputmode="decimal"'); ?>
    </div>
  </div>
  <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCTS_MIXED; ?></p>
    <div class="col-sm-9 col-md-6">
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_quantity_mixed', '1', ($pInfo->products_quantity_mixed == 1)) . TEXT_YES; ?></label>
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_quantity_mixed', '0', ($pInfo->products_quantity_mixed == 0)) . TEXT_NO; ?></label>
    </div>
  </div>
  <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCTS_DESCRIPTION; ?></p>
    <div class="col-sm-9 col-md-6">
        <?php
        for ($i = 0, $n = count($languages); $i < $n; $i++) {
          ?>
        <div class="input-group">
          <span class="input-group-addon">
              <?php echo zen_image(DIR_WS_CATALOG_LANGUAGES . $languages[$i]['directory'] . '/images/' . $languages[$i]['image'], $languages[$i]['name']); ?>
          </span>
          <?php echo zen_draw_textarea_field('products_description[' . $languages[$i]['id'] . ']', 'soft', '100', '30', htmlspecialchars((isset($products_description[$languages[$i]['id']])) ? stripslashes($products_description[$languages[$i]['id']]) : zen_get_products_description($pInfo->products_id, $languages[$i]['id']), ENT_COMPAT, CHARSET, TRUE), 'class="editorHook form-control"'); ?>
        </div>
        <br>
        <?php
      }
      ?>
    </div>
  </div>
  <div class="form-group">
      <?php echo zen_draw_label(TEXT_PRODUCTS_QUANTITY, 'products_quantity', 'class="col-sm-3 control-label"'); ?>
    <div class="col-sm-9 col-md-6">
        <?php echo zen_draw_input_field('products_quantity', $pInfo->products_quantity, 'class="form-control" id="products_quantity" inputmode="decimal"'); ?>

<?php if (WS_PRO_MASTER_SWI == 'ON' && TWI_PREV_INV_ADMIN_EDITPRODUCT == 'Show') {
// Twitch Inventory Delay Previous Qty Record Overwrite

        INV_MAX_HOLD_TIME != 'now' ? $recording_period = ' +'.INV_MAX_HOLD_TIME : $recording_period = INV_MAX_HOLD_TIME; // adjust for 'now' selection
        $lastupdated = $pInfo->products_last_modified;
        $day_switch = date('Y-m-d H:i:s', strtotime(".$recording_period."));
        $addaday = date('Y-m-d H:i:s', strtotime($lastupdated . $recording_period));
        $current = date('Y-m-d H:i:s');
        // echo 'rec - ' .$recording_period.'<br/><br/>';
        // echo 'day_switch - '.$day_switch.'<br/><br/>';
        // echo 'addaday - '.$addaday.'<br/><br/>';
        // echo 'current - '.$current.'<br/><br/>';

    echo '<br/>'.TEXT_INV_PREV_QTY.'<b>'.$pInfo->inv_prev_qty.'</b>'; // display previous quantity
    echo '<br/><br/>';
    echo  '<small><em><b>last updated: </b><br></em></small>'.$lastupdated;

    if ($pInfo->products_quantity == $pInfo->inv_prev_qty) {
    // no change
    } else {
    
            //check if current then is bigger then next 6/12/24 hours
            if ($current >= $addaday) {
                echo '<br><br><b><em class="TAP_alert">'.'prev qty will update on page reload - or click Cancel'.'</em></b>';
                $pInfo->inv_prev_qty = $pInfo->products_quantity;
            } else { // else - make no changes
                echo '<br><small><em><b>next prev qty record update after: </b></em></small><br>'.$addaday.' ('.$recording_period.' )';
            }
    }
    echo zen_draw_hidden_field('inv_prev_qty', $pInfo->inv_prev_qty); // update/pass value
} else { echo zen_draw_hidden_field('inv_prev_qty', $pInfo->inv_prev_qty); } // prevent empty data field ?>
    </div>
  </div>
  <div class="form-group">
      <?php echo zen_draw_label(TEXT_PRODUCTS_MODEL, 'products_model', 'class="col-sm-3 control-label"'); ?>
    <div class="col-sm-9 col-md-6">
        <?php // Raven 2.0.1 default - ? 
        echo zen_draw_input_field('products_model', htmlspecialchars(stripslashes($pInfo->products_model), ENT_COMPAT, CHARSET, TRUE), zen_set_field_length(TABLE_PRODUCTS, 'products_model') . ' class="form-control" id="products_model"'); ?>
        <?php // Raven from 2.0.0 echo zen_draw_input_field('products_model', (htmlspecialchars(stripslashes($pInfo->products_model), ENT_COMPAT, CHARSET, TRUE) ?? ''), zen_set_field_length(TABLE_PRODUCTS, 'products_model') . ' class="form-control" id="products_model"'); ?>
    </div>
  </div>
  <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_MODEL_SPOON_ADMIN_EDITPRODUCT == 'Show' && WS_PRO_USE_MODEL_SPOON == 'Both' || WS_PRO_USE_MODEL_SPOON == 'Admin') { ?>
    <div class="form-group" style="background: #6699FF; border: solid thin white;padding: .5em;" >
      <?php echo zen_draw_label(TEXT_PRODUCTS_MODEL_SPOON, 'products_model_spoon', 'class="col-sm-3 control-label"'); ?>
    <div class="col-sm-9 col-md-6">
        <?php echo zen_draw_input_field('products_model_spoon', htmlspecialchars(stripslashes($pInfo->products_model_spoon), ENT_COMPAT, CHARSET, TRUE), zen_set_field_length(TABLE_PRODUCTS, 'products_model_spoon') . ' class="form-control" id="products_model_spoon"'); ?>
    </div>
  </div>
<?php } else { // Redoc - prevent erasing stored values from db when switch is off
    echo zen_draw_hidden_field('products_model_spoon', $pInfo->products_model_spoon);
} ?>
    <hr>
<?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_TAP_THUMB == 'Show') { 
    // Output switch
    if ($pInfo->products_image != '' && $tap_p_image_found == 'true') { // Image recorded in database image file found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_ACTUAL_IMG; ?></p>
                <div class="col-sm-9 col-md-6">
        <?php // echo zen_info_image($pInfo->products_image, $cInfo->categories_name); // actual image will display on screen
                 echo zen_info_image($pInfo->products_image, '', '', ''); // Raven new image updated working for -  2.0.1
            // Previous Version - Alternate image display constrain image size - echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
            echo '<br/>';
            list($width, $height) = getimagesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image);
            $kb = filesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image)/1024;
            echo sprintf(TAP_TEXT_FILELOCA,   '/images/' . $pInfo->products_image, $width, $height, $kb); ?>
            </div></div>
        <?php } elseif ($pInfo->products_image != '' && $tap_p_image_found == 'false') { // image in db - not found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo '<span class="TAP_alert">'.TAP_NOIMG_WARNING.'</span>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <?php echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_MISSING_IMGFILE_HELP.'</b><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_find_p_imgfile . '<br/><b>'.TAP_OUTPUT_DISPLAY_LIV.'</b>' . $tap_display_p_imgfile; ?>
                </div>
            </div>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_IMAGE_DELETE_CAT.'<br/><br/>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete', '0', true) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete', '1', false) . TABLE_HEADING_YES; ?></label>
            <label class="radio-inline"><?php echo TAP_IMAGE_DELETE_PRODUCT_TEXT; ?></label>
                </div>
            </div>
        <?php } else { // no image found show - no_picture image ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_NOIMG_FOUND; ?></p>
                <div class="col-sm-9 col-md-6">
              <?php echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>
              </div>
            </div>
        <?php } ?>
    <div class="form-group">
    <p class="col-sm-3 control-label"><?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE, 'products_image'); ?></p>
        <div class="col-sm-9 col-md-6">
        <?php echo zen_draw_file_field('products_image', ''); ?>
        </div></div>
    <div class="form-group">
    <p class="col-sm-3 control-label"><?php echo zen_draw_label(TEXT_IMAGE_CURRENT, 'products_previous_image'); ?></p>
        <div class="col-sm-9 col-md-6">
        <?php echo '<br/>'.($pInfo->products_image != '' ? $pInfo->products_image : NONE); ?>
        <?php echo zen_draw_hidden_field('products_previous_image', $pInfo->products_image); ?>
        </div></div>
    <?php
    $dir_info = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory = $pInfo->products_image != '' ? substr($pInfo->products_image, 0, strpos($pInfo->products_image, '/') + 1) : '';
    ?>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_UPLOAD_DIR, 'img_dir', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_pull_down_menu('img_dir', $dir_info, $default_directory, 'class="form-control" id="img_dir"'); ?>
        </div></div>
    <!-- Twitch hide - already in display conditions above <div class="form-group">
    <p class="col-sm-3 control-label"><?php // echo zen_draw_label(TEXT_IMAGES_DELETE, 'image_delete'); ?></p>
        <div class="col-sm-9 col-md-6">
        <label class="radio-inline"><?php // echo zen_draw_radio_field('image_delete', '0', true) . TABLE_HEADING_NO; ?></label>
        <label class="radio-inline"><?php // echo zen_draw_radio_field('image_delete', '1', false) . TABLE_HEADING_YES; ?></label>
        </div></div> -->
    <div class="form-group">
    <p class="col-sm-3 control-label"><?php echo zen_draw_label(TEXT_IMAGES_OVERWRITE, 'overwrite'); ?></p>
        <div class="col-sm-9 col-md-6">
        <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite', '0', false) . TABLE_HEADING_NO; ?></label>
        <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite', '1', true) . TABLE_HEADING_YES; ?></label>
        </div></div>
    <div class="form-group">
        <p class="col-sm-3 control-label"><?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, 'products_image_manual'); ?></p>
        <div class="col-sm-9 col-md-6">
        <?php echo zen_draw_input_field('products_image_manual', ''); ?></p>
        </div></div>
<?php } else { // stock ?>

    <h2><?php echo TEXT_PRODUCTS_IMAGE; ?></h2>
    <?php
    if (!empty($pInfo->products_image)) { ?>
        <div class="form-group">
            <div class="col-sm-offset-3 col-sm-9 col-md-6">
                <?php echo zen_info_image($pInfo->products_image, (is_array($pInfo->products_name) ? $pInfo->products_name[$_SESSION['languages_id']] : $pInfo->products_name)); ?>
                <br>
                <?php echo $pInfo->products_image; ?>
            </div>
        </div>
        <div class="form-group">
            <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_DELETE; ?></p>
            <div class="col-sm-9 col-md-6">
                <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete', '0', true) . TABLE_HEADING_NO; ?></label>
                <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete', '1', false) . TABLE_HEADING_YES; ?></label>
            </div>
        </div>
    <?php }
    ?>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, 'products_image', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_file_field('products_image', '', 'class="form-control" id="products_image"'); ?>
            <?php echo zen_draw_hidden_field('products_previous_image', $pInfo->products_image); ?>
        </div>
    </div>
    <?php
    $dir_info = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory = $pInfo->products_image != '' ? substr($pInfo->products_image, 0, strpos($pInfo->products_image, '/') + 1) : '';
    ?>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_UPLOAD_DIR, 'img_dir', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_pull_down_menu('img_dir', $dir_info, $default_directory, 'class="form-control" id="img_dir"'); ?>
        </div>
    </div>
    <div class="form-group">
        <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_OVERWRITE; ?></p>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite', '0', false) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite', '1', true) . TABLE_HEADING_YES; ?></label>
        </div>
    </div>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, 'products_image_manual', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_input_field('products_image_manual', '', 'class="form-control" id="products_image_manual"'); ?>
        </div>
    </div>
<?php } ?>










<?php
// Define custom background colors for each specific image block container
$block_backgrounds = [
    1 => '#AFBBA0', 
    2 => '#4373D3',
    3 => '#6BA659',
    4 => '#D7D6CC',
    5 => '#AFBBA0',
    6 => '#4373D3', // Image 6 
    7 => '#6BA659', // Image 7 
    8 => '#D7D6CC'  // Image 8 
];

// --- MASTER SWITCH STATEMENT FIXED HERE ---
// This checks if the image manager section should actively display or use the hidden fallback
if (BASE8_MASTER_SWI == 'ON' && SHOW_TAP_THUMB == 'Show' && SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2 && ADDITIONAL_IMAGES_ADMIN_EDITPRODUCT == 'Show') {

    // Start loop from image 1 through 8
    for ($i = 1; $i <= 8; $i++) {
        // Dynamically map variable names for the current iteration
        $img_field       = "products_image" . $i;
        $prev_img_field  = "products_previous_image" . $i;
        $img_found       = "tap_p_image_found" . $i;
        $find_file       = "tap_find_p_imgfile" . $i;
        $display_file    = "tap_display_p_imgfile" . $i;
        $img_delete      = "image_delete" . $i;
        $overwrite       = "overwrite" . $i;
        $img_manual      = "products_image_manual" . $i;
        
        // Get the background color for this block, fallback to light blue if unset
        $bg_color = isset($block_backgrounds[$i]) ? $block_backgrounds[$i] : '#EBF2FA';
    ?>
        <!-- Block for Product Image <?php echo $i; ?> -->
        <div id="colourBlock" style="background: <?php echo $bg_color; ?>; border: solid thin white; padding: .5em; margin-bottom: 1em;">
            <h2><?php echo TEXT_PRODUCTS_IMAGE . ' ' . $i; ?></h2>
            
            <?php 
            // Condition A: Image recorded in DB AND file found on server
            if ($pInfo->$img_field != '' && $$img_found == 'true') { 
                // Fetch file metrics dynamically
                list($width, $height) = getimagesize(DIR_FS_CATALOG_IMAGES . $pInfo->$img_field);
                $kb = filesize(DIR_FS_CATALOG_IMAGES . $pInfo->$img_field) / 1024;
            ?>
                <div class="form-group">
                    <p class="col-sm-3 control-label"><?php echo TAP_ACTUAL_IMG; ?></p>
                    <div class="col-sm-9 col-md-6">
                        <?php 
                        echo zen_info_image($pInfo->$img_field, (is_array($pInfo->products_name) ? $pInfo->products_name[$_SESSION['languages_id']] : $pInfo->products_name), ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); 
                        echo '<br/>';
                        echo sprintf(TAP_TEXT_FILELOCA, '/images/' . $pInfo->$img_field, $width, $height, $kb); 
                        ?>
                    </div>
                </div>
                
            <?php 
            // Condition B: Image recorded in DB BUT file missing from server
            } elseif ($pInfo->$img_field != '' && $$img_found == 'false') { 
            ?>
                <div class="form-group">
                    <p class="col-sm-3 control-label"><span class="TAP_alert"><?php echo TAP_NOIMG_WARNING; ?></span></p>
                    <div class="col-sm-9 col-md-6">
                        <?php echo '<span class="TAP_alert">' . TAP_MISSING_IMGFILE . '</span><br/><br/><b>' . TAP_OUTPUT_DISPLAY_LOC . '</b>' . $$find_file . '<br/><b>' . TAP_OUTPUT_DISPLAY_LIV . '</b>' . $$display_file; ?>
                    </div>
                </div>
                <div class="form-group">
                    <p class="col-sm-3 control-label"><?php echo TAP_IMAGE_DELETE_CAT . '<br/><br/>'; ?></p>
                    <div class="col-sm-9 col-md-6">
                        <label class="radio-inline"><?php echo zen_draw_radio_field($img_delete, '0', true) . TABLE_HEADING_NO; ?></label>
                        <label class="radio-inline"><?php echo zen_draw_radio_field($img_delete, '1', false) . TABLE_HEADING_YES; ?></label>
                        <label class="radio-inline"><?php echo TAP_IMAGE_DELETE_PRODUCT_TEXT; ?></label>
                    </div>
                </div>
                
            <?php 
            // Condition C: No file recorded in DB at all
            } else { 
            ?>
                <div class="form-group">
                    <p class="col-sm-3 control-label"><?php echo TAP_NOIMG_FOUND; ?></p>
                    <div class="col-sm-9 col-md-6">
                        <?php echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); ?>
                    </div>
                </div>
            <?php } ?>

            <!-- Universal Input Controls for Upload/Overwrite/Manual Entry -->
            <div class="form-group">
                <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, $img_field, 'class="col-sm-3 control-label"'); ?>
                <div class="col-sm-9 col-md-9 col-lg-6">
                    <?php echo zen_draw_file_field($img_field, '', 'class="form-control" id="' . $img_field . '"'); ?>
                    <?php echo zen_draw_hidden_field($prev_img_field, $pInfo->$img_field); ?>
                </div>
            </div>
            
            <div class="form-group">
                <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_OVERWRITE; ?></p>
                <div class="col-sm-9 col-md-9 col-lg-6">
                    <label class="radio-inline"><?php echo zen_draw_radio_field($overwrite, '0', false) . TABLE_HEADING_NO; ?></label>
                    <label class="radio-inline"><?php echo zen_draw_radio_field($overwrite, '1', true) . TABLE_HEADING_YES; ?></label>
                </div>
            </div>
            
            <div class="form-group">
                <?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, $img_manual, 'class="col-sm-3 control-label"'); ?>
                <div class="col-sm-9 col-md-9 col-lg-6">
                    <?php echo zen_draw_input_field($img_manual, '', 'class="form-control" id="' . $img_manual . '"'); ?>
                </div>
            </div>
        </div>
    <?php 
    } // End image generation loop

} else { 
    // Fallback protection block: Prevents losing text field data when master switch is off
    for ($i = 1; $i <= 8; $i++) {
        $img_field       = "products_image" . $i;
        $prev_img_field  = "products_previous_image" . $i;
        
        echo zen_draw_hidden_field($img_field, $pInfo->$img_field);
        echo zen_draw_hidden_field($prev_img_field, $pInfo->$img_field);
    }
} // Switch Additional Product Images 
?>







<?php // Base8_Obsidian for ZC-2.0.1
/* if (BASE8_MASTER_SWI == 'ON' && SHOW_TAP_THUMB == 'Show' && SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2 && ADDITIONAL_IMAGES_ADMIN_EDITPRODUCT == 'Show' ) { ?>
<?php // products_image1 ?>
<div id="colourBlock" style="background: #AFBBA0; border: solid thin white;padding: .5em;">
    <h2><?php echo TEXT_PRODUCTS_IMAGE.' 1'; ?></h2>
<?php 
    // Output switch
    if ($pInfo->products_image1 != '' && $tap_p_image_found1 == 'true') { // Image recorded in database image file found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_ACTUAL_IMG; ?></p>
                <div class="col-sm-9 col-md-6">
        <?php echo zen_info_image($pInfo->products_image1, (is_array($pInfo->products_name) ? $pInfo->products_name[$_SESSION['languages_id']] : $pInfo->products_name), ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); // actual image will display on screen
            // Alternate image display constrain image size - echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
            echo '<br/>';
            list($width1, $height1) = getimagesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image1);
            $kb1 = filesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image1)/1024;
            echo sprintf(TAP_TEXT_FILELOCA,   '/images/' . $pInfo->products_image1, $width1, $height1, $kb1); ?>
            </div></div>
        <?php } elseif ($pInfo->products_image1 != '' && $tap_p_image_found1 == 'false') { // image in db - not found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo '<span class="TAP_alert">'.TAP_NOIMG_WARNING.'</span>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <?php echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_MISSING_IMGFILE_HELP.'</b><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_find_p_imgfile1 . '<br/><b>'.TAP_OUTPUT_DISPLAY_LIV.'</b>' . $tap_display_p_imgfile1; ?>
                </div>
            </div>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_IMAGE_DELETE_CAT.'<br/><br/>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete1', '0', true) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete1', '1', false) . TABLE_HEADING_YES; ?></label>
            <label class="radio-inline"><?php echo TAP_IMAGE_DELETE_PRODUCT_TEXT; ?></label>
                </div>
            </div>
        <?php } else { // no image found show - no_picture image ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_NOIMG_FOUND; ?></p>
                <div class="col-sm-9 col-md-6">
              <?php echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>
              </div>
            </div>
        <?php } ?>

    <div class="form-group">
        <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, 'products_image1', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_file_field('products_image1', '', 'class="form-control" id="products_image1"'); ?>
            <?php echo zen_draw_hidden_field('products_previous_image1', $pInfo->products_image1); ?>
        </div>
    </div>
    <?php
    $dir_info1 = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory1 = $pInfo->products_image1 != '' ? substr($pInfo->products_image1, 0, strpos($pInfo->products_image1, '/') + 1) : '';
    ?>
    <div class="form-group">
        <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_OVERWRITE; ?></p>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite1', '0', false) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite1', '1', true) . TABLE_HEADING_YES; ?></label>
        </div>
    </div>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, 'products_image_manual1', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_input_field('products_image_manual1', '', 'class="form-control" id="products_image_manual1"'); ?>
        </div>
    </div>
    </div>
<?php // products_image1 ?>
<?php // products_image2 ?>
<div id="colourBlock" style="background: #4373D3; border: solid thin white;padding: .5em;">
    <h2><?php echo TEXT_PRODUCTS_IMAGE.' 2'; ?></h2>
<?php 
    // Output switch
    if ($pInfo->products_image2 != '' && $tap_p_image_found2 == 'true') { // Image recorded in database image file found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_ACTUAL_IMG; ?></p>
                <div class="col-sm-9 col-md-6">
        <?php echo zen_info_image($pInfo->products_image2, (is_array($pInfo->products_name) ? $pInfo->products_name[$_SESSION['languages_id']] : $pInfo->products_name), ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); // actual image will display on screen
            // Alternate image display constrain image size - echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
            echo '<br/>';
            list($width2, $height2) = getimagesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image2);
            $kb2 = filesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image2)/1024;
            echo sprintf(TAP_TEXT_FILELOCA,   '/images/' . $pInfo->products_image2, $width2, $height2, $kb2); ?>
            </div></div>
        <?php } elseif ($pInfo->products_image2 != '' && $tap_p_image_found2 == 'false') { // image in db - not found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo '<span class="TAP_alert">'.TAP_NOIMG_WARNING.'</span>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <?php echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_MISSING_IMGFILE_HELP.'</b><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_find_p_imgfile2 . '<br/><b>'.TAP_OUTPUT_DISPLAY_LIV.'</b>' . $tap_display_p_imgfile2; ?>
                </div>
            </div>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_IMAGE_DELETE_CAT.'<br/><br/>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete2', '0', true) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete2', '1', false) . TABLE_HEADING_YES; ?></label>
            <label class="radio-inline"><?php echo TAP_IMAGE_DELETE_PRODUCT_TEXT; ?></label>
                </div>
            </div>
        <?php } else { // no image found show - no_picture image ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_NOIMG_FOUND; ?></p>
                <div class="col-sm-9 col-md-6">
              <?php echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>
              </div>
            </div>
        <?php } ?>

    <div class="form-group">
        <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, 'products_image2', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_file_field('products_image2', '', 'class="form-control" id="products_image2"'); ?>
            <?php echo zen_draw_hidden_field('products_previous_image2', $pInfo->products_image2); ?>
        </div>
    </div>
    <?php
    $dir_info2 = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory2 = $pInfo->products_image1 != '' ? substr($pInfo->products_image2, 0, strpos($pInfo->products_image2, '/') + 1) : '';
    ?>
    <div class="form-group">
        <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_OVERWRITE; ?></p>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite2', '0', false) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite2', '1', true) . TABLE_HEADING_YES; ?></label>
        </div>
    </div>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, 'products_image_manual2', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_input_field('products_image_manual2', '', 'class="form-control" id="products_image_manual2"'); ?>
        </div>
    </div>
    </div>
<?php // products_image2 ?>
<?php // products_image3 ?>
<div id="colourBlock" style="background: #6BA659; border: solid thin white;padding: .5em;">
    <h2><?php echo TEXT_PRODUCTS_IMAGE.' 3'; ?></h2>
<?php 
    // Output switch
    if ($pInfo->products_image3 != '' && $tap_p_image_found3 == 'true') { // Image recorded in database image file found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_ACTUAL_IMG; ?></p>
                <div class="col-sm-9 col-md-6">
        <?php echo zen_info_image($pInfo->products_image3, (is_array($pInfo->products_name) ? $pInfo->products_name[$_SESSION['languages_id']] : $pInfo->products_name), ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); // actual image will display on screen
            // Alternate image display constrain image size - echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
            echo '<br/>';
            list($width3, $height3) = getimagesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image3);
            $kb3 = filesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image3)/1024;
            echo sprintf(TAP_TEXT_FILELOCA,   '/images/' . $pInfo->products_image3, $width3, $height3, $kb3); ?>
            </div></div>
        <?php } elseif ($pInfo->products_image3 != '' && $tap_p_image_found3 == 'false') { // image in db - not found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo '<span class="TAP_alert">'.TAP_NOIMG_WARNING.'</span>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <?php echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_MISSING_IMGFILE_HELP.'</b><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_find_p_imgfile3 . '<br/><b>'.TAP_OUTPUT_DISPLAY_LIV.'</b>' . $tap_display_p_imgfile3; ?>
                </div>
            </div>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_IMAGE_DELETE_CAT.'<br/><br/>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete3', '0', true) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete3', '1', false) . TABLE_HEADING_YES; ?></label>
            <label class="radio-inline"><?php echo TAP_IMAGE_DELETE_PRODUCT_TEXT; ?></label>
                </div>
            </div>
        <?php } else { // no image found show - no_picture image ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_NOIMG_FOUND; ?></p>
                <div class="col-sm-9 col-md-6">
              <?php echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>
              </div>
            </div>
        <?php } ?>

    <div class="form-group">
        <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, 'products_image3', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_file_field('products_image3', '', 'class="form-control" id="products_image3"'); ?>
            <?php echo zen_draw_hidden_field('products_previous_image3', $pInfo->products_image3); ?>
        </div>
    </div>
    <?php
    $dir_info3 = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory3 = $pInfo->products_image1 != '' ? substr($pInfo->products_image3, 0, strpos($pInfo->products_image3, '/') + 1) : '';
    ?>
    <div class="form-group">
        <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_OVERWRITE; ?></p>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite3', '0', false) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite3', '1', true) . TABLE_HEADING_YES; ?></label>
        </div>
    </div>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, 'products_image_manual3', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_input_field('products_image_manual3', '', 'class="form-control" id="products_image_manual3"'); ?>
        </div>
    </div>
    </div>
<?php // products_image3 ?>
<?php // products_image4 ?>
<div id="colourBlock" style="background: #D7D6CC; border: solid thin white;padding: .5em;">
    <h2><?php echo TEXT_PRODUCTS_IMAGE.' 4'; ?></h2>
<?php 
    // Output switch
    if ($pInfo->products_image4 != '' && $tap_p_image_found4 == 'true') { // Image recorded in database image file found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_ACTUAL_IMG; ?></p>
                <div class="col-sm-9 col-md-6">
        <?php echo zen_info_image($pInfo->products_image4, (is_array($pInfo->products_name) ? $pInfo->products_name[$_SESSION['languages_id']] : $pInfo->products_name), ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); // actual image will display on screen
            // Alternate image display constrain image size - echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
            echo '<br/>';
            list($width4, $height4) = getimagesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image4);
            $kb4 = filesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image4)/1024;
            echo sprintf(TAP_TEXT_FILELOCA,   '/images/' . $pInfo->products_image4, $width4, $height4, $kb4); ?>
            </div></div>
        <?php } elseif ($pInfo->products_image4 != '' && $tap_p_image_found4 == 'false') { // image in db - not found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo '<span class="TAP_alert">'.TAP_NOIMG_WARNING.'</span>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <?php echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_MISSING_IMGFILE_HELP.'</b><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_find_p_imgfile4 . '<br/><b>'.TAP_OUTPUT_DISPLAY_LIV.'</b>' . $tap_display_p_imgfile4; ?>
                </div>
            </div>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_IMAGE_DELETE_CAT.'<br/><br/>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete4', '0', true) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete4', '1', false) . TABLE_HEADING_YES; ?></label>
            <label class="radio-inline"><?php echo TAP_IMAGE_DELETE_PRODUCT_TEXT; ?></label>
                </div>
            </div>
        <?php } else { // no image found show - no_picture image ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_NOIMG_FOUND; ?></p>
                <div class="col-sm-9 col-md-6">
              <?php echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>
              </div>
            </div>
        <?php } ?>

    <div class="form-group">
        <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, 'products_image4', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_file_field('products_image4', '', 'class="form-control" id="products_image4"'); ?>
            <?php echo zen_draw_hidden_field('products_previous_image4', $pInfo->products_image4); ?>
        </div>
    </div>
    <?php
    $dir_info4 = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory4 = $pInfo->products_image1 != '' ? substr($pInfo->products_image4, 0, strpos($pInfo->products_image4, '/') + 1) : '';
    ?>
    <div class="form-group">
        <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_OVERWRITE; ?></p>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite4', '0', false) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite4', '1', true) . TABLE_HEADING_YES; ?></label>
        </div>
    </div>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, 'products_image_manual4', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_input_field('products_image_manual4', '', 'class="form-control" id="products_image_manual4"'); ?>
        </div>
    </div>
    </div>
<?php // products_image4 ?>
<?php // products_image5 ?>
<div id="colourBlock" style="background: #AFBBA0; border: solid thin white;padding: .5em;">
    <h2><?php echo TEXT_PRODUCTS_IMAGE.' 5'; ?></h2>
<?php 
    // Output switch
    if ($pInfo->products_image5 != '' && $tap_p_image_found5 == 'true') { // Image recorded in database image file found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_ACTUAL_IMG; ?></p>
                <div class="col-sm-9 col-md-6">
        <?php echo zen_info_image($pInfo->products_image5, (is_array($pInfo->products_name) ? $pInfo->products_name[$_SESSION['languages_id']] : $pInfo->products_name), ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); // actual image will display on screen
            // Alternate image display constrain image size - echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
            echo '<br/>';
            list($width5, $height5) = getimagesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image5);
            $kb5 = filesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image5)/1024;
            echo sprintf(TAP_TEXT_FILELOCA,   '/images/' . $pInfo->products_image5, $width5, $height5, $kb5); ?>
            </div></div>
        <?php } elseif ($pInfo->products_image5 != '' && $tap_p_image_found5 == 'false') { // image in db - not found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo '<span class="TAP_alert">'.TAP_NOIMG_WARNING.'</span>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <?php echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_MISSING_IMGFILE_HELP.'</b><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_find_p_imgfile5 . '<br/><b>'.TAP_OUTPUT_DISPLAY_LIV.'</b>' . $tap_display_p_imgfile5; ?>
                </div>
            </div>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_IMAGE_DELETE_CAT.'<br/><br/>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete5', '0', true) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete5', '1', false) . TABLE_HEADING_YES; ?></label>
            <label class="radio-inline"><?php echo TAP_IMAGE_DELETE_PRODUCT_TEXT; ?></label>
                </div>
            </div>
        <?php } else { // no image found show - no_picture image ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_NOIMG_FOUND; ?></p>
                <div class="col-sm-9 col-md-6">
              <?php echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>
              </div>
            </div>
        <?php } ?>

    <div class="form-group">
        <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, 'products_image5', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_file_field('products_image5', '', 'class="form-control" id="products_image5"'); ?>
            <?php echo zen_draw_hidden_field('products_previous_image5', $pInfo->products_image5); ?>
        </div>
    </div>
    <?php
    $dir_info5 = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory5 = $pInfo->products_image1 != '' ? substr($pInfo->products_image5, 0, strpos($pInfo->products_image5, '/') + 1) : '';
    ?>
    <div class="form-group">
        <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_OVERWRITE; ?></p>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite5', '0', false) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite5', '1', true) . TABLE_HEADING_YES; ?></label>
        </div>
    </div>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, 'products_image_manual5', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_input_field('products_image_manual5', '', 'class="form-control" id="products_image_manual5"'); ?>
        </div>
    </div>
    </div>
<?php // products_image5 ?>
<?php // products_image6 ?>
<div id="colourBlock" style="background: #4373D3; border: solid thin white;padding: .5em;">
    <h2><?php echo TEXT_PRODUCTS_IMAGE.' 6'; ?></h2>
<?php 
    // Output switch
    if ($pInfo->products_image6 != '' && $tap_p_image_found6 == 'true') { // Image recorded in database image file found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_ACTUAL_IMG; ?></p>
                <div class="col-sm-9 col-md-6">
        <?php echo zen_info_image($pInfo->products_image6, (is_array($pInfo->products_name) ? $pInfo->products_name[$_SESSION['languages_id']] : $pInfo->products_name), ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); // actual image will display on screen
            // Alternate image display constrain image size - echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
            echo '<br/>';
            list($width6, $height6) = getimagesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image6);
            $kb6 = filesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image6)/1024;
            echo sprintf(TAP_TEXT_FILELOCA,   '/images/' . $pInfo->products_image6, $width6, $height6, $kb6); ?>
            </div></div>
        <?php } elseif ($pInfo->products_image6 != '' && $tap_p_image_found6 == 'false') { // image in db - not found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo '<span class="TAP_alert">'.TAP_NOIMG_WARNING.'</span>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <?php echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_MISSING_IMGFILE_HELP.'</b><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_find_p_imgfile6 . '<br/><b>'.TAP_OUTPUT_DISPLAY_LIV.'</b>' . $tap_display_p_imgfile6; ?>
                </div>
            </div>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_IMAGE_DELETE_CAT.'<br/><br/>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete6', '0', true) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete6', '1', false) . TABLE_HEADING_YES; ?></label>
            <label class="radio-inline"><?php echo TAP_IMAGE_DELETE_PRODUCT_TEXT; ?></label>
                </div>
            </div>
        <?php } else { // no image found show - no_picture image ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_NOIMG_FOUND; ?></p>
                <div class="col-sm-9 col-md-6">
              <?php echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>
              </div>
            </div>
        <?php } ?>

    <div class="form-group">
        <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, 'products_image6', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_file_field('products_image6', '', 'class="form-control" id="products_image6"'); ?>
            <?php echo zen_draw_hidden_field('products_previous_image6', $pInfo->products_image6); ?>
        </div>
    </div>
    <?php
    $dir_info6 = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory6 = $pInfo->products_image1 != '' ? substr($pInfo->products_image6, 0, strpos($pInfo->products_image6, '/') + 1) : '';
    ?>
    <div class="form-group">
        <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_OVERWRITE; ?></p>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite6', '0', false) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite6', '1', true) . TABLE_HEADING_YES; ?></label>
        </div>
    </div>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, 'products_image_manual6', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_input_field('products_image_manual6', '', 'class="form-control" id="products_image_manual6"'); ?>
        </div>
    </div>
    </div>
<?php // products_image6 ?>
<?php // products_image7 ?>
<div id="colourBlock" style="background: #6BA659; border: solid thin white;padding: .5em;">
    <h2><?php echo TEXT_PRODUCTS_IMAGE.' 7'; ?></h2>
<?php 
    // Output switch
    if ($pInfo->products_image7 != '' && $tap_p_image_found7 == 'true') { // Image recorded in database image file found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_ACTUAL_IMG; ?></p>
                <div class="col-sm-9 col-md-6">
        <?php echo zen_info_image($pInfo->products_image7, (is_array($pInfo->products_name) ? $pInfo->products_name[$_SESSION['languages_id']] : $pInfo->products_name), ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); // actual image will display on screen
            // Alternate image display constrain image size - echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
            echo '<br/>';
            list($width7, $height7) = getimagesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image7);
            $kb7 = filesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image7)/1024;
            echo sprintf(TAP_TEXT_FILELOCA,   '/images/' . $pInfo->products_image7, $width7, $height7, $kb7); ?>
            </div></div>
        <?php } elseif ($pInfo->products_image7 != '' && $tap_p_image_found7 == 'false') { // image in db - not found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo '<span class="TAP_alert">'.TAP_NOIMG_WARNING.'</span>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <?php echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_MISSING_IMGFILE_HELP.'</b><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_find_p_imgfile7 . '<br/><b>'.TAP_OUTPUT_DISPLAY_LIV.'</b>' . $tap_display_p_imgfile7; ?>
                </div>
            </div>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_IMAGE_DELETE_CAT.'<br/><br/>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete7', '0', true) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete7', '1', false) . TABLE_HEADING_YES; ?></label>
            <label class="radio-inline"><?php echo TAP_IMAGE_DELETE_PRODUCT_TEXT; ?></label>
                </div>
            </div>
        <?php } else { // no image found show - no_picture image ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_NOIMG_FOUND; ?></p>
                <div class="col-sm-9 col-md-6">
              <?php echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>
              </div>
            </div>
        <?php } ?>

    <div class="form-group">
        <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, 'products_image7', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_file_field('products_image7', '', 'class="form-control" id="products_image7"'); ?>
            <?php echo zen_draw_hidden_field('products_previous_image7', $pInfo->products_image7); ?>
        </div>
    </div>
    <?php
    $dir_info7 = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory7 = $pInfo->products_image1 != '' ? substr($pInfo->products_image7, 0, strpos($pInfo->products_image7, '/') + 1) : '';
    ?>
    <div class="form-group">
        <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_OVERWRITE; ?></p>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite7', '0', false) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite7', '1', true) . TABLE_HEADING_YES; ?></label>
        </div>
    </div>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, 'products_image_manual7', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_input_field('products_image_manual7', '', 'class="form-control" id="products_image_manual7"'); ?>
        </div>
    </div>
    </div>
<?php // products_image7 ?>
<?php // products_image8 ?>
<div id="colourBlock" style="background: #D7D6CC; border: solid thin white;padding: .5em;">
    <h2><?php echo TEXT_PRODUCTS_IMAGE.' 8'; ?></h2>
<?php 
    // Output switch
    if ($pInfo->products_image8 != '' && $tap_p_image_found8 == 'true') { // Image recorded in database image file found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_ACTUAL_IMG; ?></p>
                <div class="col-sm-9 col-md-6">
        <?php echo zen_info_image($pInfo->products_image8, (is_array($pInfo->products_name) ? $pInfo->products_name[$_SESSION['languages_id']] : $pInfo->products_name), ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); // actual image will display on screen
            // Alternate image display constrain image size - echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
            echo '<br/>';
            list($width8, $height8) = getimagesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image8);
            $kb8 = filesize(DIR_FS_CATALOG_IMAGES . $pInfo->products_image8)/1024;
            echo sprintf(TAP_TEXT_FILELOCA,   '/images/' . $pInfo->products_image8, $width8, $height8, $kb8); ?>
            </div></div>
        <?php } elseif ($pInfo->products_image8 != '' && $tap_p_image_found8 == 'false') { // image in db - not found on server ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo '<span class="TAP_alert">'.TAP_NOIMG_WARNING.'</span>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <?php echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_MISSING_IMGFILE_HELP.'</b><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_find_p_imgfile8 . '<br/><b>'.TAP_OUTPUT_DISPLAY_LIV.'</b>' . $tap_display_p_imgfile8; ?>
                </div>
            </div>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_IMAGE_DELETE_CAT.'<br/><br/>'; ?></p>
                <div class="col-sm-9 col-md-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete8', '0', true) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('image_delete8', '1', false) . TABLE_HEADING_YES; ?></label>
            <label class="radio-inline"><?php echo TAP_IMAGE_DELETE_PRODUCT_TEXT; ?></label>
                </div>
            </div>
        <?php } else { // no image found show - no_picture image ?>
            <div class="form-group">
              <p class="col-sm-3 control-label"><?php echo TAP_NOIMG_FOUND; ?></p>
                <div class="col-sm-9 col-md-6">
              <?php echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>'; ?>
              </div>
            </div>
        <?php } ?>

    <div class="form-group">
        <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, 'products_image8', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_file_field('products_image8', '', 'class="form-control" id="products_image8"'); ?>
            <?php echo zen_draw_hidden_field('products_previous_image8', $pInfo->products_image8); ?>
        </div>
    </div>
    <?php
    $dir_info8 = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory8 = $pInfo->products_image1 != '' ? substr($pInfo->products_image8, 0, strpos($pInfo->products_image8, '/') + 1) : '';
    ?>
    <div class="form-group">
        <p class="col-sm-3 control-label"><?php echo TEXT_IMAGES_OVERWRITE; ?></p>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite8', '0', false) . TABLE_HEADING_NO; ?></label>
            <label class="radio-inline"><?php echo zen_draw_radio_field('overwrite8', '1', true) . TABLE_HEADING_YES; ?></label>
        </div>
    </div>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_PRODUCTS_IMAGE_MANUAL, 'products_image_manual8', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_input_field('products_image_manual8', '', 'class="form-control" id="products_image_manual8"'); ?>
        </div>
    </div>
    </div>
<?php // products_image8 ?>
<?php } else { // prevent erasing field data when switch is off
    echo zen_draw_hidden_field('products_image1', $pInfo->products_image1);
    echo zen_draw_hidden_field('products_previous_image1', $pInfo->products_image1);
    echo zen_draw_hidden_field('products_image2', $pInfo->products_image2);
    echo zen_draw_hidden_field('products_previous_image2', $pInfo->products_image2);
    echo zen_draw_hidden_field('products_image3', $pInfo->products_image3);
    echo zen_draw_hidden_field('products_previous_image3', $pInfo->products_image3);
    echo zen_draw_hidden_field('products_image4', $pInfo->products_image4);
    echo zen_draw_hidden_field('products_previous_image4', $pInfo->products_image4);
    echo zen_draw_hidden_field('products_image5', $pInfo->products_image5);
    echo zen_draw_hidden_field('products_previous_image5', $pInfo->products_image5);
    echo zen_draw_hidden_field('products_image6', $pInfo->products_image6);
    echo zen_draw_hidden_field('products_previous_image6', $pInfo->products_image6);
    echo zen_draw_hidden_field('products_image7', $pInfo->products_image7);
    echo zen_draw_hidden_field('products_previous_image7', $pInfo->products_image7);
    echo zen_draw_hidden_field('products_image8', $pInfo->products_image8);
    echo zen_draw_hidden_field('products_previous_image8', $pInfo->products_image8);
} */ // Twitch Additional Product Images ?>

    <?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_TAP_THUMB == 'Show') { // Show Additional Products (legacy ZC image display) ?>
        <?php if (SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 0) { // Hide when master product type switch is off ?>
    <hr>
        <div class="form-group">
          <p class="col-sm-3 control-label"><?php echo TAP_ADDITIONAL_IMAGES_TITLE; ?></p>
            <div class="col-sm-9 col-md-6">
            <?php echo TAP_ADDITIONAL_IMAGES_OFF_0; ?>
        </div></div>
        <?php } else { ?>
    <hr>
        <div class="form-group">
          <p class="col-sm-3 control-label"><?php echo TAP_ADDITIONAL_IMAGES_TITLE; ?></p>
            <div class="col-sm-9 col-md-6">
            <?php
            if (empty($pInfo->products_image)) { 
            // new product or no image found 
        echo (SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 1) ? TAP_ADDITIONAL_IMAGES_ON : (SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2 ? TAP_ADDITIONAL_IMAGES_OFFTEXT : TAP_ADDITIONAL_IMAGES_OFF); // General Product Type
            } else { // images found
        echo (SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 1) ? TAP_ADDITIONAL_IMAGES_ONTEXT : (SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2 ? TAP_ADDITIONAL_IMAGES_OFFTEXT_2 : TAP_ADDITIONAL_IMAGES_OFFTEXT); // General Product Type
            } ?>
            </div>
        </div>
<?php if (!empty($pInfo->products_image)) { // Hide on new_product
/* Raven previous version  */ 
$images_array = array();
      // prepare image name
      $products_image_extension = substr($pInfo->products_image, strrpos($pInfo->products_image, '.')); // .jpg
      $products_image_base = str_replace($products_image_extension, '', $pInfo->products_image); // medium/Squeakers

$products_image_match = '';
$products_image_base_sub_match = '';

      // if in a subdirectory
      if (strrpos($pInfo->products_image, '/')) {
        $products_image_match = substr($pInfo->products_image, strrpos($pInfo->products_image, '/')+1); // = Sqeakers.jpg
        // echo '<br> TEST 1: I match ' . $products_image_match . ' - ' . $file . ' -  base ' . $products_image_base . '<br>'; // products_image_match only has first found filename in it = Squeakers
        $products_image_match = str_replace($products_image_extension, '', $products_image_match);
        $products_image_base = $products_image_match; // products_image_base now = Squeakers
        $products_image_base_sub_match = (strtok($pInfo->products_image, '/').'/'); // add slash
        $products_image_directory = DIR_FS_CATALOG.DIR_WS_IMAGES.$products_image_base_sub_match;
      } else {
        $products_image_directory = DIR_FS_CATALOG.DIR_WS_IMAGES;
      }

      // Check for additional matching images
      $file_extension = $products_image_extension;
      if ($dir = @dir($products_image_directory)) {
        while ($file = $dir->read()) {
         
          if (!is_dir($products_image_directory . $file)) {
            //if (substr($file, strrpos($file, '.')) == $file_extension) {  ## commented to accept all extensions for addtional image group
(isset($products_image_match) ? $products_image_match : ''); // Raven fix
                    if(preg_match('/' . $products_image_match . '/i', $file) == '1') { // check against match in sub directory
              if(preg_match('/' . $products_image_base . '/i', $file) == 1) {
                if ($products_image_base_sub_match.$file != $pInfo->products_image) {
                  if ($products_image_base . str_replace($products_image_base, '', $file) == $file) {
                      // echo 'I AM A MATCH ' . $file . '<br>';
                    $images_array[] = $file;
                  } else {
                      // echo 'I AM NOT A MATCH ' . $file . '<br>';
                  }
                }}
            //}  ## commented to accept all extensions for addtional image group - Netsparx 
          }}}
        if (sizeof($images_array)) { sort($images_array); }
        $dir->close();
      }

    // Build output based on images found
    $num_images = sizeof($images_array);

      if ($num_images) {
        for ($i=0, $n=$num_images; $i<$n; $i++) {
            $file = $images_array[$i];
        if (strrpos($pInfo->products_image, '/')) {
            $base_image = DIR_WS_CATALOG_IMAGES . $products_image_base_sub_match. $file;
        } else {
            $base_image = DIR_WS_CATALOG_IMAGES . $file;
        }

    // prepare display image
    // $thumb_slashes = zen_image($base_image, addslashes($products_name), ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT);
    $thumb_slashes = zen_image($base_image, $pInfo->products_name, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT); // do not add slashes
?>
    <div class="form-group">
    <p class="col-sm-3 control-label"></p>
        <div id="foundimage" class="col-sm-9 col-md-6">
        <hr/>
        <?php if (SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 1 || SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2) { // hide images when switch is off - updated for Twitch Additional Product Images
        // display image ?>
        <strong><?php echo TAP_IMG_FOUND_LEGACY.'.'; ?></strong><br><br>
        <?php echo $thumb_slashes.'<br>'; 
          list($width, $height) = getimagesize($products_image_directory . $file);
          $kb = filesize($products_image_directory . $file)/1024;
        if (strrpos($pInfo->products_image, '/')) {
          echo sprintf(TAP_TEXT_FILELOCA, DIR_WS_IMAGES .$products_image_base_sub_match. $file, $width, $height, $kb); 
          } else {
          echo sprintf(TAP_TEXT_FILELOCA, DIR_WS_IMAGES . $file, $width, $height, $kb); 
        } } ?>
        <br><br>
        <?php if (SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2) { echo NOTICE_LEGACY_IMG_FOUND; } ?>

        </div></div>
    <?php  } // end for loop
    } // endif ?>

        <?php if ((empty($num_images)) && (!empty($pInfo->products_image))) { // positive feedback - live check outside switch gate ?>
        <div class="form-group">
        <p class="col-sm-3 control-label"></p>
            <div class="col-sm-9 col-md-6">
            <?php echo TAP_NOIMG_FOUND.'.'; ?>
        </div></div>
        <?php } ?>

  <?php } // hide from add new_product display ?>

<?php } } ?>

    <hr>
  <div class="form-group">
    <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCTS_URL; ?><span class="help-block"><?php echo TEXT_PRODUCTS_URL_WITHOUT_HTTP; ?></span></p>
    <div class="col-sm-9 col-md-6">
        <?php
        for ($i = 0, $n = count($languages); $i < $n; $i++) {
          ?>
        <div class="input-group">
          <span class="input-group-addon">
              <?php echo zen_image(DIR_WS_CATALOG_LANGUAGES . $languages[$i]['directory'] . '/images/' . $languages[$i]['image'], $languages[$i]['name']); ?>
          </span>
          <?php echo zen_draw_input_field('products_url[' . $languages[$i]['id'] . ']', htmlspecialchars($products_url[$languages[$i]['id']] ?? zen_get_products_url($pInfo->products_id, $languages[$i]['id']), ENT_COMPAT, CHARSET, TRUE), zen_set_field_length(TABLE_PRODUCTS_DESCRIPTION, 'products_url') . ' class="form-control" inputmode="url"'); ?>
        </div>
        <br>
        <?php
      }
      ?>
    </div>
  </div>
  <div class="well product-shipping-measurements">
      <h2><?php echo TEXT_SHIPPING_PACKAGE_DETAILS; ?></h2>
  <div class="form-group">
      <?php echo zen_draw_label(TEXT_PRODUCTS_WEIGHT, 'products_weight', 'class="col-sm-3 control-label"'); ?>
      <?php echo zen_get_translated_config_setting('SHIPPING_WEIGHT_UNITS', 'TEXT_SHIPPING_', SHIPPING_WEIGHT_UNITS); ?>
    <div class="col-sm-6 col-md-4">
        <?php echo zen_draw_input_field('products_weight', $pInfo->products_weight, 'class="form-control" id="products_weight" inputmode="decimal"'); ?>
    </div>
  </div>
  <div class="form-group">
    <?php echo zen_draw_label(TEXT_PRODUCTS_LENGTH, 'products_length', 'class="col-sm-3 control-label"'); ?>
      <?php echo zen_get_translated_config_setting('SHIPPING_DIMENSION_UNITS', 'TEXT_SHIPPING_', SHIPPING_DIMENSION_UNITS); ?>
    <div class="col-sm-6 col-md-4">
    <?php echo zen_draw_input_field('products_length', $pInfo->products_length, 'class="form-control" id="products_length" inputmode="decimal"'); ?>
    </div>
  </div>
  <div class="form-group">
     <?php echo zen_draw_label(TEXT_PRODUCTS_WIDTH, 'products_width', 'class="col-sm-3 control-label"'); ?>
      <?php echo zen_get_translated_config_setting('SHIPPING_DIMENSION_UNITS', 'TEXT_SHIPPING_', SHIPPING_DIMENSION_UNITS); ?>
    <div class="col-sm-6 col-md-4">
    <?php echo zen_draw_input_field('products_width', $pInfo->products_width, 'class="form-control" id="products_width" inputmode="decimal"'); ?>
    </div>
  </div>
    <div class="form-group">
    <?php echo zen_draw_label(TEXT_PRODUCTS_HEIGHT, 'products_height', 'class="col-sm-3 control-label"'); ?>
        <?php echo zen_get_translated_config_setting('SHIPPING_DIMENSION_UNITS', 'TEXT_SHIPPING_', SHIPPING_DIMENSION_UNITS); ?>
    <div class="col-sm-6 col-md-4">
    <?php echo zen_draw_input_field('products_height', $pInfo->products_height, 'class="form-control" id="products_height" inputmode="decimal"'); ?>
    </div>
  </div>
  <div class="form-group">
    <label class="col-sm-3 control-label" for="product_ships_in_own_box"><?php echo TEXT_PRODUCT_SHIPS_IN_OWN_BOX; ?></label>
    <div class="col-sm-6 col-md-4">
    <?php echo zen_draw_checkbox_field('product_ships_in_own_box', '1', $pInfo->product_ships_in_own_box, '', 'id="product_ships_in_own_box"') . '&nbsp;' . TEXT_PRODUCT_SHIPS_IN_OWN_BOX_HELP . '&nbsp;' ?>
    </div>
  </div>
  </div>
  <div class="form-group">
      <?php echo zen_draw_label(TEXT_PRODUCTS_SORT_ORDER, 'products_sort_order', 'class="col-sm-3 control-label"'); ?>
    <div class="col-sm-9 col-md-6">
      <?php echo zen_draw_input_field('products_sort_order', $pInfo->products_sort_order, 'class="form-control" id="products_sort_order" inputmode="decimal"'); ?>
    </div>
    <?php
    echo zen_draw_hidden_field('products_date_added', (zen_not_null($pInfo->products_date_added) ? $pInfo->products_date_added : date('Y-m-d')));
    echo ((isset($_GET['search']) && !empty($_GET['search'])) ? zen_draw_hidden_field('search', $_GET['search']) : '');
    echo ((isset($_POST['search']) && !empty($_POST['search']) && empty($_GET['search'])) ? zen_draw_hidden_field('search', $_POST['search']) : '');
    ?>
  </div>
<?php // Twitch Product Traits ?>

<?php // Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') { ?>
<div id="colourtraitsBlock" style="background: #919EC3; border: solid thin white;padding: .5em;">
  <div class="form-group">
    <p class="col-sm-3 control-label"><?php echo LABEL_PRODUCT_TRAIT_ONE; ?></p>
    <div class="col-sm-9 col-md-6">
<?php if (PRODUCT_TRAITS_ONE_TYPE == 'link') {
        for ($i = 0, $n = count($languages); $i < $n; $i++) { ?>
        <div class="input-group"><span class="input-group-addon">
              <?php echo zen_image(DIR_WS_CATALOG_LANGUAGES . $languages[$i]['directory'] . '/images/' . $languages[$i]['image'], $languages[$i]['name']); ?>
          </span>
          <?php echo zen_draw_input_field('product_trait_one[' . $languages[$i]['id'] . ']', htmlspecialchars((string)(isset($product_trait_one[$languages[$i]['id']]) ? $product_trait_one[$languages[$i]['id']] : zen_get_product_trait_one($pInfo->products_id, $languages[$i]['id'])), ENT_COMPAT, CHARSET, TRUE), zen_set_field_length(TABLE_PRODUCTS_DESCRIPTION, 'product_trait_one') . ' class="form-control"'); ?></div>
          
        <?php
      }
} else { // image or text field selected
      echo zen_draw_input_field('product_trait_one', $pInfo->product_trait_one, 'class="form-control" id="product_trait_one"');
      echo '<br/>';
} ?>
    <?php echo ''.PRODUCT_TRAITS_TYPE_SET.PRODUCT_TRAITS_ONE_TYPE; ?>
    </div>
  </div>
  
  <div class="form-group">
    <p class="col-sm-3 control-label"><?php echo LABEL_PRODUCT_TRAIT_TWO; ?></p>
    <div class="col-sm-9 col-md-6">
    <?php if (PRODUCT_TRAITS_TWO_TYPE == 'link') {
        for ($i = 0, $n = count($languages); $i < $n; $i++) { ?>
        <div class="input-group"><span class="input-group-addon">
              <?php echo zen_image(DIR_WS_CATALOG_LANGUAGES . $languages[$i]['directory'] . '/images/' . $languages[$i]['image'], $languages[$i]['name']); ?>
          </span>
        <?php
echo zen_draw_input_field('product_trait_two[' . $languages[$i]['id'] . ']', htmlspecialchars((string)(isset($product_trait_two[$languages[$i]['id']]) ? $product_trait_two[$languages[$i]['id']] : zen_get_product_trait_two($pInfo->products_id, $languages[$i]['id'])), ENT_COMPAT, CHARSET, TRUE), zen_set_field_length(TABLE_PRODUCTS_DESCRIPTION, 'product_trait_two') . ' class="form-control"');
          ?></div>
        <?php
      }
    } else { // image or text field selected
      echo zen_draw_input_field('product_trait_two', $pInfo->product_trait_two, 'class="form-control" id="product_trait_two"');
      echo '<br/>';
    } ?>
      <?php echo ''.PRODUCT_TRAITS_TYPE_SET.PRODUCT_TRAITS_TWO_TYPE; ?>
    </div>
  </div>
  <div class="form-group">
    <p class="col-sm-3 control-label"><?php echo LABEL_PRODUCT_TRAIT_THREE; ?></p>
    <div class="col-sm-9 col-md-6">
    <?php if (PRODUCT_TRAITS_THREE_TYPE == 'link') {
        for ($i = 0, $n = count($languages); $i < $n; $i++) { ?>
        <div class="input-group"><span class="input-group-addon">
              <?php echo zen_image(DIR_WS_CATALOG_LANGUAGES . $languages[$i]['directory'] . '/images/' . $languages[$i]['image'], $languages[$i]['name']); ?>
          </span>
          <?php echo zen_draw_input_field('product_trait_three[' . $languages[$i]['id'] . ']', htmlspecialchars((string)(isset($product_trait_three[$languages[$i]['id']]) ? $product_trait_three[$languages[$i]['id']] : zen_get_product_trait_three($pInfo->products_id, $languages[$i]['id'])), ENT_COMPAT, CHARSET, TRUE), zen_set_field_length(TABLE_PRODUCTS_DESCRIPTION, 'product_trait_three') . ' class="form-control"'); ?></div>
        <?php
      }
    } else { // image or text field selected
      echo zen_draw_input_field('product_trait_three', $pInfo->product_trait_three, 'class="form-control" id="product_trait_three"'); 
      echo '<br/>';
    } ?>
      <?php echo ''.PRODUCT_TRAITS_TYPE_SET.PRODUCT_TRAITS_THREE_TYPE; ?>
    </div>
  </div>
  <div class="form-group">
    <p class="col-sm-3 control-label"><?php echo TEXT_PRODUCT_TRAIT_NOTE; ?></p>
    <div class="col-sm-9 col-md-6">
    <?php echo TEXT_PRODUCT_TRAIT_NOTE_MSG; ?>
    </div>
  </div>
</div>
<?php } else { // prevent erasing field data when switch is off
    echo zen_draw_hidden_field('product_trait_one', $pInfo->product_trait_one);
    echo zen_draw_hidden_field('product_trait_two', $pInfo->product_trait_two);
    echo zen_draw_hidden_field('product_trait_three', $pInfo->product_trait_three);
    } ?>
<?php // Twitch Product Traits ?>

<br/><br/>

  <?php echo '</form>'; ?>
</div>
