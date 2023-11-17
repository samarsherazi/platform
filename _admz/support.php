<?
$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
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
?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Support - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
	<link rel="icon" type="image/png" href="images/favicon.png">
	<link href="http://cdnjs.cloudflare.com/ajax/libs/select2/4.0.0/css/select2.min.css" rel="stylesheet" />
	<link href="css/select2.css" rel="stylesheet" />
	<link href="css/newstyle.css" rel="stylesheet" type="text/css" />
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
  <body class="skin-red-light layout-top-nav fixed">
  <img src="" style="width:0px;height:0px;position:absolute;top:-10px;left:-10px;" id="imgscript">
    <div class="wrapper">

<? require_once 'account_menu.php'; ?>      
      
      
      
      
      
      
      
      
      <!-- Full Width Column -->
      <div class="content-wrapper">
        <div class="container">
          <!-- Content Header (Page header) -->
          <section class="content-header">
            <h1>
              Support
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          

          
          <div class="row">


			<div class="col-md-12">
			
			<div class="panel panel-default">
			<div class="panel-heading"><h4 class="panel-title">Write to an user</h4></div>
			<div class="panel-body supportform">
			<form action="support.php" method=post>
			<div class="col-md-2 col-md-offset-2">
			Username : 
			</div>
			<div class="col-md-3">
			<input class="form-control" name="writeto"> 
			</div>
			<div class="col-md-2">
			<button type=submit name="dds" class="btn btn-block btn-primary">Proceed</button> 
			</div>
			</form>
			<? if(isset($_POST['dds'])){
			$uuuu = $_REQUEST['writeto'];
			$test = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$uuuu'"));
			if($test[username]!=''){
			mysql_query("INSERT INTO `supportadmin` VALUES('','$uuuu')");
			} else {
			echo '<p class="text-danger">Ooops, user name does not exist!!!</p>';
			}
			} ?>
			</div>
			</div>
			
			</div>


			
		<? 
		$a = mysql_query("SELECT * FROM `supportadmin`");
		while($row=mysql_fetch_array($a)){
		
		$userid = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$row[user]'"));
		$row[user]=$userid[id];
		
		echo '
            <div class="col-md-6">
              <!-- Chat box -->
              <div class="box box-default">
                <div class="box-header">
                  <i class="fa fa-comments-o fa-fw" style="font-size:15px;"></i>
                  <h3 class="box-title">'.$userid[username].' </h3>
                  <div class="box-tools pull-right">
                    <div class="btn-group" data-toggle="btn-toggle" >
                    	<a onclick="window.location=\'support_ban.php?user='.$userid[username].'\'" class="btn btn-box-tool">BAN CHAT ACCESS</a>
                    </div>
                  </div>
                </div>
                <div class="box-body chat" id="chat-box-'.$row[user].'" style="">
                </div><!-- /.chat -->
                <div class="box-footer">
                <form method=post action=support.php id="chat-form-'.$row[user].'">
                  <div class="input-group">
                    <input class="form-control" placeholder="Type message..." id="inp-'.$row[user].'" name="inp" autocomplete="off"/>
                    <div class="input-group-btn">
                      <button class="btn btn-success" type=submit><i class="fa fa-plus"></i></button>
                    </div>
                  </div>
                  </form>
                </div>
              </div><!-- /.box (chat box) -->
              </div><!-- /.col -->
              ';
              }
              ?>
              
              
              
              
              

          </div><!-- /.row -->
          
          

          </section><!-- /.content -->
        </div><!-- /.container -->
      </div><!-- /.content-wrapper -->
      <footer class="main-footer">
        <div class="container">
	        Copyright protected &copy; 2015-<?=date("Y");?> <b>Yeesshh Ltd.</b> All rights reserved.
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
	$(document).ready(function(){
	  $('#chat-box').slimScroll({
	    height: '250px'
	  });
	});
	</script>
	
	<script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
    
    
    
	<? 
	$a = mysql_query("SELECT * FROM `supportadmin`");
	while($row=mysql_fetch_array($a)){
		$userid = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$row[user]'"));
		$row[user]=$userid[id];

	echo '
	    function loadsupport'.$row[user].'(){
	    $("#chat-box-'.$row[user].'").load("support_load.php?user='.$row[user].'");
	    setTimeout(function(){
	            var scrollTo_int = $("#chat-box-'.$row[user].'").prop("scrollHeight") + "px";
	            $("#chat-box-'.$row[user].'").slimScroll({
	                scrollTo : scrollTo_int,
	                height: "250px",
	                start: "bottom",
	                alwaysVisible: true
	            });
	            },200);
	    }
	    loadsupport'.$row[user].'();
	    setInterval(function(){ loadsupport'.$row[user].'(); }, 10000);
	    
	    $("#chat-form-'.$row[user].'").submit(function(e){
	        var inpval = document.getElementById("inp-'.$row[user].'").value;
			$.post( "support_send.php?user='.$row[user].'", { inp: ""+inpval+"" } );
	        document.getElementById("inp-'.$row[user].'").value="";    
			setTimeout(function(){ loadsupport'.$row[user].'(); },200);
			e.preventDefault();
		});
	';
	}
	?>
	
	
	
    </script>
    
    
    <script>
    function bidCalculator(){
    var country = document.getElementById("country").options[document.getElementById("country").selectedIndex].value;
    var category = document.getElementById("category").options[document.getElementById("category").selectedIndex].value;
    var browser = document.getElementById("browser").options[document.getElementById("browser").selectedIndex].value;
    var os = document.getElementById("os").options[document.getElementById("os").selectedIndex].value;
    var origin = document.getElementById("origin").options[document.getElementById("origin").selectedIndex].value;
    $.post( "action_bid_calculator.php?country="+country+"&category="+category+"&browser="+browser+"&os="+os+"&origin="+origin+"", function( data ) {
	  $( "#tbresult" ).html( data );
	});
    }
    </script>

  </body>
</html>
