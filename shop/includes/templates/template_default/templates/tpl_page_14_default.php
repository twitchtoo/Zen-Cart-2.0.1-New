<?php
/**
 * Twitch Add Extra Pages
 *
 * Tracer: page_14 Page 14 tpl_page_14_default.php
 *
 * @copyright Copyright 2021 Twitchtoo Media
 * @version $Id: Author: Twitch.
 */
?>
<div class="centerColumn" id="extraPages_page_14">
<h1 id="extraPages_page_14_Heading"><?php echo HEADING_TITLE; ?></h1>

<?php if (DEFINE_PAGE_14_STATUS >= 1 and DEFINE_PAGE_14_STATUS <= 2) { ?>
<div id="extraPages_page_14_MainContent" class="content">
<?php
/**
 * load the html_define for the page_14 default
 */
  require($define_page);
?>
</div>
<?php } ?>

<div class="buttonRow notback"><?php echo zen_back_link() . zen_image_button(BUTTON_IMAGE_BACK, BUTTON_BACK_ALT) . '</a>'; ?></div>
</div>