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
set_time_limit(300);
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

?>