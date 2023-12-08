<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
//if($user!='tgves'){ die(); }

require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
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

if($table == 'users'){
	$select = mysql_fetch_assoc(mysql_query("SELECT `users`.*, `users_profile`.`f_name`, `users_profile`.`l_name`, `users_profile`.`address`, `users_profile`.`city`, `users_profile`.`state`, `users_profile`.`country`, `users_profile`.`phone`, `users_profile`.`zip`, `users_profile`.`im_type`,  `users_profile`.`im_id` FROM `users`,`users_profile` where `users`.`username`=`users_profile`.`username` and `users`.`".$wfield."`='".$wvalue."'"));

$query1 = "DESCRIBE `users`";
$query2 = "DESCRIBE `users_profile`";
$a1 = mysql_query($query1);
$a2 = mysql_query($query2);
    if($select['myDSP'] == 1){$checked =  'checked';} else {$checked = '';}
    if($select['couponCategory'] == 1){$checkedCoupon =  'checked';} else {$checkedCoupon = '';}

    $construct = '<div class="box box-default" style="border-top:3px solid #fff;"><div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;"><h3 class="box-title"><b><i class="fa fa-cog"></i> Edit</b></h3></div><div class="box-body" style="padding:20px;"><form method=post id="admin_edit" action="admin_post.php?table='.$table.'&wfield='.$wfield.'&wvalue='.$wvalue.'">';
    $construct .= '<div class="row" style="display: flex; align-items: center; margin-bottom: 15px">
        <div class="col-md-3 text-bold">VIP ACCESS </div>
            <div class="col-md-4">
                <label class="switch">
                    <input type="checkbox" id="vipAccess" '.$checked.' >
                    <span class="slider round"></span>
                </label>
            </div>
            <div class="col-md-5">
                <div id="loading" class="loading" style="display:none;"><img src="images/loading2.gif"></div>
                <div id="confirmation" class="confirmation" style="display:none;">VIP Access Granted!</div>
                <div id="revoked" class="confirmation" style="display:none;">VIP Access Revoked!</div>
            </div>
            <div class="clearfix"></div>
            
        </div>';
    $construct .= '<div class="row" style="display: flex; align-items: center; margin-bottom: 15px">
        <div class="col-md-3 text-bold">Coupon Category</div>
            <div class="col-md-4">
                <label class="switch">
                    <input type="checkbox" id="couponCategory" '.$checkedCoupon.' >
                    <span class="slider round"></span>
                </label>
            </div>
            <div class="col-md-5">
                <div id="loadingCoupon" class="loading" style="display:none;"><img src="images/loading2.gif"></div>
                <div id="confirmationCoupon" class="confirmation" style="display:none;">Coupon Category Enabled!</div>
                <div id="revokedCoupon" class="confirmation" style="display:none;">Couponn Category Disabled!</div>
            </div>
            <div class="clearfix"></div>
        </div>';
while($row1=mysql_fetch_array($a1)){
			if($row1[0] == 'username' || $row1[0] == 'email'){
				$readonly = 'readonly';
			}else{
				$readonly = '';
			}
		if(strlen($select[$row1[0]])>'64' || $row1[1]=='varchar(128)' || $row1[1]=='varchar(256)' || $row1[1]=='varchar(512)' || $row1[1]=='text'){
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row1[0].'</div>
			<div class="col-md-9"><textarea name="'.$row1[0].'" '.$readonly.' class="form-control">'.$select[$row1[0]].'</textarea></div>
			<div class="clearfix mb10"></div>
			</div>';
		} 
		else if( $row1[0] == 'status'){
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row1[0].'</div>
			<div class="col-md-9">
				<select name="'.$row1[0].'"  id="messenger" class="form-control">
	                <option  '.($select[$row1[0]] =='C.E.O'?'selected':'').' value="C.E.O" >C.E.O</option>
	                <option  '.($select[$row1[0]] =='Active'?'selected':'').' value="Active" >Active</option>
	                <option  '.($select[$row1[0]] =='Unverified'?'selected':'').' value="Unverified" >Unverified</option>
	                <option  '.($select[$row1[0]] =='Banned'?'selected':'').' value="Banned" >Banned</option> 
	                <option  '.($select[$row1[0]] =='Deleted'?'selected':'').' value="Deleted" >Deleted</option>           
	            </select></div>
			<div class="clearfix mb10"></div>
			</div>';	


		}else if( $row1[0] == 'usertype'){
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row1[0].'</div>
			<div class="col-md-9">
				<select name="'.$row1[0].'"  id="" class="form-control">
	                <option  '.($select[$row1[0]] =='admin'?'selected':'').' value="admin" >Admin</option>
	                <option  '.($select[$row1[0]] =='advertiser'?'selected':'').' value="advertiser" >Advertiser</option>
	                <option  '.($select[$row1[0]] =='account_manager'?'selected':'').' value="account_manager" >Account Manager</option>
	            </select>
	            </div>
			<div class="clearfix mb10"></div>
			</div>';	


		}else {
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row1[0].'</div>
			<div class="col-md-9"><input type="text" name="'.$row1[0].'"  '.$readonly.' value="'.$select[$row1[0]].'" class="form-control"></div>
			<div class="clearfix mb10"></div>
			</div>';
		}
	}
	while($row2=mysql_fetch_array($a2)){
		if($row2[0] != 'username' && $row2[0] != 'id'){
			if($row2[0] == 'username' || $row2[0] == 'email'){
				$readonly = 'readonly';
			}else{
				$readonly = '';
			}
		if(strlen($select[$row2[0]])>'64' || $row2[1]=='varchar(128)' || $row2[1]=='varchar(256)' || $row2[1]=='varchar(512)' || $row2[1]=='text'){
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row2[0].'</div>
			<div class="col-md-9"><textarea name="'.$row2[0].'" '.$readonly.' class="form-control">'.$select[$row2[0]].'</textarea></div>
			<div class="clearfix mb10"></div>
			</div>';
		}else if( $row2[0] == 'country') {
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row2[0].'</div>
			<div class="col-md-9">';
				$construct .='<select name="country" id="country" class="form-control">

				          <option value="af"  '.($select[$row2[0]] == "af" ? 'selected':"").'>Afghanistan</option>
				           <option value="ax" '.($select[$row2[0]] == "ax" ? 'selected':"").'  >Aland Islands</option>
				           <option value="al" '.($select[$row2[0]] == "al"? 'selected':"").' >Albania</option>
				        
				          <option value="dz" '.($select[$row2[0]] == "dz"? 'selected':"").' >Algeria</option>
				        
				        
				          <option value="ad" '.($select[$row2[0]] == "ad"? 'selected':"").' >Andorra</option>
				        
				          <option value="ao" '.($select[$row2[0]] == "ao"? 'selected':"").' >Angola</option>
				        
				          <option value="ai" '.($select[$row2[0]] == "ai"? 'selected':"").' >Anguilla</option>
				        
				          <option value="ag" '.($select[$row2[0]] == "ag"? 'selected':"").' >Antigua and Barbuda</option>
				        
				          <option value="ar" '.($select[$row2[0]] == "ar"? 'selected':"").' >Argentina</option>
				        
				          <option value="am"'.($select[$row2[0]] == "am"? 'selected':"").' >Armenia</option>
				        
				          <option value="aw" '.($select[$row2[0]] == "aw"? 'selected':"").' >Aruba</option>
				        
				          <option value="au" '.($select[$row2[0]] == "au"? 'selected':"").' >Australia</option>
				        
				          <option value="at" '.($select[$row2[0]] == "at"? 'selected':"").' >Austria</option>
				        
				          <option value="az" '.($select[$row2[0]] == "az"? 'selected':"").' >Azerbaijan</option>
				        
				          <option value="bs" '.($select[$row2[0]] == "bs"? 'selected':"").' >Bahamas</option>
				        
				          <option value="bh" '.($select[$row2[0]] == "bh"?'selected':"").' >Bahrain</option>
				        
				          <option value="bd" '.($select[$row2[0]] == "bd"?'selected':"").' >Bangladesh</option>
				        
				          <option value="bb" '.($select[$row2[0]] == "bb"?'selected':"").' >Barbados</option>
				        
				          <option value="by" '.($select[$row2[0]] == "by"?'selected':"").'>Belarus</option>
				        
				          <option value="be" '.($select[$row2[0]] == "be"?'selected':"").'>Belgium</option>
				        
	                     <option value="bz" '.($select[$row2[0]] == "bz"? 'selected':"").'>Belize</option>
				        
				          <option value="bj" '.($select[$row2[0]] == "bj"?'selected':"").'>Benin</option>
				        
				          <option value="bm" '.($select[$row2[0]] == "bm"?'selected':"").'>Bermuda</option>
				        
				          <option value="bt" '.($select[$row2[0]] == "bt"?'selected':"").'>Bhutan</option>
				        
				          <option value="bo" '.($select[$row2[0]] == "bo"?'selected':"").'>Bolivia</option>
				        
				          <option value="ba" '.($select[$row2[0]] == "ba"? 'selected':"").'>Bosnia and Herzegovina</option>
				        
				          <option value="bw" '.($select[$row2[0]] == "bw"? 'selected':"").'>Botswana</option>
				        
				          <option value="bv" '.($select[$row2[0]] == "bv"?'selected':"").'>Bouvet Island</option>
				        
				          <option value="br" '.($select[$row2[0]] == "br"?'selected':"").'>Brazil</option>
				        
				          <option value="io" '.($select[$row2[0]] == "io"?'selected':"").'>British Indian Ocean Territory</option>
				        
				          <option value="bn" '.($select[$row2[0]] == "bn"?'selected':"").'>Brunei Darussalam</option>
				          <option value="by" '.($select[$row2[0]] =="by"?'selected':"").'>Belarus</option>
				        
				       <option value="be" '.($select[$row2[0]] == "be"?'selected':"").'>Belgium</option>
				        
	                   <option value="bz" '.($select[$row2[0]] == "bz"? 'selected':"").'>Belize</option>
				        
				        <option value="bj" '.($select[$row2[0]] == "bj"?'selected':"").'>Benin</option>
				        
				          <option value="bm" '.($select[$row2[0]] == "bm"?'selected':"").'>Bermuda</option>
				        
				          <option value="bt" '.($select[$row2[0]] == "bt"?'selected':"").'>Bhutan</option>
				        
				          <option value="bo" '.($select[$row2[0]] == "bo"?'selected':"").'>Bolivia</option>
				        
				          <option value="ba" '.($select[$row2[0]] == "ba"? 'selected':"").'>Bosnia and Herzegovina</option>
				        
				          <option value="bw" '.($select[$row2[0]] == "bw"? 'selected':"").'>Botswana</option>
				        
				          <option value="bv" '.($select[$row2[0]] == "bv"?'selected':"").'>Bouvet Island</option>
				        
				          <option value="br" '.($select[$row2[0]] == "br"?'selected':"").'>Brazil</option>
				        
				          <option value="io" '.($select[$row2[0]] == "io"?'selected':"").'>British Indian Ocean Territory</option>
				        
				          <option value="bn" '.($select[$row2[0]] == "bn"?'selected':"").'>Brunei Darussalam</option>
				        
				          <option value="bg" '.($select[$row2[0]] == "bg"?'selected':"").'>Bulgaria</option>
				        
				          <option value="bf" '.($select[$row2[0]] == "bf"?'selected':"").'>Burkina Faso</option>
				        
				          <option value="bi" '.($select[$row2[0]] == "bi"?'selected':"").'>Burundi</option>
				        
				          <option value="kh" '.($select[$row2[0]] == "kh"? 'selected':"").'>Cambodia</option>
				        
				          <option value="cm" '.($select[$row2[0]] == "cm"?'selected':"").'>Cameroon</option>
				        
				          <option value="ca" '.($select[$row2[0]] == "ca"?'selected':"").'>Canada</option>
				        
				          <option value="cv" '.($select[$row2[0]] == "cv"? 'selected':"").'>Cape Verde</option>
				        
				          <option value="ky"  '.($select[$row2[0]] == "kyf"? 'selected':"").'>Cayman Islands</option>
				        
				          <option value="cf" '.($select[$row2[0]] == "cf"? 'selected':"").'>Central African Republic</option>
				        
				          <option value="td" '.($select[$row2[0]] == "td"? 'selected':"").'>Chad</option>
				        
				          <option value="cl" '.($select[$row2[0]] == "cl"? 'selected':"").'>Chile</option>
				        
				          <option value="cn" '.($select[$row2[0]] == "cn" ? 'selected':"").'>China</option>
				        
				          <option value="cx" '.($select[$row2[0]] == "cx"? 'selected':"").'>Christmas Island</option>
				      
				          <option value="cc" '.($select[$row2[0]] == "cc"?'selected':"").'>Cocos (Keeling) Islands</option>
				        
				          <option value="co" '.($select[$row2[0]] == "co"? 'selected':"").'>Colombia</option>
				        
				          <option value="km" '.($select[$row2[0]] == "km"? 'selected':"").'>Comoros</option>
				        
				          <option value="ck" '.($select[$row2[0]] == "ck"? 'selected':"").'>Cook Islands</option>
				        
				          <option value="cr" '.($select[$row2[0]] == "cr"? 'selected':"").'>Costa Rica</option>
				        
				          <option value="ci" '.($select[$row2[0]] == "ci"? 'selected':"").'>Cote D Ivoire</option>
				        
				          <option value="hr" '.($select[$row2[0]] == "hr"? 'selected':"").'>Croatia</option>
				        
				          <option value="cw" '.($select[$row2[0]] == "cw"? 'selected':"").'>Curacao</option>
				        
				          <option value="cy" '.($select[$row2[0]] == "cy"? 'selected':"").'>Cyprus</option>
				        
				          <option value="cz" '.($select[$row2[0]] == "cz"? 'selected':"").'>Czech Republic</option>
				        
				          <option value="dk" '.($select[$row2[0]] == "dk"? 'selected':"").'>Denmark</option>
				        
				          <option value="dj" '.($select[$row2[0]] == "dj"? 'selected':"").' >Djibouti</option>
				        
				          <option value="dm" '.($select[$row2[0]] == "dm"? 'selected':"").'>Dominica</option>
				        
		                  <option value="do" '.($select[$row2[0]] == "do"? 'selected':"").'>Dominican Republic</option>
				        




				          <option value="tp" '.($select[$row2[0]] == "tp"? 'selected':"").'>East Timor</option>
				        
				          <option value="ec" '.($select[$row2[0]] == "ec"? 'selected':"").'>Ecuador</option>
				        
				          <option value="eg" '.($select[$row2[0]] == "eg"? 'selected':"").'>Egypt</option>


				        
				          <option value="sv" '.($select[$row2[0]] == "sv"? 'selected':"").'>El Salvador</option>
				        
				          <option value="gq" '.($select[$row2[0]] == "gq"? 'selected':"").'>Equatorial Guinea</option>
				   
				          <option value="er" '.($select[$row2[0]] == "er"? 'selected':"").'>Eritrea</option>
				        
				          <option value="ee" '.($select[$row2[0]] == "ee"? 'selected':"").'>Estonia</option>




				        
				          <option value="et" '.($select[$row2[0]] == "et"? 'selected':"").' >Ethiopia</option>
				        
				          <option value="fk" '.($select[$row2[0]] == "fk"? 'selected':"").' >Falkland Islands (Malvinas)</option>
				        
				          <option value="fo" '.($select[$row2[0]] == "fo"? 'selected':"").' >Faroe Islands</option>
				        
				          <option value="fj" '.($select[$row2[0]] == "fj"? 'selected':"").' >Fiji</option>
				        
				          <option value="fi" '.($select[$row2[0]] == "fi"? 'selected':"").' >Finland</option>
				        
				          <option value="fr" '.($select[$row2[0]] == "fr"? 'selected':"").' >France</option>
				        
				          <option value="fx" '.($select[$row2[0]] == "fx"? 'selected':"").' >France, Metropolitan</option>
				        
				          <option value="gf" '.($select[$row2[0]] == "gf"? 'selected':"").'> French Guiana</option>
				        
				          <option value="pf" '.($select[$row2[0]] == "pf"? 'selected':"").' >French Polynesia</option>
				           <option value="tf" '.($select[$row2[0]] == "tf"? 'selected':"").' >French Southern Territories</option>
				        
				          <option value="ga" '.($select[$row2[0]] == "ga"? 'selected':"").' >Gabon</option>
				        
				          <option value="gm" '.($select[$row2[0]] == "gm"? 'selected':"").' >Gambia</option>
				        
				          <option value="ge" '.($select[$row2[0]] == "ge"? 'selected':"").' >Georgia</option>
				        
				          <option value="de" '.($select[$row2[0]] == "de"? 'selected':"").'>Germany</option>
				        
				          <option value="gh" '.($select[$row2[0]] == "gh"? 'selected':"").'>Ghana</option>
				        
				          <option value="gi" '.($select[$row2[0]] == "gi"? 'selected':"").' >Gibraltar</option>
				        
				          <option value="gr" '.($select[$row2[0]] == "gr"? 'selected':"").' >Greece</option>
				        
				          <option value="gl" '.($select[$row2[0]] == "gl"? 'selected':"").' >Greenland</option>
				        
				          <option value="gd" '.($select[$row2[0]] == "gd"? 'selected':"").' >Grenada</option>
				        
				          <option value="gp" '.($select[$row2[0]] == "gp"?'selected':"").' >Guadeloupe</option>
				        
				          <option value="gu" '.($select[$row2[0]] == "gu"?'selected':"").' >Guam</option>

				          <option value="gt" '.($select[$row2[0]] == "gt"? 'selected':"").'>Guatemala</option>
				        
				          <option value="gg" '.($select[$row2[0]] == "gg"? 'selected':"").'>Guernsey</option>
				        
				          <option value="gn" '.($select[$row2[0]] == "gn"? 'selected':"").'>Guinea</option>
				        
				          <option value="gw" '.($select[$row2[0]] == "gw"? 'selected':"").' >Guinea-Bissau</option>
				        
				          <option value="gy" '.($select[$row2[0]] == "gy"? 'selected':"").' >Guyana</option>
				        
				          <option value="ht" '.($select[$row2[0]] == "ht"? 'selected':"").' >Haiti</option>
				        
				          <option value="hm" '.($select[$row2[0]] == "hm"? 'selected':"").' >Heard Island and McDonald Islands</option>
				        
				          <option value="va" '.($select[$row2[0]] == "va"? 'selected':"").' >Holy See (Vatican City State)</option>
				        
				          <option value="hn" '.($select[$row2[0]] == "hn"? 'selected':"").' >Honduras</option>
				        
				          <option value="hk" '.($select[$row2[0]] == "hk"? 'selected':"").' >Hong Kong</option>
				        
				          <option value="hu"  '.($select[$row2[0]] == "hu" ? 'selected':"").' >Hungary</option>
				        
				          <option value="is"  '.($select[$row2[0]] == "is"? 'selected':"").' >Iceland</option>
				        
				          <option value="in"  '.($select[$row2[0]] == "in"? 'selected':"").' >India</option>
				        
				          <option value="id"  '.($select[$row2[0]] == "id"? 'selected':"").' >Indonesia</option>
				        
				          <option value="iq"  '.($select[$row2[0]] == "iq"? 'selected':"").' >Iraq</option>
				        
				          <option value="ie"  '.($select[$row2[0]] == "ie"? 'selected':"").' >Ireland</option>
				        
				          <option value="im"  '.($select[$row2[0]] == "im"? 'selected':"").' >Isle of Man</option>
				        
				          <option value="il"  '.($select[$row2[0]] == "il"? 'selected':"").' >Israel</option>
				        
				          <option value="it"  '.($select[$row2[0]] == "it"? 'selected':"").' >Italy</option>
				        
				          <option value="jm"  '.($select[$row2[0]] == "jm"? 'selected':"").' >Jamaica</option>
				        
				          <option value="jp" '.($select[$row2[0]] == "jp"? 'selected':"").' >Japan</option>
				        
				          <option value="je"  '.($select[$row2[0]] == "je"? 'selected':"").' >Jersey</option>
				        
				          <option value="jo"  '.($select[$row2[0]] == "jo"? 'selected':"").' >Jordan</option>
				           <option value="kz"  '.($select[$row2[0]] == "kz"? 'selected':"").' >Kazakstan</option>
				        
				          <option value="ke" '.($select[$row2[0]] == "ke"? 'selected':"").' >Kenya</option>
				        
				          <option value="ki"  '.($select[$row2[0]] == "ki"? 'selected':"").' >Kiribati</option>
				        
				          <option value="kr" '.($select[$row2[0]] == "kr"? 'selected':"").' >Korea, Republic of</option>
				        
				          <option value="xk"  '.($select[$row2[0]] == "xk"? 'selected':"").' >Kosovo</option>
				        
				          <option value="kw"  '.($select[$row2[0]] == "kw"? 'selected':"").' >Kuwait</option>
				        
				          <option value="kg"  '.($select[$row2[0]] == "kg"? 'selected':"").' >Kyrgyzstan</option>
				        
				          <option value="la"  '.($select[$row2[0]] == "la"? 'selected':"").' >Lao Peoples Democratic Republic</option>
				        
				          <option value="lo"  '.($select[$row2[0]] == "lo"? 'selected':"").' >Laos</option>
				        
				          <option value="lv"  '.($select[$row2[0]] == "lv"? 'selected':"").' >Latvia</option>
				        
				          <option value="lb"  '.($select[$row2[0]] == "lb"? 'selected':"").' >Lebanon</option>
				        
				          <option value="ls"  '.($select[$row2[0]] == "ls"? 'selected':"").' >Lesotho</option>
				        
				          <option value="ly"  '.($select[$row2[0]] == "ly"? 'selected':"").' >Libya</option>
				        
				          <option value="li"  '.($select[$row2[0]] == "li"?'selected':"").' >Liechtenstein</option>
				        
				          <option value="lt"   '.($select[$row2[0]] == "lt"? 'selected':"").' >Lithuania</option>
				        
				          <option value="lu"  '.($select[$row2[0]] == "lu"? 'selected':"").' >Luxembourg</option>
				        
				          <option value="mo"  '.($select[$row2[0]] == "mo"? 'selected':"").' >Macau</option>
				        
				          <option value="mk"  '.($select[$row2[0]] == "mk"? 'selected':"").' >Macedonia</option>
				        
				          <option value="mg"  '.($select[$row2[0]] == "mg"? 'selected':"").' >Madagascar</option>
				        
				          <option value="mw"  '.($select[$row2[0]] == "mw"? 'selected':"").' >Malawi</option>
				        
				          <option value="my"  '.($select[$row2[0]] == "my"? 'selected':"").' >Malaysia</option>
				        
				          <option value="mv"  '.($select[$row2[0]] == "mv"? 'selected':"").' >Maldives</option>

				        <option value="ml"  '.($select[$row2[0]] == "ml"? 'selected':"").' >Mali</option>
				        
				          <option value="mt"  '.($select[$row2[0]] == "mt"? 'selected':"").' >Malta</option>
				        
				          <option value="mh"  '.($select[$row2[0]] == "mh"? 'selected':"").' >Marshall Islands</option>
				        
				          <option value="mq"  '.($select[$row2[0]] == "mq"? 'selected':"").' >Martinique</option>
				        
				          <option value="mr"  '.($select[$row2[0]] == "mr"? 'selected':"").' >Mauritania</option>
				        
				          <option value="mu"  '.($select[$row2[0]] == "mu"? 'selected':"").' >Mauritius</option>
				        
				          <option value="yt" '.($select[$row2[0]] == "yt"? 'selected':"").' >Mayotte</option>
				        
				          <option value="mx" '.($select[$row2[0]] == "mx"? 'selected':"").' >Mexico</option>
				        
				          <option value="fm"  '.($select[$row2[0]] == "fm"? 'selected':"").' >Micronesia, Federated States of</option>
				        
				          <option value="md"  '.($select[$row2[0]] == "md"? 'selected':"").' >Moldova, Republic of</option>
				        
				          <option value="mc"  '.($select[$row2[0]] == "mc"? 'selected':"").' >Monaco</option>
				        
				          <option value="mn"  '.($select[$row2[0]] == "mn"? 'selected':"").' >Mongolia</option>
				        
				          <option value="me"  '.($select[$row2[0]] == "me"? 'selected':"").' >Montenegro</option>
				        
				          <option value="ms"  '.($select[$row2[0]] == "ms"? 'selected':"").' >Montserrat</option>
				        
				          <option value="ma"  '.($select[$row2[0]] == "ma"? 'selected':"").' >Morocco</option>
				        
				          <option value="mz"  '.($select[$row2[0]] == "mz"? 'selected':"").' >Mozambique</option>
				        
				          <option value="mm" '.($select[$row2[0]] == "mm"? 'selected':"").' >Myanmar (Burma)</option>
				        
				          <option value="na"  '.($select[$row2[0]] == "na"? 'selected':"").' >Namibia</option>
				        
				          <option value="nr"  '.($select[$row2[0]] == "nr"? 'selected':"").' >Nauru</option>
				        
				          <option value="np"  '.($select[$row2[0]] == "np"? 'selected':"").' >Nepal</option>
				        
				         <option value="nl"  '.($select[$row2[0]] == "nl"?'selected':"").' >Netherlands</option>
				        
				          <option value="an"  '.($select[$row2[0]] == "an"? 'selected':"").' >Netherlands Antilles</option>
				        
				          <option value="nc"  '.($select[$row2[0]] == "nc"? 'selected':"").' >New Caledonia</option>
				        
				          <option value="nz"  '.($select[$row2[0]] == "nz"? 'selected':"").' >New Zealand</option>
				        
				          <option value="ni"  '.($select[$row2[0]] == "ni"? 'selected':"").' >Nicaragua</option>
				        
				          <option value="ne" '.($select[$row2[0]] == "ne"? 'selected':"").' >Niger</option>
				        
				          <option value="ng"  '.($select[$row2[0]] == "ng"? 'selected':"").' >Nigeria</option>
				        
				          <option value="nu" '.($select[$row2[0]] == "nu"? 'selected':"").' >Niue</option>
				        
				          <option value="nf"  '.($select[$row2[0]] == "nf"? 'selected':"").' >Norfolk Island</option>
				        
				          <option value="mp"  '.($select[$row2[0]] == "mp"? 'selected':"").' >Northern Mariana Islands</option>
				        
				          <option value="no"  '.($select[$row2[0]] == "no"? 'selected':"").' >Norway</option>
				        
				          <option value="om"  '.($select[$row2[0]] == "om"? 'selected':"").' >Oman</option>
				        
				          <option value="ap" '.($select[$row2[0]] == "ap"? 'selected':"").' >Other Asia/Pacific</option>
				        
				          <option value="eu"  '.($select[$row2[0]] == "eu"? 'selected':"").' >Other Europe</option>
				        
				          <option value="pk"  '.($select[$row2[0]] == "pk"? 'selected':"").' >Pakistan</option>
				        
				          <option value="pw"  '.($select[$row2[0]] == "pw"? 'selected':"").'>Palau</option>
				        
				          <option value="ps"  '.($select[$row2[0]] == "ps"? 'selected':"").' >Palestinian Territory</option>
				        
				          <option value="pa"  '.($select[$row2[0]] == "pa"? 'selected':"").' >Panama</option>
				        
				          <option value="pg"  '.($select[$row2[0]] == "pg"? 'selected':"").' >Papua New Guinea</option>
				        
				          <option value="py"  '.($select[$row2[0]] == "py"? 'selected':"").' >Paraguay</option>
				        
				          <option value="pe"  '.($select[$row2[0]] == "pe"? 'selected':"").' >Peru</option>
				        
				         <option value="ph"  '.($select[$row2[0]] == "ph"? 'selected':"").'>Philippines</option>
				        
				          <option value="pn"  '.($select[$row2[0]] == "pn"? 'selected':"").' >Pitcairn Islands</option>
				        
				          <option value="pl"  '.($select[$row2[0]] == "pl"? 'selected':"").' >Poland</option>
				        
				          <option value="pt"  '.($select[$row2[0]] == "pt"? 'selected':"").' >Portugal</option>
				        
				          <option value="pr"  '.($select[$row2[0]] == "pr"? 'selected':"").' >Puerto Rico</option>
				        
				          <option value="qa"  '.($select[$row2[0]] == "qa"? 'selected':"").' >Qatar</option>
				        
				          <option value="re"  '.($select[$row2[0]] == "re"? 'selected':"").' >Reunion</option>
				        
				          <option value="ro"  '.($select[$row2[0]] == "ro"? 'selected':"").' >Romania</option>
				        
				          <option value="ru"  '.($select[$row2[0]] == "ru"? 'selected':"").' >Russian Federation</option>
				        
				          <option value="rw"  '.($select[$row2[0]] == "rw"? 'selected':"").' >Rwanda</option>
				        
				          <option value="sh"  '.($select[$row2[0]] == "sh"? 'selected':"").' >Saint Helena</option>
				        
				          <option value="kn"  '.($select[$row2[0]] == "kn"? 'selected':"").' >Saint Kitts and Nevis</option>
				        
				          <option value="lc"   '.($select[$row2[0]] == "lc"? 'selected':"").' >Saint Lucilc</option>
				        
				          <option value="pm"  '.($select[$row2[0]] == "pm"? 'selected':"").' >Saint Pierre and Miquelon</option>
				        
				          <option value="vc"  '.($select[$row2[0]] == "vc"? 'selected':"").' >Saint Vincent and the Grenadines</option>
				        
				          <option value="ws"  '.($select[$row2[0]] == "ws"? 'selected':"").' >Samoa</option>
				        
				          <option value="sm"  '.($select[$row2[0]] == "sm"? 'selected':"").' >San Marino</option>
				        
				          <option value="st"  '.($select[$row2[0]] == "st"? 'selected':"").' >Sao Tome and Principe</option>
				        
				          <option value="sa"  '.($select[$row2[0]] == "sa"? 'selected':"").' >Saudi Arabia</option>
				        
				          <option value="sn"  '.($select[$row2[0]] == "sn"? 'selected':"").' >Senegal</option>
				          <option value="rs"  '.($select[$row2[0]] == "rs"? 'selected':"").' >Serbia</option>
				        
				          <option value="sc"  '.($select[$row2[0]] == "sc"? 'selected':"").' >Seychelles</option>
				        
				          <option value="sl"  '.($select[$row2[0]] == "sl"? 'selected':"").' >Sierra Leone</option>
				        
				          <option value="sg"   '.($select[$row2[0]] == "sg"? 'selected':"").' >Singapore</option>
				        
				          <option value="sk"   '.($select[$row2[0]] == "sk"? 'selected':"").' >Slovakia</option>
				        
				          <option value="si" '.($select[$row2[0]] == "si"? 'selected':"").' >Slovenia</option>
				        
				          <option value="sb"   '.($select[$row2[0]] == "sb" ? 'selected':"").' >Solomon Islands</option>
				        
				          <option value="so"  '.($select[$row2[0]] == "so"? 'selected':"").' >Somalia</option>
				        
				          <option value="za"   '.($select[$row2[0]] == "za"? 'selected':"").' >South Africa</option>
				        
				          <option value="gs"   '.($select[$row2[0]] == "gs"? 'selected':"").' >South Georgia and the South Sandwich Islands</option>
				        
				          <option value="es"  '.($select[$row2[0]] == "es"? 'selected':"").' >Spain</option>
				        
				          <option value="lk"   '.($select[$row2[0]] == "lk"? 'selected':"").' >Sri Lanka</option>
				        
				          <option value="sr"   '.($select[$row2[0]] == "sr"? 'selected':"").' >Suriname</option>
				        
				          <option value="sj"   '.($select[$row2[0]] == "sj"? 'selected':"").' >Svalbard and Jan Mayen</option>
				        
				          <option value="sz"   '.($select[$row2[0]] == "sz"? 'selected':"").' >Swaziland</option>
				        
				          <option value="se"   '.($select[$row2[0]] == "se"? 'selected':"").' >Sweden</option>
				        
				          <option value="ch"  '.($select[$row2[0]] == "ch"? 'selected':"").' >Switzerland</option>
				        
				          <option value="tw" '.($select[$row2[0]] == "tw"? 'selected':"").' >Taiwan</option>
				        
				          <option value="tj"   '.($select[$row2[0]] == "tj"? 'selected':"").' >Tajikistan</option>
				        
				          <option value="tz"   '.($select[$row2[0]] == "tz"? 'selected':"").' >Tanzania, United Republic of</option>
				        
				          <option value="th"   '.($select[$row2[0]] == "th"? 'selected':"").' >Thailand</option>
				        
				          <option value="tl"  '.($select[$row2[0]] == "tl"? 'selected':"").' >Timor-Leste</option>
				        
				          <option value="tg"   '.($select[$row2[0]] == "tg"? 'selected':"").' >Togo</option>
				        
				          <option value="tk"   '.($select[$row2[0]] == "tk"? 'selected':"").' >Tokelau</option>
				        
				          <option value="to"   '.($select[$row2[0]] == "to"? 'selected':"").'>Tonga</option>
				        
				          <option value="tt"   '.($select[$row2[0]] == "tt"? 'selected':"").'>Trinidad and Tobago</option>
				        
				          <option value="tn"    '.($select[$row2[0]] == "tn"? 'selected':"").'>Tunisia</option>
				        
				          <option value="tr"    '.($select[$row2[0]] == "tr"? 'selected':"").'>Turkey</option>
				        
				          <option value="tm"    '.($select[$row2[0]] == "tm"? 'selected':"").'>Turkmenistan</option>
				        
				          <option value="tc"  '.($select[$row2[0]] == "tc"? 'selected':"").'>Turks and Caicos Islands</option>
				        
				          <option value="tv"    '.($select[$row2[0]] == "tv"? 'selected':"").'>Tuvalu</option>
				        
				          <option value="ug"    '.($select[$row2[0]] == "ug"? 'selected':"").'>Uganda</option>
				        
				          <option value="ua"   '.($select[$row2[0]] == "ua"? 'selected':"").'>Ukraine</option>
				        
				          <option value="ae"    '.($select[$row2[0]] == "ae"? 'selected':"").'>United Arab Emirates</option>
				        
				          <option value="gb"   '.($select[$row2[0]] == "gb"? 'selected':"").'>United Kingdom</option>
				        
				          <option value="us"    '.($select[$row2[0]] == "us"? 'selected':"").'>United States</option>
				        
				          <option value="uy"    '.($select[$row2[0]] == "uy"? 'selected':"").'>Uruguay</option>
				        
				          <option value="uz"  '.($select[$row2[0]] == "uz"? 'selected':"").'>Uzbekistan</option>
				        
				          <option value="vu"   '.($select[$row2[0]] == "vu"? 'selected':"").'>Vanuatu</option>
				        
				          <option value="ve"    '.($select[$row2[0]] == "ve" ? 'selected':"").'>Venezuela</option>
				        
				          <option value="vn"    '.($select[$row2[0]] == "vn"?'selected':"").'>Vietnam</option>
				        
				          <option value="vg"    '.($select[$row2[0]] == "vg"? 'selected':"").'>Virgin Islands, British</option>
				        
				          <option value="vi"    '.($select[$row2[0]] == "vi"? 'selected':"").'>Virgin Islands, U.S.</option>
				        
				          <option value="wf"    '.($select[$row2[0]] == "wf"? 'selected':"").'>Wallis and Futuna</option>
				        
				          <option value="eh"    '.($select[$row2[0]] == "eh"? 'selected':"").'>Western Sahara</option>
				        
				          <option value="ye"    '.($select[$row2[0]] == "ye"? 'selected':"").'>Yemen</option>
				        
				          <option value="zm"     '.($select[$row2[0]] == "zm"? 'selected':"").'>Zambia</option>
						</select>'; 
				        
							
		
				    $construct .= '</div>
			<div class="clearfix mb10"></div>
			</div>';
		} else if( $row2[0] == 'phone'){
			$construct .= '<div class="row" style="margin-top: 40px;">
			<div class="col-md-3">'.$row2[0].'</div>
			<div class="col-md-9"><input type="text" name="'.$row2[0].'"  '.$readonly.' value="'.$select[$row2[0]].'" class="form-control"></div>
			<div class="clearfix mb10"></div>
			</div>';
		}else if( $row2[0] == 'im_type'){
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row2[0].'</div>
			<div class="col-md-9">
					<select name="'.$row2[0].'"  id="messenger" class="form-control">
		                <option '.($select[$row2[0]] =='Telegram'?'selected':'').' value="Telegram" >Telegram</option>
		                <option  '.($select[$row2[0]] =='Wechat'?'selected':'').' value="Wechat" >Wechat</option>
		                <option  '.($select[$row2[0]] =='Facebook'?'selected':'').' value="Facebook" >Facebook</option>
		                <option  '.($select[$row2[0]] =='Whatspp'?'selected':'').' value="Whatspp" >Whatspp</option>
		                <option  '.($select[$row2[0]] =='Skype'?'selected':'').' value="Skype" >Skype</option>
		                <option  '.($select[$row2[0]] =='Yahoo'?'selected':'').' value="Yahoo" >Yahoo</option>
		                <option  '.($select[$row2[0]] =='Icq'?'selected':'').' value="Icq" >Icq</option>
		                <option  '.($select[$row2[0]] =='Qq'?'selected':'').' value="Qq" >Qq</option>
		                <option  '.($select[$row2[0]] =='Other'?'selected':'').' value="Other" >Other</option>
		                
		            </select>	

				</div>
			<div class="clearfix mb10"></div>
			</div>';
		}else{
						$construct .= '<div class="row">
			<div class="col-md-3">'.$row2[0].'</div>
			<div class="col-md-9">
				<input type="text" name="'.$row2[0].'"  '.$readonly.' value="'.$select[$row2[0]].'" class="form-control"></div>
			<div class="clearfix mb10"></div>
			</div>';
		}
	}
	}
$construct .= '<input type="hidden" id="hidden_cnt" name="country" value=""><div class="row">
<div class="col-md-3"></div>
<div class="col-md-9"><button type="submit" name="dosub" class="btn btn-primary">Save</button><button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button></div>
<div class="clearfix mb10"></div>
</div>';
$construct.='</form></div></div>';
echo $construct;

}else{
	$select = mysql_fetch_assoc(mysql_query("SELECT * FROM `".$table."` WHERE `".$wfield."`='".$wvalue."'"));

$query = "DESCRIBE `".$table."`";
$a = mysql_query($query);
$construct .= '<div class="box box-default" style="border-top:3px solid #fff;"><div class="box-header with-border" style="padding:20px;background:#f6f6f6;border-bottom:1px solid #ccc;"><h3 class="box-title"><b><i class="fa fa-cog"></i> Edit</b></h3></div><div class="box-body" style="padding:20px;"><form method=post id="admin_edit" action="admin_post.php?table='.$table.'&wfield='.$wfield.'&wvalue='.$wvalue.'">';
	while($row=mysql_fetch_array($a)){
			if($row[0] == 'username' || $row[0] == 'email'){
				$readonly = 'readonly';
			}else{
				$readonly = '';
			}
		if(strlen($select[$row[0]])>'64' || $row[1]=='varchar(128)' || $row[1]=='varchar(256)' || $row[1]=='varchar(512)' || $row[1]=='text'){
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row[0].'</div>
			<div class="col-md-9"><textarea name="'.$row[0].'" '.$readonly.' class="form-control">'.$select[$row[0]].'</textarea></div>
			<div class="clearfix mb10"></div>
			</div>';
		} else {
			$construct .= '<div class="row">
			<div class="col-md-3">'.$row[0].'</div>
			<div class="col-md-9"><input type="text" name="'.$row[0].'"  '.$readonly.' value="'.$select[$row[0]].'" class="form-control"></div>
			<div class="clearfix mb10"></div>
			</div>';
		}
	}
$construct .= '<div class="row">
<div class="col-md-3"></div>
<div class="col-md-9"><button type="button" name="dosub" class="btn btn-primary">Save</button><button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
</div></div>
<div class="clearfix mb10"></div>
</div>';
$construct.='</form></div></div>';
echo $construct;
}
?>
<script type="text/javascript">
$(document).ready(function() {
   $('#hidden_cnt').val($('select[name="country"] option:selected').val());
});
	$('select').on('change', function() {
  $('#hidden_cnt').val($('select[name="country"] option:selected').val());
});

    var frm = $('#admin_edit');
    frm.submit(function (ev) {
        $.ajax({
            type: frm.attr('method'),
            url: frm.attr('action'),
            data: frm.serialize(),
            success: function (data) {
				console.log(data);
				// location.reload();
            }
        });
		$('.bs-modal').modal('hide');
        ev.preventDefault();
    });
</script>
