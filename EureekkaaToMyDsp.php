<h2>// User that present in Eureekkaa but missing in MyDsp</h2>
<?php
require_once 'config.php';
require_once 'function.php';
$getStartLimit  = mysql_query("SELECT start_range FROM `users_platform_ranges` where platform_name='eureekkaaToMydsp' order by start_range desc limit 1");
$numrows = mysql_num_rows($getStartLimit);
if($numrows == 0){
	$start_limit = 0;
}else{
	$uselmt = mysql_fetch_assoc($getStartLimit);
	$start_limit = $uselmt['start_range'];
}
// User preesent in dsp but missing in yes and yurekka
// echo "SELECT email FROM `users` limit $start_limit, 5"; die;
$query = mysql_query("SELECT email FROM `users`");
	echo "<pre>";
	$dsp = array();
	 while($dspUsers = mysql_fetch_assoc($query)){
	 	$dsp[] = $dspUsers['email'];
		
	}
	
	$eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
	
	$getEurekaToken = hitCurl($eureka_login);

	$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
	
	$getYesToken = hitCurl($yes_login);

	if(!empty($getEurekaToken)){
		$eurekaUsersApi = "https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getEurekaToken."&range=".$start_limit."-50";
		$listEurekaUsers = hitCurl($eurekaUsersApi); 
		if(!empty($listEurekaUsers)){
			$jsonDecode = json_decode($listEurekaUsers, true);
			$eurekauser = array();			
			foreach ($jsonDecode['response'] as $key => $value) {
				$eurekauser[] = $value['email'];
				$dataTo[$value['email']] = $value;
				$yesUserId[] = $value['id'];
				$dataToId[$value['id']] = $value['email'];
			}
		}
	}
		$totalEurekaaUsers = count($eurekauser);
		$set_limit = $start_limit+$totalEurekaaUsers;
		// $unmatchedMydspUsers = array_udiff($eurekauser, $dsp, 'strcasecmp');  
		$unmatchedMydspUsers = array_diff($eurekauser, $dsp); 
	// 	echo "<pre>";
	// 	echo "two";
	// print_r($unmatchedMydspUsers); die;

		if(empty($unmatchedMydspUsers) && !empty($eurekauser)){
			$set_limit = $start_limit + 50;
		// mysql_query("INSERT INTO `users_platform_ranges` (`platform_name`,`start_range`) VALUES('my.yeesshh','$set_limit')");
			$fp = fopen('logs/emptyUser.log',"a");
			fwrite($fp,print_r("================Error generated at ".date("Y-m-d H:i:s")."================="."\n",1));
			fwrite($fp,print_r("================Mapping: eureekkaaToMydsp================="."\n",1));
			fwrite($fp,print_r("================Unmatched Users================="."\n",1));
			fwrite($fp,print_r($unmatchedMydspUsers,1));
			fwrite($fp,"\r\n");
			fwrite($fp,print_r("range:". $start_limit."-". $set_limit."\n",1));					
			fwrite($fp,print_r("================================Error closed==============================="."\n",1));
			fwrite($fp,"\r\n");
			fclose($fp); 
			echo "<h3>No user exist. Please refresh to hit next batch</h3>";
			mysql_query("INSERT INTO `users_platform_ranges` (`platform_name`,`start_range`) VALUES ('eureekkaaToMydsp','$set_limit')"); 
		}

		$last_array = end($unmatchedMydspUsers); 
		if(!empty($unmatchedMydspUsers)){
			$count = ($totalEurekaaUsers % 50 == 0) ? 50 : $totalEurekaaUsers;	
			foreach ($unmatchedMydspUsers as $key => $value) {
			$username = $dataTo[$value]['login'];
			$password = $password = generatePassword(8, 1, 1, 1); // $password is 8 characters: 1 upper-case letter, 1 numbers and 1	
			$platform_id = 	$dataTo[$value]['id'];				
			$eurekaUserEmail = $dataTo[$value]['email'];
			$checkUser = mysql_query("SELECT * FROM `users` WHERE `email`='$eurekaUserEmail'");
			$count_rows = mysql_num_rows($checkUser);
			$read_only = false;
			$set_limit = ($value == $last_array) ? $start_limit+$count : 0;
			
			if($count_rows == 0){				
				$email = $dataTo[$value]['email'];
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
				echo "INSERT INTO `users` (`username`,`password`,`email`,`ref`,`ip`,`reg_date`,`status`,`verify_date`,`online`,`platform_name`) VALUES('$username','NEEDTOCHANGE','$email',' ','$ip','$reg_date','$status','$verify_date','$online','eureekkaa')"."<br />";
								
				mysql_query("INSERT INTO `users` (`username`,`password`,`email`,`ref`,`ip`,`reg_date`,`status`,`verify_date`,`online`,`platform_name`) VALUES('$username','NEEDTOCHANGE','$email',' ','$ip','$reg_date','$status','$verify_date','$online','eureekkaa')");
				$userID = mysql_insert_id();
				mysql_query("INSERT INTO `users_profile` (`username`,`country`,`im_type`,`im_id`) VALUES('$username','$address_country' ,'$im_type', '$im_id')");
				///////////////////////////////////////////////////////////////////////////////
				$findUserEureka = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$getEurekaToken&filters=search:".urlencode($username),array());
				if($findUserEureka->status == "OK"){
					$eUserId = key((array)$findUserEureka->response);

					// $data['password'] = $password;
					// $data['password_repeat'] = $password;
					$data['login'] = $username;
					$updateUser = httpPut("https://login.eureekkaa.com/admin/api/Advertiser/$eUserId?token=$getEurekaToken", $data);
					$eID = $updateUser->response->updated[0];
					if($eID){
						$checkMapping =  mysql_query("SELECT * FROM `user_platform_mapping` WHERE `platform_user_id`='$eID' and platform_name = 'eureekkaa'");
						$count_rows = mysql_num_rows($checkMapping);
						if($count_rows == 0){
							mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$eID','eureekkaa')");
						}
					}

				}else{			

					$checkMapping =  mysql_query("SELECT * FROM `user_platform_mapping` WHERE `platform_user_id`='$platform_id' and platform_name = 'eureekkaa'");
					$count_rows = mysql_num_rows($checkMapping);
					if($count_rows == 0){
						mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$platform_id','eureekkaa')");
					}
				}


				////////////////////////////////////////////////////////////////////////////////////////////////////
				$findUserYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser?token=$getYesToken&filters=search:".urlencode($username),array());
				if($findUserYesshh->status == "OK"){
					$yesUserId = key((array)$findUserYesshh->response);
					// $data['password'] = $password;
					// $data['password_repeat'] = $password;
					$data['login'] = $username;
					$updateUser = httpPut("https://login.yeesshh.com/admin/api/Advertiser/$yesUserId?token=$getYesToken", $data);
					$yesID = $updateUser->response->updated[0];
					if($yesID){
						$checkMapping =  mysql_query("SELECT * FROM `user_platform_mapping` WHERE `platform_user_id`='$yesID' and platform_name = 'my.yeesshh'");
						$count_rows = mysql_num_rows($checkMapping);
						if($count_rows == 0){
							mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$yesID','my.yeesshh')");
						}
					}

				}else{			
					// Insert eureka
					$f = mysql_fetch_assoc(mysql_query("SELECT `users`.*, `users`.id AS user_id, `users_profile`.* FROM `users` LEFT JOIN `users_profile` ON `users`.`username`=`users_profile`.`username` WHERE `users`.`id`='$userID' LIMIT 1"));
					$data['name'] = $f['username'];
					$data['email'] = $f['email'];
					$data['login'] = $f['username'];
					$data['type'] = "DIRECT";
					$data['status'] = "APPROVED";
					$data['read_only'] = false;
					$data['registered'] = date('Y-m-d h:i');
					$data['password'] = $f['password'];
					$data['password_repeat'] = $f['password'];
					$data['address_street'] = $f['address'] ? $f['address'] : '';
					$data['address_city'] = $f['city'] ? $f['city'] : '';
					$data['address_state'] = $f['state'] ? $f['state'] : '';
					$data['address_zip'] = $f['zip'] ? $f['zip'] : '';
					$data['address_country'] = $f['country'] ? $f['country'] : '';
					$data['phone'] = $f['phone'] ? $f['phone'] : '';
					$data['skype_id'] = "";
					$data['msn_id'] = "";
					$data['yahoo_id'] = "";
					$data['icq_id'] = "";
					$data['aim_id'] = "";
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
					$userYes = httpPost("https://login.yeesshh.com/admin/api/Advertiser?token=$getYesToken",$data);
					$yid = $userYes->response->created;
					if($yid){
						$checkMapping =  mysql_query("SELECT * FROM `user_platform_mapping` WHERE `platform_user_id`='$yid' and platform_name = 'my.yeesshh'");
						$count_rows = mysql_num_rows($checkMapping);
						if($count_rows == 0){
							mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$yid','my.yeesshh')");
						}
					}
					
				}



				$checkMapping =  mysql_query("SELECT * FROM `user_platform_mapping` WHERE `platform_user_id`='$platform_id' and platform_name = 'eureekkaa'");
				$count_rows = mysql_num_rows($checkMapping);
				if($count_rows == 0){
				mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$platform_id','eureekkaa')");
				}
				// sendNewPasswordMail($username, $password, $email);
				if($value == $last_array){
					mysql_query("INSERT INTO `users_platform_ranges` (`user_id`,`platform_id`,`platform_name`,`start_range`) VALUES('$userID','$platform_id','eureekkaaToMydsp','$set_limit')");
				
				}
			// 	$addOneUser = mysql_query("SELECT * FROM `platform_single_record_insertion` WHERE type ='hubspotFromEureekaToMydsp'");
			// 	if(mysql_num_rows($addOneUser) == 0){
			// 	$flag = 0;	
			// 	// die('sdas');
				// $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccountSignup($userID);		
				// if(isset($checkCreateUpdateHubspotAccount[vid]) && !empty($checkCreateUpdateHubspotAccount[vid])){
				// 	mysql_query("INSERT INTO `platform_single_record_insertion` (`user_id`,`email`,`type`) VALUES('$checkCreateUpdateHubspotAccount[vid]','$email','hubspotFromEureekaToMydsp')");
				// 	// sendNewPasswordMail($username, $password, "fabricio@yeesshh.com");
				// }else{
				// 	$fp = fopen('logs/hubspotEurekatoMydsp.log',"a");
				// 	fwrite($fp,print_r("================Error generated at ".date("Y-m-d H:i:s")."================="."\n",1));
				// 	fwrite($fp,print_r("================Mapping: hubspotEurekatoMydsp================="."\n",1));
				// 	fwrite($fp,print_r("================Data Requested================="."\n",1));
				// 	fwrite($fp,print_r($dataTo[$value],1));
				// 	fwrite($fp,"\r\n");
				// 	fwrite($fp,print_r("================Error_msg================="."\n",1));
				// 	fwrite($fp,print_r(@$hubspotinsert,1));
				// 	fwrite($fp,"\r\n");
				// 	fwrite($fp,print_r("================================Error closed==============================="."\n",1));
				// 	fwrite($fp,"\r\n");
				// 	fwrite($fp,"\r\n");
				// 	fclose($fp);  
				// }
				
   //      	}else{
			// 	$flag = 1;
			// }				
				
			}else{
				// echo "INSERT INTO `users_duplicate_platform` (`platform_id`,`email`,`platform_name`) VALUES('$platform_id','$eurekaUserEmail','eureekkaa')";
				mysql_query("INSERT INTO `users_duplicate_platform` (`platform_id`,`email`,`platform_name`) VALUES('$platform_id','$eurekaUserEmail','eureekkaa')");
				$userData = mysql_fetch_assoc($checkUser);
				// print_r($userID); die;
				$userID = $userData['id'];
				$username = $userData['username'];
				$password = $userData['password'];
				$email = $userData['email'];
				$checkMapping =  mysql_query("SELECT * FROM `user_platform_mapping` WHERE `platform_user_id`='$platform_id' and platform_name = 'eureekkaa'");
				$count_rows = mysql_num_rows($checkMapping);
				if($count_rows == 0){
					mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$platform_id','eureekkaa')");
				}
				if($value == $last_array){
					mysql_query("INSERT INTO `users_platform_ranges` (`user_id`,`platform_id`,`platform_name`,`start_range`) VALUES('$userID','$platform_id','eureekkaaToMydsp','$set_limit')");
				
				}
			}
			
		}
				
	}
	// echo $start_limit; die;
		// $querymap = mysql_query("SELECT platform_user_id FROM `user_platform_mapping` WHERE platform_name = 'eureekkaa'");			
		// 	$checkMapping = array();
		// 	 while($map = mysql_fetch_assoc($querymap)){
		// 	 	$checkMapping[] = $map['platform_user_id'];				
		// 	}
			
		// 	$unmatchedMaPUsers = array_diff($yesUserId, $checkMapping);
		// 	// echo count($unmatchedMaPUsers)."count records";
			
		// 	if(!empty($unmatchedMaPUsers)){
		// 		$count = count($unmatchedMaPUsers);
		// 		$userdatas = array();
		// 		$i = 1;
		// 		foreach ($unmatchedMaPUsers as $key => $value) {					
		// 			$userMail = $dataToId[$value];
		// 			// echo $i. "<br />";
		// 			$checkUser = mysql_query("SELECT * FROM `users` WHERE `email`='$userMail'");
		// 			$userData = mysql_fetch_assoc($checkUser);
		// 			$userID = $userData['id'];
		// 			mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$value','eureekkaa')");
		// 			$i++;
		// 		}
		// 	}
	
			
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

	function hubspotSignup($user_id){
		$quety = mysql_query("SELECT * FROM `users` WHERE `id`='$user_id'");
		$user = mysql_fetch_assoc($quety);

		$quety1 = mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user[username]'");
		$user1 = mysql_fetch_assoc($quety1);
		// print_r($user); die;
        $data = array(
                'properties' => array(
                    array(
                        'property' => 'email',
                        'value' => $user["email"]
                    ),
                    array(
                        'property' => 'firstname',
                        'value' => @$user1["f_name"]
                    ),
                    array(
                        'property' => 'lastname',
                        'value' => @$user1["l_name"]
                    ),
                    array(
                            'property' => 'skype',
                            'value' => @$user1["im_type"].":".@$user1["im_id"]
                    ),                   
                    array(
                            'property' => 'country',
                            'value' => @$user1["country"]
                    ),                                          
                    array(
                        'property' => 'contact_type',
                        'value' => 'Advertiser'
                    ),
                    array(
                        'property' => 'credit_rate',
                        'value' => 'Approved'
                    ),
                    array(
                        'property' => 'lifecyclestage',
                        'value' => 'salesqualifiedlead'
                    ),
                    array(
                            'property' => 'product_bought',
                            'value' => ''
                        ),                                        
                )
            );

        $url = "https://api.hubapi.com/contacts/v1/contact?hapikey=add59d28-aa68-4430-93de-1424fdac34af";
        $post_json = json_encode($data);
           
        $ch = @curl_init();
        @curl_setopt($ch, CURLOPT_POST, true);
        @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
        @curl_setopt($ch, CURLOPT_URL, $url);
        @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
       
        $output = @curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_errors = curl_error($ch);
         $datas = json_decode($output);
           
        @curl_close($ch);
        return $datas;

	}			