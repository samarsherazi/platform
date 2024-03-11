<?php
// ******************************************************************
// PHP script Yeesshh_Batch_Process_2.php
// This script is part of the Batch Run Process
// It is for Process code 2 - Get the Data from the provider 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//set_time_limit(300);
set_time_limit(600);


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
// Function to sustitute text for a mapping line
//
function substitute_data( $subcode )
{
    require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    $extracted_code = '';
    $spos           = 0;
    $spos           = substr_count( $subcode, '~' );
    if ( $spos == 0 ) {
        $extracted_code = $subcode;
    } //$spos == 0
    if ( $spos == 2 ) {
        $sfound = 'N';
        $sqlas  = "SELECT * from Yeesshh_substitute ";
        $sqlas  = $sqlas . "WHERE substitute_code ='$subcode' ";
        $sqlas  = $sqlas . "ORDER BY substitute_id desc";
        //
        // execute the search
        //
        if ( mysqli_query( $connection, $sqlas ) ) {
        } //mysqli_query( $connection, $sqlas )
        else {
            echo "Error MYSQL : " . mysqli_error( $connection );
        }
        $results = mysqli_query( $connection, $sqlas );
        //
        // If data has been found
        //
        if ( $results->num_rows > 0 ) {
            while ( $rows = $results->fetch_assoc() ) {
                $sid     = $rows[ 'substitute_id' ];
                $sname   = $rows[ 'substitute_name' ];
                $scode   = $rows[ 'substitute_code' ];
                $stype   = $rows[ 'substitute_type' ];
                $sformat = $rows[ 'substitute_format' ];
                $soffset = $rows[ 'substitute_offset' ];
                $sstatus = $rows[ 'substitute_status' ];
                $sfound  = 'Y';
            } //$rows = $results->fetch_assoc()
        } //$results->num_rows > 0
        //
        // substitute not found
        //
        if ( $sfound == 'N' ) {
            $extracted_code = 'Substitute Mapping Not Found';
        } //$sfound == 'N'
        //
        // substitute found but is suspended
        //
        if ( $sfound == 'Y' and $sstatus == 'S' ) {
            $extracted_code = 'Substitute Mapping Suspended';
        } //$sfound == 'Y' and $sstatus == 'S'
        //
        // substitute found and is active and is a date
        //
        if ( $sfound == 'Y' and $sstatus == 'A' and $stype == 'D' ) {
            $extracted_code = "D:".date( $sformat, strtotime( $soffset ) );
        } //$sfound == 'Y' and $sstatus == 'A' and $stype == 'D'
    } //$spos == 2
    return $extracted_code;
}
//
// function to covert array to xml
//	
function arrayToXml( $array, $rootElement = null, $xml = null )
{
    $_xml = $xml;
    // If there is no Root Element then insert root 
    if ( $_xml === null ) {
        $_xml = new SimpleXMLElement( $rootElement !== null ? $rootElement : '<root/>' );
    } //$_xml === null
    // Visit all key value pair 
    foreach ( $array as $k => $v ) {
        // If there is nested array then 
        if ( is_array( $v ) ) {
            // Call function for nested array 
            arrayToXml( $v, $k, $_xml->addChild( $k ) );
        } //is_array( $v )
        else {
            // Simply add child element. 
            $_xml->addChild( $k, $v );
        }
    } //$array as $k => $v
    return $_xml->asXML();
}
//
// function to get a substitution value from the CURL Returned Data Array 
//	
//  parameter $pkey the key to check
//	paramater $pary the array to check
//  
//  return value $pout is one of the following 
//
//  if not a substitution then the original value 
function substitute_token( $pkey, $pary )
{
    $pout = '';
    $spos = 0;
    $spos = substr_count( $pkey, '~' );
    if ( $spos == 0 ) {
        $pout = $pkey;
    } //$spos == 0
    if ( $spos == 2 ) {
        $pkey = str_replace( "~", "", $pkey );
        if ( array_key_exists( $pkey, $pary ) ) {
            //  
            //  a matching key was found 
            //
            $pout = $pary[ $pkey ];
        } //array_key_exists( $pkey, $pary )
        else {
            //
            // No matching key was found 
            //
            $pout = "Error Token Not Found";
        }
    } //$spos == 2
    return $pout;
}
function isocode($keyword, $arrayToSearch){
    foreach($arrayToSearch as $key => $arrayItem){
        if( stristr( $arrayItem, $keyword ) ){
            return $key;
        }
    }
}
// #	Name	                Type	         Comments	
// 1	Yeesshh_Country_Code    varchar(2)	     utf8_general_ci		No	None	Country Code	
// 2	Yeesshh_Country_Iso3	varchar(3)	     ISO 3 code	
// 3	Yeesshh_Country_Name_1	varchar(52)	     Country Name 1	
// 4	Yeesshh_Country_Name_2	varchar(31)	     Country Name 2			
$country = array();
$sqlc     = "SELECT * from Yeesshh_country_codes ";
$sqlc    = $sqlc . "ORDER BY  Yeesshh_Country_Code ";
$resultc  = mysqli_query( $connection, $sqlc );
//
// If data has been found
//
if ( $resultc->num_rows > 0 ) {;
while ( $rowc = $resultc->fetch_assoc() ) {;
$Yeesshh_Country_Code     = $rowc['Yeesshh_Country_Code' ];	
$Yeesshh_Country_Iso3     = $rowc['Yeesshh_Country_Iso3' ];	
$Yeesshh_Country_Name_1	  = $rowc['Yeesshh_Country_Name_1' ];
$Yeesshh_Country_Name_2	  = $rowc['Yeesshh_Country_Name_2' ];	
$Yeesshh_Country_String   = 'ISO3'.$Yeesshh_Country_Iso3.' NAME'.$Yeesshh_Country_Name_1.' NAME'.$Yeesshh_Country_Name_2	;
$country [$Yeesshh_Country_Code]   = $Yeesshh_Country_String;
} 
} 
error_reporting( E_ALL );
//
// set up standard names for the provider
//
//  Cookie text file
// 
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Creating the Cookie Txt File" . PHP_EOL;
fwrite( $log_open, $txt );
$batch_code    = " 02 ";
$batch_step    = "Creating Files  ";
$batch_message = "Creating the Cookie Txt File ";
if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
} //$runmode != 'Automatic'
//
// create the folder and file name for the cookie
//
$cookie_file = $process_folder . DIRECTORY_SEPARATOR;
$cookie_file = $cookie_file . 'Cookie_';
$cookie_file = $cookie_file . $process_id;
$cookie_file = $cookie_file . '.txt';
$txt         = "# " . date( 'Y-m-d H:m:s' ) . "   Cookie File is " . $cookie_file . PHP_EOL;
fwrite( $log_open, $txt );
$batch_code    = " 02 ";
$batch_step    = "Creating Files  ";
$batch_message = "Cookie File is " . $cookie_file;
if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
} //$runmode != 'Automatic'
//
//    Batch output FIle 
// 
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Creating the Data Feed Output File" . PHP_EOL;
fwrite( $log_open, $txt );
$batch_code    = " 02 ";
$batch_step    = "Creating Files  ";
$batch_message = "Creating the Data Feed Output File";
if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
} //$runmode != 'Automatic'
//
// build the file extension based on provider information
//
if ( $provider_control_data == 'C' ) {
    $batch_file_extension = 'csv';
} //$provider_control_data == 'C'
if ( $provider_control_data == 'X' ) {
    $batch_file_extension = 'xml';
} //$provider_control_data == 'X'
if ( $provider_control_data == 'J' ) {
    $batch_file_extension = 'json';
} //$provider_control_data == 'J'
//
// create the folder and file name for the batch
//
$batch_file = $process_folder . DIRECTORY_SEPARATOR;
$batch_file = $batch_file . $process_file_name . '_';
$batch_file = $batch_file . $process_id;
$batch_file = $batch_file . '.';
$batch_file = $batch_file . $batch_file_extension;
$txt        = "# " . date( 'Y-m-d H:m:s' ) . "   Process Output File is " . $batch_file . PHP_EOL;
fwrite( $log_open, $txt );
$batch_code    = " 02 ";
$batch_step    = "Creating Files  ";
$batch_message = "Process Output File is " . $batch_file;
if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
} //$runmode != 'Automatic'
$txt = "############################################################################" . PHP_EOL;
fwrite( $log_open, $txt );
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Creating the Process CSV File If Needed" . PHP_EOL;
fwrite( $log_open, $txt );
$batch_code    = " 02 ";
$batch_step    = "Creating Files  ";
$batch_message = "Creating the Process CSV File If Needed";
if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
} //$runmode != 'Automatic'
//
// create the folder and file name for the batch csv file 
// for xml and json conversion 
//
$csv_file = $process_folder . DIRECTORY_SEPARATOR;
$csv_file = $csv_file . $process_file_name . '_';
$csv_file = $csv_file . $process_id;
$csv_file = $csv_file . '.csv';
$txt      = "# " . date( 'Y-m-d H:m:s' ) . "   Process CSV File is " . $csv_file . PHP_EOL;
fwrite( $log_open, $txt );
$batch_code    = " 02 ";
$batch_step    = "Creating Files  ";
$batch_message = "Process Csv File is " . $csv_file;
if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
} //$runmode != 'Automatic'
$txt = "############################################################################" . PHP_EOL;
fwrite( $log_open, $txt );
//
//   we use the following  categories of mapping table
//                        =  01  -  Feed Mapping 
//                        =  03  -  Curl Step 01_CURLOPT_URL 
//                        =  04  -  Curl Step 01_CURLOPT_HTTPHEADER 
//                        =  05  -  Curl Step 01_CURLOPT_POSTFIELDS
//                        =  06  -  Curl Step 02_CURLOPT_URL 
//                        =  07  -  Curl Step 02_CURLOPT_HTTPHEADER 
//                        =  08  -  Curl Step 02_CURLOPT_POSTFIELDS
//                        =  09  -  Curl Step 03_CURLOPT_HTTPHEADER 
// 
//  get the [CODE 01] Number of Feed Mapping Lines Needed 
$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Starting 01  -  Feed Mapping processing" . PHP_EOL;
fwrite( $log_open, $txt );
$batch_code    = " 02 ";
$batch_step    = "Processing Mappings  ";
$batch_message = "Starting 01  -  Feed Mapping processing";
if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
} //$runmode != 'Automatic'

