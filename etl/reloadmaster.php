<?php
// ******************************************************************
// PHP script reloadmaster.php
// This script is part of the Etl Integration Project 
// It re-creates the master records from scratch if there is a problem   
// Client Yeesshh
// Author Leslie Jarrett
// Version 1.0
// Date 24-10-2019
// ******************************************************************
   require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
   function datazero($connect,$idkey,$codenum){   
  $sqlap                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                          = 0      ,
  master_total_line                       = 0      ,
  master_total_gross_impressions          = 0      ,
  master_total_gross_revenue              = 0      ,
  master_total_gross_revenue_yeesshh      = 0      ,
  master_total_net_impressions            = 0      ,
  master_total_net_revenue                = 0      ,
  master_total_invalid_impressions        = 0      ,
  master_total_invalid_revenue            = 0      ,
  master_daily_line                       = 0      ,
  master_daily_gross_impressions          = 0      ,
  master_daily_gross_revenue              = 0      ,
  master_daily_gross_revenue_yeesshh      = 0      ,
  master_daily_net_impressions            = 0      ,
  master_daily_net_revenue                = 0      ,
  master_daily_invalid_impressions        = 0      ,
  master_daily_invalid_revenue            = 0     ,
  master_lower_line                       = 0     ,
  master_lower_gross_impressions          = 0      ,
  master_lower_gross_revenue              = 0      ,
  master_lower_net_impressions            = 0      ,
  master_lower_net_revenue                = 0       ,
  master_lower_invalid_impressions        = 0       ,
  master_lower_invalid_revenue            = 0      ,
  master_upper_line                       = 0      ,
  master_upper_gross_impressions          = 0      ,
  master_upper_gross_revenue              = 0      ,
  master_upper_net_impressions            = 0      ,
  master_upper_net_revenue                = 0      ,
  master_upper_invalid_impressions        = 0      ,
  master_upper_invalid_revenue            = 0   ,
  master_average_gross_revenue	          = 0,	
  master_average_net_revenue              = 0,		
  master_underpay_amount	                = 0,		
  master_underpay_percent	                = 0,		
  master_estimated_revenue	              = 0	   
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '$codenum';";
 if (mysqli_query($connect, $sqlap)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error( $connect );
  }
  return $key;
}
  function datacode0($connect,$idkey){ 
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . " AND master_sub_record = '0' ";
  //
  // execute the search
  //
  $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
  if ( $resultb->num_rows > 0 )
    {
    while ( $rowb = $resultb->fetch_assoc() )
      {
  $master_sub_date                         = $rowb[ 'master_sub_date' ];  
  $master_batches                          = $rowb[ 'master_batches' ];
  $master_total_line                       = $rowb[ 'master_total_line' ];
  $master_total_gross_impressions          = $rowb[ 'master_total_gross_impressions' ];
  $master_total_gross_revenue              = $rowb[ 'master_total_gross_revenue' ];
  $master_total_gross_revenue_yeesshh      = $rowb[ 'master_total_gross_yeesshh' ];
  $master_total_net_impressions            = $rowb[ 'master_total_net_impressions' ];
  $master_total_net_revenue                = $rowb[ 'master_total_net_revenue' ];
  $master_total_invalid_impressions        = $rowb[ 'master_total_invalid_impressions' ];
  $master_total_invalid_revenue            = $rowb[ 'master_total_invalid_revenue' ];
  $master_daily_line                       = $rowb[ 'master_daily_line' ];
  $master_daily_gross_impressions          = $rowb[ 'master_daily_gross_impressions' ];
  $master_daily_gross_revenue              = $rowb[ 'master_daily_gross_revenue' ];
  $master_daily_gross_revenue_yeesshh      = $rowb[ 'master_daily_gross_revenue_yeesshh' ];
  $master_daily_net_impressions            = $rowb[ 'master_daily_net_impressions' ];
  $master_daily_net_revenue                = $rowb[ 'master_daily_net_revenue' ];
  $master_daily_invalid_impressions        = $rowb[ 'master_daily_invalid_impressions' ];
  $master_daily_invalid_revenue            = $rowb[ 'master_daily_invalid_revenue' ];
  $master_lower_line                       = $rowb[ 'master_lower_line' ];
  $master_lower_gross_impressions          = $rowb[ 'master_lower_gross_impressions' ];
  $master_lower_gross_revenue              = $rowb[ 'master_lower_gross_revenue' ];
  $master_lower_net_impressions            = $rowb[ 'master_lower_net_impressions' ];
  $master_lower_net_revenue                = $rowb[ 'master_lower_net_revenue' ];
  $master_lower_invalid_impressions        = $rowb[ 'master_lower_invalid_impressions' ];
  $master_lower_invalid_revenue            = $rowb[ 'master_lower_invalid_revenue' ];
  $master_upper_line                       = $rowb[ 'master_upper_line' ];
  $master_upper_gross_impressions          = $rowb[ 'master_upper_gross_impressions' ];
  $master_upper_gross_revenue              = $rowb[ 'master_upper_gross_revenue ' ];
  $master_upper_net_impressions            = $rowb[ 'master_upper_net_impressions' ];
  $master_upper_net_revenue                = $rowb[ 'master_upper_net_revenue' ];
  $master_upper_invalid_impressions        = $rowb[ 'master_upper_invalid_impressions' ];
  $master_upper_invalid_revenue            = $rowb[ 'master_upper_invalid_revenue' ];  
      }
    }
  $sqlc   = "SELECT * from Yeesshh_batch_header ";
  $sqlc   = $sqlc . " WHERE batch_header_mapping_id ='$idkey' ";
  //
  // execute the search
  //
  $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
       $batch_header_line                  = $rowc[ 'batch_header_line' ];
       $batch_header_feed_date             = $rowc[ 'batch_header_feed_date' ];
       $batch_header_gross_impressions     = $rowc[ 'batch_header_gross_impressions' ];
       $batch_header_gross_revenue         = $rowc[ 'batch_header_gross_revenue' ]; 
       $batch_header_net_impressions       = $rowc[ 'batch_header_net_impressions' ]; 
       $batch_header_net_revenue           = $rowc[ 'batch_header_net_revenue' ]; 
       $batch_header_invalid_impressions   = $rowc[ 'batch_header_invalid_impressions' ]; 
       $batch_header_invalid_revenue       = $rowc[ 'batch_header_invalid_revenue' ];    
//
// Add the batch totals to the master record 
//
$master_batches                     = $master_batches + 1;
$master_total_line                  = $master_total_line + $batch_header_line;
$master_total_gross_impressions     = $master_total_gross_impressions + $batch_header_gross_impressions;
$master_total_gross_revenue         = $master_total_gross_revenue + $batch_header_gross_revenue;
$master_total_net_impressions       = $master_total_net_impressions + $batch_header_net_impressions ;
$master_total_net_revenue           = $master_total_net_revenue + $batch_header_net_revenue;
$master_total_invalid_impressions   = $master_total_invalid_impressions + $batch_header_invalid_impressions;
$master_total_invalid_revenue       = $master_total_invalid_revenue + $batch_header_invalid_revenue;
if($batch_header_feed_date == $master_sub_date ) {
$master_daily_line                       = $batch_header_line;
$master_daily_gross_impressions          = $batch_header_gross_impressions;
$master_daily_gross_revenue              = $batch_header_gross_revenue;
$master_daily_net_impressions            = $batch_header_net_impressions;
$master_daily_net_revenue                = $batch_header_net_revenue;
$master_daily_invalid_impressions        = $batch_header_invalid_impressions;
$master_daily_invalid_revenue            = $batch_header_invalid_revenue; 
}
      }
    }
  $sqlad                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$master_batches'      ,
  master_daily_line                = '$master_daily_line',
  master_daily_gross_impressions   = '$master_daily_gross_impressions',
  master_daily_gross_revenue       = '$master_daily_gross_revenue' ,
  master_daily_net_impressions     = '$master_daily_net_impressions',
  master_daily_net_revenue         = '$master_daily_net_revenue',
  master_daily_invalid_impressions = '$master_daily_invalid_impressions',
  master_daily_invalid_revenue     = '$master_daily_invalid_revenue',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue' ,
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue'
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '0';";
 if (mysqli_query($connect, $sqlad)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
  }

  return $key;
}
  function datacode1($connect,$idkey){ 
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . " AND master_sub_record = '1' ";
  //
  // execute the search
  //
  $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
  if ( $resultb->num_rows > 0 )
    {
    while ( $rowb = $resultb->fetch_assoc() )
      {
  $master_sub_date                         = $rowb[ 'master_sub_date' ];  
  $master_batches                          = $rowb[ 'master_batches' ];
  $master_total_line                       = $rowb[ 'master_total_line' ];
  $master_total_gross_impressions          = $rowb[ 'master_total_gross_impressions' ];
  $master_total_gross_revenue              = $rowb[ 'master_total_gross_revenue' ];
  $master_total_gross_revenue_yeesshh      = $rowb[ 'master_total_gross_yeesshh' ];
  $master_total_net_impressions            = $rowb[ 'master_total_net_impressions' ];
  $master_total_net_revenue                = $rowb[ 'master_total_net_revenue' ];
  $master_total_invalid_impressions        = $rowb[ 'master_total_invalid_impressions' ];
  $master_total_invalid_revenue            = $rowb[ 'master_total_invalid_revenue' ];
  $master_daily_line                       = $rowb[ 'master_daily_line' ];
  $master_daily_gross_impressions          = $rowb[ 'master_daily_gross_impressions' ];
  $master_daily_gross_revenue              = $rowb[ 'master_daily_gross_revenue' ];
  $master_daily_gross_revenue_yeesshh      = $rowb[ 'master_daily_gross_revenue_yeesshh' ];
  $master_daily_net_impressions            = $rowb[ 'master_daily_net_impressions' ];
  $master_daily_net_revenue                = $rowb[ 'master_daily_net_revenue' ];
  $master_daily_invalid_impressions        = $rowb[ 'master_daily_invalid_impressions' ];
  $master_daily_invalid_revenue            = $rowb[ 'master_daily_invalid_revenue' ];
  $master_lower_line                       = $rowb[ 'master_lower_line' ];
  $master_lower_gross_impressions          = $rowb[ 'master_lower_gross_impressions' ];
  $master_lower_gross_revenue              = $rowb[ 'master_lower_gross_revenue' ];
  $master_lower_net_impressions            = $rowb[ 'master_lower_net_impressions' ];
  $master_lower_net_revenue                = $rowb[ 'master_lower_net_revenue' ];
  $master_lower_invalid_impressions        = $rowb[ 'master_lower_invalid_impressions' ];
  $master_lower_invalid_revenue            = $rowb[ 'master_lower_invalid_revenue' ];
  $master_upper_line                       = $rowb[ 'master_upper_line' ];
  $master_upper_gross_impressions          = $rowb[ 'master_upper_gross_impressions' ];
  $master_upper_gross_revenue              = $rowb[ 'master_upper_gross_revenue ' ];
  $master_upper_net_impressions            = $rowb[ 'master_upper_net_impressions' ];
  $master_upper_net_revenue                = $rowb[ 'master_upper_net_revenue' ];
  $master_upper_invalid_impressions        = $rowb[ 'master_upper_invalid_impressions' ];
  $master_upper_invalid_revenue            = $rowb[ 'master_upper_invalid_revenue' ];  
      }
    }
  $sqlc   = "SELECT * from Yeesshh_batch_header ";
  $sqlc   = $sqlc . " WHERE batch_header_mapping_id ='$idkey' ";
  $sqlc   = $sqlc . " AND   batch_header_feed_date <='$master_sub_date' ";
  //
  // execute the search
  //
  $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
       $batch_header_line                  = $rowc[ 'batch_header_line' ];
       $batch_header_feed_date             = $rowc[ 'batch_header_feed_date' ];
       $batch_header_gross_impressions     = $rowc[ 'batch_header_gross_impressions' ];
       $batch_header_gross_revenue         = $rowc[ 'batch_header_gross_revenue' ]; 
       $batch_header_net_impressions       = $rowc[ 'batch_header_net_impressions' ]; 
       $batch_header_net_revenue           = $rowc[ 'batch_header_net_revenue' ]; 
       $batch_header_invalid_impressions   = $rowc[ 'batch_header_invalid_impressions' ]; 
       $batch_header_invalid_revenue       = $rowc[ 'batch_header_invalid_revenue' ];    
//
// Add the batch totals to the master record 
//
$master_batches                     = $master_batches + 1;
$master_total_line                  = $master_total_line + $batch_header_line;
$master_total_gross_impressions     = $master_total_gross_impressions + $batch_header_gross_impressions;
$master_total_gross_revenue         = $master_total_gross_revenue + $batch_header_gross_revenue;
$master_total_net_impressions       = $master_total_net_impressions + $batch_header_net_impressions ;
$master_total_net_revenue           = $master_total_net_revenue + $batch_header_net_revenue;
$master_total_invalid_impressions   = $master_total_invalid_impressions + $batch_header_invalid_impressions;
$master_total_invalid_revenue       = $master_total_invalid_revenue + $batch_header_invalid_revenue;
if($batch_header_feed_date == $master_sub_date ) {
$master_daily_line                       = $batch_header_line;
$master_daily_gross_impressions          = $batch_header_gross_impressions;
$master_daily_gross_revenue              = $batch_header_gross_revenue;
$master_daily_net_impressions            = $batch_header_net_impressions;
$master_daily_net_revenue                = $batch_header_net_revenue;
$master_daily_invalid_impressions        = $batch_header_invalid_impressions;
$master_daily_invalid_revenue            = $batch_header_invalid_revenue; 
}
      }
    }
  $sqlad                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$master_batches'      ,
  master_daily_line                = '$master_daily_line',
  master_daily_gross_impressions   = '$master_daily_gross_impressions',
  master_daily_gross_revenue       = '$master_daily_gross_revenue' ,
  master_daily_net_impressions     = '$master_daily_net_impressions',
  master_daily_net_revenue         = '$master_daily_net_revenue',
  master_daily_invalid_impressions = '$master_daily_invalid_impressions',
  master_daily_invalid_revenue     = '$master_daily_invalid_revenue',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue' ,
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue'
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '1';";
 if (mysqli_query($connect, $sqlad)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
  }

  return $key;
}
  function datacode2($connect,$idkey){ 
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . " AND master_sub_record = '2' ";
  //
  // execute the search
  //
  $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
  if ( $resultb->num_rows > 0 )
    {
    while ( $rowb = $resultb->fetch_assoc() )
      {
  $master_sub_date                         = $rowb[ 'master_sub_date' ];  
  $master_batches                          = $rowb[ 'master_batches' ];
  $master_total_line                       = $rowb[ 'master_total_line' ];
  $master_total_gross_impressions          = $rowb[ 'master_total_gross_impressions' ];
  $master_total_gross_revenue              = $rowb[ 'master_total_gross_revenue' ];
  $master_total_gross_revenue_yeesshh      = $rowb[ 'master_total_gross_yeesshh' ];
  $master_total_net_impressions            = $rowb[ 'master_total_net_impressions' ];
  $master_total_net_revenue                = $rowb[ 'master_total_net_revenue' ];
  $master_total_invalid_impressions        = $rowb[ 'master_total_invalid_impressions' ];
  $master_total_invalid_revenue            = $rowb[ 'master_total_invalid_revenue' ];
  $master_daily_line                       = $rowb[ 'master_daily_line' ];
  $master_daily_gross_impressions          = $rowb[ 'master_daily_gross_impressions' ];
  $master_daily_gross_revenue              = $rowb[ 'master_daily_gross_revenue' ];
  $master_daily_gross_revenue_yeesshh      = $rowb[ 'master_daily_gross_revenue_yeesshh' ];
  $master_daily_net_impressions            = $rowb[ 'master_daily_net_impressions' ];
  $master_daily_net_revenue                = $rowb[ 'master_daily_net_revenue' ];
  $master_daily_invalid_impressions        = $rowb[ 'master_daily_invalid_impressions' ];
  $master_daily_invalid_revenue            = $rowb[ 'master_daily_invalid_revenue' ];
  $master_lower_line                       = $rowb[ 'master_lower_line' ];
  $master_lower_gross_impressions          = $rowb[ 'master_lower_gross_impressions' ];
  $master_lower_gross_revenue              = $rowb[ 'master_lower_gross_revenue' ];
  $master_lower_net_impressions            = $rowb[ 'master_lower_net_impressions' ];
  $master_lower_net_revenue                = $rowb[ 'master_lower_net_revenue' ];
  $master_lower_invalid_impressions        = $rowb[ 'master_lower_invalid_impressions' ];
  $master_lower_invalid_revenue            = $rowb[ 'master_lower_invalid_revenue' ];
  $master_upper_line                       = $rowb[ 'master_upper_line' ];
  $master_upper_gross_impressions          = $rowb[ 'master_upper_gross_impressions' ];
  $master_upper_gross_revenue              = $rowb[ 'master_upper_gross_revenue ' ];
  $master_upper_net_impressions            = $rowb[ 'master_upper_net_impressions' ];
  $master_upper_net_revenue                = $rowb[ 'master_upper_net_revenue' ];
  $master_upper_invalid_impressions        = $rowb[ 'master_upper_invalid_impressions' ];
  $master_upper_invalid_revenue            = $rowb[ 'master_upper_invalid_revenue' ];  
      }
    }
  $sqlc   = "SELECT * from Yeesshh_batch_header ";
  $sqlc   = $sqlc . " WHERE batch_header_mapping_id ='$idkey' ";
  $sqlc   = $sqlc . " AND   batch_header_feed_date <='$master_sub_date' ";
  //
  // execute the search
  //
  $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
       $batch_header_line                  = $rowc[ 'batch_header_line' ];
       $batch_header_feed_date             = $rowc[ 'batch_header_feed_date' ];
       $batch_header_gross_impressions     = $rowc[ 'batch_header_gross_impressions' ];
       $batch_header_gross_revenue         = $rowc[ 'batch_header_gross_revenue' ]; 
       $batch_header_net_impressions       = $rowc[ 'batch_header_net_impressions' ]; 
       $batch_header_net_revenue           = $rowc[ 'batch_header_net_revenue' ]; 
       $batch_header_invalid_impressions   = $rowc[ 'batch_header_invalid_impressions' ]; 
       $batch_header_invalid_revenue       = $rowc[ 'batch_header_invalid_revenue' ];    
//
// Add the batch totals to the master record 
//
$master_batches                     = $master_batches + 1;
$master_total_line                  = $master_total_line + $batch_header_line;
$master_total_gross_impressions     = $master_total_gross_impressions + $batch_header_gross_impressions;
$master_total_gross_revenue         = $master_total_gross_revenue + $batch_header_gross_revenue;
$master_total_net_impressions       = $master_total_net_impressions + $batch_header_net_impressions ;
$master_total_net_revenue           = $master_total_net_revenue + $batch_header_net_revenue;
$master_total_invalid_impressions   = $master_total_invalid_impressions + $batch_header_invalid_impressions;
$master_total_invalid_revenue       = $master_total_invalid_revenue + $batch_header_invalid_revenue;
if($batch_header_feed_date == $master_sub_date ) {
$master_daily_line                       = $batch_header_line;
$master_daily_gross_impressions          = $batch_header_gross_impressions;
$master_daily_gross_revenue              = $batch_header_gross_revenue;
$master_daily_net_impressions            = $batch_header_net_impressions;
$master_daily_net_revenue                = $batch_header_net_revenue;
$master_daily_invalid_impressions        = $batch_header_invalid_impressions;
$master_daily_invalid_revenue            = $batch_header_invalid_revenue; 
}
      }
    }
  $sqlad                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$master_batches'      ,
  master_daily_line                = '$master_daily_line',
  master_daily_gross_impressions   = '$master_daily_gross_impressions',
  master_daily_gross_revenue       = '$master_daily_gross_revenue' ,
  master_daily_net_impressions     = '$master_daily_net_impressions',
  master_daily_net_revenue         = '$master_daily_net_revenue',
  master_daily_invalid_impressions = '$master_daily_invalid_impressions',
  master_daily_invalid_revenue     = '$master_daily_invalid_revenue',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue' ,
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue'
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '2';";
 if (mysqli_query($connect, $sqlad)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
  }

  return $key;
}
  function datacode3($connect,$idkey){ 
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . " AND master_sub_record = '3' ";
  //
  // execute the search
  //
  $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
  if ( $resultb->num_rows > 0 )
    {
    while ( $rowb = $resultb->fetch_assoc() )
      {
  $master_sub_date                         = $rowb[ 'master_sub_date' ];  
  $master_batches                          = $rowb[ 'master_batches' ];
  $master_total_line                       = $rowb[ 'master_total_line' ];
  $master_total_gross_impressions          = $rowb[ 'master_total_gross_impressions' ];
  $master_total_gross_revenue              = $rowb[ 'master_total_gross_revenue' ];
  $master_total_gross_revenue_yeesshh      = $rowb[ 'master_total_gross_yeesshh' ];
  $master_total_net_impressions            = $rowb[ 'master_total_net_impressions' ];
  $master_total_net_revenue                = $rowb[ 'master_total_net_revenue' ];
  $master_total_invalid_impressions        = $rowb[ 'master_total_invalid_impressions' ];
  $master_total_invalid_revenue            = $rowb[ 'master_total_invalid_revenue' ];
  $master_daily_line                       = $rowb[ 'master_daily_line' ];
  $master_daily_gross_impressions          = $rowb[ 'master_daily_gross_impressions' ];
  $master_daily_gross_revenue              = $rowb[ 'master_daily_gross_revenue' ];
  $master_daily_gross_revenue_yeesshh      = $rowb[ 'master_daily_gross_revenue_yeesshh' ];
  $master_daily_net_impressions            = $rowb[ 'master_daily_net_impressions' ];
  $master_daily_net_revenue                = $rowb[ 'master_daily_net_revenue' ];
  $master_daily_invalid_impressions        = $rowb[ 'master_daily_invalid_impressions' ];
  $master_daily_invalid_revenue            = $rowb[ 'master_daily_invalid_revenue' ];
  $master_lower_line                       = $rowb[ 'master_lower_line' ];
  $master_lower_gross_impressions          = $rowb[ 'master_lower_gross_impressions' ];
  $master_lower_gross_revenue              = $rowb[ 'master_lower_gross_revenue' ];
  $master_lower_net_impressions            = $rowb[ 'master_lower_net_impressions' ];
  $master_lower_net_revenue                = $rowb[ 'master_lower_net_revenue' ];
  $master_lower_invalid_impressions        = $rowb[ 'master_lower_invalid_impressions' ];
  $master_lower_invalid_revenue            = $rowb[ 'master_lower_invalid_revenue' ];
  $master_upper_line                       = $rowb[ 'master_upper_line' ];
  $master_upper_gross_impressions          = $rowb[ 'master_upper_gross_impressions' ];
  $master_upper_gross_revenue              = $rowb[ 'master_upper_gross_revenue ' ];
  $master_upper_net_impressions            = $rowb[ 'master_upper_net_impressions' ];
  $master_upper_net_revenue                = $rowb[ 'master_upper_net_revenue' ];
  $master_upper_invalid_impressions        = $rowb[ 'master_upper_invalid_impressions' ];
  $master_upper_invalid_revenue            = $rowb[ 'master_upper_invalid_revenue' ];  
      }
    }
  $sqlc   = "SELECT * from Yeesshh_batch_header ";
  $sqlc   = $sqlc . " WHERE batch_header_mapping_id ='$idkey' ";
  $sqlc   = $sqlc . " AND   batch_header_feed_date <='$master_sub_date' ";
  //
  // execute the search
  //
  $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
       $batch_header_line                  = $rowc[ 'batch_header_line' ];
       $batch_header_feed_date             = $rowc[ 'batch_header_feed_date' ];
       $batch_header_gross_impressions     = $rowc[ 'batch_header_gross_impressions' ];
       $batch_header_gross_revenue         = $rowc[ 'batch_header_gross_revenue' ]; 
       $batch_header_net_impressions       = $rowc[ 'batch_header_net_impressions' ]; 
       $batch_header_net_revenue           = $rowc[ 'batch_header_net_revenue' ]; 
       $batch_header_invalid_impressions   = $rowc[ 'batch_header_invalid_impressions' ]; 
       $batch_header_invalid_revenue       = $rowc[ 'batch_header_invalid_revenue' ];    
//
// Add the batch totals to the master record 
//
$master_batches                     = $master_batches + 1;
$master_total_line                  = $master_total_line + $batch_header_line;
$master_total_gross_impressions     = $master_total_gross_impressions + $batch_header_gross_impressions;
$master_total_gross_revenue         = $master_total_gross_revenue + $batch_header_gross_revenue;
$master_total_net_impressions       = $master_total_net_impressions + $batch_header_net_impressions ;
$master_total_net_revenue           = $master_total_net_revenue + $batch_header_net_revenue;
$master_total_invalid_impressions   = $master_total_invalid_impressions + $batch_header_invalid_impressions;
$master_total_invalid_revenue       = $master_total_invalid_revenue + $batch_header_invalid_revenue;
if($batch_header_feed_date == $master_sub_date ) {
$master_daily_line                       = $batch_header_line;
$master_daily_gross_impressions          = $batch_header_gross_impressions;
$master_daily_gross_revenue              = $batch_header_gross_revenue;
$master_daily_net_impressions            = $batch_header_net_impressions;
$master_daily_net_revenue                = $batch_header_net_revenue;
$master_daily_invalid_impressions        = $batch_header_invalid_impressions;
$master_daily_invalid_revenue            = $batch_header_invalid_revenue; 
}
      }
    }
  $sqlad                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$master_batches'      ,
  master_daily_line                = '$master_daily_line',
  master_daily_gross_impressions   = '$master_daily_gross_impressions',
  master_daily_gross_revenue       = '$master_daily_gross_revenue' ,
  master_daily_net_impressions     = '$master_daily_net_impressions',
  master_daily_net_revenue         = '$master_daily_net_revenue',
  master_daily_invalid_impressions = '$master_daily_invalid_impressions',
  master_daily_invalid_revenue     = '$master_daily_invalid_revenue',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue' ,
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue'
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '3';";
 if (mysqli_query($connect, $sqlad)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
  }

  return $key;
}
  function datacode4($connect,$idkey){ 
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . " AND master_sub_record = '4' ";
  //
  // execute the search
  //
  $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
  if ( $resultb->num_rows > 0 )
    {
    while ( $rowb = $resultb->fetch_assoc() )
      {
  $master_sub_date                         = $rowb[ 'master_sub_date' ];  
  $master_batches                          = $rowb[ 'master_batches' ];
  $master_total_line                       = $rowb[ 'master_total_line' ];
  $master_total_gross_impressions          = $rowb[ 'master_total_gross_impressions' ];
  $master_total_gross_revenue              = $rowb[ 'master_total_gross_revenue' ];
  $master_total_gross_revenue_yeesshh      = $rowb[ 'master_total_gross_yeesshh' ];
  $master_total_net_impressions            = $rowb[ 'master_total_net_impressions' ];
  $master_total_net_revenue                = $rowb[ 'master_total_net_revenue' ];
  $master_total_invalid_impressions        = $rowb[ 'master_total_invalid_impressions' ];
  $master_total_invalid_revenue            = $rowb[ 'master_total_invalid_revenue' ];
  $master_daily_line                       = $rowb[ 'master_daily_line' ];
  $master_daily_gross_impressions          = $rowb[ 'master_daily_gross_impressions' ];
  $master_daily_gross_revenue              = $rowb[ 'master_daily_gross_revenue' ];
  $master_daily_gross_revenue_yeesshh      = $rowb[ 'master_daily_gross_revenue_yeesshh' ];
  $master_daily_net_impressions            = $rowb[ 'master_daily_net_impressions' ];
  $master_daily_net_revenue                = $rowb[ 'master_daily_net_revenue' ];
  $master_daily_invalid_impressions        = $rowb[ 'master_daily_invalid_impressions' ];
  $master_daily_invalid_revenue            = $rowb[ 'master_daily_invalid_revenue' ];
  $master_lower_line                       = $rowb[ 'master_lower_line' ];
  $master_lower_gross_impressions          = $rowb[ 'master_lower_gross_impressions' ];
  $master_lower_gross_revenue              = $rowb[ 'master_lower_gross_revenue' ];
  $master_lower_net_impressions            = $rowb[ 'master_lower_net_impressions' ];
  $master_lower_net_revenue                = $rowb[ 'master_lower_net_revenue' ];
  $master_lower_invalid_impressions        = $rowb[ 'master_lower_invalid_impressions' ];
  $master_lower_invalid_revenue            = $rowb[ 'master_lower_invalid_revenue' ];
  $master_upper_line                       = $rowb[ 'master_upper_line' ];
  $master_upper_gross_impressions          = $rowb[ 'master_upper_gross_impressions' ];
  $master_upper_gross_revenue              = $rowb[ 'master_upper_gross_revenue ' ];
  $master_upper_net_impressions            = $rowb[ 'master_upper_net_impressions' ];
  $master_upper_net_revenue                = $rowb[ 'master_upper_net_revenue' ];
  $master_upper_invalid_impressions        = $rowb[ 'master_upper_invalid_impressions' ];
  $master_upper_invalid_revenue            = $rowb[ 'master_upper_invalid_revenue' ];  
      }
    }
  $sqlc   = "SELECT * from Yeesshh_batch_header ";
  $sqlc   = $sqlc . " WHERE batch_header_mapping_id ='$idkey' ";
  $sqlc   = $sqlc . " AND   batch_header_feed_date <='$master_sub_date' ";
  //
  // execute the search
  //
  $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
       $batch_header_line                  = $rowc[ 'batch_header_line' ];
       $batch_header_feed_date             = $rowc[ 'batch_header_feed_date' ];
       $batch_header_gross_impressions     = $rowc[ 'batch_header_gross_impressions' ];
       $batch_header_gross_revenue         = $rowc[ 'batch_header_gross_revenue' ]; 
       $batch_header_net_impressions       = $rowc[ 'batch_header_net_impressions' ]; 
       $batch_header_net_revenue           = $rowc[ 'batch_header_net_revenue' ]; 
       $batch_header_invalid_impressions   = $rowc[ 'batch_header_invalid_impressions' ]; 
       $batch_header_invalid_revenue       = $rowc[ 'batch_header_invalid_revenue' ];    
//
// Add the batch totals to the master record 
//
$master_batches                     = $master_batches + 1;
$master_total_line                  = $master_total_line + $batch_header_line;
$master_total_gross_impressions     = $master_total_gross_impressions + $batch_header_gross_impressions;
$master_total_gross_revenue         = $master_total_gross_revenue + $batch_header_gross_revenue;
$master_total_net_impressions       = $master_total_net_impressions + $batch_header_net_impressions ;
$master_total_net_revenue           = $master_total_net_revenue + $batch_header_net_revenue;
$master_total_invalid_impressions   = $master_total_invalid_impressions + $batch_header_invalid_impressions;
$master_total_invalid_revenue       = $master_total_invalid_revenue + $batch_header_invalid_revenue;
if($batch_header_feed_date == $master_sub_date ) {
$master_daily_line                       = $batch_header_line;
$master_daily_gross_impressions          = $batch_header_gross_impressions;
$master_daily_gross_revenue              = $batch_header_gross_revenue;
$master_daily_net_impressions            = $batch_header_net_impressions;
$master_daily_net_revenue                = $batch_header_net_revenue;
$master_daily_invalid_impressions        = $batch_header_invalid_impressions;
$master_daily_invalid_revenue            = $batch_header_invalid_revenue; 
}
      }
    }
  $sqlad                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$master_batches'      ,
  master_daily_line                = '$master_daily_line',
  master_daily_gross_impressions   = '$master_daily_gross_impressions',
  master_daily_gross_revenue       = '$master_daily_gross_revenue' ,
  master_daily_net_impressions     = '$master_daily_net_impressions',
  master_daily_net_revenue         = '$master_daily_net_revenue',
  master_daily_invalid_impressions = '$master_daily_invalid_impressions',
  master_daily_invalid_revenue     = '$master_daily_invalid_revenue',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue' ,
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue'
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '4';";
 if (mysqli_query($connect, $sqlad)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
  }

  return $key;
}
  function datacode5($connect,$idkey){ 
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . " AND master_sub_record = '5' ";
  //
  // execute the search
  //
  $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
  if ( $resultb->num_rows > 0 )
    {
    while ( $rowb = $resultb->fetch_assoc() )
      {
  $master_sub_date                         = $rowb[ 'master_sub_date' ];  
  $master_batches                          = $rowb[ 'master_batches' ];
  $master_total_line                       = $rowb[ 'master_total_line' ];
  $master_total_gross_impressions          = $rowb[ 'master_total_gross_impressions' ];
  $master_total_gross_revenue              = $rowb[ 'master_total_gross_revenue' ];
  $master_total_gross_revenue_yeesshh      = $rowb[ 'master_total_gross_yeesshh' ];
  $master_total_net_impressions            = $rowb[ 'master_total_net_impressions' ];
  $master_total_net_revenue                = $rowb[ 'master_total_net_revenue' ];
  $master_total_invalid_impressions        = $rowb[ 'master_total_invalid_impressions' ];
  $master_total_invalid_revenue            = $rowb[ 'master_total_invalid_revenue' ];
  $master_daily_line                       = $rowb[ 'master_daily_line' ];
  $master_daily_gross_impressions          = $rowb[ 'master_daily_gross_impressions' ];
  $master_daily_gross_revenue              = $rowb[ 'master_daily_gross_revenue' ];
  $master_daily_gross_revenue_yeesshh      = $rowb[ 'master_daily_gross_revenue_yeesshh' ];
  $master_daily_net_impressions            = $rowb[ 'master_daily_net_impressions' ];
  $master_daily_net_revenue                = $rowb[ 'master_daily_net_revenue' ];
  $master_daily_invalid_impressions        = $rowb[ 'master_daily_invalid_impressions' ];
  $master_daily_invalid_revenue            = $rowb[ 'master_daily_invalid_revenue' ];
  $master_lower_line                       = $rowb[ 'master_lower_line' ];
  $master_lower_gross_impressions          = $rowb[ 'master_lower_gross_impressions' ];
  $master_lower_gross_revenue              = $rowb[ 'master_lower_gross_revenue' ];
  $master_lower_net_impressions            = $rowb[ 'master_lower_net_impressions' ];
  $master_lower_net_revenue                = $rowb[ 'master_lower_net_revenue' ];
  $master_lower_invalid_impressions        = $rowb[ 'master_lower_invalid_impressions' ];
  $master_lower_invalid_revenue            = $rowb[ 'master_lower_invalid_revenue' ];
  $master_upper_line                       = $rowb[ 'master_upper_line' ];
  $master_upper_gross_impressions          = $rowb[ 'master_upper_gross_impressions' ];
  $master_upper_gross_revenue              = $rowb[ 'master_upper_gross_revenue ' ];
  $master_upper_net_impressions            = $rowb[ 'master_upper_net_impressions' ];
  $master_upper_net_revenue                = $rowb[ 'master_upper_net_revenue' ];
  $master_upper_invalid_impressions        = $rowb[ 'master_upper_invalid_impressions' ];
  $master_upper_invalid_revenue            = $rowb[ 'master_upper_invalid_revenue' ];  
      }
    }
  $sqlc   = "SELECT * from Yeesshh_batch_header ";
  $sqlc   = $sqlc . " WHERE batch_header_mapping_id ='$idkey' ";
  $sqlc   = $sqlc . " AND   batch_header_feed_date <='$master_sub_date' ";
  //
  // execute the search
  //
  $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
       $batch_header_line                  = $rowc[ 'batch_header_line' ];
       $batch_header_feed_date             = $rowc[ 'batch_header_feed_date' ];
       $batch_header_gross_impressions     = $rowc[ 'batch_header_gross_impressions' ];
       $batch_header_gross_revenue         = $rowc[ 'batch_header_gross_revenue' ]; 
       $batch_header_net_impressions       = $rowc[ 'batch_header_net_impressions' ]; 
       $batch_header_net_revenue           = $rowc[ 'batch_header_net_revenue' ]; 
       $batch_header_invalid_impressions   = $rowc[ 'batch_header_invalid_impressions' ]; 
       $batch_header_invalid_revenue       = $rowc[ 'batch_header_invalid_revenue' ];    
//
// Add the batch totals to the master record 
//
$master_batches                     = $master_batches + 1;
$master_total_line                  = $master_total_line + $batch_header_line;
$master_total_gross_impressions     = $master_total_gross_impressions + $batch_header_gross_impressions;
$master_total_gross_revenue         = $master_total_gross_revenue + $batch_header_gross_revenue;
$master_total_net_impressions       = $master_total_net_impressions + $batch_header_net_impressions ;
$master_total_net_revenue           = $master_total_net_revenue + $batch_header_net_revenue;
$master_total_invalid_impressions   = $master_total_invalid_impressions + $batch_header_invalid_impressions;
$master_total_invalid_revenue       = $master_total_invalid_revenue + $batch_header_invalid_revenue;
if($batch_header_feed_date == $master_sub_date ) {
$master_daily_line                       = $batch_header_line;
$master_daily_gross_impressions          = $batch_header_gross_impressions;
$master_daily_gross_revenue              = $batch_header_gross_revenue;
$master_daily_net_impressions            = $batch_header_net_impressions;
$master_daily_net_revenue                = $batch_header_net_revenue;
$master_daily_invalid_impressions        = $batch_header_invalid_impressions;
$master_daily_invalid_revenue            = $batch_header_invalid_revenue; 
}
      }
    }
  $sqlad                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$master_batches'      ,
  master_daily_line                = '$master_daily_line',
  master_daily_gross_impressions   = '$master_daily_gross_impressions',
  master_daily_gross_revenue       = '$master_daily_gross_revenue' ,
  master_daily_net_impressions     = '$master_daily_net_impressions',
  master_daily_net_revenue         = '$master_daily_net_revenue',
  master_daily_invalid_impressions = '$master_daily_invalid_impressions',
  master_daily_invalid_revenue     = '$master_daily_invalid_revenue',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue' ,
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue'
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '5';";
 if (mysqli_query($connect, $sqlad)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
  }

  return $key;
}
  function datacode6($connect,$idkey){ 
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . " AND master_sub_record = '6' ";
  //
  // execute the search
  //
  $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
  if ( $resultb->num_rows > 0 )
    {
    while ( $rowb = $resultb->fetch_assoc() )
      {
  $master_sub_date                         = $rowb[ 'master_sub_date' ];  
  $master_batches                          = $rowb[ 'master_batches' ];
  $master_total_line                       = $rowb[ 'master_total_line' ];
  $master_total_gross_impressions          = $rowb[ 'master_total_gross_impressions' ];
  $master_total_gross_revenue              = $rowb[ 'master_total_gross_revenue' ];
  $master_total_gross_revenue_yeesshh      = $rowb[ 'master_total_gross_yeesshh' ];
  $master_total_net_impressions            = $rowb[ 'master_total_net_impressions' ];
  $master_total_net_revenue                = $rowb[ 'master_total_net_revenue' ];
  $master_total_invalid_impressions        = $rowb[ 'master_total_invalid_impressions' ];
  $master_total_invalid_revenue            = $rowb[ 'master_total_invalid_revenue' ];
  $master_daily_line                       = $rowb[ 'master_daily_line' ];
  $master_daily_gross_impressions          = $rowb[ 'master_daily_gross_impressions' ];
  $master_daily_gross_revenue              = $rowb[ 'master_daily_gross_revenue' ];
  $master_daily_gross_revenue_yeesshh      = $rowb[ 'master_daily_gross_revenue_yeesshh' ];
  $master_daily_net_impressions            = $rowb[ 'master_daily_net_impressions' ];
  $master_daily_net_revenue                = $rowb[ 'master_daily_net_revenue' ];
  $master_daily_invalid_impressions        = $rowb[ 'master_daily_invalid_impressions' ];
  $master_daily_invalid_revenue            = $rowb[ 'master_daily_invalid_revenue' ];
  $master_lower_line                       = $rowb[ 'master_lower_line' ];
  $master_lower_gross_impressions          = $rowb[ 'master_lower_gross_impressions' ];
  $master_lower_gross_revenue              = $rowb[ 'master_lower_gross_revenue' ];
  $master_lower_net_impressions            = $rowb[ 'master_lower_net_impressions' ];
  $master_lower_net_revenue                = $rowb[ 'master_lower_net_revenue' ];
  $master_lower_invalid_impressions        = $rowb[ 'master_lower_invalid_impressions' ];
  $master_lower_invalid_revenue            = $rowb[ 'master_lower_invalid_revenue' ];
  $master_upper_line                       = $rowb[ 'master_upper_line' ];
  $master_upper_gross_impressions          = $rowb[ 'master_upper_gross_impressions' ];
  $master_upper_gross_revenue              = $rowb[ 'master_upper_gross_revenue ' ];
  $master_upper_net_impressions            = $rowb[ 'master_upper_net_impressions' ];
  $master_upper_net_revenue                = $rowb[ 'master_upper_net_revenue' ];
  $master_upper_invalid_impressions        = $rowb[ 'master_upper_invalid_impressions' ];
  $master_upper_invalid_revenue            = $rowb[ 'master_upper_invalid_revenue' ];  
      }
    }
  $sqlc   = "SELECT * from Yeesshh_batch_header ";
  $sqlc   = $sqlc . " WHERE batch_header_mapping_id ='$idkey' ";
  $sqlc   = $sqlc . " AND   batch_header_feed_date <='$master_sub_date' ";
  //
  // execute the search
  //
  $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
       $batch_header_line                  = $rowc[ 'batch_header_line' ];
       $batch_header_feed_date             = $rowc[ 'batch_header_feed_date' ];
       $batch_header_gross_impressions     = $rowc[ 'batch_header_gross_impressions' ];
       $batch_header_gross_revenue         = $rowc[ 'batch_header_gross_revenue' ]; 
       $batch_header_net_impressions       = $rowc[ 'batch_header_net_impressions' ]; 
       $batch_header_net_revenue           = $rowc[ 'batch_header_net_revenue' ]; 
       $batch_header_invalid_impressions   = $rowc[ 'batch_header_invalid_impressions' ]; 
       $batch_header_invalid_revenue       = $rowc[ 'batch_header_invalid_revenue' ];    
//
// Add the batch totals to the master record 
//
$master_batches                     = $master_batches + 1;
$master_total_line                  = $master_total_line + $batch_header_line;
$master_total_gross_impressions     = $master_total_gross_impressions + $batch_header_gross_impressions;
$master_total_gross_revenue         = $master_total_gross_revenue + $batch_header_gross_revenue;
$master_total_net_impressions       = $master_total_net_impressions + $batch_header_net_impressions ;
$master_total_net_revenue           = $master_total_net_revenue + $batch_header_net_revenue;
$master_total_invalid_impressions   = $master_total_invalid_impressions + $batch_header_invalid_impressions;
$master_total_invalid_revenue       = $master_total_invalid_revenue + $batch_header_invalid_revenue;
if($batch_header_feed_date == $master_sub_date ) {
$master_daily_line                       = $batch_header_line;
$master_daily_gross_impressions          = $batch_header_gross_impressions;
$master_daily_gross_revenue              = $batch_header_gross_revenue;
$master_daily_net_impressions            = $batch_header_net_impressions;
$master_daily_net_revenue                = $batch_header_net_revenue;
$master_daily_invalid_impressions        = $batch_header_invalid_impressions;
$master_daily_invalid_revenue            = $batch_header_invalid_revenue; 
}
      }
    }
  $sqlad                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$master_batches'      ,
  master_daily_line                = '$master_daily_line',
  master_daily_gross_impressions   = '$master_daily_gross_impressions',
  master_daily_gross_revenue       = '$master_daily_gross_revenue' ,
  master_daily_net_impressions     = '$master_daily_net_impressions',
  master_daily_net_revenue         = '$master_daily_net_revenue',
  master_daily_invalid_impressions = '$master_daily_invalid_impressions',
  master_daily_invalid_revenue     = '$master_daily_invalid_revenue',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue' ,
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue'
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '6';";
 if (mysqli_query($connect, $sqlad)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
  }

  return $key;
}
  function datacode7($connect,$idkey){ 
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . " AND master_sub_record = '7' ";
  //
  // execute the search
  //
  $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
  if ( $resultb->num_rows > 0 )
    {
    while ( $rowb = $resultb->fetch_assoc() )
      {
  $master_sub_date                         = $rowb[ 'master_sub_date' ];  
  $master_batches                          = $rowb[ 'master_batches' ];
  $master_total_line                       = $rowb[ 'master_total_line' ];
  $master_total_gross_impressions          = $rowb[ 'master_total_gross_impressions' ];
  $master_total_gross_revenue              = $rowb[ 'master_total_gross_revenue' ];
  $master_total_gross_revenue_yeesshh      = $rowb[ 'master_total_gross_yeesshh' ];
  $master_total_net_impressions            = $rowb[ 'master_total_net_impressions' ];
  $master_total_net_revenue                = $rowb[ 'master_total_net_revenue' ];
  $master_total_invalid_impressions        = $rowb[ 'master_total_invalid_impressions' ];
  $master_total_invalid_revenue            = $rowb[ 'master_total_invalid_revenue' ];
  $master_daily_line                       = $rowb[ 'master_daily_line' ];
  $master_daily_gross_impressions          = $rowb[ 'master_daily_gross_impressions' ];
  $master_daily_gross_revenue              = $rowb[ 'master_daily_gross_revenue' ];
  $master_daily_gross_revenue_yeesshh      = $rowb[ 'master_daily_gross_revenue_yeesshh' ];
  $master_daily_net_impressions            = $rowb[ 'master_daily_net_impressions' ];
  $master_daily_net_revenue                = $rowb[ 'master_daily_net_revenue' ];
  $master_daily_invalid_impressions        = $rowb[ 'master_daily_invalid_impressions' ];
  $master_daily_invalid_revenue            = $rowb[ 'master_daily_invalid_revenue' ];
  $master_lower_line                       = $rowb[ 'master_lower_line' ];
  $master_lower_gross_impressions          = $rowb[ 'master_lower_gross_impressions' ];
  $master_lower_gross_revenue              = $rowb[ 'master_lower_gross_revenue' ];
  $master_lower_net_impressions            = $rowb[ 'master_lower_net_impressions' ];
  $master_lower_net_revenue                = $rowb[ 'master_lower_net_revenue' ];
  $master_lower_invalid_impressions        = $rowb[ 'master_lower_invalid_impressions' ];
  $master_lower_invalid_revenue            = $rowb[ 'master_lower_invalid_revenue' ];
  $master_upper_line                       = $rowb[ 'master_upper_line' ];
  $master_upper_gross_impressions          = $rowb[ 'master_upper_gross_impressions' ];
  $master_upper_gross_revenue              = $rowb[ 'master_upper_gross_revenue ' ];
  $master_upper_net_impressions            = $rowb[ 'master_upper_net_impressions' ];
  $master_upper_net_revenue                = $rowb[ 'master_upper_net_revenue' ];
  $master_upper_invalid_impressions        = $rowb[ 'master_upper_invalid_impressions' ];
  $master_upper_invalid_revenue            = $rowb[ 'master_upper_invalid_revenue' ];  
      }
    }
  $sqlc   = "SELECT * from Yeesshh_batch_header ";
  $sqlc   = $sqlc . " WHERE batch_header_mapping_id ='$idkey' ";
  $sqlc   = $sqlc . " AND   batch_header_feed_date <='$master_sub_date' ";
  //
  // execute the search
  //
  $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
       $batch_header_line                  = $rowc[ 'batch_header_line' ];
       $batch_header_feed_date             = $rowc[ 'batch_header_feed_date' ];
       $batch_header_gross_impressions     = $rowc[ 'batch_header_gross_impressions' ];
       $batch_header_gross_revenue         = $rowc[ 'batch_header_gross_revenue' ]; 
       $batch_header_net_impressions       = $rowc[ 'batch_header_net_impressions' ]; 
       $batch_header_net_revenue           = $rowc[ 'batch_header_net_revenue' ]; 
       $batch_header_invalid_impressions   = $rowc[ 'batch_header_invalid_impressions' ]; 
       $batch_header_invalid_revenue       = $rowc[ 'batch_header_invalid_revenue' ];    
//
// Add the batch totals to the master record 
//
$master_batches                     = $master_batches + 1;
$master_total_line                  = $master_total_line + $batch_header_line;
$master_total_gross_impressions     = $master_total_gross_impressions + $batch_header_gross_impressions;
$master_total_gross_revenue         = $master_total_gross_revenue + $batch_header_gross_revenue;
$master_total_net_impressions       = $master_total_net_impressions + $batch_header_net_impressions ;
$master_total_net_revenue           = $master_total_net_revenue + $batch_header_net_revenue;
$master_total_invalid_impressions   = $master_total_invalid_impressions + $batch_header_invalid_impressions;
$master_total_invalid_revenue       = $master_total_invalid_revenue + $batch_header_invalid_revenue;
if($batch_header_feed_date == $master_sub_date ) {
$master_daily_line                       = $batch_header_line;
$master_daily_gross_impressions          = $batch_header_gross_impressions;
$master_daily_gross_revenue              = $batch_header_gross_revenue;
$master_daily_net_impressions            = $batch_header_net_impressions;
$master_daily_net_revenue                = $batch_header_net_revenue;
$master_daily_invalid_impressions        = $batch_header_invalid_impressions;
$master_daily_invalid_revenue            = $batch_header_invalid_revenue; 
}
      }
    }
  $sqlad                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$master_batches'      ,
  master_daily_line                = '$master_daily_line',
  master_daily_gross_impressions   = '$master_daily_gross_impressions',
  master_daily_gross_revenue       = '$master_daily_gross_revenue' ,
  master_daily_net_impressions     = '$master_daily_net_impressions',
  master_daily_net_revenue         = '$master_daily_net_revenue',
  master_daily_invalid_impressions = '$master_daily_invalid_impressions',
  master_daily_invalid_revenue     = '$master_daily_invalid_revenue',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue' ,
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue'
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '7';";
 if (mysqli_query($connect, $sqlad)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
  }

  return $key;
}
  function datacode8($connect,$idkey){ 
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . " AND master_sub_record = '8' ";
  //
  // execute the search
  //
  $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
  if ( $resultb->num_rows > 0 )
    {
    while ( $rowb = $resultb->fetch_assoc() )
      {
  $master_sub_date                         = $rowb[ 'master_sub_date' ];  
  $master_batches                          = $rowb[ 'master_batches' ];
  $master_total_line                       = $rowb[ 'master_total_line' ];
  $master_total_gross_impressions          = $rowb[ 'master_total_gross_impressions' ];
  $master_total_gross_revenue              = $rowb[ 'master_total_gross_revenue' ];
  $master_total_gross_revenue_yeesshh      = $rowb[ 'master_total_gross_yeesshh' ];
  $master_total_net_impressions            = $rowb[ 'master_total_net_impressions' ];
  $master_total_net_revenue                = $rowb[ 'master_total_net_revenue' ];
  $master_total_invalid_impressions        = $rowb[ 'master_total_invalid_impressions' ];
  $master_total_invalid_revenue            = $rowb[ 'master_total_invalid_revenue' ];
  $master_daily_line                       = $rowb[ 'master_daily_line' ];
  $master_daily_gross_impressions          = $rowb[ 'master_daily_gross_impressions' ];
  $master_daily_gross_revenue              = $rowb[ 'master_daily_gross_revenue' ];
  $master_daily_gross_revenue_yeesshh      = $rowb[ 'master_daily_gross_revenue_yeesshh' ];
  $master_daily_net_impressions            = $rowb[ 'master_daily_net_impressions' ];
  $master_daily_net_revenue                = $rowb[ 'master_daily_net_revenue' ];
  $master_daily_invalid_impressions        = $rowb[ 'master_daily_invalid_impressions' ];
  $master_daily_invalid_revenue            = $rowb[ 'master_daily_invalid_revenue' ];
  $master_lower_line                       = $rowb[ 'master_lower_line' ];
  $master_lower_gross_impressions          = $rowb[ 'master_lower_gross_impressions' ];
  $master_lower_gross_revenue              = $rowb[ 'master_lower_gross_revenue' ];
  $master_lower_net_impressions            = $rowb[ 'master_lower_net_impressions' ];
  $master_lower_net_revenue                = $rowb[ 'master_lower_net_revenue' ];
  $master_lower_invalid_impressions        = $rowb[ 'master_lower_invalid_impressions' ];
  $master_lower_invalid_revenue            = $rowb[ 'master_lower_invalid_revenue' ];
  $master_upper_line                       = $rowb[ 'master_upper_line' ];
  $master_upper_gross_impressions          = $rowb[ 'master_upper_gross_impressions' ];
  $master_upper_gross_revenue              = $rowb[ 'master_upper_gross_revenue ' ];
  $master_upper_net_impressions            = $rowb[ 'master_upper_net_impressions' ];
  $master_upper_net_revenue                = $rowb[ 'master_upper_net_revenue' ];
  $master_upper_invalid_impressions        = $rowb[ 'master_upper_invalid_impressions' ];
  $master_upper_invalid_revenue            = $rowb[ 'master_upper_invalid_revenue' ];  
      }
    }
  $sqlc   = "SELECT * from Yeesshh_batch_header ";
  $sqlc   = $sqlc . " WHERE batch_header_mapping_id ='$idkey' ";
  $sqlc   = $sqlc . " AND   batch_header_feed_date <='$master_sub_date' ";
  //
  // execute the search
  //
  $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
       $batch_header_line                  = $rowc[ 'batch_header_line' ];
       $batch_header_feed_date             = $rowc[ 'batch_header_feed_date' ];
       $batch_header_gross_impressions     = $rowc[ 'batch_header_gross_impressions' ];
       $batch_header_gross_revenue         = $rowc[ 'batch_header_gross_revenue' ]; 
       $batch_header_net_impressions       = $rowc[ 'batch_header_net_impressions' ]; 
       $batch_header_net_revenue           = $rowc[ 'batch_header_net_revenue' ]; 
       $batch_header_invalid_impressions   = $rowc[ 'batch_header_invalid_impressions' ]; 
       $batch_header_invalid_revenue       = $rowc[ 'batch_header_invalid_revenue' ];    
//
// Add the batch totals to the master record 
//
$master_batches                     = $master_batches + 1;
$master_total_line                  = $master_total_line + $batch_header_line;
$master_total_gross_impressions     = $master_total_gross_impressions + $batch_header_gross_impressions;
$master_total_gross_revenue         = $master_total_gross_revenue + $batch_header_gross_revenue;
$master_total_net_impressions       = $master_total_net_impressions + $batch_header_net_impressions ;
$master_total_net_revenue           = $master_total_net_revenue + $batch_header_net_revenue;
$master_total_invalid_impressions   = $master_total_invalid_impressions + $batch_header_invalid_impressions;
$master_total_invalid_revenue       = $master_total_invalid_revenue + $batch_header_invalid_revenue;
if($batch_header_feed_date == $master_sub_date ) {
$master_daily_line                       = $batch_header_line;
$master_daily_gross_impressions          = $batch_header_gross_impressions;
$master_daily_gross_revenue              = $batch_header_gross_revenue;
$master_daily_net_impressions            = $batch_header_net_impressions;
$master_daily_net_revenue                = $batch_header_net_revenue;
$master_daily_invalid_impressions        = $batch_header_invalid_impressions;
$master_daily_invalid_revenue            = $batch_header_invalid_revenue; 
}
      }
    }
  $sqlad                = "UPDATE Yeesshh_provider_master
  SET 
  master_batches                   = '$master_batches'      ,
  master_daily_line                = '$master_daily_line',
  master_daily_gross_impressions   = '$master_daily_gross_impressions',
  master_daily_gross_revenue       = '$master_daily_gross_revenue' ,
  master_daily_net_impressions     = '$master_daily_net_impressions',
  master_daily_net_revenue         = '$master_daily_net_revenue',
  master_daily_invalid_impressions = '$master_daily_invalid_impressions',
  master_daily_invalid_revenue     = '$master_daily_invalid_revenue',
  master_total_line                = '$master_total_line',
  master_total_gross_impressions   = '$master_total_gross_impressions',
  master_total_gross_revenue       = '$master_total_gross_revenue' ,
  master_total_net_impressions     = '$master_total_net_impressions',
  master_total_net_revenue         = '$master_total_net_revenue',
  master_total_invalid_impressions = '$master_total_invalid_impressions',
  master_total_invalid_revenue     = '$master_total_invalid_revenue'
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '8';";
 if (mysqli_query($connect, $sqlad)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
  }

  return $key;
}

  function datayeesshh($connect,$idkey,$codenum){   
  //
  // get the date from the underpay record 
  //
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . "WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . "AND master_sub_record = '$codenum' ";

  //
  // execute the search
  //
    $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
    if ( $resultb->num_rows > 0 )
      {
            while ( $rowb = $resultb->fetch_assoc() )
        {
        $master_sub_date                      = $rowb[ 'master_sub_date' ]; 
        
        } 
      }
  //
  // now we have the date 
  // we must trim it for the search from yyyy-mm-dd to yyyymmdd
  // 
        $master_sub_date = str_replace("-","",$master_sub_date);
  //
  // we can go to the master table with a query to get the GROSS VALUE 
  //
  // select campaign as remote_feed, sum(rpm) as gross_revenue, sum(impressions) as gross_impressions FROM views_total where date = 20191023 and campaign = 26
  //

  $sqlc   = "select campaign as remote_feed, sum(rpm) as gross_revenue, sum(impressions) as gross_impressions FROM views_total ";
  $sqlc   = $sqlc . "WHERE date = '$master_sub_date' ";
  $sqlc   = $sqlc . "AND campaign = '$idkey' ";
  //
  // execute the search
  //
    $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
    if ( $resultc->num_rows > 0 )
      {
      while ( $rowc = $resultc->fetch_assoc() )
        {
        $gross_revenue = $rowc ["gross_revenue"];
         $sqlap                = "UPDATE Yeesshh_provider_master
          SET 
          master_daily_gross_revenue_yeesshh       = '$gross_revenue'   
          WHERE master_remote_feed_id ='$idkey'        
          AND master_sub_record = '$codenum' ;";
         if (mysqli_query($connect, $sqlap)) {
          } 
          else 
          {
            echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
          }

  //
  // we have the Gross revenue figure so we can update this to record 1
  //

    }
  }
}
  function datatolerance($connect,$idkey,$fromcode){ 
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . " AND master_sub_record = '$fromcode' ";
  //
  // execute the search
  //
  $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
  if ( $resultb->num_rows > 0 )
    {
    while ( $rowb = $resultb->fetch_assoc() )
      {
  $master_batches                          = $rowb[ 'master_batches' ];
  $master_total_line                       = $rowb[ 'master_total_line' ];
  $master_total_gross_impressions          = $rowb[ 'master_total_gross_impressions' ];
  $master_total_gross_revenue              = $rowb[ 'master_total_gross_revenue' ];
  $master_total_net_impressions            = $rowb[ 'master_total_net_impressions' ];
  $master_total_net_revenue                = $rowb[ 'master_total_net_revenue' ];
  $master_total_invalid_impressions        = $rowb[ 'master_total_invalid_impressions' ];
  $master_total_invalid_revenue            = $rowb[ 'master_total_invalid_revenue' ];
  $average_line                         = $master_total_line/$master_batches;
  $new_lower_line                       = $average_line/2;
  $average_gross_impressions            = $master_total_gross_impressions/$master_batches;
  $new_lower_gross_impressions          = $average_gross_impressions/2;
  $average_gross_revenue                = $master_total_gross_revenue/$master_batches;
  $new_lower_gross_revenue              = $average_gross_revenue/2;
  $average_net_impressions              = $master_total_net_impressions/$master_batches;
  $new_lower_net_impressions            = $average_net_impressions/2;
  $average_net_revenue                  = $master_total_net_revenue/$master_batches;
  $new_lower_net_revenue                = $average_net_revenue/2;
  $average_invalid_impressions          = $master_total_invalid_impressions/$master_batches;
  $new_lower_invalid_impressions        = $average_invalid_impressions/2;
  $average_invalid_revenue              = $master_total_invalid_revenue/$master_batches;
  $new_lower_invalid_revenue            = $average_invalid_revenue/2;
  $new_upper_line                       = $average_line+$new_lower_line;
  $new_upper_gross_impressions          = $average_gross_impressions+$new_lower_gross_impressions;
  $new_upper_gross_revenue              = $average_gross_revenue+$new_lower_gross_revenue;
  $new_upper_net_impressions            = $average_net_impressions+$new_lower_net_impressions;
  $new_upper_net_revenue                = $average_net_revenue+$new_lower_net_revenue;
  $new_upper_invalid_impressions        = $average_invalid_impressions+$new_lower_invalid_impressions;
  $new_upper_invalid_revenue            = $average_invalid_revenue+$new_lower_invalid_revenue;      
  $sqlad                = "UPDATE Yeesshh_provider_master
  SET 

  master_lower_line                = '$new_lower_line' ,
  master_lower_gross_impressions   = '$new_lower_gross_impressions' ,
  master_lower_gross_revenue       = '$new_lower_gross_revenue' ,
  master_lower_net_impressions     = '$new_lower_net_impressions' ,
  master_lower_net_revenue         = '$new_lower_net_revenue' ,
  master_lower_invalid_impressions = '$new_lower_invalid_impressions' ,
  master_lower_invalid_revenue     = '$new_lower_invalid_revenue' ,
  master_upper_line                = '$new_upper_line' ,
  master_upper_gross_impressions   = '$new_upper_gross_impressions' ,
  master_upper_gross_revenue       = '$new_upper_gross_revenue' , 
  master_upper_net_impressions     = '$new_upper_net_impressions' ,
  master_upper_net_revenue         = '$new_upper_net_revenue',
  master_upper_invalid_impressions = '$new_upper_invalid_impressions' ,
  master_upper_invalid_revenue     = '$new_upper_invalid_revenue'  
  WHERE master_remote_feed_id      = '$idkey' 
  AND master_sub_record            = '$fromcode';";
 if (mysqli_query($connect, $sqlad)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
  }
      }
    }

  return $key;
  }
  function totalyeesshh($connect,$idkey,$codenum){   
  //
  // get the date from the underpay record 
  //
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . "WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . "AND master_sub_record = '$codenum' ";

  //
  // execute the search
  //
    $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
    if ( $resultb->num_rows > 0 )
      {
            while ( $rowb = $resultb->fetch_assoc() )
        {
        $master_end_date                      = $rowb[ 'master_sub_date' ]; 
//
//  get the start date from the earliest batch number for the provider 
//
  $sqlc   = "SELECT * from Yeesshh_batch_header ";
  $sqlc   = $sqlc . " WHERE batch_header_mapping_id ='$idkey' ";
  $sqlc   = $sqlc . " ORDER BY batch_header_feed_date LIMIT 1 ";
  //
  // execute the search
  //
  $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
  if ( $resultc->num_rows > 0 )
    {
    while ( $rowc = $resultc->fetch_assoc() )
      {
       $master_start_date             = $rowc[ 'batch_header_feed_date' ];
      }
    }      
        } 
      }
  //
  // now we have the date 
  // we must trim it for the search from yyyy-mm-dd to yyyymmdd
  // 
        $master_end_date = str_replace("-","",$master_end_date);
        $master_start_date = str_replace("-","",$master_start_date);
  //
  // we can go to the master table with a query to get the GROSS VALUE 
  //
  // select campaign as remote_feed, sum(rpm) as gross_revenue, sum(impressions) as gross_impressions FROM views_total where date = 20191023 and campaign = 26
  //

  $sqlc   = "select campaign as remote_feed, sum(rpm) as gross_revenue, sum(impressions) as gross_impressions FROM views_total ";
  $sqlc   = $sqlc . "WHERE date >= '$master_start_date' ";
  $sqlc   = $sqlc . "AND date <= '$master_end_date' ";
  $sqlc   = $sqlc . "AND campaign = '$idkey' ";
  //
  // execute the search
  //
    $resultc = mysqli_query( $connect, $sqlc );
  //
  // If data has been found
  //
    if ( $resultc->num_rows > 0 )
      {
      while ( $rowc = $resultc->fetch_assoc() )
        {
        $gross_revenue = $rowc ["gross_revenue"];
         $sqlap                = "UPDATE Yeesshh_provider_master
          SET 
          master_total_gross_revenue_yeesshh       = '$gross_revenue'   
          WHERE master_remote_feed_id ='$idkey'        
          AND master_sub_record = '$codenum' ;";
         if (mysqli_query($connect, $sqlap)) {
          } 
          else 
          {
            echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
          }

  //
  // we have the Gross revenue figure so we can update this to record 1
  //

    }
  }
}
  function underpay($connect,$idkey,$codenum){
$countdays        = 0;
$totalgross       = 0;
$totalnet         = 0;
$averagegross     = 0;
$averagenet       = 0;
$underpayamount   = 0;
$underpaypercent  = 0;
$estimatedrevenue = 0;
if ($codenum <= 1)
{
// 
// process day 1
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = 1 ";
//
// execute the search
//
$result = mysqli_query( $connect, $sqla );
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
if($codenum == 1){
  $upaydailygross                       = $row[ 'master_daily_gross_revenue_yeesshh' ];
  $upaydailynet                         = $row[ 'master_daily_net_revenue' ];
}
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
}
if ($codenum <= 2)
{
// 
// process day 2
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = 2 ";
//
// execute the search
//
$result = mysqli_query( $connect, $sqla );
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
if($codenum == 2){
  $upaydailygross                       = $row[ 'master_daily_gross_revenue_yeesshh' ];
  $upaydailynet                         = $row[ 'master_daily_net_revenue' ];
}
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
}
if ($codenum <= 3)
{
// 
// process day 3
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = 3 ";
//
// execute the search
//
$result = mysqli_query( $connect, $sqla );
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
if($codenum == 3){
  $upaydailygross                       = $row[ 'master_daily_gross_revenue_yeesshh' ];
  $upaydailynet                         = $row[ 'master_daily_net_revenue' ];
}
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
}
if ($codenum <= 4)
{
// 
// process day 4
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = 4 ";
//
// execute the search
//
$result = mysqli_query( $connect, $sqla );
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
if($codenum == 4){
  $upaydailygross                       = $row[ 'master_daily_gross_revenue_yeesshh' ];
  $upaydailynet                         = $row[ 'master_daily_net_revenue' ];
}
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
}
if ($codenum <= 5)
{
// 
// process day 5
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = 5 ";
//
// execute the search
//
$result = mysqli_query( $connect, $sqla );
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
if($codenum == 5){
  $upaydailygross                       = $row[ 'master_daily_gross_revenue_yeesshh' ];
  $upaydailynet                         = $row[ 'master_daily_net_revenue' ];
}
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
}
if ($codenum <= 6)
{
// 
// process day 6
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = 6 ";
//
// execute the search
//
$result = mysqli_query( $connect, $sqla );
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
if($codenum == 6){
  $upaydailygross                       = $row[ 'master_daily_gross_revenue_yeesshh' ];
  $upaydailynet                         = $row[ 'master_daily_net_revenue' ];
}
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
}
if ($codenum <= 7)
{
// 
// process day 7
//
$sqla   = "SELECT * from Yeesshh_provider_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = 7 ";
//
// execute the search
//
$result = mysqli_query( $connect, $sqla );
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
if($codenum == 7){
  $upaydailygross                       = $row[ 'master_daily_gross_revenue_yeesshh' ];
  $upaydailynet                         = $row[ 'master_daily_net_revenue' ];
}
    } 
  }
