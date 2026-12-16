<?php
/**
 * Common Template - tpl_main_page.php
 *
 * Governs the overall layout of an entire page
 * Normally consisting of a header, left side column. center column. right side column and footer
 * For customizing, this file can be copied to /templates/your_template_dir/pagename
 * example: to override the privacy page
 * - make a directory /templates/my_template/privacy
 * - copy /templates/templates_defaults/common/tpl_main_page.php to /templates/my_template/privacy/tpl_main_page.php
 *
 * to override the global settings and turn off columns un-comment the lines below for the correct column to turn off
 * to turn off the header and/or footer uncomment the lines below
 * Note: header can be disabled in the tpl_header.php
 * Note: footer can be disabled in the tpl_footer.php
 *
 * $flag_disable_header = true;
 * $flag_disable_left = true;
 * $flag_disable_right = true;
 * $flag_disable_footer = true;
 *
 * // example to not display right column on main page when Always Show Categories is OFF
 *
 * if ($current_page_base == 'index' and $cPath == '') {
 *  $flag_disable_right = true;
 * }
 *
 * example to not display right column on main page when Always Show Categories is ON and set to categories_id 3
 *
 * if ($current_page_base == 'index' and $cPath == '' or $cPath == '3') {
 *  $flag_disable_right = true;
 * }
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2020 Dec 29 Modified in v1.5.8-alpha $
 * Base8_Obsidian for ZC-2.0.1
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

/** bof DESIGNER TESTING ONLY: */
// $messageStack->add('header', 'this is a sample error message', 'error');
// $messageStack->add('header', 'this is a sample caution message', 'caution');
// $messageStack->add('header', 'this is a sample success message', 'success');
// $messageStack->add('main', 'this is a sample error message', 'error');
// $messageStack->add('main', 'this is a sample caution message', 'caution');
// $messageStack->add('main', 'this is a sample success message', 'success');
/** eof DESIGNER TESTING ONLY */



// the following statements can be modified as needed to set additional flags
if (in_array($current_page_base,explode(",",'list_pages_to_skip_all_left_sideboxes_on_here,separated_by_commas,and_no_spaces')) ) {
  $flag_disable_left = true;
}
if (in_array($current_page_base,explode(",",'list_pages_to_skip_all_right_sideboxes_on_here,separated_by_commas,and_no_spaces')) ) {
  $flag_disable_right = true;
}

// ZCAdditions.com, Responsive Template Default (BOF-addition 1 of 1)
if ($flag_disable_right or COLUMN_RIGHT_STATUS == '0') {
  $box_width_right = preg_replace('/[^0-9]/', '', '0');
  $box_width_right_new = '';
} else {
  $box_width_right = COLUMN_WIDTH_RIGHT;
  $box_width_right = preg_replace('/[^0-9]/', '', $box_width_right);
  $box_width_right_new = 'col' . $box_width_right;
}

if ($flag_disable_left or COLUMN_LEFT_STATUS == '0') {
  $box_width_left = preg_replace('/[^0-9]/', '', '0');
  $box_width_left_new = '';
} else {
  $box_width_left = COLUMN_WIDTH_LEFT;
  $box_width_left = preg_replace('/[^0-9]/', '', $box_width_left);
  $box_width_left_new = 'col' . $box_width_left;
}

$side_columns_total = $box_width_left + $box_width_right;
$center_column = '970'; // This value should not be altered
$center_column_width = $center_column - $side_columns_total;
// ZCAdditions.com, Responsive Template Default (EOF-addition 1 of 1)


$header_template = 'tpl_header.php';
$footer_template = 'tpl_footer.php';
$left_column_file = 'column_left.php';
$right_column_file = 'column_right.php';
$body_id = ($this_is_home_page) ? 'indexHome' : str_replace('_', '', $_GET['main_page']);
?>
<body id="<?php echo $body_id . 'Body'; ?>"<?php if($zv_onload !='') echo ' onload="'.$zv_onload.'"'; ?>>

