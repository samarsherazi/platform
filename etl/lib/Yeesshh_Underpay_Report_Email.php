<?php
session_start();
// ******************************************************************
// PHP script Yeesshh_Underpay_Report_Email.php
// This script e-mails the underpay daily report 
// Client   Yeesshh
// Author   Leslie Jarrett
// Version  1.0
// Date     27-10-2019
// ******************************************************************
//
//  Initialise the connection to the database and check that it is operational
//
$menu = DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR . "index.php";
require __DIR__ . DIRECTORY_SEPARATOR . "Yeesshh_config.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* Exception class. */
require __DIR__ . DIRECTORY_SEPARATOR ."PHPMailer". DIRECTORY_SEPARATOR ."src". DIRECTORY_SEPARATOR ."Exception.php";
/* The main PHPMailer class. */
require __DIR__ . DIRECTORY_SEPARATOR ."PHPMailer". DIRECTORY_SEPARATOR ."src". DIRECTORY_SEPARATOR ."PHPMailer.php";
/* SMTP class, needed if you want to use SMTP. */
require __DIR__ . DIRECTORY_SEPARATOR ."PHPMailer". DIRECTORY_SEPARATOR ."src". DIRECTORY_SEPARATOR ."SMTP.php";
/* ... */

$sqla = "SELECT * from Yeesshh_provider_control order by provider_control_master_id"; 
$resulta = mysqli_query( $connection, $sqla );
if ( $resulta->num_rows > 0 )
{
while ( $rowa = $resulta->fetch_assoc() )
    {
    $provider = $rowa[ 'provider_control_master_id' ];
    $sqlb   = "SELECT * from Yeesshh_provider_master ";
    $sqlb   = $sqlb . "WHERE master_remote_feed_id ='$provider' ";
    $sqlb   = $sqlb . "AND master_sub_record = 0 ";
    //
    // execute the search
    //
    $resultb = mysqli_query( $connection, $sqlb );
    //
    // If data has been found
    //
    if ( $resultb->num_rows > 0 )
        {
        while ( $rowb = $resultb->fetch_assoc() )
            {
    $report_date                          = $rowb[ 'master_sub_date' ];
            } 
        }
    }
}
        mysqli_close($connection); 
        $pdfname = __DIR__ . DIRECTORY_SEPARATOR ."reports" . DIRECTORY_SEPARATOR .'Yeesshh_Underpay_'.$report_date.'.pdf';
        $pdftext = 'Yeesshh_Underpay_'.$report_date.'.pdf';

//
// we have the file name so we can e-mail it now 
//
/* Create a new PHPMailer object. Passing TRUE to the constructor enables exceptions. */
$mail = new PHPMailer(TRUE);

/* Open the try/catch block. */
try {
    /* Set the mail sender. */
    $mail->setFrom('tech@yeesshh.com', 'Tech - Yeesshh.com');

    /* Add a recipient. */
      //$mail->addAddress('tech@yeesshh.com', 'Tech - Yeesshh.com');
$mail->addAddress('fabricio@yeesshh.com', 'Tech - Yeesshh.com');    
      //$mail->addAddress('publisher@yeesshh.com', 'Publisher - Yeesshh.com');
    /* Set the subject. */
    $mail->Subject = 'myDSP Daily Underpay Report for '.$report_date;

    /* Set the mail message body. */
    $mail->Body = 'myDSP Daily Underpay Report';
    $mail->AddAttachment( $pdfname ,$pdftext );
    /* Finally send the mail. */
    $mail->send();
}
catch (Exception $e)
{
    /* PHPMailer exception. */
    echo $e->errorMessage();
}
catch (\Exception $e)
{
    /* PHP exception (note the backslash to select the global namespace Exception class). */
    echo $e->getMessage();
}

?>
 