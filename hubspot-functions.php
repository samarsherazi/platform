
<?
require_once 'config.php';

ini_set('display_errors', -1); ini_set('display_startup_errors', -1); error_reporting(E_ALL);

// UPDATE DEAL FUNCTION STARTS
$dealID = 1199969086;
$status = 'closedwon';
$updatedDeal = updateHubspotDeal($dealID,$status);
function updateHubspotDeal($dealID,$status){
	$data = array(
        'properties' => array(
            array(
                'name' => 'dealstage',
                'value' => "$status"
            )
        )
    );

	
	$url = "https://api.hubapi.com/crm/v3/objects/deals/".$dealID;
	$output = httpPuthub($url, $data);
	return $output;

}


// function httpPut($url,$data){

// 	$post_json = json_encode($data);

// 	$ch = @curl_init();
//     @curl_setopt($ch, CURLOPT_POST, true);
//     @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
//     @curl_setopt($ch, CURLOPT_URL, $url);
//     @curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
//     @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
//     @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   
//     $output = @curl_exec($ch);
//     $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
//     $curl_errors = curl_error($ch);

//     // echo "output  "; print_r($output);
//     // echo "status_code  "; print_r($status_code);
//     // echo "curl_errors  "; print_r($curl_errors);

//     // exit;
   
//     @curl_close($ch);

//     if($status_code == 200){
// 		return json_decode($output);
// 	}else{
// 		echo "output  "; print_r($output);
// 	    echo "status_code  "; print_r($status_code);
// 	    echo "curl_errors  "; print_r($curl_errors);
// 	    exit;
// 	}

// }


function httpPuthub($url,$data){

	$post_json = json_encode($data);

	$ch = @curl_init();
    @curl_setopt($ch, CURLOPT_POST, true);
    @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
    @curl_setopt($ch, CURLOPT_URL, $url);
    @curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
    @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Bearer pat-na1-06492d3d-3a4e-4ff2-9855-3bd304bfd517'));
    @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   
    $output = @curl_exec($ch);
    $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_errors = curl_error($ch);

    // echo "output  "; print_r($output);
    // echo "status_code  "; print_r($status_code);
    // echo "curl_errors  "; print_r($curl_errors);

    // exit;
   
    @curl_close($ch);

    if($status_code == 200){
		return json_decode($output);
	}else{
		echo "output  "; print_r($output);
	    echo "status_code  "; print_r($status_code);
	    echo "curl_errors  "; print_r($curl_errors);
	    exit;
	}

}
// UPDATE DEAL FUNCTION ENDS









$username="dsptest";
$adv_id = 11149;

$innerData = (object) array(
						'type' => 'Credit',
						'amount' => '1',
						'date' => '2019-11-21',
						'approving_status'=>'APPROVED',
						'GATEWAY'=> 'BITPAY',
						'description'=>'TEST',	
						'comments'=>'TEST',	
						'advertiser_id'=>$adv_id	
					);


$dataForPayment = array(
					'data'=>$innerData,
					'gateway_response' =>'{"action":"invoiceStatus","invoice_id":"WNhsNzX88NBF3TF6jYUHgj","amount":"500","posData":"{"CNT":"IN","IP":"182.68.114.126","ID":"11187","platform":"mydsp"}","currency":"USD","status":"confirmed","exceptionStatus":"false","paymentSubtotals[BTC]":"6592800","paymentSubtotals[BCH]":"223417300","paymentSubtotals[ETH]":"3124610000000000000","paymentTotals[BTC]":"6596800","paymentTotals[BCH]":"223417300","paymentTotals[ETH]":"3124610000000000000","exchangeRates[BTC][USD]":"7584.016095000001","exchangeRates[BTC][EUR]":"6852.872857903261","exchangeRates[BTC][BCH]":"33.84016551820676","exchangeRates[BTC][ETH]":"47.36753541315346","exchangeRates[BCH][USD]":"223.79642759285517","exchangeRates[BCH][EUR]":"202.56723000000002","exchangeRates[BCH][BTC]":"0.029494166650271793","exchangeRates[BCH][ETH]":"1.3977667076691012","exchangeRates[ETH][USD]":"160.01995","exchangeRates[ETH][EUR]":"144.50771000000003","exchangeRates[ETH][BTC]":"0.021089054563761395","exchangeRates[ETH][BCH]":"0.7140150451137945","transactionCurrency":"BTC"}'
				);


$dataForPayment =  (object) $dataForPayment;

RecordTransaction($dataForPayment , $username, $_type="Credit");

