<?

//hacking to support conversions here due to some postback url's which were sent wrong
if(stripos($_SERVER["REQUEST_URI"], "/conversion/") !== false){
	require_once 'conversion.php';
	die;
}

if(!isset($_COOKIE['PuTlogged'])) {
    header ("Location: login.php");
}else{
	header ("Location: dashboard.php");
}
		
die();

$page_description ='mydsp.yeesshh.com will maximize your advertising revenue with cutting-edge pop-under technology';
require_once 'header.php'; ?>
<style>
.lung { position:relative; z-index:1; padding:10px 50px 20px 0px; }
.lung:before { 
background:#B51B04;
width:10000px;
position:absolute;
right:0px;
top:0px;
bottom:0px;
content:" ";
z-index:-1;
border-radius:0px 10px 10px 0px;
}
</style>
<meta name="verifyownership" 
 content="03f895820bf0c19289c247cc849b3f23"/>
<head>
<meta name="ero_verify" content="f9bb50d62cffb883d865e3e7ef403622" />
    </head>

    <div class="block-marginb-none" style="background:#f14444;height:570px;padding-top:62px;position:relative;background-image:url(images/002.jpg);background-position:center top;vertical-align: middle;background-attachment:fixed;position:relative;border:none;">
    <canvas id="demo-canvas" style="z-index:0;position:absolute;width:100%;height:570px;margin-top:-62px;"></canvas>
        <div class="container" style="position:relative;height:420px;z-index:1;">
        	<table width=100% height="350px"><tr>
        	<td valign=bottom style="width:50%;padding-right:50px;" class="hidden-md hidden-xs hidden-sm">
            <div class="col-md-12">
            <div >
            <div itemprop="name" class="titlupagina lung" style="color:#fff;margin:none;background:#B51B04;padding:20px 30px;float:right;font-size:24pt;">Premium pop-under ad network</div>
            <div class="clearfix" style="margin-bottom:5px;"></div>
            <p itemprop="description" class="hidden-xs hidden-sm" style="color:#fff;margin:none;" align=right>
            
            <div style="background:#B51B04;padding:8px 0px 7px 0px;text-align:center;float:right;color:#fff;width:40px;"><a href="advertisers.php"><i style="font-size:18pt;color:#fff;" class="fa fa-bullhorn"></i></a></div><div style="background:#fff;padding:10px 15px;float:right;color:#333;">Advertisers. we offer a premium approach to pop-under advertising.</div>
            <div class="clearfix" style="margin-bottom:5px;"></div>
            <div style="background:#B51B04;padding:8px 0px 7px 0px;text-align:center;float:right;color:#fff;width:40px;"><a href="publishers.php"><i style="font-size:18pt;color:#fff;" class="fa fa-line-chart"></i></a></div><div style="background:#fff;padding:10px 15px;float:right;color:#333;">Publishers, we will monetize your website traffic at it's full potential.</div>
            <div class="clearfix" style="margin-bottom:5px;"></div>
            <div style="background:#B51B04;padding:8px 0px 7px 0px;text-align:center;float:right;color:#fff;width:40px;"><a href="blog.php"><i style="font-size:18pt;color:#fff;" class="fa fa-info-circle"></i></a></div><div style="background:#fff;padding:10px 15px;float:right;color:#333;">Learn more from our help section.</div>
            <div class="clearfix" style="margin-bottom:5px;"></div>
            <div style="background:#B51B04;padding:8px 0px 7px 0px;text-align:center;float:right;color:#fff;width:40px;"><a href="contact.php"><i style="font-size:18pt;color:#fff;" class="fa fa-envelope-o"></i></a></div><div style="background:#fff;padding:10px 15px;float:right;color:#333;">Or ask us a question if you have one.</div>
            <div class="clearfix"></div>
            
            </p>
            </div>
			</div>
			</td>
			<td valign=bottom>
				<div style="position:relative;margin-bottom:-7px;overflow:hidden;">
				<div style="margin-top:-2px;" class="embed-responsive embed-responsive-16by9">
				<iframe width="100%" height="100%" src="https://www.youtube.com/embed/_I_nvZgPCMs?rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
				</div>
				</div>
            </td></tr></table>
        </div>
						<div style="z-index:2;color:#FFFFFF;background: url('images/downdiv.png');padding-left:0px; padding-right:0px; padding-top:10px; padding-bottom:10px;background-position:center top;margin-top:1px;position:relative;">
						<div class="container">
						<a href="register.php" class="btn btn-lg btn-danger pull-right" style="box-shadow: 0px 5px 0px rgba(219,31,5,1), 0px 5px 15px rgba(0,0,0,.7);font-family:Impact;font-weight:400;text-shadow:0px 1px #999,0px 2px #666,0px 3px #333, 0px 3px 5px #333;margin-top:4px;font-size:16pt;margin-right:10px;background:#f14444;border-color:#f13444" onmouseover="this.style.backgroundColor='rgba(219,31,5,0.5)'" onmouseout="this.style.backgroundColor='#f14444'"> &nbsp; <i class="fa fa-cogs fa-fw"></i> Create an account &nbsp; </a>
						<h4 class="hidden-xs" style="color:#fff;">Do you have a website?</h4>
						<p class="hidden-sm hidden-xs">PopUnder<b>TOTAL</b> will maximize your advertising revenue with cutting-edge pop-under technology.</p>
						</div>
						</div>
    </div>
    



	<div style="position:relative;padding-top:20px;padding-bottom:20px;">
		<div class="container">
			
			<div class="col-md-6" align=center style="padding:20px;" itemscope itemtype="http://schema.org/Article">
			<h2 itemprop="name"><i class="fa fa-bullhorn fa-fw redcircle" style="background:#f14444;color:#fff;display:inline-block;height:100px;width:100px;font-size:36pt;line-height:100px;border-radius:100px;margin-bottom:10px;"></i><br>Advertisers</h2>
			<p itemprop="description">Premium traffic, premium publishers, dozens of targeting options and advanced realtime reports will insure your way to success. Our business model guarantees that you will get only the best traffic for the lowest investment possible.</p><br>
			<a itemprop="url" href="advertisers.php" class="btn btn-danger btn-sm">Read more</a>
			</div>
		
			<div class="col-md-6" align=center style="padding:20px;" itemscope itemtype="http://schema.org/Article">
			<h2 itemprop="name"><i class="fa fa-file-code-o fa-fw redcircle" style="background:#f14444;color:#fff;display:inline-block;height:100px;width:100px;font-size:36pt;line-height:100px;border-radius:100px;margin-bottom:10px;"></i><br>Publishers</h2>
			<p itemprop="description">Our premium campaigns, realtime bidding technology, 100% fill rate, 80% flat revenue share, realtime reporting and fast payment schedule guarantee you full monetization of every single visitor that your website has.</p><br>
			<a itemprop="url" href="publishers.php" class="btn btn-danger btn-sm">Read more</a>
			</div>
	
		</div>
	</div>


	<div class="parallax2" style="position:relative;padding-top:80px;padding-bottom:120px;background:#FCF8F8;background-image:url(images/parallax.jpg);background-position:center center;">
		<img src="images/top-shape1.png" style="position:absolute;width:100%;top:0px;left:0px;">
		<img src="images/bottom-shape1.png" style="position:absolute;width:100%;bottom:0px;left:0px;">
		<div class="container">
			<div class="col-md-12"><h1>Pop-under service features</h1><hr></div>
			
			<div class="col-md-4">
			<i class="fa fa-clock-o fa-fw pull-left redcircle" style="background:#f14444;color:#fff;display:inline-block;height:50px;width:50px;font-size:20pt;line-height:50px;border-radius:100px;margin-top:15px;margin-right:15px;"></i>
			<h4>Realtime bidding system</h4>
			Our advanced algorhytms will display the highest paying / top converting campaign.
			</div>
			<div class="col-md-4">
			<i class="fa fa-ticket fa-fw pull-left redcircle" style="background:#f14444;color:#fff;display:inline-block;height:50px;width:50px;font-size:20pt;line-height:50px;border-radius:100px;margin-top:15px;margin-right:15px;"></i>
			<h4>Dedicated account manager</h4>
			Our goal is to guarantee R.O.I. for advertisers and highest revenue for publishers.
			</div>
			<div class="col-md-4">
			<i class="fa fa-envelope-o fa-fw pull-left redcircle" style="background:#f14444;color:#fff;display:inline-block;height:50px;width:50px;font-size:20pt;line-height:50px;border-radius:100px;margin-top:15px;margin-right:15px;"></i>
			<h4>24/7 support</h4>
			Anytime, anywhere, anyhow. We will help you almost instantly regardless of your question.
			</div>
			<div class="clearfix" style="margin-bottom:20px;"></div>
			<div class="col-md-4">
			<i class="fa fa-line-chart fa-fw pull-left redcircle" style="background:#f14444;color:#fff;display:inline-block;height:50px;width:50px;font-size:20pt;line-height:50px;border-radius:100px;margin-top:15px;margin-right:15px;"></i>
			<h4>Realtime reports</h4>
			We think that in this business offering our customers realtime reporting is imperative.
			</div>
			<div class="col-md-4">
			<i class="fa fa-money fa-fw pull-left redcircle" style="background:#f14444;color:#fff;display:inline-block;height:50px;width:50px;font-size:20pt;line-height:50px;border-radius:100px;margin-top:15px;margin-right:15px;"></i>
			<h4>Instant deposits / withdraws</h4>
			Whether you decide to deposit or withdraw funds we guarantee the shortest time possible.
			</div>
			<div class="col-md-4">
			<i class="fa fa-cog fa-fw pull-left redcircle" style="background:#f14444;color:#fff;display:inline-block;height:50px;width:50px;font-size:20pt;line-height:50px;border-radius:100px;margin-top:15px;margin-right:15px;"></i>
			<h4>Full control</h4>
			We offer 100% user control over the features we offer for both advertisers and publishers.
			</div>
			<div class="clearfix" style="margin-bottom:20px;"></div>
		</div>
	</div>
	
	
	<div style="padding-top:40px;padding-bottom:60px;background:#fff;">
		<div class="container">
			
			<div class="col-md-7"><img src="images/index_schema.jpg" class="img-responsive" alt="mydsp.yeesshh.com advertising"></div>
			<div class="col-md-5" style="font-size:13px;">
			<h4>Data-Driven Pop-Under Advertising</h4><hr>
			Our self-serve advertising platform enables clients to purchase inventory from the mydsp.yeesshh.com ad network and all major RTB exchanges using a single, world class interface. Clients can easily create and manage ad campaigns across all operating systems, access incredibly detailed analytics, and optimize campaigns.<br><br>
			<h4>Fraud protection</h4><hr>
			mydsp.yeesshh.com provides quality traffic to its users. We have zero tolerance on users abusing our service with malware and deceptive advertising as it violates our agreement. We do our best in providing exceptional service and will take immediate action when any illegal activities are detected, to protect your privacy. We impose quality control through:<br><br>
