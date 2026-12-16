<?php
/**
 * @package admin
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @author Twitchtoo Media <twitchtoo.com>
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 */

// 1. OPTIMIZATION: Centralized Image Info Helper
// This prevents redundant file_exists() and getimagesize() calls
function get_optimized_image_info($image_name) {
    $data = ['exists' => false, 'url' => '', 'width' => 0, 'height' => 0, 'filesize' => 0];
    if (empty($image_name)) return $data;

    $fs_path = DIR_FS_CATALOG_IMAGES . $image_name;
    if (file_exists($fs_path)) {
        $data['exists'] = true;
        $data['url'] = DIR_WS_CATALOG_IMAGES . $image_name;
        // Only perform heavy metadata lookup if the file is confirmed to exist
        $size = @getimagesize($fs_path);
        if ($size) {
            $data['width'] = $size[0];
            $data['height'] = $size[1];
        }
        $data['filesize'] = round(filesize($fs_path) / 1024, 2);
    }
    return $data;
}

// 2. DATA INITIALIZATION
$parameters = array(
    'products_name' => '',
    'products_description' => '',
    'products_url' => '',
    'products_id' => '',
    'products_quantity' => '',
    'products_model' => '',
    'products_image' => '',
    'products_price' => '',
    'products_virtual' => DEFAULT_PRODUCT_IS_VIRTUAL,
    'products_weight' => '',
    'products_tax_class_id' => DEFAULT_PRODUCT_TAX_CLASS_ID,
    'manufacturers_id' => '',
    'products_status' => '1',
    'products_quantity_order_min' => '1',
    'products_quantity_order_units' => '1',
    'products_priced_by_attribute' => '0',
    'product_is_free' => '0',
    'product_is_call' => '0',
    'products_quantity_mixed' => '1',
    'product_is_always_free_shipping' => '0',
    'products_qty_box_status' => '1',
    'products_mixed_discount_quantity' => '1',
    'products_discount_type' => '0',
    'products_discount_type_from' => '0',
    'products_sort_order' => '0',
    'products_price_sorter' => '0',
    'master_categories_id' => ''
);

// Initialize additional image fields for the Twitchtoo Media structure
for ($i = 1; $i <= 8; $i++) {
    $parameters['products_image' . $i] = '';
}

$pInfo = new objectInfo($parameters);

if (isset($_GET['pID']) && empty($_POST)) {
    // OPTIMIZATION: Using LEFT JOIN for better performance
    $product = $db->Execute("SELECT p.*, pd.products_name, pd.products_description, pd.products_url 
                             FROM " . TABLE_PRODUCTS . " p 
                             LEFT JOIN " . TABLE_PRODUCTS_DESCRIPTION . " pd ON p.products_id = pd.products_id 
                             WHERE p.products_id = '" . (int)$_GET['pID'] . "' 
                             AND pd.language_id = '" . (int)$_SESSION['languages_id'] . "'");
    $pInfo->updateObjectInfo($product->fields);
} elseif (zen_not_null($_POST)) {
    $pInfo->updateObjectInfo($_POST);
}

$languages = zen_get_languages();
?>

<!-- UI RENDERING -->
<div class="product-edit-container">
    <h3><?php echo $pInfo->products_name; ?> (ID: <?php echo (int)$pInfo->products_id; ?>)</h3>
    
    <?php echo zen_draw_form('new_product', FILENAME_PRODUCT, 'pID=' . $_GET['pID'] . '&action=new_product_preview', 'post', 'enctype="multipart/form-data"'); ?>

    <table border="0" width="100%" cellspacing="0" cellpadding="2">
        <?php for ($i=0, $n=sizeof($languages); $i<$n; $i++) { ?>
        <tr>
            <td class="main"><?php echo zen_image(DIR_WS_CATALOG_LANGUAGES . $languages[$i]['directory'] . '/images/' . $languages[$i]['image'], $languages[$i]['name']) . '&nbsp;' . TEXT_PRODUCTS_NAME; ?></td>
            <td class="main"><?php echo zen_draw_input_field('products_name[' . $languages[$i]['id'] . ']', htmlspecialchars($pInfo->products_name[$languages[$i]['id']] ?? $pInfo->products_name), 'size="30"'); ?></td>
        </tr>
        <?php } ?>

        <!-- Main Image Block -->
        <tr><td colspan="2"><hr /></td></tr>
        <tr>
            <td class="main"><?php echo TEXT_PRODUCTS_IMAGE; ?></td>
            <td class="main">
                <?php echo zen_draw_file_field('products_image') . '&nbsp;' . $pInfo->products_image; ?>
                <?php
                $img = get_optimized_image_info($pInfo->products_image);
                if ($img['exists']) {
                    echo '<br />' . zen_image($img['url'], '', '100', '100') . '<br />' . $img['width'] . ' x ' . $img['height'] . ' (' . $img['filesize'] . ' KB)';
                }
                ?>
            </td>
        </tr>

        <!-- OPTIMIZATION: Loop-based rendering for Additional Images[cite: 1] -->
        <?php for ($i = 1; $i <= 8; $i++) { 
            $field_name = 'products_image' . $i;
            $img_val = $pInfo->$field_name;
        ?>
        <tr>
            <td class="main">Additional Image <?php echo $i; ?>:</td>
            <td class="main">
                <?php echo zen_draw_file_field($field_name) . '&nbsp;' . $img_val; ?>
                <?php
                $sub_img = get_optimized_image_info($img_val);
                if ($sub_img['exists']) {
                    echo '<div style="margin-top:5px;">' . zen_image($sub_img['url'], '', '50', '50') . ' <small>' . $sub_img['width'] . 'x' . $sub_img['height'] . '</small></div>';
                }
                ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <div class="button-bar">
        <?php echo zen_image_submit('button_preview.gif', IMAGE_PREVIEW) . ' <a href="' . zen_href_link(FILENAME_CATEGORIES, 'cPath=' . $_GET['cPath'] . (isset($_GET['pID']) ? '&pID=' . $_GET['pID'] : '')) . '">' . zen_image_button('button_cancel.gif', IMAGE_CANCEL) . '</a>'; ?>
    </div>
    </form>
</div>