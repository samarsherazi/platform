<?php

$serverName = $_SERVER['SERVER_NAME'];
if(preg_match("/popeyeads.net/i",$serverName)){ header('location: /404.php'); die(); }

if (substr($serverName, -4) == '.int') $serverEnvironment = 'local';
else if (substr($serverName, 0, 8)  == 'staging.') $serverEnvironment = 'staging';
else $serverEnvironment = 'prod';

defined('_SERVER_ENVIRONMENT') or define('_SERVER_ENVIRONMENT', $serverEnvironment);

require_once __DIR__ . '/config-common.php';
require_once __DIR__ . '/config-'._SERVER_ENVIRONMENT.'.php';

// ** Secure Cookie
require_once __DIR__ . '/secureCookie.php';

// ** DbConnection
($dbConnection = mysql_connect($dbHost, $dbUser, $dbPassword)) or header("location: https://{$yeesshhDomain}/mydsp-maintenance/");
mysql_select_db($dbName) or die("cannot select DB");
