<?
  ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

  require_once 'config.php';
  require_once 'function.php';
  $user = base64_decode($_COOKIE['PuTlogged']);
  $userEmail = $_COOKIE['PUTemail'];

  $q = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `username`='$user' LIMIT 1"));
  $p = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `email`='$userEmail' LIMIT 1"));

  // if($q["id"]=='' &&  $p["id"]=='') { header('location: logout.php'); die(); }
  // if($q["status"]=='Banned' && $p["status"]=='Banned') { header('location: logout.php'); die(); }
  $hubspotutk = htmlspecialchars($_REQUEST["hubspotutk"],ENT_QUOTES);

  if(@$q['id']){
    
    $checkCreateUpdateHubspotAccountYeesshh = checkCreateUpdateHubspotAccountYeesshh($q['id']);


    if(isset($checkCreateUpdateHubspotAccountYeesshh[vid]) && !empty($checkCreateUpdateHubspotAccountYeesshh[vid])){
    $c_u_json = json_encode($checkCreateUpdateHubspotAccountYeesshh);
    mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccountYeesshh[vid]' WHERE `mydsp_user_id`='$q[id]'");

    }else{
    $c_u_json = json_encode($checkCreateUpdateHubspotAccountYeesshh);
    mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json'  WHERE `mydsp_user_id`='$q[id]'");
    }

    createHubspotAccountutf($q['id'],$hubspotutk);

  }else if (@$p['id']) {
    $checkCreateUpdateHubspotAccountYeesshh = checkCreateUpdateHubspotAccountYeesshh($p['id']);  

    if(isset($checkCreateUpdateHubspotAccountYeesshh[vid]) && !empty($checkCreateUpdateHubspotAccountYeesshh[vid])){
    $c_u_json = json_encode($checkCreateUpdateHubspotAccountYeesshh);
    mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccountYeesshh[vid]' WHERE `mydsp_user_id`='$p[id]'");
    }else{
    $c_u_json = json_encode($checkCreateUpdateHubspotAccountYeesshh);
    mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$p[id]'");
    }

    createHubspotAccountutf($p['id'],$hubspotutk);

  }

      
      
    
  header('location: https://dsp.yeesshh.com');exit;

?>


<!DOCTYPE html>
<html>
  <head>
    <title>YEESSHH LOGIN</title>
  </head>
  <body>
    <form id="myform" action="https://yeesshh.com/advertiser/advertiser/login" method="POST">
      <input type="text" name="login" value="<?php echo $f['username']; ?>">
      <input type="password" name="password" value="<?php echo $f['password']; ?>">
      <button type="submit">Login</button>
    </form>
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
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
    <script type="text/javascript">

      $('#myform').submit();
    </script>

  </body>
</html>




