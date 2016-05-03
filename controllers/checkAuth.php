<?php 
	include '../includes/config.php';
	include '../includes/70fc323522371ce3dee.php';
	$salt=mysql_fetch_assoc(mysql_query("SELECT `value` FROM `site_config` where `config_id` = 1"));
	$salt=$salt['value'];

	$row=mysql_fetch_assoc(mysql_query("SELECT `email` FROM `users` where `userid` = ".$_SESSION['userid']));
	$email=$row['email'];

	$cookieCheck=checkAuthCookie($email);
	if($cookieCheck!='true'){$fail=$cookieCheck;}
	if(!isset($fail)){echo 'true';}
	else echo "User Not Authorized, Error: 250d4_$fail";
	
	
	mysql_close($connect);
	
	?>