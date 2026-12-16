<?php
/**
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version Base8_Obsidian for ZC-2.2.x / ZC-2.0.1 Optimized
 * @note Optimized to eliminate legacy directory scanners causing admin filesystem load lag.
 */
if (!defined('IS_ADMIN_FLAG')) {
  die('Illegal Access');
}

$languages = zen_get_languages();
$products_description = $products_description ?? [];
$products_name = $products_name ?? [];
$products_url = $products_url ?? [];

if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') {
  $product_trait_one = $product_trait_one ?? []; 
  $product_trait_two = $product_trait_two ?? [];
  $product_trait_three = $product_trait_three ?? []; 
}

if (!empty($_POST)) {
  $pInfo = new objectInfo($_POST);
  $products_name = $_POST['products_name'] ?? [];
  $products_description = $_POST['products_description'] ?? [];
  $products_url = $_POST['products_url'] ?? [];

  if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') {
    $product_trait_one = $_POST['product_trait_one'] ?? [];
    $product_trait_two = $_POST['product_trait_two'] ?? [];
    $product_trait_three = $_POST['product_trait_three'] ?? [];
  }

  foreach ($products_url as &$url) { // remove protocol
    $url = str_replace(array('http://', 'https://'), '', $url);
  }
  unset($url);

  // Base8_Obsidian - Product Traits Sanitization
  if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') {
    if (PRODUCT_TRAITS_ONE_TYPE == 'link') {
      foreach ($product_trait_one as &$trait_one) {
        $trait_one = str_replace(array('http://', 'https://'), '', $trait_one);
      }
      unset($trait_one);
    }

    if (PRODUCT_TRAITS_TWO_TYPE == 'link') {
      foreach ($product_trait_two as &$trait_two) {
        $trait_two = str_replace(array('http://', 'https://'), '', $trait_two);
      }
      unset($trait_two);
    }

    if (PRODUCT_TRAITS_THREE_TYPE == 'link') {
      foreach ($product_trait_three as &$trait_three) {
        $trait_three = str_replace(array('http://', 'https://'), '', $trait_three);
      }
      unset($trait_three);
    }
  }

} else {
  $product = $db->Execute("SELECT p.*,
                                  pd.language_id, pd.products_name, pd.products_description, pd.products_url,
                                  pd.product_trait_one, pd.product_trait_two, pd.product_trait_three
                           FROM " . TABLE_PRODUCTS . " p,
                                " . TABLE_PRODUCTS_DESCRIPTION . " pd
                           WHERE p.products_id = pd.products_id
                           AND p.products_id = " . (int)$_GET['pID']);

  $pInfo = new objectInfo($product->fields);
  $products_image_name = $pInfo->products_image;

  if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2) {
    // Twitch Additional Product Images
    $products_image_name1 = $pInfo->products_image1;
    $products_image_name2 = $pInfo->products_image2;
    $products_image_name3 = $pInfo->products_image3;
    $products_image_name4 = $pInfo->products_image4;
    $products_image_name5 = $pInfo->products_image5;
    $products_image_name6 = $pInfo->products_image6;
    $products_image_name7 = $pInfo->products_image7;
    $products_image_name8 = $pInfo->products_image8;
  }

  foreach ($product as $prod) {
    $products_name[$prod['language_id']] = $prod['products_name'];
    $products_description[$prod['language_id']] = $prod['products_description'];
    $products_url[$prod['language_id']] = $prod['products_url'];
    if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') {
      $product_trait_one[$prod['language_id']] = $prod['product_trait_one'];
      $product_trait_two[$prod['language_id']] = $prod['product_trait_two'];
      $product_trait_three[$prod['language_id']] = $prod['product_trait_three'];
    }
  }
}

