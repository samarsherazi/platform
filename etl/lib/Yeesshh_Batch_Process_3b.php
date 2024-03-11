<?php
// ******************************************************************
// PHP script Yeesshh_Batch_Process_3b.php
// This script is part of the Batch Run Process
// It is for Process code 3 process the csv file for batch details
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
set_time_limit(300);
//
//  common variables in the batch processing modules 
//
//  these 4 are paramters to the process 
//
// $provider_control_id          driving code for the process
// $runmode                      used to determine logic  Test , Manual , Automatic   
// $tolerance                    used to override tolerance checking
// $process                      the process code to start the process normally 0
//
//   other process variables 
//
// $master_error                 master error control if fatal processing error it is set to 1.
// $process_folder               folder name for process  tesing or batch nanes
// $process_file_name            the first part of the process file names  
// $process_id                   will be batch number in full system will be remote-feed-id for the test system
// $log_header                   header text for the log file
// $log_open                     the open log file used with fwrite to log entries 
// $provider_control_master_id   the id of the master record for totals and tolerance checking 
// $cookie_file                  name of the cookie file used in authentication
// $batch_file                   name of the output filr from the feed download
// $csv_file                     name of the work csv file if donload json or xml updates $batch_file
//
//
// at this point the batch header and batch detail files will have data in it for the batch being processed 
// and the master error code $master_error will be zero.  At the end of this section of the processing the 
// error flag will be set either to continue or suspend the batch.
// The error flag will be set to 1  under the following conditions 
//  [1]  The batch detail table containss no records for the batch -  no data received.
//  [2]  The batch detail file contains records that are suspended i.e. non numeric data.
//
// get the batch header
//
$sqlax   = "SELECT * from Yeesshh_batch_header ";
$sqlax   = $sqlax . "WHERE batch_header_id ='$process_id' ";
$resultx = mysqli_query( $connection, $sqlax );
if ( $resultx->num_rows > 0 ) {
	while ( $row = $resultx->fetch_assoc() ) {
		$batch_header_id                  = $row[ 'batch_header_id ' ];
		$batch_header_type                = $row[ 'batch_header_type' ];
		$batch_header_mapping_id          = $row[ 'batch_header_mapping_id' ];
		$batch_header_mapping_name        = $row[ 'batch_header_mapping_name' ];
		$batch_header_provider_id         = $row[ 'batch_header_provider_id' ];
		$batch_header_provider_name       = $row[ 'batch_header_provider_name' ];
		$batch_header_provider_feed       = $row[ 'batch_header_provider_feed' ];
		$batch_header_batch_time          = $row[ 'batch_header_batch_time' ];
		$batch_header_feed_date           = $row[ 'batch_header_feed_date' ];
		$batch_header_hour_from           = $row[ 'batch_header_hour_from' ];
		$batch_header_hour_to             = $row[ 'batch_header_hour_to' ];
		$batch_header_status_code         = $row[ 'batch_header_status_code' ];
		$batch_header_status_info         = $row[ 'batch_header_status_info' ];
		$batch_header_status_flag         = $row[ 'batch_header_status_flag' ];
		$batch_header_line                = $row[ 'batch_header_line' ];
		$batch_header_gross_impressions   = $row[ 'batch_header_gross_impressions' ];
		$batch_header_gross_revenue       = $row[ 'batch_header_gross_revenue' ];
		$batch_header_net_impressions     = $row[ 'batch_header_net_impressions' ];
		$batch_header_net_revenue         = $row[ 'batch_header_net_revenue' ];
		$batch_header_invalid_impressions = $row[ 'batch_header_invalid_impressions' ];
		$batch_header_invalid_revenue     = $row[ 'batch_header_invalid_revenue' ];
		$batch_header_override_tolerance  = $row[ 'batch_header_override_tolerance' ];
	} 
} 
//
//  now to check for 
//  [1]  The batch detail table containss no records for the batch -  no data received.
//
//   Yeesshh_batch_detail
//  #  Name                                 Type               Comments
//  1  batch_detail_id                      bigint(20)         Batch Number
//  2  batch_detail_line                    bigint(20)         Batch Line Number
//  3  batch_detail_subid                   varchar(512)       Subid
//  4  batch_detail_country                 varchar(512)       Country
//  5  batch_detail_gross_impressions       bigint(20)         Gross Impressions
//  6  batch_detail_gross_revenue           float(19,6)        Gross Revenue
//  7  batch_detail_net_impressions         bigint(20)         Net Impressions
//  8  batch_detail_net_revenue             float(19,6)        Net Revenue
//  9  batch_detail_invalid_impressions     bigint(20)         Invalid impressions
//  10 batch_detail_invalid_revenue         float(19,6)        Invalid Revenue
//  11 batch_detail_status_info             varchar(256)       Batch Line Status info
//  12 batch_detail_status_flag             varchar(1)         Batch Line Status V=Validated S=Suspended
//  13 batch_detail_raw                     varchar(512)       Batch Line Raw Data
//
$sqlaz   = "SELECT COUNT(*) AS total_count FROM Yeesshh_batch_detail ";
$sqlaz   = $sqlaz . "WHERE batch_detail_id ='$process_id'"; 
$resultz = mysqli_query( $connection, $sqlaz );
$dataresult = mysqli_fetch_assoc($resultz);
$detail_count = $dataresult['total_count'];
if($detail_count == 0) {
	$batch_code    = " 03 ";
	$batch_step    = '<font color="#FF0000">BATCH ERROR';
	$batch_message = '<font color="#FF0000">No Data Feed Received';
	if ( $runmode != 'Automatic' ) {
		echo "<tr>";
		echo "<td>$batch_code</td>";
		echo "<td>$batch_step</td>";
		echo "<td>$batch_message</td>";
		echo "</tr>";
	} //$runmode != 'Automatic'
	$txt = "# " . date( 'Y-m-d H:m:s' ) . "   No Data Feed Received" . PHP_EOL;
	fwrite( $log_open, $txt );
	$feed_message = 'No Data Feed Received';
	$txt          = "#         The Provider feed " . $provider_feed . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         produced no data " . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         Action to Take " . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         The batch and processing will be suspended" . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         review the batch details with the enquiry program " . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         and delete the batch if needed or re-start later" . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         The process will terminate with this error" . PHP_EOL;
	fwrite( $log_open, $txt );
	$master_error = 1;
	$txt          = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
	fwrite( $log_open, $txt );
	$batch_code    = " 03 ";
	$batch_step    = "Processing Batch  ";
	$batch_message = "PROCESS TERMINATING FATAL ERROR";
	if ( $runmode != 'Automatic' ) {
		echo "<tr>";
		echo "<td>$batch_code</td>";
		echo "<td>$batch_step</td>";
		echo "<td>$batch_message</td>";
		echo "</tr>";
	} //$runmode != 'Automatic'
	fclose( $log_open );
	//
	// send an error e-mail
	// 
	if ( $runmode == 'Automatic' ) {	
	$tmessage     = ' an error in the response from the provider ' . PHP_EOL;
	$tmessage     = $tmessage . PHP_EOL;
	$tmessage     = $tmessage . 'The details are as follows -:' . PHP_EOL;
	$tmessage     = $tmessage . PHP_EOL;
	if(isset($batch_header_provider_name) && $batch_header_provider_name != ""){
		$tmessage     = $tmessage . 'The Provider feed name ' . $batch_header_provider_name . PHP_EOL;
		$tmessage     = $tmessage . PHP_EOL;
	}
	$tmessage     = $tmessage . 'The Provider feed url ' . $provider_feed . PHP_EOL;
	$tmessage     = $tmessage . PHP_EOL;
	$tmessage     = $tmessage . 'ERROR the data response from the provider contained no data' . PHP_EOL;
	$e_mail   = error_mail( $tmessage,$log_file,$log_text, $batch_header_provider_name );
	}
//
//  update the Batch header 
//
$sqla   = "UPDATE Yeesshh_batch_header
				SET 
				batch_header_status_code = '3', 
				batch_header_status_info = 'No detail Lines in the Batch ' 
				WHERE batch_header_id = '$process_id';";
$result = $connection->query( $sqla );
}
//
// no errors so the process can continue
//
if ( $master_error == 0 ) {
$sqlaz   = "SELECT COUNT(*) AS total_count FROM Yeesshh_batch_detail ";
$sqlaz   = $sqlaz . "WHERE batch_detail_id ='$process_id' ";
$sqlaz   = $sqlaz . "AND   batch_detail_status_flag ='S' "; 
$resultz = mysqli_query( $connection, $sqlaz );
$dataresult = mysqli_fetch_assoc($resultz);
$detail_count = $dataresult['total_count'];
if($detail_count != 0) {
	$batch_code    = " 03 ";
	$batch_step    = '<font color="#FF0000">BATCH ERROR';
	$batch_message = '<font color="#FF0000">Some Batch Lines have errors';
	if ( $runmode != 'Automatic' ) {
		echo "<tr>";
		echo "<td>$batch_code</td>";
		echo "<td>$batch_step</td>";
		echo "<td>$batch_message</td>";
		echo "</tr>";
	} //$runmode != 'Automatic'
	$txt = "# " . date( 'Y-m-d H:m:s' ) . "   No Data Feed Received" . PHP_EOL;
	fwrite( $log_open, $txt );
	$feed_message = 'No Data Feed Received';
	$txt          = "#         The Provider feed " . $provider_feed . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         produced no data " . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         Action to Take " . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         The batch and processing will be suspended" . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         review the batch details with the enquiry program " . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         and delete the batch if needed or re-start later" . PHP_EOL;
	fwrite( $log_open, $txt );
	$txt = "#         The process will terminate with this error" . PHP_EOL;
	fwrite( $log_open, $txt );
	$master_error = 1;
	$txt          = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
	fwrite( $log_open, $txt );
	$batch_code    = " 03 ";
	$batch_step    = "Processing Batch  ";
	$batch_message = "PROCESS TERMINATING FATAL ERROR";
	if ( $runmode != 'Automatic' ) {
		echo "<tr>";
		echo "<td>$batch_code</td>";
		echo "<td>$batch_step</td>";
		echo "<td>$batch_message</td>";
		echo "</tr>";
	} //$runmode != 'Automatic'
	fclose( $log_open );
		if ( $runmode == 'Automatic' ) {
	//
	// send an error e-mail
	// 
	$tmessage     = ' an error in the response from the provider ' . PHP_EOL;
	$tmessage     = $tmessage . PHP_EOL;
	$tmessage     = $tmessage . 'The details are as follows -:' . PHP_EOL;
	$tmessage     = $tmessage . PHP_EOL;
	$tmessage     = $tmessage . 'The Provider feed ' . $provider_feed . PHP_EOL;
	$tmessage     = $tmessage . PHP_EOL;
	$tmessage     = $tmessage . 'ERROR the data response from the provider contained errors in some of the lines ' . PHP_EOL;
	$e_mail   = error_mail( $tmessage,$log_file,$log_text, $batch_header_provider_name );
		}
//
//  update the Batch header 
//
$sqla   = "UPDATE Yeesshh_batch_header
				SET 
				batch_header_status_code = '3', 
				batch_header_status_info = 'Errors in Batch Lines ' 
				WHERE batch_header_id = '$process_id';";
$result = $connection->query( $sqla );
}
}
//?>