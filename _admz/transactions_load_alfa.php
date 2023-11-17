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


// print_r($_REQUEST);exit;
$daterange = $_REQUEST['daterange'];
$search = htmlspecialchars(strip_tags($_REQUEST['search']),ENT_QUOTES);
$advertiser = (int)$_REQUEST['advertiser'];
$type = htmlspecialchars(strip_tags($_REQUEST['type']),ENT_QUOTES);
$status = htmlspecialchars(strip_tags($_REQUEST['status']),ENT_QUOTES);
$payment = htmlspecialchars(strip_tags($_REQUEST['payment']),ENT_QUOTES);



$filterReturnForm = "&filter_daterange=".$daterange."&filter_search=".$search."&filter_advertiser=".$advertiser."&filter_type=".$type."&filter_status=".$status."&filter_payment=".$payment;
?>
               
<table id="websites" class="table table-bordered table-hover" data-graph-container="#charts" data-graph-type="column" data-graph-legend-disabled="1" data-graph-height="300" data-graph-yaxis-2-opposite="1">

		<?

			$daterangeclause = "";
			if($daterange){
				$daterange = str_replace("/","",$_REQUEST['daterange']);
				$daterange = explode(" - ",$daterange);
				 
				if(@$daterange[0]==@$daterange[1]){ 
					$daterangeclause = " WHERE date='".$daterange[0]."' ";  
				}
				else { 
					$daterangeclause = " WHERE date BETWEEN '".$daterange[0]."' AND '".$daterange[1]."' ";  
				}

			 }

			 if($advertiser){
			 	$condition = $daterangeclause ? 'AND' : 'WHERE';
			 	$daterangeclause .= " $condition user_id=".$advertiser; 
			 }

			 if($type){
			 	$condition = $daterangeclause ? 'AND' : 'WHERE';
			 	$daterangeclause .= " $condition UPPER(type)='".$type."'"; 
			 }

			 if($status){
			 	$condition = $daterangeclause ? 'AND' : 'WHERE';
			 	$daterangeclause .= " $condition UPPER(status)='".$status."'"; 
			 }

			 if($payment){
			 	$condition = $daterangeclause ? 'AND' : 'WHERE';
			 	$daterangeclause .= " $condition UPPER(gateway)='".$payment."'"; 
			 }

			 if($search){
			 	$condition = $daterangeclause ? 'AND' : 'WHERE';
			 	$daterangeclause .= " $condition CONCAT_WS('', username, comments, description) LIKE '%".$search."%'"; 
			 	
			 }

			 if($daterangeclause == ""){
			 	$whereClause = '';
			 }else{
			 	$whereClause = $daterangeclause;
			 }
			
			$query = "SELECT * FROM transactions $whereClause order by id DESC";

			// echo $query;
			
			
		?>
    <thead>
		<tr>
			<th>Actions</th>
			<th>#ID</th>
			<th>Advertiser</th>
			<th>Date</th>
			<th>Type</th>
			<th>Status</th>
			<th>Payment System</th>
			<th>Amount</th>
			<th>Description</th>
			<th>Comment</th>
		</tr>
    </thead>
   
    <tbody>
		<?
			//mail("fabricio@yeesshh.com","query",$query);						
			$a = mysql_query($query);
			
			while($row=mysql_fetch_array($a)){
				
				$output =  '<tr>';
				$editAction = "/_admz/edit_transactions_alfa.php?id=".$row['id'].$filterReturnForm;
				$output .= '<td><a class="btn btn-sm btn-default" href="'.$editAction.'" ><i class="fa fa-cogs"></i> Edit</a></td>';
				$output .= '<td>'.htmlspecialchars($row['id'],ENT_QUOTES).'</td>';

				$output .= '<td>'.htmlspecialchars($row['username'],ENT_QUOTES).' ('.htmlspecialchars($row['user_id'],ENT_QUOTES).')</td>';

				if(empty(htmlspecialchars($row['date'],ENT_QUOTES))){
					$dateVal = '';
				}else{
					$dateVal = date("Y-m-d", strtotime(htmlspecialchars($row['date'],ENT_QUOTES)));
				}

				$output .= '<td>'.$dateVal.'</td>';
				$output .= '<td>'.strtoupper(htmlspecialchars($row['type'],ENT_QUOTES)).'</td>';
				$output .= '<td>'.strtoupper(htmlspecialchars($row['status'],ENT_QUOTES)).'</td>';
				$output .= '<td>'.strtoupper(htmlspecialchars($row['gateway'],ENT_QUOTES)).'</td>';

				$val = htmlspecialchars($row['amount'],ENT_QUOTES);
				if($val < 0){ $output .= '<td> -$'.abs($val).'</td>'; }else{ $output .= '<td> $'.abs($val).'</td>'; } 

				$output .= '<td title="'.htmlspecialchars($row['description'],ENT_QUOTES).'">'.substr(htmlspecialchars($row['description'],ENT_QUOTES),0,100).'</td>';
				$output .= '<td title="'.htmlspecialchars($row['comments'],ENT_QUOTES).'">'.substr(htmlspecialchars($row['comments'],ENT_QUOTES),0,100).'</td>';
			
				$output .= '</tr>';

				echo $output;
			}
		?>

			
    </tbody>
</table>
