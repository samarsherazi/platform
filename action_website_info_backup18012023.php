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

$sid = (int)$_REQUEST['sid'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites` WHERE `id`='$sid' AND `status`='Active'"));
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
				<i>Registered as :</i><br>
				<b>Yeesshh Ltd. Ad Serving Domain #PD<?=$f[id];?></b><br>
				Domain status : <?=$f[status];?>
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
                    <td><b><? echo '80%'; ?></b></td>
                  </tr>
                  <tr>
                    <td nowrap>Allow adult ads : </td>
                    <td><b><? if($f[allow_adult]=='0'){ echo 'No'; } else { echo 'Yes'; } ?></b></td>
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
