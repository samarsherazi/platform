<?php
require_once 'config.php';
require_once 'function.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }

        $userDetails = mysql_query("SELECT money FROM users  WHERE  username = '".$q["username"]."'");
		$dspCamp = mysql_fetch_assoc($userDetails);
        $mydspMoney = $dspCamp['money'] ? : 0;
/// Eurrrkkka ///
 $getAdvertiserId1 = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$q["id"]." and platform_name = 'eureekkaa'");
if(mysql_num_rows($getAdvertiserId1) > 0){
	$getPlatform_id = mysql_fetch_assoc($getAdvertiserId1); 
   // $eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
       $getEurekaToken = $_GET['erkToken'];
	if(!empty($getEurekaToken)){
		$getBalanceEuureeka = hitCurl("https://login.eureekkaa.com/admin/api/Advertiser/?token=".$getEurekaToken."&filters=search:".$getPlatform_id['platform_user_id']); 
             if(!empty($getBalanceEuureeka)){
                $getBalanceEuureeka1 = json_decode($getBalanceEuureeka);
                $eurrekabalance = $getBalanceEuureeka1->response->{$getPlatform_id['platform_user_id']}->balance;
             }else{
             	$eurrekabalance = 0.00;
             }
	}

}
////    YESSSHH  ////

 $getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$q["id"]." and platform_name = 'my.yeesshh'");
        if(mysql_num_rows($getAdvertiserId) > 0){
			$getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
         // $yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
         $getYesToken = $_GET['yeesshhToken'];
		  $getBalanceYeessh = hitCurl("https://login.yeesshh.com/admin/api/Advertiser/?token=".$getYesToken."&filters=search:".$getPlatform_id['platform_user_id']);
			 if(!empty($getBalanceYeessh)){
                $getBalanceYeesshh1 = json_decode($getBalanceYeessh);
                $Yeesshbalance = $getBalanceYeesshh1->response->{$getPlatform_id['platform_user_id']}->balance;
             }else{
             	$Yeesshbalance = 0.00;
             } 
		
		}	
		$balanceTotal =  $mydspMoney + $eurrekabalance + $Yeesshbalance ;
	$EurrekkaYeeshBalance = new stdClass;
    $EurrekkaYeeshBalance->status = '200';
    if(empty($eurrekabalance)){
      $tooltipContent = "DSP: $".number_format($Yeesshbalance,2)." <br>
                       myDSP: $".number_format($mydspMoney,2);
    }else{
       $tooltipContent = "DSP: $".number_format($Yeesshbalance,2)." <br>
                          Eureekkaa: $".number_format($eurrekabalance,2)." <br>
                          myDSP: $".number_format($mydspMoney,2);
    }
	$EurrekkaYeeshBalance->tooltipContent = $tooltipContent;
	$EurrekkaYeeshBalance->Mydspbalanc = number_format($mydspMoney,2); 
	$EurrekkaYeeshBalance->eurrekabalanc = number_format($eurrekabalance,2); 
	$EurrekkaYeeshBalance->yeesshhbalanc = number_format($Yeesshbalance,2);	
	$EurrekkaYeeshBalance->Totalbalanc = number_format($balanceTotal,2);	
   echo json_encode($EurrekkaYeeshBalance);
			
			
			
			
			
			
			
			
			
			
			
			
			
			
			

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
          

           $myfile = fopen("logs/platform.log", "a");
            fwrite($myfile, "---------------------------Platform api ".date('Y-m-d h:i:s')."----------------------------------\n\r");
            fwrite($myfile, print_r($url,true));
            fwrite($myfile, print_r($resp,true));
            fwrite($myfile, print_r($curl_errors,true));
            fwrite($myfile, "\n\r");
            fwrite($myfile, "#######################################################Platform ENDS HERE #######################################################\n\r");
            fclose($myfile);
          return $resp;
        }

?>