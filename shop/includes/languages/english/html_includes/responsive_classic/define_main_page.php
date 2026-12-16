<?php
/**
 * Base8_wsPRO for ZC-2.0.1
 * Bridge Matrix Rule Filter - split cart define_main_page_ws using WS_PRO_SPLIT_STATUS
 * This page is intended to load only when following the Bridge Matrix Rule for WS_PRO_SPLIT_STATUS - Split (default => the_wholesale_group)
 * Admin can edit text below.
*/
?>
<?php
if (USE_DEVICE_SPECIFIC_INDEX == 'Show' ) {
    
if (!isset($_SESSION['layoutType'])) {
  $_SESSION['layoutType'] = 'legacy';
}

if ( $detect->isMobile() && !$detect->isTablet() || $_SESSION['layoutType'] == 'mobile' ) { ?>

<?php // Your Wholesale Split Text for Mobile Here ?>
<!-- <a href="http://www.zen-cart.com/book"><img src="includes/templates/responsive_classic/images/zencart-book-mobile.png" alt="get your manual today" title="Have you got yours yet? Join the 1000's of Zen Cart users that have bought the only comprehensive owners manual !" class="home-image" /></a> -->
<?php // Your Wholesale Split Text for Mobile Here ?>
  
<?php  } else if ( $detect->isTablet() || $_SESSION['layoutType'] == 'tablet' ){ ?>

<?php // Your Wholesale Split Text for Tablet Here ?>
<!-- <a href="http://www.zen-cart.com/book"><img src="includes/templates/responsive_classic/images/zencart-book.png" alt="get your manual today" title="Have you got yours yet? Join the 1000's of Zen Cart users that have bought the only comprehensive owners manual !" class="home-image" /></a> -->
<?php // Your Wholesale Split Text for Tablet Here ?>



<?php  } else if ( $_SESSION['layoutType'] == 'full' ) { ?>

<?php // Your Wholesale Split Text for Full Here ?>
<!-- <a href="http://www.zen-cart.com/book"><img src="includes/templates/responsive_classic/images/zencart-book.png" alt="get your manual today" title="Have you got yours yet? Join the 1000's of Zen Cart users that have bought the only comprehensive owners manual !" class="home-image" /></a> -->
<?php // Your Wholesale Split Text for Full Here ?>

<?php  } else { ?>

<?php // Your Wholesale Split Text for Desktop/Other Devices Here ?>
<div id="split_mainContent" class="text-center">
Wholesale Index S-Text
<!-- <a href="http://www.zen-cart.com/book"><img src="includes/templates/responsive_classic/images/zencart-book.png" alt="get your manual today" title="Have you got yours yet? Join the 1000's of Zen Cart users that have bought the only comprehensive owners manual !" class="home-image" /></a> -->
</div>
<?php // Your Wholesale Split Text for Desktop/Other Devices Here ?>

<?php  } 
} else { // default define_main_page index text ?>

<?php // Your Wholesale Split Text for All Desktops and Devices Here ?>
<div id="split_mainContent" class="text-center">
Twitch Define Loaded. - Index Text (default)<br>
<img class="text-canter" id="RavenWorksLogo" src="images/o_base8_obsidian_logo_full_26.png" alt="RavenWorks Logo">
<!-- <img class="text-canter" id="RavenWorksLogo" src="https://twitchtoo.com/images/twitch_raven_works_logo.png" alt="RavenWorks Logo"> -->
<p class="biggerText">The template package uses PHP Mobile Detect to serve up the optimized layout based on device.  
    If you are on a Desktop and want to view the Tablet layout <a class="red" href="index.php?main_page=index&amp;layoutType=tablet">use this link.</a>  
    If you want to view the Mobile layout <a class="red" href="index.php?main_page=index&amp;layoutType=mobile">use this link.</a>  
    To switch back to a Desktop <a class="red" href="index.php?main_page=index&amp;layoutType=default">use this link.</a></p>
    
<!-- <p>This content is located in the file at: <code> /languages/english/html_includes/YOUR_TEMPLATE/define_main_page.php</code></p>
<p>You can quickly edit this content via Admin->Tools->Define Pages Editor, and select define_main_page from the pulldown.</p>
<p><strong>NOTE: Always backup the files in<code> /languages/english/html_includes/your_template</code></strong></p>
-->
</div>
<?php // Your Wholesale Split Text for All Desktops and Devices Here ?>

<?php /* stock page
<p class="biggerText">The template package uses PHP Mobile Detect to serve up the optimized layout based on device.  
    If you are on a Desktop and want to view the Tablet layout <a class="red" href="index.php?main_page=index&amp;layoutType=tablet">use this link.</a>  
    If you want to view the Mobile layout <a class="red" href="index.php?main_page=index&amp;layoutType=mobile">use this link.</a>  
    To switch back to a Desktop <a class="red" href="index.php?main_page=index&amp;layoutType=default">use this link.</a></p>
<!--     
<p>This text is located in the file at: <code> /languages/english/html_includes/YOUR_TEMPLATE/define_main_page.php</code></p>
<p>You can quickly edit this content via Admin->Tools->Define Pages Editor, and select define_main_page from the pulldown.</p>
<p><strong>NOTE: Always backup the files in<code> /languages/english/html_includes/your_template</code></strong></p>
*/ ?>

<?php } ?>
