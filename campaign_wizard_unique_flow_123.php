<?php
 header('location: https://platform.yeesshh.com/wizard');
  exit;
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ob_clean();
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout_unique_flow.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout_unique_flow.php'); die(); }
if(isset($_SERVER["HTTP_REFERER"])){
    $utm_medium = "Referral";
    //$utm_source = $_SERVER["HTTP_REFERER"];
    $utm_source = parse_url($_SERVER["HTTP_REFERER"], PHP_URL_HOST);
}

$page_title = 'Campaign wizard';
$page_description = 'Create campaign wizard.';

require_once 'config.php';
if($_REQUEST['r']!=''){ $r=$_REQUEST['r']; $rtime = time()+86400; setcookie("ref",$r,$rtime,"/",".popundertotal.com"); }
$uri = $_SERVER['REQUEST_URI']; $uri = explode("/",$uri); $uri = $uri[2]=='' ? $uri[1] : $uri[2]; $uri=explode("?",$uri); $uri=$uri[0]; $uri = str_replace(".php","",$uri);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><? if($page_title=='') { echo 'Premium Pop-Under Ad Network'; } else { echo $page_title; } ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <? if($page_description!=''){ ?>
      <meta itemprop="description" content="<?=$page_description;?>">
  <? } ?>
  <link rel="icon" type="image/png" href="images/favicon.png">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&family=Work+Sans:wght@600;700&display=swap" rel="stylesheet">
  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-1"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <!-- Start of HubSpot Embed Code -->
  <script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/4458590.js"></script>
  <!-- End of HubSpot Embed Code -->
  <script>



    $(document).ready(function() {

        var allcookies = document.cookie;              
                         // Get all the cookies pairs in an array
                         cookiearray = allcookies.split(';');
                         
                // Now take key value pair out of this array
                for(var i=0; i<cookiearray.length; i++) {
                  name = cookiearray[i].split('=')[0];
                  value = cookiearray[i].split('=')[1];
                  if(name.trim() == 'hubspotutk' ){
                    console.log(value);
                    $('#hubspotutk').val(value);
                }
            }
        });

    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    
    // Global configs
    gtag('config', 'UA-97850161-1', {send_page_view: false, campaign: {
    source: '<?php echo $utm_source;?>', // utm_source
    medium: '<?php echo $utm_medium;?>' // utm medium
}});    

    // Global configs
    gtag('config', 'UA-97850161-3', {send_page_view: false, campaign: {
    source: '<?php echo $utm_source;?>', // utm_source
    medium: '<?php echo $utm_medium;?>' // utm medium
}});    

    gtag('event', 'page_view', {
      page_title: 'Signup Visited',
      page_location: '/signup/visited',
      page_path: '/signup/visited',
      send_to: ['UA-97850161-1','UA-97850161-3']
  });
    
    
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<!-- Global site tag (gtag.js) - Google Ads: 471447742-->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-471447742"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-471447742');
</script>  
<!-- Event snippet for Sign up - Completed conversion page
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

