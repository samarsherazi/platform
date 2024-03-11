<?php
session_start();
set_time_limit(1200);
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    function totalyeesshh($connect,$idkey,$codenum){   
    $previous = $codenum +1;
    $previous_value = 0;
    //
    // get the previous value of the total gross revenue 
    //
    $sqlb   = "SELECT * from Yeesshh_rebuild_master ";
    $sqlb   = $sqlb . "WHERE master_remote_feed_id ='$idkey' ";
    $sqlb   = $sqlb . "AND master_sub_record = '$previous' ";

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
                    $previous_value = $rowb ['master_total_gross_revenue_yeesshh'];
                }
            }  
 //
// get the previous value of the total gross revenue 
//
$sqlb   = "SELECT * from Yeesshh_rebuild_master ";
$sqlb   = $sqlb . "WHERE master_remote_feed_id ='$idkey' ";
$sqlb   = $sqlb . "AND master_sub_record = '$previous' ";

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
                $master_batches                       = $rowb[ 'master_batches' ];
                $latest_value = $rowb ['master_daily_gross_revenue_yeesshh'];
                $gross_value = $previous_value + $latest_value;
            }
        }            
    if($master_batches != 0) {            
                 $sqlap                = "UPDATE Yeesshh_rebuild_master
                    SET 
                    master_total_gross_revenue_yeesshh       = '$gross_value'   
                    WHERE master_remote_feed_id ='$idkey'        
                    AND master_sub_record = '$codenum' ;";
                 if (mysqli_query($connect, $sqlap)) {
                    } 
                    else 
                    {
                        echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
                    }
if($codenum == 1){
                     $sqlap                = "UPDATE Yeesshh_rebuild_master
                        SET 
                        master_total_gross_revenue_yeesshh       = '$gross_value'   
                        WHERE master_remote_feed_id ='$idkey'        
                        AND master_sub_record = '99' ;";
                     if (mysqli_query($connect, $sqlap)) {
                        } 
                        else 
                        {
                            echo "Error MYSQL : " .$sqlap." Failed ". mysqli_error($connect );
                        }
    }

    //
    // we have the Gross revenue figure so we can update this to record 1
    //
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

    $keyout = totalyeesshh($connection,$id,'19');
    $keyout = totalyeesshh($connection,$id,'18');
    $keyout = totalyeesshh($connection,$id,'17');
    $keyout = totalyeesshh($connection,$id,'16');
    $keyout = totalyeesshh($connection,$id,'15');
    $keyout = totalyeesshh($connection,$id,'14');
    $keyout = totalyeesshh($connection,$id,'13');
    $keyout = totalyeesshh($connection,$id,'12');
    $keyout = totalyeesshh($connection,$id,'11');
    $keyout = totalyeesshh($connection,$id,'10');
    $keyout = totalyeesshh($connection,$id,'9');                                    
    $keyout = totalyeesshh($connection,$id,'8');
    $keyout = totalyeesshh($connection,$id,'7');
    $keyout = totalyeesshh($connection,$id,'6');
    $keyout = totalyeesshh($connection,$id,'5');
    $keyout = totalyeesshh($connection,$id,'4');
    $keyout = totalyeesshh($connection,$id,'3');
    $keyout = totalyeesshh($connection,$id,'2');
    $keyout = totalyeesshh($connection,$id,'1');
    $keyout = totalyeesshh($connection,$id,'0');

}
}
?>
