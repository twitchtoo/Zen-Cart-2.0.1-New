<?php
/**
 * Twitch Add Extra Pages
 *
 * Tracer: page_14 Page 14
 *
 * @copyright Copyright 2021 Twitchtoo Media
 * @version $Id: Author: Twitch.
 */

require(DIR_WS_MODULES . zen_get_module_directory('require_languages.php'));
$breadcrumb->add(NAVBAR_TITLE);

// include template specific file name defines
$define_page = zen_get_file_directory(DIR_WS_LANGUAGES . $_SESSION['language'] . '/html_includes/', FILENAME_DEFINE_PAGE_14, 'false');
?>