<?php 

if ($_POST['email']) {
	$email=$_POST['email'];
    
    require_once('../includes/config.php');

    require_once('../includes/functions.php');
    
    
    
 	$query = mysql_query("SELECT * FROM users WHERE email='$email'") or die(mysql_error());
 	$numrows = mysql_num_rows($query)or die(mysql_error());
 	if ($numrows!=0) {
 		while ($row = mysql_fetch_assoc($query)) { 
               $userid = $row['userid'];
               $name = $row['name'];
     	    }
 		$key=md5(rand());
   		$query = mysql_query("UPDATE `users` SET `supportkey` = '$key' WHERE `email` = '$email';");
        
        $reset_url=$siteurl.'/recover?uid='.$userid.'&authkey='.$key;
        
        mailerDekrptos($email,$name,'Account Password Reset Request',"
        Hello!! $name , We think you need some help regarding your password reset.<br>
        We are always there to help you, so to reset your your account password please visit the following link. <br> 
        <center><h3><a href=\"$reset_url\">$reset_url</a></h3></center> <br><br>
        Always there for your help<br>
        Team DeKrptos");
        //mail sender remaining
 		echo "success";
 	}
}
?>