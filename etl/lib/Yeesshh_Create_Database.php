<?php
session_start();
// ******************************************************************
// PHP script CreateDatabase.php
// This script sets up the database files for the control of the data
// feeds that are received by Yeesshh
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
 <center><h1>Yeesshh Create Database Tables </h1></center>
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
 <h3 style="color:blue;">TABLE 01 - PROVIDER CONTROL</h3>
 <br>This table will hold the details of the feed providers along with the numbers for </br>
 <br>mapping programs </br>
 <br>The table Name is [Yeesshh_provider_control].</br>
<?php
//
// Drop the table if already exists to ensure safe build
//
$deletion_message = '';
$sqla             = " DROP TABLE IF EXISTS Yeesshh_provider_control";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [Yeesshh_provider_control] deleted';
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
$sqla             = " CREATE TABLE IF NOT EXISTS Yeesshh_provider_control ( 
        provider_control_id                             smallint NOT NULL 
                                                        COMMENT 'Remote Feed ID',
        provider_control_name                           varchar(512) COLLATE latin1_general_ci NOT NULL
                                                        COMMENT 'Provider Mapping Name',
        provider_control_master_id                      smallint NOT NULL 
                                                        COMMENT 'Provider ID',
        provider_control_id_name                        varchar(512) COLLATE latin1_general_ci NOT NULL
                                                        COMMENT 'Provider Name',
        provider_control_feed                           int(2) NOT NULL 
                                                        COMMENT 'Number of Feed Mapping Codes Used',
        provider_control_curl                           int(2) NOT NULL 
                                                        COMMENT 'Number of Curl Steps Needed',
        provider_control_data                           varchar(1) COLLATE latin1_general_ci NOT NULL 
                                                        COMMENT 'Provider Data C=Csv J=Json X=Xml',
        provider_control_file                           int(2) NOT NULL 
                                                        COMMENT 'Number of File Mappings Used',
        provider_control_header                         int(2) NOT NULL 
                                                        COMMENT 'Number of File Header Lines',
        provider_control_frequency                      varchar(1) COLLATE latin1_general_ci NOT NULL 
                                                        COMMENT 'Provider Frequency H=Hourly D=Daily',
        provider_control_01_CURLOPT_URL                 int(2) NOT NULL 
                                                        COMMENT 'Number of mappings CURLOPT_URL',
        provider_control_01_CURLOPT_HTTPHEADER          int(2) NOT NULL 
                                                        COMMENT 'Number of mappings CURLOPT_HTTPHEADER',
        provider_control_01_CURLOPT_POSTFIELDS          int(2) NOT NULL 
                                                        COMMENT 'Number of mappings CURLOPT_POSTFIELDS',
        provider_control_01_CURLOPT_POSTFIELDS_Type     varchar(1) COLLATE latin1_general_ci NOT NULL 
                                                        COMMENT 'Data Type S=Standard J=Json X=Xml',
        provider_control_01_CURLOPT_RESULT_Type         varchar(1) COLLATE latin1_general_ci NOT NULL 
                                                        COMMENT 'Data Type S=Standard J=Json X=Xml',
        provider_control_02_CURLOPT_URL                 int(2) NOT NULL 
                                                        COMMENT 'Number of mappings CURLOPT_URL',
        provider_control_02_CURLOPT_HTTPHEADER          int(2) NOT NULL 
                                                        COMMENT 'Number of mappings CURLOPT_HTTPHEADER',
        provider_control_02_CURLOPT_POSTFIELDS          int(2) NOT NULL 
                                                        COMMENT 'Number of mappings CURLOPT_POSTFIELDS', 
        provider_control_02_CURLOPT_POSTFIELDS_Type     varchar(1) COLLATE latin1_general_ci NOT NULL 
                                                        COMMENT 'Data Type S=Standard J=Json X=Xml',
        provider_control_02_CURLOPT_RESULT_Type         varchar(1) COLLATE latin1_general_ci NOT NULL 
                                                        COMMENT 'Data Type S=Standard J=Json X=Xml',
        provider_control_03_CURLOPT_HTTPHEADER          int(2) NOT NULL 
                                                        COMMENT 'Number of mappings CURLOPT_HTTPHEADER',
        provider_control_03_CURLOPT_RESULT_Type         varchar(1) COLLATE latin1_general_ci NOT NULL 
                                                        COMMENT 'Data Type S=Standard J=Json X=Xml',
        provider_control_03_CURLOPT_RESULT_Json         varchar(256) COLLATE latin1_general_ci NOT NULL 
                                                        COMMENT 'Json Array Name',
        provider_control_status                         varchar(1) COLLATE latin1_general_ci NOT NULL 
                                                        COMMENT 'Provider Status A=Active S=Suspended',
        provider_control_message                        varchar(256) COLLATE latin1_general_ci NOT NULL 
                                                        COMMENT 'Provider Control Message',
 PRIMARY KEY (`provider_control_id`)
 ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci 
 ";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $creation_message = 'Table [Yeesshh_provider_control] created';
    } //mysqli_query( $connection, $sqla )
