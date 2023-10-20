<?

//die("we do nothing until script is fixed");

set_time_limit(0);
date_default_timezone_set('America/Los_Angeles');
require_once '_admz/helper.php';

$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");

require 'function.php';

$ip = get_client_ip();
$dateCam = date("Y-m-d H:i:s",time());


$userlist = mydspuser();


foreach ($userlist as $key => $value) {

	$user = 11775;

	$userdetaisl = mydspDATA($user);

	$minmumbalance = $userdetaisl['min_balance'];
	$balance = $userdetaisl['money'];
	$username = $userdetaisl['username'];

		


	if($minmumbalance <= $balance){


		mysql_query( "UPDATE `campaigns` SET `status`='Paused' WHERE `username`='$username'" );

	}

	
	
}





function mydspDATA($id) {
    return mysql_fetch_assoc(mysql_query("SELECT * FROM users WHERE id = $id GROUP BY id"));
}


function mydspuser(){

	$mydsp = array();
	$user = mysql_query('SELECT * FROM users');

	while ($row = mysql_fetch_assoc($user)) {

	 	$mydsp[] = $row['id'];

	}

	return $mydsp;
}


?>