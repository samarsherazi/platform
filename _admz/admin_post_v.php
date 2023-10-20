<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
require_once '../function.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[usertype] != 'admin'){ die(); }
if($q[id]=='') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }

if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");

$table = $_REQUEST['table'];
$wfield = $_REQUEST['wfield'];
$wvalue = $_REQUEST['wvalue'];


$select = mysql_fetch_assoc(mysql_query("SELECT * FROM `".$table."` WHERE `".$wfield."`='".$wvalue."'"));

$query = "DESCRIBE `".$table."`";
$a = mysql_query($query);

while($row=mysql_fetch_array($a)){
	$postu = '';
  $postu = $_POST["".$row[0].""];
	if(isset($postu) && $postu != $select[$row[0]] && $row[0] != 'username' && $row[0] != 'email'){
		mysql_query("UPDATE `".$table."` SET `".$row[0]."`='".$postu."' WHERE `".$wfield."`='".$wvalue."'");
	}
}

if(isset($_POST['country'])){
	mysql_query("UPDATE `users_profile` SET `country`='".$_POST['country']."' WHERE `username`='".$select['username']."'");
}

if(isset($_POST['f_name'])){
  mysql_query("UPDATE `users_profile` SET `f_name`='".$_POST['f_name']."' WHERE `username`='".$select['username']."'");
}

if(isset($_POST['l_name'])){
  mysql_query("UPDATE `users_profile` SET `l_name`='".$_POST['l_name']."' WHERE `username`='".$select['username']."'");
}

if(isset($_POST['address'])){
  mysql_query("UPDATE `users_profile` SET `address`='".$_POST['address']."' WHERE `username`='".$select['username']."'");
}

if(isset($_POST['city'])){
  mysql_query("UPDATE `users_profile` SET `city`='".$_POST['city']."' WHERE `username`='".$select['username']."'");
}

if(isset($_POST['state'])){
  mysql_query("UPDATE `users_profile` SET ` state`='".$_POST['  state']."' WHERE `username`='".$select['username']."'");
}


if(isset($_POST['zip'])){
  mysql_query("UPDATE `users_profile` SET `zip`='".$_POST['zip']."' WHERE `username`='".$select['username']."'");
}

if(isset($_POST['phone'])){
  mysql_query("UPDATE `users_profile` SET `phone`='".$_POST['phone']."' WHERE `username`='".$select['username']."'");
}

if(isset($_POST['im_type'])){
  mysql_query("UPDATE `users_profile` SET `im_type`='".$_POST['im_type']."' WHERE `username`='".$select['username']."'");
}

if(isset($_POST['im_id'])){
  mysql_query("UPDATE `users_profile` SET `im_id`='".$_POST['im_id']."' WHERE `username`='".$select['username']."'");
}