else
    {
    $creation_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$creation_message</br>";
?>
 <h3 style="color:blue;">TABLE 02 - PROVIDER MAPPING</h3>
 <br>This table will hold the details of mappings for the provider </br>
 <br> </br>
 <br>The table Name is [Yeesshh_provider_mapping].</br>
<?php
//
// Drop the table if already exists to ensure safe build
//
$deletion_message = '';
$sqla             = " DROP TABLE IF EXISTS Yeesshh_provider_mapping";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [Yeesshh_provider_mapping] deleted';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$deletion_message</br>";
//
// create the Yeesshh_provider_mapping
//
$creation_message = '';
$sqla             = " CREATE TABLE IF NOT EXISTS Yeesshh_provider_mapping (
        provider_master_id               smallint  
                                         COMMENT 'Master Provider Id',
        provider_mapping_category        smallint  
                                         COMMENT 'Mapping Category', 
        provider_mapping_line            smallint  
                                         COMMENT 'Mapping Line', 
        provider_mapping_name            varchar(256) COLLATE latin1_general_ci NOT NULL 
                                         COMMENT 'Mapping Category Name', 
        provider_mapping_code            varchar(256) COLLATE latin1_general_ci NOT NULL 
                                         COMMENT 'Mapping Identity ', 
        provider_mapping_text            varchar(256) COLLATE latin1_general_ci NOT NULL 
                                         COMMENT 'Mapping Text ',
        provider_mapping_status          varchar(1) COLLATE latin1_general_ci NOT NULL 
                                         COMMENT 'Mapping Status A=Active S=Suspended',
        provider_mapping_message         varchar(256) COLLATE latin1_general_ci NOT NULL 
                                         COMMENT 'Mapping Message',
  PRIMARY KEY (`provider_master_id`,`provider_mapping_category`,`provider_mapping_line`)
 ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci 
 ";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $creation_message = 'Table [Yeesshh_provider_mapping] created';
    } //mysqli_query( $connection, $sqla )
else
    {
    $creation_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$creation_message</br>";
?>
 <h3 style="color:blue;">TABLE 03 - MAPPING SUBSTITUTE DIRECTORY</h3>
 <br>This table will hold the details substitute codes used for mapping feed calls </br>
 <br>where items such as a date are used i.e ~YESTERDAY~ meaning use the YYYY-DD-MM format</br>
 <br>of the date the day before </br>
 <br>The table Name is [Yeesshh_substitute].</br>
<?php
//
// Drop the table if already exists to ensure safe build
//
$deletion_message = '';
$sqla             = " DROP TABLE IF EXISTS Yeesshh_substitute";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [Yeesshh_substitute] deleted';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$deletion_message</br>";
//
// create the Yeesshh_substitute table
//
$creation_message = '';
$sqla             = " CREATE TABLE IF NOT EXISTS Yeesshh_substitute (
 substitute_id smallint NOT NULL AUTO_INCREMENT 
 COMMENT 'Substitute Id', 
 substitute_name varchar(512) COLLATE latin1_general_ci NOT NULL
 COMMENT 'Substitute Name',
 substitute_code varchar(256) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Substitute Code', 
 substitute_type varchar(1) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Substitute Type D=Date, T=Time',
 substitute_format varchar(256) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Substitute Format',
 substitute_offset varchar(256) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Substitute Offset',
 substitute_status varchar(1) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Substitute Status A=Active S=Suspended',
 substitute_message varchar(256) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Substitute Message',
 PRIMARY KEY (`substitute_id`)
 ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci 
 ";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $creation_message = 'Table [Yeesshh_substitute] created';
    } //mysqli_query( $connection, $sqla )
