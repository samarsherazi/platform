<?php

	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);



	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: GET");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
	include_once '../../classes/dbclass_migrationfile.php';
    include_once '../functions_migrationfile.php';
    error_reporting(0);
    ini_set('display_errors', 0);
	$dbclass = new DBClass();

	$connection = $dbclass->getConnection();
 	$advertiserId = $connection->real_escape_string($_GET['advertiserId']);
 	$campaignId = $connection->real_escape_string($_GET['campaignId']);


	 // print_r($daterangeclause);exit;

 	$api_key = @$_SERVER['HTTP_API_KEY'];

 	if(!$advertiserId){
 		$advertiserId = advIdByToken($api_key);
 	}
	
 	///////////////////////////////////////////////////////////////////////
	 //$response->data    = array();
    if(AuthenticateRequest($advertiserId,@$api_key))
    {

    	$userssql = "SELECT username FROM `users` WHERE `id` = '$advertiserId'";
    	$result   = $connection->query($userssql);
        $records = $result->fetch_object();

        if($records){

        	$campsql = "SELECT * FROM `campaigns` WHERE `username` = '$records->username' AND `id` = '$campaignId' limit 1";
        	$campresult   = $connection->query($campsql);
        	$result = $campresult->fetch_object();



        	$categoryarr = str_replace(";",",",substr($result->category,0,-1));
        	$catsql = "SELECT categoryname FROM `categories` WHERE `id` IN ($categoryarr)";
      	 	$catresult   = $connection->query($catsql);
        	while($resultCat = $catresult->fetch_object()){
        		$catName[] = $resultCat->categoryname;
        	}


        	$publishers= "SELECT `publisher_id` FROM `campaign_publisher` WHERE `campaign_id`='$campaignId' AND `publisher_id` != '*' AND (`bid_adjustment` = 0 OR`bid_adjustment` = 100 )  ";
        	$publishers   = $connection->query($publishers);


			$publishersarr = array();
			while($row = $publishers->fetch_object()){
        		$publishersarr[] = $row->publisher_id;
        	}

        	$publisher = new stdClass;

        	if($publisher && $result->publishertargeting == 0){
        		$publisher->status = 'blacklist';		
        		$publisher->publishers = $publishersarr;		
        	}elseif($publisher && $result->publishertargeting == 1){
        		$publisher->status = 'whitelist';
        		$publisher->publishers = $publishersarr;
        	}else if(empty($publishersarr)){
        		$publisher->status = 'all';
        		$publisher->publishers = array();
        	}


      		$subidQueryAll ="SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$campaignId' AND `publisher_id`= '*' AND `publisher_subid`= '*' AND `bid_adjustment`= '100'";
        	$subidQueryAllQuery   = $connection->query($subidQueryAll);
        	$subidQueryAllResult = $subidQueryAllQuery->fetch_assoc();
			
			$subidQueryWhite = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$campaignId' AND `publisher_id` != '*' AND `publisher_subid` != '*' AND `bid_adjustment`= '100'";
			$subidQueryWhiteResult   = $connection->query($subidQueryWhite);
        	$subidQueryWhiteResult = $subidQueryWhiteResult->fetch_assoc();

			$subidQueryBlack = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$campaignId' AND `publisher_id` != '*' AND `publisher_subid` != '*' AND `bid_adjustment`= '0'";
			$subidQueryBlackResult   = $connection->query($subidQueryBlack);
        	$subidQueryBlackResult = $subidQueryBlackResult->fetch_assoc();
	

			$subidQueryOther = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$campaignId' AND `publisher_id` != '*' AND `publisher_subid` != '*' AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";
			$subidQueryOtherResult   = $connection->query($subidQueryOther);
        	$subidQueryOtherResult = $subidQueryOtherResult->fetch_assoc();


			$subidQueryTon = "SELECT * FROM `campaign_publisher_subids` WHERE `campaign_id`='$campaignId' AND `publisher_id` != '*' AND `publisher_subid` != '*' AND  `bid_adjustment` = '100'";
			$subidQueryTonResult   = $connection->query($subidQueryTon);
        	$subidQueryTonResult = $subidQueryTonResult->fetch_assoc();



			$textAresSubids = '';
			if(!$subidQueryAllResult && $subidQueryWhiteResult && !$subidQueryBlackResult || $subidQueryTon){
 				$query   = $connection->query($subidQueryWhite);
				
				 while ($row = $query->fetch_assoc()) {
							$textAresSubids .=  $row['publisher_id'].'.'.$row['publisher_subid']."\n"; 
					}
			}

			if(($subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult) || (!$subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult)){
				$query   = $connection->query($subidQueryBlack);	
				 
				 while ($row = $query->fetch_assoc()) {
							$textAresSubids .=  $row['publisher_id'].'.'.$row['publisher_subid']."\n" ; 
					}
			}

			$subiddd = explode("\n",$textAresSubids); 			
			$subiddd = array_filter($subiddd, 'trim');


			$subid = new stdClass;
			if($subidQueryAllResult && !$subidQueryWhiteResult && !$subidQueryBlackResult || $subidQueryOtherResult ){

				$subid->status = 'all';
				$subid->subids = array();
			
			}else if(!$subidQueryAllResult && $subidQueryWhiteResult && !$subidQueryBlackResult){
				
				$subid->status = 'whitelist';
				$subid->subids = $subiddd;

			}else if(($subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult) || (!$subidQueryAllResult && !$subidQueryWhiteResult && $subidQueryBlackResult)){
				
				$subid->status = 'blacklist';
				$subid->subids = $subiddd;
			}


			$devicetype = array(1=>'Desktop',2=>'Mobile',3=>'Tablet',4=>'Other');
			$devices = new stdClass;
        	if($result->devices === 0){
        		$devices->status = 'all';
        		$devices->device = array();
        	}elseif($result->devices === ''){
        		$devices->status = 'customized';
        		$devices->device = array();
        	}else{
        		$devices->status = 'customized';
        		$devicesfetch = explode(";",substr($result->devices,0,-1)); 
                $devicesVal = array();
                if(!$devicesfetch){
            		foreach ($devicesfetch as $key => $value) {
            			$devicesVal[$value] =  $devicetype[$value];
            		}
                }

        		$devices->device= $devicesVal;
 	
        	}




        	$mobileQuery =  "SELECT * FROM `device_brands`";
        	$query   = $connection->query($mobileQuery);
        	while ($row = $query->fetch_assoc()) {
				$mobileArray[$row['id']] = $row['name'] ; 
			}

			$mobile = new stdClass;
        	if($result->devicebrand === '0'){
        		$mobile->status = 'all';
        		$mobile->brands = array();
        	}elseif($result->devicebrand === ''){
        		$mobile->status = 'customized';
        		$mobile->brands = array();
        	}else{
        		$mobile->status = 'customized';
        		$mobileData = explode(";",substr($result->devicebrand,0,-1));     


        		foreach ($mobileData as $key => $value) {
        			$mobileVal[$value] =  $mobileArray[$value];
        		}

        		$mobile->brands= $mobileVal;
 	
        	}

        	$browserArray = array(1=>'Internet Explorer',2=>'Firefox',3=>'Safari',4=>'Chrome',5=>'Opera',9=>'Other',10=>'Webview',11=>'Miui',12=>'Microsoft Edge',13=>'Chrome Mobile',14=>'Mobile Safari',15=>'Opera Mobile',16=>'Android Browser',17=>'Firefox Mobile');

        	$browser = new stdClass;
        	if($result->browser === '0'){
        		$browser->status = 'all';
        		$browser->brands = array();
        	}elseif($result->browser === ''){
        		$browser->status = 'customized';
        		$browser->brands = array();
        	}else{
        		$browser->status = 'customized';
        		$browserData = explode(";",substr($result->browser,0,-1));     


        		foreach ($browserData as $key => $value) {
        			$browserVal[$value] =  $browserArray[$value];
        		}

        		$browser->browser= $browserVal;
 	
        	}


        	$osArray = array(1=>'Windows',2=>'Mac OS',3=>'Linux',4=>'Ubuntu',5=>'iOS',6=>'Android',7=>'BlackBerry OS',8=>'Other Mobile OS',9=>'Other PC OS');

        	$os = new stdClass;
        	if($result->os === '0'){
        		$os->status = 'all';
        		$os->brands = array();
        	}elseif($result->os === ''){
        		$os->status = 'customized';
        		$os->brands = array();
        	}else{
        		$os->status = 'customized';
        		$osData = explode(";",substr($result->os,0,-1));     


        		foreach ($osData as $key => $value) {
        			$osVal[$value] =  $osArray[$value];
        		}

        		$os->os= $osVal;
 	
        	}

        	$ctArray = array(1=>'Wi-Fi',2=>'Cellular');
        	$ct = new stdClass;
        	if($result->connectiontype === '0'){
        		$ct->status = 'all';
        		$ct->brands = array();
        	}elseif($result->connectiontype === ''){
        		$ct->status = 'customized';
        		$ct->brands = array();
        	}else{
        		$ct->status = 'customized';
        		$ctData = explode(";",substr($result->connectiontype,0,-1));     


        		foreach ($ctData as $key => $value) {
        			$ctVal[$value] =  $ctArray[$value];
        		}

        		$ct->ct= $ctVal;
 	
        	}


        	$carrierData = httpGet("https://www.popeyeads.net/services/carrier_data.php");
        	$carrierDataArray = [];
			$carrierData = json_decode(substr($carrierData,1,-1));
			foreach ($carrierData as $key => $value) {
				$carrierDataArray[$value->ProductID]= array('ProductID'=>$value->ProductID ,'Country'=> $value->Country, 'Carrier'=>$value->Carrier);
			}
			$inputCarrier  = explode(";",substr($result->mobilecarrier,0,-1));

			$mobilecarrier  = new stdClass;
			if($result->mobilecarrier === '0'){
        		$mobilecarrier->status = 'all';
        		$mobilecarrier->carrier = array();
        	}else{
        		$mobilecarrier->status = 'customized';
        		foreach ($inputCarrier as $key => $value) {
        			// print_r($value);
        			if($value == 0) continue;
        			$carrierToShow[] =  $carrierDataArray[$value];
        		}
        		$mobilecarrier->carrier = $carrierToShow;
        	}
			

        	// print_r($carrierData);exit;
        	// NEEDS TO BE COMPLETED


        	// GET DOMAIN TERGETING STARTS HERE
        	$domainQueryAll ="SELECT * FROM `campaign_domains` WHERE `campaign_id`='$campaignId' AND `domain`= '*'  AND `bid_adjustment`= '100'";

        	$domainQueryAllResult   = $connection->query($domainQueryAll);
        	$domainQueryAllResult = $domainQueryAllResult->fetch_assoc();
			
			
			$domainQueryWhite = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$campaignId' AND `domain` != '*'  AND `bid_adjustment`= '100'";
			$domainQueryWhiteResult   = $connection->query($domainQueryWhite);
        	$domainQueryWhiteResult = $domainQueryWhiteResult->fetch_assoc();

			

			$domainQueryBlack = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$campaignId' AND `domain` != '*'  AND `bid_adjustment`= '0'";
			$domainQueryBlackResult   = $connection->query($domainQueryBlack);
        	$domainQueryBlackResult = $domainQueryBlackResult->fetch_assoc();

			
		
			$domainQueryOther = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$campaignId' AND `domain` != '*'  AND `bid_adjustment` != '100' AND  `bid_adjustment` != '0'";
			$domainQueryOtherResult   = $connection->query($domainQueryOther);
        	$domainQueryOtherResult = $domainQueryOtherResult->fetch_assoc();
			
			$domainQueryTon = "SELECT * FROM `campaign_domains` WHERE `campaign_id`='$campaignId' AND `domain` != '*'  AND  `bid_adjustment` = '100'";
			$domainQueryTonResult   = $connection->query($domainQueryTon);
        	$domainQueryTonResult = $domainQueryTonResult->fetch_assoc();

        	$textAresDomains = array();
        	$domain = new stdClass;
        	if($domainQueryAllResult && !$domainQueryWhiteResult && !$domainQueryBlackResult || $domainQueryOtherResult ){
				$domain->status = 'all';
				$domain->domain = $textAresDomains;
			}
			if(!$domainQueryAllResult && $domainQueryWhiteResult && !$domainQueryBlackResult) { 
			 	$query   = $connection->query($domainQueryWhite);
        		
				 while ($row = $query->fetch_assoc()) {
						$textAresDomains[] =  $row['domain']; 
					}
				$domain->status = 'whitelist';
				$domain->domain = $textAresDomains;

			}

			if(($domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult) || (!$domainQueryAllResult && !$domainQueryWhiteResult && $domainQueryBlackResult)) {
					$query   = $connection->query($domainQueryBlack);
				 
				 while ($row = $query->fetch_assoc()) {
						$textAresDomains[] =  $row['domain']; 
					}
				$domain->status = 'blacklist';
				$domain->domain = $textAresDomains;
			}
			
			// GET DOMAIN TERGETING ENDS HERE

			$daily_limit = new stdClass;
			if($result->daily_limit == 0 && $result->daily_budget_limit <= 0){
				$daily_limit->status = "None";
				$daily_limit->daily_limit = 0;
			}elseif($result->daily_limit > 0){
				$daily_limit->status = "Impression Capping";
				$daily_limit->daily_limit = $result->daily_limit;
				
			}elseif($result->daily_budget_limit>0){
				$daily_limit->status = "$ Capping";
				$daily_limit->daily_limit = $result->daily_budget_limit;
			}



			$dayparting = explode(',',str_replace(";",",",substr($result->dayparting,0,-1)));
        	foreach ($dayparting as $key => $value) {
        		$dayVal= explode('-', $value);
        		switch ($dayVal[0]) {
        			case '1':
        				$dayPartingArray['Monday'][] =  $dayVal[1];
        				break;
        			case '2':
        				$dayPartingArray['Tuesday'][] =  $dayVal[1];
        				break;
        			case '3':
        				$dayPartingArray['Wednesday'][] =  $dayVal[1];
        				break;
        			case '4':
        				$dayPartingArray['Thursday'][] =  $dayVal[1];
        				break;
        			case '5':
        				$dayPartingArray['Friday'][] =  $dayVal[1];
        				break;
        			case '6':
        				$dayPartingArray['Saturday'][] =  $dayVal[1];
        				break;
        			case '7':
        				$dayPartingArray['Sunday'][] =  $dayVal[1];
        				break;	

        			
        			default:
        				# code...
        				break;
        		}
        	}


			$freq = new stdClass;
			$freq->frequency_value = $result->frequency_value;
			$freq->frequency_interval = $result->frequency_interval;
        	
        	$campaign = new stdClass;
        	$campaign->title = $result->title;
        	$campaign->url = $result->url;
        	$campaign->country = explode(";",substr($result->country,0,-1));
        	$campaign->categories = $catName;
        	$campaign->publishers = $publisher;
        	$campaign->subid = $subid;
        	$campaign->devices = $devices;
        	$campaign->devicebrand = $mobile;
        	$campaign->browser = $browser;
        	$campaign->os = $os;
        	$campaign->connectiontype = $ct;
        	$campaign->domain = $domain;
        	$campaign->mobilecarrier = $mobilecarrier;
        	$campaign->cpm = $result->cpm;
        	$campaign->daily_limit = $daily_limit;
        	$campaign->budget = $result->budget;
        	$campaign->delivery_speed = $result->delivery_speed;
        	$campaign->frequency = $freq;
        	$campaign->allow_adult = $result->allow_adult;
        	$campaign->adult_content = $result->adult_content;
        	$campaign->dayparting = $dayPartingArray;
        	
            echo json_encode($campaign); exit;
        	if($campaign){
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "Campaigns fetched successfully.";
				$response->data = $campaign;
	    	}else{
	    		$response = new stdClass;
				$response->status  = 200;
				$response->message = "No data available.";
				$response->data = array();
	    	}
    	} else {

        	$response = new stdClass;
			$response->status  = 100;
			$response->message = "Advertiser not found in records.";
	   
	    }

    	
    }
    else {
        $response = new stdClass;
		$response->status  = 100;
		$response->message = "Authentication error!";
    }
	echo json_encode($response); exit;
	?>