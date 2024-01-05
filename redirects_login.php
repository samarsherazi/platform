<?php
session_start();

require_once 'eureeka_outh_unique_flow.php';
require_once 'yessh_outh_unique_flow.php';
require_once 'config.php';
require_once 'function.php';
if(!(isset($_COOKIE['PuTlogged']))){ die(); }

if($_COOKIE['PuTlogged']==''){ die(); }

setcookie("FirstPop",null,-1,"/",".yeesshh.com");
setcookie("ForceCampaign",null,-1,"/",".yeesshh.com");
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$user_id = $q['id'];
$username = $q['username'];
$password = $q['password'];
function logRequestResponse($title, $response, $username){
	$ip = _get_client_ip();
	$logMessage = "Request made from IP: '$ip' with Username: $username\n ";
	$logMessage .= "Title for Log: '.$title\n ";
	$logMessage .= "Response:\n" . print_r($response, true) . "\n";
	error_log($logMessage, 3, "logs/redirects_login.log");
}
function _get_client_ip(){
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if (getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if (getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if (getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if (getenv('HTTP_FORWARDED'))
            $ipaddress = getenv('HTTP_FORWARDED');
        else if (getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
}
logRequestResponse('25: Request Started','', $username);
if($_GET['type'] == 'eurreka'){
	setcookie("ForceCampaign",null,-1,"/",".yeesshh.com");
	$checkAccesToken  = mysql_fetch_assoc(mysql_query("SELECT * FROM `eurreka_outh_tokens` WHERE `user_id`='$user_id' "));

        if(empty($checkAccesToken)){
        	$outhTokenrequest = new Outheurekka();
			$outhTokens =$outhTokenrequest->create_tokens($username,$password);
			if(isset($outhTokens->error)){
				header("Location:https://platform.yeesshh.com/login.php");
				exit;
			}
	       ///    Insert the  outh tokens //
	        mysql_query("INSERT INTO `eurreka_outh_tokens` (`access_token`,`refresh_token`,`device_token`,`expire_refersh_token`,`expire_access_token`,`user_id`) VALUES('$outhTokens->accessToken','$outhTokens->refreshToken','$outhTokens->deviceToken','$outhTokens->refreshTokenExpires','$outhTokens->accessTokenExpires','$user_id')");
	        $accessTokenRequestEureeka = $outhTokens->accessToken;
        }else{
        	list($msec, $sec) = explode(' ', microtime());
			$currenttime = $sec.substr($msec, 2, 3); // '1491536422147

			$acessExpire = $checkAccesToken['expire_access_token'];
			$refreshExpire = $checkAccesToken['expire_refersh_token'];
			$refresh_token = $checkAccesToken['refresh_token'];
			if ($currenttime < $acessExpire) {	
				$accessTokenRequestEureeka = $checkAccesToken['access_token'];
			}else{
				if($currenttime < $refreshExpire){
				   /// use refresh token to genearte the access token//
					$outhTokenrequest = new Outheurekka();
					$outhNewTokens = $outhTokenrequest->refresh_eureka_token($refresh_token);
				   
                    ///  update the acess token //
	                 mysql_query("UPDATE `eurreka_outh_tokens` SET `access_token`='$outhNewTokens->accessToken', `expire_refersh_token`='$outhNewTokens->refreshTokenExpires',`expire_access_token`='$outhNewTokens->accessTokenExpires', WHERE `user_id`='$user_id'");
	                 $accessTokenRequestEureeka = $outhNewTokens->accessToken;	        
				}else{						
					  $outhTokenrequest = new Outheurekka();
					  $outhTokens =$outhTokenrequest->create_tokens($username,$password);
	                  mysql_query("UPDATE `eurreka_outh_tokens` SET `access_token`='$outhTokens->accessToken',`refresh_token`='$outhTokens->refreshToken',`device_token`='$outhTokens->deviceToken', `expire_refersh_token`='$outhTokens->refreshTokenExpires',`expire_access_token`='$outhTokens->accessTokenExpires' WHERE `user_id`='$user_id'");
	                   $accessTokenRequestEureeka = $outhTokens->accessToken;	            
				}
			}
        }
        //$sucessurl = 'https://push.eureekkaa.com/advertiser/new-campaign/push?name='.$_GET['name'];
           echo  $accessTokenRequestEureeka;
         $finalsucessurl = urlencode($_GET['redirectUrl']);
		 
         echo "<br>";
		 echo $loginEurrekaLogin = "https://push.eureekkaa.com/advertiser/api/oauth/check?accessToken=".$accessTokenRequestEureeka."&successURI=".$finalsucessurl."&failURI=https%3A%2F%2Fmydsp.yeesshh.com%2Flogin.php";
		if($loginEurrekaLogin){    
		    setcookie("campaignexist",null,-1,"/",".yeesshh.com");
                //unset($_SESSION['campaignexist']);
              header("Location:$loginEurrekaLogin");
          }
        exit;
}
////     for yeesshhhh   //
if($_GET['type'] == 'yeesshh'){
    
       setcookie("ForceCampaign",null,-1,"/",".yeesshh.com");
		$checkYeeshAccesToken  = mysql_fetch_assoc(mysql_query("SELECT * FROM `yessh_outh_tokens` WHERE `user_id`='$user_id' "));
		logRequestResponse('85: checkYeeshAccesToken',$checkYeeshAccesToken,  $username);


        if(empty($checkYeeshAccesToken)){
        	
        	$outhTokenrequest = new YeesshOuth();
			$outhTokens =$outhTokenrequest->create_tokens_yessh($username,$password);
			logRequestResponse('94: Yeesh Create Token', $outhTokens,  $username);

			if(isset($outhTokens->error)){
				logRequestResponse('98: OauthToken Error:', $outhTokens->error, $username);
				header("Location:https://platform.yeesshh.com/login.php");
				exit;
			}
	       ///    Insert the  outh tokens //
	        mysql_query("INSERT INTO `yessh_outh_tokens` (`access_token`,`refresh_token`,`device_token`,`expire_refersh_token`,`expire_access_token`,`user_id`) VALUES('$outhTokens->accessToken','$outhTokens->refreshToken','$outhTokens->deviceToken','$outhTokens->refreshTokenExpires','$outhTokens->accessTokenExpires','$user_id')");
	         $accessTokenRequestyessh = $outhTokens->accessToken;
        }else{
          
        	list($msec, $sec) = explode(' ', microtime());
			$currenttime = $sec.substr($msec, 2, 3); // '1491536422147
			$acessExpire = $checkYeeshAccesToken['expire_access_token'];
			$refreshExpire = $checkYeeshAccesToken['expire_refersh_token'];
			$refresh_token = $checkYeeshAccesToken['refresh_token'];
			if ($currenttime < $acessExpire) {	      
				$accessTokenRequestyessh = $checkYeeshAccesToken['access_token'];
			}else{
				if($currenttime < $refreshExpire){
              
				   /// use refresh token to genearte the access token//
					$outhTokenrequest = new YeesshOuth();
					$outhNewTokens = $outhTokenrequest->refresh_yeessh_token($refresh_token,$username);
					logRequestResponse('120: Yeesh Refresh Token', $outhNewTokens, $username);
					// acess tokens errors //
                    ///  update the acess token //
	                 mysql_query("UPDATE `yessh_outh_tokens` SET `access_token`='$outhNewTokens->accessToken', `expire_refersh_token`='$outhNewTokens->refreshTokenExpires',`expire_access_token`='$outhNewTokens->accessTokenExpires' WHERE `user_id`='$user_id'");
	                  $accessTokenRequestyessh = $outhNewTokens->accessToken;
				}else{

					  $outhTokenrequest = new YeesshOuth();
					  $outhTokens =$outhTokenrequest->create_tokens_yessh($username,$password);
					  logRequestResponse('129: Yeesh Create Token', $outhTokens, $username);
		//if($_SERVER['REMOTE_ADDR']  ==  '2.152.113.201'){
        // 	echo "There: ".$user_id;
        // 	print_r($outhTokens);exit;
        // }
					  
	                  mysql_query("UPDATE `yessh_outh_tokens` SET `access_token`='$outhTokens->accessToken',`refresh_token`='$outhTokens->refreshToken',`device_token`='$outhTokens->deviceToken', `expire_refersh_token`='$outhTokens->refreshTokenExpires',`expire_access_token`='$outhTokens->accessTokenExpires' WHERE `user_id`='$user_id'");
	                  $accessTokenRequestyessh = $outhTokens->accessToken;
				}
			}
        }
      
        $sucessurl = urlencode($_GET['redirectUrl']);
		
         //if($_SERVER['REMOTE_ADDR']  ==  '2.152.113.201'){
         // 	echo "here: ".$user_id;
          //	print_r($accessTokenRequestyessh);exit;
          //}

	    $loginYeeshMobile = "https://dsp.yeesshh.com/advertiser/api/oauth/check?accessToken=".$accessTokenRequestyessh."&successURI=".$sucessurl."&failURI=https%3A%2F%2Fmydsp.yeesshh.com%2Flogin.php";
		logRequestResponse('146: Redirect URL',$loginYeeshMobile, $username);

                header("Location:$loginYeeshMobile");
	   
}


if($_GET['type'] == "mydsp"){
	//setcookie("ForceCampaign",null,-1,"/",".yeesshh.com");

   echo $sucessurl = $_GET['redirectUrl'];

	header("Location:$sucessurl");
}

?>