<?php
// ******************************************************************
// PHP script Yeesshh_config.php
// This script sets up the database credentials and initiates a call
// to test that the connection is working
// as well as other configuration details
// Client   Yeesshh
// Author   Leslie Jarrett
// Version  1.0
// Date     22-09-2019
// ******************************************************************
//
// Mute Notices
//
error_reporting(E_ALL & ~E_NOTICE);
//
//   database connection credentials
//
define('DB_HOST', '192.168.0.3'); //  Your host, usually localhost
define('DB_NAME', 'popeyeads_web_db'); //  The database name
define('DB_CHARSET', 'utf8'); //  Character Set
define('DB_USER', 'etl'); //  Your database username
define('DB_PASSWORD', 'iRlaRdaVoLEAnchaN'); //  Your database password
//
//  Set up the database connection
//
$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
//
// Check connection;
//
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
//
// swt up auto path setting
//
define('PATH_LIB', __DIR__ . DIRECTORY_SEPARATOR);
//
//
// set up master menu 
//
define('MASTER_MENU', DIRECTORY_SEPARATOR . "etl" . DIRECTORY_SEPARATOR ."index.php");
//
?>
