<?php // Base8_Obsidian for ZC-2.0.1
/*
 * @copyright Copyright 2026 Twitchtoo Media
 * Author: Twitch.
 */

require('includes/application_top.php');

// bof Php Block - This is where the php work gets started
/* Add your php here */

/* Add your php here */
// eof Php Block

// bof HTML Block - This is where the HTML starts
?>
<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
<head>
    <?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>

<!-- Twitch inline CSS -->
<style>
#intro_image {width: 49%; margin: .5em; padding: .5em;}
#main_dash_bTools {width: 49%; margin: .5em; padding: .5em;}
#main_dash_bManuals {width: 49%; margin: .5em; padding: .5em;}
.titleTEXT {font-size: 1.3em; font-weight: bold; line-height: 1.5em;}
.subTEXT {font-size: 1.2em; font-weight: normal; line-height: 1.5em;}
</style>

</head>
<!-- header //-->
<?php require(DIR_WS_INCLUDES . 'header.php'); ?>
<!-- header_eof //-->
<!-- body //-->

<body onload="init()">
<?php /* Body Begins */ ?>
<a name="thetop"></a>

<div id="mainDashboardContainer" align="center" class="BlackRaven">

<h1 class="BlackRaven"><?php echo TITLE_TWITCH_DASHBOARD; ?></h1>
<div class="BlackRaven">Version <strong> <?php echo TWITCH_DASHBOARD_V; ?> </strong> </div>
<div id="intro_image">
<!-- <a href="https://twitchtoo.com/" target="_blank"><img src="https://twitchtoo.com/images/all_twitch_logo.png" alt="Twitchtoo Media Web Development Services"/></a> -->
<?php // Twitch - Redoc - Raven -x POL x- ?>
<a href="https://twitchtoo.com/" target="_blank"><img src="https://twitchtoo.com/images/twitch_raven_works_logo.png" alt="Twitchtoo Media Web Development Services"/></a>
</div> <!-- intro_image ends -->
<div id="theButtons">
<?php
// Display Custom Description
if (WS_PRO_ADMIN_TOOLS == 'Show') { echo '<a href="'.zen_href_link(FILENAME_SQLPATCH).'" class="btn btn-default" role="button">'.'Install SQL Patches'.'</a>&nbsp;'; }
// Twitch wsPRO Buttons
echo '<br/><br/><b>Twitch Wholesale PRO (wsPRO)</b><br/>';
echo '<a href="' . zen_href_link(FILENAME_WS_PRO, 'gID=' . '41') . '" class="btn btn-primary" role="button">wsPRO Master Switches</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_WS_PRO, 'gID=' . '42') . '" class="btn btn-primary" role="button">Admin Edit Products</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_BRIDGE_MANAGER).'" class="btn btn-primary" role="button">'.'Bridge Matrix</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_CATGROUPS).'" class="btn btn-primary" role="button">'.'Category Groups</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_TNT_GROUP_MANAGER).'" class="btn btn-primary" role="button">'.'WS/RT Group Manager'.'</a>&nbsp';
// Twitch wsPRO Buttons

echo '<br/>';

// Twitch Base 8 Buttons
echo '<br/><br/><b>Twitch Base8</b><br/>';
echo '<a href="' . zen_href_link(FILENAME_BASE8_CONFIGURATION, 'gID=' . '50').'" class="btn btn-primary" role="button">Base 8 Manager</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_BASE8_CONFIGURATION, 'gID=' . '52').'" class="btn btn-primary" role="button">My Shop</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_BASE8_CONFIGURATION, 'gID=' . '8').'" class="btn btn-primary" role="button">'.'Product Listing</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_BASE8_CONFIGURATION, 'gID=' . '19').'" class="btn btn-primary" role="button">'.'Layout Settings</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_BASE8_CONFIGURATION, 'gID=' . '54').'" class="btn btn-primary" role="button">'.'Product Groups'.'</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_BASE8_OTHER_MODULES, 'gID=' . '58').'" class="btn btn-primary" role="button">'.'Other Modules'.'</a>&nbsp;';
// Twitch Base 8 Buttons

