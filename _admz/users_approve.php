<?
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../function.php';
require_once __DIR__ . '/../app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

if($user_details['usertype']!='admin') { header('location: /logout.php'); die(); }
if($user_details['ip']!=$_SERVER['REMOTE_ADDR']) { header('location: /logout.php'); die(); }

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

$stdate = date("Ymd");
$ref = $_SERVER['HTTP_REFERER'];

$cid = (int)$_REQUEST['id'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$cid'"));

if($f[username]=='') { header('location: '.$ref.''); die(); }
if($f[status]=='Active') { echo "User is already activated."; die(); }
mysql_query("UPDATE `users` SET `status`='Active' WHERE `id`='$cid'");


if($f['id'] && $f['status'] == 'Unverified'){

	$data['name'] = $f['username'];
	$data['email'] = $f['email'];
	$data['login'] = $f['username'];
	$data['type'] = "DIRECT";
	$data['status'] = "APPROVED";
	$data['read_only'] = false;
	$data['password'] = $f['password'];
	$data['password_repeat'] = $f['password'];

	// print_r($data);exit;
	$yeesshhToken  =  creatToken();
	$eurreekkaaToken  =  creatTokenEurreekka();


	$file = fopen('../signle_signin.log', 'a');

	$findUserYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken&filters=search:$f[email]",array());
	if($findUserYesshh->status == "OK"){
		$yesshhID = key((array)$findUserYesshh->response);
	}

	$findUserEurreekkaa = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken&filters=search:$f[email]",array());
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

	fclose($file);

	if($yesshhID)
	  mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$f[id]','$yesshhID','my.yeesshh')");


	if($eurreekkaaID)
	  mysql_query("INSERT INTO `user_platform_mapping` (`mydsp_user_id`,`platform_user_id`,`platform_name`) VALUES('$f[id]','$eurreekkaaID','eureekkaa')");




	mysql_query("DELETE FROM `user_verify` WHERE `user_id`='$f[id]'");

	$checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccount($f['id']);
               


	$user = base64_encode($f['username']);
	if($remember=='1') { $rtime = time()+(30*86400); } else { $rtime = time()+86400; }
	setcookie("PuTlogged",$user,$rtime,"/");
	header('location: account_started.php');

}


$text = '
Your account with <b>myDSP</b> has been activated.
<br>
<br>
----------------------<br>
This is an automated email.<br>
Please do not reply.
';

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: myDSP<no-reply@yeesshh.com>' . "\r\n" .
		    'Reply-To: no-reply@yeesshh.com' . "\r\n" .
		    'X-Mailer: PHP/' . phpversion();
mail($f[email],'Your account has been activated',$text,$headers);



echo "User has been activated";
?>