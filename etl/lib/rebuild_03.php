<?php
session_start();
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    function batchtot($connect,$idkey,$codenum){ 
    $sqlb   = "SELECT * from Yeesshh_rebuild_master ";
    $sqlb   = $sqlb . " WHERE master_remote_feed_id ='$idkey' ";
    $sqlb   = $sqlb . " AND master_sub_record = '$codenum' ";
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
    $sqlad                = "UPDATE Yeesshh_rebuild_master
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
    AND master_sub_record            = '$codenum';";
 if (mysqli_query($connect, $sqlad)) {
    } 
    else 
    {
        echo "Error MYSQL : " .$sqlad." Failed ". mysqli_error( $connect );
    }

    return $key;
}
//
$sqla = "SELECT * from Yeesshh_provider_control "; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
    {
    $id = $rowa[ 'provider_control_master_id' ];

    $keyout = batchtot($connection,$id,'0');
    $keyout = batchtot($connection,$id,'1');
    $keyout = batchtot($connection,$id,'2');
    $keyout = batchtot($connection,$id,'3');
    $keyout = batchtot($connection,$id,'4');
    $keyout = batchtot($connection,$id,'5');
    $keyout = batchtot($connection,$id,'6');
    $keyout = batchtot($connection,$id,'7');
    $keyout = batchtot($connection,$id,'8');
    $keyout = batchtot($connection,$id,'9');
    $keyout = batchtot($connection,$id,'10');
    $keyout = batchtot($connection,$id,'11');                                    
    $keyout = batchtot($connection,$id,'12');
    $keyout = batchtot($connection,$id,'13');
    $keyout = batchtot($connection,$id,'14');
    $keyout = batchtot($connection,$id,'15');
    $keyout = batchtot($connection,$id,'16');
    $keyout = batchtot($connection,$id,'17');
    $keyout = batchtot($connection,$id,'18');
    $keyout = batchtot($connection,$id,'19');
    $keyout = batchtot($connection,$id,'99');
}
}

?>