echo '<br/>';

// Other Buttons
echo '<br/><br/><b>Other Buttons</b><br/>';
echo '<a href="' . zen_href_link(FILENAME_BANNER_MANAGER) . '" class="btn btn-primary" role="button">Banner Manager</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_CATEGORY_PRODUCT_LISTING) . '" class="btn btn-primary" role="button">Categories</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_CUSTOMERS) . '" class="btn btn-primary" role="button">Customers</a>&nbsp;'; 

// Raven not ins talled in Base 8 yet echo '<a href="'.zen_href_link(FILENAME_EMAIL_HISTORY).'" class="btn btn-primary" role="button">Email Archive Manager</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_PLUGIN_MANAGER).'" class="btn btn-primary" role="button">'.'Plugin Manager'.'</a>&nbsp;';
echo '<a href="' . zen_href_link(FILENAME_INVENTORY_MANAGER_REPORT).'" class="btn btn-primary" role="button">'.'Inventory Manager'.'</a>&nbsp;';

echo '<br/>'; 
?>
</div> <br/><br/>


    <div id="main_dash_bManuals">
        <span class="titleTEXT">Training Manuals</span><br/>
        <br><br>

        <span class="subTEXT">- Zen Cart 2.01 with Base 8 [Obsidian]</span><br/>
        &nbsp;&nbsp;
        <!-- <a href="https://twitchtoo.com/twitch_manuals/Customize_Your_eCommerce_StorePDF.zip" >--> <img src="https://twitchtoo.com/twitch_manuals/base8_manual_basic.png" alt="Twitch Base 8 Manual - Basic - PDF"/>
        <!-- </a> -->




        <br><br>
        <br><br>
        <br><br>
        <?php echo '------------------------- Available Soon -------------------------'; ?>
        <br/><br/>
        <br/><br/>

        <span class="subTEXT">- Base 8 [Obsidian] with wsPRO </span><br/>
        <!-- <a href="" > --> <img src="https://twitchtoo.com/twitch_manuals/base8_wspro_manual_basic.png" alt="Twitch Base 8 with wsPRO Manual - Basic - PDF"/> <!-- </a> -->


        <br><br>
        <br><br>
        <br><br>
        <?php echo '------------------------- Available Soon -------------------------'; ?>
        <br><br>
        <br><br>
        
        <span class="subTEXT">- Base 8 [Obsidian] with wsPRO - Advanced </span><br/>
        <!-- <a href="" > --><img src="https://twitchtoo.com/twitch_manuals/base8_wspro_manual_advanced.png" alt="Twitch Base 8 with wsPRO Manual - Advanced - PDF"/> <!-- </a> -->

        <br><br>
        <br><br>
        <br><br>
        <?php echo '------------------------- Available Soon -------------------------'; ?>
        <br><br>
        <br><br>

    </div>



<div id="main_dash_bTools">
<span class="titleTEXT">Useful Tools [3rd Party]</span><br/>

None Found.
<!-- See hosting cPanel for stats 
<a href="https://analytics.google.com/analytics/web/" target="_blank" ><img src="http://twitchtoo.com/images/googleAnalyticsLogo.png" width="199" height="150" alt="Google Analytics"/></a>
 -->
 
<br><br>
<br/><br/>

</div>


</div> <!-- mainDashboardContainer ends -->

<div class="twi_top"> <a href="#thetop">back to top</a> </div>
<?php /* Body Ends */ ?>

<?php
// Load common page structure
    require(DIR_WS_INCLUDES . 'footer.php'); ?>
</body>
</html>

<?php 
// Load common page structure
    require(DIR_WS_INCLUDES . 'application_bottom.php'); ?>
