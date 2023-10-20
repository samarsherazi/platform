<?php
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
error_reporting(-1);

require_once 'config_migrationfile.php';

$viewsData = mysql_query("SELECT `created_at` FROM `views_adn_test_18`");

while ($row = mysql_fetch_assoc($viewsData)) {
    echo $row['created_at'];
    // Get a reference to Christmas of 2011, at lunch time.
$date = new DateTime($row['created_at']);

// Print the date for people to see, in whatever format we specify.
echo $date->format('D jS M y');

// Change the timezone to GMT.
$date->setTimezone(new DateTimeZone('GMT'));

// Now print the date/time it would in the GMT timezone
// as opposed to the default timezone it was created with.
echo $date->format('Y-m-d H:i:s');

// Just to show of some more, get the previous Sunday
$date->modify('previous Sunday');

}
?>