<?php
require_once 'config.php';
// User preesent in dsp but missing in yes and yurekka
$query = mysql_query("SELECT `users`.*, `users`.id AS user_id, `users_profile`.* FROM `users` LEFT JOIN `users_profile` ON `users`.`username`=`users_profile`.`username`");
	echo "<pre>";
	$dsp = array();
	 while($dspUsers = mysql_fetch_assoc($query)){
	 	$dsp[] = $dspUsers['email'];
		
	}
	echo "<pre>";
	// print_r($data[$i]);
	$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
	
	$getYesToken = hitCurl($yes_login);
	if(!empty($getYesToken)){
		$yesUsersApi = "https://login.yeesshh.com/admin/api/Advertiser/?token=".$getYesToken;
		$listYesUsers = hitCurl($yesUsersApi); 
		if(!empty($listYesUsers)){
			$jsonDecode = json_decode($listYesUsers, true);
			$yesuser = array();
			foreach ($jsonDecode['response'] as $key => $value) {
				$yesuser[] = $value['email'];
			}
		}
	}
	$unmatchedYesUsers = array_diff($dsp, $yesuser);  // // User that present in dsp but missing in yes need to insert in yes

	if(!empty($unmatchedYesUsers)){
		$implodeYesUsers = "'" . implode ( "', '", $unmatchedYesUsers ) . "'";
		$querys = mysql_query("SELECT `users`.*, `users`.id AS user_id, `users_profile`.* FROM `users` LEFT JOIN `users_profile` ON `users`.`username`=`users_profile`.`username` where users.email IN (".$implodeYesUsers.")");
		echo "<pre>";
		$data = array();
		$i=0;
		while($f = mysql_fetch_assoc($querys)){

			$data[$i]['name'] = $f['username'];
			$data[$i]['email'] = $f['email'];
			$data[$i]['login'] = $f['username'];
			$data[$i]['type'] = "DIRECT";
			$data[$i]['status'] = "APPROVED";
			$data[$i]['read_only'] = false;
			$data[$i]['registered'] = date('Y-m-d h:i');
			$data[$i]['password'] = $f['password'];
			$data[$i]['password_repeat'] = $f['password'];
			$data[$i]['address_street'] = $f['address'] ? $f['address'] : '';
			$data[$i]['address_city'] = $f['city'] ? $f['city'] : '';
			$data[$i]['address_state'] = $f['state'] ? $f['state'] : '';
			$data[$i]['address_zip'] = $f['zip'] ? $f['zip'] : '';
			$data[$i]['address_country'] = $f['country'] ? $f['country'] : '';
			$data[$i]['phone'] = $f['phone'] ? $f['phone'] : '';

			if($f['im_type'] == 'Skype'){
				$data[$i]['skype_id'] = $f['im_id'];
			}elseif($f['im_type'] == 'MSN'){
				$data[$i]['msn_id'] = $f['im_id'];
			}elseif($f['im_type'] == 'Yahoo'){
				$data[$i]['yahoo_id'] = $f['im_id'];
			}elseif($f['im_type'] == 'Icq'){
				$data[$i]['icq_id'] = $f['im_id'];
			}elseif($f['im_type'] == 'AIM'){
				$data[$i]['aim_id'] = $f['im_id'];
			}
			
			$i++;

		}
		// Login and insert to yes from mysdp.
		if(!empty($data)){
			$yesUsersApi = "https://login.yeesshh.com/admin/api/Advertiser/?token=".$getYesToken;
		}
	} 
	

	$eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
	
	$getEurekaToken = hitCurl($eureka_login);
	if(!empty($getEurekaToken)){
		$eurekaUsersApi = "https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getEurekaToken;
		$listEurekaUsers = hitCurl($eurekaUsersApi); 
		if(!empty($listEurekaUsers)){
			$jsonDecode = json_decode($listEurekaUsers, true);
			$eurekauser = array();
			foreach ($jsonDecode['response'] as $key => $value) {
				$eurekauser[] = $value['email'];
			}
		}
	}
		$unmatchedEurekaUsers = array_diff($dsp, $eurekauser);  // User that present in dsp but missing in eureka need to insert in Eureka
	print_r($unmatchedEurekaUsers);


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
?>
