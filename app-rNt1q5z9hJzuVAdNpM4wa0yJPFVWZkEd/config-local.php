<?php
error_reporting(E_ALL);

$cookieSecretKey = 'UOQ7vy8b4nwJimZIyGtGnTJ0rWZni8Il';

$yeesshhDomain = 'www.yeesshh.int';
$platformYeesshhSubDomain = 'platform.yeesshh.int';
$myDspYeesshhDomain = 'mydsp.yeesshh.int';
$yeesshhDomainOnly = 'yeesshh.int';
$popEyeAdsDomainOnly = 'popeyeads.int';

// SQL server connection information
$sql_details = [
    'user' => 'pads_popeyeads_web',
    'pass' => 'p0p3y3ads',
    'db'   => 'popeyeads_web_db',
    'host' => "172.30.0.3"
];

$dbHost = $sql_details['host'];
$dbUser = $sql_details['user'];
$dbPassword = $sql_details['pass'];
$dbName = $sql_details['db'];

$appAdminBackgroundColor = '#00FF00';
$appBackgroundColor = '#00FF00';

defined('__YEESSHH_API_V2_DOMAIN') or define('__YEESSHH_API_V2_DOMAIN', 'api-v2.yeesshh.int');