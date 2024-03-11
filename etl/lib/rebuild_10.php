<?php
session_start();
set_time_limit(1200);
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    function history($connect,$idkey,$fromcode){ 
    $countdays = 8 - $fromcode;
    if($countdays < 1){
        $countdays = 0;
    }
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
            $history_remote_feed_id           =  $rowb[ 'master_remote_feed_id' ];
            $history_sub_date                 =  $rowb[ 'master_sub_date' ];
            $history_provider_name            =  $rowb[ 'master_provider_name' ];
            $history_count_days               =  $rowb[ 'master_daily_line' ];
            $history_total_gross_revenue      =  $rowb[ 'master_total_gross_revenue' ];
            $history_total_net_revenue        =  $rowb[ 'master_total_net_revenue' ];
            $history_daily_gross_revenue      =  $rowb[ 'master_daily_gross_revenue_yeesshh' ];
            $history_daily_net_revenue        =  $rowb[ 'master_daily_net_revenue' ];
            $history_underpay_amount          =  $rowb[ 'master_underpay_amount' ];
            $history_underpay_percent         =  $rowb[ 'master_underpay_percent' ];
            $history_estimated_revenue        =  $rowb[ 'master_estimated_revenue' ];
            $history_average_gross_revenue    =  $rowb[ 'master_average_gross_revenue' ];
            $history_average_net_revenue      =  $rowb[ 'master_average_net_revenue' ];
//
// put the current details into the history table 
// 
                     $sqlc       = "INSERT IGNORE INTO Yeesshh_underpay_history 
         ( 
        history_remote_feed_id, 
        history_sub_date,         
        history_provider_name,            
        history_count_days,               
        history_total_gross_revenue,     
        history_total_net_revenue,
        history_daily_gross_revenue,    
        history_daily_net_revenue, 
        history_estimated_revenue,      
        history_average_gross_revenue,    
        history_average_net_revenue,     
        history_underpay_amount,          
        history_underpay_percent                  
         ) VALUES ( 
        '$history_remote_feed_id',           
        '$history_sub_date',                 
        '$history_provider_name',            
        '$countdays',              
        '$history_total_gross_revenue',     
        '$history_total_net_revenue', 
        '$history_daily_gross_revenue',    
        '$history_daily_net_revenue', 
        '$history_estimated_revenue',       
        '$history_average_gross_revenue',    
        '$history_average_net_revenue',      
        '$history_underpay_amount',         
        '$history_underpay_percent'                 
        );";
        if (mysqli_query($connect, $sqlc)) {
        } 
        else 
        {
                echo "Error MYSQL : " .$sqlc." Failed ". mysqli_error( $connect );
        }
 
            }
        }  
    return $history_underpay_percent;
}
//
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
$percent = history($connection,$provider_control_master_id ,'19');
$percent = history($connection,$provider_control_master_id ,'18'); 
$percent = history($connection,$provider_control_master_id ,'17'); 
$percent = history($connection,$provider_control_master_id ,'16'); 
$percent = history($connection,$provider_control_master_id ,'15');
$percent = history($connection,$provider_control_master_id ,'14');
$percent = history($connection,$provider_control_master_id ,'13');
$percent = history($connection,$provider_control_master_id ,'12');
$percent = history($connection,$provider_control_master_id ,'11'); 
$percent = history($connection,$provider_control_master_id ,'10'); 
$percent = history($connection,$provider_control_master_id ,'9'); 
$percent = history($connection,$provider_control_master_id ,'8');
$percent = history($connection,$provider_control_master_id ,'7');
$percent = history($connection,$provider_control_master_id ,'6'); 
$percent = history($connection,$provider_control_master_id ,'5'); 
$percent = history($connection,$provider_control_master_id ,'4');
$percent = history($connection,$provider_control_master_id ,'3');
$percent = history($connection,$provider_control_master_id ,'2');
$percent = history($connection,$provider_control_master_id ,'1'); 
//
    }
}
?>
