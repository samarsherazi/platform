<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require_once 'config.php';
require_once 'function.php';

	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
	
	
	$id=$_GET['id']; 
	
	$q = mysql_fetch_assoc(mysql_query("SELECT `username` FROM `users` WHERE `id`=$id LIMIT 1"));

    $p = mysql_fetch_assoc(mysql_query("SELECT `country` FROM `users_profile` WHERE `username`='$q[username]' LIMIT 1"));

    $country=$p['country'];

    echo $country;
 	
	?>