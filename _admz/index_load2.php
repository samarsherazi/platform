<?
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app-rNt1q5z9hJzuVAdNpM4wa0yJPFVWZkEd/platform_user_validation.php';

if($user_details['usertype']!='admin') { header('location: /logout.php'); die(); }
if($user_details['ip']!=$_SERVER['REMOTE_ADDR']) { header('location: /logout.php'); die(); }

$q = $user_details; // ** Todo: remove;
$p = $user_profile; // ** Todo: remove;
$user = $username;  // ** Todo: remove;

$stdate = date("Ymd");
?>

				<div style="width:19%;margin-right:1%;float:left;">
					<a href="campaigns.php?stat=Pending" class="btn btn-default btn-block" align=center>
					Campaigns
					<h1><?=mysql_num_rows(mysql_query("SELECT `id` FROM `campaigns` WHERE `status`='Pending'"));?></h1>
					</a>
				</div>
				<div style="width:19%;margin-right:1%;float:left;">
					<a href="websites.php?stat=Pending" class="btn btn-default btn-block" align=center>
					Domains
					<h1><?=mysql_num_rows(mysql_query("SELECT `id` FROM `websites` WHERE `status`='Pending'"));?></h1>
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
