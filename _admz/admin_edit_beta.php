<?php

error_reporting(E_ALL); ini_set('display_errors', TRUE); ini_set('display_startup_errors', TRUE);
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
//if($user!='tgves'){ die(); }

require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
// $p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` LEFT JOIN `users_profile` ON users.username = users_profile.username;"));
if($q[id]=='') { header('location: ../logout.php'); die(); }
//if($q[username]!='tgves' && $q[username]!='t.bogdan') { header('location: ../logout.php'); die(); }
if($q[usertype]!='admin') { header('location: ../logout.php'); die(); }
if($p[id]=='') { header('location: ../account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: ../logout.php'); die(); }

if($q[status]=='Banned') { header('location: ../logout.php'); die(); }
$stdate = date("Ymd");

$table = $_REQUEST['table'];
$wfield = $_REQUEST['wfield'];
$wvalue = $_REQUEST['wvalue'];

$select = mysql_fetch_assoc(mysql_query("SELECT users.*,users_profile.country FROM `".$table."`  LEFT JOIN `users_profile` ON users.username = users_profile.username  WHERE users.".$wfield."='".$wvalue."' "));
//echo "SELECT users.*,users_profile.country FROM `".$table."`  LEFT JOIN `users_profile` ON users.username = users_profile.username  WHERE users.".$wfield."='".$wvalue."' ";
//die();

 $query = "DESCRIBE `".$table."`";
 $a = mysql_query($query);


$construct .= '<div class="box box-default" style="border-top:3px solid #fff;"><div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;"><h3 class="box-title"><b><i class="fa fa-cog"></i> Edit</b></h3></div><div class="box-body" style="padding:20px;"><form method=post id="admin_edit" action="admin_post.php?table='.$table.'&wfield='.$wfield.'&wvalue='.$wvalue.'">';
	
	while($row=mysql_fetch_array($a)){

		$pre = '';
			if( $row[0]=='username' || $row[0]=='password'){
				$pre = 'txt_';
			}
			
		if(strlen($select[$row[0]])>'64' || $row[1]=='varchar(128)' || $row[1]=='varchar(256)' || $row[1]=='varchar(512)' || $row[1]=='text'){
			
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row[0].'</div>
			<div class="col-md-9"><textarea name="'.$pre.$row[0].'" class="form-control">'.$select[$row[0]].'</textarea></div>
			
			<div class="clearfix mb10"></div>
			</div>';
		} else {
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row[0].'</div>
			<div class="col-md-9"><input type="text" name="'.$pre.$row[0].'" value="'.$select[$row[0]].'" class="form-control"></div>
			<div class="clearfix mb10"></div>
			</div>';
		}
	}


	$countrtField = $select['country'] ? : 'us';
		$construct .= '
			<div class="row"><div class="col-md-3"> Country</div>
			<div class="col-md-9">
			'.countrieslist($countrtField ).'</div></div>
			';

$construct .= '<div class="row">
<div class="col-md-3"></div>
<div class="col-md-9"><button type="submit" name="dosub" class="btn btn-primary">Save</button></div>
<div class="clearfix mb10"></div>
</div>';
$construct.='</form></div></div>';
echo $construct;

