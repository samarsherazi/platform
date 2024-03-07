<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Underpay_Enquiry.php
// This script shows the underpay calculation for a provider 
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
$provider = '';
if ( isset( $_GET[ "provider" ] ) ) {
    $provider = $_GET[ "provider" ];
} 
?>
<!doctype html>
<title>Yeesshh Underpay Enquiry</title>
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
        <h1 style="font-size:30px">ETL Provider Underpay Details</h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<?php
if ( $provider == '' )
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
} 
//
// start of conditional code if we have received a provider
// this is the master condtitional code and is in operation until the end
// of the batch enquiry process
//
if ( $provider != '' ) {
?>
<table id="yeesshh-table-outer">
    <tr>
        <td> 
            <table id="yeesshh-table-header">
                <tr>
                <th style="width:18%">Description</th>
                <th style="width:18%">Details</th>
                <th style="width:18%">Gross Revenue</th>
                <th style="width:18%">Net Revenue</th>
                <th style="width:18%">Difference</th>
                <th style="width:10%">Notes</th>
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
    //  process existing record 8  
    //  get the percentage figure to calculate estimated revenue 
    //  store the record in the archive table
    //
        $sqla   = "SELECT * from Yeesshh_provider_master ";
        $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
        $sqla   = $sqla . "AND master_sub_record = 8 ";
        //
        // execute the search
        //
        $result = mysqli_query( $connection, $sqla );
        //
        // If data has been found
        //
        if ( $result->num_rows > 0 )
            {
            while ( $row = $result->fetch_assoc() )
                {
                    $history_remote_feed_id           =  $row[ 'master_remote_feed_id' ];
                    $history_sub_date                 =  $row[ 'master_sub_date' ];
                    $history_provider_name            =  $row[ 'master_provider_name' ];
                    $history_count_days               =  $row[ 'master_daily_line' ];
                    $history_total_gross_revenue      =  $row[ 'master_total_gross_revenue' ];
                    $history_total_net_revenue        =  $row[ 'master_total_net_revenue' ];
                    $history_average_gross_revenue    =  $row[ 'master_daily_gross_revenue' ];
                    $history_average_net_revenue      =  $row[ 'master_daily_net_revenue' ];
                    $history_underpay_amount          =  $row[ 'master_lower_gross_revenue' ];
                    $history_underpay_percent         =  $row[ 'master_lower_net_revenue' ];
                    $history_estimated_revenue        =  $row[ 'master_lower_invalid_revenue' ];
                }
            }

            $countdays       = 0;
            $totalgross      = 0;
            $totalnet        = 0;
            $totaldiff       = 0;
            $averagegross    = 0;
            $averagenet      = 0;
            $underpayamount  = 0;
            $underpaypercent = 0;
            // 
            // pocess day 1
            //
            $sqla   = "SELECT * from Yeesshh_provider_master ";
            $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
            $sqla   = $sqla . "AND master_sub_record = 1 ";
            //
            // execute the search
            //
            $result = mysqli_query( $connection, $sqla );
            //
            // If data has been found
            //
            if ( $result->num_rows > 0 )
                {
                while ( $row = $result->fetch_assoc() )
                    {
            $master_provider_name                 = $row[ 'master_provider_name' ];
            $master_sub_date                      = $row[ 'master_sub_date' ];
            $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
            $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
                    } 
                }
            echo "<tr>";
            echo '<td width="18%">'."Provider</td>";
            echo '<td width="18%">'."$provider </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="10%">'." </td>";
            echo "</tr>";
             echo "<tr>";
            echo '<td width="18%">'."Name</td>";
            echo '<td width="18%">'."$master_provider_name </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="10%">'." </td>";
            echo "</tr>";
    if($master_daily_net_revenue != 0){
    $countdays  =  $countdays   + 1;
    $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
    $totalnet   =  $totalnet    + $master_daily_net_revenue;
    $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
    $totaldiff  =  $totaldiff + $dailydiff;
    $notes = '';
    echo "<tr>";
    echo '<td width="18%">'."Day 1</td>";
    echo '<td width="18%">'."$master_sub_date </td>";
    echo '<td width="18%">'."$master_daily_gross_revenue_yeesshh </td>";
    echo '<td width="18%">'."$master_daily_net_revenue</td>";
    echo '<td width="18%">'."$dailydiff</td>";
    echo '<td width="10%">'."$notes</td>";
    echo "</tr>";
    }

             // 
            // process day 2
            //
            $sqla   = "SELECT * from Yeesshh_provider_master ";
            $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
            $sqla   = $sqla . "AND master_sub_record = 2 ";
            //
            // execute the search
            //
            $result = mysqli_query( $connection, $sqla );
            //
            // If data has been found
            //
            if ( $result->num_rows > 0 )
                {
                while ( $row = $result->fetch_assoc() )
                    {
            $master_sub_date                      = $row[ 'master_sub_date' ];
            $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
            $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
                    } 
                }
            if($master_daily_net_revenue != 0){
            $countdays  =  $countdays   + 1;
            $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
            $totalnet   =  $totalnet    + $master_daily_net_revenue;
            $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
            $totaldiff  =  $totaldiff + $dailydiff;
            $notes = '';
            echo "<tr>";
            echo '<td width="18%">'."Day 2</td>";
            echo '<td width="18%">'."$master_sub_date </td>";
            echo '<td width="18%">'."$master_daily_gross_revenue_yeesshh </td>";
            echo '<td width="18%">'."$master_daily_net_revenue</td>";
            echo '<td width="18%">'."$dailydiff</td>";
            echo '<td width="10%">'."$notes</td>";
            echo "</tr>";
            }            // 
            // process day 3
            //
            $sqla   = "SELECT * from Yeesshh_provider_master ";
            $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
            $sqla   = $sqla . "AND master_sub_record = 3 ";
            //
            // execute the search
            //
            $result = mysqli_query( $connection, $sqla );
            //
            // If data has been found
            //
            if ( $result->num_rows > 0 )
                {
                while ( $row = $result->fetch_assoc() )
                    {
            $master_sub_date                      = $row[ 'master_sub_date' ];
            $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
            $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
                    } 
                }
            if($master_daily_net_revenue != 0){
            $countdays  =  $countdays   + 1;
            $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
            $totalnet   =  $totalnet    + $master_daily_net_revenue;
            $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
            $totaldiff  =  $totaldiff + $dailydiff;
            $notes = '';
            echo "<tr>";
            echo '<td width="18%">'."Day 3</td>";
            echo '<td width="18%">'."$master_sub_date </td>";
            echo '<td width="18%">'."$master_daily_gross_revenue_yeesshh </td>";
            echo '<td width="18%">'."$master_daily_net_revenue</td>";
            echo '<td width="18%">'."$dailydiff</td>";
            echo '<td width="10%">'."$notes</td>";
            echo "</tr>";
            }            // 
            // process day 4
            //
            $sqla   = "SELECT * from Yeesshh_provider_master ";
            $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
            $sqla   = $sqla . "AND master_sub_record = 4 ";
            //
            // execute the search
            //
            $result = mysqli_query( $connection, $sqla );
            //
            // If data has been found
            //
            if ( $result->num_rows > 0 )
                {
                while ( $row = $result->fetch_assoc() )
                    {
            $master_sub_date                      = $row[ 'master_sub_date' ];
            $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
            $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
                    } 
                }
            if($master_daily_net_revenue != 0){
            $countdays  =  $countdays   + 1;
            $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
            $totalnet   =  $totalnet    + $master_daily_net_revenue;
            $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
            $totaldiff  =  $totaldiff + $dailydiff;
            $notes = '';
            echo "<tr>";
            echo '<td width="18%">'."Day 4</td>";
            echo '<td width="18%">'."$master_sub_date </td>";
            echo '<td width="18%">'."$master_daily_gross_revenue_yeesshh </td>";
            echo '<td width="18%">'."$master_daily_net_revenue</td>";
            echo '<td width="18%">'."$dailydiff</td>";
            echo '<td width="10%">'."$notes</td>";
            echo "</tr>";
            }            // 
            // process day 5
            //
            $sqla   = "SELECT * from Yeesshh_provider_master ";
            $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
            $sqla   = $sqla . "AND master_sub_record = 5 ";
            //
            // execute the search
            //
            $result = mysqli_query( $connection, $sqla );
            //
            // If data has been found
            //
            if ( $result->num_rows > 0 )
                {
                while ( $row = $result->fetch_assoc() )
                    {
            $master_sub_date                      = $row[ 'master_sub_date' ];
            $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
            $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
                    } 
                }
            if($master_daily_net_revenue != 0){
            $countdays  =  $countdays   + 1;
            $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
            $totalnet   =  $totalnet    + $master_daily_net_revenue;
            $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
            $totaldiff  =  $totaldiff + $dailydiff;
            $notes = '';
            echo "<tr>";
            echo '<td width="18%">'."Day 5</td>";
            echo '<td width="18%">'."$master_sub_date </td>";
            echo '<td width="18%">'."$master_daily_gross_revenue_yeesshh </td>";
            echo '<td width="18%">'."$master_daily_net_revenue</td>";
            echo '<td width="18%">'."$dailydiff</td>";
            echo '<td width="10%">'."$notes</td>";
            echo "</tr>";
            }
            // 
            // process day 6
            //
            $sqla   = "SELECT * from Yeesshh_provider_master ";
            $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
            $sqla   = $sqla . "AND master_sub_record = 6 ";
            //
            // execute the search
            //
            $result = mysqli_query( $connection, $sqla );
            //
            // If data has been found
            //
            if ( $result->num_rows > 0 )
                {
                while ( $row = $result->fetch_assoc() )
                    {
            $master_sub_date                      = $row[ 'master_sub_date' ];
            $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
            $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
                    } 
                }
            if($master_daily_net_revenue != 0){
            $countdays  =  $countdays   + 1;
            $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
            $totalnet   =  $totalnet    + $master_daily_net_revenue;
            $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
            $totaldiff  =  $totaldiff + $dailydiff;
            $notes = '';
            echo "<tr>";
            echo '<td width="18%">'."Day 6</td>";
            echo '<td width="18%">'."$master_sub_date </td>";
            echo '<td width="18%">'."$master_daily_gross_revenue_yeesshh </td>";
            echo '<td width="18%">'."$master_daily_net_revenue</td>";
            echo '<td width="18%">'."$dailydiff</td>";
            echo '<td width="10%">'."$notes</td>";
            echo "</tr>";
            }            // 
            // process day 7
            //
            $sqla   = "SELECT * from Yeesshh_provider_master ";
            $sqla   = $sqla . "WHERE master_remote_feed_id ='$provider' ";
            $sqla   = $sqla . "AND master_sub_record = 7 ";
            //
            // execute the search
            //
            $result = mysqli_query( $connection, $sqla );
            //
            // If data has been found
            //
            if ( $result->num_rows > 0 )
                {
                while ( $row = $result->fetch_assoc() )
                    {
            $master_sub_date                      = $row[ 'master_sub_date' ];
            $master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
            $master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
                    } 
                }
            if($master_daily_net_revenue != 0){
            $countdays  =  $countdays   + 1;
            $totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
            $totalnet   =  $totalnet    + $master_daily_net_revenue;
            $dailydiff  =  $master_daily_gross_revenue_yeesshh - $master_daily_net_revenue;
            $totaldiff  =  $totaldiff + $dailydiff;
            $notes = '';
            echo "<tr>";
            echo '<td width="18%">'."Day 7</td>";
            echo '<td width="18%">'."$master_sub_date </td>";
            echo '<td width="18%">'."$master_daily_gross_revenue_yeesshh </td>";
            echo '<td width="18%">'."$master_daily_net_revenue</td>";
            echo '<td width="18%">'."$dailydiff</td>";
            echo '<td width="10%">'."$notes</td>";
            echo "</tr>";
            }     
            //
            // now we have 7 days of data if any was found 
            //
            echo "<tr>";
            echo '<td width="18%">'."Totals</td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'."$totalgross </td>";
            echo '<td width="18%">'."$totalnet</td>";
            echo '<td width="18%">'."$totaldiff</td>";
            echo '<td width="10%">'."$notes</td>";
            echo "</tr>";
            if($countdays != 0){
            $totalgross      = round($totalgross,2);
            $totalnet        = round($totalnet,2);
            $averagegross    = $totalgross/$countdays;
            $averagegross    = round($averagegross,2);
            $averagenet      = $totalnet/$countdays;
            $averagenet      = round($averagenet,2);
            $underpayamount  = $averagegross - $averagenet;
            $underpaypercent = ($averagenet !== 0 ? ($averagenet / $averagegross) : 0) * 100;
            $underpaypercent = round($underpaypercent,2);
            }
            echo "<tr>";
            echo '<td width="18%">'."Days for calculation</td>";
            echo '<td width="18%">'."$countdays </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="10%">'." </td>";
            echo "</tr>";

            echo "<tr>";
            echo '<td width="18%">'."Using Rounded Totals</td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'." $totalgross</td>";
            echo '<td width="18%">'." $totalnet";
            echo '<td width="18%">'." </td>";
            echo '<td width="10%">'." </td>";
            echo "</tr>";
            echo "<tr>";
            echo '<td width="18%">'."Average Values </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'."$averagegross</td>";
            echo '<td width="18%">'."$averagenet </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="10%">'." Total / No of Days</td>";
            echo "</tr>";
            echo "<tr>";
            echo '<td width="18%">'."Estimated Revenue</td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'."$history_estimated_revenue </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="10%">'." Using previous %age</td>";
            echo "</tr>";
            
            echo "<tr>";
            echo '<td width="18%">'."Underpayment Amount </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'."$underpayamount</td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="10%">'." Gross - Net</td>";
            echo "</tr>";
            echo '<td width="18%">'."Percentage of Net in Gross </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'."$underpaypercent</td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="18%">'." </td>";
            echo '<td width="10%">'." </td>";
            echo "</tr>";

        } //$row = $result->fetch_assoc()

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
