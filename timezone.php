<?php

// =========================
// Timezone Handling in PHP
// =========================

// Set default timezone
date_default_timezone_set("Asia/Aden");

// Display current date and time
echo "Current Date & Time: " . date("Y-m-d H:i:s") . "\n";

// Get current timezone
echo "Current Timezone: " . date_default_timezone_get() . "\n";

// =========================
// Using DateTime Object
// =========================

// Create DateTime object
$date = new DateTime("now", new DateTimeZone("Asia/Riyadh"));
echo "Riyadh Time: " . $date->format("Y-m-d H:i:s") . "\n";

// Change timezone
$date->setTimezone(new DateTimeZone("Europe/London"));
echo "London Time: " . $date->format("Y-m-d H:i:s") . "\n";

?>
