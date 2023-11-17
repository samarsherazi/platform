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

$cid = (int)$_REQUEST['cid'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `campaigns` WHERE `id`='$cid' AND `username`='$q[username]'"));
if($f[title]=='') { die(); }
?>


              <div class="box box-default" style="border-top:3px solid #fff;">
                <div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;">
                  <h3 class="box-title"><b><i class="fa fa-bullhorn"></i> Retract funds from your campaign</b></h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="padding:20px;">

          <!-- Table row -->
          <div class="row">
            <div class="col-md-12 table-responsive">
            <form method=post action="account_advertiser_campaigns.php">
              <table class="table table-bordered">
                <tbody>
                  <tr>
                    <td nowrap width=1%>Campaign title : </td>
                    <td><b><?=htmlspecialchars_decode($f[title],ENT_QUOTES);?></b></td>
                  </tr>
                  <tr>
                    <td nowrap>Available account funds : </td>
                    <td><b>$<?=number_format($q[money],2);?> USD</b></td>
                  </tr>
                  <tr>
                    <td nowrap>Campaign remaining budget : </td>
                    <td><b>$<?=number_format($f[budget],2);?> USD</b></td>
                  </tr>
                  <tr>
                    <td nowrap>Amount to retract : </td>
                    <td>
                    <div class="col-md-4" style="padding-left:0px;margin-left:0px;">
                    <div class="input-group">
                    <span class="input-group-addon">$</span>
                    <input type="text" class="form-control" name="amount" autocomplete="off">
                    <span class="input-group-addon">USD</span>
                    </div>
                    </div>
                    </td>
                  </tr>
                  <tr>
                    <td nowrap></td>
                    <td>
	                    <input type="hidden" name="cid" value="<?=$cid;?>">
	                    <button type=submit name="retract_funds" class="btn btn-warning"><i class="fa fa-minus fa-fw"></i> Retract funds</button>
                    </td>
                  </tr>
                </tbody>
              </table>
              </form>
            </div><!-- /.col -->
          </div><!-- /.row -->
                </div><!-- /.box-body -->
                <div class="box-footer" align=right>
                    <button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                </div>
              </div><!-- /.box -->
