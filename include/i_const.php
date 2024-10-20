<?php

// FileSystemObject Constants
define("ForReading", 1);
define("ForWriting", 2);
define("ForAppending", 8);

// Email server variables
define("sMailerHost", "mail.seaofred.com");
// define("sMailerUsername", "brad@seaofred.com"); // commented out as in original
// define("sMailerPassword", "~ready4LUV"); // commented out as in original
define("sMassMailerHost", "mail.seaofred.com");

// Email addresses
define("sDeveloperEmail", "bradharris@mchsi.com");
define("sMailAdEmail", "brad@SeaOfRed.com");

// Current date and time variables
$dCurrentDate = new DateTime();
$qCurrentDate = $dCurrentDate->format('Y-m-d H:i:s'); // assuming this is the SQL string format

// Get just the date (no time)
$dCurrentDateOnly = clone $dCurrentDate;
$dCurrentDateOnly->setTime(0, 0);

// Get just the time (no date)
$dCurrentTimeOnly = $dCurrentDate->format('H:i:s');

// Script name (lowercased)
$sScriptName = strtolower($_SERVER['SCRIPT_NAME']);

// Error list
$errorList = new SimpleList(); // Assuming SimpleList is a PHP class

// Sample output for testing
echo "Current Date: " . $dCurrentDate->format('Y-m-d H:i:s') . "\n";
echo "Current Date Only: " . $dCurrentDateOnly->format('Y-m-d') . "\n";
echo "Current Time Only: " . $dCurrentTimeOnly . "\n";
echo "Script Name: " . $sScriptName . "\n";

?>
