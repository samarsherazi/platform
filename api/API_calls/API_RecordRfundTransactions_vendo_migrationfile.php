<?php
	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
	include_once '../classes/dbclass_migrationfile.php';
    include_once 'functions_migrationfile.php';
	$dbclass = new DBClass();
	$connection = $dbclass->getConnection();
    $data = json_decode(file_get_contents("php://input")); //print_r($data); exit();
 	$UserID = $connection->real_escape_string($data->User);
	$KEY = $connection->real_escape_string($data->KEY);
    $EMAIL=filter_var($data->EMAIL, FILTER_SANITIZE_EMAIL);

    // print_r(json_decode($data)->EMAIL);exit;
    $dataForAPI = new stdClass;
    $dataForAPI->data  = $data;
    $dataForAPI->gateway_response  = $data->gateway_response;


	$file = fopen('tmp/ADNpayment.log', 'a');
	fwrite($file, "/n______________ ".date('Y-m-d h:i:s')."____________vendo start __________________ /n");
	fwrite($file, "______ Payment Response DATA_________________ /n");
	fwrite($file, print_r($data,1));
	fclose($file);

     // print_r($data);exit;
    
    //$data =  json_decode('{"User":"NAIBUX","KEY":"QEADTNmBWBQlKcE6YHcd","data":"Array","gateway_response":{"TOKEN":"EC-6PG28051EU696674L","BILLINGAGREEMENTACCEPTEDSTATUS":"0","CHECKOUTSTATUS":"PaymentActionCompleted","TIMESTAMP":"2019-10-18T18:22:24Z","CORRELATIONID":"320da8cf54f90","ACK":"Success","VERSION":"84","BUILD":"53734851","EMAIL":"nabibukhash@gmail.com","PAYERID":"EE9AWZJ4GTCX6","PAYERSTATUS":"verified","FIRSTNAME":"Nabi","LASTNAME":"Bux","COUNTRYCODE":"PT","SHIPTONAME":"Nabi Bux","SHIPTOSTREET":"Johi daaussss sidnh","SHIPTOCITY":"Johi","SHIPTOSTATE":"PORTALEGRE","SHIPTOZIP":"2322323","SHIPTOCOUNTRYCODE":"PT","SHIPTOPHONENUM":"mydsp","SHIPTOCOUNTRYNAME":"Portugal","ADDRESSSTATUS":"Confirmed","CURRENCYCODE":"USD","AMT":"1.00","SHIPPINGAMT":"0.00","HANDLINGAMT":"0.00","TAXAMT":"0.00","CUSTOM":"11148-0.05","DESC":"Payment USD 1.00 . Payer login 11148 - Self Service","NOTIFYURL":"http:\/\/54.38.241.82\/PaymentProcessing\/mydsp\/Paypal\/ipn-Listener.php","INSURANCEAMT":"0.00","SHIPDISCAMT":"0.00","TRANSACTIONID":"5AW87747A97827247","INSURANCEOPTIONOFFERED":"false","PAYMENTREQUEST_0_CURRENCYCODE":"USD","PAYMENTREQUEST_0_AMT":"1.00","PAYMENTREQUEST_0_SHIPPINGAMT":"0.00","PAYMENTREQUEST_0_HANDLINGAMT":"0.00","PAYMENTREQUEST_0_TAXAMT":"0.00","PAYMENTREQUEST_0_CUSTOM":"11148-0.05","PAYMENTREQUEST_0_DESC":"Payment USD 1.00 . Payer login 11148 - Self Service","PAYMENTREQUEST_0_NOTIFYURL":"http:\/\/54.38.241.82\/PaymentProcessing\/mydsp\/Paypal\/ipn-Listener.php","PAYMENTREQUEST_0_INSURANCEAMT":"0.00","PAYMENTREQUEST_0_SHIPDISCAMT":"0.00","PAYMENTREQUEST_0_TRANSACTIONID":"5AW87747A97827247","PAYMENTREQUEST_0_SELLERPAYPALACCOUNTID":"reports@yeesshh.com","PAYMENTREQUEST_0_INSURANCEOPTIONOFFERED":"false","PAYMENTREQUEST_0_SHIPTONAME":"Nabi Bux","PAYMENTREQUEST_0_SHIPTOSTREET":"Johi daaussss sidnh","PAYMENTREQUEST_0_SHIPTOCITY":"Johi","PAYMENTREQUEST_0_SHIPTOSTATE":"PORTALEGRE","PAYMENTREQUEST_0_SHIPTOZIP":"2322323","PAYMENTREQUEST_0_SHIPTOCOUNTRYCODE":"PT","PAYMENTREQUEST_0_SHIPTOPHONENUM":"mydsp","PAYMENTREQUEST_0_SHIPTOCOUNTRYNAME":"Portugal","PAYMENTREQUEST_0_ADDRESSSTATUS":"Confirmed","PAYMENTREQUESTINFO_0_TRANSACTIONID":"5AW87747A97827247","PAYMENTREQUESTINFO_0_ERRORCODE":"0","Country":"PK","City":"","IP":"119.157.4.64","PAYMENTINFO_0_TRANSACTIONID":"5AW87747A97827247"}}'
    //);
    //RecordTransaction($data,$user_data["username"]);
    //exit();
 	///////////////////////////////////////////////////////////////////////
	 //$response->data    = array();
    if(AuthenticateRequest($UserID,$KEY))
    {


	    $response = new stdClass;
		$response->status  = 200;
		$response->message = "success";
		$user_data=GetUserData($EMAIL);

        // print_r($user_data);exit;


        $trnsaction_out_put=RecordTransaction($dataForAPI,$user_data["username"],"charge");
        if($user_data==false || $trnsaction_out_put==false)
        $response->data=$trnsaction_out_put;
        else
        $response->data=$trnsaction_out_put;//$trnsaction_out_put;
    }
    else {
        $response = new stdClass;
		$response->status  = 100;
		$response->message = "Authentication error!";
    }
	echo json_encode($response); exit;
	?>