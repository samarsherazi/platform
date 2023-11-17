<?
die();
error_reporting(e_all);
date_default_timezone_set('America/Los_Angeles');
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


$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");
$str_error = "";


$limituser = 15;
if($_GET['userslimit']){

   $limituser = $_GET['userslimit'];

}

//we are autoapproving all campaigns which are currently pending and the advertiser is set to auto_approve_campaigns to TRUE
//since the campaign was never live it is being set tu Paused
$sql = "SELECT  users_profile.*,users.*, users.id as user_id FROM `user_platform_mapping` LEFT JOIN users ON users.id = user_platform_mapping.mydsp_user_id LEFT JOIN users_profile ON users_profile.username = users.username WHERE mydsp_user_id  IN (SELECT mydsp_user_id FROM `user_platform_mapping` WHERE `platform_user_id` = '5' AND `platform_name` = 'adn' ) AND mydsp_user_id IN (SELECT users.id FROM `users` WHERE users.id = user_platform_mapping.mydsp_user_id AND `ip` = '' )GROUP BY mydsp_user_id LIMIT ".$limituser;





$userDataRows = mysql_query($sql);
$usermapped = array();
$file = fopen('logs/29_oct_Cron_sync_log.log', 'a');
	fwrite($file, "/n______________ ".date('Y-m-d h:i:s')."____________Cron user sync start __________________ /n");
while($f=mysql_fetch_assoc($userDataRows)){

    $usermapped[$f['user_id']] =  $f['email'];
	$dataAdn['fname'] = $dataAdn['lname']= $f['username'];
	$dataAdn['email'] = $f['email'];
	$dataAdn['password'] =  $f['password'];

    

	$dataAdn['user-agent'] ='ysh-api-req';
    $dataAdn['address'] = $f['address'] ? $f['address'] : 'XX';
    $dataAdn['city'] = $f['city'] ? $f['city'] : 'XX';
    $dataAdn['state'] = $f['state'] ? $f['state'] : 'XX';
    $dataAdn['postal_code'] =  $f['zip'] ? $f['zip'] : 'XX';
    $dataAdn['country'] =  $f['country'] ? strtoupper($f['country']) : 'XX';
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
    $dataAdn['ip'] = $f['ip'] ? $f['ip'] : 'XX';
	$dataAdn['tz'] ="America/Los_Angeles";
	
	
	
	
	
	
	fwrite($file, "______ Adn APi DATA_________________ /n");
	fwrite($file, print_r($dataAdn,1));
	$userdataAdn1 = httpPostMain("https://clients.yeesshh.com/api/v1/PP1rZXSaVgjLYZqYjcK5CGLfZf8E5tAtiEyI7AibLKwCe8S5XQP1rZo4MrQz1HJhbyLBXrwgP3rZP3rZ/users/create",$dataAdn);
		echo "ADN API RESPONSE=====";
		echo "<pre>";
		print_r($userdataAdn1);
		
		
		
		
		 // $userdataAdn1 = new stdClass;
		  //$userdataAdn1->status = 1;
		  //$final = new stdClass;
		  //$final->entry_id = 0;
		  //$userdataAdn1->data = $final;
		 fwrite($file, "______ Adn APi Response_________________ /n");
		fwrite($file, print_r($userdataAdn1,1));
		
		if($userdataAdn1->status == '' || empty($userdataAdn1->status)){
			$adnID = 5;
		}
		 
		if($userdataAdn1->status == '1'){
			$adnID = $userdataAdn1->data->entry_id;	
			// if( $adnID == '0'){
			    // $adnID = 3;
			// }
		}
        if( $adnID != 5 ){
		if(isset($adnID))


	  		mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$f[user_id]','$adnID','adn')");

		
		   $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccountAdnSync($f['user_id'],$adnID);
		//$checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccountAdnSync($f['user_id']);
		
			$c_u_json = json_encode($checkCreateUpdateHubspotAccount);
	
			//echo "<pre>";
			//print_r($checkCreateUpdateHubspotAccount);
			//echo $checkCreateUpdateHubspotAccount[vid];

			if(isset($checkCreateUpdateHubspotAccount[vid]) && !empty($checkCreateUpdateHubspotAccount[vid])){
				//echo "Update";
			mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccount[vid]' WHERE `mydsp_user_id`='$f[user_id]'");
			}else{
			//echo "UPADTE12";
			mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$f[user_id]'");                  
			}
			 //echo "$f[user_id]";
			 //echo "<br>";
			 //echo 'Hubspotid='.$checkCreateUpdateHubspotAccount[vid];
			//exit;
		//print_r($checkCreateUpdateHubspotAccount);
		}else{
			echo "again update error";
			echo "UPDATE `user_platform_mapping` SET `platform_name` = 'adn', platform_user_id = '4' WHERE `mydsp_user_id`='$f[user_id]' AND `platform_name` = 'adn' AND `platform_user_id` = '5'";
			mysql_query("UPDATE `user_platform_mapping` SET `platform_name` = 'adn', platform_user_id = '4' WHERE `mydsp_user_id`='$f[user_id]' AND `platform_name` = 'adn' AND `platform_user_id` = '5'"); 
		}
	

}	
	 fwrite($file, "______ User MApped DATA_________________ /n");
		fwrite($file, print_r($usermapped,1));
    fclose($file);
	function httpPostMain($url,$data){

	        $post_json = json_encode($data);
	        //print_r($post_json);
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





echo "<pre>";
print_r($usermapped);
echo "k $str_error";
?>