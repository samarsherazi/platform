<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'config.php';
require_once 'function.php';

if(!(isset($_COOKIE['PuTlogged']))){ 
$result['status'] = 404;
echo json_encode($result);		
exit();
 }
if($_COOKIE['PuTlogged']==''){ 
$result['status'] = 404;	
echo json_encode($result);	
exit();
 }
$user = base64_decode($_COOKIE['PuTlogged']);
if(!empty($_REQUEST['campaign_id'])){
	$getPlatformNameAndId = explode(",",$_REQUEST['campaign_id']);
	
	$flag = 0;
	foreach ($getPlatformNameAndId as $key => $value) {
		$getPlatformNameAndId = explode("_", $value);
		if($getPlatformNameAndId[0] == "Mydsp"){
			// mysql_query("DELETE FROM `campaigns` WHERE `id`='$getPlatformNameAndId[1]'");
			$flag += 1;

		}
		elseif($getPlatformNameAndId[0] == "Yessshh"){
			$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";	
			$getYesToken = hitCurl($yes_login);
			if(!empty($getYesToken)){
				$findCampaign = httpGet("https://login.yeesshh.com/admin/api/Campaign?token=$getYesToken&filters=search:".$getPlatformNameAndId[1],array());
				if($findCampaign->status == "OK"){

				// $deleteCampaign =  httpDelete("https://login.yeesshh.com/admin/api/Campaign?token=$getYesToken&".$getPlatformNameAndId[1]);
					if($deleteCampaign->status == "OK"){
						$flag += 1;
					}
				}
			}
			
		}elseif($getPlatformNameAndId[0] == "Eurekka"){
			$eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";	
			$getEurekaToken = hitCurl($eureka_login);
			if(!empty($getEurekaToken)){
				$findCampaign = httpGet("https://login.eureekkaa.com/admin/api/Campaign?token=$getEurekaToken&filters=search:".$getPlatformNameAndId[1],array());
				if($findCampaign->status == "OK"){
				// $deleteCampaign =  httpDelete("https://login.eureekkaa.com/admin/api/Campaign?token=$getEurekaToken&".$getPlatformNameAndId[1]);
					if($deleteCampaign->status == "OK"){
						$flag += 1;
					}
				}
			}


			$flag += 1;
		}
		$flag++;
	}
		if($flag > 0){
			$result['status'] = 200;
			echo json_encode($result);
			exit();
		}
}



function hitCurl($url){
	$cookie_file_path = "cookies.txt";
	$agent            = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";
	$headers[] = "Accept: */*";
	$headers[] = "Connection: Keep-Alive";
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_HTTPHEADER,  $headers);
	curl_setopt($ch, CURLOPT_HEADER,  0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_USERAGENT, $agent);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
	curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie_file_path);
	curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file_path);
	curl_setopt($ch, CURLOPT_URL,$url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	$resp = curl_exec($ch);
	curl_close ($ch);
	return $resp;
}

function httpDelete($url){
	$cookie_file_path = "cookies.txt";
	$agent            = "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:61.0) Gecko/20100101 Firefox/61.0";
	$headers[] = "Accept: */*";
	$headers[] = "Connection: Keep-Alive";
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE"); 
	curl_setopt($ch, CURLOPT_HTTPHEADER,  $headers);
	curl_setopt($ch, CURLOPT_HEADER,  0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_USERAGENT, $agent);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
	curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie_file_path);
	curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file_path);
	curl_setopt($ch, CURLOPT_URL,$url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	$resp = curl_exec($ch);
	curl_close ($ch);
	return $resp;
}
