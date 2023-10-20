<?php 
ini_set('session.cookie_domain', '.yeesshh.com');
session_start();
$_SESSION['test'] = 'test';
echo $_SESSION['test'];


?>