<?php
//NOT IN USE :P
require_once('../includes/config.php');
require_once('../includes/functions.php');
	if (isset($_GET['key'])) {
		$activate_key=$_GET['key'];
	    $query=mysql_query("SELECT * FROM `users` WHERE `activate_key`='$activate_key'");
	    $numrows=mysql_num_rows($query);
	    if ($numrows!=0) {
	    	$row=mysql_fetch_assoc($query);
	    	$name=$row['name'];
	    	$userid=$row['userid'];
	    	$query=mysql_query("UPDATE `users` SET `state`='offline' WHERE `activate_key`='$activate_key'");
	    	feeder($userid,2,0);
            echo "success";
	    }else{
	    	$error['msg']="Invalid: Activation key!";
	    	echo $error['typ']=0;
	    }
	}
?>