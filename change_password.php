<?
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/

require_once 'config.php';
require_once 'function.php';

if(!(isset($_COOKIE['PuTChangePass']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTChangePass']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTChangePass']);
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
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><? if($page_title=='') { echo 'Account password has expired


'; } else { echo $page_title; } ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <? if($page_description!=''){ ?>
  <meta itemprop="description" content="<?=$page_description;?>">
  <? } ?>
  <link rel="icon" type="image/png" href="images/favicon.png">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
  <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css"> -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">

  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&family=Work+Sans:wght@600;700&display=swap" rel="stylesheet">
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-2');
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->

<!-- Start of HubSpot Embed Code -->
<!-- <script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/4458590.js"></script> -->
<!-- End of HubSpot Embed Code -->
</head>
<body itemscope itemtype="https://schema.org/WebPage">



<style>
  .registerform i {
    position: absolute;
    top: 28px;
    right: 11px;

  }
   .one-line { border-radius:1px; box-shadow:0px 0px 0px #fff; padding: 6px 12px 6px 12px; height:auto; border: 1px solid #e0e0e0; font-size:14px;box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075); }
  .registerform label {
      font-weight: 300;
      display: block;
      margin: 0;
      font-size: 14px;
      color: #000;
  }
   p { font-size:14px !important;color:#838181; font-weight:400; }
   h9 { color:#333; font-weight:bold;line-height:20px;margin-bottom:10px; font-size:16px;font-weight: 600; display:block;}
   
   .or span { position:absolute; padding:5px 10px;background:#fff; margin-top:-15px; margin-left:-20px;font-size: 12px;}
   .btn { border-radius:0px; }
   body {
        font-family: 'Roboto', sans-serif;
      font-size: 16px;
      line-height: 20px;
      background-image: url(images/bg_register.jpg);
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
  }
  h1, h2, h3, h4, h5, h6 {
      font-family: 'Work Sans', sans-serif;
      font-weight: 600;
      color: #000;
      letter-spacing: 0;
  }
  h4 {
      font-size: 24px;
      line-height: 30px;
  } 
   html { background:transparent !important; }
   .registermain {
      padding: 40px 20px;
      min-height: 100vh;
      display: flex;
      align-items: center;
  }
   .or p{
    font-size: 12px!important;
    margin-bottom: 0px;
   }
   .or p a{
    text-decoration: underline;
   }
   .formdiv {
      max-width: 600px;
      background: #fff;
      border-radius: 15px;
      padding: 30px 40px;
      margin: 0 auto;
  }
     .logo-div{
        display: inline-block;
            margin-bottom: 15px;
     }
     .crtbtn{
        border-radius: 3px;
        background-color: #4bb9e6;
          border-color: #4bb9e6;
          color: #FFFFFF;
          padding: 7px 12px;
          font-size: 14px;
          width: 100%;
           border-radius: 3px;
            border: 1px solid #fff;
     }
     .crtbtn:hover{
        background-color: #1fa7df;
          border-color: #1ea1d6;
          color: #FFFFFF;
          border: 1px solid #fff;
     }
     a,a:hover {
        color: #2ec4d5;
    }
     .crtbtnwht {
        background: #fff;
        border: none;
        color: #555;
        font-size: 14px;
        padding: 5px 10px;
        width: 100%;
        border-radius: 3px;
        font-weight: 300;
    }
     .crtbtnwht:active{
         outline: 0!important;
      }
      .crtbtnwht:focus{
         outline: 0!important;
      }
    input:internal-autofill-selected {
      background-color: rgb(232, 240, 254) !important;
      background-image: none !important;
      color: rgb(0, 0, 0) !important;
    }
    .hmthreebox{
      padding: 10px 0 20px;
    }
    .hmthreebox .row{
      margin-left: -5px;
      margin-right: -5px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    .hmthreebox .hmcmnboxcol{
      width: 100%;
      max-width: 338px;
      padding-left: 5px;
      padding-right: 5px;
      padding-bottom: 15px;
    }
    .hmcmnbox {
        width: 100%;
        height: 164px;
        padding: 20px;
        background: #333;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 24px;
        line-height: 30px;
        color: #fff;
        font-weight: 700;
        text-align: center;
        cursor: pointer;
        transform: scale(1);
        transition: all ease 0.6s;
        flex-direction: column;
    }
    .hmcmnbox2{
      justify-content: space-between;
    }
    .hmcmnbox span{
      display: contents;
        font-size: 16px;
        line-height: 22px;
    }
    .hmcmnbox span.agrsvmat {
        font-size: 13px;
    }
    .btmtxt span {
        display: block;
    }
    .hmthreebox .hmcmnboxcol:hover .hmcmnbox{
      transform: scale(1.1);
    }
    .hmthreebox a,
    .hmthreebox a:hover{
      color: #fff;
      text-decoration: none;
    }
    .hmcmnbox1{
      background: #4ac4d3;
    }
    .hmcmnbox3{

        background: #f13148;
      }
    .hmcmnbox2{

      background: #fbb216;
    }

    /*.formSection{
      display: none;
    }*/
    .registerform input[type="text"],
    .registerform input[type="email"],
    .registerform input[type="password"],
    .registerform select {
        height: 32px;
        background-color: #f2f2f2;
        border-radius: 6px;
        font-style: inherit;
        width: 100%;
        border: none;
        font-weight: 300;
        font-size: 14px;
        padding: 0 10px;
        color: #c2c2c2;
        box-shadow: none;
    }
    input:focus{
      box-shadow: none;
      outline: none;
    }
    .registerform select {
        background-image: url(./images/black-half.png);
        background-repeat: no-repeat;
        background-position: right 10px center;
        -webkit-appearance: none;
        appearance: none;
    }
    .registerform input:focus,
    .registerform select:focus {
        color: #000;
    }
    .registerform .checkboxstyle {
      display: block;
      position: relative;
      padding-left: 25px;
      margin-bottom: 12px;
      cursor: pointer;
      font-size: 12px;
      line-height: 18px;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      
    }
    .checkboxstyle strong{
      font-weight: 500;
    }
    .checkboxstyle input {
      position: absolute;
      opacity: 0;
      cursor: pointer;
      height: 0;
      width: 0;
    }
    .registerform .checkboxstyle label::before,
    .checkbox label::before{
      display: none !important;
    }
    .checkmark {
        position: absolute;
        top: 0;
        left: 0;
        height: 17px;
        width: 17px;
        border: 1px solid #1c86d3;
        border-radius: 3px;
    }
    .checkboxstyle input:checked ~ .checkmark {
      background-color: #2196F3;
    }
    .checkmark:after {
      content: "";
      position: absolute;
      display: none;
    }
    .checkboxstyle input:checked ~ .checkmark:after {
      display: block;
    }
    .checkboxstyle .checkmark:after {
        left: 5px;
        top: 2px;
        width: 5px;
        height: 10px;
        border: solid white;
        border-width: 0 2px 2px 0;
        -webkit-transform: rotate(45deg);
        -ms-transform: rotate(45deg);
        transform: rotate(45deg);
    }
    .checkboxstyle strong a {
        color: #000;
    }
    .registerform .btn.crtbtn {
        font-size: 18px;
        font-weight: 600;
        font-family: 'Work Sans', sans-serif;
        padding: 9px 33px;
        box-shadow: 2px 2px 8px rgba(0,0,0,0.2);
        background: #ffbe00;
        color: #fff;
        display: inline-block;
        border-radius: 4px;
        cursor: pointer;
        border: none;
    }
    .registerform .btns ul {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }
    .registerform .btns ul li:last-child {
        margin-left: 10px;
    }
    li{
      list-style: none;
    }
    .registerform .row{
      margin: 0 -7px;
    }
    .registerform .row > div {
        padding: 0 7px;
    }
    .registerform .btn.crtbtn:focus {
        outline: none;
    }
    .alert h4 {
        margin-top: 0;
        color: inherit;
        font-size: 14px;
        display: inline-block;
        margin: 0 2px 0 0px;
        line-height: 20px;
    }
    .alert {
        padding: 10px;        
        font-size: 14px;
    }
    .form-group input[type="password"]{
          padding-right: 35px;
      }
    @media(max-width: 575px){

      .registermain{
        padding: 40px 0; 
      }
      .hmthreebox{
        padding-bottom: 0;
      }
      .hmcmnbox{
        height: auto;
        padding: 40px 20px;
      }
      .btmtxt{
        padding-top: 15px;
      }
      .formdiv {
          padding: 30px 20px;
      }
      .registerform .btns ul {
          flex-direction: column;
      }
      .registerform .btns ul li:first-child{
          margin-bottom: 10px;
      }

    }

    @media(max-width: 575px){

      .hmcmnbox{
        font-size: 20px;
        line-height: 26px;
      }

    }

</style>

  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<div class="registermain">  
<div class="container" id="contentcontainer">

    <div class="formdiv">
                <?
                if(isset($_POST['dosub2'])){
                  

                  // echo "here";exit;
                // $opass = htmlspecialchars($_REQUEST['opass'],ENT_QUOTES);
                $npass = htmlspecialchars($_REQUEST['npass'],ENT_QUOTES);
                $npass2 = htmlspecialchars($_REQUEST['npass2'],ENT_QUOTES);

                $uppercase = preg_match('@[A-Z]@', $npass);
                $lowercase = preg_match('@[a-z]@', $npass);
                $number    = preg_match('@[0-9]@', $npass);
                $specialChars = preg_match('@[^\w]@', $npass);
                // echo strlen($npass);exit;
                // if($opass==''){
                // echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                // <h4><i class="fa fa-warning"></i> Warning!</h4>
                // <p>Old password can not be blank.</p>
                // </div>';
                // } else 
                if($npass==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>New password can not be blank.</p>
                </div>';
                } else if($npass2==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You have to retype the new password.</p>
                </div>';
                } else if($npass!=$npass2){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>New password does not match.</p>
                </div>';
                }
                else if(strlen($npass)>'32') { 
                  echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>><h4><i class="fa fa-warning"></i> Error!</h4> Password must be between 8 and 32 characters</div>'; 
                }else if(strlen($npass)<'5'){
                                  echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4><i class="fa fa-warning"></i> Error!</h4> Password must be between 8 and 32 characters</div>'; 
                }else if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($npass) < 8 ) {

                  echo '<div class="alert alert-warning alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">
                    &times;
                    </button>
                    <h4><i class="fa fa-warning"></i> Error!</h4> Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character.</div>'; 
      
              }else {


                    if($q['id']){
                      // $data['name'] = $q['username'];
                      // $data['email'] = $q['email'];
                      // $data['login'] = $q['username'];
                      // $data['type'] = "DIRECT";
                      // $data['read_only'] = false;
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

                        if($userYesshh->status == 'Error'){
                          $validationError = $userYesshh->message;   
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


                mysql_query("UPDATE `users` SET `password`='$npass' WHERE `username`='$user'");
                $time = time();
                mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Password change','The password of your myDSP account has been changed.','warning','$time','1')");
        
                      echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>Your password has been updated.Please <a href="logout.php"><span class="btn btn-warning">Click here</span></a> to login</p>
                </div>';
                    }else{
                       echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>'.$validationError.'</p>
                </div>';
                    }
                }
                
                }
                ?>
          <div class="formSection registerform">
              <div class="text-center">
                <img src="images/yeesshh-logo.png" alt="logo-image" class="logo-div" />
                <h4>Password Expired!</h4>
              </div>
					<form method=post action="change_password.php">
		                <div class="row form-group">
		                <div class="col-md-12">
                     <?php if($q['password'] == "NEEDSTOBECHANGED") { ?>
                      This user account’s password has expired. The password must change in order to logon.
                      Please update the password or contact your account manager for support.
                     
                      <br>
                      <br>
                     <?php } ?>
							<!-- <input type="password" class="form-control" placeholder="Old password" name="opass"> -->
						</div>
						</div>

            <fieldset>  

                <div class="form-group" style="position:relative;margin-bottom:15px;">  
                  <label>New Password</label>                        
                            <input type="password" name="npass" id="password" class="form-control one-line password" placeholder="New password">
                            <i class="far fa-eye" id="togglePassword"></i>
                </div>
                <div class="form-group" style="position:relative;margin-bottom:15px;">  
                  <label>Confirm Password</label>                        
                            <input type="password" name="npass2" id="password" class="form-control one-line password" placeholder="Retype new password">
                            <i class="far fa-eye" id="togglePassword"></i>
                </div>

                <div class="form-group btns">
              <ul>
                <li>
                   <button type="submit" name=dosub2 class="btn crtbtn btn-lg btn-block">Update password</button>
                </li>
            
              </ul>
            </div>
            </fieldset>
		      
					</form>
      </div>  
  </div>  
</div>

    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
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
    </script>

  </body>
</html>
