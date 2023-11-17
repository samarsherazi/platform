<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
if($p[id]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q[ip]) { header('location: logout.php'); die(); }
if($q[status]=='Banned') { header('location: logout.php'); die(); }

?><!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>New website - PopUnderTOTAL</title>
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
              Add a new website
              <small>All fields are mandatory</small>
            </h1>
          </section>

          <!-- Main content -->
          <section class="content">
          
          <div class="row">


            



			<div class="col-md-8">
			
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-external-link fa-fw"></i> Website information</h3>
                </div>
                <form action="account_publisher_new_website.php" method=post>
                <div class="box-body">
                <?
                if(isset($_POST['dosub'])){
$docref = $_SERVER['HTTP_REFERER'];
if(!(preg_match("/popundertotal.com/i",$docref))){ die(); }
                $domain = $_REQUEST['domain'];
                $adult = (int)$_REQUEST['adult'];
                $domain = str_replace("http://","",$domain);
                $domain = str_replace("www.","",$domain);
                $domain = str_replace("/","",$domain);
                $domain = htmlspecialchars($domain,ENT_QUOTES);
				if(preg_match("/.blogspot./i",$domain)){
				$domain = explode(".",$domain);
				$domain = $domain[0].'.'.$domain[1].'.com';
				}
                $title = htmlspecialchars(strip_tags($_REQUEST['title']),ENT_QUOTES);
                $description = htmlspecialchars(strip_tags($_REQUEST['description']),ENT_QUOTES);
                $category = htmlspecialchars(strip_tags($_REQUEST['category']),ENT_QUOTES);
                $key1 = htmlspecialchars(strip_tags($_REQUEST['key1']),ENT_QUOTES);
                $key2 = htmlspecialchars(strip_tags($_REQUEST['key2']),ENT_QUOTES);
                $key3 = htmlspecialchars(strip_tags($_REQUEST['key3']),ENT_QUOTES);
                $key4 = htmlspecialchars(strip_tags($_REQUEST['key4']),ENT_QUOTES);
                $key5 = htmlspecialchars(strip_tags($_REQUEST['key5']),ENT_QUOTES);
                
                $test = mysql_num_rows(mysql_query("SELECT `id` FROM `websites` WHERE `domain`='$domain'"));
                
                if($domain==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter the domain.</p>
                </div>';
                } else if($title==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter your website title.</p>
                </div>';
                } else if($description==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter your website description.</p>
                </div>';
                } else if($category=='9999'){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must select a category.</p>
                </div>';
                } else if($key1=='' || $key2=='' || $key3=='' || $key4=='' || $key5==''){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>You must enter your website keywords.</p>
                </div>';
                } else if ($test>'0'){
                echo '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-warning"></i> Warning!</h4>
                <p>This website already exists in our database.</p>
                </div>';
                } else {
                echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="fa fa-check-square-o"></i> Success!</h4>
                <p>You have successfully submitted your website for verification.</p>
                </div>';
				$time = time();
				mysql_query("INSERT INTO `notifications` (`username`,`title`,`description`,`type`,`date`,`status`) VALUES('$user','Website submission','Your website has been successfully added. A <b>myDSP</b> agent will review it A.S.A.P.','info','$time','1')");
                mysql_query("INSERT INTO `websites` (`username`,`domain`,`title`,`description`,`key1`,`key2`,`key3`,`key4`,`key5`,`category`,`rate`,`status`,`allow_adult`) VALUES('$user','$domain','$title','$description','$key1','$key2','$key3','$key4','$key5','$category','0.8','Pending','$adult')");
                }
                
                }
                ?>
                
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Domain :</label>
                </div>
                <div class="col-md-5">
                  <div class="input-group">
                    <span class="input-group-addon">http://</span>
                	<input type="text" name="domain" class="form-control" placeholder="Domain name" value="<?=$_REQUEST['domain'];?>">
                  </div>
                </div>
                <div class="col-md-4">
                <div style="line-height:16px !important;font-size:12px;">DO NOT include the www. part<br>Type only the domain name : example.com</div>
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Website title :</label>
                </div>
                <div class="col-md-8">
                <input type="text" name="title" class="form-control" placeholder="Website title" value="<?=$_REQUEST['title'];?>">
                </div>
                </div>
                
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Website description :</label>
                </div>
                <div class="col-md-8">
                <textarea name="description" class="form-control" placeholder="Website description" rows=3><?=$_REQUEST['description'];?></textarea>
                </div>
                </div>
             
   
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Category :</label>
                </div>
                <div class="col-md-5">
						<select name="category" id="category">
						<option value='9999'>--- Select a category ---</option><option value='1'>Adult</option><option value='2'>Arts</option><option value='3'>Automotive/Auto</option><option value='4'>Blog/Chat/Forum</option><option value='5'>Business/Finance</option><option value='7'>Childrens</option><option value='8'>Classifieds</option><option value='6'>Computers</option><option value='9'>Dating</option><option value='10'>Diet/Fitness</option><option value='15'>Downloads</option><option value='11'>Education</option><option value='12'>Entertainment</option><option value='13'>Family</option><option value='14'>Flowers/Greetings</option><option value='41'>Gambling/Casino</option><option value='16'>Games</option><option value='17'>Health</option><option value='18'>Hobbies/Leisure/Special Interests</option><option value='19'>Home/Gardening</option><option value='20'>Image Sharing/Hosting</option><option value='21'>IT/Webmasters</option><option value='22'>Men</option><option value='23'>Movies</option><option value='24'>Music</option><option value='25'>News</option><option value='40'>Other</option><option value='26'>Pets</option><option value='27'>Real Estate</option><option value='28'>Religion/Spirituality</option><option value='29'>Restaurants/Food</option><option value='30'>Science/Technology</option><option value='31'>Search</option><option value='32'>Shopping</option><option value='33'>Social Networking</option><option value='34'>Sports</option><option value='35'>Streaming/Video</option><option value='36'>Style/Fashion</option><option value='37'>Television</option><option value='38'>Travel</option><option value='39'>Women</option>
						</select>
                </div>
                </div>


                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Website keywords :</label>
                </div>
                <div class="col-md-4" style="line-height:5px">
                <input type="text" name="key1" class="form-control" placeholder="Keyword 1" value="<?=$_REQUEST['key1'];?>"><br>
                <input type="text" name="key2" class="form-control" placeholder="Keyword 2" value="<?=$_REQUEST['key2'];?>"><br>
                <input type="text" name="key3" class="form-control" placeholder="Keyword 3" value="<?=$_REQUEST['key3'];?>"><br>
                <input type="text" name="key4" class="form-control" placeholder="Keyword 4" value="<?=$_REQUEST['key4'];?>"><br>
                <input type="text" name="key5" class="form-control" placeholder="Keyword 5" value="<?=$_REQUEST['key5'];?>">
                </div>
                <div class="col-md-5">
                <div style="line-height:16px !important;font-size:12px;">Type the most important 5 keywords that relate to your website content. These keywords are very important because the highest bidding campaigns depend on keywords.</div>
                </div>
                </div>

             
   
                <div class="row form-group">
                <div class="col-md-3" align=right>
                <label>Allow adult ads :</label>
                </div>
                <div class="col-md-3">
						<select name="adult" id="adult">
						<option value='0'>No</option><option value='1'>Yes</option>
						</select>
                </div>
                <div class="col-md-6">
                <div style="line-height:16px !important;font-size:12px;color:red;">Please be informed that allowing adult ads on a website that may have content which might interest audiences below 18 years old is strictly forbidden.</div>
                </div>
                </div>

                
				</div>
				<div class="box-footer" align=right>
					<button type="submit" name="dosub" class="btn btn-danger">Submit website for verification</button>
				</div>
				</form>
              </div>
			
			</div>
			
			<div class="col-md-4">
              <div class="box box-danger">
                <div class="box-header with-border">
                  <h3 class="box-title"><i class="fa fa-warning fa-fw"></i> Important</h3>
                </div>
                <div class="box-body">

				<p>Newly added websites are submitted for verification in order for us to check whether they are compliant with our <a href="tos.php">Terms of Service</a>, <a href="privacy.php">Privacy Policy</a> and <a href="regulation.php">Regulation</a>.</p>
				<p>We strongly advise you to read the <a href="regulation.php">regulation</a> throughly before adding a website.</p>
				<hr>
				<p>Please complete the required fields when adding a website with detailed and accurate information. We advise you to do so considering that the revenue you will be receiving depends on the information submitted when adding a website.</p>
				<p></p>
				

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
	$("select").select2({minimumResultsForSearch : 5});
	</script>
	<script>
    function lscript(url){
    document.getElementById("imgscript").src=url;
    }
    </script>

  </body>
</html>
