<?php
error_reporting(0);

$cookieSecretKey = 'iaJan6E5NFQQyMXnGmi0LqdwZr6HDGXT';

$yeesshhDomain = 'www.yeesshh.com';
$platformYeesshhSubDomain = 'platform.yeesshh.com';
$myDspYeesshhDomain = 'mydsp.yeesshh.com';
$yeesshhDomainOnly = 'yeesshh.com';
$popEyeAdsDomainOnly = 'popeyeads.net';

// SQL server connection information
$sql_details = [
    'user' => 'pads_popeyeads_web',
    'pass' => 'p0p3y3ads',
    'db'   => 'popeyeads_web_db',
    'host' => "192.168.0.3"
];

$dbHost = $sql_details['host'];
$dbUser = $sql_details['user'];
$dbPassword = $sql_details['pass'];
$dbName = $sql_details['db'];

$appAdminBackgroundColor = '#4AC4D3';
$appBackgroundColor = '#FFFFFF';

defined('__YEESSHH_API_V2_DOMAIN') or define('__YEESSHH_API_V2_DOMAIN', 'services.yeesshh.com');
