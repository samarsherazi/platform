<?php
session_start();
// ******************************************************************
// PHP script CreateDatabase2.php
// This script sets up the database files for the control of the data
// feeds that are received by Yeesshh part 2  new files 
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 10-10-2019
// ******************************************************************
//
// Initialise the connection to the database and check that it is operational
//
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="en-US">
<head profile="http://gmpg.org/xfn/11">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>Yeesshh Create Database Tables</title>
<link rel="stylesheet" href="/js/prettyPhoto/css/prettyPhoto.css" type="text/css" media="screen"/>
<link rel="stylesheet" href="../style.css" type="text/css" media="screen" />
<link rel="stylesheet" href="../styles/red.css" type="text/css" media="screen" />
<script type='text/javascript' src='/js/jquery.js'></script>
<script type='text/javascript' src='/js/custom.js'></script>
<script type='text/javascript' src='/js/jquery.easing.js'></script>
<script type='text/javascript' src='/js/cufon-yui.js'></script>
<script type='text/javascript' src='/js/ColaborateLight_400.font.js'></script>
<script type='text/javascript' src='/js/prettyPhoto/js/jquery.prettyPhoto.js'></script>
<script type="text/javascript">/* <![CDATA[ */ document.write('<style type="text/css">.noscript { display:none; }</style>'); jQuery.preloadImages("images/ajax-loader.gif"); /* ]]> */</script>
<!--[if IE 6]>
<link rel="stylesheet" href="/styles/ie6.css" type="text/css" media="screen" />
<script src="js/DD_belatedPNG_0.0.8a-min.js"></script>
<script>
 DD_belatedPNG.fix('#default_logo');
</script>
<![endif]-->
</head>
 <body>
 <center><h1>Yeesshh Create Database Tables Part 2 </h1></center>
 <style>
 h2 {
 color: blue; 
 }
 span{
 color: black;
 }
 </style>
 <center><h2><span>VERSION 1.0 </span></h2></center>
<?php
$php_version = PHP_VERSION;
echo "<center><h2><span> Running under PHP " . $php_version . " </span></h2></center>";
?>
 <h3 style="color:blue;">INTRODUCTION</h3>
 <br>Below you will see a number of database tables being created</br>
 <br>Once created a message will be displayed </br>
 <h3 style="color:blue;">TABLE 01 - Underpay History </h3>
 <br>This table will hold the details of the feed providers along with history of  </br>
 <br>underpay calculations  </br>
 <br>The table Name is [Yeesshh_underpay_history].</br>
<?php
//
// Drop the table if already exists to ensure safe build
//
$deletion_message = '';
$sqla             = " DROP TABLE IF EXISTS Yeesshh_underpay_history";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [Yeesshh_underpay_history] deleted';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$deletion_message</br>";
//
// create the Yeesshh_provider_control table
//
$creation_message = '';
$sqla             = " CREATE TABLE IF NOT EXISTS Yeesshh_underpay_history ( 
 history_remote_feed_id            smallint NOT NULL 
                                   COMMENT 'Remote Feed ID',
 history_sub_date                  date  NOT NULL 
                                   COMMENT 'History Sub_record date',
 history_provider_name             varchar(512) COLLATE latin1_general_ci NOT NULL
                                   COMMENT 'Provider Name',
 history_count_days                smallint NOT NULL 
                                   COMMENT 'Number of days in calculation',
 history_total_gross_revenue       float(19,6) NOT NULL 
                                   COMMENT 'Total Gross Revenue', 
 history_total_net_revenue         float(19,6) NOT NULL 
                                   COMMENT 'Total Net Revenue', 
 history_daily_gross_revenue       float(19,6) NOT NULL 
                                   COMMENT 'Daily Gross Revenue', 
 history_daily_net_revenue         float(19,6) NOT NULL 
                                   COMMENT 'Daily Net Revenue', 
 history_estimated_revenue         float(19,6) NOT NULL 
                                   COMMENT 'Estimated Revenue', 
 history_average_gross_revenue     float(19,6) NOT NULL 
                                   COMMENT 'Average Gross Revenue', 
 history_average_net_revenue       float(19,6) NOT NULL 
                                   COMMENT 'Average Net Revenue', 
 history_underpay_amount           float(19,6) NOT NULL 
                                   COMMENT 'Underpay Amount', 
 history_underpay_percent          float(19,6) NOT NULL 
                                   COMMENT 'Underpay Percent', 

 PRIMARY KEY (`history_remote_feed_id`, `history_sub_date`)
 ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci 
 ";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $creation_message = 'Table [Yeesshh_underpay_history]';
    } //mysqli_query( $connection, $sqla )
else
    {
    $creation_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$creation_message</br>";
?>
  </body>
</html>