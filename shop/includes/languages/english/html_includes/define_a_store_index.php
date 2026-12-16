<?php
/*
* Redoc Mobile Enhanced Index
* Base8_Obsidian for ZC-2.0.1
*  
* Copyright (C) 2022 Twitchtoo Media
*/

/* This page control the main entrance or gateway of your site - [root] index.php
 * BACKUP THIS FILE BEFORE MAKING ANY CHANGES - shop/includes/languages/english/html_includes/responsive_t_base6/define_a_store_index.php
 * <head> Content including site keywords, description and google analytics remains statically in the index.php 
 * --> This file is only for dynamic content updates <--
 * Please contact Twitchtoo Media for assistance editing this file.*/
?>

<?php /* Site owner editable content begins */ ?>

<!-- <div id="IMPORTANT_message">
<h2>IMPORTANT Update:</h2>
TwitchBase8_IMPORTANT_MESSAGE_HERE
</div> -->

<?php echo ($layoutType == 'desktop' ? '<div id="container"><div id="content">' : '<div id="containerMobi"><div id="contentMobi">'); ?>

<?php /* TwitchBase8_LOGO_LINK */ ?>
<?php if ($twi_rootindex_master != '0') { // link off in maintenance mode ?>
<a href="<?php echo HTTP_SERVER . DIR_WS_CATALOG; ?>"><?php echo ($layoutType == 'desktop' ? '<img id="logoIMG" src="logo.png" alt="store logo">' : '<img id="logoIMG" src="logo_mobile.png" alt="store logo">'); ?></a>
<?php } else { echo ($layoutType == 'desktop' ? '<img id="logoIMG" src="logo.png" alt="store logo">' : '<img id="logoIMG" src="logo_mobile.png" alt="store logo">'); } ?>

    <!-- Optional Header Text <?php // echo ($layoutType == 'desktop' ? '<div id="headerText">' : '<div id="headerTextMobi">'); ?></div> --> <!-- headerText -->


<div id='BuildBlock' style='margin:auto;background-color:white; color:black;border:3px;corder-color:red;width:90%;'>

    <span class="servicesLINK">Twitch Base 8 Obsidian for Zen Cart 2.0.1</span>
    <br>
<!--    <strong>2026 Build Details:</strong><br><br>

    - 150+ Modules pre-installed...<br>
    - Multi Site, Bridge Matrix<br>
    - Inventory Manager<br>
    - Testimonials Manager<br>
    - Products Pick List<br>
    - Master ON/OFF switch for each module/setting<br>
    - Twitch wsPRO with guest/retail/wholesale/VIP customer groups<br>
    - 10+ product/attribute pricing tiers<br>
    - Admin default settings display, developer notes/tracers<br>
    - Complete website training/operation manual<br>
    - PHP 8.2 Compliant<br><a href="https://www.php.net/supported-versions.php" target="_blank">~ See Current PHP Support Schedule ~</a><br>
    - No known errors or conflicts<br>
    <br>
-->
 </div>
    <br>

 
<div class="DirectionText">~</div><br/>

You are welcome to show your gratitude with a donation <a href='https://twitchtoo.com/' style='font-weight:bold;color:#0F52BA;'>click here</a>.
<br><br>
If you need assistance with the auto installer, new site setup or would like a demonstration of the features of Twitch Base 8 please review <a href='https://twitchtoo.com/rOne/services_web.php' style='font-weight:bold;color:#0F52BA;'>Twitch Web Services</a> and then <a style='font-weight:bold;color:#0F52BA;' href='mailto:twitchtoo@gmail.com' title='Email'>Email Twitch</a> for more information.

<br><br>
    <div id="blockOne">
    <?php /* TwitchBase8_LINK_PHONE */ ?>
    <?php echo ($layoutType == 'desktop' ? '<div id="PhoneNumberText">' : '<div id="PhoneNumberText_Mobi">'); ?><a href="tel: 1-TwitchBase8_LINK_PHONE">1-TwitchBase8_LINK_PHONE</a></div>

    <?php /* TwitchBase8_LINK */ ?>
    <?php echo ($layoutType == 'desktop' ? '<div id="idxMessage_Text">' : '<div id="idxMessage_Text_Mobi">'); ?>TwitchBase8_BUSINESS_MESSAGE_HERE</div>

    <?php /* TwitchBase8_INDEX_NAV_LINKS */ ?>
    <?php if ($twi_rootindex_master != '0') { ?>
    <?php echo ($layoutType == 'desktop' ? '<div id="indexNavBar"><div class="indexNavLinks">' : '<div id="indexNavBar_Mobi"><div class="indexNavLinks_Mobi">'); ?><a href="<?php echo HTTP_SERVER . DIR_WS_CATALOG; ?>" border="0">Shop Now</a></div></div>
    <?php } ?>
    </div> <!-- blockOne -->

