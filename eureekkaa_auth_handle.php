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
    
    $checkCreateUpdateHubspotAccountEurreekka = checkCreateUpdateHubspotAccountEurreekka($q['id']);

    if(isset($checkCreateUpdateHubspotAccountEurreekka[vid]) && !empty($checkCreateUpdateHubspotAccountEurreekka[vid])){
    $c_u_json = json_encode($checkCreateUpdateHubspotAccountEurreekka);
    mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccountEurreekka[vid]' WHERE `mydsp_user_id`='$q[id]'");
    }else{
    $c_u_json = json_encode($checkCreateUpdateHubspotAccountEurreekka);
    mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$q[id]'");
    }
              createHubspotAccountutf($q['id'],$hubspotutk);
  }else if (@$p['id']) { 
    $checkCreateUpdateHubspotAccountEurreekka = checkCreateUpdateHubspotAccountEurreekka($p['id']);  

    if(isset($checkCreateUpdateHubspotAccountEurreekka[vid]) && !empty($checkCreateUpdateHubspotAccountEurreekka[vid])){
    $c_u_json = json_encode($checkCreateUpdateHubspotAccountEurreekka);
    mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json', `hs_id` = '$checkCreateUpdateHubspotAccountEurreekka[vid]' WHERE `mydsp_user_id`='$p[id]'");
    }else{
    $c_u_json = json_encode($checkCreateUpdateHubspotAccountEurreekka);
    mysql_query("UPDATE `user_platform_mapping` SET `hs_response` = '$c_u_json' WHERE `mydsp_user_id`='$p[id]'");      
    }
              createHubspotAccountutf($p['id'],$hubspotutk);
  }


    
  header('location: https://push.eureekkaa.com/advertiser/login');exit;
  



?>

<!DOCTYPE html>
<html>
  <head>
    <title>EUREEKKAA LOGIN</title>
    <script src="//www.google.com/recaptcha/api.js?hl=en" async defer></script>
  </head>
  <body>
    <form id="myform" action="https://push.eureekkaa.com/advertiser/login" method="POST">
      <input type="hidden" name="login" value="<?php echo $f['username']; ?>">
      <input type="hidden" name="password" value="<?php echo $f['password']; ?>">
      <div class="g-recaptcha" data-sitekey="6LeDIB0TAAAAAF3Q3f23DCpyDWTtJiGE5ZSuM1z2"></div>
      <button type="submit">Procced</button>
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
      // $('#myform').submit();
    </script>
  </body>
</html>
