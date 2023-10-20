<?php 

$ip = $_SERVER['REMOTE_ADDR'];
if(!(isset($_COOKIE['PuTlogged']))){ header('location: ../logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: ../logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
//if($user!='tgves'){ die(); }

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

$table = $_REQUEST['table'];
$wfield = $_REQUEST['wfield'];
$wvalue = $_REQUEST['wvalue'];

// if($table == 'users'){
	$select = mysql_fetch_assoc(mysql_query("SELECT `users`.*, `users_profile`.`f_name`, `users_profile`.`l_name`, `users_profile`.`address`, `users_profile`.`city`, `users_profile`.`state`, `users_profile`.`country`, `users_profile`.`phone`, `users_profile`.`zip`, `users_profile`.`im_type`,  `users_profile`.`im_id` FROM `users`,`users_profile` where `users`.`username`=`users_profile`.`username` and `users`.`".$wfield."`='".$wvalue."'"));
// }
// else{
	// $select = mysql_fetch_assoc(mysql_query("SELECT * FROM `".$table."` WHERE `".$wfield."`='".$wvalue."'"));
// }
// echo "SELECT `users`.*, `users_profile`.`f_name`, `users_profile`.`l_name`, `users_profile`.`address`, `users_profile`.`city`, `users_profile`.`state`, `users_profile`.`country`, `users_profile`.`phone`, `users_profile`.`zip`, `users_profile`.`im_type`,  `users_profile`.`im_id` FROM `users`,`users_profile` where `users`.`username`=`users_profile`.`username` and `users`.`".$wfield."`='".$wvalue."'";
// exit;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Users - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" /> -->
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css" />
  <script type="text/javascript" src="fnon.min.js"></script>
        <link rel="stylesheet" href="fnon.min.css">
        <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <style type="text/css">
    	@import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap');
	    body,h1,h2,h3,h4,h5,h6,p,div{
	      font-family: 'Open Sans', sans-serif;
	    }
	    body {
		    margin: 0;
		    font-size: 14px;
		    color: #333;
		}
	    h1,h2,h3,h4,h5,h6{
	    	margin-top: 0;
	    }
	    input:focus,
	    .form-control:focus{
	    	outline: none;
	    }
	    .container{
	    	max-width: 100%;
	    	margin: 0 auto;
	    	padding: 0 30px;
	    }
	    *{
	    	box-sizing: border-box;
	    }
	    .editboxhdr {
		    background: #f6f6f6;
		    border-bottom: 1px solid #eee;
		    padding: 15px 20px;
		}
		.editboxhdr h1{
		    margin: 0;
		    font-size: 20px;
		}
		.editprodbox .editboxbody {
		    padding: 40px;
		}
		.outereditboxform .cmneditboxcol {
		    display: flex;
		    align-items: center;
		    flex-wrap: wrap;
		    margin-bottom: 10px;
		}
		.outereditboxform .cmneditboxcol .editfrmlabel {
		    flex: 0 0 30%;
		    max-width: 30%;
		    padding-right: 30px; 
		} 
		.outereditboxform .cmneditboxcol .editfrmfld {
		    flex: 0 0 70%;
		    max-width: 70%;
		}
		.outereditboxform .cmneditboxcol .editfrmfld .form-control {
		    height: 40px;
		    border: 1px solid #d2d6de;
		    width: 100%;
		    padding: 6px 12px;
		    color: #555;
		}
		.outereditboxform .cmneditboxcol .editfrmlabel label {		    
		    font-weight: 700;
		    text-align: right;
		    display: block;
		}
		.saveclosebtns .btn {
		    padding: 9px 13px;
		    font-size: 14px;
		    color: #333;
		    border-radius: 4px;
		    cursor: pointer;
		    box-shadow: none;
		    border: 1px solid transparent;
		}
		.saveclosebtns .btn-primary {
		    background: #367fa9;
		    border-color: #367fa9;
		    color: #fff;
		}
		.saveclosebtns .btn-default {
		    border-color: #ddd;
		}
		.saveclosebtns button.btn.btn-primary {
		    margin-right: 5px;
		}

		@media(max-width: 640px){
			.outereditboxform .cmneditboxcol .editfrmlabel,
			.outereditboxform .cmneditboxcol .editfrmfld{
				flex: 0 0 100%;
				max-width: 100%;
				padding: 0;
			}
			.outereditboxform .cmneditboxcol .editfrmlabel label{
				text-align: left;
				margin-bottom: 5px;
			}
			.editprodbox .editboxbody {
			    padding: 20px;
			}
			.container {
			    padding: 0 15px;
			}
		}
    </style>
</head>
<body>	
	<div class="editprodbox">
		<div class="editboxhdr">
			<h1><i class="fa fa-cog"></i> Edit</h1>
		</div>
		<div class="editboxbody">
			<div class="outereditboxform">
			<form method="post" id="admin_edit">
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Id</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="id" id="id" class="form-control" disabled value=<?php echo $select['id']; ?>>
						<input type="hidden" name="id_fetch" id="id_fetch" class="form-control" value=<?php echo $select['id']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Username</label>
					</div>
					<div class="editfrmfld">
						<input type="hidden" name="username" id="user_n"  class="form-control" value=<?php echo $select['username']; ?>>
						<input type="text" name="username" id="user_name"  class="form-control" disabled value=<?php echo $select['username']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Password</label>
					</div>
					<div class="editfrmfld">
						<input type="password" name="password" id="password"  class="form-control" disabled value=<?php echo $select['password']; ?>>							
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Email</label>
					</div>
					<div class="editfrmfld">
						<input type="email" name="email" id="email"  class="form-control" disabled value=<?php echo $select['email']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Money</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="money" id="money"  class="form-control" disabled value=<?php echo $select['money']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Money Mydsp</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="money_mydsp" id="money_mydsp" class="form-control" disabled value=<?php echo $select['money_mydsp']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Pending Money</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="pending_money" id="pending_money"  class="form-control" disabled value=<?php echo $select['pending_money']; ?>>							
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Min Balance</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="min_balance" id="min_balance"  class="form-control" disabled value=<?php echo $select['min_balance']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>DSP Id</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="dsp_id" id="dsp_id"  class="form-control" disabled value=<?php echo $select['dsp_id']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Eureka Id</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="eureka_id" id="eureka_id"  class="form-control" disabled value=<?php echo $select['eureka_id']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Last Amount Updated</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="last_amount_updated" id="last_amount_updated" class="form-control" disabled value=<?php echo $select['last_amount_updated']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Ref</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="ref" id="ref" class="form-control" disabled value=<?php echo $select['ref']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>IP</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="ip" id="ip" class="form-control" disabled value=<?php echo $select['ip']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Reg Date</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="reg_date" id="reg_date" class="form-control" disabled value=<?php echo $select['reg_date']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Status</label>
					</div>
					<div class="editfrmfld">
						<select name="status" id="st" class="form-control">
			                <option value="C.E.O" <?php echo $select['status']=="C.E.O" ? "selected" : ""; ?>>C.E.O</option>
			                <option value="Active" <?php echo $select['status']=="Active" ? "selected" : ""; ?>>Active</option>
			                <option value="Unverified" <?php echo $select['status']=="Unverified" ? "selected" : ""; ?>>Unverified</option>
			                <option value="Banned" <?php echo $select['status']=="Banned" ? "selected" : ""; ?>>Banned</option> 
			                <option value="Deleted" <?php echo $select['status']=="Deleted" ? "selected" : ""; ?>>Deleted</option>           
			            </select>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Verify Date</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="verify_date" id="verify_date"  class="form-control" disabled value=<?php echo $select['verify_date']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Online</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="online" id="online"  class="form-control" disabled value=<?php echo $select['online']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Test Campaign</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="test_campaign" id="test_campaign" class="form-control" value=<?php echo $select['test_campaign']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Test Budget</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="test_budget" id="test_budget"  class="form-control" value=<?php echo $select['test_budget']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>User Type</label>
					</div>
					<div class="editfrmfld">
						<select name="usertype" id="usertype" class="form-control">
			                <option value="admin" <?php echo $select['usertype']=="admin" ? "selected" : ""; ?>>Admin</option>
			                <option value="advertiser" <?php echo $select['usertype']=="advertiser" ? "selected" : ""; ?>>Advertiser</option>
			                <option value="account_manager" <?php echo $select['usertype']=="account_manager" ? "selected" : ""; ?>>Account Manager</option>
			            </select>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Show Conversion Data</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="show_conversion_data" id="show_conversion_data" class="form-control" disabled value=<?php echo $select['show_conversion_data']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Auto Approve Campaigns</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="auto_approve_campaigns" id="auto_approve_campaigns" class="form-control" disabled value=<?php echo $select['auto_approve_campaigns']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Auto Cloaker</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="auto_cloaker" id="auto_cloaker" class="form-control" disabled value=<?php echo $select['auto_cloaker']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Owner</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="owner" id="owner" class="form-control" disabled value=<?php echo $select['owner']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Comments</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="comments" id="comments" class="form-control" value=<?php echo $select['comments']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Platform Name</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="platform_name" id="platform_name" class="form-control" disabled value=<?php echo $select['platform_name']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Password Change Platform</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="password_change_platform" id="password_change_platform" disabled class="form-control" value=<?php echo $select['password_change_platform']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>First Name</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="f_name" id="f_name" class="form-control" value=<?php echo $select['f_name']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Last Name</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="l_name" id="l_name" class="form-control" value=<?php echo $select['l_name']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Address</label>
					</div>
					<div class="editfrmfld">
						<textarea name="address" id="address" class="form-control"><?php echo $select['address']; ?></textarea>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>City</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="city" id="city" class="form-control" value=<?php echo $select['city']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>State</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="state" id="state" class="form-control" value=<?php echo $select['state']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Zip</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="zip" id="zip" class="form-control" value=<?php echo $select['zip']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Country</label>
					</div>
					<div class="editfrmfld">
						<select name="country" id="country" class="form-control">
							<?php 
							$query = mysql_query("SELECT `Yeesshh_Country_Code`,`Yeesshh_Country_Name_1` FROM `Yeesshh_country_codes`");
							while($row = mysql_fetch_assoc($query))
							{
								$selected_cntry=strtoupper($select['country'])==$row['Yeesshh_Country_Code'] ? "selected" : "";
								echo '<option value="'.$row["Yeesshh_Country_Name_1"].'" '.$selected_cntry.'>'.$row["Yeesshh_Country_Name_1"].'</option>';
							}
							?>
							
						</select>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>Phone</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="phone" id="phone" class="form-control" value=<?php echo $select['phone']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>IM Type</label>
					</div>
					<div class="editfrmfld">
						<select name="im_type" id="im_type" class="form-control">
			                <option value="Telegram" <?php echo $select['im_type']=="Telegram" ? "selected" : ""; ?>>Telegram</option>
			                <option value="Wechat" <?php echo $select['im_type']=="Wechat" ? "selected" : ""; ?>>Wechat</option>
			                <option value="Facebook" <?php echo $select['im_type']=="Facebook" ? "selected" : ""; ?>>Facebook</option>
			                <option value="Whatspp" <?php echo $select['im_type']=="Whatspp" ? "selected" : ""; ?>>Whatspp</option>
			                <option value="Skype" <?php echo $select['im_type']=="Skype" ? "selected" : ""; ?>>Skype</option>
			                <option value="Yahoo" <?php echo $select['im_type']=="Yahoo" ? "selected" : ""; ?>>Yahoo</option>
			                <option value="Icq" <?php echo $select['im_type']=="Icq" ? "selected" : ""; ?>>Icq</option>
			                <option value="Qq" <?php echo $select['im_type']=="Qq" ? "selected" : ""; ?>>Qq</option>
			                <option value="Other" <?php echo $select['im_type']=="Other" ? "selected" : ""; ?>>Other</option>				                
			            </select>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
						<label>IM Id</label>
					</div>
					<div class="editfrmfld">
						<input type="text" name="im_id" id="im_id" class="form-control" value=<?php echo $select['im_id']; ?>>
					</div>
				</div>
				<div class="cmneditboxcol">
					<div class="editfrmlabel">
					</div>
					<div class="editfrmfld saveclosebtns">
						<button type="button" name="dosub" id="save" class="btn btn-primary">Save</button>
						<button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
					</div>
				</div>
			</form>
			</div>
		</div>
	</div>
</body>
<script type="text/javascript">
	var i=0;
$(document).on('click', '#save', function(event){
	var frm = $('#admin_edit');
	var username = $('#user_n').val();
	var id_fetch = $('#id_fetch').val();
	var action_url = "admin_post_migrationfile_6dec.php?username="+username;
   	$.ajax({
		url: action_url,
        type: 'post',
        data: frm.serialize(),
        success: function (data) {
			i=i+1;
			arrval=JSON.parse(data);
			var arrlen=arrval.length;
			if(i==1)
			{
			Fnon.Hint.Success("<b>"+arrval[arrlen-1]+"</b>",{
                                position: 'center-top',
                                animation: 'slide-left',
                                spacing: '30px',
                            });
			}
				$("td").filter(function() {
                  return $(this).text() == id_fetch;
              }).closest("tr").find('td').eq(5).text(arrval[1]);
			

			  $("td").filter(function() {
                  return $(this).text() == id_fetch;
              }).closest("tr").find('td').eq(9).text(arrval[21]);
			
			$('.bs-modal3').modal('hide');
        }
    });   
});

    
</script>
</html>