<?php
 if ( $detect->isMobile() && !$detect->isTablet() || $_SESSION['layoutType'] == 'mobile' ) {
  echo '<div id="page">';
 } else if ( $detect->isTablet() || $_SESSION['layoutType'] == 'tablet' ){
  echo '<div id="page">';
  } else {
//
  }
?>

<?php
  if (SHOW_BANNERS_GROUP_SET1 != '' && $banner = zen_banner_exists('dynamic', SHOW_BANNERS_GROUP_SET1)) {
    if ($banner->RecordCount() > 0) {
?>
<div id="bannerOne" class="banners"><?php echo zen_display_banner('static', $banner); ?></div>
<?php
    }
  }
?>

<div id="mainWrapper">
<?php
 /**
  * prepares and displays header output
  *
  */
  if (CUSTOMERS_APPROVAL_AUTHORIZATION == 1 && CUSTOMERS_AUTHORIZATION_HEADER_OFF == 'true' and ($_SESSION['customers_authorization'] != 0 or !zen_is_logged_in())) {
    $flag_disable_header = true;
  }
  require($template->get_template_dir('tpl_header.php',DIR_WS_TEMPLATE, $current_page_base,'common'). '/tpl_header.php');?>

<div id="contentMainWrapper">

<?php
if (COLUMN_LEFT_STATUS == 0 || (CUSTOMERS_APPROVAL == '1' and !zen_is_logged_in()) || (CUSTOMERS_APPROVAL_AUTHORIZATION == 1 && CUSTOMERS_AUTHORIZATION_COLUMN_LEFT_OFF == 'true' and ($_SESSION['customers_authorization'] != 0 or !zen_is_logged_in()))) {
  // global disable of column_left
  $flag_disable_left = true;
}
if (!$flag_disable_left) {
?>
  <div class="<?php echo $box_width_left_new; ?>">
<?php
 /**
  * prepares and displays left column sideboxes
  *
  */
  require(DIR_WS_MODULES . zen_get_module_directory('column_left.php'));
  if (BASE8_MASTER_SWI == 'ON' && !$flag_disable_left == true) {echo '&nbsp;'; } // Twitch add empty space to force column to load when sideboxes are off
?>
  </div>

<?php
}
?>

  <div class="<?php echo 'col' . $center_column_width; ?>">

<!-- bof  breadcrumb -->
<?php if (!$breadcrumb->isEmpty() && (DEFINE_BREADCRUMB_STATUS == '1' || (DEFINE_BREADCRUMB_STATUS == '2' && !$this_is_home_page))) { ?>
    <div id="navBreadCrumb" class="centerColumn"><?php echo $breadcrumb->trail(BREAD_CRUMBS_SEPARATOR); ?></div>
<?php } ?>
<!-- eof breadcrumb -->

<?php if (TWI_SHOW_SEARCH_LOCATION == 'AllPages' && TWI_SHOW_SEARCH_LOCATION != 'Header') { // navMainSearch ?>
<div id="theallsearch">
  <?php require(DIR_WS_MODULES . zen_get_module_sidebox_directory('search_header.php')); ?>
</div>
<?php } ?>

<?php // bof Twitch Manual Restrict Categories (MRC) Display Banner
if (BASE8_MASTER_SWI == 'ON' && (TWI_MRC_CONTROL_SWITCH == 'Show' && TWI_MRC_SHOW_ON_MAIN == 'Show')) {

    if (SHOW_BANNERS_GROUP_SET32 != '' && $banner = zen_banner_exists('dynamic', SHOW_BANNERS_GROUP_SET32)) {
        if ((!$cPath)) { // when cPath is null set for 1 display in header
        $found_mrc = 1;
        } else { // match first digit category Raven Note this could be expanded to match to the category array in full
        $find_mrc = "SELECT c.categories_id, c.parent_id, c.categories_image, c.categories_mrc_status
                     FROM " . TABLE_CATEGORIES . " c
                     WHERE c.parent_id = 0
                     AND c.categories_status = 1
                     AND c.categories_id = '" . $cPath . "'
                     ".$_SESSION['the_cat_ws_rt_switch']."
                     ORDER BY c.categories_id";
        $MRC_status = $db->Execute($find_mrc);

        $match_mrc = ($MRC_status->fields['categories_id'] ?? 0);
        $found_mrc = ($MRC_status->fields['categories_mrc_status'] ?? 0);
        }
// echo '<br/> found - ' . $found_mrc. ' and cp - '.$cPath . ' match - '.$match_mrc;
if ($found_mrc == 0 && $match_mrc == $cPath) { // show the banner in category mrc flag set to 0
    
        if ($banner->RecordCount() > 0) { ?>
        <div id="MRC_CategoryBanner" class="banners"><?php echo zen_display_banner('static', $banner);?></div>

<?php } } } } // eof Twitch Manual Restrict Categories (MRC) Display Banner ?>

