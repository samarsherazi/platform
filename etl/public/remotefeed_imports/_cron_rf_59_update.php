<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once ('dbConnect.php');


$yesterday = date('Ymd',strtotime("-1 days"));

// QUERY TO GET GROSS
$qry = 'Select sum(impressions) as gross_impressions, sum(rpm) as gross_revenue from views_total_light where campaign = 59 and date='.$yesterday;

$result = $conn->query($qry);

$gross_impression = $gross_revenue = 0;

if($result){
	if ($result->num_rows > 0) {
	    // output data of each row
	    $row = $result->fetch_assoc();	    
	    $gross_impression = $row['gross_impressions'];
	    $gross_revenue = $row['gross_revenue'];
	} 
}


// CALCULATED FROM PHASE 1
// Get Total impressions & revengue from "remote_feed_imported_stats"

$feed_date = date('Y-m-d',strtotime("-1 days"));

$sql = "SELECT advertiser_id, remotefeed_id, SUM(net_impressions) AS net_impressions, SUM(net_revenue) AS net_revenue FROM remote_feed_imported_stats WHERE feed_date='".$feed_date."' AND advertiser_id=59 AND remotefeed_id=59 GROUP BY advertiser_id, remotefeed_id";

$result = $conn->query($sql);

$net_impressions = $net_revenue = 0;

if($result){
	if ($result->num_rows > 0) {
	    // output data of each row
	    $row = $result->fetch_assoc();
	    $net_impressions = $row['net_impressions'];
	    $net_revenue = $row['net_revenue']; 
	} 
}



// CALCULATE Yeesshh_provider_master's Table Field data
$qry = "SELECT * FROM `Yeesshh_provider_master` WHERE `master_remote_feed_id`=59 AND `master_sub_record`=0";

$result = $conn->query($qry);

if($result){
	if ($result->num_rows > 0) {
	    // output data of each row
	    while($row = $result->fetch_assoc()) {

	    
	    		$Master_sub_date 					= date('Y-m-d',strtotime("-1 days"));
				$Master_batches  					= $row['master_batches']+1;
				$Master_total_line 					= $row['master_total_line']+1;
				$Master_total_gross_impressions 	= $row['master_total_gross_impressions']+$gross_impression;
				$Master_total_gross_revenue 		= $row['master_total_gross_revenue']+$gross_revenue;
				$Master_total_gross_revenue_yeesshh = $Master_total_gross_revenue;
				$Master_total_net_impressions 		= $row['master_total_net_impressions'] + $net_impressions; 
				$Master_total_net_revenue 			= $row['master_total_net_revenue'] + $net_revenue; 
				$Master_Daily_line					= $row['master_daily_line'] + 1;
				$Master_Daily_Gross_impressions 	= $net_impressions;
				$Master_Daily_Gross_revenue 		= $net_revenue;
				$Master_Daily_Gross_revenue_yeessh  = $gross_revenue;
				$Master_daily_net_impressions 		= $net_impressions;
				$Master_daily_net_revenue 			= $net_revenue;
				$Master_lower_line 					= $row['master_lower_line'] + 1;
				$Master_lower_gross_impression  	= $net_impressions;
				$Master_lower_gross_revenue  		= $net_revenue;
				$Master_lower_net_impressions   	= $net_impressions;
				$Master_lower_net_revenue  			= $net_revenue;

				// Get 'master_underpay_percent' from master_remote_feed_id=59 & master_sub_record=1

				$sql = "SELECT master_underpay_percent FROM `Yeesshh_provider_master` WHERE `master_remote_feed_id`=59 AND `master_sub_record`=1";

				$rslt = $conn->query($sql);

				$master_underpay_percent = 1;
				if($rslt){
					if($rslt->num_rows > 0) {
							$data = $rslt->fetch_assoc();
							$master_underpay_percent = $data['master_underpay_percent'];							
					}					 
				}

				if($master_underpay_percent == 0){
					$master_underpay_percent = 1;
				}
				

				$yesterday_under_pay  	   = $master_underpay_percent;
				$Master_estimated_Revenue  = $Master_Daily_Gross_revenue_yeessh * $yesterday_under_pay;

				//Update Yeesshh_provider_master record
				$updateQry = 'UPDATE `Yeesshh_provider_master` SET 
				`master_sub_date`="'.$Master_sub_date.'", 
				`master_batches`='.$Master_batches.', 
				`master_total_line`='.$Master_total_line.', 
				`master_total_gross_impressions`='.$Master_total_gross_impressions.', 
				`master_total_gross_revenue`='.$Master_total_gross_revenue.', 
				`master_total_gross_revenue_yeesshh`='.$Master_total_gross_revenue_yeesshh.', 
				`master_total_net_impressions`='.$Master_total_net_impressions.', 
				`master_total_net_revenue`='.$Master_total_net_revenue.', 
				`master_daily_line`='.$Master_Daily_line.', 
				`master_daily_gross_impressions`='.$Master_Daily_Gross_impressions.', 
				`master_daily_gross_revenue`='.$Master_Daily_Gross_revenue.', 
				`master_daily_gross_revenue_yeesshh`='.$Master_Daily_Gross_revenue_yeessh.', 
				`master_daily_net_impressions`='.$Master_daily_net_impressions.', 
				`master_daily_net_revenue`='.$Master_daily_net_revenue.', 
				`master_lower_line`='.$Master_lower_line.', 
				`master_lower_gross_impressions`='.$Master_lower_gross_impression.', 
				`master_lower_gross_revenue`='.$Master_lower_gross_revenue.', 
				`master_lower_net_impressions`='.$Master_lower_net_impressions.', 
				`master_lower_net_revenue`='.$Master_lower_net_revenue.',
				`master_estimated_revenue`='.$Master_estimated_Revenue.'
				WHERE `master_remote_feed_id`=59 AND `master_sub_record`=0';

				if($conn->query($updateQry)){
					echo 'Record Updated Successfully';
				}else{
					echo "Error: " . $updateQry . "<br>" . $conn->error;
				}
	    }
	} 
}
?>