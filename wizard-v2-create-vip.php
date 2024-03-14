<?php
ob_clean();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/function.php';
require_once __DIR__ . '/app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;


// echo "cookie : ".$_COOKIE['PuTlogged'];
// exit;
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
file_put_contents('camp_data.txt', json_encode($_POST));
// if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
// if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
if (isset($_POST['status_after_approval']) && !empty($_POST['status_after_approval'])) {
    $statusAfterApproval = $_POST['status_after_approval'] == 1 ? 1 : 0;
} else {
    $statusAfterApproval = NULL;
}
// print_r($q);
function unset_cookie()
{
    setcookie("FirstPop", null, -1, "/", ".yeesshh.com");
}

$hubspotutk = htmlspecialchars($_REQUEST["hubspotutk"], ENT_QUOTES);
$as = $_POST['platformType'];
if ($_POST['platformType'] == "yeessh") {
    $feedValue = $_POST['feedvalue'];
    $getAdvertiserId = mysql_query("select platform_user_id from user_platform_mapping where mydsp_user_id = " . $q["id"] . " and platform_name = 'my.yeesshh' LIMIT 1");
    if (mysql_num_rows($getAdvertiserId) > 0) {
        $feedValue = $_POST['feedvalue'];
        $getPlatform_id = mysql_fetch_assoc($getAdvertiserId);
        $platform_advertiser_id = $getPlatform_id['platform_user_id'];
        $yeesshhToken = creatToken();
        $platform_advertiser_id1 = (int)$platform_advertiser_id;
        if ($yeesshhToken) {
            $campaignName = $_POST['campaign_name'];
            $data = array();
            $data['advertiser_id'] = $platform_advertiser_id1;
            $data['type'] = 'CPV';
            $data['name'] = $campaignName;
            $data['remotefeed_id'] = (int)$feedValue;
            $data['budget_limiter_type'] = 'ASAP';
            $data['clicks_per_ip'] = 5;
            // $budget_total = (float)$_POST['total_budget'];
            // if($budget_total){
            // 	$data['budget_total'] = $budget_total;
            // }
            if ($_POST['daily_budget']) {
                $data['budget_daily'] = (float)$_POST['daily_budget'];
            }
            // if($_SERVER['REMOTE_ADDR']  == '51.178.249.191'){
            // 	print_r($data);exit;
            // }
            // file_put_contents('camp_data11.txt',json_encode($data));
            // echo json_encode($data);
            $myfile = fopen(__DIR__ . '/logs/AdkcampaignsCreate.log', "a");
            // print_r($data);exit;
            fwrite($myfile, "----------------- YEESSH Create Campaign start" . date('Y-m-d h:i:s') . "----------------------\n\r");
            fwrite($myfile, "--- YEESSH Advertiser ID: " . $platform_advertiser_id1 . "-----\n\r");
            fwrite($myfile, "--- YEESSH Campaign Api starts " . date('Y-m-d h:i:s') . "--------------------\n\r");
            fwrite($myfile, print_r($data, true));
            $userYesshh = httpPost("https://login.yeesshh.com/admin/api/Campaign?token=$yeesshhToken", $data);
            fwrite($myfile, "---YEESSH campign APi Response:-----\n\r");
            fwrite($myfile, print_r($userYesshh, true));
            $offeryeesh = $userYesshh->response->created;
            /* Geting Max Bid Vallue */
            $maxbid = (float)str_replace("$", "", $_POST['maxbid']);
            if ($maxbid < 0.01) {
                $maxbid = 0.01;
            }
            $as = strtoupper($_POST['device_types']);
            if (!in_array($as, ['MOBILE', 'DESKTOP'])) $as = 'MOBILE';

             //Saving the data in campaign_adk table

             mysql_query("INSERT INTO `campaigns_adk`(`advertiser_id`, `campaign_id`, `status_after_approval`)
             VALUES ('$platform_advertiser_id1','$offeryeesh','$statusAfterApproval')");

             //


            $maxbid1 = $maxbid / 1000;
            $data1['ad_campaign_id'] = $offeryeesh;
            $data1['name'] = $campaignName;
            $data1['advertiser_id'] = $platform_advertiser_id1;
            $data1['bid'] = $maxbid1;
            $data1['device_types'] = ([$as]);
            $data1['traffic_type'] = 'ALL';
            $data1['e_cpm'] = $maxbid;
            /*$data1['imp_url'] = $_POST['imp_url']; */
            fwrite($myfile, "---YEESSH OfferNew Api starts " . date('Y-m-d h:i:s') . "-----\n\r");
            fwrite($myfile, print_r($data1, true));
            $offerYesshh = httpPost("https://login.yeesshh.com/admin/api/OfferNew?token=$yeesshhToken", $data1);
            fwrite($myfile, "YEESSH Response of OfferNew API:--\n\r");
            fwrite($myfile, print_r($offerYesshh, true));
            fwrite($myfile, "--- YEESSH OfferNew Api ENDS " . date('Y-m-d h:i:s') . "-----\n\r");
            fwrite($myfile, "-------------------- YEESSH camapign create ENDS " . date('Y-m-d h:i:s') . "--------------\n\r");
            $offerYesshhID = $offerYesshh->response->created;
            /* Campaign URL Offer Fileds Add Details APi CALL */
            /*	$variable = $_POST['url']; */
            $url = $_POST['url'];
            $last_url_digit = substr($url, -1);
            if ($last_url_digit == '&') {
                $variable = substr_replace($url, "", -1);
            } else {
                $variable = $url;
            }
            $offeradd_fields = new stdClass;
            $offeradd_fields->title = 'Campaign URL';
            $offeradd_fields->display = $variable;
            $offeradd_fields->dest_url = $variable;
            $campaign_url = new stdClass;
            $campaign_url->mode = 'REPLACE';
            $campaign_url->create = [$offeradd_fields];
            fwrite($myfile, "---YEESSH Offer Campaing URl ADS Api starts " . date('Y-m-d h:i:s') . "-----\n\r");
            fwrite($myfile, print_r($campaign_url, true));
            $offerNewAddd = httpPut("https://login.yeesshh.com/admin/api/OfferNew/Ad/$offerYesshhID?token=$yeesshhToken", $campaign_url);
            fwrite($myfile, "YEESSH Response of OfferNew API:--\n\r");
            fwrite($myfile, print_r($offerNewAddd, true));
            fwrite($myfile, "--- YEESSH Offer Campaing URl AD " . date('Y-m-d h:i:s') . "-----\n\r");
            fwrite($myfile, "-------------------- YEESSH Offer Campaing URl AD " . date('Y-m-d h:i:s') . "--------------\n\r");
            if ($offerNewAddd->status == 'Error') {
                $deleteurl = "https://login.yeesshh.com/admin/api/Campaign/$offeryeesh?token=$yeesshhToken";
                //$campaingdelete =	httpPut("https://login.yeesshh.com/admin/api/Campaign/$offeryeesh?token=$yeesshhToken");
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => $deleteurl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'DELETE',
                ));
                $response = curl_exec($curl);
                curl_close($curl);
                fwrite($myfile, "Campaing Delete:--\n\r");
                fwrite($myfile, print_r($response, true));
                echo json_encode(array("field" => $platform_advertiser_id1, "platform" => 'macros_error', "message" => $offerNewAddd->message));
                exit;
            }
            /* UPdate the Country Filed in the location */
            $variable = $_POST['country'];
            $ab = array();
            $bollen = true;
            foreach ($variable as $key => $value) {
                $lowphp = strtolower($value);
                $location_countrues = new stdClass;
                $location_countrues->id = $lowphp;
                $location_countrues->type = 'COUNTRY';
                $location_countrues->enabled = (bool)$bollen;
                $ab[] = $location_countrues;
            }
            $location_object = new stdClass;
            $location_object->mode = 'REPLACE';
            $location_object->edit = $ab;
            if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
                $ip = $_SERVER['HTTP_CLIENT_IP'];
            } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            } else {
                $ip = $_SERVER['REMOTE_ADDR'];
            }
            fwrite($myfile, "---YEESSH Offer lOCATION UPdate " . date('Y-m-d h:i:s') . "-----\n\r");
            fwrite($myfile, print_r($location_object, true));
            $offerLocation = httpPut("https://login.yeesshh.com/admin/api/OfferNew/Location/$offerYesshhID?token=$yeesshhToken", $location_object);
            fwrite($myfile, "YEESSH Response of OfferLocation API:--\n\r");
            fwrite($myfile, print_r($offerLocation, true));
            fwrite($myfile, "--- YEESSH OfferLocation ENDS " . date('Y-m-d h:i:s') . "-----\n\r");
            fwrite($myfile, "--- User Detials-----\n\r");
            fwrite($myfile, print_r($q, true));
            fwrite($myfile, "User IP " . $ip . "\n\r");
            fwrite($myfile, "-------------------- YEESSH camapign create ENDS " . date('Y-m-d h:i:s') . "--------------\n\r");
            fclose($myfile);
            $offeryeesh = $userYesshh->response->created;
            if ($offeryeesh) {
                if (isset($_COOKIE['FirstPop'])) {
                    if (@$q['id']) {
                        $checkCreateUpdateHubspotAccountYeesshh = checkCreateUpdateHubspotAccountYeesshh($q['id']);
                        if (isset($checkCreateUpdateHubspotAccountYeesshh[vid]) && !empty($checkCreateUpdateHubspotAccountYeesshh[vid])) {
                            $c_u_json = json_encode($checkCreateUpdateHubspotAccountYeesshh);
                            mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccountYeesshh[vid]' WHERE `mydsp_user_id`='$q[id]'");
                        } else {
                            $c_u_json = json_encode($checkCreateUpdateHubspotAccountYeesshh);
                            mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json'  WHERE `mydsp_user_id`='$q[id]'");
                        }
                    }
                }
                unset_cookie();
                /*
                     $redirectyeeshUrl = "https://dsp.yeesshh.com/advertiser/campaigns/edit/".$offeryeesh;
                     $encodeUrl = urlencode($redirectyeeshUrl);
                     $url = "https://platform.yeesshh.com/redirects_login.php?type=yeesshh&redirectUrl=".$encodeUrl;
                     */
                echo json_encode(array("field" => $platform_advertiser_id1, "platform" => 'yeessh'));
                exit;
            }
        } else {
            echo json_encode(array("field" => "https://platform.yeesshh.com/wizard-v2.php", "platform" => 'nofound'));
            exit;
        }
    }
}
if ($_POST['platformType'] == "myDsp") {
    $myfile = fopen("logs/wizard.log", "a");
    fwrite($myfile, "------------------ mydsp Campaign start" . date('Y-m-d h:i:s') . "--------------------\n\r");
    fwrite($myfile, "----------------------------------------------------------------------------------\n\r");
    $isVip = 0;
    if ($_POST['isVip'] == 1) {
        $isVip = $_POST['isVip'];
    }
    if (isset($_POST['domain'])) {
        $domainsArray = explode("\n", $_REQUEST['domain']);
        $domainsArray = array_filter($domainsArray, 'trim');
        $domains = array_map('trim', $domainsArray);
        $vipDomain = array_unique($domains);
    }
    $campaign_name = $_POST['campaign_name'];
    $adulttraf = $_POST['adulttraf'];
    $category = $_POST['category'];
    $maxbid = $_POST['maxbid'];
    $device_type = $_POST['device_types'];
    $country = $_POST['country'];
    $subidstargetingpost = '0';
    $total_budget = $_POST['total_budget'];
    $daily_budget = $_POST['daily_budget'];
    $total_budget = !empty($total_budget) ? "'$total_budget'" : "NULL";
    $daily_budget = !empty($daily_budget) ? "'$daily_budget'" : "NULL";
    $campaign_budget = 0;
    $category = $category . ';';
    if ($device_type == 'mobile') {
        $as = 4;
    } else {
        $as = 2;
    }
    if ($as == 4) {
        $os = array(0, 13, 2, 27, 8);
        $browser = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);
    } else {
        $os = array(28, 15, 14);
        $browser = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);
    }
    foreach ($browser as $browserafter) {
        $browserpost .= $browserafter . ";";
    }
    $browserarr = substr($browserpost, 0, -1);
    $browserarr = explode(";", $browserarr);
    foreach ($os as $opsysafter) {
        $opsyspost .= $opsysafter . ";";
    }
    $opsysarr = substr($opsyspost, 0, -1);
    $opsysarr = explode(";", $opsysarr);
    if (isset($_POST['selectedBrowsers']) && $_POST['selectedBrowsers'] != '') {
        $selectedBrowsers = $_POST['selectedBrowsers'] . ";";
    } else {
        $selectedBrowsers = '1;2;3;4;5;6;7;8;9;10;';
    }
    if (isset($_POST['selectedOs']) && $_POST['selectedOs'] != '') {
        $selectedOs = $_POST['selectedOs'] . ";";
    } else {
        $selectedOs = "28;15;14;0;13;2;27;8;";
    }
    foreach ($country as $countryafter) {
        $countrypost .= $countryafter . ";";
    }
    $url = $_POST['url'];
    $last_url_digit = substr($url, -1);
    if ($last_url_digit == '&') {
        $campaign_url = substr_replace($url, "", -1);
    } else {
        $campaign_url = $url;
    }
    if ($isVip) {
        if ($maxbid < 10) { // Because sent bid*1000
            echo json_encode(array("Error ! CPC should be more than 0.01", "platform" => 'error'));
            exit;
        }
    } else {
        if ($maxbid < 0.01) {
            echo json_encode(array("Error ! CPM should be more than 0.01", "platform" => 'error'));
            exit;
        }
    }
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    fwrite($myfile, print_r($_POST, true));
    fwrite($myfile, "=========================================================== User Detial ================================================\n\r");
    fwrite($myfile, print_r($q, true));
    fwrite($myfile, "User IP " . $ip . "\n\r");
    if (($user == 'intTest01') || ($user == 'tgves') ||
        ($user == 'hari_yeessshh') || ($user == 'SalinderTest2') || ($user == 'testuser1') ||
        ($user == 'testname2') || ($user == 'ramankumar') || ($user == 'fgfgg') || ($user == 'tgves_11782') || ($user == 'tgves_11785')) {
        $camp_sql = "UPDATE `campaigns` SET `id`=406,`username`='$user',`title`='$campaign_name',`url`='$campaign_url',`country`='$countrypost',`category`='$category',`browser`='$browserpost',`os`='$opsyspost',`origin`='0',`keyword`=' ',`cpm`='$maxbid',`budget`=$total_budget,`status`='Pending',`allowed`= '2',`domain_targeted`='',`adult_content`='$adulttraf',`allow_adult`='no',`start_date`=' ',`end_date`=' ',`delivery_speed`='asap',`frequency_value`='5',`frequency_interval`='Day' ,`dayparting`='1-0;1-1;1-2;1-3;1-4;1-5;1-6;1-7;1-8;1-9;1-10;1-11;1-12;1-13;1-14;1-15;1-16;1-17;1-18;1-19;1-20;1-21;1-22;1-23;2-0;2-1;2-2;2-3;2-4;2-5;2-6;2-7;2-8;2-9;2-10;2-11;2-12;2-13;2-14;2-15;2-16;2-17;2-18;2-19;2-20;2-21;2-22;2-23;3-0;3-1;3-2;3-3;3-4;3-5;3-6;3-7;3-8;3-9;3-10;3-11;3-12;3-13;3-14;3-15;3-16;3-17;3-18;3-19;3-20;3-21;3-22;3-23;4-0;4-1;4-2;4-3;4-4;4-5;4-6;4-7;4-8;4-9;4-10;4-11;4-12;4-13;4-14;4-15;4-16;4-17;4-18;4-19;4-20;4-21;4-22;4-23;5-0;5-1;5-2;5-3;5-4;5-5;5-6;5-7;5-8;5-9;5-10;5-11;5-12;5-13;5-14;5-15;5-16;5-17;5-18;5-19;5-20;5-21;5-22;5-23;6-0;6-1;6-2;6-3;6-4;6-5;6-6;6-7;6-8;6-9;6-10;6-11;6-12;6-13;6-14;6-15;6-16;6-17;6-18;6-19;6-20;6-21;6-22;6-23;7-0;7-1;7-2;7-3;7-4;7-5;7-6;7-7;7-8;7-9;7-10;7-11;7-12;7-13;7-14;7-15;7-16;7-17;7-18;7-19;7-20;7-21;7-22;7-23;',`devices`='$as',`devicebrand`='0',`connectiontype`='0',`mobilecarrier`='0',`publishertargeting`='1',`subidtargeting`='$subidstargetingpost',`daily_limit`='0',`daily_budget_limit`=" . $daily_budget . ",`blacklisting`='0',`last_budget_applied`='0',`cloaking`='" . $q["auto_cloaker"] . "',`previous_status`='New',`publishertargeting_all`='1' where `id`=406";
        fwrite($myfile, "=========================================================== Test Campaign ================================================\n\r");
        fwrite($myfile, "SQL \n\r");
        fwrite($myfile, print_r($camp_sql, true) . "\n\r");
        mysql_query($camp_sql);
        $campaign_id = mysql_insert_id();
        if ($campaign_id) {
            setcookie("campaignexist", null, -1, "/", ".yeesshh.com");
        }
        fwrite($myfile, "Campaign Id " . $campaign_id . "\n\r");
        mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','*','*','100')");
        if (!empty($vipDomain)) {
            foreach ($vipDomain as $domainValue) {
                mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','$domainValue','100')");
            }
            mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','*','0')");
        } else {
            mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','*','100')");
        }
        mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign submission','Your campaign has been successfully submitted. A <b>myDSP</b> agent will review it A.S.A.P.','info','$time','1')");
        echo json_encode(array("field" => $q['id'], "platform" => 'myDsp'));
        fclose($myfile);
        exit;
        die();
    }
    // New column data - ad_format
    if (isset($_POST['ad_format'])) {
        $ad_format = $_POST['ad_format'];
    } else {
        $ad_format = $isVip ? '116' : '1';
    }
    if ($isVip == 0) {
        $camp_sql = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`category`,`ad_format`,`browser`,`os`,`origin`,`keyword`,`cpm`,`budget`,`status`,`allowed`,`domain_targeted`,`adult_content`,`allow_adult`,`start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,`devices`,`devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`, `daily_limit` , `daily_budget_limit`,`blacklisting`,`last_budget_applied`,`cloaking`, `previous_status`, `publishertargeting_all`,`campaign_budget`,`status_after_approval`) 
	VALUES('$user','$campaign_name','$campaign_url','$countrypost','$category','$ad_format','$browserpost','$opsyspost','0',' ','$maxbid',$total_budget,'Pending','2','','$adulttraf','0','0','0','asap','5','Day',
	'1-0;1-1;1-2;1-3;1-4;1-5;1-6;1-7;1-8;1-9;1-10;1-11;1-12;1-13;1-14;1-15;1-16;1-17;1-18;1-19;1-20;1-21;1-22;1-23;2-0;2-1;2-2;2-3;2-4;2-5;2-6;2-7;2-8;2-9;2-10;2-11;2-12;2-13;2-14;2-15;2-16;2-17;2-18;2-19;2-20;2-21;2-22;2-23;3-0;3-1;3-2;3-3;3-4;3-5;3-6;3-7;3-8;3-9;3-10;3-11;3-12;3-13;3-14;3-15;3-16;3-17;3-18;3-19;3-20;3-21;3-22;3-23;4-0;4-1;4-2;4-3;4-4;4-5;4-6;4-7;4-8;4-9;4-10;4-11;4-12;4-13;4-14;4-15;4-16;4-17;4-18;4-19;4-20;4-21;4-22;4-23;5-0;5-1;5-2;5-3;5-4;5-5;5-6;5-7;5-8;5-9;5-10;5-11;5-12;5-13;5-14;5-15;5-16;5-17;5-18;5-19;5-20;5-21;5-22;5-23;6-0;6-1;6-2;6-3;6-4;6-5;6-6;6-7;6-8;6-9;6-10;6-11;6-12;6-13;6-14;6-15;6-16;6-17;6-18;6-19;6-20;6-21;6-22;6-23;7-0;7-1;7-2;7-3;7-4;7-5;7-6;7-7;7-8;7-9;7-10;7-11;7-12;7-13;7-14;7-15;7-16;7-17;7-18;7-19;7-20;7-21;7-22;7-23;',
	'$as','0','0','0','1','$subidstargetingpost','0'," . $daily_budget . ",'0','0','" . $q["auto_cloaker"] . "', 'New', '1','0', " . ($statusAfterApproval ?: 'NULL') . ")";
    } else if ($isVip == 1) {
        $camp_sql = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`category`,`ad_format`,`browser`,`os`,`origin`,`keyword`,`cpm`,`budget`,`status`,`allowed`,`domain_targeted`,`adult_content`,`allow_adult`,`start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,`devices`,`devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`, `daily_limit` , `daily_budget_limit`,`blacklisting`,`last_budget_applied`,`cloaking`, `previous_status`, `publishertargeting_all`,`campaign_budget`,`status_after_approval`) 
		VALUES('$user','$campaign_name','$campaign_url','$countrypost','$category','$ad_format','$selectedBrowsers','$selectedOs','0',' ','$maxbid',$total_budget,'Pending','2','','$adulttraf','0','0','0','asap','5','Day',
		'1-0;1-1;1-2;1-3;1-4;1-5;1-6;1-7;1-8;1-9;1-10;1-11;1-12;1-13;1-14;1-15;1-16;1-17;1-18;1-19;1-20;1-21;1-22;1-23;2-0;2-1;2-2;2-3;2-4;2-5;2-6;2-7;2-8;2-9;2-10;2-11;2-12;2-13;2-14;2-15;2-16;2-17;2-18;2-19;2-20;2-21;2-22;2-23;3-0;3-1;3-2;3-3;3-4;3-5;3-6;3-7;3-8;3-9;3-10;3-11;3-12;3-13;3-14;3-15;3-16;3-17;3-18;3-19;3-20;3-21;3-22;3-23;4-0;4-1;4-2;4-3;4-4;4-5;4-6;4-7;4-8;4-9;4-10;4-11;4-12;4-13;4-14;4-15;4-16;4-17;4-18;4-19;4-20;4-21;4-22;4-23;5-0;5-1;5-2;5-3;5-4;5-5;5-6;5-7;5-8;5-9;5-10;5-11;5-12;5-13;5-14;5-15;5-16;5-17;5-18;5-19;5-20;5-21;5-22;5-23;6-0;6-1;6-2;6-3;6-4;6-5;6-6;6-7;6-8;6-9;6-10;6-11;6-12;6-13;6-14;6-15;6-16;6-17;6-18;6-19;6-20;6-21;6-22;6-23;7-0;7-1;7-2;7-3;7-4;7-5;7-6;7-7;7-8;7-9;7-10;7-11;7-12;7-13;7-14;7-15;7-16;7-17;7-18;7-19;7-20;7-21;7-22;7-23;',
		'$as','0','0','0','1','$subidstargetingpost','0'," . $daily_budget . ",'0','0','" . $q["auto_cloaker"] . "', 'New', '1','0', " . ($statusAfterApproval ?: 'NULL') . ")";
    }
    $abc = mysql_query($camp_sql);
    if (!$abc) {
        echo "Mysql Query Error: " . mysql_error();
        die();
    }
    fwrite($myfile, "SQL \n\r");
    fwrite($myfile, print_r($camp_sql, true) . "\n\r");
    // $campaign_id = $last_id;
    $campaign_id = mysql_insert_id();
    if ($campaign_id) {
        setcookie("campaignexist", null, -1, "/", ".yeesshh.com");
        if ($ad_format == 116) {
            // Insert default subcategories
            $query = "INSERT INTO `campaign_sub_categories` (`campaign_id`, `category_id`, `sub_category_id`, `specialization`) VALUES ";
            $values = [];
            $default_sub_categories_ids = ['*', 3, 5, 6, 8];
            foreach ($default_sub_categories_ids as $id) {
                $row = [
                    'campaign_id' => $campaign_id,
                    'category_id' => 116,
                    'sub_category_id' => $id === '*' ? "'*'" : $id,
                    'specialization' => $id !== '*' ? 100 : 0,
                ];
                $values[] = "(" . implode(', ', $row) . ")";
            }
            $query = $query . implode(', ', $values) . ";";
            if (!mysql_query($query)) {
                fwrite($myfile, "--Failed to insert data in the `campaign_sub_categories` table.\n\r");
                fwrite($myfile, "--Query: <" . $query . ">\n\r" . mysql_error());
            }
        }
    }
    fwrite($myfile, "Campaign Id " . $campaign_id . "\n\r");
    mysql_query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','*','*','100')");
    if (!empty($vipDomain)) {
        foreach ($vipDomain as $domainValue) {
            mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','$domainValue','100')");
        }
        mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','*','0')");
    } else {
        mysql_query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','*','100')");
    }
    mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign submission','Your campaign has been successfully submitted. A <b>myDSP</b> agent will review it A.S.A.P.','info','$time','1')");
    echo json_encode(array("field" => $q['id'], "platform" => 'myDsp'));
    fclose($myfile);
    exit;
}
?>