<?php // Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON') { 
// bof Twitch Banners in Checkout Only
if (in_array($current_page_base,explode(",",'shopping_cart,checkout_shipping,checkout_shipping_address,checkout_payment,checkout_payment_address,checkout_confirmation,checkout_success')) ) {
if (SHOW_BANNERS_GROUP_SET12 != '' && $banner = zen_banner_exists('dynamic', SHOW_BANNERS_GROUP_SET12)) {
    if ($banner->RecordCount() > 0) {
    ?>
    <div id="bannerThree" class="banners"><?php echo zen_display_banner('static', $banner); ?></div>
    <?php
    }
} } // eof Twitch Banners in Checkout Only
} ?>

<?php
  if (SHOW_BANNERS_GROUP_SET3 != '' && $banner = zen_banner_exists('dynamic', SHOW_BANNERS_GROUP_SET3)) {
    if ($banner->RecordCount() > 0) {
?>
    <div id="bannerThree" class="banners"><?php echo zen_display_banner('static', $banner); ?></div>
<?php
    }
  }
?>

<!-- bof upload alerts -->
<?php if ($messageStack->size('upload') > 0) echo $messageStack->output('upload'); ?>
<!-- eof upload alerts -->
<?php if ($messageStack->size('main_content') > 0) echo $messageStack->output('main_content'); ?>

<?php
 /**
  * prepares and displays center column
  *
  */
 require($body_code);
?>

<?php
  if (SHOW_BANNERS_GROUP_SET4 != '' && $banner = zen_banner_exists('dynamic', SHOW_BANNERS_GROUP_SET4)) {
    if ($banner->RecordCount() > 0) {
?>
    <div id="bannerFour" class="banners"><?php echo zen_display_banner('static', $banner); ?></div>
<?php
    }
  }
?>
  </div>


<?php
//if (COLUMN_RIGHT_STATUS == 0 || (CUSTOMERS_APPROVAL == '1' and $_SESSION['customer_id'] == '') || (CUSTOMERS_APPROVAL_AUTHORIZATION == 1 && CUSTOMERS_AUTHORIZATION_COLUMN_RIGHT_OFF == 'true' && $_SESSION['customers_authorization'] != 0)) {
if (COLUMN_RIGHT_STATUS == 0 || (CUSTOMERS_APPROVAL == '1' and !zen_is_logged_in()) || (CUSTOMERS_APPROVAL_AUTHORIZATION == 1 && CUSTOMERS_AUTHORIZATION_COLUMN_RIGHT_OFF == 'true' and ($_SESSION['customers_authorization'] != 0 or !zen_is_logged_in()))) {
  // global disable of column_right
  $flag_disable_right = true;
}
if (!isset($flag_disable_right) || !$flag_disable_right) {
?>
  <div class="<?php echo $box_width_right_new; ?>">
<?php
 /**
  * prepares and displays right column sideboxes
  *
  */
 require(DIR_WS_MODULES . zen_get_module_directory('column_right.php'));
 if (BASE8_MASTER_SWI == 'ON' && !$flag_disable_right == true) {echo '&nbsp;'; } // Twitch add empty space to force column to load when sideboxes are off

?>
  </div>

<?php
}
?>

</div>

