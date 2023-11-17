<?
require_once 'config.php';
$id=(int)$_REQUEST['id'];
if($id<'1'){ header('location: blog.php'); die(); }
$article = mysql_fetch_assoc(mysql_query("SELECT * FROM `blog` WHERE `id`='$id'"));
if($article[title]==''){ header('location: blog.php'); die(); }

$page_title=$article[title];
require_once 'header.php'; 
?>

<style>
.btn-block { font-size:10pt;margin:0px !important; text-align:left; }
</style>


	<div style="position:relative;color:#FFFFFF;background:#3E2829 url('images/hexagon.png');padding-left:0px; padding-right:0px; padding-top:10px; padding-bottom:80px; background-image:url('images/hexagon.png');padding-top:70px;">
	<div class="container">
	<h1 itemprop="name" class="titlupagina"><?=$page_title;?></h1>
	<p itemprop="description"><i class="fa fa-user fa-fw"></i>By: myDSP &nbsp; <i class="fa fa-date fa-fw"></i>Date: <?=$article[date];?></p>
	</div>
	<img src="images/bottom-shape2.png" style="position:absolute;width:100%;bottom:0px;left:0px;">
	</div>



	<div style="padding-top:50px;padding-bottom:20px;">
		<div class="container" itemprop="description">




<div class="pull-right" style="border:1px solid #ddd; background:#f9f9f9;padding:20px;border-radius:5px;margin:20px 0px 10px 10px;background: -webkit-linear-gradient(#fff, #f9f9f9); background: -o-linear-gradient(#fff, #f9f9f9); background: -moz-linear-gradient(#fff, #f9f9f9); background: linear-gradient(#fff, #f9f9f9);">
<h4 style="margin:0px;">Other articles</h4><hr style="margin:10px 0px 10px 0px;">
		<?
		$a = mysql_query("SELECT * FROM `blog` ORDER BY `id` DESC");
		while($row=mysql_fetch_array($a)){
		if($id!=$row[id]){
		echo '<a class="btn btn-sm btn-block" href="article.php?id='.$row[id].'&title='.str_replace(" ","-",$row[title]).'"><i class="fa fa-caret-right fa-fw"></i>'.$row[title].'</a>';
		} else {
		echo '<a class="btn btn-sm btn-block" href="article.php?id='.$row[id].'&title='.str_replace(" ","-",$row[title]).'" style="font-weight:bold;"><i class="fa fa-caret-right fa-fw"></i>'.$row[title].'</a>';
		}
		
		}
		?>
</div>

	
			<?=$article[description];?>









		<div class="clearfix" style="margin-bottom:50px;"></div>
		</div>
	</div>










<? require_once 'footer.php'; ?>