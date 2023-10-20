<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
if(($q[usertype]!='admin') && ($q[usertype]!='account_manager'))  { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
if($q[status]=='Banned') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
$stdate = date("Ymd");

 	 $campaignJoin = $campaignWhere = $campaignsSelect = $publisherWhere = $campaignWhereSecond  = '';
    if($q[usertype]=='account_manager'){
    	$campaignsSelect = ' , users.owner ';
		$campaignJoin = 'LEFT JOIN `users` ON users.username = campaigns.username';
		$campaignWhere =  "AND users.owner = '".$q['username']."'";
		$campaignWhereSecond =  "WHERE users.owner = '".$q['username']."'";
		$publisherWhere =  "AND `owner` = '".$q['username']."'";
  	}    

?>	

 

				<div style="width:19%;margin-right:1%;float:left;">
					<a href="campaigns.php?stat=Pending" class="btn btn-default btn-block" align=center>
					Campaigns
					<h1><?=mysql_num_rows(mysql_query("SELECT campaigns.id ".$campaignsSelect." FROM `campaigns` ".$campaignJoin." WHERE campaigns.status='Pending'".$campaignWhere.""));?></h1>
					</a>
				</div>
				<div style="width:19%;margin-right:1%;float:left;">
					<a href="websites.php?stat=Pending" class="btn btn-default btn-block" align=center>
					Publishers
					<h1><?=mysql_num_rows(mysql_query("SELECT `id` FROM `publishers` WHERE `status`='pending' ".$publisherWhere.""));?></h1>
					</a>
				</div>
				<?php
				/*
				<div style="width:19%;margin-right:1%;float:left;">
					<a href="billing.php?stat=Withdraw" class="btn btn-default btn-block" align=center>
					Withdraws
					<h1><?=mysql_num_rows(mysql_query("SELECT `id` FROM `transactions` WHERE `status`='Pending'"));?></h1>
					</a>
				</div>
				<div style="width:19%;margin-right:1%;float:left;">
					<a href="billing.php?stat=Withdraw wire" class="btn btn-default btn-block" align=center>
					Wire withdr.
					<h1><?=mysql_num_rows(mysql_query("SELECT `id` FROM `transactions_wire` WHERE `status`='Pending'"));?></h1>
					</a>
				</div>
				*/ ?>
				<div style="width:19%;float:left;">
					<a href="support.php" class="btn btn-default btn-block" align=center>
					Support
					<h1><? $nm=mysql_num_rows(mysql_query("SELECT `id` FROM `supportadmin`")); echo $nm; ?></h1>
					</a>
					<? if($nm>'0' && $user!='tgves'){ ?>
					<object width="0" height="0" data="sound.swf" style="position:absolute;z-index:-1;"></object>
					<? } ?>
				</div>
