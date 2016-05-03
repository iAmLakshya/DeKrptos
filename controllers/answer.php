<?php
session_start();

require_once('../includes/config.php');
// include'../includes/feeder.php';
include'../includes/functions.php';
include'../includes/badges.php';
if (isset($_GET['answer'])) {
	$answer=$_GET['answer'];
}else{
	$answer=$_POST['answer'];
}
$name=$_SESSION['name'];
$email=$_SESSION['email'];
$answer=strtolower($answer);
$answer=str_replace(" ", "", $answer);
$answer=str_replace("+", "", $answer);
$answer=str_replace("-", "", $answer);
$answer=str_replace("*", "", $answer);
$answer=str_replace("%", "", $answer);
$answer=str_replace("/", "", $answer);
$answer=str_replace("!", "", $answer);
$answer=str_replace("@", "", $answer);
$answer=str_replace("#", "", $answer);
$answer=str_replace("$", "", $answer);
$answer=str_replace("^", "", $answer);
$answer=str_replace("&", "", $answer);
$answer=str_replace("(", "", $answer);
$answer=str_replace(")", "", $answer);
$answer=str_replace("_", "", $answer);
$answer=str_replace("=", "", $answer);
$answer=str_replace("{", "", $answer);
$answer=str_replace("}", "", $answer);
$answer=str_replace("[", "", $answer);
$answer=str_replace("]", "", $answer);
$answer=str_replace("|", "", $answer);
$answer=str_replace("\\","", $answer);
$answer=str_replace(":", "", $answer);
$answer=str_replace(";", "", $answer);
$answer=str_replace('"', "", $answer);
$answer=str_replace("'", "", $answer);
$answer=str_replace(",", "", $answer);
$answer=str_replace(".", "", $answer);
$answer=str_replace("<", "", $answer);
$answer=str_replace(">", "", $answer);
$answer=str_replace("?", "", $answer);
$answer=str_replace("`", "", $answer);
$answer=str_replace("~", "", $answer);
$answer=preg_replace('/\+s/','', $answer);


$lvlid= $_SESSION['crntlvlid'];
$userid= $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata");
 $timestamp = date(" h:i:sa d-m-y");


$sql="SELECT * FROM `quesans` where `lvlid` = $lvlid";
$query=mysql_query($sql);
$numrows=mysql_num_rows($query);

// echo "$numrows<br>";

