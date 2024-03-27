<?php

$serverName = isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : 'commandLine';
if ($serverName !== 'commandLine') {
    if (preg_match("/popeyeads.net/i", $serverName)) {
        header('location: /404.php');
        die();
    }

    if (substr($serverName, -4) == '.int') $serverEnvironment = 'local';
    else if (substr($serverName, 0, 8) == 'staging.') $serverEnvironment = 'staging';
    else $serverEnvironment = 'prod';
} else {
    $serverEnvironment = 'prod';
    $phpSelf = $_SERVER['PHP_SELF'];
    $toSearch = "/var/www/popeyeads.net/";
    if ( substr( $phpSelf, 0, strlen($toSearch)) !== $toSearch ) {
        $toSearch = "/var/www/platform.yeesshh.com/";
        if ( substr( $phpSelf, 0, strlen($toSearch)) === $toSearch ) {
            $serverEnvironment = 'local';
        } else $serverEnvironment = 'staging';
    }

    $_SERVER['HTTP_USER_AGENT'] = '';   // ** Fix warning.
}

defined('_SERVER_ENVIRONMENT') or define('_SERVER_ENVIRONMENT', $serverEnvironment);

require_once __DIR__ . '/config-common.php';
require_once __DIR__ . '/config-'._SERVER_ENVIRONMENT.'.php';

// ** Secure Cookie
require_once __DIR__ . '/secureCookie.php';

// ** DbConnection
($dbConnection = mysql_connect($dbHost, $dbUser, $dbPassword)) or header("location: https://{$yeesshhDomain}/mydsp-maintenance/");
mysql_select_db($dbName) or die("cannot select DB");