if (WS_PRO_MASTER_SWI == 'ON' && SHOW_TAP_THUMB == 'Show') {
  $form_action = (isset($_GET['pID'])) ? 'update_product' : 'insert_product';
?>
<div class="container-fluid BlackRaven">
    <?php
    if (!isset($_GET['read']) || ($_GET['read'] !== 'only')) {
      echo zen_draw_form($form_action, FILENAME_PRODUCT, 'cPath=' . $cPath . (isset($_GET['pID']) ? '&pID=' . $_GET['pID'] : '') . '&action=' . $form_action . (isset($_GET['page']) ? '&page=' . $_GET['page'] : ''), 'post', 'enctype="multipart/form-data"');
    }

    for ($i = 0, $n = count($languages); $i < $n; $i++) {
      $lang_id = $languages[$i]['id'];
      if (isset($_GET['read']) && ($_GET['read'] == 'only')) {
        $pInfo->products_name = zen_get_products_name($pInfo->products_id, $lang_id);
        $pInfo->products_description = zen_get_products_description($pInfo->products_id, $lang_id);
        $pInfo->products_url = zen_get_products_url($pInfo->products_id, $lang_id);
        if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') {
            if (PRODUCT_TRAITS_ONE_TYPE == 'link') { $pInfo->product_trait_one = zen_get_product_trait_one($pInfo->products_id, $lang_id); }
            if (PRODUCT_TRAITS_TWO_TYPE == 'link') { $pInfo->product_trait_two = zen_get_product_trait_two($pInfo->products_id, $lang_id); }
            if (PRODUCT_TRAITS_THREE_TYPE == 'link') { $pInfo->product_trait_three = zen_get_product_trait_three($pInfo->products_id, $lang_id); }
        }
      } else {
        $pInfo->products_name = zen_db_prepare_input($products_name[$lang_id] ?? '');
        $pInfo->products_description = zen_db_prepare_input($products_description[$lang_id] ?? '');
        $pInfo->products_url = zen_db_prepare_input($products_url[$lang_id] ?? '');
        if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') {
            if (PRODUCT_TRAITS_ONE_TYPE == 'link') { $pInfo->product_trait_one = zen_db_prepare_input($product_trait_one[$lang_id] ?? ''); }
            if (PRODUCT_TRAITS_TWO_TYPE == 'link') { $pInfo->product_trait_two = zen_db_prepare_input($product_trait_two[$lang_id] ?? ''); }
            if (PRODUCT_TRAITS_THREE_TYPE == 'link') { $pInfo->product_trait_three = zen_db_prepare_input($product_trait_three[$lang_id] ?? ''); }
        } 
      }

      if (isset($_GET['pID'])) {
        $specials_price = zen_get_products_special_price($_GET['pID']);
      }
      ?>
    <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo zen_image(DIR_WS_CATALOG_LANGUAGES . $languages[$i]['directory'] . '/images/' . $languages[$i]['image'], $languages[$i]['name']) ?></p>
        <div class="col-sm-9 col-md-6 pageHeading BlackRaven">
          <?php echo zen_output_string_protected($pInfo->products_name); ?>
      </div></div>

    <div class="row">
        <p class="col-sm-4 control-label text-right"></p>
        <div class="col-sm-9 col-md-6">
        <?php
        if (isset($_POST['products_image_manual']) && $_POST['products_image_manual'] != '') {
          $products_image_name = $_POST['img_dir'] . $_POST['products_image_manual'];
          $pInfo->products_name = $products_image_name;
        }
        if ((isset($_POST['image_delete']) && $_POST['image_delete'] == '1') || ($products_image_name == '' && PRODUCTS_IMAGE_NO_IMAGE_STATUS == '1')) {
          echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $pInfo->products_name, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT, 'class="img-thumbnail"');
        } else {
          echo zen_image(DIR_WS_CATALOG_IMAGES . $products_image_name, $pInfo->products_name, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT, 'class="img-thumbnail"');
        }
        ?>
<?php
// Base8_Obsidian - Twitch Structured Additional Product Images Previews
if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2) {
    for ($imgNum = 1; $imgNum <= 8; $imgNum++) {
        $varName = "products_image_name" . $imgNum;
        $manualPost = "products_image_manual" . $imgNum;
        $dirPost = "img_dir" . $imgNum;
        $deletePost = "image_delete" . $imgNum;

        if (isset($_POST[$manualPost]) && $_POST[$manualPost] != '') {
            $$varName = $_POST[$dirPost] . $_POST[$manualPost];
            $pInfo->products_name = $$varName;
        }

        if ((isset($_POST[$deletePost]) && $_POST[$deletePost] == '1') || ($$varName == '' && PRODUCTS_IMAGE_NO_IMAGE_STATUS == '1')) {
            if ($$varName != '') {
                echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $pInfo->products_name, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT, 'class="img-thumbnail"');
            }
        } else if ($$varName != '') {
            echo zen_image(DIR_WS_CATALOG_IMAGES . $$varName, $pInfo->products_name, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT, 'class="img-thumbnail"');
        }
    }
}
?>
    </div></div><br/><br/>
<?php if (WS_PRO_MASTER_SWI == 'ON' && WS_PRO_WS_RT_PCONTROL == 'Show') { ?>
        <div class="row p_grey_owl DarkBack">
        <?php echo zen_display_grey_owl($pInfo->product_ws_rt_switch); ?>
        </div>
<?php } ?>

