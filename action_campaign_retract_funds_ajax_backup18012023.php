<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ die(); }
if($_COOKIE['PuTlogged']==''){ die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { die(); }
if($p[id]=='') { die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { die(); }
if($q[status]=='Banned') { die(); }

$cid = (int)$_POST['cid'];
$amt = (int)$_POST['amount'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='$q[username]'"));
if($f[title]=='') { die(); }
?>

<?php
                    $time = time();
                    if(isset($_POST['cid'])){ 
                    
                        $cid = (int)$_POST['cid'];
                        $amount = htmlspecialchars($_POST['amount'],ENT_QUOTES);
                        $f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='".$q["username"]."'" ));
                        
                        if($f["title"]==''){ die(); }
                        $remainingtest = 10 - $q["test_budget"];
                        $minbid = '0.50';
                        $campaign_status = "Out of funds";
                        if(($f["budget"] + $amount) > 0){
                            $campaign_status = "Active";
                        }
                        if($amount<'0.01'){ 
                                echo 'Warning! Invalid amount';
                        } else if($amount>$f["budget"]){
                                echo 'Warning! The amount is above the campaign remaining funds';
                        } else if($f["status"]=='Pending'){
                                echo 'Warning! You can not withdraw funds from a Pending campaign.';
                        } else {
                                echo 'Success! You have successfully retracted $'.$amount.' USD from your campaign: <b>'.htmlspecialchars_decode($f["title"],ENT_QUOTES);
                        $time = time();
                        mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign funding','You have successfully retracted $".$amount." USD from your campaign: <b>".htmlspecialchars_decode($f["title"],ENT_QUOTES)."</b>','info','$time','1')");
                        // mysql_query("UPDATE `users` SET `money`=`money`+'$amount' WHERE `username`='".$q["username"]."'");
                        mysql_query("UPDATE `campaigns` SET `budget`=`budget`-'$amount', `synched` = '0', last_budget_applied = '$time:-$amount' WHERE `id`='$cid'");
                        }
                       
                      }

?>   
 