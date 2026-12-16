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
  'products_id' => '',
  'products_quantity' => '0',
  'products_model' => '',
  'products_image' => '',
  'products_image1' => '',
  'products_image2' => '',
  'products_image3' => '',
  'products_image4' => '',
  'products_image5' => '',
  'products_image6' => '',
  'products_image7' => '',
  'products_image8' => '',
  'products_price' => '0.0000',
  'products_price_w' => '0',
  'products_virtual' => 0,
  'products_weight' => '0',
  'products_length' => '',
  'products_width' => '',
  'products_height' => '',
  'product_ships_in_own_box' => '',
  'products_date_added' => '',
  'products_last_modified' => '',
  'products_date_available' => '',
  'products_status' => '1',
  'products_tax_class_id' => 0,
  'manufacturers_id' => '',
  'products_quantity_order_min' => '1',
  'products_quantity_order_units' => '1',
  'products_priced_by_attribute' => '0',
  'product_is_free' => '0',
  'product_is_call' => '0',
  'products_quantity_mixed' => '1',
  'product_is_always_free_shipping' => 0,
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
$manufacturers = $db->Execute("SELECT manufacturers_id, manufacturers_name
                               FROM " . TABLE_MANUFACTURERS . "
                               ORDER BY manufacturers_name");
foreach ($manufacturers as $manufacturer) {
  $manufacturers_array[] = [
    'id' => $manufacturer['manufacturers_id'],
    'text' => $manufacturer['manufacturers_name'],
  ];
}

// set to out of stock if categories_status is off and new product or existing products_status is off
if (zen_get_categories_status($current_category_id) == 0 && $pInfo->products_status != 1) {
  $pInfo->products_status = 0;
}
?>
<div class="container-fluid BlackRaven">
<?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_TAP_THUMB == 'Show') { // Category and Product Image Heading ?>
    <div class="row">
        <div class="text-center">
        <h2 class="BlackRaven"><?php echo TEXT_PTYPE_DOCUMENT_GENERAL; ?></h2>
        <br></div>
    </div>
<?php
    echo zen_draw_form('new_product', FILENAME_PRODUCT, 'cPath=' . $current_category_id . (isset($_GET['pID']) ? '&pID=' . $_GET['pID'] : '') . '&action=new_product_preview' . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '') . ( (isset($_GET['search']) && !empty($_GET['search'])) ? '&search=' . $_GET['search'] : '') . ( (isset($_POST['search']) && !empty($_POST['search']) && empty($_GET['search'])) ? '&search=' . $_POST['search'] : ''), 'post', 'enctype="multipart/form-data" class="form-horizontal"');
    if (isset($product_type)) {
      echo zen_draw_hidden_field('product_type', $product_type);
    }

    $tap_find_p_imgfile = DIR_FS_CATALOG_IMAGES . $pInfo->products_image;
    $tap_display_p_imgfile = DIR_WS_CATALOG_IMAGES . $pInfo->products_image; // Display direct web path
    // Image Check
      if (file_exists($tap_find_p_imgfile)) { // found image file
        $tap_p_image_found = 'true'; 
        } else { // image file does not exist
        $tap_p_image_found = 'false'; }
?>

<div class="form-group">
    <div class="col-sm-3 text-right">
    <?php echo TAP_CATIMG_TITLE.'&nbsp;'.($cInfo->categories_image != '' ? zen_image(DIR_WS_CATALOG_IMAGES . $cInfo->categories_image, $cInfo->categories_name, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) : zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $cInfo->categories_name, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) ); ?>
      </div>
    <div class="col-sm-4"><?php echo sprintf(TEXT_NEW_PRODUCT, zen_output_generated_category_path($current_category_id)); ?></h3>
    <?php if (isset($_GET['pID'])) { echo '<h3 class="BlackRaven">'.TAP_PRODID_TITLE. $_GET['pID'] .'</h3>'; } // show product id ?>
  </div>
    <div class="col-sm-4 text-right">
