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
set_time_limit(300);
//
// function to get rid of unwanted characters from a csv field  
//	
//  parameter $pfld the string to check 
//	paramater $pary the array to check
//  
//  return value $pclean is the text that has been checked 
//
//  if not a substitution then the original value 
function clean_txt_csv($pfld)
{
$unwanted_array = array(    
'Š'=>'S', 
'š'=>'s', 
'Ž'=>'Z', 
'ž'=>'z', 
'À'=>'A', 
'Á'=>'A', 
'Â'=>'A', 
'Ã'=>'A', 
'Ä'=>'A', 
'Å'=>'A', 
'Æ'=>'A', 
'Ç'=>'C', 
'È'=>'E', 
'É'=>'E',
'Ê'=>'E', 
'Ë'=>'E', 
'Ì'=>'I', 
'Í'=>'I', 
'Î'=>'I', 
'Ï'=>'I', 
'Ñ'=>'N', 
'Ò'=>'O', 
'Ó'=>'O', 
'Ô'=>'O', 
'Õ'=>'O', 
'Ö'=>'O', 
'Ø'=>'O', 
'Ù'=>'U',
'Ú'=>'U', 
'Û'=>'U', 
'Ü'=>'U', 
'Ý'=>'Y', 
'Þ'=>'B', 
'ß'=>'Ss', 
'à'=>'a', 
'á'=>'a', 
'â'=>'a', 
'ã'=>'a', 
'ä'=>'a', 
'å'=>'a', 
'æ'=>'a', 
'ç'=>'c',
'è'=>'e', 
'é'=>'e', 
'ê'=>'e', 
'ë'=>'e', 
'ì'=>'i', 
'í'=>'i', 
'î'=>'i',
'ï'=>'i', 
'ð'=>'o', 
'ñ'=>'n', 
'ò'=>'o', 
'ó'=>'o', 
'ô'=>'o', 
'õ'=>'o',
'ö'=>'o', 
'ø'=>'o', 
'ù'=>'u', 
'ú'=>'u', 
'û'=>'u', 
'ý'=>'y', 
'þ'=>'b', 
'ÿ'=>'y',
'!'=>'', 
"'"=>'', 
'"'=>'');
$pclean = strtr( $pfld, $unwanted_array );
	return $pclean;
}
function clean_txt_csv($pfld)
{
$unwanted_array = array(    
'Š'=>'S', 
'š'=>'s', 
'Ž'=>'Z', 
'ž'=>'z', 
'À'=>'A', 
'Á'=>'A', 
'Â'=>'A', 
'Ã'=>'A', 
'Ä'=>'A', 
'Å'=>'A', 
'Æ'=>'A', 
'Ç'=>'C', 
'È'=>'E', 
'É'=>'E',
'Ê'=>'E', 
'Ë'=>'E', 
'Ì'=>'I', 
'Í'=>'I', 
'Î'=>'I', 
'Ï'=>'I', 
'Ñ'=>'N', 
'Ò'=>'O', 
'Ó'=>'O', 
'Ô'=>'O', 
'Õ'=>'O', 
'Ö'=>'O', 
'Ø'=>'O', 
'Ù'=>'U',
'Ú'=>'U', 
'Û'=>'U', 
'Ü'=>'U', 
'Ý'=>'Y', 
'Þ'=>'B', 
'ß'=>'Ss', 
'à'=>'a', 
'á'=>'a', 
'â'=>'a', 
'ã'=>'a', 
'ä'=>'a', 
'å'=>'a', 
'æ'=>'a', 
'ç'=>'c',
'è'=>'e', 
'é'=>'e', 
'ê'=>'e', 
'ë'=>'e', 
'ì'=>'i', 
'í'=>'i', 
'î'=>'i',
'ï'=>'i', 
'ð'=>'o', 
'ñ'=>'n', 
'ò'=>'o', 
'ó'=>'o', 
'ô'=>'o', 
'õ'=>'o',
'ö'=>'o', 
'ø'=>'o', 
'ù'=>'u', 
'ú'=>'u', 
'û'=>'u', 
'ý'=>'y', 
'þ'=>'b', 
'ÿ'=>'y',
'!'=>'', 
"'"=>'', 
'"'=>'');
$pclean = strtr( $pfld, $unwanted_array );
    return $pclean;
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
// now check if the file has more than one line indicating it has data and not a heading
// which could be an error message such as no report
//
$no_of_lines = count( file( $batch_file ) );
//
// process no data or just a header which is an error report
//
if ( $no_of_lines >= 2 ) {
    $batch_code    = " 03 ";
    $batch_step    = "Data Feed Response ";
    $batch_message = "Data Feed Received ";
    if ( $runmode != 'Automatic' ) {
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td>$batch_step</td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
    } //$runmode != 'Automatic'
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Batch Data Feed Received" . PHP_EOL;
    fwrite( $log_open, $txt );
    $feed_message = 'Data Feed Received';
} //$no_of_lines >= 2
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
    } //$runmode != 'Automatic'
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   No Data Feed Received" . PHP_EOL;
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
} //$no_of_lines <= 1
//
//  update the Batch header 
//
$sqla   = "UPDATE Yeesshh_batch_header
                SET 
                batch_header_status_code = '3', 
                batch_header_status_info = '$feed_message' 
                WHERE batch_header_id = '$process_id';";
