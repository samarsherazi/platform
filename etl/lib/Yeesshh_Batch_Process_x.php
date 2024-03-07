<?php
// ******************************************************************
// PHP script Yeesshh_Batch_Process_3.php
// This script is part of the Batch Run Process
// It is for Process code 3 process the csv file for batch details
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
   require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
//  common variables in the batch processing modules 
//
//  these 4 are paramters to the process 
//
// $provider_remote_feed_id      driving code for the process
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
    $sqla = $sqla . " WHERE provider_remote_feed_id = '$provider_remote_feed_id' ";
    $result = mysqli_query( $connection, $sqla );
    if ( $result->num_rows > 0 )
    {
    while ( $row = $result->fetch_assoc() )
      {
      $provider_control_id                          = $row[ 'provider_control_id' ];
      $provider_remote_feed_id                      = $row[ 'provider_remote_feed_id' ];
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
      $provider_control_status                      = $row[ 'provider_control_status' ];
      $provider_control_message                     = $row[ 'provider_control_message' ];
      }
    }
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
//
// now check if the file has more than one line indicating it has data and not a heading
// which could be an error message such as no report
//
        $no_of_lines  = count( file( $batch_file ) );
//
// process no data or just a header which is an error report
//
        if ( $no_of_lines >= 2 ) {
            $batch_code    = " 02 ";
            $batch_step    = "Data Feed Response ";
            $batch_message = "Data Feed Received ";
            if ( $runmode != 'Automatic' ) {
                        echo "<tr>";
                        echo "<td>$batch_code</td>";
                        echo "<td>$batch_step</td>";
                        echo "<td>$batch_message</td>";
                        echo "</tr>";
            } 
            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Batch Data Feed Received". PHP_EOL;
            fwrite( $log_open, $txt );
            $feed_message = 'Data Feed Received'; 
            }
        if ( $no_of_lines <= 1 ) {
                    $batch_code    = " 02 ";
                    $batch_step    = '<font color="#FF0000">BATCH ERROR';
                    $batch_message = '<font color="#FF0000">No Data Feed Received';
                    if ( $runmode != 'Automatic' ) {
                        echo "<tr>";
                        echo "<td>$batch_code</td>";
                        echo "<td>$batch_step</td>";
                        echo "<td>$batch_message</td>";
                        echo "</tr>";
                    }  
                    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   No Data Feed Received". PHP_EOL;
                    fwrite( $log_open, $txt ); 
                    $feed_message = 'No Data Feed Received';
                    //
                    // send an error e-mail
                    // 
                    $tmessage     = ' an error in the response from the provider ' . PHP_EOL;
                    $tmessage     = $tmessage . PHP_EOL;
                    $tmessage     = $tmessage . 'The details are as follows -:' . PHP_EOL;
                    $tmessage     = $tmessage . PHP_EOL;
                    $tmessage     = $tmessage . 'The Provider feed ' . $provider_feed . PHP_EOL;
                    $tmessage     = $tmessage . PHP_EOL;
                    $tmessage     = $tmessage . 'ERROR the data response from the provider contained no data' . PHP_EOL;
                    $e_mail       = error_mail( $tmessage );
                    $txt = "#         The Provider feed " . $provider_feed . PHP_EOL;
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
                    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $batch_code    = " 03 ";
                    $batch_step    = "Processing Mappings  ";
                    $batch_message = "PROCESS TERMINATING FATAL ERROR";
                    if ( $runmode != 'Automatic' ) {
                    echo "<tr>";
                    echo "<td>$batch_code</td>";
                    echo "<td>$batch_step</td>";
                    echo "<td>$batch_message</td>";
                    echo "</tr>";
                    } //$runmode != 'Automatic'
                    fclose( $log_open );              
                } 
//
//  update the Batch header 
//
                $sqla   = "UPDATE Yeesshh_batch_header
                SET 
                batch_header_status_code = '3', 
                batch_header_status_info = '$feed_message' 
                WHERE batch_header_id = '$$process_id';";
                $result = $connection->query( $sqla );
