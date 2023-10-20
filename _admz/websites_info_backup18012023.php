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

$sid = (int)$_REQUEST['id'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites` WHERE `id`='$sid'"));
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$f[username]' LIMIT 1"));
if($f[domain]=='') { die(); }
?>


              <div class="box box-default" style="border-top:3px solid #fff;">
                <div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;">
                  <h3 class="box-title"><b><i class="fa fa-globe"></i> <?=$f[domain];?></b></h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="padding:20px;">

				<div class="row">
				<div class="col-md-6">
				<i>Property of :</i><br>
				<b><?=$p[f_name];?> <?=$p[l_name];?> ( <?=$q[username];?> )</b><br>
				<?=$p[address];?><br><?=$p[city];?>, <?=$p[zip];?>, <?=$p[state];?><br><?=$p[country];?><br>
				</div>

				<div class="col-md-6">
				<i>User info :</i><br>
				<b>Money : </b> $<?=$q[money];?> USD<br>
				<b>Pending : </b> $<?=$q[pending_money];?> USD<br>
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
                    <td nowrap>Website title : </td>
                    <td><b><?=htmlspecialchars_decode($f[title],ENT_QUOTES);?></b></td>
                  </tr>
                  <tr>
                    <td nowrap>Website description : </td>
                    <td><i><?=htmlspecialchars_decode($f[description],ENT_QUOTES);?></i></td>
                  </tr>
                  <tr>
                    <td nowrap>Website category : </td>
                    <td><?=htmlspecialchars_decode($category[$f[category]],ENT_QUOTES);?></td>
                  </tr>
                  <tr>
                    <td nowrap>Website keywords : </td>
                    <td><?=htmlspecialchars_decode($f[key1],ENT_QUOTES);?>, <?=htmlspecialchars_decode($f[key2],ENT_QUOTES);?>, <?=htmlspecialchars_decode($f[key3],ENT_QUOTES);?>, <?=htmlspecialchars_decode($f[key4],ENT_QUOTES);?>, <?=htmlspecialchars_decode($f[key5],ENT_QUOTES);?></td>
                  </tr>
                  <tr>
                    <td nowrap>Revenue share : </td>
                    <td><b><?=number_format($f[rate]*100,0);?>%</b></td>
                  </tr>
                  <tr>
                    <td>Allow adult ads : </td>
                    <td><? if($f[allow_adult]=='0'){ echo 'No'; } else { echo 'Yes'; } ?></td>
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