else
    {
    $creation_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$creation_message</br>";
?>
 <h3 style="color:blue;">TABLE 04 - PROVIDER BATCH HEADER</h3>
 <br>This table will hold the details about every Provider Feed called </br>
 <br>It will hold the feed provider id the feed provider name and the feed string</br>
 <br>used in the connection. Date and Time of the batch and status are also logged for viewing </br>
 <br>The table Name is [Yeesshh_batch_header].</br>
<?php
//
// Drop the table if already exists to ensure safe build
//
$deletion_message = '';
$sqla             = " DROP TABLE IF EXISTS Yeesshh_batch_header";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [Yeesshh_batch_header] deleted';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$deletion_message</br>";
//
// create the Yeesshh_batch_header
//
$creation_message = '';
$sqla             = " CREATE TABLE IF NOT EXISTS Yeesshh_batch_header (
 batch_header_id bigint NOT NULL AUTO_INCREMENT 
 COMMENT 'Batch Number', 
 batch_header_type varchar(1) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Batch Type A=Automatic M=Manual',
 batch_header_mapping_id smallint NOT NULL 
 COMMENT 'Provider Mapping Id',
 batch_header_mapping_name varchar(512) COLLATE latin1_general_ci NOT NULL
 COMMENT 'Provider Mapping Name',
 batch_header_provider_id smallint NOT NULL 
 COMMENT 'Provider Id', 
 batch_header_provider_name varchar(512) COLLATE latin1_general_ci NOT NULL
 COMMENT 'Provider Name',
 batch_header_provider_feed varchar(512) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Provider Feed text', 
 batch_header_batch_time Datetime NOT NULL 
 COMMENT 'Batch Date and Time',
 batch_header_feed_date DATE NOT NULL 
 COMMENT 'Feed Date',
 batch_header_hour_from smallint NOT NULL 
 COMMENT 'Feed Hour From', 
 batch_header_hour_to smallint NOT NULL 
 COMMENT 'Feed Hour To', 
 batch_header_status_code smallint NOT NULL 
 COMMENT 'Batch Status Code', 
 batch_header_status_info varchar(256) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Batch Message',
 batch_header_status_flag varchar(1) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Batch Status C=Complete S=Suspended',
 batch_header_line bigint NOT NULL 
 COMMENT 'Batch Total Lines', 
 batch_header_gross_impressions bigint NOT NULL 
 COMMENT 'Gross Impressions',
 batch_header_gross_revenue float(19,6) NOT NULL 
 COMMENT 'Gross Revenue', 
 batch_header_net_impressions bigint NOT NULL 
 COMMENT 'Net Impressions',
 batch_header_net_revenue float(19,6) NOT NULL 
 COMMENT 'Net Revenue',
 batch_header_invalid_impressions bigint NOT NULL 
 COMMENT 'Invalid impressions',
 batch_header_invalid_revenue float(19,6) NOT NULL 
 COMMENT 'Invalid Revenue',
 batch_header_override_tolerance varchar(1) COLLATE latin1_general_ci NOT NULL  
 COMMENT 'Override Tolerance Check  N=No Y=Yes ',
 PRIMARY KEY (`batch_header_id`)
 ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci 
 ";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $creation_message = 'Table [Yeesshh_batch_header] created';
    } //mysqli_query( $connection, $sqla )
else
    {
    $creation_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$creation_message</br>";
?>
 <h3 style="color:blue;">TABLE 05 - PROVIDER BATCH DETAIL</h3>
 <br>This table will hold the line details about every Provider Feed called </br>
 <br>It will hold the batch id the batch line number </br> 
 <br>and all the line details extracted from the feed </br>
 <br>The table Name is [Yeesshh_batch_detail].</br>
<?php
//
// Drop the table if already exists to ensure safe build
//
$deletion_message = '';
$sqla             = " DROP TABLE IF EXISTS Yeesshh_batch_detail";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [Yeesshh_batch_detail] deleted';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$deletion_message</br>";
//
// create the Yeesshh_batch_detail
//
$creation_message = '';
$sqla             = " CREATE TABLE IF NOT EXISTS Yeesshh_batch_detail (
 batch_detail_id bigint NOT NULL 
 COMMENT 'Batch Number', 
 batch_detail_line bigint NOT NULL 
 COMMENT 'Batch Line Number', 
 batch_detail_subid varchar(512) COLLATE latin1_general_ci NOT NULL
 COMMENT 'Subid ',
 batch_detail_country varchar(512) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Country ', 
 batch_detail_gross_impressions bigint NOT NULL 
 COMMENT 'Gross Impressions',
 batch_detail_gross_revenue float(19,6) NOT NULL 
 COMMENT 'Gross Revenue', 
 batch_detail_net_impressions bigint NOT NULL 
 COMMENT 'Net Impressions',
 batch_detail_net_revenue float(19,6) NOT NULL 
 COMMENT 'Net Revenue',
 batch_detail_invalid_impressions bigint NOT NULL 
 COMMENT 'Invalid impressions',
 batch_detail_invalid_revenue float(19,6) NOT NULL 
 COMMENT 'Invalid Revenue',
 batch_detail_status_info varchar(256) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Batch Line Status info',
 batch_detail_status_flag varchar(1) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Batch Line Status V=Validated S=Suspended',
 batch_detail_raw varchar(512) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Batch Line Raw Data', 
 PRIMARY KEY (`batch_detail_id`,`batch_detail_line`)
 ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci 
 ";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $creation_message = 'Table [Yeesshh_batch_detail] created';
    } //mysqli_query( $connection, $sqla )
