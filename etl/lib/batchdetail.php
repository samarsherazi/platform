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
    $batchfile = 'yeesshh_table_Yeesshh_batch_detail.csv';   
//
// *********************************************************************
//  STEP 1  Process the csv file into MYsql raw data table
// *********************************************************************
// 
// Open the CSV file to read 
//
		if (($filecsv = fopen($batchfile, "r")) !== FALSE) {
//  
// Process each record found in the CSV file
//
  while (($CsvData = fgetcsv($filecsv, 1000, ",")) !== FALSE) { 
  $wrk_batch_detail_id                  = $CsvData[0];
  $wrk_batch_detail_line                = $CsvData[1];
  $wrk_batch_detail_subid               = $CsvData[2];
  $wrk_batch_detail_country             = $CsvData[3];
  $wrk_batch_detail_gross_impressions   = $CsvData[4];
  $wrk_batch_detail_gross_revenue       = $CsvData[5];
  $wrk_batch_detail_net_impressions     = $CsvData[6];
  $wrk_batch_detail_net_revenue         = $CsvData[7];
  $wrk_batch_detail_invalid_impressions = $CsvData[8];
  $wrk_batch_detail_invalid_revenue     = $CsvData[9];
  $wrk_batch_detail_status_info         = $CsvData[10];
  $wrk_batch_detail_status_flag         = $CsvData[11];
  $wrk_batch_detail_raw                 = $CsvData[12];
         $sqla = "INSERT INTO Yeesshh_batch_detail 
 ( 
 batch_detail_id,
 batch_detail_line, 
 batch_detail_subid, 
 batch_detail_country, 
 batch_detail_gross_impressions, 
 batch_detail_gross_revenue, 
 batch_detail_net_impressions,
 batch_detail_net_revenue,
 batch_detail_invalid_impressions,
 batch_detail_invalid_revenue, 
 batch_detail_status_info, 
 batch_detail_status_flag,
 batch_detail_raw 
 ) VALUES ( 
'$wrk_batch_detail_id',
'$wrk_batch_detail_line',
'$wrk_batch_detail_subid',
'$wrk_batch_detail_country',
'$wrk_batch_detail_gross_impressions',
'$wrk_batch_detail_gross_revenue',
'$wrk_batch_detail_net_impressions',
'$wrk_batch_detail_net_revenue',
'$wrk_batch_detail_invalid_impressions',
'$wrk_batch_detail_invalid_revenue',
'$wrk_batch_detail_status_info',
'$wrk_batch_detail_status_flag',     
'$wrk_batch_detail_raw'
);";
    if ( mysqli_query( $connection, $sqla ) ) {
    } //mysqli_query( $connection, $sqla )
    else {
        echo "Error MYSQL : " . mysqli_error( $connection );
    }

//  $resultm                          = $connection->query( $sqlam );

// end of processing each line of the csv file 
//
            }
// 
// end of processing the file     
//
            }
//
// close the file
//
		fclose($filecsv);  
//
// close the database connection
//
  mysqli_close($connection); 
//
?>