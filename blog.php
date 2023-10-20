<? 
	// CHECK IF USER IS LOGGED IN OR NOT
	if(!isset($_COOKIE['PuTlogged'])) {
	    header ("Location: login.php");
	}else{
		header ("Location: account.php");
	}
$page_title = 'Blog & Press';
$page_description = 'Articles and press releases regarding our services and business model.';
require_once 'header.php'; 
?>

	<div style="position:relative;color:#FFFFFF;background:#3E2829 url('images/hexagon.png');padding-left:0px; padding-right:0px; padding-top:10px; padding-bottom:80px; background-image:url('images/hexagon.png');padding-top:70px;">
	<div class="container">
	<h1 itemprop="name" class="titlupagina">Blog & Press</h1>
	<p itemprop="description">Articles and press releases regarding our services and business model. This section also contains help files to help you use our platform more efficiently.</p>
	</div>
	<img src="images/bottom-shape2.png" style="position:absolute;width:100%;bottom:0px;left:0px;">
	</div>



	<div style="padding-top:50px;padding-bottom:20px;">
		<div class="container">









		<?
		$a = mysql_query("SELECT * FROM `blog` ORDER BY `id` DESC");
		while($row=mysql_fetch_array($a)){
		
		echo '
		<div class="col-md-6" style="margin-bottom:30px;">
			<div itemscope itemtype="http://schema.org/Article" style="background:#f9f9f9;border:1px solid #ddd;border-radius:5px;-moz-border-radius:5px;-webkit-border-radius:5px;padding:20px; background: -webkit-linear-gradient(#f3f3f3, #fff); background: -o-linear-gradient(#f3f3f3, #fff); background: -moz-linear-gradient(#f3f3f3, #fff); background: linear-gradient(#f3f3f3, #fff);">
			
			<div class="col-md-12">
				<a href="article.php?id='.$row[id].'&title='.str_replace(" ","-",$row[title]).'"><img src="images/article'.$row[id].'.jpg" alt="'.$row[title].'" class="img-responsive img-thumbnail"></a>
			</div>			
			<div class="col-md-12">
				<h3 itemprop="name"><a href="article.php?id='.$row[id].'&title='.str_replace(" ","-",$row[title]).'">'.$row[title].'</a></h3>
				<p><small><i class="fa fa-user fa-fw"></i>By: PopUnder<b>TOTAL</b> &nbsp; <i class="fa fa-calendar fa-fw"></i>Date: '.$row[date].'</small></p>
				<p itemprop="description">'.trim_text(strip_tags($row[description]),450).'</p>
				<p align=right><a href="article.php?id='.$row[id].'&title='.str_replace(" ","-",$row[title]).'" itemprop="url" class="btn btn-danger btn-sm">Read more...</a></p>
			</div>	
			<div class="clearfix"></div>		
			</div>
		</div>
		';
		
		}
		?>









		<div class="clearfix" style="margin-bottom:50px;"></div>
		</div>
	</div>










<? require_once 'footer.php'; ?>