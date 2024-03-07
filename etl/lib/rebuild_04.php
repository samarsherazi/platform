<?php
session_start();
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
    function datatolerance($connect,$idkey,$fromcode){ 
    $sqlb   = "SELECT * from Yeesshh_rebuild_master ";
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
    $sqlad                = "UPDATE Yeesshh_rebuild_master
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
//
$sqla = "SELECT * from Yeesshh_provider_control "; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
    {
    $id = $rowa[ 'provider_control_master_id' ];

    $keyout = datatolerance($connection,$id,'0');
    $keyout = datatolerance($connection,$id,'1');
    $keyout = datatolerance($connection,$id,'2');
    $keyout = datatolerance($connection,$id,'3');
    $keyout = datatolerance($connection,$id,'4');
    $keyout = datatolerance($connection,$id,'5');
    $keyout = datatolerance($connection,$id,'6');
    $keyout = datatolerance($connection,$id,'7');
    $keyout = datatolerance($connection,$id,'8');
    $keyout = datatolerance($connection,$id,'9');
    $keyout = datatolerance($connection,$id,'10');
    $keyout = datatolerance($connection,$id,'11');                                    
    $keyout = datatolerance($connection,$id,'12');
    $keyout = datatolerance($connection,$id,'13');
    $keyout = datatolerance($connection,$id,'14');
    $keyout = datatolerance($connection,$id,'15');
    $keyout = datatolerance($connection,$id,'16');
    $keyout = datatolerance($connection,$id,'17');
    $keyout = datatolerance($connection,$id,'18');
    $keyout = datatolerance($connection,$id,'19');
    $keyout = datatolerance($connection,$id,'99');
}
}

?>