if($table == 'users'){

		$user_detail = mysql_fetch_assoc(mysql_query("SELECT `users`.*, `users`.id as user_id, `users_profile`.* FROM `users`,`users_profile` where `users`.`username`=`users_profile`.`username` and `users`.`id`='$wvalue' limit 1"));

      if($user_detail['user_id'] && $user_detail['status'] != 'Deleted'  ){

        $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccount($user_detail['user_id']);
            $c_u_json = json_encode($checkCreateUpdateHubspotAccount);
            mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$user_detail[user_id]'");                      

                       $im_type = $user_detail['im_type'];
                       $im_id = $user_detail['im_id'];

                       $data['name'] = $user_detail['username'];
                       $data['address_street'] = $user_detail['address'];
                       $data['address_city'] = $user_detail['city'];
                       $data['address_state'] = $user_detail['state'];
                       $data['address_zip'] = $user_detail['zip'];
                       $data['address_country'] = $user_detail['country'];
                       $data['phone'] = $user_detail['phone'];
                       $data['password'] = $user_detail['password'];
                       $data['password_repeat'] = $user_detail['password'];
                       $data['status'] = 'APPROVED';

                        //NEW, APPROVED, DECLINED, SUSPENDED, BLOCKED

                       if($im_type == 'Skype'){
                        $data['skype_id'] = $im_id;
                       }elseif($im_type == 'MSN'){
                        $data['msn_id'] = $im_id;
                       }elseif($im_type == 'Yahoo'){
                        $data['yahoo_id'] = $im_id;
                       }elseif($im_type == 'Icq'){
                        $data['icq_id'] = $im_id;
                       }elseif($im_type == 'AIM'){
                        $data['aim_id'] = $im_id;
                       }
                       
                       
                      $yeesshhToken  =  creatToken();
                      $eurreekkaaToken  =  creatTokenEurreekka();

                      $file = fopen('../signle_signin.log', 'a');

                      $findUserYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken&filters=search:".urlencode($user_detail[email]),array());

                      if($findUserYesshh->status == "OK"){
                        $yesshhID = key((array)$findUserYesshh->response);
                      }

                      $findUserEurreekkaa = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken&filters=search:".urlencode($user_detail[email]),array());
                      if($findUserEurreekkaa->status == "OK"){
                        $eurreekkaaID = key((array)$findUserEurreekkaa->response);
                      }
 

                      if($yesshhID){
                        $userYesshh = httpPut("https://login.yeesshh.com/admin/api/Advertiser/$yesshhID?token=$yeesshhToken",$data);


                        if($userYesshh->status == 'Error'){
                          $validationError = $userYesshh->message;   
                          $dataResponse = new stdClass;
                          $dataResponse->status = 100;
                          $dataResponse->message = $userYesshh->message;
                          echo json_encode($dataResponse);
                          exit;

                        }


                        $yesshhID = $userYesshh->response->updated[0]; 
                        if($yesshhID){
                          fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')."_________________YEEESSSHHHH_UPDATE__________________ /n");
                          fwrite($file, "_________________INPUT_STARTS_________________ /n");
                          fwrite($file, print_r($data,1));
                          fwrite($file, "_________________INPUT_ENDS__________________ /n");
                          fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
                          fwrite($file, print_r($userYesshh,1));
                        }
                        
                      }

                      if($eurreekkaaID){
                        $usereurreekkaa = httpPut("https://login.eureekkaa.com/admin/api/Advertiser/$eurreekkaaID?token=$eurreekkaaToken",$data);


                        if($usereurreekkaa->status == 'Error'){
                          $validationError = $usereurreekkaa->message;   
                          $dataResponse = new stdClass;
                          $dataResponse->status = 100;
                          $dataResponse->message = $usereurreekkaa->message;
                          echo json_encode($dataResponse);
                          exit;

                        }
                        $eurreekkaaID = $usereurreekkaa->response->updated[0];
                        if($eurreekkaaID){
                          fwrite($file, " ________________ ".date('Y-m-d h:i:s')."_________________EUURREEKKAA_UPDATE__________________ /n");
                          fwrite($file, "_________________INPUT_STARTS_________________ /n");
                          fwrite($file, print_r($data,1));
                          fwrite($file, "_________________INPUT_ENDS__________________ /n");
                          fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
                          fwrite($file, print_r($usereurreekkaa,1));
                        }
                      }

                      fclose($file);

                    }

if($user_detail['user_id'] && $user_detail['status'] == 'Deleted'  ){

        $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccountDelete($user_detail['user_id']);
            $c_u_json = json_encode($checkCreateUpdateHubspotAccount);
            mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$user_detail[user_id]'");                      

                       $im_type = $user_detail['im_type'];
                       $im_id = $user_detail['im_id'];

                       $data['name'] = $user_detail['username'];
                       $data['address_street'] = $user_detail['address'];
                       $data['address_city'] = $user_detail['city'];
                       $data['address_state'] = $user_detail['state'];
                       $data['address_zip'] = $user_detail['zip'];
                       $data['address_country'] = $user_detail['country'];
                       $data['phone'] = $user_detail['phone'];
                       $data['password'] = $user_detail['password'];
                       $data['password_repeat'] = $user_detail['password'];
                       $data['status'] = 'SUSPENDED';

                        //NEW, APPROVED, DECLINED, SUSPENDED, BLOCKED

                       if($im_type == 'Skype'){
                        $data['skype_id'] = $im_id;
                       }elseif($im_type == 'MSN'){
                        $data['msn_id'] = $im_id;
                       }elseif($im_type == 'Yahoo'){
                        $data['yahoo_id'] = $im_id;
                       }elseif($im_type == 'Icq'){
                        $data['icq_id'] = $im_id;
                       }elseif($im_type == 'AIM'){
                        $data['aim_id'] = $im_id;
                       }

                        //NEW, APPROVED, DECLINED, SUSPENDED, BLOCKED

                      $yeesshhToken  =  creatToken();
                      $eurreekkaaToken  =  creatTokenEurreekka();

                      $file = fopen('../signle_signin.log', 'a');

                      $findUserYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken&filters=search:".urlencode($user_detail[email]),array());

                      if($findUserYesshh->status == "OK"){
                        $yesshhID = key((array)$findUserYesshh->response);
                      }

                      $findUserEurreekkaa = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken&filters=search:".urlencode($user_detail[email]),array());
                      if($findUserEurreekkaa->status == "OK"){
                        $eurreekkaaID = key((array)$findUserEurreekkaa->response);
                      }
 

                      if($yesshhID){
                        $userYesshh = httpPut("https://login.yeesshh.com/admin/api/Advertiser/$yesshhID?token=$yeesshhToken",$data);     
                        $yesshhID = $userYesshh->response->updated[0]; 
                        if($yesshhID){
                          fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')."_________________YEEESSSHHHH_UPDATE__________________ /n");
                          fwrite($file, "_________________INPUT_STARTS_________________ /n");
                          fwrite($file, print_r($data,1));
                          fwrite($file, "_________________INPUT_ENDS__________________ /n");
                          fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
                          fwrite($file, print_r($userYesshh,1));
                        }
                        
                      }

                      if($eurreekkaaID){
                        $usereurreekkaa = httpPut("https://login.eureekkaa.com/admin/api/Advertiser/$eurreekkaaID?token=$eurreekkaaToken",$data);
                        $eurreekkaaID = $usereurreekkaa->response->updated[0];
                        if($eurreekkaaID){
                          fwrite($file, " ________________ ".date('Y-m-d h:i:s')."_________________EUURREEKKAA_UPDATE__________________ /n");
                          fwrite($file, "_________________INPUT_STARTS_________________ /n");
                          fwrite($file, print_r($data,1));
                          fwrite($file, "_________________INPUT_ENDS__________________ /n");
                          fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
                          fwrite($file, print_r($usereurreekkaa,1));
                        }
                      }

                      fclose($file);

                    }                    

}

$dataResponse = new stdClass;
$dataResponse->status = 200;
$dataResponse->message = "User details updated!";
echo json_encode($dataResponse);
exit;


// $return = $_SERVER['HTTP_REFERER'];
// header('location: '.$return.'');
// exit();
?>