<?php // Raven from mirror on tpl_footer.php to display on mobile only ?>
<?php  if ( $detect->isMobile() && !$detect->isTablet() || $_SESSION['layoutType'] == 'mobile' ) { ?>

<?php if (BASE8_MASTER_SWI == 'ON' && TWI_FOOTER_NAV_STATUS == 'Show') { ?>
<div id="twiFooterNav">
    <div id="footerHomeButton" class="twiFooterNavButtons">
    <?php echo '<a href="' . HTTP_SERVER . DIR_WS_CATALOG . '">'; ?>
    <?php // echo HEADER_TITLE_CATALOG; ?><i class="fa fa-home" title="Home"></i></a>
    </div>
    <div id="footerLeaveButton" class="twiFooterNavButtons">
    <?php echo '<a href="'. TWI_ADMCTRL_LINK_RETURNTOINDEX .'">'; ?><i class="fa fa-eject" title="Return to Main Index"></i></a>
    </div>
    <div id="footerBackToTopButton" class="twiFooterNavButtons"><a href="#top"><i class="fa fa-long-arrow-up" title="Back to Top"></i></a>
    </div>
    <!-- Twitch hide back to top icon <div id="footerBackToTopButton" class="twiFooterNavButtons"><a href="#top"><i class="fa fa-arrow-circle-up" title="Back to Top"></i></a></div> -->
<?php if (DEFINE_SHIPPINGINFO_STATUS <= 1) { ?>
    <div id="footerShippingButton" class="twiFooterNavButtons">
    <?php echo '<a href="' . zen_href_link(FILENAME_SHIPPING, '', 'SSL') . '">' /*. BOX_INFORMATION_SHIPPINGINFO .*/ . '<i class="fa fa-truck fa-flip-horizontal" title="Shipping Info"></i>'; ?></a>
    </div>
<?php } ?>
    <div id="footerContactButton" class="twiFooterNavButtons">
    <?php echo '<a href="' . zen_href_link(FILENAME_CONTACT_US, '', 'SSL') . '">' /*. BOX_INFORMATION_CONTACT .*/ . '<i class="fa fa-question" title="Contact Us"></i>'; ?></a>
    </div>
</div>
<?php } else { ?>
    <?php // Raven include a return when Base8 is off for sites using the main index page
    echo '<a href="'. TWI_ADMCTRL_LINK_RETURNTOINDEX .'">'; ?><i class="fa fa-eject fa-3x" title="Return to Main Index"></i></a>
<?php } ?>

<?php if (BASE8_MASTER_SWI == 'ON' && TWI_FOOTER_PAY_STATUS == 'Show') { ?>
    <div id="footer_paymentsAccepted">
    <!-- Optional Image-Only <img src="images/payments.png" alt="Accepted Payments" class="paymentsIMG"> -->
    <!-- Optional Text-Only -->	<small>Cash, E-Transfer, MasterCard, VISA</small>
    <br /></div>
<?php } ?>
<?php if (BASE8_MASTER_SWI == 'ON' && TWI_FOOTER_SOCIAL_STATUS == 'Show') { ?>
    <div id="footer_socialLinkGroup">
    <?php if (TWI_FOOTER_SOCIAL_ICONS == 'FontAwesome') { // show FontAwesome icons (dynamic) ?>
	  <?php if (SHOW_TWI_ADMCTRL_LINK_FACEBOOK !='') { ?> <a class="list-group-item" href="<?php echo SHOW_TWI_ADMCTRL_LINK_FACEBOOK; ?>"><i class="fa-brands fa-facebook-f fa-3x"></i></a>&nbsp; <?php } ?>
  	  <?php if (SHOW_TWI_ADMCTRL_LINK_TWITTER !='') { ?><a class="list-group-item" href="<?php echo SHOW_TWI_ADMCTRL_LINK_TWITTER; ?>"><i class="fa-brands fa-twitter fa-3x"></i></a>&nbsp; <?php } ?>
      <?php if (SHOW_TWI_ADMCTRL_LINK_INSTAGRAM !='') { ?><a class="list-group-item" href="<?php echo SHOW_TWI_ADMCTRL_LINK_INSTAGRAM; ?>"><i class="fa-brands fa-instagram fa-3x"></i></a>&nbsp; <?php } ?>
      <?php if (SHOW_TWI_ADMCTRL_LINK_PINTEREST !='') { ?><a class="list-group-item" href="<?php echo SHOW_TWI_ADMCTRL_LINK_PINTEREST; ?>"><i class="fa-brands fa-pinterest fa-3x"></i></a>&nbsp; <?php } ?>
<?php } else { ?>
    <?php // show image icons (static) ?>
	  <?php if (SHOW_TWI_ADMCTRL_LINK_FACEBOOK !='') { ?> <a class="list-group-item" href="<?php echo SHOW_TWI_ADMCTRL_LINK_FACEBOOK; ?>"><img src="../../../../images/icons/facebook_icon.png" width="40" height="39" alt="Facebook"/></a> <?php } ?>
  	  <?php if (SHOW_TWI_ADMCTRL_LINK_TWITTER !='') { ?><a class="list-group-item" href="<?php echo SHOW_TWI_ADMCTRL_LINK_TWITTER; ?>"><img src="../../../../images/icons/twitter_icon.png" width="40" height="39" alt="Twitter"/></a> <?php } ?>
      <?php if (SHOW_TWI_ADMCTRL_LINK_INSTAGRAM !='') { ?><a class="list-group-item" href="<?php echo SHOW_TWI_ADMCTRL_LINK_INSTAGRAM; ?>"><img src="../../../../images/icons/instagram_icon.png" width="40" height="39" alt="Instagram"/></a> <?php } ?>
      <?php if (SHOW_TWI_ADMCTRL_LINK_PINTEREST !='') { ?><a class="list-group-item" href="<?php echo SHOW_TWI_ADMCTRL_LINK_PINTEREST; ?>"><img src="../../../../images/icons/pinterest_icon.png" width="40" height="39" alt="Pinterest"/></a> <?php } ?>
<?php } ?>
	</div>
<?php } } ?>

