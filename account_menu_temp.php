<!-- Start of HubSpot Embed Code -->
<script type="text/javascript" id="hs-script-loader" async defer src="//js.hs-scripts.com/4458590.js"></script>
<!-- End of HubSpot Embed Code -->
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
                  <a href="#" class="dropdown-toggle" data-toggle="dropdown">Transactions <span class="caret"></span></a>
                  <ul class="dropdown-menu" role="menu">
                    <li><a href="account_deposit.php">Deposit funds</a></li>
                    <li><a href="account_billing.php">Previous transactions</a></li>
                  </ul>
                </li>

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
                          <? if($q["usertype"]=='account_manager'){ ?>
                          <a href="/_admz/index-temp.php" class="btn btn-default btn-flat">Manager</a>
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
