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

$sid = $_REQUEST['id'];
/*
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `websites` WHERE `domain`='$sid'"));
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$f[username]' LIMIT 1"));
if($f[domain]=='') { die(); }
*/
?>


              <div class="box box-default" style="border-top:3px solid #fff;">
                <div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;">
                  <h3 class="box-title"><b><i class="fa fa-globe"></i>ID: <?=$sid;/*$f[domain];*/?></b></h3>
                </div><!-- /.box-header -->
                <div class="box-body" style="padding-right:20px;max-height:600px;overflow-x:hidden;">

          <!-- Table row -->
          <div class="row">
            <div class="col-md-12 table-responsive">
              <table id="websites2" class="table table-bordered">
              <thead>
              <tr>
						<th>IP</th>
						<th>Country</th>
						<th>Subid</th>
						<th>Full referrer</th>
						<th>Domain referrer</th>
              </tr>
              </thead>
                <tbody>
						<?
						$a = mysql_query("SELECT * FROM `views_check` WHERE `publisher`='$sid' ORDER BY `id` DESC LIMIT 500");
						while($row=mysql_fetch_array($a)){
						echo '
							  <tr>
								<td><b>'.$row[ip].'</b></td>
								<td>'.$row[country].'</td>
								<td>'.$row[domain].'</td>
								<td><div style="max-width:200px;overflow:hidden;white-space:nowrap;"><a target=_blank href="'.$row[pref].'">'.$row[pref].'</a></div></td>
								<td><div style="max-width:200px;overflow:hidden;white-space:nowrap;"><a target=_blank href="'.$row[dref].'">'.$row[dref].'</a></div></td>
							  </tr>
							  ';
						}
						?>

                </tbody>
              </table>
            </div><!-- /.col -->
          </div><!-- /.row -->
                </div><!-- /.box-body -->
                <div class="box-footer" align=right>
                    <button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                </div>
              </div><!-- /.box -->
    <script>
        $('#websites2').dataTable({
          "bPaginate": false,
          "sPaginationType":"full_numbers",
          "iDisplayLength": 30,
          "bLengthChange": false,
          "bFilter": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false,
          "aaSorting": [],
          "deferRender": true
        });
</script>