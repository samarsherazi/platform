<?

require_once 'config.php';
// if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
// if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);

$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));


// if($q["id"]=='') { header('location: logout.php'); die(); }
// if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
// if($q["status"]=='Banned') { header('location: logout.php'); die(); }

?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Start - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet"/>
	<link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&family=Work+Sans:wght@600;700&display=swap" rel="stylesheet">
<!-- Start of HubSpot Embed Code -->
<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/4458590.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<!-- End of HubSpot Embed Code -->  
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
    .is-fixed { position:fixed; margin-top:-191px; z-index:1000;background:#fff; }
    .labelcls { font-weight:400; padding:7px; margin:-7px; display:block; }
    .selected { background:#E2ECF3; }
    .hmthreebox{
      padding: 10px 0 20px;
    }
    .hmthreebox .row{
      /*margin-left: -5px;
      margin-right: -5px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;*/
    }
    .hmthreebox .hmcmnboxcol{
      width: 100%;
      max-width: 260px;
      padding-left: 5px;
      padding-right: 5px;
      padding-bottom: 15px;
    }
    .hmcmnbox{
      width: 100%;
      height: 200px;
        padding: 6px;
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
    }
    .hmthreebox .hmcmnboxcol:hover .hmcmnbox{
      transform: scale(1.1);
      z-index: 9;
      position: relative;
    }
    .hmthreebox a,
    .hmthreebox a:hover{
      color: #fff;
      text-decoration: none;
    }
    .hmcmnbox1{
      background: #4ac4d3;
    }
    .hmcmnbox3 {    
    background: #f13148; 
    /*color: #4ac4d3;*/
    }
    .hmcmnbox2{

      background: #fbb216;
    }
    section.content-header {
      /*height: 100vh;*/
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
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
      text-align: center;
  }
  .content-header>h1 {
      margin: 0;
      font-size: 38px;
      font-weight: 700;
  }
.hmthreebox {
    padding: 10px 0 20px;
    width: 100%;
    max-width: 786px;
    display: block;
    text-align: center;
    margin: 0px auto;
}


body .wrapper {
   
    background-image: url('images/bg_register.jpg') !important;
    background-size: cover !important;
}
.content-wrapper, .right-side{
  background-color: transparent;
}

.main-header .row{
	display: flex;
	align-items: center;
}
.navbar-custom-text{
	font-size: 12px;
	line-height: 16px;
}
.toprtcol{
	padding-left: 0;
}
.topmdcol{
	padding-left: 0;
	padding-right: 0;
}

.mobileV{
	display: none;
}

@media (max-width: 480px){
	.mobileV{
		display: block !important;
	}
	.desktopV{
		display: none !important;
	}
	.navbar-custom-text {
	    font-size: 10px;
	    line-height: 16px;
	    padding-bottom: 5px;
	}
	.formdivwrap {
   	 padding: 70px 25px !important;
	}
}

    </style>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-1"></script>
<?php

// if(isset($_GET["hubspotutk"]) && $_GET["hubspotutk"] == ""){
// 	//fixing an issue that sometimes "hubspotutk" arrives empty
// 	$_GET["hubspotutk"] = $_COOKIE["hubspotutk"];
// }

$page_location = "/signup/verified";

if(isset($_GET["gclid"])){
	$page_location.= "/?gclid=".$_GET["gclid"]."&utm_term=".$_GET["utm_term"]."&utm_source=".$_GET["utm_source"]."&utm_medium=".$_GET["utm_medium"]."&utm_campaign=".$_GET["utm_campaign"]."&hsa_cam=".$_GET["hsa_cam"]."&hsa_grp=".$_GET["hsa_grp"]."&hsa_mt=".$_GET["hsa_mt"]."&hsa_src=".$_GET["hsa_src"]."&hsa_ad=".$_GET["hsa_ad"]."&hsa_acc=".$_GET["hsa_acc"]."&hsa_net=".$_GET["hsa_net"]."&hsa_kw=".$_GET["hsa_kw"]."&hsa_tgt=".$_GET["hsa_tgt"]."&hsa_ver=".$_GET["hsa_ver"]."&hubspotutk=".$_GET["hubspotutk"];
}

?>	
<script>
    
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());
	
	// Global configs
	gtag('config', 'UA-97850161-1', {send_page_view: false});	
	gtag('config', 'UA-97850161-3', {send_page_view: false}); 

	gtag('event', 'page_view', {
	  page_title: 'Signup Verified',
	  page_location: '<?php echo $page_location;?>',
	  page_path: '/signup/verified',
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
  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<?
    $acumtimp = time();
    mysql_query("UPDATE `users` SET `online`='$acumtimp' WHERE `username`='$user'");
    ?>
      <header class="main-header">               
        <nav class="navbar navbar-static-top">
          <div class="container">
          <div class="col-md-12">

          	<div class="row">

          		<div class="col-md-2 topltcol ">
		            <div class="navbar-header">
		            <a class="navbar-brand" href="account.php" style="padding:5px 0px 0px 0px;"><img src="images/logo.png" alt="myDSP" style="height:40px;"></a>
		              <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
		                <i class="fa fa-bars"></i>
		              </button>
		            </div>

		        </div>


			<div class="col-md-10 toprtcol">		
            <!-- Navbar Right Menu -->
              <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                  <!-- User Account Menu -->
                  <li class="dropdown user user-menu">
                    <!-- Menu Toggle Button -->
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                      <!-- The user image in the navbar-->
                      <img src="images/user.png" class="user-image" alt="User Image"/>
                      <!-- hidden-xs hides the username on small devices so only the image appears. -->
                  	 <span class="caret"></span> 
                    </a>
                    <ul class="dropdown-menu">
                      <!-- The user image in the menu -->
                      <li class="user-header">
                        <img src="images/user.png" class="img-circle" alt="User Image" />
                        <p>
                          <?=$p["f_name"];?> <?=$p["l_name"];?> (<b> <?=$q["username"];?> </b>)
                          <small>Member since <?=date("F, Y",$q["reg_date"]);?></small>
                        </p>
                      </li>
                      <!-- Menu Footer-->
                      <li class="user-footer">
                        <div class="pull-right">
                          <a href="logout.php" class="btn btn-default btn-flat">Sign out</a>
                        </div>
                      </li>
                    </ul>
                  </li>
                </ul>
              </div><!-- /.navbar-custom-menu -->

          </div>
          </div>
          </div><!-- /.container-fluid -->
         </div>
        </nav>
      </header>
      <!-- Full Width Column -->


      
        <div class="content-wrapper">
          <div class="container formdivwrap">
            <div class="formdiv">
            <!-- Content Header (Page header) -->
            <section class="content-header">
              <h4>How would you like to start? </h4>
                <div class="hmthreebox">
                  <div class="row">
                    <div class="col-md-5 hmcmnboxcol">
                      <?php  if($_GET['hubspotutk']){
                        $hubspotutk = $_GET['hubspotutk'];
                      }else{
                         $hubspotutk = '';
                      }
                      ?>
                      <a href="https://mydsp.yeesshh.com/account.php?hubspotutk=<?php echo $hubspotutk;?>" onclick="processClick('signup', 'confirmed', 'mydsp')">
                        <div class="hmcmnbox hmcmnbox1 ">
                          POP DESKTOP
                          <div class="btmtxt">
                            <span>(myDSP)</span>
                          </div>
                        </div>
                      </a>  
                    </div>          
                    <div class="col-md-5 hmcmnboxcol">
                      <a href="yeesshh_auth_handle.php?hubspotutk=<?php echo $hubspotutk;?>" onclick="processClick('signup', 'confirmed', 'myYeesshh')">
                        <div class="hmcmnbox hmcmnbox2">
                          POP ALL DEVICES
                            <div class="btmtxt">  
                              <span>(DSP)</span>
                              <span class="agrsvmat">Aggressive material not allowed</span>
                            </div>
                        </div>
                      </a>
                    </div>          
                    <div class="col-md-5 hmcmnboxcol">
                      <a href="eureekkaa_auth_handle.php?hubspotutk=<?php echo $hubspotutk;?>" onclick="processClick('signup', 'confirmed', 'pushEureekkaa')">
                        <div class="hmcmnbox hmcmnbox3">
                          PUSH NOTIFICATIONS
                            <div class="btmtxt">
                              <span>(eureekkaa)</span>
                            </div>
                        </div>
                      </a>
                    </div>          
                  </div>
                </div>
               
              
            </section>

          </div><!-- /.container -->
        </div><!-- /.content-wrapper -->
      </div>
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
	<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/js/select2.min.js"></script>
    <script src="plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>	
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
<?php

$page_location = "/signup/completed";

if(isset($_GET["gclid"])){
	$page_location.= "/?gclid=".$_GET["gclid"];
}

if(isset($_GET["gclid"])){
  $page_location_new.= "https://".$_SERVER['HTTP_HOST']."/signup/completed/?gclid=".$_GET["gclid"]."&utm_term=".$_GET["utm_term"]."&utm_source=".$_GET["utm_source"]."&utm_medium=".$_GET["utm_medium"]."&utm_campaign=".$_GET["utm_campaign"]."&hsa_cam=".$_GET["hsa_cam"]."&hsa_grp=".$_GET["hsa_grp"]."&hsa_mt=".$_GET["hsa_mt"]."&hsa_src=".$_GET["hsa_src"]."&hsa_ad=".$_GET["hsa_ad"]."&hsa_acc=".$_GET["hsa_acc"]."&hsa_net=".$_GET["hsa_net"]."&hsa_kw=".$_GET["hsa_kw"]."&hsa_tgt=".$_GET["hsa_tgt"]."&hsa_ver=".$_GET["hsa_ver"]."&hubspotutk=".$_GET["hubspotutk"];
}

?>	
	<script>
         var cid;
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }

        
    $(window).on('scroll', function(){
	
	if($(window).scrollTop() > 191 ) {
		$("#sndmenu").addClass('is-fixed');	
		$("#sndmenu").width($("#sndmenu").parent().width());
	} else {
		$("#sndmenu").removeClass('is-fixed');
	}
	});
	
	function processClick(gaCategory, gaAction, gaLabel){
		
		/**/
		var gaAccount = "";
		switch(gaLabel) {
		  case "pushEureekkaa":
			gaAccount = "UA-97850161-3";
			break;
		  case "myYeesshh":
			gaAccount = "UA-97850161-1";
			break;
		  case "mydsp":
		  default:
			gaAccount = "UA-97850161-2";
		}
		
		gtag('event', 'page_view', {
		  page_title: 'Signup Completed',
		  page_location: '<?php echo $page_location;?>',
		  page_path: '/signup/completed',
		  send_to: ['UA-97850161-1','UA-97850161-3']
		});

    gtag_report_conversion();
<?php
		if(isset($_COOKIE["lp_visited"]) && $_COOKIE["lp_visited"] !=""){
				$lp_visited = trim(strtolower($_COOKIE["lp_visited"]));
				$page_path = "";
				switch($lp_visited){
					case "push":
									$page_path = "/signup/completed-push"; 
									break;
					case "pop":
									$page_path = "/signup/completed-pop"; 
									break;
				}
				echo "gtag('event', 'page_view', {page_title: 'Signup Completed',page_location: '$page_path',page_path: '$page_path',send_to: ['UA-97850161-1']});";
		
		}
?>
		/*
		gtag('event', 'Signup Completed', {'send_to': ['UA-97850161-5'],'event_category' : 'User Acquisition','event_label' : 'Single Signup'});
		gtag('event', 'Signup Completed', {'send_to': ['UA-97850161-5','UA-97850161-1','UA-97850161-3'],'event_category' : 'User Acquisition','event_label' : 'Single Signup '+gaLabel});
		ga('create', gaAccount, 'auto');
		ga('send', 'pageview');
		ga('send', 'event', gaCategory, gaAction, gaLabel);
		*/

		return true;
	}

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
								'send_to': 'AW-471447742/L11HCJ2nwesBEL7x5uAB',
								'transaction_id': '',
								'event_callback': callback
						});
						return false;
		}

