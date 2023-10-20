<?php
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));
if($q["id"]=='') { header('location: logout.php'); die(); }
if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if($q["status"]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }
?>
<?php  
 function array_search_partial($arr, $keyword) {
    foreach($arr as $index => $string) {
        if (strpos($string, $keyword) !== FALSE)
            return $index;
    }
} 
                                $search_val='';
                                if(!empty($_GET['search']))
                                {
                                    $search_val=$_GET['search'];
                                }  
                                if(!empty($_GET['type']))
                                {
                                    $type_val=$_GET['type'];
                                    $combine_filter = ' and type = "'.$type_val.'"';
                                } 
                                if(!empty($_GET['date']))
                                {
                                    $date_val=$_GET['date'];
                                    $dates = explode(' - ', $date_val);
                                    $dates0 = implode("-",explode('/', $dates[0]));
                                    $dates1 = implode("-",explode('/', $dates[1]));
                                    $combine_filter = $combine_filter.' and date >= "'.$dates0.'" and date <= "'.$dates1.'"'; 
                                } 
                                if(!empty($_GET['status']))
                                {
                                    $status_val=$_GET['status'];
                                    $combine_filter = $combine_filter.' and status = "'.$status_val.'"';
                                } 
                                if(!empty($_GET['payment']))
                                {
                                    $payment_val=$_GET['payment'];
                                    $combine_filter = $combine_filter.' and gateway = "'.$payment_val.'"';
                                } 
                                
                                if(empty($search_val))
                                {
                                    if(!empty($combine_filter))
                                    {
                                        $query = "SELECT * FROM transactions WHERE user_id = $q[id] $combine_filter ORDER BY id DESC";
                                    }
                                    else
                                    {
                                        $query = "SELECT * FROM transactions WHERE user_id = $q[id] ORDER BY id DESC";
                                    }

                                    $a = mysql_query($query);
        
                                    while ($row = mysql_fetch_assoc($a)) {
                                            ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['id'],ENT_QUOTES); ?></td>
                                            <td><?php echo htmlspecialchars($row['username'],ENT_QUOTES); ?></td>
                                            <td><?php echo empty(htmlspecialchars($row['date'],ENT_QUOTES)) ? '' : date("Y-m-d", strtotime(htmlspecialchars($row['date'],ENT_QUOTES))); ?></td>
                                            <td><?php echo strtoupper(htmlspecialchars($row['type'],ENT_QUOTES)); ?></td>
                                            <td><?php echo strtoupper(htmlspecialchars($row['status'],ENT_QUOTES)); ?></td>
                                            <td><?php echo strtoupper(htmlspecialchars($row['gateway'],ENT_QUOTES)); ?></td>
                                            <td>
                                            <?php $val = htmlspecialchars($row['amount'],ENT_QUOTES);
                                            if($val < 0){ echo "-$".abs($val); }else{ echo "$".abs($val); } ?>
                                            </td>
                                            <td title="<?php echo htmlspecialchars($row['description'],ENT_QUOTES);?>" class="cmntooltiptd"><span class="desctd"><?php echo substr(htmlspecialchars($row['description'],ENT_QUOTES),0,100); ?></span>
                                            <span class="tdhovertooltip"><?php echo substr(htmlspecialchars($row['description'],ENT_QUOTES),0,100); ?></span>
                                            </td>
                                            <td title="<?php echo htmlspecialchars($row['comments'],ENT_QUOTES);?>" class="cmntooltiptd"><span class="commenttd"><?php echo substr(htmlspecialchars($row['comments'],ENT_QUOTES),0,100); ?></span>
                                                <span class="tdhovertooltip"><?php echo substr(htmlspecialchars($row['comments'],ENT_QUOTES),0,100); ?></span>
                                            </td>
                                        </tr>
                                        <?php 
                                        }
                                    }
                                    else
                                    {
                                        if(!empty($combine_filter))
                                        {
                                            $query = "SELECT * FROM transactions WHERE user_id = $q[id] $combine_filter and (`id` like '%$search_val%' or `username` like '%$search_val%' or `date` like '%$search_val%' or `type` like '%$search_val%' or `status` like '%$search_val%' or `gateway` like '%$search_val%' or `amount` like '%$search_val%' or `description` like '%$search_val%' or `comments` like '%$search_val%') ORDER BY id DESC";
                                        }
                                        else
                                        {
                                            $query = "SELECT * FROM transactions WHERE user_id = $q[id] and (`id` like '%$search_val%' or `username` like '%$search_val%' or `date` like '%$search_val%' or `type` like '%$search_val%' or `status` like '%$search_val%' or `gateway` like '%$search_val%' or `amount` like '%$search_val%' or `description` like '%$search_val%' or `comments` like '%$search_val%') ORDER BY id DESC";
                                        }
                                        
                                        $a = mysql_query($query);
                                    
                                        while ($row = mysql_fetch_assoc($a)) {
                                            ?>
                                            <!-- <tr><td colspan="9"></td></tr> -->
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['id'],ENT_QUOTES); ?></td>
                                            <td><?php echo htmlspecialchars($row['username'],ENT_QUOTES); ?></td>
                                            <td><?php echo empty(htmlspecialchars($row['date'],ENT_QUOTES)) ? '' : date("Y-m-d", strtotime(htmlspecialchars($row['date'],ENT_QUOTES))); ?></td>
                                            <td><?php echo strtoupper(htmlspecialchars($row['type'],ENT_QUOTES)); ?></td>
                                            <td><?php echo strtoupper(htmlspecialchars($row['status'],ENT_QUOTES)); ?></td>
                                            <td><?php echo strtoupper(htmlspecialchars($row['gateway'],ENT_QUOTES)); ?></td>
                                            <td>
                                            <?php $val = htmlspecialchars($row['amount'],ENT_QUOTES);
                                            if($val < 0){ echo "-$".abs($val); }else{ echo "$".abs($val); } ?>
                                            </td>
                                            <td title="<?php echo htmlspecialchars($row['description'],ENT_QUOTES);?>" class="cmntooltiptd"><span class="desctd"><?php echo substr(htmlspecialchars($row['description'],ENT_QUOTES),0,100); ?></span>
                                            <span class="tdhovertooltip"><?php echo substr(htmlspecialchars($row['description'],ENT_QUOTES),0,100); ?></span>
                                            </td>
                                            <td title="<?php echo htmlspecialchars($row['comments'],ENT_QUOTES);?>" class="cmntooltiptd"><span class="commenttd"><?php echo substr(htmlspecialchars($row['comments'],ENT_QUOTES),0,100); ?></span>
                                                <span class="tdhovertooltip"><?php echo substr(htmlspecialchars($row['comments'],ENT_QUOTES),0,100); ?></span>
                                            </td>
                                        </tr>
                                        <?php 
                                        }
                                    }
                                ?>