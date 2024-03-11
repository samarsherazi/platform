<?php 
error_reporting(E_ALL);
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/function.php';
if(isset($_COOKIE['PuTlogged'])){ header('location: /dashboard.php'); die(); }

if(isset($_POST['dosub'])){
    // Unset all session variables and destroy the session
    $_SESSION = array();
    session_destroy();

	$docref = $_SERVER['HTTP_REFERER'];
	if(!(preg_match("/{$yeesshhDomainOnly}/i",$docref) || preg_match("/{$popEyeAdsDomainOnly}/i",$docref))){ header('location: /404.php'); die(); }

	$country = $_SERVER['GEOIP_COUNTRY_CODE'];
	if($country=='MA'){ die("Access for users from Morocco has been temporarily restricted due to multiple abuses"); }
	if($country=='DZ'){ die("Access for users from Algeria has been temporarily restricted due to multiple abuses"); }
	if($country=='EG'){ die("Access for users from Egypt has been temporarily restricted due to multiple abuses"); }

	$username=htmlspecialchars($_REQUEST['username'],ENT_QUOTES);
	$password=$_REQUEST['password'];
	$remember = isset($_REQUEST['remember_me']) ? $_REQUEST['remember_me'] : "";
	$error = 0;

	if($username=='') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Username can not be left blank</div>'; }
	if(strlen($username)>'129' && $error!='1'){ $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Invalid username</div>'; }
	if($password=='' && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Password can not be left blank</div>'; }
	if(strlen($password)>'37' && $error!='1'){ $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Invalid password.</div>'; }

    $query = sprintf("SELECT * FROM `users` WHERE `username`='%s'", mysql_real_escape_string($username));
    $user_details = $test = mysql_fetch_assoc(mysql_query($query));
    if (!$user_details || ($user_details['password'] != "NEEDSTOBECHANGED" && $user_details['password'] != $password)) {
        $error='1';
        $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> User not found, Message support for Help</div>';
    } else if ($user_details['password'] == "NEEDSTOBECHANGED") {
		$usernames = base64_encode($username);
		$rtime = time()+86400;
        $oCookie = new SecureCookie();
        $oCookie->create( 'PuTChangePass', [$username], $rtime );
		header('location: /change_password.php');
		exit();
    }
    $mydsp_val=$user_details['myDSP'];

    ///   get Eurrkkka and yeeessh Campaigns //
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
		    fclose($myfile);
		  return $resp;
		}
		$YessshhCampaigns="";
	$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
	$yeesshhToken = hitCurl($yes_login);
     ////////   Yeesssh campiagns ////////


	$getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$test["id"]." and platform_name = 'my.yeesshh'");
   if(mysql_num_rows($getAdvertiserId) > 0){
        $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
          //$yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
        $getYesToken = $yeesshhToken;
        if(!empty($getYesToken)){
            $getCampaign = hitCurl("https://login.yeesshh.com/admin/api/Campaign/?token=".$getYesToken."&columns=id&filters=advertiser:$getPlatform_id[platform_user_id]");
            $jsonDecodeYeesh = json_decode($getCampaign, true);

            if(!empty($jsonDecodeYeesh['response'])){
                  $YessshhCampaigns = "exist";
            }
        }
    }



	if($test["id"]=='' && $error!='1') { $error='1'; $mes = '<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Invalid username / password combination.</div>'; }
	if($test["status"]=='Banned' && $error!='1') { $error='1'; $mes = '<div class="alert alert-danger"><h4><i class="fa fa-warning"></i> Error!</h4> This account has been terminated for violation of our Terms of Service and Regulation.</div>'; }
	if($test["status"]=='Unverified' && $error!='1') { $error='1'; $mes = '<div class="alert alert-danger"><h4><i class="fa fa-warning"></i> Error!</h4> Looks like you have not confirmed your account yet. Maybe you did not receive the confirmation email? Then click <a href="resend_email.php?username='.urlencode($username).'">here</a> to send it again.</div>'; }
	if($test["status"]=='Deleted' && $error!='1') { $error='1'; $mes = '<div class="alert alert-danger"><h4><i class="fa fa-warning"></i> Error!</h4> Looks like your account is deleted. </div>'; }

	if($error!='1'){ 
		$user = base64_encode($username);
		if($remember=='1') { $rtime = time()+2592000; } else { $rtime = time()+86400; }
		setcookie("PuTlogged",$user,$rtime,"/",".popeyeads.net");
		setcookie("PuTlogged",$user,$rtime,"/",".yeesshh.com");
		setcookie("PuTlogged",$user,$rtime,"/",".{$yeesshhDomainOnly}");
		setcookie("Plogged",$user,$rtime,"/",".popeyeads.net");
		setcookie("Plogged",$user,$rtime,"/",".yeesshh.com");
		setcookie("Plogged",$user,$rtime,"/",".{$yeesshhDomainOnly}");
		setcookie("PUTemail",$test['email'],time()+2592000,"/",".yeesshh.com");
        setcookie("PUTemail",$test['email'],time()+2592000,"/",".popeyeads.net");
        setcookie("PUTemail",$test['email'],time()+2592000,"/",".{$yeesshhDomainOnly}");
        setcookie("PuTSkip",$user,$rtime,"/",".popeyeads.net");
        $oCookie = new SecureCookie();
//        $oCookie->create( 'platsPlogged', [$username, $user_details['password']], $rtime  );
        $oCookie->create( 'platsPlogged', [$username], $rtime );
		
	

		$ip = $_SERVER['REMOTE_ADDR'];
		$systemUsed=$_SERVER["HTTP_SEC_CH_UA_PLATFORM"];
		$existingIP=strval($user_details["ip"]);
		$userDetails = $user_details;

			//suspicious login attempt check

			//----------------GET REQUEST'S ORIGIN COUNTRY-------------------
			try{
				// Make the API call to ipinfo.io
				$responseNewLocation = file_get_contents("https://ipinfo.io/{$ip}/json");
				//
			
				if ($responseNewLocation === false  ) {  
					echo "Error fetching data\n";
				} else {
					// new location details
					$newDetails = json_decode($responseNewLocation);
					$currentCountry = $newDetails->country;
					echo "Request Country: $currentCountry\n";
				}
			}catch(Exception $e){
				echo "An error occurred: " . $e->getMessage();

				}


			//-----------------------------------------------------

			//INSERT THE REQUISITE DATA IN THE TABLE (if the user already has more than 5 entries delete his Oldest entry , Maximum 5 latest entries are kept )
			$maxEntriesForUser = 10;

			$result4 = mysql_query("SELECT * FROM `login_info` WHERE `user_id` = {$userDetails["id"]} ");
			

			if( mysql_num_rows($result4) >= $maxEntriesForUser) {



				$oldestEntryId = mysql_fetch_array(mysql_query("SELECT MIN(id) FROM `login_info` WHERE `user_id` = '{$userDetails["id"]}' "));
				$oldestEntryId = intval($oldestEntryId[0]); // Assuming the result is in the first element of the array

				mysql_query("DELETE FROM `login_info` WHERE `id`='{$oldestEntryId}'");

				mysql_query("INSERT INTO `login_info`( `user_id`, `ip`, `location`, `system_used`) 
				VALUES ('$userDetails[id]','$ip','$currentCountry','$systemUsed')");

			}else{

				mysql_query("INSERT INTO `login_info`( `user_id`, `ip`, `location`, `system_used`) 
				VALUES ('$userDetails[id]','$ip','$currentCountry','$systemUsed')");
			}

			//

			/*if the the current IP location != any of thr 5 last locations 
			if the the current system used !=   of the 5 last systems last locations
			if any of these values is correct we declare that login attempt as suspicious
			*/
	
			$countryFlag  = false;
			$systemFlag = false;

			//number of entries before a user is checked
			$exceptionAttempts = 3;
			
				// /var_dump($result);
			if(mysql_num_rows($result4)>$exceptionAttempts && $systemUsed !== null){
				//check country of attempt
				$dataCountry = mysql_fetch_array(mysql_query( "SELECT count(*) from `login_info` WHERE `location`='{$currentCountry}'"));
				
				//check system of attempt
				$dataSystem = mysql_fetch_array(mysql_query( "SELECT count(*) from `login_info` WHERE `system_used`='{$systemUsed}'"));
				
				if(intval($dataCountry["count(*)"]) == 1){
					$systemFlag = true;
					echo 'country is suspicious';
				}

				if(intval($dataSystem["count(*)"] == 1 ) ){
					$countryFlag = true;
					echo 'system is  suspicious';
				}
			

			}
				
			//country Flag means country is suspicious, System flag means system is suspicious
			//if attempt is suspicious based on our criteria
			if ($countryFlag == true || $systemFlag == true ) {
	
				// /$systemUsed = $systemUsed;
				$advName = $userDetails["username"];
				$to = 'fabricio@yeesshh.com';


				$dbEmail = mysql_fetch_array(mysql_query("SELECT * FROM `transactional_email_content` WHERE e_slug ='suspicious_login'"));

				// /var_dump($dbEmail);

				$readyEmail = str_replace('{SYSTEM}', $systemUsed, $dbEmail);
				$readyEmail = str_replace('{IP}', $ip, $readyEmail);
				$readyEmail = str_replace('{ADVERTISER_NAME}', $advName, $readyEmail);
				$readyEmail = str_replace('{id}', $userDetails["id"],$readyEmail);
				$readyEmail = str_replace('{username}', $userDetails["username"],$readyEmail);		

				$contentsEmail = strval($readyEmail["e_content"]);	
				echo $contentsEmail;

			    $eq_username = $advName;
				$eq_campaign_id = NULL;
				$eq_slug = $dbEmail['e_slug'];
				$eq_subject = strval( $dbEmail['e_subject']);
				$eq_platform = strval( $dbEmail['e_platform']) ? : 'myDSP';
				//$eq_platform = null;
				$eq_content = mysql_real_escape_string( $contentsEmail);
				$eq_to_email = $to;
				$eq_from_email = $dbEmail['e_from'] ? : NULL;
				$eq_from_name =  $dbEmail['e_from_name'];
				$eq_bcc_email =  $dbEmail['e_bcc'] ? : NULL;
				$eq_reply_to_email = $dbEmail['e_reply_to'] ? : NULL;


				$result  =  mysql_query("INSERT INTO `email_queue` (`eq_username`, `eq_campaign_id`, `eq_platform`,  `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_reply_to_email`, `eq_status`,`eq_cc_email`)
				 VALUES ('$eq_username','$eq_campaign_id','$eq_platform','$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name','$eq_bcc_email','$eq_reply_to_email', 0,'mahsam@yeesshh.com')");
			
				if (!$result) {
				die('Error: ' . mysql_error());
				}

			}

		//check if 2 factor auth  is enabled
		// if($user_details["two_factor_auth"] == 1 || $user_details["two_factor_auth"] == "1" ){
		// 	//create an OTP tpken and validate it later on the OTP page
		// 	//create a random OTP token with 4 characters
		// 	$otp = rand(1000,9999);

		// 	//send the OTP in the mail to that user
		// 	$eq_username = $user_details["username"];
		// 	$eq_slug = '.otp email';
		// 	$eq_subject = 'Your OTP code';
		// 	$eq_platform = $emailQueueData['eq_platform'] ? : 'myDSP';
		//    // $eq_content = mysqli_real_escape_string($emailQueueData['eq_content']);
		// 	$eq_content = '<h1>Your OTP to login is :  '.$otp.'</h1>';
	
		// 	$eq_to_email = $user_details["email"];
		// 	$eq_from_email = 'platform@yeesshh.com';
		// 	$eq_from_name = 'noreply@yeesshh.com';
		// 	$eq_bcc_email = NULL;
		// 	$eq_reply_to_email = NULL;

		// 	$rr = mysql_query("INSERT INTO `email_queue` (`eq_username`, `eq_platform`, `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_reply_to_email`, `eq_status`)
		// 	 VALUES ('$eq_username','$eq_platform','$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name','$eq_bcc_email','$eq_reply_to_email', 0)"); 

		// 	//delete any previous OTP fro that user
		// 	mysql_query("DELETE from `two_factor_auth_otp` WHERE `user_id`= '{$user_details["id"]}'");

		// 	//insert the token in the two_factor_otp table
		// 	mysql_query("INSERT INTO `two_factor_auth_otp`(`user_id`, `otp_token`) 
		// 	VALUES ('{$user_details["id"]}','{$otp}')");
		// 	//send an email to the user containing the auth token
		// 	$userEmail = base64_encode($user_details["email"]);
		// 	$dataToBeSent = $userEmail;
		// 	//
		// 	//echo $dataToBeSent;
		// 	//
		// 	if(!$rr){ echo mysql_error();
				
		// 		die();}

		// 	header("Location: /otp_screen.php?data=$dataToBeSent", true, 307);
		// 	exit;

			
		// }else{
		// 	// 		$user = base64_encode($username);
		// 	// 		if($remember=='1') { $rtime = time()+2592000; } else { $rtime = time()+86400; }
		// 	// 		setcookie("PuTlogged",$user,$rtime,"/",".popeyeads.net");
		// 	// 		setcookie("PuTlogged",$user,$rtime,"/",".yeesshh.com");
		// 	// 		setcookie("PuTlogged",$user,$rtime,"/",".{$yeesshhDomainOnly}");
		// 	// 		setcookie("Plogged",$user,$rtime,"/",".popeyeads.net");
		// 	// 		setcookie("Plogged",$user,$rtime,"/",".yeesshh.com");
		// 	// 		setcookie("Plogged",$user,$rtime,"/",".{$yeesshhDomainOnly}");
		// 	// 		setcookie("PUTemail",$test['email'],time()+2592000,"/",".yeesshh.com");
		// 	//         setcookie("PUTemail",$test['email'],time()+2592000,"/",".popeyeads.net");
		// 	//         setcookie("PUTemail",$test['email'],time()+2592000,"/",".{$yeesshhDomainOnly}");
		// 	//         setcookie("PuTSkip",$user,$rtime,"/",".popeyeads.net");
		// 	//         $oCookie = new SecureCookie();
		// 	// //        $oCookie->create( 'platsPlogged', [$username, $user_details['password']], $rtime  );
		// 	//         $oCookie->create( 'platsPlogged', [$username], $rtime );			

		// }
		
		mysql_query("UPDATE `users` SET `ip`='$ip' WHERE `id`='$test[id]'");


        $query = "SELECT * FROM `campaigns` WHERE `username`='$username'";
	    $test = mysql_num_rows(mysql_query($query));

	    if($test == '0' && $YessshhCampaigns == "" && @$user_details["usertype"]!='admin'){
		
  			header("Location: /wizard.php", true, 307 ); // 307 is temporary redirect

		}else{
			if($mydsp_val=="1" || @$user_details["usertype"]=='admin')
			{
				header("Location: /dashboard.php", true, 307 ); // 307 is temporary redirect
				
				exit;
			}
			else
			{
				$platrurl = urlencode("https://dsp.yeesshh.com/advertiser/campaigns");
				$finaslurl = "/redirects_login.php?type=yeesshh&redirectUrl=".$platrurl;

					header("Location: $finaslurl", true, 307 ); // 307 is temporary redirect
					exit;
			}

		}	
		
	}

}
$page_title = 'Platform Yeessshh';
$page_description = 'Log into your mydsp.yeesshh.com account.';
if(isset($_REQUEST['r']) && $_REQUEST['r']!=''){ $r=$_REQUEST['r']; $rtime = time()+86400; setcookie("ref",$r,$rtime,"/",".popundertotal.com"); }
//$uri = $_SERVER['REQUEST_URI']; $uri = explode("/",$uri); $uri = $uri[2]=='' ? $uri[1] : $uri[2]; $uri=explode("?",$uri); $uri=$uri[0]; $uri = str_replace(".php","",$uri);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><?php  if($page_title=='') { echo 'Premium Pop-Under Ad Network'; } else { echo $page_title; } ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php  if($page_description!=''){ ?>
  <meta itemprop="description" content="<?php echo $page_description;?>">
  <?php  } ?>
  <link rel="icon" type="image/png" href="images/favicon.png">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
  <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css"> -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">

  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&family=Work+Sans:wght@600;700&display=swap" rel="stylesheet">
<!-- @*Prevent Cross-Frame Scripting attacks*@ -->
<script>
    (function (window) {
		if (window.location !== window.top.location)
            window.top.location = window.location;
	})(this);
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-2');
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->

<!-- Start of HubSpot Embed Code -->
<!-- <script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/4458590.js"></script> -->
<!-- End of HubSpot Embed Code -->
</head>
<body itemscope itemtype="https://schema.org/WebPage">



<style>
	.registerform i {
	  position: absolute;
	  top: 28px;
    right: 11px;

	}
	 .one-line { border-radius:1px; box-shadow:0px 0px 0px #fff; padding: 6px 12px 6px 12px; height:auto; border: 1px solid #e0e0e0; font-size:14px;box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075); }
	.registerform label {
	    font-weight: 300;
	    display: block;
	    margin: 0;
	    font-size: 14px;
	    color: #000;
	}
	 p { font-size:14px !important;color:#838181; font-weight:400; }
	 h9 { color:#333; font-weight:bold;line-height:20px;margin-bottom:10px; font-size:16px;font-weight: 600; display:block;}

	 .or span { position:absolute; padding:5px 10px;background:#fff; margin-top:-15px; margin-left:-20px;font-size: 12px;}
	 .btn { border-radius:0px; }
	 body {
        font-family: 'Roboto', sans-serif;
	    font-size: 16px;
	    line-height: 20px;
	    background-image: url(images/bg_register.jpg);
	    background-size: cover;
	    background-position: center center;
	    background-repeat: no-repeat;
	}
	h1, h2, h3, h4, h5, h6 {
	    font-family: 'Work Sans', sans-serif;
	    font-weight: 600;
	    color: #000;
	    letter-spacing: 0;
	}
	h4 {
	    font-size: 24px;
	    line-height: 30px;
	}	
	 html { background:transparent !important; }
	 .registermain {
	    padding: 40px 20px;
	    min-height: 100vh;
	    display: flex;
	    align-items: center;
	}
	 .or p{
	 	font-size: 12px!important;
	 	margin-bottom: 0px;
	 }
	 .or p a{
	 	text-decoration: underline;
	 }
	 .formdiv {
	    max-width: 600px;
	    background: #fff;
	    border-radius: 15px;
	    padding: 30px 40px;
	    margin: 0 auto;
	}
	   .logo-div{
	     	display: inline-block;
            margin-bottom: 15px;
	   }
	   .crtbtn{
	   	  border-radius: 3px;
	   	  background-color: #4bb9e6;
          border-color: #4bb9e6;
          color: #FFFFFF;
          padding: 7px 12px;
          font-size: 14px;
          width: 100%;
           border-radius: 3px;
            border: 1px solid #fff;
	   }
	   .crtbtn:hover{
	   	  background-color: #1fa7df;
          border-color: #1ea1d6;
          color: #FFFFFF;
          border: 1px solid #fff;
	   }
	   a,a:hover {
		    color: #2ec4d5;
		}
	   .crtbtnwht {
		    background: #fff;
		    border: none;
		    color: #555;
		    font-size: 14px;
		    padding: 5px 10px;
		    width: 100%;
		    border-radius: 3px;
		    font-weight: 300;
		}
	   .crtbtnwht:active{
	       outline: 0!important;
	    }
	    .crtbtnwht:focus{
	       outline: 0!important;
	    }
	  input:internal-autofill-selected {
	    background-color: rgb(232, 240, 254) !important;
	    background-image: none !important;
	    color: rgb(0, 0, 0) !important;
		}
		.hmthreebox{
			padding: 10px 0 20px;
		}
		.hmthreebox .row{
			margin-left: -5px;
			margin-right: -5px;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
		}
		.hmthreebox .hmcmnboxcol{
			width: 100%;
			max-width: 338px;
			padding-left: 5px;
			padding-right: 5px;
			padding-bottom: 15px;
		}
		.hmcmnbox {
		    width: 100%;
		    height: 164px;
		    padding: 20px;
		    background: #333;
		    display: flex;
		    justify-content: center;
		    align-items: center;
		    font-size: 24px;
		    line-height: 30px;
		    color: #fff;
		    font-weight: 700;
		    text-align: center;
		    cursor: pointer;
		    transform: scale(1);
		    transition: all ease 0.6s;
		    flex-direction: column;
		}
		.hmcmnbox2{
			justify-content: space-between;
		}
		.hmcmnbox span{
			display: contents;
    		font-size: 16px;
    		line-height: 22px;
		}
		.hmcmnbox span.agrsvmat {
		    font-size: 13px;
		}
		.btmtxt span {
		    display: block;
		}
		.hmthreebox .hmcmnboxcol:hover .hmcmnbox{
			transform: scale(1.1);
		}
		.hmthreebox a,
		.hmthreebox a:hover{
			color: #fff;
			text-decoration: none;
		}
		.hmcmnbox1{
			background: #4ac4d3;
		}
		.hmcmnbox3{

	      background: #f13148;
	    }
		.hmcmnbox2{

			background: #fbb216;
		}

		/*.formSection{
			display: none;
		}*/
		.registerform input[type="text"],
		.registerform input[type="email"],
		.registerform input[type="password"],
		.registerform select {
		    height: 32px;
		    background-color: #f2f2f2;
		    border-radius: 6px;
		    font-style: inherit;
		    width: 100%;
		    border: none;
		    font-weight: 300;
		    font-size: 14px;
		    padding: 0 10px;
		    color: #c2c2c2;
		    box-shadow: none;
		}
		input:focus{
			box-shadow: none;
			outline: none;
		}
		.registerform select {
		    background-image: url(./images/black-half.png);
		    background-repeat: no-repeat;
		    background-position: right 10px center;
		    -webkit-appearance: none;
		    appearance: none;
		}
		.registerform input:focus,
		.registerform select:focus {
		    color: #000;
		}
		.registerform .checkboxstyle {
		  display: block;
		  position: relative;
		  padding-left: 25px;
		  margin-bottom: 12px;
		  cursor: pointer;
		  font-size: 12px;
		  line-height: 18px;
		  -webkit-user-select: none;
		  -moz-user-select: none;
		  -ms-user-select: none;
		  user-select: none;

		}
		.checkboxstyle strong{
			font-weight: 500;
		}
		.checkboxstyle input {
		  position: absolute;
		  opacity: 0;
		  cursor: pointer;
		  height: 0;
		  width: 0;
		}
		.registerform .checkboxstyle label::before,
		.checkbox label::before{
			display: none !important;
		}
		.checkmark {
		    position: absolute;
		    top: 0;
		    left: 0;
		    height: 17px;
		    width: 17px;
		    border: 1px solid #1c86d3;
		    border-radius: 3px;
		}
		.checkboxstyle input:checked ~ .checkmark {
		  background-color: #2196F3;
		}
		.checkmark:after {
		  content: "";
		  position: absolute;
		  display: none;
		}
		.checkboxstyle input:checked ~ .checkmark:after {
		  display: block;
		}
		.checkboxstyle .checkmark:after {
		    left: 5px;
		    top: 2px;
		    width: 5px;
		    height: 10px;
		    border: solid white;
		    border-width: 0 2px 2px 0;
		    -webkit-transform: rotate(45deg);
		    -ms-transform: rotate(45deg);
		    transform: rotate(45deg);
		}
		.checkboxstyle strong a {
		    color: #000;
		}
		.registerform .btn.crtbtn {
		    font-size: 18px;
		    font-weight: 600;
		    font-family: 'Work Sans', sans-serif;
		    padding: 9px 33px;
		    box-shadow: 2px 2px 8px rgba(0,0,0,0.2);
		    background: #ffbe00;
		    color: #fff;
		    display: inline-block;
		    border-radius: 4px;
		    cursor: pointer;
		    border: none;
		}
		.registerform .btns ul {
		    display: flex;
		    align-items: center;
		    justify-content: center;
		    padding: 0;
		}
		.registerform .btns ul li:last-child {
		    margin-left: 10px;
		}
		li{
			list-style: none;
		}
		.registerform .row{
			margin: 0 -7px;
		}
		.registerform .row > div {
		    padding: 0 7px;
		}
		.registerform .btn.crtbtn:focus {
		    outline: none;
		}
		.alert h4 {
		    margin-top: 0;
		    color: inherit;
		    font-size: 14px;
		    display: inline-block;
		    margin: 0 2px 0 0px;
		    line-height: 20px;
		}
		.alert {
		    padding: 10px;		    
    		font-size: 14px;
		}
		.form-group input[type="password"]{
      		padding-right: 35px;
    	}
		@media(max-width: 575px){

			.registermain{
				padding: 40px 0; 
			}
			.hmthreebox{
				padding-bottom: 0;
			}
			.hmcmnbox{
				height: auto;
				padding: 40px 20px;
			}
			.btmtxt{
				padding-top: 15px;
			}
			.formdiv {
		    	padding: 30px 20px;
			}
			.registerform .btns ul {
		    	flex-direction: column;
			}
			.registerform .btns ul li:first-child{
		    	margin-bottom: 10px;
			}

		}

		@media(max-width: 575px){

			.hmcmnbox{
				font-size: 20px;
				line-height: 26px;
			}

		}

</style>

<div class="registermain">	
<div class="container" id="contentcontainer">

		<div class="formdiv">

			<?php  

				if(isset($_SESSION['success'])){
					$error = 1;
					$mes = $_SESSION['success'];
					unset($_SESSION['success']);
				}

				if(isset($_SESSION['updatepassw'])){
					$error = 1;
					$mes = $_SESSION['updatepassw'];
					unset($_SESSION['updatepassw']);

 				}


			?>

			<div class="formSection registerform">
				<div class="text-center">
					<img src="images/yeesshh-logo.png" alt="logo-image" class="logo-div" />
					<h4>Login in to see it in action.</h4>
				</div>

				<form role="form" action="<?php  echo htmlspecialchars($_SERVER[" PHP_SELF "]);?>" method="post">
					<fieldset>				
						<?php  
							if(isset($mes)){
								echo $mes;
							}
						?>
						<div class="form-group" style="position:relative;margin-bottom:20px;">	
							<label>Username</label>			                   
		                    <input type="text" name="username" id="username" class="form-control one-line username" placeholder="Account login">
						</div>
						<div class="form-group" style="position:relative;margin-bottom:15px;">	
							<label>Password</label>				                 
		                    <input type="password" name="password" id="password" class="form-control one-line password" placeholder="Account password">
		                    <i class="far fa-eye" id="togglePassword"></i>
						</div>
						<div class="form-group">
						<span class="button-checkbox">
							<div class="checkboxnew">
								<label class="checkboxstyle">Keep me logged in
								  <input type="checkbox" name="remember_me" id="remember_me" class="styled" value="1">
								  <span class="checkmark"></span>
								</label>
		                    </div>
						</span>
						</div>
						<div class="form-group btns">
							<ul>
								<li>
									 <button type="submit" name=dosub class="btn crtbtn btn-lg btn-block">Login</button>
								</li>
								<li><button type="button" class="btn crtbtnwht btn-block" onclick="window.location='advertiser_signup.php'">Create an account</button></li>
							</ul>
						</div>
					    <div class="clearfix"></div>
					                <button type="button" class="btn crtbtnwht btn-block" onclick="window.location='recover_password.php'">Forgot password</button>
					                <div class="or" align=center><p class="text-muted text-center"><a href="https://www.yeesshh.com/legal/">Privacy policy</a></p></div>
					</fieldset>
				</form>
			</div>	
	</div>	
</div>
</div>

<script type="text/javascript" src="pwd.js"></script>
<script>
// new MaskedPassword(document.getElementById("password2"), '\u25CF');
// new MaskedPassword(document.getElementById("password"), '\u25CF');
</script>
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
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

	<script>
		const togglePassword = document.querySelector('#togglePassword');
		const password = document.querySelector('#password');
		togglePassword.addEventListener('click', function (e) {
		    // toggle the type attribute
		    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
		    password.setAttribute('type', type);
		    // toggle the eye slash icon
		    this.classList.toggle('fa-eye-slash');
		});
		$('.hmcmnbox1').click(function(){
			$.ajax('/mydsp_auth_handle.php', {
			    type: 'GET',
			    success: function (data, status, xhr) {
			    },
			    error: function (jqXhr, textStatus, errorMessage) {			        
			    }
			});
			$(".hmthreebox").fadeOut('slow',function(){
				$(".formSection").fadeIn('slow');
			});
		});
	</script>

</body>
</html>