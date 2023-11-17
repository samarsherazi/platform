<?php 

// Need To Some Add the Requiremenrt Files 
require_once 'function.php';
require_once 'config.php';
require_once '_admz/helper.php';

$ip = get_client_ip();
$yeesshhToken = creatToken();//Fetch The Token of Yeeeshhhhhhh Plateform
$eurrekaToken = creatTokenEurreekka(); //Fetch The Token of eurreka  Plateform
$startrange = 0; 
 $endrange = 200;
$file = fopen("logs/_cron_update_min_balance_all_active_camp.log", "a");
fwrite($file, "\n\r-------------------Cron Respone  ".date('Y-m-d H:i:s')." --------------------------\n\r");

// Fetch the All Active Campaign From Dsp Palteform 

$respforYesshh = AllaCtiveadvertiserIDYesshh($yeesshhToken, $startrange, $endrange); // Advertiser ID of DSP active Campaign

fwrite($file, "\n\r--------------Total Number of  Active Campaign In  Dsp---------------------\n\r");
fwrite($file, print_r($respforYesshh['totalcampaign_for_dsp'], 1));
fwrite($file, "\n\r--------------List  of mydsp_user_id for Active Campaign In  Dsp---------------------\n\r");
fwrite($file, print_r($respforYesshh, 1));
// Fetch the All Active Campaign From eureekkaa  Palteform 
$respforeureka = AllaCtiveadvertiserIDeureka($eurrekaToken, $startrange, $endrange); //Advertiser ID of Eureka active Campaign
// Log File 
fwrite($file, "\n\r--------------Total Number of  Active Campaign In  eureekkaa---------------------\n\r");
fwrite($file, print_r($respforeureka['totalcampaign_for_eureekkaa'], 1));
fwrite($file, "\n\r--------------List  of mydsp_user_id for Active Campaign In  eureekkaa---------------------\n\r");
fwrite($file, print_r($respforeureka, 1));


// Fetch the All Active Campaign From MyDsp  Palteform 
$respformydsp = mydsp_username_active_campaign(); //Advertiser ID of MyDsP active Campaign
fwrite($file, "\n\r--------------Total Number of  Active Campaign In  mydsp---------------------\n\r");
fwrite($file, print_r(count($respformydsp), 1));
fwrite($file, "\n\r--------------List  of mydsp_user_id for Active Campaign In  mydsp---------------------\n\r");
fwrite($file, print_r($respformydsp, 1));

// Common mydsp_user_id For All Plateform 
// $common_active_camp = array_unique(array_merge(array_unique(array_merge($respforYesshh, $respforeureka), SORT_REGULAR), $respformydsp), SORT_REGULAR);

$common_active_camp =array('11775');
fwrite($file, "\n\r--------------List  of common  mydsp_user_id for Active Campaign (All Plateform )---------------------\n\r");
fwrite($file, print_r($common_active_camp, 1));




