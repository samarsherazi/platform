<?
$acumtimp = time();
mysql_query("UPDATE `users` SET `online`='$acumtimp' WHERE `username`='$user'");

$appBackgroundColor = isset($appAdminBackgroundColor) ? $appAdminBackgroundColor : '#4AC4D3';
?>


<style type="text/css">

    .custom-background-color {
        background: -webkit-linear-gradient(110deg, #4AC4D3 80%, <?php echo $appBackgroundColor; ?> 20%);
        background: -o-linear-gradient(110deg, #4AC4D3 80%, <?php echo $appBackgroundColor; ?> 20%);
        background: -moz-linear-gradient(110deg, #4AC4D3 80%, <?php echo $appBackgroundColor; ?> 20%);
        background: linear-gradient(110deg, #4AC4D3 80%, <?php echo $appBackgroundColor; ?> 20%);
    }

     .custom-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
      }

    .main-header ul.nav.navbar-nav > li {
      padding: 0 11px;
  }
  .navbar-custom-menu li.dropdown.user.user-menu {
      padding: 0;
  }
  .main-header .custom-header #navbar-collapse {
      margin-left: 15px;
  }
    
</style>
      <header class="main-header">               
        <nav class="navbar navbar-static-top custom-background-color">
          <div class="container">
          <div class="col-md-12 custom-header">
            <div class="navbar-header">
      		<a class="navbar-brand" href="index.php" style="padding:0;"><img src="images/logo-new.png" alt="myDSP" style="height:50px; width:129;"></a>
         <!--  <a class="navbar-brand" href="index.php" style="padding:5px 0px 0px 0px;"><img src="images/logo.png" alt="myDSP" style="height:40px;"></a> -->
              <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                <i class="fa fa-bars"></i>
              </button>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
              <ul class="nav navbar-nav">
                <li class="dropdown">
                  <a href="#" class="dropdown-toggle" data-toggle="dropdown">Reports <span class="caret"></span></a>
                  <ul class="dropdown-menu" role="menu">
                    <li><a href="reports.php">Advertiser Reports</a></li>
                    <li><a href="reports_remotefeed.php">RemoteFeed Reports</a></li>
                    <li><a href="reports_publishers.php">Publishers Reports</a></li>
                  </ul>
                </li>
                <li><a href="websites.php">Publishers</a></li>
                <li class="dropdown">
                  <a href="#" class="dropdown-toggle" data-toggle="dropdown">Campaigns <span class="caret"></span></a>
                  <ul class="dropdown-menu" role="menu">
                    <li><a href="create_campaigns.php">Create Campaign</a></li>
                    <li><a href="campaigns.php">Campaigns</a></li>
                                      </ul>
                </li>
                <li class="dropdown">
                  <a href="users.php" class="dropdown-toggle" data-toggle="dropdown">Advertisers <span class="caret"></span></a>
                  <ul class="dropdown-menu" role="menu">
                    <li><a href="/_admz/users.php">Direct Demand</a></li>
                    <li><a href="/_admz/remotefeed.php">External Demand</a></li>
                  </ul>
                </li>
                <li><a href="transactions.php">Payment Transactions</a></li>
                <li><a href="traffic.php">Traffic</a></li>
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
                      <span class="hidden-xs"><?=$q['username'];?></span> <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                      <!-- The user image in the menu -->
                      <li class="user-header">
                        <img src="images/user.png" class="img-circle" alt="User Image" />
                        <p>
                          <?=$p['f_name'];?> <?=$p['l_name'];?> (<b> <?=$q['username'];?> </b>)
                          <small>Member since <?=date("F, Y",$q['reg_date']);?></small>
                        </p>
                      </li>
                      <!-- Menu Footer-->
                      <li class="user-footer">
                        <div class="pull-left">
                          <a href="../account.php" class="btn btn-default btn-flat">Account</a>
                          <a href="https://platform.yeesshh.com/dashboard.php" class="btn btn-default btn-flat">Site</a>
                        </div>
                        <div class="pull-right">
                          <a href="https://platform.yeesshh.com/logout.php" class="btn btn-default btn-flat">Sign out</a>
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