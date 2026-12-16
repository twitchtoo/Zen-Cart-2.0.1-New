<?php
/**
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: Scott C Wilson 2021 Jan 13 Modified in v1.5.8-alpha $
 * Base8_Obsidian for ZC-2.0.1
 */

if (!zen_is_superuser() && !check_page(FILENAME_CUSTOMERS, '')) return;

// to disable this module for everyone, uncomment the following "return" statement so the rest of this file is ignored
// return;

$maxRows = 15;
// Base8_wsPRO for ZC-2.0.1
$sql = "SELECT c.customers_id as customers_id, c.tnt_ws, c.customers_firstname as customers_firstname,
                   c.customers_lastname as customers_lastname, c.customers_email_address as customers_email_address,
                   a.customers_info_date_account_created as customers_info_date_account_created, a.customers_info_id, c.tnt_ws_acc_request
            FROM " . TABLE_CUSTOMERS . " c
            LEFT JOIN " . TABLE_CUSTOMERS_INFO . " a ON c.customers_id = a.customers_info_id
            WHERE c.customers_id = a.customers_info_id
            ORDER BY a.customers_info_date_account_created DESC";
$customers = $db->Execute($sql, (int)$maxRows, true, 1800);

?>

<div class="panel panel-default reportBox">
    <div class="panel-heading header"><?php echo BOX_ENTRY_NEW_CUSTOMERS; ?> </div>
    <table class="table table-striped table-condensed">
    <?php
        foreach ($customers as $customer) {
          $customer['customers_firstname'] = zen_output_string_protected($customer['customers_firstname']);
          $customer['customers_lastname'] = zen_output_string_protected($customer['customers_lastname']);
          
// Base8_Obsidian for ZC-2.0.1
if (WS_PRO_MASTER_SWI == 'ON') {
          $acc_group_name = zen_get_tnt_group_name($customer['tnt_ws']);
if (SHOW_ADMIN_CUSTOMER_TNT_ACC_REQUEST == 'Show') {
          $tnt_acc_set = get_customer_tnt_ws_acc_request($customer['tnt_ws'], $customer['tnt_ws_acc_request']); // functional display
} } else { $acc_group_name = ''; $tnt_acc_set = ''; }
          ?>
        <tr>
          <td>
            <a href="<?php echo zen_href_link(FILENAME_CUSTOMERS, 'search=' . $customer['customers_email_address'] . '&origin=' . FILENAME_DEFAULT); ?>" class="contentlink">
                <?php echo $customer['customers_firstname'] . ' ' . $customer['customers_lastname']; 
                echo '&nbsp;'.$acc_group_name;
                if (SHOW_ADMIN_CUSTOMER_TNT_ACC_REQUEST == 'Show') {
                echo '&nbsp;'.$tnt_acc_set; }
                ?>
            </a>
          </td>
          <td class="text-right"><?php echo zen_date_short($customer['customers_info_date_account_created']); ?></td>
        </tr>
    <?php
      }
    ?>
    </table>
</div>
