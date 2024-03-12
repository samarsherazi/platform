<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Subid_Summary_Enquiry.php
// This script is for enquiry on SubID Summary Details
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 10-10-2019
// ******************************************************************
//
// Initialise the connection to the database and check that it is operational
//
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
if ( isset( $_REQUEST[ 'subidselected' ] ) )
    {
    $subidselected =  $_REQUEST['subidselected' ];
    }
//
$self = $_SERVER[ 'PHP_SELF' ];
?>
<!doctype html>
<title>Yeesshh SubId Summary Enquiry</title>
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
        <h1 style="font-size:30px">ETL Yeesshh SubId Summary Enquiry</h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<div        class           ="div-form"> 
    <form   action          ="Yeesshh_Subid_Summary_Enquiry.php" 
            method          ="post"
    >
    <label  for             ="subidselected">Selection Type:</label>
    <select id              ="subidselected"             
            name            ="subidselected"
            onChange        ="this.form.submit()"
    >
                            <?php
                            if ( !isset( $subidselected ) )
                            $subidselected ==  "---";
                            ?>
                            <?php
                            if ( $subidselected ==  "---" ) {
                                echo '<option value="___" selected>Make Selection</option>';
                            }
                            else {
                                echo '<option value="___">Make Selection</option>';
                            }
                            if ( $subidselected == "All SubId" ) {
                                echo '<option value="All SubId" selected>All SubId</option>';
                            }
                            else {
                                echo '<option value="All SubId">All SubId</option>';
                            }
                            if ( $subidselected == "All SubID By Gross Revenue Descending" ) {
                                echo '<option value="All SubID By Gross Revenue Descending" 
                                     selected>All SubID By Gross Revenue Descending</option>';
                            }
                            else {
                                echo '<option value="All SubID By Gross Revenue Descending"
                                      >All SubID By Gross Revenue Descending</option>';
                            }
                           if ( $subidselected == "All SubID By Gross Revenue Top 5000" ) {
                                echo '<option value="All SubID By Gross Revenue Top 5000" 
                                     selected>All SubID By Gross Revenue Top 5000</option>';
                            }
                            else {
                                echo '<option value="All SubID By Gross Revenue Top 5000"
                                     >All SubID By Gross Revenue Top 5000</option>';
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
            <th style="width:10%">SubId</th>
            <th style="width:15%">Gross Impressions</th> 
            <th style="width:15%">Net Impressions</th>
            <th style="width:15%">Invalid Impressions</th> 
            <th style="width:15%">Gross Revenue</th> 
            <th style="width:15%">Net Revenue</th>
            <th style="width:15%">Invalid Revenue</th>
         </tr>
        </table>
     </td>
  </tr>
    <tr>
     <td>
         <div class="scroll-table">
         <table id="yeesshh-table-row">
<?php
$top5000 ='N';
if ( isset( $_REQUEST[ 'subidselected' ] ) ) {
    $subid_list = $_REQUEST[ 'subidselected' ];
    //
    // Case 1 - All SubId
    //
    if ( $subid_list == "All SubId" ) {
        $sqla = "SELECT * from remote_feed_summary_stats";
        $sqla = $sqla . " ORDER BY summary_remotefeed_subid";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
        $sqla = "SELECT * from remote_feed_summary_stats";
        $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
        $sqla = "SELECT * from remote_feed_summary_stats";
        $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    //
    // Case 2 - All SubID By Gross Revenue Descending
    //
    if ( $subid_list == "All SubID By Gross Revenue Descending" ) {
      $sqla = "SELECT * from remote_feed_summary_stats";
      $sqla = $sqla . " ORDER BY summary_gross_revenue DESC";
    } 
    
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
            $summary_remotefeed_subid   = $row[ 'summary_remotefeed_subid' ];
            $summary_gross_impressions          = $row[ 'summary_gross_impressions' ];
            $summary_gross_revenue    = $row[ 'summary_gross_revenue' ];
            $summary_net_impressions  = $row[ 'summary_net_impressions' ];
            $summary_net_revenue   = $row[ 'summary_net_revenue' ];
            $summary_invalid_impressions = $row[ 'summary_invalid_impressions' ];
            $summary_invalid_revenue = $row[ 'summary_invalid_revenue' ];
            echo "<tr>";
            echo '<td width="10%">'."$summary_remotefeed_subid</td>";
            echo '<td width="15%">'."$summary_gross_impressions</td>";
            echo '<td width="15%">'."$summary_net_impressions</td>";
            echo '<td width="15%">'."$summary_invalid_impressions</td>";
            echo '<td width="15%">'."$summary_gross_revenue</td>";
            echo '<td width="15%">'."$summary_net_revenue</td>";
            echo '<td width="15%">'."$summary_invalid_revenue</td>";
            echo "</tr>";
        } //$row = $result->fetch_assoc()
    } //$result->num_rows > 0
} //isset( $_REQUEST[ '$subidselected' ] )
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