<?php
/*
* Base8_Obsidian for ZC-2.0.1
* define_twi_date_select_edit.php
*
* Copyright (C) 2022 Twitchtoo Media
*/

// bof Twitch Date Time Picker - flatpickr https://flatpickr.js.org/
// Make changes to source code below relavant to your store hours and availablility.
?>

<?php // start datepicker ?>
<script>

document.addEventListener('DOMContentLoaded', function() {
    flatpickr("#myDatePicker", {
        // Configuration options go here
        dateFormat: "l, F j, Y", // Example: set date format 'Y-m-d' stock
        // Add more options as needed from the Flatpickr documentation
        
//        dateFormat: "DD, d MM, yy",
        minDate: "today",
        maxDate: new Date().fp_incr(60), // 14 days from now
        altInput: true,
        altFormat: "l, F j, Y",

        dateFormat: "Y-m-d", // change dateformat to allow disable list date format to match, or it must be entered the same as the previously set dateformat in the previous lines of code ^
        
    disable: [ // dateFormat: "Y-m-d" -> use two digit numbers for day and month, 4 digits for year
        
        "2026-01-01", // New Years Day
        "2026-02-16", // Family Day
        "2026-04-03", // Good Friday
        "2026-05-18", // Victoria Day
        "2026-07-01", // Canada Day
        "2026-08-03", // Civic Holiday
        "2026-09-07", // Labour Day
        "2026-10-12", // Thanksgiving
        "2026-11-22", // My Day
        "2025-12-25", // Christmas Day 
        "2025-12-26", // Boxing Day
        
        new Date(2025, 4, 9) 
        ],
        
        
        
    });
});


</script>
<?php // eof Twitch Date Time Picker ?>
