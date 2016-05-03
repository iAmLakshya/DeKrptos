<?php 
require_once 'mailer/libs/autoload.php';
require_once 'config.php';
include 'feeder.php';

function levelSubmit($question,$hint,$sourceCodeHint,$answer,$note,$author,$file){
	if (isset($question)) {
		if (isset($hint)) {
			if (isset($sourceCodeHint)) {
			
					if (isset($answer)) {
						if (isset($note)) {
							// $sql="INSERT INTO `submited_quesans` (`lvlid`, `question`, `hint`, `srchint`, `answer`, `note`, `approved`, `time`, `author`, `file`) VALUES (NULL, '$question', '$hint', '$sourceCodeHint', '$answer', '$note', '0', CURRENT_TIMESTAMP, '$author', '$file';";
							$sql = "INSERT INTO `dekrptos`.`submited_quesans` (`lvlid`, `question`, `hint`, `srchint`, `answer`, `note`, `approved`, `time`, `author`, `file`) VALUES (NULL, '$question', '$hint', '$sourceCodeHint', '$answer', '$note', '0', CURRENT_TIMESTAMP, '$author','$file');";
							$query=mysql_query($sql) or die(mysql_error());
						    return 'true';
						}else
							return 'Invalid Note';
					}else
						return 'Invalid Answer';
			}else
				return 'Invalid Sourcecode Hint';
		}else
			return 'Invalid Hint';
	}else
		return 'Invalid Question';
}
function fetchData($table,$column,$condtiton){
	$sql="SELECT $column FROM `$table` WHERE $condtiton";
	$query=mysql_query($sql) or die(mysql_error());
	$row = mysql_fetch_assoc($query);
	return $row;
}
function fetchNumrows($table,$column,$condtiton){
	$sql="SELECT $column FROM `$table` WHERE $condtiton";
	$query=mysql_query($sql) or die(mysql_error());
	$row = mysql_num_rows($query);
	return $row;
}
function updateData($table,$x,$y,$condtiton){
 	
}
function appeal($userid,$cheatedOrNot,$lastLevel,$violationAppeal,$howDidYouFindTheAnswer){

}
function hallOfFame($userid,$achivement){

}
function reporting($email,$report){

}
function mailerDekrptos($email,$name,$subject,$body,$return=0){
	$mailer = new PHPMailer;

	$mailer->isSMTP();
	$mailer->SMTPAuth = true;
	// $mailer->SMTPDebug = 2;

	$mailer->Host ='smtp.zoho.com';
	$mailer->Username ='no-reply-dekrptos@arinspire.com';
	$mailer->Password ='Dekrptos@12';
	$mailer->SMTPSecure = 'ssl';
	$mailer->Port = 465;
    $mailer->isHTML();
	$mailer->From='no-reply-dekrptos@arinspire.com';
	$mailer->FromName='DeKrptos';
		$mailer->addAddress($email,$name);
	$mailer->Subject = $subject;

	$mailer->Body=$body;

    if ($return==1) {
    	// return var_dump($mailer->send());
    }
    $mailer->send();
																	   
}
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
	$_SESSION['email']=$row['email'];
	$_SESSION['name']=$row['name'];
	$_SESSION['xps']=$row['xps'];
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
function checkuser($fuid,$ffname,$femail){
    	$check = mysql_query("SELECT * FROM `users` WHERE `fuid`='$fuid'");
	$check = mysql_num_rows($check);
	if (empty($check)) { // if new user . Insert a new record		
	$query = "INSERT INTO Users (Fuid,Ffname,Femail) VALUES ('$fuid','$ffname','$femail')";
	mysql_query($query);	
	} else {   // If Returned user . update the user record		
	$query = "UPDATE Users SET Ffname='$ffname', Femail='$femail' where Fuid='$fuid'";
	mysql_query($query);
	}
}

?>