if($master_daily_net_revenue != 0){
$countdays  =  $countdays   + 1;
$totalgross =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet   =  $totalnet    + $master_daily_net_revenue;
}
}

//
// now we have 7 days of data if any was found 
//
if($countdays != 0){

$totalgross      = round($totalgross,2);
$totalnet        = round($totalnet,2);
$averagegross    = $totalgross/$countdays;
$estimatedrevenue = $averagegross * $history_underpay_percent;
$estimatedrevenue = $estimatedrevenue / 100;
$estimatedrevenue  = round($estimatedrevenue,2);
$averagegross    = round($averagegross,2);
$averagenet      = $totalnet/$countdays;
$averagenet      = round($averagenet,2);
$underpayamount  = $averagegross - $averagenet;
$underpaypercent = ($averagenet !== 0 ? ($averagenet / $averagegross) : 0) * 100;
$underpaypercent = round($underpaypercent,2);
$estimatedrevenue = $upaydailygross * $underpaypercent;
$estimatedrevenue = $estimatedrevenue / 100;
}
 $sqlap                = "UPDATE Yeesshh_provider_master
  SET 
  master_average_gross_revenue	          = '$averagegross',	
  master_average_net_revenue              = '$averagenet',		
  master_underpay_amount	                = '$underpayamount',		
  master_underpay_percent	                = '$underpaypercent',		
  master_estimated_revenue	              = 0	   
  WHERE master_remote_feed_id ='$idkey'        
  AND master_sub_record = '$codenum' ;";
 if (mysqli_query($connect, $sqlap)) {
  } 
  else 
  {
    echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
  }
   $sqlap                = "UPDATE Yeesshh_provider_master
    SET 
    master_average_gross_revenue	          = '$averagegross',	
    master_average_net_revenue              = '$averagenet',		
    master_underpay_amount	                = '$underpayamount',		
    master_underpay_percent	                = '$underpaypercent',		
    master_estimated_revenue	              = 0	   
    WHERE master_remote_feed_id ='$idkey'        
    AND master_sub_record = 8 ;";
   if (mysqli_query($connect, $sqlap)) {
    } 
    else 
    {
      echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
    }
}
 function estimated($connect,$idkey,$codenum,$codeupdate){   
  //
  // get the percentage from the record 
  //
  $sqlb   = "SELECT * from Yeesshh_provider_master ";
  $sqlb   = $sqlb . "WHERE master_remote_feed_id ='$idkey' ";
  $sqlb   = $sqlb . "AND master_sub_record = '$codenum' ";

  //
  // execute the search
  //
    $resultb = mysqli_query( $connect, $sqlb );
  //
  // If data has been found
  //
    if ( $resultb->num_rows > 0 )
      {
            while ( $rowb = $resultb->fetch_assoc() )
        {
        $history_underpay_percent         =  $rowb[ 'master_underpay_percent' ]; 
        }
      }
//
//  get the record to create the estimated revenue 
//
      $sqlc   = "SELECT * from Yeesshh_provider_master ";
      $sqlc   = $sqlc . "WHERE master_remote_feed_id ='$idkey' ";
      $sqlc   = $sqlc . "AND master_sub_record = '$codeupdate' ";

      //
      // execute the search
      //
        $resultc = mysqli_query( $connect, $sqlc );
      //
      // If data has been found
      //
        if ( $resultc->num_rows > 0 )
          {
                while ( $rowc = $resultc->fetch_assoc() )
            {
         $history_daily_gross_revenue      =  $rowc[ 'master_daily_gross_revenue_yeesshh' ]; 
            }
          }
echo $history_underpay_percent.' '. $history_daily_gross_revenue.'<br></br>';
//
//  calculate the estimated revenue 
        $estimatedrevenue = $history_daily_gross_revenue * $history_underpay_percent;
        $estimatedrevenue = $estimatedrevenue / 100;
         $sqlap                = "UPDATE Yeesshh_provider_master
          SET 
          master_estimated_revenue       = '$estimatedrevenue'   
          WHERE master_remote_feed_id ='$idkey'        
          AND master_sub_record = '$codeupdate' ;";
         if (mysqli_query($connect, $sqlap)) {
          } 
          else 
          {
            echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
          }
 
}
 
