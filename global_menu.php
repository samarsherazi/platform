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
<!-- End of HubSpot Embed Code -->
$appBackgroundColor = isset($appBackgroundColor) ? $appBackgroundColor : '#ffffff';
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
      <header class="main-header">
        <nav class="navbar navbar-static-top custom-background-color">
          <div class="container">
          <div class="col-md-12">
      
              <div class="warning" style="padding: 5px 5px 3px 16px;text-align: center;font-weight: 700;background: transparent;color: #676a71;">
                      <p style="background: yellow;
                           display: none; /* comment this when we need to show the message */
                      "><i class="fa fa-bullhorn"></i>
                          <!-- Dear clients, we're working to fix the problem with our stats and reports to ensure accurate data for your decision-making. -->
                          Dear clients, we are doing a maintenance of the stats. Please apologize for the inconvenience.
                      </p>
              </div>
          <div class="menu_box_res">
            <div class="navbar-header">
          <a class="navbar-brand" href="/dashboard.php" style="padding:5px 0px 0px 16px;"><img src="images/logo1.png" alt="myDSP" style="height:40px;"></a>
              <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                <i class="fa fa-bars"></i>
              </button>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
             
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
                          <a href="/account_profile.php" class="btn btn-default btn-flat">Profile</a>
                          <? /* if($q[username]=='tgves'){ */ ?>
                          <? if($q["usertype"]=='admin'){ ?>
                          <a href="/_admz/" class="btn btn-default btn-flat">Admin</a>
                          <? } ?>
                        </div>
                        <div class="pull-right">
                          <a href="/logout.php" class="btn btn-default btn-flat">Sign out</a>
                        </div>
                      </li>
                    </ul>
                  </li>
                </ul>
              </div><!-- /.navbar-custom-menu -->
              </div>
          </div><!-- /.container-fluid -->
         </div>
        </nav>
      </header>
