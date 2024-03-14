<!-- Start of HubSpot Embed Code -->
<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/4458590.js"></script>
<!-- End of HubSpot Embed Code -->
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
<?
$acumtimp = time();
mysql_query("UPDATE `users` SET `online`='$acumtimp' WHERE `username`='$user'");
?>
<style type="text/css">
    .custom-background-color {
        background: -webkit-linear-gradient(110deg, #ffffff 80%, <?php echo $appBackgroundColor; ?> 20%);
        background: -o-linear-gradient(110deg, #ffffff 80%, <?php echo $appBackgroundColor; ?> 20%);
        background: -moz-linear-gradient(110deg, #ffffff 80%, <?php echo $appBackgroundColor; ?> 20%);
        background: linear-gradient(110deg, #ffffff 80%, <?php echo $appBackgroundColor; ?> 20%);
    }

    .content-wrapper{
        margin-top: 70px;
    }
</style>

<style type="text/css">
  a.yesshbdash {
    background-color: #f8ac59 !important;
    color: #fff !important;
    text-transform: capitalize !important;
}

a.yesshbdash{
   padding: 15px 30px !important;
}
.custom-header{
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
}
.nav>li>a{
  padding-left:20px;
  padding-right: 20px;
}


.dropdown-menu li {
    width: 100% !important;
}
.warning {
    border-bottom: 1px solid #eee;
    padding-top: 10px;
    margin-bottom: 10px;
}

@media(max-width: 375px){
  .warning p {
      font-size: 12px;
      margin: 0;
  }
}

</style>
<script>
//   $(document).ready(function() {
//     $('#ncamp').click(function(event){
//     event.preventDefault();
//     alert(" Please note our scheduled Network Maintenance window January 18 to 19th during which periodic downtime could be experienced.");
// });
//   });
  </script>
      <header class="main-header">               
        <nav class="navbar navbar-static-top custom-background-color">
          <div class="container">
          <div class="col-md-12">
            <div class="warning" style="text-align: center;font-weight: 700;background: transparent;color: #676a71;">

                  <style type="text/css">
                    .content-wrapper{
                      margin-top: 70px;
                    }
                  </style>
                        <p style="
                             display: none; 
                            /* background: yellow; */
                        "><i class="fa fa-bullhorn"></i> The scheduled migration has completed, we continue to validate data retroactively.  Please contact support should you encounter any problems as the change is completed.</p>
            </div>
          </div>
          <div class="col-md-12 custom-header">

              
          
          
            <div class="navbar-header">
          <a class="navbar-brand" href="account_advertiser_campaigns.php" style="padding:5px 15px 0px 16px;"><img src="https://platform.yeesshh.com/images/logo.png" alt="myDSP" style="height:40px;"></a>
              <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                <i class="fa fa-bars"></i>
              </button>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
              <ul class="nav navbar-nav">
                <!-- <li><a href="account.php">Dashboard</a></li> -->
                <!-- <li><a href="account_advertiser_new_campaign.php">New campaign</a></li> -->
                
                 <li class="dropdown">
                  <a href="#" class="dropdown-toggle" data-toggle="dropdown">Reports <span class="caret"></span></a>
                  <ul class="dropdown-menu" role="menu">
                    <li><a href="account_advertiser_reports.php?shortby=date">Reports by Date</a></li>
                    <li><a href="account_advertiser_reports.php?shortby=campaign">Reports by Campaign</a></li>
                    <li><a href="account_advertiser_reports.php?shortby=country">Reports by Country</a></li>
                    <!-- <li><a href="account_blacklisting_reports.php">Blacklisting Reports</a></li> -->
                  </ul>
                </li>

                <li class="dropdown">
                  <a href="#" class="dropdown-toggle" data-toggle="dropdown">Campaigns <span class="caret"></span></a>
                  <ul class="dropdown-menu" role="menu">
                  <li><a href="https://{$platformYeesshhSubDomain}/wizard.php">New campaign</a></li>
                    <!-- <li><a href="#" id="ncamp">New campaign</a></li> -->
                    <li><a href="account_advertiser_campaigns.php">Campaigns</a></li>
                    <!-- <li><a href="account_advertiser_campaign_pendings.php">Pending campaigns</a></li> -->
                  </ul>
                </li>
               

                 
                <!-- || $q[id] == 11147 -->
                <li class="dropdown">
                  <!-- <a href="#" class="dropdown-toggle" data-toggle="dropdown">Budget Manager (Funds) <span class="caret"></span></a> -->
                  <a href="#" class="dropdown-toggle" data-toggle="dropdown">Budget Manager (Funds) <span class="caret"></span></a>
                  <ul class="dropdown-menu" role="menu">
                    <li><a href="https://payments.yeesshh.com/PaymentProcessing/mydsp/Paypal/payment.php?adv_id=<?php echo($q[id]); ?>&p=mydsp">Add Funds</a></li>
                    <li> <a href="transactions.php">Transactions</a></li>
                  </ul>
                </li>
                 
                 <li><a href="https://knowledge.yeesshh.com/">Help</a></li>
                 
                

              </ul>
            </div><!-- /.navbar-collapse -->
            <!-- Navbar Right Menu -->
              <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                  <!-- User Account Menu -->
                  <li><a href="https://{$platformYeesshhSubDomain}/dashboard.php" target="_blank" class="yesshbdash">Account overview</a></li>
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
                          <a href="https://{$myDspYeesshhDomain}/_admz/" class="btn btn-default btn-flat">Admin</a>
                          <? } ?>
                        </div>
                        <div class="pull-right">
                          <a href="https://{$platformYeesshhSubDomain}/logout.php" class="btn btn-default btn-flat">Sign out</a>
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
