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
 * Raven kicks - This has 3.0 top code check if it works properly, previous version 2.52 handled this differently
 */

// Raven check if installed/disabled
global $db;

$my_plugin_key = 'TestimonialManager'; 

// Fetch the status from the control table
$check_query = $db->Execute("SELECT status FROM " . TABLE_PLUGIN_CONTROL . " WHERE unique_key = '" . zen_db_input($my_plugin_key) . "' LIMIT 1");

// EXPLANATION OF LOGIC:
// 1. $check_query->EOF: If true, the plugin is NOT installed (Record missing). RETURN.
// 2. (int)$check_query->fields['status'] !== 1: If true, the plugin is NOT status 1 (i.e., it is 2, 0, or anything else). RETURN.
if ($check_query->EOF || (int)$check_query->fields['status'] !== 1) {
    return;
}
// If it reaches here, the plugin is definitely installed AND status is 1.



// Raven - define the table constant if it hasn't been defined yet
if (!defined('TABLE_TESTIMONIALS_MANAGER')) {
    define('TABLE_TESTIMONIALS_MANAGER', DB_PREFIX . 'testimonials_manager');
}
// Do the same for the plugin control table if that is also causing errors
if (!defined('TABLE_PLUGIN_CONTROL')) {
    define('TABLE_PLUGIN_CONTROL', DB_PREFIX . 'plugin_control');
}


// to disable this module for everyone, uncomment the following "return" statement so the rest of this file is ignored
// return;

 $tm_plugin = $db->Execute("SELECT status FROM " . TABLE_PLUGIN_CONTROL . " WHERE unique_key = 'TestimonialManager'");


// Raven added check to ensure fields property exists before accessing status
if ($tm_plugin->RecordCount() > 0 && $tm_plugin->fields['status'] == 2) return;



$maxRows = 15;

defined('TEXT_TM_STATUS_0') || define('TEXT_TM_STATUS_0', 'Pending Review');
defined('TEXT_TM_STATUS_1') || define('TEXT_TM_STATUS_1', 'Approved');
defined('TEXT_TM_STATUS_2') || define('TEXT_TM_STATUS_2', 'Banned - Not allowed to create');

    $sql = "SELECT * FROM " . TABLE_TESTIMONIALS_MANAGER . " ORDER BY date_added DESC";
    $testimonials = $db->Execute($sql, (int)$maxRows, true, 1800);

    $totalTM = $db->Execute("select count(*) as count from " . TABLE_TESTIMONIALS_MANAGER . "");
?>
                    
<div class="panel panel-default reportBox">
    <div class="panel-heading header"><?php echo BOX_CONFIGURATION_TESTIMONIALS_MANAGER . '&nbsp;&nbsp;' . $totalTM->fields['count'] . '&nbsp;&nbsp;' . '<a href="' . zen_href_link(FILENAME_TESTIMONIALS_MANAGER) . '">' . BOX_CONFIGURATION_TESTIMONIALS_MANAGER; ?></a></div>
    <table class="table table-striped table-condensed">
    <?php
        foreach ($testimonials as $TMcustomer) {
          ?>
        <tr>
          <td class="dataTableContent">
            <span ><?php echo $TMcustomer['testimonials_name']; ?></span> 
          </td>
          <td class="dataTableContent">
            <span ><?php echo zen_image(DIR_WS_TEMPLATE_IMAGES . 'stars_' . $TMcustomer['tm_rating'] . '.gif'); ?></span> 
            
          </td>  
          <td class="dataTableContent">
                    <?php
   if (zen_not_null($TMcustomer['status'])) {
    switch ($TMcustomer['status']) {
      case '0': //Pending Review
      echo '<span title="' . TEXT_TM_STATUS_0 .'" >' . TEXT_TM_STATUS_0 . '</span>'; 
        break;
      case '1': //Approved
      echo '<span title="' . TEXT_TM_STATUS_1 .'" >' . TEXT_TM_STATUS_1 . '</span>'; 
        break;
      case '2':  // Banned - Not allowed to create
      echo '<span title="' . TEXT_TM_STATUS_2 .'" >' . TEXT_TM_STATUS_2 . '</span>'; 
        break;              
      }
    }
                    ?>
                    </td>
          <td class="text-right"><?php echo zen_date_short($TMcustomer['date_added']); ?></td>
        </tr>
    <?php
      }
    ?>
    </table>
</div>  
<!--  enable popovers-->
<script>
    jQuery(function () {
        jQuery('[data-toggle="popover"]').popover({html:true,sanitize: true})
    })
</script>


