<?php
// ******************************************************************
// PHP script Yeesshh_Batch_Process_6.php
// This script is part of the Batch Run Process
// It is for Process code 6 process the batch file to create the final
// imported feeds table. 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
set_time_limit(1200);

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
//  14  provider_control_01_CURLOP2T_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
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
$sqla   = "SELECT * from Yeesshh_provider_control ";
$sqla   = $sqla . " WHERE provider_remote_feed_id = '$provider_remote_feed_id' ";
$result = mysqli_query( $connection, $sqla );
if ( $result->num_rows > 0 ) {
    while ( $row = $result->fetch_assoc() ) {
        $provider_control_id                         = $row[ 'provider_control_id' ];
        $provider_remote_feed_id                     = $row[ 'provider_remote_feed_id' ];
        $provider_control_name                       = $row[ 'provider_control_name' ];
        $provider_control_master_id                  = $row[ 'provider_control_master_id' ];
        $provider_control_id_name                    = $row[ 'provider_control_id_name' ];
        $provider_control_feed                       = $row[ 'provider_control_feed' ];
        $provider_control_curl                       = $row[ 'provider_control_curl' ];
        $provider_control_data                       = $row[ 'provider_control_data' ];
        $provider_control_file                       = $row[ 'provider_control_file' ];
        $provider_control_header                     = $row[ 'provider_control_header' ];
        $provider_control_frequency                  = $row[ 'provider_control_frequency' ];
        $provider_control_01_CURLOPT_URL             = $row[ 'provider_control_01_CURLOPT_URL' ];
        $provider_control_01_CURLOPT_HTTPHEADER      = $row[ 'provider_control_01_CURLOPT_HTTPHEADER' ];
        $provider_control_01_CURLOPT_POSTFIELDS      = $row[ 'provider_control_01_CURLOPT_POSTFIELDS' ];
        $provider_control_01_CURLOPT_POSTFIELDS_Type = $row[ 'provider_control_01_CURLOPT_POSTFIELDS_Type' ];
        $provider_control_01_CURLOPT_RESULT_Type     = $row[ 'provider_control_01_CURLOPT_RESULT_Type' ];
        $provider_control_02_CURLOPT_URL             = $row[ 'provider_control_02_CURLOPT_URL' ];
        $provider_control_02_CURLOPT_HTTPHEADER      = $row[ 'provider_control_02_CURLOPT_HTTPHEADER' ];
        $provider_control_02_CURLOPT_POSTFIELDS      = $row[ 'provider_control_02_CURLOPT_POSTFIELDS' ];
        $provider_control_02_CURLOPT_POSTFIELDS_Type = $row[ 'provider_control_02_CURLOPT_POSTFIELDS_Type' ];
        $provider_control_02_CURLOPT_RESULT_Type     = $row[ 'provider_control_02_CURLOPT_RESULT_Type' ];
        $provider_control_03_CURLOPT_HTTPHEADER      = $row[ 'provider_control_03_CURLOPT_HTTPHEADER' ];
        $provider_control_03_CURLOPT_RESULT_Type     = $row[ 'provider_control_03_CURLOPT_RESULT_Type' ];
        $provider_control_status                     = $row[ 'provider_control_status' ];
        $provider_control_message                    = $row[ 'provider_control_message' ];
    } //$row = $result->fetch_assoc()
} //$result->num_rows > 0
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