foreach ($common_active_camp as $key => $responsevalue) {


    $mydspDATA = mydspDATA($responsevalue); // This function is used to fetch the users details
    // fetch the Last Amount Update on All Plateform 
    $mydsp_last_balance_add = $mydspDATA['last_amount_updated'];
    $mydsp_username = $mydspDATA['username'];
     // This function is used to fetch the  platform_user_id of users  ids  for Dsp
    $adv_dsp_id = getadvidfinal($responsevalue, 1);
     // This function is used to fetch the  platform_user_id of users  ids  for eureka 
     $adv_eureka_id = getadvidfinal($responsevalue, 2);
    // Balance for eurreka      
   $eurrekabalance = eurekaDATA($adv_eureka_id, $eurrekaToken); 

    // Balance for dsp
    $bala_dsp_arr = mainbalance($adv_dsp_id, $yeesshhToken);
    $dspbalance = $bala_dsp_arr->balance; 

     //  Balance for MyDsp
     $mydsp_balance = $mydspDATA['money'];
    // $mydsp_balance = '3.8';



    // Firsly Check the balance is negativ eor not 
    $eurrekabalance = (nagitive_check($eurrekabalance) ==true ) ? abs($eurrekabalance) : $eurrekabalance ;
    $mydsp_balance = (nagitive_check($mydsp_balance) ==true ) ? abs($mydsp_balance) : $mydsp_balance ;
    $dspbalance = (nagitive_check($dspbalance) ==true ) ? abs($dspbalance) : $dspbalance ;

    // Remaining Balance Get By Using of mydsp_last_balance_add
    $eureka_remaining_balance = $mydsp_last_balance_add - round($eurrekabalance, 6); // Remaining balance of Eureka plateform
    $mydsp_remaining_balance = $mydsp_last_balance_add - $mydsp_balance; // Remaining balance of  mydsp plateform
    $dspremainingbalance = $mydsp_last_balance_add - round($dspbalance, 6); // Remaining balance of dsp plateform

    // Total Balance Used in  In All Plateform
    $balanceusedeureka = $dspremainingbalance + $mydsp_remaining_balance; //Total Balance Used for Eureka plateform
    $balanceused_mydsp = $eureka_remaining_balance + $dspremainingbalance; //Total Balance Used for mydsp plateform
    $balanceused_dsp = $eureka_remaining_balance + $mydsp_remaining_balance; //Total Balance Used for dsp plateform
    $balanceused_dsp1 = (nagitive_check($balanceused_dsp) ==true ) ? abs($balanceused_dsp) : $balanceused_dsp;
       
    // Check The Minimum balance with balance of Dsp 
    $dsp_min_bel =  round($bala_dsp_arr->min_balance, 6);
    $dsp_bel = round($dspbalance, 6);


        

    $dspbalance1 = round($dspbalance, 6);
    $minbalance_dspbalance1 = $dspbalance1 * min_bal;
    $mydsp_last_balance_add1 = round($mydsp_last_balance_add, 6);
    $minbalance_mydsp_last_balance_add1 = $mydsp_last_balance_add1 * min_bal;
    // echo $mydsp_last_balance_add1; die();
            

    $common_bel = $dspbalance - $balanceused_dsp1; // Dsp Ammpount Remaining $common_bel = $balanceused_dsp;
    // $common_bel = $dspbalance - $balanceused_dsp; // Dsp Ammpount Remaining $common_bel = $balanceused_dsp;
    $minbalance = $common_bel * min_bal;
    if ($minbalance>0 ) {

        $paymentrespomse['eureka'] = payment_update($adv_eureka_id,$eurrekaToken,$minbalance,'eureka');
        $paymentrespomse['dsp'] = payment_update($adv_dsp_id,$yeesshhToken,$minbalance,'dsp');
        $paymentrespomse['myDSP'] = payment_update($responsevalue,$mydsp_username,$minbalance,'mydsp');

    }
        


    $response_data['users_details'][$responsevalue][] = $mydspDATA;
    $response_data['adv_dsp_id'][$responsevalue][] = $adv_dsp_id;
    $response_data['adv_eureka_id'][$responsevalue][] = $adv_eureka_id;
    $response_data['mydsp_last_balance_add'][$responsevalue][] = $mydsp_last_balance_add;
    $response_data['eurrekabalance'][$responsevalue][] = $eurrekabalance;
    $response_data['dspbalance'][$responsevalue][] = $dspbalance;
    $response_data['mydsp_balance'][$responsevalue][] = $mydsp_balance;
    $response_data['eureka_remaining_balance'][$responsevalue][] = $eureka_remaining_balance;
    $response_data['mydsp_remaining_balance'][$responsevalue][] = $mydsp_remaining_balance;
    $response_data['dspremainingbalance'][$responsevalue][] = $dspremainingbalance;
    $response_data['balanceusedeureka'][$responsevalue][] = $balanceusedeureka;
    $response_data['balanceused_mydsp'][$responsevalue][] = $balanceused_mydsp;
    $response_data['balanceused_dsp'][$responsevalue][] = $balanceused_dsp;
    $response_data['common_bel'][$responsevalue][] = $common_bel;
    $response_data['minbalance'][$responsevalue][] = $minbalance;
    $response_data['paymentrespomse'][$responsevalue][] = $paymentrespomse;
}


