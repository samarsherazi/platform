<?php
// ******************************************************************
// PHP script Yeesshh_Batch_Run_Process_1.php
// This script is part of the Batch Run Process
// It is for Process code 0 - Batch initiation Only 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 10-10-2019
// ******************************************************************
    require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    set_time_limit(600);
    
//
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
//  Control record   Yeesshh_provider_control
//
//  #   Name                                        Type                Comments	
//  1   provider_control_id                         smallint(6)         Provider Id	
//  2   provider_remote_feed_id                     int(2)              Remote Feed ID	
//  3   provider_control_name                       varchar(512)        Provider Mapping Name	
//  4   provider_control_master_id                  smallint(6)         Provider ID	
//  5   provider_control_id_name                    varchar(512)        Provider Name	
//  6   provider_control_feed                       int(2)              Number of Feed Mapping Codes Used	
//  7   provider_control_curl                       int(2)              Number of Curl Steps Needed	
//  8   provider_control_data                       varchar(1)          Provider Data C=Csv J=Json X=Xml	
//  9   provider_control_file                       int(2)              Number of File Mappings Used	
//  10  provider_control_header                     int(2)              Number of File Header Lines	
//  11  provider_control_frequency                  varchar(1)          Provider Frequency H=Hourly D=Daily	
//  12  provider_control_01_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  13  provider_control_01_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  14  provider_control_01_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  15  provider_control_01_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  16  provider_control_01_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  17  provider_control_02_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  18  provider_control_02_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  19  provider_control_02_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  20  provider_control_02_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  21  provider_control_02_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  22  provider_control_03_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  23  provider_control_03_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  24  provider_control_status                     varchar(1)          Provider Status A=Active S=Suspended	
//  25  provider_control_message                    varchar(256)        Provider Control Message		
//  *********************************************************************************************************************
// 
// firstly reget all the variables and fields from the control table and the batch header 
//
    $sqla = "SELECT * from Yeesshh_provider_control ";
    $sqla = $sqla . " WHERE provider_control_id = '$provider_control_id' ";
    $result = mysqli_query( $connection, $sqla );
    if ( $result->num_rows > 0 )
    {
    while ( $row = $result->fetch_assoc() )
      {
      $provider_control_id                          = $row[ 'provider_control_id' ];
      $provider_control_name                        = $row[ 'provider_control_name' ];
      $provider_control_master_id                   = $row[ 'provider_control_master_id' ];
      $provider_control_id_name         			      = $row[ 'provider_control_id_name' ];             	
      $provider_control_feed                        = $row[ 'provider_control_feed' ];
      $provider_control_curl                        = $row[ 'provider_control_curl' ];
      $provider_control_data                        = $row[ 'provider_control_data' ];
      $provider_control_file                        = $row[ 'provider_control_file' ];
      $provider_control_header                      = $row[ 'provider_control_header' ];
      $provider_control_frequency                   = $row[ 'provider_control_frequency' ];
      $provider_control_01_CURLOPT_URL              = $row[ 'provider_control_01_CURLOPT_URL' ];	       	
      $provider_control_01_CURLOPT_HTTPHEADER       = $row[ 'provider_control_01_CURLOPT_HTTPHEADER' ];		
      $provider_control_01_CURLOPT_POSTFIELDS       = $row[ 'provider_control_01_CURLOPT_POSTFIELDS' ];	
      $provider_control_01_CURLOPT_POSTFIELDS_Type  = $row[ 'provider_control_01_CURLOPT_POSTFIELDS_Type' ];	
      $provider_control_01_CURLOPT_RESULT_Type      = $row[ 'provider_control_01_CURLOPT_RESULT_Type' ];		
      $provider_control_02_CURLOPT_URL              = $row[ 'provider_control_02_CURLOPT_URL' ];	        	
      $provider_control_02_CURLOPT_HTTPHEADER       = $row[ 'provider_control_02_CURLOPT_HTTPHEADER' ];		
      $provider_control_02_CURLOPT_POSTFIELDS       = $row[ 'provider_control_02_CURLOPT_POSTFIELDS' ];
      $provider_control_02_CURLOPT_POSTFIELDS_Type  = $row[ 'provider_control_02_CURLOPT_POSTFIELDS_Type' ];	
      $provider_control_02_CURLOPT_RESULT_Type      = $row[ 'provider_control_02_CURLOPT_RESULT_Type' ];		
      $provider_control_03_CURLOPT_HTTPHEADER       = $row[ 'provider_control_03_CURLOPT_HTTPHEADER' ];	
      $provider_control_03_CURLOPT_RESULT_Type      = $row[ 'provider_control_03_CURLOPT_RESULT_Type' ];
      $provider_control_03_CURLOPT_RESULT_Json      = $row[ 'provider_control_03_CURLOPT_RESULT_Json' ];
      $provider_control_status                      = $row[ 'provider_control_status' ];
      $provider_control_message                     = $row[ 'provider_control_message' ];
      }
    }

    $batch_code    = " 00 ";
    $batch_step    = "Initiate The Batch Header ";
    $batch_message = "Start Of the Batch ";
    if ( $runmode != 'Automatic' ) {
        echo "<tr>";
        echo '<td width="5%">'.$batch_code.'</td>';
        echo '<td width="15%">'.$batch_step.'</td>';
        echo '<td width="80%">'.$batch_message.'</td>';
        echo "</tr>";
    }    
    $batch_code         = " 00 ";
    $batch_step         = "Creating Batch for ";
    $batch_message      = 'New Batch for [' . $provider_control_name. '] Remote Feed ID [' . $provider_control_id . ']';
    if ( $runmode != 'Automatic' ) {
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td>$batch_step</td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
    }     
