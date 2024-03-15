<?php
error_reporting(0);

$cookieSecretKey = '2v1XpALOJ3EiUa3RCI9ubDtCEZspwnzr';

$yeesshhDomain = 'staging.www.yeesshh.com';
$platformYeesshhSubDomain = 'staging.platform.yeesshh.com';
$myDspYeesshhDomain = 'staging.platform.yeesshh.com';
$yeesshhDomainOnly = 'yeesshh.com';
$popEyeAdsDomainOnly = 'popeyeads.net';

// SQL server connection information
$sql_details = [
    'user' => 'c2_mydsp_stage',
    'pass' => 'xsizSKY#k3U4',
    'db'   => 'c2_mydsp_stage',
    'host' => "localhost"
];

$dbHost = $sql_details['host'];
$dbUser = $sql_details['user'];
$dbPassword = $sql_details['pass'];
$dbName = $sql_details['db'];

$appAdminBackgroundColor = '#00aa00';
$appBackgroundColor = '#00aa00';

defined('__YEESSHH_API_V2_DOMAIN') or define('__YEESSHH_API_V2_DOMAIN', 'staging.services.yeesshh.com');