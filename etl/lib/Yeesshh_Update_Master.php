<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Update_Master.php
// This script is used to maintain the master provider details
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 23-09-2019
// ******************************************************************
$self = $_SERVER[ 'PHP_SELF' ];
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
$background = __DIR__ . DIRECTORY_SEPARATOR ."images" . "yeessshh_bg.jpg";
$logo = __DIR__ . DIRECTORY_SEPARATOR ."images" . "logo.png";

function my_security_save_input( $variable )
    {
    require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    $variable = mysqli_real_escape_string( $connection, trim( $variable ) );
    return $variable;
    }
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
if ( isset( $_REQUEST[ 'remoteid' ] ) )
    {
    $remoteid = (int) $_REQUEST[ 'remoteid' ];
    if ( isset( $_REQUEST[ 'action' ] ) )
        {
        $action = (int) $_REQUEST[ 'action' ];
        if ( isset( $_REQUEST[ 'name' ] ) )
            {
            $name = my_security_save_input( $_REQUEST[ 'name' ] );
            } //isset( $_REQUEST[ 'name' ] )
        else
            {
            $name = '';
            }
        if ( isset( $_REQUEST[ 'status' ] ) )
            {
            $status = my_security_save_input( $_REQUEST[ 'status' ] );
            } //isset( $_REQUEST[ 'status' ] )
        else
            {
            $status = '';
            }
        //
        // set the status message if the name is Blank
        //
        if ( $name != '' )
            {
            $status_message = '';
            } //$name != ''
        if ( $name == '' )
            {
            $status         = 'A';
            $status_message = 'Name Must be Input';
            } //$name == ''
//
//  Control record   Yeesshh_provider_control
//
//  #   Name                                        Type                Comments	
//  1   provider_remote_feed_id                     int(2)              Remote Feed ID	
//  2   provider_control_name                       varchar(512)        Provider Mapping Name	
//  3   provider_control_master_id                  smallint(6)         Provider ID	
//  4   provider_control_id_name                    varchar(512)        Provider Name	
//  5   provider_control_feed                       int(2)              Number of Feed Mapping Codes Used	
//  6   provider_control_curl                       int(2)              Number of Curl Steps Needed	
//  7   provider_control_data                       varchar(1)          Provider Data C=Csv J=Json X=Xml	
//  8   provider_control_file                       int(2)              Number of File Mappings Used	
//  9   provider_control_header                     int(2)              Number of File Header Lines	
//  10  provider_control_frequency                  varchar(1)          Provider Frequency H=Hourly D=Daily	
//  11  provider_control_01_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  12  provider_control_01_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  13  provider_control_01_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  14  provider_control_01_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  15  provider_control_01_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  16  provider_control_02_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  17  provider_control_02_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  18  provider_control_02_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  19  provider_control_02_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  20  provider_control_02_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  21  provider_control_03_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  22  provider_control_03_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  23  provider_control_status                     varchar(1)          Provider Status A=Active S=Suspended	
//  24  provider_control_message                    varchar(256)        Provider Control Message		
//********************************************************************************************************************	
          if ( $action == 1 )
            {
$subdate = date('Y-m-d');
$subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
        $sqla        = "INSERT INTO Yeesshh_provider_master
 ( 
master_remote_feed_id	,		
master_sub_record	,		
master_sub_name	,		
master_sub_date,		
master_provider_name	,		
master_batches	,		
master_total_line	,		
master_total_gross_impressions	,		
master_total_gross_revenue	,		
master_total_gross_revenue_yeesshh	,		
master_total_net_impressions	,		
master_total_net_revenue	,		
master_total_invalid_impressions	,		
master_total_invalid_revenue	,		
master_daily_line	,		
master_daily_gross_impressions	,		
master_daily_gross_revenue	,		
master_daily_gross_revenue_yeesshh	,		
master_daily_net_impressions	,		
master_daily_net_revenue	,		
master_daily_invalid_impressions	,		
master_daily_invalid_revenue	,		
master_lower_line	,		
master_lower_gross_impressions	,		
master_lower_gross_revenue	,		
master_lower_net_impressions	,		
master_lower_net_revenue	,		
master_lower_invalid_impressions	,		
master_lower_invalid_revenue	,		
master_upper_line	,	
master_upper_gross_impressions	,		
master_upper_gross_revenue	,		
master_upper_net_impressions	,		
master_upper_net_revenue	,		
master_upper_invalid_impressions	,		
master_upper_invalid_revenue	,		
master_average_gross_revenue	,	
master_average_net_revenue	,		
master_underpay_amount	,		
master_underpay_percent	,		
master_estimated_revenue	,		
master_status	,		
master_message		
                               
 ) VALUES ( 
 '$remoteid', 
 '0',
 'Tolerance Checking Record',
 '$subdate',
 '$name', 
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,	
 '$status',
 '$status_message'
 );";
$result      = $connection->query( $sqla );
$subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
$underdate = $subdate;
  $sqla        = "INSERT INTO Yeesshh_provider_master
 ( 
master_remote_feed_id	,		
master_sub_record	,		
master_sub_name	,		
master_sub_date,		
master_provider_name	,		
master_batches	,		
master_total_line	,		
master_total_gross_impressions	,		
master_total_gross_revenue	,		
master_total_gross_revenue_yeesshh	,		
master_total_net_impressions	,		
master_total_net_revenue	,		
master_total_invalid_impressions	,		
master_total_invalid_revenue	,		
master_daily_line	,		
master_daily_gross_impressions	,		
master_daily_gross_revenue	,		
master_daily_gross_revenue_yeesshh	,		
master_daily_net_impressions	,		
master_daily_net_revenue	,		
master_daily_invalid_impressions	,		
master_daily_invalid_revenue	,		
master_lower_line	,		
master_lower_gross_impressions	,		
master_lower_gross_revenue	,		
master_lower_net_impressions	,		
master_lower_net_revenue	,		
master_lower_invalid_impressions	,		
master_lower_invalid_revenue	,		
master_upper_line	,	
master_upper_gross_impressions	,		
master_upper_gross_revenue	,		
master_upper_net_impressions	,		
master_upper_net_revenue	,		
master_upper_invalid_impressions	,		
master_upper_invalid_revenue	,		
master_average_gross_revenue	,	
master_average_net_revenue	,		
master_underpay_amount	,		
master_underpay_percent	,		
master_estimated_revenue	,		
master_status	,		
master_message		                                
 ) VALUES ( 
 '$remoteid', 
 '1',
 'Underpay 1 day Ago',
 '$subdate',
 '$name', 
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,	
 '$status',
 '$status_message'
 );";
$result      = $connection->query( $sqla );
$subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );

  $sqla        = "INSERT INTO Yeesshh_provider_master
 ( 
master_remote_feed_id	,		
master_sub_record	,		
master_sub_name	,		
master_sub_date,		
master_provider_name	,		
master_batches	,		
master_total_line	,		
master_total_gross_impressions	,		
master_total_gross_revenue	,		
master_total_gross_revenue_yeesshh	,		
master_total_net_impressions	,		
master_total_net_revenue	,		
master_total_invalid_impressions	,		
master_total_invalid_revenue	,		
master_daily_line	,		
master_daily_gross_impressions	,		
master_daily_gross_revenue	,		
master_daily_gross_revenue_yeesshh	,		
master_daily_net_impressions	,		
master_daily_net_revenue	,		
master_daily_invalid_impressions	,		
master_daily_invalid_revenue	,		
master_lower_line	,		
master_lower_gross_impressions	,		
master_lower_gross_revenue	,		
master_lower_net_impressions	,		
master_lower_net_revenue	,		
master_lower_invalid_impressions	,		
master_lower_invalid_revenue	,		
master_upper_line	,	
master_upper_gross_impressions	,		
master_upper_gross_revenue	,		
master_upper_net_impressions	,		
master_upper_net_revenue	,		
master_upper_invalid_impressions	,		
master_upper_invalid_revenue	,		
master_average_gross_revenue	,	
master_average_net_revenue	,		
master_underpay_amount	,		
master_underpay_percent	,		
master_estimated_revenue	,		
master_status	,		
master_message		                                
 ) VALUES ( 
 '$remoteid', 
 '2',
 'Underpay 2 days Ago',
 '$subdate',
 '$name', 
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,	
 '$status',
 '$status_message'
 );";
$result      = $connection->query( $sqla );
$subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
  $sqla        = "INSERT INTO Yeesshh_provider_master
 ( 
master_remote_feed_id	,		
master_sub_record	,		
master_sub_name	,		
master_sub_date,		
master_provider_name	,		
master_batches	,		
master_total_line	,		
master_total_gross_impressions	,		
master_total_gross_revenue	,		
master_total_gross_revenue_yeesshh	,		
master_total_net_impressions	,		
master_total_net_revenue	,		
master_total_invalid_impressions	,		
master_total_invalid_revenue	,		
master_daily_line	,		
master_daily_gross_impressions	,		
master_daily_gross_revenue	,		
master_daily_gross_revenue_yeesshh	,		
master_daily_net_impressions	,		
master_daily_net_revenue	,		
master_daily_invalid_impressions	,		
master_daily_invalid_revenue	,		
master_lower_line	,		
master_lower_gross_impressions	,		
master_lower_gross_revenue	,		
master_lower_net_impressions	,		
master_lower_net_revenue	,		
master_lower_invalid_impressions	,		
master_lower_invalid_revenue	,		
master_upper_line	,	
master_upper_gross_impressions	,		
master_upper_gross_revenue	,		
master_upper_net_impressions	,		
master_upper_net_revenue	,		
master_upper_invalid_impressions	,		
master_upper_invalid_revenue	,		
master_average_gross_revenue	,	
master_average_net_revenue	,		
master_underpay_amount	,		
master_underpay_percent	,		
master_estimated_revenue	,		
master_status	,		
master_message		                             
 ) VALUES ( 
 '$remoteid', 
 '3',
 'Underpay 3 days Ago',
 '$subdate',
 '$name', 
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,	
 '$status',
 '$status_message'
 );";
$result      = $connection->query( $sqla );
$subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
  $sqla        = "INSERT INTO Yeesshh_provider_master
 ( 
master_remote_feed_id	,		
master_sub_record	,		
master_sub_name	,		
master_sub_date,		
master_provider_name	,		
master_batches	,		
master_total_line	,		
master_total_gross_impressions	,		
master_total_gross_revenue	,		
master_total_gross_revenue_yeesshh	,		
master_total_net_impressions	,		
master_total_net_revenue	,		
master_total_invalid_impressions	,		
master_total_invalid_revenue	,		
master_daily_line	,		
master_daily_gross_impressions	,		
master_daily_gross_revenue	,		
master_daily_gross_revenue_yeesshh	,		
master_daily_net_impressions	,		
master_daily_net_revenue	,		
master_daily_invalid_impressions	,		
master_daily_invalid_revenue	,		
master_lower_line	,		
master_lower_gross_impressions	,		
master_lower_gross_revenue	,		
master_lower_net_impressions	,		
master_lower_net_revenue	,		
master_lower_invalid_impressions	,		
master_lower_invalid_revenue	,		
master_upper_line	,	
master_upper_gross_impressions	,		
master_upper_gross_revenue	,		
master_upper_net_impressions	,		
master_upper_net_revenue	,		
master_upper_invalid_impressions	,		
master_upper_invalid_revenue	,		
master_average_gross_revenue	,	
master_average_net_revenue	,		
master_underpay_amount	,		
master_underpay_percent	,		
master_estimated_revenue	,		
master_status	,		
master_message		                                
 ) VALUES ( 
 '$remoteid', 
 '4',
 'Underpay 4 days Ago',
 '$subdate',
 '$name', 
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,	
 '$status',
 '$status_message'
 );";
$result      = $connection->query( $sqla );
$subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
  $sqla        = "INSERT INTO Yeesshh_provider_master
 ( 
master_remote_feed_id	,		
master_sub_record	,		
master_sub_name	,		
master_sub_date,		
master_provider_name	,		
master_batches	,		
master_total_line	,		
master_total_gross_impressions	,		
master_total_gross_revenue	,		
master_total_gross_revenue_yeesshh	,		
master_total_net_impressions	,		
master_total_net_revenue	,		
master_total_invalid_impressions	,		
master_total_invalid_revenue	,		
master_daily_line	,		
master_daily_gross_impressions	,		
master_daily_gross_revenue	,		
master_daily_gross_revenue_yeesshh	,		
master_daily_net_impressions	,		
master_daily_net_revenue	,		
master_daily_invalid_impressions	,		
master_daily_invalid_revenue	,		
master_lower_line	,		
master_lower_gross_impressions	,		
master_lower_gross_revenue	,		
master_lower_net_impressions	,		
master_lower_net_revenue	,		
master_lower_invalid_impressions	,		
master_lower_invalid_revenue	,		
master_upper_line	,	
master_upper_gross_impressions	,		
master_upper_gross_revenue	,		
master_upper_net_impressions	,		
master_upper_net_revenue	,		
master_upper_invalid_impressions	,		
master_upper_invalid_revenue	,		
master_average_gross_revenue	,	
master_average_net_revenue	,		
master_underpay_amount	,		
master_underpay_percent	,		
master_estimated_revenue	,		
master_status	,		
master_message		                                
 ) VALUES ( 
 '$remoteid', 
 '5',
 'Underpay 5 days Ago',
 '$subdate',
 '$name', 
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,	
 '$status',
 '$status_message'
 );";
$result      = $connection->query( $sqla );
$subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
  $sqla        = "INSERT INTO Yeesshh_provider_master
 ( 
master_remote_feed_id	,		
master_sub_record	,		
master_sub_name	,		
master_sub_date,		
master_provider_name	,		
master_batches	,		
master_total_line	,		
master_total_gross_impressions	,		
master_total_gross_revenue	,		
master_total_gross_revenue_yeesshh	,		
master_total_net_impressions	,		
master_total_net_revenue	,		
master_total_invalid_impressions	,		
master_total_invalid_revenue	,		
master_daily_line	,		
master_daily_gross_impressions	,		
master_daily_gross_revenue	,		
master_daily_gross_revenue_yeesshh	,		
master_daily_net_impressions	,		
master_daily_net_revenue	,		
master_daily_invalid_impressions	,		
master_daily_invalid_revenue	,		
master_lower_line	,		
master_lower_gross_impressions	,		
master_lower_gross_revenue	,		
master_lower_net_impressions	,		
master_lower_net_revenue	,		
master_lower_invalid_impressions	,		
master_lower_invalid_revenue	,		
master_upper_line	,	
master_upper_gross_impressions	,		
master_upper_gross_revenue	,		
master_upper_net_impressions	,		
master_upper_net_revenue	,		
master_upper_invalid_impressions	,		
master_upper_invalid_revenue	,		
master_average_gross_revenue	,	
master_average_net_revenue	,		
master_underpay_amount	,		
master_underpay_percent	,		
master_estimated_revenue	,		
master_status	,		
master_message		                               
 ) VALUES ( 
 '$remoteid', 
 '6',
 'Underpay 6 days Ago',
 '$subdate',
 '$name', 
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,	
 '$status',
 '$status_message'
 );";
$result      = $connection->query( $sqla );
$subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
  $sqla        = "INSERT INTO Yeesshh_provider_master
 ( 
master_remote_feed_id	,		
master_sub_record	,		
master_sub_name	,		
master_sub_date,		
master_provider_name	,		
master_batches	,		
master_total_line	,		
master_total_gross_impressions	,		
master_total_gross_revenue	,		
master_total_gross_revenue_yeesshh	,		
master_total_net_impressions	,		
master_total_net_revenue	,		
master_total_invalid_impressions	,		
master_total_invalid_revenue	,		
master_daily_line	,		
master_daily_gross_impressions	,		
master_daily_gross_revenue	,		
master_daily_gross_revenue_yeesshh	,		
master_daily_net_impressions	,		
master_daily_net_revenue	,		
master_daily_invalid_impressions	,		
master_daily_invalid_revenue	,		
master_lower_line	,		
master_lower_gross_impressions	,		
master_lower_gross_revenue	,		
master_lower_net_impressions	,		
master_lower_net_revenue	,		
master_lower_invalid_impressions	,		
master_lower_invalid_revenue	,		
master_upper_line	,	
master_upper_gross_impressions	,		
master_upper_gross_revenue	,		
master_upper_net_impressions	,		
master_upper_net_revenue	,		
master_upper_invalid_impressions	,		
master_upper_invalid_revenue	,		
master_average_gross_revenue	,	
master_average_net_revenue	,		
master_underpay_amount	,		
master_underpay_percent	,		
master_estimated_revenue	,		
master_status	,		
master_message		                               
 ) VALUES ( 
 '$remoteid', 
 '7',
 'Underpay 7 days Ago',
 '$subdate',
 '$name', 
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,	
 '$status',
 '$status_message'
 );";
$result      = $connection->query( $sqla );
$subdate = date('Y-m-d');
$subdate = date( "Y-m-d", strtotime( "$subdate -1 day" ) );
  $sqla        = "INSERT INTO Yeesshh_provider_master
 ( 
master_remote_feed_id	,		
master_sub_record	,		
master_sub_name	,		
master_sub_date,		
master_provider_name	,		
master_batches	,		
master_total_line	,		
master_total_gross_impressions	,		
master_total_gross_revenue	,		
master_total_gross_revenue_yeesshh	,		
master_total_net_impressions	,		
master_total_net_revenue	,		
master_total_invalid_impressions	,		
master_total_invalid_revenue	,		
master_daily_line	,		
master_daily_gross_impressions	,		
master_daily_gross_revenue	,		
master_daily_gross_revenue_yeesshh	,		
master_daily_net_impressions	,		
master_daily_net_revenue	,		
master_daily_invalid_impressions	,		
master_daily_invalid_revenue	,		
master_lower_line	,		
master_lower_gross_impressions	,		
master_lower_gross_revenue	,		
master_lower_net_impressions	,		
master_lower_net_revenue	,		
master_lower_invalid_impressions	,		
master_lower_invalid_revenue	,		
master_upper_line	,	
master_upper_gross_impressions	,		
master_upper_gross_revenue	,		
master_upper_net_impressions	,		
master_upper_net_revenue	,		
master_upper_invalid_impressions	,		
master_upper_invalid_revenue	,		
master_average_gross_revenue	,	
master_average_net_revenue	,		
master_underpay_amount	,		
master_underpay_percent	,		
master_estimated_revenue	,		
master_status	,		
master_message		                               
 ) VALUES ( 
 '$remoteid', 
 '8',
 'Underpay Calculations',
 '$underdate',
 '$name', 
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,		
 '0'	,			
 '0'	,			
 '0'	,			
 '0'	,	
 '$status',
 '$status_message'
 );";
$result      = $connection->query( $sqla );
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

            $sqla       = "INSERT INTO Yeesshh_provider_control 
            ( 
            provider_control_id,	                	
            provider_control_name,	                	
            provider_control_master_id,	        	
            provider_control_id_name,	            	
            provider_control_feed,	                	
            provider_control_curl,	                	
            provider_control_data,	                	
            provider_control_file,  
            provider_control_header,             	
            provider_control_frequency,	
            provider_control_01_CURLOPT_URL,	       	
            provider_control_01_CURLOPT_HTTPHEADER,		
            provider_control_01_CURLOPT_POSTFIELDS,	
            provider_control_01_CURLOPT_POSTFIELDS_Type,
            provider_control_01_CURLOPT_RESULT_Type,	
            provider_control_02_CURLOPT_URL,	        	
            provider_control_02_CURLOPT_HTTPHEADER,		
            provider_control_02_CURLOPT_POSTFIELDS,
            provider_control_02_CURLOPT_POSTFIELDS_Type,
            provider_control_02_CURLOPT_RESULT_Type,
            provider_control_03_CURLOPT_HTTPHEADER,
            provider_control_03_CURLOPT_RESULT_Type, 
            provider_control_03_CURLOPT_RESULT_Json,       	
            provider_control_status,	            	
            provider_control_message	 
            ) 
            VALUES 
            ( 
            '$remoteid',
            '$name',
            '$remoteid',
            '$name', 
            '0', 
            '1', 
            '', 
            '0',
            '0',
            '',
            '0',	       	
            '0',		
            '0',
            '',	
            '',			
            '0',	        	
            '0',		
            '0',
            '',
            '',	
            '0',
            '',	
            '',	 
            'S',
            'New Record for Mapping '
            );";
            if (mysqli_query($connection, $sqla)) {
                $provider_control_id = mysqli_insert_id($connection);
            } 
            else 
            {
                          echo "Error MYSQL : " .$sqla." Failed ". mysqli_error( $connection );
            }

            $remoteid = -1;
            } //$action == 1
//
//  Control record   Yeesshh_provider_control
//
//  #   Name                                        Type                Comments	
//  1   provider_remote_feed_id                     int(2)              Remote Feed ID	
//  2   provider_control_name                       varchar(512)        Provider Mapping Name	
//  3   provider_control_master_id                  smallint(6)         Provider ID	
//  4   provider_control_id_name                    varchar(512)        Provider Name	
//  5   provider_control_feed                       int(2)              Number of Feed Mapping Codes Used	
//  6   provider_control_curl                       int(2)              Number of Curl Steps Needed	
//  7   provider_control_data                       varchar(1)          Provider Data C=Csv J=Json X=Xml	
//  8   provider_control_file                       int(2)              Number of File Mappings Used	
//  9   provider_control_header                     int(2)              Number of File Header Lines	
//  10  provider_control_frequency                  varchar(1)          Provider Frequency H=Hourly D=Daily	
//  11  provider_control_01_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  12  provider_control_01_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  13  provider_control_01_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  14  provider_control_01_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  15  provider_control_01_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  16  provider_control_02_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  17  provider_control_02_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  18  provider_control_02_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  19  provider_control_02_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  20  provider_control_02_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  21  provider_control_03_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  22  provider_control_03_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  23  provider_control_status                     varchar(1)          Provider Status A=Active S=Suspended	
//  24  provider_control_message                    varchar(256)        Provider Control Message		
//  ********************************************************************************************************************	  
      if ( $action == 2 )
            {
            $sqla   = "UPDATE Yeesshh_provider_master
 SET 
 master_provider_name = '$name', 
 master_status = '$status',
 master_message = '$status_message'
 WHERE master_remote_feed_id = '$remoteid';";
            $result = $connection->query( $sqla );
//
// also update any provider mapping records to show the status if it has been set to suspended
//
            if ( $status == 'S' )
                {
//
//    Update the control record   Yeesshh_provider_control
//  #	  Name	                                Type	          Comments	
//  1	  provider_control_id	                  smallint(6)			Provider Id	
//  2	  provider_control_name	                varchar(512)	  Provider Mapping Name	
//  3	  provider_control_master_id	          smallint(6)			Provider ID	
//  4	  provider_control_id_name	            varchar(512)	  Provider Name	
//  5	  provider_control_feed	                int(2)			    Number of Feed Mapping Codes Used	
//  6	  provider_control_curl	                int(2)			    Number of Curl Steps Needed	
//  7	  provider_control_data	                varchar(1)	    Provider Data C=Csv J=Json X=Xml	
//  8	  provider_control_file	                int(2)			    Number of File Mappings Used	
//  9	  provider_control_frequency	          varchar(1)	    Provider Frequency H=Hourly D=Daily	
//  10	provider_control_status	              varchar(1)	    Provider Status A=Active S=Suspended	
//  11	provider_control_message	            varchar(256)	  Provider Control Message	
//  ********************************************************************************************************************* 
//
            $sqla        = "UPDATE Yeesshh_provider_control
 SET 
 provider_control_status = '$status', 
 provider_control_message = 'Master Provider Id is Suspended'
 WHERE provider_remote_feed_id = '$remoteid';";
                $result = $connection->query( $sqla );
                } //$status == 'S'
            $remoteid = -1;
            } //$action == 2
//
//  Control record   Yeesshh_provider_control
//
//  #   Name                                        Type                Comments	
//  1   provider_remote_feed_id                     int(2)              Remote Feed ID	
//  2   provider_control_name                       varchar(512)        Provider Mapping Name	
//  3   provider_control_master_id                  smallint(6)         Provider ID	
//  4   provider_control_id_name                    varchar(512)        Provider Name	
//  5   provider_control_feed                       int(2)              Number of Feed Mapping Codes Used	
//  6   provider_control_curl                       int(2)              Number of Curl Steps Needed	
//  7   provider_control_data                       varchar(1)          Provider Data C=Csv J=Json X=Xml	
//  8   provider_control_file                       int(2)              Number of File Mappings Used	
//  9   provider_control_header                     int(2)              Number of File Header Lines	
//  10  provider_control_frequency                  varchar(1)          Provider Frequency H=Hourly D=Daily	
//  11  provider_control_01_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  12  provider_control_01_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  13  provider_control_01_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  14  provider_control_01_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  15  provider_control_01_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  16  provider_control_02_CURLOPT_URL             int(2)              Number of mappings CURLOPT_URL	
//  17  provider_control_02_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  18  provider_control_02_CURLOPT_POSTFIELDS      int(2)              Number of mappings CURLOPT_POSTFIELDS	
//  19  provider_control_02_CURLOPT_POSTFIELDS_Type varchar(1)          Data Type S=Standard J=Json X=Xml	
//  20  provider_control_02_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  21  provider_control_03_CURLOPT_HTTPHEADER      int(2)              Number of mappings CURLOPT_HTTPHEADER	
//  22  provider_control_03_CURLOPT_RESULT_Type     varchar(1)          Data Type S=Standard J=Json X=Xml	
//  23  provider_control_status                     varchar(1)          Provider Status A=Active S=Suspended	
//  24  provider_control_message                    varchar(256)        Provider Control Message		
//********************************************************************************************************************	       
 if ( $action == 7 )
            {
            $sqla        = "DELETE FROM Yeesshh_provider_master 
            WHERE          master_remote_feed_id = '$remoteid';";
            $result      = $connection->query( $sqla );
//
//    Update the control record   Yeesshh_provider_control
//  #	  Name	                                Type	          Comments	
//  1	  provider_control_id	                  smallint(6)			Provider Id	
//  2	  provider_control_name	                varchar(512)	  Provider Mapping Name	
//  3	  provider_control_master_id	          smallint(6)			Provider ID	
//  4	  provider_control_id_name	            varchar(512)	  Provider Name	
//  5	  provider_control_feed	                int(2)			    Number of Feed Mapping Codes Used	
//  6	  provider_control_curl	                int(2)			    Number of Curl Steps Needed	
//  7	  provider_control_data	                varchar(1)	    Provider Data C=Csv J=Json X=Xml	
//  8	  provider_control_file	                int(2)			    Number of File Mappings Used	
//  9	  provider_control_frequency	          varchar(1)	    Provider Frequency H=Hourly D=Daily	
//  10	provider_control_status	              varchar(1)	    Provider Status A=Active S=Suspended	
//  11	provider_control_message	            varchar(256)	  Provider Control Message	
//  ********************************************************************************************************************* 
//
            $sqla        = "DELETE FROM Yeesshh_provider_control
            WHERE provider_remote_feed_id = '$remoteid';";
            $result      = $connection->query( $sqla );
            $sqla        = "DELETE FROM Yeesshh_provider_mapping
            WHERE provider_master_id = '$remoteid';";
            $result      = $connection->query( $sqla );
            $remoteid = -1;
            } 
        } 
    } 
