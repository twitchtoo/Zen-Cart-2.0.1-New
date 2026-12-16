<?php
/**
 * @copyright Copyright 2018 davewest
 * Testimonials Manager
 *
 * @package Template System
 * @copyright 2007 Clyde Jones
 * @copyright Copyright 2003-2018 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: Testimonials Manager v3.0.1 Twitch 2026 $
 * Base8_Obsidian for ZC-2.0.1
 */

// This should be first line of the script:
$zco_notifier->notify('NOTIFY_HEADER_START_AVATAR');
 
require(DIR_WS_MODULES . zen_get_module_directory('require_languages.php'));

if (!zen_is_logged_in()) {
  $_SESSION['navigation']->set_snapshot();
  zen_redirect(zen_href_link(FILENAME_LOGIN, '', 'SSL'));
}

//bof tm_avatar testimonials manager
$tm_plugin = $db->Execute("SELECT status FROM " . TABLE_PLUGIN_CONTROL . " WHERE unique_key = 'TestimonialManager'");
$tmStatus = ($tm_plugin->fields['status'] == '1') ? 'on' : 'off';

$breadcrumb->add(HEADING_TITLE_AVATAR);

 if (isset($_GET['action']) && ($_GET['action'] == 'send')) {

   if (strpos($_POST['tm_img'], 'data:image') === 0) {
                $img = $_POST['tm_img'];
   
                if (strpos($img, 'data:image/jpeg;base64,') === 0) {
                $img = str_replace('data:image/jpeg;base64,', '', $img);  
                $ext = '.jpg';
                }
                if (strpos($img, 'data:image/png;base64,') === 0) {
                $img = str_replace('data:image/png;base64,', '', $img); 
                $ext = '.png';
                }
   
                $img = str_replace(' ', '+', $img);
                $data = base64_decode($img);
                $file = TESTIMONIAL_IMAGE_DIRECTORY . 'img_' . $_SESSION['customer_id'] . $ext;
                
     if (file_put_contents(DIR_WS_IMAGES . $file, $data)) {
      $messageStack->add('new_avatar', 'The image was saved', 'success');
      //update customer 
      $tm_query = "UPDATE " . TABLE_CUSTOMERS . "
                 SET tm_avatar = '" . $file . "'
                 WHERE customers_id = :customer_id:";
         $tm_query = $db->bindVars($tm_query, ':customer_id:', (int)$_SESSION['customer_id'], 'integer');
        $db->Execute($tm_query);
      
  } else {
      $messageStack->add('new_avatar', 'The image could not be saved' , 'error');
  } 
             
            } 
}


$avatar_query = "SELECT tm_avatar
             FROM " . TABLE_CUSTOMERS . "
             WHERE customers_id = :customersID";

$avatar_query = $db->bindVars($avatar_query, ':customersID', $_SESSION['customer_id'], 'integer');
$tm_result = $db->Execute($avatar_query);
$tm_avatar = $tm_result->fields['tm_avatar'];

// Raven pull customer firstname
$account_query = "SELECT * 
                  FROM   " . TABLE_CUSTOMERS . "
                  WHERE  customers_id = :customersID";

$account_query = $db->bindVars($account_query, ':customersID', $_SESSION['customer_id'], 'integer');
$account = $db->Execute($account_query);




if (!empty($_SESSION['customer_id'])) {  //!zen_is_logged_in())
  $sql = "SELECT * FROM " . TABLE_CUSTOMERS . " WHERE customers_id = :customersID ";
  
  $sql = $db->bindVars($sql, ':customersID', $_SESSION['customer_id'], 'integer');
  $check_customer = $db->Execute($sql);
  
      $testimonials_mail = $check_customer->fields['customers_email_address'];
      $testimonials_name = $check_customer->fields['customers_firstname'];
      $user_phone = $check_customer->fields['customers_telephone'];
      $tm_avatar = $check_customer->fields['tm_avatar'];  // only works with user avatar installed

}

// images/avatars/at_1.png
// get all avatars with at_ .png ONLY 
// any avatars not name as above is not used
// random selection of 7 to display. Spinner button would be nice.
$dir = DIR_WS_IMAGES . TESTIMONIAL_IMAGE_DIRECTORY;  //updated to play nice
$at_avatars = '';
$loop = GLOB($dir. '{at_}*{jpg,png}', GLOB_BRACE); // look for only jpg and png *{.jpg, .png}

$catchme = array_rand($loop, 7);

 $at_avatars .= '<img src="' . $loop[$catchme[0]] . '"><img src="' . $loop[$catchme[1]] . '"><img src="' . $loop[$catchme[2]] . '"><img src="' . $loop[$catchme[3]] . '"><img src="' . $loop[$catchme[4]] . '"><img src="' . $loop[$catchme[5]] . '"><img src="' . $loop[$catchme[6]] . '"> ';
 
 
 

 // This should be last line of the script:
  $zco_notifier->notify('NOTIFY_HEADER_END_AVATAR');
