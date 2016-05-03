<?php
session_start();
function checkAuthCookie($email){
	$salt=mysql_fetch_assoc(mysql_query("SELECT `value` FROM `site_config` where `config_id` = 1"));
	$salt=$salt['value'];
    
    $query=mysql_query("SELECT *  FROM `users` where `email` = '$email'")or die(mysql_error());
	$session=mysql_fetch_assoc($query);
    $session=$session['session'];


	$cookie=$_COOKIE['salt'];
	$cookie_session=$_COOKIE['session'];
	if ($salt==$cookie && $session==$cookie_session) {
		return 'true';
	}else{
		return $_COOKIE['salt'];

	}
}
function authorize($email,$password){
	$password=sha1($password);
	$query="SELECT * FROM `users` WHERE `email`='$email' and `password` = '$password'";
	$result=mysql_query($query) or die(mysql_error());
	$numrows=mysql_num_rows($result);
	if ($numrows==0) {
		return 'false';
	}else
		return 'true';
}
function authIt($email,$salt){
	$query="SELECT * FROM `users` WHERE `email` = '$email'";
	$result=mysql_query($query);
	$row=mysql_fetch_assoc($result);

	$_SESSION['userid']=$row['userid'];
	$_SESSION['xps']=$row['xps'];
	$_SESSION['email']=$row['email'];
	$_SESSION['name']=$row['name'];
   	$_SESSION['key']=$row['supportkey'];
   	$_SESSION['state']=$row['state'];
    $_SESSION['username']=$row['username'];
    $_SESSION['crntlvlid']=$row['lvlid'];
  	
  	$query="SELECT * FROM `quesans` WHERE `lvlid` = '".$_SESSION['crntlvlid']."'";
	$result=mysql_query($query);
	$row=mysql_fetch_assoc($result);
	$_SESSION['crntques']=$row['question'];
	$_SESSION['crnthint']=$row['hint'];
	$_SESSION['crntsrchint']=$row['srchint'];
	$_SESSION['value']=$row['value']; 
	$_SESSION['nxtlvlid']=$row['nxtlvlid']; 
    if ($_SESSION['state']!='pending') {
                   $sql="UPDATE `users` SET `state` = 'online' WHERE `email` = '$email'";
                  $query=mysql_query($sql);
    }
    $sql="SELECT * FROM `users` WHERE `email` = '$email'";
    $query=mysql_query($sql);
    $row=mysql_fetch_assoc($query);
    $notl=$row['notl'];
    $notl++;
    
    $sql="UPDATE `users` SET `notl` = '$notl' WHERE `email` = '$email'";
    $query=mysql_query($sql); 
    
    $session=rand();
                $session=sha1($session);	
    mysql_query("UPDATE `users` SET `session`= '$session' WHERE `email`='$email'");
    setcookie('session',$session,time()+(86400*7),"/");

  
	setcookie('salt',$salt);
	return 'true';

}
?>