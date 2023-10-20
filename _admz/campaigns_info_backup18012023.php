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

$cid = (int)$_REQUEST['id'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid'"));
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$f[username]' LIMIT 1"));
if($f[title]=='') { die(); }

$query = "SELECT * FROM `campaigns` p1 WHERE 
(`status`='Active' OR `status`='Paused') AND 
`budget`>(`cpm`/1000) AND 
(`country` LIKE '%".$f[country]."%' OR `country`='all') AND 
(`category` LIKE '%".$f[category]."%' OR `category`='0') AND 
(`browser` LIKE '%".$f[browser]."%' OR `browser`='0') AND 
(`os` LIKE '%".$f[os]."%' OR `os`='0') AND 
(`origin` LIKE '%".$f[origin]."%' OR `origin`='0') AND 
`cpm`>='".$f[cpm]."' AND `id`!='".$f[id]."' AND `allowed`='' 
";

						$position = mysql_num_rows(mysql_query($query));
						$position=$position+1;
						
						
?>


              <div class="box box-default" style="border-top:3px solid #fff;">
                <div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;">
                  <h3 class="box-title"><b><i class="fa fa-bullhorn"></i> <?=$f[title];?></b></h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="padding:20px;">

				<div class="row">
				<div class="col-md-6">
				<i>Property of :</i><br>
				<b><?=$p[f_name];?> <?=$p[l_name];?> ( <?=$q[username];?> )</b><br>
				<?=$p[address];?><br><?=$p[city];?>, <?=$p[zip];?>, <?=$p[state];?><br><?=$p[country];?><br>
				</div>

				<div class="col-md-6">
				<i>Registered as :</i><br>
				<b>Yeesshh Ltd. Ad Campaign #AD<?=$f[id];?></b><br>
				Campaign status : <?=$f[status];?>
				</div>
				</div>
				<div class="clearfix" style="margin-top:20px;"></div>
          <!-- Table row -->
          <div class="row">
            <div class="col-md-12 table-responsive">
              <table class="table table-bordered">
              <thead>
              <tr>
              	<th>Field</th>
              	<th>User submitted data</th>
              </tr>
              </thead>
                <tbody>
                  <tr>
                    <td nowrap>Landing URL : </td>
                    <td><b><?=htmlspecialchars_decode($f[url],ENT_QUOTES);?></b></td>
                  </tr>
                  <tr>
                    <td>Countries : </td>
                    <td><small><?
                    	$countries = $f[country];
                    	if($countries=='all'){ echo 'Any country'; } else {
                    	$countries = substr($countries,0,-1);
                    	$countries = explode(";",$countries);
                    	foreach($countries as $cc){
                    	echo $country[$cc].', ';
                    	}
                    	}
                    	?></small></td>
                  </tr>
                  <tr>
                    <td>Categories : </td>
                    <td><small><?
                    	$categories= $f[category];
                    	if($categories=='0'){ echo 'Any category'; } else {
                    	$categories= substr($categories,0,-1);
                    	$categories= explode(";",$categories);
                    	foreach($categories as $cc){
                    	echo $category[$cc].', ';
                    	}
                    	}
                    	?></small></td>
                  </tr>
                  <tr>
                    <td>Browsers : </td>
                    <td><small><?
                    	$browsers= $f[browser];
                    	if($browsers=='0'){ echo 'Any browser'; } else {
                    	$browsers= substr($browsers,0,-1);
                    	$browsers= explode(";",$browsers);
                    	foreach($browsers as $cc){
                    	echo $browser[$cc].', ';
                    	}
                    	}
                    	?></small></td>
                  </tr>
                  <tr>
                    <td>Operating systems : </td>
                    <td><small><?
                    	$oss= $f[os];
                    	if($oss=='0'){ echo 'Any operating system'; } else {
                    	$oss= substr($oss,0,-1);
                    	$oss= explode(";",$oss);
                    	foreach($oss as $cc){
                    	echo $os[$cc].', ';
                    	}
                    	}
                    	?></small></td>
                  </tr>
                  <tr>
                    <td>Visit origins : </td>
                    <td><small><?
                    	$origins= $f[origin];
                    	if($origins=='0'){ echo 'Any visit origin'; } else {
                    	$origins= substr($origins,0,-1);
                    	$origins= explode(";",$origins);
                    	foreach($origins as $cc){
                    	echo $origin[$cc].', ';
                    	}
                    	}
                    	?></small></td>
                  </tr>
                  <tr>
                    <td>Keywords : </td>
                    <td><small><?
                    	$keywords= $f[keyword];
                    	if($keywords==''){ echo 'No keyword targeting'; } else {
                    	$keywords= substr($keywords,0,-1);
                    	$keywords= explode(";",$keywords);
                    	foreach($keywords as $cc){
                    	echo $cc.', ';
                    	}
                    	}
                    	?></small></td>
                  </tr>
                  <tr>
                    <td>Maximum bid per thousand impressions : </td>
                    <td>$<?=$f[cpm];?> USD</td>
                  </tr>
                  <tr>
                    <td>Remaining budget : </td>
                    <td>$<?=number_format($f[budget],2);?> USD</td>
                  </tr>
                  <tr>
                    <td>Allow adult traffic : </td>
                    <td><? if($f[allow_adult]=='0'){ echo 'No'; } else { echo 'Yes'; } ?></td>
                  </tr>
                  <tr>
                    <td>Adult content : </td>
                    <td><? if($f[adult_content]=='0'){ echo 'No'; } else { echo 'Yes'; } ?></td>
                  </tr>
                  <tr>
                    <td>Position : </td>
                    <td><?=$position;?></td>
                  </tr>
                </tbody>
              </table>
            </div><!-- /.col -->
          </div><!-- /.row -->
                </div><!-- /.box-body -->
                <div class="box-footer" align=right>
                    <button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                </div>
              </div><!-- /.box -->
