<?php
session_start();
require_once( '../includes/config.php');
require_once( '../includes/functions.php');

$email= $_POST['email'];
      $name= $_POST['name'];
      $gender= $_POST['gender'];
      $location= $_POST['location'];
      $username= $_POST['username'];
      $password= sha1($_POST['password']);
      $school= $_POST['institute'];
      if (isset($_SESSION['ref'])) {$ref=$_SESSION['ref'];}
      date_default_timezone_set("Asia/Kolkata");
 $timestamp = date("h:i:sa d-m-y");

 if($school=='Team DeKrptos'){
  $school='Hardcore Fan of DeKrptos';
 }

$sql="SELECT * FROM `users` where `email` = '$email'";
  $query=mysql_query($sql);
  $numrows=mysql_num_rows($query);
  if ($numrows==0) {
    # code...
    if ($email&&$password) { 

      if (isset($ref)) {
        
  $sql = "INSERT INTO `users` (`userid`, `name`, `lvlid`, `xps`,  `email`, `gender`, `location`, `username`, `password`, `school`,`ref`) VALUES (NULL, '$name', '1', '100',  '$email', '$gender', '$location', '$username', '$password', '$school','$ref');";
      
      }else{

  $sql = "INSERT INTO `users` (`userid`, `name`, `lvlid`, `xps`,  `email`, `gender`, `location`, `username`, `password`, `school`,`ref`) VALUES (NULL, '$name', '1', '100',  '$email', '$gender', '$location', '$username', '$password', '$school','--');";
      }
  $query = mysql_query($sql);
  $sql="SELECT * FROM `users` WHERE `email`='$email'";
    $query = mysql_query($sql);
            $a=mysql_num_rows($query);

            while ($row = mysql_fetch_assoc($query)) { 
            $xp = $row['xps'];
            $dbcrntlvlid = $row['lvlid'];
              }
              
              $sql="SELECT * FROM quesans WHERE lvlid= '$dbcrntlvlid'";
            $query = mysql_query($sql);

               while ($row = mysql_fetch_assoc($query)){

                    $dbcrntques = $row['question'];
                    $dbcrnthint = $row['hint'];
                    $dbcrntsrchint = $row['srchint'];
                    $dbvalue= $row['value'];  
                    };

               
               
               $_SESSION['crntques']=$dbcrntques;
               $_SESSION['crnthint']=$dbcrnthint;
               $_SESSION['crntsrchint']=$dbcrntsrchint;
               $_SESSION['myxps']=$xp;
               $_SESSION['value']=$dbvalue;
               
               $activate_key=md5($email);
               $sql="UPDATE `users` SET  `timestamp`='$timestamp',`activate_key` = '$activate_key'  WHERE `email`='$email'";
               $query = mysql_query($sql);
               $sql="SELECT * FROM `users` WHERE `email`='$email'";

               if (isset($_SESSION['ref'])) {
                 $ref=$_SESSION['ref'];
                //FETCHING USERS PENDING XPS
                $sql="SELECT * FROM `users` WHERE `userid` = $ref;";
                $query=mysql_query($sql);
                $pendingXps=mysql_fetch_assoc($query);
                $pendingXps=$pendingXps['pendingXps'];
                //INCREASSING PENDING XPS BY 50+ 
                $pendingXps=$pendingXps+50;
                $sql="UPDATE `users` SET `pendingXps` = $pendingXps WHERE `userid` = $ref;";
                $query=mysql_query($sql);

               } 
                $query=mysql_query("SELECT `userid` FROM `users` WHERE `email`='$email'") or die(mysql_error());
                $userid=mysql_fetch_assoc($query);
                $userid=$userid['userid'];
                 
                feeder($userid,2,0);
                 $activate_url=$siteurl."/signup?activate=".$activate_key;
                 mailerDekrptos($email,$name,
                  'DeKrptos Account Activation',
                  "
                  Howdy! $name,<br>
                  Welcome to DeKrptos community.<br>
                  DeKrptos is a platform for users that like to play hints , quizes and accepting challenges from others.
                  In order to proceed to get your fully functional DeKrptos account you are requested to activate the account by visiting the following link.<br>
                  <center><h3><a href=\"$activate_url\">$activate_url</a></h3>
                  <h4>If activation system ask you for and activation key then here its is <br> $activate_key</center>
                  <br>
                  <br>
                  Welcome To DeKrptos,<br>
                  Team DeKrptos");
               //mail activate url

                header("Location: ../signup?success=1");
          }
  }else{
    echo "You are already registered with ".$email.", <br> <a href=\"login\">Click here to login</a>";
  }
 

  // }


     /*echo "$numrows";*/

      

 
 ?>