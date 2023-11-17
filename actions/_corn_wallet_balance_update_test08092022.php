<?php

// phpinfo(); 
die();
error_reporting(1);
date_default_timezone_set('America/Los_Angeles');
ini_set('display_startup_errors', 1);
ini_set('display_errors', 1);
ini_set('max_execution_time', 0);
ini_set('memory_limit', '2048M');

/* Function which need us */
require_once '../function.php';
require_once '../_admz/helper.php';

/* Call Database */
$ho = "192.168.0.3";
$ur = "pads_popeyeads_web";
$ps = "p0p3y3ads";
$db_name = "popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps") or die('Can not connect.');

// Check connection
if (!mysql_select_db("$db_name", $link)) {
    $str_error .= "Failed to connect to MySQL: " . mysql_errno($link) . "\n";
}
$str_error = "";
$ip = get_client_ip();


/* Get the API Tokkenv*/
$yeesshhToken  =  creatToken();
$eurrekaToken  =  creatTokenEurreekka();


/* Advertiser ID of DSP active Campaign*/
$advertiserIDYesshh = httpGet("https://login.yeesshh.com/admin/api/Campaign/?filters=is_active:1&token=$yeesshhToken&columns=advertiser_id");
foreach ($advertiserIDYesshh->response as $key => $value) {
    $adver_yesshh = $value->advertiser_id;
    $getadvid = getadvid($adver_yesshh, 1);
    if ($getadvid) {
        $mydspid = $getadvid['mydsp_user_id'];
        $mydspcommon[] = $mydspid;
    }
}



/* Advertiser ID of Eureka active Campaign */
$advertiserIDeureka = httpGet("https://login.eureekkaa.com/admin/api/Campaign/?filters=is_active:1&token=$eurrekaToken&columns=advertiser_id");
foreach ($advertiserIDeureka->response as $key => $value) {
    $adver_eureka = $value->advertiser_id;
    $getadvid = getadvid($adver_eureka, 2);
    if ($getadvid) {
        $mydspid = $getadvid['mydsp_user_id'];
        $mydsp_eureka[] = $mydspid;
    }
}



/* myDSP active campaign */

$mydsp_username_active_campaign = mysql_query('SELECT username FROM campaigns WHERE status="Active"');
while ($row = mysql_fetch_assoc($mydsp_username_active_campaign)) {
    $mydspusername = $row['username'];


    $mydspidquery = mysql_query("SELECT id FROM users WHERE username = '" . $mydspusername . "'");
    $mydspid =  mysql_fetch_assoc($mydspidquery);
    $mydsp[] = $mydspid['id'];
}

$mydspcommon = array_unique(array_merge($mydspcommon, $mydsp_eureka), SORT_REGULAR);
$totalactiveadvertisre = array_unique(array_merge($mydspcommon, $mydsp), SORT_REGULAR);


foreach ($totalactiveadvertisre as $key => $value) {
    /*  Fetching Data */
    $mydspDATA = mydspDATA($value);
    $adv_dsp_id = getadvidfinal($value, 1);
    $adv_eureka_id = getadvidfinal($value, 2);
    //Fetch the value which required
    $mydsp_balance = $mydspDATA['money'];
    $mydsp_min_balance = $mydspDATA['min_balance'];
    $mydsp_last_balance_add = $mydspDATA['last_amount_updated'];
    $mydsp_username = $mydspDATA['username'];
    $dspbalance = mainbalance($adv_dsp_id['platform_user_id'], $yeesshhToken);
    $eurrekabalance = eurekaDATA($adv_eureka_id['platform_user_id'], $eurrekaToken);

    // echo $adv_eureka_id['platform_user_id'] . '<br>';
    // echo $adv_dsp_id['mydsp_user_id'] . '<br>';
    // echo $mydsp_username . '<br>';
    // echo $mydspDATA['username'] . '<br>';
    // echo $mydspDATA['money'] . '<br>';
    // echo $mydspDATA['min_balance'] . '<br>';


    // Check the remaining balance
    $eureka_remaining_balance = $mydsp_last_balance_add - $eurrekabalance;
    $mydsp_remaining_balance = $mydsp_last_balance_add - $mydsp_balance;
    $dspremainingbalance = $mydsp_last_balance_add - $dspbalance;


    $balanceused = $eureka_remaining_balance + $mydsp_remaining_balance;

    $balanceuseddsp = $dspremainingbalance + $mydsp_remaining_balance;

    $amountremaining = $dspbalance - $balanceused_mydsp;
	$minbalance = $amountremaining * min_bal;

    echo $minbalance;



    // echo 'Remaining Amount - ' . $amountremaining . ' - DSP ID - ' . $adv_dsp_id['platform_user_id'] . ' - MyDSP ID - ' . $value . ' - Eureka ID - ' . $adv_eureka_id['platform_user_id'] . '</br>';

    $date = date("Y-m-d");
    $insertra = insertra($value, $mydsp_username, $amountremaining,$date);
}