while ($row=mysql_fetch_assoc($query)) {
	$dbanswer=$row['answer'];
	$nxtlvlid=$row['nxtlvlid'];
	$value=$row['value'];
}
if ($answer==$dbanswer) {
        
	feeder($userid,1,0);
	
	$sql="SELECT * FROM `hits` WHERE `userid` = $userid and `option` = '$lvlid'";
 	   $query=mysql_query($sql);
 	   $numrows=mysql_num_rows($query);
	    if ($numrows==0) { //creation of option
	    	$sql="INSERT INTO `hits` (`userid`, `option`, `value`) VALUES ('$userid', '$lvlid', '0');";
	    	$query=mysql_query($sql);
	    }
       
	$sql="SELECT * FROM `hits` WHERE `userid` = $userid and `option` = '$lvlid'";

    $query=mysql_query($sql);
    $row=mysql_fetch_assoc($query);
    $trys=$row['value'];

    $sql="SELECT `suspect` FROM `users` WHERE `userid` = $userid";
    $row=mysql_fetch_assoc(mysql_query($sql));
    $suspect=$row['suspect'];
    
    if (!($lvlid<=5)) {
    	if ($trys<=5) {
	    	++$suspect;
	    	$sql="UPDATE `users` SET `suspect`=$suspect WHERE `userid`=$userid";
	        $query=mysql_query($sql);
	    }
	    
      //Acuracy Badge
      if ($trys>=5 && $trys<=15) {
        $check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. "&& `badgeNumber`=4");
        if ($check=='0') {
          $sql="INSERT INTO `rewarded_badge` (`userId`, `badgeNumber`, `time`) VALUES ('$userid', '4', CURRENT_TIMESTAMP);";
          $query=mysql_query($sql) or die(mysql_error());
          $feed=$name."Just got a new badge `Acuracy 100%` for showing 100% acuracy rates in the game ";
          
         
          
          feeder($userid,6,$feed);
        }
      }
    }    
    
    $sql="SELECT `suspect` FROM `users` WHERE `userid` = $userid";
    $row=mysql_fetch_assoc(mysql_query($sql));
    $suspect=$row['suspect'];
    
    if ($suspect>=5) {
      $body="
    Hello, $name <br>
    <br>
    Your Dekrptos Account has been disqualified for invalid activity.<br>
    Our advance disqualification system have noticed some unwanted and invalid activites which does not compile wiht our policies which you agreed at the time of registeration on DeKrptos.
    <br>
    <br>
    While these activities in mind we  have disabled your playing feature in order to disqualify you to maintain fair gameplay
    in the DeKrptos community as we strictly disallow illegal activites like cheating, leaking answer, asking for answer and trying to playing with our codes in order to corss a level.<br>
    <br>
    If you think this act of disqualification for you in unfair then you can fill up an appeal form at $siteurl/appeal to get second chance and to resume from where you were left,
    Please note we do not gurantee that your account will be reinstated as your  account will be reviewed by experts in rder to confirm your statement that whether is it true or not.
    <br>
    <br>
    Yours Sincerly,<br>
    Team DeKrptos. 
    ";
    mailerDekrptos($email,$name,'DeKrptos Account Disqualified',$body);
    	$dq=1;
    	
    	feeder($userid,3,0);
    }else{
    	$dq=0;
    }

    $sql="UPDATE `users` SET `dq`=$dq WHERE `userid`=$userid";
    $query=mysql_query($sql);    

	$sql="UPDATE `users` SET `lvlid` = $nxtlvlid WHERE `userid` = $userid;";
	$query=mysql_query($sql);

	$sql="SELECT * FROM `quesans` where `lvlid` = $nxtlvlid";
	$query=mysql_query($sql);
	$numrows=mysql_num_rows($query);
	while ($row=mysql_fetch_assoc($query)) {
               $_SESSION['crntques']=$row['question'];
               $_SESSION['crnthint']=$row['hint'];
               $_SESSION['crntsrchint']=$row['srchint'];
               $_SESSION['value']=$row['value']; 

	}
    $upquer= mysql_query("UPDATE `users` SET `timestamp` = '$timestamp' WHERE `userid` = '$userid'");

	  $query = ("SELECT uo.*, ( SELECT COUNT(*) FROM users ui WHERE (ui.lvlid, -ui.timestamp) >= (uo.lvlid, -uo.timestamp) ) AS rank FROM users uo WHERE userid = '$userid';");
      $result = mysql_query($query) or die('Query failed: ' . mysql_error());
      $num_results = mysql_num_rows($result);  
      for($i = 0; $i < $num_results; $i++)
      {
           $row = mysql_fetch_array($result);
           // echo $row['rank'];
           $_SESSION['myrank']=$row['rank'];
           // echo ($_SESSION['myrank']);
      }
		$rank=$_SESSION['myrank'];
		$sql="SELECT * FROM `users` WHERE `userid` = $userid;";
		$query=mysql_query($sql);
		$numrows=mysql_num_rows($query);
		while ($row=mysql_fetch_assoc($query)) {
		       $_SESSION['xps']=$row['xps'];
		  	}
		$xps=$_SESSION['xps'];
        $xps=100+$xps;
		$sql="UPDATE `users` SET `xps` = $xps WHERE `userid` = $userid;";
		$query=mysql_query($sql);
		$_SESSION['xps']=$xps;
         
 
   $_SESSION['crntlvlid']=$nxtlvlid;
   
   echo "1";
}else{ 
  echo "0";
	//Check for option
	$sql="SELECT * FROM `hits` WHERE `userid` = $userid and `option` = '$lvlid'";
 	   $query=mysql_query($sql);
 	   $numrows=mysql_num_rows($query);
	    if ($numrows==0) { //creation of option
	    	$sql="INSERT INTO `hits` (`userid`, `option`, `value`) VALUES ('$userid', '$lvlid', '0');";
	    	$query=mysql_query($sql);
	    }
	 //FETCH OF option
    $sql="SELECT * FROM `hits` WHERE `userid` = $userid and `option` = '$lvlid'";
    $query=mysql_query($sql) ;
    $row=mysql_fetch_assoc($query);
    $trys=$row['value'];
    ++$trys;
    $sql="UPDATE `hits` SET `value` = '$trys' WHERE `userid` = $userid and `option` = '$lvlid';";
    $query=mysql_query($sql);

    $hits=fetchData('users','`hits`','`userid` = '.$userid);
    $hits=$hits['hits'];
    $hits++;
    mysql_query("UPDATE `users` SET `hits` = $hits WHERE `userid` = $userid");
	  

}
// echo "<br> $dbanswer <br> $nxtlvlid<br> $numrows<br>$value";

?>
