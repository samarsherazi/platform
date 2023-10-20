<?
include "config.php";
$item_name = $_POST['item_name'];
$item_number = $_POST['item_number'];
$payment_status = strtolower($_POST['payment_status']);
$payment_amount = $_POST['mc_gross'];
$payment_fee = $_POST['mc_fee'];
$payment_currency = $_POST['mc_currency'];
$tax = $_POST['tax'];
$txn_id = $_POST['txn_id'];
$receiver_email = $_POST['receiver_email'];
$payer_email = $_POST['payer_email'];
$custom = $_POST['custom'];

$custom = explode("|",$custom);
$cuser = $custom[0];
$chour = $custom[1];
$cdate = $custom[2];

$var = $chour.$cuser.$cdate;
$var = md5($var);
$var = substr($var,5,5);
$var = md5($var);

if($var!=$custom[3]) { die(); }

if(!($payment_status == "completed")) { die(); }
if($payment_fee=='') { die(); }
if($payment_currency=='') { die(); }
if($txn_id==''){ die(); }

if(strtolower($receiver_email!='payment@drsmedia.net')){ die(); }
$user = explode("mydsp.yeesshh.com Deposit : ",$item_name);
$user = $user[1];
$stdate = date("Ymd");
$date = time();


//bonusu de sters dupa 4 ianuarie
$bonus = $payment_amount * 0;
$bonus = number_format($bonus,2);

mysql_query("INSERT INTO `transactions` VALUES ('','$user','Deposit','$payer_email','$payment_amount','$payment_fee','$bonus','$date','Completed')");

$amount = $payment_amount - $payment_fee - $tax + $bonus;
mysql_query("UPDATE `users` SET `money`=`money`+'$amount' WHERE `username`='$user'");

mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Deposit','Your deposit has been sucessfully processed.','success','$date','1')");


?>