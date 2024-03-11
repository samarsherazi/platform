<?php
session_start();
set_time_limit(1200);
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    function underpay($connect,$idkey,$codenum){
$countdays        = 0;
$totalgross       = 0;
$totalnet         = 0;
$averagegross     = 0;
$averagenet       = 0;
$underpayamount   = 0;
$underpaypercent  = 0;
$estimatedrevenue = 0;
$upaydailygross   = 0;
$upaydailynet     = 0;
$workcode         = $codenum;
// 
// process day 1
//
$sqla   = "SELECT * from Yeesshh_rebuild_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = '$workcode' ";
$result = mysqli_query( $connect, $sqla );
if ( $result->num_rows > 0 ){
while ( $row = $result->fetch_assoc() ){
$master_sub_date                      = $row[ 'master_sub_date' ];
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
if($master_daily_net_revenue != 0){
$upaydailygross = $master_daily_gross_revenue_yeesshh;
$upaydailynet   = $master_daily_net_revenue;
$countdays      =  $countdays   + 1;
$totalgross     =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet       =  $totalnet    + $master_daily_net_revenue;
}
} 
}
// 
// process day 1
//
$sqla   = "SELECT * from Yeesshh_rebuild_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = '$workcode' ";
$result = mysqli_query( $connect, $sqla );
if ( $result->num_rows > 0 ){
while ( $row = $result->fetch_assoc() ){
$master_sub_date                      = $row[ 'master_sub_date' ];
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
if($master_daily_net_revenue != 0){
$upaydailygross = $master_daily_gross_revenue_yeesshh;
$upaydailynet   = $master_daily_net_revenue;
$countdays      =  $countdays   + 1;
$totalgross     =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet       =  $totalnet    + $master_daily_net_revenue;
}
} 
}
// 
// process day 2
//
$workcode = $workcode + 1;
$sqla   = "SELECT * from Yeesshh_rebuild_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = '$workcode' ";
$result = mysqli_query( $connect, $sqla );
if ( $result->num_rows > 0 ){
while ( $row = $result->fetch_assoc() ){
$master_sub_date                      = $row[ 'master_sub_date' ];
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
if($master_daily_net_revenue != 0){
$countdays      =  $countdays   + 1;
$totalgross     =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet       =  $totalnet    + $master_daily_net_revenue;
}
} 
}
// 
// process day 3
//
$workcode = $workcode + 1;
$sqla   = "SELECT * from Yeesshh_rebuild_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = '$workcode' ";
$result = mysqli_query( $connect, $sqla );
if ( $result->num_rows > 0 ){
while ( $row = $result->fetch_assoc() ){
$master_sub_date                      = $row[ 'master_sub_date' ];
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
if($master_daily_net_revenue != 0){
$countdays      =  $countdays   + 1;
$totalgross     =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet       =  $totalnet    + $master_daily_net_revenue;
}
} 
}
// 
// process day 4
//
$workcode = $workcode + 1;
$sqla   = "SELECT * from Yeesshh_rebuild_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = '$workcode' ";
$result = mysqli_query( $connect, $sqla );
if ( $result->num_rows > 0 ){
while ( $row = $result->fetch_assoc() ){
$master_sub_date                      = $row[ 'master_sub_date' ];
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
if($master_daily_net_revenue != 0){
$countdays      =  $countdays   + 1;
$totalgross     =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet       =  $totalnet    + $master_daily_net_revenue;
}
} 
}
// 
// process day 5
//
$workcode = $workcode + 1;
$sqla   = "SELECT * from Yeesshh_rebuild_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = '$workcode' ";
$result = mysqli_query( $connect, $sqla );
if ( $result->num_rows > 0 ){
while ( $row = $result->fetch_assoc() ){
$master_sub_date                      = $row[ 'master_sub_date' ];
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
if($master_daily_net_revenue != 0){
$countdays      =  $countdays   + 1;
$totalgross     =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet       =  $totalnet    + $master_daily_net_revenue;
}
} 
}
// 
// process day 6
//
$workcode = $workcode + 1;
$sqla   = "SELECT * from Yeesshh_rebuild_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = '$workcode' ";
$result = mysqli_query( $connect, $sqla );
if ( $result->num_rows > 0 ){
while ( $row = $result->fetch_assoc() ){
$master_sub_date                      = $row[ 'master_sub_date' ];
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
if($master_daily_net_revenue != 0){
$countdays      =  $countdays   + 1;
$totalgross     =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet       =  $totalnet    + $master_daily_net_revenue;
}
} 
}
// 
// process day 7
//
$workcode = $workcode + 1;
$sqla   = "SELECT * from Yeesshh_rebuild_master ";
$sqla   = $sqla . "WHERE master_remote_feed_id ='$idkey' ";
$sqla   = $sqla . "AND master_sub_record = '$workcode' ";
$result = mysqli_query( $connect, $sqla );
if ( $result->num_rows > 0 ){
while ( $row = $result->fetch_assoc() ){
$master_sub_date                      = $row[ 'master_sub_date' ];
$master_daily_gross_revenue_yeesshh   = $row[ 'master_daily_gross_revenue_yeesshh' ];
$master_daily_net_revenue             = $row[ 'master_daily_net_revenue' ];
if($master_daily_net_revenue != 0){
$countdays      =  $countdays   + 1;
$totalgross     =  $totalgross  + $master_daily_gross_revenue_yeesshh;
$totalnet       =  $totalnet    + $master_daily_net_revenue;
}
} 
}
//
// now we have 7 days of data if any was found 
//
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
$estimatedrevenue = $upaydailygross * $underpaypercent;
$estimatedrevenue = $estimatedrevenue / 100;
}
 $sqlap                = "UPDATE Yeesshh_rebuild_master
    SET 
    master_average_gross_revenue	        = '$averagegross',	
    master_average_net_revenue              = '$averagenet',		
    master_underpay_amount	                = '$underpayamount',		
    master_underpay_percent	                = '$underpaypercent',		
    master_estimated_revenue	            = 0	   
    WHERE master_remote_feed_id ='$idkey'        
    AND master_sub_record = '$codenum' ;";
 if (mysqli_query($connect, $sqlap)) {
    } 
    else 
    {
        echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
    }
     $sqlap                = "UPDATE Yeesshh_rebuild_master
        SET 
        master_average_gross_revenue	        = '$averagegross',	
        master_average_net_revenue              = '$averagenet',		
        master_underpay_amount	                = '$underpayamount',		
        master_underpay_percent	                = '$underpaypercent',		
        master_estimated_revenue	            = 0	   
        WHERE master_remote_feed_id ='$idkey'        
        AND master_sub_record = 99 ;";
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
    $id = $rowa[ 'provider_control_master_id' ];
    $keyout = underpay($connection,$id,'19');
    $keyout = underpay($connection,$id,'18');
    $keyout = underpay($connection,$id,'17');
    $keyout = underpay($connection,$id,'16');
    $keyout = underpay($connection,$id,'15');
    $keyout = underpay($connection,$id,'14');
    $keyout = underpay($connection,$id,'13');
    $keyout = underpay($connection,$id,'12');
    $keyout = underpay($connection,$id,'11');
    $keyout = underpay($connection,$id,'10');
    $keyout = underpay($connection,$id,'9');                                    
    $keyout = underpay($connection,$id,'8');
    $keyout = underpay($connection,$id,'7');
    $keyout = underpay($connection,$id,'6');
    $keyout = underpay($connection,$id,'5');
    $keyout = underpay($connection,$id,'4');
    $keyout = underpay($connection,$id,'3');
    $keyout = underpay($connection,$id,'2');
    $keyout = underpay($connection,$id,'1');
}
}
?>
