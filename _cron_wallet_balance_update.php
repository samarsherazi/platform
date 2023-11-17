<?php

// Error Reporting Logs 
error_reporting(1);
date_default_timezone_set('America/Los_Angeles');
ini_set('display_startup_errors', 1);
ini_set('display_errors', 1);
ini_set('max_execution_time', 0);
ini_set('memory_limit', '2048M');

// Need To Some Add the Requiremenrt Files
require_once 'function.php';
require_once 'config.php';
require_once '_admz/helper.php';

// Get in IP Of User 
$ip = get_client_ip();

//Fetch The Token of Yeeeshhhhhhh Plateform
$yeesshhToken = creatToken();
//Fetch The Token of eurreka  Plateform
$eurrekaToken = creatTokenEurreekka(); 
// Start Range
$startrange = 0;  
// end Range
$endrange = 200;

$date = date('Y-m-d H:i:s');

// Common mydsp_user_id For All Plateform 
// $common_active_camp = array_unique(array_merge(array_unique(array_merge($respforYesshh, $respforeureka), SORT_REGULAR), $respformydsp), SORT_REGULAR);

$common_active_camp =array('11775');


$fp =  fopen(__DIR__.'/logs/common_wallet_update.log', 'a');

fwrite($fp, PHP_EOL ."_______________cron wallet balance_______".date('Y-m-d H:i:s')."_____________________________".PHP_EOL );


     

      


