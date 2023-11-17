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
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Admin - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="librarii/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="librarii/select2.min.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet" />
    <!--[if lt IE 9]>
        <script src="librarii/html5shiv.min.js"></script>
        <script src="librarii/respond.min.js"></script>
    <![endif]-->
  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<? require_once 'account_menu.php'; ?>      
      
      
      
      
      
      
      
      
      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
          <!-- Content Header (Page header) -->
          <section class="content-header">
            <h1>
              Modificare biduri
              <small></small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          

					<form method=post action=campaigns_bid.php>

            <div class="box box-default">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Modificare bid-uri</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">

					<div class="row">
					<div class="col-sm-12">
						<div class="col-sm-3">
						<strong>Campania : </strong>
						</div>
						<div class="col-sm-3">						
							<select name="campania" class="form-control">
							<option></option>
							<option value="Propeller">Propeller</option>
							<option value="Popcash">Popcash</option>
							<option value="Popcash_Adult">Popcash Adult</option>
							<option value="wiget">Wiget</option>
							<option value="wiget_adult">Wiget Adult</option>
							<option value="clickadu_dsk">Clickadu_dsk</option>
							<option value="clickadu_mob">Clickadu_mob</option>
							<option value="adsupply">adsupply</option>
							</select>
						</div>
					</div>
					</div>
					
					<div class="row">
					<div class="col-sm-12">
						<div class="col-sm-3">
						<strong></strong>
						</div>
						<div class="col-sm-6">						
							&nbsp;
						</div>
					</div>
					</div>

					<div class="row">
					<div class="col-sm-6">
							<label>Tarile</label>
							<textarea id="form-field-22" class="form-control" placeholder="Tarile" name=tari rows=10><?=$_REQUEST['tari'];?></textarea>
					</div>
					<div class="col-sm-6">
							<label>Ratele</label>
							<textarea id="form-field-22" class="form-control" placeholder="Ratele" name=rate rows=10><?=$_REQUEST['rate'];?></textarea>
					</div>
					</div>
					
					<div class="row">
					<div class="col-sm-12">
						<div class="col-sm-3">
						<strong></strong>
						</div>
						<div class="col-sm-6">						
							&nbsp;
						</div>
					</div>
					</div>

					<div class="row">
					<div class="col-sm-12">
						<div class="col-sm-3">
						</div>
						<div class="col-sm-6">						
								<button class="btn btn-primary" data-style="expand-right" name="dosub" type=submit>Send <i class="fa fa-arrow-circle-right"></i></button>
						</div>
					</div>
					</div>


				</div>
           	</div>
           	</div>
					</form>

					<div class="container">


