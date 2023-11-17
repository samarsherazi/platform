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


					<?
					$subject = "Inactivity notification!";
					$text = '
					<p>We recently noticed that your domain ( '.$f[domain].' ) has been approved but you have not implemented our codes yet.</p>
					<p>It is advisable to add mydsp.yeesshh.com ad codes to your pages as soon as possible.</p>
					<p>If you have any questions feel free to contact us via Live support.</p>
					<br><br>
					----------------------------------------<br>
					Best regards,<br>
					mydsp.yeesshh.com Support Team.
					';
					$headers  = 'MIME-Version: 1.0' . "\r\n";
					$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
					$headers .= 'From: myDSP<noreply@yeesshh.com>' . "\r\n" .
					    'Reply-To: noreply@yeesshh.com' . "\r\n" .
					    'X-Mailer: PHP/' . phpversion();
					    
					$time = time();

					mail($q[email],$subject,$text,$headers);
						echo '<div class="alert alert-block alert-success fade in">
								<button data-dismiss="alert" class="close" type="button">&times;</button>
								<h4 class="alert-heading"><i class="fa fa-check-circle"></i> Success!</h4>
								<p>Your notification to '.$f[username].' ( '.$q[email].' ) has been successfully sent.</p></div>';

					?>


                </div><!-- /.box-body -->
                <div class="box-footer" align=right>
                    <button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                </div>
              </div><!-- /.box -->
