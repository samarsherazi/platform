<?


if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
require_once 'config.php';
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q[id]=='') { header('location: logout.php'); die(); }
if($p[id]=='') { header('location: account_just_registered.php'); die(); }
if($_SERVER['REMOTE_ADDR']!=$q[ip] && $q[usertype]!='admin') { header('location: logout.php'); die(); }
if($q[status]=='Banned') { header('location: logout.php'); die(); }
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<?

$daterange = $_REQUEST['daterange'];
$search = htmlspecialchars(strip_tags($_REQUEST['search']),ENT_QUOTES);
// $advertiser = (int)$_REQUEST['advertiser'];
// print_r($_REQUEST);exit;

?>
               
<table id="websites" class="table table-bordered table-hover" data-graph-container="#charts" data-graph-type="column" data-graph-legend-disabled="1" data-graph-height="300" data-graph-yaxis-2-opposite="1">

		<?

			// $daterangeclause = "campaign_id = '$_GET[cid]'";
			$daterangeclause = "id = '$_GET[cid]'";
			if($daterange){
				$daterange = str_replace("/","+",$_REQUEST['daterange']);
				$daterange = explode(" - ",$daterange);
				$daterange[0]= str_replace("+","-",$daterange[0]);
				$daterange[1]= str_replace("+","-",$daterange[1]);

				// print_r($daterange);

				if(@$daterange[0]==@$daterange[1]){ 
					$daterangeclause .= " AND DATE( audit_changedate ) ='".$daterange[0]."' ";  
				}
				else { 
					$daterangeclause .= " AND audit_changedate BETWEEN '".$daterange[0]."' AND '".$daterange[1]."' ";  
				}

			}
			// if($advertiser){
			//  	$condition = $daterangeclause ? 'AND' : 'WHERE';
			//  	$daterangeclause .= " AND username=".$advertiser; 
			// }

			 if($search){
			 	// $condition = $daterangeclause ? 'AND' : 'WHERE';
			 	$daterangeclause .= " AND CONCAT_WS('', last_user_edit, title) LIKE '%".$search."%'"; 
			 	
			 }

			 // $a = mysql_query("SELECT * FROM audit_campaigns WHERE campaign_id = '$_GET[cid]' order by id DESC");
			$query = "SELECT * FROM audit_campaigns WHERE  $daterangeclause  order by id DESC";

			// echo $query;
			
			
		?>
    <thead>
		<tr>
		  <!-- <th>Actions</th> -->
          <th>#ID</th>
          <th>Date</th>
          <th>Advertiser</th>
          <th>Title</th>
          <th>Status</th>
          <th>Last user edit</th>
          <th>Last user ip</th>
		</tr>
    </thead>
   
    <tbody>
		<?
			//mail("fabricio@yeesshh.com","query",$query);						
			$a = mysql_query($query);
			// echo '<p>'.$query.'</p>';
			while($row=mysql_fetch_array($a)){


				// echo date('Y-m-d',strtotime($row['audit_changedate']));exit;
				
				$output =  '<tr>';
				// $editAction = "/account_advertiser_edit_campaign.php?id=".$row['campaign_id'];
				// $output .= '<td><a class="btn btn-sm btn-default" href="'.$editAction.'" ><i class="fa fa-cogs"></i> Edit</a></td>';
				$output .= '<td>'.htmlspecialchars($row['campaign_id'],ENT_QUOTES).'</td>';
				if($row['audit_changedate']){
					$output .= '<td>'.date('Y-m-d',strtotime($row['audit_changedate'])).'</td>';
				}else{
					$output .= '<td>NULL</td>';
				}

				
				

				$output .= '<td>'.htmlspecialchars($row['username'],ENT_QUOTES).'</td>';
				$output .= '<td>'.$row['title'].'</td>';
				$output .= '<td>'.strtoupper(htmlspecialchars($row['status'],ENT_QUOTES)).'</td>';
				$output .= '<td>'.strtoupper(htmlspecialchars($row['last_user_edit'],ENT_QUOTES)).'</td>';
				$output .= '<td>'.strtoupper(htmlspecialchars($row['last_user_ip'],ENT_QUOTES)).'</td>';

			
				$output .= '</tr>';

				echo $output;
			}
		?>

			
    </tbody>
</table>
