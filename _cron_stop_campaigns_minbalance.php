<?php
// ** export PHP_IDE_CONFIG=serverName=platform.yeesshh.int && command

//die("we do nothing until script is fixed");
set_time_limit(0);
require_once __DIR__ . '/config.php';

$query = "update campaigns set status = 'Paused', `synched` = '0' where `status`='Active' and status_adv = " . _CAMPAIGN_STATUS_PAUSED;
mysql_query($query);

$arUsernames = [];
$query = "select username from users where money > 0";
$recorset = mysql_query($query);
while($row=mysql_fetch_array($recorset)){
    $arUsernames[] = $row['username'];
}
$sUsernames = implode("','", $arUsernames);

// ** Only active if you have money.
$query = "update campaigns set status = 'Active', `synched` = '0' where `status`='Paused' and username in ('{$sUsernames}') and status_adv = " . _CAMPAIGN_STATUS_ACTIVE;
mysql_query($query);

$query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_DENIED . " where `status`='Denied' and status_adv != " . _CAMPAIGN_STATUS_DENIED;
mysql_query($query);

$query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_PENDING . " where `status`='Pending' and status_adv != " . _CAMPAIGN_STATUS_PENDING;
mysql_query($query);

$query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_ACTIVE . " where `status`='Active' and status_adv = " . _CAMPAIGN_STATUS_PENDING;
mysql_query($query);

$query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_PAUSED . " where `status` not in ('Active', 'Denied', 'Pending') and status_adv = " . _CAMPAIGN_STATUS_PENDING;
mysql_query($query);

$query = "update campaigns set status_adv = " . _CAMPAIGN_STATUS_PAUSED . " where `status`in ('Paused', 'Out of funds') and status_adv = " . _CAMPAIGN_STATUS_PENDING;
mysql_query($query);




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