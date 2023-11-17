<?php 
header('Content-Type: application/json; charset=utf-8');

 // /* Function which need us */
 require_once 'function.php';
 require_once 'config.php';
 require_once '_admz/helper.php';
 // Error Reporting  
error_reporting(1);
date_default_timezone_set('America/Los_Angeles');
ini_set('display_startup_errors', 1);
ini_set('display_errors', 1);
ini_set('max_execution_time', 0);
ini_set('memory_limit', '2048M');
$post_arr = json_decode(file_get_contents('php://input'), true); 
if (!empty($post_arr)) {
$post_arr['yeesshhToken'] = creatToken(); // Token For DSP 
$post_arr['eurrekaToken'] = creatTokenEurreekka();
$common_arr = common_balance_added($post_arr);
$kkj = ['message'=>'success','common_arr'=>[$common_arr]];
} else {
	$kkj = ['message'=>'error','common_arr'=>[['paymentrespomse'=>'The data is not found']]];
}
echo json_encode($kkj);

$fp = fopen(__DIR__.'/logs/common_balance_added.log', 'a');
fwrite($fp, PHP_EOL . "______________________" . date('Y-m-d H:i:s') . "_____________________________" . PHP_EOL);
fwrite($fp, "OUTPUT :" . file_get_contents('php://input') . PHP_EOL);
fwrite($fp, PHP_EOL . "______________________Post Data Response_____________________________" . PHP_EOL);
fwrite($fp, "OUTPUT :" . print_r($post_arr, true) . PHP_EOL);
fwrite($fp, PHP_EOL . "______________________Payment Response  Via eureka&mydsp_____________________________" . PHP_EOL);
fwrite($fp, "OUTPUT :" . print_r($kkj, true) . PHP_EOL);
fwrite($fp, "OUTPUT :" . json_encode($kkj) . PHP_EOL);



// // /* Function used in Page */
function common_balance_added($post_data)
{
	// Fetch Teh Adv_Id For All Plateform 
	$function_arr['yeshh_adv_id'] =$post_data['advertiser_id'];
	$function_arr['eureka_adv_id'] = getadvid($post_data['advertiser_id'], 2)['platform_user_id'];
	$function_arr['mydsp_user_id'] = getadvid($post_data['advertiser_id'], 2)['mydsp_user_id'];

	// Fetch the Current Belence of eurreka & MyDsp
	$function_arr['current_belence_dsp'] = round(currentbalance($post_data['yeesshhToken'], $function_arr['yeshh_adv_id'], 'dsp'), 6);
	$function_arr['current_belence_Eurreekka'] = round(currentbalance($post_data['eurrekaToken'], $function_arr['eureka_adv_id'], 'eureka'), 6);
	$function_arr['ammout_'] = round($post_data['amount'], 6);
	// Calculate  the total  Belence of eurreka ,. MyDsp and DSP 
	$function_arr['Dsp_totl_bel'] = $function_arr['current_belence_dsp'] + $function_arr['ammout_'];
	$function_arr['Eurreekka_totl_bel'] =  $function_arr['Dsp_totl_bel'] - $function_arr['current_belence_Eurreekka'] ;
	// Add the total  Belence of eurreka , MyDsp and DSP  Via API 
	$paymentrespomse['dsp'] = payment_update($function_arr, $post_data, 'dsp');
	$paymentrespomse['eureka'] = payment_update($function_arr, $post_data, 'eureka');
	$paymentrespomse['mydsp'] = payment_update($function_arr, $post_data, 'mydsp');
	// Return The message 
	return ['post_data'=>$post_data,'function_arr'=>$function_arr,'paymentrespomse'=>$paymentrespomse];
}

function getadvid($yesshid, $platform)
{
	return mysql_fetch_assoc(
		mysql_query(
			'SELECT * from user_platform_mapping where mydsp_user_id = (SELECT mydsp_user_id from user_platform_mapping where platform_user_id = "' . $yesshid . '")   AND platform_name = ' . $platform
		)
	);
}

function currentbalance($token, $id, $platform)
{
	if ($platform == 'dsp') {
		$adve_dsp_balance = httpGet("https://login.yeesshh.com/admin/api/Advertiser/$id?token=$token&columns=balance");
		$ysshbalance = $adve_dsp_balance->response->$id->balance;
		return $ysshbalance;
	}else if ($platform == 'eureka') {
		$adve_eureka_balance = httpGet("https://login.eureekkaa.com/admin/api/Advertiser/$id?token=$token&columns=balance");
		$eurekabalance = $adve_eureka_balance->response->$id->balance;
		return $eurekabalance;
	} else {
		$mydsp_user_data = mysql_query("SELECT money FROM users WHERE id = $id GROUP BY id");
		$mydsp_data = mysql_fetch_assoc($mydsp_user_data);
		return $mydsp_data;
	}
}

