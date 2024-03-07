<?php
// ******************************************************************
// PHP script Yeesshh_Batch_Process_5.php
// This script is part of the Batch Run Process
// It is for Process code 5 process the tolerance for the batch 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
   require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
// Function tolerance to evaluate a total with a counter to get the average value
// also it will provide a value for 50% less than the average and 50% above the average 
// after doing this it will take the third value and evaluate against the tolerance values and return 
// a value of  0 = passed , 1 = less than lower value and 2 = greater than upper value 
// the data is returned in an array with the following data 
// Key                       Value 
// New_Base 				 The new Base Value 
// New_Count				 The new Count Value 
// Average                   The Average Value 
// Lower                     The Lower Value
// Upper                     The Upper Value 
// Error                     The Error Value 
// New_Base , New_Count , Average, Lower and Upper are only set if Error = 0
	function tolerance_check($basetotal,$basecount,$basecheck,$override){
	$tolerance = array();
	$new_base = 0;
	$new_count = 0;
	$average = 0;
	$lower = 0;
	$upper = 0;
	$error = 0;
	if($override == 'N'){
	if($basetotal > 0){
	$average = $basetotal / $basecount;
	$lower = $average / 2 ;
	$upper = $average + $lower;
	if ($basecheck < $lower){
		$error = 1;
	}
	if ($basecheck > $upper){
		$error = 2;
	if ($error != 0 ){
	$new_base = 0;
	$new_count = 0;
	$average = 0;
	$lower = 0;
	$upper = 0;		
	}
	}	
	if ($error == 0 ){
		$new_base = $basetotal + $basecheck;
		$new_count = $basecount + 1;
		$average = $new_base / $new_count;
		$lower = $average / 2 ;;
		$upper = $average + $lower;
	}
	}
	if($basetotal == 0 and $basecount == 0){
		$new_base = $basetotal + $basecheck;
		$new_count = 1;
		$average = $new_base ;
		$lower = $average / 2 ;
		$upper = $average + $lower;
	}
	if($basetotal == 0 and $basecount != 0){
		$new_base = $basetotal + $basecheck;
		$new_count = $basecount + 1;
		$average = $new_base ;
		$lower = $average / 2 ;
		$upper = $average + $lower;
	}	
	
	}
	if($override == 'Y'){
	$new_base = $basetotal + $basecheck;
	$new_count = $basecount + 1;
	$average = $new_base / $new_count;
	$lower = $average / 2 ;;
	$upper = $average + $lower;
	
	}
	$tolerance ['NewBase']  = $new_base;
	$tolerance ['NewCount'] = $new_count;	
	$tolerance ['Average']  = $average;
	$tolerance ['Lower']    = $lower;
	$tolerance ['Upper']    = $upper;		
	$tolerance ['Error']    = $error;
	return $tolerance;
	}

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
//    Yeesshh_batch_header
//
//  # Name                                          Type                Comments
//  1 batch_header_id                               bigint(20)          Batch Number 
//  2 batch_header_type                             varchar(1)          Batch Type A=Automatic M=Manual 
//  3 batch_header_mapping_id                       smallint(6)         Provider Mapping Id 
//  4 batch_header_mapping_name                     varchar(512)        Provider Mapping Name 
//  5 batch_header_provider_id                      smallint(6)         Provider Id 
//  6 batch_header_provider_name                    varchar(512)        Provider Name 
//  7 batch_header_provider_feed                    varchar(512)        Provider Feed text 
//  8 batch_header_batch_time                       datetime            Batch Date and Time 
//  9 batch_header_feed_date                        date                Feed Date 
//  10 batch_header_hour_from                       smallint(6)         Feed Hour From 
//  11 batch_header_hour_to                         smallint(6)         Feed Hour To 
//  12 batch_header_status_code                     smallint(6)         Batch Status Code 
//  13 batch_header_status_info                     varchar(256)        Batch Message 
//  14 batch_header_status_flag                     varchar(1)          Batch Status C=Complete S=Suspended 
//  15 batch_header_line                            bigint(20)          Batch Total Lines 
//  16 batch_header_gross_impressions               bigint(20)          Gross Impressions 
//  17 batch_header_gross_revenue                   float(19 6)         Gross Revenue 
//  18 batch_header_net_impressions                 bigint(20)          Net Impressions 
//  19 batch_header_net_revenue                     float(19 6)         Net Revenue 
//  20 batch_header_invalid_impressions             bigint(20)          Invalid impressions 
//  21 batch_header_invalid_revenue                 float(19 6)         Invalid Revenue 
//  22 batch_header_override_tolerance              varchar(1)          Override Tolerance Check N=No Y=Yes 
//  *********************************************************************************************************************

    $sqlax   = "SELECT * from Yeesshh_batch_header ";
    $sqlax  = $sqlax . "WHERE batch_header_id ='$process_id' ";

 $resultx = mysqli_query( $connection, $sqlax );
