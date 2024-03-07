<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Daily_Reporting.php
// This script runs a process at the start of every day 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
set_time_limit(300);
//
// Run the Underpay Report  
//
    include __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Underpay_Report.php";
//
// e-mail Underpay Report  
//
    include __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Underpay_Report_Email.php";
//
// Run the Underpay Report  
//
    include __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Report.php";
//
// e-mail Underpay Report  
//
    include __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Report_Email.php";
?>