<?
require_once 'config.php';
if($_REQUEST['r']!=''){ $r=$_REQUEST['r']; $rtime = time()+86400; setcookie("ref",$r,$rtime,"/",".popundertotal.com"); }
$uri = $_SERVER['REQUEST_URI']; $uri = explode("/",$uri); $uri = $uri[2]=='' ? $uri[1] : $uri[2]; $uri=explode("?",$uri); $uri=$uri[0]; $uri = str_replace(".php","",$uri);
?><!DOCTYPE html>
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
  <link rel="stylesheet" href="style.css">
  <link href='https://fonts.googleapis.com/css?family=Open+Sans:400' rel='stylesheet' type='text/css'>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-97850161-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-97850161-1');
</script>  
</head>
<body itemscope itemtype="https://schema.org/WebPage">


<header>
<nav class="navbar navbar-findcond navbar-fixed-top" style="background-image:url(images/downdiv3.png); background-position:center top;background-color:transparent !important;">
  <div class="container">
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php" style="padding:11px 0px 0px 0px;"><img src="images/logo.png" alt="myDSP" style="height:40px;"></a>
    </div>

    <!-- Collect the nav links, forms, and other content for toggling -->
    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      <ul class="nav navbar-nav">
        <li <? if($uri=='publishers') { echo 'class="active"'; } ?>><a href="publishers.php">Publishers</a></li>
        <li <? if($uri=='advertisers') { echo 'class="active"'; } ?>><a href="advertisers.php">Advertisers</a></li>
        <li <? if($uri=='faq') { echo 'class="active"'; } ?>><a href="faq.php">F.A.Q.</a></li>
        <li <? if($uri=='insights' || $uri=='insights_view' || $uri=='regulation' || $uri=='tos' || $uri=='privacy' || $uri=='live_rates' || $uri=='latest_payments' || $uri=='contact') { echo 'class="active"'; } ?>><a href="insights.php">Insights</a></li>
        <li <? if($uri=='blog' || $uri=='article') { echo 'class="active"'; } ?>><a href="blog.php">Help</a></li>
      </ul>
      <ul class="nav navbar-nav navbar-right">
      
      <? if(!(isset($_COOKIE['PuTlogged']))){ ?>
        <li <? if($uri=='login') { echo 'class="active"'; } ?>><a href="login.php">Login</a></li>
        <li <? if($uri=='register') { echo 'class="active"'; } ?>><a href="register.php">Register</a></li>
      <? } else { ?>
        <li><a href="account.php">My Account</a></li>
      <? } ?>
        
      </ul>
    </div><!-- /.navbar-collapse -->
  </div><!-- /.container-fluid -->
</nav>
</header>