<?php
// ******************************************************************
// PHP script Yeesshh_Underpay_Shuffle.php
// This script is part of the Etl Integration Project 
// It moves the daiy figures along the records per provider  
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 24-10-2019
// ******************************************************************
   require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
   function datashuffle($connect,$fromcode,$tocode,$idkey){
//
// for each provider we then shuffle the data down the stack 
//
$sqlb   = "SELECT * from Yeesshh_provider_master ";
$sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
$sqlb   = $sqlb . " AND master_sub_record = $fromcode ";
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
$master_status                    = $rowb[ 'master_status' ];
$master_message                   = $rowb[ 'master_message' ];
    } 
  } 
  $sqlap                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$master_batches',
  master_sub_date                  = '$master_sub_date',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue',
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue' ,
  master_daily_line                = '$master_daily_line' ,
  master_daily_gross_impressions   = '$master_daily_gross_impressions' ,
  master_daily_gross_revenue       = '$master_daily_gross_revenue' ,
  master_daily_gross_revenue_yeesshh       = '$master_daily_gross_revenue_yeesshh' ,
  master_daily_net_impressions     = '$master_daily_net_impressions' ,
  master_daily_net_revenue         = '$master_daily_net_revenue' ,
  master_daily_invalid_impressions = '$master_daily_invalid_impressions' ,
  master_daily_invalid_revenue     = '$master_daily_invalid_revenue' ,
  master_lower_line                = '$master_lower_line' ,
  master_lower_gross_impressions   = '$master_lower_gross_impressions' ,
  master_lower_gross_revenue       = '$master_lower_gross_revenue' ,
  master_lower_net_impressions     = '$master_lower_net_impressions' ,
  master_lower_net_revenue         = '$master_lower_net_revenue' ,
  master_lower_invalid_impressions = '$master_lower_invalid_impressions' ,
  master_lower_invalid_revenue     = '$master_lower_invalid_revenue' ,
  master_upper_line                = '$master_upper_line' ,
  master_upper_gross_impressions   = '$master_upper_gross_impressions' ,
  master_upper_gross_revenue       = '$master_upper_gross_revenue' , 
  master_upper_net_impressions     = '$master_upper_net_impressions' ,
  master_upper_net_revenue         = '$master_upper_net_revenue',
  master_upper_invalid_impressions = '$master_upper_invalid_impressions' ,
  master_upper_invalid_revenue     = '$master_upper_invalid_revenue'  
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '$tocode';";
 if (mysqli_query($connect, $sqlap)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error( $connect );
  }
  return $key;
}
   function dataset($connect,$idkey){
    $subdate = date('Y-m-d');
    $subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );   
  $sqlap                = "UPDATE Yeesshh_provider_master
  SET 
  master_sub_date                  = '$subdate',
  master_daily_line                = 0,
  master_daily_gross_impressions   = 0 ,
  master_daily_gross_revenue       = 0 ,
  master_daily_gross_revenue_yeesshh = 0 ,
  master_daily_net_impressions     = 0,
  master_daily_net_revenue         = 0,
  master_daily_invalid_impressions = 0 ,
  master_daily_invalid_revenue     = 0
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '7';";
 if (mysqli_query($connect, $sqlap)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error( $connect );
  }
  return $key;
}

//
$sqla = "SELECT * from Yeesshh_provider_control "; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
  {
  $provider_control_master_id = $rowa[ 'provider_control_master_id' ];
  $keyout = datashuffle($connection,'2','1',$provider_control_master_id);
  $keyout = datashuffle($connection,'3','2',$provider_control_master_id);
  $keyout = datashuffle($connection,'4','3',$provider_control_master_id);
  $keyout = datashuffle($connection,'5','4',$provider_control_master_id);
  $keyout = datashuffle($connection,'6','5',$provider_control_master_id);
  $keyout = datashuffle($connection,'7','6',$provider_control_master_id); 
  $keyout = dataset($connection,$provider_control_master_id); 

  }
}
?>