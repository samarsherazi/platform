<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Manual_Batch_Override.php
// This script selects a provider for running a Manual Batch 
// with a Tolerance override 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 25-09-2019
// ******************************************************************
//
// Initialise the connection to the database and check that it is operational
//
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
set_time_limit(300);
//
if ( isset( $_REQUEST[ 'providerselected' ] ) )
    {
    $providerselected =  $_REQUEST[ 'providerselected' ];
    }
//
$self = $_SERVER[ 'PHP_SELF' ];
?>
 <!doctype html>
 <title>Yeesshh Provider Manual Batch</title>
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
        <h1 style="font-size:30px">ETL Provider Manual Feed Batch Tolerance Override</h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<div        class           ="div-form"> 
    <form   action          ="Yeesshh_Manual_Batch_Override.php" 
            method          ="post"
    >
    <label  for             ="providerselected">Selection Type:</label>
    <select id              ="providerselected" 
            name            ="providerselected"
            onChange        ="this.form.submit()"
    >
                            <?php
                            if ( !isset( $providerselected ) )
                            $providerselected ==  "---";
                            ?>
                            <?php
                            if ( $providerselected ==  "---" ) {
                                echo '<option value="___" selected>Make Selection</option>';
                            }
                            else {
                                echo '<option value="___">Make Selection</option>';
                            }
                            if ( $providerselected == "All" ) {
                                echo '<option value="All" selected>All</option>';
                            }
                            else {
                            echo '<option value="All">All</option>';
                            }
                            if ( $providerselected == "Hourly" ) {
                                echo '<option value="Hourly" selected>Hourly</option>';
                            }
                            else {
                            echo '<option value="Hourly">Hourly</option>';
                            }
                            if ( $providerselected == "Daily" ) {
                                echo '<option value="Daily" selected>Daily</option>';
                            }
                            else {
                            echo '<option value="Daily">Daily</option>';
                            }
                            ?> 
    </select>
</form>
 <br/>
<table id="yeesshh-table-outer">
  <tr>
     <td> 
        <table id="yeesshh-table-header">
          <tr>
            <th style="width:20%">Remote Feed ID</th>
            <th style="width:30%">Name</th> 
            <th style="width:25%">Frequency</th> 
            <th style="width:25%">Data</th>
          </tr>
        </table>
     </td>
  </tr>
    <tr>
     <td>
         <div class="scroll-table">
         <table id="yeesshh-table-row">
<?php
if ( isset( $_REQUEST[ 'providerselected' ] ) )
    {
    $provider_list = $_REQUEST[ 'providerselected' ];
//
//  Control record   Yeesshh_provider_control
//
//  #   Name                                        Type                Comments	
//  1   provider_control_id                         smallint(6)         Provider Id		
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
    // Case 1 - All Providers
    //
    if ( $provider_list == "All" )
        {
        $sqla = "SELECT * from Yeesshh_provider_control ";
        $sqla = $sqla . " WHERE provider_control_status = 'A' ";
        $sqla = $sqla . " ORDER BY provider_control_id ";
        } //$provider_list == "All"
    //
    // Case 2 - Hourly Providers
    //
    if ( $provider_list == "Hourly" )
        {
        $sqla = "SELECT * from Yeesshh_provider_control ";
        $sqla = $sqla . " WHERE provider_control_status = 'A' ";
        $sqla = $sqla . " AND provider_control_frequency = 'H' ";
        $sqla = $sqla . " ORDER BY provider_control_id";
        } //$provider_list == "Hourly"
    //
    // Case 3 - Hourly Providers
    //
    if ( $provider_list == "Daily" )
        {
        $sqla = "SELECT * from Yeesshh_provider_control ";
        $sqla = $sqla . " WHERE provider_control_status = 'A' ";
        $sqla = $sqla . " AND provider_control_frequency = 'D' ";
        $sqla = $sqla . " ORDER BY provider_control_id";
        } //$provider_list == "Daily"
 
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
            if($provider_control_frequency  == 'D'){
                $provider_control_frequency  = 'Daily';
            }
            if($provider_control_frequency  == 'H'){
                $provider_control_frequency  = 'Hourly';
            }
            if($provider_control_data  == 'C'){
                $provider_control_data  = 'Csv File';
            }
            if($provider_control_data  == 'J'){
                $provider_control_data  = 'Json File';
            }
            if($provider_control_data  == 'X'){
                $provider_control_data  = 'Xml File';
            }
 // set additional features for rhe batch process
//
// set the running mode to Manual - this means we get the visual list of steps etc on the screen
//
            $runmode = 'Manual';
// 
// set the Tolerance Override switch to 'Y' as we want the tolerance checking to be done 
//    
            $tolerance = "Y";
//
// set the Process Switch to '0' as we want the complete batch processing to be made 
// This is used also when you want to re-start a suspended BATCH 
//
            $process = "0";
//
// set the batch number to '0' as we want the complete batch processing to be made 
// This is used also when you want to re-start a suspended BATCH you set the batch number 
//
            $batchnumber = "0";
            echo "<tr>";
            echo '<td width="20%">'."<a href='Yeesshh_Batch_Process_0.php?provider=$provider_control_id &mode=$runmode&tolerance=$tolerance&process=$process&batchnumber=$batchnumber'>$provider_control_id  </a></td>";
            echo '<td width="30%">'."$provider_control_name</td>";
            echo '<td width="25%">'."$provider_control_frequency</td>";
            echo '<td width="25%">'."$provider_control_data</td>";            } //$row = $result->fetch_assoc()
        } //$result->num_rows > 0
    } //isset( $_REQUEST[ '$providerselected' ] )
?>
                </table>  
             </div>
        </td>
    </tr>
</table> 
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
 