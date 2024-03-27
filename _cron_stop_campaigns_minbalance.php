<?php
// ** export PHP_IDE_CONFIG=serverName=platform.yeesshh.int && command

//die("we do nothing until script is fixed");
set_time_limit(0);
require_once __DIR__ . '/config.php';

$query = "update campaigns set status = 'Paused' where `status`='Active' and status_adv = " . _CAMPAIGN_STATUS_PAUSED;
$allOk1 = mysql_query($query);

$query = "update campaigns set status = 'Active' where `status`='Paused' and status_adv = " . _CAMPAIGN_STATUS_ACTIVE;
$allOk2 = mysql_query($query);

$query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_DENIED . " where `status`='Denied' and status_adv != " . _CAMPAIGN_STATUS_DENIED;
$allOk3 = mysql_query($query);

$query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_PENDING . " where `status`='Pending' and status_adv != " . _CAMPAIGN_STATUS_PENDING;
$allOk4 = mysql_query($query);











require_once __DIR__ . '/function.php';
require_once __DIR__ . '/_admz/helper.php';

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