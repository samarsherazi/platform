<?php
// ******************************************************************
// PHP script BuildHistory.php.php
// This script is part of the Etl Integration Project 
// It creates the underpay history records from scratch    
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 24-10-2019
// ******************************************************************
  require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
// create autopay history 
//
  function history($connect,$idkey,$fromcode){ 
  $countdays = 8 - $fromcode;
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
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

echo 'Provider    '.$provider_control_master_id.'<br></br>';
echo 'Record Code '.$fromcode .'<br></br>';
echo 'No Days     '.$countdays .'<br></br>';
echo 'Daily Gross '.$history_daily_gross_revenue .'<br></br>';
echo 'Daily Net   '.$history_daily_net_revenue .'<br></br>';
echo 'Estimate    '.$history_estimated_revenue .'<br></br>';
echo 'Total Gross '.$history_total_gross_revenue .'<br></br>';
echo 'Total Net   '.$history_total_net_revenue .'<br></br>';
echo 'Avge Gross  '.$history_average_gross_revenue .'<br></br>';
echo 'Avge Net    '.$history_average_net_revenue .'<br></br>';
echo 'Underpay    '.$history_underpay_amount .'<br></br>';
echo 'Percent     '.$history_underpay_percent.'<br></br>';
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