if ( $resultx->num_rows > 0 )
{
while ( $row = $resultx->fetch_assoc() )
  {
       $batch_header_id                              = $row[ 'batch_header_id ' ];
       $batch_header_type                            = $row[ 'batch_header_type' ]; 
       $batch_header_mapping_id                      = $row[ 'batch_header_mapping_id' ];
       $batch_header_mapping_name                    = $row[ 'batch_header_mapping_name' ];
       $batch_header_provider_id                     = $row[ 'batch_header_provider_id' ];
       $batch_header_provider_name                   = $row[ 'batch_header_provider_name' ];
       $batch_header_provider_feed                   = $row[ 'batch_header_provider_feed' ];
       $batch_header_batch_time                      = $row[ 'batch_header_batch_time' ];
       $batch_header_feed_date                       = $row[ 'batch_header_feed_date' ]; 
       $batch_header_hour_from                       = $row[ 'batch_header_hour_from' ]; 
       $batch_header_hour_to                         = $row[ 'batch_header_hour_to' ]; 
       $batch_header_status_code                     = $row[ 'batch_header_status_code' ]; 
       $batch_header_status_info                     = $row[ 'batch_header_status_info' ];
       $batch_header_status_flag                     = $row[ 'batch_header_status_flag' ]; 
       $batch_header_line                            = $row[ 'batch_header_line' ];
       $batch_header_gross_impressions               = $row[ 'batch_header_gross_impressions' ];
       $batch_header_gross_revenue                   = $row[ 'batch_header_gross_revenue' ]; 
       $batch_header_net_impressions                 = $row[ 'batch_header_net_impressions' ];
       $batch_header_net_revenue                     = $row[ 'batch_header_net_revenue' ]; 
       $batch_header_invalid_impressions             = $row[ 'batch_header_invalid_impressions' ];
       $batch_header_invalid_revenue                 = $row[ 'batch_header_invalid_revenue' ];
       $batch_header_override_tolerance              = $row[ 'batch_header_override_tolerance' ]; 
  }
}
//
//  we have the batch header to check for the tolerances 
//
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Validate Batch Against Tolerances" . PHP_EOL;
$batch_code    = " 05 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Initiate Process";
if ( $runmode != 'Automatic' ) {
  echo "<tr>";
  echo "<td>$batch_code</td>";
  echo "<td>$batch_step</td>";
  echo "<td>$batch_message</td>";
  echo "</tr>";
} //$runmode != 'Automatic'
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Use Accumulated Batch Totals" . PHP_EOL;
$batch_code    = " 05 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Use Accumulated Batch Totals";
if ( $runmode != 'Automatic' ) {
  echo "<tr>";
  echo "<td>$batch_code</td>";
  echo "<td>$batch_step</td>";
  echo "<td>$batch_message</td>";
  echo "</tr>";
} //
//
// now we have the batch Totals we need to get the master provider record to check the tolerences
//
$tolerance_message             = '';
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Retrieve Existing Provider Tolerance Data" . PHP_EOL;
$batch_code    = " 05 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Retrieve Existing Provider Tolerance Data";
if ( $runmode != 'Automatic' ) {
  echo "<tr>";
  echo "<td>$batch_code</td>";
  echo "<td>$batch_step</td>";
  echo "<td>$batch_message</td>";
  echo "</tr>";
} 
//
// Read the Tolerance Table to get the current figures
// 
// Yeesshh_provider_master
//
// #  Name                             Type             Comments
// 1  master_remote_feed_id            smallint(6)      Remote Feed ID
// 2  master_sub_record                smallint(6)      Master Sub_record
// 3  master_sub_name                  varchar(512)     Master Sub_record name
// 4  master_provider_name             varchar(512)     Provider Name
// 5  master_batches                   bigint(20)       Total Number of Batches
// 6  master_total_line                bigint(20)       Total Batch Lines
// 7  master_total_gross_impressions   bigint(20)       Total Gross Impressions
// 8  master_total_gross_revenue       float(19 6)      Total Gross Revenue
// 9  master_total_net_impressions     bigint(20)       Total Net Impressions
// 10 master_total_net_revenue         float(19 6)      Total Net Revenue
// 11 master_total_invalid_impressions bigint(20)       Total Invalid impressions
// 12 master_total_invalid_revenue     float(19 6)      Total Invalid Revenue
// 13 master_daily_line                bigint(20)       Daily Batch Lines
// 14 master_daily_gross_impressions   bigint(20)       Daily Gross Impressions
// 15 master_daily_gross_revenue       float(19 6)      Daily Gross Revenue
// 16 master_daily_net_impressions     bigint(20)       Daily Net Impressions
// 17 master_daily_net_revenue         float(19 6)      Daily Net Revenue
// 18 master_daily_invalid_impressions bigint(20)       Daily Invalid impressions
// 19 master_daily_invalid_revenue     float(19 6)      Daily Invalid Revenue
// 20 master_lower_line                bigint(20)       Lower Batch Lines
// 21 master_lower_gross_impressions   bigint(20)       Lower Gross Impressions
// 22 master_lower_gross_revenue       float(19 6)      Lower Gross Revenue
// 23 master_lower_net_impressions     bigint(20)       Lower Net Impressions
// 24 master_lower_net_revenue         float(19 6)      Lower Net Revenue
// 25 master_lower_invalid_impressions bigint(20)       Lower Invalid impressions
// 26 master_lower_invalid_revenue     float(19 6)      Lower Invalid Revenue
// 27 master_upper_line                bigint(20)       Upper Batch Lines
// 28 master_upper_gross_impressions   bigint(20)       Upper Gross Impressions
// 29 master_upper_gross_revenue       float(19 6)      Upper Gross Revenue
// 30 master_upper_net_impressions     bigint(20)       Upper Net Impressions
// 31 master_upper_net_revenue         float(19 6)      Upper Net Revenue
// 32 master_upper_invalid_impressions bigint(20)       Upper Invalid impressions
// 33 master_upper_invalid_revenue     float(19 6)      Upper Invalid Revenue
// 34 master_status                    varchar(1)       Status A=Active S=Suspended
// 35 master_message                   varchar(256)     Tolerance Message
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$batch_header_provider_id' ";
$sqla   = $sqla . "AND master_sub_record = 0 ";
$sqla   = $sqla . "ORDER BY master_remote_feed_id";
//
// execute the search
//
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
  {
  while ( $row = $result->fetch_assoc() )
    {
$master_remote_feed_id            = $row[ 'master_remote_feed_id' ];
$master_sub_record                = $row[ 'master_sub_record' ];
$master_sub_name                  = $row[ 'master_sub_name' ];
$master_provider_name             = $row[ 'master_provider_name' ];
$master_batches                   = $row[ 'master_batches' ];
$master_total_line                = $row[ 'master_total_line' ];
$master_total_gross_impressions   = $row[ 'master_total_gross_impressions' ];
$master_total_gross_revenue       = $row[ 'master_total_gross_revenue' ];
$master_total_net_impressions     = $row[ 'master_total_net_impressions' ];
$master_total_net_revenue         = $row[ 'master_total_net_revenue' ];
$master_total_invalid_impressions = $row[ 'master_total_invalid_impressions' ];
$master_total_invalid_revenue     = $row[ 'master_total_invalid_revenue' ];
$master_daily_line                = $row[ 'master_daily_line' ];
$master_daily_gross_impressions   = $row[ 'master_daily_gross_impressions' ];
$master_daily_gross_revenue       = $row[ 'master_daily_gross_revenue' ];
$master_daily_net_impressions     = $row[ 'master_daily_net_impressions' ];
$master_daily_net_revenue         = $row[ 'master_daily_net_revenue' ];
$master_daily_invalid_impressions = $row[ 'master_daily_invalid_impressions' ];
$master_daily_invalid_revenue     = $row[ 'master_daily_invalid_revenue' ];
$master_lower_line                = $row[ 'master_lower_line' ];
$master_lower_gross_impressions   = $row[ 'master_lower_gross_impressions' ];
$master_lower_gross_revenue       = $row[ 'master_lower_gross_revenue' ];
$master_lower_net_impressions     = $row[ 'master_lower_net_impressions' ];
$master_lower_net_revenue         = $row[ 'master_lower_net_revenue' ];
$master_lower_invalid_impressions = $row[ 'master_lower_invalid_impressions' ];
$master_lower_invalid_revenue     = $row[ 'master_lower_invalid_revenue' ];
$master_upper_line                = $row[ 'master_upper_line' ];
$master_upper_gross_impressions   = $row[ 'master_upper_gross_impressions' ];
$master_upper_gross_revenue       = $row[ 'master_upper_gross_revenue' ];
$master_upper_net_impressions     = $row[ 'master_upper_net_impressions' ];
$master_upper_net_revenue         = $row[ 'master_upper_net_revenue' ];
$master_upper_invalid_impressions = $row[ 'master_upper_invalid_impressions' ];
$master_upper_invalid_revenue     = $row[ 'master_upper_invalid_revenue' ];
$master_status                    = $row[ 'master_status' ];
$master_message                   = $row[ 'master_message' ];
    } 
  }
  $new_master_batches              =  $master_batches; 
