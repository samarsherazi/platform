<!-- Start of HubSpot Embed Code -->
<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/4458590.js"></script>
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
<style>
   
    .fixed .content-wrapper, .fixed .right-side {
        padding-top: 90px;
    }
    .main-header nav.navbar .container {
        width: 1268px;
    }
        a.yesshbdash, a.yesshbdash:hover {
        background-color: #f8ac59 !important;
        color: #fff !important;
        text-transform: capitalize !important;
    }
    @media (max-width: 767px){
    .fixed .content-wrapper {
        padding-top: 146px !important;
    }
    }

     @media (max-width: 360px){
        .navbar-collapse.pull-left+.navbar-custom-menu {
            right: 16px !important;
        }
    }
     @media (max-width: 375px){
        .navbar-collapse.pull-left+.navbar-custom-menu {
            right: 14px !important;
        }
    }
    @media (max-width: 991px){
      .navbar-collapse.pull-left+.navbar-custom-menu {
          display: block;
          position: absolute;
          top: 78px;
          right: 40px;
      }
    }
    
</style>

<!-- End of HubSpot Embed Code -->
<?
$acumtimp = time();
mysql_query("UPDATE `users` SET `online`='$acumtimp' WHERE `username`='$user'");
?>


      <header class="main-header">       

              
        <nav class="navbar navbar-static-top">
          <div class="container">
          <div class="col-md-12">
              <!-- <div class="warning" style="padding: 5px 5px 3px 16px;text-align: center;font-weight: 700;background: white;color: #676a71;">
                <p><i class="fa fa-bullhorn"></i>  Please note our scheduled Network Maintenance time on September 20th, between 8:00PM - 10:00PM EDT.  During this planned maintenance we might experience periodic downtime.</p>
              </div> -->
		
            <div class="navbar-header">

      		<a class="navbar-brand" href="account.php" style="padding:5px 0px 0px 16px;"><img src="images/logo.png" alt="myDSP" style="height:40px;"></a>
              <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                <i class="fa fa-bars"></i>
              </button>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
              <ul class="nav navbar-nav">
                <li><a href="account.php">Dashboard</a></li>
                <li><a href="account_advertiser_new_campaign.php">New campaign</a></li>
                <li><a href="account_advertiser_campaigns.php">Campaigns</a></li>
                <!-- <li><a href="account_advertiser_reports.php">Reports</a></li> -->
                <li class="dropdown">
                  <a href="#" class="dropdown-toggle" data-toggle="dropdown">Reports <span class="caret"></span></a>
                  <ul class="dropdown-menu" role="menu">
                    <li><a href="account_advertiser_reports.php">Advertiser Reports</a></li>
                    <li><a href="account_blacklisting_reports.php">Blacklisting Reports</a></li>
                  </ul>
                </li>

                  <li class="dropdown">
                    <a href="transactions.php">Transactions</a>
                  </li>
                <!-- || $q[id] == 11147 -->
                
                  <li><a href="https://payments.yeesshh.com/PaymentProcessing/mydsp/Paypal/payment.php?adv_id=<?php echo($q[id]); ?>&p=mydsp" target=_blank>Add Funds</a></li>
                  
                  <li><a href="https://platform.yeesshh.com/dashboard.php" target="_blank" class="yesshbdash">YEESSHH Dashboard</a></li>
                

              </ul>
            </div><!-- /.navbar-collapse -->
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
                        <div class="pull-left">
                          <a href="account_profile.php" class="btn btn-default btn-flat">Profile</a>
                          <? /* if($q[username]=='tgves'){ */ ?>
                          <? if($q["usertype"]=='admin'){ ?>
                          <a href="/_admz/" class="btn btn-default btn-flat">Admin</a>
                          <? } ?>
                        </div>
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
