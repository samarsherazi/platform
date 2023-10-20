<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: ../logout.php'); die(); }
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { header('location: ../logout.php'); die(); }
if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");
$ref = $_SERVER['HTTP_REFERER'];

$user = $_REQUEST['user'];
$userid = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$user'"));

$a = mysql_query("SELECT * FROM (SELECT * FROM `support` WHERE `fromname`='$userid[username]' OR `toname`='$userid[username]' ORDER BY `id` DESC LIMIT 10) tmp ORDER BY tmp.id ASC");
$i=0;
while($row=mysql_fetch_array($a)){

if($row[fromname]!='myDSP'){
echo '                  <!-- chat item -->
                  <div class="item">
                    <img src="images/user.png" alt="user image"/>
                    <p class="message">
                      <a class="name">
                        '.$row[fromname].'
                      </a>
                      '.htmlspecialchars_decode($row[message],ENT_QUOTES).'
                    </p>
                  </div><!-- /.item -->
';

} else {

echo '                  <!-- chat item -->
                  <div class="item">
                    <img src="images/favicon.png" alt="user image"/>
                    <p class="message">
                      <a class="name">
                        myDSP
                      </a>
                      '.htmlspecialchars_decode($row[message],ENT_QUOTES).'
                    </p>
                  </div><!-- /.item -->
';
}
$i++;

}

?>