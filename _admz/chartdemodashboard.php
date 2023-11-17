<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { echo '<script>window.location="http://platform.yeesshh.com/logout.php";</script>'; die(); }

if($p[id]=='') { header('location: /account_just_registered.php'); die(); }
if($q[status]=='Banned') { echo '<script>window.location="http://platform.yeesshh.com/logout.php";</script>'; die(); }
$stdate = date("Ymd");
?>

    <div class="col-md-12">
       <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Top publishers today (Valid)</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
				<div class="col-md-12">

					<div class="chart-responsive">
					
					<?
					$tr='';
					$a = mysql_query("SELECT `publisher`, sum(impressions) as `cnt` FROM `views_total` WHERE `date`='$stdate' AND (`paid`='0' or `paid`='1') GROUP BY `publisher` ORDER BY sum(impressions) DESC");
					while($row=mysql_fetch_array($a)){
					$pb = mysql_fetch_assoc(mysql_query("SELECT `id` FROM `publishers` WHERE `id`='$row[publisher]'"));
					$tr .= '<tr><td>'.$pb[publisher].'('.$row[publisher].')</td><td data-graph-name="'.$pb[publisher].'('.$row[publisher].')">'.$row[cnt].'</td></tr>';
					}
					?>
					
					
						<table class="highchart" data-graph-container-before="1" data-graph-type="pie" style="display:none" data-graph-datalabels-enabled="1">
						    <thead>
						        <tr>                                  
						            <th>Publisher</th>
						            <th>Views</th>
						        </tr>
						     </thead>
						     <tbody>
								<?=$tr;?>
						    </tbody>
						</table>

					</div>
					
				</div>
           	</div>
        </div>
  </div>


         





            
        