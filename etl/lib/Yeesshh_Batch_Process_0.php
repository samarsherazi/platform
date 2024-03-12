<?php
session_start();

// ******************************************************************
// PHP script yeesshh_Batch_Process_0.php
// This script runs a the BAtch process for a remote feed 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
//
// Initialise the connection to the database and check that it is operational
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
ini_set('memory_limit', '2048M');
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
set_time_limit(1200);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* Exception class. */
require __DIR__ . DIRECTORY_SEPARATOR ."PHPMailer". DIRECTORY_SEPARATOR ."src". DIRECTORY_SEPARATOR ."Exception.php";
/* The main PHPMailer class. */
require __DIR__ . DIRECTORY_SEPARATOR ."PHPMailer". DIRECTORY_SEPARATOR ."src". DIRECTORY_SEPARATOR ."PHPMailer.php";
/* SMTP class, needed if you want to use SMTP. */
require __DIR__ . DIRECTORY_SEPARATOR ."PHPMailer". DIRECTORY_SEPARATOR ."src". DIRECTORY_SEPARATOR ."SMTP.php";
/* ... */
//
// Get the selected Provider remote feed Id ,Run Mode , Tolerance Override and Process mode
//
$provider_control_id = '';
$runmode           = '';
$tolerance         = '';
$process           = '';
//
// get the values from the calling string
//
if ( isset( $_GET[ "provider" ] ) ) {
    $provider_control_id = $_GET[ "provider" ];
} 
if ( isset( $_GET[ "mode" ] ) ) {
    $runmode = $_GET[ "mode" ];
} 
if ( isset( $_GET[ "tolerance" ] ) ) {
    $tolerance = $_GET[ "tolerance" ];
} 
if ( isset( $_GET[ "process" ] ) ) {
    $process = $_GET[ "process" ];
} 
if($runmode == ''){
  $runmode = 'Automatic';
}
//
// send an error e-mail
//
function error_mail( $tmessage, $tlogfile,$logtext, $subject_prefix = "" ) {
$mail = new PHPMailer(TRUE);
// set up standard start of message 
$smessage = '****** IMPORTANT - MESSAGE GENERATED FROM REMOTE FEED INTEGRATION ******' . PHP_EOL;
$smessage = $smessage . PHP_EOL;
$smessage = $smessage . 'The Yeesshh Remote Provider Data Import system has reported';
//
// add in the variable message text 
//
$smessage = $smessage . $tmessage;
/* Open the try/catch block. */
try {
    /* Set the mail sender. */
    $mail->setFrom('tech@yeesshh.com', 'Tech - Yeesshh.com');

    /* Add a recipient. */
       //$mail->addAddress('lesmar@intnet.mu', 'Leslie ');
       //$mail->addAddress('tech@yeesshh.com', 'Tech - Yeesshh.com');
$mail->addAddress('fabricio@yeesshh.com', 'Tech - Yeesshh.com');    
       //$mail->addAddress('publisher@yeesshh.com', 'Publisher - Yeesshh.com');
    /* Set the subject. */
    if($subject_prefix != ""){
      $subject_prefix = "$subject_prefix: ";
    }

    $mail->Subject = "ADN ".$subject_prefix.'Remote Provider Data Import Error Message';

    /* Set the mail message body. */
    $mail->Body = $smessage;
    $mail->AddAttachment( $tlogfile ,$logtext);
    /* Finally send the mail. */
    $mail->send();
}
catch (Exception $e)
{
    /* PHPMailer exception. */
    echo $e->errorMessage();
}
catch (\Exception $e)
{
    /* PHP exception (note the backslash to select the global namespace Exception class). */
    echo $e->getMessage();
}
}
if ( $runmode != 'Automatic"' ) {
?>
 <!doctype html>
 <title>Yeesshh Provider Manual Batch Run</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
}
.background-image {
    clear: both;
    padding: 0px;
    margin: 0px;
    background-image: url('yeessshh_bg.jpg');
    background-color: #cccccc;
    height: 200px;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    position: relative;
}
.background-logo {    
background-image: url('logo.png'); 
background-repeat: no-repeat;
background-size: cover;
padding: 0px;
margin: 0px;
width: 200px;
height: 50px;
}
.background-text {
    text-align: center;
    position: absolute;
    top: 40%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: black;
}           
.scroll-table{
    height: 360px; 
    overflow:auto;
}
#yeesshh-table-outer {
    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 100%;
}

#yeesshh-table-outer td, #yeesshh-table-outer th {
    border: 1px solid #ddd;
    padding: 8px;
}

#yeesshh-table-outer tr:nth-child(even){background-color: #f2f2f2;}

#yeesshh-table-outer tr:hover {background-color: #ddd;}

