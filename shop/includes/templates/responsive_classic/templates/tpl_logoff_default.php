<?php
/**
 * Page Template
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2020 Jul 10 Modified in v1.5.8-alpha $
 * Base8_Obsidian for ZC-2.0.1
 */
?>
<div class="centerColumn" id="logoffDefault">

<h1 id="logoffDefaultHeading"><?php echo HEADING_TITLE; ?></h1>
<br><br>
<div id="logoffDefaultMainContent" class="content"><?php echo TEXT_MAIN; ?></div>


<br/>
<div id="logoff_StoreLogo">
<?php
if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_LOG_OFF_IMAGE != '' ) {
    if (SHOW_TWI_LOG_OFF_IMAGE_LINK != '#') {
        echo '<a href="'.SHOW_TWI_LOG_OFF_IMAGE_LINK.'" target="_self"><img src="'.SHOW_TWI_LOG_OFF_IMAGE.'" alt="Store Logo"/></a>';
        } else { // no link
        echo '<img src="'.SHOW_TWI_LOG_OFF_IMAGE.'" alt="Store Logo"/>';
        }
    } else {
    // hide image
} ?>
</div>
<br/>


</div>