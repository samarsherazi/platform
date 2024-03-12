<?php
session_start();
set_time_limit(1200);
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
function estimated($connect,$idkey,$codenum){  
$oldpercent       = 100;
$workcode         = $codenum + 2;
//
// get the old percentage from the record 
//
    $sqlb   = "SELECT * from Yeesshh_rebuild_master ";
    $sqlb   = $sqlb . "WHERE master_remote_feed_id ='$idkey' ";
    $sqlb   = $sqlb . "AND master_sub_record = '$workcode' ";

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
                $oldpercent         =  $rowb[ 'master_underpay_percent' ]; 
                if($oldpercent == 0) {
                    $oldpercent = 100;
                }
                }
            }
//
//  get the record to create the estimated revenue 
//
            $sqlc   = "SELECT * from Yeesshh_rebuild_master ";
            $sqlc   = $sqlc . "WHERE master_remote_feed_id ='$idkey' ";
            $sqlc   = $sqlc . "AND master_sub_record = '$codenum' ";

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
if($history_daily_gross_revenue != 0) {
//
//  calculate the estimated revenue 
                $estimatedrevenue = $history_daily_gross_revenue * $oldpercent;
                $estimatedrevenue = $estimatedrevenue / 100;
                 $sqlap                = "UPDATE Yeesshh_rebuild_master
                    SET 
                    master_estimated_revenue       = '$estimatedrevenue'   
                    WHERE master_remote_feed_id ='$idkey'        
                    AND master_sub_record = '$codenum' ;";
                 if (mysqli_query($connect, $sqlap)) {
                    } 
                    else 
                    {
                        echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
                    }
if($codenum == 1) {
                  $sqlap                = "UPDATE Yeesshh_rebuild_master
                    SET 
                    master_estimated_revenue       = '$estimatedrevenue'   
                    WHERE master_remote_feed_id ='$idkey'        
                    AND master_sub_record = '99' ;";
                 if (mysqli_query($connect, $sqlap)) {
                    } 
                    else 
                    {
                        echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
                    }
 }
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
    $keyout = estimated($connection,$id,'19');
    $keyout = estimated($connection,$id,'18');
    $keyout = estimated($connection,$id,'17');
    $keyout = estimated($connection,$id,'16');
    $keyout = estimated($connection,$id,'15');
    $keyout = estimated($connection,$id,'14');
    $keyout = estimated($connection,$id,'13');
    $keyout = estimated($connection,$id,'12');
    $keyout = estimated($connection,$id,'11');
    $keyout = estimated($connection,$id,'10');
    $keyout = estimated($connection,$id,'9');                                    
    $keyout = estimated($connection,$id,'8');
    $keyout = estimated($connection,$id,'7');
    $keyout = estimated($connection,$id,'6');
    $keyout = estimated($connection,$id,'5');
    $keyout = estimated($connection,$id,'4');
    $keyout = estimated($connection,$id,'3');
    $keyout = estimated($connection,$id,'2');
    $keyout = estimated($connection,$id,'1');
    $keyout = estimated($connection,$id,'0');
}
}
?>