<?php // Output switch
      if ($pInfo->products_image != '' && $tap_p_image_found == 'true') { // Image recorded in database image file found on server
        echo zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
        echo '<br/>' . $tap_display_p_imgfile;  // show product image location
      } elseif ($pInfo->products_image != '' && $tap_p_image_found == 'false') { // image in db - not found on server
        echo '<span class="TAP_alert">'.TAP_MISSING_IMGFILE.'</span><br/><br/><b>'.TAP_OUTPUT_DISPLAY_LOC.'</b>' . $tap_display_p_imgfile;
      } else { // no image found show - no_picture image
        echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>';
      } 
    // Original output echo TAP_PRODIMG_TITLE.'&nbsp;'.($pInfo->products_image != '' ? zen_image(DIR_WS_CATALOG_IMAGES . $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) : zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $pInfo->products_image, $pInfo->products_image, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) );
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
<?php if (WS_PRO_USE_DEFAULT_CORE_LOGIC == 'ON') {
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
?>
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
// hidden fields not changeable on document-general products' page
  echo zen_draw_hidden_field('master_categories_id', $pInfo->master_categories_id);
  echo zen_draw_hidden_field('products_discount_type', $pInfo->products_discount_type);
  echo zen_draw_hidden_field('products_discount_type_from', $pInfo->products_discount_type_from);
  echo zen_draw_hidden_field('products_price_sorter', $pInfo->products_price_sorter);
  echo zen_draw_hidden_field('products_quantity_order_min', $pInfo->products_quantity_order_min);
  echo zen_draw_hidden_field('products_quantity_order_units', $pInfo->products_quantity_order_units);
  echo zen_draw_hidden_field('products_quantity', $pInfo->products_quantity) .
       zen_draw_hidden_field('products_model', $pInfo->products_model) .
       zen_draw_hidden_field('products_price', $pInfo->products_price) .
       zen_draw_hidden_field('products_weight', $pInfo->products_weight) .
       zen_draw_hidden_field('products_length', $pInfo->products_length) .
       zen_draw_hidden_field('products_width', $pInfo->products_width) .
       zen_draw_hidden_field('products_height', $pInfo->products_height) .
       zen_draw_hidden_field('product_ships_in_own_box', $pInfo->product_ships_in_own_box) .
       zen_draw_hidden_field('products_virtual', $pInfo->products_virtual) .
       zen_draw_hidden_field('products_tax_class_id', $pInfo->products_tax_class_id) .
       zen_draw_hidden_field('manufacturers_id', $pInfo->manufacturers_id) .
       zen_draw_hidden_field('products_priced_by_attribute', $pInfo->products_priced_by_attribute) .
       zen_draw_hidden_field('product_is_free', $pInfo->product_is_free) .
       zen_draw_hidden_field('product_is_call', $pInfo->product_is_call) .
       zen_draw_hidden_field('products_quantity_mixed', $pInfo->products_quantity_mixed) .
       zen_draw_hidden_field('product_is_always_free_shipping', $pInfo->product_is_always_free_shipping) .
       zen_draw_hidden_field('products_qty_box_status', $pInfo->products_qty_box_status) .
       zen_draw_hidden_field('products_quantity_order_max', $pInfo->products_quantity_order_max);

// Raven include fields not used but required for collect_info.php (hub)
  echo zen_draw_hidden_field('products_image1', $pInfo->products_image1) .
       zen_draw_hidden_field('products_image2', $pInfo->products_image2) .
       zen_draw_hidden_field('products_image3', $pInfo->products_image3) .
       zen_draw_hidden_field('products_image4', $pInfo->products_image4) .
       zen_draw_hidden_field('products_image5', $pInfo->products_image5) .
       zen_draw_hidden_field('products_image6', $pInfo->products_image6) .
       zen_draw_hidden_field('products_image7', $pInfo->products_image7) .
       zen_draw_hidden_field('products_image8', $pInfo->products_image8);



// Raven include fields not used but required for collect_info.php (hub)

  ?>
  <div class="col-sm-12 text-center"><?php echo (zen_get_categories_status($current_category_id) == '0' ? TEXT_CATEGORIES_STATUS_INFO_OFF : '') . (isset($out_status) && $out_status ? ' ' . TEXT_PRODUCTS_STATUS_INFO_OFF : ''); ?></div>
  <div class="form-group">
      <p class="col-sm-3 control-label"><?php echo TEXT_DOCUMENT_STATUS; ?></p>
    <div class="col-sm-9 col-md-6">
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_status', '1', ($pInfo->products_status == 1)) . TEXT_PRODUCT_AVAILABLE; ?></label>
      <label class="radio-inline"><?php echo zen_draw_radio_field('products_status', '0', ($pInfo->products_status == 0)) . TEXT_PRODUCT_NOT_AVAILABLE; ?></label>
    </div>
  </div>
  <div class="form-group">
      <?php echo zen_draw_label(TEXT_DOCUMENT_DATE_AVAILABLE, 'products_date_available', 'class="col-sm-3 control-label"'); ?>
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
      <p class="col-sm-3 control-label"><?php echo TEXT_DOCUMENT_DETAILS; ?></p>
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

  <div class="form-group" style="color: #3F3F3F;background-color: #d9edf7;border-color: #bce8f1;padding: 10px 10px 0 0;">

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
    <h2><?php echo TEXT_DOCUMENT_IMAGE; ?></h2>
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
    </div>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_EDIT_PRODUCTS_IMAGE, 'products_image', 'class="col-sm-3 control-label"'); ?>
        <div class="col-sm-9 col-md-9 col-lg-6">
            <?php echo zen_draw_file_field('products_image', '', 'class="form-control" id="products_image"'); ?>
            <?php echo zen_draw_hidden_field('products_previous_image', $pInfo->products_image); ?>
        </div>
    </div>
    <?php
    $dir_info = zen_build_subdirectories_array(DIR_FS_CATALOG_IMAGES);
    $default_directory = substr($pInfo->products_image, 0, strpos($pInfo->products_image, '/') + 1);
    ?>
    <div class="form-group">
        <?php echo zen_draw_label(TEXT_DOCUMENT_IMAGE_DIR, 'img_dir', 'class="col-sm-3 control-label"'); ?>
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
    <hr>
  <div class="form-group">
    <p class="col-sm-3 control-label"><?php echo TEXT_DOCUMENT_URL; ?><span class="help-block"><?php echo TEXT_DOCUMENT_URL_WITHOUT_HTTP; ?></span></p>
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
  <?php echo '</form>'; ?>
</div>