<br />

    <div id="blockTwo">
    <?php /* TwitchBase8_SLOGAN */ ?>
    <?php if ($layoutType == 'desktop') { ?>
    <span class="index_subText"><strong>TwitchBase8_BUSINESS_SLOGAN_HERE</strong>
    <br /><br />
    TwitchBase8_BUSINESS_MESSAGE_HERE</span>
    <?php } else { ?>
    <span class="index_subTextMobi"><strong>TwitchBase8_BUSINESS_SLOGAN_HERE</strong>
    <br /><br />
    TwitchBase8_BUSINESS_MESSAGE_HERE</span>
    <?php } ?>
    </div> <!-- blockTwo -->

<br>
<div class="DirectionText">~</div>

<?php // Twitch Store Hours - Index
// if ($BASE8_MASTER_SWI == 'ON' && $SHOW_TWI_STORE_HOURS_FDOOR == 'Show' ) {
if ((($BASE8_MASTER_SWI ?? 'OFF') == 'ON') && (($SHOW_TWI_STORE_HOURS_FDOOR ?? 'Hide') == 'Show')) { ?>

<div id="the_store_hours" class="store_hours">
    <h3>Store Hours</h3>
    <?php if ($SHOW_TWI_STORE_HOURS_NOTES == 'Show' ) { if (!empty($STORE_HOURS_NOTE1)) { ?><span class="storeHours_TEXT1"><?php echo $STORE_HOURS_NOTE1; ?></span><br/><br/> <?php } } ?>
    <?php if ($SHOW_TWI_STORE_HOURS == 'Show' ) { ?>
    <?php
    if ($layoutType == 'mobile' ) { 
        $shMon = 'Mon';
        $shTue = 'Tue';
        $shWed = 'Wed';
        $shThu = 'Thu';
        $shFri = 'Fri';
        $shSat = 'Sat';
        $shSun = 'Sun';
    } else { // all other devices
        $shMon = 'Monday';
        $shTue = 'Tuesday';
        $shWed = 'Wednesday';
        $shThu = 'Thursday';
        $shFri = 'Friday';
        $shSat = 'Saturday';
        $shSun = 'Sunday';
    }

    // daily details
    $shMonText = $STORE_HOURS_D1DATA;
    $shTueText = $STORE_HOURS_D2DATA;
    $shWedText = $STORE_HOURS_D3DATA;
    $shThuText = $STORE_HOURS_D4DATA;
    $shFriText = $STORE_HOURS_D5DATA;
    $shSatText = $STORE_HOURS_D6DATA;
    $shSunText = $STORE_HOURS_D7DATA;
    ?>

    <div class="store_hours_box">
        <div class="sHours_MIDCol"><table class="store_hours">
        <tr><td class="LTclass"><?php echo $shMon; ?></td> <td>&nbsp;</td> <td><?php echo $shMonText ?></td></tr>
        <tr><td class="LTclass"><?php echo $shTue; ?></td> <td>&nbsp;</td> <td><?php echo $shTueText ?></td></tr>
        <tr><td class="LTclass"><?php echo $shWed; ?></td> <td>&nbsp;</td> <td><?php echo $shWedText ?></td></tr>
        <tr><td class="LTclass"><?php echo $shThu; ?></td> <td>&nbsp;</td> <td><?php echo $shThuText ?></td></tr>
        <tr><td class="LTclass"><?php echo $shFri; ?></td> <td>&nbsp;</td> <td><?php echo $shFriText ?></td></tr>
        <tr><td class="LTclass"><?php echo $shSat; ?></td> <td>&nbsp;</td> <td><?php echo $shSatText ?></td></tr>
        <tr><td class="LTclass"><?php echo $shSun; ?></td> <td>&nbsp;</td> <td><?php echo $shSunText ?></td></tr>
        </table></div>
    </div>
<?php } ?>

    <?php if ($SHOW_TWI_STORE_HOURS_NOTES == 'Show' ) { if (!empty($STORE_HOURS_NOTE2)) { ?><br/><span class="storeHours_TEXT2"><?php echo $STORE_HOURS_NOTE2; ?></span><br/> <?php } } ?>

</div> <!-- the_store_hours -->
<?php } ?>


</div> <!-- eof content -->
</div> <!-- eof container -->


<!-- <div id="paymentAccepted"><img src="/payments.png" alt="Accepted Payments" class="paymentsIMG"><br /><small>Payments Accepted - PayPal, VISA, MasterCard, Amex, Discover, E-Transfer, Cash</small></div>-->


<?php /* Site owner editable content ends */ ?>