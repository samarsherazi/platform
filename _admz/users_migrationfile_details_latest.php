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

$sid = (int)$_REQUEST['id'];
$f = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `id`='$sid'"));
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$f[username]' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$f[username]' LIMIT 1"));
if($f[username]=='') { die(); }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Users - myDSP</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" /> -->
    <link href="librarii/font-awesome.min.css" rel="stylesheet" type="text/css" />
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
		.editboxhdr h3{
		    margin: 0;
		    font-size: 20px;
		}
		.editprodbox .editboxbody {
		    padding: 20px;
		}		
		.usermigrdtlspge{
			overflow: auto;
		}
		.usermigrdtlspge table {
		    width: 100%;
		    text-align: left;
		    border: 1px solid #d2d6de;
		    border-collapse: collapse;
		}
		.usermigrdtlspge table th,
		.usermigrdtlspge table td{
			padding: 12px;
			border: 1px solid #dddddd;
  			text-align: left;
  			white-space: nowrap;
		}
		.usermigrdtlspge thead tr th:first-child {
		    width: 30%;
		}
		.usermigrdtlspge thead tr th:last-child {
		    width: 70%;
		}
		.saveclosebtns.dtlsclosebtn{
			text-align: center;
		}
		.saveclosebtns.dtlsclosebtn .btn {
		    padding: 9px 13px;
		    font-size: 14px;
		    color: #333;
		    border-radius: 4px;
		    cursor: pointer;
		    box-shadow: none;
		    border: 1px solid transparent;
			margin-top: 15px;
		}
		.saveclosebtns.dtlsclosebtn .btn-default {
		    border-color: #ddd;
		}
		

		@media(max-width: 640px){			
			.editprodbox .editboxbody {
			    padding: 20px;
			}
			.container {
			    padding: 0 15px;
			}
			.usermigrdtlspge thead tr th:first-child {
			    width: 50%;
			}
			.usermigrdtlspge thead tr th:last-child {
			    width: 50%;
			}
		}
    </style>
</head>
<body>	
	<div class="editprodbox">
		<div class="editboxhdr">
			<h3><i class="fa fa-globe"></i> <?=$f[username];?></h3>
		</div>
		<div class="editboxbody">
			<div class="outereditboxform">
				<div class="usermigrdtlspge">
					<table>
						<thead>
							<tr>
								<th>Field</th>
								<th>User submitted data</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<th nowrap="">Name : </th>
								<td><?=htmlspecialchars_decode($p[f_name],ENT_QUOTES);?></b> <b><?=htmlspecialchars_decode($p[l_name],ENT_QUOTES);?></td>
							</tr>
							<tr>
								<th nowrap="">Address :</th>
								<td><i><?=htmlspecialchars_decode($p[address],ENT_QUOTES);?>, <?=htmlspecialchars_decode($p[city],ENT_QUOTES);?>, <?=htmlspecialchars_decode($p[zip],ENT_QUOTES);?>, <?=htmlspecialchars_decode($p[state],ENT_QUOTES);?>, <?=htmlspecialchars_decode($p[country],ENT_QUOTES);?></i></td>
							</tr>
							<tr>
								<th nowrap="">Phone : </th>
								<td><?=htmlspecialchars_decode($p[phone],ENT_QUOTES);?></td>
							</tr>
							<tr>
								<th nowrap=""><?=htmlspecialchars_decode($p[im_type],ENT_QUOTES);?> : </th>
								<td><?=htmlspecialchars_decode($p[im_id],ENT_QUOTES);?></td>
							</tr>
							<tr>
								<th nowrap="">Websites : </th>
								<td>
									<? 
                    $a = mysql_query("SELECT * FROM `websites` WHERE `username`='$f[username]'");
                    while($row=mysql_fetch_array($a)){
                    echo $row[domain].' ('.$row[status].')<br>';
                    } ?>
								</td>
							</tr>
							<tr>
								<th nowrap="">Campaigns : </th>
								<td>
								<? 
                    $a = mysql_query("SELECT * FROM `campaigns` WHERE `username`='$f[username]'");
                    while($row=mysql_fetch_array($a)){
                    echo $row[title].' ('.$row[id].') ('.$row[status].')<br>';
                    }
                    ?>
								</td>
							</tr>
							<tr>
								<th nowrap="">Deposits : </th>
								<td>
								<? 
                    $a = mysql_query("SELECT * FROM `transactions` WHERE `username`='$f[username]' AND `type`='Deposit'");
                    while($row=mysql_fetch_array($a)){
                    echo date("Y/m/d",$row[date]).' ('.$row[amount].') ('.$row[status].')<br>';
                    }
                    ?>
								</td>
							</tr>
							<tr>
								<th nowrap="">Withdraws : </th>
								<td>
								<? 
                    $a = mysql_query("SELECT * FROM `transactions` WHERE `username`='$f[username]' AND `type`='Withdraw'");
                    while($row=mysql_fetch_array($a)){
                    echo date("Y/m/d",$row[date]).' ('.$row[amount].') ('.$row[status].')<br>';
                    }
                    ?>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="editfrmfld saveclosebtns dtlsclosebtn">
					<button aria-hidden="true" data-dismiss="modal" class="btn btn-default" type="button">Close</button>
				</div>
			</div>
		</div>
	</div>
</body>
</html>