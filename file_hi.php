<?php

// =========================
// File Handling in PHP
// =========================

// File name
$filename = "example.txt";

// =========================
// 1) Write to a file
// =========================

// file_put_contents() creates the file if it does not exist
file_put_contents($filename, "Hello PHP File Handling\n");

// =========================
// 2) Append data to a file
// =========================

file_put_contents($filename, "This is a new line\n", FILE_APPEND);

// =========================
// 3) Read from a file
// =========================

$content = file_get_contents($filename);
echo "File Content:\n";
echo $content;

// =========================
// 4) Using fopen, fwrite, fread
// =========================

$file = fopen("test.txt", "w"); // w = write mode
fwrite($file, "Writing using fopen\n");
fclose($file);

// Open file for reading
$file = fopen("test.txt", "r");
echo fread($file, filesize("test.txt"));
fclose($file);

// =========================
// 5) Check file existence
// =========================

if (file_exists("test.txt")) {
    echo "\nFile exists\n";
}

// =========================
// 6) Delete a file
// =========================

// unlink("test.txt"); // Uncomment to delete the file

?>