function RecordTransaction($data,$username,$_type="")
    {


    	// print_r($data);exit;
        // global $connection;
        $today=date("Y-m-d H:i:s");
        $TYPE=  filter_var($data->data->type, FILTER_SANITIZE_STRING);
        $AMOUNT=filter_var($data->data->amount, FILTER_SANITIZE_STRING);
        $TYPE=  "Credit";
        if($_type=="charge")
        $TYPE=  "Charge";
        $DATE=  filter_var($data->data->date, FILTER_SANITIZE_STRING);

        $STATUS=  filter_var($data->data->approving_status, FILTER_SANITIZE_STRING);
        if(isset($data->data->GATEWAY))
        $PAYMENT_GATEWAY=  filter_var($data->data->GATEWAY, FILTER_SANITIZE_STRING);
        else
        $PAYMENT_GATEWAY="PAYPAL";
        $GATEWAY_RESPONSE=  json_encode($data->gateway_response);
        $DESCRIPTION=  filter_var($data->data->description, FILTER_SANITIZE_STRING);
        $COMMENTS=  filter_var($data->data->comments, FILTER_SANITIZE_STRING);
        $USERID=  filter_var($data->data->advertiser_id, FILTER_SANITIZE_STRING);
        if(strtoupper(trim($STATUS))=="APPROVED"){
		// $sql = "INSERT INTO `transactions` (`user_id`, `username`, `type`, `paypal`, `amount`, `tax`, `bonus`, `date`, `status`, `gateway`, `gateway_response`, `comments`, `description`,`money_applied_date`) ";
	 //    $sql.="VALUES ('$USERID', '$username', '$TYPE', 'Paypal', '$AMOUNT', '0.00', '0.00', '$DATE', '$STATUS', '$PAYMENT_GATEWAY', '$GATEWAY_RESPONSE', '$COMMENTS', '$DESCRIPTION','$today'); ";
        }
        else 
        {
     //    $sql = "INSERT INTO `transactions` (`user_id`, `username`, `type`, `paypal`, `amount`, `tax`, `bonus`, `date`, `status`, `gateway`, `gateway_response`, `comments`, `description`) ";
	    // $sql.="VALUES ('$USERID', '$username', '$TYPE', 'Paypal', '$AMOUNT', '0.00', '0.00', '$DATE', '$STATUS', '$PAYMENT_GATEWAY', '$GATEWAY_RESPONSE', '$COMMENTS', '$DESCRIPTION'); ";
       
        }
         // $result   = mysql_query($sql);
        checkCreateHubspotAccount($USERID,$flag= 0);
        exit;
         // print_r($result);exit;

        // $lastID= $connection->insert_id;
        // if(strtoupper(trim($STATUS))=="APPROVED" && $_type!="charge")
        // AddAmountToUser($USERID,0,$AMOUNT);
        // else if(strtoupper(trim($STATUS))=="APPROVED" && $_type=="charge")
        // SubtractAmountToUser($USERID,0,$AMOUNT);
        
        // return $lastID;


    }



// HUBSPOT FUNCTIONS STARTS HERE
function checkCreateHubspotAccount($id){

	$query = mysql_query("SELECT users.*,users_profile.f_name ,users_profile.l_name FROM users  LEFT JOIN  users_profile ON users_profile.username =  users.username WHERE users.id = $id");
    $user =  mysql_fetch_object($query);
   
   	$url  = "https://api.hubapi.com/contacts/v1/search/query?q=f.guerrero.ronquillo+bptest@gmail.com";
	$output =  httpGethub($url);
	
	if(@$output->total){
    	$finalOutput = createHubspotDeal($output,$data=NULL);	
     print_r($finalOutput);exit;

    }else{
    	$finalOutput = createHubspotAccount($user);
    }
}

// CREATE HUBSPOT DEAL
function createHubspotDeal($input,$data){


	$closeDate = (string) (time()*1000);
	$type = "Paypal";
	$data = array(

			'associations' => array(
				"associatedVids" => [$input->contacts[0]->vid]
			),
	        'properties' => array(
	            array(
	                'name' => 'dealname',
	                'value' => "MyDSP $type"
	            ),
	            array(
	                'name' => 'dealstage',
	                'value' => 'closedwon'
	            ),
	            array(
	                'name' => 'pipeline',
	                'value' => 'default'
	            ),
	            array(
	                'name' => 'amount',
	                'value' => '100'
	            ),
	            array(
	                'name' => 'closedate',
	                'value' => "$closeDate"
	            ),
	            array(
	            	'name'=>'hubspot_owner_id',
	            	'value'=>"89824126"
	            )
	        )
        );



	
	$url = "https://api.hubapi.com/deals/v1/deal";
	$output = httpPosthub($url, $data);
	return $output;

}

// CREATE HUBSPOT ACCOUNT
function createHubspotAccount($user){

	// $data = array(
	//         'properties' => array(
	//             array(
	//                 'property' => 'email',
	//                 'value' => "f.guerrero.ronquillo+bptest@gmail.com"
	//             ),
	//             array(
	//                 'property' => 'firstname',
	//                 'value' => $user->f_name
	//             ),
	//             array(
	//                 'property' => 'lastname',
	//                 'value' => $user->l_name
	//             ),
	//             array(
	//                 'property' => 'product_bought',
	//                 'value' => 'MyDSP (ADN)'
	//             ),
	//             array(
	//                 'property' => 'contact_type',
	//                 'value' => 'Advertiser'
	//             ),
	//             array(
	//                 'property' => 'client_platfrom_id',
	//                 'value' => 'DSP'.$user->id
	//             ),
	//             array(
	//                 'property' => 'credit_rate',
	//                 'value' => 'Approved'
	//             ),
	//             array(
	//                 'property' => 'hubspot_owner_id',
	//                 'value' => "89824126"
	//             )
	//         )
    //     );

		$data = array(
                        'properties' => array(
                            'email' => "f.guerrero.ronquillo+bptest@gmail.com",
                            'firstname' => $user->f_name,
                            'lastname' => $user->l_name,
                            'product_bought' => 'MyDSP (ADN)',
                            'contact_type' => 'Advertiser',
                            'client_platfrom_id' => 'DSP'.$user->id,
                            'credit_rate' => 'Approved',
                             'hubspot_owner_id' => "89824126",
                        )
                    );
	
	$url = "https://api.hubapi.com/crm/v3/objects/contacts";
	$output = httpPosthub($url,$data);


	

	if(@$output->vid){
		sleep(4);
		checkCreateHubspotAccount($user->id,$flag=1);
	}
}


