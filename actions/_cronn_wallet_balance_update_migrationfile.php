<?php     
/* Function which need us */
require_once '../function_migrationfile.php';
require_once '../config_migrationfile.php';
exit();
require_once '../_admz/helper_migrationfile.php';
echo "asdsada";die;
// phpinfo(); 
error_reporting(1);
date_default_timezone_set('America/Los_Angeles');
ini_set('display_startup_errors',1);
ini_set('display_errors',1);
ini_set('max_execution_time', 0); 
ini_set('memory_limit', '2048M');


/* Call Database */
$ho="192.168.0.3"; $ur="pads_popeyeads_web"; $ps="p0p3y3ads"; $db_name="popeyeads_web_db";
$link = mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 

// Check connection
if (!mysql_select_db("$db_name",$link)) {
    $str_error.= "Failed to connect to MySQL: " . mysql_errno($link)."\n";
}
$str_error = "";
$ip = get_client_ip();

echo 'sads';
exit();


/* Get the API Tokkenv*/
$yeesshhToken  =  creatToken();
$eurrekaToken  =  creatTokenEurreekka();


/* Advertiser ID of DSP active Campaign*/
$advertiserIDYesshh = httpGet("https://login.yeesshh.com/admin/api/Campaign/?filters=is_active:1&token=$yeesshhToken&columns=advertiser_id");
foreach ($advertiserIDYesshh->response as $key => $value) {
    $adver_yesshh = $value->advertiser_id;
    $getadvid = getadvid($adver_yesshh, 1);
    if($getadvid){
        $mydspid = $getadvid['mydsp_user_id'];
        $mydspcommon[] = $mydspid;
    }
}



/* Advertiser ID of Eureka active Campaign */
$advertiserIDeureka = httpGet("https://login.eureekkaa.com/admin/api/Campaign/?filters=is_active:1&token=$eurrekaToken&columns=advertiser_id");
foreach ($advertiserIDeureka->response as $key => $value) {
    $adver_eureka = $value->advertiser_id;
    $getadvid = getadvid($adver_eureka, 2);
    if($getadvid){
        $mydspid = $getadvid['mydsp_user_id'];
        $mydsp_eureka[] = $mydspid;
    }   
}



/* myDSP active campaing */

$mydsp_username_active_campaign = mysql_query('SELECT username FROM campaigns_migrate WHERE status="Active"');
while($row = mysql_fetch_assoc($mydsp_username_active_campaign)){
     $mydspusername = $row['username'];


     $mydspidquery = mysql_query("SELECT id FROM users WHERE username = '".$mydspusername."'");
     $mydspid =  mysql_fetch_assoc($mydspidquery);
     $mydsp[] = $mydspid['id'];
    
}

$mydspcommon = array_unique(array_merge($mydspcommon,$mydsp_eureka), SORT_REGULAR);
$totalactiveadvertisre = array_unique(array_merge($mydspcommon,$mydsp), SORT_REGULAR);


