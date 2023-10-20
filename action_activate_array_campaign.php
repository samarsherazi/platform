<?


ob_start();
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ die(); }
if($_COOKIE['PuTlogged']==''){ die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { die(); }
if($p[id]=='') { die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip]) { die(); }
if($q[status]=='Banned') { die(); }
$ref = $_SERVER['HTTP_REFERER'];


$values = explode(",", $_REQUEST["id"]);

$fp =  fopen(__DIR__.'/logs/activate_array_file.log', 'a');
fwrite($fp, PHP_EOL ."______________________".date('Y-m-d h:i:s')."_____________________________".PHP_EOL );
fwrite($fp, "FUNCTION NAME : Update Bulk Activate/Pause".PHP_EOL);
fwrite($fp, "data :".print_r($values,true).PHP_EOL );







	
	$campain_count = count($values);

	for($i=0; $i< $campain_count ; $i++){
		
		

		

			$re = mysql_query("UPDATE `campaigns` SET `status`='Active', `synched` = '0' WHERE `id`='$values[$i]'");

			fwrite($fp, PHP_EOL ." Capaign id ".$values[$i] );

			fwrite($fp, "status is update to active  :".print_r($re,true).PHP_EOL );


	}


 fclose($fp);

	if($ref){
		header('location: '.$ref.'');
	}
	else {
		header('location: account_advertiser_campaigns_testhari.php');
	}





?>