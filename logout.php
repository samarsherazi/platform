<?
setcookie("PuTlogged","",time()-3600,"/",".popeyeads.net");
setcookie("PuTlogged","",time()-3600,"/",".yeesshh.com");
setcookie("PuTlogged","",time()-3600,"/",".yeesshh.int");
setcookie("PuTlogged","",time()-3600,"/");
setcookie("Plogged","",time()-3600,"/",".popeyeads.net");
setcookie("Plogged","",time()-3600,"/",".yeesshh.com");
setcookie("Plogged","",time()-3600,"/",".yeesshh.int");

setcookie('platsPlogged',"",time()-7200,"/",".popeyeads.net");
setcookie('platsPlogged',"",time()-7200,"/",".yeesshh.com");
setcookie('platsPlogged',"",time()-7200,"/",".yeesshh.int");
setcookie('platsPlogged',"",time()-7200,"/");

// Unset all session variables and destroy the session
$_SESSION = array();
session_destroy();

header('location: index.php');
?>