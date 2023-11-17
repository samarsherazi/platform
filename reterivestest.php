<?php 
ini_set('session.cookie_domain', '.yeesshh.com');
if ( empty(session_id()) ) session_start();
//$_SESSION['test'] = 'test';
echo $_SESSION['test'];


?>