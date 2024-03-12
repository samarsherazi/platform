<?php
// ******************************************************************
// PHP script Yeesshh_Estimated_Revenue.php
// This script is to calculate the estimated revenue for the current 
// days record  
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 04-11-2019
// ******************************************************************
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
set_time_limit(300);
//
// loop round the control records 
//
$sqla = "SELECT * from Yeesshh_provider_control "; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
{
$id = $rowa[ 'provider_control_master_id' ];
//
// get the old percentage from the record 
//
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . "WHERE master_remote_feed_id ='$id' ";
  $sqlb   = $sqlb . "AND master_sub_record = '2' ";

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
        $oldpercent         =  $rowb[ 'master_underpay_percent' ]; 
        if($oldpercent == 0) {
          $oldpercent = 100;
        }
        }
      }
//
//  get the record to create the estimated revenue 
//
      $sqlc   = "SELECT * from Yeesshh_rebuild_master ";
      $sqlc   = $sqlc . "WHERE master_remote_feed_id ='$id' ";
      $sqlc   = $sqlc . "AND master_sub_record = '0' ";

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
            $history_daily_gross_revenue      =  $rowc[ 'master_daily_gross_revenue_yeesshh' ]; 
            }
          }
if($history_daily_gross_revenue != 0) {
//
//  calculate the estimated revenue 
        $estimatedrevenue = $history_daily_gross_revenue * $oldpercent;
        $estimatedrevenue = $estimatedrevenue / 100;
         $sqlap                = "UPDATE Yeesshh_provider_master
          SET 
          master_estimated_revenue       = '$estimatedrevenue'   
          WHERE master_remote_feed_id ='$id'        
          AND master_sub_record = '0' ;";
         if (mysqli_query($connection, $sqlap)) {
          } 
          else 
          {
            echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
 }
}
}
}
?>