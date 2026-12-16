<?php // Base8_Obsidian for ZC-2.0.1
/*
 * Adds new function for Twitch Manual Restrict Categories (MRC) Display Banner
 * twi_update_MRC_categories_status.php
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */

// new function added to update the categories+mrc_status
  function zen_set_mrc_status($categories_id, $categories_mrc_status) {
    if ($categories_mrc_status != 0 && $categories_mrc_status != 1) return -1;
    global $db;
    $sql = "update " . TABLE_CATEGORIES;
    $sql .= ($categories_mrc_status == '1') ? " set categories_mrc_status = 1" : " set categories_mrc_status = 0";
    $sql .= ", last_modified = now()";
    $sql .= " where categories_id='" .  (int)$categories_id . "'";
    return $db->Execute($sql);
  }
// end of new function

?>