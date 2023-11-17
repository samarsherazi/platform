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
                        $arr=array();
                        $cid = (int)$_POST['cid'];
                        $amount = htmlspecialchars($_POST['amount'],ENT_QUOTES);
                        $f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='".$q["username"]."'" ));
                        
                        if($f["title"]==''){ die(); }
                        $remainingtest = 10 - $q["test_budget"];
                        $minbid = '0.50';
                        $campaign_status = "Out of funds";
                        if(($f["budget"] + $amount) > 0 && $q['money']>0 && $amount>0 && $amount<$q["money"]){
                            $campaign_status = "Active";                            
                        }
                        if($f["budget"]==null)
                        {
                                $fbudget= $amount;
                        }
                        else
                        {
                                $fbudget =  $f["budget"] + $amount;
                        }
                        if($amount<'0.01'){ 
                            $arr[]='Warning! Invalid amount';
                            $arr[]='';
                            $arr[]=$campaign_status;
                        } else if($f["country"]=='all' && $f["category"]=='0' && $f["browser"]=='0' && $f["os"]=='0' && $f["origin"]=='0' && $f["keyword"]=='' && $amount>$remainingtest){
                            $arr[]='Warning! You can only add $'.$remainingtest.' USD more for a test campaign.';
                            $arr[]='';
                            $arr[]=$campaign_status;
                        } else if($amount>$q["money"]){
                            $arr[]='Warning! You can not add more money than you have.';
                            $arr[]='';
                            $arr[]=$campaign_status;
                        } else {
                            $arr[]='Success! You have successfully added $'.$amount.' USD to your campaign: <b>'.htmlspecialchars_decode($f["title"],ENT_QUOTES);
                            $arr[]=$fbudget;
                            $arr[]=$campaign_status;
                        
                        mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign funding','You have successfully added $".$amount." USD to your campaign: <b>".htmlspecialchars_decode($f["title"],ENT_QUOTES)."</b>','info','$time','1')");
                        
                        //echo "INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Campaign funding','You have successfully added $".$amount." USD to your campaign: <b>".htmlspecialchars_decode($f["title"],ENT_QUOTES)."</b>','info','$time','1')";
                        
                        mysql_query("UPDATE `campaigns` SET `budget`='$fbudget', `status`='$campaign_status', `synched` = '0', last_budget_applied = '$time:$amount' WHERE `id`='$cid'");
                                
                        if($f["country"]=='all' && $f["category"]=='0' && $f["browser"]=='0' && $f["os"]=='0' && $f["origin"]=='0' && $f["keyword"]==''){
                            mysql_query("UPDATE `users` SET `test_budget`=`test_budget`+'$amount' WHERE `username`='".$q["username"]."'");
                        }
                        }

                        echo json_encode($arr);
                      }

?>   
 