foreach ($common_active_camp as $key => $responsevalue) {

    $mydspDATA = mydspDATA($responsevalue); // This function is used to fetch the users details

    fwrite($fp, PHP_EOL ."______________________myDSP Data_____________________________".PHP_EOL );
    fwrite($fp, "OUTPUT :".print_r($mydspDATA,true).PHP_EOL );

    $val_11 = $mydspDATA['id'];
    $mydsp_last_balance_add = $mydspDATA['last_amount_updated'];
    $mydsp_username = $mydspDATA['username'];

    // This function is used to fetch the  platform_user_id of users  ids  for Dsp
    $adv_dsp_id = getadvidfinal($responsevalue, 1);
    // This function is used to fetch the  platform_user_id of users  ids  for eureka 
    $adv_eureka_id = getadvidfinal($responsevalue, 2);

      // Balance for eurreka      
   $eurrekabalance = eurekaDATA($adv_eureka_id, $eurrekaToken); 

    fwrite($fp, PHP_EOL ."______________________Eureka Balance_____________________________".PHP_EOL );
    fwrite($fp, "OUTPUT :".print_r($eurrekabalance,true).PHP_EOL );

   // Balance for dsp
   $dspbalance = mainbalance($adv_dsp_id, $yeesshhToken);

    fwrite($fp, PHP_EOL ."______________________DSP Balance_____________________________".PHP_EOL );
    fwrite($fp, "OUTPUT :".print_r($dspbalance,true).PHP_EOL );

    //  Balance for MyDsp
    $mydsp_balance = $mydspDATA['money'];

    if ($mydsp_last_balance_add == '0.000000') {

        $total_balance_of_eurreka =   $dspbalance + $mydsp_balance;  

        $total_balance_of_dsp = $mydsp_balance + $eurrekabalance ; 

        $total_of_mydsp = $dspbalance + $eurrekabalance +  $mydsp_balance; 

      

        $paymnet_details['date'] = date('Y-m-d H:i:s');
        $paymnet_details['type'] = "ADJUSTMENT";
        $paymnet_details['payment_system'] = 'MANUAL';
        $paymnet_details['comments'] = 'Cron is running to maintian the common balance';
        $paymnet_details['approving_status'] = 'APPROVED';

        if( ($total_balance_of_eurreka != 0) && ($total_balance_of_dsp != 0) && ($total_of_mydsp != 0) ){

            $paymentrespomse['eureka'] = payment_update($paymnet_details,$adv_eureka_id,$eurrekaToken,$total_balance_of_eurreka,'eureka');

            $paymentrespomse['dsp'] = payment_update($paymnet_details,$adv_dsp_id,$yeesshhToken,$total_balance_of_dsp,'dsp');

            $paymentrespomse['myDSP'] = payment_update($paymnet_details,$val_11,$mydsp_username,$total_of_mydsp,'mydsp');

       }else{

            $paymentrespomse['eureka'] = "The Total Balace of eureka is equal to Zero ";
            $paymentrespomse['dsp'] ="The Total Balace of dsp is equal to Zero ";
            $paymentrespomse['myDSP'] = "The Total Balace of myDSP is equal to Zero ";

       }

    }else{

            //    Get the  Remaining Balance    In All Plateform

            $original_dsp_balance = $dspbalance;
            //$eurrekabalance = (nagitive_check($eurrekabalance) ==true ) ? abs($eurrekabalance) : $eurrekabalance ;
            //$mydsp_balance = (nagitive_check($mydsp_balance) ==true ) ? abs($mydsp_balance) : $mydsp_balance ;
            //$dspbalance = (nagitive_check($dspbalance) ==true ) ? abs($dspbalance) : $dspbalance ;


            $eureka_remaining_balance = $mydsp_last_balance_add - round($eurrekabalance, 6); // Remaining balance of Eureka plateform

            fwrite($fp, PHP_EOL ."______________________Eureka Balance Used_____________________________".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($eureka_remaining_balance,true).PHP_EOL );


            $mydsp_remaining_balance = $mydsp_last_balance_add - $mydsp_balance; // Remaining balance of  mydsp plateform

             fwrite($fp, PHP_EOL ."______________________myDSP Balance Used_____________________________".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($mydsp_remaining_balance,true).PHP_EOL );


            $dspremainingbalance = $mydsp_last_balance_add - round($dspbalance, 6); // Remaining balance of dsp plateform

            fwrite($fp, PHP_EOL ."______________________DSP Balance Used_____________________________".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($dspremainingbalance,true).PHP_EOL );


            // Total Balance Used in  In All Plateform
            $balanceusedeureka = $dspremainingbalance + $mydsp_remaining_balance; //Total Balance Used for Eureka plateform

            fwrite($fp, PHP_EOL ."______________________Balance Used in DSP and Mydsp_____________________________".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($balanceusedeureka,true).PHP_EOL );


            $balanceused_mydsp = $eureka_remaining_balance + $dspremainingbalance; //Total Balance Used for mydsp plateform

            fwrite($fp, PHP_EOL ."______________________Balance Used in eureka and DSP_____________________________".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($balanceused_mydsp,true).PHP_EOL );


            $balanceused_dsp = $eureka_remaining_balance + $mydsp_remaining_balance; //Total Balance Used for dsp plateform

            fwrite($fp, PHP_EOL ."______________________Balance Used in eureka and myDSP_____________________________".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($balanceused_dsp,true).PHP_EOL );

            $balanceused_dsp = (nagitive_check($balanceused_dsp) ==true ) ? abs($balanceused_dsp) : $balanceused_dsp ;

            $amountremaining = $original_dsp_balance - $balanceused_dsp; // Dsp Ammpount Remaining

           fwrite($fp, PHP_EOL ."______________________Total amount remaining on all platform_____________________________".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($amountremaining,true).PHP_EOL );
      

            
             if($balanceeureka < 0){
                $balanceeureka = $eurrekabalance;
            }

             

            
            $paymnet_details['date'] = date('Y-m-d H:i:s');
            $paymnet_details['type'] = "ADJUSTMENT";
            $paymnet_details['payment_system'] = 'MANUAL';
            $paymnet_details['comments'] = 'Corn is running to maintian the common balance';
            $paymnet_details['approving_status'] = 'APPROVED';
            $balanceeureka = floatval(($balanceusedeureka > 0) ? '-' . $balanceusedeureka : $balanceusedeureka);
            $balancedsp = floatval(($balanceused_dsp > 0) ? '-' . $balanceused_dsp : $balanceused_dsp);


             fwrite($fp, PHP_EOL ."______________________myDSP Last Balance_____________________________".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($amountremaining,true).PHP_EOL );

            fwrite($fp, PHP_EOL ."______________________Last Balance_____________________________".PHP_EOL );
            fwrite($fp, "OUTPUT :".print_r($mydsp_last_balance_add,true).PHP_EOL );
      


            if(( $mydsp_last_balance_add > 0 ) || ($mydsp_last_balance_add > '0')){
                $paymentrespomse['eureka'] = payment_update($paymnet_details,$adv_eureka_id,$eurrekaToken,$balanceeureka,'eureka');
                $paymentrespomse['dsp'] = payment_update($paymnet_details,$adv_dsp_id,$yeesshhToken,$balancedsp,'dsp');            
                $paymentrespomse['myDSP'] = payment_update($paymnet_details,$val_11,$mydsp_username,$amountremaining,'mydsp');
            } else {

                // $balanceeureka = (nagitive_check($balanceeureka) ==true ) ? abs($balanceeureka) : $balanceeureka ;
                // $paymentrespomse['eureka'] = payment_update($paymnet_details,$adv_eureka_id,$eurrekaToken,$balanceeureka,'eureka');
                // $paymentrespomse['dsp'] = payment_update($paymnet_details,$adv_dsp_id,$yeesshhToken,$balancedsp,'dsp');            
                // $paymentrespomse['myDSP'] = payment_update($paymnet_details,$val_11,$mydsp_username,$amountremaining,'mydsp');
            }
            
    }
    
}




echo '<pre>'; 

print_r($paymentrespomse);

fwrite($fp, PHP_EOL ."_____________________Payment API response _____________________________".PHP_EOL );
fwrite($fp, "OUTPUT :".print_r($paymentrespomse,true).PHP_EOL );

fclose($fp);    


exit();


// Function used for update wallet