<?
if(isset($_POST['dosub'])){
$campania = $_REQUEST['campania'];
$tari = $_REQUEST['tari'];
if($campania=='wiget'){ $tari=substr($tari,0,-1); $tari=substr($tari,1); $rate=substr($rate,0,-1); $rate=substr($rate,1); }
if($campania=='wiget_adult'){ $tari=substr($tari,0,-1); $tari=substr($tari,1); $rate=substr($rate,0,-1); $rate=substr($rate,1); }
$tari = explode("
",$tari);
$rate = $_REQUEST['rate'];
$rate = explode("
",$rate);


if($campania=='Propeller'){
mysql_query("DELETE FROM `campaigns` WHERE `title` LIKE '%Propeller%' AND `title`!='Propeller all' AND `username`='tgves'");
$count = count($tari);
$count2 = count($rate);
	
	if($count == $count2){
	for($i=0;$i<$count;$i++){
	$t = $tari[$i];
	$r = $rate[$i]; if($r>'2.5'){ $r='2.5'; } $r= $r * 1;
	$r = number_format($r,2);
	$query='';
	
		if($r>'0.01'){
		// if($t=='US'){
		// 	$sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
		// 	$SelectDataRows = mysql_query($sqlselect);
					
		// 	while($data=mysql_fetch_assoc($SelectDataRows)){ 
		// 		$last_id=$data['id']+1;
		// 		$query = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`backup`) VALUES('$last_id','tgves','Propeller ".$t."','http://onclickads.net/afu.php?zoneid=531542&var=[DOMAINID]','".$t.";','".$r."','5000','','Active','1')";
		// 	}
		// } else {
		// 	$sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
		// 	$SelectDataRows = mysql_query($sqlselect);
					
		// 	while($data=mysql_fetch_assoc($SelectDataRows)){ 
		// 		$last_id=$data['id']+1;
		// 	$query = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`backup`) VALUES('$last_id','tgves','Propeller ".$t."','http://onclickads.net/afu.php?zoneid=531542&var=[DOMAINID]','".$t.";','".$r."','5000','','Active','1')";
		// 	}
		// }
		if($t=='US'){
			$query = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`backup`) VALUES('tgves','Propeller ".$t."','http://onclickads.net/afu.php?zoneid=531542&var=[DOMAINID]','".$t.";','".$r."','5000','','Active','1')";
			} else {
			$query = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`backup`) VALUES('tgves','Propeller ".$t."','http://onclickads.net/afu.php?zoneid=531542&var=[DOMAINID]','".$t.";','".$r."','5000','','Active','1')";
			}
		mysql_query($query);
		echo $query;
		echo '<br>';
		}
	}
	}
}


if($campania=='adsupply'){
mysql_query("DELETE FROM `campaigns` WHERE `title` LIKE '%adsupply%' AND `title`!='adsupply all' AND `username`='tgves'");
$count = count($tari);
$count2 = count($rate);
	
	if($count == $count2){
	for($i=0;$i<$count;$i++){
	$t = $tari[$i];
	$tsucit = $countryreverse[$t];
	$r = str_replace("$","",$rate[$i]); if($r>'1'){ $r='1'; } $r= $r * 0.8;
	$r = number_format($r,2);
	$query='';
		if($r>'0.01' && $tsucit!=''){
			// $sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
			// $SelectDataRows = mysql_query($sqlselect);
					
			// while($data=mysql_fetch_assoc($SelectDataRows)){ 
			// 	$last_id=$data['id']+1;
			// 	$query = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`backup`) VALUES('$last_id','tgves','adsupply ".$tsucit."','http://engine.spotscenered.info/link.engine?guid=fc75e293-364c-464e-ac8e-ab2406d7531c&Hardlink=true&time=0&subid=[DOMAINID]','".$tsucit.";','".$r."','5000','','Active','1')";
			// 	mysql_query($query);
			// }
			$query = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`backup`) VALUES('tgves','adsupply ".$tsucit."','http://engine.spotscenered.info/link.engine?guid=fc75e293-364c-464e-ac8e-ab2406d7531c&Hardlink=true&time=0&subid=[DOMAINID]','".$tsucit.";','".$r."','5000','','Active','1')";
		mysql_query($query);
		echo $query;
		echo '<br>';
		}
	}
	}
}