else
    {
    $creation_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$creation_message</br>";
?>
 <h3 style="color:blue;">TABLE 06 - PROVIDER MASTER</h3>
 <br>This table will hold the tolerance details about every Provider </br>
 <br>It will hold totals of batches processed and the 50% lower average </br> 
 <br>and 50% over average tolerances </br>
 <br>The table Name is [Yeesshh_provider_master].</br>
<?php
//
// Drop the table if already exists to ensure safe build
//
$deletion_message = '';
$sqla             = " DROP TABLE IF EXISTS Yeesshh_provider_master";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [Yeesshh_provider_master] deleted';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$deletion_message</br>";
//
// create the Yeesshh_provider_tolerance
//
$creation_message = '';
$sqla             = " CREATE TABLE IF NOT EXISTS Yeesshh_provider_master (
 master_remote_feed_id smallint NOT NULL 
                        COMMENT 'Remote Feed ID',
 master_sub_record     smallint NOT NULL 
            COMMENT 'Master Sub_record',
 master_sub_name     varchar(512) COLLATE latin1_general_ci NOT NULL 
            COMMENT 'Master Sub_record name',
 master_sub_date     date  NOT NULL 
            COMMENT 'Master Sub_record date',
 master_provider_name varchar(512) COLLATE latin1_general_ci NOT NULL
 COMMENT 'Provider Name',
 master_batches bigint NOT NULL 
 COMMENT 'Total Number of Batches', 
 master_total_line bigint NOT NULL 
 COMMENT 'Total Batch Lines',
 master_total_gross_impressions bigint NOT NULL 
 COMMENT 'Total Gross Impressions',
 master_total_gross_revenue float(19,6) NOT NULL 
 COMMENT 'Total Gross Revenue', 
 master_total_net_impressions bigint NOT NULL 
 COMMENT 'Total Net Impressions',
 master_total_net_revenue float(19,6) NOT NULL 
 COMMENT 'Total Net Revenue',
 master_total_invalid_impressions bigint NOT NULL 
 COMMENT 'Total Invalid impressions',
 master_total_invalid_revenue float(19,6) NOT NULL 
 COMMENT 'Total Invalid Revenue',
 master_daily_line bigint NOT NULL 
 COMMENT 'Daily Batch Lines',
 master_daily_gross_impressions bigint NOT NULL 
 COMMENT 'Daily Gross Impressions',
 master_daily_gross_revenue float(19,6) NOT NULL 
 COMMENT 'Daily Gross Revenue', 
 master_daily_gross_revenue_yeesshh float(19,6) NOT NULL 
 COMMENT 'Daily Gross Revenue Yeesshh', 
 master_daily_net_impressions bigint NOT NULL 
 COMMENT 'Daily Net Impressions',
 master_daily_net_revenue float(19,6) NOT NULL 
 COMMENT 'Daily Net Revenue',
 master_daily_invalid_impressions bigint NOT NULL 
 COMMENT 'Daily Invalid impressions',
 master_daily_invalid_revenue float(19,6) NOT NULL 
 COMMENT 'Daily Invalid Revenue',
 master_lower_line bigint NOT NULL 
 COMMENT 'Lower Batch Lines',
 master_lower_gross_impressions bigint NOT NULL 
 COMMENT 'Lower Gross Impressions',
 master_lower_gross_revenue float(19,6) NOT NULL 
 COMMENT 'Lower Gross Revenue', 
 master_lower_net_impressions bigint NOT NULL 
 COMMENT 'Lower Net Impressions',
 master_lower_net_revenue float(19,6) NOT NULL 
 COMMENT 'Lower Net Revenue',
 master_lower_invalid_impressions bigint NOT NULL 
 COMMENT 'Lower Invalid impressions',
 master_lower_invalid_revenue float(19,6) NOT NULL 
 COMMENT 'Lower Invalid Revenue', 
 master_upper_line bigint NOT NULL 
 COMMENT 'Upper Batch Lines',
 master_upper_gross_impressions bigint NOT NULL 
 COMMENT 'Upper Gross Impressions',
 master_upper_gross_revenue float(19,6) NOT NULL 
 COMMENT 'Upper Gross Revenue', 
 master_upper_net_impressions bigint NOT NULL 
 COMMENT 'Upper Net Impressions',
 master_upper_net_revenue float(19,6) NOT NULL 
 COMMENT 'Upper Net Revenue',
 master_upper_invalid_impressions bigint NOT NULL 
 COMMENT 'Upper Invalid impressions',
 master_upper_invalid_revenue float(19,6) NOT NULL 
 COMMENT 'Upper Invalid Revenue', 
 master_status varchar(1) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Status A=Active S=Suspended',
 master_message varchar(256) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Tolerance Message',
 PRIMARY KEY (`master_remote_feed_id`, `master_sub_record`)
 ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci 
 ";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $creation_message = 'Table [Yeesshh_provider_master]';
    } //mysqli_query( $connection, $sqla )
