<?php
/**
 * Page Template
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 Jan 27 Modified in v2.0.0-alpha1 $
 * Base8_Obsidian for ZC-2.0.1
 */
?>
<div class="centerColumn" id="allProductsDefault">

<h1 id="allProductsDefaultHeading"><?php echo HEADING_TITLE; ?></h1>

<div id="filter-wrapper" class="group">
<?php
if (PRODUCT_LIST_ALPHA_SORTER === 'true') {
    $form = zen_draw_form('filter', zen_href_link(FILENAME_SEARCH_RESULT), 'get');
    $form .= '<label class="inputLabel">' . TEXT_SHOW . '</label>';
    echo $form;

    /* Redisplay all $_GET variables, except currency */
    echo zen_post_all_get_params('currency');

    require(DIR_WS_MODULES . zen_get_module_directory(FILENAME_PRODUCT_LISTING_ALPHA_SORTER));

    echo '</form>';
}


// Base8_Obsidian for ZC-2.0.1
// Twitch Product Listing Adv - All Products
if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_PRODUCT_LISTING_ADVANCED == 'Show' && TWI_INDEX_LISTING_LAYOUT_CUSTCONTROL == 'Show') {
// Twitch Product Listing Customer Controls
        $check_for_alpha = $listing_sql;
        $check_for_alpha = $db->Execute($check_for_alpha);

  if ($do_filter_list || isset($_GET['alpha_filter_id']) || ($check_for_alpha->RecordCount() > 0 && PRODUCT_LIST_ALPHA_SORTER === 'true') || PRODUCT_LISTING_LAYOUT_STYLE_CUSTOMER == 'Show' || TWI_PRODUCT_LISTING_IMAGE_CUSTOMER_CONTROL == 'Show') { // form if rows/columns selected
  $form = zen_draw_form('filter', zen_href_link(FILENAME_DEFAULT), 'get'); // Twitch hide  . '<label class="inputLabel">' .TEXT_SHOW . '</label>';

            echo $form;
            echo zen_draw_hidden_field('main_page', FILENAME_DEFAULT);

            // draw cPath if known
            if (empty($getoption_set)) {
                echo zen_draw_hidden_field('cPath', $cPath);
            } else {
                // draw manufacturers_id
                echo zen_draw_hidden_field($get_option_variable, $_GET[$get_option_variable]);
            }

            // draw music_genre_id
            if (isset($_GET['music_genre_id']) && $_GET['music_genre_id'] > 0) {
                echo zen_draw_hidden_field('music_genre_id', $_GET['music_genre_id']);
            }

            // draw record_company_id
            if (isset($_GET['record_company_id']) && $_GET['record_company_id'] > 0) {
                echo zen_draw_hidden_field('record_company_id', $_GET['record_company_id']);
            }

            // draw typefilter
            if (isset($_GET['typefilter']) && $_GET['typefilter'] > 0) {
                echo zen_draw_hidden_field('typefilter', $_GET['typefilter']);
            }

            // draw manufacturers_id if not already done earlier
            if (!(isset($get_option_variable) && $get_option_variable === 'manufacturers_id') && !empty($_GET['manufacturers_id'])) {
                echo zen_draw_hidden_field('manufacturers_id', $_GET['manufacturers_id']);
            }

            // draw disp_order
            if (!empty($_GET['disp_order'])) {
                echo zen_draw_hidden_field('disp_order', $_GET['disp_order']);
            }

            // draw sort
            if (!empty($_GET['sort'])) {
                echo zen_draw_hidden_field('sort', $_GET['sort']);
            }

            // draw filter_id (ie: category/mfg depending on $options)
            if ($do_filter_list) {
                echo zen_draw_pull_down_menu('filter_id', $options, ($_GET['filter_id'] ?? ''), 'aria-label="' . TEXT_SHOW . '" onchange="this.form.submit()"');
            }


/* Redisplay all $_GET variables, except currency */
  echo zen_post_all_get_params('currency'); // add buttons below (this stores button parameters for the page reload)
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
echo '</form>';

// eof Twitch Product Listing Customer Controls


}}  // Twitch Product Listing Adv - All Products


/**
 * display the product sort dropdown
 */

require($template->get_template_dir('/tpl_modules_listing_display_order.php',DIR_WS_TEMPLATE, $current_page_base,'templates'). '/tpl_modules_listing_display_order.php');

?>
</div>

<?php
require($template->get_template_dir('tpl_modules_product_listing.php', DIR_WS_TEMPLATE, $current_page_base,'templates'). '/' . 'tpl_modules_product_listing.php');
?>

</div>
