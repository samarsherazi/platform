<?php
require_once 'config.php';
$getStartLimit  = mysql_query("SELECT count(*) as total_users from users");
$fetch = mysql_fetch_assoc($getStartLimit);

$query = mysql_query("SELECT sum(start_range) as hubspot_map_done from users_platform_ranges where platform_name = 'hubspot_map'");
$row = mysql_fetch_assoc($query);
$total_left = $fetch['total_users'] - $row['hubspot_map_done'];
?>

<h1>Total user left to map HS: <?php echo $total_left;?></h1>