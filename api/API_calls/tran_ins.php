<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

	header("Content-Type: application/json; charset=UTF-8");
	header("Access-Control-Allow-Methods: POST");
	header("Access-Control-Max-Age: 3600");
	header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
	include_once '../classes/dbclass.php';
    include_once 'functions.php';
	
	$arr=$_GET['no'];
echo $arr;

	$myfile = fopen("https://platform.yeesshh.com/logs/tran_ins.log", "a");
	fwrite($myfile, "---------------------------Capitalist data insertion api ".date('Y-m-d h:i:s')."----------------------------------\n\r");
	fwrite($myfile, print_r($arr,true));
	fwrite($myfile, "\n\r");
	fwrite($myfile, "#######################################################Capitalist data insertion ENDS HERE #######################################################\n\r");
	fclose($myfile);
 	
	?>