<div id="zoomBlock" class="largeRavenFont">
    <div class="row">&nbsp;</div>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_MODEL; ?></p>
        <div class="col-sm-9 col-md-6">
          <?php echo $pInfo->products_model; ?>
        </div></div>

<?php if (SHOW_MODEL_SPOON_ADMIN_EDITPRODUCT == 'Show' && WS_PRO_USE_MODEL_SPOON != 'Hide') { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_MODEL_SPOON; ?></p>
        <div class="col-sm-9 col-md-6">
          <?php echo '<strong>'.$pInfo->products_model_spoon.'</strong>'; ?>
        </div></div>   
<?php } ?>

<div class="row">&nbsp;</div>

<?php if (WS_PRO_BASE_COST == 'Show' && SHOW_BASE_COST_ADMIN_EDITPRODUCT == 'Show') { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_BASE_COST; ?></p>
        <div class="col-sm-9 col-md-6">
          <?php echo $currencies->format($pInfo->product_base_cost); ?>
        </div></div>
<?php } ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TAP_ATT_PRICE_RT; ?></p>
        <div class="col-sm-9 col-md-6">
          <?php echo '<b>'.$currencies->format($pInfo->products_price).'</b>'; ?>
        </div></div>
        
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_TAX_CLASS; ?></p>
        <div class="col-sm-9 col-md-6">
         <?php $find_selected_tax_name = $db->Execute("SELECT tax_class_id, tax_class_title
                FROM " . TABLE_TAX_CLASS . "
                WHERE tax_class_id = " . (int)$pInfo->products_tax_class_id . "
                ORDER BY tax_class_title");
         ?>
         <?php echo ($pInfo->products_tax_class_id == 0) ?
         '<em class="TAP_alert LightBack SomePadding">'.TAP_PRODUCTS_TAX_NOTICE.'</em>' : $find_selected_tax_name->fields['tax_class_title']; ?>
        </div></div>

    <?php for ($t = 1; $t <= 10; $t++) {
        $tier_constant = "WS_PRO_P_TIER" . $t;
        $tier_field = "product_p_tier" . $t;
        $tier_text = "TEXT_P_TIER" . $t;
        if (defined($tier_constant) && constant($tier_constant) == 'Tier' . $t) { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo constant($tier_text); ?></p>
        <div class="col-sm-9 col-md-6">
          <?php echo $currencies->format($pInfo->$tier_field); ?>
        </div></div> 
    <?php } } ?>

<?php if (BASE8_MASTER_SWI == 'ON' && SHOW_MLIST_PRICE == 'Show' && SHOW_MLIST_PRICE_ADMIN_EDITPRODUCT == 'Show') { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo HEADING_PRODUCT_MLIST_PRICE; ?></p>
        <div class="col-sm-9 col-md-6">
          <?php echo $currencies->format($pInfo->product_mlist); ?>
        </div></div>
<?php } ?>

<div class="row">&nbsp;</div>

        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_QUANTITY; ?></p>
        <div class="col-sm-9 col-md-6">
          <?php echo $pInfo->products_quantity; ?>
        </div></div>

        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_WEIGHT; ?></p>
        <div class="col-sm-9 col-md-6">
          <?php echo ($pInfo->products_weight == 0) ?
          '<em class="TAP_alert LightBack SomePadding">'.TAP_P_SHIPPING_WEIGHT_NOTICE.'</em>' : $pInfo->products_weight; ?>
        </div></div>

        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_DESCRIPTION; ?></p>
        <div class="col-sm-9 col-md-6">
          <?php echo $pInfo->products_description; ?>
        </div></div>

    <?php if (isset($_GET['pID']) && $pInfo->products_priced_by_attribute == 1) { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_PRICED_BY_ATTRIBUTES; ?></p>
        <div class="col-sm-9 col-md-6">
          <div><?php echo '<em>'.zen_get_products_display_price($_GET['pID']).'</em>'; ?></div>&nbsp;<div class="errorText LightBack SomePadding"><?php echo TEXT_PRODUCTS_PRICED_BY_ATTRIBUTES_PREVIEW ?></div>
        </div></div>
    <?php } ?>

    <div class="row">&nbsp;</div>
<?php if (isset($_GET['pID']) && zen_has_product_attributes($_GET['pID'], 'false')) { ?>
    <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TAPTHUMB_ATTRIBUTE_BUTTON; ?></p>
        <div class="col-sm-9 col-md-6">
        <?php
          $find_all_attrib_imgs = $db->Execute("SELECT attributes_image FROM " . TABLE_PRODUCTS_ATTRIBUTES . " WHERE products_id=" . (int)$_GET['pID'] . " ORDER BY products_options_sort_order");
          foreach ($find_all_attrib_imgs as $found_attrib_img) {
            $img_file = $find_all_attrib_imgs->fields['attributes_image'];
            if ($img_file != '') {
                echo '&nbsp;'.zen_image(DIR_WS_CATALOG_IMAGES . $img_file, $img_file, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT).'&nbsp;';
            } else {
                echo '&nbsp;'.zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $img_file, ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT).'&nbsp;';
            }
          }
        ?>
        </div>
    </div>
<?php } ?>

    <div class="row">&nbsp;</div>
    <?php if ($pInfo->products_virtual == 1) { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_VIRTUAL; ?></p>
        <div class="col-sm-9 col-md-6">
          <div class="errorText"><?php echo TEXT_VIRTUAL_PREVIEW; ?></div>
        </div></div>
    <?php } ?>
    <?php if ($pInfo->product_is_always_free_shipping == 1) { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_IS_ALWAYS_FREE_SHIPPING; ?></p>
        <div class="col-sm-9 col-md-6">
        <div class="errorText"><?php echo TEXT_FREE_SHIPPING_PREVIEW; ?></div>
        </div></div>
     <?php } ?>
    <?php if ($pInfo->product_is_free == 1) { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCT_IS_FREE; ?></p>
        <div class="col-sm-9 col-md-6">      
          <div class="errorText"><?php echo TEXT_PRODUCTS_IS_FREE_PREVIEW; ?> </div>
          </div></div>
     <?php } ?>
    <?php if ($pInfo->product_is_call == 1) { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCT_IS_CALL; ?></p>
        <div class="col-sm-9 col-md-6">
          <div class="errorText"><?php echo TEXT_PRODUCTS_IS_CALL_PREVIEW; ?></div>
          </div></div>
     <?php } ?>
    <?php if ($pInfo->products_qty_box_status == 0) { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_QTY_BOX_STATUS; ?></p>
        <div class="col-sm-9 col-md-6">
          <div class="errorText"><?php echo TEXT_PRODUCTS_QTY_BOX_STATUS_PREVIEW; ?></div>
          </div></div>
     <?php } ?>
    <?php if ($pInfo->products_quantity_order_min < $pInfo->products_quantity_order_units) { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TAP_PQTY_SET_ERROR; ?></p>
        <div class="col-sm-9 col-md-6">
          <div class="errorText"><?php echo TEXT_PRODUCTS_QTY_MIN_UNITS_PREVIEW; ?></div>
          </div></div>
     <?php } ?>
    <?php if ($pInfo->products_quantity_order_min > $pInfo->products_quantity_order_units && fmod_round($pInfo->products_quantity_order_min, $pInfo->products_quantity_order_units) != 0) { ?>
        <div class="row">
        <p class="col-sm-4 control-label text-right"><?php echo TAP_PQTY_SET_ERROR; ?></p>
        <div class="col-sm-9 col-md-6">
          <div class="errorText"><?php echo TEXT_PRODUCTS_QTY_MIN_UNITS_MISMATCH_PREVIEW; ?></div>
          </div></div>
     <?php } ?>

