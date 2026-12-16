<?php
/*
* Base8_Obsidian for ZC-2.0.1
*
* Copyright (C) 2022 Twitchtoo Media
*/

// bof Twitch Date Time Picker - flatpickr https://flatpickr.js.org/
?>
<!-- flatpickr starts -->
<!-- Include Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- Include Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- flatpickr ends -->

<?php include_once(DIR_WS_LANGUAGES . $_SESSION['language'] . '/html_includes/' . $template_dir . '/' . FILENAME_DEFINE_TWI_DATE_SELECT . '.php');?>
<?php // Twitch moved raw script to define pages for admin editing. ?>

<!-- Previous DatePicker --> <!--
<?php // Twitch fix popup overlap - autocomplete=off
// $tmp_html = '<input type="text" id="datepicker" autocomplete="off" name="id[' . TEXT_PREFIX . $products_options_id . ']" size="' . $products_options_names->fields['products_options_size'] .'" maxlength="' . $products_options_names->fields['products_options_length'] . '" value="' . htmlspecialchars($tmp_value, ENT_COMPAT, CHARSET, TRUE) .'" id="' . 'attrib-' . $products_options_id . '-' . $products_options_value_id . '" /><img src="images/calendar.gif" />';
?>
<!-- Previous DatePicker -->

<?php // eof Twitch Date Time Picker ?>
