<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=search_result.
 * Displays results of search
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: neekfenwick 2023 Dec 09 Modified in v2.0.0-alpha1 $
 * Base8_Obsidian for ZC-2.0.1
 */
?>

<?php if (WS_PRO_MASTER_SWI == 'ON' && SHOW_TWI_PRODUCT_LISTING_ADVANCED == 'Show') {
// bof Twitch Product Listing Adv ?>

<div class="centerColumn" id="advSearchResultsDefault">
<h1 id="advSearchResultsDefaultHeading"><?php echo TEXT_DISPLAY_FOUND_PRODUCTS; ?></h1>

<?php if ($messageStack->size('search_result') > 0) echo $messageStack->output('search_result'); ?>

<?php
if ($found_products_ad == true) {

// bof Twitch Product Listing Advanced
  $check_for_alpha = $listing_sql;
  $check_for_alpha = $db->Execute($check_for_alpha);

if ($do_filter_list || isset($_GET['alpha_filter_id']) || ($check_for_alpha->RecordCount() > 0 && PRODUCT_LIST_ALPHA_SORTER == 'true') || PRODUCT_LISTING_LAYOUT_STYLE_CUSTOMER == 'Show' || TWI_PRODUCT_LISTING_IMAGE_CUSTOMER_CONTROL == 'Show') { // form if rows/columns selected
// eof Twitch Product Listing Advanced
// Twitch retired  if ($do_filter_list || PRODUCT_LIST_ALPHA_SORTER == 'true') {
    $form = zen_draw_form('filter', zen_href_link(FILENAME_ADVANCED_SEARCH_RESULT), 'get');
    //$form .= '<label class="inputLabel">' .TEXT_SHOW . '</label>';
?>
<?php echo $form; ?>
<div id="filter-wrapper">
<?php

/* Redisplay all $_GET variables, except currency */
  echo zen_post_all_get_params('currency'); // add buttons below (this stores button parameters for the page reload)

// Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_PRODUCT_LISTING_ADVANCED == 'Show' && TWI_INDEX_LISTING_LAYOUT_CUSTCONTROL == 'Show') {
// bof Twitch Product Listing Customer Controls

// These controls could be called on by page identity for further customization
echo '<div class="twi_CustControl">';
  if (PRODUCT_LISTING_LAYOUT_STYLE_CUSTOMER == 'Show') {
    echo '<div id="viewControl">' . zen_draw_pull_down_menu('view', array(array('id'=>'rows','text'=>TWI_PRODUCT_LISTING_ADV_LAYOUT_ROWS),array('id'=>'columns','text'=>TWI_PRODUCT_LISTING_ADV_LAYOUT_COLUMNS)), (isset($_GET['view']) ? $_GET['view'] : (defined('PRODUCT_LISTING_LAYOUT_STYLE') ? PRODUCT_LISTING_LAYOUT_STYLE : 'rows')), 'onchange="this.form.submit()"') . '</div>';
  }
  if (TWI_PRODUCT_LISTING_IMAGE_CUSTOMER_CONTROL == 'Show') {
    echo '<div id="viewControl_IMG">' . zen_draw_pull_down_menu('pl_image', array(array('id'=>'hide_images','text'=>TWI_PRODUCT_LISTING_IMAGE_DISPLAY_HIDE),array('id'=>'show_images','text'=>TWI_PRODUCT_LISTING_IMAGE_DISPLAY_SHOW)), (isset($_GET['pl_image']) ? $_GET['pl_image'] : (defined('TWI_PRODUCT_LISTING_IMAGE_DISPLAY') ? TWI_PRODUCT_LISTING_IMAGE_DISPLAY : 'show_images')), 'onchange="this.form.submit()"') . '</div>';  
  }
  echo '</div>';
// eof Twitch Product Listing Customer Controls
}

  require(DIR_WS_MODULES . zen_get_module_directory(FILENAME_PRODUCT_LISTING_ALPHA_SORTER));
  
?>
</div>
</form>
<?php
  }
?>
<?php
/**
 * Used to collate and display products from advanced search results
 */
 require($template->get_template_dir('tpl_modules_product_listing.php', DIR_WS_TEMPLATE, $current_page_base,'templates'). '/' . 'tpl_modules_product_listing.php');
?>

<?php } else { echo TEXT_DISPLAY_NOT_FOUND_IN_PRODUCTS. "<br/><br/> \n"; }

    if ($found_categories) {
    // Retrieve $list_box_contents to be used on required modules
    require($template->get_template_dir('tpl_modules_advanced_search_categories.php', DIR_WS_TEMPLATE, $current_page_base,'templates'). '/' . 'tpl_modules_advanced_search_categories.php');
    } else {
    echo '<br/><br/><h1 id="advSearchResultsDefaultHeading">' . TEXT_DISPLAY_FOUND_CATEGORIES . '</h1>';
    echo TEXT_DISPLAY_NOT_FOUND_IN_CATEGORIES. "<br/><br/> \n";
    }

    if ($found_ezpages) {
    require($template->get_template_dir('tpl_modules_advanced_search_ezpages.php', DIR_WS_TEMPLATE, $current_page_base,'templates'). '/' . 'tpl_modules_advanced_search_ezpages.php');
    } else {
    echo '<br/><br/><h1 id="advSearchResultsDefaultHeading">' . TEXT_DISPLAY_FOUND_EZPAGES . '</h1>';
    echo TEXT_DISPLAY_NOT_FOUND_IN_EZPAGES." <br/><br/> \n";
    } ?> 

<div class="buttonRow notback"><?php echo '<a href="' . zen_href_link(FILENAME_ADVANCED_SEARCH, zen_get_all_get_params(array('sort', 'page', 'x', 'y')), 'NONSSL', true, false) . '">' . zen_image_button(BUTTON_IMAGE_BACK, BUTTON_BACK_ALT) . '</a>'; ?></div>

</div>


<?php // eof Twitch Product Listing Adv ?>
<?php } else { // stock ?>


<div class="centerColumn" id="searchResultsDefault">

<h1 id="searchResultsDefaultHeading"><?php echo HEADING_TITLE; ?></h1>

<?php if ($messageStack->size('search_result') > 0) echo $messageStack->output('search_result'); ?>

<?php
  if ($do_filter_list || PRODUCT_LIST_ALPHA_SORTER == 'true') { ?>
      <div id="filter-wrapper" class="group">
<?php
      $form = zen_draw_form('filter', zen_href_link(FILENAME_SEARCH_RESULT), 'get');
      $form .= '<label class="inputLabel">' .TEXT_SHOW . '</label>';
      echo $form;

      /* Redisplay all $_GET variables, except currency */
      echo zen_post_all_get_params('currency');
      require(DIR_WS_MODULES . zen_get_module_directory(FILENAME_PRODUCT_LISTING_ALPHA_SORTER));

      echo '</form>';
?>
    </div>
<?php
  }
?>
<?php
/**
 * Used to collate and display products from search results
 */
 require($template->get_template_dir('tpl_modules_product_listing.php', DIR_WS_TEMPLATE, $current_page_base,'templates'). '/' . 'tpl_modules_product_listing.php');
?>

<div class="buttonRow back"><?php echo '<a href="' . zen_href_link(FILENAME_SEARCH, zen_get_all_get_params(array('sort', 'page', 'x', 'y')), 'NONSSL', true, false) . '">' . zen_image_button(BUTTON_IMAGE_BACK, BUTTON_BACK_ALT) . '</a>'; ?></div>

</div>
<?php } ?>