// HUBSPOT FUNCTIONS ENDS HERE

// CURL FUNCTIONS STARTS HERE
function httpGet($url)
{
    $ch = curl_init();  
    curl_setopt($ch,CURLOPT_URL,$url);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
    $output=curl_exec($ch);
    $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_errors = curl_error($ch);
    curl_close($ch);

    $result = json_decode($output);
    unset($output);

    return $result;
}

function httpGethub($url)
    {
        $ch = curl_init();  
        curl_setopt($ch,CURLOPT_URL,$url);
        @curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Bearer pat-na1-06492d3d-3a4e-4ff2-9855-3bd304bfd517'));
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
        $output=curl_exec($ch);
        $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);

        $curl_errors = curl_error($ch);
        curl_close($ch);


         if($status_code == 200 ){
            $result = json_decode($output);
            unset($output);
        }elseif( $status_code == 204){
            return true;
        }else{
            $result = '';
            $fp =  fopen(__DIR__.'/logs/newhubspot.log', 'a');
            fwrite($fp, PHP_EOL ."______________________".date('Y-m-d h:i:s')."_____________________________".PHP_EOL );
            fwrite($fp, "FUNCTION NAME : httpGethub".PHP_EOL);
            fwrite($fp, "OUTPUT :".print_r($output,true).PHP_EOL );
            fwrite($fp, "status_code :".print_r($status_code,true).PHP_EOL );
            fwrite($fp, "curl_errors :".print_r($curl_errors,true).PHP_EOL );
            fclose($fp);
        }
       

        return $result;
    }

function httpPost($url,$data){

	$post_json = json_encode($data);

	$ch = @curl_init();
    @curl_setopt($ch, CURLOPT_POST, true);
    @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
    @curl_setopt($ch, CURLOPT_URL, $url);
    @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   
    $output = @curl_exec($ch);
    $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_errors = curl_error($ch);

    // echo "output  "; print_r($output);
    // echo "status_code  "; print_r($status_code);
    // echo "curl_errors  "; print_r($curl_errors);

    // exit;
   
    @curl_close($ch);

    if($status_code == 200){
		return json_decode($output);
	}else{
		echo "output  "; print_r($output);
	    echo "status_code  "; print_r($status_code);
	    echo "curl_errors  "; print_r($curl_errors);
	    exit;
	}

}

function httpPosthub($url,$data){

	$post_json = json_encode($data);

	$ch = @curl_init();
    @curl_setopt($ch, CURLOPT_POST, true);
    @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
    @curl_setopt($ch, CURLOPT_URL, $url);
    @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Bearer pat-na1-06492d3d-3a4e-4ff2-9855-3bd304bfd517'));
    @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   
    $output = @curl_exec($ch);
    $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_errors = curl_error($ch);

    // echo "output  "; print_r($output);
    // echo "status_code  "; print_r($status_code);
    // echo "curl_errors  "; print_r($curl_errors);

    // exit;
   
    @curl_close($ch);

    if($status_code == 200){
		return json_decode($output);
	}else{
		echo "output  "; print_r($output);
	    echo "status_code  "; print_r($status_code);
	    echo "curl_errors  "; print_r($curl_errors);
	    exit;
	}

}

function httpPut($url,$data){

	$post_json = json_encode($data);

	$ch = @curl_init();
    @curl_setopt($ch, CURLOPT_POST, true);
    @curl_setopt($ch, CURLOPT_POSTFIELDS, $post_json);
    @curl_setopt($ch, CURLOPT_URL, $url);
    @curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    @curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    @curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   
    $output = @curl_exec($ch);
    $status_code = @curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_errors = curl_error($ch);

    // echo "output  "; print_r($output);
    // echo "status_code  "; print_r($status_code);
    // echo "curl_errors  "; print_r($curl_errors);

    // exit;
   
    @curl_close($ch);

    if($status_code == 200){
		return json_decode($output);
	}else{
		echo "output  "; print_r($output);
	    echo "status_code  "; print_r($status_code);
	    echo "curl_errors  "; print_r($curl_errors);
	    exit;
	}

}

// CURL FUNCTIONS ENDS HERE 
checkCreateHubspotAccount(11147,0);


exit;
