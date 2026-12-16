<?php
/**
 * Twitch Add Extra Pages
 *
 * Tracer: page_11 Page 11 tpl_page_11_default.php
 *
 * @copyright Copyright 2021 Twitchtoo Media
 * @version $Id: Author: Twitch.
 */
?>
<div class="centerColumn" id="extraPages_page_11">
<h1 id="extraPages_page_11_Heading"><?php echo HEADING_TITLE; ?></h1>

<?php if (DEFINE_PAGE_11_STATUS >= 1 and DEFINE_PAGE_11_STATUS <= 2) { ?>
<div id="extraPages_page_11_MainContent" class="content">
<?php
/**
 * load the html_define for the page_11 default
 */
  require($define_page);
?>
</div>
<?php } ?>

<div class="buttonRow notback"><?php echo zen_back_link() . zen_image_button(BUTTON_IMAGE_BACK, BUTTON_BACK_ALT) . '</a>'; ?></div>
</div>