function insertra($value, $mydsp_username, $amountremaining,$date)
{
    // echo "INSERT INTO `transactions`(`user_id`, `username`, `is_monthly`, `type`, `paypal`, `amount`, `payment_system`, `tax`, `bonus`, `date`, `status`, `gateway`, `gateway_response`, `comments`, `description`, `money_applied_date`, `created_at`) VALUES ('$value','$mydsp_username','0','	
    // CHARGE',null,'$amountremaining','MANUAL','0.00','0.00','$date','APPROVED','','','','','','')"."<br><br>";
}
// function update(){
//    echo "UPDATE `transactions` SET `id`=[value-1],`user_id`=[value-2],`username`=[value-3],`is_monthly`=[value-4],`type`=[value-5],`paypal`=[value-6],`amount`=[value-7],`payment_system`=[value-8],`tax`=[value-9],`bonus`=[value-10],`date`=[value-11],`status`=[value-12],`gateway`=[value-13],`gateway_response`=[value-14],`comments`=[value-15],`description`=[value-16],`money_applied_date`=[value-17],`created_at`=[value-18] WHERE 1"
// }


/* Function used above */


function mainbalance($id, $yeesshhToken)
{
    $adve_dsp_balance = httpGet("https://login.yeesshh.com/admin/api/Advertiser/$dsp_id?token=$yeesshhToken&columns=balance");
    $ysshbalance = $adve_dsp_balance->response->$id->balance;
    return $ysshbalance;
}

function getadvid($yesshid, $platform)
{
    $mydsp_id = mysql_query('SELECT * FROM user_platform_mapping WHERE mydsp_user_id = (SELECT mydsp_user_id FROM user_platform_mapping WHERE platform_user_id = "' . $yesshid . '")   AND platform_name = ' . $platform);
    $row1 = mysql_fetch_assoc($mydsp_id);
    return $row1;
}

function getadvidfinal($id, $platform)
{
    $mydsp_id = mysql_query('SELECT * FROM user_platform_mapping WHERE mydsp_user_id = "' . $id . '"  AND platform_name = ' . $platform);
    $row1 = mysql_fetch_assoc($mydsp_id);
    return $row1;
}

function mydspDATA($id)
{
    $mydsp_user_data = mysql_query("SELECT * FROM users WHERE id = $id GROUP BY id");
    $mydsp_data = mysql_fetch_assoc($mydsp_user_data);
    return $mydsp_data;
}

function eurekaDATA($id, $eurrekaToken)
{
    $adve_eureka_balance = httpGet("https://login.eureekkaa.com/admin/api/Advertiser/$id?token=$eurrekaToken&columns=balance");
    $eurekabalance = $adve_eureka_balance->response->$id->balance;
    return $eurekabalance;
}

function mydspid($id)
{
    $mydsp_user_data = mysql_query("SELECT * FROM users WHERE username = $id GROUP BY username");
    $mydsp_data = mysql_fetch_assoc($mydsp_user_data);
    return $mydsp_data;
}
