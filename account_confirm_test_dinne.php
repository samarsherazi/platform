<?
setcookie("PuTlogged","",time()-3600,"/",".yeesshh.com");

require_once 'config.php';
require_once 'function.php';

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

	 $gclid = "account_started.php?gclid=".$gclid."&utm_term=".$utm_term."&utm_source=".$utm_source."&utm_medium=".$utm_medium."&utm_campaign=".$utm_campaign."&hsa_cam=".$hsa_cam."&hsa_grp=".$hsa_grp."&hsa_mt=".$hsa_mt."&hsa_src=".$hsa_src."&hsa_ad=".$hsa_ad."&hsa_acc=".$hsa_acc."&hsa_net=".$hsa_net."&hsa_kw=".$hsa_kw."&hsa_tgt=".$hsa_tgt."&hsa_ver=".$hsa_ver."&hubspotutk=".$hubspotutk;
}else{
	$gclid = 'account_started.php';
}

// $token=htmlspecialchars($_REQUEST['token'],ENT_QUOTES);
// $f = mysql_fetch_assoc(mysql_query("SELECT * FROM `user_verify` WHERE `token`='$token'"));



// if($f[user_id]=='') { echo '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Token not exist or you have already confirmed your account.</div>'; die();}
$file = fopen('logs/signle_signin.log', 'a');
$f = mysql_fetch_assoc(mysql_query("SELECT `users`.*, `users`.id AS user_id, `users_profile`.* FROM `users` LEFT JOIN `users_profile` ON `users`.`username`=`users_profile`.`username` WHERE `users`.`id`='15528' LIMIT 1"));
fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')."Query /n");
fwrite($file, print_r($f,1));



if($f['user_id']){


	fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." IN USER CHECK /n");
	

	$data['name'] = $f['username'];
	$data['email'] = $f['email'];
	$data['login'] = $f['username'];
	// $data['type'] = "DIRECT";
	$data['status'] = "APPROVED";
	$data['read_only'] = false;
	$data['registered'] = '2021-4-29';
	$data['password'] = $f['password'];
	$data['password_repeat'] = $f['password'];
	$data['address_street'] = $f['address'] ? $f['address'] : '';
    $data['address_city'] = $f['city'] ? $f['city'] : '';
    $data['address_state'] = $f['state'] ? $f['state'] : '';
    $data['address_zip'] = $f['zip'] ? $f['zip'] : '';
    $data['address_country'] = $f['country'] ? $f['country'] : '';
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



	fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." DATA /n");
	fwrite($file, print_r($data,1));

	// print_r($data);exit;
	$yeesshhToken  =  creatToken();
	fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." yeesshhToken /n");
	fwrite($file, print_r($yeesshhToken,1));

	$eurreekkaaToken  =  creatTokenEurreekka();

	fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." yeesshhToken /n");
	fwrite($file, print_r($eurreekkaaToken,1));


	

	$findUserYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken&filters=search:".urlencode($f[email]),array());

		fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." findUserYesshh /n");
	fwrite($file, print_r($findUserYesshh,1));
	if($findUserYesshh->status == "OK"){
		$yesshhID = key((array)$findUserYesshh->response);
	}

	$findUserEurreekkaa = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken&filters=search:".urlencode($f[email]),array());
	
	fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." findUserEurreekkaa /n");
	fwrite($file, print_r($findUserEurreekkaa,1));
	if($findUserEurreekkaa->status == "OK"){
		$eurreekkaaID = key((array)$findUserEurreekkaa->response);
	}

 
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

	if(!$eurreekkaaID){
		$usereurreekkaa = httpPost("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken",$data);
		$eurreekkaaID = $usereurreekkaa->response->created;
		if(!$eurreekkaaID){
			fwrite($file, " ________________ ".date('Y-m-d h:i:s')."_________________EUURREEKKAA__________________ /n");
			fwrite($file, "_________________INPUT_STARTS_________________ /n");
			fwrite($file, print_r($data,1));
			fwrite($file, "_________________INPUT_ENDS__________________ /n");
			fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
			fwrite($file, print_r($userYesshh,1));
		}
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


			fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." email_content /n");
			fwrite($file, print_r($email_content,1));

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

				$emailQueueData['eq_username'] = $username;
				$emailQueueData['eq_slug'] = 'advertiser_registration';
				$emailQueueData['eq_subject'] = $e_subject;
				$emailQueueData['eq_content'] = $e_content;
				$emailQueueData['eq_to_email'] = $f['email'];
				$emailQueueData['eq_from_email'] = $e_from;
				$emailQueueData['eq_from_name'] = $e_from_name;
				$emailQueueData['eq_bcc_email'] = $e_bcc;
				$emailQueueData['eq_reply_to_email'] = $e_reply_to;

				// addDataToEailQueue($emailQueueData);
			
			}			

	if($yesshhID)
	  mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$f[user_id]','$yesshhID','my.yeesshh')");


	if($eurreekkaaID)
	  mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$f[user_id]','$eurreekkaaID','eureekkaa')");


	fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." AFTER INSERT INTO USER MAPPING /n");
	fwrite($file, print_r($yesshhID,1));
	fwrite($file, print_r($eurreekkaaID,1));

	$hubspotutk = htmlspecialchars($_REQUEST["hubspotutk"],ENT_QUOTES); 
	fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." hubspotutk /n");
	fwrite($file, print_r($hubspotutk,1));

	$checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccount($f['user_id']);

	fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." checkCreateUpdateHubspotAccount /n");
	fwrite($file, print_r($checkCreateUpdateHubspotAccount,1));
	$c_u_json = json_encode($checkCreateUpdateHubspotAccount);
	fwrite($file, print_r($c_u_json,1));

	if(isset($checkCreateUpdateHubspotAccount[vid]) && !empty($checkCreateUpdateHubspotAccount[vid])){
	mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccount[vid]' WHERE `mydsp_user_id`='$f[user_id]'");
	}else{
	mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$f[user_id]'");                  
	}

	$chekcF = createHubspotAccountutf($f['user_id'],$hubspotutk);
	fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')." chekcF /n");
	fwrite($file, print_r($chekcF,1));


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
	// print($f);exit;	
	fclose($file);
	header('location: '.$gclid);

}else {

	echo '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> User not found in our records.</div>';
}

// header('location: account_just_registered.php');

print($f);exit;
?>


