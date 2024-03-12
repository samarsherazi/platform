<?php
session_start();
// ******************************************************************
// PHP script yeesshh_Batch_Enquiry_Detail.php
// This script shows a Batch in more detail
// Client   Yeesshh
// Author   Leslie Jarrett
// Version  1.0
// Date     30-09-2019
// ******************************************************************
//
//  Initialise the connection to the database and check that it is operational
//
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
// Get the selected Provider Id
//
$batch_provider_id = '';
if ( isset( $_GET[ "batch_header_id" ] ) ) {
    $batch_header_id = $_GET[ "batch_header_id" ];
} //isset( $_GET[ "batch_header_id" ] )
?>
<!doctype html>
<title>Yeesshh Batch Detail Enquiry</title>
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
        <h1 style="font-size:30px">ETL Provider Batch Summary Details</h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<?php
if ( $batch_header_id == '' )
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
 <td>No Batch Record Selected </td>
 </tr>
 </table>
 </form>

<?php
} //$batch_header_id == ''
//
// start of conditional code if we have received a Batch Number
// this is the master condtitional code and is in operation until the end
// of the batch enquiry process
//
if ( $batch_header_id != '' ) {
?>
<table id="yeesshh-table-outer">
    <tr>
        <td> 
            <table id="yeesshh-table-header">
                <tr>
                <th style="width:30%">Item Description</th>
                <th style="width:70%">Item Details</th>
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
    // get the batch number we have just created
    //
    $sqla   = "SELECT *  from Yeesshh_batch_header ";
    $sqla   = $sqla . "WHERE  		batch_header_id 	=      '$batch_header_id' ";
    $result = mysqli_query( $connection, $sqla );
    //
    // If data has been found
    //
    if ( $result->num_rows > 0 ) {
        while ( $row = $result->fetch_assoc() ) {
            $batch_header_id                  = $row[ 'batch_header_id' ];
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
            $foundb                           = 'Y';
            echo "<tr>";
            echo '<td width="30%">'."Batch Number</td>";
            echo '<td width="70%">'."$batch_header_id </td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Batch Type</td>";
            if ( $batch_header_type == 'M' ) {
                echo "<td>Manual Batch</td>";
            } //$batch_header_type == 'M'
            if ( $batch_header_type == 'A' ) {
                echo "<td>Automatic Batch</td>";
            } //$batch_header_type == 'A'
            echo "</tr>";
            echo "<tr>";
            echo "<td>Mapping Id Used</td>";
            echo "<td>$batch_header_mapping_id </td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Mapping Id Name</td>";
            echo "<td>$batch_header_mapping_name</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Provider Id</td>";
            echo "<td>$batch_header_provider_id</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Provider Id Name</td>";
            echo "<td>$batch_header_provider_name</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Provider Feed Used</td>";
            echo "<td>$batch_header_provider_feed</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Batch Date </td>";
            $new_datetime = DateTime::createFromFormat( "Y-m-d H:i:s", $batch_header_batch_time );
            $batch_date   = $new_datetime->format( 'Y-m-d ' );
            $batch_time   = $new_datetime->format( 'H:i:s' );
            echo "<td>$batch_date</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Batch Time </td>";
            echo "<td>$batch_time</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Provider Feed Date </td>";
            $new_datetime = DateTime::createFromFormat( "Y-m-d", $batch_header_feed_date );
            $feed_date    = $new_datetime->format( 'Y-m-d ' );
            echo "<td>$feed_date</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Feed Hour From</td>";
            echo "<td>$batch_header_hour_from </td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Feed Hour To</td>";
            echo "<td>$batch_header_hour_to </td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Batch Section Code</td>";
            echo "<td>$batch_header_status_code </td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Batch Section Information</td>";
            echo "<td>$batch_header_status_info</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Batch Status</td>";
            if ( $batch_header_status_flag == 'S' ) {
                echo "<td>Batch is suspended due to errors or not yet complete</td>";
            } //$batch_header_status_flag == 'S'
            if ( $batch_header_status_flag == 'C' ) {
                echo "<td>Batch has been fully completed</td>";
            } //$batch_header_status_flag == 'C'
            echo "</tr>";
            echo "<tr>";
            echo "<td>Tolerance Check Override </td>";
            echo "<td>$batch_header_override_tolerance</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Batch Detail Summary</td>";
            echo "<td>Below are the totals from all the batch detail lines </td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Total Lines in the batch </td>";
            echo "<td>$batch_header_line</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Total Gross Impressions </td>";
            echo "<td>$batch_header_gross_impressions</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Total Gross Revenue </td>";
            echo "<td>$batch_header_gross_revenue</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Net Impressions </td>";
            echo "<td>$batch_header_net_impressions</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Net Revenue </td>";
            echo "<td>$batch_header_net_revenue</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Invalid Impressions </td>";
            echo "<td>$batch_header_invalid_impressions</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Invalid Revenue </td>";
            echo "<td>$batch_header_invalid_revenue</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td></td>";
            echo "<td></td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>Available Selection </td>";
            echo "<td>Click the next action </td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td></td>";
            echo "<td></td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>View Batch Line Details  </td>";
            echo '<td> '."<a href='Yeesshh_Batch_Enquiry_Line.php?batch_header_id=$batch_header_id'>Batch Lines </a></td>";
            echo "</tr>";
            if ( $batch_header_status_flag == 'S' ) {
            echo "<tr>";
            echo "<td>Delete Suspended Batch </td>";
            echo '<td> '."<a href='Yeesshh_Batch_Delete.php?batch_header_id=$batch_header_id'>Batch Delete </a></td>";
            echo "</tr>";
            }
        } //$row = $result->fetch_assoc()
    } //$result->num_rows > 0
    if ( $foundb == 'N' ) {
    } //$foundb == 'N'
    //
    // closing off final conditional code
    // this is at the start if running this not from the menu
    // if($batch_header_id != '')
} //$batch_header_id != ''
?>
                </table>  
             </div>
        </td>
    </tr>
</table> 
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
