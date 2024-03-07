<?php
session_start();
set_time_limit(300);
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    function datayeesshh($connect,$idkey,$codenum){   
    //
    // get the date from the underpay record 
    //
    $sqlb   = "SELECT * from Yeesshh_rebuild_master ";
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
                $master_batches                       = $rowb[ 'master_batches' ];

                } 
            }
    if($master_batches != 0) {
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
                 $sqlap                = "UPDATE Yeesshh_rebuild_master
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
}
//
$sqla = "SELECT * from Yeesshh_provider_control "; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
    {
    $id = $rowa[ 'provider_control_master_id' ];

    $keyout = datayeesshh($connection,$id,'0');
    $keyout = datayeesshh($connection,$id,'1');
    $keyout = datayeesshh($connection,$id,'2');
    $keyout = datayeesshh($connection,$id,'3');
    $keyout = datayeesshh($connection,$id,'4');
    $keyout = datayeesshh($connection,$id,'5');
    $keyout = datayeesshh($connection,$id,'6');
    $keyout = datayeesshh($connection,$id,'7');
    $keyout = datayeesshh($connection,$id,'8');
    $keyout = datayeesshh($connection,$id,'9');
    $keyout = datayeesshh($connection,$id,'10');
    $keyout = datayeesshh($connection,$id,'11');                                    
    $keyout = datayeesshh($connection,$id,'12');
    $keyout = datayeesshh($connection,$id,'13');
    $keyout = datayeesshh($connection,$id,'14');
    $keyout = datayeesshh($connection,$id,'15');
    $keyout = datayeesshh($connection,$id,'16');
    $keyout = datayeesshh($connection,$id,'17');
    $keyout = datayeesshh($connection,$id,'18');
    $keyout = datayeesshh($connection,$id,'19');
    $keyout = datayeesshh($connection,$id,'99');
}
}
?>
