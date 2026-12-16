<?php
/**
 * additional_images module
 *
 * Prepares list of additional product images to be displayed in template
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 Jan 31 Modified in v2.0.0-beta1 $
 * Base8_Obsidian for ZC-2.0.1
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$GLOBALS['zco_notifier']->notify('NOTIFY_MODULES_ADDITIONAL_PRODUCT_IMAGES_START');

if (!defined('IMAGE_ADDITIONAL_DISPLAY_LINK_EVEN_WHEN_NO_LARGE')) define('IMAGE_ADDITIONAL_DISPLAY_LINK_EVEN_WHEN_NO_LARGE','Yes');

$modal_images = [];
$images_array = [];
// Base8_Obsidian for ZC-2.0.1
if (TWI_ADDITIONAL_IMAGES_CLICKTOENLARGE == 'Show') { $clickit = TEXT_CLICK_TO_ENLARGE; } else { $clickit = ''; }

// bof Twitch Additional Product Images
$sp = $flag_show_product_info_additional_images;
// echo $sp. '<-- sp switch found';
switch ($sp) {
    case 2:
// Redoc - bof Twitch Additional Product Images
// Redoc Note: in the future the duplicate code could be formed into a loop and combined with modular files like includes/modules/main_product_image.php and tpl_modules_additional_images.php
//  echo "sp equals 2" . '<br/><br/>'; // show switch position for testing
if (BASE8_MASTER_SWI == 'ON' && TWI_ADDITIONAL_PRODUCT_IMAGES == 'Show') {
?><div id="productAdditionalImagesBlock"><?php
// Additional Product Image 1
    // echo $products_image1 . '<br/><br/>'; // Twitch this will output the image path/name
if ($products_image1 != PRODUCTS_IMAGE_NO_IMAGE) { $products_image_small1 = DIR_WS_IMAGES . $products_image1;
?>
<div id="productAdditionalImage1" class="prodAdditionalIMG">
<script type="text/javascript">
document.write('<?php echo '<a href="javascript:popupWindow(\\\'' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small1) . '\\\')">' . zen_image(addslashes($products_image_small1), addslashes($products_name), SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>'; ?>');
</script>
<noscript>
<?php
  echo '<a href="' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small1) . '" target="_blank">' . zen_image($products_image_small1, $products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>';
?>
</noscript>
</div>
<?php } // end of no_image filter
    
// Additional Product Image 2
         // echo $products_image2 . '<br/><br/>';
if ($products_image2 != PRODUCTS_IMAGE_NO_IMAGE) { $products_image_small2 = DIR_WS_IMAGES . $products_image2;
?>
<div id="productAdditionalImage2" class="prodAdditionalIMG">
<script type="text/javascript">
document.write('<?php echo '<a href="javascript:popupWindow(\\\'' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small2) . '\\\')">' . zen_image(addslashes($products_image_small2), addslashes($products_name), SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>'; ?>');
</script>
<noscript>
<?php
  echo '<a href="' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small2) . '" target="_blank">' . zen_image($products_image_small2, $products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>';
?>
</noscript>
</div>
<?php } // end of no_image filter

// Additional Product Image 3
         // echo $products_image3 . '<br/><br/>';
if ($products_image3 != PRODUCTS_IMAGE_NO_IMAGE) { $products_image_small3 = DIR_WS_IMAGES . $products_image3;
?>
<div id="productAdditionalImage3" class="prodAdditionalIMG">
<script type="text/javascript">
document.write('<?php echo '<a href="javascript:popupWindow(\\\'' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small3) . '\\\')">' . zen_image(addslashes($products_image_small3), addslashes($products_name), SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>'; ?>');
</script>
<noscript>
<?php
  echo '<a href="' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small3) . '" target="_blank">' . zen_image($products_image_small3, $products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>';
?>
</noscript>
</div>
<?php } // end of no_image filter
    
// Additional Product Image 4
          // echo $products_image4 . '<br/><br/>';
if ($products_image4 != PRODUCTS_IMAGE_NO_IMAGE) { $products_image_small4 = DIR_WS_IMAGES . $products_image4;
?>
<div id="productAdditionalImage4" class="prodAdditionalIMG">
<script type="text/javascript">
document.write('<?php echo '<a href="javascript:popupWindow(\\\'' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small4) . '\\\')">' . zen_image(addslashes($products_image_small4), addslashes($products_name), SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>'; ?>');
</script>
<noscript>
<?php
  echo '<a href="' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small4) . '" target="_blank">' . zen_image($products_image_small4, $products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>';
?>
</noscript>
</div>
<?php } // end of no_image filter
    
// Additional Product Image 5
         // echo $products_image5 . '<br/><br/>';
if ($products_image5 != PRODUCTS_IMAGE_NO_IMAGE) { $products_image_small5 = DIR_WS_IMAGES . $products_image5;
?>
<div id="productAdditionalImage5" class="prodAdditionalIMG">
<script type="text/javascript">
document.write('<?php echo '<a href="javascript:popupWindow(\\\'' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small5) . '\\\')">' . zen_image(addslashes($products_image_small5), addslashes($products_name), SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>'; ?>');
</script>
<noscript>
<?php
  echo '<a href="' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small5) . '" target="_blank">' . zen_image($products_image_small5, $products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>';
?>
</noscript>
</div>
<?php } // end of no_image filter

    // Additional Product Image 6
         // echo $products_image6 . '<br/><br/>';
if ($products_image6 != PRODUCTS_IMAGE_NO_IMAGE) { $products_image_small6 = DIR_WS_IMAGES . $products_image6;
?>
<div id="productAdditionalImage6" class="prodAdditionalIMG">
<script type="text/javascript">
document.write('<?php echo '<a href="javascript:popupWindow(\\\'' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small6) . '\\\')">' . zen_image(addslashes($products_image_small6), addslashes($products_name), SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>'; ?>');
</script>
<noscript>
<?php
  echo '<a href="' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small6) . '" target="_blank">' . zen_image($products_image_small6, $products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>';
?>
</noscript>
</div>
<?php } // end of no_image filter

// Additional Product Image 7
         // echo $products_image7 . '<br/><br/>';
if ($products_image7 != PRODUCTS_IMAGE_NO_IMAGE) { $products_image_small7 = DIR_WS_IMAGES . $products_image7;
?>
<div id="productAdditionalImage7" class="prodAdditionalIMG">
<script type="text/javascript">
document.write('<?php echo '<a href="javascript:popupWindow(\\\'' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small7) . '\\\')">' . zen_image(addslashes($products_image_small7), addslashes($products_name), SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>'; ?>');
</script>
<noscript>
<?php
  echo '<a href="' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small7) . '" target="_blank">' . zen_image($products_image_small7, $products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>';
?>
</noscript>
</div>
<?php } // end of no_image filter
    
// Additional Product Image 8
         // echo $products_image8 . '<br/><br/>';
if ($products_image8 != PRODUCTS_IMAGE_NO_IMAGE) { $products_image_small8 = DIR_WS_IMAGES . $products_image8;
?>
<div id="productAdditionalImage8" class="prodAdditionalIMG">
<script type="text/javascript">
document.write('<?php echo '<a href="javascript:popupWindow(\\\'' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small8) . '\\\')">' . zen_image(addslashes($products_image_small8), addslashes($products_name), SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>'; ?>');
</script>
<noscript>
<?php
  echo '<a href="' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_small8) . '" target="_blank">' . zen_image($products_image_small8, $products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT) . '<br /><span class="imgLink">' . $clickit . '</span></a>';
?>
</noscript>
</div>
<?php } // end of no_image filter

  ?></div><?php // div end productAdditionalImagesBlock
} // end TWI_ADDITIONAL_PRODUCT_IMAGES
$zco_notifier->notify('NOTIFY_MODULES_ADDITIONAL_PRODUCT_IMAGES_END');

// Redoc - eof Twitch Additional Product Images
        break;
    case 1:
// Redoc - bof - this is the start of the stock zen cart show product additional images - no changes to original have been made
    //echo "sp equals 1";

// do not check for additional images when turned off
if ($products_image != '' && $flag_show_product_info_additional_images != 0) {
    // prepare image name
    $products_image_extension = substr($products_image, strrpos($products_image, '.'));
    $products_image_base = str_replace($products_image_extension, '', $products_image);

    // if in a subdirectory
    if (strrpos($products_image, '/')) {
        $products_image_match = substr($products_image, strrpos($products_image, '/')+1);
        //echo 'TEST 1: I match ' . $products_image_match . ' - ' . $file . ' -  base ' . $products_image_base . '<br>';
        $products_image_match = str_replace($products_image_extension, '', $products_image_match) . '_';
        $products_image_base = $products_image_match;
    }

    $products_image_directory = str_replace($products_image, '', substr($products_image, strrpos($products_image, '/')));
    if ($products_image_directory != '') {
        $products_image_directory = DIR_WS_IMAGES . str_replace($products_image_directory, '', $products_image) . "/";
    } else {
        $products_image_directory = DIR_WS_IMAGES;
    }

    // Check for additional matching images
    $file_extension = $products_image_extension;
    $products_image_match_array = array();
    if ($dir = @dir($products_image_directory)) {
        while ($file = $dir->read()) {
            if (!is_dir($products_image_directory . $file)) {
                // -----
                // Some additional-image-display plugins (like Fual Slimbox) have some additional checks to see
                // if the file is "valid"; this notifier "accommodates" that processing, providing these parameters:
                //
                // $p1 ... (r/o) ... An array containing the variables identifying the current image.
                // $p2 ... (r/w) ... A boolean indicator, set to true by any observer to note that the image is "acceptable".
                //
                $current_image_match = false;
                $GLOBALS['zco_notifier']->notify(
                    'NOTIFY_MODULES_ADDITIONAL_IMAGES_FILE_MATCH',
                    array(
                        'file' => $file,
                        'file_extension' => $file_extension,
                        'products_image' => $products_image,
                        'products_image_base' => $products_image_base
                    ),
                    $current_image_match
                );
                if ($current_image_match || substr($file, strrpos($file, '.')) == $file_extension) {
                    if ($current_image_match || preg_match('/' . preg_quote($products_image_base, '/') . '/i', $file) == 1) {
                        if ($current_image_match || $file != $products_image) {
                            if ($products_image_base . str_replace($products_image_base, '', $file) == $file) {
                                //  echo 'I AM A MATCH ' . $file . '<br>';
                                $images_array[] = $file;
                            } else {
                                //  echo 'I AM NOT A MATCH ' . $file . '<br>';
                            }
                        }
                    }
                }
            }
        }
        if (count($images_array) > 0) {
            sort($images_array);
        }
        $dir->close();
    }
}

$GLOBALS['zco_notifier']->notify('NOTIFY_MODULES_ADDITIONAL_PRODUCT_IMAGES_LIST', NULL, $images_array);


// Build output based on images found
$num_images = count($images_array);
$list_box_contents = array();
$title = '';

$max_image_grid_columns = (int)IMAGES_AUTO_ADDED; // "Number of additional-images per row"

if ($num_images > 0) {
    $row = 0;
    $col = 0;
    if ($num_images < $max_image_grid_columns || $max_image_grid_columns === 0 ) {
        $col_width = floor(100/$num_images);
    } else {
        $col_width = floor(100 / $max_image_grid_columns);
    }

    for ($i=0, $n=$num_images; $i<$n; $i++) {
        $file = $images_array[$i];
        $products_image_large = str_replace(DIR_WS_IMAGES, DIR_WS_IMAGES . 'large/', $products_image_directory) . str_replace($products_image_extension, '', $file) . IMAGE_SUFFIX_LARGE . $products_image_extension;

        // -----
        // This notifier lets any image-handler know the current image being processed, providing the following parameters:
        //
        // $p1 ... (r/o) ... The current product's name
        // $p2 ... (r/w) ... The (possibly updated) filename (including path) of the current additional image.
        //
        $GLOBALS['zco_notifier']->notify('NOTIFY_MODULES_ADDITIONAL_IMAGES_GET_LARGE', $products_name, $products_image_large);

        $flag_has_large = file_exists($products_image_large);
        $products_image_large = ($flag_has_large ? $products_image_large : $products_image_directory . $file);
        $flag_display_large = (IMAGE_ADDITIONAL_DISPLAY_LINK_EVEN_WHEN_NO_LARGE == 'Yes' || $flag_has_large);
        $base_image = $products_image_directory . $file;
        $thumb_slashes = zen_image(addslashes($base_image), addslashes($products_name), SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT);

        // -----
        // This notifier lets any image-handler "massage" the name of the current thumbnail image name (with appropriate
        // slashes for javascript/jQuery display):
        //
        // $p1 ... (n/a) ... An empty array, not applicable.
        // $p2 ... (r/w) ... A reference to the "slashed" thumbnail image name.
        //
        $GLOBALS['zco_notifier']->notify('NOTIFY_MODULES_ADDITIONAL_IMAGES_THUMB_SLASHES', array(), $thumb_slashes);

        $thumb_regular = zen_image($base_image, $products_name, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT);
        $large_link = zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_large);

        // Link Preparation:
        // -----
        // This notifier gives notice that an additional image's script link is requested.  A monitoring observer sets
        // the $p2 value to boolean true if it has provided an alternate form of that link; otherwise, the base code will
        // create that value.
        //
        // $p1 ... (r/o) ... An associative array, containing the 'flag_display_large', 'products_name', 'products_image_large', 'thumb_slashes' and current 'index' values.
        // $p2 ... (r/w) ... A reference to the $script_link value, set here to boolean false; if an observer modifies that value, then this module's processing is bypassed.
        // $p3 ... (r/w) ... A reference to the $link_parameters value, which defines the parameters associated with the above
        //                     link's display.  If the $script_link is updated, these parameters will be used for the display.
        //
        $script_link = false;
        $link_parameters = 'class="additionalImages centeredContent back"' . ' ' . 'style="width:' . $col_width . '%;"';
        $GLOBALS['zco_notifier']->notify(
            'NOTIFY_MODULES_ADDITIONAL_IMAGES_SCRIPT_LINK',
            array(
                'flag_display_large' => $flag_display_large,
                'products_name' => $products_name,
                'products_image_large' => $products_image_large,
                'thumb_slashes' => $thumb_slashes,
                'large_link' => $large_link,
                'index' => $i
            ),
            $script_link,
            $link_parameters
        );
        if ($script_link === false) {
            $script_link = '<script>' . "\n" . 'document.write(\'' . ($flag_display_large ? '<a href="javascript:popupWindow(\\\'' . str_replace($products_image_large, urlencode(addslashes($products_image_large)), $large_link) . '\\\')">' . $thumb_slashes . '<br>' . TEXT_CLICK_TO_ENLARGE . '</a>' : $thumb_slashes) . '\');' . "\n" . '</script>';
        }

        $noscript_link = '<noscript>' . ($flag_display_large ? '<a href="' . zen_href_link(FILENAME_POPUP_IMAGE_ADDITIONAL, 'pID=' . $_GET['products_id'] . '&pic=' . $i . '&products_image_large_additional=' . $products_image_large) . '" target="_blank">' . $thumb_regular . '<br><span class="imgLinkAdditional">' . TEXT_CLICK_TO_ENLARGE . '</span></a>' : $thumb_regular ) . '</noscript>';

        //      $alternate_link = '<a href="' . $products_image_large . '" onclick="javascript:popupWindow(\''. $large_link . '\') return false;" title="' . $products_name . '" target="_blank">' . $thumb_regular . '<br>' . TEXT_CLICK_TO_ENLARGE . '</a>';

        $link = $script_link . "\n      " . $noscript_link;
        //      $link = $alternate_link;

        // List Box array generation:
        $list_box_contents[$row][$col] = array(
            'params' => $link_parameters,
             'text' => "\n      " . $link
        );

        $modal_images[] = [
            'image' => $file,
            'products_name' => $products_name,
            'base_image' => $base_image,
            'products_image_large' => $products_image_large,
        ];

        $col++;
        if ($col > ($max_image_grid_columns - 1)) {
            $col = 0;
            $row++;
        }
    } // end for loop
} // endif

$GLOBALS['zco_notifier']->notify('NOTIFY_MODULES_ADDITIONAL_PRODUCT_IMAGES_END');

// Base8_Obsidian for ZC-2.0.1
// bof Twitch Additional Product Images
// Redoc - eof - this is the end of the stock zen cart show product additional images no changes to original have been made

        break;
    case 0:
    // echo "sp equals 0";
        // echo '<br/>Additional Product Images is set to 0 = OFF'; // on screen display test
        break;
}
// eof Twitch Additional Product Images Admin