//$process_id = 1211; //adding this hardcoded id
/* ---------------------------------------------------------*/
// steps to fix a bad date
// 1 - delete from remote_feed_imported_stats remotefeed_id + feed_date
// 2 - rerun this script, assinging the correct $process_id
// 3 - rerun stats consolidation script for this remotefeed + date
// 4 - rerun aggregation scripts
/* ---------------------------------------------------------*/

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
    } //$row = $resultx->fetch_assoc()
} //$resultx->num_rows > 0
//
// we are going to read around the batch detail lines and create the imprt feed stats data  
//
$batch_code    = " 06 ";
$batch_step    = "Batch Detail Processing  ";
$batch_message = "Creating Imported Feed Stats  ";
if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
} //$runmode != 'Automatic'
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Creating Imported Feed Stats" . PHP_EOL;
fwrite( $log_open, $txt );
$feed_message = 'Batch Header Totals Updated ';
//
//   Yeesshh_batch_detail
//  #  Name                                          Type               Comments
//  1  batch_detail_id                               bigint(20)         Batch Number
//  2  batch_detail_line                             bigint(20)         Batch Line Number
//  3  batch_detail_subid                            varchar(512)       Subid
//  4  batch_detail_country                          varchar(512)       Country
//  5  batch_detail_gross_impressions                bigint(20)         Gross Impressions
//  6  batch_detail_gross_revenue                    float(19,6)        Gross Revenue
//  7  batch_detail_net_impressions                  bigint(20)         Net Impressions
//  8  batch_detail_net_revenue                      float(19,6)        Net Revenue
//  9  batch_detail_invalid_impressions              bigint(20)         Invalid impressions
//  10 batch_detail_invalid_revenue                  float(19,6)        Invalid Revenue
//  11 batch_detail_status_info                      varchar(256)       Batch Line Status info
//  12 batch_detail_status_flag                      varchar(1)         Batch Line Status V=Validated S=Suspended
//  13 batch_detail_raw                              varchar(512)       Batch Line Raw Data
//
$sqlax        = "SELECT * from Yeesshh_batch_detail ";
$sqlax        = $sqlax . "WHERE batch_detail_id ='$process_id' ";
$resultx      = mysqli_query( $connection, $sqlax );
if ( $resultx->num_rows > 0 ) {
    //first deleting anything for this REMOTEFEED + DATE in order to avoid duplicates
    $sqlclean = " delete from remote_feed_imported_stats where remotefeed_id = '$batch_header_provider_id' AND feed_date = '$batch_header_feed_date' ";
    $resultm  = $connection->query( $sqlclean );

    while ( $row = $resultx->fetch_assoc() ) {
        $batch_detail_id                  = $row[ 'batch_detail_id' ];
        $batch_detail_line                = $row[ 'batch_detail_line' ];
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
        //  remote_feed_imported_stats
        //
        //  #  Name                                          Type               Comments
        //  1  id                                            bigint(20)         Record Id
        //  2  advertiser_id                                 smallint(6)        Advertiser Id
        //  3  remotefeed_id                                 smallint(6)        Remote Feed Id
        //  4  country                                       varchar(256)       Country
        //  5  remotefeed_subid                              varchar(256)       Remote Feed SubId
        //  6  feed_date                                     date               Date
        //  7  feed_datetime                                 datetime           Date and Time
        //  8  hour_from                                     smallint(6)        Hour From
        //  9  hour_to                                       smallint(6)        Hour To
        //  10 gross_impressions                             bigint(20)         Gross Impressions
        //  11 gross_revenue                                 float(19,6)        Gross Revenue
        //  12 net_impressions                               bigint(20)         Net Impressions
        //  13 net_revenue                                   float(19,6)        Net Revenue
        //  14 invalid_impressions                           bigint(20)         Invalid impressions
        //  15 invalid_revenue                               float(19,6)        Invalid Revenue
        //*****************************************************************************************************************	
        //
        //
        // create a record in the master stats table
        //
        $advertiser_id                    = $batch_header_provider_id;
        $remotefeed_id                    = $batch_header_mapping_id;
        $country                          = $batch_detail_country;
        $remotefeed_subid                 = $batch_detail_subid;
        $feed_date                        = $batch_header_feed_date;
        $feed_datetime                    = $batch_header_feed_date;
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
//
//  this bit is not working yet
//
$new_stuff = 'N';
if($new_stuff != 'Y'){
//
// update the summary total for the feedid 
//
//  remote_feed_summary_stats
//
//  #  Name                                          Type               Comments
//  1  summary_remotefeed_subid                      varchar(256)       Remote Feed SubId
//  2  summary_gross_impressions                     bigint(20)         Gross Impressions
//  3  summary_gross_revenue                         float(19,6)        Gross Revenue
//  4  summary_net_impressions                       bigint(20)         Net Impressions
//  5  summary_net_revenue                           float(19,6)        Net Revenue
//  6  summary_invalid_impressions                   bigint(20)         Invalid impressions
//  7  summary_invalid_revenue                       float(19,6)        Invalid Revenue
//  *********************************************************************************************************************	
//
	$sqlaf                            = "INSERT INTO remote_feed_summary_stats 
    ( 
    summary_remotefeed_subid, 
    summary_gross_impressions, 
    summary_gross_revenue, 
    summary_net_impressions,
    summary_net_revenue,
    summary_invalid_impressions,
    summary_invalid_revenue 
    ) 
    VALUES 
    ( 
    '$remotefeed_subid', 
    '$gross_impressions', 
    '$gross_revenue', 
    '$net_impressions',
    '$net_revenue',
    '$invalid_impressions',
    '$invalid_revenue' 
)
    ON DUPLICATE KEY UPDATE 
    summary_gross_impressions       = (summary_gross_impressions      + '$gross_impressions'), 
    summary_gross_revenue           = (summary_gross_revenue          + '$gross_revenue'),
    summary_net_impressions         = (summary_net_impressions        + '$net_impressions'),
    summary_net_revenue             = (summary_net_revenue            + '$net_revenue'),
    summary_invalid_impressions     = (summary_invalid_impressions    + '$invalid_impressions'),
    summary_invalid_revenue         = (summary_invalid_revenue        + '$invalid_revenue')	
;";
if (mysqli_query($connection, $sqlaf)) {
        $batch_header_id = mysqli_insert_id($connection);
} 
else 
{
    echo "Error MYSQL : " .$sqla." Failed ". mysqli_error( $connection );
}
//  update the Batch header 
//
   }
    }
}
$sqla          = "UPDATE Yeesshh_batch_header
                SET 
                batch_header_status_code = '6', 
                batch_header_status_info = 'Data exported to Imported Stats Files ' 
                WHERE batch_header_id = '$process_id';";
$result        = $connection->query( $sqla );
$batch_code    = " 06 ";
$batch_step    = "Batch Detail Processing  ";
$batch_message = "Data exported to Imported Stats Files ";
if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
} //$runmode != 'Automatic'
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Data exported to Imported Stats Files" . PHP_EOL;
fwrite( $log_open, $txt );
?>