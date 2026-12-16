<?php
/**
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2020 Jul 10 Modified in v1.5.8-alpha $
 * Base8_Obsidian for ZC-2.0.1
 */
if (!defined('IS_ADMIN_FLAG')) {
  die('Illegal Access');
}
// upload image, if submitted
  if (!isset($_GET['read']) || $_GET['read'] !== 'only') {
    $products_image = new upload('products_image');
    $products_image->set_extensions(array('jpg','jpeg','gif','png','webp','flv','webm','ogg'));
    $products_image->set_destination(DIR_FS_CATALOG_IMAGES . (isset($_POST['img_dir']) ? $_POST['img_dir'] : ''));
    if ($products_image->parse() && $products_image->save(isset($_POST['overwrite']) ? $_POST['overwrite'] : false)) {
      $products_image_name = $_POST['img_dir'] . $products_image->filename;
    } else {
      $products_image_name = (isset($_POST['products_previous_image']) ? $_POST['products_previous_image'] : '');
    }
// Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2) {
// bof Twitch Additional Product Images
    $products_image1 = new upload('products_image1');
    $products_image1->set_extensions(array('jpg','jpeg','gif','png','webp','flv','webm','ogg'));
    $products_image1->set_destination(DIR_FS_CATALOG_IMAGES . (isset($_POST['img_dir']) ? $_POST['img_dir'] : ''));
    if ($products_image1->parse() && $products_image1->save(isset($_POST['overwrite']) ? $_POST['overwrite'] : false)) {
      $products_image_name1 = $_POST['img_dir'] . $products_image1->filename;
    } else {
      $products_image_name1 = (isset($_POST['products_previous_image1']) ? $_POST['products_previous_image1'] : '');
    }
    $products_image2 = new upload('products_image2');
    $products_image2->set_extensions(array('jpg','jpeg','gif','png','webp','flv','webm','ogg'));
    $products_image2->set_destination(DIR_FS_CATALOG_IMAGES . (isset($_POST['img_dir']) ? $_POST['img_dir'] : ''));
    if ($products_image2->parse() && $products_image2->save(isset($_POST['overwrite']) ? $_POST['overwrite'] : false)) {
      $products_image_name2 = $_POST['img_dir'] . $products_image2->filename;
    } else {
      $products_image_name2 = (isset($_POST['products_previous_image2']) ? $_POST['products_previous_image2'] : '');
    }
    $products_image3 = new upload('products_image3');
    $products_image3->set_extensions(array('jpg','jpeg','gif','png','webp','flv','webm','ogg'));
    $products_image3->set_destination(DIR_FS_CATALOG_IMAGES . (isset($_POST['img_dir']) ? $_POST['img_dir'] : ''));
    if ($products_image3->parse() && $products_image3->save(isset($_POST['overwrite']) ? $_POST['overwrite'] : false)) {
      $products_image_name3 = $_POST['img_dir'] . $products_image3->filename;
    } else {
      $products_image_name3 = (isset($_POST['products_previous_image3']) ? $_POST['products_previous_image3'] : '');
    }
    $products_image4 = new upload('products_image4');
    $products_image4->set_extensions(array('jpg','jpeg','gif','png','webp','flv','webm','ogg'));
    $products_image4->set_destination(DIR_FS_CATALOG_IMAGES . (isset($_POST['img_dir']) ? $_POST['img_dir'] : ''));
    if ($products_image4->parse() && $products_image4->save(isset($_POST['overwrite']) ? $_POST['overwrite'] : false)) {
      $products_image_name4 = $_POST['img_dir'] . $products_image4->filename;
    } else {
      $products_image_name4 = (isset($_POST['products_previous_image4']) ? $_POST['products_previous_image4'] : '');
    }
    $products_image5 = new upload('products_image5');
    $products_image5->set_extensions(array('jpg','jpeg','gif','png','webp','flv','webm','ogg'));
    $products_image5->set_destination(DIR_FS_CATALOG_IMAGES . (isset($_POST['img_dir']) ? $_POST['img_dir'] : ''));
    if ($products_image5->parse() && $products_image5->save(isset($_POST['overwrite']) ? $_POST['overwrite'] : false)) {
      $products_image_name5 = $_POST['img_dir'] . $products_image5->filename;
    } else {
      $products_image_name5 = (isset($_POST['products_previous_image5']) ? $_POST['products_previous_image5'] : '');
  }
    $products_image6 = new upload('products_image6');
    $products_image6->set_extensions(array('jpg','jpeg','gif','png','webp','flv','webm','ogg'));
    $products_image6->set_destination(DIR_FS_CATALOG_IMAGES . (isset($_POST['img_dir']) ? $_POST['img_dir'] : ''));
    if ($products_image6->parse() && $products_image6->save(isset($_POST['overwrite']) ? $_POST['overwrite'] : false)) {
      $products_image_name6 = $_POST['img_dir'] . $products_image6->filename;
    } else {
      $products_image_name6 = (isset($_POST['products_previous_image6']) ? $_POST['products_previous_image6'] : '');
    }
    $products_image7 = new upload('products_image7');
    $products_image7->set_extensions(array('jpg','jpeg','gif','png','webp','flv','webm','ogg'));
    $products_image7->set_destination(DIR_FS_CATALOG_IMAGES . (isset($_POST['img_dir']) ? $_POST['img_dir'] : ''));
    if ($products_image7->parse() && $products_image7->save(isset($_POST['overwrite']) ? $_POST['overwrite'] : false)) {
      $products_image_name7 = $_POST['img_dir'] . $products_image7->filename;
    } else {
      $products_image_name7 = (isset($_POST['products_previous_image7']) ? $_POST['products_previous_image7'] : '');
    }
    $products_image8 = new upload('products_image8');
    $products_image8->set_extensions(array('jpg','jpeg','gif','png','webp','flv','webm','ogg'));
    $products_image8->set_destination(DIR_FS_CATALOG_IMAGES . (isset($_POST['img_dir']) ? $_POST['img_dir'] : ''));
    if ($products_image8->parse() && $products_image8->save(isset($_POST['overwrite']) ? $_POST['overwrite'] : false)) {
      $products_image_name8 = $_POST['img_dir'] . $products_image8->filename;
    } else {
      $products_image_name8 = (isset($_POST['products_previous_image8']) ? $_POST['products_previous_image8'] : '');
    }
// eof Twitch Additional Product Images
} }