<?php
 /**
  * prepares and displays footer output
  *
  */
  if (CUSTOMERS_APPROVAL_AUTHORIZATION == 1 && CUSTOMERS_AUTHORIZATION_FOOTER_OFF == 'true' and ($_SESSION['customers_authorization'] != 0 or $_SESSION['customer_id'] == '')) {
    $flag_disable_footer = true;
  }
  require($template->get_template_dir('tpl_footer.php',DIR_WS_TEMPLATE, $current_page_base,'common'). '/tpl_footer.php');
?>

</div>
<!--bof- banner #6 display -->
<?php
  if (SHOW_BANNERS_GROUP_SET6 != '' && $banner = zen_banner_exists('dynamic', SHOW_BANNERS_GROUP_SET6)) {
    if ($banner->RecordCount() > 0) {
?>
<div id="bannerSix" class="banners"><?php echo zen_display_banner('static', $banner); ?></div>
<?php
    }
  }
?>
<!--eof- banner #6 display -->




 <?php
if  ($detect->isMobile() && !$detect->isTablet() || $_SESSION['layoutType'] == 'mobile' ) {
  echo '</div>';
} else if ( $detect->isTablet() || $_SESSION['layoutType'] == 'tablet' ){
  echo '</div>';
} else {
  //
}
?>


<?php if  ($detect->isMobile() && !$detect->isTablet() || $_SESSION['layoutType'] == 'mobile' ) {
  require($template->get_template_dir('tpl_modules_mobile_menu.php',DIR_WS_TEMPLATE, $current_page_base,'templates'). '/tpl_modules_mobile_menu.php');
} else if ( $detect->isTablet() || $_SESSION['layoutType'] == 'tablet' ){
  require($template->get_template_dir('tpl_modules_mobile_menu.php',DIR_WS_TEMPLATE, $current_page_base,'templates'). '/tpl_modules_mobile_menu.php');
} else if ( $_SESSION['layoutType'] == 'full' ) {
  // Show on desktop
} else {
  // Show nothing if not set
}
?>

<?php /* add any end-of-page code via an observer class */
  $zco_notifier->notify('NOTIFY_FOOTER_END', $current_page);
?>
</body>
