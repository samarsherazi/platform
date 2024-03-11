<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Batch_Enquiry_Line.php
// This script is for enquiry on Batches for Batch Lines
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
if ( isset( $_REQUEST[ 'lineselected' ] ) )
    {
    $lineselected =  $_REQUEST['lineselected' ];
    }
if ( isset( $_GET[ "batch_header_id" ] ) ) {
      $batch_header_id = $_GET[ "batch_header_id" ];
    } //isset( $_GET[ "batch_header_id" ] )
//
if ( isset( $_POST[ "batch_header_id" ] ) ) {
      $batch_header_id = $_POST[ "batch_header_id" ];
    } //isset( $_GET[ "batch_header_id" ] )
//
$self = $_SERVER[ 'PHP_SELF' ];
?>
<!doctype html>
<title>Yeesshh Provider Batch Line Enquiry</title>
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
    height: 320px; 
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
        <h1 style="font-size:30px">ETL Batch Line Detail Enquiry</h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<div        class           ="div-form"> 
    <form   action          ="Yeesshh_Batch_Enquiry_Line.php" 
            method          ="post"
    >
    <input  type            ="hidden" 
            id              ="batch_header_id" 
            name            ="batch_header_id" 
            value           ="<?php
                              echo $batch_header_id;
                            ?>" 
     >
    <label  for             ="lineselected">Selection Type:</label>
    <select id              ="lineselected"             
            name            ="lineselected"
            onChange        ="this.form.submit()"
    >
                            <?php
                            if ( !isset( $lineselected ) )
                            $lineselected ==  "---";
                            ?>
                            <?php
                            if ( $lineselected ==  "---" ) {
                                echo '<option value="___" selected>Make Selection</option>';
                            }
                            else {
                                echo '<option value="___">Make Selection</option>';
                            }
                            if ( $lineselected == "All Lines" ) {
                                echo '<option value="All Lines" selected>All Lines</option>';
                            }
                            else {
                                echo '<option value="All Lines">All Lines</option>';
                            }
                            if ( $lineselected == "Validated Lines" ) {
                                echo '<option value="Validated Lines" selected>Validated Lines</option>';
                            }
                            else {
                                echo '<option value="Validated Lines">Validated Lines</option>';
                            }
                           if ( $lineselected == "Error Lines" ) {
                                echo '<option value="Error Lines" selected>Error Lines</option>';
                            }
                            else {
                                echo '<option value="Error Lines">Error Lines</option>';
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
            <th style="width:5%">Line</th>
            <th style="width:5%">SubId</th>
            <th style="width:8%">Country</th> 
            <th style="width:8%">Gross Imp</th> 
            <th style="width:8%">Net Imp</th>
            <th style="width:8%">Invalid Imp</th> 
            <th style="width:8%">Gross Rev</th> 
            <th style="width:8%">Net Rev</th>
            <th style="width:8%">Invalid Rev</th>
            <th style="width:14%">Status Code</th>
            <th style="width:14%">Message</th>
          </tr>
        </table>
     </td>
  </tr>
    <tr>
     <td>
         <div class="scroll-table">
         <table id="yeesshh-table-row">
<?php
if ( isset( $_REQUEST[ 'lineselected' ] ) ) {
    $batch_list = $_REQUEST[ 'lineselected' ];
if ( isset( $_REQUEST[ "batch_header_id" ] ) ) {
      $batch_header_id = $_REQUEST[ "batch_header_id" ];
}

    //
    // Case 1 - All Lines
    //

    if ( $batch_list == "All Lines" ) {
        $sqla  = "SELECT * from Yeesshh_batch_detail " ;
        $sqla  = $sqla . "WHERE batch_detail_id ='$batch_header_id' ";
        $sqla  = $sqla . "ORDER BY batch_detail_line";
    } //$batch_list == "All"
    //
    // Case 2 - Validated Lines
    //
    if ( $batch_list == "Validated Lines" ) {
        $sqla  = "SELECT * from Yeesshh_batch_detail " ;
        $sqla  = $sqla . "WHERE batch_detail_id ='$batch_header_id' ";
        $sqla  = $sqla . "AND  batch_detail_status_flag ='V' ";
        $sqla  = $sqla . "ORDER BY batch_detail_line";
    } //$batch_list == "Manual"
    //
    // Case 3 - Error Lines 
    //
    if ( $batch_list == "Error Lines" ) {
        $sqla  = "SELECT * from Yeesshh_batch_detail " ;
        $sqla  = $sqla . "WHERE batch_detail_id ='$batch_header_id' ";
        $sqla  = $sqla . "AND  batch_detail_status_flag ='S' ";
        $sqla  = $sqla . "ORDER BY batch_detail_line";
    } //$batch_list == "Automatic"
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
            $batch_detail_id                    = $row[ 'batch_detail_id' ];
            $batch_detail_line                  = $row[ 'batch_detail_line' ]; 
            $batch_detail_subid                 = $row[ 'batch_detail_subid' ]; 
            $batch_detail_country               = $row[ 'batch_detail_country' ];
            $batch_detail_gross_impressions     = $row[ 'batch_detail_gross_impressions' ];
            $batch_detail_gross_revenue         = $row[ 'batch_detail_gross_revenue' ];
            $batch_detail_net_impressions       = $row[ 'batch_detail_net_impressions' ];
            $batch_detail_net_revenue           = $row[ 'batch_detail_net_revenue' ];
            $batch_detail_invalid_impressions   = $row[ 'batch_detail_invalid_impressions' ];
            $batch_detail_invalid_revenue       = $row[ 'batch_detail_invalid_revenue' ]; 
            $batch_detail_status_info           = $row[ 'batch_detail_status_info' ]; 
            $batch_detail_status_flag           = $row[ 'batch_detail_status_flag' ];
            $batch_detail_raw                   = $row[ 'batch_detail_raw' ]; 
            if($batch_detail_status_flag == 'V'){
                $batch_detail_status_flag = 'Line Validated';
            }
            if($batch_detail_status_flag == 'S'){
                $batch_detail_status_flag = 'Line Susoended';
            }
            echo "<tr>";
            echo '<td width="5%">'."$batch_detail_line</td>";
            echo '<td width="5%">'."$batch_detail_subid</td>";
            echo '<td width="8%">'."$batch_detail_country</td>";
            echo '<td width="8%">'."$batch_detail_gross_impressions</td>";
            echo '<td width="8%">'."$batch_detail_net_impressions</td>";
            echo '<td width="8%">'."$batch_detail_invalid_impressions</td>";
            echo '<td width="8%">'."$batch_detail_gross_revenue</td>";
            echo '<td width="8%">'."$batch_detail_net_revenue</td>";
            echo '<td width="8%">'."$batch_detail_invalid_revenue</td>";
            echo '<td width="14%">'."$batch_detail_status_flag</td>";
            echo '<td width="14%">'."$batch_detail_status_info</td>";
            echo "</tr>";
        } //$row = $result->fetch_assoc()
    } //$result->num_rows > 0
} //isset( $_REQUEST[ '$lineselected' ] )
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