//
// create a timestamp for the batch
//
        $timestamper = date( "Y-m-d h:m:s" );
        $batch_date  = date( "Y-m-d" );
if($runmode == 'Automatic'){
    $batch_header_type = 'A';
}
if($runmode == 'Manual'){
    $batch_header_type = 'M';
}
//
// create the batch header and get the batch number 
//
        $sqla        = "INSERT INTO Yeesshh_batch_header 
 ( 
 batch_header_id,
 batch_header_type, 
 batch_header_mapping_id,
 batch_header_mapping_name, 
 batch_header_provider_id, 
 batch_header_provider_name, 
 batch_header_provider_feed, 
 batch_header_batch_time,
 batch_header_feed_date,
 batch_header_hour_from, 
 batch_header_hour_to, 
 batch_header_status_code, 
 batch_header_status_info, 
 batch_header_status_flag,
 batch_header_line, 
 batch_header_gross_impressions,
 batch_header_gross_revenue, 
 batch_header_net_impressions, 
 batch_header_net_revenue, 
 batch_header_invalid_impressions, 
 batch_header_invalid_revenue,
 batch_header_override_tolerance 
 ) VALUES ( 
 " . "NULL, 
 '$batch_header_type',
 '$provider_control_id',
 '$provider_control_name',
 '$provider_control_master_id', 
 '$provider_control_id_name', 
 '', 
 '$timestamper',
 '$batch_date',
 '0',
 '0', 
 '01', 
 'Batch Header Initiated', 
 'S',
 '0', 
 '0',
 '0',
 '0',
 '0',
 '0',
 '0',
 '$tolerance '
);";
if (mysqli_query($connection, $sqla)) {
        $batch_header_id = mysqli_insert_id($connection);
} 
else 
{
    echo "Error MYSQL : " .$sqla." Failed ". mysqli_error( $connection );
}
 //
// create the folder and file name for the log file
//
    $log_file = $process_folder . DIRECTORY_SEPARATOR;
    $log_file = $log_file . $process_file_name.'_';
    $log_file = $log_file . $batch_header_id;
    $log_file = $log_file . '_log.txt';
//
// we can open the log file
//
    $log_open  = fopen( $log_file, 'w+' ); 
//
        $txt = "############################################################################" . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Yeesshh - ETL Processing Log". PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "############################################################################" . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Run type is     ".$log_header . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Log created     " . date( 'Y-m-d H:m:s' ) . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Process ID      " .$batch_header_id . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Process Name    "   .$provider_control_name . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Process Mode    "   .$runmode . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Remote Feed Id  " .$provider_control_id . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Provider Name   " .$provider_control_id_name . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "############################################################################" . PHP_EOL;
        fwrite($log_open, $txt ); 
        $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Batch Header " .$batch_header_id ."  Created". PHP_EOL;
        fwrite( $log_open, $txt );
              $batch_code                       = " 00 ";
                $batch_step                       = "Batch Number Issued ";
                $batch_message                    = 'You have Batch Number [' . $batch_header_id . ']';
                if ( $runmode != 'Automatic' ) {
                    echo "<tr>";
                    echo "<td>$batch_code</td>";
                    echo "<td>$batch_step</td>";
                    echo "<td>$batch_message</td>";
                    echo "</tr>";
                } 
?>
