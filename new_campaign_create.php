<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
ob_clean();
require_once 'config.php';
require_once 'function.php';

if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));

function unset_cookie(){
   setcookie("FirstPop",null,-1,"/",".yeesshh.com");
  
}

  $hubspotutk = htmlspecialchars($_REQUEST["hubspotutk"],ENT_QUOTES);
if($_POST['platformType'] == "eurreka" ){
	$getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$q["id"]." and platform_name = 'eureekkaa' LIMIT 1");

	if(mysql_num_rows($getAdvertiserId) > 0){
	     $feedValue = $_POST['feedvalue'];
		 $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
		 $platform_advertiser_id = $getPlatform_id['platform_user_id'];
		 $eurreekkaaToken  =  creatTokenEurreekka();
		
		 $platform_advertiser_id1 =(int)$platform_advertiser_id;
		  if($eurreekkaaToken){
			 $campaignName = $_POST['campaign_name'];
			//$data = array();
			 $data['advertiser_id'] = $platform_advertiser_id1;
			 $data['type'] = 'PUSH';		 
			 $data['name'] = $campaignName;
			 //$data['feedlist_mode'] = "WHITELIST";
			 $data['remotefeed_id'] =  (int)$feedValue;
			 
			 
			  $myfile = fopen("logs/AdkcampaignsCreate.log", "a");
			  fwrite($myfile, "------------------ Eurrekka Create Campaign start".date('Y-m-d h:i:s')."--------------------\n\r");
			  fwrite($myfile, "--- Eurrekka Advertiser ID: " .$platform_advertiser_id1."-----\n\r");
			  fwrite($myfile, "--- Eurrekka Campaign Api starts ".date('Y-m-d h:i:s')."--------------------\n\r");	  
			  fwrite($myfile, print_r($data,true));
		 
//			 print_r($data);	
			 $userEurrkea = httpPost("https://login.eureekkaa.com/admin/api/Campaign?token=$eurreekkaaToken",$data);

			  fwrite($myfile, "---Eurrekka campign APi Response:-----\n\r");
			  fwrite($myfile, print_r($userEurrkea,true));		
			  fwrite($myfile, "--- Eurrekka Campaign Api ends ".date('Y-m-d h:i:s')."-----\n\r");
				// print_r(userEurrkea);
			 $offereurrkkaa=$userEurrkea->response->created;
			
			 $data1['ad_campaign_id'] = $offereurrkkaa;
			 $data1['name'] = $campaignName;
			 //$data1['offers_feed_id'] = $feedValue;
			 $data1['bid'] = 0.001;
			 
			  fwrite($myfile, "---Eurrekka OfferNew Api starts ".date('Y-m-d h:i:s')."-----\n\r");
			  fwrite($myfile, print_r($data1,true));
			 
			 $offerYesshh = httpPost("https://login.eureekkaa.com/admin/api/OfferNew?token=$eurreekkaaToken",$data1);
			 
			//print_r(offerYesshh);		
			  fwrite($myfile, "Eurrekka Response of OfferNew API:\n\r");
			  fwrite($myfile, print_r($offerYesshh,true));
			  fwrite($myfile, "--- Eurrekka OfferNew Reports Api ENDS ".date('Y-m-d h:i:s')."-----\n\r");
			  fwrite($myfile, "----------------- Eurrekka camapign create ENDS ".date('Y-m-d h:i:s')."----------------\n\r");	
			  fclose($myfile);
			 
			 $offereurrkkaa=$userEurrkea->response->created;
			 if($offerYesshh){
				 ///********** create ************//
				if(isset($_COOKIE['FirstPop'])){ 
				 if(@$q['id']){

						$checkCreateUpdateHubspotAccountEurreekka = checkCreateUpdateHubspotAccountEurreekka($q['id']);

						if(isset($checkCreateUpdateHubspotAccountEurreekka[vid]) && !empty($checkCreateUpdateHubspotAccountEurreekka[vid])){
						$c_u_json = json_encode($checkCreateUpdateHubspotAccountEurreekka);
						mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccountEurreekka[vid]' WHERE `mydsp_user_id`='$q[id]'");
						}else{
						$c_u_json = json_encode($checkCreateUpdateHubspotAccountEurreekka);
						mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$q[id]'");
						}
						    createHubspotAccountutf($q['id'],$hubspotutk);
					  }
				 
				}
				 
				 
				 
				 
				 
				 unset_cookie();
				 $redirectEurrekaUrl = "https://push.eureekkaa.com/advertiser/campaigns/edit/".$offereurrkkaa;
				 $encodeUrl = urlencode($redirectEurrekaUrl); 
				 $url = "https://mydsp.yeesshh.com/redirects_login.php?type=eurreka&redirectUrl=".$encodeUrl;
				 echo $url;	
				 exit;
			 }
		 }
	}

}


 if($_POST['platformType'] == "yeessh" ){
	    $feedValue = $_POST['feedvalue'];
	$getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = ".$q["id"]." and platform_name = 'my.yeesshh' LIMIT 1");

	if(mysql_num_rows($getAdvertiserId) > 0){
		$feedValue = $_POST['feedvalue'];
		 $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
		 $platform_advertiser_id = $getPlatform_id['platform_user_id'];
		 $yeesshhToken  =  creatToken();
		 $platform_advertiser_id1 = (int)$platform_advertiser_id;
		 if($yeesshhToken){
			$campaignName = $_POST['campaign_name'];
			$data = array();
			 $data['advertiser_id'] = $platform_advertiser_id1;
			 $data['type'] = 'CPV';		 
			 $data['name'] = $campaignName;
			 //$data['feedlist_mode'] = "WHITELIST";
			 $data['remotefeed_id'] = (int)$feedValue;
			 $myfile = fopen("logs/AdkcampaignsCreate.log", "a");
			// print_r($data);exit;
			  fwrite($myfile, "----------------- YEESSH Create Campaign start".date('Y-m-d h:i:s')."----------------------\n\r");
			  fwrite($myfile, "--- YEESSH Advertiser ID: " .$platform_advertiser_id1."-----\n\r");
			  fwrite($myfile, "--- YEESSH Campaign Api starts ".date('Y-m-d h:i:s')."--------------------\n\r");	  
			  fwrite($myfile, print_r($data,true));
			
			
			
			 $userYesshh = httpPost("https://login.yeesshh.com/admin/api/Campaign?token=$yeesshhToken",$data);
			
			 fwrite($myfile, "---YEESSH campign APi Response:-----\n\r");
			 fwrite($myfile, print_r($userYesshh,true));	
			
			$offeryeesh=$userYesshh->response->created;
			$data1['ad_campaign_id'] = $offeryeesh;
			$data1['name'] = $campaignName;
			$data1['advertiser_id'] = $platform_advertiser_id1;
			$data1['bid'] = 0.001;
		   
			fwrite($myfile, "---YEESSH OfferNew Api starts ".date('Y-m-d h:i:s')."-----\n\r");
			  fwrite($myfile, print_r($data1,true));
		   
		   
			$offerYesshh = httpPost("https://login.yeesshh.com/admin/api/OfferNew?token=$yeesshhToken",$data1);
			
			fwrite($myfile, "YEESSH Response of OfferNew API:--\n\r");
			  fwrite($myfile, print_r($offerYesshh,true));
			  fwrite($myfile, "--- YEESSH OfferNew Api ENDS ".date('Y-m-d h:i:s')."-----\n\r");
			 fwrite($myfile, "-------------------- YEESSH camapign create ENDS ".date('Y-m-d h:i:s')."--------------\n\r");	
			 fclose($myfile);
			
			
			
			
			$offeryeesh=$userYesshh->response->created;
			if($offeryeesh){	
				if(isset($_COOKIE['FirstPop'])){
				 if(@$q['id']){
    
					$checkCreateUpdateHubspotAccountYeesshh = checkCreateUpdateHubspotAccountYeesshh($q['id']);


					if(isset($checkCreateUpdateHubspotAccountYeesshh[vid]) && !empty($checkCreateUpdateHubspotAccountYeesshh[vid])){
					$c_u_json = json_encode($checkCreateUpdateHubspotAccountYeesshh);
					mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccountYeesshh[vid]' WHERE `mydsp_user_id`='$q[id]'");

					}else{
					$c_u_json = json_encode($checkCreateUpdateHubspotAccountYeesshh);
					mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json'  WHERE `mydsp_user_id`='$q[id]'");
					}

					createHubspotAccountutf($q['id'],$hubspotutk);

				  }
			
				}
			      unset_cookie();
				 $redirectyeeshUrl = "https://dsp.yeesshh.com/advertiser/campaigns/edit/".$offeryeesh;
				 $encodeUrl = urlencode($redirectyeeshUrl); 
				 $url = "https://mydsp.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=".$encodeUrl;
				 echo $url;
			}
		}
	}
}

 if($_POST['platformType'] == "myDsp" ){
	
	$campaign_name = $_POST['campaign_name'];
	$adulttraf = $_POST['adulttraf'];
	$category = $_POST['category'];
	$url = "https://mydsp.yeesshh.com/account_advertiser_new_campaign.php?name=".$campaign_name."&campaign_for=pop&traffic_from=desktop&category=".$category."&adult_traffic=".$adulttraf;
    echo $url;
}








?>