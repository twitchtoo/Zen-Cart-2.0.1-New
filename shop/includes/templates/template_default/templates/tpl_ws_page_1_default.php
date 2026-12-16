<?php
/**
 * Base8_wsPRO for ZC-2.0.1
 *
 * @copyright Copyright 2022 Twitchtoo Media
 * Author: Twitch.
 */

// tpl_ws_page_1_default.php
?>
<div class="centerColumn" id="wspageOne">
<h1 id="wspageOneHeading"><?php echo HEADING_TITLE; ?></h1>

<?php if (DEFINE_WS_PAGE_1_STATUS >= 1 and DEFINE_WS_PAGE_1_STATUS <= 2) { ?>
<div id="wspageOneMainContent" class="content">
<?php
/**
 * load the html_define for the ws_page_1 default
 */
  require($define_page);
?>
</div>
<?php } ?>

<div class="buttonRow notback"><?php echo zen_back_link() . zen_image_button(BUTTON_IMAGE_BACK, BUTTON_BACK_ALT) . '</a>'; ?></div>
</div>