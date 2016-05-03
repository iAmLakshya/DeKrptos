<?php
session_start();
 if (isset($_GET['user']) && isset($_GET['key'])) {
      $email = $_GET['user'];
      $password = ($_GET['key']);
      $pur=$_GET['pur'];
 }else{
      $email = $_POST['username'];
      $password = sha1($_POST['password']);
}

 if ($email&&$password) {
 	
    require_once( '../includes/config.php');
    require_once( '../includes/functions.php');
 	$query = mysql_query("SELECT * FROM users WHERE email='$email'");
 	$numrows = mysql_num_rows($query);
    

 	 if ($numrows!=0) { 

 	   	    while ($row = mysql_fetch_assoc($query)) { 
       	   		 $dbemail = $row['email'];
       	   		 $dbpassword = $row['password'];
       	   		 $dbusername = $row['username'];
               $dbuserid = $row['userid'];
               $dbcrntlvlid = $row['lvlid'];
               $_SESSION['xps']=$row['xps'];
               $_SESSION['key']=$row['supportkey'];
               $_SESSION['state']=$row['state'];
               $_SESSION['name']=$row['name'];
               $_SESSION['email']=$row['email'];

     	    }

     	if ($email==$dbemail && $password==$dbpassword) {
     		
               
               $_SESSION['username']=$dbusername;
               $_SESSION['userid']=$dbuserid;
               $_SESSION['crntlvlid']=$dbcrntlvlid;

               $quer2 = mysql_query("SELECT * FROM quesans WHERE lvlid= '$dbcrntlvlid'");

               while ($row = mysql_fetch_assoc($quer2)){

                    $dbcrntques = $row['question'];
                    $dbcrnthint = $row['hint'];
                    $dbcrntsrchint = $row['srchint'];
                    $dbvalue= $row['value']; 
                    }
               $_SESSION['crntques']=$dbcrntques;
               $_SESSION['crnthint']=$dbcrnthint;
               $_SESSION['crntsrchint']=$dbcrntsrchint;
               $_SESSION['value']=$dbvalue;
               $_SESSION['nxtlvlid']=$row['nxtlvlid'];

                $_SESSION['skip']=0; 
                if ($_SESSION['state']!='pending') {
                   $sql="UPDATE `users` SET `state` = 'online' WHERE `userid` = $dbuserid";
                  $query=mysql_query($sql);
                }               

                $sql="SELECT * FROM `users` WHERE `userid` = $dbuserid";
                $query=mysql_query($sql);
                $row=mysql_fetch_assoc($query);
                $notl=$row['notl'];
                $notl++;

                $sql="UPDATE `users` SET `notl` = '$notl' WHERE `userid` = $dbuserid";
                $query=mysql_query($sql);
                $session=rand();
                $session=sha1($session);

                mysql_query("UPDATE `users` SET `session`= '$session' WHERE `userid`=$dbuserid");

                setcookie('session',$session,time()+(86400*7),"/");
                setcookie('salt',$salt,time()+(86400*7),"/");

                if (isset($_GET['key'])) {
                  header("location:../dashboard?updated_pass=1");
                } 
                 $_SESSION['state'];
                if ($_SESSION['state']=='pending') {
                  header("location: $siteurl/dashboard?account=pending");
                }elseif (isset($_GET['pur'])) {
                  echo $pur;
                  mailerDekrptos($_SESSION['email'],$_SESSION['name'],'Account Password Successfully Updated','
                    Hello, '.$name.'  your password successfully updated! <br>
                    And feel free to contact us at support@dekrptos.com for any help you want in future we will be happy to help you any time.
                    <br>
                    All The Best !! <br>
                    Team DeKrptos');
                  header("Location: $siteurl/dashboard?$pur");
                }else {
                   header("location:$siteurl/dashboard");
                }

               
     	}else{ //worg password error
     		 echo "passwordError" ;    
         header("location:../login?passwordError");           
     	}

 	   }else{ //email error
            echo "emailError";
         header("location:../login?emailError");    
 	   }
     

 	}
     else 
 	// die("budy enter something we cant guess your precious credntials");
     // header("location:http://DeKrptos.com/qw"); //editing
     echo("nill")

 ?>