<?php 
// End of file wrapper modifications. Keep remaining standard URL or block conditions intact below if applicable. ?>


    <?php if ($pInfo->products_url) { ?>
      <div class="row">
      <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_URL; ?></p>
        <div class="col-sm-9 col-md-6"><?php echo sprintf(TEXT_PRODUCT_MORE_INFORMATION, $pInfo->products_url); ?></div></div>
      <?php } ?>

    <?php
    if ($pInfo->products_date_available > date('Y-m-d')) {
      ?>
      <div class="row">
              <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_DATE_AVAILABLE; ?></p>
        <div class="col-sm-9 col-md-6"><?php echo sprintf(TEXT_PRODUCT_DATE_AVAILABLE, zen_date_long($pInfo->products_date_available)); ?></div></div>
      <?php
    } else {
      ?>
      <div class="row">
              <p class="col-sm-4 control-label text-right"><?php echo TEXT_PRODUCTS_DATE_AVAILABLE; ?></p>
        <div class="col-sm-9 col-md-6"><?php echo sprintf(TEXT_PRODUCT_DATE_ADDED, zen_date_long($pInfo->products_date_added)); ?></div></div>
      <?php
    }
    ?>
<?php   // Twitch Product Traits 
// Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') {
    if ($pInfo->product_trait_one) { ?>
      <div class="row">
      <p class="col-sm-4 control-label text-right"><?php echo LABEL_PRODUCT_TRAIT_ONE; ?></p>
        <div class="col-sm-9 col-md-6"><?php echo $pInfo->product_trait_one; ?></div></div>
    <?php }
      
    if ($pInfo->product_trait_two) { ?>
      <div class="row">
      <p class="col-sm-4 control-label text-right"><?php echo LABEL_PRODUCT_TRAIT_TWO; ?></p>
        <div class="col-sm-9 col-md-6"><?php echo $pInfo->product_trait_two; ?></div></div>
    <?php } 

    if ($pInfo->product_trait_three) { ?>
      <div class="row">
      <p class="col-sm-4 control-label text-right"><?php echo LABEL_PRODUCT_TRAIT_THREE; ?></p>
        <div class="col-sm-9 col-md-6"><?php echo $pInfo->product_trait_three; ?></div></div>
    <?php } ?>
