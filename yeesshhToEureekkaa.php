<h2>// User that present in Yeesshh but missing in Eureekkaa</h2>
<?php
require_once 'config.php';	
require_once 'function.php';

$getStartLimit  = mysql_query("SELECT start_range FROM `users_platform_ranges` where platform_name='yesToEureekka' order by start_range desc limit 1");
$numrows = mysql_num_rows($getStartLimit);
if($numrows == 0){
	$start_limit = 0;
	$range = 5;

}else{
	$uselmt = mysql_fetch_assoc($getStartLimit);
	$start_limit = $uselmt['start_range'];
	$range  = $uselmt['start_range'] + 5;
}

	$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
	$getYesToken = hitCurl($yes_login);

	$eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";	
	$getEurekaToken = hitCurl($eureka_login);

		if(!empty($getYesToken)){
		$yesuser = array();
		$yesuserData = array();
		for($i=1;$i<=$range;$i++){
			if($i == 1){
				$yesUsersApi = "https://login.yeesshh.com/admin/api/Advertiser/?token=".$getYesToken."&range=".$start_limit."-5";
				$listYesUsers = hitCurl($yesUsersApi); 
				if(!empty($listYesUsers)){
					$jsonDecode = json_decode($listYesUsers, true);
					foreach ($jsonDecode['response'] as $key => $value) {
						$yesuser[] = $value['email'];
						$dataTo[$value['email']] = $value;

					}
				}
			}
			// else if($i % 200 == 0){
			// 	$yesUsersApi = "https://login.yeesshh.com/admin/api/Advertiser/?token=".$getYesToken."&range=".$i."-200";
			// 	$listYesUsers = hitCurl($yesUsersApi); 
			// 	if(!empty($listYesUsers)){
			// 		$jsonDecode = json_decode($listYesUsers, true);
			// 		foreach ($jsonDecode['response'] as $key => $value) {
			// 			$yesuser[] = $value['email'];
			// 			$dataTo[$value['email']] = $value;
			// 		}
			// 	}
			// }
		}
	}

	if(!empty($getEurekaToken)){
		$eurekauser = array();
		$eurekauserData = array();
		for($i=1;$i<=$range;$i++){
			if($i == 1){
				$eurekausersApi = "https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getEurekaToken."&range=".$start_limit."-5";
				$listEurekaUsers = hitCurl($eurekausersApi); 
				if(!empty($listEurekaUsers)){
					$jsonDecode = json_decode($listEurekaUsers, true);
					foreach ($jsonDecode['response'] as $key => $value) {
						$eurekauser[] = $value['email'];

					}
				}
			}
			// else if($i % 200 == 0){
			// 	$eurekausersApi = "https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getEurekaToken."&range=".$i."-200";
			// 	$listEurekaUsers = hitCurl($eurekausersApi); 
			// 	if(!empty($listEurekaUsers)){
			// 		$jsonDecode = json_decode($listEurekaUsers, true);
			// 		foreach ($jsonDecode['response'] as $key => $value) {
			// 			$eurekauser[] = $value['email'];
			// 		}
			// 	}
			// }
		}		
	}
	$totalYesUsers = count($yesuser);
	// $unmatchedEurekaUsers = array_udiff($yesuser, $eurekauser, 'strcasecmp');  
	$unmatchedEurekaUsers = array_diff($yesuser, $eurekauser);  // User that present in dsp but missing in eureka need to insert in Eureka
	echo "<pre>";
	// 	echo "five";
	print_r($unmatchedEurekaUsers); 
	if(empty($unmatchedEurekaUsers) && !empty($yesuser)){
		$set_limit = $start_limit + 5;
		// mysql_query("INSERT INTO `users_platform_ranges` (`platform_name`,`start_range`) VALUES('my.yeesshh','$set_limit')");
		$fp = fopen('logs/emptyUser.log',"a");
		fwrite($fp,print_r("================Error generated at ".date("Y-m-d H:i:s")."================="."\n",1));
		fwrite($fp,print_r("================Mapping: mydspToEureka================="."\n",1));
		fwrite($fp,print_r("================Unmatched Users================="."\n",1));
		fwrite($fp,print_r($unmatchedEurekaUsers,1));
		fwrite($fp,"\r\n");
		fwrite($fp,print_r("range:". $start_limit."-". $set_limit."\n",1));					
		fwrite($fp,print_r("================================Error closed==============================="."\n",1));
		fwrite($fp,"\r\n");
		fclose($fp); 
		echo "<h3>No user exist. Please refresh to hit next batch</h3>";
		mysql_query("INSERT INTO `users_platform_ranges` (`platform_name`,`start_range`) VALUES ('yesToEureekka','$set_limit')"); 
	}
	
	$last_array = end($unmatchedEurekaUsers);
	if(!empty($unmatchedEurekaUsers)){
		$count = ($totalYesUsers % 5 == 0) ? 5 : $totalYesUsers;	
		foreach ($unmatchedEurekaUsers as $key => $value) {
			$set_limit = ($value == $last_array) ? $start_limit+$count : 0;
			$platform_id = 	$dataTo[$value]['id'];	
			$email = $dataTo[$value]['email'];
			$getUserData = mysql_query("SELECT * FROM `users` WHERE `email`='$value'");
			$count = mysql_num_rows($getUserData);
			if($count > 0){
				$row = mysql_fetch_assoc($getUserData);
				$userID = $row['id'];
				$read_only = false;				
				// $password = $row['password'];
				$username = $row['username'];
			}else{
				$username = $dataTo[$value]['login'];
				$password  = generatePassword(8, 1, 1, 1); // $password is 8 characters: 1 upper-case letter, 1 numbers and 1
				$ip = $dataTo[$value]['registration_ip'];
				$reg_date = $dataTo[$value]['registered'];
				$address_country = $dataTo[$value]['address_country'] ? strtolower($dataTo[$value]['address_country']) : 'es';
				$status = ($dataTo[$value]['status'] == "APPROVED") ? "Active" : "Unverified";
				$verify_date = date("Y-m-d");
				$online = time();
				$im_type = "";
				$im_id ="";
				if($dataTo[$value]['skype_id']){
					$im_type = "Skype";
					$im_id =  $dataTo[$value]['skype_id'];
				}elseif($dataTo[$value]['msn_id']){
					$im_type = "MSN";
					$im_id =  $dataTo[$value]['msn_id'];
				}elseif($dataTo[$value]['yahoo_id']){
					$im_type = "Yahoo";
					$im_id =  $dataTo[$value]['yahoo_id'];
				}elseif($dataTo[$value]['icq_id']){
					$im_type = "Icq";
					$im_id =  $dataTo[$value]['icq_id'];
				}elseif($dataTo[$value]['aim_id']){
					$im_type = "AIM";
					$im_id =  $dataTo[$value]['aim_id'];
				}				
				mysql_query("INSERT INTO `users` (`username`,`password`,`email`,`ref`,`ip`,`reg_date`,`status`,`verify_date`,`online`,`platform_name`) VALUES('$username','$password','$email',' ','$ip','$reg_date','$status','$verify_date','$online','eureekkaa')");
				$userID = mysql_insert_id();
				mysql_query("INSERT INTO `users_profile` (`username`,`country`,`im_type`,`im_id`) VALUES('$username','$address_country' ,'$im_type', '$im_id')");
			}

			/////////////////////////////////////////////////////////////////////////////
				$findUserEureka = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$getEurekaToken&filters=search:".urlencode($email),array());
				if($findUserEureka->status == "OK"){
					$eurreekkaaID = key((array)$findUserEureka->response);
					// $data['login'] = $username;
					// $data['password'] = $password;
					// $data['password_repeat'] = $password;
					// $updateUser = httpPut("https://login.eureekkaa.com/admin/api/Advertiser/$eUserId?token=$getEurekaToken", $data);
					// $eurreekkaaID = $updateUser->response->updated[0];
					// if($eurreekkaaID){
					// 	$checkMapping =  mysql_query("SELECT * FROM `user_platform_mapping` WHERE `platform_user_id`='$eurreekkaaID' and platform_name = 'eureekkaa'");
					// 	$count_rows = mysql_num_rows($checkMapping);
					// 	if($count_rows == 0){
					// 		mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$eurreekkaaID','eureekkaa')");
					// 	}
					// 	// sendNewPasswordMail($data['login'], $data['password'], $email);
					// }

				}else{			

					$f = mysql_fetch_assoc(mysql_query("SELECT `users`.*, `users`.id AS user_id, `users_profile`.* FROM `users` LEFT JOIN `users_profile` ON `users`.`username`=`users_profile`.`username` WHERE `users`.`id`='$userID' LIMIT 1"));
					$data['name'] = $f['username'];
					$data['email'] = $f['email'];
					$data['login'] = $f['username'];
					$data['type'] = "DIRECT";
					$data['status'] = "APPROVED";
					$data['read_only'] = false;
					$data['registered'] = date('Y-m-d h:i');
					// $data['password'] = $f['password'];
					// $data['password_repeat'] = $f['password'];
					$data['address_street'] = $f['address'] ? $f['address'] : '';
					$data['address_city'] = $f['city'] ? $f['city'] : '';
					$data['address_state'] = $f['state'] ? $f['state'] : '';
					$data['address_zip'] = $f['zip'] ? $f['zip'] : '';
					$data['address_country'] = $f['country'] ? strtolower($f['country']) : 'es';
					$data['phone'] = $f['phone'] ? $f['phone'] : '';

					if($f['im_type'] == 'Skype'){
						$data['skype_id'] = $f['im_id'];
					}elseif($f['im_type'] == 'MSN'){
						$data['msn_id'] = $f['im_id'];
					}elseif($f['im_type'] == 'Yahoo'){
						$data['yahoo_id'] = $f['im_id'];
					}elseif($f['im_type'] == 'Icq'){
						$data['icq_id'] = $f['im_id'];
					}elseif($f['im_type'] == 'AIM'){
						$data['aim_id'] = $f['im_id'];
					}
					$usereurreekkaa = httpPost("https://login.eureekkaa.com/admin/api/Advertiser?token=$getEurekaToken",$data);
					$eurreekkaaID = $usereurreekkaa->response->created;
					print_r($usereurreekkaa);
					if($usereurreekkaa->status=="Error"){
						mysql_query("INSERT INTO `mapping_user_error` (`email`,`username`,`error_message`,`platform_name`) VALUES('$data[email]','$data[login]','$usereurreekkaa->message','Eureka but from yesTOEureka')");
					}
					// if(strpos($usereurreekkaa->message, 'password') !== false){
					// 	$data['password'] = "NEEDTOCHANGE";
					// 	$data['password_repeat'] = "NEEDTOCHANGE";
					// 	$userYesshh = httpPost("https://login.yeesshh.com/admin/api/Advertiser?token=$getYesToken",$data);
					// 	$yesshhID = $userYesshh->response->created;
					// 	mysql_query("update users set password_change_platform = 1 where email = '".$data[email]."'");
					// }
					if($eurreekkaaID){
						$checkMapping =  mysql_query("SELECT * FROM `user_platform_mapping` WHERE `platform_user_id`='$eurreekkaaID' and platform_name = 'eureekkaa'");
						$count_rows = mysql_num_rows($checkMapping);
						if($count_rows == 0){
							mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$eurreekkaaID','eureekkaa')");
							// sendNewPasswordMail($data['login'], $data['password'], $data['email']);
						}
					}
				}

				if($value == $last_array){

					mysql_query("INSERT INTO `users_platform_ranges` (`user_id`,`platform_id`,`platform_name`,`start_range`) VALUES('$userID','$eurreekkaaID','yesToEureekka','$set_limit')");

				}



			// $checkUsers =  mysql_query("SELECT * FROM `eureka_users` WHERE `email`='$value'");
			// $count_rows = mysql_num_rows($checkUsers);
			// if($count_rows==0){
			// 	$getUserData = mysql_query("SELECT * FROM `users` WHERE `email`='$value'");
			// 	$count_users = mysql_num_rows($getUserData);
			// 	if($count_users > 0){
			// 		$userData = mysql_fetch_assoc($getUserData);
			// 		$userID = $userData['id'];
			// 		$read_only = false;
			// 		$data['name'] = $userData['username'];
			// 		$data['email'] = $userData['email'];
			// 		$data['login'] = $userData['username'];			
			// 		$data['read_only'] = false;
			// 		$data['password'] = $userData['password'];
			// 		$data['password_repeat'] = $userData['password'];
			// 		$addOneUser = mysql_query("SELECT * FROM `platform_single_record_insertion` WHERE type ='yesToEureekka'");
			// 		if(mysql_num_rows($addOneUser) == 0){
			// 			$flag = 0;
			// 			$userEureeka = httpPost("https://login.eureekkaa.com/admin/api/Advertiser?token=$getEurekaToken",$data);
			// 			$eurekaID = $userEureeka->response->created;
			// 			if($eurekaID){
			// 				mysql_query("INSERT INTO `platform_single_record_insertion` (`user_id`,`email`,`type`) VALUES('$eurekaID','$data[email]','yesToEureekka')");

			// 				mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$eurekaID','eureekkaa')");
			// 				sendNewPasswordMail($data['login'], $data['password'], "fabricio@yeesshh.com");

			// 			}else{
			// 				$fp = fopen('logs/yestoeureka.log',"a");
			// 				fwrite($fp,print_r("================Error generated at ".date("Y-m-d H:i:s")."================="."\n",1));
			// 				fwrite($fp,print_r("================Mapping: YessToEureka================="."\n",1));
			// 				fwrite($fp,print_r("================Data Requested================="."\n",1));
			// 				fwrite($fp,print_r($data,1));
			// 				fwrite($fp,"\r\n");
			// 				fwrite($fp,print_r("================Error_msg================="."\n",1));
			// 				fwrite($fp,print_r(@$userEureeka,1));
			// 				fwrite($fp,"\r\n");
			// 				fwrite($fp,print_r("================================Error closed==============================="."\n",1));
			// 				fwrite($fp,"\r\n");
			// 				fwrite($fp,"\r\n");
			// 				fclose($fp);  
			// 			}
			// 		}else{
			// 			$flag = 1;
			// 		}
			// 		$addOneUsers = mysql_query("SELECT * FROM `platform_single_record_insertion` WHERE type ='hubspotFromYesToEureeka'");
			// 		if(mysql_num_rows($addOneUsers) == 0){
			// 	// die('sdas');
						// $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccountSignup($userID);
						// if(isset($checkCreateUpdateHubspotAccount[vid]) && !empty($checkCreateUpdateHubspotAccount[vid])){
						// 	mysql_query("INSERT INTO `platform_single_record_insertion` (`user_id`,`email`,`type`) VALUES('$checkCreateUpdateHubspotAccount[vid]','$data[email]','hubspotFromYesToEureeka')");
						// }else{
						// 	$fp = fopen('logs/hubspotYestoEureka.log',"a");
						// 	fwrite($fp,print_r("================Error generated at ".date("Y-m-d H:i:s")."================="."\n",1));
						// 	fwrite($fp,print_r("================Mapping: hubspotYestoEureka================="."\n",1));
						// 	fwrite($fp,print_r("================Data Requested================="."\n",1));
						// 	fwrite($fp,print_r($data,1));
						// 	fwrite($fp,"\r\n");
						// 	fwrite($fp,print_r("================Error_msg================="."\n",1));
						// 	fwrite($fp,print_r(@$hubspotinsert,1));
						// 	fwrite($fp,"\r\n");
						// 	fwrite($fp,print_r("================================Error closed==============================="."\n",1));
						// 	fwrite($fp,"\r\n");
						// 	fwrite($fp,"\r\n");
						// 	fclose($fp);  
						// }

			// 		}
			// 		if($flag == 1){
			// 			mysql_query("INSERT INTO `eureka_users` (`name`,`email`,`login`,`type`,`status`,`read_only`,`password`, `password_repeat`) VALUES('$data[name]','$data[email]','$data[name]','DIRECT','APPROVED','$data[read_only]','$data[password]', '$data[password]')");
			// 			$eurekaID =  mysql_insert_id();
			// 			mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$eurekaID','eureekkaa')");
			// 		}
			// 	}
			// }else{

			// }
		}
	}

