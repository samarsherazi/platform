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
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='$q[username]'"));
if($f[title]=='') { die(); }
?>

<?php

                  $time = time();
                      if(isset($_POST['cid'])){ 
                    
                          $cid = (int)$_POST['cid'];
                          $f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='".$q["username"]."'" ));
                          if($f["title"]==''){ die(); }
                        $remainingtest = 10 - $q["test_budget"];
                        $minbid = '0.50';
                        $title=$f["title"];
                        $budget=$f["budget"];
                        $money=$q["money"];
                        $arr=array();
                        $arr=array($title,$money,$budget);
                        echo json_encode($arr);
                      }

?>   
 