</script>




<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>



<style>
   .one-line { border-radius:1px; box-shadow:0px 0px 0px #fff; padding: 6px 12px 6px 12px; height:auto; border: 1px solid #e0e0e0; font-size:14px;box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075); }
   label {
      margin-top: 5px;
      color: #646464;
      font-weight: bold;
      font-family: 'Roboto Condensed', sans-serif;
      font-size: 14px;
     }
   p { font-size:14px !important;color:#838181; font-weight:400; }
   h9 { color:#333; font-weight:bold;line-height:20px;margin-bottom:10px; font-size:16px;font-weight: 600; display:block;}
   .or { /*border-top:1px solid #ddd;*/ margin-top:20px;margin-bottom:0px;}
   .or span { position:absolute; padding:5px 10px;background:#fff; margin-top:-15px; margin-left:-20px;font-size: 12px;}
   .btn { border-radius:0px; }
   body {  font-family: 'Roboto Condensed', sans-serif;font-size: 14px;background-image: url(images/yeessshh_bg.jpg);background-size: cover; }
   html { background:transparent !important; }
   .registermain{
    padding: 40px 20px;
   }
   .or p{
    font-size: 12px!important;
    margin-bottom: 5px;
   }
   .or p a{
    text-decoration: underline;
   }
   .formdivwrap{
    padding: 40px 35px;
   }
   .formdiv{
    max-width: 600px;
    background: #fff;
    border-radius: 15px;
    padding: 30px 40px;
    margin: 0 auto; 
     }
     .formdiv .content-header{
      padding: 0;
     }
     .formdiv h1{
      text-align: center;
     }
     .logo-div{
        display: inline-block;
            width: 100%;
            max-width: 580px;
            margin-bottom: 20px;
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
           border-radius: 3px;
            border: 1px solid #fff;
     }
     .crtbtn:hover{
        background-color: #1fa7df;
          border-color: #1ea1d6;
          color: #FFFFFF;
          border: 1px solid #fff;
     }
     .crtbtnwht{
      background: #fff;
        border: none;
        color: #555;
        font-size: 12px;
        padding: 5px 10px;
        width: 100%;
        border: 1px solid #e7eaec;
        font-family: 'Roboto Condensed', sans-serif;
        border-radius: 3px;
     }
     .crtbtnwht:hover{
           border: 1px solid #d2d2d2;
     }
     .crtbtnwht:active{
         box-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);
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

    .formSection{
      display: none;
    }

    @media(max-width: 480px){
      .formdivwrap {
        padding: 40px 25px;
      }
      .formdiv h1 {        
        font-size: 24px;
        line-height: 26px;        
     }

    }

</style>

  </body>
</html>
