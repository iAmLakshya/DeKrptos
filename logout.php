<?php
session_start();
require_once 'includes/config.php';
if (isset($_SESSION['userid'])) {	
	$userid=$_SESSION['userid'];
	if ($_SESSION['state']!='pending') {
		    $sql="UPDATE `users` SET `state` = 'offline' WHERE `userid` = $userid";
    		$query=mysql_query($sql);
	}
	session_destroy();

	unset($_COOKIE);
	setcookie('salt',null);
	setcookie('session',null);
	header("Location:$siteurl");
}else{
	header("Location:$siteurl");
}

?>