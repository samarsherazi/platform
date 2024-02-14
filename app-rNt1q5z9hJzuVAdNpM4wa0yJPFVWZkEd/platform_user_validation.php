<?php
if(!(isset($_COOKIE['PuTlogged']))){ header('location: /logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: /logout.php'); die(); }

$oCookie = new SecureCookie();
$arCookieValues = $oCookie->get('platsPlogged');
if (!$arCookieValues) { header('location: /logout.php'); die(); }
$username = $arCookieValues[0];

$query = sprintf("SELECT * FROM `users` WHERE `username`='%s' limit 1", mysql_real_escape_string($username));
$user_details = $test = mysql_fetch_assoc(mysql_query($query));
if (!$user_details) { header('location: /logout.php'); die(); }
if($user_details["status"]=='Banned' || $user_details["status"]=='Deleted') { header('location: /logout.php'); die(); }

$query = sprintf("SELECT * FROM `users_profile` WHERE `username`='%s' limit 1", mysql_real_escape_string($username));
$user_profile = $test = mysql_fetch_assoc(mysql_query($query));
if(!$user_profile) { header('location: /account_just_registered.php'); die(); }
