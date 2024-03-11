<?php
// ******************************************************************
// PHP script Yeesshh_Underpay_Gross_Revenue.php
// This script is to obtain and store the GROSS REVENUE amount from 
// the main system to the underpay system record 1 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
set_time_limit(1200);
//
// loop round the control records 
//
$sqla = "SELECT * from Yeesshh_provider_control "; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
{
$provider_control_master_id = $rowa[ 'provider_control_master_id' ];
//
// get the date from the underpay record 
//
$sqlb   = "SELECT * from Yeesshh_provider_master ";
$sqlb   = $sqlb . "WHERE master_remote_feed_id ='$provider_control_master_id' ";
$sqlb   = $sqlb . "AND master_sub_record = 0 ";

//
// execute the search
//
  $resultb = mysqli_query( $connection, $sqlb );
//
// If data has been found
//
  if ( $resultb->num_rows > 0 )
    {
          while ( $rowb = $resultb->fetch_assoc() )
      {
      $master_sub_date                      = $rowb[ 'master_sub_date' ]; 
      $master_total_gross_revenue_yeesshh   = $rowb[ 'master_total_gross_revenue_yeesshh' ];      
      } 
    }
//
// now we have the date 
// we must trim it for the search from yyyy-mm-dd to yyyymmdd
// 
      $master_sub_date = str_replace("-","",$master_sub_date);
//
// we can go to the master table with a query to get the GROSS VALUE 
//
// select campaign as remote_feed, sum(rpm) as gross_revenue, sum(impressions) as gross_impressions FROM views_total where date = 20191023 and campaign = 26
//

$sqlc   = "select campaign as remote_feed, sum(rpm) as gross_revenue, sum(impressions) as gross_impressions FROM views_total ";
$sqlc   = $sqlc . "WHERE date = '$master_sub_date' ";
$sqlc   = $sqlc . "AND campaign = '$provider_control_master_id' ";
//
// execute the search
//
  $resultc = mysqli_query( $connection, $sqlc );
//
// If data has been found
//
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
      $gross_revenue = $rowc ["gross_revenue"];
      $master_total_gross_revenue_yeesshh = $master_total_gross_revenue_yeesshh +$gross_revenue; 
       $sqlap                = "UPDATE Yeesshh_provider_master
        SET 
        master_total_gross_revenue_yeesshh       = '$master_total_gross_revenue_yeesshh', 
        master_daily_gross_revenue_yeesshh       = '$gross_revenue'  
        WHERE master_remote_feed_id ='$provider_control_master_id'         
        AND master_sub_record = 0 ;";
       if (mysqli_query($connection, $sqlap)) {
        } 
        else 
        {
          echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connection );
        }
      } 
    }
  }
}
?>