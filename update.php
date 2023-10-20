<?
require_once 'config.php';
if(!(isset($_COOKIE['PuTlogged']))){ header('location: logout.php'); die(); }
if($_COOKIE['PuTlogged']==''){ header('location: logout.php'); die(); }
$user = base64_decode($_COOKIE['PuTlogged']);
$q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
$p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users_profile` WHERE `username`='$user' LIMIT 1"));

if($q["id"]=='') { header('location: logout.php'); die(); }
//if($p["id"]=='') { header('location: account_just_registered.php'); die(); }
//if($_SERVER['REMOTE_ADDR']!=$q["ip"]) { header('location: logout.php'); die(); }
if($q["status"]=='Banned' || $q["status"]=='Deleted') { header('location: logout.php'); die(); }


if(isset($_POST['row_id']))
{
    $file_pointer = fopen('update.log',"a+");
    $id=str_replace("idrow_", "", $_POST['row_id']);
    $col_val=$_POST['col_val'];
    $col_name=$_POST['col_name'];
    if(($col_name=="budget")||($col_name=="cpm"))
    {
        str_replace(",","",$col_val);
    }
    if($col_name=="budget")
    {
        if($col_val==0)
        {
            $query ="UPDATE `campaigns` SET `$col_name`='$col_val' , `campaign_budget`='0' WHERE `id`=$id";
        }
        else{
        $query ="UPDATE `campaigns` SET `$col_name`='$col_val' , `campaign_budget`='1' WHERE `id`=$id";
        }
    }
    else{
        $query ="UPDATE `campaigns` SET `$col_name`='$col_val' WHERE `id`=$id";
    }
    echo $query;
    mysql_query($query);    
    fwrite($file_pointer, "--------------------------- Values to Update in Database ".date('Y-m-d h:i:s')."----------------------------------\n\r"); 
    fwrite($file_pointer, "ID = ");
    fwrite($file_pointer, print_r($id,true));
    fwrite($file_pointer, "\n\r");
    fwrite($file_pointer, "Col_name = ");
    fwrite($file_pointer, print_r($col_name,true));
    fwrite($file_pointer, "\n\r");
    fwrite($file_pointer, "Updated_col_val = ");
    fwrite($file_pointer, print_r($col_val,true));
    fwrite($file_pointer, "\n\r");
    fwrite($file_pointer, print_r($query,true));
    fwrite($file_pointer, "\n\r");
    fwrite($file_pointer, "####################################################### ENDS HERE #######################################################\n\r");
    fclose($file_pointer);

}


?>
<html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
 


<script type="text/javascript">
$(document).ready(function($){
    console.log("checkupdate");
});
    </script>
    </html>