if($campania=='Popcash'){
mysql_query("DELETE FROM `campaigns` WHERE `title` LIKE '%Popcash %' AND `title`!='Popcash all' AND `username`='tgves'");
$count = count($tari);
$count2 = count($rate);
	if($count == $count2){
	for($i=0;$i<$count;$i++){
	$t = $tari[$i];
	$t = explode(" ",$t);
	$t = array_unique($t);
	$t = implode(" ",$t);
	$tsucit = $countryreverse[$t];
	$r = str_replace("$","",$rate[$i]); if($r>'2.5'){ $r='2.5'; } $r= $r * 0.6;
	$r = number_format($r,2);
	$query='';
		if($r>'0.01' && $tsucit!=''){
			// $sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
			// $SelectDataRows = mysql_query($sqlselect);
					
			// while($data=mysql_fetch_assoc($SelectDataRows)){ 
			// 	$last_id=$data['id']+1;
			// 	$query = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`) VALUES('$last_id','tgves','Popcash ".$tsucit."','http://popcash.net/world/go/677/608/','".$tsucit.";','".$r."','5000','2','Active')";
			// 	mysql_query($query);
			// }
			$query = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`) VALUES('tgves','Popcash ".$tsucit."','http://popcash.net/world/go/677/608/','".$tsucit.";','".$r."','5000','2','Active')";
		mysql_query($query);
		echo $query;
		echo '<br>';
		}
	}
	}
}






if($campania=='Popcash_Adult'){
mysql_query("DELETE FROM `campaigns` WHERE `title` LIKE '%Popcash_Adult%' AND `title`!='Popcash_Adult all' AND `username`='tgves'");
$count = count($tari);
$count2 = count($rate);
	if($count == $count2){
	for($i=0;$i<$count;$i++){
	$t = $tari[$i];
	$t = explode(" ",$t);
	$t = array_unique($t);
	$t = implode(" ",$t);
	$tsucit = $countryreverse[$t];
	$r = str_replace("$","",$rate[$i]); if($r>'2.5'){ $r='2.5'; } $r= $r * 0.6;
	$r = number_format($r,2);
	$query='';
		if($r>'0.01' && $tsucit!=''){
			// $sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
			// $SelectDataRows = mysql_query($sqlselect);
					
			// while($data=mysql_fetch_assoc($SelectDataRows)){ 
			// 	$last_id=$data['id']+1;
			// 	$query = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`adult_content`,`allow_adult`,`backup`) VALUES('$last_id','tgves','Popcash_Adult ".$tsucit."','http://popcash.net/world/go/677/192774/','".$tsucit.";','".$r."','5000','','Active','1','1','0')";
			// 	mysql_query($query);
			// }
			
			$query = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`adult_content`,`allow_adult`,`backup`) VALUES('tgves','Popcash_Adult ".$tsucit."','http://popcash.net/world/go/677/192774/','".$tsucit.";','".$r."','5000','','Active','1','1','0')";
			mysql_query($query);
		echo $query;
		echo '<br>';
		}
	}
	}
}



if($campania=='wiget'){
mysql_query("DELETE FROM `campaigns` WHERE `title` LIKE '%wiget %' AND `title`!='wiget all' AND `username`='tgves'");
$count = count($tari);
$count2 = count($rate);
	
	if($count == $count2){
	for($i=0;$i<$count;$i++){
	$t = $tari[$i];
	$tsucit = $countryreverse[$t];
	$r = str_replace("$","",$rate[$i]); if($r>'2.5'){ $r='2.5'; } $r= $r * 1;
	$r = number_format($r,2);
	$query='';
		if($r>'0.01' && $tsucit!=''){
			// $sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
			// $SelectDataRows = mysql_query($sqlselect);
					
			// while($data=mysql_fetch_assoc($SelectDataRows)){ 
			// 	$last_id=$data['id']+1;
			// 	$query = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`backup`) VALUES('$last_id','tgves','wiget ".$tsucit."','http://adrunnr.com/?placement=401651&redirect&source=[DMNID]','".$tsucit.";','".$r."','5000','','Active','1')";
			// 	mysql_query($query);
			// }
			$query = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`backup`) VALUES('tgves','wiget ".$tsucit."','http://adrunnr.com/?placement=401651&redirect&source=[DMNID]','".$tsucit.";','".$r."','5000','','Active','1')";
		mysql_query($query);
		echo $query;
		echo '<br>';
		}
	}
	}
}


if($campania=='wiget_adult'){
mysql_query("DELETE FROM `campaigns` WHERE `title` LIKE '%wiget_adult %' AND `title`!='wiget all' AND `username`='tgves'");
$count = count($tari);
$count2 = count($rate);
	
	if($count == $count2){
	for($i=0;$i<$count;$i++){
	$t = $tari[$i];
	$tsucit = $countryreverse[$t];
	$r = str_replace("$","",$rate[$i]); if($r>'2.5'){ $r='2.5'; } $r= $r * 1;
	$r = number_format($r,2);
	$query='';
		if($r>'0.01' && $tsucit!=''){
			// $sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
			// $SelectDataRows = mysql_query($sqlselect);
					
			// while($data=mysql_fetch_assoc($SelectDataRows)){ 
			// 	$last_id=$data['id']+1;
			// $query = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`adult_content`,`allow_adult`,`backup`) VALUES('$last_id','tgves','wiget_adult ".$tsucit."','http://adrunnr.com/?placement=402341&redirect&source=[DMNID]','".$tsucit.";','".$r."','5000','','Active','1','1','1')";
			// mysql_query($query);
			// }
			$query = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`cpm`,`budget`,`allowed`,`status`,`adult_content`,`allow_adult`,`backup`) VALUES('tgves','wiget_adult ".$tsucit."','http://adrunnr.com/?placement=402341&redirect&source=[DMNID]','".$tsucit.";','".$r."','5000','','Active','1','1','1')";
		mysql_query($query);
		echo $query;
		echo '<br>';
		}
	}
	}
}


if($campania=='clickadu_dsk'){
mysql_query("DELETE FROM `campaigns` WHERE `title` LIKE '%clickadu_dsk%' AND `username`='tgves'");
$count = count($tari);
$count2 = count($rate);
	
	if($count == $count2){
	for($i=0;$i<$count;$i++){
	$t = $tari[$i];
	$r = $rate[$i]; if($r>'2.5'){ $r='2.5'; } $r= $r * 1;
	$r = number_format($r,2);
	$query='';
		if($r>'0.1'){
			// $sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
			// $SelectDataRows = mysql_query($sqlselect);
					
			// while($data=mysql_fetch_assoc($SelectDataRows)){ 
			// 	$last_id=$data['id']+1;
			// $query = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`os`,`cpm`,`budget`,`allowed`,`status`,`adult_content`,`allow_adult`,`backup`) VALUES('$last_id','tgves','clickadu_dsk ".$t."','http://xebadu.com/ESC/SA.php?c=1119364&c1=[DOMAINID]','".$t.";','1;2;3;4;9;','".$r."','5000','','Active','1','1','1')";
			// mysql_query($query);
				
			// }
			$query = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`os`,`cpm`,`budget`,`allowed`,`status`,`adult_content`,`allow_adult`,`backup`) VALUES('tgves','clickadu_dsk ".$t."','http://xebadu.com/ESC/SA.php?c=1119364&c1=[DOMAINID]','".$t.";','1;2;3;4;9;','".$r."','5000','','Active','1','1','1')";
		mysql_query($query);
		echo $query;
		echo '<br>';
		}
	}
	}
}


if($campania=='clickadu_mob'){
mysql_query("DELETE FROM `campaigns` WHERE `title` LIKE '%clickadu_mob%' AND `username`='tgves'");
$count = count($tari);
$count2 = count($rate);
	
	if($count == $count2){
	for($i=0;$i<$count;$i++){
	$t = $tari[$i];
	$r = $rate[$i]; if($r>'2.5'){ $r='2.5'; } $r= $r * 1;
	$r = number_format($r,2);
	$query='';
		if($r>'0.1'){
			// $sqlselect = "SELECT `id` FROM `campaigns` ORDER BY `id` desc limit 1";
			// $SelectDataRows = mysql_query($sqlselect);
					
			// while($data=mysql_fetch_assoc($SelectDataRows)){ 
			// 	$last_id=$data['id']+1;
			// 	$query = "INSERT INTO `campaigns` (`id`,`username`,`title`,`url`,`country`,`os`,`cpm`,`budget`,`allowed`,`status`,`adult_content`,`allow_adult`,`backup`) VALUES('$last_id','tgves','clickadu_mob ".$t."','http://xebadu.com/ESC/SA.php?c=1166711&c1=[DOMAINID]','".$t.";','5;6;7;8;','".$r."','5000','','Active','1','1','1')";
		
			// 	mysql_query($query);
			// }
			$query = "INSERT INTO `campaigns` (`username`,`title`,`url`,`country`,`os`,`cpm`,`budget`,`allowed`,`status`,`adult_content`,`allow_adult`,`backup`) VALUES('tgves','clickadu_mob ".$t."','http://xebadu.com/ESC/SA.php?c=1166711&c1=[DOMAINID]','".$t.";','5;6;7;8;','".$r."','5000','','Active','1','1','1')";
		mysql_query($query);
		echo $query;
		echo '<br>';
		}
	}
	}
}





}
?>


</div>




          
          

          </section><!-- /.content -->
        </div><!-- /.container -->
      </div><!-- /.content-wrapper -->
      <footer class="main-footer">
        <div class="container">
	        Copyright protected &copy; 2010-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
      </footer>
    </div><!-- ./wrapper -->

    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <script src="dist/js/app.min.js" type="text/javascript"></script>
	<script src="librarii/select2.min.js"></script>
	<script src="librarii/highcharts.js"></script>
	<script src="librarii/jquery.highchartTable-min.js"></script> 

	<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(89472561, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/89472561" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
	<script>
	$("select").select2();
	</script>
	<script>
	$(document).ready(function(){
		$('table').highchartTable();
	});
	</script>
	
	<script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
    </script>

  </body>
</html>
