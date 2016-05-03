<?php
include '../includes/config.php';
include '../includes/functions.php';
echo("<pre>");
var_dump($_FILES);
echo("<br>");
$captcha=$_POST['g-recaptcha-response'];
$secret='6Lf01wMTAAAAAG1vA9Aj95F47SHN5X7JQ0-BMBWQ';

if(!$captcha){
          echo '<h2>Please check the the captcha form.</h2>';
          exit;
}
$response=file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=".$captcha."&remoteip=".$_SERVER['REMOTE_ADDR']);
if($response==false)
{
  echo 'error_captcha';
}else
{
  $file_url='';
$question='';
$srchint='';
$hint='';
$note='';
$answer='';
$author='';

if (isset($_FILES['userFile'])) {
	$uploaddir = '../uploads/user/';
	$filename  = basename($_FILES['userFile']['name']);
	$extension = pathinfo($filename, PATHINFO_EXTENSION);
    $newfilename=md5(rand(1,99999)).'.'.$extension; 
	$uploadfile = $uploaddir . $newfilename;
	if (move_uploaded_file($_FILES['userFile']['tmp_name'], $uploadfile)){  
	 echo $file_url=$siteurl.'/uploads/user/'.$newfilename; 
	} else {
	    echo "Possible file upload attack!\n";
	}
}

if (isset($_POST['question'])) {
	$question=$_POST['question'];
}
if (isset($_POST['answer']) || isset($_POST['request'])) {
	$answer=$_POST['answer'];
	if (isset($_POST['request'])) {
		$request=$_POST['request'];
	}
	
}else{
	$error=1;
	$url="&error1";
	echo "ERROR: Please provide an answer. <br>";
}
if (isset($_POST['srchint']) || isset($_POST['hint'])) {
	$srchint=$_POST['srchint'];
	$hint=$_POST['hint'];
}else{
	$error=2;
	$url=$url."&error2";
	echo "ERROR: Please provide at least one hint<br>";
}
if (!is_null($_POST['note'])) {
	$note=$_POST['note'];
	if (isset($request)) {
		$note=$note.'>>>>>>>>>>>>>>>>>REQUEST>>>>>>>>>>>><br>'.$request;
	}
	
}else{
	$error=3;
	$url=$url."&error3";
	echo "Its compulsory to provide an explaination note to reviewer<br>";
}
if (isset($_POST['emailUser'])) {
	$email=$_POST['emailUser'];
	$userid=fetchData('users','`userid`',"`email`='$email'");
	$author=$userid['userid'];
	$data=fetchData('users','*',"`email`='$email'");
	$name=$data['name'];
	$noc=$data['numberOfContributions'];
}elseif (isset($_POST['emailNonUser'])) {
	$email=$_POST['emailNonUser'];
	$author=$email;
	$name=$email;
}else{
	$error=4;
 	$url=$url."&error4";
	echo "Error: Please Provide your email, so we can contact you in future.<br>";
}

if (!isset($error)) {
	$body='

	<center><h1>Level successfully Submited</h1></center><br>
	Hello, '.$name.'<br>
	Level contributed by you have been successfully submited for reviewing process and we thank you from our heart for contributing to us. Level provided by you will be reviewed by the experts regarding qaulity and some other leggal factors and we will be soon contacting you regarding this level through this email.
	<br>
	<br>
	Sincerely,<br>
	Team Dekrptos
	';
	levelSubmit($question,$hint,$srchint,$answer,$note,$author,$file_url);
	mailerDekrptos($email,$name,'Level Submited for review',$body,1);

	if (isset($_POST['emailUser'])) {
		feeder(1,6,"$name Just contributed a level for DeKrptos");
		$noc++;
		mysql_query("UPDATE `users` SET `numberOfContributions` = $noc WHERE `userid` = $userid");

	}

header("Location: $siteurl/contribute?success");

}

}



	

?>