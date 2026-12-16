<?php // Base8_Obsidian for ZC-2.0.1
/*
 * Categories MRC - Manual Restrict Categories
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */

$languages = zen_get_languages();
?>
<table border="0" width="100%" cellspacing="0" cellpadding="2" style="background: #E7E6E0;">
    <tr class="dataTableHeadingRow">

<?php if ($action == '') { ?>
                <td class="dataTableHeadingContent" width="20" align="center"><?php echo TABLE_HEADING_ID; ?></td>
                <td class="dataTableHeadingContent" width="80" align="center"><b><?php echo TABLE_HEADING_TWITCH_WS_RT_SWITCH; ?></b></td>
                <td class="dataTableHeadingContent"><?php echo MRC_TABLE_HEADING_CATEGORIES_PRODUCTS; ?></td>
                <td class="dataTableHeadingContent" width="10" align="center"><?php echo MRC_TABLE_HEADING_STATUS; ?></td>
                <td class="dataTableHeadingContent" align="center"><?php echo 'Image'; ?></td><!-- Twitch TAP Thumb -->
                <td class="dataTableHeadingContent" width="200" align="center"><b><?php echo TABLE_HEADING_MRC_BANNER_LOCATION; ?></b></td>
                <td class="dataTableHeadingContent" width="10" align="center">&nbsp;</td>
    </tr>
<?php } // action == '' ?>

<?php

    $categories32_count = 0;
    $rows = 0;
      $categories32 = $db->Execute("SELECT c.categories_id, cd.categories_name, cd.categories_description, c.categories_image,
                                         c.parent_id, c.sort_order, c.date_added, c.last_modified,
                                         c.categories_status, c.categories_mrc_status, c.category_ws_rt_switch
                                    FROM " . TABLE_CATEGORIES . " c, " . TABLE_CATEGORIES_DESCRIPTION . " cd
                                    WHERE c.parent_id = '" . (int)$current_category_id . "'
                                    AND c.categories_id = cd.categories_id
                                    AND cd.language_id = '" . (int)$_SESSION['languages_id'] . "'
                                    ORDER BY cd.categories_id 
                                    ");
// Raven Note - ORDER BY cd.categories_name - used as default matching Catalog>Categories default sort by name
//    }
    while (!$categories32->EOF) {
      $categories32_count++;
      $rows++;

?>
<?php if ($action == '') { ?>
<tr>
                <td class="dataTableContent" width="10" align="center"><?php echo $categories32->fields['categories_id']; ?></td>
                <td class="dataTableContent" width="140" align="center"><?php echo zen_display_blue_owl_short($categories32->fields['category_ws_rt_switch']); ?></td>
                <td class="dataTableContent" align="left"><?php echo zen_image(DIR_WS_ICONS . 'folder.png', ICON_FOLDER) . /* // Redoc optional stock folder <i class="fa fa-lg fa-folder"></i> */ '&nbsp;<b>' . $categories32->fields['categories_name'] . '</b>'; ?></td>
                <td class="dataTableContent" width="200" align="center">
<?php // Show Category Status
      if ($categories32->fields['categories_status'] == '1') {
      // green flag
        echo zen_image(DIR_WS_IMAGES . 'icon_green_on.png', IMAGE_ICON_STATUS_OFF);
      } else {
      // red flag
      echo zen_image(DIR_WS_IMAGES . 'icon_red_on.png', IMAGE_ICON_STATUS_OFF);
      }
// Show Category Status ?>
                </td>

<?php // bof Twitch TAP Thumb ?>
<td class="dataTableContent" align="center">&nbsp;
<?php     if ($categories32->fields['categories_image'] != '') {
            echo '<br />'. zen_image(DIR_WS_CATALOG_IMAGES . $categories32->fields['categories_image'] , ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>&nbsp;' ;
          } else {
            echo '<br />'. zen_image(DIR_WS_CATALOG_IMAGES . 'no_picture.gif' , ADMIN_TAP_THUMB_WIDTH, ADMIN_TAP_THUMB_HEIGHT) . '</a>&nbsp;' ;
          } ?></td>
<?php //eof Twitch TAP Thumb ?>

                <td class="dataTableContent" width="200" align="center">
<?php // Twitch Switch 040520
      if ($categories32->fields['categories_mrc_status'] == '1') {
        // MRC form green flag
        echo zen_draw_form('setflag_mrc', FILENAME_CATEGORIES_MRC, 'action=setflag&flag=0&cID=' . $categories32->fields['categories_id'] . '&cPath=' . $cPath . (isset($_GET['page']) ? '&page=' . $_GET['page'] : ''));?>
        <?php echo  'Displayed in <b>Header</b>'; ?>
        <?php /* // Twitch hide status buttons - <input type="image" src="<?php echo DIR_WS_IMAGES ?>icon_green_on.png" title="<?php echo IMAGE_ICON_STATUS_ON; ?>" /> */ ?>
        <input type="submit" name="ONbutton" value="Show - Banner in Category" title="Show - Banner in Category" />
        <?php // echo zen_image(DIR_WS_IMAGES . 'icon_green_on.png', 'ON'); ?>
        <input type="hidden" name="flag" value="0" />
        </form>
        <?php 

      } else {
      // MRC form red flag
        echo zen_draw_form('setflag_mrc', FILENAME_CATEGORIES_MRC, 'action=setflag&flag=1&cID=' . $categories32->fields['categories_id'] . '&cPath=' . $cPath . (isset($_GET['page']) ? '&page=' . $_GET['page'] : ''));?>
        <?php echo  'Displayed in <b class="twitch_ws_rt_orange">Category</b>'; ?>
        <?php /* Twitch hide status buttons - <input type="image" src="<?php echo DIR_WS_IMAGES ?>icon_red_on.png" title="<?php echo IMAGE_ICON_STATUS_OFF; ?>"/> */ ?>
        <input type="submit" name="OFFbutton" value="Show - Banner in Header" title="Show - Banner in Header" />
        <?php // echo zen_image(DIR_WS_IMAGES . 'icon_red_on.png', 'ON'); ?>
        <input type="hidden" name="flag" value="1" />
        </form>
      <?php
      }
      if (SHOW_CATEGORY_PRODUCTS_LINKED_STATUS == 'true')
      {
        if (zen_get_products_to_categories($categories32->fields['categories_id'], true, 'products_active') == 'true') {
          echo '<br><br />&nbsp;' . zen_image(DIR_WS_IMAGES . 'icon_yellow_on.gif', IMAGE_ICON_LINKED) . ' <small> category is linked </small>';
        }
      } else
      {
        echo '&nbsp;&nbsp;';
      }
// Twitch Switch 040520 ?>
                </td>
<?php } // action == '' Twitch end of action - do nothing on first page load?>
              </tr>
<?php
      $categories32->MoveNext();
    }
?>
</table>
<?php
echo '<br/><div class="center">' . TEXT_CATEGORIES_MRC . '&nbsp;' . $categories32_count . '</div>' ;
?>