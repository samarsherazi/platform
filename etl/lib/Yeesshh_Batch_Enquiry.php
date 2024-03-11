<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Batch_Enquiry.php
// This script is for enquiry on Batches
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
//
if ( isset( $_REQUEST[ 'batchselected' ] ) )
    {
    $batchselected =  $_REQUEST['batchselected' ];
    }
//
$self = $_SERVER[ 'PHP_SELF' ];
?>
<!doctype html>
<title>Yeesshh Provider Batch Enquiry</title>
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
        <h1 style="font-size:30px">ETL Batch Details Enquiry</h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<div        class           ="div-form"> 
    <form   action          ="Yeesshh_Batch_Enquiry.php" 
            method          ="post"
    >
    <label  for             ="batchselected">Selection Type:</label>
    <select id              ="batchselected"             
            name            ="batchselected"
            onChange        ="this.form.submit()"
    >
                            <?php
                            if ( !isset( $batchselected ) )
                            $batchselected ==  "---";
                            ?>
                            <?php
                            if ( $batchselected ==  "---" ) {
                                echo '<option value="___" selected>Make Selection</option>';
                            }
                            else {
                                echo '<option value="___">Make Selection</option>';
                            }
                            if ( $batchselected == "All Batches" ) {
                                echo '<option value="All Batches" selected>All Batches</option>';
                            }
                            else {
                                echo '<option value="All Batches">All Batches</option>';
                            }
                            if ( $batchselected == "Manual Batches" ) {
                                echo '<option value="Manual Batches" selected>Manual Batches</option>';
                            }
                            else {
                                echo '<option value="Manual Batches">Manual Batches</option>';
                            }
                           if ( $batchselected == "Automatic Batches" ) {
                                echo '<option value="Automatic Batches" selected>Automatic Batches</option>';
                            }
                            else {
                                echo '<option value="Automatic Batches">Automatic Batches</option>';
                            }
                            if ( $batchselected == "All Completed Batches" ) {
                                echo '<option value="All Completed Batches" selected>All Completed Batches</option>';
                            }
                            else {
                                echo '<option value="All Completed Batches">All Completed Batches</option>';
                            }
                            if ( $batchselected == "Manual Completed Batches" ) {
                                echo '<option value="Manual Completed Batches" selected>Manual Completed Batches</option>';
                            }
                            else {
                                echo '<option value="Manual Completed Batches">Manual Completed Batches</option>';
                            }
                            if ( $batchselected == "Automatic Completed Batches" ) {
                                echo '<option value="Automatic Completed Batches" selected>Automatic Completed Batches</option>';
                            }
                            else {
                            echo '<option value="Automatic Completed Batches">Automatic Completed Batches</option>';
                            }
                            if ( $batchselected == "All Suspended Batches" ) {
                                echo '<option value="All Suspended Batches" selected>All Suspended Batches</option>';
                            }
                            else {
                                echo '<option value="All Suspended Batches">All Suspended Batches</option>';
                            }
                            if ( $batchselected == "Manual Suspended Batches" ) {
                                echo '<option value="Manual Suspended Batches" selected>Manual Suspended Batches</option>';
                            }
                            else {
                                echo '<option value="Manual Suspended Batches">Manual Suspended Batches</option>';
                            }
                           if ( $batchselected == "Automatic Suspended Batches" ) {
                                echo '<option value="Automatic Suspended Batches" selected>Automatic Suspended Batches</option>';
                            }
                            else {
                                echo '<option value="Automatic Suspended Batches">Automatic Suspended Batches</option>';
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
            <th style="width:10%">Number</th>
            <th style="width:10%">Type</th>
            <th style="width:20%">Provider</th> 
            <th style="width:10%">Date</th> 
            <th style="width:10%">Status</th> 
            <th style="width:10%">Status Code</th>
            <th style="width:30%">Message</th>
          </tr>
        </table>
     </td>
  </tr>
    <tr>
     <td>
         <div class="scroll-table">
         <table id="yeesshh-table-row">
<?php
if ( isset( $_REQUEST[ 'batchselected' ] ) ) {
    $batch_list = $_REQUEST[ 'batchselected' ];
    //
    // Case 1 - All Batches
    //
    if ( $batch_list == "All Batches" ) {
        $sqla = "SELECT * from Yeesshh_batch_header";
        $sqla = $sqla . " ORDER BY batch_header_id";
    } //$batch_list == "All"
    //
    // Case 2 - Manual Batches
    //
    if ( $batch_list == "Manual Batches" ) {
        $sqla = "SELECT * from Yeesshh_batch_header";
        $sqla = $sqla . " WHERE batch_header_type = 'M'";
        $sqla = $sqla . " ORDER BY batch_header_id";
    } //$batch_list == "Manual"
    //
    // Case 3 - Automatic Batches
    //
    if ( $batch_list == "Automatic Batches" ) {
        $sqla = "SELECT * from Yeesshh_batch_header";
        $sqla = $sqla . " WHERE batch_header_type = 'A'";
        $sqla = $sqla . " ORDER BY batch_header_id";
    } //$batch_list == "Automatic"
    //
    // Case 4 - Completed All Batches
    //
    if ( $batch_list == "All Completed Batches" ) {
        $sqla = "SELECT * from Yeesshh_batch_header";
        $sqla = $sqla . " WHERE batch_header_status_flag = 'C'";
        $sqla = $sqla . " ORDER BY batch_header_id";
    } //$batch_list == "CompAll"
    //
    // Case 5 - Completed Manual Batches
    //
    if ( $batch_list == "Manual Completed Batches" ) {
        $sqla = "SELECT * from Yeesshh_batch_header";
        $sqla = $sqla . " WHERE batch_header_type = 'M'";
        $sqla = $sqla . " AND batch_header_status_flag = 'C'";
        $sqla = $sqla . " ORDER BY batch_header_id";
    } //$batch_list == "CompManual"
    //
    // Case 6 - Completed Automatic Batches
    //
    if ( $batch_list == "Automatic Completed Batches" ) {
        $sqla = "SELECT * from Yeesshh_batch_header";
        $sqla = $sqla . " WHERE batch_header_type = 'A'";
        $sqla = $sqla . " AND batch_header_status_flag = 'C'";
        $sqla = $sqla . " ORDER BY batch_header_id";
    } //$batch_list == "CompAutomatic"
    //
    // Case 7 - Suspended All Batches
    //
    if ( $batch_list == "All Suspended Batches" ) {
        $sqla = "SELECT * from Yeesshh_batch_header";
        $sqla = $sqla . " WHERE batch_header_status_flag = 'S'";
        $sqla = $sqla . " ORDER BY batch_header_id";
    } //$batch_list == "SuspAll"
    //
    // Case 8 - Suspended Manual Batches
    //
    if ( $batch_list == "Manual Suspended Batches" ) {
        $sqla = "SELECT * from Yeesshh_batch_header";
        $sqla = $sqla . " WHERE batch_header_type = 'M'";
        $sqla = $sqla . " AND batch_header_status_flag = 'S'";
        $sqla = $sqla . " ORDER BY batch_header_id";
    } //$batch_list == "SuspManual"
    //
    // Case 9 - Suspended Automatic Batches
    //
    if ( $batch_list == "Automatic Suspended Batches" ) {
        $sqla = "SELECT * from Yeesshh_batch_header";
        $sqla = $sqla . " WHERE batch_header_type = 'A'";
        $sqla = $sqla . " AND batch_header_status_flag = 'S'";
        $sqla = $sqla . " ORDER BY batch_header_id";
    } //$batch_list == "SuspAutomatic"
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
            $batch_header_id            = $row[ 'batch_header_id' ];
            $batch_header_type          = $row[ 'batch_header_type' ];
            $batch_header_mapping_id    = $row[ 'batch_header_mapping_id' ];
            $batch_header_mapping_name  = $row[ 'batch_header_mapping_name' ];
            $batch_header_provider_id   = $row[ 'batch_header_provider_id' ];
            $batch_header_provider_name = $row[ 'batch_header_provider_name' ];
            $batch_header_provider_feed = $row[ 'batch_header_provider_feed' ];
            $batch_header_batch_time    = $row[ 'batch_header_batch_time' ];
            $batch_header_status_code   = $row[ 'batch_header_status_code' ];
            $batch_header_status_info   = $row[ 'batch_header_status_info' ];
            $batch_header_status_flag   = $row[ 'batch_header_status_flag' ];
            if($batch_header_type == 'M'){
                $batch_header_type = 'Manual';
            }
            if($batch_header_type == 'A'){
                $batch_header_type = 'Automatic';
            }
            if($batch_header_status_flag == 'C'){
                $batch_header_status_flag = 'Batch Completed';
            }
            if($batch_header_status_flag == 'S'){
                $batch_header_status_flag = 'Batch Suspended';
            }
            echo "<tr>";
            echo '<td width="10%">'."<a href='Yeesshh_Batch_Enquiry_Detail.php?batch_header_id=$batch_header_id'>$batch_header_id</a></td>";
            echo '<td width="10%">'."$batch_header_type</td>";
            echo '<td width="20%">'."$batch_header_provider_name</td>";
            echo '<td width="10%">'."$batch_header_batch_time</td>";
            echo '<td width="10%">'."$batch_header_status_flag</td>";
            echo '<td width="10%">'."$batch_header_status_code</td>";
            echo '<td width="30%">'."$batch_header_status_info</td>";
            echo "</tr>";
        } //$row = $result->fetch_assoc()
    } //$result->num_rows > 0
} //isset( $_REQUEST[ '$batchselected' ] )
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