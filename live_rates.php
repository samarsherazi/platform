<? 
	// CHECK IF USER IS LOGGED IN OR NOT
	if(!isset($_COOKIE['PuTlogged'])) {
	    header ("Location: login.php");
	}else{
		header ("Location: account.php");
	}
$page_title = 'Live rates';
$page_description = 'Rates divided per country based on active campaigns that have sufficient funds to be shown.';
require_once 'header.php'; 
?>
<style>
.dollar:before { content:"$"; }
.dollar:after { content:"USD"; }
</style>



	<div style="position:relative;color:#FFFFFF;background:#3E2829 url('images/hexagon.png');padding-left:0px; padding-right:0px; padding-top:10px; padding-bottom:80px; background-image:url('images/hexagon.png');padding-top:70px;">
	<div class="container">
	<h1 itemprop="name" class="titlupagina">Live rates</h1>
	<p itemprop="description">Rates divided per country based on active campaigns that have sufficient funds to be shown.</p>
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

<table id=rates class="table table-bordered table-hover">
<thead>
<tr>
<th>Country</th>
<th>Top bid</th>
</tr>
</thead>
<tbody>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AF%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Afghanistan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AX%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Aland Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AL%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Albania</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%DZ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Algeria</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AS%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>American Samoa</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AD%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Andorra</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Angola</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AI%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Anguilla</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AQ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Antarctica</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Antigua and Barbuda</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Argentina</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Armenia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AW%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Aruba</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AP%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Asia/Pacific Region</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AU%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Australia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AT%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Austria</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AZ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Azerbaijan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BS%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Bahamas</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BH%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Bahrain</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BD%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Bangladesh</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BB%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Barbados</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BY%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Belarus</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Belgium</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BZ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Belize</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BJ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Benin</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Bermuda</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BT%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Bhutan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Bolivia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Bosnia and Herzegovina</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BW%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Botswana</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BV%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Bouvet Island</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Brazil</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%IO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>British Indian Ocean Territory</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Brunei Darussalam</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Bulgaria</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BF%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Burkina Faso</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BI%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Burundi</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KH%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Cambodia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Cameroon</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Canada</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CV%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Cape Verde</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KY%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Cayman Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CF%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Central African Republic</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TD%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Chad</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CL%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Chile</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>China</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CX%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Christmas Island</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CC%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Cocos (Keeling) Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Colombia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Comoros</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Congo</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CD%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Congo, The Democratic Republic of the</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CK%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Cook Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Costa Rica</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CI%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Cote DIvoire</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%HR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Croatia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CU%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Cuba</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CY%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Cyprus</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CZ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Czech Republic</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%DK%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Denmark</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%DJ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Djibouti</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%DM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Dominica</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%DO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Dominican Republic</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%EC%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Ecuador</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%EG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Egypt</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SV%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>El Salvador</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GQ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Equatorial Guinea</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%ER%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Eritrea</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%EE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Estonia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%ET%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Ethiopia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%FK%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Falkland Islands (Malvinas)</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%FO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Faroe Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%FJ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Fiji</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%FI%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Finland</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%FR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>France</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GF%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>French Guiana</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PF%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>French Polynesia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TF%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>French Southern Territories</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Gabon</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Gambia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Georgia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%DE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Germany</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GH%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Ghana</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GI%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Gibraltar</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Greece</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GL%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Greenland</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GD%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Grenada</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GP%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Guadeloupe</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GU%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Guam</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GT%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Guatemala</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Guernsey</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Guinea</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GW%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Guinea-Bissau</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GY%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Guyana</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%HT%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Haiti</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%HM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Heard Island and McDonald Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%VA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Holy See (Vatican City State)</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%HN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Honduras</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%HK%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Hong Kong</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%HU%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Hungary</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%IS%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Iceland</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%IN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>India</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%ID%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Indonesia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%IR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Iran, Islamic Republic of</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%IQ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Iraq</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%IE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Ireland</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%IM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Isle of Man</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%IL%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Israel</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%IT%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Italy</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%JM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Jamaica</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%JP%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Japan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%JE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Jersey</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%JO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Jordan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KZ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Kazakhstan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Kenya</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KI%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Kiribati</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KP%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Korea, Democratic People`s Republic of</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Korea, Republic of</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%XK%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Kosovo</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KW%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Kuwait</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Kyrgyzstan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Lao People`s Democratic Republic</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LV%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Latvia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LB%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Lebanon</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LS%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Lesotho</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Liberia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LY%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Libyan Arab Jamahiriya</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LI%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Liechtenstein</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LT%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Lithuania</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LU%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Luxembourg</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Macau</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MK%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Macedonia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Madagascar</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MW%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Malawi</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MY%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Malaysia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MV%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Maldives</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%ML%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Mali</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MT%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Malta</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MH%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Marshall Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MQ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Martinique</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Mauritania</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MU%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Mauritius</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%YT%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Mayotte</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MX%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Mexico</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%FM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Micronesia, Federated States of</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MD%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Moldova, Republic of</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MC%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Monaco</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Mongolia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%ME%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Montenegro</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MS%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Montserrat</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Morocco</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MZ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Mozambique</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Myanmar</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Namibia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Nauru</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NP%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Nepal</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NL%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Netherlands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Netherlands Antilles</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NC%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>New Caledonia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NZ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>New Zealand</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NI%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Nicaragua</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Niger</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Nigeria</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NU%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Niue</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NF%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Norfolk Island</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MP%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Northern Mariana Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%NO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Norway</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%OM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Oman</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PK%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Pakistan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PW%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Palau</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PS%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Palestinian Territory, Occupied</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Panama</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Papua New Guinea</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PY%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Paraguay</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Peru</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PH%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Philippines</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Pitcairn Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PL%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Poland</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PT%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Portugal</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Puerto Rico</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%QA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Qatar</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%RE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Reunion</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%RO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Romania</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%RU%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Russian Federation</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%RW%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Rwanda</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%BL%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Saint Barthelemy</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SH%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Saint Helena</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%KN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Saint Kitts and Nevis</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LC%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Saint Lucia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%MF%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Saint Martin</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%PM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Saint Pierre and Miquelon</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%VC%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Saint Vincent and the Grenadines</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%WS%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Samoa</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>San Marino</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%ST%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Sao Tome and Principe</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%A2%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Satellite Provider</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Saudi Arabia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Senegal</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%RS%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Serbia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SC%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Seychelles</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SL%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Sierra Leone</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Singapore</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SK%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Slovakia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SI%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Slovenia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SB%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Solomon Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Somalia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%ZA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>South Africa</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GS%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>South Georgia and the South Sandwich Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%ES%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Spain</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%LK%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Sri Lanka</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SD%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Sudan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Suriname</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SJ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Svalbard and Jan Mayen</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SZ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Swaziland</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Sweden</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%CH%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Switzerland</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%SY%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Syrian Arab Republic</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TW%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Taiwan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TJ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Tajikistan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TZ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Tanzania, United Republic of</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TH%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Thailand</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TL%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Timor-Leste</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Togo</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TK%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Tokelau</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TO%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Tonga</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TT%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Trinidad and Tobago</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Tunisia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TR%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Turkey</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Turkmenistan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TC%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Turks and Caicos Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%TV%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Tuvalu</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%UG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Uganda</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%UA%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Ukraine</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%AE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>United Arab Emirates</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%GB%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>United Kingdom</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%US%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>United States</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%UM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>United States Minor Outlying Islands</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%UY%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Uruguay</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%UZ%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Uzbekistan</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%VU%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Vanuatu</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%VE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Venezuela</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%VN%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Vietnam</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%VG%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Virgin Islands, British</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%VI%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Virgin Islands, U.S.</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%WF%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Wallis and Futuna</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%EH%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Western Sahara</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%YE%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Yemen</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%ZM%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Zambia</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
<? $a = mysql_query("SELECT * FROM `campaigns` WHERE `budget`>(`cpm`/'1000') AND `allowed`='' AND (`country` LIKE '%ZW%' OR `country`='all') ORDER BY `cpm` DESC LIMIT 3");
echo '<tr><td>Zimbabwe</td><td class="dollar">'.number_format(mysql_result($a,0,"cpm"),2).'</td></tr>'; ?>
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
	          "aaSorting": [[1,"desc"]]
	        });
	
	});
	</script>