#yeesshh-table-outer th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #4CAF50;
    color: white;
}
#yeesshh-table-header {
    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 100%;
}

#yeesshh-table-header td, #yeesshh-table-header th {
    border: 1px solid #ddd;
    padding: 8px;
}

#yeesshh-table-header tr:nth-child(even){background-color: #f2f2f2;}

#yeesshh-table-header tr:hover {background-color: #ddd;}

#yeesshh-table-header th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #4CAF50;
    color: white;
}
#yeesshh-table-row {
    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 100%;
}

#yeesshh-table-row td, #yeesshh-table-row th {
    border: 1px solid #ddd;
    padding: 8px;
}

#yeesshh-table-row tr:nth-child(even){background-color: #f2f2f2;}

#yeesshh-table-row tr:hover {background-color: #ddd;}

#yeesshh-table-row th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #4CAF50;
    color: white;
}

input[type=text], select {
    width: 100%;
    padding: 12px 20px;
    margin: 8px 0;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

input[type=submit] {
    width: 100%;
    background-color: #4CAF50;
    color: white;
    padding: 14px 20px;
    margin: 8px 0;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

input[type=submit]:hover {
    background-color: #45a049;
}
.div-form {
    border-radius: 5px;
    background-color: #f2f2f2;
    padding: 20px;
}
</style>
</head>
 <body>
<div class="background-image">
   <div class="background-logo"> 
    </div>
    <div class="background-text">
        <h1 style="font-size:30px">Detail log of ETL Provider Batch </h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<?php
if ( $provider_control_id == '' )
    {
?> 
    <form   action      3    ="<?php
                            echo $menu;
                            ?>" 
            method          ="post" 
     > 
     <input type            ="submit" 
            value           ="Return to Menu " 
     > 
<table id="yeesshh-table">
 <tr>
 <td>No Provider Selected </td>
 </tr>
 </table>
 </form>
<?php
    } 
if ( $provider_control_id != '' ) 
   {
  
    if ( $runmode != 'Automatic"' ) {
?>
<table id="yeesshh-table-outer">
    <tr>
        <td> 
            <table id="yeesshh-table-header">
                <tr>
                <th style="width:5%">Step Code</th>
                <th style="width:15%">Step Name</th>
                <th style="width:80%">Message</th> 
                </tr>
            </table>
        </td>
    </tr>
     <tr>
        <td>
           <div class="scroll-table">
          <table id="yeesshh-table-row">
<?php
    } 
//
//  set up a master error switch 
  
    $master_error  = 0;
//
//
// set up standard variables for this process 
//
//  This will already be done at the start of the batch process so we can copy this code out 
//
  error_reporting( E_ALL );
//
//  folder name 
//
  $process_folder = "yeesshh_Batch_Downloads";
// 
//  file name for files 
//
  $process_file_name = "ProviderBatch";
//
//  will ne batch number in full system 
//  will be remote-feed-id for the test system

  $process_id = '';
//
//
//  log header text 
//
   $log_header = 'FuLL Batch Run with Data Processing' ;
   $log_text = 'Batch Run Log File ';
//
// Check if the directory with the name already exists
//
  if ( !is_dir( $process_folder ) ) {
//
// Create our directory if it does not exist
//
    mkdir( $process_folder );
  } 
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
      $provider_control_status                      = $row[ 'provider_control_status' ];
      $provider_control_message                     = $row[ 'provider_control_message' ];
      }
    }
  //
  // create the batch file and process log
  //
    require_once __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Process_1.php";
    $process_id = $batch_header_id;

  //
  // build the feed mapping and download the data if we have no errors
  //
  if($master_error  == 0) {
    require_once __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Process_2.php";
  }
  //
  // process the data feed csv file now if we have no errors
  //
  if($master_error  == 0) {
    require_once __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Process_3b.php";
  }
  //
  // create the batch header totals 
  //
  if($master_error  == 0) {
    require_once __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Process_4.php";
  }
  //
  // process the tolerance checking  
  //
  if($master_error  == 0) {
    require_once __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Process_5.php";
  }

  //
  // create the import feed data files 
  //
  if($master_error  == 0) {
    require_once __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Process_6.php";
  } 
  //
  // Close the batch if no errors 
  //
  if($master_error  == 0) {
    require_once __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Process_9.php";
  } 
  //
  }
  if ( $runmode != 'Automatic' ) {
?>
                 </table>  
             </div>
        </td>
    </tr>
</table>
<div        class           ="div-form"> 
    </form>
    <form   action          ="<?php
                            echo $menu;
                            ?>" 
            method          ="post" 
     > 
     <input type            ="submit" 
            value           ="Return to Menu " 
     > 
     </form>
 </div>
 </body>
</html>
<?php
}
      } //$runmode != 'Automatic"'
?>