foreach ($totalactiveadvertisre as $key => $value) {
    /*  Fetching Data */
    $mydspDATA = mydspDATA($value);
    $adv_dsp_id = getadvidfinal($value,1);
    $adv_eureka_id = getadvidfinal($value,2);
    //Fetch the value which required
    $mydsp_balance = $mydspData['money'];
    $mydsp_min_balance = $mydspData['min_balance'];
    $mydsp_last_balance_add = $mydspData['last_amount_updated'];
    $mydsp_username = $mydspData['username'];
    $dspbalance = mainbalance($adv_dsp_id['platform_user_id'], $yeesshhToken);
    $eurrekabalance = eurekaDATA($adv_eureka_id['platform_user_id'], $eurrekaToken);

    echo $adv_eureka_id['platform_user_id'];

    // Check the remaining balance
    $eureka_remaining_balance = $mydsp_last_balance_add - $eurrekabalance;
    $mydsp_remaining_balance = $mydsp_last_balance_add - $mydsp_balance;
    $dspremainingbalance = $mydsp_last_balance_add - $dspbalance;


    $balanceused = $eureka_remaining_balance + $mydsp_remaining_balance;


    $amountremaining = $dspbalance - $balanceused;

    $minbalance = $amountremaining * 0.7;


    echo 'Remaining Amount - '.$amountremaining.' - DSP ID - '.$adv_dsp_id['platform_user_id'].' - MyDSP ID - '.$value.' - Eureka ID - '.$adv_eureka_id['platform_user_id'].'</br>';

    // Eureka API To Update the Ballance
    $data['min_balance'] = $minbalance;
    $data1['advertiser_id'] = (int)$eureka_adv_id;
    $data1['amount'] = '-'.$eureka_remaining_balance;
    $data1['date'] = $date;
    $data1['type'] = 'CHARGE';
    $data1['payment_system'] = 'MANUAL';
    $data1['comments'] = 'Common Balance API Amount ADD';
    $data1['description'] = 'Remove a amount from the balance. So we can maiantian the common balance';
    $data1['approving_status'] = 'APPROVED';

    $dad = httpPut("https://login.eureekkaa.com/admin/api/Advertiser/$eureka_adv_id?token=$eurrekaToken", $data);
    $fsdfsd = httpPost("https://login.eureekkaa.com/admin/api/AdvertiserTransaction/?token=$eurrekaToken", $data1);

    // DSP API To Update the Ballance
    $data['min_balance'] = $minbalance;
    $data1['advertiser_id'] = (int)$adv_dsp_id;
    $data1['amount'] = '-'.$balanceused;
    $data1['date'] = $date;
    $data1['type'] = 'CHARGE';
    $data1['payment_system'] = 'MANUAL';
    $data1['comments'] = 'Common Balance API Amount ADD';
    $data1['description'] = 'Remove a amount from the balance. So we can maiantian the common balance';
    $data1['approving_status'] = 'APPROVED';

    httpPut("https://login.yeesshh.com/admin/api/Advertiser/$adv_dsp_id?token=$yeesshhToken", $data);
    httpPost("https://login.yeesshh.com/admin/api/AdvertiserTransaction/?token=$yeesshhToken", $data1);
}








/* Function used above */


function mainbalance($id,$yeesshhToken){
    $adve_dsp_balance = httpGet("https://login.yeesshh.com/admin/api/Advertiser/$dsp_id?token=$yeesshhToken&columns=balance");
    $ysshbalance = $adve_dsp_balance->response->$id->balance;
    return $ysshbalance;
}

function getadvid($yesshid,$platform)
{
    $mydsp_id = mysql_query('SELECT * from user_platform_mapping_migrate where mydsp_user_id = (SELECT mydsp_user_id from user_platform_mapping_migrate where platform_user_id = "'.$yesshid.'")   AND platform_name = '.$platform);
    $row1 = mysql_fetch_assoc($mydsp_id);
    return $row1;
}

function getadvidfinal($id,$platform)
{
    $mydsp_id = mysql_query('SELECT * from user_platform_mapping_migrate where mydsp_user_id = "'.$id.'"  AND platform_name = '.$platform);
    $row1 = mysql_fetch_assoc($mydsp_id);
    return $row1;
}

function mydspDATA($id){
    $mydsp_user_data = mysql_query("SELECT * FROM users WHERE id = $id GROUP BY id");
    $mydsp_data = mysql_fetch_assoc($mydsp_user_data);
    return $mydsp_data;
}

function eurekaDATA($id,$eurrekaToken){
    $adve_eureka_balance = httpGet("https://login.eureekkaa.com/admin/api/Advertiser/$id?token=$eurrekaToken&columns=balance");
    $eurekabalance = $adve_eureka_balance->response->$id->balance;
    return $eurekabalance;
}

function mydspid($id){
    $mydsp_user_data = mysql_query("SELECT * FROM users WHERE username = $id GROUP BY username");
    $mydsp_data = mysql_fetch_assoc($mydsp_user_data);
    return $mydsp_data;
}