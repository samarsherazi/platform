<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ob_clean();
require_once 'config.php';
require_once 'function.php';
if (!(isset($_COOKIE['PuTlogged']))) {header('location: logout.php');die();}
if ($_COOKIE['PuTlogged'] == '') {header('location: logout.php');die();}
  $hubspotutk = htmlspecialchars($_REQUEST["hubspotutk"],ENT_QUOTES);
function unsetFirstCookie(){
	setcookie("FirstPop",null,-1,"/",".yeesshh.com");
	setcookie("ForceCampaign",null,-1,"/",".yeesshh.com");
}
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));

if ($_POST['platformType'] == "eurreka") {
	$getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = " . $q["id"] . " and platform_name = 'eureekkaa' LIMIT 1");

	if (mysql_num_rows($getAdvertiserId) > 0) {
		$feedValue = (int) $_POST['feedvalue'];
		$getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
		$platform_advertiser_id = $getPlatform_id['platform_user_id'];
		$eurreekkaaToken = creatTokenEurreekka();

		$platform_advertiser_id1 = (int) $platform_advertiser_id;
		if ($eurreekkaaToken) {
			$campaignName = $_POST['campaign_name'];
			$data['advertiser_id'] = $platform_advertiser_id1;
			$data['type'] = 'PUSH';
			$data['name'] = $campaignName;
			$data['remotefeed_id'] = $feedValue;
			$userEurrkea = httpPost("https://login.eureekkaa.com/admin/api/Campaign?token=$eurreekkaaToken", $data);
			$offereurrkkaa = $userEurrkea->response->created;
			$data1['ad_campaign_id'] = $offereurrkkaa;
			$data1['name'] = $campaignName;
			//$data1['offers_feed_id'] = $feedValue;
			$data1['bid'] = 0.001;
              
			$offerYesshh = httpPost("https://login.eureekkaa.com/admin/api/OfferNew?token=$eurreekkaaToken", $data1);
			// print_r($offerYesshh);
			 // exit;
			$offereurrkkaa = $userEurrkea->response->created;
			if ($offerYesshh) {
				$redirectEurrekaUrl = "https://push.eureekkaa.com/advertiser/campaigns/edit/".$offereurrkkaa;
				$encodeUrl = urlencode($redirectEurrekaUrl);
				$url = "https://mydsp.yeesshh.com/redirects_login_unique_flow.php?type=eurreka&redirectUrl=".$encodeUrl;
				
				
				/* HUBSPOT UPDATE PRODUCT BROUGHT STARTS */
					$hubspotutk = htmlspecialchars($_REQUEST["hubspotutk"],ENT_QUOTES);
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
					
				}
					
				/* HUBSPOT UPDATE PRODUCT BROUGHT ENDS */
				
				
				unsetFirstCookie();
				echo $url;
				exit;
			}
		}
	}



if ($_POST['platformType'] == "yeessh") {
	$feedValue = $_POST['feedvalue'];
	$getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = " . $q["id"] . " and platform_name = 'my.yeesshh' LIMIT 1");

	if (mysql_num_rows($getAdvertiserId) > 0) {
		$feedValue = (int) $_POST['feedvalue'];
		$getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
		$platform_advertiser_id = $getPlatform_id['platform_user_id'];
		$yeesshhToken = creatToken();
		$platform_advertiser_id1 = (int) $platform_advertiser_id;
		if ($yeesshhToken) {
			$campaignName = $_POST['campaign_name'];
			$data = array();
			$data['advertiser_id'] = $platform_advertiser_id1;
			$data['type'] = 'CPV';
			$data['name'] = $campaignName;
			//$data['feedlist_mode'] = "WHITELIST";
			$data['remotefeed_id'] = $feedValue;

			
			$userYesshh = httpPost("https://login.yeesshh.com/admin/api/Campaign?token=$yeesshhToken", $data);
			 
			$offeryeesh = $userYesshh->response->created;
			$data1['ad_campaign_id'] = $offeryeesh;
			$data1['name'] = $campaignName;
			$data1['advertiser_id'] = $platform_advertiser_id1;
			$data1['bid'] = 0.001;

			$offerYesshh = httpPost("https://login.yeesshh.com/admin/api/OfferNew?token=$yeesshhToken", $data1);
			$offeryeesh = $userYesshh->response->created;
			if ($offeryeesh) {
				$redirectyeeshUrl = "https://dsp.yeesshh.com/advertiser/campaigns/edit/" . $offeryeesh;
				$encodeUrl = urlencode($redirectyeeshUrl);
				$url = "https://mydsp.yeesshh.com/redirects_login_unique_flow.php?type=yeesshh&redirectUrl=" . $encodeUrl;				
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
					
				
				
				unsetFirstCookie();
				echo $url;
			}
		}
	}
}

if ($_POST['platformType'] == "myDsp") {

	$campaign_name = $_POST['campaign_name'];
	$adulttraf = $_POST['adulttraf'];
	$category = $_POST['category'];
	$url = "https://mydsp.yeesshh.com/account_advertiser_new_campaign_unique_flow.php?name=" . $campaign_name . "&campaign_for=pop&traffic_from=desktop&category=" . $category . "&adult_traffic=" . $adulttraf;
	unsetFirstCookie();
	echo $url;
}

?>