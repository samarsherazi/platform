<?php
session_start();
set_time_limit(1200);
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    function rebuild($connect,$idkey,$fromcode){ 
    $sqlb   = "SELECT * from Yeesshh_rebuild_master ";
    $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
    $sqlb   = $sqlb . " AND master_sub_record = '$fromcode' ";
    //
    // execute the search
    //
    $resultb = mysqli_query( $connect, $sqlb );
    //
    // If data has been found
    //
    if ( $resultb->num_rows > 0 )
        {
        while ( $rowb = $resultb->fetch_assoc() )
            { 
            $master_remote_feed_id            = $rowb[ 'master_remote_feed_id' ];
            $master_sub_record                = $rowb[ 'master_sub_record' ];
            $master_sub_name                  = $rowb[ 'master_sub_name' ];
            $master_sub_date                  = $rowb[ 'master_sub_date' ];
            $master_provider_name             = $rowb[ 'master_provider_name' ];
            $master_batches                   = $rowb[ 'master_batches' ];
            $master_total_line                = $rowb[ 'master_total_line' ];
            $master_total_gross_impressions   = $rowb[ 'master_total_gross_impressions' ];
            $master_total_gross_revenue       = $rowb[ 'master_total_gross_revenue' ];
            $master_total_gross_revenue_yeesshh	= $rowb[ 'master_total_gross_revenue_yeesshh' ];
            $master_total_net_impressions     = $rowb[ 'master_total_net_impressions' ];
            $master_total_net_revenue         = $rowb[ 'master_total_net_revenue' ];
            $master_total_invalid_impressions = $rowb[ 'master_total_invalid_impressions' ];
            $master_total_invalid_revenue     = $rowb[ 'master_total_invalid_revenue' ];
            $master_daily_line                = $rowb[ 'master_daily_line' ];
            $master_daily_gross_impressions   = $rowb[ 'master_daily_gross_impressions' ];
            $master_daily_gross_revenue       = $rowb[ 'master_daily_gross_revenue' ];
            $master_daily_gross_revenue_yeesshh  = $rowb[ 'master_daily_gross_revenue_yeesshh' ];
            $master_daily_net_impressions     = $rowb[ 'master_daily_net_impressions' ];
            $master_daily_net_revenue         = $rowb[ 'master_daily_net_revenue' ];
            $master_daily_invalid_impressions = $rowb[ 'master_daily_invalid_impressions' ];
            $master_daily_invalid_revenue     = $rowb[ 'master_daily_invalid_revenue' ];
            $master_lower_line                = $rowb[ 'master_lower_line' ];
            $master_lower_gross_impressions   = $rowb[ 'master_lower_gross_impressions' ];
            $master_lower_gross_revenue       = $rowb[ 'master_lower_gross_revenue' ];
            $master_lower_net_impressions     = $rowb[ 'master_lower_net_impressions' ];
            $master_lower_net_revenue         = $rowb[ 'master_lower_net_revenue' ];
            $master_lower_invalid_impressions = $rowb[ 'master_lower_invalid_impressions' ];
            $master_lower_invalid_revenue     = $rowb[ 'master_lower_invalid_revenue' ];
            $master_upper_line                = $rowb[ 'master_upper_line' ];
            $master_upper_gross_impressions   = $rowb[ 'master_upper_gross_impressions' ];
            $master_upper_gross_revenue       = $rowb[ 'master_upper_gross_revenue' ];
            $master_upper_net_impressions     = $rowb[ 'master_upper_net_impressions' ];
            $master_upper_net_revenue         = $rowb[ 'master_upper_net_revenue' ];
            $master_upper_invalid_impressions = $rowb[ 'master_upper_invalid_impressions' ];
            $master_upper_invalid_revenue     = $rowb[ 'master_upper_invalid_revenue' ];
            $master_average_gross_revenue	  = $rowb[ 'master_average_gross_revenue' ];	
            $master_average_net_revenue	      = $rowb[ 'master_average_net_revenue' ];		
            $master_underpay_amount	          = $rowb[ 'master_underpay_amount' ];		
            $master_underpay_percent	      = $rowb[ 'master_underpay_percent' ];		
            $master_estimated_revenue	      = $rowb[ 'master_estimated_revenue' ];
            $master_status                    = $rowb[ 'master_status' ];
            $master_message                   = $rowb[ 'master_message' ];	            

if($master_sub_record == 99){
    $master_sub_record = 8;
}

//
// put the current details into the live table 
// 
                     $sqlc       = "INSERT IGNORE INTO Yeesshh_provider_master 
         ( 
    master_remote_feed_id	,		
    master_sub_record	,		
    master_sub_name	,		
    master_sub_date,		
    master_provider_name	,		
    master_batches	,		
    master_total_line	,		
    master_total_gross_impressions	,		
    master_total_gross_revenue	,		
    master_total_gross_revenue_yeesshh	,		
    master_total_net_impressions	,		
    master_total_net_revenue	,		
    master_total_invalid_impressions	,		
    master_total_invalid_revenue	,		
    master_daily_line	,		
    master_daily_gross_impressions	,		
    master_daily_gross_revenue	,		
    master_daily_gross_revenue_yeesshh	,		
    master_daily_net_impressions	,		
    master_daily_net_revenue	,		
    master_daily_invalid_impressions	,		
    master_daily_invalid_revenue	,		
    master_lower_line	,		
    master_lower_gross_impressions	,		
    master_lower_gross_revenue	,		
    master_lower_net_impressions	,		
    master_lower_net_revenue	,		
    master_lower_invalid_impressions	,		
    master_lower_invalid_revenue	,		
    master_upper_line	,	
    master_upper_gross_impressions	,		
    master_upper_gross_revenue	,		
    master_upper_net_impressions	,		
    master_upper_net_revenue	,		
    master_upper_invalid_impressions	,		
    master_upper_invalid_revenue	,		
    master_average_gross_revenue	,	
    master_average_net_revenue	,		
    master_underpay_amount	,		
    master_underpay_percent	,		
    master_estimated_revenue	,		
    master_status	,		
    master_message		                  
         ) VALUES ( 
    '$master_remote_feed_id'	,		
    '$master_sub_record'	,		
    '$master_sub_name'	,		
    '$master_sub_date',		
    '$master_provider_name'	,		
    '$master_batches'	,		
    '$master_total_line'	,		
    '$master_total_gross_impressions'	,		
    '$master_total_gross_revenue'	,		
    '$master_total_gross_revenue_yeesshh'	,		
    '$master_total_net_impressions'	,		
    '$master_total_net_revenue'	,		
    '$master_total_invalid_impressions'	,		
    '$master_total_invalid_revenue'	,		
    '$master_daily_line'	,		
    '$master_daily_gross_impressions'	,		
    '$master_daily_gross_revenue'	,		
    '$master_daily_gross_revenue_yeesshh'	,		
    '$master_daily_net_impressions'	,		
    '$master_daily_net_revenue'	,		
    '$master_daily_invalid_impressions'	,		
    '$master_daily_invalid_revenue'	,		
    '$master_lower_line'	,		
    '$master_lower_gross_impressions'	,		
    '$master_lower_gross_revenue'	,		
    '$master_lower_net_impressions'	,		
    '$master_lower_net_revenue'	,		
    '$master_lower_invalid_impressions'	,		
    '$master_lower_invalid_revenue'	,		
    '$master_upper_line'	,	
    '$master_upper_gross_impressions'	,		
    '$master_upper_gross_revenue'	,		
    '$master_upper_net_impressions'	,		
    '$master_upper_net_revenue'	,		
    '$master_upper_invalid_impressions'	,		
    '$master_upper_invalid_revenue'	,		
    '$master_average_gross_revenue'	,	
    '$master_average_net_revenue'	,		
    '$master_underpay_amount'	,		
    '$master_underpay_percent'	,		
    '$master_estimated_revenue'	,		
    '$master_status'	,		
    '$master_message'                 
        );";
        if (mysqli_query($connect, $sqlc)) {
        } 
        else 
        {
                echo "Error MYSQL : " .$sqlc." Failed ". mysqli_error( $connect );
        }  
        } 
    } 
    return $idkey;
}
//
$sqla = "DELETE from Yeesshh_provider_master  ";
$resulta = mysqli_query( $connection, $sqla );
$sqla = "SELECT * from Yeesshh_provider_control "; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
    {
    $provider_control_master_id = $rowa[ 'provider_control_master_id' ]; 
//
// add the totals together 
//
$percent = rebuild($connection,$provider_control_master_id ,'99');
$percent = rebuild($connection,$provider_control_master_id ,'7');
$percent = rebuild($connection,$provider_control_master_id ,'6'); 
$percent = rebuild($connection,$provider_control_master_id ,'5'); 
$percent = rebuild($connection,$provider_control_master_id ,'4');
$percent = rebuild($connection,$provider_control_master_id ,'3');
$percent = rebuild($connection,$provider_control_master_id ,'2');
$percent = rebuild($connection,$provider_control_master_id ,'1'); 
$percent = rebuild($connection,$provider_control_master_id ,'0');
//
    }
}
?>
