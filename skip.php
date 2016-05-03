<?php
session_start();

if ($_SESSION['xps']>$_SESSION['value']) {
	$lvlid= $_SESSION['crntlvlid'];
$userid= $_SESSION['userid'];
// $myxp=
// echo "$answer $lvl";
//Skip Function remaining 
//Xp system remaining 
require_once( 'includes/config.php');

$sql="SELECT * FROM `quesans` where `lvlid` = $lvlid";
$query=mysql_query($sql);
$numrows=mysql_num_rows($query);

echo "$numrows<br>";

while ($row=mysql_fetch_assoc($query)) {
	$dbanswer=$row['answer'];
	$nxtlvlid=$row['nxtlvlid'];
	$value=$row['value'];
}
echo "Yeah!!<br>";
	$sql="UPDATE `users` SET `lvlid` = $nxtlvlid WHERE `userid` = $userid;";
	$query=mysql_query($sql);

	$sql="SELECT * FROM `quesans` where `lvlid` = $nxtlvlid";
	$query=mysql_query($sql);
	$numrows=mysql_num_rows($query);
	echo ($numrows);
	while ($row=mysql_fetch_assoc($query)) {
               $_SESSION['crntques']=$row['question'];
               $_SESSION['crnthint']=$row['hint'];
               $_SESSION['crntsrchint']=$row['srchint'];
               $_SESSION['value']=$row['value']; 

	}
	$_SESSION['crntlvlid']=$nxtlvlid;
   echo ($_SESSION['crntques']);
   header("Location:/play");

}else{
	header("Location:/play");
}
?>