else
    {
    $remoteid = -1;
    }
?>
<!doctype html>
</head>
<title>Maintain Etl Master Provider Record</title>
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
    height: 160px; 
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

</style>
</head>
 <body>
<div class="background-image">
   <div class="background-logo"> 
    </div>
    <div class="background-text">
        <h1 style="font-size:30px">Maintain ETL Provider Master Record</h1>
        <h3>VERSION 1.0</h3>
    </div>
</div>
<table id="yeesshh-table-outer">
  <tr>
    <td> 
      <table id="yeesshh-table-header">
        <tr>
         <th style="width:5%">Remote Feed Id</th>
         <th style="width:20%">Name</th>
         <th style="width:10%">Status</th> 
         <th style="width:55%">Status Message</th> 
         <th style="width:10%">Del</th> 
        </tr>
      </table>
    </td>
  </tr>
   <tr>
    <td>
       <div class="scroll-table">
       <table id="yeesshh-table-row">
<?php
$edit_id     = '';
$edit_name   = '';
$edit_status = '';
//  2  master_remote_feed_id                         smallint(6)        Remote Feed ID
//  3  master_sub_record                             smallint(6)        Master Sub_record
//  4  master_sub_name                               varchar(512)       Master Sub_record name
//  5  master_provider_name                          varchar(512)       Provider Name
//  6  master_batches                                bigint(20)         Total Number of Batches
//  7  master_total_line                             bigint(20)         Total Batch Lines
//  8  master_total_gross_impressions                bigint(20)         Total Gross Impressions
//  9  master_total_gross_revenue                    float(19 6)        Total Gross Revenue
//  10 master_total_net_impressions                  bigint(20)         Total Net Impressions
//  11 master_total_net_revenue                      float(19 6)        Total Net Revenue
//  12 master_total_invalid_impressions              bigint(20)         Total Invalid impressions
//  13 master_total_invalid_revenue                  float(19 6)        Total Invalid Revenue
//  14 master_daily_line                             bigint(20)         Daily Batch Lines
//  15 master_daily_gross_impressions                bigint(20)         Daily Gross Impressions
//  16 master_daily_gross_revenue                    float(19 6)        Daily Gross Revenue
//  17 master_daily_net_impressions                  bigint(20)         Daily Net Impressions
//  18 master_daily_net_revenue                      float(19 6)        Daily Net Revenue
//  19 master_daily_invalid_impressions              bigint(20)         Daily Invalid impressions
//  20 master_daily_invalid_revenue                  float(19 6)        Daily Invalid Revenue
//  21 master_lower_line                             bigint(20)         Lower Batch Lines
//  22 master_lower_gross_impressions                bigint(20)         Lower Gross Impressions
//  23 master_lower_gross_revenue                    float(19 6)        Lower Gross Revenue
//  24 master_lower_net_impressions                  bigint(20)         Lower Net Impressions
//  25 master_lower_net_revenue                      float(19 6)        Lower Net Revenue
//  26 master_lower_invalid_impressions              bigint(20)         Lower Invalid impressions
//  27 master_lower_invalid_revenue                  float(19 6)        Lower Invalid Revenue
//  28 master_upper_line                             bigint(20)         Upper Batch Lines
//  29 master_upper_gross_impressions                bigint(20)         Upper Gross Impressions
//  30 master_upper_gross_revenue                    float(19 6)        Upper Gross Revenue
//  31 master_upper_net_impressions                  bigint(20)         Upper Net Impressions
//  32 master_upper_net_revenue                      float(19 6)        Upper Net Revenue
//  32 master_upper_invalid_impressions              bigint(20)         Upper Invalid impressions
//  33 master_upper_invalid_revenue                  float(19 6)        Upper Invalid Revenue
//  34 master_status                                 varchar(1)         Status A=Active S=Suspended
//  35 master_message                                varchar(256)       Master Message
//  
$sqla        = "SELECT * from Yeesshh_provider_master ";
$sqla        = $sqla . "where master_sub_record = 0 ";
$sqla        = $sqla . "ORDER BY master_remote_feed_id desc";
//
// execute the search
//
if ( mysqli_query( $connection, $sqla ) )
    {
    } //mysqli_query( $connection, $sqla )
