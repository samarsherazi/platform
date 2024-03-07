<?php
session_start();
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
// Drop the table if already exists to ensure safe build
//
$deletion_message = '';
$sqla             = " DROP TABLE IF EXISTS Yeesshh_rebuild_master";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [Yeesshh_rebuild_master] deleted';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }

//
// create the Yeesshh_provider_tolerance
//
$creation_message = '';
$sqla             = " CREATE TABLE IF NOT EXISTS Yeesshh_rebuild_master (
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
 master_total_gross_revenue_yeesshh float(19,6) NOT NULL 
 COMMENT 'total Gross Revenue Yeesshh', 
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
 master_average_gross_revenue	float(19,6)			not	NULL,			 
 master_average_net_revenue	float(19,6)			not	NULL,			 	
 master_underpay_amount	float(19,6)			not	NULL,	
 master_underpay_percent	float(19,6)			not	NULL,
 master_estimated_revenue	float(19,6)	not	NULL,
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
    $creation_message = 'Table [Yeesshh_rebuild_master]';
    } //mysqli_query( $connection, $sqla )
else
    {
    $creation_message = "Error MYSQL : " . mysqli_error( $connection );
    }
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
    mysqli_close($connection);
//header('Location:yeesshh_rebuild_Menu.php');
?>
