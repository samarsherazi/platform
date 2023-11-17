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
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$sid'"));
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$f[username]' LIMIT 1"));
if($f[username]=='') { die(); }
?>


              <div class="box box-default" style="border-top:3px solid #fff;">
                <div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;">
                  <h3 class="box-title"><b><i class="fa fa-globe"></i> <?=$f[username];?></b></h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="padding:20px;">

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
                    <td nowrap>Name : </td>
                    <td><b><?=htmlspecialchars_decode($p[f_name],ENT_QUOTES);?></b> <b><?=htmlspecialchars_decode($p[l_name],ENT_QUOTES);?></b></td>
                  </tr>
                  <tr>
                    <td nowrap>Address :</td>
                    <td><i><?=htmlspecialchars_decode($p[address],ENT_QUOTES);?>, <?=htmlspecialchars_decode($p[city],ENT_QUOTES);?>, <?=htmlspecialchars_decode($p[zip],ENT_QUOTES);?>, <?=htmlspecialchars_decode($p[state],ENT_QUOTES);?>, <?=htmlspecialchars_decode($p[country],ENT_QUOTES);?></i></td>
                  </tr>
                  <tr>
                    <td nowrap>Phone : </td>
                    <td><?=htmlspecialchars_decode($p[phone],ENT_QUOTES);?></td>
                  </tr>
                  <tr>
                    <td nowrap><?=htmlspecialchars_decode($p[im_type],ENT_QUOTES);?> : </td>
                    <td><?=htmlspecialchars_decode($p[im_id],ENT_QUOTES);?></td>
                  </tr>
                  <tr>
                    <td nowrap>Websites : </td>
                    <td>
                    <? 
                    $a = mysql_query("SELECT * FROM `websites` WHERE `username`='$f[username]'");
                    while($row=mysql_fetch_array($a)){
                    echo $row[domain].' ('.$row[status].')<br>';
                    }
                    ?>
                    </td>
                  </tr>
                  <tr>
                    <td nowrap>Campaigns : </td>
                    <td>
                    <? 
                    $a = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$f[username]'");
                    while($row=mysql_fetch_array($a)){
                    echo $row[title].' ('.$row[id].') ('.$row[status].')<br>';
                    }
                    ?>
                    </td>
                  </tr>
                  <tr>
                    <td nowrap>Deposits : </td>
                    <td>
                    <? 
                    $a = mysql_query("SELECT * FROM `transactions` WHERE `username`='$f[username]' AND `type`='Deposit'");
                    while($row=mysql_fetch_array($a)){
                    echo date("Y/m/d",$row[date]).' ('.$row[amount].') ('.$row[status].')<br>';
                    }
                    ?>
                    </td>
                  </tr>
                  <tr>
                    <td nowrap>Withdraws : </td>
                    <td>
                    <? 
                    $a = mysql_query("SELECT * FROM `transactions` WHERE `username`='$f[username]' AND `type`='Withdraw'");
                    while($row=mysql_fetch_array($a)){
                    echo date("Y/m/d",$row[date]).' ('.$row[amount].') ('.$row[status].')<br>';
                    }
                    ?>
                    </td>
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
