<h2>// User that present in MyDsp but missing in Eureekkaa</h2>
<?php
require_once 'config.php';
require_once 'function.php';

$getStartLimit  = mysql_query("SELECT start_range FROM `users_platform_ranges` where platform_name='mydspToEurekaa' order by start_range desc limit 1");
$numrows = mysql_num_rows($getStartLimit);
if($numrows == 0){
	$start_limit = 0;
	$range = 200;

}else{
	$uselmt = mysql_fetch_assoc($getStartLimit);
	$start_limit = $uselmt['start_range'];
	$range  = $uselmt['start_range'] + 200;
}

// User preesent in dsp but missing in yes and yurekka
$query = mysql_query("SELECT `users`.* FROM `users` limit $start_limit, 200");
	// echo "<pre>";
	$dsp = array();
	$dspId = array();
	$dataTo =array();
	 while($dspUsers = mysql_fetch_assoc($query)){
	 	$dsp[] = $dspUsers['email'];
	 	$dataTo[$dspUsers['email']] = $dspUsers;
	} 
	echo "<pre>";
	
	$eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
	
	$getEurekaToken = hitCurl($eureka_login);
	if(!empty($getEurekaToken)){
		$eurekauser = array();
		$eurekauserData = array();
		for($i=1;$i<=$range;$i++){
			if($i == 1){
				$eurekausersApi = "https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getEurekaToken."&range=".$start_limit."-200";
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
			// 			$eurekauser[] = strtolower($value['email']);
			// 		}
			// 	}
			// }
		}		
	}

		
		// $unmatchedEurekaUsers = array_udiff($dsp, $eurekauser, 'strcasecmp');  // User that present in dsp but missing in eureka need to 

		$totalDspUsers = count($dsp);
		$unmatchedEurekaUsers = array_diff($dsp, $eurekauser);  // User that present in dsp but missing in eureka need to insert in Eureka
		echo "<pre>";
	// 	echo "four";
	print_r($unmatchedEurekaUsers); 
		if(empty($unmatchedEurekaUsers) && !empty($dsp)){
			$set_limit = $start_limit + 200;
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
			mysql_query("INSERT INTO `users_platform_ranges` (`platform_name`,`start_range`) VALUES ('mydspToEurekaa','$set_limit')"); 
		}
	
		$last_array = end($unmatchedEurekaUsers);
		if(!empty($unmatchedEurekaUsers)){
			$count = ($totalDspUsers % 200 == 0) ? 200 : $totalDspUsers;	
			// echo count($unmatchedEurekaUsers); 
			$i=1;
			foreach ($unmatchedEurekaUsers as $key => $value) {
				$set_limit = ($value == $last_array) ? $start_limit+$count : 0;
				$userID = $dataTo[$value]['id'];

				$f = mysql_fetch_assoc(mysql_query("SELECT `users`.*, `users`.id AS user_id, `users_profile`.* FROM `users` LEFT JOIN `users_profile` ON `users`.`username`=`users_profile`.`username` WHERE `users`.`id`=".$userID." LIMIT 1"));
				// echo $i. "<br >";
				
				$data['name'] = $dataTo[$value]['username'];
				$data['email'] = $dataTo[$value]['email'];
				$data['login'] = $dataTo[$value]['username'];	
				$data['type'] = "DIRECT";
				$data['status'] = "APPROVED";	
				$data['registered'] = date('Y-m-d h:i');	
				$data['read_only'] = false;
				$data['password'] = $f['password'];
				$data['password_repeat'] = $f['password'];
				$data['address_street'] = $f['address'] ? $f['address'] : '';
				$data['address_city'] = $f['city'] ? $f['city'] : '';
				$data['address_state'] = $f['state'] ? $f['state'] : '';
				$data['address_zip'] = $f['zip'] ? $f['zip'] : '';
				$data['address_country'] = $f['country'] ? strtolower($f['country']) : 'es';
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
				
				// $addOneUser = mysql_query("SELECT * FROM `platform_single_record_insertion` WHERE type ='mydspToEureekka'");
				// if(mysql_num_rows($addOneUser) == 0){
				// 	$flag = 0;
				$findUserEurreekkaa = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$getEurekaToken&filters=search:".urlencode($data['email']),array());
				if($findUserEurreekkaa->status == "OK"){
					$eurekaID = key((array)$findUserEurreekkaa->response);
				}
				if(!$eurekaID){
					print_r($data); 
					$userEureeka = httpPost("https://login.eureekkaa.com/admin/api/Advertiser?token=$getEurekaToken",$data);
					$eurekaID = $userEureeka->response->created;
					print_r($userEureeka);
					if($userEureeka->status=="Error"){
						mysql_query("INSERT INTO `mapping_user_errors` (`email`,`username`,`error_message`,`platform_name`) VALUES('$data[email]','$data[login]','$userEureeka->message','eureka')");
					}
					// if(strpos($userEureeka->message, 'password') !== false){
					// 	$data['password'] = "NEEDTOCHANGE";
					// 	$data['password_repeat'] = "NEEDTOCHANGE";
					// 	$userEureeka = httpPost("https://login.eureekkaa.com/admin/api/Advertiser?token=$getEurekaToken",$data);
					// 	$eurekaID = $userEureeka->response->created;
					// 	mysql_query("update users set password_change_platform = 1 where email = '".$data[email]."'");
					// }
					echo "Insert Eureka ID ".$eurekaID."<br />"; 
					if($eurekaID){
						// mysql_query("INSERT INTO `platform_single_record_insertion` (`user_id`,`email`,`type`) VALUES('$eurekaID','$data[email]','mydspToEureekka')");
						$checkMapping =  mysql_query("SELECT * FROM `user_platform_mapping` WHERE `platform_user_id`='$eurekaID' and platform_name = 'eureekkaa'");
						$count_rows = mysql_num_rows($checkMapping);
						if($count_rows == 0){
							mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$eurekaID','eureekkaa')");
						}

						// mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$eurekaID','eureekkaa')");
						// sendNewPasswordMail($data['login'], $data['password'], $data['email']);
						

					}else{
						$fp = fopen('logs/mydsptoeureka.log',"a");
						fwrite($fp,print_r("================Error generated at ".date("Y-m-d H:i:s")."================="."\n",1));
						fwrite($fp,print_r("================Mapping: MydspToEureeka================="."\n",1));
						fwrite($fp,print_r("================Data Requested================="."\n",1));
						fwrite($fp,print_r($dataTo[$value],1));
						fwrite($fp,"\r\n");
						fwrite($fp,print_r("================Error_msg================="."\n",1));
						fwrite($fp,print_r(@$userEureeka,1));
						fwrite($fp,"\r\n");
						fwrite($fp,print_r("================================Error closed==============================="."\n",1));
						fwrite($fp,"\r\n");
						fwrite($fp,"\r\n");
						fclose($fp);  
					}
				}

				if($value == $last_array){

						mysql_query("INSERT INTO `users_platform_ranges` (`user_id`,`platform_id`,`platform_name`,`start_range`) VALUES('$userID','$eurekaID','mydspToEurekaa','$set_limit')");
						
					}
					
					
				// }else{
				// 	$flag = 1;
				// }

				// $checkUsers =  mysql_query("SELECT * FROM `eureka_users` WHERE `email`='$data[name]'");
				// $count_rows = mysql_num_rows($checkUsers);
				// if($count_rows==0){
				// 	if($flag == 1){
				// 		mysql_query("INSERT INTO `eureka_users` (`name`,`email`,`login`,`type`,`status`,`read_only`,`password`, `password_repeat`) VALUES('$data[name]','$data[email]','$data[name]','DIRECT','APPROVED','$data[read_only]','$data[password]', '$data[password]')");
				// 		$platform_user_id = mysql_insert_id();
				// 		if($platform_user_id > 0){
				// 			mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$userID','$platform_user_id','eureekkaa')");
				// 		}
				// 	}
				// }

				// $addOneUsers = mysql_query("SELECT * FROM `platform_single_record_insertion` WHERE type ='hubspotFrommydspToEureka'");
				// if(mysql_num_rows($addOneUsers) == 0){
				// // die('sdas');
				// $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccountSignup($userID);
				// if(isset($checkCreateUpdateHubspotAccount[vid]) && !empty($checkCreateUpdateHubspotAccount[vid])){
				// 	mysql_query("INSERT INTO `platform_single_record_insertion` (`user_id`,`email`,`type`) VALUES('$checkCreateUpdateHubspotAccount[vid]','$data[email]','hubspotFrommydspToEureka')");
				// }else{
				// 	$fp = fopen('logs/hubspotFrommydspToEureka.log',"a");
				// 	fwrite($fp,print_r("================Error generated at ".date("Y-m-d H:i:s")."================="."\n",1));
				// 	fwrite($fp,print_r("================Mapping: hubspotFrommydspToEureka================="."\n",1));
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
				
    //     	}
				
				$i++;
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