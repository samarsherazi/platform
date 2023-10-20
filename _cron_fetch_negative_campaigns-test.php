<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('America/Los_Angeles');

require_once 'function.php';
require_once '_admz/helper.php';

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";

$link = mysqli_connect("$ho", "$ur", "$ps","$db_name")or die('Can not connect.'); 

$str_error = "";
$ip = get_client_ip();

// fetch negative id from campaigns table and with postive users balance

$sql = "SELECT username,GROUP_CONCAT(distinct(id)) as campaigns_ids FROM campaigns WHERE `id` IN (SELECT campaigns.id FROM `campaigns` RIGHT JOIN `users` ON campaigns.username = users.username WHERE campaigns.id < 0 AND users.money > 0) GROUP BY username";

$selectcamp = mysqli_query($link,$sql);

while($row = mysqli_fetch_assoc($selectcamp)){

    echo'<pre>';
    print_r($row);
    echo'</pre>';
    
}


