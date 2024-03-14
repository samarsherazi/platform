<html>
<body style="text-align:center">

  <h1>Your account is blocked due to a suspicious login attempt</h1>
  <h2>You will be contacted shortly!!</h2>

</body>   
</html>

<?php
require_once "\config.php";

$userName = $_GET["username"];
$id = $_GET["id"];

// Set campaigns to pause for that specific user
$sqlQueryCampaigns = "UPDATE `campaigns` SET `status` = 'Paused' WHERE `username` = '{$userName}' AND `status` = 'Active'";
$result = mysql_query($sqlQueryCampaigns);

if(!$result) {
  echo (mysql_error());
}

// Ban the user
$sqlQueryUser = "UPDATE `users` SET `status` = 'Banned' WHERE  `username` = '$userName' AND `id` = '{$id}' ";
$result2 = mysql_query($sqlQueryUser);

$eq_content = mysql_real_escape_string('<h1>The following user has blocked their account due to a suspicious login attempt<h2>User Name : '.$userName.' <br>Id : '.$id.'</h2></h1>)');
$eq_username = "System";
$eq_slug = ".account_Blockage";
$eq_subject = $userName.' with id '.$id.'  has blocked their account';
$eq_to_email = "fabricio@yeesshh.com";
$eq_from_email = "System";
$eq_from_name = "System";

$result4 = mysql_query("SELECT * FROM `email_queue` WHERE `eq_content` = '{$eq_content}' AND `eq_subject` = '{$eq_subject}'");

if(mysql_num_rows($result4) == 0) {
  echo '<h3>We are sending an email to our team to take the appropriate action';

  $result3 = mysql_query("INSERT INTO `email_queue` (`eq_username`, `eq_campaign_id`, `eq_platform`,  `eq_slug`, `eq_subject`, `eq_content`, `eq_to_email`, `eq_from_email`, `eq_from_name`, `eq_bcc_email`, `eq_reply_to_email`, `eq_status`)
    VALUES ('$eq_username',NULL,NULL,'$eq_slug','$eq_subject','$eq_content','$eq_to_email','$eq_from_email','$eq_from_name',NULL,NULL, 0)");
} else {
  echo '<h3>We have sent an email to our team regarding this matter';
}

if(mysql_error()) {
  echo mysql_error();
}
?>