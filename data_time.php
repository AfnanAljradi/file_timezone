<?php

// =========================
// Date & Time Functions
// =========================

// Current date and time
echo date("Y-m-d H:i:s") . "\n";

// Date formats
echo date("Y/m/d") . "\n";
echo date("d-m-Y") . "\n";

// Time only
echo date("H:i:s") . "\n";

// =========================
// Timestamp
// =========================

// Current timestamp
echo time() . "\n";

// Convert timestamp to date
echo date("Y-m-d H:i:s", time()) . "\n";

// =========================
// mktime() - create custom date
// =========================

// mktime(hour, minute, second, month, day, year)
$customDate = mktime(10, 30, 0, 12, 25, 2025);
echo date("Y-m-d H:i:s", $customDate) . "\n";

?>
