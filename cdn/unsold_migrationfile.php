<?php
$os = (int)$_REQUEST['os'];
if($os=='5' || $os=='6' || $os=='7'){
header('location: http://xebadu.com/ESC/SA.php?c=1166711');
} else {
header('location: http://xebadu.com/ESC/SA.php?c=1119364');
}
die();


$rand = rand(1,4);

if($rand=='1'){
	header('location: http://amateur-xvid.com');
}

if($rand=='2'){
	header('location: http://anal-xvid.com');
}

if($rand=='3'){
	header('location: http://hentai-xvid.com');
}

if($rand=='4'){
	header('location: http://mature-xvid.com');
}

?>