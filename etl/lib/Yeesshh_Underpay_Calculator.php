<?php
// ******************************************************************
// PHP script Yeesshh_Underpay_Calculator.php
// This script is part of the Batch Run Process
// It is for Process code 6 process the batch file to create the final
// imported feeds table. 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
set_time_limit(1200);
  function history($connect,$idkey,$fromcode){ 
  $countdays = 8 - $fromcode;
  if($countdays < 1){
    $countdays = 0;
  }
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
// function remotemaster update master record with percentage 
//
  function remotemaster($connect,$idkey,$fromcode){ 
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
//
// put the current details into the history table 
// 
           $sqlc         = "UPDATE remote_feeds 
           SET 
           underpay      = '$history_underpay_percent'	  
           WHERE id      = '$history_remote_feed_id';"; 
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
//  function to caluclate underpay 
//  
function underpay($feedmaster){
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
$underpay        = array();
$countdays        = 0;
$totalgross       = 0;
$totalnet         = 0;
$averagegross     = 0;
$averagenet       = 0;
$underpayamount   = 0;
$underpaypercent  = 0;
// 
// process day 1
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$feedmaster' ";
$sqla   = $sqla . "AND master_sub_record = 1 ";
//
// execute the search
//
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
  {
  while ( $row = $result->fetch_assoc() )
    {
$master_sub_date                      = $row[ 'master_sub_date' ];
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
$upaydailygross                       = $row[ 'master_daily_gross_revenue_yeesshh' ];
$upaydailynet                         = $row[ 'master_daily_net_revenue' ];
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
// 
// process day 2
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$feedmaster' ";
$sqla   = $sqla . "AND master_sub_record = 2 ";
//
// execute the search
//
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
  {
  while ( $row = $result->fetch_assoc() )
    {
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
// 
// process day 3
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$feedmaster' ";
$sqla   = $sqla . "AND master_sub_record = 3 ";
//e
// execute the search
//
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
  {
  while ( $row = $result->fetch_assoc() )
    {
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
$estimate_percent                     = $row[ 'master_underpay_percent' ];

    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
// 
// process day 4
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$feedmaster' ";
$sqla   = $sqla . "AND master_sub_record = 4 ";
//
// execute the search
//
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
  {
  while ( $row = $result->fetch_assoc() )
    {
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
// 
// process day 5
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$feedmaster' ";
$sqla   = $sqla . "AND master_sub_record = 5 ";
//
// execute the search
//
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
  {
  while ( $row = $result->fetch_assoc() )
    {
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
// 
// process day 6
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$feedmaster' ";
$sqla   = $sqla . "AND master_sub_record = 6 ";
//
// execute the search
//
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
  {
  while ( $row = $result->fetch_assoc() )
    {
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
// 
// process day 7
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$feedmaster' ";
$sqla   = $sqla . "AND master_sub_record = 7 ";
//
// execute the search
//
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
  {
  while ( $row = $result->fetch_assoc() )
    {
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
//
// now we have 7 days of data if any was found 
//
if($countdays != 0){
$totalgross      = round($totalgross,2);
$totalnet        = round($totalnet,2);
$averagegross    = $totalgross/$countdays;
$averagegross    = round($averagegross,2);
$averagenet      = $totalnet/$countdays;
$averagenet      = round($averagenet,2);
$underpayamount  = $averagegross - $averagenet;
$underpaypercent = ($averagenet !== 0 ? ($averagenet / $averagegross) : 0) * 100;
$underpaypercent = round($underpaypercent,2);
}
$underpay ['Date']                = $master_sub_date;
$underpay ['NumberDays']          = $countdays;	
$underpay ['TotalGross']          = $totalgross;
$underpay ['TotalNet']            = $totalnet;
$underpay ['AverageGross']        = $averagegross;		
$underpay ['AverageNet']          = $averagenet;
$underpay ['UnderPayAmount']      = $underpayamount;
$underpay ['UnderPayPercent']     = $underpaypercent;

return $underpay;
} 
$sqla = "SELECT * from Yeesshh_provider_control "; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
  {
  $provider_control_master_id = $rowa[ 'provider_control_master_id' ];
//
// calulate the underpay
//
  $result = underpay($provider_control_master_id);
//
// unpack the calculations
//
$upaydate               = $result ['Date'];
$upaycountdays          = $result ['NumberDays'];	
$upaytotalgross         = $result ['TotalGross'];
$upaytotalnet           = $result ['TotalNet'];
$upayaveragegross       = $result ['AverageGross'];		
$upayaveragenet         = $result ['AverageNet'];
$upayunderpayamount     = $result ['UnderPayAmount'];
$upayunderpaypercent    = $result ['UnderPayPercent'];

//
//
  $sqlap                = "UPDATE Yeesshh_provider_master
  SET 
  master_daily_line                = '$upaycountdays',
  master_average_gross_revenue	   = '$upayaveragegross',	
  master_average_net_revenue       = '$upayaveragenet',		
  master_underpay_amount	         = '$upayunderpayamount',		
  master_underpay_percent	         = '$upayunderpaypercent'		  
  WHERE master_remote_feed_id      = '$provider_control_master_id' 
  AND master_sub_record            = '1';";
 if (mysqli_query($connection, $sqlap)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error( $connection );
  }

  $sqlap                = "UPDATE Yeesshh_provider_master
  SET 
  master_daily_line                = '$upaycountdays',
  master_average_gross_revenue	   = '$upayaveragegross',	
  master_average_net_revenue       = '$upayaveragenet',		
  master_underpay_amount	         = '$upayunderpayamount',		
  master_underpay_percent	         = '$upayunderpaypercent'			  
  WHERE master_remote_feed_id      = '$provider_control_master_id' 
  AND master_sub_record            = '8';";
 if (mysqli_query($connection, $sqlap)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error( $connection );
  }
  // output the underpay record 8 to history file 
  $percent = history($connection,$provider_control_master_id ,'8');
  // update the remote feed master table with underpay percent 
  $master  = remotemaster($connection,$provider_control_master_id ,'8');
}
 }
?>