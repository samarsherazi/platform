<?
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/

require_once 'config.php';
require_once 'function.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
if($p[id]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { header('location: logout.php'); die(); }
if($q[status]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }
function isEU($countrycode) {
    $eu_countrycodes = array(
        'AT', 'BE', 'BG', 'CY', 'CZ', 'DE', 'DK', 'EE', 'EL',
        'ES', 'FI', 'FR', 'GR', 'HR', 'HU', 'IE', 'IT', 'LT', 'LU', 'LV',
        'MT', 'NL', 'PL', 'PT', 'RO', 'SE', 'SI', 'SK'
    );
    return (in_array($countrycode, $eu_countrycodes));
}

$check = isEU(strtoupper($p['country']));
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>My Profile - Yeesshh Platforms</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet"/>
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-2');
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->     
      <style>
      @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap');
      body,h1,h2,h3,h4,h5,h6,p,div{
        font-family: 'Open Sans', sans-serif;
      }
      .navbar-custom-text {
        margin: 0 0 20px;
        padding: 20px;
        background: #fff;
        font-size: 14px;
        line-height: 24px;
      }

.pagefulwdhlyout .container {
    width: 100%;
    padding: 0 25px;
}
.pagefulwdhlyout .container > section {
    padding: 0;
}
.pagefulwdhlyout .content-header {
    border-bottom: 1px solid #e7eaec;
    border-top: 1px solid #e7eaec;
    background: #fff;
    padding: 20px 25px;
    margin-bottom: 20px;
}
.pagefulwdhlyout .content-header h1{
    margin: 0;
    font-size: 24px;
}
.main-header .container > .col-md-12 {
    padding: 0;
}
footer.main-footer {
    padding-left: 0;
    padding-right: 0;
}

@media (max-width: 992px){

  .navbar-custom-text{
    margin: 60px 0 20px;     
  }

}
@media (max-width: 991px){

  .navbar-collapse.pull-left{
    float: left !important; 
  }
  .menu_box_res {
      display: flex;
      align-items: center;
      justify-content: space-between;
  }

}

@media (max-width: 767px){

  .navbar-custom-text{
    margin: 0 0 20px;     
  }
  .navbar-nav>.user-menu .user-image {
      margin-top: 0px;
  }
  .fixed .content-wrapper{
    padding-top: 55px;
  }
  .box-body .row.form-group .col-md-4 + .col-md-4 + .col-md-4 {
      margin-top: 10px;
  }
  .pagefulwdhlyout .container {
      padding: 0 10px;
  }
  .pagefulwdhlyout .content-header {
      padding: 20px 10px;
  }
  .navbar-header a.navbar-brand {
      padding-left: 0 !important;
  }  
}

@media (max-width: 575px){
  .warning {
      font-size: 13px;
  }
  .warning p {
      margin: 0;
  }
}
@media (max-width: 480px){
  .navbar-custom-text {    
      font-size: 10px;
      line-height: 16px;
      padding-bottom: 5px;
  }
}

    </style>
  </head>

  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed pagefulwdhlyout">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<?// require_once 'account_menu.php'; ?>      
      
  <? require_once 'global_menu.php'  ;?>  
      
      
      
      
      
      
      <!-- Full Width Column -->
      <div class="content-wrapper">
        <section class="content-header">                      
          <h1>
            Profile information
            <!-- <small>Information must be real and accurate</small> -->
          </h1>
        </section>
        <div class="container">


          <!-- Content Header (Page header) -->
          

          <!-- Main content -->
          <section class="content">
          <?php  if($check){ ?>
          <div class="row">
            <div class="col-md-12 topmdcol desktopV">
                <div class="navbar-custom-text">Save VAT!
            As you registered as a European community member, we need your VAT registration number (individual or company) in order to charge you without tax. You can enter it <a href="https://share.hsforms.com/1a7eGOYjzTwKFGqfFPRPqUw2nk9q" target="_BLANK">here</a>, register from a different country, or leave this for later, where you will be able to edit your references at the time of doing a payment.
              </div>  
            </div>
          </div>
          <?php } ?>

          <div class="row">

			<div class="col-md-8">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Update profile info</h3>
                </div>
                <form action="account_profile.php" method=post>
                <div class="box-body">
                <?
                  if(!isset($_POST['dosub'])){
                      $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccount($q['id']);
                      $c_u_json = json_encode($checkCreateUpdateHubspotAccount);
                      mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccount->vid' WHERE `mydsp_user_id`='$q[id]'");
                  }
                if(isset($_POST['dosub'])){

                $f_name = htmlspecialchars($_REQUEST['f_name'],ENT_QUOTES);
                $l_name = htmlspecialchars($_REQUEST['l_name'],ENT_QUOTES);
                $address = htmlspecialchars($_REQUEST['address'],ENT_QUOTES);
                $city = htmlspecialchars($_REQUEST['city'],ENT_QUOTES);
                $state = htmlspecialchars($_REQUEST['state'],ENT_QUOTES);
                $zip = htmlspecialchars($_REQUEST['zip'],ENT_QUOTES);
                $country = htmlspecialchars($_REQUEST['country'],ENT_QUOTES);
                $phone = htmlspecialchars($_REQUEST['phone'],ENT_QUOTES);
                $im_type = htmlspecialchars($_REQUEST['im_type'],ENT_QUOTES);
                $im_id = htmlspecialchars($_REQUEST['im_id'],ENT_QUOTES);
                $phoneRegex = '/^\+?[0-9]+(?:[\s.-][0-9]+)*$/';
                
                if($f_name=='' || $l_name=='' || $address=='' || $city=='' || $state=='' || $zip=='' || $country=='' || $phone=='' || $im_type=='' || $im_id==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>All fields are mandatory.</p>
                </div>';
                
                } else {
                  if(!preg_match($phoneRegex,$phone)){
                    echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="fa fa-warning"></i> Warning!</h4>
                    <p>Provide a valid phone number</p>
                    </div>';

                  }else{
                echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>Your profile information has been updated.</p>
                    </div>';
					mysql_query("UPDATE `users_profile` SET `f_name`='$f_name', `l_name`='$l_name', `address`='$address', `city`='$city', `state`='$state', `zip`='$zip', `country`='$country', `phone`='$phone', `im_type`='$im_type', `im_id`='$im_id' WHERE `username`='$user'");
				}
                
				$time = time();
				mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Profile changes','Your profile information on myDSP has been successfully updated.','info','$time','1')");

                $checkCreateUpdateHubspotAccount = checkCreateUpdateHubspotAccount($q['id']);
                $c_u_json = json_encode($checkCreateUpdateHubspotAccount);
                mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$q[id]'");

                    if($q['id']){
                      $im_id = htmlspecialchars($_REQUEST['im_id'],ENT_QUOTES);
                       $data['name'] = $user;
                       $data['address_street'] = $address;
                       $data['address_city'] = $city;
                       $data['address_state'] = $state;
                       $data['address_zip'] = $zip;
                       $data['address_country'] = $country;
                       $data['phone'] = $phone;

                       if($im_type == 'Skype'){
                        $data['skype_id'] = $im_id;
                       }elseif($im_type == 'MSN'){
                        $data['msn_id'] = $im_id;
                       }elseif($im_type == 'Yahoo'){
                        $data['yahoo_id'] = $im_id;
                       }elseif($im_type == 'Icq'){
                        $data['icq_id'] = $im_id;
                       }elseif($im_type == 'AIM'){
                        $data['aim_id'] = $im_id;
                       }
                       
                       
                      $yeesshhToken  =  creatToken();
                      $eurreekkaaToken  =  creatTokenEurreekka();

                      $file = fopen('signle_signin.log', 'a');

                      $findUserYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken&filters=search:".urlencode($q[email]),array());              
                      if($findUserYesshh->status == "OK"){
                        $yesshhID = key((array)$findUserYesshh->response);
                      }

                      $findUserEurreekkaa = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken&filters=search:".urlencode($q[email]),array());
                      if($findUserEurreekkaa->status == "OK"){
                        $eurreekkaaID = key((array)$findUserEurreekkaa->response);
                      }
 

                      if($yesshhID){
                        $userYesshh = httpPut("https://login.yeesshh.com/admin/api/Advertiser/$yesshhID?token=$yeesshhToken",$data);     
                        $yesshhID = $userYesshh->response->updated[0]; 
                        if($yesshhID){
                          fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')."_________________YEEESSSHHHH_UPDATE__________________ /n");
                          fwrite($file, "_________________INPUT_STARTS_________________ /n");
                          fwrite($file, print_r($data,1));
                          fwrite($file, "_________________INPUT_ENDS__________________ /n");
                          fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
                          fwrite($file, print_r($userYesshh,1));
                        }
                        
                      }

                      if($eurreekkaaID){
                        $usereurreekkaa = httpPut("https://login.eureekkaa.com/admin/api/Advertiser/$eurreekkaaID?token=$eurreekkaaToken",$data);
                        $eurreekkaaID = $usereurreekkaa->response->updated[0];
                        if($eurreekkaaID){
                          fwrite($file, " ________________ ".date('Y-m-d h:i:s')."_________________EUURREEKKAA_UPDATE__________________ /n");
                          fwrite($file, "_________________INPUT_STARTS_________________ /n");
                          fwrite($file, print_r($data,1));
                          fwrite($file, "_________________INPUT_ENDS__________________ /n");
                          fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
                          fwrite($file, print_r($usereurreekkaa,1));
                        }
                      }

                      fclose($file);

                    }

                }
                
                }
                ?>
                
                <div class="row form-group">
                <div class="col-md-4 cmntext">
                <label>Full name :</label>
                </div>
                <div class="col-md-4">
                <input type="text" name="f_name" class="form-control" placeholder="First name" value="<?=($_REQUEST['f_name']!=''?$_REQUEST['f_name']:$p[f_name]);?>">
                </div>
                <div class="col-md-4">
                <input type="text" name="l_name" class="form-control" placeholder="Last name" value="<?=($_REQUEST['l_name']!=''?$_REQUEST['l_name']:$p[l_name]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-4 cmntext">
                <label>Street address :</label>
                </div>
                <div class="col-md-4">
                <input type="text" name="address" class="form-control" placeholder="Street address" value="<?=($_REQUEST['address']!=''?$_REQUEST['address']:$p[address]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-4 cmntext">
                <label>City :</label>
                </div>
                <div class="col-md-4">
                <input type="text" name="city" class="form-control" placeholder="City" value="<?=($_REQUEST['city']!=''?$_REQUEST['city']:$p[city]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-4 cmntext">
                <label>State :</label>
                </div>
                <div class="col-md-4">
                <input type="text" name="state" class="form-control" placeholder="State" value="<?=($_REQUEST['state']!=''?$_REQUEST['state']:$p[state]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-4 cmntext">
                <label>ZIP / Postal code :</label>
                </div>
                <div class="col-md-4">
                <input type="text" name="zip" class="form-control" placeholder="ZIP" value="<?=($_REQUEST['zip']!=''?$_REQUEST['zip']:$p[zip]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-4 cmntext">
                <label>Country :</label>
                </div>
                <div class="col-md-4">
                <select name="country" id="country" class="form-control">

                          <option value="af" <?php if($p['country'] == "af"){ echo "selected"; }?> >Afghanistan</option>
                        
                          <option value="ax" <?php if($p['country'] == "ax"){ echo "selected"; }?> >Aland Islands</option>
                        
                          <option value="al" <?php if($p['country'] == "al"){ echo"selected"; }?>>Albania</option>
                        
                          <option value="dz" <?php if($p['country'] == "dz"){ echo"selected"; }?>>Algeria</option>
                        
                          <option value="as" <?php if($p['country'] == "as"){ echo"selected"; }?> >American Samoa</option>
                        
                          <option value="ad" <?php  if($p['country'] == "ad"){ echo"selected"; }?>>Andorra</option>
                        
                          <option value="ao" <?php  if($p['country'] == "ao"){ echo"selected"; }?>>Angola</option>
                        
                          <option value="ai" <?php  if($p['country'] == "ai"){ echo"selected"; }?>>Anguilla</option>
                        
                          <option value="ag" <?php  if($p['country'] == "ag"){ echo"selected"; }?>>Antigua and Barbuda</option>
                        
                          <option value="ar" <?php  if($p['country'] == "ar"){ echo"selected"; }?>>Argentina</option>
                        
                          <option value="am" <?php  if($p['country'] == "am"){ echo"selected"; }?>>Armenia</option>
                        
                          <option value="aw" <?php  if($p['country'] == "aw"){ echo"selected"; }?>>Aruba</option>
                        
                          <option value="au" <?php  if($p['country'] == "au"){ echo"selected"; }?>>Australia</option>
                        
                          <option value="at" <?php  if($p['country'] == "at"){ echo"selected"; }?>>Austria</option>
                        
                          <option value="az" <?php  if($p['country'] == "az"){ echo"selected"; }?>>Azerbaijan</option>
                        
                          <option value="bs" <?php  if($p['country'] == "bs"){ echo"selected"; }?>>Bahamas</option>
                        
                          <option value="bh" <?php  if($p['country'] == "bh"){ echo"selected"; }?>>Bahrain</option>
                        
                          <option value="bd" <?php  if($p['country'] == "bd"){ echo"selected"; }?>>Bangladesh</option>
                        
                          <option value="bb" <?php  if($p['country'] == "bb"){ echo"selected"; }?>>Barbados</option>
                        
                          <option value="by" <?php  if($p['country'] == "by"){ echo"selected"; }?>>Belarus</option>
                        
                          <option value="be" <?php  if($p['country'] == "be"){ echo"selected"; }?>>Belgium</option>
                        
                         <option value="bz" <?php  if($p['country'] == "bz"){ echo"selected"; }?>>Belize</option>
                        
                          <option value="bj" <?php  if($p['country'] == "bj"){ echo"selected"; }?>>Benin</option>
                        
                          <option value="bm" <?php  if($p['country'] == "bm"){ echo"selected"; }?>>Bermuda</option>
                        
                          <option value="bt" <?php  if($p['country'] == "bt"){ echo"selected"; }?>>Bhutan</option>
                        
                          <option value="bo" <?php  if($p['country'] == "bo"){ echo"selected"; }?>>Bolivia</option>
                        
                          <option value="ba" <?php  if($p['country'] == "ba"){ echo"selected"; }?>>Bosnia and Herzegovina</option>
                        
                          <option value="bw" <?php  if($p['country'] == "bw"){ echo"selected"; }?>>Botswana</option>
                        
                          <option value="bv" <?php  if($p['country'] == "bv"){ echo"selected"; }?>>Bouvet Island</option>
                        
                          <option value="br" <?php  if($p['country'] == "br"){ echo"selected"; }?>>Brazil</option>
                        
                          <option value="io" <?php if($p['country'] == "io"){ echo"selected"; }?>>British Indian Ocean Territory</option>
                        
                          <option value="bn" <?php  if($p['country'] == "bn"){ echo"selected"; }?>>Brunei Darussalam</option>
                        
                          <option value="bg" <?php  if($p['country'] == "bg"){ echo"selected"; }?>>Bulgaria</option>
                        
                          <option value="bf" <?php  if($p['country'] == "bf"){ echo"selected"; }?>>Burkina Faso</option>
                        
                          <option value="bi" <?php  if($p['country'] == "bi"){ echo"selected"; }?>>Burundi</option>
                        
                          <option value="kh" <?php  if($p['country'] == "kh"){ echo"selected"; }?>>Cambodia</option>
                        
                          <option value="cm" <?php  if($p['country'] == "cm"){ echo"selected"; }?>>Cameroon</option>
                        
                          <option value="ca" <?php  if($p['country'] == "ca"){ echo"selected"; }?>>Canada</option>
                        
                          <option value="cv" <?php  if($p['country'] == "cv"){ echo"selected"; }?>>Cape Verde</option>
                        
                          <option value="ky"  <?php  if($p['country'] == "kyf"){ echo"selected"; }?>>Cayman Islands</option>
                        
                          <option value="cf" <?php  if($p['country'] == "cf"){ echo"selected"; }?>>Central African Republic</option>
                        
                          <option value="td" <?php  if($p['country'] == "td"){ echo"selected"; }?>>Chad</option>
                        
                          <option value="cl" <?php  if($p['country'] == "cl"){ echo"selected"; }?>>Chile</option>
                        
                          <option value="cn" <?php  if($p['country'] == "cn"){ echo"selected"; }?>>China</option>
                        
                          <option value="cx" <?php  if($p['country'] == "cx"){ echo"selected"; }?>>Christmas Island</option>
                      
                          <option value="cc" <?php  if($p['country'] == "cc"){ echo"selected"; }?>>Cocos (Keeling) Islands</option>
                        
                          <option value="co" <?php  if($p['country'] == "co"){ echo"selected"; }?>>Colombia</option>
                        
                          <option value="km" <?php  if($p['country'] == "km"){ echo"selected"; }?>>Comoros</option>
                        
                          <option value="ck" <?php  if($p['country'] == "ck"){ echo"selected"; }?>>Cook Islands</option>
                        
                          <option value="cr" <?php  if($p['country'] == "cr"){ echo"selected"; }?> >Costa Rica</option>
                        
                          <option value="ci" <?php  if($p['country'] == "ci"){ echo"selected"; }?> >Cote D Ivoire</option>
                        
                          <option value="hr" <?php  if($p['country'] == "hr"){ echo"selected"; }?> >Croatia</option>
                        
                          <option value="cw" <?php  if($p['country'] == "cw"){ echo"selected"; }?>>Curacao</option>
                        
                          <option value="cy" <?php  if($p['country'] == "cy"){ echo"selected"; }?>>Cyprus</option>
                        
                          <option value="cz" <?php  if($p['country'] == "cz"){ echo"selected"; }?>>Czech Republic</option>
                        
                          <option value="dk" <?php  if($p['country'] == "dk"){ echo"selected"; }?>>Denmark</option>
                        
                          <option value="dj" <?php  if($p['country'] == "dj"){ echo"selected"; }?>>Djibouti</option>
                        
                          <option value="dm"  <?php  if($p['country'] == "dm"){ echo"selected"; }?>>Dominica</option>
                        
                          <option value="do" <?php  if($p['country'] == "do"){ echo"selected"; }?>>Dominican Republic</option>
                        




                          <option value="tp" <?php  if($p['country'] == "tp"){ echo"selected"; }?>>East Timor</option>
                        
                          <option value="ec" <?php if($p['country'] == "ec"){ echo"selected"; }?>>Ecuador</option>
                        
                          <option value="eg" <?php  if($p['country'] == "eg"){ echo"selected"; }?>>Egypt</option>


                        
                          <option value="sv" <?php  if($p['country'] == "sv"){ echo"selected"; }?>>El Salvador</option>
                        
                          <option value="gq" <?php  if($p['country'] == "gq"){ echo"selected"; }?>>Equatorial Guinea</option>
                   
                          <option value="er" <?php  if($p['country'] == "er"){ echo"selected"; }?>>Eritrea</option>
                        
                          <option value="ee" <?php  if($p['country'] == "ee"){ echo"selected"; }?>>Estonia</option>




                        
                          <option value="et" <?php  if($p['country'] == "et"){ echo"selected"; }?>>Ethiopia</option>
                        
                          <option value="fk" <?php  if($p['country'] == "fk"){ echo"selected"; }?>>Falkland Islands (Malvinas)</option>
                        
                          <option value="fo" <?php  if($p['country'] == "fo"){ echo"selected"; }?>>Faroe Islands</option>
                        
                          <option value="fj" <?php  if($p['country'] == "fj"){ echo"selected"; }?>>Fiji</option>
                        
                          <option value="fi" <?php  if($p['country'] == "fi"){ echo"selected"; }?>>Finland</option>
                        
                          <option value="fr" <?php  if($p['country'] == "fr"){ echo"selected"; }?>>France</option>
                        
                          <option value="fx" <?php if($p['country'] == "fx"){ echo"selected"; }?>>France, Metropolitan</option>
                        
                          <option value="gf" <?php  if($p['country'] == "gf"){ echo"selected"; }?>>French Guiana</option>
                        
                          <option value="pf" <?php  if($p['country'] == "pf"){ echo"selected"; }?>>French Polynesia</option>




                        
                          <option value="tf" <?php  if($p['country'] == "tf"){ echo"selected"; }?>>French Southern Territories</option>
                        
                          <option value="ga" <?php  if($p['country'] == "ga"){ echo"selected"; }?>>Gabon</option>
                        
                          <option value="gm" <?php  if($p['country'] == "af"){ echo"selected"; }?>>Gambia</option>
                        
                          <option value="ge" <?php  if($p['country'] == "ge"){ echo"selected"; }?>>Georgia</option>
                        
                          <option value="de" <?php  if($p['country'] == "de"){ echo"selected"; }?>>Germany</option>
                        
                          <option value="gh" <?php  if($p['country'] == "gh"){ echo"selected"; }?>>Ghana</option>
                        
                          <option value="gi" <?php  if($p['country'] == "gi"){ echo"selected"; }?>>Gibraltar</option>
                        
                          <option value="gr" <?php  if($p['country'] == "gr"){ echo"selected"; }?>>Greece</option>
                        
                          <option value="gl" <?php  if($p['country'] == "gl"){ echo"selected"; }?>>Greenland</option>
                        
                          <option value="gd" <?php  if($p['country'] == "gd"){ echo"selected"; }?>>Grenada</option>
                        
                          <option value="gp" <?php if($p['country'] == "gp"){ echo"selected"; }?>>Guadeloupe</option>
                        
                          <option value="gu" <?php  if($p['country'] == "gu"){ echo"selected"; }?>>Guam</option>
                        
                          <option value="gt"<?php  if($p['country'] == "gt"){ echo"selected"; }?>>Guatemala</option>
                        
                          <option value="gg"<?php  if($p['country'] == "gg"){ echo"selected"; }?>>Guernsey</option>
                        
                          <option value="gn"<?php  if($p['country'] == "gn"){ echo"selected"; }?>>Guinea</option>
                        
                          <option value="gw"<?php  if($p['country'] == "gw"){ echo"selected"; }?>>Guinea-Bissau</option>
                        
                          <option value="gy"<?php  if($p['country'] == "gy"){ echo"selected"; }?>>Guyana</option>
                        
                          <option value="ht"<?php  if($p['country'] == "ht"){ echo"selected"; }?>>Haiti</option>
                        
                          <option value="hm"<?php  if($p['country'] == "hm"){ echo"selected"; }?>>Heard Island and McDonald Islands</option>
                        
                          <option value="va"<?php  if($p['country'] == "va"){ echo"selected"; }?>>Holy See (Vatican City State)</option>
                        
                          <option value="hn"<?php  if($p['country'] == "hn"){ echo"selected"; }?>>Honduras</option>
                        
                          <option value="hk"<?php  if($p['country'] == "hk"){ echo"selected"; }?>>Hong Kong</option>
                        
                          <option value="hu"<?php  if($p['country'] == "hu"){ echo"selected"; }?>>Hungary</option>
                        
                          <option value="is"<?php  if($p['country'] == "is"){ echo"selected"; }?>>Iceland</option>
                        
                          <option value="in"<?php  if($p['country'] == "in"){ echo"selected"; }?>>India</option>
                        
                          <option value="id"<?php  if($p['country'] == "id"){ echo"selected"; }?>>Indonesia</option>
                        
                          <option value="iq"<?php  if($p['country'] == "iq"){ echo"selected"; }?>>Iraq</option>
                        
                          <option value="ie"<?php  if($p['country'] == "ie"){ echo"selected"; }?>>Ireland</option>
                        
                          <option value="im"<?php if($p['country'] == "im"){ echo"selected"; }?>>Isle of Man</option>
                        
                          <option value="il"<?php if($p['country'] == "il"){ echo"selected"; }?>>Israel</option>
                        
                          <option value="it"<?php if($p['country'] == "it"){ echo"selected"; }?>>Italy</option>
                        
                          <option value="jm"<?php if($p['country'] == "jm"){ echo"selected"; }?>>Jamaica</option>
                        
                          <option value="jp"<?php if($p['country'] == "jp"){ echo"selected"; }?>>Japan</option>
                        
                          <option value="je"<?php if($p['country'] == "je"){ echo"selected"; }?>>Jersey</option>
                        
                          <option value="jo"<?php if($p['country'] == "jo"){ echo"selected"; }?>>Jordan</option>
                        
                          <option value="kz"<?php if($p['country'] == "kz"){ echo"selected"; }?>>Kazakstan</option>
                        
                          <option value="ke"<?php if($p['country'] == "ke"){ echo"selected"; }?>>Kenya</option>
                        
                          <option value="ki"<?php if($p['country'] == "ki"){ echo"selected"; }?>>Kiribati</option>
                        
                          <option value="kr"<?php if($p['country'] == "kr"){ echo"selected"; }?>>Korea, Republic of</option>
                        
                          <option value="xk"<?php if($p['country'] == "xk"){ echo"selected"; }?>>Kosovo</option>
                        
                          <option value="kw"<?php if($p['country'] == "kw"){ echo"selected"; }?>>Kuwait</option>
                        
                          <option value="kg"<?php if($p['country'] == "kg"){ echo"selected"; }?>>Kyrgyzstan</option>
                        
                          <option value="la"<?php if($p['country'] == "la"){ echo"selected"; }?>>Lao Peoples Democratic Republic</option>
                        
                          <option value="lo"<?php if($p['country'] == "lo"){ echo"selected"; }?>>Laos</option>
                        
                          <option value="lv"<?php if($p['country'] == "lv"){ echo"selected"; }?>>Latvia</option>
                        
                          <option value="lb"<?php if($p['country'] == "lb"){ echo"selected"; }?>>Lebanon</option>
                        
                          <option value="ls"<?php if($p['country'] == "ls"){ echo"selected"; }?>>Lesotho</option>
                        
                          <option value="ly"<?php  if($p['country'] == "ly"){ echo"selected"; }?>>Libya</option>
                        
                          <option value="li"<?php  if($p['country'] == "li"){ echo"selected"; }?>>Liechtenstein</option>
                        
                          <option value="lt" <?php  if($p['country'] == "lt"){ echo"selected"; }?>>Lithuania</option>
                        
                          <option value="lu"<?php  if($p['country'] == "lu"){ echo"selected"; }?>>Luxembourg</option>
                        
                          <option value="mo"<?php  if($p['country'] == "mo"){ echo"selected"; }?>>Macau</option>
                        
                          <option value="mk"<?php  if($p['country'] == "mk"){ echo"selected"; }?>>Macedonia</option>
                        
                          <option value="mg"<?php  if($p['country'] == "mg"){ echo"selected"; }?>>Madagascar</option>
                        
                          <option value="mw"<?php  if($p['country'] == "mw"){ echo"selected"; }?>>Malawi</option>
                        
                          <option value="my"<?php  if($p['country'] == "my"){ echo"selected"; }?>>Malaysia</option>
                        
                          <option value="mv"<?php  if($p['country'] == "mv"){ echo"selected"; }?>>Maldives</option>
                        
                          <option value="ml"<?php  if($p['country'] == "ml"){ echo"selected"; }?>>Mali</option>
                        
                          <option value="mt"<?php  if($p['country'] == "mt"){ echo"selected"; }?>>Malta</option>
                        
                          <option value="mh"<?php  if($p['country'] == "mh"){ echo"selected"; }?>>Marshall Islands</option>
                        
                          <option value="mq"<?php  if($p['country'] == "mq"){ echo"selected"; }?>>Martinique</option>
                        
                          <option value="mr"<?php  if($p['country'] == "mr"){ echo"selected"; }?>>Mauritania</option>
                        
                          <option value="mu"<?php  if($p['country'] == "mu"){ echo"selected"; }?>>Mauritius</option>
                        
                          <option value="yt"<?php  if($p['country'] == "yt"){ echo"selected"; }?>>Mayotte</option>
                        
                          <option value="mx"<?php  if($p['country'] == "mx"){ echo"selected"; }?>>Mexico</option>
                        
                          <option value="fm"<?php  if($p['country'] == "fm"){ echo"selected"; }?>>Micronesia, Federated States of</option>
                        
                          <option value="md"<?php  if($p['country'] == "md"){ echo"selected"; }?>>Moldova, Republic of</option>
                        
                          <option value="mc"<?php  if($p['country'] == "mc"){ echo"selected"; }?>>Monaco</option>
                        
                          <option value="mn"<?php  if($p['country'] == "mn"){ echo"selected"; }?>>Mongolia</option>
                        
                          <option value="me"<?php  if($p['country'] == "me"){ echo"selected"; }?>>Montenegro</option>
                        
                          <option value="ms"<?php  if($p['country'] == "ms"){ echo"selected"; }?>>Montserrat</option>
                        
                          <option value="ma"<?php  if($p['country'] == "ma"){ echo"selected"; }?>>Morocco</option>
                        
                          <option value="mz"<?php  if($p['country'] == "mz"){ echo"selected"; }?>>Mozambique</option>
                        
                          <option value="mm"<?php  if($p['country'] == "mm"){ echo"selected"; }?>>Myanmar (Burma)</option>
                        
                          <option value="na"<?php  if($p['country'] == "na"){ echo"selected"; }?>>Namibia</option>
                        
                          <option value="nr"<?php  if($p['country'] == "nr"){ echo"selected"; }?>>Nauru</option>
                        
                          <option value="np"<?php  if($p['country'] == "np"){ echo"selected"; }?>>Nepal</option>
                        
                          <option value="nl"<?php  if($p['country'] == "nl"){ echo"selected"; }?>>Netherlands</option>
                        
                          <option value="an"<?php  if($p['country'] == "an"){ echo"selected"; }?>>Netherlands Antilles</option>
                        
                          <option value="nc"<?php if($p['country'] == "nc"){ echo"selected"; }?>>New Caledonia</option>
                        
                          <option value="nz"<?php  if($p['country'] == "nz"){ echo"selected"; }?>>New Zealand</option>
                        
                          <option value="ni"<?php  if($p['country'] == "ni"){ echo"selected"; }?>>Nicaragua</option>
                        
                          <option value="ne"<?php  if($p['country'] == "ne"){ echo"selected"; }?>>Niger</option>
                        
                          <option value="ng"<?php  if($p['country'] == "ng"){ echo"selected"; }?>>Nigeria</option>
                        
                          <option value="nu"<?php  if($p['country'] == "nu"){ echo"selected"; }?>>Niue</option>
                        
                          <option value="nf"<?php  if($p['country'] == "nf"){ echo"selected"; }?>>Norfolk Island</option>
                        
                          <option value="mp"<?php  if($p['country'] == "mp"){ echo"selected"; }?>>Northern Mariana Islands</option>
                        
                          <option value="no"<?php  if($p['country'] == "no"){ echo"selected"; }?>>Norway</option>
                        
                          <option value="om"<?php  if($p['country'] == "om"){ echo"selected"; }?>>Oman</option>
                        
                          <option value="ap"<?php  if($p['country'] == "ap"){ echo"selected"; }?>>Other Asia/Pacific</option>
                        
                          <option value="eu"<?php  if($p['country'] == "eu"){ echo"selected"; }?>>Other Europe</option>
                        
                          <option value="pk"<?php  if($p['country'] == "pk"){ echo"selected"; }?>>Pakistan</option>
                        
                          <option value="pw"<?php  if($p['country'] == "pw"){ echo"selected"; }?>>Palau</option>
                        
                          <option value="ps"<?php  if($p['country'] == "ps"){ echo"selected"; }?>>Palestinian Territory</option>
                        
                          <option value="pa"<?php  if($p['country'] == "pa"){ echo"selected"; }?>>Panama</option>
                        
                          <option value="pg"<?php  if($p['country'] == "pg"){ echo"selected"; }?>>Papua New Guinea</option>
                        
                          <option value="py"<?php  if($p['country'] == "py"){ echo"selected"; }?>>Paraguay</option>
                        
                          <option value="pe"<?php  if($p['country'] == "pe"){ echo"selected"; }?>>Peru</option>
                        
                          <option value="ph"<?php  if($p['country'] == "ph"){ echo"selected"; }?>>Philippines</option>
                        
                          <option value="pn"<?php  if($p['country'] == "pn"){ echo"selected"; }?>>Pitcairn Islands</option>
                        
                          <option value="pl"<?php  if($p['country'] == "pl"){ echo"selected"; }?>>Poland</option>
                        
                          <option value="pt"<?php  if($p['country'] == "pt"){ echo"selected"; }?>>Portugal</option>
                        
                          <option value="pr"<?php  if($p['country'] == "pr"){ echo"selected"; }?>>Puerto Rico</option>
                        
                          <option value="qa"<?php  if($p['country'] == "qa"){ echo"selected"; }?>>Qatar</option>
                        
                          <option value="re"<?php  if($p['country'] == "re"){ echo"selected"; }?>>Reunion</option>
                        
                          <option value="ro"<?php  if($p['country'] == "ro"){ echo"selected"; }?>>Romania</option>
                        
                          <option value="ru"<?php  if($p['country'] == "ru"){ echo"selected"; }?>>Russian Federation</option>
                        
                          <option value="rw"<?php  if($p['country'] == "rw"){ echo"selected"; }?>>Rwanda</option>
                        
                          <option value="sh"<?php  if($p['country'] == "sh"){ echo"selected"; }?>>Saint Helena</option>
                        
                          <option value="kn"<?php  if($p['country'] == "kn"){ echo"selected"; }?>>Saint Kitts and Nevis</option>
                        
                          <option value="lc" <?php  if($p['country'] == "lc"){ echo"selected"; }?>>Saint Lucilc/option>
                        
                          <option value="pm"<?php  if($p['country'] == "pm"){ echo"selected"; }?>>Saint Pierre and Miquelon</option>
                        
                          <option value="vc"<?php  if($p['country'] == "vc"){ echo"selected"; }?>>Saint Vincent and the Grenadines</option>
                        
                          <option value="ws"<?php  if($p['country'] == "ws"){ echo"selected"; }?>>Samoa</option>
                        
                          <option value="sm"<?php  if($p['country'] == "sm"){ echo"selected"; }?>>San Marino</option>
                        
                          <option value="st"<?php  if($p['country'] == "st"){ echo"selected"; }?>>Sao Tome and Principe</option>
                        
                          <option value="sa"<?php  if($p['country'] == "sa"){ echo"selected"; }?>>Saudi Arabia</option>
                        
                          <option value="sn"<?php  if($p['country'] == "sn"){ echo"selected"; }?>>Senegal</option>
                        
                          <option value="rs"<?php  if($p['country'] == "rs"){ echo"selected"; }?>>Serbia</option>
                        
                          <option value="sc"<?php  if($p['country'] == "sc"){ echo"selected"; }?>>Seychelles</option>
                        
                          <option value="sl" <?php  if($p['country'] == "sl"){ echo"selected"; }?> >Sierra Leone</option>
                        
                          <option value="sg" <?php  if($p['country'] == "sg"){ echo"selected"; }?>>Singapore</option>
                        
                          <option value="sk" <?php  if($p['country'] == "sk"){ echo"selected"; }?>>Slovakia</option>
                        
                          <option value="si" <?php  if($p['country'] == "si"){ echo"selected"; }?>>Slovenia</option>
                        
                          <option value="sb" <?php  if($p['country'] == "sb"){ echo"selected"; }?>>Solomon Islands</option>
                        
                          <option value="so" <?php  if($p['country'] == "so"){ echo"selected"; }?>>Somalia</option>
                        
                          <option value="za" <?php  if($p['country'] == "za"){ echo"selected"; }?>>South Africa</option>
                        
                          <option value="gs" <?php  if($p['country'] == "gs"){ echo"selected"; }?>>South Georgia and the South Sandwich Islands</option>
                        
                          <option value="es" <?php  if($p['country'] == "es"){ echo"selected"; }?>>Spain</option>
                        
                          <option value="lk" <?php  if($p['country'] == "lk"){ echo"selected"; }?>>Sri Lanka</option>
                        
                          <option value="sr" <?php  if($p['country'] == "sr"){ echo"selected"; }?>>Suriname</option>
                        
                          <option value="sj" <?php if($p['country'] == "sj"){ echo"selected"; }?>>Svalbard and Jan Mayen</option>
                        
                          <option value="sz" <?php  if($p['country'] == "sz"){ echo"selected"; }?>>Swaziland</option>
                        
                          <option value="se" <?php  if($p['country'] == "se"){ echo"selected"; }?>>Sweden</option>
                        
                          <option value="ch" <?php if($p['country'] == "ch"){ echo"selected"; }?>>Switzerland</option>
                        
                          <option value="tw" <?php  if($p['country'] == "tw"){ echo"selected"; }?>>Taiwan</option>
                        
                          <option value="tj" <?php  if($p['country'] == "tj"){ echo"selected"; }?>>Tajikistan</option>
                        
                          <option value="tz" <?php  if($p['country'] == "tz"){ echo"selected"; }?>>Tanzania, United Republic of</option>
                        
                          <option value="th" <?php if($p['country'] == "th"){ echo"selected"; }?>>Thailand</option>
                        
                          <option value="tl" <?php if($p['country'] == "tl"){ echo"selected"; }?>>Timor-Leste</option>
                        
                          <option value="tg" <?php if($p['country'] == "tg"){ echo"selected"; }?>>Togo</option>
                        
                          <option value="tk" <?php if($p['country'] == "tk"){ echo"selected"; }?>>Tokelau</option>
                        
                          <option value="to" <?php if($p['country'] == "to"){ echo"selected"; }?>>Tonga</option>
                        
                          <option value="tt" <?php if($p['country'] == "tt"){ echo"selected"; }?>>Trinidad and Tobago</option>
                        
                          <option value="tn" <?php if($p['country'] == "tn"){ echo"selected"; }?>>Tunisia</option>
                        
                          <option value="tr" <?php if($p['country'] == "tr"){ echo"selected"; }?>>Turkey</option>
                        
                          <option value="tm" <?php if($p['country'] == "tm"){ echo"selected"; }?>>Turkmenistan</option>
                        
                          <option value="tc" <?php if($p['country'] == "tc"){ echo"selected"; }?>>Turks and Caicos Islands</option>
                        
                          <option value="tv" <?php if($p['country'] == "tv"){ echo"selected"; }?>>Tuvalu</option>
                        
                          <option value="ug" <?php if($p['country'] == "ug"){ echo"selected"; }?>>Uganda</option>
                        
                          <option value="ua" <?php if($p['country'] == "ua"){ echo"selected"; }?>>Ukraine</option>
                        
                          <option value="ae" <?php if($p['country'] == "ae"){ echo"selected"; }?>>United Arab Emirates</option>
                        
                          <option value="gb" <?php if($p['country'] == "gb"){ echo"selected"; }?>>United Kingdom</option>
                        
                          <option value="us" <?php if($p['country'] == "us"){ echo"selected"; }?>>United States</option>
                        
                          <option value="uy" <?php if($p['country'] == "uy"){ echo"selected"; }?>>Uruguay</option>
                        
                          <option value="uz" <?php if($p['country'] == "uz"){ echo"selected"; }?>>Uzbekistan</option>
                        
                          <option value="vu" <?php  if($p['country'] == "vu"){ echo"selected"; }?>>Vanuatu</option>
                        
                          <option value="ve" <?php  if($p['country'] == "ve"){ echo"selected"; }?>>Venezuela</option>
                        
                          <option value="vn" <?php  if($p['country'] == "vn"){ echo"selected"; }?>>Vietnam</option>
                        
                          <option value="vg" <?php  if($p['country'] == "vg"){ echo"selected"; }?>>Virgin Islands, British</option>
                        
                          <option value="vi" <?php  if($p['country'] == "vi"){ echo"selected"; }?>>Virgin Islands, U.S.</option>
                        
                          <option value="wf" <?php  if($p['country'] == "wf"){ echo"selected"; }?>>Wallis and Futuna</option>
                        
                          <option value="eh" <?php  if($p['country'] == "eh"){ echo"selected"; }?>>Western Sahara</option>
                        
                          <option value="ye"  <?php  if($p['country'] == "ye"){ echo"selected"; }?>>Yemen</option>
                        
                          <option value="zm"  <?php  if($p['country'] == "zm"){ echo"selected"; }?>>Zambia</option>
                        
                        </select>
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-4 cmntext">
                <label>Phone number :</label>
                </div>
                <div class="col-md-4">
                <input type="text" name="phone" class="form-control" placeholder="Phone" value="<?=($_REQUEST['phone']!=''?$_REQUEST['phone']:$p[phone]);?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-4 cmntext">
                <label>IM :</label>
                </div>
                <div class="col-md-4">
                <select name="im_type" class="form-control select2">
                <option <? if($_REQUEST['im_type']=='Telegram'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='Telegram'){ echo 'selected'; } ?> value="Telegram">Telegram</option>
                <option <? if($_REQUEST['im_type']=='Wechat'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='Wechat'){ echo 'selected'; } ?> value="Wechat">Wechat</option>
                <option <? if($_REQUEST['im_type']=='Facebook'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='Facebook'){ echo 'selected'; } ?> value="Facebook">Facebook</option>
                <option <? if($_REQUEST['im_type']=='Whatspp'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='Whatspp'){ echo 'selected'; } ?> value="Whatspp">Whatspp</option>
                <option <? if($_REQUEST['im_type']=='Skype'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='Skype'){ echo 'selected'; } ?> value="Skype">Skype</option>
                <option <? if($_REQUEST['im_type']=='Yahoo'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='Yahoo'){ echo 'selected'; } ?> value="Yahoo">Yahoo</option>
                <option <? if($_REQUEST['im_type']=='Icq'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='Icq'){ echo 'selected'; } ?> value="Icq">Icq</option>
                <option <? if($_REQUEST['im_type']=='Qq'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='Qq'){ echo 'selected'; } ?> value="Qq">Qq</option>
                <option <? if($_REQUEST['im_type']=='MSN'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='MSN'){ echo 'selected'; } ?> value="MSN">MSN</option>
                <option <? if($_REQUEST['im_type']=='AIM'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='AIM'){ echo 'selected'; } ?> value="AIM">AIM</option>                
                <option <? if($_REQUEST['im_type']=='Other'){ echo 'selected'; } if($_REQUEST['im_type']=='' && $p[im_type]=='Other'){ echo 'selected'; } ?> value="Other">Other</option>                

                </select>                
                </div>
                <div class="col-md-4">
                <input type="text" name="im_id" class="form-control" placeholder="IM contact" value="<?=($_REQUEST['im_id']!=''?$_REQUEST['im_id']:$p[im_id]);?>">
                </div>
                </div>
                
				</div>
				<div class="box-footer" align=right>
					<button type="submit" name="dosub" class="btn btn-danger">Save changes</button>
				</div>
				</form>
              </div>
			
			</div>
			
			<div class="col-md-4">
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-lock fa-fw"></i> Change your password</h3>
                </div>
                <div class="box-body">
                <?
                if(isset($_POST['dosub2'])){

                $opass = htmlspecialchars($_REQUEST['opass'],ENT_QUOTES);
                $npass = htmlspecialchars($_REQUEST['npass'],ENT_QUOTES);
                $npass2 = htmlspecialchars($_REQUEST['npass2'],ENT_QUOTES);

                $uppercase = preg_match('@[A-Z]@', $npass);
                $lowercase = preg_match('@[a-z]@', $npass);
                $number    = preg_match('@[0-9]@', $npass);
                $specialChars = preg_match('@[^\w]@', $npass);

                
                if($opass==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Old password can not be blank.</p>
                </div>';
                } else if($npass==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>New password can not be blank.</p>
                </div>';
                } else if($npass2==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You have to retype the new password.</p>
                </div>';
                } else if($opass!=$q[password]){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>Incorrect old password.</p>
                </div>';
                } else if($npass!=$npass2){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>New password does not match.</p>
                </div>';
                }else if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($npass) < 8 ) {

                  echo '<div class="alert alert-warning alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">
                    &times;
                    </button>
                    <h4><i class="fa fa-warning"></i> Error!</h4> Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character.</div>'; 
      
              } else {
              

                    if($q['id']){
                      $data['name'] = $q['username'];
                      $data['email'] = $q['email'];
                      $data['login'] = $q['username'];
                      // $data['type'] = "DIRECT";
                      $data['read_only'] = false;
                      $data['password'] = $npass;
                      $data['password_repeat'] = $npass2; 

                       $validationError = '';
                                          
                    
                      $yeesshhToken  =  creatToken();
                      $eurreekkaaToken  =  creatTokenEurreekka();

                      $file = fopen('logs/signle_signin.log', 'a');

                      $findUserYesshh = httpGet("https://login.yeesshh.com/admin/api/Advertiser?token=$yeesshhToken&filters=search:".urlencode($q[email]),array());              
                      if($findUserYesshh->status == "OK"){
                        $yesshhID = key((array)$findUserYesshh->response);
                      }

                      $findUserEurreekkaa = httpGet("https://login.eureekkaa.com/admin/api/Advertiser?token=$eurreekkaaToken&filters=search:".urlencode($q[email]),array());
                      if($findUserEurreekkaa->status == "OK"){
                        $eurreekkaaID = key((array)$findUserEurreekkaa->response);
                      }
 

                      if($yesshhID){
                        $userYesshh = httpPut("https://login.yeesshh.com/admin/api/Advertiser/$yesshhID?token=$yeesshhToken",$data);    

                         if($userYesshh->status == 'Error'){
                          $validationError = $userYesshh->message;   
                        }else{
                          $yesshhID = $userYesshh->response->updated[0]; 
                          if($yesshhID){
                            fwrite($file, "/n/n/n  ________________ ".date('Y-m-d h:i:s')."_________________YEEESSSHHHH_UPDATE__________________ /n");
                            fwrite($file, "_________________INPUT_STARTS_________________ /n");
                            fwrite($file, print_r($data,1));
                            fwrite($file, "_________________INPUT_ENDS__________________ /n");
                            fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
                            fwrite($file, print_r($userYesshh,1));
                          }
                        }
                      }

                      if($eurreekkaaID){
                        $usereurreekkaa = httpPut("https://login.eureekkaa.com/admin/api/Advertiser/$eurreekkaaID?token=$eurreekkaaToken",$data);

                        if($usereurreekkaa->status == 'Error'){
                          $validationError = $usereurreekkaa->message;   
                        }else{
                          $eurreekkaaID = $usereurreekkaa->response->updated[0];
                          if($eurreekkaaID){
                            fwrite($file, " ________________ ".date('Y-m-d h:i:s')."_________________EUURREEKKAA_UPDATE__________________ /n");
                            fwrite($file, "_________________INPUT_STARTS_________________ /n");
                            fwrite($file, print_r($data,1));
                            fwrite($file, "_________________INPUT_ENDS__________________ /n");
                            fwrite($file, "_________________RESPONSE_STARTS__________________ /n");
                            fwrite($file, print_r($usereurreekkaa,1));
                          }
                        }
                      }

                      fclose($file);
                    }

                    if(!$validationError){
                        $user_id = $q['id'];
                        if(isset($user_id)){
                            $deleteeurrekka = mysql_query("delete FROM  `eurreka_outh_tokens` WHERE `user_id`='$user_id' ");
                            $deleteyeesshh = mysql_query("delete FROM  `yessh_outh_tokens` WHERE `user_id`='$user_id' ");
                        }

                        echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>Your password has been updated.</p>
                </div>';
                        mysql_query("UPDATE `users` SET `password`='$npass' WHERE `username`='$user'");
                        $time = time();
                        mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Password change','The password of your myDSP account has been changed.','warning','$time','1')");
                    }else{
                             echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                      <h4><i class="fa fa-warning"></i> Warning!</h4>
                      <p>'.$validationError.'</p>
                      </div>';
                    }
                }
                
                }
                ?>

					<form method=post action="account_profile.php">
		                <div class="row form-group">
		                <div class="col-md-12">
							<input type="password" class="form-control" placeholder="Old password" name="opass">
						</div>
						</div>
		                <div class="row form-group">
		                <div class="col-md-12">
							<input type="password" class="form-control" placeholder="New password" name="npass">
						</div>
						</div>
		                <div class="row form-group">
		                <div class="col-md-12">
							<input type="password" class="form-control" placeholder="Retype new password" name="npass2">
						</div>
						</div>
		                <div class="row form-group">
		                <div class="col-md-12" align=right>
							<button type="submit" name="dosub2" class="btn btn-danger">Save password</button>
						</div>
						</div>
					</form>
                </div>
               </div>
			</div>



          </div><!-- /.row -->
          


          </section><!-- /.content -->
        </div><!-- /.container -->

      </div><!-- /.content-wrapper -->
      <footer class="main-footer">
        <div class="container">
	        Copyright protected &copy; 2010-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
        </div><!-- /.container -->
      </footer>
    </div><!-- ./wrapper -->

    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <script src="dist/js/app.min.js" type="text/javascript"></script>	
	<script src="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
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
	$("select").select2();
	</script>
	<script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
    </script>

  </body>
</html>
