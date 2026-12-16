<?php
/* 
* A Blank Report for Testing 
* Base8_Obsidian for ZC-2.0.1
* Use the space below to drop in code and test with a live report menu item
*/

// We shall load the heading to show the menu item does work.
require('includes/application_top.php');
require(DIR_WS_CLASSES . 'currencies.php');
?>

<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
    <head>
    <?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
    <style>
        .fw-bold { font-weight: bold; }
        .mt-3 { margin-top: 1rem; }
        .ml-3 { margin-left: 1rem; }
        @media print {
            body > div:first-child, .headerBar, #footer { display: none; }
        }
    </style>
<meta http-equiv="Content-Type" content="text/html; charset=<?php echo CHARSET; ?>">
<title><?php echo TITLE; ?></title>
<link rel="stylesheet" type="text/css" href="includes/stylesheet.css">

<script type="text/javascript" src="includes/menu.js"></script>
<script type="text/javascript" src="includes/general.js"></script>
<script type="text/javascript">
  function init()
  {
    cssjsmenu('navbar');
    if (document.getElementById)
    {
      var kill = document.getElementById('hoverJS');
      kill.disabled = true;
    }
  }
</script>
    </head>
    <body onload="init()">
<a name="thetop"></a>
        <!-- header //-->
        <?php require(DIR_WS_INCLUDES . 'header.php'); ?>
        <!-- header_eof //-->
        <div class="twi_alert noprint"> <a href="#thebottom">scroll to bottom</a> </div>
        <!-- add page reset button -->
        <?php echo '<br/><br/><div style="display: block; margin: 0 auto; text-align: center;">
        <a href="' . zen_href_link(FILENAME_A_BLANK_REPORT).'" class="btn btn-primary center noprint" role="button">'.'Reset Report'.'</a>&nbsp;</div>'; ?>
        <!-- body //-->

<!-- a_blank page title -->
<?php echo '<span class="">'.PAGE_TITLE_A_BLANK_REPORT.'</span><br/>'; ?>

<!-- set defines -->
<?php define ('ADD_ORPHANED_DEFINITIONS_HERE', 'orphan text'); ?>
<?php define ('THE_HEADING_TITLE', 'Your HEADING_TITLE Here'); ?>

<!-- set title -->
<?php echo '<span class="BlackRaven">'.THE_HEADING_TITLE.'</span><br/>'; ?>

<!-- paste after this line -->












<!-- paste before this line -->
        <!-- body_text_eof //-->

            
<div class="twi_alert"> <a href="#thetop">back to top</a> </div>
<a name="thebottom"></a>
        <!-- top_eof //-->

        <!-- footer //-->
        <?php echo '<div class="noprint"> Raven - disabled footer for click control - the space below is intentional for finshed reports'.'<br><br/><br><br/><br><br/><br><br/><br><br/> </div>';?>
        <?php // require(DIR_WS_INCLUDES . 'footer.php'); ?>
        <!-- footer_eof //-->
    </body>
</html>
<?php
require(DIR_WS_INCLUDES . 'application_bottom.php');

// EOF