else
    {
    $creation_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$creation_message</br>";
?>
?>
 <h3 style="color:blue;">TABLE 07 - Master Feed Import Table</h3>
 <br>This table will hold the master feed import data as collected and </br>
 <br>verified against tolerances </br> 
 <br>The table Name is [remote_feed_imported_stats].</br>
<?php
//
// create the remote_feed_imported_stats
//
$creation_message = '';
$sqla             = " CREATE TABLE IF NOT EXISTS remote_feed_imported_stats (
 id bigint NOT NULL AUTO_INCREMENT 
 COMMENT 'Record Id ', 
 advertiser_id smallint NOT NULL 
 COMMENT 'Advertiser Id',
 remotefeed_id smallint NOT NULL 
 COMMENT 'Remote Feed Id',
 country varchar(256) COLLATE latin1_general_ci NOT NULL
 COMMENT 'Country',
 remotefeed_subid varchar(256) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Remote Feed SubId', 
 feed_date DATE NOT NULL
 COMMENT 'Date',
 feed_datetime DATETIME NOT NULL 
 COMMENT 'Date and Time',
 hour_from smallint NOT NULL 
 COMMENT 'Hour From', 
 hour_to smallint NOT NULL 
 COMMENT 'Hour To',
 gross_impressions bigint NOT NULL 
 COMMENT 'Gross Impressions',
 gross_revenue float(19,6) NOT NULL 
 COMMENT 'Gross Revenue', 
 net_impressions bigint NOT NULL 
 COMMENT 'Net Impressions',
 net_revenue float(19,6) NOT NULL 
 COMMENT 'Net Revenue',
 invalid_impressions bigint NOT NULL 
 COMMENT 'Invalid impressions',
 invalid_revenue float(19,6) NOT NULL 
 COMMENT 'Invalid Revenue',

 PRIMARY KEY (`id`)
 ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci 
 ";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $creation_message = 'Table [remote_feed_imported_stats] created';
    } //mysqli_query( $connection, $sqla )
else
    {
    $creation_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$creation_message</br>";
?>
<h3 style="color:blue;">TABLE 08 - Master Feed Summary Table</h3>
 <br>This table will hold the master feed summary data for each subid </br>
 <br>The table Name is [remote_feed_summary_stats].</br>
<?php
//
// create the remote_feed_summary_stats
//
$creation_message = '';
$sqla             = " CREATE TABLE IF NOT EXISTS remote_feed_summary_stats (
 summary_remotefeed_subid varchar(256) COLLATE latin1_general_ci NOT NULL 
 COMMENT 'Remote Feed SubId', 
 summary_gross_impressions bigint NOT NULL 
 COMMENT 'Gross Impressions',
 summary_gross_revenue float(19,6) NOT NULL 
 COMMENT 'Gross Revenue', 
 summary_net_impressions bigint NOT NULL 
 COMMENT 'Net Impressions',
 summary_net_revenue float(19,6) NOT NULL 
 COMMENT 'Net Revenue',
 summary_invalid_impressions bigint NOT NULL 
 COMMENT 'Invalid impressions',
 summary_invalid_revenue float(19,6) NOT NULL 
 COMMENT 'Invalid Revenue',

 PRIMARY KEY (`summary_remotefeed_subid`)
 ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci 
 ";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $creation_message = 'Table [remote_feed_summary_stats] created';
    } //mysqli_query( $connection, $sqla )
else
    {
    $creation_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$creation_message</br>";


?>
  </body>
</html>