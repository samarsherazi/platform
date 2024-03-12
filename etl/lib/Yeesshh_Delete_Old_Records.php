<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Delete_Old_Records.php
// This script is for Deleting records in various database tables 
// where the date in the record is older than last 21 days 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 14-11-2019
// ******************************************************************
//
// Initialise the connection to the database and check that it is operational
//
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
// set up date for comparision in the deletion process
//
   $offset = '- 21 days';
   $format = 'Y-m-d';
   $olddate = date( $format, strtotime($offset) );
//
// process the batch details 
//
// we get a list of the batch numbers where the feed date is less than the cut-off date 
//
//
   $sqla        = "SELECT * from Yeesshh_batch_header ";
   $sqla        = $sqla . "WHERE batch_header_feed_date < '$olddate' ";
//
// execute the search
//
   if ( mysqli_query( $connection, $sqla ) )
   {
   } //mysqli_query( $connection, $sqla )
   else
   {
   echo "Error MYSQL : " . mysqli_error( $connection );
   }
   $result = mysqli_query( $connection, $sqla );
//
// If data has been found
//

   if ( $result->num_rows > 0 )
   {
   while ( $row = mysqli_fetch_assoc($result) )
   {
   $batch_header_id             = $row[ 'batch_header_id' ];

//
// remove the batch lines 
//
   $sqlb  = "DELETE FROM Yeesshh_batch_detail " ;
   $sqlb  = $sqlb . "WHERE batch_detail_id ='$batch_header_id' ";
   $result_delete = $connection->query( $sqlb );
//
// remove the batch header  
//
   $sqlc  = "DELETE FROM Yeesshh_batch_header " ;
   $sqlc  = $sqlc . "WHERE batch_header_id ='$batch_header_id' ";
   $result_delete = $connection->query( $sqlc );
//
   } 
   } 
//
// remove the remote feed lines   
//
   $sqlc  = "DELETE FROM remote_feed_imported_stats " ;
   $sqlc  = $sqlc . "WHERE feed_date < '$olddate' ";
   $result = $connection->query( $sqlc );
//
// remove the underpay history   
//
   $sqlc  = "DELETE FROM Yeesshh_underpay_history " ;
   $sqlc  = $sqlc . "WHERE history_sub_date < '$olddate' ";
   $result = $connection->query( $sqlc );
?>