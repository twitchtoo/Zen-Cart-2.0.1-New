<?php
/**
 * Header code file for the Account Newsletters page - To change customers Newsletter options
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2020 Jul 10 Modified in v1.5.8-alpha $
 * Base8_Obsidian for ZC-2.0.1
 */
// This should be first line of the script:
$zco_notifier->notify('NOTIFY_HEADER_START_ACCOUNT_NEWSLETTERS');

if (!zen_is_logged_in()) {
  $_SESSION['navigation']->set_snapshot();
  zen_redirect(zen_href_link(FILENAME_LOGIN, '', 'SSL'));
}

require(DIR_WS_MODULES . zen_get_module_directory('require_languages.php'));

$newsletter_query = "SELECT customers_newsletter
                     FROM   " . TABLE_CUSTOMERS . "
                     WHERE  customers_id = :customersID";

$newsletter_query = $db->bindVars($newsletter_query, ':customersID',$_SESSION['customer_id'], 'integer');
$newsletter = $db->Execute($newsletter_query);

if (isset($_POST['action']) && ($_POST['action'] == 'process')) {
  if (isset($_POST['newsletter_general']) && is_numeric($_POST['newsletter_general'])) {
    $newsletter_general = zen_db_prepare_input($_POST['newsletter_general']);
  } else {
    $newsletter_general = '0';
  }

  if ($newsletter_general != $newsletter->fields['customers_newsletter']) {
    $newsletter_general = (($newsletter->fields['customers_newsletter'] == '1') ? '0' : '1');

    $sql = "UPDATE " . TABLE_CUSTOMERS . "
            SET    customers_newsletter = :customersNewsletter
            WHERE  customers_id = :customersID";

    $sql = $db->bindVars($sql, ':customersID',$_SESSION['customer_id'], 'integer');
    $sql = $db->bindVars($sql, ':customersNewsletter',$newsletter_general, 'integer');
    $db->Execute($sql);
  }
// Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON' && SHOW_TWITCH_CASL == 'Compliant') {
// bof Twitch CASL - load cust_id from casl if exists
    $casl_query = "SELECT cust_casl_id
                   FROM   " . TABLE_CUST_CASL . "
                   WHERE  cust_casl_id = '" . (int)$_SESSION['customer_id'] . "' ";
    $casl_check = $db->Execute($casl_query);
    //print_r ($casl_check);  // Twitch Test Output

// Condition  - No cust_casl_id found
  if ($casl_check->fields['cust_casl_id'] == '' ) { // casl_check returns empty
	
    if ($newsletter_general == '1') { 
        // Condition  - No cust_casl_id found - newsletter box checked
        $sql = "insert into " . TABLE_CUST_CASL . "
               (cust_casl_id, date_checked, casl_purpose, ip_address)
        values ('" . (int)$_SESSION['customer_id'] . "', now(), 'User Selected (NF) - Yes I would like to receive email notifications from ". STORE_NAME."', '". $_SERVER['REMOTE_ADDR'] . "')";
        $db->Execute($sql);
	} else {
        // Condition  - No cust_casl_id found - newsletter box not checked
        $sql = "insert into " . TABLE_CUST_CASL . "
               (cust_casl_id, date_checked, casl_purpose, ip_address)
        values ('" . (int)$_SESSION['customer_id'] . "', now(), '" . 'User Selected (NF) - Not Checked' . "', '". $_SERVER['REMOTE_ADDR'] . "')";
        $db->Execute($sql);
	}

} else { // casl_check returns empty

// Condition  - cust_casl_id found
    if ($newsletter_general == '1') { 
        // Condition  - cust_casl_id found - newsletter box checked
        $sql = "update " . TABLE_CUST_CASL . "
                set date_checked = now(), casl_purpose = 'User Selected - Yes I would like to receive email notifications from ". STORE_NAME."', ip_address = '". $_SERVER['REMOTE_ADDR'] . "'
                where cust_casl_id = '" . (int)$_SESSION['customer_id'] . "' ";
        $db->Execute($sql);
	} else {
        // Condition  - cust_casl_id found - newsletter box not checked
        $sql = "update " . TABLE_CUST_CASL . "
                set date_checked = now(), casl_purpose = '" . 'User Selected - Not Checked' . "', ip_address = '". $_SERVER['REMOTE_ADDR'] . "'
                where cust_casl_id = '" . (int)$_SESSION['customer_id'] . "' ";
        $db->Execute($sql);
	}
} // end casl_check filter
// eof Twitch CASL
}

  $zco_notifier->notify('NOTIFY_HEADER_ACCOUNT_NEWSLETTER_UPDATED', $newsletter_general);

  $messageStack->add_session('newsletter', SUCCESS_NEWSLETTER_UPDATED, 'success');

  zen_redirect(zen_href_link(FILENAME_ACCOUNT_NEWSLETTERS, '', 'SSL'));
}

$breadcrumb->add(NAVBAR_TITLE_1, zen_href_link(FILENAME_ACCOUNT, '', 'SSL'));
$breadcrumb->add(NAVBAR_TITLE_2);

// This should be last line of the script:
$zco_notifier->notify('NOTIFY_HEADER_END_ACCOUNT_NEWSLETTERS');

