<?php

	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);

	include_once '../../classes/dbclass_migrationfile.php';
    include_once '../functions_migrationfile.php';
   error_reporting(0);
	ini_set('display_errors', 0);
   	$dbclass = new DBClass();

	// print_r($_GET['dateFrom']);exit;
	$connection = $dbclass->getConnection();
 	$advertiserId = $connection->real_escape_string($_GET['advertiserId']);
 	$dateFrom = $connection->real_escape_string($_GET['dateFrom']);
 	$dateTo = $connection->real_escape_string($_GET['dateTo']);
 	$format = $connection->real_escape_string($_GET['format']);
 	$dateTo = date('Ymd',strtotime($dateTo));
 	$dateFrom = date('Ymd',strtotime($dateFrom));

 	if($format == 'csv'){

		$file = 'report.csv';
		header( "Content-Type: ;charset=utf-8" );
		header( "Content-Disposition: attachment;filename=\"$file\"" );
		header( "Pragma: no-cache" );
		header( "Expires: 0" );
		$csv = fopen('php://output', 'w');

		$done = false;
		
	}else{
		header("Content-Type: application/json; charset=UTF-8");
		header("Access-Control-Allow-Methods: GET");
		header("Access-Control-Max-Age: 3600");
		header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
	}

	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);





 	$dateFromTime =  strtotime($dateFrom);
	$dateToTime =  strtotime($dateTo);

	$diff = $dateToTime - $dateFromTime;

	// print_r($diff);exit;

	if($diff < 0){
		$response = new stdClass;
		$response->status  = 400;
		$response->message = "Indicated dates are now allowed";
		echo json_encode($response); exit;
	}

	$days = round($diff / (60 * 60 * 24));

	if($days > 7){
		$response = new stdClass;
		$response->status  = 400;
		$response->message = "Maximum date range allowed is 7 days";
		echo json_encode($response); exit;
	}

	$daysDiff1 = round((time() - $dateToTime) / (60 * 60 * 24));
	$daysDiff2 = round((time() - $dateFromTime) / (60 * 60 * 24));

	if($daysDiff1 > 30 || $daysDiff2 > 30){
		$response = new stdClass;
		$response->status  = 400;
		$response->message = "Dates older then 30 days not allowed";
		echo json_encode($response); exit;
	}


 	$groupByViews ='GROUP BY ';
 	$groupByPostback ='GROUP BY ';
 	$groupByfinal ='GROUP BY ';

 	$selectFieldsViews = '';
 	$selectFieldsPostback = '';
 	$daterangeclauseViews = '';
 	$daterangeclausePostback = '';
 	$daterangeOrderByViews = '';
 	$daterangeOrderByPostback = '';

  	if($dateFrom==$dateTo){ 
	 	$daterangeclauseViews = " AND views_total_light.date='".$dateFrom."'  AND (`paid`='0' OR `paid`='1') AND views_total_light.campaign > 10000";  
	 	$daterangeclausePostback = " AND postback.date='".$dateFrom."' AND postback.campaign_id > 10000 ";  
	 	$daterangeOrderByViews = " ORDER BY views_total_light.date ";  
	 	$daterangeOrderByPostback = " ORDER BY postback.date ";  
	 }
	 else { 

	 	$daterangeclauseViews = " AND views_total_light.date BETWEEN '".$dateFrom."' AND '".$dateTo."'  AND (`paid`='0' OR `paid`='1') AND views_total_light.campaign > 10000";  
	 	$daterangeclausePostback = " AND postback.date BETWEEN '".$dateFrom."' AND '".$dateTo."' AND postback.campaign_id > 10000 ";  

	 	
	 	$daterangeOrderByViews = " ORDER BY views_total_light.date ";  
	 	$daterangeOrderByPostback = " ORDER BY postback.date "; 
	 }

	 // if($groupByViews = 'GROUP BY '){
	 	$groupByViews .= ' views_total_light.date , views_total_light.advertiser ,views_total_light.campaign, views_total_light.country';
	 	$groupByPostback .= ' postback.date , postback.advertiser_id, postback.campaign_id, postback.county';
	 	$groupByfinal .= ' final_result.date , final_result.advertiser, final_result.campaign, final_result.country';
	 	
	 	$selectFieldsViews .= " views_total_light.date , views_total_light.advertiser ,views_total_light.campaign, views_total_light.country, SUM(views_total_light.impressions) AS `impressions`, SUM(views_total_light.rpm) AS `cost` , 0 AS `conversions` "; 
	 	$selectFieldsPostback .= "postback.date , postback.advertiser_id AS advertiser, postback.campaign_id AS campaign, postback.county AS country , 0 AS `impressions`,	0 AS `cost` , COUNT(postback.id) AS `conversions`";


 	$api_key = @$_SERVER['HTTP_API_KEY'];

 	if(!$advertiserId){
 		$advertiserId = advIdByToken($api_key);
 	}
	
 	///////////////////////////////////////////////////////////////////////
	 //$response->data    = array();
    if(AuthenticateRequest($advertiserId,@$api_key))
    {

    	$sql = "SELECT final_result.date,  final_result.advertiser , final_result.campaign, final_result.country, SUM(final_result.impressions) AS `impressions`	,SUM(final_result.cost) AS `cost`,SUM(final_result.conversions) AS `conversions`  FROM (
								           (SELECT $selectFieldsViews FROM  `views_total_light` WHERE `advertiser`= '$advertiserId'  $daterangeclauseViews $groupByViews  $daterangeOrderByViews)
									UNION
											(SELECT $selectFieldsPostback FROM `postback`  WHERE `advertiser_id`= '$advertiserId' $daterangeclausePostback $groupByPostback $daterangeOrderByPostback)) final_result  $groupByfinal ORDER BY date";

		//print_r($sql);exit;
		$result   = $connection->query($sql);
        // $records = $result->fetch_assoc();

        $stats = array();


        if ($format == "csv") {
        	while ($stat = $result->fetch_assoc()) {
	    		$stat['date'] = date('Y-m-d',strtotime($stat['date']));
	    		$stats[] = $stat;
    		}

    		if($stats){


	    		foreach( $stats as $post ) {
			
						// Do first csv column row
						if ( ! $done ) {
							$cols = jt_add_column_headers( $post );
							fputcsv( $csv, $cols );
							$done = true;
						}


						$values = array();

						// Get some column values
						foreach ( $post as $column => $val ) {
							if ( ! in_array( $column, array(
								'_links',
								'guid',
								'content',
							) ) )	{
								$values[] = jt_assign_value( $val );
							}
						}

						// Get associated links
						if ( isset( $post['_links'] ) ) {
							foreach ( $post['_links'] as $column => $col_value ) {

								if ( in_array( $column, array(
									'self',
									'collection',
									'author',
									'replies',
									'version-history',
									'http://v2.wp-api.org/attachment',
								) ) )	{
									continue;
								}

								foreach ( $col_value as $val ) {
									if ( isset( $val['href'] ) ) {
										$values[] = $val['href'];
									}
								}
							}
						}

						// and update the csv row
						fputcsv( $csv, $values );
					}

					// Download it
					fclose( $csv );
					exit();

			    $response = new stdClass;
				$response->status  = 200;
				$response->message = "success";
				$response->data = $stats;

	       	}else{
	       		$response = new stdClass;
				$response->status  = 200;
				$response->message = "No data available for indicated dates.";
				$response->data = $stats;
       		}
	      
        }else{

	    	while ($stat = $result->fetch_object()) {
	    		$stat->date = date('d-m-Y',strtotime($stat->date));
	    		$stats[] = $stat;
	    	}
	    }	

    	if($stats){

		    $response = new stdClass;
			$response->status  = 200;
			$response->message = "success";
			$response->data = $stats;

       	}else{

       		$response = new stdClass;
			$response->status  = 200;
			$response->message = "No data available for indicated dates.";
			$response->data = $stats;
       	}
     }
    else {
        $response = new stdClass;
		$response->status  = 100;
		$response->message = "Authentication error!";
    }
	echo json_encode($response); exit;
	?>