$provider_feed = '';
//  
//  set the counter and  mapping category for Feed mapping
//
$pcount        = 1;
$pcat          = 1;
//
// loop to read table records 
//
while ( $pcount <= $provider_control_feed ) {
    //
    // get all the records from the file
    //
    $sqlg    = "SELECT * from Yeesshh_provider_mapping ";
    $sqlg    = $sqlg . "WHERE provider_master_id         = '$provider_control_id' ";
    $sqlg    = $sqlg . "AND   provider_mapping_category  = '$pcat' ";
    $sqlg    = $sqlg . "AND   provider_mapping_line      = '$pcount' ";
    $resultg = mysqli_query( $connection, $sqlg );
    //
    // If data has been found
    //
//    $mapping_date              = '';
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
            //
            $extract                   = "";
            $ok                        = '';
            $provider_feed             = $provider_feed . $provider_mapping_code;
            $extract                   = substitute_data( $provider_mapping_text );
                  if ( substr( $extract, 0, 2 ) == "T:" ) {
                        $extract = substr( $extract, 2 );
                    } //substr( $sextract, 0, 2 ) == "T:"
                    if ( substr( $extract, 0, 2 ) == "D:" ) {
                        $extract     = substr( $extract, 2 );
                        $mapping_date = $extract;
                    } //substr( $sextract, 0, 2 ) == "D:"

            $spos                      = 0;
            $spos                      = substr_count( $extract, 'Substitute Mapping Not Found' );
            if ( $spos == 0 ) {
                $provider_feed = $provider_feed . $extract;
                $ok            = 'Y';
            } //$spos == 0
            if ( $spos != 0 ) {
                $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Substitute Mapping Not Found " . PHP_EOL;
                fwrite( $log_open, $txt );
                $batch_code    = " 02 ";
                $batch_step    = "Processing Mappings  ";
                $batch_message = "Error - Substitute Mapping Not Found";
                if ( $runmode != 'Automatic' ) {
                    echo "<tr>";
                    echo "<td>$batch_code</td>";
                    echo "<td>$batch_step</td>";
                    echo "<td>$batch_message</td>";
                    echo "</tr>";
                } //$runmode != 'Automatic'
                $txt = "#         Trying to use substitute code " . $provider_mapping_text . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         From mapping code line " . $pcount . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Action to Take " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Check the Mapping record Section 01 for the Provider Control Record" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Correct the mapping code enclosed with the ~ characters" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         If this is correct check the Substitution Table and Insert a new" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Substitution Record as Required " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         The process will terminate with this error" . PHP_EOL;
                fwrite( $log_open, $txt );
                $master_error = 1;
            } //$spos != 0
            $spos = 0;
            $spos = substr_count( $extract, 'Substitute Mapping Suspended' );
            if ( $spos == 0 and $ok == '' ) {
                $provider_feed = $provider_feed . $extract;
            } //$spos == 0
            if ( $spos != 0 ) {
                $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Substitute Mapping Suspended" . PHP_EOL;
                fwrite( $log_open, $txt );
                $batch_code    = " 02 ";
                $batch_step    = "Processing Mappings  ";
                $batch_message = "Error - Substitute Mapping Suspended";
                if ( $runmode != 'Automatic' ) {
                    echo "<tr>";
                    echo "<td>$batch_code</td>";
                    echo "<td>$batch_step</td>";
                    echo "<td>$batch_message</td>";
                    echo "</tr>";
                } //$runmode != 'Automatic'
                $txt = "#         Trying to use substitute code " . $provider_mapping_text . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         From mapping code line " . $pcount . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Action to Take " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Check the Substitution Record as Required " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         and set the record status to ACTIVE " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         The process will terminate with this error" . PHP_EOL;
                fwrite( $log_open, $txt );
                $master_error = 1;
            } //$spos != 0
        } //$rowg = $resultg->fetch_assoc()
    } //$resultg->num_rows > 0
    $pcount++;
} //$pcount <= $provider_control_feed
if ( $master_error != 0 ) {
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
    fwrite( $log_open, $txt );
    fclose( $log_open );
    $batch_code    = " 02 ";
    $batch_step    = "Processing Mappings  ";
    $batch_message = "PROCESS TERMINATING FATAL ERROR";
    if ( $runmode != 'Automatic' ) {
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td>$batch_step</td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
    } //$runmode != 'Automatic'
    if ( $runmode == 'Automatic' ) {
    $tmessage = ' an error in getting Mapping Substitution Record' . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'Trying to process remote feed id ' . $provider_remote_feed_id . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'ERROR Either the Substitution Record does not Exist or the status is SUSPENDED' . PHP_EOL;
    $e_mail   = error_mail( $tmessage,$log_file,$log_text );
    }
} //$master_error != 0
if ( $master_error == 0 ) {
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Ending   01  -  Feed Mapping processing" . PHP_EOL;
    fwrite( $log_open, $txt );
    $batch_code    = " 02 ";
    $batch_step    = "Processing Mappings  ";
    $batch_message = "Ending   01  -  Feed Mapping processing";
    if ( $runmode != 'Automatic' ) {
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td>$batch_step</td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
    } //$runmode != 'Automatic'
if ( $runmode != 'Test' ) {
// 
// update the batch header and test if the provide feed has alrady been used 
//
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Updating the feed batch header " . PHP_EOL;
    fwrite( $log_open, $txt );
    $batch_code    = " 02 ";
    $batch_step    = "Processing Mappings  ";
    $batch_message = "Updating the feed batch header";
    if ( $runmode != 'Automatic' ) {
        echo "<tr>";
        echo "<td>$batch_code</td>";
        echo "<td>$batch_step</td>";
        echo "<td>$batch_message</td>";
        echo "</tr>";
    } //$runmode != 'Automatic'
               // get the batch number we have just created
                //
                $sqla   = "SELECT * from Yeesshh_batch_header ";
                $sqla   = $sqla . "WHERE batch_header_provider_feed ='$provider_feed' ";
                $sqla   = $sqla . "AND batch_header_batch_time <>'$timestamper' ";
                $sqla   = $sqla . "ORDER BY batch_header_id";
                $result = mysqli_query( $connection, $sqla );
                //
                // If data has been found
                //
                if ( $result->num_rows > 0 ) {
                    while ( $row = $result->fetch_assoc() ) {
                        $old_header_id = $row[ 'batch_header_id' ];
                        $mappingok     = 'N';
                        $batch_code    = " 02 ";
                        $batch_step    = '<font color="#FF0000">BATCH ERROR';
                        $batch_message = '<font color="#FF0000">You have already used the feed in Batch Number ' . $old_header_id;
                        if ( $runmode == 'Manual' ) {
                            echo "<tr>";
                            echo "<td>$batch_code</td>";
                            echo "<td>$batch_step</td>";
                            echo "<td>$batch_message</td>";
                            echo "</tr>";
                        } //$runmode == 'Manual'
                        $txt = "# " . date( 'Y-m-d H:m:s' ) . "Batch feed data already been used  " . PHP_EOL;
                        fwrite( $log_open, $txt );
            $txt = "#         The Provider feed " . $provider_feed . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         has already been used in batch " . $old_header_id . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         Action to Take " . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         The batch and processing will be suspended" . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         review the batch details with the enquiry program " . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         and delete the batch if needed or delete the other batch" . PHP_EOL;
            fwrite( $log_open, $txt );
             $txt = "#        The process will terminate with this error" . PHP_EOL;
            fwrite( $log_open, $txt );
            $master_error = 1;  
               $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
                fwrite( $log_open, $txt );
                $batch_code    = " 02 ";
                $batch_step    = "Processing Mappings  ";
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

                $mapping_message = 'You have already used the feed in Batch Number ' . $old_header_id;
                //
                // send an error e-mail
                //
                $tmessage        = ' an error in using the provider feed ' . PHP_EOL;
                $tmessage        = $tmessage . PHP_EOL;
                $tmessage        = $tmessage . 'The details are as follows -:' . PHP_EOL;
                $tmessage        = $tmessage . PHP_EOL;
                $tmessage        = $tmessage . 'The Provider feed ' . $provider_feed . PHP_EOL;
                $tmessage        = $tmessage . PHP_EOL;
                $tmessage        = $tmessage . 'ERROR The feed has already been used in batch ' . $old_header_id . PHP_EOL;
                //$e_mail          = error_mail( $tmessage,$log_file,$log_text  );
                }

                              
                    } //$row = $result->fetch_assoc()
                } //$result->num_rows > 0
if($master_error == 0) {

                $batch_header_feed_date = $batch_date;
                $batch_header_hour_from = '00';
                $batch_header_hour_to   = '00';
                //
                // Extract the date from the feed string and set the from and to hours depending on the feed type
                // if a daily frequency we store the date and set from hour to 00 and to hour = 23
                //
                if ( $provider_control_frequency  == 'D' ) {
                    $batch_header_feed_date = $mapping_date;
                    $batch_header_hour_from = '00';
                    $batch_header_hour_to   = '23';
                } //$provider_frequency == 'D'
                $sqla   = "UPDATE Yeesshh_batch_header
     SET 
     batch_header_status_code = '02',
     batch_header_feed_date = '$batch_header_feed_date', 
     batch_header_hour_from = '$batch_header_hour_from', 
     batch_header_hour_to = '$batch_header_hour_to',
     batch_header_provider_feed = '$provider_feed', 
     batch_header_status_info = 'Storing the provider feed' 
     WHERE batch_header_id = '$batch_header_id';";
                if (mysqli_query($connection, $sqla)) {
                        $batch_header_id = mysqli_insert_id($connection);
                } 
                else 
                {
                    echo "Error MYSQL : " .$sqla." Failed ". mysqli_error( $connection );
                }

}
}
if($master_error == 0) {

    //
    // feed string is complete 
    //
    //  the field $provider_control_curl will determine the number of CURL calls we have to make 
    //
    //  if it is 1  then we only want the data feed 
    //
    //  if it is 2  process login and data feed 
    //
    //  if it is 3  process login ,token and data feed 
    //
    //
    //  Process step for LOGIN 
    //
    If ( $provider_control_curl >= 2 ) {
        $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Starting 01  -  Provider Authenticate Login" . PHP_EOL;
        fwrite( $log_open, $txt );
        $batch_code    = " 02 ";
        $batch_step    = "Processing Mappings  ";
        $batch_message = "Starting 01  -  Provider Authenticate Login";
        if ( $runmode != 'Automatic' ) {
            echo "<tr>";
            echo "<td>$batch_code</td>";
            echo "<td>$batch_step</td>";
            echo "<td>$batch_message</td>";
            echo "</tr>";
        } //$runmode != 'Automatic'
        //
        // get the section [CODE 03] CURL URL Mapping Lines  [Provider Login]
        //  set the counter and  mapping category 
        //
        $pcount         = 1;
        $pcat           = 3;
        $provider_login = '';
        $txt            = "# " . date( 'Y-m-d H:m:s' ) . "   Reading section [CODE 03] CURL URL Mapping Lines  [Provider Login]" . PHP_EOL;
        fwrite( $log_open, $txt );
        $batch_code    = " 02 ";
        $batch_step    = "Processing Mappings  ";
        $batch_message = "Reading section [CODE 03] CURL URL Mapping Lines  [Provider Login]";
        if ( $runmode != 'Automatic' ) {
            echo "<tr>";
            echo "<td>$batch_code</td>";
            echo "<td>$batch_step</td>";
            echo "<td>$batch_message</td>";
            echo "</tr>";
        } //$runmode != 'Automatic'
        //
        // loop to read table records 
        //
        while ( $pcount <= $provider_control_01_CURLOPT_URL ) {
            //
            // get all the rdecords from the file
            //
            $sqlg    = "SELECT * from Yeesshh_provider_mapping ";
            $sqlg    = $sqlg . "WHERE provider_master_id         = '$provider_control_id' ";
            $sqlg    = $sqlg . "AND   provider_mapping_category  = '$pcat' ";
            $sqlg    = $sqlg . "AND   provider_mapping_line      = '$pcount' ";
            $resultg = mysqli_query( $connection, $sqlg );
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
                    //
                    $provider_login            = $provider_login . $provider_mapping_code;
                    $provider_login            = $provider_login . $provider_mapping_text;
                } //$rowg = $resultg->fetch_assoc()
            } //$resultg->num_rows > 0
            $pcount++;
        } //$pcount <= $provider_control_01_CURLOPT_URL
        //
        // get the section [CODE 04] CURL Http Header Lines [Provider Login]
        // these are stored in an array
        //
        //  
        //  set the counter and  mapping category for Feed mapping
        //
        $pcount  = 1;
        $pcat    = 4;
        $headers = array( );
        $txt     = "# " . date( 'Y-m-d H:m:s' ) . "   Reading section [CODE 04] CURL Http Header Lines [Provider Login] " . PHP_EOL;
        fwrite( $log_open, $txt );
        $batch_code    = " 02 ";
        $batch_step    = "Processing Mappings  ";
        $batch_message = "Reading section [CODE 04] CURL Http Header Lines [Provider Login]";
        if ( $runmode != 'Automatic' ) {
            echo "<tr>";
            echo "<td>$batch_code</td>";
            echo "<td>$batch_step</td>";
            echo "<td>$batch_message</td>";
            echo "</tr>";
        } //$runmode != 'Automatic'
        //
        // loop to read table records 
        //
        while ( $pcount <= $provider_control_01_CURLOPT_HTTPHEADER ) {
            //
            // get all the records from the file
            //
            $sqlg    = "SELECT * from Yeesshh_provider_mapping ";
            $sqlg    = $sqlg . "WHERE provider_master_id         = '$provider_control_id' ";
            $sqlg    = $sqlg . "AND   provider_mapping_category  = '$pcat' ";
            $sqlg    = $sqlg . "AND   provider_mapping_line      = '$pcount' ";
            $resultg = mysqli_query( $connection, $sqlg );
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
                    //
                    $headers[ ]                = $provider_mapping_code . $provider_mapping_text;
                } //$rowg = $resultg->fetch_assoc()
            } //$resultg->num_rows > 0
            $pcount++;
        } //$pcount <= $provider_control_01_CURLOPT_HTTPHEADER
        //
        // get the section [CODE 05] CURL Data Field Lines [Provider Login]
        // we either build a normal string , or JSON string or XML sreing depending on the value of  
        //  $provider_control_01_CURLOPT_POSTFIELDS_Type
        //  which is S for standard string 
        //           J for JSON     string
        //           X for XML      string
        //  set the counter and  mapping category 
        //
        $pcount = 1;
        $pcat   = 5;
        $txt    = "# " . date( 'Y-m-d H:m:s' ) . "   Reading section [CODE 05] CURL Data Field Lines [Provider Login]" . PHP_EOL;
        fwrite( $log_open, $txt );
        $batch_code    = " 02 ";
        $batch_step    = "Processing Mappings  ";
        $batch_message = "Reading section [CODE 05] CURL Data Field Lines [Provider Login]";
        if ( $runmode != 'Automatic' ) {
            echo "<tr>";
            echo "<td>$batch_code</td>";
            echo "<td>$batch_step</td>";
            echo "<td>$batch_message</td>";
            echo "</tr>";
        } //$runmode != 'Automatic'
        //
        //  create an array for  JSON OR XML
        //
        $postfields          = array( );
        //
        //  create the filed that will be loaded to CURL
        //
        $provider_postfields = '';
        //
        // loop to read table records 
        //
        while ( $pcount <= $provider_control_01_CURLOPT_POSTFIELDS ) {
            //
            // get all the records from the file
            //
            $sqlg    = "SELECT * from Yeesshh_provider_mapping ";
            $sqlg    = $sqlg . "WHERE provider_master_id         = '$provider_control_id' ";
            $sqlg    = $sqlg . "AND   provider_mapping_category  = '$pcat' ";
            $sqlg    = $sqlg . "AND   provider_mapping_line      = '$pcount' ";
            $resultg = mysqli_query( $connection, $sqlg );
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
                    //
                    // set the contents as required 
                    //
                    if ( $provider_control_01_CURLOPT_POSTFIELDS_Type == 'J' ) {
                        $postfields[ $provider_mapping_code ] = $provider_mapping_text;
                    } //$provider_control_01_CURLOPT_POSTFIELDS_Type == 'J'
                    if ( $provider_control_01_CURLOPT_POSTFIELDS_Type == 'X' ) {
                        $postfields[ $provider_mapping_code ] = $provider_mapping_text;
                    } //$provider_control_01_CURLOPT_POSTFIELDS_Type == 'X'
                    if ( $provider_control_01_CURLOPT_POSTFIELDS_Type == 'S' ) {
                        $provider_postfields = $provider_postfields . $provider_mapping_code;
                        $provider_postfields = $provider_postfields . $provider_mapping_text;
                    } //$provider_control_01_CURLOPT_POSTFIELDS_Type == 'S'
                } //$rowg = $resultg->fetch_assoc()
            } //$resultg->num_rows > 0
            $pcount++;
        } //$pcount <= $provider_control_01_CURLOPT_POSTFIELDS
        //
        //  create the final string to send to CURL
        //  
        if ( $provider_control_01_CURLOPT_POSTFIELDS_Type == 'J' ) {
            $provider_postfields = json_encode( $postfields );
        } //$provider_control_01_CURLOPT_POSTFIELDS_Type == 'J'
        if ( $provider_control_01_CURLOPT_POSTFIELDS_Type == 'X' ) {
            $provider_postfields = arrayToXml( $postfields );
        } //$provider_control_01_CURLOPT_POSTFIELDS_Type == 'X'
        //
        // build and execute the CURL
        // 
        $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Making the CURL Call to Login" . PHP_EOL;
        fwrite( $log_open, $txt );
        $batch_code    = " 02 ";
        $batch_step    = "Processing Mappings  ";
        $batch_message = "Making the CURL Call to Login";
        if ( $runmode != 'Automatic' ) {
            echo "<tr>";
            echo "<td>$batch_code</td>";
            echo "<td>$batch_step</td>";
            echo "<td>$batch_message</td>";
            echo "</tr>";
        } //$runmode != 'Automatic'
        //  set up the array of options 
        //
        $ch = curl_init();
        //
        curl_setopt( $ch, CURLOPT_COOKIEFILE, $cookie_file );
        curl_setopt( $ch, CURLOPT_COOKIEJAR, $cookie_file );
        curl_setopt( $ch, CURLOPT_URL, $provider_login );
        curl_setopt( $ch, CURLOPT_POSTFIELDS, $provider_postfields );
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers );
        //
        //    make the call to CURL
        //
        $data_step_01 = curl_exec( $ch );
        //
        //    see if we get any errors
        //
        if ( curl_errno( $ch ) ) {
            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - in Curl Call to Login " . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings ";
            $batch_message = '<font color="#FF0000">Error - in Curl Call to Login';
            if ( $runmode != 'Automatic' ) {
                echo "<tr>";
                echo "<td>$batch_code</td>";
                echo "<td>$batch_step</td>";
                echo "<td>$batch_message</td>";
                echo "</tr>";
            } //$runmode != 'Automatic'
            $txt = "#         The Call to CURL resulted in the following error " . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         CURL ERROR " . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         Action to Take " . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         Check the Mapping record Section 03 for the Provider Control Record" . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         Check the Mapping record Section 04 for the Provider Control Record" . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         Check the Mapping record Section 05 for the Provider Control Record" . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         This error is with the actual CURL Options Used and not the reply" . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         from the provider which will have its own error in the response" . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         The Curl Options that the process builds are as follows " . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         CURLOPT_URL        built with Section 03 " . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         CURLOPT_HTTPHEADER built with Section 04" . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         CURLOPT_POSTFIELDS built with Section 05" . PHP_EOL;
            fwrite( $log_open, $txt );
            $txt = "#         The process will terminate with this error" . PHP_EOL;
            fwrite( $log_open, $txt );
            $master_error = 1;
        } //curl_errno( $ch )
        //
        //     finally close the curl call
        //
        curl_close( $ch );
    } //$provider_control_curl >= 2
    if ( $master_error != 0 ) {
        $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
        fwrite( $log_open, $txt );
        $batch_code    = " 02 ";
        $batch_step    = "Processing Mappings  ";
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
    $tmessage = ' an error in using the CURL OPTIONS' . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'the CURL process for  Making the CURL Call to Login'  . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'ERROR some problem with the call TO CURL' . PHP_EOL;
    $e_mail   = error_mail( $tmessage,$log_file,$log_text );
    }
    } //$master_error != 0
    if ( $master_error == 0 ) {
        $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Processing Response from Provider Login" . PHP_EOL;
        fwrite( $log_open, $txt );
        $batch_code    = " 02 ";
        $batch_step    = "Processing Mappings  ";
        $batch_message = "Processing Response from Provider Login";
        if ( $runmode != 'Automatic' ) {
            echo "<tr>";
            echo "<td>$batch_code</td>";
            echo "<td>$batch_step</td>";
            echo "<td>$batch_message</td>";
            echo "</tr>";
        } //$runmode != 'Automatic'
        //
        //  The result of the Authenticate Login is usually going to be a TOKEN to use for the next step 
        // 
        //  process the output of the CURL Process
        //
        if ( $provider_control_01_CURLOPT_POSTFIELDS_Type == 'J' ) {
            $data_step_01 = json_decode( $data_step_01, TRUE );
            $txt          = "# " . date( 'Y-m-d H:m:s' ) . "   Converting Responce from JSON to Array" . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings  ";
            $batch_message = "Converting Responce from JSON to Array";
            if ( $runmode != 'Automatic' ) {
                echo "<tr>";
                echo "<td>$batch_code</td>";
                echo "<td>$batch_step</td>";
                echo "<td>$batch_message</td>";
                echo "</tr>";
            } //$runmode != 'Automatic'
        } //$provider_control_01_CURLOPT_POSTFIELDS_Type == 'J'
        //  Process step for TOKEN 
        //
        If ( $provider_control_curl >= 3 ) {
            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Starting 02  -  Provider Token " . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings  ";
            $batch_message = "Starting 02  -  Provider Token";
            if ( $runmode != 'Automatic' ) {
                echo "<tr>";
                echo "<td>$batch_code</td>";
                echo "<td>$batch_step</td>";
                echo "<td>$batch_message</td>";
                echo "</tr>";
            } //$runmode != 'Automatic'
            //
            // get the section [CODE 06] CURL URL Mapping Lines  [Token]
            //  set the counter and  mapping category 
            //
            $pcount         = 1;
            $pcat           = 6;
            $provider_token = '';
            $txt            = "# " . date( 'Y-m-d H:m:s' ) . "   Reading section [CODE 06] CURL URL Mapping Lines  [Token]" . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings  ";
            $batch_message = "Reading section [CODE 06] CURL URL Mapping Lines  [Token]";
            if ( $runmode != 'Automatic' ) {
                echo "<tr>";
                echo "<td>$batch_code</td>";
                echo "<td>$batch_step</td>";
                echo "<td>$batch_message</td>";
                echo "</tr>";
            } //$runmode != 'Automatic'
            //
            // loop to read table records 
            //
            while ( $pcount <= $provider_control_02_CURLOPT_URL ) {
                //
                // get all the records from the file
                //
                $sqlg    = "SELECT * from Yeesshh_provider_mapping ";
                $sqlg    = $sqlg . "WHERE provider_master_id         = '$provider_control_id' ";
                $sqlg    = $sqlg . "AND   provider_mapping_category  = '$pcat' ";
                $sqlg    = $sqlg . "AND   provider_mapping_line      = '$pcount' ";
                $resultg = mysqli_query( $connection, $sqlg );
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
                        //
                        $provider_token            = $provider_token . $provider_mapping_code;
                        $provider_token            = $provider_token . $provider_mapping_text;
                    } //$rowg = $resultg->fetch_assoc()
                } //$resultg->num_rows > 0
                $pcount++;
            } //$pcount <= $provider_control_02_CURLOPT_URL
            //
            // get the section [CODE 07] CURL Http Header Lines [Token]
            // these are stored in an array
            //
            //  
            //  set the counter and  mapping category for Feed mapping
            //
            $pcount  = 1;
            $pcat    = 7;
            $headers = array( );
            $txt     = "# " . date( 'Y-m-d H:m:s' ) . "   Reading section [CODE 07] CURL Http Header Lines [Token] " . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings  ";
            $batch_message = "Reading section [CODE 07] CURL Http Header Lines [Token] ";
            if ( $runmode != 'Automatic' ) {
                echo "<tr>";
                echo "<td>$batch_code</td>";
                echo "<td>$batch_step</td>";
                echo "<td>$batch_message</td>";
                echo "</tr>";
            } //$runmode != 'Automatic'
            //
            // loop to read table records 
            //
            while ( $pcount <= $provider_control_02_CURLOPT_HTTPHEADER ) {
                //
                // get all the records from the file
                //
                $sqlg    = "SELECT * from Yeesshh_provider_mapping ";
                $sqlg    = $sqlg . "WHERE provider_master_id         = '$provider_control_id' ";
                $sqlg    = $sqlg . "AND   provider_mapping_category  = '$pcat' ";
                $sqlg    = $sqlg . "AND   provider_mapping_line      = '$pcount' ";
                $resultg = mysqli_query( $connection, $sqlg );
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
                        //
                        $headers[ ]                = $provider_mapping_code . ' ' . $provider_mapping_text;
                    } //$rowg = $resultg->fetch_assoc()
                } //$resultg->num_rows > 0
                $pcount++;
            } //$pcount <= $provider_control_02_CURLOPT_HTTPHEADER
            //
            // get the section [CODE 08] CURL Data Field Lines [Provider Login]
            // we either build a normal string , or JSON string or XML sreing depending on the value of  
            //  $provider_control_02_CURLOPT_POSTFIELDS_Type
            //  which is S for standard string 
            //           J for JSON     string
            //           X for XML      string
            //  set the counter and  mapping category 
            //
            $pcount = 1;
            $pcat   = 8;
            $txt    = "# " . date( 'Y-m-d H:m:s' ) . "   Reading section [CODE 08] CURL Data Field Lines [Token]" . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings  ";
            $batch_message = "Reading section [CODE 08] CURL Data Field Lines [Token] ";
            if ( $runmode != 'Automatic' ) {
                echo "<tr>";
                echo "<td>$batch_code</td>";
                echo "<td>$batch_step</td>";
                echo "<td>$batch_message</td>";
                echo "</tr>";
            } //$runmode != 'Automatic'
            //
            //  create an array for  JSON OR XML
            //
            $postfields          = array( );
            //
            //  create the filed that will be loaded to CURL
            //
            $provider_postfields = '';
            //
            // loop to read table records 
            //
            while ( $pcount <= $provider_control_02_CURLOPT_POSTFIELDS ) {
                //
                // get all the records from the file
                //
                $sqlg    = "SELECT * from Yeesshh_provider_mapping ";
                $sqlg    = $sqlg . "WHERE provider_master_id         = '$provider_control_id' ";
                $sqlg    = $sqlg . "AND   provider_mapping_category  = '$pcat' ";
                $sqlg    = $sqlg . "AND   provider_mapping_line      = '$pcount' ";
                $resultg = mysqli_query( $connection, $sqlg );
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
                        //
                        // set the contents as required 
                        //
                        if ( $provider_control_02_CURLOPT_POSTFIELDS_Type == 'J' ) {
                            $postfields[ $provider_mapping_code ] = $provider_mapping_text;
                        } //$provider_control_02_CURLOPT_POSTFIELDS_Type == 'J'
                        if ( $provider_control_02_CURLOPT_POSTFIELDS_Type == 'X' ) {
                            $postfields[ $provider_mapping_code ] = $provider_mapping_text;
                        } //$provider_control_02_CURLOPT_POSTFIELDS_Type == 'X'
                        if ( $provider_control_02_CURLOPT_POSTFIELDS_Type == 'S' ) {
                            $provider_postfields = $provider_postfields . $provider_mapping_code;
                            $provider_postfields = $provider_postfields . $provider_mapping_text;
                        } //$provider_control_02_CURLOPT_POSTFIELDS_Type == 'S'
                    } //$rowg = $resultg->fetch_assoc()
                } //$resultg->num_rows > 0
                $pcount++;
            } //$pcount <= $provider_control_02_CURLOPT_POSTFIELDS
            //
            //  create the final string to send to CURL
            //  
            if ( $provider_control_02_CURLOPT_POSTFIELDS_Type == 'J' ) {
                $provider_postfields = json_encode( $postfields );
            } //$provider_control_02_CURLOPT_POSTFIELDS_Type == 'J'
            if ( $provider_control_02_CURLOPT_POSTFIELDS_Type == 'X' ) {
                $provider_postfields = arrayToXml( $postfields );
            } //$provider_control_02_CURLOPT_POSTFIELDS_Type == 'X'
            //
            // build and execute the CURL
            // 
            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Making the CURL Call to Token" . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings  ";
            $batch_message = "Making the CURL Call to Token ";
            if ( $runmode != 'Automatic' ) {
                echo "<tr>";
                echo "<td>$batch_code</td>";
                echo "<td>$batch_step</td>";
                echo "<td>$batch_message</td>";
                echo "</tr>";
            } //$runmode != 'Automatic'
            //  set up the array of options 
            //
            $ch = curl_init();
            //
            curl_setopt( $ch, CURLOPT_COOKIEFILE, $cookie_file );
            curl_setopt( $ch, CURLOPT_COOKIEJAR, $cookie_file );
            curl_setopt( $ch, CURLOPT_URL, $provider_token );
            curl_setopt( $ch, CURLOPT_POSTFIELDS, $provider_postfields );
            curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
            curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers );
            //
            //    make the call to CURL
            //
            $data_step_02 = curl_exec( $ch );
            //
            //    see if we get any errors
            //
            if ( curl_errno( $ch ) ) {
                $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - in Curl Call to Token " . PHP_EOL;
                fwrite( $log_open, $txt );
                $batch_code    = " 02 ";
                $batch_step    = "Processing Mappings  ";
                $batch_message = '<font color="#FF0000">Error - in Curl Call to Token';
                if ( $runmode != 'Automatic' ) {
                    echo "<tr>";
                    echo "<td>$batch_code</td>";
                    echo "<td>$batch_step</td>";
                    echo "<td>$batch_message</td>";
                    echo "</tr>";
                } //$runmode != 'Automatic'
                $txt = "#         The Call to CURL resulted in the following error " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         CURL ERROR " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Action to Take " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Check the Mapping record Section 06 for the Provider Control Record" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Check the Mapping record Section 07 for the Provider Control Record" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         Check the Mapping record Section 08 for the Provider Control Record" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         This error is with the actual CURL Options Used and not the reply" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         from the provider which will have its own error in the response" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         The Curl Options that the process builds are as follows " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         CURLOPT_URL        built with Section 06 " . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         CURLOPT_HTTPHEADER built with Section 07" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         CURLOPT_POSTFIELDS built with Section 08" . PHP_EOL;
                fwrite( $log_open, $txt );
                $txt = "#         The process will terminate with this error" . PHP_EOL;
                fwrite( $log_open, $txt );
                $master_error = 1;
            } //curl_errno( $ch )
            //
            //     finally close the curl call
            //
            curl_close( $ch );
        } //$provider_control_curl >= 3
        if ( $master_error != 0 ) {
            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings  ";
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

   $tmessage = ' an error in using the CURL OPTIONS' . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'the CURL process for  Making the CURL Call for Provider Token'  . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'ERROR some problem with the call TO CURL' . PHP_EOL;
    $e_mail   = error_mail( $tmessage,$log_file,$log_text );
    }

           
        } //$master_error != 0
        if ( $master_error == 0 ) {
            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Processing Response from Provider Token" . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings  ";
            $batch_message = "Processing Response from Provider Token";
            if ( $runmode != 'Automatic' ) {
                echo "<tr>";
                echo "<td>$batch_code</td>";
                echo "<td>$batch_step</td>";
                echo "<td>$batch_message</td>";
                echo "</tr>";
            } //$runmode != 'Automatic'
            //
            //  The result of the Authenticate Login is usually going to be a TOKEN to use for the next step 
            // 
            //  process the output of the CURL Process
            //
            if ( $provider_control_08_CURLOPT_POSTFIELDS_Type == 'J' ) {
                $data_step_02 = json_decode( $data_step_02, TRUE );
                $txt          = "# " . date( 'Y-m-d H:m:s' ) . "   Converting Responce from JSON to Array" . PHP_EOL;
                fwrite( $log_open, $txt );
                $batch_code    = " 02 ";
                $batch_step    = "Processing Mappings  ";
                $batch_message = "Converting Responce from JSON to Array";
                if ( $runmode != 'Automatic' ) {
                    echo "<tr>";
                    echo "<td>$batch_code</td>";
                    echo "<td>$batch_step</td>";
                    echo "<td>$batch_message</td>";
                    echo "</tr>";
                } //$runmode != 'Automatic'
            } //$provider_control_08_CURLOPT_POSTFIELDS_Type == 'J'
            //
            //  Process step for DATA FEED
            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Starting 03  -  Data Feed " . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings  ";
            $batch_message = "Starting 03  -  Data Feed";
            if ( $runmode != 'Automatic' ) {
                echo "<tr>";
                echo "<td>$batch_code</td>";
                echo "<td>$batch_step</td>";
                echo "<td>$batch_message</td>";
                echo "</tr>";
            } //$runmode != 'Automatic'
            //
            // get the section [CODE 09] CURL Http Header Lines [Data Feed]
            // these are stored in an array
            //
            //  
            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Reading section [CODE 09] CURL Http Header Lines [Data Feed]" . PHP_EOL;
            fwrite( $log_open, $txt );
            $batch_code    = " 02 ";
            $batch_step    = "Processing Mappings  ";
            $batch_message = "Reading section [CODE 09] CURL Http Header Lines [Data Feed]";
            if ( $runmode != 'Automatic' ) {
                echo "<tr>";
                echo "<td>$batch_code</td>";
                echo "<td>$batch_step</td>";
                echo "<td>$batch_message</td>";
                echo "</tr>";
            } //$runmode != 'Automatic'
            //  set the counter and  mapping category for Feed mapping
            //
            $pcount  = 1;
            $pcat    = 9;
            $headers = array( );
            //
            // loop to read table records 
            //
            while ( $pcount <= $provider_control_03_CURLOPT_HTTPHEADER ) {
                //
                // get all the records from the file
                //
                $sqlg    = "SELECT * from Yeesshh_provider_mapping ";
                $sqlg    = $sqlg . "WHERE provider_master_id         = '$provider_control_id' ";
                $sqlg    = $sqlg . "AND   provider_mapping_category  = '$pcat' ";
                $sqlg    = $sqlg . "AND   provider_mapping_line      = '$pcount' ";
                $resultg = mysqli_query( $connection, $sqlg );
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
                        //
                        $extract1                  = substitute_token( $provider_mapping_code, $data_step_01 );
                        $extract2                  = substitute_token( $provider_mapping_text, $data_step_01 );
                        $headers[ ]                = $extract1 . " " . $extract2;
                        $spos                      = 0;
                        $spos                      = substr_count( $provider_mapping_code, 'Error Token Not Found' );
                        if ( $spos != 0 ) {
                            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Token From Provider Not Found " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $batch_code    = " 02 ";
                            $batch_step    = "Processing Mappings  ";
                            $batch_message = '<font color="#FF0000">Error - Token From Provider Not Found';
                            if ( $runmode != 'Automatic' ) {
                                echo "<tr>";
                                echo "<td>$batch_code</td>";
                                echo "<td>$batch_step</td>";
                                echo "<td>$batch_message</td>";
                                echo "</tr>";
                            } //$runmode != 'Automatic'
                            $txt = "#         Trying to use substitute code " . $provider_mapping_code . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         From mapping code line " . $pcount . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         Action to Take " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         Check the Mapping record Section 09 for the Provider Control Record" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         Correct the mapping code enclosed with the ~ characters" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         If this is correct check then the provider may not have sent the token " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         you may need to re-run the process if the error persists " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         you may need to check with provider what values are expected  " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         The process will terminate with this error" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $master_error = 1;
                        } //$spos != 0
                        $spos = 0;
                        $spos = substr_count( $provider_mapping_text, 'Error Token Not Found' );
                        if ( $spos != 0 ) {
                            $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - Token From Provider Not Found " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $batch_code    = " 02 ";
                            $batch_step    = "Processing Mappings  ";
                            $batch_message = '<font color="#FF0000">Error - Token From Provider Not Found';
                            if ( $runmode != 'Automatic' ) {
                                echo "<tr>";
                                echo "<td>$batch_code</td>";
                                echo "<td>$batch_step</td>";
                                echo "<td>$batch_message</td>";
                                echo "</tr>";
                            } //$runmode != 'Automatic'
                            $txt = "#         Trying to use substitute code " . $provider_mapping_text . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         From mapping code line " . $pcount . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         Action to Take " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         Check the Mapping record Section 09 for the Provider Control Record" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         Correct the mapping code enclosed with the ~ characters" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         If this is correct check then the provider may not have sent the token " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         you may need to re-run the process if the error persists " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         you may need to check with provider what values are expected  " . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $txt = "#         The process will terminate with this error" . PHP_EOL;
                            fwrite( $log_open, $txt );
                            $master_error = 1;
                        } //$spos != 0
                        $pcount++;
                    } //$rowg = $resultg->fetch_assoc()
                } //$resultg->num_rows > 0
            } //$pcount <= $provider_control_03_CURLOPT_HTTPHEADER
            if ( $master_error != 0 ) {
                $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
                fwrite( $log_open, $txt );
                fclose( $log_open );
                $batch_code    = " 02 ";
                $batch_step    = "Processing Mappings  ";
                $batch_message = '<font color="#FF0000">PROCESS TERMINATING FATAL ERROR';
                if ( $runmode != 'Automatic' ) {
                    echo "<tr>";
                    echo "<td>$batch_code</td>";
                    echo "<td>$batch_step</td>";
                    echo "<td>$batch_message</td>";
                    echo "</tr>";
                } //$runmode != 'Automatic'
           if ( $runmode == 'Automatic' ) {

   $tmessage = ' an error in extracting provider responded data ' . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'error mapping a ~ delimited token to '  . PHP_EOL;
    $tmessage = $tmessage . PHP_EOL;
    $tmessage = $tmessage . 'stored data response from provider ' . PHP_EOL;
     $e_mail   = error_mail( $tmessage,$log_file,$log_text );
    }

            } //$master_error != 0
            if ( $master_error == 0 ) {
                //
                // we have enough to execute the download curl 
                //
                // we can open the output file 
                //
                $feed_open = fopen( $batch_file, 'w+' );
                //
                // build and execute the CURL
                // 
                //  set up the array of options 
                //
                $txt       = "# " . date( 'Y-m-d H:m:s' ) . "   Making the CURL Call to Data Feed" . PHP_EOL;
                fwrite( $log_open, $txt );
                $batch_code    = " 02 ";
                $batch_step    = "Processing Mappings  ";
                $batch_message = "Making the CURL Call to Data Feed";
                if ( $runmode != 'Automatic' ) {
                    echo "<tr>";
                    echo "<td>$batch_code</td>";
                    echo "<td>$batch_step</td>";
                    echo "<td>$batch_message</td>";
                    echo "</tr>";
                } //$runmode != 'Automatic'
                $ch = curl_init();
                //
                curl_setopt( $ch, CURLOPT_COOKIEFILE, $cookie_file );
                curl_setopt( $ch, CURLOPT_COOKIEJAR, $cookie_file );
                curl_setopt( $ch, CURLOPT_URL, $provider_feed );
                curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
                curl_setopt( $ch, CURLOPT_CUSTOMREQUEST, 'GET' );
                curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers );
                curl_setopt( $ch, CURLOPT_FILE, $feed_open );
                curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1 );
                //
                //    make the call to CURL
                //
                $data_step_03 = curl_exec( $ch );
                //
                //    see if we get any errors
                //
                if ( curl_errno( $ch ) ) {
                    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Error - in Curl Call to Data Feed " . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $batch_code    = " 02 ";
                    $batch_step    = "Processing Mappings  ";
                    $batch_message = '<font color="#FF0000">Error - in Curl Call to Data Feed ';
                    if ( $runmode != 'Automatic' ) {
                        echo "<tr>";
                        echo "<td>$batch_code</td>";
                        echo "<td>$batch_step</td>";
                        echo "<td>$batch_message</td>";
                        echo "</tr>";
                    } //$runmode != 'Automatic'
                    $txt = "#         The Call to CURL resulted in the following error " . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $txt = "#         CURL ERROR " . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $txt = "#         Action to Take " . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $txt = "#         Check the Mapping record Section 01 for the Provider Control Record" . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $txt = "#         Check the Mapping record Section 09 for the Provider Control Record" . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $txt = "#         This error is with the actual CURL Options Used and not the reply" . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $txt = "#         from the provider which will have its own error in the response" . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $txt = "#         The Curl Options that the process builds are as follows " . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $txt = "#         CURLOPT_URL        built with Section 01 " . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $txt = "#         CURLOPT_HTTPHEADER built with Section 09" . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $txt = "#         The process will terminate with this error" . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $master_error = 1;
                } //curl_errno( $ch )
                //
                //     finally close the curl call
                //
                curl_close( $ch );
                //
                // close the download file
                fclose( $feed_open );
                if ( $master_error != 0 ) {
                    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   PROCESS TERMINATING FATAL ERROR" . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $batch_code    = " 02 ";
                    $batch_step    = "Processing Mappings  ";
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

     $tmessage = ' an error in extracting provider feed data ' . PHP_EOL;
        $tmessage = $tmessage . PHP_EOL;
        $tmessage = $tmessage . 'The details are as follows -:' . PHP_EOL;
        $tmessage = $tmessage . PHP_EOL;
        $tmessage = $tmessage . 'CURL ERROR  '  . PHP_EOL;
        $tmessage = $tmessage . PHP_EOL;
        $tmessage = $tmessage . 'when tyring tp get the feed data ' . PHP_EOL;
        $e_mail   = error_mail( $tmessage,$log_file,$log_text );
        }

                   
                } //$master_error != 0
                if ( $master_error == 0 ) {
                    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Processing Response from Data Feed" . PHP_EOL;
                    fwrite( $log_open, $txt );
                    $batch_code    = " 02 ";
                    $batch_step    = "Processing Mappings  ";
                    $batch_message = "Processing Response from Data Feed";
                    if ( $runmode != 'Automatic' ) {
                        echo "<tr>";
                        echo "<td>$batch_code</td>";
                        echo "<td>$batch_step</td>";
                        echo "<td>$batch_message</td>";
                        echo "</tr>";
                    } //$runmode != 'Automatic'
                    //
                    //  if the file downloaded was a json format 
                    //  convert to a csv file 
                    //
                    if ( $provider_control_data == 'J' 
                         and $provider_control_id != 6 
                         and $provider_control_id != 16) {
                        $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Converting JSON file to CSV file" . PHP_EOL;
                        fwrite( $log_open, $txt );
                        $batch_code    = " 02 ";
                        $batch_step    = "Processing Mappings  ";
                        $batch_message = "Converting JSON file to CSV file";
                        if ( $runmode != 'Automatic' ) {
                            echo "<tr>";
                            echo "<td>$batch_code</td>";
                            echo "<td>$batch_step</td>";
                            echo "<td>$batch_message</td>";
                            echo "</tr>";
                        } //$runmode != 'Automatic'
                        // Read JSON file
                        $json      = file_get_contents( $batch_file );
                        //Decode JSON
                        $json_data = json_decode( $json); 
                        $provider_control_03_CURLOPT_RESULT_Json = substitute_data($provider_control_03_CURLOPT_RESULT_Json);
//
// 10-12-2019 Leslie Jarrett add code to use substitution date as per the 
// Inspiritum 16 feed 
// {"2019-11-15":{"requests":359000,"wins":"2331","impressions":"0","clicks":"2103","spent":"17.36200000"}}
//
                        $provider_control_03_CURLOPT_RESULT_Json = substitute_data($provider_control_03_CURLOPT_RESULT_Json);
                       if ( substr( $provider_control_03_CURLOPT_RESULT_Json, 0, 2 ) == "T:" ) {
                        $provider_control_03_CURLOPT_RESULT_Json = substr( $provider_control_03_CURLOPT_RESULT_Json, 2 );
                          } 
                       if ( substr( $provider_control_03_CURLOPT_RESULT_Json, 0, 2 ) == "D:" ) {
                        $provider_control_03_CURLOPT_RESULT_Json     = substr( $provider_control_03_CURLOPT_RESULT_Json, 2 );
                          } 
                		$records_arr = $json_data->$provider_control_03_CURLOPT_RESULT_Json;
                
		                $fp = fopen($csv_file, 'w');
		                $i = 0;
                		foreach ($records_arr as $record) {
 			            $record_arr = array();
			            foreach ($record as $value) {
				        $record_arr[] = $value;
			            }
			            if($i == 0){
				        fputcsv($fp, array_keys((array)$record));
			            }			
			            fputcsv($fp, array_values($record_arr));
			            $i++;
                		}
		                fclose($fp);      
                    $batch_file = $csv_file;
                    } //$provider_control_data == 'J'
                    if ( $provider_control_data == 'J' 
                         and $provider_control_id == 16) {
                        $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Converting JSON file to CSV file" . PHP_EOL;
                        fwrite( $log_open, $txt );
                        $batch_code    = " 02 ";
                        $batch_step    = "Processing Mappings  ";
                        $batch_message = "Converting JSON file to CSV file";
                        if ( $runmode != 'Automatic' ) {
                            echo "<tr>";
                            echo "<td>$batch_code</td>";
                            echo "<td>$batch_step</td>";
                            echo "<td>$batch_message</td>";
                            echo "</tr>";
                        } //$runmode != 'Automatic'
                        // Read JSON file
                        $json      = file_get_contents( $batch_file );
                        //Decode JSON
                        $json_data = json_decode( $json); 
                        $provider_control_03_CURLOPT_RESULT_Json = substitute_data($provider_control_03_CURLOPT_RESULT_Json);
//
// 10-12-2019 Leslie Jarrett add code to use substitution date as per the 
// Inspiritum 16 feed 
// {"2019-11-15":{"requests":359000,"wins":"2331","impressions":"0","clicks":"2103","spent":"17.36200000"}}
//
                        $provider_control_03_CURLOPT_RESULT_Json = substitute_data($provider_control_03_CURLOPT_RESULT_Json);
                       if ( substr( $provider_control_03_CURLOPT_RESULT_Json, 0, 2 ) == "T:" ) {
                        $provider_control_03_CURLOPT_RESULT_Json = substr( $provider_control_03_CURLOPT_RESULT_Json, 2 );
                          } 
                       if ( substr( $provider_control_03_CURLOPT_RESULT_Json, 0, 2 ) == "D:" ) {
                        $provider_control_03_CURLOPT_RESULT_Json     = substr( $provider_control_03_CURLOPT_RESULT_Json, 2 );
                          } 
		                $json         = file_get_contents( $batch_file );
		                $json_data    = json_decode( $json); 
		                $fp = fopen($csv_file, 'w');			
		            $csvheaders = array();
		            $csvheaders[] = 'country';
		            $csvheaders[] = 'requests';
		            $csvheaders[] = 'wins';
		            $csvheaders[] = 'impressions';
		            $csvheaders[] = 'clicks';
		            $csvheaders[] = 'spent';
		            fputcsv($fp, $csvheaders);
		            $csvline      = array();
		            $csvline[]    = 'RU';
		            $records_arr  = $json_data->$provider_control_03_CURLOPT_RESULT_Json;
		            $subcode      = 'requests';					
		            $requests     = $records_arr->$subcode;
		            $csvline[]    = $requests;
		            $subcode      = 'wins';					
		            $wins         = $records_arr->$subcode;
		            $csvline[]    = $wins;
		            $subcode      = 'impressions';				
		            $impressions  = $records_arr->$subcode;
		            $csvline[]    = $impressions;
		            $subcode      = 'clicks';					
		            $clicks       = $records_arr->$subcode;
		            $csvline[]    = $clicks;
		            $subcode      = 'spent'; 					
		            $spent        = $records_arr->$subcode;
		            $csvline[]    = $spent;
		            fputcsv($fp, $csvline);
		            fclose($fp);      
                    $batch_file = $csv_file;
                    } //$provider_control_data == 'J'
                    if ( $provider_control_data == 'J' and $provider_control_id == 6 ) {
                        $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Converting JSON file to CSV file" . PHP_EOL;
                        fwrite( $log_open, $txt );
                        $batch_code    = " 02 ";
                        $batch_step    = "Processing Mappings  ";
                        $batch_message = "Converting JSON file to CSV file";
                        if ( $runmode != 'Automatic' ) {
                            echo "<tr>";
                            echo "<td>$batch_code</td>";
                            echo "<td>$batch_step</td>";
                            echo "<td>$batch_message</td>";
                            echo "</tr>";
                        } //$runmode != 'Automatic'
                        // Read JSON file
//
// special json decode for Adstech 6
// 
// they have only one line to report and it is in the header section as seperate array for ecah value.  The country will be set as DE for Germany 
//{"reporting-period":{"from":"2019-10-08","to":"2019-10-08"},"reporting-time-zone":"pst","total-received":374,"total-approved":293,"revenue":"66.53","
//
//"total-approved": 293,  > net_clicks
//
//"revenue": "66.53", > net_revenue
//
// GEO > DE
                        $json         = file_get_contents( $batch_file );
                        $json_data    = json_decode( $json); 
                        $fp = fopen($csv_file, 'w');		
                        $csvheaders = array();
                        $csvheaders[] = 'country';
                        $csvheaders[] = 'total-approved';
                        $csvheaders[] = 'revenue-in-currency';
                        fputcsv($fp, $csvheaders);
                        $csvline      = array();
                        $csvline[]    = 'DE';
                        $subcode      = 'total-approved';
                        $json         = file_get_contents( $batch_file );
                        $json_data    = json_decode( $json); 					
                        $clicks       = $json_data->$subcode;
                        $csvline[]    = $clicks;
                        $subcode      = 'revenue-in-currency';
                        $json         = file_get_contents( $batch_file );
                        $json_data    = json_decode( $json); 					
                        $revenue      = $json_data->$subcode;
                        $csvline[]    = $revenue;
                        fputcsv($fp, $csvline);
                        fclose($fp);      
                    $batch_file = $csv_file;
                    } //$provider_control_data == 'J'  
					if ( $provider_control_data == 'X' ) {
						$txt = "# " . date( 'Y-m-d H:m:s' ) . "   Converting XML file to CSV file" . PHP_EOL;
						fwrite( $log_open, $txt );
						$batch_code    = " 02 ";
						$batch_step    = "Processing Mappings  ";
						$batch_message = "Converting XML file to CSV file";
						if ( $runmode != 'Automatic' ) {
							echo "<tr>";
							echo "<td>$batch_code</td>";
							echo "<td>$batch_step</td>";
							echo "<td>$batch_message</td>";
							echo "</tr>";
						} //$runmode != 'Automatic'
//
// code to output an xml file to csv
//
// set up the parameters to get the csv field names 
//
   $pcount = 1;
   $pcat = 2;
//
// build an array of csv column headers from the mapping records 
//
   $csv_columns          = array();
//
// loop to read table records 
//
   while ( $pcount <= $provider_control_file ) {
//
// get all the records from the file
//
	$sqlg    = "SELECT * from Yeesshh_provider_mapping ";
	$sqlg    = $sqlg . "WHERE provider_master_id         = '$provider_control_id' ";
	$sqlg    = $sqlg . "AND   provider_mapping_category  = '$pcat' ";
	$sqlg    = $sqlg . "AND   provider_mapping_line      = '$pcount' ";
	$resultg = mysqli_query( $connection, $sqlg );
//
// If data has been found
//
	if ( $resultg->num_rows > 0 ) {
		while ( $rowg = $resultg->fetch_assoc() ) {
			$provider_mapping_code     = $rowg[ 'provider_mapping_code' ];
//
// store the csv field name into the array 
//
		$csv_columns[] = $provider_mapping_code;
		}
	} 
	$pcount++;
} 
// 
// get the contents of the xml file 
//
        $xmlfile = file_get_contents($batch_file); 
//
// convert xml string into an object
//
	    $xmlobject = simplexml_load_string($xmlfile);
// 
//  convert into json
//
	    $jsonformat  = json_encode($xmlobject);
// 
//  convert into associative array
//
	    $decode_array  = json_decode($jsonformat, true);
//
//  open the csv file
//
        $fp = fopen($csv_file, 'w');
//
//  output the column headers
//
		fputcsv($fp, $csv_columns);
//
//  output the array data to the csv file

		foreach ($decode_array as $decode_array_1) {
			foreach($decode_array_1 as $decode_array_2){
				foreach($decode_array_2 as $decode_array_result){
					fputcsv($fp,$decode_array_result,",");
				}
			}
		}		fclose($fp);    
					$batch_file = $csv_file;
} //$provider_control_data == 'X'
                    //  
                    //  Closing If Conditions on $master_error 
                    //
                } 
            }//$master_error == 0
            } //$master_error == 0
        } //$master_error == 0
    } //$master_error == 0
} //$master_error == 0
//  
//  end of the batch run  will be in main program 
if($master_error == 0 ) {
$txt = "############################################################################" . PHP_EOL;
fwrite( $log_open, $txt );
$txt           = "# " . date( 'Y-m-d H:m:s' ) . "   End of Processing Data Feed " . PHP_EOL;
$batch_code    = " 02 ";
$batch_step    = "Processing Mappings  ";
$batch_message = "End of Processing Data Feed";
if ( $runmode != 'Automatic' ) {
    echo "<tr>";
    echo "<td>$batch_code</td>";
    echo "<td>$batch_step</td>";
    echo "<td>$batch_message</td>";
    echo "</tr>";
} //$runmode != 'Automatic'
fwrite( $log_open, $txt );
$txt = "############################################################################" . PHP_EOL;
fwrite( $log_open, $txt );
//
// build and process array of data using the special file for each provider 
//
$php_file = 'Yeesshh_Special_Csv_Processing_';
$php_file = $php_file . $provider_control_id;
$php_file = $php_file . '.';
$php_file = $php_file . "php";
require __DIR__ . DIRECTORY_SEPARATOR . $php_file;
}
?>