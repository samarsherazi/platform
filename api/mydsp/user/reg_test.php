<?php


function cleanStr($string) {
   	$string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   	return  preg_replace('/[^\p{L}A-Za-z0-9\-]/', '', $string); // Removes special chars.
}

$username = cleanStr('RenÃ¨_ActualSalestest3');
echo "$username";
$usernameCheck = preg_match("/[^\p{L}A-Za-z0-9\-]/",$username);

var_dump($usernameCheck);exit;