function AllaCtiveadvertiserIDYesshh($yeesshhToken, $startrange, $endrange) {
    // Count The total AdvertiserIDs For Yesshhhh
    $mydspcommon = array();
    $total_adv_forf_dsp = httpGet("https://login.yeesshh.com/admin/api/Campaign/?filters=is_active:1&token=$yeesshhToken&version=3");
    if ($total_adv_forf_dsp->status == 'Error') {
        return $total_adv_forf_dsp;
        exit();
    } else {
        $totalcampaign = $total_adv_forf_dsp->response->total;
        for ($i = 0; $i < $totalcampaign; $i++) {
            $advertiserIDYesshh1 = httpGet("https://login.yeesshh.com/admin/api/Campaign/?token=$yeesshhToken&filters=is_active:1&version=3&range=$startrange-$endrange&columns=advertiser_id,is_active");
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
        return $total_adv_forf_eurreka;
        exit();
    } else {
        $totalcampaign = $total_adv_forf_eurreka->response->total;
        for ($i = 0; $i < $totalcampaign; $i++) {
            $advertiserIDeureka = httpGet("https://login.eureekkaa.com/admin/api/Campaign/?token=$eurrekaToken&filters=is_active:1&version=3&range=$startrange-$endrange&columns=advertiser_id,is_active");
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
    $mydsp_username_active_campaign = mysql_query('SELECT username FROM campaigns WHERE status="Active"');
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
    $adve_dsp_balance = httpGet("https://login.yeesshh.com/admin/api/Advertiser/$id?token=$yeesshhToken&columns=balance");
    $ysshbalance = $adve_dsp_balance->response->$id->balance;
    return $ysshbalance;
}



function Advertiser_response_for_MyDsp($mydsp_adv_id, $tid = 0, $balance = 0, $minbalance = 0,$mydsp_username){
    $updatequery = mysql_query( "UPDATE `users` SET `money`='$balance',`min_balance`='$minbalance',`last_amount_updated`='$balance' WHERE `id`='$mydsp_adv_id'" );
        if ($updatequery == 1) {
        $user_data['user_status'] = 204;
        $user_data['user_id'] = $mydsp_adv_id;
        $user_data['username'] = $mydsp_username;
        $user_data['message'] = "Balance Sucessfully Updated";
        } else {
        $user_data['user_status'] = 400;
        $user_data['user_id'] = $adv_dsp_id;
        $user_data['username'] = $mydsp_username;
        $user_data['message'] = "Something Wrong";
        }
        return $user_data;
        

}


function AdvertiserTransaction_for_mydsp($date, $balanceused_mydsp, $mydsp_username, $adv_dsp_id,$description){
	$check111 = $balanceused_mydsp;
	$ceate_tra = mysql_query("INSERT INTO `transactions` (`user_id`, `username`,`type`, `paypal`, `amount`, `tax`, `bonus`, `date`, `status`, `gateway`,`gateway_response`,`comments`, `description`,`money_applied_date`)VALUES ('$adv_dsp_id', '$mydsp_username', 'ADJUSTMENT', 'Null', '$check111', 'Null','Null', '$date', 'APPROVED', 'API','Null', '$comment', '$description','$date'); ");
	if ($ceate_tra == 1) {
	    $last = mysql_insert_id();
	    $transection['transection_status'] = 201;
	    $transection['user_id'] = $adv_dsp_id;
	    $transection['transection_id'] = $last;
	    $transection['transection_message'] = "Transetion Successfully Created";

	}else {
	    $transection['transection_status'] = 400;
	    $transection['user_id'] = $adv_dsp_id;
	    $transection['transection_id'] = "";
	    $transection['transection_message'] = "Something Wrong";
	}
	return $transection;
}


function fetch_users_details($mydsp_adv_id)
{
    return mysql_fetch_assoc(mysql_query('SELECT * FROM `users` WHERE id = ' .$mydsp_adv_id . ''));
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

function payment_update($paymnet_details,$id,$token,$amount,$platform){

    $paymnet_details['advertiser_id'] = (int)$id;
    $paymnet_details['amount'] = $amount;

    if($platform == 'eureka'){

         $paymnet_details['description'] = 'This is the sum of mydsp and dsp';
        $response['eureka transaction update'] = httpPost("https://login.eureekkaa.com/admin/api/AdvertiserTransaction/?token=$token", $paymnet_details);

    } else if($platform == 'dsp'){

         $paymnet_details['description'] = 'This is the sum of mydsp and eureka';
        $response['dsp transaction update'] = httpPost("https://login.yeesshh.com/admin/api/AdvertiserTransaction/?token=$token", $paymnet_details);

    } else {

        $date = $paymnet_details['date'];
        $description = 'This is the sum of mydsp and dsp';
        $comment = 'Cron is running to maintian the common balance';
        $last_amount_updated = $amount;
        if($amount < 0){
            $amount = 0;
        } else {
            $amount = $amount;
        }
        $response['mydsp transaction update'] = mysql_query("INSERT INTO `transactions` (`user_id`, `username`,`type`, `paypal`, `amount`, `tax`, `bonus`, `date`, `status`, `gateway`,`gateway_response`,`comments`, `description`,`money_applied_date`)VALUES ('$id', '$token', 'ADJUSTMENT', 'Null', '$amount', 'Null','Null', '$date', 'APPROVED', 'API','Null', '$comment', '$description','$date'); ");
        $response['mydsp user balance update'] = mysql_query( "UPDATE `users` SET `money`='$amount',`last_amount_updated`='$last_amount_updated' WHERE `id`='$id'" );

    }

   

    return  $response;

}