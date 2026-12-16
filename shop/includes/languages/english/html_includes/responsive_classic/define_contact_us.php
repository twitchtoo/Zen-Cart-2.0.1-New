<?php // Base8_Obsidian for ZC-2.0.1
// Raven setup keys

if (BASE8_MASTER_SWI == 'ON') { ?> 
<div id="contact_usMainBlock">

<!-- <div id="store_hours_text">
    <br/><br/>
</div> -->
<br/>

<div id="theMapBlock">
<?php // Raven setup keys - alternate location for map hardcode
// embed Google Map
        if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_CONTACT_US_MAP == 'Admin' && CONTACT_US_MAP_EMBED != '') {
        // For automatic control - add embed code in Admin (may require SQL update to resolve admin html input filtering security)
            // echo CONTACT_US_MAP_EMBED;
        } else { // 'Code' is set and admin embed is empty
        // For manual control - add embed code here and unhide ?>

<iframe src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d2923.426239857726!2d-80.113915!3d42.884953!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sca!4v1770632633654!5m2!1sen!2sca" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        
        <?php } ?>
</div>
<br/>


<div id="contact_usStoreLogo">
<?php
if (BASE8_MASTER_SWI == 'ON' && SHOW_TWI_CONTACT_US_IMAGE != '' ) {
    if (SHOW_TWI_CONTACT_US_IMAGE_LINK != '#') {
        echo '<a href="'.SHOW_TWI_CONTACT_US_IMAGE_LINK.'" target="_self"><img src="'.SHOW_TWI_CONTACT_US_IMAGE.'" alt="Store Logo"/></a>';
        } else { // no link
        echo '<img src="'.SHOW_TWI_CONTACT_US_IMAGE.'" alt="Store Logo"/>';
        }
    } else {
    // hide image
} ?>
</div>
<br/>


<div id="contact_usStoreEmail">
    <strong>Send an email to Twitchtoo Media</strong>
    <br/>
    <a href="mailto:twitchtoo@gmail.com">twitchtoo@gmail.com</a>
</div>
<br/>

</div> <!-- eof contact_usMainBlock -->

<?php } else { // stock ?>

<p><strong>Contact Us Sample Text ...</strong></p>
<p>We haven't updated this custom text yet. Please use form below to let us know!</p>

<?php } ?>