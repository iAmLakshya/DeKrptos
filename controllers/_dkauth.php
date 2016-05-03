<?php 
include '../includes/config.php';	
	if (isset($_GET['password'])&&isset($_GET['username'])) {
		$password=sha1($_GET['password']);
		$email=$_GET['username'];
	}else{
      	$password=sha1($_POST['password']);
		$email=$_POST['username'];
	}
	if (isset($password)&&isset($email)) {
		include '../includes/70fc323522371ce3dee.php';
		$auth=authorize($email,$password);
		if ($authorize='true') {
				$salt=mysql_fetch_assoc(mysql_query("SELECT `value` FROM `site_config` where `config_id` = 1"));
	            $salt=$salt['value'];
				$auth=authIt($email,$salt);

			if ($auth=='rue') {
				echo("true");
			}else{
				echo($auth);
			}
		}
	}else{
		echo "false";
	}
?>