$result = $connection->query( $sqla );
//
// no errors so the process can continue
//
if ( $master_error == 0 ) {
    $batch_code    = " 03 ";
    $batch_step    = "Data Feed Processing ";
    $batch_message = "Create Batch Feed Data Lines ";
    if ( $runmode != 'Automatic' ) {
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td>$batch_step</td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
    } //$runmode != 'Automatic'
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Create Batch Feed Data Lines" . PHP_EOL;
    fwrite( $log_open, $txt );
} //$master_error == 0
// 
// no error - continue 
if ( $master_error == 0 ) {
    $batch_code    = " 03 ";
    $batch_step    = "Data Feed Processing ";
    $batch_message = "Processing a CSV File ";
    if ( $runmode != 'Automatic' ) {
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td>$batch_step</td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
    } //$runmode != 'Automatic'
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Processing a CSV File " . PHP_EOL;
    fwrite( $log_open, $txt );
    //
    // initialise batch line counter
    //
    $batch_line_counter = 1;
    $batch_raw_counter  = 1;
    //
    // Open the CSV file to read
    //
    if ( ( $filecsv = fopen( $batch_file, "r" ) ) !== FALSE ) {
        //
        // Process each record found in the CSV file
        //
        while ( ( $CsvData = fgetcsv( $filecsv, 1000, "," ) ) !== FALSE ) {
            // 
            // Count the number of delimited fields in CSV in this file it should be the same as 
            // the value in the mapping record field $provider_csv_fields
            //
            $FieldCount = count( $CsvData );
            //
            // create a string of the raw data for reference purposes 
            //
            $csvRaw     = join( " ", $CsvData );
            $csvRaw     = clean_txt($csvRaw);
            // 
            // edit the raw data to remove unwanted characters and 
            //
            // create an array to hold the csv values extracted  
            //
            $csvarray   = array( );
            //
            // Check the field counts to ensure that they match  
            //
            if ( $FieldCount != $provider_control_file ) {
                //
                // we do not match data expected with data required 
                // maybe it is some form of error message from the provider
                // or the mapping code [2] is not correct 
                //
                $batch_code    = " 03 ";
                $batch_step    = '<font color="#FF0000">BATCH ERROR';
                $batch_message = '<font color="#FF0000">CSV field count does not match';
                if ( $runmode != 'Automatic' ) {
                    echo "<tr>";
                    echo "<td>$batch_code</td>";
                    echo "<td>$batch_step</td>";
                    echo "<td>$batch_message</td>";
                    echo "</tr>";
                } //$runmode != 'Automatic'
                $txt = "# " . date( 'Y-m-d H:m:s' ) . "   CSV field count does not match" . PHP_EOL;
                fwrite( $log_open, $txt );
                $feed_message = 'No Data Feed Received';
                //
                // send an error e-mail
                // 
                $tmessage     = ' CSV field count does not match ' . PHP_EOL;
                $tmessage     = $tmessage . PHP_EOL;
                $tmessage     = $tmessage . 'The details are as follows -:' . PHP_EOL;
                $tmessage     = $tmessage . PHP_EOL;
                $tmessage     = $tmessage . 'The csv line has  ' . $FieldCount . "fields" . PHP_EOL;
                $tmessage     = $tmessage . PHP_EOL;
                $tmessage     = $tmessage . 'The control record expects  ' . $provider_control_file . "fields" . PHP_EOL;
                $e_mail       = error_mail( $tmessage );
                $txt          = "#         Error in unpacking a line from the CSV File" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         The csv line has  " . $FieldCount . "fields" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         The control record expects  " . $provider_control_file . "fields" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Action to Take " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         The batch and processing will be suspended" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         review the contents of the CSV File " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         and delete the batch if needed or re-start later" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         also check the [02] File Mappings and numbers " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         on the control record for the feed " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         The process will terminate with this error" . PHP_EOL;
                fwrite( $log_open, $txt );
                $master_error = 1;
                $txt          = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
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
                break;
            } //$FieldCount != $provider_control_file
            //
            // if number of fields is the same we need to check if we have passed the expected 
            // number of CSV header reaords normally this would be 1 header record 
            //
            if ( $batch_raw_counter > $provider_control_header ) {
                // 
                // store the values in the CSV array
                //        
                $csv_count = 1;
                //
                // loop to extract csv fields
                //
                while ( $csv_count <= $provider_control_file ) {
                    $csvnum      = $csv_count - 1;
                    //
                    //  process each csv field
                    //
                    $csvtext = $CsvData[ $csvnum ];
                    $csvtext     = clean_txt($csvtext);
                    $csvarray[ ] = $csvtext;
                    $csv_count++;
                    //
                    //  end of loading csv file to an array 
                    //
                } //$csv_count <= $provider_control_file
                //
                // we have an array of csv values to process 
                // now we can run the special program for a provider on the extracted csv fields 
                //
                $php_file = 'Yeesshh_Special_Csv_Processing_';
                $php_file = $php_file . $provider_remote_feed_id;
                $php_file = $php_file . '.';
                $php_file = $php_file . "php";
                require __DIR__ . DIRECTORY_SEPARATOR . $php_file;
                //
                // special editing complete 
                //
                //
                // the aim is to create from the csv array data a batch detail record as follows 
                //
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
                // set up the base values for the line this is the minimum that a batch line can be
                // we can also set some of the values for the status and batch number , batch line etc 
                //
                $wrk_batch_detail_id                  = $process_id;
                $wrk_batch_detail_line                = $batch_line_counter;
                $wrk_batch_detail_subid               = '';
                $wrk_batch_detail_country             = '';
                $wrk_batch_detail_gross_impressions   = 0;
                $wrk_batch_detail_gross_revenue       = 0;
                $wrk_batch_detail_net_impressions     = 0;
                $wrk_batch_detail_net_revenue         = 0;
                $wrk_batch_detail_invalid_impressions = 0;
                $wrk_batch_detail_invalid_revenue     = 0;
                $wrk_batch_detail_status_info         = 'Line is Validated ';
                $wrk_batch_detail_status_flag         = 'V';
                $wrk_batch_detail_raw                 = $csvRaw;
                //
                // now to unpack the array of csv data and match if needed with the batch line by checking the 02 file mapping records 
                //
                //      set a loop counter for the array 
                // 
                $items_in_array                       = count( $csvarray );
                $csv_count                            = 1;
                while ( $csv_count <= $items_in_array ) {
                    $csvnum   = $csv_count - 1;
                    //
                    //  get the csv field
                    //
                    //          
                    $csv_item = $csvarray[ $csvnum ];
                    //
                    //  get the mapping [02] record for the provider into an array  
                    // so we only read this once for the whole csv file
                    //
                    $sqlg     = "SELECT * from Yeesshh_provider_mapping ";
                    $sqlg     = $sqlg . "WHERE provider_master_id         = '$provider_control_id' ";
                    $sqlg     = $sqlg . "AND   provider_mapping_category  = '02' ";
                    $sqlg     = $sqlg . "AND   provider_mapping_line      = '$csv_count' ";
                    $resultg  = mysqli_query( $connection, $sqlg );
                    //
                    // If data has been found
                    //
                    if ( $resultg->num_rows > 0 ) {
                        while ( $rowg = $resultg->fetch_assoc() ) {
                            $provider_control_id       = $rowg[ 'provider_master_id' ];
                            $provider_mapping_category = $rowg[ 'provider_mapping_category' ];
                            $provider_mapping_line     = $rowg[ 'provider_mapping_line' ];
                            $provider_mapping_name     = $rowg[ 'provider_mapping_name' ];
                            $provider_mapping_code     = $rowg[ 'provider_mapping_code' ];
                            $provider_mapping_text     = $rowg[ 'provider_mapping_text' ];
                            $provider_mapping_status   = $rowg[ 'provider_mapping_status' ];
                            $provider_mapping_message  = $rowg[ 'provider_mapping_message' ];
                            $code_number               = 0;
                            $code_number               = $provider_mapping_text;
                        } //$rowg = $resultg->fetch_assoc()
                    } //$resultg->num_rows > 0
                    // 
                    // what we are looking for are the codes in the $provider_mapping_text field as they will correspond with the following
                    //
                    //  0  not mapped -  can discard the field 
                    //  1  Gross Revenue                                 Numeric
                    //  2  Gross Impressions                             Numeric
                    //  3  batch_detail_net_revenue                      Numeric
                    //  4  Net Impressions                               Numeric
                    //  5  batch_detail_invalid_revenue                  Numeric
                    //  6  batch_detail_invalid_impressions              Numeric
                    //  7  Subid                                         String
                    //  8  Country                                       String
                    //
                    if ( $provider_mapping_text == 7 ) {
                        $wrk_batch_detail_subid = $csv_item;
                    } //$provider_mapping_text == 7
                    if ( $provider_mapping_text == 8 ) {
                        $wrk_batch_detail_country = $csv_item;
                    } //$provider_mapping_text == 8
                    //
                    // any value that is between 1 and 6 has to be numeric 
                    //
                    if ( $provider_mapping_text >= 1 and $provider_mapping_text <= 6 ) {
                        $csv_number = 0;
                        if ( is_numeric( $csv_item ) ) {
                            $csv_number = $csv_item;
                            if ( $provider_mapping_text == 1 ) {
                                $wrk_batch_detail_gross_revenue = $csv_number;
                            } //$provider_mapping_text == 1
                            if ( $provider_mapping_text == 2 ) {
                                $wrk_batch_detail_gross_impressions = $csv_number;
                            } //$provider_mapping_text == 2
                            if ( $provider_mapping_text == 3 ) {
                                $wrk_batch_detail_net_revenue = $csv_number;
                            } //$provider_mapping_text == 3
                            if ( $provider_mapping_text == 4 ) {
                                $wrk_batch_detail_net_impressions = $csv_number;
                            } //$provider_mapping_text == 4
                            if ( $provider_mapping_text == 5 ) {
                                $wrk_batch_detail_invalid_revenue = $csv_number;
                            } //$provider_mapping_text == 5
                            if ( $provider_mapping_text == 6 ) {
                                $wrk_batch_detail_invalid_impressions = $csv_number;
                            } //$provider_mapping_text == 6
                        } //is_numeric( $csv_item )
                        else {
                            $batch_code    = " 03 ";
                            $batch_step    = '<font color="#FF0000">BATCH ERROR';
                            $batch_message = '<font color="#FF0000">Non Numeric CSV Value ';
                            if ( $runmode != 'Automatic' ) {
                                echo "<tr>";
                                echo "<td>$batch_code</td>";
                                echo "<td>$batch_step</td>";
                                echo "<td>$batch_message</td>";
                                echo "</tr>";
                            } //$runmode != 'Automatic'
                            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   CSV field is not Numeric" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            //
                            // send an error e-mail
                            //
                            $tmessage                     = ' an error in the extracting data from the data feed' . PHP_EOL;
                            $tmessage                     = $tmessage . PHP_EOL;
                            $tmessage                     = $tmessage . 'The details are as follows -:' . PHP_EOL;
                            $tmessage                     = $tmessage . PHP_EOL;
                            $tmessage                     = $tmessage . 'The Provider feed ' . $provider_feed . PHP_EOL;
                            $tmessage                     = $tmessage . PHP_EOL;
                            $tmessage                     = $tmessage . 'ERROR the data line ' . $batch_raw_counter;
                            $tmessage                     = $tmessage . 'batch line          ' . $batch_line_counter;
                            $tmessage                     = $tmessage . ' had a non-numeric value ' . PHP_EOL;
                            $tmessage                     = $tmessage . ' The value extracted was ' . $csv_item . PHP_EOL;
                            $e_mail                       = error_mail( $tmessage );
                            $wrk_batch_detail_status_info = 'Non numeric CSV Value ';
                            $wrk_batch_detail_status_info = $wrk_batch_detail_status_info . $csv_item;
                            $wrk_batch_detail_status_flag = 'S';
                            $txt                          = "#         Error in unpacking a line from the CSV File" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         The csv line has expects a numeric value " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         in the provider field   " . $provider_mapping_code . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         that was mapped to a batch file field code " . $provider_mapping_text . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         The batch and processing will be suspended" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         Review the contents of the CSV File " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         and delete the batch if needed or re-start later" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         also check the [02] File Mappings and numbers " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         on the control record for the feed " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         The process will terminate with this error" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $master_error = 1;
                            $txt          = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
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
                            break;
                        }
                    } //$provider_mapping_text >= 1 and $provider_mapping_text <= 6
                    $csv_count++;
                    //
                    //  end of loading csv file to an array 
                    //
                } //$csv_count <= $provider_control_file
                // 
                // we need to make sense of the GROSS NET and INVALID VALUES for Impressions and REVENUE
                //
                // CASE GROSS               NET                  INVALID
                // 1    YES                 YES                  YES
                // 2    YES                 YES                  GROSS - NET
                // 3    YES                 GROSS - INVALID      YES
                // 4    YES                 GROSS                0
                // 5    NET + INVALID       YES                  YES
                // 6    NET                 YES                  0
                // 7    INVALID             0                    YES
                // 8    0                   0                    0 
                //
                // we case test impressions first 
                //
                // CASE GROSS               NET                  INVALID
                // 1    YES                 YES                  YES
                //
                if ( $wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions != 0 ) {
                    // as all values are there there is no need to do anything 
                } //$wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions != 0
                // CASE GROSS               NET                  INVALID
                // 2    YES                 YES                  GROSS - NET//
                if ( $wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions == 0 ) {
                    $wrk_batch_detail_invalid_impressions = $wrk_batch_detail_gross_impressions - $wrk_batch_detail_net_impressions;
                } //$wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions == 0
                //
                // CASE GROSS               NET                  INVALID
                // 3    YES                 GROSS - INVALID      YES
                //
                if ( $wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions != 0 ) {
                    $wrk_batch_detail_net_impressions = $wrk_batch_detail_gross_impressions - $wrk_batch_detail_invalid_impressions;
                } //$wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions != 0
                //
                // CASE GROSS               NET                  INVALID
                // 4    YES                 GROSS                0
                //
                if ( $wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions == 0 ) {
                    $wrk_batch_detail_net_impressions = $wrk_batch_detail_gross_impressions;
                } //$wrk_batch_detail_gross_impressions != 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions == 0
                //
                // CASE GROSS               NET                  INVALID
                // 5    NET + INVALID       YES                  YES
                //
                if ( $wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions != 0 ) {
                    $wrk_batch_detail_gross_impressions = $wrk_batch_detail_net_impressions + $wrk_batch_detail_invalid_impressions;
                } //$wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions != 0
                //
                // CASE GROSS               NET                  INVALID
                // 6    NET                 YES                  0
                //
                if ( $wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions == 0 ) {
                    $wrk_batch_detail_gross_impressions = $wrk_batch_detail_net_impressions;
                } //$wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions != 0 and $wrk_batch_detail_invalid_impressions == 0
                //
                // CASE GROSS               NET                  INVALID
                // 7    INVALID             0                    YES
                //
                if ( $wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions != 0 ) {
                    $wrk_batch_detail_gross_impressions = $wrk_batch_detail_invalid_impressions;
                } //$wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions == 0 and 
                //
                // CASE GROSS               NET                  INVALID
                // 8    0                   0                    0
                //
                if ( $wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions == 0 ) {
                    // as all values are there there is no need to do anything 
                } //$wrk_batch_detail_gross_impressions == 0 and $wrk_batch_detail_net_impressions == 0 and $wrk_batch_detail_invalid_impressions == 0
                // we case test revenues now
                //
                // CASE GROSS               NET                  INVALID
                // 1    YES                 YES                  YES
                //
                if ( $wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue != 0 ) {
                    // as all values are there there is no need to do anything 
                } //$wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue != 0
                //
                // CASE GROSS               NET                  INVALID
                // 2    YES                 YES                  GROSS - NET
                //
                if ( $wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue == 0 ) {
                    $wrk_batch_detail_invalid_revenue = $wrk_batch_detail_gross_revenue - $wrk_batch_detail_net_revenue;
                } //$wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue == 0
                //
                // CASE GROSS               NET                  INVALID
                // 3    YES                 GROSS - INVALID      YES
                //
                if ( $wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue != 0 ) {
                    $wrk_batch_detail_net_revenue = $wrk_batch_detail_gross_revenue - $wrk_batch_detail_invalid_revenue;
                } //$wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue != 0
                //
                // CASE GROSS               NET                  INVALID
                // 4    YES                 GROSS                0
                //
                if ( $wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue == 0 ) {
                    $wrk_batch_detail_net_revenue = $wrk_batch_detail_gross_revenue;
                } //$wrk_batch_detail_gross_revenue != 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue == 0
                //
                // CASE GROSS               NET                  INVALID
                // 5    NET + INVALID       YES                  YES
                //
                if ( $wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue != 0 ) {
                    $wrk_batch_detail_gross_revenue = $wrk_batch_detail_net_revenue + $wrk_batch_detail_invalid_revenue;
                } //$wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue != 0
                //
                // CASE GROSS               NET                  INVALID
                // 6    NET                 YES                  0
                //
                if ( $wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue == 0 ) {
                    $wrk_batch_detail_gross_revenue = $wrk_batch_detail_net_revenue;
                } //$wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue != 0 and $wrk_batch_detail_invalid_revenue == 0
                //
                // CASE GROSS               NET                  INVALID
                // 7    INVALID             0                    YES
                //
                if ( $wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue != 0 ) {
                    $wrk_batch_detail_gross_revenue = $wrk_batch_detail_invalid_revenue;
                } //$wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue != 0
                //
                // CASE GROSS               NET                  INVALID
                // 8    0                   0                    0
                //                
                if ( $wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue == 0 ) {
                    // as all values are there there is no need to do anything 
                } //$wrk_batch_detail_gross_revenue == 0 and $wrk_batch_detail_net_revenue == 0 and $wrk_batch_detail_invalid_revenue == 0
                //
                // We have a batch file line either valid or not so we output it to the batch details file 
                //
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
                $batch_line_counter++;
            } //$batch_raw_counter > $provider_control_header
            if ( $master_error == 1 ) {
                break;
            } //$master_error == 1
            $batch_raw_counter++;
            //
            //  end of processing a valid line from the csv file 
            //
        } //( $CsvData = fgetcsv( $filecsv, 4000, "," ) ) !== FALSE
        //
        //  end of loading csv file to an array 
        //
    } //( $filecsv = fopen( $batch_file, "r" ) ) !== FALSE
    //
    //  end of loading csv file to an array 
    //
} //$master_error == 0
//
//  end of loading csv file to an array 
//
?>