else
    {
    echo "Error MYSQL : " . mysqli_error( $connection );
    }
$result = mysqli_query( $connection, $sqla );
//
// If data has been found
//
if ( $result->num_rows > 0 )
    {
    while ( $row = $result->fetch_assoc() )
        {
        $id             = $row[ 'master_remote_feed_id' ];
        $name           = $row[ 'master_provider_name' ];
        $status         = $row[ 'master_status' ];
        if($status == 'A'){
          $status = 'Active';
        }
        if($status == 'S'){
          $status = 'Suspended';
        }
        $status_message = $row[ 'message' ];
        if ( $remoteid == $id )
            {
            $edit_name   = $row[ 'master_provider_name' ];
            $edit_status = $row[ 'master_status' ];
            } //$remoteid == $id
        echo "<tr>";
        echo '<td width="5%">'."<a href='Yeesshh_Update_Master.php?remoteid=$id='>$id</a></td>";
        echo '<td width="20%">'."$name</td>";
        echo '<td width="10%">'."$status</td>";
        echo '<td width="55%">'."$status_message</td>";
        echo '<td width="10%">'."<a href=Yeesshh_Update_Master.php?remoteid=$id&action=7' onclick=\"return confirm('Provider Master $id is about to be deleted.')\">
 <img src=\"dropItem.png\" width=\"16\" height=\"16\" alt=\"del\" />
 </a></td>";
        echo "</tr>";
        } //$row = $result->fetch_assoc()
    } //$result->num_rows > 0
