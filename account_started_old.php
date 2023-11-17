<?
/*
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
// $p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }
// if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if($q["status"]=='Banned') { header('location: logout.php'); die(); }
*/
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
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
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
   
    background-image: url('images/yeessshh_bg.jpg') !important;
    background-size: cover !important;
}
.content-wrapper, .right-side{
  background-color: transparent;
}
    </style>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-1"></script>
<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());
	
	// Global configs
	gtag('config', 'UA-97850161-1', {send_page_view: false});	
	gtag('config', 'UA-97850161-3', {send_page_view: false}); 

	gtag('event', 'page_view', {
	  page_title: 'Signup Verified',
	  page_location: '/signup/verified',
	  page_path: '/signup/verified',
	  send_to: ['UA-97850161-1','UA-97850161-3']
	});
	
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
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
            <div class="navbar-header">
            <a class="navbar-brand" href="account.php" style="padding:5px 0px 0px 0px;"><img src="images/logo.png" alt="myDSP" style="height:40px;"></a>
              <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                <i class="fa fa-bars"></i>
              </button>
            </div>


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
                      <span class="hidden-xs"><?=$q["username"];?></span> <span class="caret"></span>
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
          </div><!-- /.container-fluid -->
         </div>
        </nav>
      </header>
      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
          <!-- Content Header (Page header) -->
          <section class="content-header">
            <h1>How would you like to start? </h1><br><br>

              <div class="hmthreebox">
                <div class="row">
                  <div class="col-md-5 hmcmnboxcol">
                    <a href="account_just_registered.php" onclick="processClick('signup', 'confirmed', 'mydsp')">
                      <div class="hmcmnbox hmcmnbox1 ">
                        POP DESKTOP
                      </div>
                    </a>  
                  </div>          
                  <div class="col-md-5 hmcmnboxcol">
                    <a href="yeesshh_auth_handle.php" onclick="processClick('signup', 'confirmed', 'myYeesshh')">
                      <div class="hmcmnbox hmcmnbox2">
                        POP ALL DEVICES
                      </div>
                    </a>
                  </div>          
                  <div class="col-md-5 hmcmnboxcol">
                    <a href="eureekkaa_auth_handle.php" onclick="processClick('signup', 'confirmed', 'pushEureekkaa')">
                      <div class="hmcmnbox hmcmnbox3">
                        PUSH NOTIFICATIONS
                      </div>
                    </a>
                  </div>          
                </div>
              </div>
             
            
          </section>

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
		  page_location: '/signup/completed',
		  page_path: '/signup/completed',
		  send_to: ['UA-97850161-1','UA-97850161-3']
		});
	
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





<div class="modal fade bs-modal" tabindex="-1" role="dialog" id="mmodal" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"></div>
  </div>
</div>


  </body>
</html>
