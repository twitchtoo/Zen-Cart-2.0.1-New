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

if (!defined('IS_ADMIN_FLAG')) {
  die('Illegal Access');
}
/**
 * Database name defines
 *
 */
  define('FILENAME_TESTIMONIALS_MANAGER', 'testimonials_manager');
  define('FILENAME_TESTIMONIALS_MANAGER_ALL', 'display_all_testimonials');
  define('FILENAME_TESTIMONIALS_ADD', 'testimonials_add');
  define('FILENAME_ACCOUNT_AVATAR', 'account_avatar');
  define('FILENAME_DEFINE_TESTIMONIALS_ADD', 'define_testimonials_add');
  
if (!defined('DB_PREFIX')) define('DB_PREFIX', '');
  define('TABLE_TESTIMONIALS_MANAGER', DB_PREFIX . 'testimonials_manager');

