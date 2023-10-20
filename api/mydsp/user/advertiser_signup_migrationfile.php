<?php
/**
 * Template Name: advertiser_signup
 * 
 *
*/

$manualpaid="";
$cookiename = "lp_visited";
/* Set time interval of 24 hours */
$time = time() + (60 * 60 * 24);
setcookie($cookiename, "push", $time , "/", ".yeesshh.com");
$manualpaid = $_COOKIE['manualpaid'];



if($manualpaid == ''){
  
    if(isset($_GET['utm_medium']) && isset($_GET['utm_source']) && isset($_GET['utm_campaign']) && isset($_GET['gclid'])){
          $manualpaid = "manualpaid";
          $manualpaidvalue = $_GET['utm_campaign'];
          $time = time() + (60*60*24*30);
          setcookie($manualpaid, $manualpaidvalue , $time , "/", ".yeesshh.com");
          $manualpaid = $manualpaidvalue;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Landing</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/push/assets/css/font-awesome.min.css">
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/push/assets/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/push/assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Start of HubSpot Embed Code -->
    <script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/4458590.js"></script>
    <!-- End of HubSpot Embed Code -->
<!-- Global site tag (gtag.js) - Google Ads: 471447742-->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-471447742"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-471447742');
</script>    
<!-- Event snippet for Sign Up - Submitted conversion page
In your html page, add the snippet and call gtag_report_conversion when someone clicks on the chosen link or button. -->
<script>
    
		function gtag_report_conversion(url) {
			console.log("inside grc");
						var callback = function () {
					 
							if (typeof(url) != 'undefined') {     
								window.location = url;
							}
						};
						gtag('event', 'conversion', {
								'send_to': 'AW-471447742/OeRHCKe0s-sBEL7x5uAB',
								'transaction_id': '',
								'event_callback': callback
						});
						return false;
		}

</script>

<style type="text/css">    
    html,
    body,
    .pushnewhgtech{
      height: 100%;
    }
    .form-group .fa-eye{
        font-size: 16px;
        position: absolute;
        top: 28px;
        right: 18px;
    }
    .form-group input[type="password"]{
        padding-right: 35px;
    }
    @media(max-width: 1600px){

  html,body
  .pushnewhgtech{
    height: 100%;
  }
  .highreach.pt140{
    padding-top: 10px;

  }

}



</style>


</head>
<body>

    <!-- Start Main Banner -->
    
        <!-- End Header -->

        <!-- Start Banner Content -->
  
        <!-- End Banner Content -->

    <!-- End Main Banner -->

    <!-- Start Ads -->
   
    <!-- End Ads -->


    <!-- Start Advertise -->
   
    <!-- End Advertise -->

    <!-- Start We Are Where -->
  
    <!-- End We Are Where -->

    <!-- Start Device Service -->

    <!-- Endf Device Service -->    

    <!-- Start High Reach -->
    <div class="highreach pushnewhgtech clrwhite text-center pb80 pt140">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">  
                    <div class="registerform text-left clrblack">
                    	<div style="text-align: center;"class="logo">
						<a href="/login_migrationfile.php"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 47.66"><defs><style>.cls-1{fill:#ffc000;}.cls-2{fill:#2ec4d5;}</style></defs><title>logo_yeesshh</title><g id="Capa_2" data-name="Capa 2"><g id="Header"><g id="logo_yeesshh"><path class="cls-1" d="M9.25,38.45l.62-1.51L1.54,16a7.92,7.92,0,0,1-.77-2.63,3.14,3.14,0,0,1,.44-1.61,3.35,3.35,0,0,1,1.23-1.19,3.26,3.26,0,0,1,1.63-.45A2.66,2.66,0,0,1,6.28,11a8.72,8.72,0,0,1,1.31,2.67l5.73,16.67,5.44-15.5a26.29,26.29,0,0,1,1.16-3A3.52,3.52,0,0,1,21,10.44a3.09,3.09,0,0,1,1.64-.37,2.92,2.92,0,0,1,1.48.41,2.88,2.88,0,0,1,1.09,1.1,3,3,0,0,1,.39,1.47c-.07.31-.18.76-.33,1.34s-.33,1.16-.54,1.76L15.93,39.27a27,27,0,0,1-2.24,4.79,7.18,7.18,0,0,1-2.89,2.66A10.48,10.48,0,0,1,6,47.66,11.75,11.75,0,0,1,1.49,47,2.35,2.35,0,0,1,0,44.65a2.32,2.32,0,0,1,.71-1.8,3.05,3.05,0,0,1,2.09-.63,3.84,3.84,0,0,1,1.07.15A5,5,0,0,0,5,42.52a4.05,4.05,0,0,0,1.83-.35A3.21,3.21,0,0,0,8,41,18.81,18.81,0,0,0,9.25,38.45Z"/><path class="cls-2" d="M48.77,25.5H35.52a9.07,9.07,0,0,0,.93,4.07,6.26,6.26,0,0,0,5.72,3.55,8.12,8.12,0,0,0,2.22-.29,7.1,7.1,0,0,0,2-.89,15.75,15.75,0,0,0,1.74-1.3c.53-.47,1.21-1.09,2.06-1.89a2.18,2.18,0,0,1,1.48-.44,2.45,2.45,0,0,1,1.69.57A2,2,0,0,1,54,30.49a4.36,4.36,0,0,1-.72,2.14A8.59,8.59,0,0,1,51.07,35a12.62,12.62,0,0,1-3.65,1.88,15.89,15.89,0,0,1-5.05.74q-6.52,0-10.15-3.72T28.6,23.79a16.73,16.73,0,0,1,.9-5.57,12.18,12.18,0,0,1,2.6-4.4A11.32,11.32,0,0,1,36.32,11a15.18,15.18,0,0,1,5.55-1,13.19,13.19,0,0,1,6.82,1.68A11,11,0,0,1,52.94,16a11.4,11.4,0,0,1,1.41,5.4c0,1.71-.48,2.81-1.46,3.31A9.06,9.06,0,0,1,48.77,25.5ZM35.52,21.66H47.8a8.22,8.22,0,0,0-1.87-5.2,5.6,5.6,0,0,0-4.28-1.72,5.43,5.43,0,0,0-4.15,1.74A8.73,8.73,0,0,0,35.52,21.66Z"/><path class="cls-2" d="M79,25.5H65.71a9.07,9.07,0,0,0,.93,4.07,6.26,6.26,0,0,0,5.72,3.55,8.12,8.12,0,0,0,2.22-.29,7.1,7.1,0,0,0,2-.89,15.75,15.75,0,0,0,1.74-1.3c.53-.47,1.21-1.09,2.06-1.89a2.19,2.19,0,0,1,1.49-.44,2.44,2.44,0,0,1,1.68.57,2,2,0,0,1,.65,1.61,4.36,4.36,0,0,1-.72,2.14A8.59,8.59,0,0,1,81.26,35a12.62,12.62,0,0,1-3.65,1.88,15.89,15.89,0,0,1-5,.74q-6.53,0-10.14-3.72t-3.63-10.1a16.73,16.73,0,0,1,.9-5.57,12.18,12.18,0,0,1,2.6-4.4A11.32,11.32,0,0,1,66.51,11a15.18,15.18,0,0,1,5.55-1,13.19,13.19,0,0,1,6.82,1.68A11,11,0,0,1,83.13,16a11.4,11.4,0,0,1,1.41,5.4c0,1.71-.48,2.81-1.46,3.31A9,9,0,0,1,79,25.5ZM65.71,21.66H78a8.22,8.22,0,0,0-1.88-5.2,5.6,5.6,0,0,0-4.28-1.72,5.43,5.43,0,0,0-4.15,1.74A8.73,8.73,0,0,0,65.71,21.66Z"/><path class="cls-2" d="M112.06,28.75a8.3,8.3,0,0,1-1.37,4.8,8.37,8.37,0,0,1-4,3,18,18,0,0,1-6.49,1,15.72,15.72,0,0,1-6.25-1.12,9,9,0,0,1-3.84-2.79,5.62,5.62,0,0,1-1.24-3.36,2.61,2.61,0,0,1,.79-1.91,2.72,2.72,0,0,1,2-.79,2.34,2.34,0,0,1,1.64.52,5.6,5.6,0,0,1,1.09,1.46,7.28,7.28,0,0,0,2.49,2.7,7.49,7.49,0,0,0,4,.9,5.65,5.65,0,0,0,3.33-.91,2.54,2.54,0,0,0,1.31-2.07,2.81,2.81,0,0,0-1.35-2.6,16.82,16.82,0,0,0-4.46-1.57A36.6,36.6,0,0,1,94,24.25a9.41,9.41,0,0,1-3.51-2.52,5.74,5.74,0,0,1-1.32-3.84A6.8,6.8,0,0,1,90.35,14a8.3,8.3,0,0,1,3.58-2.89,13.74,13.74,0,0,1,5.72-1.08,18.56,18.56,0,0,1,4.73.55,11.9,11.9,0,0,1,3.5,1.46,7.31,7.31,0,0,1,2.13,2,4,4,0,0,1,.73,2.19,2.52,2.52,0,0,1-.78,1.91,3.07,3.07,0,0,1-2.22.74,2.71,2.71,0,0,1-1.78-.59,12.09,12.09,0,0,1-1.67-1.79A6.22,6.22,0,0,0,102.48,15a5.79,5.79,0,0,0-2.83-.59,5.55,5.55,0,0,0-3.05.78,2.28,2.28,0,0,0-1.22,2,2.11,2.11,0,0,0,.9,1.75A7.46,7.46,0,0,0,98.68,20c1,.29,2.4.66,4.17,1.09A22.21,22.21,0,0,1,108,22.92a8.58,8.58,0,0,1,3,2.52A5.63,5.63,0,0,1,112.06,28.75Z"/><path class="cls-2" d="M139.59,28.75a8.29,8.29,0,0,1-1.36,4.8,8.37,8.37,0,0,1-4,3,18,18,0,0,1-6.49,1,15.72,15.72,0,0,1-6.25-1.12,9.05,9.05,0,0,1-3.85-2.79,5.68,5.68,0,0,1-1.24-3.36,2.61,2.61,0,0,1,.8-1.91,2.72,2.72,0,0,1,2-.79,2.34,2.34,0,0,1,1.64.52,5.6,5.6,0,0,1,1.09,1.46,7.28,7.28,0,0,0,2.49,2.7,7.49,7.49,0,0,0,4,.9,5.67,5.67,0,0,0,3.33-.91A2.54,2.54,0,0,0,133,30.24a2.8,2.8,0,0,0-1.36-2.6,16.59,16.59,0,0,0-4.45-1.57,36.6,36.6,0,0,1-5.69-1.82A9.33,9.33,0,0,1,118,21.73a5.74,5.74,0,0,1-1.32-3.84A6.8,6.8,0,0,1,117.89,14a8.3,8.3,0,0,1,3.58-2.89,13.74,13.74,0,0,1,5.72-1.08,18.56,18.56,0,0,1,4.73.55,11.9,11.9,0,0,1,3.5,1.46,7.31,7.31,0,0,1,2.13,2,4.08,4.08,0,0,1,.73,2.19,2.52,2.52,0,0,1-.78,1.91,3.07,3.07,0,0,1-2.22.74,2.71,2.71,0,0,1-1.78-.59,12.09,12.09,0,0,1-1.67-1.79A6.22,6.22,0,0,0,130,15a5.81,5.81,0,0,0-2.83-.59,5.55,5.55,0,0,0-3,.78,2.28,2.28,0,0,0-1.22,2,2.11,2.11,0,0,0,.9,1.75,7.46,7.46,0,0,0,2.4,1.13c1,.29,2.4.66,4.17,1.09a22.21,22.21,0,0,1,5.15,1.83,8.45,8.45,0,0,1,3,2.52A5.56,5.56,0,0,1,139.59,28.75Z"/><path class="cls-2" d="M152,4.12v10a14.51,14.51,0,0,1,2.52-2.35,9,9,0,0,1,2.71-1.31,11.78,11.78,0,0,1,3.2-.43A9.48,9.48,0,0,1,165,11.16a7.82,7.82,0,0,1,3.14,3.18,7.82,7.82,0,0,1,1,2.71,22.31,22.31,0,0,1,.24,3.47v13a4.5,4.5,0,0,1-.93,3.08,3.15,3.15,0,0,1-2.46,1c-2.24,0-3.35-1.37-3.35-4.12V22.05a10.58,10.58,0,0,0-1-5c-.65-1.16-1.87-1.74-3.67-1.74a5.5,5.5,0,0,0-3.27,1,6.2,6.2,0,0,0-2.17,2.81,18.18,18.18,0,0,0-.54,5.38v9a4.53,4.53,0,0,1-.91,3.06,3.12,3.12,0,0,1-2.52,1.06q-3.35,0-3.34-4.12V4.12A4.67,4.67,0,0,1,146.05,1a3.08,3.08,0,0,1,2.47-1A3.16,3.16,0,0,1,151,1,4.55,4.55,0,0,1,152,4.12Z"/><path class="cls-1" d="M182.63,4.12v10a14.51,14.51,0,0,1,2.52-2.35,9.13,9.13,0,0,1,2.72-1.31,11.73,11.73,0,0,1,3.2-.43,9.51,9.51,0,0,1,4.58,1.09,7.88,7.88,0,0,1,3.14,3.18,7.81,7.81,0,0,1,1,2.71,21.07,21.07,0,0,1,.25,3.47v13a4.5,4.5,0,0,1-.93,3.08,3.16,3.16,0,0,1-2.47,1q-3.34,0-3.35-4.12V22.05a10.46,10.46,0,0,0-1-5c-.64-1.16-1.86-1.74-3.67-1.74a5.49,5.49,0,0,0-3.26,1,6.13,6.13,0,0,0-2.17,2.81,18.09,18.09,0,0,0-.55,5.38v9a4.58,4.58,0,0,1-.9,3.06,3.13,3.13,0,0,1-2.52,1.06q-3.35,0-3.35-4.12V4.12A4.61,4.61,0,0,1,176.74,1a3.07,3.07,0,0,1,2.47-1,3.18,3.18,0,0,1,2.52,1A4.6,4.6,0,0,1,182.63,4.12Z"/></g></g></g></svg></a>
						<h3 style="font-size:25px;line-height:30px;color:#000;padding-top: 10px;">Create an Advertiser Accounts</h3>
				        </div>
                      <form id="rgisterform" method="post">
                         
                          <div class="errorList">
                          </div>
                          <div class="sucesssShow"></div>
                          <div class="fieldslist">
                                  <div class="form-group">
                                      <label>Username</label>
                                      <input type="text" name="reg_username" id="reg_username" placeholder="Enter an username">
                                  </div>
                                  <div class="form-group">
                                      <label>Email address</label>
                                      <input type="email" name="reg_email" id="reg_email" placeholder="Type your email">
                                  </div>
                                  <div class="form-group">
                                      <label>Country</label>
                                      <select id="country" name="country">
                                              <option value="" disabled="" selected="" hidden="">
                                                  Country*
                                                </option>
                                              
                                                <option value="af">Afghanistan</option>
                                              
                                                <option value="ax">Aland Islands</option>
                                              
                                                <option value="al">Albania</option>
                                              
                                                <option value="dz">Algeria</option>
                                              
                                                <option value="as">American Samoa</option>
                                              
                                                <option value="ad">Andorra</option>
                                              
                                                <option value="ao">Angola</option>
                                              
                                                <option value="ai">Anguilla</option>
                                              
                                                <option value="ag">Antigua and Barbuda</option>
                                              
                                                <option value="ar">Argentina</option>
                                              
                                                <option value="am">Armenia</option>
                                              
                                                <option value="aw">Aruba</option>
                                              
                                                <option value="au">Australia</option>
                                              
                                                <option value="at">Austria</option>
                                              
                                                <option value="az">Azerbaijan</option>
                                              
                                                <option value="bs">Bahamas</option>
                                              
                                                <option value="bh">Bahrain</option>
                                              
                                                <option value="bd">Bangladesh</option>
                                              
                                                <option value="bb">Barbados</option>
                                              
                                                <option value="by">Belarus</option>
                                              
                                                <option value="be">Belgium</option>
                                              
                                                <option value="bz">Belize</option>
                                              
                                                <option value="bj">Benin</option>
                                              
                                                <option value="bm">Bermuda</option>
                                              
                                                <option value="bt">Bhutan</option>
                                              
                                                <option value="bo">Bolivia</option>
                                              
                                                <option value="ba">Bosnia and Herzegovina</option>
                                              
                                                <option value="bw">Botswana</option>
                                              
                                                <option value="bv">Bouvet Island</option>
                                              
                                                <option value="br">Brazil</option>
                                              
                                                <option value="io">British Indian Ocean Territory</option>
                                              
                                                <option value="bn">Brunei Darussalam</option>
                                              
                                                <option value="bg">Bulgaria</option>
                                              
                                                <option value="bf">Burkina Faso</option>
                                              
                                                <option value="bi">Burundi</option>
                                              
                                                <option value="kh">Cambodia</option>
                                              
                                                <option value="cm">Cameroon</option>
                                              
                                                <option value="ca">Canada</option>
                                              
                                                <option value="cv">Cape Verde</option>
                                              
                                                <option value="ky">Cayman Islands</option>
                                              
                                                <option value="cf">Central African Republic</option>
                                              
                                                <option value="td">Chad</option>
                                              
                                                <option value="cl">Chile</option>
                                              
                                                <option value="cn">China</option>
                                              
                                                <option value="cx">Christmas Island</option>
                                              
                                                <option value="cc">Cocos (Keeling) Islands</option>
                                              
                                                <option value="co">Colombia</option>
                                              
                                                <option value="km">Comoros</option>
                                              
                                                <option value="ck">Cook Islands</option>
                                              
                                                <option value="cr">Costa Rica</option>
                                              
                                                <option value="ci">Cote D'Ivoire</option>
                                              
                                                <option value="hr">Croatia</option>
                                              
                                                <option value="cw">Curacao</option>
                                              
                                                <option value="cy">Cyprus</option>
                                              
                                                <option value="cz">Czech Republic</option>
                                              
                                                <option value="dk">Denmark</option>
                                              
                                                <option value="dj">Djibouti</option>
                                              
                                                <option value="dm">Dominica</option>
                                              
                                                <option value="do">Dominican Republic</option>
                                              
                                                <option value="tp">East Timor</option>
                                              
                                                <option value="ec">Ecuador</option>
                                              
                                                <option value="eg">Egypt</option>
                                              
                                                <option value="sv">El Salvador</option>
                                              
                                                <option value="gq">Equatorial Guinea</option>
                                              
                                                <option value="er">Eritrea</option>
                                              
                                                <option value="ee">Estonia</option>
                                              
                                                <option value="et">Ethiopia</option>
                                              
                                                <option value="fk">Falkland Islands (Malvinas)</option>
                                              
                                                <option value="fo">Faroe Islands</option>
                                              
                                                <option value="fj">Fiji</option>
                                              
                                                <option value="fi">Finland</option>
                                              
                                                <option value="fr">France</option>
                                              
                                                <option value="fx">France, Metropolitan</option>
                                              
                                                <option value="gf">French Guiana</option>
                                              
                                                <option value="pf">French Polynesia</option>
                                              
                                                <option value="tf">French Southern Territories</option>
                                              
                                                <option value="ga">Gabon</option>
                                              
                                                <option value="gm">Gambia</option>
                                              
                                                <option value="ge">Georgia</option>
                                              
                                                <option value="de">Germany</option>
                                              
                                                <option value="gh">Ghana</option>
                                              
                                                <option value="gi">Gibraltar</option>
                                              
                                                <option value="gr">Greece</option>
                                              
                                                <option value="gl">Greenland</option>
                                              
                                                <option value="gd">Grenada</option>
                                              
                                                <option value="gp">Guadeloupe</option>
                                              
                                                <option value="gu">Guam</option>
                                              
                                                <option value="gt">Guatemala</option>
                                              
                                                <option value="gg">Guernsey</option>
                                              
                                                <option value="gn">Guinea</option>
                                              
                                                <option value="gw">Guinea-Bissau</option>
                                              
                                                <option value="gy">Guyana</option>
                                              
                                                <option value="ht">Haiti</option>
                                              
                                                <option value="hm">Heard Island and McDonald Islands</option>
                                              
                                                <option value="va">Holy See (Vatican City State)</option>
                                              
                                                <option value="hn">Honduras</option>
                                              
                                                <option value="hk">Hong Kong</option>
                                              
                                                <option value="hu">Hungary</option>
                                              
                                                <option value="is">Iceland</option>
                                              
                                                <option value="in">India</option>
                                              
                                                <option value="id">Indonesia</option>
                                              
                                                <option value="iq">Iraq</option>
                                              
                                                <option value="ie">Ireland</option>
                                              
                                                <option value="im">Isle of Man</option>
                                              
                                                <option value="il">Israel</option>
                                              
                                                <option value="it">Italy</option>
                                              
                                                <option value="jm">Jamaica</option>
                                              
                                                <option value="jp">Japan</option>
                                              
                                                <option value="je">Jersey</option>
                                              
                                                <option value="jo">Jordan</option>
                                              
                                                <option value="kz">Kazakstan</option>
                                              
                                                <option value="ke">Kenya</option>
                                              
                                                <option value="ki">Kiribati</option>
                                              
                                                <option value="kr">Korea, Republic of</option>
                                              
                                                <option value="xk">Kosovo</option>
                                              
                                                <option value="kw">Kuwait</option>
                                              
                                                <option value="kg">Kyrgyzstan</option>
                                              
                                                <option value="la">Lao People's Democratic Republic</option>
                                              
                                                <option value="lo">Laos</option>
                                              
                                                <option value="lv">Latvia</option>
                                              
                                                <option value="lb">Lebanon</option>
                                              
                                                <option value="ls">Lesotho</option>
                                              
                                                <option value="ly">Libya</option>
                                              
                                                <option value="li">Liechtenstein</option>
                                              
                                                <option value="lt">Lithuania</option>
                                              
                                                <option value="lu">Luxembourg</option>
                                              
                                                <option value="mo">Macau</option>
                                              
                                                <option value="mk">Macedonia</option>
                                              
                                                <option value="mg">Madagascar</option>
                                              
                                                <option value="mw">Malawi</option>
                                              
                                                <option value="my">Malaysia</option>
                                              
                                                <option value="mv">Maldives</option>
                                              
                                                <option value="ml">Mali</option>
                                              
                                                <option value="mt">Malta</option>
                                              
                                                <option value="mh">Marshall Islands</option>
                                              
                                                <option value="mq">Martinique</option>
                                              
                                                <option value="mr">Mauritania</option>
                                              
                                                <option value="mu">Mauritius</option>
                                              
                                                <option value="yt">Mayotte</option>
                                              
                                                <option value="mx">Mexico</option>
                                              
                                                <option value="fm">Micronesia, Federated States of</option>
                                              
                                                <option value="md">Moldova, Republic of</option>
                                              
                                                <option value="mc">Monaco</option>
                                              
                                                <option value="mn">Mongolia</option>
                                              
                                                <option value="me">Montenegro</option>
                                              
                                                <option value="ms">Montserrat</option>
                                              
                                                <option value="ma">Morocco</option>
                                              
                                                <option value="mz">Mozambique</option>
                                              
                                                <option value="mm">Myanmar (Burma)</option>
                                              
                                                <option value="na">Namibia</option>
                                              
                                                <option value="nr">Nauru</option>
                                              
                                                <option value="np">Nepal</option>
                                              
                                                <option value="nl">Netherlands</option>
                                              
                                                <option value="an">Netherlands Antilles</option>
                                              
                                                <option value="nc">New Caledonia</option>
                                              
                                                <option value="nz">New Zealand</option>
                                              
                                                <option value="ni">Nicaragua</option>
                                              
                                                <option value="ne">Niger</option>
                                              
                                                <option value="ng">Nigeria</option>
                                              
                                                <option value="nu">Niue</option>
                                              
                                                <option value="nf">Norfolk Island</option>
                                              
                                                <option value="mp">Northern Mariana Islands</option>
                                              
                                                <option value="no">Norway</option>
                                              
                                                <option value="om">Oman</option>
                                              
                                                <option value="ap">Other Asia/Pacific</option>
                                              
                                                <option value="eu">Other Europe</option>
                                              
                                                <option value="pk">Pakistan</option>
                                              
                                                <option value="pw">Palau</option>
                                              
                                                <option value="ps">Palestinian Territory</option>
                                              
                                                <option value="pa">Panama</option>
                                              
                                                <option value="pg">Papua New Guinea</option>
                                              
                                                <option value="py">Paraguay</option>
                                              
                                                <option value="pe">Peru</option>
                                              
                                                <option value="ph">Philippines</option>
                                              
                                                <option value="pn">Pitcairn Islands</option>
                                              
                                                <option value="pl">Poland</option>
                                              
                                                <option value="pt">Portugal</option>
                                              
                                                <option value="pr">Puerto Rico</option>
                                              
                                                <option value="qa">Qatar</option>
                                              
                                                <option value="re">Reunion</option>
                                              
                                                <option value="ro">Romania</option>
                                              
                                                <option value="ru">Russian Federation</option>
                                              
                                                <option value="rw">Rwanda</option>
                                              
                                                <option value="sh">Saint Helena</option>
                                              
                                                <option value="kn">Saint Kitts and Nevis</option>
                                              
                                                <option value="lc">Saint Lucia</option>
                                              
                                                <option value="pm">Saint Pierre and Miquelon</option>
                                              
                                                <option value="vc">Saint Vincent and the Grenadines</option>
                                              
                                                <option value="ws">Samoa</option>
                                              
                                                <option value="sm">San Marino</option>
                                              
                                                <option value="st">Sao Tome and Principe</option>
                                              
                                                <option value="sa">Saudi Arabia</option>
                                              
                                                <option value="sn">Senegal</option>
                                              
                                                <option value="rs">Serbia</option>
                                              
                                                <option value="sc">Seychelles</option>
                                              
                                                <option value="sl">Sierra Leone</option>
                                              
                                                <option value="sg">Singapore</option>
                                              
                                                <option value="sk">Slovakia</option>
                                              
                                                <option value="si">Slovenia</option>
                                              
                                                <option value="sb">Solomon Islands</option>
                                              
                                                <option value="so">Somalia</option>
                                              
                                                <option value="za">South Africa</option>
                                              
                                                <option value="gs">South Georgia and the South Sandwich Islands</option>
                                              
                                                <option value="es">Spain</option>
                                              
                                                <option value="lk">Sri Lanka</option>
                                              
                                                <option value="sr">Suriname</option>
                                              
                                                <option value="sj">Svalbard and Jan Mayen</option>
                                              
                                                <option value="sz">Swaziland</option>
                                              
                                                <option value="se">Sweden</option>
                                              
                                                <option value="ch">Switzerland</option>
                                              
                                                <option value="tw">Taiwan</option>
                                              
                                                <option value="tj">Tajikistan</option>
                                              
                                                <option value="tz">Tanzania, United Republic of</option>
                                              
                                                <option value="th">Thailand</option>
                                              
                                                <option value="tl">Timor-Leste</option>
                                              
                                                <option value="tg">Togo</option>
                                              
                                                <option value="tk">Tokelau</option>
                                              
                                                <option value="to">Tonga</option>
                                              
                                                <option value="tt">Trinidad and Tobago</option>
                                              
                                                <option value="tn">Tunisia</option>
                                              
                                                <option value="tr">Turkey</option>
                                              
                                                <option value="tm">Turkmenistan</option>
                                              
                                                <option value="tc">Turks and Caicos Islands</option>
                                              
                                                <option value="tv">Tuvalu</option>
                                              
                                                <option value="ug">Uganda</option>
                                              
                                                <option value="ua">Ukraine</option>
                                              
                                                <option value="ae">United Arab Emirates</option>
                                              
                                                <option value="gb">United Kingdom</option>
                                              
                                                <option value="us">United States</option>
                                              
                                                <option value="uy">Uruguay</option>
                                              
                                                <option value="uz">Uzbekistan</option>
                                              
                                                <option value="vu">Vanuatu</option>
                                              
                                                <option value="ve">Venezuela</option>
                                              
                                                <option value="vn">Vietnam</option>
                                              
                                                <option value="vg">Virgin Islands, British</option>
                                              
                                                <option value="vi">Virgin Islands, U.S.</option>
                                              
                                                <option value="wf">Wallis and Futuna</option>
                                              
                                                <option value="eh">Western Sahara</option>
                                              
                                                <option value="ye">Yemen</option>
                                              
                                                <option value="zm">Zambia</option>
                                              
                                      </select>                               
                                  </div>
                                  <div class="row">
                                      <div class="col-lg-6 col-md-6">
                                          <div class="form-group">
                                              <label>Password</label>
                                              <input type="password" name="reg_password" id="password" placeholder="Enter Password">
                                              <i class="far fa-eye" id="togglePassword"></i>
                                          </div>
                                      </div>
                                      <div class="col-lg-6 col-md-6">
                                          <div class="form-group">
                                              <label>Repeat Password</label>
                                              <input type="password" name="reg_password2" id="password2" placeholder="Repeat Password">
                                              <i class="far fa-eye" id="togglePassword1"></i>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="row">
                                      <div class="col-lg-6 col-md-6">
                                          <div class="form-group">
                                              <label>Messenger</label>
                                              <select  name="im_type" id="messenger">
                                                    <option <? if($_REQUEST['im_type']=='Telegram'){ echo 'selected'; } ?>value="Telegram">Telegram</option>
                                                    <option  <? if($_REQUEST['im_type']=='Wechat'){ echo 'selected'; } ?> value="Wechat">Wechat</option>
                                                    <option <? if($_REQUEST['im_type']=='Facebook'){ echo 'selected'; } ?> value="Facebook">Facebook</option>
                                                    <option <? if($_REQUEST['im_type']=='Whatspp'){ echo 'selected'; } ?> value="WhatsApp">WhatsApp</option>
                                                    <option selected <? if($_REQUEST['im_type']=='Skype'){ echo 'selected'; } ?> value="Skype">Skype</option>
                                                    <option <? if($_REQUEST['im_type']=='Yahoo'){ echo 'selected'; } ?> value="Yahoo">Yahoo</option>
                                                    <option <? if($_REQUEST['im_type']=='Icq'){ echo 'selected'; } ?> value="Icq">ICQ</option>
                                                    <option <? if($_REQUEST['im_type']=='Qq'){ echo 'selected'; } ?> value="Qq">QQ</option>
                                                    <option <? if($_REQUEST['im_type']=='MSN'){ echo 'selected'; } ?> value="MSN">MSN</option>
                                                    <option <? if($_REQUEST['im_type']=='AIM'){ echo 'selected'; } ?> value="AIM">AIM</option>
                                                    <option <? if($_REQUEST['im_type']=='Other'){ echo 'selected'; } ?> value="Other">Other</option>
                                              </select>
                                          </div>
                                      </div>
                                      <div class="col-lg-6 col-md-6">
                                          <div class="form-group">
                                              <label>Nickname in messenger</label>
                                              <input name="im_id" id="messengerNickname"  type="email" placeholder="Nickname*">
                                          </div>
                                      </div>
                                  </div>
                                  <div class="form-group">
                                       <label class="checkboxstyle">I agree to Yeesshh's <strong><a href="https://www.yeesshh.com/yeesshh-user-agreement/" target="_blank">Terms of Use</a></strong> and the receive emails & updates. I acknowledge that i have read Yeesshh's <strong><a href="https://www.yeesshh.com/legal/" target="_blank">Privacy Policy</a></strong>.
                                        <input type="checkbox"  id="term_condation">
                                        <span class="checkmark"></span>
                                      </label>
                                  </div>  
                                  <input type="hidden" name="gclid" id="gclid" value="<?php echo @$_GET['gclid'];  ?>">
                                        <input type="hidden" name="utm_term" id="utm_term" value="<?php echo @$_GET['utm_term'];  ?>">
                                        <input type="hidden" name="utm_source" id="utm_source" value="<?php echo @$_GET['utm_source'];  ?>">
                                        <input type="hidden" name="utm_medium" id="utm_medium" value="<?php echo @$_GET['utm_medium'];  ?>">
                                        <input type="hidden" name="utm_campaign" id="utm_campaign" value="<?php echo @$_GET['utm_campaign'];  ?>">
                                        <input type="hidden" name="hsa_cam" id="hsa_cam" value="<?php echo @$_GET['hsa_cam'];  ?>">
                                        <input type="hidden" name="hsa_grp" id="hsa_grp" value="<?php echo @$_GET['hsa_grp'];  ?>">
                                        <input type="hidden" name="hsa_mt" id="hsa_mt" value="<?php echo @$_GET['hsa_mt'];  ?>">
                                        <input type="hidden" name="hsa_src" id="hsa_src" value="<?php echo @$_GET['hsa_src'];  ?>">
                                        <input type="hidden" name="hsa_ad" id="hsa_ad" value="<?php echo @$_GET['hsa_ad'];  ?>">
                                        <input type="hidden" name="hsa_acc" id="hsa_acc" value="<?php echo @$_GET['hsa_acc'];  ?>">
                                        <input type="hidden" name="hsa_net" id="hsa_net" value="<?php echo @$_GET['hsa_net'];  ?>">
                                        <input type="hidden" name="hsa_kw" id="hsa_kw" value="<?php echo @$_GET['hsa_kw'];  ?>">
                                        <input type="hidden" name="hsa_tgt" id="hsa_tgt" value="<?php echo @$_GET['hsa_tgt'];  ?>">
                                        <input type="hidden" name="hsa_ver" id="hsa_ver" value="<?php echo @$_GET['hsa_ver'];  ?>"> 
                                        <input type="hidden" name="hubspotutk" id="hubspotutk" value="">   <input type="hidden" name="manualpaid" id="manualpaid" value="<?php echo $manualpaid;?>">                              
                                  <div class="form-group btns">
                                      <ul class="d-flex flex-wrap align-items-center">
                                          <!--<li><input type="submit" value="Register" class="cmnylwbtn"></li>-->
                                          <li><button type="button" value="Register" class="cmnylwbtn regsubmit">Register</button></li>
                                          <li><a href="https://platform.yeesshh.com/login">Already have an account?</a></li>
                                      </ul>
                                  </div>      
                              </div>                       
                      </form>
                  </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End High Reach -->

    <!-- Start Mobile Menu -->
    <div class="mblmenu">
        <img class="clsmenu" src="<?php echo get_stylesheet_directory_uri(); ?>/push/assets/images/close.png" alt="Close">
        <h3>Menu</h3>
        <ul>
            <li><a href="https://www.yeesshh.com/volumes-and-bids-desktop/">CPC Rates</a></li>
            <li><a href="https://platform.yeesshh.com/advertiser_signup_migrationfile.php" class="subahrefadvsig">Sign Up</a></li>
            <li><a href="https://www.yeesshh.com/contact/">Contact Us</a></li>
            <li><a href="https://www.yeesshh.com/legal/">Legal</a></li>
            <li><a href="https://knowledge.yeesshh.com/">FAQ</a></li>
        </ul>
    </div>
    <!-- End Mobile Menu -->

    <!-- Start Footer -->
 
    <!-- End Footer -->


<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/push/assets/js/jquery.min.js"></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/push/assets/js/custom.js"></script>

<?php

$page_location = "/push-notifications-traffic-eureekkaa";

if(isset($_GET["gclid"])){
	$page_location = $_SERVER["REQUEST_URI"];
}
?>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  
  // Global configs
  gtag('config', 'UA-97850161-1', {send_page_view: false}); 

  // Global configs
  //gtag('config', 'UA-97850161-3', {send_page_view: false}); 

  gtag('event', 'page_view', {
    page_title: 'Signup Visited PUSH LP',
    page_location: '<?php echo $page_location;?>',
    page_path: '/push-notifications-traffic-eureekkaa',
    send_to: ['UA-97850161-1','UA-97850161-3']
  });
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<?php
$page_location = "/signup/submitted";

if(isset($_GET["gclid"])){
	$page_location = $_SERVER["REQUEST_URI"];
}
?>
<script type="text/javascript">
		function checkKey12(code) {
	var countryWithGeocode = {
	  "AD": {
		"name": "ANDORRA",
		"code": "376"
	  },
	  "AE": {
		"name": "UNITED ARAB EMIRATES",
		"code": "971"
	  },
	  "AF": {
		"name": "AFGHANISTAN",
		"code": "93"
	  },
	  "AG": {
		"name": "ANTIGUA AND BARBUDA",
		"code": "1268"
	  },
	  "AI": {
		"name": "ANGUILLA",
		"code": "1264"
	  },
	  "AL": {
		"name": "ALBANIA",
		"code": "355"
	  },
	  "AM": {
		"name": "ARMENIA",
		"code": "374"
	  },
	  "AN": {
		"name": "NETHERLANDS ANTILLES",
		"code": "599"
	  },
	  "AO": {
		"name": "ANGOLA",
		"code": "244"
	  },
	  "AQ": {
		"name": "ANTARCTICA",
		"code": "672"
	  },
	  "AR": {
		"name": "ARGENTINA",
		"code": "54"
	  },
	  "AS": {
		"name": "AMERICAN SAMOA",
		"code": "1684"
	  },
	  "AT": {
		"name": "AUSTRIA",
		"code": "43"
	  },
	  "AU": {
		"name": "AUSTRALIA",
		"code": "61"
	  },
	  "AW": {
		"name": "ARUBA",
		"code": "297"
	  },
	  "AZ": {
		"name": "AZERBAIJAN",
		"code": "994"
	  },
	  "BA": {
		"name": "BOSNIA AND HERZEGOVINA",
		"code": "387"
	  },
	  "BB": {
		"name": "BARBADOS",
		"code": "1246"
	  },
	  "BD": {
		"name": "BANGLADESH",
		"code": "880"
	  },
	  "BE": {
		"name": "BELGIUM",
		"code": "32"
	  },
	  "BF": {
		"name": "BURKINA FASO",
		"code": "226"
	  },
	  "BG": {
		"name": "BULGARIA",
		"code": "359"
	  },
	  "BH": {
		"name": "BAHRAIN",
		"code": "973"
	  },
	  "BI": {
		"name": "BURUNDI",
		"code": "257"
	  },
	  "BJ": {
		"name": "BENIN",
		"code": "229"
	  },
	  "BL": {
		"name": "SAINT BARTHELEMY",
		"code": "590"
	  },
	  "BM": {
		"name": "BERMUDA",
		"code": "1441"
	  },
	  "BN": {
		"name": "BRUNEI DARUSSALAM",
		"code": "673"
	  },
	  "BO": {
		"name": "BOLIVIA",
		"code": "591"
	  },
	  "BR": {
		"name": "BRAZIL",
		"code": "55"
	  },
	  "BS": {
		"name": "BAHAMAS",
		"code": "1242"
	  },
	  "BT": {
		"name": "BHUTAN",
		"code": "975"
	  },
	  "BW": {
		"name": "BOTSWANA",
		"code": "267"
	  },
	  "BY": {
		"name": "BELARUS",
		"code": "375"
	  },
	  "BZ": {
		"name": "BELIZE",
		"code": "501"
	  },
	  "CA": {
		"name": "CANADA",
		"code": "1"
	  },
	  "CC": {
		"name": "COCOS (KEELING) ISLANDS",
		"code": "61"
	  },
	  "CD": {
		"name": "CONGO, THE DEMOCRATIC REPUBLIC OF THE",
		"code": "243"
	  },
	  "CF": {
		"name": "CENTRAL AFRICAN REPUBLIC",
		"code": "236"
	  },
	  "CG": {
		"name": "CONGO",
		"code": "242"
	  },
	  "CH": {
		"name": "SWITZERLAND",
		"code": "41"
	  },
	  "CI": {
		"name": "COTE D IVOIRE",
		"code": "225"
	  },
	  "CK": {
		"name": "COOK ISLANDS",
		"code": "682"
	  },
	  "CL": {
		"name": "CHILE",
		"code": "56"
	  },
	  "CM": {
		"name": "CAMEROON",
		"code": "237"
	  },
	  "CN": {
		"name": "CHINA",
		"code": "86"
	  },
	  "CO": {
		"name": "COLOMBIA",
		"code": "57"
	  },
	  "CR": {
		"name": "COSTA RICA",
		"code": "506"
	  },
	  "CU": {
		"name": "CUBA",
		"code": "53"
	  },
	  "CV": {
		"name": "CAPE VERDE",
		"code": "238"
	  },
	  "CX": {
		"name": "CHRISTMAS ISLAND",
		"code": "61"
	  },
	  "CY": {
		"name": "CYPRUS",
		"code": "357"
	  },
	  "CZ": {
		"name": "CZECH REPUBLIC",
		"code": "420"
	  },
	  "DE": {
		"name": "GERMANY",
		"code": "49"
	  },
	  "DJ": {
		"name": "DJIBOUTI",
		"code": "253"
	  },
	  "DK": {
		"name": "DENMARK",
		"code": "45"
	  },
	  "DM": {
		"name": "DOMINICA",
		"code": "1767"
	  },
	  "DO": {
		"name": "DOMINICAN REPUBLIC",
		"code": "1809"
	  },
	  "DZ": {
		"name": "ALGERIA",
		"code": "213"
	  },
	  "EC": {
		"name": "ECUADOR",
		"code": "593"
	  },
	  "EE": {
		"name": "ESTONIA",
		"code": "372"
	  },
	  "EG": {
		"name": "EGYPT",
		"code": "20"
	  },
	  "ER": {
		"name": "ERITREA",
		"code": "291"
	  },
	  "ES": {
		"name": "SPAIN",
		"code": "34"
	  },
	  "ET": {
		"name": "ETHIOPIA",
		"code": "251"
	  },
	  "FI": {
		"name": "FINLAND",
		"code": "358"
	  },
	  "FJ": {
		"name": "FIJI",
		"code": "679"
	  },
	  "FK": {
		"name": "FALKLAND ISLANDS (MALVINAS)",
		"code": "500"
	  },
	  "FM": {
		"name": "MICRONESIA, FEDERATED STATES OF",
		"code": "691"
	  },
	  "FO": {
		"name": "FAROE ISLANDS",
		"code": "298"
	  },
	  "FR": {
		"name": "FRANCE",
		"code": "33"
	  },
	  "GA": {
		"name": "GABON",
		"code": "241"
	  },
	  "GB": {
		"name": "UNITED KINGDOM",
		"code": "44"
	  },
	  "GD": {
		"name": "GRENADA",
		"code": "1473"
	  },
	  "GE": {
		"name": "GEORGIA",
		"code": "995"
	  },
	  "GH": {
		"name": "GHANA",
		"code": "233"
	  },
	  "GI": {
		"name": "GIBRALTAR",
		"code": "350"
	  },
	  "GL": {
		"name": "GREENLAND",
		"code": "299"
	  },
	  "GM": {
		"name": "GAMBIA",
		"code": "220"
	  },
	  "GN": {
		"name": "GUINEA",
		"code": "224"
	  },
	  "GQ": {
		"name": "EQUATORIAL GUINEA",
		"code": "240"
	  },
	  "GR": {
		"name": "GREECE",
		"code": "30"
	  },
	  "GT": {
		"name": "GUATEMALA",
		"code": "502"
	  },
	  "GU": {
		"name": "GUAM",
		"code": "1671"
	  },
	  "GW": {
		"name": "GUINEA-BISSAU",
		"code": "245"
	  },
	  "GY": {
		"name": "GUYANA",
		"code": "592"
	  },
	  "HK": {
		"name": "HONG KONG",
		"code": "852"
	  },
	  "HN": {
		"name": "HONDURAS",
		"code": "504"
	  },
	  "HR": {
		"name": "CROATIA",
		"code": "385"
	  },
	  "HT": {
		"name": "HAITI",
		"code": "509"
	  },
	  "HU": {
		"name": "HUNGARY",
		"code": "36"
	  },
	  "ID": {
		"name": "INDONESIA",
		"code": "62"
	  },
	  "IE": {
		"name": "IRELAND",
		"code": "353"
	  },
	  "IL": {
		"name": "ISRAEL",
		"code": "972"
	  },
	  "IM": {
		"name": "ISLE OF MAN",
		"code": "44"
	  },
	  "IN": {
		"name": "INDIA",
		"code": "91"
	  },
	  "IQ": {
		"name": "IRAQ",
		"code": "964"
	  },
	  "IR": {
		"name": "IRAN, ISLAMIC REPUBLIC OF",
		"code": "98"
	  },
	  "IS": {
		"name": "ICELAND",
		"code": "354"
	  },
	  "IT": {
		"name": "ITALY",
		"code": "39"
	  },
	  "JM": {
		"name": "JAMAICA",
		"code": "1876"
	  },
	  "JO": {
		"name": "JORDAN",
		"code": "962"
	  },
	  "JP": {
		"name": "JAPAN",
		"code": "81"
	  },
	  "KE": {
		"name": "KENYA",
		"code": "254"
	  },
	  "KG": {
		"name": "KYRGYZSTAN",
		"code": "996"
	  },
	  "KH": {
		"name": "CAMBODIA",
		"code": "855"
	  },
	  "KI": {
		"name": "KIRIBATI",
		"code": "686"
	  },
	  "KM": {
		"name": "COMOROS",
		"code": "269"
	  },
	  "KN": {
		"name": "SAINT KITTS AND NEVIS",
		"code": "1869"
	  },
	  "KP": {
		"name": "KOREA DEMOCRATIC PEOPLES REPUBLIC OF",
		"code": "850"
	  },
	  "KR": {
		"name": "KOREA REPUBLIC OF",
		"code": "82"
	  },
	  "KW": {
		"name": "KUWAIT",
		"code": "965"
	  },
	  "KY": {
		"name": "CAYMAN ISLANDS",
		"code": "1345"
	  },
	  "KZ": {
		"name": "KAZAKSTAN",
		"code": "7"
	  },
	  "LA": {
		"name": "LAO PEOPLES DEMOCRATIC REPUBLIC",
		"code": "856"
	  },
	  "LB": {
		"name": "LEBANON",
		"code": "961"
	  },
	  "LC": {
		"name": "SAINT LUCIA",
		"code": "1758"
	  },
	  "LI": {
		"name": "LIECHTENSTEIN",
		"code": "423"
	  },
	  "LK": {
		"name": "SRI LANKA",
		"code": "94"
	  },
	  "LR": {
		"name": "LIBERIA",
		"code": "231"
	  },
	  "LS": {
		"name": "LESOTHO",
		"code": "266"
	  },
	  "LT": {
		"name": "LITHUANIA",
		"code": "370"
	  },
	  "LU": {
		"name": "LUXEMBOURG",
		"code": "352"
	  },
	  "LV": {
		"name": "LATVIA",
		"code": "371"
	  },
	  "LY": {
		"name": "LIBYAN ARAB JAMAHIRIYA",
		"code": "218"
	  },
	  "MA": {
		"name": "MOROCCO",
		"code": "212"
	  },
	  "MC": {
		"name": "MONACO",
		"code": "377"
	  },
	  "MD": {
		"name": "MOLDOVA, REPUBLIC OF",
		"code": "373"
	  },
	  "ME": {
		"name": "MONTENEGRO",
		"code": "382"
	  },
	  "MF": {
		"name": "SAINT MARTIN",
		"code": "1599"
	  },
	  "MG": {
		"name": "MADAGASCAR",
		"code": "261"
	  },
	  "MH": {
		"name": "MARSHALL ISLANDS",
		"code": "692"
	  },
	  "MK": {
		"name": "MACEDONIA, THE FORMER YUGOSLAV REPUBLIC OF",
		"code": "389"
	  },
	  "ML": {
		"name": "MALI",
		"code": "223"
	  },
	  "MM": {
		"name": "MYANMAR",
		"code": "95"
	  },
	  "MN": {
		"name": "MONGOLIA",
		"code": "976"
	  },
	  "MO": {
		"name": "MACAU",
		"code": "853"
	  },
	  "MP": {
		"name": "NORTHERN MARIANA ISLANDS",
		"code": "1670"
	  },
	  "MR": {
		"name": "MAURITANIA",
		"code": "222"
	  },
	  "MS": {
		"name": "MONTSERRAT",
		"code": "1664"
	  },
	  "MT": {
		"name": "MALTA",
		"code": "356"
	  },
	  "MU": {
		"name": "MAURITIUS",
		"code": "230"
	  },
	  "MV": {
		"name": "MALDIVES",
		"code": "960"
	  },
	  "MW": {
		"name": "MALAWI",
		"code": "265"
	  },
	  "MX": {
		"name": "MEXICO",
		"code": "52"
	  },
	  "MY": {
		"name": "MALAYSIA",
		"code": "60"
	  },
	  "MZ": {
		"name": "MOZAMBIQUE",
		"code": "258"
	  },
	  "NA": {
		"name": "NAMIBIA",
		"code": "264"
	  },
	  "NC": {
		"name": "NEW CALEDONIA",
		"code": "687"
	  },
	  "NE": {
		"name": "NIGER",
		"code": "227"
	  },
	  "NG": {
		"name": "NIGERIA",
		"code": "234"
	  },
	  "NI": {
		"name": "NICARAGUA",
		"code": "505"
	  },
	  "NL": {
		"name": "NETHERLANDS",
		"code": "31"
	  },
	  "NO": {
		"name": "NORWAY",
		"code": "47"
	  },
	  "NP": {
		"name": "NEPAL",
		"code": "977"
	  },
	  "NR": {
		"name": "NAURU",
		"code": "674"
	  },
	  "NU": {
		"name": "NIUE",
		"code": "683"
	  },
	  "NZ": {
		"name": "NEW ZEALAND",
		"code": "64"
	  },
	  "OM": {
		"name": "OMAN",
		"code": "968"
	  },
	  "PA": {
		"name": "PANAMA",
		"code": "507"
	  },
	  "PE": {
		"name": "PERU",
		"code": "51"
	  },
	  "PF": {
		"name": "FRENCH POLYNESIA",
		"code": "689"
	  },
	  "PG": {
		"name": "PAPUA NEW GUINEA",
		"code": "675"
	  },
	  "PH": {
		"name": "PHILIPPINES",
		"code": "63"
	  },
	  "PK": {
		"name": "PAKISTAN",
		"code": "92"
	  },
	  "PL": {
		"name": "POLAND",
		"code": "48"
	  },
	  "PM": {
		"name": "SAINT PIERRE AND MIQUELON",
		"code": "508"
	  },
	  "PN": {
		"name": "PITCAIRN",
		"code": "870"
	  },
	  "PR": {
		"name": "PUERTO RICO",
		"code": "1"
	  },
	  "PT": {
		"name": "PORTUGAL",
		"code": "351"
	  },
	  "PW": {
		"name": "PALAU",
		"code": "680"
	  },
	  "PY": {
		"name": "PARAGUAY",
		"code": "595"
	  },
	  "QA": {
		"name": "QATAR",
		"code": "974"
	  },
	  "RO": {
		"name": "ROMANIA",
		"code": "40"
	  },
	  "RS": {
		"name": "SERBIA",
		"code": "381"
	  },
	  "RU": {
		"name": "RUSSIAN FEDERATION",
		"code": "7"
	  },
	  "RW": {
		"name": "RWANDA",
		"code": "250"
	  },
	  "SA": {
		"name": "SAUDI ARABIA",
		"code": "966"
	  },
	  "SB": {
		"name": "SOLOMON ISLANDS",
		"code": "677"
	  },
	  "SC": {
		"name": "SEYCHELLES",
		"code": "248"
	  },
	  "SD": {
		"name": "SUDAN",
		"code": "249"
	  },
	  "SE": {
		"name": "SWEDEN",
		"code": "46"
	  },
	  "SG": {
		"name": "SINGAPORE",
		"code": "65"
	  },
	  "SH": {
		"name": "SAINT HELENA",
		"code": "290"
	  },
	  "SI": {
		"name": "SLOVENIA",
		"code": "386"
	  },
	  "SK": {
		"name": "SLOVAKIA",
		"code": "421"
	  },
	  "SL": {
		"name": "SIERRA LEONE",
		"code": "232"
	  },
	  "SM": {
		"name": "SAN MARINO",
		"code": "378"
	  },
	  "SN": {
		"name": "SENEGAL",
		"code": "221"
	  },
	  "SO": {
		"name": "SOMALIA",
		"code": "252"
	  },
	  "SR": {
		"name": "SURINAME",
		"code": "597"
	  },
	  "ST": {
		"name": "SAO TOME AND PRINCIPE",
		"code": "239"
	  },
	  "SV": {
		"name": "EL SALVADOR",
		"code": "503"
	  },
	  "SY": {
		"name": "SYRIAN ARAB REPUBLIC",
		"code": "963"
	  },
	  "SZ": {
		"name": "SWAZILAND",
		"code": "268"
	  },
	  "TC": {
		"name": "TURKS AND CAICOS ISLANDS",
		"code": "1649"
	  },
	  "TD": {
		"name": "CHAD",
		"code": "235"
	  },
	  "TG": {
		"name": "TOGO",
		"code": "228"
	  },
	  "TH": {
		"name": "THAILAND",
		"code": "66"
	  },
	  "TJ": {
		"name": "TAJIKISTAN",
		"code": "992"
	  },
	  "TK": {
		"name": "TOKELAU",
		"code": "690"
	  },
	  "TL": {
		"name": "TIMOR-LESTE",
		"code": "670"
	  },
	  "TM": {
		"name": "TURKMENISTAN",
		"code": "993"
	  },
	  "TN": {
		"name": "TUNISIA",
		"code": "216"
	  },
	  "TO": {
		"name": "TONGA",
		"code": "676"
	  },
	  "TR": {
		"name": "TURKEY",
		"code": "90"
	  },
	  "TT": {
		"name": "TRINIDAD AND TOBAGO",
		"code": "1868"
	  },
	  "TV": {
		"name": "TUVALU",
		"code": "688"
	  },
	  "TW": {
		"name": "TAIWAN, PROVINCE OF CHINA",
		"code": "886"
	  },
	  "TZ": {
		"name": "TANZANIA, UNITED REPUBLIC OF",
		"code": "255"
	  },
	  "UA": {
		"name": "UKRAINE",
		"code": "380"
	  },
	  "UG": {
		"name": "UGANDA",
		"code": "256"
	  },
	  "US": {
		"name": "UNITED STATES",
		"code": "1"
	  },
	  "UY": {
		"name": "URUGUAY",
		"code": "598"
	  },
	  "UZ": {
		"name": "UZBEKISTAN",
		"code": "998"
	  },
	  "VA": {
		"name": "HOLY SEE (VATICAN CITY STATE)",
		"code": "39"
	  },
	  "VC": {
		"name": "SAINT VINCENT AND THE GRENADINES",
		"code": "1784"
	  },
	  "VE": {
		"name": "VENEZUELA",
		"code": "58"
	  },
	  "VG": {
		"name": "VIRGIN ISLANDS, BRITISH",
		"code": "1284"
	  },
	  "VI": {
		"name": "VIRGIN ISLANDS, U.S.",
		"code": "1340"
	  },
	  "VN": {
		"name": "VIET NAM",
		"code": "84"
	  },
	  "VU": {
		"name": "VANUATU",
		"code": "678"
	  },
	  "WF": {
		"name": "WALLIS AND FUTUNA",
		"code": "681"
	  },
	  "WS": {
		"name": "SAMOA",
		"code": "685"
	  },
	  "XK": {
		"name": "KOSOVO",
		"code": "381"
	  },
	  "YE": {
		"name": "YEMEN",
		"code": "967"
	  },
	  "YT": {
		"name": "MAYOTTE",
		"code": "262"
	  },
	  "ZA": {
		"name": "SOUTH AFRICA",
		"code": "27"
	  },
	  "ZM": {
		"name": "ZAMBIA",
		"code": "260"
	  },
	  "ZW": {
		"name": "ZIMBABWE",
		"code": "263"
	  }
	};
  return countryWithGeocode[code]; 
}
        const togglePassword = document.querySelector('#togglePassword');
        const togglePassword1 = document.querySelector('#togglePassword1');
        const password = document.querySelector('#password');
        const password1 = document.querySelector('#password2');
        togglePassword.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // toggle the eye slash icon
            this.classList.toggle('fa-eye-slash');
        });
        togglePassword1.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password1.getAttribute('type') === 'password' ? 'text' : 'password';
            password1.setAttribute('type', type);
            // toggle the eye slash icon
            this.classList.toggle('fa-eye-slash');
        });

    $(document).ready(function() {


            var allcookies = document.cookie;              
                // Get all the cookies pairs in an array
                cookiearray = allcookies.split(';');
                             
                // Now take key value pair out of this array
                for(var i=0; i<cookiearray.length; i++) {
                    name = cookiearray[i].split('=')[0];
                    value = cookiearray[i].split('=')[1];
                    if(name.trim() == 'hubspotutk' ){
                       $('#hubspotutk').val(value);
                    }
                }

                    gclid = $('#gclid').val();
                    utm_term = $('#utm_term').val();
                    utm_source = $('#utm_source').val();
                    utm_medium = $('#utm_medium').val();
                    utm_campaign = $('#utm_campaign').val();
                    hsa_cam = $('#hsa_cam').val();
                    hsa_grp = $('#hsa_grp').val();
                    hsa_mt = $('#hsa_mt').val();
                    hsa_src = $('#hsa_src').val();
                    hsa_ad = $('#hsa_ad').val();
                    hsa_acc = $('#hsa_acc').val();
                    hsa_net = $('#hsa_net').val();
                    hsa_kw = $('#hsa_kw').val();
                    hsa_tgt = $('#hsa_tgt').val();
                    hsa_ver = $('#hsa_ver').val();
                    hubspotutk = $('#hubspotutk').val();                

                var adv_sign_url = "https://platform.yeesshh.com/advertiser_signup_migrationfile.php?gclid="+gclid+"&utm_term="+utm_term+"&utm_source="+utm_source+"&utm_medium="+utm_medium+"&utm_campaign="+utm_campaign+"&hsa_cam="+hsa_cam+"&hsa_grp="+hsa_grp+"&hsa_mt="+hsa_mt+"&hsa_src="+hsa_src+"&hsa_ad="+hsa_ad+"&hsa_acc="+hsa_acc+"&hsa_net="+hsa_net+"&hsa_kw="+hsa_kw+"&hsa_tgt="+hsa_tgt+"&hsa_ver="+hsa_ver+"&hubspotutk="+hubspotutk+"";

                $('a.subahrefadvsig').attr('href', adv_sign_url); 

var tracking_url = "https://<?php echo $_SERVER['HTTP_HOST']; ?>/signup/submitted/?gclid="+gclid+"&utm_term="+utm_term+"&utm_source="+utm_source+"&utm_medium="+utm_medium+"&utm_campaign="+utm_campaign+"&hsa_cam="+hsa_cam+"&hsa_grp="+hsa_grp+"&hsa_mt="+hsa_mt+"&hsa_src="+hsa_src+"&hsa_ad="+hsa_ad+"&hsa_acc="+hsa_acc+"&hsa_net="+hsa_net+"&hsa_kw="+hsa_kw+"&hsa_tgt="+hsa_tgt+"&hsa_ver="+hsa_ver+"&hubspotutk="+hubspotutk+"";

      setTimeout(function() {
       
                var allcookies = document.cookie;              
                         // Get all the cookies pairs in an array
                cookiearray = allcookies.split(';');
                         
                // Now take key value pair out of this array
                for(var i=0; i<cookiearray.length; i++) {
                  name = cookiearray[i].split('=')[0];
                    value = cookiearray[i].split('=')[1];
                    if(name.trim() == 'hubspotutk' ){
                      $('#hubspotutk').val(value);
                    }
                }
      }, 10000);  


            var email = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
            var regex =  /^\S+$/;

            $('.sucesssShow').hide();
               

            $('.regsubmit').on('click',function(e){

                e.preventDefault();
                $(".regsubmit").prop('disabled',true);
                $('.error').remove();
                $('.errorBorder').removeClass('errorBorder');
                var error = 0;
                var password = 0;
                if(!$('#reg_username').val().match(regex)){
                    $(".regsubmit").prop('disabled',false);
                    error = 1;
                    $('#reg_username').after('<p class="error">Space not allowed</p>')
                    $('#reg_username').addClass('errorBorder');
                    return false;

                }else if($('#reg_username').val()   == '' && ($("#reg_username").val().length < 5 ) || ($("#reg_username").val().length > 32 ) ){
                    $(".regsubmit").prop('disabled',false);
                    error = 1;
                    $('#reg_username').after('<p class="error">Username must be between 5 and 32 characters</p>')
                    $('#reg_username').addClass('errorBorder');
                    return false;
                }
                if($('#reg_email').val() == ''){
                    $(".regsubmit").prop('disabled',false);
                    error = 1;
                    $('#reg_email').after('<p class="error">Email can not be left blank.</p>');
                    $('#reg_email').addClass('errorBorder');
                    return false;
                }else if(!$('#reg_email').val().match(email)){
                    $(".regsubmit").prop('disabled',false);
                    error = 1;
                    $('#reg_email').after('<p class="error">Please enter valid email.</p>');
                    $('#reg_email').addClass('errorBorder');
                    return false;
                }
                
                if($('#country').val() == '' || $('#country').val() == null){
                    $(".regsubmit").prop('disabled',false);
                    error = 1;
                    $('#country').after('<p class="error">Please select country.</p>')
                    $('#country').addClass('errorBorder');
                    return false;
                }
                if($('#password').val() == '' ){
                    $(".regsubmit").prop('disabled',false);
                    error = 1;
                    password = 1;
                    $('#password').after('<p class="error">Password can not be left blank.</p>')
                    $('#password').addClass('errorBorder');
                    $('.noticePass').hide();
                    return false;
                }

                if($('#password').val() != $('#password2').val() ){
                    $(".regsubmit").prop('disabled',false);
                    error = 1;
                    $('#password2').after('<p class="error">Password and confirm password should be same.</p>')
                    $('#password2').addClass('errorBorder');
                    $('.noticePass').hide();
                    return false;
                }

                if($('#messenger').val() == '' ||  $('#messengerNickname').val() == '' ){
                    $(".regsubmit").prop('disabled',false);
                    error = 1;
                    $('#messengerNickname').after('<p class="error">You have to select messenger type and enter your nick.</p>')
                    $('#messengerNickname').addClass('errorBorder');
                    return false;
                    
                }

                var number = /([0-9])/;
                var alphabets = /([a-zA-Z])/;
                var special_characters = /([~,!,@,#,$,%,^,&,*,-,_,+,=,?,>,<])/;
 
                if ( $('#password').val().length < 8 ||  ( !$('#password').val().match(number) || !$('#password').val().match(alphabets) || !$('#password').val().match(special_characters) )) {
                    $(".regsubmit").prop('disabled',false);
                    error = 1;
                    if(!password){
                        $('.noticePass').hide();
                    $('#password').after('<p class="error">Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character.</p>')
                    $('#password').addClass('errorBorder');
                    }
                    return false;
                }
            if($('#term_condation').prop("checked") == false){
               $(".regsubmit").prop('disabled',false);
                error = 1;
                $('#term_condation').after('<p class="error">Please check the terms and conditions.</p>')
                $('#term_condation').addClass('errorBorder');
                return false;
            
            }
            


             if(!error){
                    
                    form = $("#rgisterform");
                    var myObject = new Object();
                    myObject.reg_username = $('#reg_username').val();
                    myObject.reg_email = $('#reg_email').val();
                    myObject.reg_password = $('#password').val();
                    myObject.country =  $('#country').val();
                    myObject.im_type = $('#messenger').val();
                    myObject.im_id = $('#messengerNickname').val();
                    myObject.gclid = $('#gclid').val();
                    myObject.utm_term = $('#utm_term').val();
                    myObject.utm_source = $('#utm_source').val();
                    myObject.utm_medium = $('#utm_medium').val();
                    myObject.utm_campaign = $('#utm_campaign').val();
                    myObject.hsa_cam = $('#hsa_cam').val();
                    myObject.hsa_grp = $('#hsa_grp').val();
                    myObject.hsa_mt = $('#hsa_mt').val();
                    myObject.hsa_src = $('#hsa_src').val();
                    myObject.hsa_ad = $('#hsa_ad').val();
                    myObject.hsa_acc = $('#hsa_acc').val();
                    myObject.hsa_net = $('#hsa_net').val();
                    myObject.hsa_kw = $('#hsa_kw').val();
                    myObject.hsa_tgt = $('#hsa_tgt').val();
                    myObject.hsa_ver = $('#hsa_ver').val();
                    myObject.hubspotutk = $('#hubspotutk').val();
                    myObject.manualpaid = $('#manualpaid').val();
                    var myString = JSON.stringify(myObject);

                     $.ajax({
                       type: "POST",
                       url: 'https://api.mydsp.yeesshh.com/user/create_beta',
                       data:myString,
                       crossDomain: true,
                       async: true,
                       cache: false,                       
                        success: function(data)
                       {
                           if(data.status == 100){
                                $('.errorList').empty();
                                $.each(data.message, function (key, val) {
                                    $('.errorList').append(val);
                                });
                                $(".regsubmit").prop('disabled',false);
                           }else if(data.status == 200){

                                $(".regsubmit").prop('disabled',false);

                                gtag('event', 'page_view', {
                                  page_title: 'Signup Submitted',
                                  page_location: '<?php echo $page_location;?>',
                                  page_path: '/signup/submitted',
                                  send_to: ['UA-97850161-1','UA-97850161-3']
                                }); 


                                $('.fieldslist').hide();
                                $('.sucesssShow').empty();
                                $('.sucesssShow').show();
                                $('.errorList').empty();
                                $('.sucesssShow').append(data.message);

                                gtag_report_conversion();
                            
                           }else{
                                $(".regsubmit").prop('disabled',false);
                                $('.errorList').empty();
                                $('.errorList').append('<div class="alert alert-warning"><h4><i class="fa fa-warning"></i> Error!</h4> Something went wrong,Please try again.</div>');
                           }
                       }
                     });
                }
                
            });

        }); 


</script>
<script>
$("#messenger").change(function(){
	var countryCode =$('#country').val();
	if(countryCode){
	var messaengerVal = $(this).val();
	if( messaengerVal == 'WhatsApp'){
		$("#messengerNickname").attr('type', 'tel');
		
		var countryCode =$('#country').val().toUpperCase();
        var countrycodeset = checkKey12(countryCode).code;
		var finasetcountry = '+'+countrycodeset;
		$("#messengerNickname").val(finasetcountry);
	}else{
		var messaengerVal = $('#messengerNickname').val('');
		$("#messengerNickname").attr('type', 'email');
	}
}
});
</script>
<script>
$("#country").change(function(){
var messaengerVal = $('#messenger').val();
if( messaengerVal == 'WhatsApp'){
		$("#messengerNickname").attr('type', 'tel');
		var countryCode =$('#country').val().toUpperCase();
        var countrycodeset = checkKey12(countryCode).code;
		var finasetcountry = '+'+countrycodeset;
		$("#messengerNickname").val(finasetcountry);
	}

});
</script>

</body>
</html>