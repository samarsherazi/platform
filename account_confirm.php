<?
session_start();
date_default_timezone_set('America/Los_Angeles');
setcookie("PuTlogged","",time()-3600,"/",".yeesshh.com");
setcookie("FirstPop","",time()-3600,"/",".yeesshh.com");
require_once 'config.php';
require_once 'function.php';
$ip= "";
 function get_client_ip() {
	    $ipaddress = '';
	    if (getenv('HTTP_CLIENT_IP'))
	        $ipaddress = getenv('HTTP_CLIENT_IP');
	    else if(getenv('HTTP_X_FORWARDED_FOR'))
	        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
	    else if(getenv('HTTP_X_FORWARDED'))
	        $ipaddress = getenv('HTTP_X_FORWARDED');
	    else if(getenv('HTTP_FORWARDED_FOR'))
	        $ipaddress = getenv('HTTP_FORWARDED_FOR');
	    else if(getenv('HTTP_FORWARDED'))
	       $ipaddress = getenv('HTTP_FORWARDED');
	    else if(getenv('REMOTE_ADDR'))
	        $ipaddress = getenv('REMOTE_ADDR');
	    else
	        $ipaddress = 'UNKNOWN';
	    return $ipaddress;
	}
 $ip = get_client_ip();

function safe_string($value){
	$search = array("\\",  "\x00", "\n",  "\r",  "'",  '"', "\x1a");
	$replace = array("\\\\","\\0","\\n", "\\r", "\'", '\"', "\\Z");

	return str_replace($search, $replace, $value);
}
if(isset($_GET['gclid']) || isset($_GET['utm_term']) || isset($_GET['utm_source']) || isset($_GET['utm_medium']) || isset($_GET['utm_campaign']) 
	|| isset($_GET['hsa_cam']) || isset($_GET['hsa_grp']) || isset($_GET['hsa_mt']) || isset($_GET['hsa_src']) || isset($_GET['hsa_ad']) 
	|| isset($_GET['hsa_acc']) || isset($_GET['hsa_net']) || isset($_GET['hsa_kw']) || isset($_GET['hsa_tgt']) || isset($_GET['hsa_ver']) || isset($_GET['hubspotutk']) ){

	$gclid = safe_string($_GET['gclid'],ENT_QUOTES);
	$utm_term = safe_string($_GET['utm_term'],ENT_QUOTES);
	$utm_source = safe_string($_GET['utm_source'],ENT_QUOTES);
	$utm_medium = safe_string($_GET['utm_medium'],ENT_QUOTES);
	$utm_campaign = safe_string($_GET['utm_campaign'],ENT_QUOTES);
	$hsa_cam = safe_string($_GET['hsa_cam'],ENT_QUOTES);
	$hsa_grp = safe_string($_GET['hsa_grp'],ENT_QUOTES);
	$hsa_mt = safe_string($_GET['hsa_mt'],ENT_QUOTES);
	$hsa_src = safe_string($_GET['hsa_src'],ENT_QUOTES);
	$hsa_ad = safe_string($_GET['hsa_ad'],ENT_QUOTES);
	$hsa_acc = safe_string($_GET['hsa_acc'],ENT_QUOTES);
	$hsa_net = safe_string($_GET['hsa_net'],ENT_QUOTES);
	$hsa_kw = safe_string($_GET['hsa_kw'],ENT_QUOTES);
	$hsa_tgt = safe_string($_GET['hsa_tgt'],ENT_QUOTES);
	$hsa_ver = safe_string($_GET['hsa_ver'],ENT_QUOTES);
	$hubspotutk = safe_string($_GET['hubspotutk'],ENT_QUOTES);

	 $gclid = "wizard?gclid=".$gclid."&utm_term=".$utm_term."&utm_source=".$utm_source."&utm_medium=".$utm_medium."&utm_campaign=".$utm_campaign."&hsa_cam=".$hsa_cam."&hsa_grp=".$hsa_grp."&hsa_mt=".$hsa_mt."&hsa_src=".$hsa_src."&hsa_ad=".$hsa_ad."&hsa_acc=".$hsa_acc."&hsa_net=".$hsa_net."&hsa_kw=".$hsa_kw."&hsa_tgt=".$hsa_tgt."&hsa_ver=".$hsa_ver."&hubspotutk=".$hubspotutk;
}else{
	$gclid = '/wizard';
}