function countrieslist($country){
	return '<select name="country" id="country" class="form-control">

				          <option value="af" '.(($country == "af")?  "selected " : "") .'> Afghanistan</option>
				        
				          <option value="ax" '.(($country == "ax")?  "selected " : "") .'> Aland Islands</option>
				        
				          <option value="al" '.(($country == "al")? "selected " : "") .'>Albania</option>
				        
				          <option value="dz" '.(($country == "dz")? "selected " : "") .'>Algeria</option>
				        
				          <option value="as" '.(($country == "as")? "selected " : "") .' >American Samoa</option>
				        
				          <option value="ad" '.(($country == "ad")? "selected " : "") .'>Andorra</option>
				        
				          <option value="ao" '.(($country == "ao")? "selected " : "") .'>Angola</option>
				        
				          <option value="ai" '.(($country == "ai")? "selected " : "") .'>Anguilla</option>
				        
				          <option value="ag" '.(($country == "ag")? "selected " : "") .'>Antigua and Barbuda</option>
				        
				          <option value="ar" '.(($country == "ar")? "selected " : "") .'>Argentina</option>
				        
				          <option value="am" '.(($country == "am")? "selected " : "") .'>Armenia</option>
				        
				          <option value="aw" '.(($country == "aw")? "selected " : "") .'>Aruba</option>
				        
				          <option value="au" '.(($country == "au")? "selected " : "") .'>Australia</option>
				        
				          <option value="at" '.(($country == "at")? "selected " : "") .'>Austria</option>
				        
				          <option value="az" '.(($country == "az")? "selected " : "") .'>Azerbaijan</option>
				        
				          <option value="bs" '.(($country == "bs")? "selected " : "") .'>Bahamas</option>
				        
				          <option value="bh" '.(($country == "bh")? "selected " : "") .'>Bahrain</option>
				        
				          <option value="bd" '.(($country == "bd")? "selected " : "") .'>Bangladesh</option>
				        
				          <option value="bb" '.(($country == "bb")? "selected " : "") .'>Barbados</option>
				        
				          <option value="by" '.(($country == "by")? "selected " : "") .'>Belarus</option>
				        
				          <option value="be" '.(($country == "be")? "selected " : "") .'>Belgium</option>
				        
	                     <option value="bz" '.(($country == "bz")? "selected " : "") .'>Belize</option>
				        
				          <option value="bj" '.(($country == "bj")? "selected " : "") .'>Benin</option>
				        
				          <option value="bm" '.(($country == "bm")? "selected " : "") .'>Bermuda</option>
				        
				          <option value="bt" '.(($country == "bt")? "selected " : "") .'>Bhutan</option>
				        
				          <option value="bo" '.(($country == "bo")? "selected " : "") .'>Bolivia</option>
				        
				          <option value="ba" '.(($country == "ba")? "selected " : "") .'>Bosnia and Herzegovina</option>
				        
				          <option value="bw" '.(($country == "bw")? "selected " : "") .'>Botswana</option>
				        
				          <option value="bv" '.(($country == "bv")? "selected " : "") .'>Bouvet Island</option>
				        
				          <option value="br" '.(($country == "br")? "selected " : "") .'>Brazil</option>
				        
				          <option value="io" '.(($country == "io")? "selected " : "") .'>British Indian Ocean Territory</option>
				        
				          <option value="bn" '.(($country == "bn")? "selected " : "") .'>Brunei Darussalam</option>
				        
				          <option value="bg" '.(($country == "bg")? "selected " : "") .'>Bulgaria</option>
				        
				          <option value="bf" '.(($country == "bf")? "selected " : "") .'>Burkina Faso</option>
				        
				          <option value="bi" '.(($country == "bi")? "selected " : "") .'>Burundi</option>
				        
				          <option value="kh" '.(($country == "kh")? "selected " : "") .'>Cambodia</option>
				        
				          <option value="cm" '.(($country == "cm")? "selected " : "") .'>Cameroon</option>
				        
				          <option value="ca" '.(($country == "ca")? "selected " : "") .'>Canada</option>
				        



				          <option value="cv" '.(($country == "cv")? "selected " : "") .'>Cape Verde</option>
				        
				          <option value="ky"  '.(($country == "kyf")? "selected " : "") .'>Cayman Islands</option>
				        
				          <option value="cf" '.(($country == "cf")? "selected " : "") .'>Central African Republic</option>
				        
				          <option value="td" '.(($country == "td")? "selected " : "") .'>Chad</option>
				        
				          <option value="cl" '.(($country == "cl")? "selected " : "") .'>Chile</option>
				        
				          <option value="cn" '.(($country == "cn")? "selected " : "") .'>China</option>
				        
				          <option value="cx" '.(($country == "cx")? "selected " : "") .'>Christmas Island</option>



				      
				          <option value="cc" '.(($country == "cc")? "selected " : "") .'>Cocos (Keeling) Islands</option>
				        
				          <option value="co" '.(($country == "co")? "selected " : "") .'>Colombia</option>
				        
				          <option value="km" '.(($country == "km")? "selected " : "") .'>Comoros</option>
				        
				          <option value="ck" '.(($country == "ck")? "selected " : "") .'>Cook Islands</option>
				        
				          <option value="cr" '.(($country == "cr")? "selected " : "") .' >Costa Rica</option>
				        
				          <option value="ci" '.(($country == "ci")? "selected " : "") .' >Cote D Ivoire</option>
				        
				          <option value="hr" '.(($country == "hr")? "selected " : "") .' >Croatia</option>
				        
				          <option value="cw" '.(($country == "cw")? "selected " : "") .'>Curacao</option>
				        
				          <option value="cy" '.(($country == "cy")? "selected " : "") .'>Cyprus</option>
				        
				          <option value="cz" '.(($country == "cz")? "selected " : "") .'>Czech Republic</option>
				        
				          <option value="dk" '.(($country == "dk")? "selected " : "") .'>Denmark</option>
				        
				          <option value="dj" '.(($country == "dj")? "selected " : "") .'>Djibouti</option>
				        
				          <option value="dm"  '.(($country == "dm")? "selected " : "") .'>Dominica</option>
				        
		                  <option value="do" '.(($country == "do")? "selected " : "") .'>Dominican Republic</option>
				        




				          <option value="tp" '.(($country == "tp")? "selected " : "") .'>East Timor</option>
				        
				          <option value="ec" '.(($country == "ec")? "selected " : "") .'>Ecuador</option>
				        
				          <option value="eg" '.(($country == "eg")? "selected " : "") .'>Egypt</option>


				        
				          <option value="sv" '.(($country == "sv")? "selected " : "") .'>El Salvador</option>
				        
				          <option value="gq" '.(($country == "gq")? "selected " : "") .'>Equatorial Guinea</option>
				   
				          <option value="er" '.(($country == "er")? "selected " : "") .'>Eritrea</option>
				        
				          <option value="ee" '.(($country == "ee")? "selected " : "") .'>Estonia</option>




				        
				          <option value="et" '.(($country == "et")? "selected " : "") .'>Ethiopia</option>
				        
				          <option value="fk" '.(($country == "fk")? "selected " : "") .'>Falkland Islands (Malvinas)</option>
				        
				          <option value="fo" '.(($country == "fo")? "selected " : "") .'>Faroe Islands</option>
				        
				          <option value="fj" '.(($country == "fj")? "selected " : "") .'>Fiji</option>
				        
				          <option value="fi" '.(($country == "fi")? "selected " : "") .'>Finland</option>
				        
				          <option value="fr" '.(($country == "fr")? "selected " : "") .'>France</option>
				        
				          <option value="fx" '.(($country == "fx")? "selected " : "") .'>France, Metropolitan</option>
				        
				          <option value="gf" '.(($country == "gf")? "selected " : "") .'>French Guiana</option>
				        
				          <option value="pf" '.(($country == "pf")? "selected " : "") .'>French Polynesia</option>




				        
				          <option value="tf" '.(($country == "tf")? "selected " : "") .'>French Southern Territories</option>
				        
				          <option value="ga" '.(($country == "ga")? "selected " : "") .'>Gabon</option>
				        
				          <option value="gm" '.(($country == "af")? "selected " : "") .'>Gambia</option>
				        
				          <option value="ge" '.(($country == "ge")? "selected " : "") .'>Georgia</option>
				        
				          <option value="de" '.(($country == "de")? "selected " : "") .'>Germany</option>
				        
				          <option value="gh" '.(($country == "gh")? "selected " : "") .'>Ghana</option>
				        
				          <option value="gi" '.(($country == "gi")? "selected " : "") .'>Gibraltar</option>
				        
				          <option value="gr" '.(($country == "gr")? "selected " : "") .'>Greece</option>
				        
				          <option value="gl" '.(($country == "gl")? "selected " : "") .'>Greenland</option>
				        
				          <option value="gd" '.(($country == "gd")? "selected " : "") .'>Grenada</option>
				        
				          <option value="gp" '.(($country == "gp")? "selected " : "") .'>Guadeloupe</option>
				        
				          <option value="gu" '.(($country == "gu")? "selected " : "") .'>Guam</option>
				        
				          <option value="gt"'.(($country == "gt")? "selected " : "") .'>Guatemala</option>
				        
				          <option value="gg"'.(($country == "gg")? "selected " : "") .'>Guernsey</option>
				        
				          <option value="gn"'.(($country == "gn")? "selected " : "") .'>Guinea</option>
				        
				          <option value="gw"'.(($country == "gw")? "selected " : "") .'>Guinea-Bissau</option>
				        
				          <option value="gy"'.(($country == "gy")? "selected " : "") .'>Guyana</option>
				        
				          <option value="ht"'.(($country == "ht")? "selected " : "") .'>Haiti</option>
				        
				          <option value="hm"'.(($country == "hm")? "selected " : "") .'>Heard Island and McDonald Islands</option>
				        
				          <option value="va"'.(($country == "va")? "selected " : "") .'>Holy See (Vatican City State)</option>
				        
				          <option value="hn"'.(($country == "hn")? "selected " : "") .'>Honduras</option>
				        
				          <option value="hk"'.(($country == "hk")? "selected " : "") .'>Hong Kong</option>
				        
				          <option value="hu"'.(($country == "hu")? "selected " : "") .'>Hungary</option>
				        
				          <option value="is"'.(($country == "is")? "selected " : "") .'>Iceland</option>
				        
				          <option value="in"'.(($country == "in")? "selected " : "") .'>India</option>
				        
				          <option value="id"'.(($country == "id")? "selected " : "") .'>Indonesia</option>
				        
				          <option value="iq"'.(($country == "iq")? "selected " : "") .'>Iraq</option>
				        
				          <option value="ie"'.(($country == "ie")? "selected " : "") .'>Ireland</option>
				        
				          <option value="im"'.(($country == "im")? "selected " : "") .'>Isle of Man</option>
				        
				          <option value="il"'.(($country == "il")? "selected " : "") .'>Israel</option>
				        
				          <option value="it"'.(($country == "it")? "selected " : "") .'>Italy</option>
				        
				          <option value="jm"'.(($country == "jm")? "selected " : "") .'>Jamaica</option>
				        
				          <option value="jp"'.(($country == "jp")? "selected " : "") .'>Japan</option>
				        
				          <option value="je"'.(($country == "je")? "selected " : "") .'>Jersey</option>
				        
				          <option value="jo"'.(($country == "jo")? "selected " : "") .'>Jordan</option>
				        
				          <option value="kz"'.(($country == "kz")? "selected " : "") .'>Kazakstan</option>
				        
				          <option value="ke"'.(($country == "ke")? "selected " : "") .'>Kenya</option>
				        
				          <option value="ki"'.(($country == "ki")? "selected " : "") .'>Kiribati</option>
				        
				          <option value="kr"'.(($country == "kr")? "selected " : "") .'>Korea, Republic of</option>
				        
				          <option value="xk"'.(($country == "xk")? "selected " : "") .'>Kosovo</option>
				        
				          <option value="kw"'.(($country == "kw")? "selected " : "") .'>Kuwait</option>
				        
				          <option value="kg"'.(($country == "kg")? "selected " : "") .'>Kyrgyzstan</option>
				        
				          <option value="la"'.(($country == "la")? "selected " : "") .'>Lao Peoples Democratic Republic</option>
				        
				          <option value="lo"'.(($country == "lo")? "selected " : "") .'>Laos</option>
				        
				          <option value="lv"'.(($country == "lv")? "selected " : "") .'>Latvia</option>
				        
				          <option value="lb"'.(($country == "lb")? "selected " : "") .'>Lebanon</option>
				        
				          <option value="ls"'.(($country == "ls")? "selected " : "") .'>Lesotho</option>
				        
				          <option value="ly"'.(($country == "ly")? "selected " : "") .'>Libya</option>
				        
				          <option value="li"'.(($country == "li")? "selected " : "") .'>Liechtenstein</option>
				        
				          <option value="lt" '.(($country == "lt")? "selected " : "") .'>Lithuania</option>
				        
				          <option value="lu"'.(($country == "lu")? "selected " : "") .'>Luxembourg</option>
				        
				          <option value="mo"'.(($country == "mo")? "selected " : "") .'>Macau</option>
				        
				          <option value="mk"'.(($country == "mk")? "selected " : "") .'>Macedonia</option>
				        
				          <option value="mg"'.(($country == "mg")? "selected " : "") .'>Madagascar</option>
				        
				          <option value="mw"'.(($country == "mw")? "selected " : "") .'>Malawi</option>
				        
				          <option value="my"'.(($country == "my")? "selected " : "") .'>Malaysia</option>
				        
				          <option value="mv"'.(($country == "mv")? "selected " : "") .'>Maldives</option>
				        
				          <option value="ml"'.(($country == "ml")? "selected " : "") .'>Mali</option>
				        
				          <option value="mt"'.(($country == "mt")? "selected " : "") .'>Malta</option>
				        
				          <option value="mh"'.(($country == "mh")? "selected " : "") .'>Marshall Islands</option>
				        
				          <option value="mq"'.(($country == "mq")? "selected " : "") .'>Martinique</option>
				        
				          <option value="mr"'.(($country == "mr")? "selected " : "") .'>Mauritania</option>
				        
				          <option value="mu"'.(($country == "mu")? "selected " : "") .'>Mauritius</option>
				        
				          <option value="yt"'.(($country == "yt")? "selected " : "") .'>Mayotte</option>
				        
				          <option value="mx"'.(($country == "mx")? "selected " : "") .'>Mexico</option>
				        
				          <option value="fm"'.(($country == "fm")? "selected " : "") .'>Micronesia, Federated States of</option>
				        
				          <option value="md"'.(($country == "md")? "selected " : "") .'>Moldova, Republic of</option>
				        
				          <option value="mc"'.(($country == "mc")? "selected " : "") .'>Monaco</option>
				        
				          <option value="mn"'.(($country == "mn")? "selected " : "") .'>Mongolia</option>
				        
				          <option value="me"'.(($country == "me")? "selected " : "") .'>Montenegro</option>
				        
				          <option value="ms"'.(($country == "ms")? "selected " : "") .'>Montserrat</option>
				        
				          <option value="ma"'.(($country == "ma")? "selected " : "") .'>Morocco</option>
				        
				          <option value="mz"'.(($country == "mz")? "selected " : "") .'>Mozambique</option>
				        
				          <option value="mm"'.(($country == "mm")? "selected " : "") .'>Myanmar (Burma)</option>
				        
				          <option value="na"'.(($country == "na")? "selected " : "") .'>Namibia</option>
				        
				          <option value="nr"'.(($country == "nr")? "selected " : "") .'>Nauru</option>
				        
				          <option value="np"'.(($country == "np")? "selected " : "") .'>Nepal</option>
				        
				          <option value="nl"'.(($country == "nl")? "selected " : "") .'>Netherlands</option>
				        
				          <option value="an"'.(($country == "an")? "selected " : "") .'>Netherlands Antilles</option>
				        
				          <option value="nc"'.(($country == "nc")? "selected " : "") .'>New Caledonia</option>
				        
				          <option value="nz"'.(($country == "nz")? "selected " : "") .'>New Zealand</option>
				        
				          <option value="ni"'.(($country == "ni")? "selected " : "") .'>Nicaragua</option>
				        
				          <option value="ne"'.(($country == "ne")? "selected " : "") .'>Niger</option>
				        
				          <option value="ng"'.(($country == "ng")? "selected " : "") .'>Nigeria</option>
				        
				          <option value="nu"'.(($country == "nu")? "selected " : "") .'>Niue</option>
				        
				          <option value="nf"'.(($country == "nf")? "selected " : "") .'>Norfolk Island</option>
				        
				          <option value="mp"'.(($country == "mp")? "selected " : "") .'>Northern Mariana Islands</option>
				        
				          <option value="no"'.(($country == "no")? "selected " : "") .'>Norway</option>
				        
				          <option value="om"'.(($country == "om")? "selected " : "") .'>Oman</option>
				        
				          <option value="ap"'.(($country == "ap")? "selected " : "") .'>Other Asia/Pacific</option>
				        
				          <option value="eu"'.(($country == "eu")? "selected " : "") .'>Other Europe</option>
				        
				          <option value="pk"'.(($country == "pk")? "selected " : "") .'>Pakistan</option>
				        
				          <option value="pw"'.(($country == "pw")? "selected " : "") .'>Palau</option>
				        
				          <option value="ps"'.(($country == "ps")? "selected " : "") .'>Palestinian Territory</option>
				        
				          <option value="pa"'.(($country == "pa")? "selected " : "") .'>Panama</option>
				        
				          <option value="pg"'.(($country == "pg")? "selected " : "") .'>Papua New Guinea</option>
				        
				          <option value="py"'.(($country == "py")? "selected " : "") .'>Paraguay</option>
				        
				          <option value="pe"'.(($country == "pe")? "selected " : "") .'>Peru</option>
				        
				          <option value="ph"'.(($country == "ph")? "selected " : "") .'>Philippines</option>
				        
				          <option value="pn"'.(($country == "pn")? "selected " : "") .'>Pitcairn Islands</option>
				        
				          <option value="pl"'.(($country == "pl")? "selected " : "") .'>Poland</option>
				        
				          <option value="pt"'.(($country == "pt")? "selected " : "") .'>Portugal</option>
				        
				          <option value="pr"'.(($country == "pr")? "selected " : "") .'>Puerto Rico</option>
				        
				          <option value="qa"'.(($country == "qa")? "selected " : "") .'>Qatar</option>
				        
				          <option value="re"'.(($country == "re")? "selected " : "") .'>Reunion</option>
				        
				          <option value="ro"'.(($country == "ro")? "selected " : "") .'>Romania</option>
				        
				          <option value="ru"'.(($country == "ru")? "selected " : "") .'>Russian Federation</option>
				        
				          <option value="rw"'.(($country == "rw")? "selected " : "") .'>Rwanda</option>
				        
				          <option value="sh"'.(($country == "sh")? "selected " : "") .'>Saint Helena</option>
				        
				          <option value="kn"'.(($country == "kn")? "selected " : "") .'>Saint Kitts and Nevis</option>
				        
				          <option value="lc" '.(($country == "lc")? "selected " : "") .'>Saint Lucilc/option>
				        
				          <option value="pm"'.(($country == "pm")? "selected " : "") .'>Saint Pierre and Miquelon</option>
				        
				          <option value="vc"'.(($country == "vc")? "selected " : "") .'>Saint Vincent and the Grenadines</option>
				        
				          <option value="ws"'.(($country == "ws")? "selected " : "") .'>Samoa</option>
				        
				          <option value="sm"'.(($country == "sm")? "selected " : "") .'>San Marino</option>
				        
				          <option value="st"'.(($country == "st")? "selected " : "") .'>Sao Tome and Principe</option>
				        
				          <option value="sa"'.(($country == "sa")? "selected " : "") .'>Saudi Arabia</option>
				        
				          <option value="sn"'.(($country == "sn")? "selected " : "") .'>Senegal</option>
				        
				          <option value="rs"'.(($country == "rs")? "selected " : "") .'>Serbia</option>
				        
				          <option value="sc"'.(($country == "sc")? "selected " : "") .'>Seychelles</option>
				        
				          <option value="sl" '.(($country == "sl")? "selected " : "") .' >Sierra Leone</option>
				        
				          <option value="sg" '.(($country == "sg")? "selected " : "") .'>Singapore</option>
				        
				          <option value="sk" '.(($country == "sk")? "selected " : "") .'>Slovakia</option>
				        
				          <option value="si" '.(($country == "si")? "selected " : "") .'>Slovenia</option>
				        
				          <option value="sb" '.(($country == "sb")? "selected " : "") .'>Solomon Islands</option>
				       
				          <option value="so" '.(($country == "so")? "selected " : "") .'>Somalia</option>
				        
				          <option value="za" '.(($country == "za")? "selected " : "") .'>South Africa</option>
				        
				          <option value="gs" '.(($country == "gs")? "selected " : "") .'>South Georgia and the South Sandwich Islands</option>
				        
				          <option value="es" '.(($country == "es")? "selected " : "") .'>Spain</option>
				        
				          <option value="lk" '.(($country == "lk")? "selected " : "") .'>Sri Lanka</option>
				        
				          <option value="sr" '.(($country == "sr")? "selected " : "") .'>Suriname</option>
				        
				          <option value="sj" '.(($country == "sj")? "selected " : "") .'>Svalbard and Jan Mayen</option>
				        
				          <option value="sz" '.(($country == "sz")? "selected " : "") .'>Swaziland</option>
				        
				          <option value="se" '.(($country == "se")? "selected " : "") .'>Sweden</option>
				        
				          <option value="ch" '.(($country == "ch")? "selected " : "") .'>Switzerland</option>
				        
				          <option value="tw" '.(($country == "tw")? "selected " : "") .'>Taiwan</option>
				        
				          <option value="tj" '.(($country == "tj")? "selected " : "") .'>Tajikistan</option>
				        
				          <option value="tz" '.(($country == "tz")? "selected " : "") .'>Tanzania, United Republic of</option>
				        
				          <option value="th" '.(($country == "th")? "selected " : "") .'>Thailand</option>
				        
				          <option value="tl" '.(($country == "tl")? "selected " : "") .'>Timor-Leste</option>
				        
				          <option value="tg" '.(($country == "tg")? "selected " : "") .'>Togo</option>
				        
				          <option value="tk" '.(($country == "tk")? "selected " : "") .'>Tokelau</option>
				        
				          <option value="to" '.(($country == "to")? "selected " : "") .'>Tonga</option>
				        
				          <option value="tt" '.(($country == "tt")? "selected " : "") .'>Trinidad and Tobago</option>
				        
				          <option value="tn" '.(($country == "tn")? "selected " : "") .'>Tunisia</option>
				        
				          <option value="tr" '.(($country == "tr")? "selected " : "") .'>Turkey</option>
				        
				          <option value="tm" '.(($country == "tm")? "selected " : "") .'>Turkmenistan</option>
				        
				          <option value="tc" '.(($country == "tc")? "selected " : "") .'>Turks and Caicos Islands</option>
				        
				          <option value="tv" '.(($country == "tv")? "selected " : "") .'>Tuvalu</option>
				        
				          <option value="ug" '.(($country == "ug")? "selected " : "") .'>Uganda</option>
				        
				          <option value="ua" '.(($country == "ua")? "selected " : "") .'>Ukraine</option>
				        
				          <option value="ae" '.(($country == "ae")? "selected " : "") .'>United Arab Emirates</option>
				        
				          <option value="gb" '.(($country == "gb")? "selected " : "") .'>United Kingdom</option>
				        
				          <option value="us" '.(($country == "us")? "selected " : "") .'>United States</option>
				        
				          <option value="uy" '.(($country == "uy")? "selected " : "") .'>Uruguay</option>
				        
				          <option value="uz" '.(($country == "uz")? "selected " : "") .'>Uzbekistan</option>
				        
				          <option value="vu" '.(($country == "vu")? "selected " : "") .'>Vanuatu</option>
				        
				          <option value="ve" '.(($country == "ve")? "selected " : "") .'>Venezuela</option>
				        
				          <option value="vn" '.(($country == "vn")? "selected " : "") .'>Vietnam</option>
				        
				          <option value="vg" '.(($country == "vg")? "selected " : "") .'>Virgin Islands, British</option>
				        
				          <option value="vi" '.(($country == "vi")? "selected " : "") .'>Virgin Islands, U.S.</option>
				        
				          <option value="wf" '.(($country == "wf")? "selected " : "") .'>Wallis and Futuna</option>
				        
				          <option value="eh" '.(($country == "eh")? "selected " : "") .'>Western Sahara</option>
				        
				          <option value="ye"  '.(($country == "ye")? "selected " : "") .'>Yemen</option>
				        
				          <option value="zm"  '.(($country == "zm")? "selected " : "") .'>Zambia</option>
				        
				        </select>';
}
?>
<script type="text/javascript">
    var frm = $('#admin_edit');
    frm.submit(function (ev) {
        $.ajax({
            type: frm.attr('method'),
            url: frm.attr('action'),
            data: frm.serialize(),
            success: function (data) {
            }
        });
		$('.bs-modal').modal('hide');
        ev.preventDefault();
    });
</script>