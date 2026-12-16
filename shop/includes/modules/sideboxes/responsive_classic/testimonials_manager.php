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
?>

<?php
// test if box should display
// Twitch fix - the plugin manager does not have a standardized integration with the rest of the code when the plugin is uninstalled this module continues to run
if (defined('MAX_DISPLAY_TESTIMONIALS_MANAGER_TITLES')) { // resolve missing define when module uninstalled
$show_testimonials_manager = true; } else { $show_testimonials_manager = false; }

if ($show_testimonials_manager == true) {
$page_query = $db->Execute("select testimonials_id, tm_rating, testimonials_image, testimonials_title, testimonials_html_text, date_added  from " . TABLE_TESTIMONIALS_MANAGER . " where status = 1  and tm_make_public = 'yes' and language_id = " . (int)$_SESSION['languages_id'] . " order by rand(), testimonials_title limit " . MAX_DISPLAY_TESTIMONIALS_MANAGER_TITLES ."");
if ($page_query->RecordCount()>0) {
      $title =  BOX_HEADING_TESTIMONIALS_MANAGER;
      $box_id =  'testimonialsmanager';
      $rows = 0;
      while (!$page_query->EOF) {
        $rows++;
        $page_query_list[$rows]['id'] = $page_query->fields['testimonials_id'];
        $page_query_list[$rows]['name']  = $page_query->fields['testimonials_title'];
        $page_query_list[$rows]['story']  = zen_clean_html($page_query->fields['testimonials_html_text']);
	$page_query_list[$rows]['image'] = $page_query->fields['testimonials_image'];	
	$page_query_list[$rows]['rating'] = $page_query->fields['tm_rating'];	

        $page_query->MoveNext();
      }
      $left_corner = false;
      $right_corner = false;
      $right_arrow = false;
      $title_link = false;
      require($template->get_template_dir('tpl_testimonials_manager.php',DIR_WS_TEMPLATE, $current_page_base,'sideboxes'). '/tpl_testimonials_manager.php');
      require($template->get_template_dir($column_box_default, DIR_WS_TEMPLATE, $current_page_base,'common') . '/' . $column_box_default);
    }
}
//EOF	
