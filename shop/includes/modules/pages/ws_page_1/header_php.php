<?php
/**
 * Base8_wsPRO for ZC-2.0.1
 *
 * @copyright Copyright 2022 Twitchtoo Media
 * Author: Twitch.
 */
 
// WS Page 1

require(DIR_WS_MODULES . zen_get_module_directory('require_languages.php'));

    // Bridge Matrix Rule Filter - prevent page load if tnt customer not permitted
    $tnt_acc = (isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : 0); // send actual customer_id to function
    $page_identity = FILENAME_WS_PAGE_1; // use actual page name to identify itself

    // check if bm trunk rule matches tnt_ws customer group scion name
    $tnt_check = match_to_bridge_tnt(get_tnt_member_id($tnt_acc));
    // get page identity rule
    $bridge_rule = match_to_bridge_rule($page_identity);

    // Twitch testing - on screen display for testing 
    // echo $page_identity .'<br/>';
    // echo 'tnt group scion name - '.$tnt_check.'<br/>';
    // echo 'bridge scion name - '.$bridge_rule;

    if ($tnt_check == $bridge_rule ) {
        // normal page load
        $breadcrumb->add(NAVBAR_TITLE);

        // include template specific file name defines
        $define_page = zen_get_file_directory(DIR_WS_LANGUAGES . $_SESSION['language'] . '/html_includes/', FILENAME_DEFINE_WS_PAGE_1, 'false');

    } else { // access denied redirect to index page

    // on screen display for testing (to prevent 'headers already sent' error when redirect is off)
    // echo '<br/> Bridge Matrix Rule Not Found';
    // zen_redirect(zen_href_link(FILENAME_PAGE_NOT_FOUND)); // alternate redirect
    // header('HTTP/1.1 404 Not Found'); may help with errors - Raven
    zen_redirect(zen_href_link(FILENAME_DEFAULT));
}

?>