$token=htmlspecialchars($_REQUEST['token'],ENT_QUOTES);
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `user_verify` WHERE `token`='$token'"));



if($f[user_id]=='') { echo '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Token not exist or you have already confirmed your account.</div>'; die();}

$f = mysql_fetch_assoc(mysql_query("SELECT `users`.*, `users`.id AS user_id, `users_profile`.* FROM `users` LEFT JOIN `users_profile` ON `users`.`username`=`users_profile`.`username` WHERE `users`.`id`='$f[user_id]' LIMIT 1"));

if($f['user_id']){

	$data['name'] = $f['username'];
	$data['email'] = $f['email'];
	$data['login'] = $f['username'];
	// $data['type'] = "DIRECT";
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


	$dataAdn['fname'] = $dataAdn['lname']= $f['username'];
	$dataAdn['email'] = $f['email'];
	$dataAdn['password'] =  $f['password'];
	$dataAdn['address'] = $f['address'] ? $f['address'] : '';
    $dataAdn['city'] = $f['city'] ? $f['city'] : '';
    $dataAdn['state'] = $f['state'] ? $f['state'] : '';
    $dataAdn['postal_code'] =  $f['zip'] ? $f['zip'] : '';
    $dataAdn['country'] =$f['country'] ? $f['country'] : '';
    

	$dataAdn['user-agent'] ='ysh-api-req';
    $dataAdn['address'] = $f['address'] ? $f['address'] : 'address';
    $dataAdn['city'] = $f['city'] ? $f['city'] : 'city';
    $dataAdn['state'] = $f['state'] ? $f['state'] : 'state';
    $dataAdn['postal_code'] =  $f['zip'] ? $f['zip'] : 'postal_code';
    $dataAdn['country'] =  $f['country'] ? strtoupper($f['country']) : 'country';
	$dataAdn['status'] =2;
	$dataAdn['balance_a'] =0;                                                                 
	$dataAdn['company'] ='';
	$dataAdn['balance_p'] =0;
	$dataAdn['ref'] =0;
	$dataAdn['registered'] =date("Y-m-d H:i:s");
	$dataAdn['last_online'] =date("Y-m-d H:i:s");
	$dataAdn['uflags'] =json_encode(["publisher"=>0,"advertiser"=>1]);
	$dataAdn['adv_info'] =json_encode(["modules"=>[]]);
	$dataAdn['pub_info'] =json_encode(["modules"=>[]]);
	$dataAdn['oid'] =3;
	$dataAdn['ip'] = $f['ip'];
	$dataAdn['tz'] ="America/Los_Angeles";



   /* if($f['im_type'] == 'Skype'){
    	$data['skype_id'] = $f['im_id'];
    }elseif($f['im_type'] == 'MSN'){
    	$data['msn_id'] = $f['im_id'];
    }elseif($f['im_type'] == 'Yahoo'){
        $data['yahoo_id'] = $f['im_id'];
    }elseif($f['im_type'] == 'Icq'){
        $data['icq_id'] = $f['im_id'];
    }elseif($f['im_type'] == 'AIM'){
        $data['aim_id'] = $f['im_id'];
    }*/



	
	// print_r($data);exit;
	$yeesshhToken  =  creatToken();
	// $eurreekkaaToken  =  creatTokenEurreekka();


	$file = fopen('/logs/signle_signin.log', 'a');

	$findUserYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken&filters=search:".urlencode($f[email]),array());
	if($findUserYesshh->status == "OK"){
		$yesshhID = key((array)$findUserYesshh->response);
	}

	// $findUserEurreekkaa = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken&filters=search:".urlencode($f[email]),array());
	// if($findUserEurreekkaa->status == "OK"){
	// 	$eurreekkaaID = key((array)$findUserEurreekkaa->response);
	// }

 
	if(!$yesshhID){
		$userYesshh = httpPost("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken",$data);

		$yesshhID = $userYesshh->response->created;
		if(!$yesshhID){
			fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')."_________________YEEESSSHHHH__________________ /n");
			fwrite($file, "_________________INPUT_STARTS_________________ /n");
			fwrite($file, print_r($data,1));
			fwrite($file, "_________________INPUT_ENDS__________________ /n");
			fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
			fwrite($file, print_r($userYesshh,1));
		}
		
	}

	// if(!$eurreekkaaID){
	// 	$usereurreekkaa = httpPost("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken",$data);
	// 	$eurreekkaaID = $usereurreekkaa->response->created;
	// 	if(!$eurreekkaaID){
	// 		fwrite($file, " ________________ ".date('Y-m-d h:i:s')."_________________EUURREEKKAA__________________ /n");
	// 		fwrite($file, "_________________INPUT_STARTS_________________ /n");
	// 		fwrite($file, print_r($data,1));
	// 		fwrite($file, "_________________INPUT_ENDS__________________ /n");
	// 		fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
	// 		fwrite($file, print_r($userYesshh,1));
	// 	}
	// }

	fclose($file);
	
	
		function httpPostMain($url,$data){

	        $post_json = json_encode($data);
	        print_r($post_json);
	        $ch = @curl_init();
	        @curl_setopt($ch, CURLOPT_POST, true);
	        @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
	        @curl_setopt($ch, CURLOPT_URL, $url);
	        @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
	        @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	       
	        $output = @curl_exec($ch);
	        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
	        $curl_errors = curl_error($ch);

	           
	        // echo "<br> Output <br>";
	         // print_r($output);exit;
	        @curl_close($ch);

	        return json_decode($output);
	      
	    }
		
		$myfile = fopen('logs/AdvertisersignupAdn.log', 'a');
		fwrite($myfile, "______ Adn APi DATA_________________ /n");
	    fwrite($myfile, print_r($dataAdn,1));
		
		$userdataAdn1 = httpPostMain("https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/users/create",$dataAdn);
		
		//echo "here";
		//echo "<pre>";
		//print_r($userdataAdn1);
		
		 fwrite($myfile, "______  Response_________________ /n");
		fwrite($myfile, print_r($userdataAdn1,1));
		fclose($myfile);
		
		
	
		
		
		if($userdataAdn1->status == '' || empty($userdataAdn1->status)){
			//$adnID = 2;
		}
		 
		 
		if($userdataAdn1->status == '1'){
			$adnID = $userdataAdn1->data->entry_id;	
			 if( $adnID == '0'){
			      $adnID = 3;
			  }
		}
	
	   if(isset($adnID)){
	    //echo "INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$f[user_id]','$adnID','adn')";
		mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$f[user_id]','$adnID','adn')");
		}
	
		$username = $f['username'] ? $f['username'] : '';
		$f_name = $f['f_name'] ? $f['f_name'] : $username;
		$l_name = $f['l_name'] ? $f['l_name'] : $username;

		if($username == $f_name && $l_name == $username){
			$f_name_l_name = $username;
		}else{
			$f_name_l_name = $f_name.' '.$l_name;
		}

			$emailQueueData=array();
			$email_content = getEmailContent('advertiser_registration');

			if($email_content){

				$e_subject = $email_content["e_subject"] ? $email_content["e_subject"] : '';
			    $e_content = $email_content["e_content"];
			    $e_from = $email_content["e_from"] ? $email_content["e_from"] : '';
			    $e_from_name = $email_content["e_from_name"];
			    $e_bcc = $email_content["e_bcc"];
			    $e_from_name = $email_content["e_from_name"] ? $email_content["e_from_name"] : '';
			    $e_reply_to = $email_content["e_reply_to"] ? $email_content["e_reply_to"] : '';

		        $e_content = str_replace('{F_NAME_L_NAME}',$f_name_l_name,$e_content);
		        $e_content = str_replace('{USERNAME}',$f_name_l_name,$e_content);
		        $e_content = str_replace('{USER_LOGIN}',$f_name_l_name,$e_content);
				$e_content = str_replace('{PASSWORD}',$f['password'],$e_content);
				
				$emailQueueData['eq_username'] = $username;
				$emailQueueData['eq_slug'] = 'advertiser_registration';
				$emailQueueData['eq_subject'] = $e_subject;
				$emailQueueData['eq_content'] = $e_content;
				$emailQueueData['eq_to_email'] = $f['email'];
				$emailQueueData['eq_from_email'] = $e_from;
				$emailQueueData['eq_from_name'] = $e_from_name;
				$emailQueueData['eq_bcc_email'] = $e_bcc;
				$emailQueueData['eq_reply_to_email'] = $e_reply_to;

				addDataToEailQueue($emailQueueData);
			
			}			

	if($yesshhID)
	  mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$f[user_id]','$yesshhID','my.yeesshh')");


	if($eurreekkaaID)
	  mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$f[user_id]','$eurreekkaaID','eureekkaa')");


	$hubspotutk = htmlspecialchars($_REQUEST["hubspotutk"],ENT_QUOTES); 
	$checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccount($f['user_id']);
	$c_u_json = json_encode($checkCreateUpdateHubspotAccount);

	if(isset($checkCreateUpdateHubspotAccount[vid]) && !empty($checkCreateUpdateHubspotAccount[vid])){
	mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccount[vid]' WHERE `mydsp_user_id`='$f[user_id]'");
	}else{
	mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$f[user_id]'");                  
	}

	createHubspotAccountutf($f['user_id'],$hubspotutk);

	// if($yesshhID){
	//   mysql_query("UPDATE `user_platform_mapping` SET `platform_user_id` = '$yesshhID',  WHERE `mydsp_user_id` = '$f[user_id]' AND `platform_name` = 'my.yeesshh'");
	// }

	// if($eurreekkaaID){
	//   mysql_query("UPDATE `user_platform_mapping` SET `platform_user_id` = '$eurreekkaaID' WHERE `mydsp_user_id` = '$f[user_id]' AND `platform_name` = 'eureekkaa'");
	// }

	$verify_date = date("Y-m-d");
	mysql_query("UPDATE users SET status = 'Active', verify_date = '$verify_date' WHERE id='$f[user_id]'");
	mysql_query("DELETE FROM `user_verify` WHERE `token`='$token'");

	// $f = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$f[id]'"));
	$user = base64_encode($f['username']);
	if($remember=='1') { $rtime = time()+(30*86400); } else { $rtime = time()+86400; }
	setcookie("PuTlogged",$user,$rtime,"/",".yeesshh.com");
	
	setcookie("PUTemail",$f['email'],time()+2592000,"/",".yeesshh.com");
	setcookie("PUTemail",$f['email'],time()+2592000,"/",".popeyeads.net");
	setcookie("FirstPop",'firstpop',time()+2592000,"/",".yeesshh.com");
	setcookie("ForceCampaign",'wizard',time()+2592000,"/",".yeesshh.com");
    setcookie("campaignexist",'campaignexist',time()+2592000,"/",".yeesshh.com"); ?>
   <script>ym(89472561,'reachGoal','signupconfirmed'); </script>
   <?php
	// print($f);exit;	
	   header('location: '.$gclid);
	 //header('location: https://mydsp.yeesshh.com/campaign_wizard.php');
}else {

	echo '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> User not found in our records.</div>';
}

// header('location: account_just_registered.php');

print($f);exit;
?>
<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(89472561, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/89472561" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->

