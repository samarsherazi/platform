<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
if($q[usertype]!='admin') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip]) { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
if($q[status]=='Banned') { echo '<script>window.location="http://mydsp.yeesshh.com/logout.php";</script>'; die(); }
$stdate = date("Ymd");
?>

            <div class="col-md-12">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Statistics</h3>
				    <div class="box-tools pull-right">
					<? $lss = mysql_fetch_assoc(mysql_query("SELECT * FROM `supportstatus` WHERE `id`='1'")); ?>
					<a class="btn <? if($lss[status]=='Online'){ echo 'btn-success'; } else { echo 'btn-danger'; } ?> btn-sm" href="live_support_toggle.php">Live support: <b><?=$lss[status];?></b></a>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
					<div class="col-md-12" style="padding-left:0px;padding-right:0px;">
						<table class="table table-bordered table-hover" style="margin:0px;">
							<thead>
								<tr>
									<th>Date</th>
									<th>Net Impressions</th>
									<th>Estimated Impressions</th>
									<th>Gross Impressions</th>
									<th>Net Revenue</th>
									<th>Gross Revenue</th>
									<!--<th>tgves</th>-->
									<th>Directi</th>
									<th>Directi&nbsp;paid</th>
									<th>Directi&nbsp;not-paid</th>
									<th>Directi&nbsp;profit</th>
								</tr>
							</thead>
							<tbody>
								<?
								$today = date("Ymd");
								$yesterday = date("Ymd",strtotime("-1 days"));
								
								$today = mysql_fetch_assoc(mysql_query("SELECT * FROM `general_stats` WHERE `date`='$today'"));
								$yesterday = mysql_fetch_assoc(mysql_query("SELECT * FROM `general_stats` WHERE `date`='$yesterday'"));
								
								echo '<tr>
										<td>'.date("d-M").'</td>
										<td>'.number_format($today[valid]).'</td>
										<td>'.number_format($today[campaign]).'</td>
										<td>'.number_format($today[raw]).'</td>
										<td>$'.$today[validated].'</td>
										<td>$'.$today[charged].'</td>
										<!--<td>$'.$today[tgves].'</td>-->
										<td>$'.$today[directi].'</td>
										<td>$'.$today[dirpaid].'</td>
										<td>$'.$today[dirpass].'</td>
										<td>$'.$today[dirprof].'</td>
									  </tr>';

								echo '<tr>
										<td>'.date("d-M",strtotime("-1 days")).'</td>
										<td>'.number_format($yesterday[valid]).'</td>
										<td>'.number_format($yesterday[campaign]).'</td>
										<td>'.number_format($yesterday[raw]).'</td>
										<td>$'.$yesterday[charged].'</td>
										<td>$'.$yesterday[validated].'</td>
										<!--<td>$'.$yesterday[tgves].'</td>-->
										<td>$'.$yesterday[directi].'</td>
										<td>$'.$yesterday[dirpaid].'</td>
										<td>$'.$yesterday[dirpass].'</td>
										<td>$'.$yesterday[dirprof].'</td>
									  </tr>';
								
								?>
							</tbody>
						</table>
					</div>

					
					

				</div>
           	</div>
           	</div>
            </div>




            <div class="col-md-6">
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
					
					<?
					$tr='';
					$a = mysql_query("SELECT `domain`, COUNT(*) as `cnt` FROM `views` WHERE `date`='$stdate' AND `paid`='0' GROUP BY `domain` ORDER BY COUNT(*) DESC");
					while($row=mysql_fetch_array($a)){
					$pb = mysql_fetch_assoc(mysql_query("SELECT `domain` FROM `websites` WHERE `id`='$row[domain]'"));
					$tr .= '<tr><td>'.$pb[domain].'('.$row[domain].')</td><td data-graph-name="'.$pb[domain].'('.$row[domain].')">'.$row[cnt].'</td></tr>';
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


            <div class="col-md-6">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Top publishers today (RAW)</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
				<div class="col-md-12">
					
					<?
					$tr='';
					$a = mysql_query("SELECT * FROM `websites` WHERE `status`='Active' AND `imp`>'0' ORDER BY `imp` DESC");
					while($row=mysql_fetch_array($a)){
					$tr .= '<tr><td>'.$row[domain].'('.$row[id].')</td><td data-graph-name="'.$row[domain].'('.$row[id].')">'.$row[imp].'</td></tr>';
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




            <div class="col-md-6">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Top countries today (Valid)</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
				<div class="col-md-12">
					
					<?
					$tr='';
					$a = mysql_query("SELECT `country`, COUNT(*) as `cnt` FROM `views` WHERE `date`='$stdate' AND `paid`='0' GROUP BY `country` ORDER BY COUNT(*) DESC");
					while($row=mysql_fetch_array($a)){
					$tr .= '<tr><td>'.$country[$row[country]].'</td><td data-graph-name="'.$country[$row[country]].'">'.$row[cnt].'</td></tr>';
					}
					?>
					
					
						<table class="highchart" data-graph-container-before="1" data-graph-type="pie" style="display:none" data-graph-datalabels-enabled="1">
						    <thead>
						        <tr>                                  
						            <th>Country</th>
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
            
            
            <div class="col-md-6">
            <div class="box box-danger">
				  <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Top countries today (RAW)</h3>
				    <div class="box-tools pull-right">
				      <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    <button class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>
				    </div><!-- /.box-tools -->
				  </div><!-- /.box-header -->
            <div class="box-body with-border">
				<div class="col-md-12">
					
					<?
					$tr='';
					$a = mysql_query("SELECT `cc`, sum(`imp`) as `cnt` FROM `views_track` GROUP BY `cc` ORDER BY sum(`imp`) DESC");
					while($row=mysql_fetch_array($a)){
					$tr .= '<tr><td>'.$country[$row[cc]].'</td><td data-graph-name="'.$country[$row[cc]].'">'.$row[cnt].'</td></tr>';
					}
					?>
					
					
						<table class="highchart" data-graph-container-before="1" data-graph-type="pie" style="display:none" data-graph-datalabels-enabled="1">
						    <thead>
						        <tr>                                  
						            <th>Country</th>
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