//
$sqla = "SELECT * from Yeesshh_provider_control "; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
  {
  $provider_control_master_id = $rowa[ 'provider_control_master_id' ];
//
// first step  clear out all the values in the table 
//
// $keyout = datazero($connection,$provider_control_master_id ,'0'); 
// $keyout = datazero($connection,$provider_control_master_id ,'1'); 
// $keyout = datazero($connection,$provider_control_master_id ,'2'); 
// $keyout = datazero($connection,$provider_control_master_id ,'3'); 
// $keyout = datazero($connection,$provider_control_master_id ,'4'); 
// $keyout = datazero($connection,$provider_control_master_id ,'5'); 
// $keyout = datazero($connection,$provider_control_master_id ,'6'); 
// $keyout = datazero($connection,$provider_control_master_id ,'7'); 
// $keyout = datazero($connection,$provider_control_master_id ,'8');
//
// step two add in any batch values to a daily slot and the 0 slot 
// 
 $keyout = datacode0($connection,$provider_control_master_id);
// $keyout = datacode1($connection,$provider_control_master_id);
// $keyout = datacode2($connection,$provider_control_master_id);
// $keyout = datacode3($connection,$provider_control_master_id);
// $keyout = datacode4($connection,$provider_control_master_id);
// $keyout = datacode5($connection,$provider_control_master_id);
// $keyout = datacode6($connection,$provider_control_master_id);
// $keyout = datacode7($connection,$provider_control_master_id);
// $keyout = datacode8($connection,$provider_control_master_id);
//
// yeesshh gross revenue daily 
//
// $keyout = datayeesshh($connection,$provider_control_master_id ,'0'); 
// $keyout = datayeesshh($connection,$provider_control_master_id ,'1'); 
// $keyout = datayeesshh($connection,$provider_control_master_id ,'2'); 
// $keyout = datayeesshh($connection,$provider_control_master_id ,'3'); 
// $keyout = datayeesshh($connection,$provider_control_master_id ,'4'); 
// $keyout = datayeesshh($connection,$provider_control_master_id ,'5'); 
// $keyout = datayeesshh($connection,$provider_control_master_id ,'6'); 
// $keyout = datayeesshh($connection,$provider_control_master_id ,'7'); 
// $keyout = datayeesshh($connection,$provider_control_master_id ,'8');
//
// yeesshh gross revenue daily 
//
// $keyout = totalyeesshh($connection,$provider_control_master_id ,'0'); 
// $keyout = totalyeesshh($connection,$provider_control_master_id ,'1'); 
// $keyout = totalyeesshh($connection,$provider_control_master_id ,'2'); 
// $keyout = totalyeesshh($connection,$provider_control_master_id ,'3'); 
// $keyout = totalyeesshh($connection,$provider_control_master_id ,'4'); 
// $keyout = totalyeesshh($connection,$provider_control_master_id ,'5'); 
// $keyout = totalyeesshh($connection,$provider_control_master_id ,'6'); 
// $keyout = totalyeesshh($connection,$provider_control_master_id ,'7'); 
// $keyout = totalyeesshh($connection,$provider_control_master_id ,'8');
//
// Tolerance Calculations  
//
   $keyout = datatolerance($connection,$provider_control_master_id ,'0'); 
// $keyout = datatolerance($connection,$provider_control_master_id ,'1'); 
// $keyout = datatolerance($connection,$provider_control_master_id ,'2'); 
// $keyout = datatolerance($connection,$provider_control_master_id ,'3'); 
// $keyout = datatolerance($connection,$provider_control_master_id ,'4'); 
// $keyout = datatolerance($connection,$provider_control_master_id ,'5'); 
// $keyout = datatolerance($connection,$provider_control_master_id ,'6'); 
// $keyout = datatolerance($connection,$provider_control_master_id ,'7'); 
// $keyout = datatolerance($connection,$provider_control_master_id ,'8');
  //
  // underpay Calculations  
  //
//    $keyout = underpay($connection,$provider_control_master_id ,'7'); 
//    $keyout = underpay($connection,$provider_control_master_id ,'6'); 
//    $keyout = underpay($connection,$provider_control_master_id ,'5'); 
//    $keyout = underpay($connection,$provider_control_master_id ,'4'); 
//    $keyout = underpay($connection,$provider_control_master_id ,'3'); 
//    $keyout = underpay($connection,$provider_control_master_id ,'2'); 
//    $keyout = underpay($connection,$provider_control_master_id ,'1'); 
    //
    // Estimated revenue  
    //
//    $keyout = estimated($connection,$provider_control_master_id ,'7','5'); 
//    $keyout = estimated($connection,$provider_control_master_id ,'6','4'); 
//    $keyout = estimated($connection,$provider_control_master_id ,'5','3'); 
//    $keyout = estimated($connection,$provider_control_master_id ,'4','2'); 
//    $keyout = estimated($connection,$provider_control_master_id ,'3','1');  
 }
}
?>
