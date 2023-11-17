<?
require_once 'config.php';
$id=(int)$_REQUEST['id'];
if($id<'1'){ header('location: insights.php'); die(); }
$view = mysql_fetch_assoc(mysql_query("SELECT * FROM `community` WHERE `id`='$id'"));
if($view[subject]==''){ header('location: insights.php'); die(); }

$page_title=htmlspecialchars_decode($view[subject],ENT_QUOTES);
require_once 'header.php'; 
?>
<style>
.btn-block { font-size:10pt;margin:0px !important; }
</style>


	<div style="position:relative;color:#FFFFFF;background:#3E2829 url('images/hexagon.png');padding-left:0px; padding-right:0px; padding-top:10px; padding-bottom:80px; background-image:url('images/hexagon.png');padding-top:70px;">
	<div class="container">
	<h1 itemprop="name" class="titlupagina"><?=$page_title;?></h1>
	<p itemprop="description"><i class="fa fa-user fa-fw"></i>By: <b><?=$view[username];?></b> &nbsp; <i class="fa fa-date fa-fw"></i>Date: <?=date("d/M/Y H:i",$view[date]);?></p>
	</div>
	<img src="images/bottom-shape2.png" style="position:absolute;width:100%;bottom:0px;left:0px;">
	</div>



	<div style="padding-top:50px;padding-bottom:20px;">
		<div class="container" itemprop="description">


			<div class="col-md-9">
	
			<?=htmlspecialchars_decode($view[text],ENT_QUOTES);?>

			</div>
			
			<div class="col-md-3" style="border:1px solid #ddd; background:#f9f9f9;padding:20px;border-radius:5px;background: -webkit-linear-gradient(#fff, #f9f9f9); background: -o-linear-gradient(#fff, #f9f9f9); background: -moz-linear-gradient(#fff, #f9f9f9); background: linear-gradient(#fff, #f9f9f9);">
						<h4><i class="fa fa-external-link fa-fw"></i> Legal
						<a href="<?=$_SERVER['HTTP_REFERER'];?>" class="btn btn-danger btn-sm pull-right" style="margin-top:-25px;margin-right:-15px;">Go back</a>
						</h4>
						<hr style="margin-top:10px; margin-bottom:10px;">
						<a href="regulation.php" class="btn btn-sm btn-block" style="text-align:left;"><i class="fa fa-caret-right fa-fw"></i> Regulation</a>
						<a href="tos.php" class="btn btn-sm btn-block" style="text-align:left;"><i class="fa fa-caret-right fa-fw"></i> Terms of Service</a>
						<a href="privacy.php" class="btn btn-sm btn-block" style="text-align:left;"><i class="fa fa-caret-right fa-fw"></i> Privacy Policy</a><br>
						<h4><i class="fa fa-external-link fa-fw"></i> Pages</h4>
						<hr style="margin-top:10px; margin-bottom:10px;">
						<a href="advertisers.php" class="btn btn-sm btn-block" style="text-align:left;"><i class="fa fa-caret-right fa-fw"></i> Advertisers</a>
						<a href="publishers.php" class="btn btn-sm btn-block" style="text-align:left;"><i class="fa fa-caret-right fa-fw"></i> Publishers</a>
						<a href="blog.php" class="btn btn-sm btn-block" style="text-align:left;"><i class="fa fa-caret-right fa-fw"></i> Blog</a>
						<a href="live_rates.php" class="btn btn-sm btn-block" style="text-align:left;"><i class="fa fa-caret-right fa-fw"></i> Live rates</a>
						<a href="latest_payments.php" class="btn btn-sm btn-block" style="text-align:left;"><i class="fa fa-caret-right fa-fw"></i> Latest payments</a>
						<a href="contact.php" class="btn btn-sm btn-block" style="text-align:left;"><i class="fa fa-caret-right fa-fw"></i> Contact</a>
			</div>






		<div class="clearfix" style="margin-bottom:50px;"></div>
		</div>
	</div>










<? require_once 'footer.php'; ?>