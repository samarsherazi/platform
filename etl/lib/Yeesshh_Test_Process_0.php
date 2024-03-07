<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Test_Process_0.php
// This script tests a provider feed from the Mapping and substitute tables
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 15-10-2019
// ******************************************************************
//
// Initialise the connection to the database and check that it is operational
//
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
// Get the selected Provider Id
//
$provider_control_id = '';
if ( isset( $_GET[ "provider_remote_feed_id" ] ) )
    {
    $provider_remote_feed_id = $_GET[ "provider_remote_feed_id" ];
    } 
?>
<!doctype html>
<title>Yeesshh Provider Mapping Test</title>
</head>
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
        <h1 style="font-size:30px">Results of ETL Provider Feed Mapping Test </h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<?php
if ( $provider_remote_feed_id == '' )
    {
?> 
    <form   action          ="<?php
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
    //
    // start of conditional code if we have received a Provider Id
    // this is the master condtitional code and is in operation until the end
    // of the test process
    //
    } //$mapping_provider_id == ''
if ( $provider_remote_feed_id != '' )
    {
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
//
// set up standard variables for this process 
//
//  This will already be done at the start of the batch process so we can copy this code out 
//
    error_reporting( E_ALL );
//
//  folder name 
//
    $process_folder = "yeesshh_Mapping_Tests";
// 
//  file name for files 
//
    $process_file_name = "MappingTest";
//
//  will ne batch number in full system 
//  will be remote-feed-id for the test system

    $process_id = '';
//
//  runmode
//  set to Manual for display on screen 

        $runmode = 'Test';
//
//  log header text 
//
   $log_header = 'Testing Provider Data Feed Only' ;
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
        $sqla = $sqla . " WHERE provider_control_id = '$provider_remote_feed_id' limit 1";
        } //$provider_list == "Daily"
 
    $result = mysqli_query( $connection, $sqla );
    if ( $result->num_rows > 0 )
        {
        while ( $row = $result->fetch_assoc() )
            {
            $provider_control_id                          = $row[ 'provider_control_id' ];
            $provider_control_name                        = $row[ 'provider_control_name' ];
            $provider_control_master_id                   = $row[ 'provider_control_master_id' ];
            $provider_control_id_name         			  = $row[ 'provider_control_id_name' ];             	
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
            $process_id = $provider_remote_feed_id;
            }
        }
//
// create the folder and file name for the log file
//
    $log_file = $process_folder . DIRECTORY_SEPARATOR;
    $log_file = $log_file . $process_file_name.'_';
    $log_file = $log_file . $process_id;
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
        $txt = "# Process ID      " .$process_id . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Process Name    "   .$provider_control_name . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Process Mode    "   .$runmode . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Remote Feed Id  " .$provider_remote_feed_id . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Provider Name   " .$provider_control_id_name . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "############################################################################" . PHP_EOL;
        fwrite($log_open, $txt );
    //
    $test_code    = " 00 ";
    $test_step    = "Initiate The Mapping Test ";
    $test_message = "Start Of the Test ";
    echo "<tr>";
    echo '<td width="5%">'.$test_code.'</td>';
    echo '<td width="15%">'.$test_step.'</td>';
    echo '<td width="80%">'.$test_message.'</td>';
    echo "</tr>";
    require_once __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_Batch_Process_2.php";
    $line_counter = count($csvdata);
    $test_code    = " 05 ";
    $test_step    = "Mapping Test complete ";
    $test_message = "Number of CSV lines  " .$line_counter;
    echo "<tr>";
    echo "<td>$test_code</td>";
    echo "<td>$test_step</td>";
    echo "<td>$test_message</td>";
    echo "</tr>";
    $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Number of CSV lines  ".$line_counter . PHP_EOL;
    fwrite( $log_open, $txt );
        $test_code    = " 05 ";
        $test_step    = "Mapping Test complete ";
        $test_message = "End Of Process ";
        echo "<tr>";
        echo "<td>$test_code</td>";
        echo "<td>$test_step</td>";
        echo "<td>$test_message</td>";
        echo "</tr>";
        $txt = "# " . date( 'Y-m-d H:m:s' ) . "   Process Finished" . PHP_EOL;
        fwrite( $log_open, $txt );
        $txt = "############################################################################" . PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "# Yeesshh - ETL Processing Log CLOSED ". PHP_EOL;
        fwrite($log_open, $txt );
        $txt = "############################################################################" . PHP_EOL;
        fwrite($log_open, $txt );
        fclose( $log_open );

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

