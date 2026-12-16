<?php
/**
 * Twitch Add Extra Pages
 *
 * Tracer: page_15 Page 15 tpl_page_15_default.php
 *
 * @copyright Copyright 2021 Twitchtoo Media
 * @version $Id: Author: Twitch.
 */
?>
<div class="centerColumn" id="extraPages_page_15">
<h1 id="extraPages_page_15_Heading"><?php echo HEADING_TITLE; ?></h1>

<?php if (DEFINE_PAGE_15_STATUS >= 1 and DEFINE_PAGE_15_STATUS <= 2) { ?>
<div id="extraPages_page_15_MainContent" class="content">
<?php
/**
 * load the html_define for the page_15 default
 */
  require($define_page);
?>
</div>
<?php } ?>

<div class="buttonRow notback"><?php echo zen_back_link() . zen_image_button(BUTTON_IMAGE_BACK, BUTTON_BACK_ALT) . '</a>'; ?></div>
</div>