function payment_update($function_arr, $post_data, $platform)
{
	
	if ($platform == 'dsp'){
		$yeesshhToken = $post_data['yeesshhToken'];
		$data1['advertiser_id'] = (int)$function_arr['yeshh_adv_id'];
		$data1['amount'] = $function_arr['ammout_'];
		$data1['date'] = $post_data['date'];
		$data1['type'] = $post_data['type'];
		$data1['payment_system'] = 'MANUAL';
		$data1['comments'] = 'Actual ammount credit in  dsp .To maintain the common balance update the amount to Eureka';
		$data1['description'] = $post_data['comments'];
		if (strtoupper($post_data['approving_status']) == 'APPROVED') {
			$data1['approving_status'] = $post_data['approving_status'];
		}else{
			$data1['approving_status'] = "DECLINED";
		}
		return httpPost("https://login.yeesshh.com/admin/api/AdvertiserTransaction/?token=$yeesshhToken", $data1);
		
	} else if ($platform == 'eureka') {
		$eurrekaToken = $post_data['eurrekaToken'];
		$data1['advertiser_id'] = (int)$function_arr['eureka_adv_id'];
		$data1['amount'] = $function_arr['Eurreekka_totl_bel'];
		$data1['date'] = $post_data['date'];
		$data1['type'] = $post_data['type'];
		$data1['payment_system'] = 'MANUAL';
		$data1['comments'] = 'Actual ammount credit in  dsp .To maintain the common balance update the amount to Eureka';
		$data1['description'] = $post_data['comments'];
		if (strtoupper($post_data['approving_status']) == 'APPROVED') {
			$data1['approving_status'] = $post_data['approving_status'];
		}else{
			$data1['approving_status'] = "DECLINED";
		}
		return httpPost("https://login.eureekkaa.com/admin/api/AdvertiserTransaction/?token=$eurrekaToken", $data1);
	} else {
		$dsp_adv_id = $function_arr['yeshh_adv_id'];
		$eureka_adv_id = $function_arr['eureka_adv_id'];
		$mydsp_adv_id = $function_arr['mydsp_user_id'];
		$username = fetch_users_details($mydsp_adv_id);
		$description = json_encode($post_data['description']);
		$type = filter_var($post_data['type'], FILTER_SANITIZE_STRING);
		$Paypal = ($PAYMENT_GATEWAY == 'PAYPAL') ? 'PAYPAL' : 'Null';
		$amount = filter_var($function_arr['Dsp_totl_bel'], FILTER_SANITIZE_STRING);
		$comment = filter_var($post_data['comment'], FILTER_SANITIZE_STRING);
		$vat = trim(explode(":", explode(",", $post_data['description'])[7])[1]);
		$date11 = filter_var($post_data['date'], FILTER_SANITIZE_STRING);
		$status = filter_var($post_data['approving_status'], FILTER_SANITIZE_STRING);
        $getway =  explode(" ",$post_data['comments'])[0];
		$getway_response = json_encode(array('gateway_response' => $post_data), JSON_UNESCAPED_SLASHES);
		$ceate_tra = mysql_query("INSERT INTO `transactions` (`user_id`, `username`, `type`, `paypal`, `amount`, `tax`, `bonus`, `date`, `status`, `gateway`, `gateway_response`, `comments`, `description`,`money_applied_date`)  VALUES ('$mydsp_adv_id', '$username', '$type', '$Paypal', '$amount', '$vat', '0.00', '$date11', '$status', '$getway', '$getway_response', '$comment', '$description','$date'); ");
		if ($ceate_tra == 1) {
			$last = mysql_insert_id();
			if (strtoupper($status) == 'APPROVED') {
				$updatequery = mysql_query("UPDATE `users` SET `money`='$amount',`dsp_id`='$dsp_adv_id',`eureka_id`='$eureka_adv_id',`ref`='Actual ammount credit in  dsp .To maintain the common balance update the amount to myDSP',`comments`='$comment',`last_amount_updated`='$amount' WHERE `id`='$mydsp_adv_id'");
				$user_data = ($updatequery == 1) ? ['user_status'=>'204','mydsp_adv_id'=>$mydsp_adv_id,'message'=>'Balance Sucessfully Updated'] : ['user_status'=>'400','mydsp_adv_id'=>$mydsp_adv_id,'message'=>'Unable to update '] ;
			}else{
				$user_data = ['user_status'=>'403','mydsp_adv_id'=>$mydsp_adv_id,'message'=>'Balance is not Updated'];
			}
			$response = ['dsp_adv_id'=>$dsp_adv_id,'username'=>$username,'transection_message'=>['transection_status'=>'201','transection_id'=>$last,'message'=>'Transetion Successfully Created'],'user_message'=>$user_data];
		} else {
			$response = ['dsp_adv_id'=>$dsp_adv_id,'username'=>$username,'transection_message'=>['transection_status'=>'400','transection_id'=>'null','message'=>'Something Wrong'],'user_message'=>[]];
		}
		return $response ;
	}
}

function fetch_users_details($mydsp_adv_id)
{
	return mysql_fetch_assoc(mysql_query('SELECT * FROM `users` WHERE id = ' . $mydsp_adv_id . ''))['username'];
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



