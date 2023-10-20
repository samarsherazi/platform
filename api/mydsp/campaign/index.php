<?php

	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);



	// header("Content-Type: application/json; charset=UTF-8");
	// header("Access-Control-Allow-Methods: GET");
	// header("Access-Control-Max-Age: 3600");
	// header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

	$file = 'report.csv';
	header( "Content-Type: ;charset=utf-8" );
	header( "Content-Disposition: attachment;filename=\"$file\"" );
	header( "Pragma: no-cache" );
	header( "Expires: 0" );
	$csv = fopen('php://output', 'w');

	$done = false;

	include_once '../../classes/dbclass.php';
    include_once '../functions.php';

	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);


	$dbclass = new DBClass();

	// print_r($_GET['dateFrom']);exit;
	$connection = $dbclass->getConnection();
 	// $advertiserId = $connection->real_escape_string($_GET['advertiserId']);
 	$dateFrom = $connection->real_escape_string($_GET['dateFrom']);
 	$dateTo = $connection->real_escape_string($_GET['dateTo']);
 	// $format = $connection->real_escape_string($_GET['format']);
 	$api_key = $_GET['api-key'];
 	// $api_key = @$_SERVER['HTTP_API_KEY'];
 	$dateTo = date('Ymd',strtotime($dateTo));
 	$dateFrom = date('Ymd',strtotime($dateFrom));


 	// AAABb/YGTG0naH8Sus8iTLw1nctlzuTGCko+/CaU6vwQMGFhZ8ZGqGWNGJggzJN+VA87NKKt6IPX+0bCe9vbyA==
 	// AAABb/YGTG0naH8Sus8iTLw1nctlzuTGCko /CaU6vwQMGFhZ8ZGqGWNGJggzJN VA87NKKt6IPX 0bCe9vbyA==

// print_r($api_key);exit;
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

	if($daysDiff1 > 60 || $daysDiff2 > 60){
		$response = new stdClass;
		$response->status  = 400;
		$response->message = "Dates older then 60 days not allowed";
		echo json_encode($response); exit;
	}


 	$groupByViews ='GROUP BY ';


 	$selectFieldsViews = '';
 	$daterangeclauseViews = '';
 	$daterangeOrderByViews = '';


  	if($dateFrom==$dateTo){ 
	 	$daterangeclauseViews = "  views_total_light_adn.date='".$dateFrom."'   AND (`paid`='0' OR `paid`='1')";  
	 	$daterangeOrderByViews = " ORDER BY views_total_light_adn.date ";  
	 	
	 }
	 else { 

	 	$daterangeclauseViews = "  views_total_light_adn.date BETWEEN '".$dateFrom."' AND '".$dateTo."'  AND (`paid`='0' OR `paid`='1') ";  
	 	$daterangeOrderByViews = " ORDER BY views_total_light_adn.date ";  
	 }

	 //excluding flvto_publisher from stats
	 $daterangeclauseViews.= " AND views_total_light_adn.publisher not in ('580962', '580961', '580960') ";

	 // if($groupByViews = 'GROUP BY '){
	 	$groupByViews .= ' views_total_light_adn.date  ,  views_total_light_adn.publisher ,views_total_light_adn.campaign';
	 	


	 	$selectFieldsViews .= " views_total_light_adn.date , views_total_light_adn.publisher ,  publishers.publisherfeedname , views_total_light_adn.campaign, SUM(views_total_light_adn.rpm) AS `gross_revenue` , SUM(views_total_light_adn.cpm) AS `gross_cost`, SUM(views_total_light_adn.net_revenue) AS `net_revenue`   , SUM(views_total_light_adn.cpm) AS `net_cost`  "; 
	 	


 	// $api_key = @$_SERVER['HTTP_API_KEY'];


 	
	
 	///////////////////////////////////////////////////////////////////////
	 //$response->data    = array();
    if(AuthenticateRequestAdmin(@$api_key))
    {

    	$sql = "SELECT $selectFieldsViews FROM  `views_total_light_adn` LEFT JOIN publishers ON views_total_light_adn.publisher = publishers.id WHERE  $daterangeclauseViews $groupByViews  $daterangeOrderByViews";
    	// print_r($sql);exit;


		$result   = $connection->query($sql);
        // $records = $result->fetch_assoc();

        $stats = array();

    	while ($stat = $result->fetch_assoc()) {
    		$stat['date'] = date('Y-m-d',strtotime($stat['date']));
    		$stats[] = $stat;
    	}

    	if($stats){


    		foreach( $stats as $post ) {


    			if($post['publisher'] == 0 ){
    				$post['publisherfeedname'] ='FALLBACK';
					if( $post['gross_revenue'] == 0 && $post['net_cost'] == 0){
						$post['publisherfeedname']  ='REMOTE FEED IMPORTS';
						$post['publisher'] = 1;
					} 
				}
		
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


					// print_r($values);exit;	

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
     }
    else {
        $response = new stdClass;
		$response->status  = 100;
		$response->message = "Authentication error!";
    }
	echo json_encode($response); exit;
	?>