// working with each value in turn we check the 7 tolerances 
// 01 number of lines in the batch 
//
// batch_header_line                bigint(20)       Batch Total Lines 
// master_batches                   bigint(20)       Total Number of Batches
// master_total_line                bigint(20)       Total Batch Lines
// master_daily_line                bigint(20)       Daily Batch Lines
// master_lower_line                bigint(20)       Lower Batch Lines
// master_upper_line                bigint(20)       Upper Batch Lines
// 
$batch_header_override_tolerance = 'Y';
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Tolerance Checking Number of Batch Lines" . PHP_EOL;
$batch_code    = " 05 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Tolerance Checking Number of Batch Lines";
if ( $runmode != 'Automatic' ) {
  echo "<tr>";
  echo "<td>$batch_code</td>";
  echo "<td>$batch_step</td>";
  echo "<td>$batch_message</td>";
  echo "</tr>";
} 
    $tolerancedata = tolerance_check($master_total_line,$master_batches,$batch_header_line,$batch_header_override_tolerance);
// 
//  check for an error 
// 
    $toleranceerror = $tolerancedata['Error'];
// 
//  if no error unpack the new values 
//
    if ($toleranceerror == 0){
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "    Number of Batch Lines within Tolerance" . PHP_EOL;
    $batch_code    = " 05 ";
    $batch_step    = "Validate Batch Against Tolerances ";
    $batch_message = "Number of Batch Lines within Tolerance";
    if ( $runmode != 'Automatic' ) {
      echo "<tr>";
      echo "<td>$batch_code</td>";
      echo "<td>$batch_step</td>";
      echo "<td>$batch_message</td>";
      echo "</tr>";
    } 
    $master_total_line    =  $tolerancedata['NewBase'];
    $new_master_batches   =  $tolerancedata['NewCount'];
    $master_lower_line    =  $tolerancedata['Lower'];
    $master_upper_line    =  $tolerancedata['Upper'];
    }
    if ($toleranceerror != 0){
	   $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Number of Batch Lines failed Tolerance " . PHP_EOL;
		fwrite( $log_open, $txt );
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error - Number of Batch Lines failed Tolerance';
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error Code '.$toleranceerror;
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$txt = "#         The Number of Batch Lines failed Tolerance with error " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         ERROR CODE " .$toleranceerror. PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Action to Take " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 1 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 2 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Check the Batch Details and if correct " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Re-start the Batch with TOLERANCE OVERRIDE set to Y" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         The process will terminate with this error" . PHP_EOL;
		fwrite( $log_open, $txt );
		$master_error = 1;
	    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
	    fwrite( $log_open, $txt );
	    $batch_code    = " 05 ";
	    $batch_step    = "Validate Batch Against Tolerances ";
	    $batch_message = '<font color="#FF0000">PROCESS TERMINATING FATAL ERROR';
	    if ( $runmode != 'Automatic' ) {
		echo "<tr>";
		echo "<td>$batch_code</td>";
		echo "<td>$batch_step</td>";
		echo "<td>$batch_message</td>";
		echo "</tr>";
	    } //$runmode != 'Automatic'
	    fclose( $log_open );
		if ( $runmode == 'Automatic' ) {
		$tmessage = ' Error - Number of Batch Lines failed Tolerance' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'Error Code ' .$toleranceerror . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'ERROR Code 1  failed lower tolerance check ' . PHP_EOL;
	    $tmessage = $tmessage . 'ERROR Code 2  failed upper tolerance check ' . PHP_EOL;
		$e_mail   = error_mail( $tmessage,$log_file,$log_text );
		}

    }
    if($master_error == 0){
//
// 02 Gross number of impressions  
//
// batch_header_gross_impressions   bigint(20)       Gross Impressions 
// master_batches                   bigint(20)       Total Number of Batches
// master_total_gross_impressions   bigint(20)       Total Gross Impressions
// master_daily_gross_impressions   bigint(20)       Total Gross Impressions
// master_lower_gross_impressions   bigint(20)       Total Gross Impressions
// master_upper_gross_impressions   bigint(20)       Total Gross Impressions
// 
//  
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Tolerance Checking Gross Impressions" . PHP_EOL;
$batch_code    = " 05 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Tolerance Checking Gross Impressions";
if ( $runmode != 'Automatic' ) {
  echo "<tr>";
  echo "<td>$batch_code</td>";
  echo "<td>$batch_step</td>";
  echo "<td>$batch_message</td>";
  echo "</tr>";
} 
    $tolerancedata = tolerance_check($master_total_gross_impressions,$master_batches,$batch_header_gross_impressions,$batch_header_override_tolerance);
// 
//  check for an error 
// 
    $toleranceerror = $tolerancedata['Error'];
// 
//  if no error unpack the new values 
//
    if ($toleranceerror == 0){
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "    Gross Impressions within Tolerance" . PHP_EOL;
    $batch_code    = " 05 ";
    $batch_step    = "Validate Batch Against Tolerances ";
    $batch_message = "Gross Impressions within Tolerance";
    if ( $runmode != 'Automatic' ) {
      echo "<tr>";
      echo "<td>$batch_code</td>";
      echo "<td>$batch_step</td>";
      echo "<td>$batch_message</td>";
      echo "</tr>";
    } 
    $master_total_gross_impressions    =  $tolerancedata['NewBase'];
    $new_master_batches                =  $tolerancedata['NewCount'];
    $master_lower_gross_impressions    =  $tolerancedata['Lower'];
    $master_upper_gross_impressions    =  $tolerancedata['Upper'];
    }
    if ($toleranceerror != 0){
	   $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Gross Impressions failed Tolerance " . PHP_EOL;
		fwrite( $log_open, $txt );
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error - Gross Impressions failed Tolerance';
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error Code '.$toleranceerror;
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$txt = "#         Gross Impressions failed Tolerance with error " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         ERROR CODE " .$toleranceerror. PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Action to Take " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 1 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 2 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Check the Batch Details and if correct " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Re-start the Batch with TOLERANCE OVERRIDE set to Y" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         The process will terminate with this error" . PHP_EOL;
		fwrite( $log_open, $txt );
		$master_error = 1;
	    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
	    fwrite( $log_open, $txt );
	    $batch_code    = " 05 ";
	    $batch_step    = "Validate Batch Against Tolerances ";
	    $batch_message = '<font color="#FF0000">PROCESS TERMINATING FATAL ERROR';
	    if ( $runmode != 'Automatic' ) {
		echo "<tr>";
		echo "<td>$batch_code</td>";
		echo "<td>$batch_step</td>";
		echo "<td>$batch_message</td>";
		echo "</tr>";
	    } //$runmode != 'Automatic'
		  fclose( $log_open );
		if ( $runmode == 'Automatic' ) {
		$tmessage = ' Error - Gross Impressions failed Tolerance' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'Error Code ' .$toleranceerror . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'ERROR Code 1  failed lower tolerance check ' . PHP_EOL;
	    $tmessage = $tmessage . 'ERROR Code 2  failed upper tolerance check ' . PHP_EOL;
		$e_mail   = error_mail( $tmessage,$log_file,$log_text );
		}

    }
    }
    if($master_error == 0)
    {
      
//
// 03 Net number of impressions  
//
// batch_header_net_impressions   bigint(20)       Net Impressions 
// master_batches                 bigint(20)       Total Number of Batches
// master_total_net_impressions   bigint(20)       Total Net Impressions
// master_daily_net_impressions   bigint(20)       Total Net Impressions
// master_lower_net_impressions   bigint(20)       Total Net Impressions
// master_upper_net_impressions   bigint(20)       Total Net Impressions
// 
//  call the tolerance check using (master_total_net_impressions,master_batches,batch_header_net_impressions
// 
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Tolerance Checking Net Impressions" . PHP_EOL;
$batch_code    = " 05 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Tolerance Checking Net Impressions";
if ( $runmode != 'Automatic' ) {
  echo "<tr>";
  echo "<td>$batch_code</td>";
  echo "<td>$batch_step</td>";
  echo "<td>$batch_message</td>";
  echo "</tr>";
} 
 
    $tolerancedata = tolerance_check($master_total_net_impressions,$master_batches,$batch_header_net_impressions,$batch_header_override_tolerance,$batch_header_override_tolerance);
// 
//  check for an error 
// 
    $toleranceerror = $tolerancedata['Error'];
// 
//  if no error unpack the new values 
//
    if ($toleranceerror == 0){
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "    Net Impressions within Tolerance" . PHP_EOL;
    $batch_code    = " 05 ";
    $batch_step    = "Validate Batch Against Tolerances ";
    $batch_message = "Net Impressions within Tolerance";
    if ( $runmode != 'Automatic' ) {
      echo "<tr>";
      echo "<td>$batch_code</td>";
      echo "<td>$batch_step</td>";
      echo "<td>$batch_message</td>";
      echo "</tr>";
    } 
    $master_total_net_impressions    =  $tolerancedata['NewBase'];
    $new_master_batches              =  $tolerancedata['NewCount'];
    $master_lower_net_impressions    =  $tolerancedata['Lower'];
    $master_upper_net_impressions    =  $tolerancedata['Upper'];
    }
    if ($toleranceerror != 0){
	   $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Net Impressions failed Tolerance " . PHP_EOL;
		fwrite( $log_open, $txt );
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error - Net Impressions failed Tolerance';
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error Code '.$toleranceerror;
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$txt = "#         Net Impressions failed Tolerance with error " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         ERROR CODE " .$toleranceerror. PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Action to Take " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 1 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 2 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Check the Batch Details and if correct " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Re-start the Batch with TOLERANCE OVERRIDE set to Y" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         The process will terminate with this error" . PHP_EOL;
		fwrite( $log_open, $txt );
		$master_error = 1;
	    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
	    fwrite( $log_open, $txt );
	    $batch_code    = " 05 ";
	    $batch_step    = "Validate Batch Against Tolerances ";
	    $batch_message = '<font color="#FF0000">PROCESS TERMINATING FATAL ERROR';
	    if ( $runmode != 'Automatic' ) {
		echo "<tr>";
		echo "<td>$batch_code</td>";
		echo "<td>$batch_step</td>";
		echo "<td>$batch_message</td>";
		echo "</tr>";
	    } //$runmode != 'Automatic'
	    fclose( $log_open );
		if ( $runmode == 'Automatic' ) {
		$tmessage = ' Error - Net Impressions failed Tolerance' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'Error Code ' .$toleranceerror . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'ERROR Code 1  failed lower tolerance check ' . PHP_EOL;
	    $tmessage = $tmessage . 'ERROR Code 2  failed upper tolerance check ' . PHP_EOL;
		$e_mail   = error_mail( $tmessage,$log_file,$log_text );
		}
	  
    }
    }
    if($master_error == 0)
    {
//
// 04 Invalid number of impressions  
//
// batch_header_invalid_impressions   bigint(20)       Invalid Impressions 
// master_batches                     bigint(20)       Total Number of Batches
// master_total_invalid_impressions   bigint(20)       Total Invalid Impressions
// master_daily_invalid_impressions   bigint(20)       Total Invalid Impressions
// master_lower_invalid_impressions   bigint(20)       Total Invalid Impressions
// master_upper_invalid_impressions   bigint(20)       Total Invalid Impressions
// 
//  call the tolerance check using (master_total_invalid_impressions,master_batches,batch_header_invalid_impressions
//  
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Tolerance Checking Invalid Impressions" . PHP_EOL;
$batch_code    = " 05 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Tolerance Checking Invalid Impressions";
if ( $runmode != 'Automatic' ) {
  echo "<tr>";
  echo "<td>$batch_code</td>";
  echo "<td>$batch_step</td>";
  echo "<td>$batch_message</td>";
  echo "</tr>";
} 

  $tolerancedata = tolerance_check($master_total_invalid_impressions,$master_batches,$batch_header_invalid_impressions,$batch_header_override_tolerance);
// 
//  check for an error 
// 
  $toleranceerror = $tolerancedata['Error'];

// 
//  if no error unpack the new values 
//
  if ($toleranceerror == 0){
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "    Invalid Impressions within Tolerance" . PHP_EOL;
    $batch_code    = " 05 ";
    $batch_step    = "Validate Batch Against Tolerances ";
    $batch_message = "Invalid Impressions within Tolerance";
    if ( $runmode != 'Automatic' ) {
      echo "<tr>";
      echo "<td>$batch_code</td>";
      echo "<td>$batch_step</td>";
      echo "<td>$batch_message</td>";
      echo "</tr>";
    } 
  $master_total_invalid_impressions    =  $tolerancedata['NewBase'];
  $new_master_batches                  =  $tolerancedata['NewCount'];
  $master_lower_invalid_impressions    =  $tolerancedata['Lower'];
  $master_upper_invalid_impressions    =  $tolerancedata['Upper'];
  }
  if ($toleranceerror != 0){
	   $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Invalid Impressions failed Tolerance " . PHP_EOL;
		fwrite( $log_open, $txt );
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error - Invalid Impressions failed Tolerance';
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error Code '.$toleranceerror;
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$txt = "#         Invalid Impressions failed Tolerance with error " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         ERROR CODE " .$toleranceerror. PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Action to Take " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 1 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 2 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Check the Batch Details and if correct " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Re-start the Batch with TOLERANCE OVERRIDE set to Y" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         The process will terminate with this error" . PHP_EOL;
		fwrite( $log_open, $txt );
		$master_error = 1;
	    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
	    fwrite( $log_open, $txt );
	    $batch_code    = " 05 ";
	    $batch_step    = "Validate Batch Against Tolerances ";
	    $batch_message = '<font color="#FF0000">PROCESS TERMINATING FATAL ERROR';
	    if ( $runmode != 'Automatic' ) {
		echo "<tr>";
		echo "<td>$batch_code</td>";
		echo "<td>$batch_step</td>";
		echo "<td>$batch_message</td>";
		echo "</tr>";
	    } //$runmode != 'Automatic'
	    fclose( $log_open );
		if ( $runmode == 'Automatic' ) {
		$tmessage = ' Error - Invalid Impressions failed Tolerance' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'Error Code ' .$toleranceerror . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'ERROR Code 1  failed lower tolerance check ' . PHP_EOL;
	    $tmessage = $tmessage . 'ERROR Code 2  failed upper tolerance check ' . PHP_EOL;
		$e_mail   = error_mail( $tmessage,$log_file,$log_text );

		}
	  
    }
    }
    if($master_error == 0)
    { 
//
// 05 Gross number of revenue  
//
// batch_header_gross_revenue   bigint(20)       Gross revenue 
// master_batches               bigint(20)       Total Number of Batches
// master_total_gross_revenue   bigint(20)       Total Gross revenue
// master_daily_gross_revenue   bigint(20)       Total Gross revenue
// master_lower_gross_revenue   bigint(20)       Total Gross revenue
// master_upper_gross_revenue   bigint(20)       Total Gross revenue
// 
//  call the tolerance check using (master_total_gross_revenue,master_batches,batch_header_gross_revenue
//  
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Tolerance Checking Gross Revenue" . PHP_EOL;
$batch_code    = " 05 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Tolerance Checking Gross Revenue";
if ( $runmode != 'Automatic' ) {
  echo "<tr>";
  echo "<td>$batch_code</td>";
  echo "<td>$batch_step</td>";
  echo "<td>$batch_message</td>";
  echo "</tr>";
} 

    $tolerancedata = tolerance_check($master_total_gross_revenue,$master_batches,$batch_header_gross_revenue,$batch_header_override_tolerance);
// 
//  check for an error 
// 
    $toleranceerror = $tolerancedata['Error'];

// 
//  if no error unpack the new values 
//
    if ($toleranceerror == 0){
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "    Gross Revenue within Tolerance" . PHP_EOL;
    $batch_code    = " 05 ";
    $batch_step    = "Validate Batch Against Tolerances ";
    $batch_message = "Gross Revenue within Tolerance";
    if ( $runmode != 'Automatic' ) {
      echo "<tr>";
      echo "<td>$batch_code</td>";
      echo "<td>$batch_step</td>";
      echo "<td>$batch_message</td>";
      echo "</tr>";
    } 
    $master_total_gross_revenue    =  $tolerancedata['NewBase'];
    $new_master_batches            =  $tolerancedata['NewCount'];
    $master_lower_gross_revenue    =  $tolerancedata['Lower'];
    $master_upper_gross_revenue    =  $tolerancedata['Upper'];
    }
    if ($toleranceerror != 0){
	   $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Gross Revenue failed Tolerance " . PHP_EOL;
		fwrite( $log_open, $txt );
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error - Gross Revenue failed Tolerance';
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error Code '.$toleranceerror;
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$txt = "#         Gross Revenue failed Tolerance with error " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         ERROR CODE " .$toleranceerror. PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Action to Take " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 1 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 2 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Check the Batch Details and if correct " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Re-start the Batch with TOLERANCE OVERRIDE set to Y" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         The process will terminate with this error" . PHP_EOL;
		fwrite( $log_open, $txt );
		$master_error = 1;
	    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
	    fwrite( $log_open, $txt );
	    $batch_code    = " 05 ";
	    $batch_step    = "Validate Batch Against Tolerances ";
	    $batch_message = '<font color="#FF0000">PROCESS TERMINATING FATAL ERROR';
	    if ( $runmode != 'Automatic' ) {
		echo "<tr>";
		echo "<td>$batch_code</td>";
		echo "<td>$batch_step</td>";
		echo "<td>$batch_message</td>";
		echo "</tr>";
	    } //$runmode != 'Automatic'
	    fclose( $log_open );
		if ( $runmode == 'Automatic' ) {
		$tmessage = ' Error - Gross Revenue failed Tolerance' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'Error Code ' .$toleranceerror . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'ERROR Code 1  failed lower tolerance check ' . PHP_EOL;
	    $tmessage = $tmessage . 'ERROR Code 2  failed upper tolerance check ' . PHP_EOL;
		$e_mail   = error_mail( $tmessage,$log_file,$log_text );
		}
	  
    }
    }
    if($master_error == 0)
    {
//
// 06 Net number of revenue  
//
// batch_header_net_revenue   bigint(20)       Net revenue 
// master_batches             bigint(20)       Total Number of Batches
// master_total_net_revenue   bigint(20)       Total Net revenue
// master_daily_net_revenue   bigint(20)       Total Net revenue
// master_lower_net_revenue   bigint(20)       Total Net revenue
// master_upper_net_revenue   bigint(20)       Total Net revenue
// 
//  call the tolerance check using (master_total_net_revenue,master_batches,batch_header_net_revenue
// 
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Tolerance Checking Net Revenue" . PHP_EOL;
$batch_code    = " 05 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Tolerance Checking Net Revenue";
if ( $runmode != 'Automatic' ) {
  echo "<tr>";
  echo "<td>$batch_code</td>";
  echo "<td>$batch_step</td>";
  echo "<td>$batch_message</td>";
  echo "</tr>";
} 
    $tolerancedata = tolerance_check($master_total_net_revenue,$master_batches,$batch_header_net_revenue,$batch_header_override_tolerance);
// 
//  check for an error 
// 
    $toleranceerror = $tolerancedata['Error'];
// 
//  if no error unpack the new values 
//
    if ($toleranceerror == 0){
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "    Net Revenue within Tolerance" . PHP_EOL;
    $batch_code    = " 05 ";
    $batch_step    = "Validate Batch Against Tolerances ";
    $batch_message = "Net Revenue within Tolerance";
    if ( $runmode != 'Automatic' ) {
      echo "<tr>";
      echo "<td>$batch_code</td>";
      echo "<td>$batch_step</td>";
      echo "<td>$batch_message</td>";
      echo "</tr>";
    } 
    $master_total_net_revenue    =  $tolerancedata['NewBase'];
    $new_master_batches          =  $tolerancedata['NewCount'];
    $master_lower_net_revenue    =  $tolerancedata['Lower'];
    $master_upper_net_revenue    =  $tolerancedata['Upper'];
    }
    if ($toleranceerror != 0){
	   $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Net Revenue failed Tolerance " . PHP_EOL;
		fwrite( $log_open, $txt );
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error - Net Revenue failed Tolerance';
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$batch_code    = " 05 ";
		$batch_step    = "Validate Batch Against Tolerances ";
		$batch_message = '<font color="#FF0000">Error Code '.$toleranceerror;
		if ( $runmode != 'Automatic' ) {
			echo "<tr>";
			echo "<td>$batch_code</td>";
			echo "<td>$batch_step</td>";
			echo "<td>$batch_message</td>";
			echo "</tr>";
		} //$runmode != 'Automatic'
		$txt = "#         Net Revenue failed Tolerance with error " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         ERROR CODE " .$toleranceerror. PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Action to Take " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 1 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Error Code 2 Failed Lower Tolerance Check" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Check the Batch Details and if correct " . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         Re-start the Batch with TOLERANCE OVERRIDE set to Y" . PHP_EOL;
		fwrite( $log_open, $txt );
		$txt = "#         The process will terminate with this error" . PHP_EOL;
		fwrite( $log_open, $txt );
		$master_error = 1;
	    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
	    fwrite( $log_open, $txt );
	    $batch_code    = " 05 ";
	    $batch_step    = "Validate Batch Against Tolerances ";
	    $batch_message = '<font color="#FF0000">PROCESS TERMINATING FATAL ERROR';
	    if ( $runmode != 'Automatic' ) {
		echo "<tr>";
		echo "<td>$batch_code</td>";
		echo "<td>$batch_step</td>";
		echo "<td>$batch_message</td>";
		echo "</tr>";
	    } //$runmode != 'Automatic'
	fclose( $log_open );
		if ( $runmode == 'Automatic' ) {
		$tmessage = ' Error - Net Revenue failed Tolerance' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'Error Code ' .$toleranceerror . PHP_EOL;
		$tmessage = $tmessage . PHP_EOL;
		$tmessage = $tmessage . 'ERROR Code 1  failed lower tolerance check ' . PHP_EOL;
	    $tmessage = $tmessage . 'ERROR Code 2  failed upper tolerance check ' . PHP_EOL;
		$e_mail   = error_mail( $tmessage,$log_file,$log_text );

		}
	  
    }
    }
    if($master_error == 0)
    {

//
// 07 Invalid number of revenue  
//
// batch_header_invalid_revenue   bigint(20)       Invalid revenue 
// master_batches                 bigint(20)   Total Number of Batches
// master_total_invalid_revenue   bigint(20)       Total Invalid revenue
// master_daily_invalid_revenue   bigint(20)       Total Invalid revenue
// master_lower_invalid_revenue   bigint(20)       Total Invalid revenue
// master_upper_invalid_revenue   bigint(20)       Total Invalid revenue
// 
//  call the tolerance check using (master_total_invalid_revenue,master_batches,batch_header_invalid_revenue
// 
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Tolerance Checking Invalid Revenue" . PHP_EOL;
$batch_code    = " 05 ";
$batch_step    = "Validate Batch Against Tolerances ";
$batch_message = "Tolerance Checking Invalid Revenue";
if ( $runmode != 'Automatic' ) {
  echo "<tr>";
  echo "<td>$batch_code</td>";
  echo "<td>$batch_step</td>";
  echo "<td>$batch_message</td>";
  echo "</tr>";
} 
 
  $tolerancedata = tolerance_check($master_total_invalid_revenue,$master_batches,$batch_header_invalid_revenue,$batch_header_override_tolerance);
// 
//  check for an error 
// 
  $toleranceerror = $tolerancedata['Error'];

// 
//  if no error unpack the new values 
//
  if ($toleranceerror == 0){
  $txt = "# " . date( 'Y-m-d H:m:s' ) . "    Invalid Revenue within Tolerance" . PHP_EOL;
  $batch_code    = " 05 ";
  $batch_step    = "Validate Batch Against Tolerances ";
  $batch_message = "Invalid Revenue within Tolerance";
  if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
  } 
  $master_total_invalid_revenue    =  $tolerancedata['NewBase'];
  $new_master_batches              =  $tolerancedata['NewCount'];
  $master_lower_invalid_revenue    =  $tolerancedata['Lower'];
  $master_upper_invalid_revenue    =  $tolerancedata['Upper'];
  }
  if ($toleranceerror != 0){
     $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Invalid Revenue failed Tolerance " . PHP_EOL;
    fwrite( $log_open, $txt );
    $batch_code    = " 05 ";
    $batch_step    = "Validate Batch Against Tolerances ";
    $batch_message = '<font color="#FF0000">Error - Invalid Revenue failed Tolerance';
    if ( $runmode != 'Automatic' ) {
      echo "<tr>";
      echo "<td>$batch_code</td>";
      echo "<td>$batch_step</td>";
      echo "<td>$batch_message</td>";
      echo "</tr>";
    } //$runmode != 'Automatic'
    $batch_code    = " 05 ";
    $batch_step    = "Validate Batch Against Tolerances ";
    $batch_message = '<font color="#FF0000">Error Code '.$toleranceerror;
    if ( $runmode != 'Automatic' ) {
      echo "<tr>";
      echo "<td>$batch_code</td>";
      echo "<td>$batch_step</td>";
      echo "<td>$batch_message</td>";
      echo "</tr>";
    } //$runmode != 'Automatic'
    $txt = "#         Invalid Revenue failed Tolerance with error " . PHP_EOL;
    fwrite( $log_open, $txt );
    $txt = "#         ERROR CODE " .$toleranceerror. PHP_EOL;
    fwrite( $log_open, $txt );
    $txt = "#         Action to Take " . PHP_EOL;
    fwrite( $log_open, $txt );
    $txt = "#         Error Code 1 Failed Lower Tolerance Check" . PHP_EOL;
    fwrite( $log_open, $txt );
    $txt = "#         Error Code 2 Failed Lower Tolerance Check" . PHP_EOL;
    fwrite( $log_open, $txt );
    $txt = "#         Check the Batch Details and if correct " . PHP_EOL;
    fwrite( $log_open, $txt );
    $txt = "#         Re-start the Batch with TOLERANCE OVERRIDE set to Y" . PHP_EOL;
    fwrite( $log_open, $txt );
    $txt = "#         The process will terminate with this error" . PHP_EOL;
    fwrite( $log_open, $txt );
    $master_error = 1;
      $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
      fwrite( $log_open, $txt );
      $batch_code    = " 05 ";
      $batch_step    = "Validate Batch Against Tolerances ";
      $batch_message = '<font color="#FF0000">PROCESS TERMINATING FATAL ERROR';
      if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
      } //$runmode != 'Automatic'
    fclose( $log_open );
    if ( $runmode == 'Automatic' ) {
    $tmessage = ' Error - Invalid Revenue failed Tolerance' . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'Error Code ' .$toleranceerror . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'ERROR Code 1  failed lower tolerance check ' . PHP_EOL;
      $tmessage = $tmessage . 'ERROR Code 2  failed upper tolerance check ' . PHP_EOL;
    $e_mail   = error_mail( $tmessage,$log_file,$log_text );
    }
  
    }
    }
  // 
  // all seven data elements checked so if no errors we can update the table 
  //
  if($master_error == 0)  {
  $sqlap                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$new_master_batches',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue',
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue' ,
  master_daily_line                = '$batch_header_line' ,
  master_daily_gross_impressions   = '$batch_header_gross_impressions' ,
  master_daily_gross_revenue       = '$batch_header_gross_revenue' ,
  master_daily_net_impressions     = '$batch_header_net_impressions' ,
  master_daily_net_revenue         = '$batch_header_net_revenue' ,
  master_daily_invalid_impressions = '$batch_header_invalid_impressions' ,
  master_daily_invalid_revenue     = '$batch_header_invalid_revenue' ,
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
  WHERE master_remote_feed_id      = '$batch_header_provider_id' 
  AND master_sub_record = 0 ;";

  if (mysqli_query($connection, $sqlap)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error( $connection );
  }
  
//  $result               = $connection->query( $sqlap );  
  //
  // set the batch file now as it has passed all tolerence test
  //
  $batch_error_message = 'Batch Has Passed Tolerance Check';
  $sqla                = "UPDATE Yeesshh_batch_header
  SET 
  batch_header_status_code = '5', 
  batch_header_status_info = 'Batch Has Passed Tolerance Check' 
 WHERE batch_header_id = '$batch_header_id';";
  $result              = $connection->query( $sqla );

  //
  // set the batch file now as it has passed all tolerence test
  //
  $batch_error_message = 'Batch Has Passed Tolerance Check';
  $sqla                = "UPDATE Yeesshh_batch_header
 SET 
 batch_header_status_code = '5', 
 batch_header_status_info = '$tolerance_message' 
 WHERE batch_header_id = '$batch_header_id';";
  $result              = $connection->query( $sqla );
  $txt = "# " . date( 'Y-m-d H:m:s' ) . "    Batch Has Passed Tolerance Check" . PHP_EOL;
  $batch_code    = " 05 ";
  $batch_step    = "Validate Batch Against Tolerances ";
  $batch_message = "Batch Has Passed Tolerance Check";
  if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
  } 
  }
  
?>