function sendNewPasswordMail($username, $password, $mailTo){

		$text = '
		Username: <b>'.$username.'</b><br>
		Password: <b>'.$password.'</b><br>
		<br>
		<br>
		----------------------<br>
		For security reasons we advise you to delete this email after reading it.
		';
		$headers  = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		$headers .= 'From: mydsp.yeesshh.com<noreply@yeesshh.com>' . "\r\n" .
		"BCC: fabricio@yeesshh.com" . "\r\n" .
		"BCC: little.securewebtechnologies@gmail.com" . "\r\n" .
		'Reply-To: noreply@yeesshh.com' . "\r\n" .
		'X-Mailer: PHP/' . phpversion();
		if(mail($mailTo,'mydsp.yeesshh.com New Password',$text,$headers)){
			return true;
		}
		return false;
	}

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



function generatePassword($l = 8, $c = 0, $n = 0, $s = 0) {
   // get count of all required minimum special chars
		$count = $c + $n + $s;
   // change these strings if you want to include or exclude possible password characters
		$chars = "abcdefghijklmnopqrstuvwxyz";
		$caps = strtoupper($chars);
		$nums = "0123456789";
		$syms = "!@#$%^&*()-+?";
		$out = "";
   // build the base password of all lower-case letters
		for($i = 0; $i < $l; $i++) {
			$out .= substr($chars, mt_rand(0, strlen($chars) - 1), 1);
		}

   // create arrays if special character(s) required
		if($count) {
      // split base password to array; create special chars array
			$tmp1 = str_split($out);
			$tmp2 = array();

      // add required special character(s) to second array
			for($i = 0; $i < $c; $i++) {
				array_push($tmp2, substr($caps, mt_rand(0, strlen($caps) - 1), 1));
			}
			for($i = 0; $i < $n; $i++) {
				array_push($tmp2, substr($nums, mt_rand(0, strlen($nums) - 1), 1));
			}
			for($i = 0; $i < $s; $i++) {
				array_push($tmp2, substr($syms, mt_rand(0, strlen($syms) - 1), 1));
			}

      // hack off a chunk of the base password array that's as big as the special chars array
			$tmp1 = array_slice($tmp1, 0, $l - $count);
      // merge special character(s) array with base password array
			$tmp1 = array_merge($tmp1, $tmp2);
      // mix the characters up
			shuffle($tmp1);
      // convert to string for output
			$out = implode('', $tmp1);
		}

		return $out;
	}