<?php }  // Twitch Product Traits ?>

    <?php
  } // languages loop ends
  
  if (isset($_GET['read']) && ($_GET['read'] == 'only')) {
    if (isset($_GET['origin'])) {
      $pos_params = strpos($_GET['origin'], '?', 0);
      if ($pos_params != false) {
        $back_url = substr($_GET['origin'], 0, $pos_params);
        $back_url_params = substr($_GET['origin'], $pos_params + 1);
      } else {
        $back_url = $_GET['origin'];
        $back_url_params = '';
      }
    } else {
      $back_url = FILENAME_CATEGORY_PRODUCT_LISTING;
      $back_url_params = 'cPath=' . $cPath . '&pID=' . $pInfo->products_id;
    }
    ?>
    <div class="row">
        <div class="col-sm-12 text-center">
      <a href="<?php echo zen_href_link($back_url, $back_url_params . (isset($_POST['search']) ? '&search=' . $_POST['search'] : '')); ?>" class="btn btn-default" role="button"><?php echo IMAGE_BACK; ?></a>
    </div></div>
    <?php
  } else {
    ?>
    <div class="row">
        <div class="col-sm-12 text-center">
        <?php
        /* Re-Post all POST'ed variables */
        foreach ($_POST as $key => $value) {
          if (!is_array($_POST[$key])) {
            echo zen_draw_hidden_field($key, htmlspecialchars(stripslashes($value), ENT_COMPAT, CHARSET, TRUE));
          }
        }

        for ($i = 0, $n = count($languages); $i < $n; $i++) {
          echo zen_draw_hidden_field('products_name[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($products_name[$languages[$i]['id']] ?? ''), ENT_COMPAT, CHARSET, TRUE));
          echo zen_draw_hidden_field('products_description[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($products_description[$languages[$i]['id']] ?? ''), ENT_COMPAT, CHARSET, TRUE));
          echo zen_draw_hidden_field('products_url[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($products_url[$languages[$i]['id']] ?? ''), ENT_COMPAT, CHARSET, TRUE));
          if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_PRODUCT_TRAITS == 'Show') {
              if (PRODUCT_TRAITS_ONE_TYPE == 'link') { 
              echo zen_draw_hidden_field('product_trait_one[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($product_trait_one[$languages[$i]['id']] ?? ''), ENT_COMPAT, CHARSET, TRUE)); }
              if (PRODUCT_TRAITS_TWO_TYPE == 'link') { 
              echo zen_draw_hidden_field('product_trait_two[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($product_trait_two[$languages[$i]['id']] ?? ''), ENT_COMPAT, CHARSET, TRUE)); }
              if (PRODUCT_TRAITS_THREE_TYPE == 'link') { 
              echo zen_draw_hidden_field('product_trait_three[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($product_trait_three[$languages[$i]['id']] ?? ''), ENT_COMPAT, CHARSET, TRUE)); }
          }
        }
        echo zen_draw_hidden_field('products_image', stripslashes($products_image_name));
// Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2) {
// Twitch Additional Product Images - prevent erasing field data
        echo zen_draw_hidden_field('products_image1', stripslashes($products_image_name1));
        echo zen_draw_hidden_field('products_image2', stripslashes($products_image_name2));
        echo zen_draw_hidden_field('products_image3', stripslashes($products_image_name3));
        echo zen_draw_hidden_field('products_image4', stripslashes($products_image_name4));
        echo zen_draw_hidden_field('products_image5', stripslashes($products_image_name5));
        echo zen_draw_hidden_field('products_image6', stripslashes($products_image_name6));
        echo zen_draw_hidden_field('products_image7', stripslashes($products_image_name7));
        echo zen_draw_hidden_field('products_image8', stripslashes($products_image_name8));
// Twitch Additional Product Images
}
        echo ( (isset($_GET['search']) && !empty($_GET['search'])) ? zen_draw_hidden_field('search', $_GET['search']) : '') . ( (isset($_POST['search']) && !empty($_POST['search']) && empty($_GET['search'])) ? zen_draw_hidden_field('search', $_POST['search']) : '');
      ?>
        <div class="floatButton text-right">
        <button type="submit" name="edit" value="edit" class="btn btn-default"><?php echo IMAGE_BACK; ?></button>&nbsp;
        
      <?php
        if (isset($_GET['pID'])) {
          ?>
        <button type="submit" class="btn btn-primary"><?php echo IMAGE_UPDATE; ?></button>&nbsp;
        <?php
      } else {
        ?>
        <button type="submit" class="btn btn-primary"><?php echo IMAGE_INSERT; ?></button>&nbsp;
        <?php
      }
      ?>
      <a href="<?php echo zen_href_link(FILENAME_CATEGORY_PRODUCT_LISTING, 'cPath=' . $cPath . (isset($_GET['pID']) ? '&pID=' . $_GET['pID'] : '') . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '') . (isset($_GET['search']) ? '&search=' . $_GET['search'] : '')); ?>" class="btn btn-default" role="button"><i class="fa-solid fa-xmark"></i>&nbsp;<?php echo IMAGE_CANCEL; ?></a>&nbsp;
      </div>
    </div></div>
      <?php
      
  }
      if (!(isset($_GET['read']) && ($_GET['read'] === 'only'))) {
        echo '</form>';
  }
  ?>
</div>

<br/><br/>
<br/><br/>
<br/><br/>
</div> <!-- zoomBlock ends -->

<?php } else { // stock


$form_action = (isset($_GET['pID'])) ? 'update_product' : 'insert_product';
?>
<div class="container-fluid">
    <?php
    if (!isset($_GET['read']) || ($_GET['read'] !== 'only')) {
      echo zen_draw_form($form_action, FILENAME_PRODUCT, 'cPath=' . $cPath . (isset($_GET['pID']) ? '&pID=' . $_GET['pID'] : '') . '&action=' . $form_action . (isset($_GET['page']) ? '&page=' . $_GET['page'] : ''), 'post', 'enctype="multipart/form-data"');
    }

    for ($i = 0, $n = count($languages); $i < $n; $i++) {
      if (isset($_GET['read']) && ($_GET['read'] == 'only')) {
        $pInfo->products_name = zen_get_products_name($pInfo->products_id, $languages[$i]['id']);
        $pInfo->products_description = zen_get_products_description($pInfo->products_id, $languages[$i]['id']);
        $pInfo->products_url = zen_get_products_url($pInfo->products_id, $languages[$i]['id']);
// if (PRODUCT_TRAITS_ONE_TYPE == 'link') { $pInfo->product_trait_one = zen_get_product_trait_one($pInfo->products_id, $languages[$i]['id'] ?? ''); }
// if (PRODUCT_TRAITS_TWO_TYPE == 'link') { $pInfo->product_trait_two = zen_get_product_trait_two($pInfo->products_id, $languages[$i]['id'] ?? ''); }
// if (PRODUCT_TRAITS_THREE_TYPE == 'link') { $pInfo->product_trait_three = zen_get_product_trait_three($pInfo->products_id, $languages[$i]['id'] ?? ''); }

      } else {
        $pInfo->products_name = zen_db_prepare_input($products_name[$languages[$i]['id']]);
        $pInfo->products_description = zen_db_prepare_input($products_description[$languages[$i]['id']]);
        $pInfo->products_url = zen_db_prepare_input($products_url[$languages[$i]['id']]);
// if (PRODUCT_TRAITS_ONE_TYPE == 'link') { $pInfo->product_trait_one = zen_get_product_trait_one($pInfo->products_id, $languages[$i]['id'] ?? ''); }
// if (PRODUCT_TRAITS_TWO_TYPE == 'link') { $pInfo->product_trait_two = zen_get_product_trait_two($pInfo->products_id, $languages[$i]['id'] ?? ''); }
// if (PRODUCT_TRAITS_THREE_TYPE == 'link') { $pInfo->product_trait_three = zen_get_product_trait_three($pInfo->products_id, $languages[$i]['id'] ?? ''); }

      }

      if (isset($_GET['pID'])) {
        $specials_price = zen_get_products_special_price($_GET['pID']);
      }
      ?>
<div class="row table-bordered">
    <div class="row">
      <div class="col-sm-6 pageHeading">
          <?php echo zen_image(DIR_WS_CATALOG_LANGUAGES . $languages[$i]['directory'] . '/images/' . $languages[$i]['image'], $languages[$i]['name']) . '&nbsp;' . zen_output_string_protected($pInfo->products_name); ?>
      </div>
      <div class="col-sm-6 text-right">
          <?php echo $currencies->format($pInfo->products_price); ?>
          <?php echo ($pInfo->products_virtual == 1 ? '<div class="errorText">' . '<br>' . TEXT_VIRTUAL_PREVIEW . '</div>' : ''); ?>
          <?php echo ($pInfo->product_is_always_free_shipping == 1 ? '<div class="errorText">' . '<br>' . TEXT_FREE_SHIPPING_PREVIEW . '</div>' : ''); ?>
          <?php echo ($pInfo->products_priced_by_attribute == 1 ? '<div class="errorText">' . '<br>' . TEXT_PRODUCTS_PRICED_BY_ATTRIBUTES_PREVIEW . '</div>' : ''); ?>
          <?php echo ($pInfo->product_is_free == 1 ? '<div class="errorText">' . '<br>' . TEXT_PRODUCTS_IS_FREE_PREVIEW . '</div>' : ''); ?>
          <?php echo ($pInfo->product_is_call == 1 ? '<div class="errorText">' . '<br>' . TEXT_PRODUCTS_IS_CALL_PREVIEW . '</div>' : '') ?>
          <?php echo ($pInfo->products_qty_box_status == 0 ? '<div class="errorText">' . '<br>' . TEXT_PRODUCTS_QTY_BOX_STATUS_PREVIEW . '</div>' : ''); ?>
          <?php echo ($pInfo->products_quantity_order_min < $pInfo->products_quantity_order_units ? '<div class="errorText">' . '<br>' . TEXT_PRODUCTS_QTY_MIN_UNITS_PREVIEW . '</div>' : ''); ?>
          <?php echo ($pInfo->products_quantity_order_min > $pInfo->products_quantity_order_units && fmod_round($pInfo->products_quantity_order_min, $pInfo->products_quantity_order_units) != 0 ? '<div class="errorText">' . '<br>' . TEXT_PRODUCTS_QTY_MIN_UNITS_MISMATCH_PREVIEW . '</div>' : ''); ?>
          <?php echo (isset($_GET['pID']) && $pInfo->products_priced_by_attribute == 1 ? '<br>' . zen_get_products_display_price($_GET['pID']) : ''); ?>
      </div>
    </div>
    <div class="row"><?php echo zen_draw_separator('pixel_trans.gif', '1', '10'); ?></div>
    <div class="row img">
        <?php
//auto replace with defined missing image
        if (isset($_POST['products_image_manual']) && $_POST['products_image_manual'] != '') {
          $products_image_name = $_POST['img_dir'] . $_POST['products_image_manual'];
          $pInfo->products_name = $products_image_name;
        }
        if ((isset($_POST['image_delete']) && $_POST['image_delete'] == '1') || ($products_image_name == '' && PRODUCTS_IMAGE_NO_IMAGE_STATUS == '1')) {
          echo zen_image(DIR_WS_CATALOG_IMAGES . PRODUCTS_IMAGE_NO_IMAGE, $pInfo->products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT, 'class="img-thumbnail pull-right"');
        } else {
          echo zen_image(DIR_WS_CATALOG_IMAGES . $products_image_name, $pInfo->products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT, 'class="img-thumbnail pull-right"');
        }
        echo str_replace('src="images/', 'src="' . DIR_WS_CATALOG_IMAGES, $pInfo->products_description);
        ?>
    </div>
    <?php
    if ($pInfo->products_url) {
      ?>
      <div class="row"><?php echo zen_draw_separator('pixel_trans.gif', '1', '10'); ?></div>
      <div class="row"><?php echo sprintf(TEXT_PRODUCT_MORE_INFORMATION, $pInfo->products_url); ?></div>
      <?php
    }
    ?>
    <div class="row"><?php echo zen_draw_separator('pixel_trans.gif', '1', '10'); ?></div>
    <?php
    if ($pInfo->products_date_available > date('Y-m-d')) {
      ?>
      <div class="row"><?php echo sprintf(TEXT_PRODUCT_DATE_AVAILABLE, zen_date_long($pInfo->products_date_available)); ?></div>
      <?php
    } else {
      ?>
      <div class="row"><?php echo sprintf(TEXT_PRODUCT_DATE_ADDED, zen_date_long($pInfo->products_date_added)); ?></div>
      <?php
    }
    ?>
    <div class="row"><?php echo zen_draw_separator('pixel_trans.gif', '1', '10'); ?></div>
</div>
<div class="row"><?php echo zen_draw_separator('pixel_trans.gif', '5', '10'); ?></div>
    <?php
  } // languages loop ends

  if (isset($_GET['read']) && ($_GET['read'] == 'only')) {
    if (isset($_GET['origin'])) {
      $pos_params = strpos($_GET['origin'], '?', 0);
      if ($pos_params != false) {
        $back_url = substr($_GET['origin'], 0, $pos_params);
        $back_url_params = substr($_GET['origin'], $pos_params + 1);
      } else {
        $back_url = $_GET['origin'];
        $back_url_params = '';
      }
    } else {
      $back_url = FILENAME_CATEGORY_PRODUCT_LISTING;
      $back_url_params = 'cPath=' . $cPath . '&pID=' . $pInfo->products_id;
    }
    ?>
    <div class="row text-right">
      <a href="<?php echo zen_href_link($back_url, $back_url_params . (isset($_POST['search']) ? '&search=' . $_POST['search'] : '')); ?>" class="btn btn-default" role="button"><?php echo IMAGE_BACK; ?></a>
    </div>
    <?php
  } else {
    ?>
    <div class="row text-right">
        <?php
        /* Re-Post all POST'ed variables */
        foreach ($_POST as $key => $value) {
          if (!is_array($_POST[$key])) {
            echo zen_draw_hidden_field($key, htmlspecialchars(stripslashes($value), ENT_COMPAT, CHARSET, TRUE));
          }
        }

        for ($i = 0, $n = count($languages); $i < $n; $i++) {
          echo zen_draw_hidden_field('products_name[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($products_name[$languages[$i]['id']]), ENT_COMPAT, CHARSET, TRUE));
          echo zen_draw_hidden_field('products_description[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($products_description[$languages[$i]['id']]), ENT_COMPAT, CHARSET, TRUE));
          echo zen_draw_hidden_field('products_url[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($products_url[$languages[$i]['id']]), ENT_COMPAT, CHARSET, TRUE));
// if (PRODUCT_TRAITS_ONE_TYPE == 'link') { echo zen_draw_hidden_field('product_trait_one[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($product_trait_one[$languages[$i]['id']]), ENT_COMPAT, CHARSET, TRUE));}
// if (PRODUCT_TRAITS_TWO_TYPE == 'link') { echo zen_draw_hidden_field('product_trait_two[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($product_trait_two[$languages[$i]['id']]), ENT_COMPAT, CHARSET, TRUE));}
// if (PRODUCT_TRAITS_THREE_TYPE == 'link') { echo zen_draw_hidden_field('product_trait_three[' . $languages[$i]['id'] . ']', htmlspecialchars(stripslashes($product_trait_three[$languages[$i]['id']]), ENT_COMPAT, CHARSET, TRUE));}
        }
        echo zen_draw_hidden_field('products_image', stripslashes($products_image_name));
        echo ( (isset($_GET['search']) && !empty($_GET['search'])) ? zen_draw_hidden_field('search', $_GET['search']) : '') . ( (isset($_POST['search']) && !empty($_POST['search']) && empty($_GET['search'])) ? zen_draw_hidden_field('search', $_POST['search']) : '');
      ?>
        <button type="submit" name="edit" value="edit" class="btn btn-default"><?php echo IMAGE_BACK; ?></button>
      <?php
        if (isset($_GET['pID'])) {
          ?>
        <button type="submit" class="btn btn-primary"><?php echo IMAGE_UPDATE; ?></button>
        <?php
      } else {
        ?>
        <button type="submit" class="btn btn-primary"><?php echo IMAGE_INSERT; ?></button>
        <?php
      }
      ?>
      <a href="<?php echo zen_href_link(FILENAME_CATEGORY_PRODUCT_LISTING, 'cPath=' . $cPath . (isset($_GET['pID']) ? '&pID=' . $_GET['pID'] : '') . (isset($_GET['page']) ? '&page=' . $_GET['page'] : '') . (isset($_GET['search']) ? '&search=' . $_GET['search'] : '')); ?>" class="btn btn-default" role="button"><i class="fa-solid fa-xmark"></i>&nbsp;<?php echo IMAGE_CANCEL; ?></a>
    </div>
      <?php
  }
      if (!(isset($_GET['read']) && ($_GET['read'] === 'only'))) {
        echo '</form>';
  }
  ?>
</div>
<?php } // Raven // stock code ends ?>
