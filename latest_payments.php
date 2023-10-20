<? 
$page_title = 'Latest payments';
$page_description = 'The latest 50 withdraws made by our members.';
require_once 'header.php'; 
?>
<style>
.dollar:before { content:"$"; }
.dollar:after { content:"USD"; }
</style>



	<div style="position:relative;color:#FFFFFF;background:#3E2829 url('images/hexagon.png');padding-left:0px; padding-right:0px; padding-top:10px; padding-bottom:80px; background-image:url('images/hexagon.png');padding-top:70px;">
	<div class="container">
	<h1 itemprop="name" class="titlupagina">Latest payments</h1>
	<p itemprop="description">The latest 50 withdraws made by our members.</p>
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
			<div class="col-md-12">
			<br><br>
			</div>

				<div>
				<div class="table-responsive col-md-12">

<table id=rates class="table table-hover">
<thead>
<tr>
<th>ID</th>
<th>Username</th>
<th>Method</th>
<th>Account</th>
<th>Amount</th>
<th>Tax</th>
<th>Date</th>
<th>Status</th>
</tr>
</thead>
<tbody>

<?
$a = mysql_query("SELECT * FROM `transactions` WHERE `type`='Withdraw' AND `status`='Completed' ORDER BY `id` DESC LIMIT 50");
while($row=mysql_fetch_array($a)){
$paypal='';
$p1='';
$p2='';
$paypal = explode("@",$row[paypal]);
$p1 = substr($paypal[0],0,4).'<font color="#f14444">XXXX</font>';
$p2 = '<font color="#f14444">XXXX</font>'.substr($paypal[1],-4,4);
$p3 = substr($row[username],0,4).'<font color="#f14444">XXXX</font>';

$paypal = $p1.'@'.$p2;
	echo '
	<tr>
		<td>'.$row[id].'</td>
		<td>'.$p3.'</td>
		<td><img src="images/PayPal.png"></td>
		<td>'.$paypal.'</td>
		<td>$'.number_format($row[amount],2).' USD</td>
		<td>$0.00 USD</td>
		<td>'.date("d-M-Y",$row[date]).'</td>
		<td><span class="label label-success">Completed</span></td>
	</tr>
	';
}
?>

</tbody>
</table>


				
				</div>
				</div>


				<div class="clearfix" style="margin-bottom:50px;"></div>

		</div>
	</div>










<? require_once 'footer.php'; ?>

    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>	
	<link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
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
	<script>
	$(document).ready(function(){
	        $('#rates').dataTable({
	          "bPaginate": false,
	          "bLengthChange": false,
	          "bFilter": true,
	          "bSort": true,
	          "bInfo": true,
	          "bAutoWidth": false,
	          "aaSorting": [[0,"desc"]]
	        });
	
	});
	</script>