// hook to allow interception of product-image uploading by admin-side observer class
$zco_notifier->notify('NOTIFY_ADMIN_PRODUCT_IMAGE_UPLOADED', $products_image, $products_image_name);

// Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON' && SHOW_PRODUCT_INFO_ADDITIONAL_IMAGES == 2) {
// bof Twitch Additional Product Images
$zco_notifier->notify('NOTIFY_ADMIN_PRODUCT_IMAGE_UPLOADED', $products_image1, $products_image_name1);
$zco_notifier->notify('NOTIFY_ADMIN_PRODUCT_IMAGE_UPLOADED', $products_image2, $products_image_name2);
$zco_notifier->notify('NOTIFY_ADMIN_PRODUCT_IMAGE_UPLOADED', $products_image3, $products_image_name3);
$zco_notifier->notify('NOTIFY_ADMIN_PRODUCT_IMAGE_UPLOADED', $products_image4, $products_image_name4);
$zco_notifier->notify('NOTIFY_ADMIN_PRODUCT_IMAGE_UPLOADED', $products_image5, $products_image_name5);
$zco_notifier->notify('NOTIFY_ADMIN_PRODUCT_IMAGE_UPLOADED', $products_image6, $products_image_name6);
$zco_notifier->notify('NOTIFY_ADMIN_PRODUCT_IMAGE_UPLOADED', $products_image7, $products_image_name7);
$zco_notifier->notify('NOTIFY_ADMIN_PRODUCT_IMAGE_UPLOADED', $products_image8, $products_image_name8);
// eof Twitch Additional Product Images
}

