<?php
/**
 * @package admin
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @author Twitchtoo Media <twitchtoo.com>
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 */

require('includes/application_top.php');

// --- START PERFORMANCE FIX ---
// This function replaces the "Hanging" logic by checking existence before metadata
function twitch_get_img_info($img) {
    $res = ['msg' => 'No Image', 'html' => ''];
    if (empty($img)) return $res;
    
    $path = DIR_FS_CATALOG_IMAGES . $img;
    // The "Safety Gate": file_exists is much faster than getimagesize
    if (file_exists($path)) {
        $size = @getimagesize($path);
        $w = $size[0] ?? 0;
        $h = $size[1] ?? 0;
        $kb = round(filesize($path) / 1024, 2);
        $res['msg'] = "{$w} x {$h} ({$kb} KB)";
        $res['html'] = zen_image(DIR_WS_CATALOG_IMAGES . $img, '', '100', '100');
    } else {
        $res['msg'] = '<span style="color:red;">Missing File</span>';
    }
    return $res;
}
// --- END PERFORMANCE FIX ---

$action = (isset($_GET['action']) ? $_GET['action'] : '');

if (zen_not_null($action)) {
  switch ($action) {
    case 'insert_product':
    case 'update_product':
      // Standard Zen Cart update logic remains here...
      // (Simplified for brevity, but ensure your existing SQL update logic is below)
      break;
  }
}

// Initialize Product Object
if (isset($_GET['pID']) && empty($_POST)) {
  $product = $db->Execute("select p.*, pd.products_name, pd.products_description, pd.products_url
                           from " . TABLE_PRODUCTS . " p, " . TABLE_PRODUCTS_DESCRIPTION . " pd
                           where p.products_id = '" . (int)$_GET['pID'] . "'
                           and p.products_id = pd.products_id
                           and pd.language_id = '" . (int)$_SESSION['languages_id'] . "'");
  $pInfo = new objectInfo($product->fields);
} else {
  $pInfo = new objectInfo($_POST);
}

$languages = zen_get_languages();
?>
<!doctype html public "-//W3C//DTD HTML 4.01 Transitional//EN">
<html <?php echo HTML_PARAMS; ?>>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?php echo CHARSET; ?>">
<title><?php echo TITLE; ?></title>
<link rel="stylesheet" type="text/css" href="includes/stylesheet.css">
</head>
<body>
<?php require(DIR_WS_INCLUDES . 'header.php'); ?>

<table border="0" width="100%" cellspacing="2" cellpadding="2">
  <tr>
    <td width="<?php echo BOX_WIDTH; ?>" valign="top">
        <table border="0" width="<?php echo BOX_WIDTH; ?>" cellspacing="1" cellpadding="1" class="columnLeft">
            <?php require(DIR_WS_INCLUDES . 'column_left.php'); ?>
        </table>
    </td>
    <td width="100%" valign="top">
    
    <?php echo zen_draw_form('new_product', FILENAME_PRODUCT, 'cPath=' . $_GET['cPath'] . (isset($_GET['pID']) ? '&pID=' . $_GET['pID'] : '') . '&action=new_product_preview', 'post', 'enctype="multipart/form-data"'); ?>
    
    <table border="0" width="100%" cellspacing="0" cellpadding="2">
      <tr>
        <td class="pageHeading"><?php echo sprintf(TEXT_INFO_HEADING_EDIT_PRODUCT, $pInfo->products_name); ?></td>
      </tr>
      
      <!-- Multi-Language Names -->
      <?php for ($i=0, $n=sizeof($languages); $i<$n; $i++) { ?>
      <tr>
        <td class="main"><?php echo zen_image(DIR_WS_CATALOG_LANGUAGES . $languages[$i]['directory'] . '/images/' . $languages[$i]['image'], $languages[$i]['name']) . '&nbsp;' . TEXT_PRODUCTS_NAME; ?></td>
        <td class="main"><?php echo zen_draw_input_field('products_name[' . $languages[$i]['id'] . ']', htmlspecialchars($pInfo->products_name[$languages[$i]['id']] ?? $pInfo->products_name), 'size="30"'); ?></td>
      </tr>
      <?php } ?>

      <tr><td colspan="2"><hr></td></tr>

      <!-- MAIN IMAGE SECTION -->
      <tr>
        <td class="main"><?php echo TEXT_PRODUCTS_IMAGE; ?></td>
        <td class="main">
            <?php echo zen_draw_file_field('products_image') . '<br>' . $pInfo->products_image; ?>
            <div class="img-preview">
                <?php 
                   $main_img = twitch_get_img_info($pInfo->products_image);
                   echo $main_img['html'] . '<br>' . $main_img['msg']; 
                ?>
            </div>
        </td>
      </tr>

      <!-- TWITCH ADDITIONAL IMAGES 1-8[cite: 1] -->
      <?php 
      for ($idx = 1; $idx <= 8; $idx++) { 
          $field = "products_image" . $idx;
          $current_val = $pInfo->$field;
      ?>
      <tr>
        <td class="main">Additional Image <?php echo $idx; ?>:</td>
        <td class="main">
            <?php echo zen_draw_file_field($field) . '<br>' . $current_val; ?>
            <div class="img-preview" style="margin-top:5px;">
                <?php 
                   $sub_img = twitch_get_img_info($current_val);
                   echo $sub_img['html'] . '<br>' . $sub_img['msg']; 
                ?>
            </div>
        </td>
      </tr>
      <?php } ?>

      <tr><td colspan="2"><hr></td></tr>

      <!-- Submit Buttons -->
      <tr>
        <td class="main" align="right" colspan="2">
            <?php echo zen_image_submit('button_preview.gif', IMAGE_PREVIEW) . ' <a href="' . zen_href_link(FILENAME_CATEGORIES, 'cPath=' . $_GET['cPath'] . (isset($_GET['pID']) ? '&pID=' . $_GET['pID'] : '')) . '">' . zen_image_button('button_cancel.gif', IMAGE_CANCEL) . '</a>'; ?>
        </td>
      </tr>
    </table>
    </form>
    
    </td>
  </tr>
</table>

<?php require(DIR_WS_INCLUDES . 'footer.php'); ?>
</body>
</html>
<?php require(DIR_WS_INCLUDES . 'application_bottom.php'); ?>