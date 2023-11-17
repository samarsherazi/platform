<form method=post>
<textarea name="range" rows="9" cols="48"></textarea>
<br>
<input type=submit value="submit">
</form>
<?php
$ho="localhost"; $ur="root"; $ps="TD019xsrv"; $db_name="popundertotal"; $tbl_name="users";
mysql_connect("$ho", "$ur", "$ps")or die('Can not connect.'); 
mysql_select_db("$db_name")or die("cannot select DB");


$rng = $_REQUEST['range'];
$rng = explode("
",$rng);


foreach($rng as $range){
@list($ip, $len) = explode('/', $range);

if (($min = ip2long($ip)) !== false) {
  $max = ($min | (1<<(32-$len))-1);
  
  mysql_query("INSERT INTO `blockedip` VALUES('','$min','$max')");
  echo $min.'-'.$max.'<br>';
  
}

}

?>