fwrite($file, "\n\r--------------Fetch the User Datails ---------------------\n\r");
fwrite($file, print_r($response_data['users_details'], 1));
fwrite($file, "\n\r--------------Fetch the adv_dsp_id ---------------------\n\r");
fwrite($file, print_r($response_data['adv_dsp_id'], 1));
fwrite($file, "\n\r--------------Fetch the adv_eureka_id  ---------------------\n\r");
fwrite($file, print_r($response_data['adv_eureka_id'], 1));
fwrite($file, "\n\r--------------Fetch the adv_mydsp_id  ---------------------\n\r");
fwrite($file, print_r($response_data['adv_mydsp_id'], 1));
fwrite($file, "\n\r--------------Fetch the mydsp_last_balance_add  ---------------------\n\r");
fwrite($file, print_r($response_data['mydsp_last_balance_add'], 1));
fwrite($file, "\n\r-------------- Balance for eurreka     ---------------------\n\r");
fwrite($file, print_r($response_data['eurrekabalance'], 1));
fwrite($file, "\n\r--------------Fetch the Balance for dsp ---------------------\n\r");
fwrite($file, print_r($response_data['dspbalance'], 1));
fwrite($file, "\n\r--------------Fetch the Balance for MyDsp  ---------------------\n\r");
fwrite($file, print_r($response_data['mydsp_balance'], 1));
fwrite($file, "\n\r--------------Fetch the eureka_remaining_balance  ---------------------\n\r");
fwrite($file, print_r($response_data['eureka_remaining_balance'], 1));
fwrite($file, "\n\r--------------Fetch the mydsp_remaining_balance  ---------------------\n\r");
fwrite($file, print_r($response_data['mydsp_remaining_balance'], 1));
fwrite($file, "\n\r--------------Fetch the dspremainingbalance  ---------------------\n\r");
fwrite($file, print_r($response_data['dspremainingbalance'], 1));
fwrite($file, "\n\r--------------Fetch the balanceusedeureka  ---------------------\n\r");
fwrite($file, print_r($response_data['balanceusedeureka'], 1));
fwrite($file, "\n\r--------------Fetch the balanceused_mydsp  ---------------------\n\r");
fwrite($file, print_r($response_data['balanceused_mydsp'], 1));
fwrite($file, "\n\r--------------Fetch the balanceused_dsp  ---------------------\n\r");
fwrite($file, print_r($response_data['balanceused_dsp'], 1));
fwrite($file, "\n\r--------------Fetch the common_bel  ---------------------\n\r");
fwrite($file, print_r($response_data['common_bel'], 1));
fwrite($file, "\n\r--------------Fetch the minbalance  ---------------------\n\r");
fwrite($file, print_r($response_data['minbalance'], 1));
fwrite($file, "\n\r--------------Fetch the payment respomse  ---------------------\n\r");
fwrite($file, print_r($response_data['paymentrespomse'], 1));
echo '<pre>'; print_r($response_data);



function payment_update($id,$token,$amount,$platform){
    $paymnet_details1['min_balance'] = $amount;
    if($platform == 'eureka'){
        $response['eureka min balance update'] = httpPut("https://login.eureekkaa.com/admin/api/Advertiser/$id?token=$token", $paymnet_details1);
    } else if($platform == 'dsp'){
        $response['dsp min balance update'] = httpPut("https://login.yeesshh.com/admin/api/Advertiser/$id?token=$token", $paymnet_details1);
    } else {
        $response['mydsp min balance update'] = mysql_query( "UPDATE `users` SET `min_balance` = '$amount' WHERE `id`='$id'" );
    }
  
    return  $response;


}


function AllaCtiveadvertiserIDYesshh($yeesshhToken, $startrange, $endrange) {
    // Count The total AdvertiserIDs For Yesshhhh
    $mydspcommon = array();
    $total_adv_forf_dsp = httpGet("https://login.yeesshh.com/admin/api/Campaign/?filters=is_active:1&token=$yeesshhToken&version=3");
    if ($total_adv_forf_dsp->status == 'Error') {
        fwrite($file, "\n\r--------------Error Log For  yeesshh ---------------------\n\r");
        fwrite($file, print_r($total_adv_forf_dsp, 1));
       return '{"response":"error form yeesshh"}';
    } else {
        $totalcampaign = $total_adv_forf_dsp->response->total;
        $mydspcommon['totalcampaign_for_dsp'] = $totalcampaign;
        for ($i = 0; $i < $totalcampaign; $i++) {
            $advertiserIDYesshh1 = httpGet("https://login.yeesshh.com/admin/api/Campaign/?token=$yeesshhToken&filters=is_active:0&version=3&range=$startrange-$endrange&columns=advertiser_id,is_active");
            if ($advertiserIDYesshh1->status == 'Error') {
                $mydspcommon[] = $advertiserIDYesshh1;
            } else {
                foreach ($advertiserIDYesshh1->response->rows as $key => $value) {
                    $getadvid = getadvid($value->advertiser_id, 1);
                    if ($getadvid) {
                        $mydspcommon[] = $getadvid['mydsp_user_id'];
                    }
                }

            }

            $startrange = $endrange + 1;
            $endrange = $endrange + 200;
            $i = $i + 200;
        }
        return $mydspcommon;
    }
}


