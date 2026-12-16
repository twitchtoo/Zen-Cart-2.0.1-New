<?php
/**
 * Twitch Define Pages Nav
 * Trace - tpl_define_pages_nav.php
 * Base8_Obsidian for ZC-2.0.1
 */
?>
<?php /* Twitch Define Pages Nav for 1.56c */ 
// Add any links/switches or text/images you desire from sideboxes templates or as needed
// Be sure to match CSS styling in your template  stylesheet.css
?>
<div class="twi_DefinePagesLinks">
    <ul>
<?php /* // Twtich - unhide the links you would like to see
<?php if (DEFINE_SHIPPINGINFO_STATUS <= 1) { ?>
        <li><a href="<?php echo zen_href_link(FILENAME_SHIPPING); ?>"><?php echo BOX_INFORMATION_SHIPPING; ?></a></li>
<?php } ?>
<?php if (DEFINE_PRIVACY_STATUS <= 1) { ?>
        <li><a href="<?php echo zen_href_link(FILENAME_PRIVACY); ?>"><?php echo BOX_INFORMATION_PRIVACY; ?></a></li>
<?php } ?>
<?php if (DEFINE_CONDITIONS_STATUS <= 1) { ?>
        <li><a href="<?php echo zen_href_link(FILENAME_CONDITIONS); ?>"><?php echo BOX_INFORMATION_CONDITIONS; ?></a></li>
<?php } ?>
<?php if (!empty($external_bb_url) && !empty($external_bb_text)) { // forum/bb link ?>
        <li><a href="<?php echo external_bb_url; ?>" target="_blank"><?php echo external_bb_text; ?></a></li>
<?php } ?>
<?php if (DEFINE_SITE_MAP_STATUS <= 1) { ?>
        <li><a href="<?php echo zen_href_link(FILENAME_SITE_MAP); ?>"><?php echo BOX_INFORMATION_SITE_MAP; ?></a></li>
<?php } ?>
<?php if (defined('MODULE_ORDER_TOTAL_GV_STATUS') && MODULE_ORDER_TOTAL_GV_STATUS == 'true') { ?>
        <li><a href="<?php echo zen_href_link(FILENAME_GV_FAQ); ?>"><?php echo BOX_INFORMATION_GV; ?></a></li>
<?php } ?>
<?php if (DEFINE_DISCOUNT_COUPON_STATUS <= 1 && defined('MODULE_ORDER_TOTAL_COUPON_STATUS') && MODULE_ORDER_TOTAL_COUPON_STATUS == 'true') { ?>
        <li><a href="<?php echo zen_href_link(FILENAME_DISCOUNT_COUPON); ?>"><?php echo BOX_INFORMATION_DISCOUNT_COUPONS; ?></a></li>
<?php } ?>
<?php if (SHOW_NEWSLETTER_UNSUBSCRIBE_LINK == 'true') { ?>
        <li><a href="<?php echo zen_href_link(FILENAME_UNSUBSCRIBE); ?>"><?php echo BOX_INFORMATION_UNSUBSCRIBE; ?></a></li>
<?php } ?>
<?php */ ?>

<?php if (DEFINE_PAGE_2_STATUS <= 1) { ?>
        <li><a href="<?php echo zen_href_link(FILENAME_PAGE_2); ?>"><?php echo BOX_INFORMATION_PAGE_2; ?></a></li>
<?php } ?>
<?php if (DEFINE_PAGE_3_STATUS <= 1) { ?>
        <li><a href="<?php echo zen_href_link(FILENAME_PAGE_3); ?>"><?php echo BOX_INFORMATION_PAGE_3; ?></a></li>
<?php } ?>
<?php if (DEFINE_PAGE_4_STATUS <= 1) { ?>
        <li><a href="<?php echo zen_href_link(FILENAME_PAGE_4); ?>"><?php echo BOX_INFORMATION_PAGE_4; ?></a></li>
<?php } ?>

<?php /* ?>
<?php // Base8_Obsidian for ZC-2.0.1
if (BASE8_MASTER_SWI == 'ON') { // Twitch Add Extra Pages 
?>
<?php if (DEFINE_PAGE_10_STATUS <= '1') { ?>
            <li><?php echo '<a href="' . zen_href_link(FILENAME_PAGE_10) . '">' . BOX_INFORMATION_PAGE_10 . '</a>'; ?></li>
<?php } ?>
<?php if (DEFINE_PAGE_11_STATUS <= '1') { ?>
            <li><?php echo '<a href="' . zen_href_link(FILENAME_PAGE_11) . '">' . BOX_INFORMATION_PAGE_11 . '</a>'; ?></li>
<?php } ?>
<?php if (DEFINE_PAGE_12_STATUS <= '1') { ?>
            <li><?php echo '<a href="' . zen_href_link(FILENAME_PAGE_12) . '">' . BOX_INFORMATION_PAGE_12 . '</a>'; ?></li>
<?php } ?>
<?php if (DEFINE_PAGE_13_STATUS <= '1') { ?>
            <li><?php echo '<a href="' . zen_href_link(FILENAME_PAGE_13) . '">' . BOX_INFORMATION_PAGE_13 . '</a>'; ?></li>
<?php } ?>
<?php if (DEFINE_PAGE_14_STATUS <= '1') { ?>
            <li><?php echo '<a href="' . zen_href_link(FILENAME_PAGE_14) . '">' . BOX_INFORMATION_PAGE_14 . '</a>'; ?></li>
<?php } ?>
<?php if (DEFINE_PAGE_15_STATUS <= '1') { ?>
            <li><?php echo '<a href="' . zen_href_link(FILENAME_PAGE_15) . '">' . BOX_INFORMATION_PAGE_15 . '</a>'; ?></li>
<?php } } ?>

<?php */ ?>

    </ul>
</div>
<?php /* eof Twitch Define Pages Nav for 1.56c */ 
// Separation of the header and footer can be accomplished by splitting the code within this file using the same control switches used to get here - require once - found in tpl_header.php - tpl_footer.php
// If separation of the two files is needed make header and footer module files (not included with this module by default) or template files like this one.
?>
