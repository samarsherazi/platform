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
    $batchfile = 'yeesshh_table_remote_feed_imported_stats.csv';   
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
$id                               = $CsvData[0];
$advertiser_id                    = $CsvData[1];
$remotefeed_id                    = $CsvData[2];
$country                          = $CsvData[3];
$remotefeed_subid                 = $CsvData[4];
$feed_date                        = $CsvData[5];
$feed_datetime                    = $CsvData[6];
$hour_from                        = $CsvData[7];
$hour_to                          = $CsvData[8];
$gross_impressions                = $CsvData[9];
$gross_revenue                    = $CsvData[10];
$net_impressions                  = $CsvData[11];
$net_revenue                      = $CsvData[12];
$invalid_impressions              = $CsvData[13];
$invalid_revenue                  = $CsvData[14];
        $sqlam                            = "INSERT INTO remote_feed_imported_stats 
 ( 
 id,
 advertiser_id, 
 remotefeed_id, 
 country, 
 remotefeed_subid, 
 feed_date, 
 feed_datetime, 
 hour_from, 
 hour_to, 
 gross_impressions, 
 gross_revenue, 
 net_impressions,
 net_revenue,
 invalid_impressions,
 invalid_revenue 
 ) 
 VALUES 
 ( 
 " . "NULL, 
 '$advertiser_id', 
 '$remotefeed_id', 
 '$country', 
 '$remotefeed_subid', 
 '$feed_date', 
 '$feed_datetime', 
 '$hour_from', 
 '$hour_to', 
 '$gross_impressions', 
 '$gross_revenue', 
 '$net_impressions',
 '$net_revenue',
 '$invalid_impressions',
 '$invalid_revenue' 
);";
 if (mysqli_query($connection, $sqlam)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlam." Failed ". mysqli_error( $connection );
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