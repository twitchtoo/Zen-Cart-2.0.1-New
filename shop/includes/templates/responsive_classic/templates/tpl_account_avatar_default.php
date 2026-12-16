<?php
/**
 * @copyright Copyright 2018 davewest
 * Testimonials Manager
 *
 * @package Template System
 * @copyright 2007 Clyde Jones
 * @copyright Copyright 2003-2018 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: Testimonials Manager v3.0.1 Twitch 2026 $
 * Base8_Obsidian for ZC-2.0.1
 */
?>
<?php // Testimonials Manager 
if (BASE8_MASTER_SWI == 'ON') { 
    if ($tmStatus == 'on') { 
        if (ALLOW_EDIT_AVATAR == 'Show') { // Edit Avatar ?>

<!--<div class="centerColumn" id="createAcctSuccess">
<h1 id="createAcctSuccessHeading"><?php // echo HEADING_TITLE; ?></h1>-->

<div class="centerColumn" id="accountAuctions">

<h1 id="accountAuctionsHeading"><?php echo HEADING_TITLE; ?></h1>  
<br>

<?php echo zen_draw_form('new_testimonial', zen_href_link(FILENAME_ACCOUNT_AVATAR, 'action=send', $request_type),'post','enctype="multipart/form-data" '); ?>


<div><?php echo AVATAR_INSTRUCTION; ?></div>
<fieldset class="centerBoxContentsLinks" style="width:250px;margin:1em auto;">  
<?php echo 'Hi <strong>'.$account->fields['customers_firstname'].'</strong><br><br>'; ?>
<div class="center"><h3><?php echo AVATAR_CURRENT; ?></h3>
<br>
<img src="<?php echo DIR_WS_IMAGES . $tm_avatar; ?>" alt="Me" class="rounded" /></div>
</fieldset>

<br><br>

<?php 
if (SHOW_AVATAR_IMG == 'Show') {
if (ALLOW_EDIT_AVATAR == 'Show') {
// Raven - future development - avatarList goes here 
echo $at_avatars;
?>

<?php } } ?>

<fieldset class="centerBoxContentsLinks" style="max-height:650px;margin:1em;">  
<?php if ($messageStack->size('new_avatar') > 0) echo $messageStack->output('new_avatar'); ?>
<br>
<div class="center"><h2><?php echo AVATAR_HELP; ?></h2></div>
<br>
<div class="box" id="clear-box">
<input type="file" name="file" id="inp_file" class="upfile upfile-1" />
<label for="inp_file"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 20 17"><path d="M10 0l-5.2 4.9h3.3v5.1h3.8v-5.1h3.3l-5.2-4.9zm9.3 11.5l-3.2-2.1h-2l3.4 2.6h-3.5c-.1 0-.2.1-.2.1l-.8 2.3h-6l-.8-2.2c-.1-.1-.1-.2-.2-.2h-3.6l3.4-2.6h-2l-3.2 2.1c-.4.3-.7 1-.6 1.5l.6 3.1c.1.5.7.9 1.2.9h16.3c.6 0 1.1-.4 1.3-.9l.6-3.1c.1-.5-.2-1.2-.7-1.5z"/></svg> <span class="btn-file"><?php echo AVATAR_IMAGE; ?></span></label>
 <br />
<div class="box-preview">
<img class="north" id="upload-Preview" />
    
  <input id="inp_img" name="tm_img" type="hidden" value="">
 </div>
</div>
<br>
<div class="buttonRow center">
<?php echo zen_image_button(BUTTON_IMAGE_DELETE, BUTTON_DELETE_ALT, ' id="file-reset" '); ?> 
<br/><br/>
<?php echo zen_image_submit(BUTTON_IMAGE_SUBMIT, BUTTON_SUBMIT_ALT); ?></div> 
<script>
 
  function fileChange(e) { 
     document.getElementById('inp_img').value = '';
     
     var file = e.target.files[0];
 
     if (file.type == "image/jpeg" || file.type == "image/png") {
 
        var reader = new FileReader();  
        reader.onload = function(readerEvent) {
   
           var image = new Image();
           image.onload = function(imageEvent) {    
              var max_size = 60;
              var w = image.width;
              var h = image.height;
             
              if (w > h) {  if (w > max_size) { h*=max_size/w; w=max_size; }
              } else     {  if (h > max_size) { w*=max_size/h; h=max_size; } }
             
              var canvas = document.createElement('canvas');
              canvas.width = w;
              canvas.height = h;
              canvas.getContext('2d').drawImage(image, 0, 0, w, h);
                 
              if (file.type == "image/jpeg") {
                 var dataURL = canvas.toDataURL("image/jpeg", 1.0);
              } else {
                 var dataURL = canvas.toDataURL("image/png");   
              }
              document.getElementById('inp_img').value = dataURL;   
              document.getElementById("upload-Preview").src = canvas.toDataURL();
           }
           image.src = readerEvent.target.result;
        }
        reader.readAsDataURL(file);
     } else {
        document.getElementById('inp_file').value = ''; 
        alert('Please only select images in JPG- or PNG-format.');  
     }
  }
 
  document.getElementById('inp_file').addEventListener('change', fileChange, false);    
  
 $('#file-reset').on('click', function(e){
   var $el = $('#clear-box');
   document.getElementById("upload-Preview").src = '';
   $el.wrap('<form>').closest('form').get(0).reset();
   $el.unwrap();
});
        
</script>
<br>
</fieldset>


<br class="clearBoth" />
<div class="buttonRow notback"><?php echo '<a href="' . zen_href_link(FILENAME_ACCOUNT, '', $request_type) . '">' . zen_image_button(BUTTON_IMAGE_BACK, BUTTON_BACK_ALT) . '</a>'; ?></div>
</div>

<?php 
} else { echo '<br>.page not availible.'; // no 'Show' 
}
} else { // eof plugin not installed
echo '<br> Testimonial Manager plugin disabled or not installed.'; 
} 
} else { // stock - no previous display
echo '<br> This feature has been disabled.'; // Raven setup keys - this could be the location of another account related feature within the stock site (future)
}

?>
