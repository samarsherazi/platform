<?php
session_start();
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
$sqla             = " DELETE   FROM Yeesshh_batch_header";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [Yeesshh_batch_header] EMPTY';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$deletion_message</br>";
$deletion_message = '';
$sqla             = " DELETE  FROM Yeesshh_batch_detail";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [Yeesshh_batch_detail] EMPTY';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$deletion_message</br>";
$sqla             = " DELETE  FROM remote_feed_imported_stats";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [remote_feed_imported_stats] EMPTY';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$deletion_message</br>";
$sqla             = " DELETE  FROM remote_feed_summary_stats";
$result           = $connection->query( $sqla );
//
// Report File deletion Message
//
if ( mysqli_query( $connection, $sqla ) )
    {
    $deletion_message = 'Table [remote_feed_summary_stats] EMPTY';
    } //mysqli_query( $connection, $sqla )
else
    {
    $deletion_message = "Error MYSQL : " . mysqli_error( $connection );
    }
echo "<br>$deletion_message</br>";

?>
