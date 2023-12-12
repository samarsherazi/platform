<?php
@header("Content-Type: application/json; charset=UTF-8");
@header("Access-Control-Allow-Methods: POST");
@header("Access-Control-Max-Age: 3600");
@header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
@include_once '../../classes/dbclass.php';
@include_once '../functions.php';
error_reporting(0);
ini_set('display_errors', 0);
ini_set('always_populate_raw_post_data', -1);
$dbclass = new DBClass();
$connection = $dbclass->getConnection();
$data = json_decode(file_get_contents("php://input"));
if ($data) {

    $advertiserId = $connection->real_escape_string($data->advertiserId);
    $title = $connection->real_escape_string($data->title);
    $url = $connection->real_escape_string($data->url);
    $start_date = $connection->real_escape_string($data->start_date);
    $end_date = $connection->real_escape_string($data->end_date);
    $cpm = $connection->real_escape_string($data->bid);
    $budget = $connection->real_escape_string($data->budget);
    $frequencyperiod = $connection->real_escape_string($data->frequency_interval);
    $frequency = $connection->real_escape_string($data->frequency_value);
    $adult_content = $connection->real_escape_string($data->adult_content);
    $allow_adult = $connection->real_escape_string($data->allow_adult);
    $categorypre = $data->category;
    $categorycount = count($data->category);
    $minbid = $connection->real_escape_string($data->bid);
    $maxbid = $connection->real_escape_string($data->bid);
    $countrypost = 'all';
    $browserpost = '0';
    $opsyspost = '0';
    $originpost = '0';
    $keywordpost = '';
    $dvpost = '0';
    $devicebrandpost = '0';
    $connectiontypepost = '0';
    $mobilecarrierpost = '0';
    $publisherstargetingpost = '1';
    $publishertargeting_all = 1;
    $daily_limit = '0';
    $blacklisting_value = '0';
    $dayparting = '1-0;1-1;1-2;1-3;1-4;1-5;1-6;1-7;1-8;1-9;1-10;1-11;1-12;1-13;1-14;1-15;1-16;1-17;1-18;1-19;1-20;1-21;1-22;1-23;2-0;2-1;2-2;2-3;2-4;2-5;2-6;2-7;2-8;2-9;2-10;2-11;2-12;2-13;2-14;2-15;2-16;2-17;2-18;2-19;2-20;2-21;2-22;2-23;3-0;3-1;3-2;3-3;3-4;3-5;3-6;3-7;3-8;3-9;3-10;3-11;3-12;3-13;3-14;3-15;3-16;3-17;3-18;3-19;3-20;3-21;3-22;3-23;4-0;4-1;4-2;4-3;4-4;4-5;4-6;4-7;4-8;4-9;4-10;4-11;4-12;4-13;4-14;4-15;4-16;4-17;4-18;4-19;4-20;4-21;4-22;4-23;5-0;5-1;5-2;5-3;5-4;5-5;5-6;5-7;5-8;5-9;5-10;5-11;5-12;5-13;5-14;5-15;5-16;5-17;5-18;5-19;5-20;5-21;5-22;5-23;6-0;6-1;6-2;6-3;6-4;6-5;6-6;6-7;6-8;6-9;6-10;6-11;6-12;6-13;6-14;6-15;6-16;6-17;6-18;6-19;6-20;6-21;6-22;6-23;7-0;7-1;7-2;7-3;7-4;7-5;7-6;7-7;7-8;7-9;7-10;7-11;7-12;7-13;7-14;7-15;7-16;7-17;7-18;7-19;7-20;7-21;7-22;7-23;';
    $total_budget = $connection->real_escape_string($data->total_budget);
    $daily_budget = $connection->real_escape_string($data->daily_budget);


    $total_budget = !empty($total_budget) ? "'$total_budget'" : "NULL";
    $daily_budget = !empty($daily_budget) ? "'$daily_budget'" : "NULL";

    if ($total_budget) {
        $campaign_budget = 1;
    } else {
        $campaign_budget = 0;
    }

    $api_key = @$_SERVER['HTTP_API_KEY'];
    if (!$advertiserId) {
        $advertiserId = advIdByToken($api_key);
    }
    $errors = new stdClass;
    $errors->status = 100;
    $errors->message = array();
    if ($title == '') {
        $errors->message[] = "Enter your campaign title.";
    } else if ($url == '') {
        $errors->message[] = "Enter your landing page URL.";
    } else if ($minbid > $maxbid) {
        $errors->message[] = "The maximum bid must be equal or higher than the minimum bid.";
    } else if ($maxbid < 0.50) {
        $errors->message[] = "The bid must be equal or higher than $0.50 USD.";
    } else if ($budget < '1') {
        $errors->message[] = "The budget must be higher or equal to $1.00 USD.";
    } else if ($budget < $maxbid) {
        $errors->message[] = "The budget must be higher or equal to your maximum bid.";
    } else if (!$categorycount) {
        $errors->message[] = "Please select at least one category.";
    }
    // print_r($categorypre);exit;
    $categorypost = '';
    foreach ($categorypre as $categoryafter) {
        $categorypost .= $categoryafter . ";";
    }
    $categoryarr = substr($categorypost, 0, -1);
    if ($errors->message) {
        echo json_encode($errors);
        exit;
    }
    ///////////////////////////////////////////////////////////////////////
    //$response->data    = array();
    if (AuthenticateRequest($advertiserId, @$api_key)) {
        $userssql = "SELECT * FROM `users` WHERE `id` = '$advertiserId'";
        $result = $connection->query($userssql);
        $records = $result->fetch_object();
        if ($records) {
            $time = time();
            //echo ($records->username);
            $camp_sql = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`category`,`browser`,`os`,`origin`,
                         `keyword`,`cpm`,`budget`,`status`,`allowed`,`domain_targeted`,`adult_content`,`allow_adult`,
                         `start_date`,`end_date`,`delivery_speed`,`frequency_value`,`frequency_interval`,`dayparting`,
                         `devices`,`devicebrand`,`connectiontype`,`mobilecarrier`,`publishertargeting`, `subidtargeting`,
                         `daily_limit` , `daily_budget_limit`,`blacklisting`,`last_budget_applied`,`cloaking`, 
                         `previous_status`, `publishertargeting_all`, `campaign_budget`)
                    VALUES('$records->username','$title','$url','$countrypost','$categorypost','$browserpost','$opsyspost'
                    ,'$originpost','$keywordpost','$maxbid','$budget','Pending','2','','$adult_content','$allow_adult'
                    ,'$start_date','$end_date','even','$frequency','$frequencyperiod','$dayparting','$dvpost'
                    ,'$devicebrandpost','$connectiontypepost','$mobilecarrierpost','$publisherstargetingpost'
                    ,'0','$daily_limit', NULL,'$blacklisting_value'
                    ,'$time:$budget','" . $records->auto_cloaker . "', 'New', '$publishertargeting_all', '$campaign_budget')";
            //$connection->query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$records->username','Campaign submission','Your campaign has been successfully submitted. A <b>myDSP</b> agent will review it A.S.A.P.','info','$time','1')");
            $check = $connection->query($camp_sql);
            if (!$check) {
                $response = new stdClass;
                $response->status = 100;
                $response->message = $connection->error;
            } else {
                $campaign_id = $connection->insert_id;
                $ids = join(',', array_map('intval', $categorypre));
                $query = $connection->query("SELECT * FROM `publisher_categories` WHERE `category_id` IN(" . $ids . ") GROUP BY `publiser_id`");
                while ($row = $query->fetch_assoc()) {
                    $connection->query("INSERT INTO `campaign_publisher` (`campaign_id`,`publisher_id`,`bid_adjustment`) VALUES('$campaign_id','$row[publiser_id]','100')");
                }
                $connection->query("INSERT INTO `campaign_publisher` (`campaign_id`,`publisher_id`,`bid_adjustment`) VALUES('$campaign_id','*','0')");
                $connection->query("INSERT INTO `campaign_publisher_subids` (`campaign_id`,`publisher_id`,`publisher_subid`,`bid_adjustment`) VALUES('$campaign_id','*','*','100')");
                $connection->query("INSERT INTO `campaign_domains` (`campaign_id`,`domain`,`bid_adjustment`) VALUES('$campaign_id','*','100')");
                $camQuery = $connection->query("SELECT count(id) as count FROM `campaigns`  WHERE `username`='$records->username'");
                $camResult = $camQuery->fetch_object();
                if ($camResult->count == 1) {
                    require '../../../function.php';
                    $check = checkCreateUpdateBalanceHubspot($records->id, 'opportunity');
                }
                $response = new stdClass;
                $response->status = 200;
                $response->message = "You have successfully submitted your campaign for verification.";
            }
        } else {
            $response = new stdClass;
            $response->status = 200;
            $response->message = "User does not Exist.";
        }
    } else {
        $response = new stdClass;
        $response->status = 100;
        $response->message = "Authentication error!";
    }
} else {
    $response = new stdClass;
    $response->status = 100;
    $response->message = "Invalid Request!";
}
echo json_encode($response);
exit;
?>