function AllaCtiveadvertiserIDeureka($eurrekaToken, $startrange, $endrange) {
    $mydsp_eureka = array();
    $total_adv_forf_eurreka = httpGet("https://login.eureekkaa.com/admin/api/Campaign/?filters=is_active:1&token=$eurrekaToken&version=3");
      
    if ($total_adv_forf_eurreka->status == 'Error') {
        fwrite($file, "\n\r--------------Error Log For  yeesshh ---------------------\n\r");
        fwrite($file, print_r($total_adv_forf_eurreka, 1));
       return '{"response":"error form eureekkaa"}';
    } else {
        $totalcampaign1 = $total_adv_forf_eurreka->response->total;
        $mydsp_eureka['totalcampaign_for_eureekkaa'] = $totalcampaign1;
        for ($i = 0; $i < $totalcampaign1; $i++) {
            $advertiserIDeureka = httpGet("https://login.eureekkaa.com/admin/api/Campaign/?token=$eurrekaToken&filters=is_active:0&version=3&range=$startrange-$endrange&columns=advertiser_id,is_active");
            if ($advertiserIDeureka->status == 'Error') {
                $mydsp_eureka[] = $advertiserIDeureka;
            } else {
                foreach ($advertiserIDeureka->response->rows as $key => $value) {
                    $getadvid = getadvid($value->advertiser_id, 2);
                    if ($getadvid) {
                        $mydsp_eureka[] = $getadvid['mydsp_user_id'];
                    }
                }

            }
            $startrange = $endrange + 1;
            $endrange = $endrange + 200;
            $i = $i + 200;
        }
        return $mydsp_eureka;
    }

}

function mydsp_username_active_campaign() {
    $mydsp = array();
    $mydsp_username_active_campaign = mysql_query('SELECT username FROM campaigns WHERE status!="Active"');
    while ($row = mysql_fetch_assoc($mydsp_username_active_campaign)) {
        $mydspidquery = mysql_query("SELECT id FROM users WHERE username = '" . $row['username'] . "'");
        $mydspid = mysql_fetch_assoc($mydspidquery);
        $mydsp[] = $mydspid['id'];
    }
    return $mydsp;
}


function getadvid($yesshid, $platform) {
    return mysql_fetch_assoc(mysql_query('SELECT * FROM user_platform_mapping WHERE mydsp_user_id = (SELECT mydsp_user_id FROM user_platform_mapping WHERE platform_user_id = "' . $yesshid . '")   AND platform_name = ' . $platform));
}



function mydspDATA($id) {
    return mysql_fetch_assoc(mysql_query("SELECT * FROM users WHERE id = $id GROUP BY id"));
}


function getadvidfinal($id, $platform) {
    return mysql_fetch_assoc(mysql_query('SELECT * FROM user_platform_mapping WHERE mydsp_user_id = "' . $id . '"  AND platform_name = ' . $platform))['platform_user_id'];
}

function eurekaDATA($id, $eurrekaToken) {
    $adve_eureka_balance = httpGet("https://login.eureekkaa.com/admin/api/Advertiser/$id?token=$eurrekaToken&columns=balance");
    $eurekabalance = $adve_eureka_balance->response->$id->balance;
    return $eurekabalance;
}
function mainbalance($id, $yeesshhToken) {
  return   $adve_dsp_balance = httpGet("https://login.yeesshh.com/admin/api/Advertiser/$id?token=$yeesshhToken&columns=balance,min_balance")->response->$id;
}

function nagitive_check($value){
    if (isset($value)){
        if (substr(strval($value), 0, 1) == "-"){
            return true;
        } else {
            return false;
        }
    }
}

?>
