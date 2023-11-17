<?
	// CHECK IF USER IS LOGGED IN OR NOT
	if(!isset($_COOKIE['PuTlogged'])) {
	    header ("Location: login.php");
	}else{
		header ("Location: account.php");
	} 
$page_title = 'mydsp.yeesshh.com Insights';
$page_description = 'Learn more about our network and what our members think, suggest and post.';
require_once 'header.php'; 
$filter = $_REQUEST['filter'];
if($filter!='' && $filter!='Review' && $filter!='Suggestion' && $filter!='Update' && $filter!='Payment proof'){ die(); }
?>

<style>
.bubble {
  background: #fff;
  background: -moz-linear-gradient(top, #fcfcfc 0%, #ffffff 100%);
  background: -webkit-linear-gradient(top, #fcfcfc 0%, #ffffff 100%);
  background: -webkit-gradient(linear, left top, left bottom, color-stop(0, #fcfcfc), color-stop(1, #ffffff));
  background: -o-linear-gradient(top, #fcfcfc 0%, #ffffff 100%);
  background: -ms-linear-gradient(top, #fcfcfc 0%, #ffffff 100%);
  background: linear-gradient(top, #fcfcfc 0%, #ffffff 100%);
  margin: 0 auto;
  width: 100%;
  padding: 10px;
  text-align: left;
  position: relative;
  box-shadow: 0px 0px 2px 1px #ddd;
  border-radius: 5px;
}

.bubble:after {
  content: "";
  position: absolute;
  box-shadow: #ddd 1px 1px 0px 1px ;
  -moz-transform: rotate(-135deg);
  -webkit-transform: rotate(45deg);
  top: -5px;
  left: 2%;
  border-width: 5px;
  border-style: solid;
  border-color: transparent #fcfcfc #fcfcfc transparent;
}
.btn-block { font-size:10pt;margin:0px !important; }
</style>
	<div style="position:relative;color:#FFFFFF;background:#3E2829 url('images/hexagon.png');padding-left:0px; padding-right:0px; padding-top:10px; padding-bottom:80px; background-image:url('images/hexagon.png');padding-top:70px;">
	<div class="container">
	<h1 itemprop="name" class="titlupagina">mydsp.yeesshh.com Insights</h1>
	<p itemprop="description">Learn more about our network and what our members think, suggest and post.</p>
	</div>
	<img src="images/bottom-shape2.png" style="position:absolute;width:100%;bottom:0px;left:0px;">
	</div>



	<div style="padding-top:50px;padding-bottom:20px;">
		<div class="container">

			<div class="col-md-12" style="background:#f9f9f9;border:1px solid #ddd; box-shadow:0px 0px 5px #ebebeb; border-radius:5px;padding:10px 20px 20px 20px; background: -webkit-linear-gradient(#f9f9f9, #fff); background: -o-linear-gradient(#f9f9f9, #fff); background: -moz-linear-gradient(#f9f9f9, #fff); background: linear-gradient(#f9f9f9, #fff);">
						<h4><i class="fa fa-external-link fa-fw"></i> Learn more</h4>
						<hr style="margin-top:5px; margin-bottom:5px;">
						<a href="regulation.php" class="btn col-md-2"><h4 style="line-height:15px;">Regulation<br><small style="font-size:9pt;">Do's and Don'ts</small></h4></a>
						<a href="tos.php" class="btn col-md-2 ins-menu"><h4 style="line-height:15px;">Terms of Service<br><small style="font-size:9pt;">and user agreement</small></h4></a>
						<a href="privacy.php" class="btn col-md-2 ins-menu"><h4 style="line-height:15px;">Privacy Policy<br><small style="font-size:9pt;">confidentiality matters</small></h4></a>
						<a href="live_rates.php" class="btn col-md-2 ins-menu"><h4 style="line-height:15px;">Live rates<br><small style="font-size:9pt;">eCPMs in real time</small></h4></a>
						<!--<a href="latest_payments.php" class="btn col-md-2 ins-menu"><h4 style="line-height:15px;">Latest payments<br><small style="font-size:9pt;">who got paid recently</small></h4></a>-->
						<a href="contact.php" class="btn col-md-2 ins-menu"><h4 style="line-height:15px;">Contact<br><small style="font-size:9pt;">get in touch</small></h4></a>
			</div>

		<div class="clearfix" style="margin-bottom:20px;"></div>
		<div class="col-md-6">
		<div id="fb-root"></div>
		<script>(function(d, s, id) {
		  var js, fjs = d.getElementsByTagName(s)[0];
		  if (d.getElementById(id)) return;
		  js = d.createElement(s); js.id = id;
		  js.src = "//connect.facebook.net/ro_RO/sdk.js#xfbml=1&version=v2.5&appId=1544324739125164";
		  fjs.parentNode.insertBefore(js, fjs);
		}(document, 'script', 'facebook-jssdk'));</script>

		<div class="fb-page" data-href="https://www.facebook.com/yeesshh/" data-tabs="timeline" data-height="300" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><div class="fb-xfbml-parse-ignore"><blockquote cite="https://www.facebook.com/facebook"><a href="https://www.facebook.com/facebook">Facebook</a></blockquote></div></div>

		</div>
		
		<div class="col-md-6">
		
            <a class="twitter-timeline"  href="https://twitter.com/myDSP" data-widget-id="687273579516407809">Tweets by @myDSP</a>
            <script>!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0],p=/^http:/.test(d.location)?'http':'https';if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src=p+"://platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js,fjs);}}(document,"script","twitter-wjs");</script>
          		
		
		</div>
		
		<div class="clearfix" style="margin-bottom:20px;"></div>
		
		<div class="col-md-6">
		<br><br>
			<h4><i class="fa fa-bar-chart fa-fw"></i> Top 5 categories today</h4>
			<hr>
		<?
		$stdate1 = date("Ymd", strtotime('-7 days')); $stdate2 = date("Ymd"); $daterangeclause = " WHERE `date`='".$stdate2."' ";
		$query = "SELECT `category`, sum(impressions) AS `nr` FROM `views_total` ".$daterangeclause." GROUP BY `category` ORDER BY `nr` DESC";
		$result = mysql_query($query);
		for($i=0;$i<5;$i++){
		$categ = mysql_result($result,$i,"category");
		$nr = mysql_result($result,$i,"nr");
		echo '<div class="col-md-6">'.$category[$categ].'</div><div class="col-md-6">'.number_format($nr).'</div>';
		}
		?>
		<div class="clearfix"></div>
		<br><br>
			<h4><i class="fa fa-bar-chart fa-fw"></i> Top 5 countries today</h4>
			<hr>
		<?
		$stdate1 = date("Ymd", strtotime('-7 days')); $stdate2 = date("Ymd"); $daterangeclause = " WHERE `date`='".$stdate2."' ";
		$query = "SELECT `country`, sum(impressions) AS `nr` FROM `views_total` ".$daterangeclause." GROUP BY `country` ORDER BY `nr` DESC";
		$result = mysql_query($query);
		for($i=0;$i<5;$i++){
		$categ = mysql_result($result,$i,"country");
		$nr = mysql_result($result,$i,"nr");
		echo '<div class="col-md-6">'.$country[$categ].'</div><div class="col-md-6">'.number_format($nr).'</div>';
		}
		?>
		<div class="clearfix"></div>
		<br><br>
			<h4><i class="fa fa-bar-chart fa-fw"></i> Top 5 browsers today</h4>
			<hr>
		<?
		$stdate1 = date("Ymd", strtotime('-7 days')); $stdate2 = date("Ymd"); $daterangeclause = " WHERE `date`='".$stdate2."' ";
		$query = "SELECT `browser`, sum(impressions) AS `nr` FROM `views_total` ".$daterangeclause." GROUP BY `browser` ORDER BY `nr` DESC";
		$result = mysql_query($query);
		for($i=0;$i<5;$i++){
		$categ = mysql_result($result,$i,"browser");
		$nr = mysql_result($result,$i,"nr");
		echo '<div class="col-md-6">'.$browser[$categ].'</div><div class="col-md-6">'.number_format($nr).'</div>';
		}
		?>
		<div class="clearfix"></div>
		<br><br>
			<h4><i class="fa fa-bar-chart fa-fw"></i> Top 5 operating systems today</h4>
			<hr>
		<?
		$stdate1 = date("Ymd", strtotime('-7 days')); $stdate2 = date("Ymd"); $daterangeclause = " WHERE `date`='".$stdate2."' ";
		$query = "SELECT `os`, sum(impressions) AS `nr` FROM `views_total` ".$daterangeclause." GROUP BY `os` ORDER BY `nr` DESC";
		$result = mysql_query($query);
		for($i=0;$i<5;$i++){
		$categ = mysql_result($result,$i,"os");
		$nr = mysql_result($result,$i,"nr");
		echo '<div class="col-md-6">'.$os[$categ].'</div><div class="col-md-6">'.number_format($nr).'</div>';
		}
		?>
		<div class="clearfix"></div>
		<br><br>
			<h4><i class="fa fa-bar-chart fa-fw"></i> Top 5 sources today</h4>
			<hr>
		<?
		$stdate1 = date("Ymd", strtotime('-7 days')); $stdate2 = date("Ymd"); $daterangeclause = " WHERE `date`='".$stdate2."' ";
		$query = "SELECT `origin`, sum(impressions) AS `nr` FROM `views_total` ".$daterangeclause." GROUP BY `origin` ORDER BY `nr` DESC";
		$result = mysql_query($query);
		for($i=0;$i<5;$i++){
		$categ = mysql_result($result,$i,"origin");
		$nr = mysql_result($result,$i,"nr");
		echo '<div class="col-md-6">'.$origin[$categ].'</div><div class="col-md-6">'.number_format($nr).'</div>';
		}
		?>
		</div>







		<div class="col-md-6">
		<br><br>
			<h4><i class="fa fa-link fa-fw"></i> Other insights</h4>
					<hr>
		<?
		if($filter!=''){ $clause = " AND `category`='".$filter."' "; }
		$a = mysql_query("SELECT * FROM `community` WHERE `approved`='1' ".$clause." ORDER BY `id` DESC LIMIT 50");
		while($row=mysql_fetch_array($a)){
		
		echo '
		<div class="col-md-12" style="margin-bottom:20px;">
			<div style="margin-bottom:10px;"><b>'.$row[username].'</b> on '.date("d/M/Y H:i",$row[date]).'</div>
			<div class="bubble">
			<a href="insights_view.php?id='.$row[id].'" class="btn btn-danger btn-sm pull-right">Read more</a>
			Added a new <b>'.$row[category].'</b> to myDSP\'s insights: <br><a href="insights_view.php?id='.$row[id].'">'.htmlspecialchars_decode($row[subject],ENT_QUOTES).'</a><br>
			</div>
		</div>
		';
		
		}
		?>


		</div>






		<div class="clearfix" style="margin-bottom:50px;"></div>
		</div>
	</div>










<? require_once 'footer.php'; ?>