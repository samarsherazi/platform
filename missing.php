<?php
require_once 'config.php';

$query = mysql_query("SELECT `users`.* FROM `users`");

	// echo "<pre>";
	$dsp = array();
	$dspId = array();
	$dataTo =array();
	 while($dspUsers = mysql_fetch_assoc($query)){
	 	$dsp[] = $dspUsers['email'];
	 	$dataTo[$dspUsers['email']] = $dspUsers;
	} 


	echo "<pre>";
	$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
	$getYesToken = hitCurl($yes_login);
	if(!empty($getYesToken)){
		$yesuser = array();
		$yesuserData = array();
		for($i=1;$i<=5000;$i++){
			if($i == 1){
				$yesUsersApi = "https://login.yeesshh.com/admin/api/Advertiser/?token=".$getYesToken."&range=0-200";
				// echo $yesUsersApi."<br />";
				$listYesUsers = hitCurl($yesUsersApi); 
				if(!empty($listYesUsers)){
					$jsonDecode = json_decode($listYesUsers, true);
					foreach ($jsonDecode['response'] as $key => $value) {
						$yesuser[] = $value['email'];

					}
				}
			}
			else if($i % 200 == 0){
				$yesUsersApi = "https://login.yeesshh.com/admin/api/Advertiser/?token=".$getYesToken."&range=".$i."-200";
				// echo $yesUsersApi."<br />";
				$listYesUsers = hitCurl($yesUsersApi); 
				if(!empty($listYesUsers)){
					$jsonDecode = json_decode($listYesUsers, true);
					foreach ($jsonDecode['response'] as $key => $value) {
						$yesuser[] = $value['email'];
					}
				}
			}
		}
	}


		$eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
	
	$getEurekaToken = hitCurl($eureka_login);
	if(!empty($getEurekaToken)){
		$eurekauser = array();
		$eurekauserData = array();
		for($i=1;$i<=5000;$i++){
			if($i == 1){
				$eurekausersApi = "https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getEurekaToken."&range=0-200";
				$listEurekaUsers = hitCurl($eurekausersApi); 
				if(!empty($listEurekaUsers)){
					$jsonDecode = json_decode($listEurekaUsers, true);
					foreach ($jsonDecode['response'] as $key => $value) {
						$eurekauser[] = $value['email'];

					}
				}
			}
			else if($i % 200 == 0){
				$eurekausersApi = "https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getEurekaToken."&range=".$i."-200";
				$listEurekaUsers = hitCurl($eurekausersApi); 
				if(!empty($listEurekaUsers)){
					$jsonDecode = json_decode($listEurekaUsers, true);
					foreach ($jsonDecode['response'] as $key => $value) {
						$eurekauser[] = strtolower($value['email']);
					}
				}
			}
		}		
	}


	$unmatchedYesUsers = array_diff($dsp, $yesuser); 
	$unmatchedEurekaUsers = array_diff($dsp, $eurekauser); 

echo "<h1>Missing Yess users " . count($unmatchedYesUsers). "</h1><br />";
echo "<pre>";
print_r($unmatchedYesUsers); 

echo "<h1>Missing Eureka users " . count($unmatchedEurekaUsers). "</h1>";



	function hitCurl($url){
$cookie_file_path = "tmp/cookies.txt";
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