</head>
<body itemscope itemtype="https://schema.org/WebPage" style="">
    <style>

       .one-line { border-radius:1px; box-shadow:0px 0px 0px #fff; padding: 6px 12px 6px 12px; height:auto; border: 1px solid #e0e0e0; font-size:14px;box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075); }
       .registerform label {
        font-weight: 300;
        display: block;
        margin: 0;
        font-size: 14px;
        color: #000;
    }
    p { font-size:14px !important;color:#838181; font-weight:400; }
    h9 { color:#646464; font-weight:bold;line-height:20px;margin-bottom:10px; font-size:16px;font-weight: 600; display:block;}
    .or span { position:absolute; padding:5px 10px;background:#fff; margin-top:-15px; margin-left:-20px;}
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
        font-size: 26px;
        line-height: 30px;
        margin-bottom: 20px;
    }
    html { background:transparent !important; }
    .or p{
        margin-bottom: 0px;
    }
    .registermain {
        padding: 59px 20px;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }
    .error{
        color:red;
        margin-top: 3px;
    }
    .errorBorder{
        border: solid 2px #FF0000;  
    }
    .formdiv{
        max-width: 600px;
        background: #fff;
        border-radius: 15px;
        padding: 30px 40px;
        margin: 0 auto; 
        position: relative;
    }
    p.close_btn {
           position: absolute;
    top: 11px;
    right: 12px;
    background: #43cad9;
    color: #f2f2f2;
    width: 30px;
    height: 30px;
    text-align: center;
    line-height: 32px;
    border-radius: 50%;
   }
   .logo-div {
    display: inline-block;
    width: 100%;
    max-width: 200px;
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
    font-family: 'Roboto Condensed', sans-serif;
    border: 1px solid #fff;
}
.crtbtn:hover{
    border-radius: 3px;
    background-color: #1fa7df;
    border-color: #1ea1d6;
    color: #FFFFFF;
    padding: 7px 12px;
    font-size: 14px;
    width: 100%;
    border: 1px solid #fff;
}
.crtbtnwht {
    background: #fff;
    border: none;
    color: #000000;
    font-size: 15px;
    padding: 0;
    width: 100%;
    border:none;
    text-decoration: underline;
}
.crtbtnwht:active{
    outline: 0!important;
}
.crtbtnwht:focus{
    box-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);
    outline: 0!important;
}
input:internal-autofill-selected {
    background-color: rgb(232, 240, 254) !important;
    background-image: none !important;
    color: rgb(0, 0, 0) !important;
}
.registermain label{
    font-size: 13px;
}
.registerform .radio{
    padding-left:25px;
}
.radio label{
    font-size: 12px;
}
.registerform input{
    margin: 0 5px;
}
form.formdiv {
    /*display: none;*/
}
.sucouter {
    height: 88vh;
    position: relative;
}
.sucessdiv {
    background-color: #fff;
    width: 41%;
    margin: auto;
    padding: 20px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%,-50%);
}
.sucessdiv h3 {
    font-size: 24px;
    font-weight: 600;
}
.sucessdiv a i {
    padding-right: 8px;
    display: inline-block;
}
.sucessdiv a {
    border: 1px solid #c1c1c1 !important;
    color: #333;
    float: left;
    padding: 6px 45px;
    text-align: left !important;
}
.suceesinr p {
 font-size: 15px !important;
 color: #000 !important;
 font-weight: 500 !important;
 padding: 10px 0px;

}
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
.registerform .btns ul li a{
    color: #000;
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
    line-height: 20px;
}

.form-group{
    position: relative;
}
.form-group .fa-eye{
    font-size: 16px;
    position: absolute;
    top: 28px;
    right: 10px;
}
.form-group input[type="password"]{
  padding-right: 35px;
}

.loader{
  position: fixed;
  left: 0px;
  top: 0px;
  width: 100%;
  height: 100%;
  z-index: 9999;
  background: url('//upload.wikimedia.org/wikipedia/commons/thumb/e/e5/Phi_fenomeni.gif/50px-Phi_fenomeni.gif') 
              50% 50% no-repeat rgb(249,249,249);
  display: flex;
  align-items: center;
  justify-content: center;
}
.loader p{
  padding-top: 100px;
}

/* Safari */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

@media(max-width: 575px){
    .formdiv {
        padding: 30px 20px;
    }
    .registerform .btns ul {
        flex-direction: column;
    }
    .registerform .btns ul li:first-child{
        margin-bottom: 10px;
    }
    .wdthmng {
        width: 25% !important;
    }
    a.btn.btn-danger1.otherplatform {
        margin-left:20% !important;
        border-radius: 3px !important;
        padding: 10px !important;
    }


}

@media(max-width: 375px){
    a.btn.btn-danger1.otherplatform {
        margin-left:20% !important;
        border-radius: 3px !important;
        padding: 10px !important;
    }


}


@media(max-width: 467px){
    .show_dsktop_div .form-group{
       display: flex;
       flex-wrap: wrap;
   }
   .show_dsktop_div .mngwdh{
       max-width: 50%;
       flex: 50%;
       width: 100% !important; 
       margin: 0 0 12px !important; 
   }
   .show_dsktop_div .mngwdh .label_heading,
   .show_dsktop_div .mngwdh .error{
       max-width: 100%;
       flex: 100%;
   }
   a.btn.btn-danger1.otherplatform {
     margin-left:20% !important;
     border-radius: 3px !important;
     padding: 10px !important;
 }
}

label.label_heading{
    font-weight: 400;
    margin-bottom: 10px;
}
.btn-danger1 {
    background-color: #4bb9e6;
    border-color: #4bb9e6;
    color: white;
    padding: 10px 22px 10px 22px;
}

.btn-danger1:hover {
    background-color: #4bb9e6;
    border-color: #4bb9e6;
    color: white !important;
    padding: 10px 22px 10px 22px;
}
a.btn.btn-danger1.otherplatform {
    margin-left: 40%;
    border-radius: 3px;
    padding: 16px;
}
.btn{
    color: #fff !important;
}
/*************/
.thankspop {
    position: absolute;
    display: inline-block;
    width: 100%;
    height: 100vh;
    background: rgb(0,0,0,0.5);
    padding-top: 40px;
    top: 0;
    display: flex;
    justify-content: center;
    align-items: center;
}
.thankspop_body {
    max-width: 500px;
    padding: 30px;
    border-radius: 10px;
    background: #fff;
    color: #000;
    margin: 0 auto;
    position: relative;
    transform: translateY(-300%);
  transition: all ease 2s;
}
.thankspop_body.showthank{
 transform: translateY(0%);
 transition: all ease 2s;
}
.thankspop_content {
    
}
.thankspop_content a {
    position: absolute;
    top: -10px;
    right: -10px;
    width: 30px;
    height: 30px;
    background: #ffc000;
    color: #fff;
    font-size: 16px;
    text-align: center;
    border-radius: 50%;
    line-height: 30px;
}
.thankspop_content h1 {
    font-size: 32px;
    text-align: center;
    color: #000;
    margin: 0 0 20px;
}
.thankspop_content p {
    font-size: 18px;
    text-align: center;
    color: #000;
}
/*************/
</style>
<div class="sucouter" style="<?php if($success == 0){ echo 'display: none;'; }?>">
   <div class="sucessdiv clearfix">
    <div class="suceesinr text-center">
     <h3>Hooray,</h3>
     <p> you are nearly in! Check your inbox and validate your email</p>
     <?php if($success == 1){ 
      }?>

  </div>
</div>
</div>
<div class="registermain" style="<?php if($success == 1){ echo 'display: none;'; }?>">  
    <div class="container new" id="contentcontainer">
        <div class="row registerform" >
            <form role="form" method="post" class="formdiv" id="myForm">
		 <div class="loadingBox">             
			<div class="loader" style="display: none;"><p id="messageRedirect" style="text-align: center; color: #000;"></p></div>
			</div>  
                <fieldset>
                   <a href="https://mydsp.yeesshh.com/platforms_campaingn_unique_flow.php" title="Back to dashboard"><p class="close_btn"><i class="fa fa-home" aria-hidden="true"></i></p></a>
                   <div class="text-center">
                    <a href="/platforms_campaingn_unique_flow.php"><img src="images/yeesshh-logo.png" alt="logo-image" class="logo-div" /></a>
                    <?php 

                        if(isset($_COOKIE['FirstPop'])){ ?>
                                <div class="alert alert-success" style="text-align: center;">
                                    <h4><i class="fa fa-success"></i> Thank you for confirming your email!</h4>
                                    <p> Let's create your first campaign now. </p>
                                </div>    
                    <?php 
                    } 
                    ?>
                    <?php  if(isset($_COOKIE['FirstPop'])){ ?>
                        <h4 class="start_camapign-wizard">How would you like to start?</h4>
                    <?php }else{ ?>
                        <h4 class="camapign-wizard">Campaign wizard</h4>
                    <?php } ?>
                </div>
                <?=$mes;?>
                <div class="form-group" style="position:relative;">
                    <label class="label_heading">What is your campaign about ?</label>
                    <input type="text" name="description" id="campaign_name" class="form-control one-line" placeholder="Campaign name" autocomplete="off">
                    <p class="error c_name_erro"></p>
                </div>
                <div class="form-group" style="position:relative;">
                    <label class="label_heading">Is your CAMPAIGN for ?</label>
                    <div class="radio radio-inline wdthmng" style="width:15%">
                      <input id=coall type="radio" name="pushOrPop" class="coselected" value="push" style="float:left;"/>
                      <label for=coall>Push</label>
                  </div>
                  <div class="radio radio-inline radio-success" style="width:50%"> 
                      <input id=coselected type="radio" class="coselected" name="pushOrPop" value="pop" style="float:left;"/>
                      <label for=coselected data-toggle="tooltip">Pop</label>
                  </div>
              </div>
              <span class="show_pop_div">
              </span>
           <input type="hidden" name="type" value= "" id="types">
              <span class="show_mobile_div">
              </span>  
              <span class="show_dsktop_div">
              </span>
              <?php if(isset($_COOKIE['FirstPop'])){ $target = '_blank'; } ?>
              <a href="" class="btn btn-danger1 otherplatform otherplate" data-feed = "" style="display:none;" target="<?php echo $target; ?>" > Create Campaign </a>          
          </fieldset>  
      </form>
  </div>
</div>
</div>
<link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<script src="//code.jquery.com/jquery-1.10.2.js"></script>
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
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
<script type="text/javascript">
    $(document).on("click",".test", function(){
       $(".thankspop").css('display','none');
       $(".showthank").removeClass();
   });
    $(document).on("click",".coselected", function(){
     $(".c_name_erro").html(' ');
     var campaign_name = $("#campaign_name").val();
     var val = $(this).val();
            // alert(val);
            if(val == "pop"){
                $.ajax({cache: false,
                    url: "ajax_wizard_unique_flow.php",
                    type:"POST",
                    data:{radio:"pop"},
                    success: function(result){
                        $(".show_pop_div").html(result);
                        $(".otherplatform").css("display", "none");
                    }
                });
                $(".pop_div").show();
            }else if(val == "push"){
                $(".show_pop_div,.show_dsktop_div").empty();
                if(campaign_name == ""){
                    // $(".c_name_erro").html('Please enter campaign name');
                    // $('input[value="push"]').prop('checked', false);
                    // return false;
                }else{
					$('#types').val('eurreka');
					$('.otherplatform').attr('data-feed','176798');
					$(".otherplatform").css("display", "");
				}	
                

            }else if(val == 'desktop'){               
                $.ajax({cache: false,
                    url: "ajax_wizard_unique_flow.php",
                    type:"POST",
                    data:{radio:"desktop"},
                    success: function(result){
                        $(".show_dsktop_div").html(result);
                        $(".otherplatform").css("display", "none"); 
                    }
                });
                $(".c_name_erro").html(' ');
                $(".desktop_div").show();
            }else if(val == "mobile"){
                $.ajax({cache: false,
                    url: "ajax_wizard_unique_flow.php",
                    type:"POST",
                    data:{radio:"mobile"},
                    success: function(result){
                        $(".show_dsktop_div").html(result);
                        $(".otherplatform").css("display", ""); 
                    }
                });
                if(campaign_name != ""){
					$('#types').val('yeessh');
                }
            }
        });
	$(document).on("click",".mob", function(){
	 $mobilecat = $(this).val();
		 if( $mobilecat == 'Mainstream'){
			$('#types').val('yeessh');
			$('.otherplatform').attr('data-feed','104433');
		 }else if($mobilecat == 'adult'){
			$('#types').val('yeessh');
			$('.otherplatform').attr('data-feed','142890');
		 }else{
			$('#types').val('yeessh');
			$('.otherplatform').attr('data-feed','348260');
		 }		 

	});
    $(document).on("click",".catgorie", function(){
        $(".otherplatform").css("display", "");
        $(".c_name_erro1").html('');
        var campaign_name = $("#campaign_name").val();
        var checkAdultTraffic = $("input[name='allow_adult_traffic']:checked").length;
        if(campaign_name == ""){
            $(".c_name_erro").html('Please enter campaign name');
            $(this).prop('checked', false);
            return false;   
        }
        $(".c_name_erro,.cat_name_erro").html(' ');
        $(this).prop('checked', true);
        var category = $(this).val();
        if(checkAdultTraffic == 1 ){
           var adulttraf = "yes";
        }else{
             var adulttraf = "no";
        }
        
        if(category == '111'){
			    $('#types').val('yeessh');
				$("input[name='allow_adult_traffic']").prop('checked', true);
				$('.otherplatform').attr('data-feed','117382');
            }else if(category == '102' || category == '109'){
               $('#types').val('myDsp');

            } else if(category == '205'){
				$('#types').val('yeessh');
				$('.otherplatform').attr('data-feed','348260');
            } else{
				$('#types').val('yeessh');
				$('.otherplatform').attr('data-feed','80335');
            } 
     });
    $(document).on("click",".allow_adult_traffic", function(){
        $(".otherplatform").css("display", "");
        var campaign_name = $("#campaign_name").val();
        var category =  $("input[name='category']:checked").val();
        if(campaign_name == ""){
            $(".c_name_erro").html('Please enter campaign name');
            $(this).prop('checked', false);
            return false;   
        }
        
        $(".c_name_erro,.cat_name_erro").html(' ');
        $(".c_name_erro,.cat_name_erro1").html(' ');
        var checkAdultTraffic = $("input[name='allow_adult_traffic']:checked").length;
		
        if(checkAdultTraffic == 1 ){
           var adulttraf = "yes";
            $(this).prop('checked', true);
        }else{
          var adulttraf = "no";
           $(this).prop('checked', false);
        }
           
        if(category == '111'){
			$('#types').val('yeessh');
			$('.otherplatform').attr('data-feed','117382');
            }else if(category == '102' || category == '109'){
               $('#types').val('myDsp');
			   $('.otherplatform').attr('data-feed','');
            } else if(category == '205'){
				$('#types').val('yeessh');
				$('.otherplatform').attr('data-feed','348260');
            } else{
				$('#types').val('yeessh');
				$('.otherplatform').attr('data-feed','80335');
	    }
    });
	/// ******** Final Submit ********************//
    $('body').on('click', '.otherplate', function(e) {
	
        e.preventDefault();
    var campaign_name = $("#campaign_name").val();
	  
    var category =  $("input[name='category']:checked").val();
    var target = $(this).attr('target') ;
	if(target != '_blank' && target != ''){ 
		if(typeof category == 'undefined') { 
			$(".c_name_erro1").html('Please select the category');
			$(this).prop('checked', false);
			return false;   
		}
	}
				 
	if(campaign_name == ""){
	    $(".c_name_erro").html('Please enter campaign name');
		return false;   
	}
	var checkAdultTraffic = $("input[name='allow_adult_traffic']:checked").length;
	if(checkAdultTraffic == 1 ){
		var adulttraf = "yes";
		if(typeof category == 'undefined') { 
			$(".c_name_erro1").html('Please select the category');
		return false;   
		}
	}else{
		var adulttraf = "no";
	}
	var platformType =  $('#types').val();
	
    var traficCatgeroy = $("input[name='traffic_from']:checked").val();
	if(traficCatgeroy == 'mobile'){
		var mobleCatgeroy = $("input[name='campaign_about']:checked").val();
		if(typeof mobleCatgeroy == 'undefined') { 
			$(".c_name_erro2").html('Please select the Campaign about checkbox.');
		return false;   
		}
	}		
	$(".c_name_erro2").html('');
	$(".c_name_erro1").html('');
	if(platformType == 'myDsp'){
		$("#messageRedirect").text("Accessing Mydsp traffic");
	}else if(platformType =='yeessh'){
		$("#messageRedirect").text("Accessing Yeesshh traffic");
	}else if(platformType =='eurreka'){
		$("#messageRedirect").text("Accessing Eureekkaa traffic");
	}
	if(category){
		var category = $("input[name='category']:checked").val();
	}else{
		var category = "";
	}
	
	var feedvalue  = $('.otherplatform').attr('data-feed');
	$('.loader').show();
	//alert();
		$.ajax({
			cache: false,
			url: "new_campaign_create_unique_flow.php",
			type:"POST",
			data:{campaign_name:campaign_name,adulttraf:adulttraf,platformType:platformType,category:category, feedvalue:feedvalue},
			success: function(result){
				if(target == '_blank'){ 
					adult_email(category,adulttraf);
					window.open(result,'_blank'); 
					window.location="https://mydsp.yeesshh.com/platforms_campaingn_unique_flow.php"; 
				}else{
					adult_email(category,adulttraf);
					window.location= result; 
				}
				setTimeout(function(){   
					$('.loader').hide();
				}, 3000);
		    }
		});
	});
   </script>
<script>

/// eamil to tanya //
  function adult_email(category,adulttraf){
	if( category != '111' && adulttraf == "yes"){

		$.ajax({
			cache: false,
			url: "Adult_email_unique_flow.php",
			type:"GET",
			success: function(result){
		    }
		});
	
	}
 }
</script>
</body>
</html>


