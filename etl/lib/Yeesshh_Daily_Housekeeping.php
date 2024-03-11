<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Daily_Housekeeping.php
// This script runs a process at the start of every day 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
set_time_limit(1300);
$sqlb   = "SELECT * from Yeesshh_provider_master ";
$sqlb   = $sqlb . " WHERE master_sub_record = '0' limit 1 ";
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
$master_sub_date                  = $rowb[ 'master_sub_date' ];
        } 
    } 
$systemdate = date('Y-m-d');
$systemdate =  date( "Y-m-d", strtotime( "$systemdate -1 day" ) );
if($systemdate > $master_sub_date){
//
// shuffle the underpay 7 day stack of data 
//
    include __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Underpay_Shuffle.php";
//
// get the latest required  Gross Revenue 
//
    include __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Underpay_Gross_Revenue.php";  
//
// calculate the latest estimated revenue 
//
    include __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Estimated_Revenue.php"; 
//
// Run the Underpay Calculation
//
    include __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Underpay_Calculator.php";
//
}
?>