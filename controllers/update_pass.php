<?php
$password=sha1($_POST['password']);
$key=$_POST['authkey'];

require_once( '../includes/config.php');

if (isset($key)&&isset($key)){
	$query = mysql_query("SELECT * FROM users WHERE `supportkey`='$key'") or die('Error: Try again later. '.mysql_error() );
	$numrows = mysql_num_rows($query)or die(mysql_error());

  if ($numrows!=0) {
    $row = mysql_fetch_assoc($query);
    $email = $row['email'];
    $userid = $row['userid'];
    if ($email&&$password) {
      $sql="UPDATE `users` SET `password` = '$password' WHERE `userid` = $userid;";
      $query=mysql_query($sql);
       
       echo $url=$siteurl.'/controllers/dkauth.php?user='.$email.'&key='.$password.'&pur=updated_pass';
       header("Location: $siteurl/controllers/dkauth.php?user=$email&key=$password&pur=updated_pass");       
    }else{
      echo "Error 3";
    }
  }else{
    echo "Error 2";
  }
}else{
  echo "Error 1";
}
?>