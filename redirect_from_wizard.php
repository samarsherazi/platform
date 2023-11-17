<?php 
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }

$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
 $user_id = $q['id'];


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


function redirect_to_specific_dashboard($user,$user_id){
    $YessshhCampaigns="";
    $ErukeeaCampaigns = "";
    $yes_login = "https://login.yeesshh.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
    $yeesshhToken = hitCurl($yes_login);
    $eureka_login = "https://login.eureekkaa.com/admin/auth?login=dev3_yeesshh&password=9n1d7GZw99L8";
    $erkToken = hitCurl($eureka_login);
     ////////   Yeesssh campiagns ////////

    $getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$user_id." and platform_name = 'my.yeesshh'");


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
   ///////////    erk campaigns ///////////////////
    $getAdvertiserId1 = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$user_id." and platform_name = 'eureekkaa'");
        if(mysql_num_rows($getAdvertiserId1) > 0){
         $getPlatform_id1 = mysql_fetch_assoc($getAdvertiserId1); 
          $getEurekaToken = $erkToken;
          if(!empty($getEurekaToken)){
            $getERKCampaign = hitCurl("https://login.eureekkaa.com/admin/api/Campaign/?token=".$getEurekaToken."&columns=id&filters=advertiser:$getPlatform_id1[platform_user_id]");
            $getERKCampaign = json_decode($getERKCampaign, true);
           
            if(!empty($getERKCampaign['response'])){
                 $ErukeeaCampaigns = "exist";
            }
        }
    }
    
    ///  mydspcampaign //
    $query = "SELECT * FROM `campaigns` WHERE `username`='$user'";
    $test = mysql_num_rows(mysql_query($query));

    if($test == '0' && $YessshhCampaigns == "" && $ErukeeaCampaigns == ""){ 

            header("Location: https://platform.yeesshh.com/wizard_migrationfile", true, 307 ); // 307 is temporary redirect
        
        }else{
         
            if( ($test >  0 && $YessshhCampaigns != "") || ($test >  0 && $ErukeeaCampaigns != "") || ($ErukeeaCampaigns != "" && $YessshhCampaigns != "") ){
             
             header("Location: https://platform.yeesshh.com/dashboard.php", true, 307 ); // 307 is temporary redirect
                exit;
            }

            if( $test >  0 ){
                header("Location: https://platform.yeesshh.com/account_advertiser_campaigns.php", true, 307 ); // 307 is temporary redirect
                exit;
            }

             $platrurl = urlencode("https://dsp.yeesshh.com/advertiser/campaigns");
            $finaslurl = "https://platform.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=".$platrurl;

            if( $YessshhCampaigns != "" ){
                header("Location: $finaslurl", true, 307 ); // 307 is temporary redirect
                exit;
            }

            $platrurlerk = urlencode("https://push.eureekkaa.com/advertiser/campaigns");
            $finaslurleurreka = "https://platform.yeesshh.com/redirects_login.php?type=eurreka&redirectUrl=".$platrurlerk;

            if( $ErukeeaCampaigns != "" ){
                header("Location: $finaslurleurreka", true, 307 ); // 307 is temporary redirect
                exit;
            }
        }



}


redirect_to_specific_dashboard($user,$user_id);

?>