<?php
session_start();
set_time_limit(1200);
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
//
$sqla = "DELETE from Yeesshh_rebuild_master  ";
$sqla = $sqla . "WHERE master_batches = 0 " ;
$resulta = mysqli_query( $connection, $sqla );
?>
