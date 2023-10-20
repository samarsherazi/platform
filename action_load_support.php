<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ echo '<script>window.location="/logout.php"</script>'; die(); }
if($_COOKIE['PuTlogged']==''){ echo '<script>window.location="/logout.php"</script>';  die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { echo '<script>window.location="/logout.php"</script>';  die(); }
if($p[id]=='') { echo '<script>window.location="/logout.php"</script>';  die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { echo '<script>window.location="/logout.php"</script>';  die(); }
if($q[status]=='Banned') { echo '<script>window.location="/logout.php"</script>';  die(); }
if($q[status]=='ChatBan'){ echo 'Your access to live support has been restricted.'; die(); }

$acumtimp = time();
mysql_query("UPDATE `users` SET `online`='$acumtimp' WHERE `username`='$user'");


$a = mysql_query("SELECT * FROM (SELECT * FROM `support` WHERE `fromname`='$user' OR `toname`='$user' ORDER BY `id` DESC LIMIT 10) tmp ORDER BY tmp.id ASC");
$i=0;
while($row=mysql_fetch_array($a)){

if($row[fromname]==$user){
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

if($i=='0'){ 

echo '                  <!-- chat item -->
                  <div class="item">
                    <img src="images/favicon.png" alt="user image"/>
                    <p class="message">
                      <a class="name">
                        myDSP
                      </a>
                      Welcome to your myDSP account. Feel free to use live support for any questions or concerns you may have.
                    </p>
                  </div><!-- /.item -->
';

}
?>