?>
         </table>  
       </div>
    </td>
  </tr>
</table>
<div        class         ="div-form"> 
 <form      action        ="./Yeesshh_Update_Master.php" 
            method        ="post" 
 > 
    <label  for           ="remoteid"> Master Remote Feed Id:</label>
    <input  type          ="number" 
            id            ="remoteid" 
            name          ="remoteid" 
            placeholder   ="remote feed id .." 
            size          ="5" 
            class         ="required" 
            maxlength     ="5"        
            value         ="<?php
                            echo $id; ?>" 
    >
    <br> </br>
    <label  for           ="name">Master Provider Name:</label>
    <input  type          ="text" 
            id            ="name" 
            name          ="name" 
            placeholder   ="Provider Name .." 
            size          =64 
            class         ="required" 
            maxlength     ="64"                    
            value         ="<?php 
                            echo $edit_name;?>"
    >
    <br> </br>
    <label  for           ="status">Master Provider Status:</label>
    <select id            ="status" 
            name          ="status"
    >
                          <?php
                          if ( $edit_status == "A" ) {
                                echo '<option value="A" selected>Active</option>';
                          }
                          else {
                                echo '<option value="A">Active</option>';
                          }
                          if ( $edit_status == "S" ) {
                                echo '<option value="S" selected>Suspended</option>';
                          }
                          else {
                                echo '<option value="S">Suspended</option>';
                          }
                          ?> 
    </select>
    <input  type          ="hidden" 
            id            ="action" 
            name          ="action" 
            value         ="<?php
                          if ( $remoteid > 0 )
                            echo "2";
                          else
                          echo "1";
                          ?>" 
    >
    <input  type          ="submit" 
            value         ="Submit">
    </form>
    <form   action        ="<?php
                            echo $menu;
                          ?>" 
            method        ="post" 
    > 
    <input  type          ="submit" 
            value         ="Return to Menu " 
    > 
    </form>
</div>
 </body>
</html>