//
// no errors so the process can continue
//
  if($master_error == 0){
                    $batch_code    = " 03 ";
                    $batch_step    = "Data Feed Processing ";
                    $batch_message = "Create Batch Feed Data Lines ";
                    if ( $runmode != 'Automatic' ) {
                        echo "<tr>";
                        echo "<td>$batch_code</td>";
                        echo "<td>$batch_step</td>";
                        echo "<td>$batch_message</td>";
                        echo "</tr>";
                    }  
                    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Create Batch Feed Data Lines". PHP_EOL;
                    fwrite( $log_open, $txt );                     
                    $master_error = 1;
                }
 if($master_error == 0){
               
                    // 
                    // include the csv processing script if processing a csv file 
                    //
                    //
                    // process a raw CSV File into a batch detail file
                    //
                    if ( $provider_data == 'C' ) {
                        require_once __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Process_Csv_File.php";
                    } //$provider_data == 'C'
                    //
                    // start new conditional code only if we have a a feed data file to process
                    //
                    if ( $lineerrorsok == 'Y' ) {
                        $toleranceok = 'Y';
                        //                       require_once __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Process_Tolerance_Check.php";
                        if ( $toleranceok == 'Y' ) {
                            //
                            // The validation tests have all passed so we can now put the data into the master import table
                            //
                            //
                            // BATCH CODE 05 - Create Master Import Table Records
                            // Once a Batch has passed the validation and tolerance checks it is complete and the
                            // data can be transferred to the master import statistics table.
                            // The Batch header data has remained throughoutthe process so we just need to work in a loop around
                            // the batch detail records
                            //
                            $batch_code    = " 05 ";
                            $batch_step    = "Transfer Completed Batch to Master Table ";
                            $batch_message = "Initiate Process";
                            if ( $runmode != 'Automatic' ) {
                                echo "<tr>";
                                echo "<td>$batch_code</td>";
                                echo "<td>$batch_step</td>";
                                echo "<td>$batch_message</td>";
                                echo "</tr>";
                            }  
                            $batch_code    = " 05 ";
                            $batch_step    = "Transfer Completed Batch to Master Table ";
                            $batch_message = "Reading Batch Detail Lines";
                            if ( $runmode != 'Automatic' ) {
                                echo "<tr>";
                                echo "<td>$batch_code</td>";
                                echo "<td>$batch_step</td>";
                                echo "<td>$batch_message</td>";
                                echo "</tr>";
                            }  
                            $sqla = "SELECT * from Yeesshh_batch_detail";
                            $sqla = $sqla . " WHERE batch_detail_id = '$batch_header_id'";
                            $sqla = $sqla . " ORDER BY batch_detail_id, batch_detail_line";
                        } //$toleranceok == 'Y'
                        //
                        // execute the search
                        //
                        if ( mysqli_query( $connection, $sqla ) ) {
                        } //mysqli_query( $connection, $sqla )
                        else {
                            echo "Error MYSQL : " . mysqli_error( $connection );
                        }
                        $result = mysqli_query( $connection, $sqla );
                        if ( $result->num_rows > 0 ) {
                            while ( $row = $result->fetch_assoc() ) {
                                $batch_detail_id                  = $row[ 'batch_detail_id' ];
                                $batch_detail_subid               = $row[ 'batch_detail_subid' ];
                                $batch_detail_country             = $row[ 'batch_detail_country' ];
                                $batch_detail_gross_impressions   = $row[ 'batch_detail_gross_impressions' ];
                                $batch_detail_gross_revenue       = $row[ 'batch_detail_gross_revenue' ];
                                $batch_detail_net_impressions     = $row[ 'batch_detail_net_impressions' ];
                                $batch_detail_net_revenue         = $row[ 'batch_detail_net_revenue' ];
                                $batch_detail_invalid_impressions = $row[ 'batch_detail_invalid_impressions' ];
                                $batch_detail_invalid_revenue     = $row[ 'batch_detail_invalid_revenue' ];
                                $batch_detail_status_info         = $row[ 'batch_detail_status_info' ];
                                $batch_detail_status_flag         = $row[ 'batch_detail_status_flag' ];
                                $batch_detail_raw                 = $row[ 'batch_detail_raw' ];
                                //
                                // create a record in the master stats table
                                //
                                $advertiser_id                    = $batch_header_provider_id;
                                $remotefeed_id                    = $batch_header_mapping_id;
                                $country                          = $batch_detail_country;
                                $remotefeed_subid                 = $batch_detail_subid;
                                $feed_date                        = $batch_header_feed_date;
                                $feed_datetime                    = $timestamper;
                                $hour_from                        = $batch_header_hour_from;
                                $hour_to                          = $batch_header_hour_to;
                                $gross_impressions                = $batch_detail_gross_impressions;
                                $gross_revenue                    = $batch_detail_gross_revenue;
                                $net_impressions                  = $batch_detail_net_impressions;
                                $net_revenue                      = $batch_detail_net_revenue;
                                $invalid_impressions              = $batch_detail_invalid_impressions;
                                $invalid_revenue                  = $batch_detail_invalid_revenue;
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
                                $resultm                          = $connection->query( $sqlam );
                            } //$row = $result->fetch_assoc()
                        } //$result->num_rows > 0
                        //
                        // the process is completed set the batch status to c for complete
                        //
                        $batch_code    = " 05 ";
                        $batch_step    = "Transfer Completed Batch to Master Table ";
                        $batch_message = "Transfer Finished";
                        if ( $runmode != 'Automatic' ) {
                            echo "<tr>";
                            echo "<td>$batch_code</td>";
                            echo "<td>$batch_step</td>";
                            echo "<td>$batch_message</td>";
                            echo "</tr>";
                        }  
                        $sqla = "UPDATE Yeesshh_batch_header
 SET 
batch_header_status_code = '5',
batch_header_status_flag = 'C',
batch_header_status_info = 'BATCH HAS COMPLETED SUCCESSFULLY' 
 WHERE batch_header_id = '$batch_header_id';";
                        if ( mysqli_query( $connection, $sqla ) ) {
                        } //mysqli_query( $connection, $sqla )
                        else {
                            echo "Error MYSQL : " . mysqli_error( $connection );
                        }
                        //$result = $connection->query($sqla);
                        $batch_code    = " 05 ";
                        $batch_step    = "BATCH COMPLETED";
                        $batch_message = "All processing of the batch data has completed";
                        if ( $runmode != 'Automatic' ) {
                            echo "<tr>";
                            echo "<td>$batch_code</td>";
                            echo "<td>$batch_step</td>";
                            echo "<td>$batch_message</td>";
                            echo "</tr>";
                        }  
                        //
                        // The Batch Run is complete regardless of errors or valid steps
                        //
                        // close off the conditional codes that drives the process
                        //
                        // close off where we have a batch file to validate against tolerences
                        // if($lineerrorsok == 'Y')
                    } //$lineerrorsok == 'Y'
                    //
                    // close off where we have a feed data file to process
                    // if($feedok == 'Y') 
                } //$feedok == 'Y'
                //
                // close off where we have a complete feed mapping
                // if($mappingok == 'Y') {
            } //$mappingok == 'Y'
            //
            // close off where we have a batch number
            // if($foundb == 'Y'){
    //
    // closing off final conditional code
    // this is at the start if running this not from the menu
    // if($batch_provider_id != '')
} //$batch_provider_id != ''
?>