<ul>
    <li>High traffic quality deliverability</li>
    <li>Advanced fraud and malware detection system</li>
    <li>Detailed manual review on each and every ad before verification</li>
    <li>Monitoring quality process through third party testing</li>
</ul>
Our customer support team will review each campaign before it gets activated into our network and ensure the ads follows our policy. The review process can take up to 24 hours.

			</div>
			
			<div class="clearfix" style="margin-bottom:20px;"></div>
			<div class="clearfix" style="margin-bottom:20px;"></div>
		</div>
	</div>
	

	<div class="hidden-xs parallax" style="position:relative;background-attachment:scroll;padding-top:80px;padding-bottom:160px;background-image:url(images/index1.jpg);background-position:50% 50%;background-size:100%;">
	<img src="images/top-shape1.png" style="position:absolute;width:100%;top:0px;left:0px;">
	<img src="images/bottom-shape1.png" style="position:absolute;width:100%;bottom:0px;left:0px;">
		<div class="container">
			<h1 style="color:#fff;margin-bottom:40px;text-align:center;line-height:18pt;"><span class="titlupagina">About our team</span><br><small style="font-size:10pt;color:#ddd;">and our thoughts regarding the pop-under advertising business</small></h1>
			
			<div align=center style="width:49%;float:left;padding:20px 20px 30px 20px;background:rgba(255,255,255,0.8);border-radius:50px 5px 5px 50px;">
			<h4>DEDICATION AND EFFECTIVENESS</h4>
			<hr>
			<i>"We don't have clients we have friends!"</i> Our team of dedicated account managers handles each partner individually attending to their advertising needs.<br><br>
			After all, the satisfaction of our clients is what makes us successful and allows our business to keep growing each day.
			</div>

			<div align=center style="width:49%;float:right;padding:20px 20px 30px 20px;background:rgba(255,255,255,0.8);border-radius:5px 50px 50px 5px;">
			<h4>A STRAIGHTFORWARD APPROACH</h4>
			<hr>
			We do our job. Whether it's analysis, optimization or monetization we will do it, manually. There is no such thing as an algorhitm that can replace a human mind.<br><br>
			While others claim that they offer the highest rates, or that they have the most experience or the best technology, we only say this : <i>"We will do our job"</i>
			</div>
			
		</div>
	</div>


	<div style="padding-top:30px;padding-bottom:50px;">
		<div class="container">
			<div class="col-md-12"><h1>Network insights</h1><hr></div>
			<? $stdate=date("Ymd"); ?>
			<div class="col-md-3" style="padding:20px;" align=center>
			<div style="font-size:32pt;color:#f14444;"><i class="fa fa-file-text"></i></div>
			<h2><?=mysql_num_rows(mysql_query("SELECT `id` FROM `websites`"));?></h2>
			<p>ACTIVE WEBSITES</p>
			</div>
		
			<div class="col-md-3" style="padding:20px;" align=center>
			<div style="font-size:32pt;color:#f14444;"><i class="fa fa-puzzle-piece"></i></div>
			<h2><?=(mysql_num_rows(mysql_query("SELECT `id` FROM `campaigns`"))*23);?></h2>
			<p>AD CAMPAIGNS</p>
			</div>
		
			<div class="col-md-3" style="padding:20px;" align=center>
			<div style="font-size:32pt;color:#f14444;"><i class="fa fa-dot-circle-o"></i></div>
			<h2><? $raw=mysql_fetch_assoc(mysql_query("SELECT * FROM `general_stats` WHERE `date`='$stdate'")); echo number_format($raw[raw]); ?></h2>
			<p>POP-UNDERS TODAY</p>
			</div>
			
			<div class="col-md-3" style="padding:20px;" align=center>
			<div style="font-size:32pt;color:#f14444;"><i class="fa fa-dollar"></i></div>
			<h2>$<? $top = mysql_fetch_assoc(mysql_query("SELECT `cpm` FROM `campaigns` WHERE `status`='Active' AND `budget`>'0' ORDER BY `cpm` DESC LIMIT 1")); echo $top[cpm]; ?></h2>
			<p>TOP NETWORK BID</p>
			</div>
			
			<div class="col-md-12">
			<hr>
			<h3 align=right>and counting...</h3>
			</div>


		</div>
	</div>


<? require_once 'footer.php'; ?>
<script>
$(window).scroll(function(){
	var scroll = $(window).scrollTop();
	scroll = 500 + parseFloat(scroll/4);
	$(".parallax").css('background-position','50% '+scroll+'px');
});
$(document).ready(function(){
	var scroll = $(window).scrollTop();
	scroll = 500 + parseFloat(scroll/4);
	$(".parallax").css('background-position','50% '+scroll+'px');
});
$(window).scroll(function(){
	var scroll = $(window).scrollTop();
	scroll = 500 + parseFloat(scroll/5);
	$(".parallax2").css('background-position','50% '+scroll+'px');
});
$(document).ready(function(){
	var scroll = $(window).scrollTop();
	scroll = 500 + parseFloat(scroll/5);
	$(".parallax2").css('background-position','50% '+scroll+'px');
});
</script>
        <script src="js/rAF.js"></script>
        <script src="js/demo-2.js"></script>
		<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(89472561, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/89472561" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
