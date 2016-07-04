<?php
session_start(); 
require_once("includes/config.php");
require_once("includes/functions.php");
require_once("includes/badges.php");
if (!isset($_SESSION['userid']) )

     {

        header("location:/index.php");

        exit;

     }
if (isset($_GET['updated_pass'])) {
	$notice['password_reset']=$_GET['updated_pass'];
}

if (isset($_GET['account'])) {
	if ($_GET['account']=='pending') {
		$notice['account_pending']=$_GET['account'];
	}
}

$userid=$_SESSION['userid'];
$sql="SELECT `suspect` from `users` where `userid` = $userid";
$suspect=mysql_fetch_assoc(mysql_query($sql));
$suspect=$suspect['suspect'];
$suspectPercent=($suspect/5)*100;
 
$query=mysql_query('SELECT * FROM `users` WHERE `state` = \'online\'');
$totalPlayerOnline=mysql_num_rows($query);

$query=mysql_query("SELECT * FROM `users` WHERE `Userid` = $userid");
$row=mysql_fetch_assoc($query);
$totalXps=$row['xps'];
$totalPendingXps=$row['pendingXps'];
$circle =$row['school'];

$query="SELECT * FROM `users` WHERE `school` LIKE '%$circle%' or `ref` = $userid";
$playerFromMyCircle=mysql_num_rows(mysql_query($query));

$query="SELECT * FROM `users` WHERE `school` LIKE '%$circle%' AND `state` = 'online'";
$playerOnlineFromMyCircle=mysql_num_rows(mysql_query($query));

$query="SELECT * FROM `users` WHERE `ref` = $userid";
$totalRefers=mysql_num_rows(mysql_query($query));

$query="SELECT * FROM `users` WHERE `ref` = '$userid'  AND 'state' != 'pending'";
$playingRefers=mysql_num_rows(mysql_query($query));


badges($userid);


include'includes/includes.php';
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:fb="http://ogp.me/ns/fb#">

<head>
	<?php include'includes/head.php';?>
	<title>Dashboard ||<?php echo("$site_title")?></title>
    <style type="text/css">hr{ border-top: 1px solid #D7CFCF !important;}</style>
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
	<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
	<![endif]-->
</head>	   
<body id="top">

		<div class="header header-hide scroll-header" id="header">
		<div class="container">
			<nav class="navbar navbar-default" role="navigation">
				<div class="navbar-header">
					<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-collapse">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
					<a class="navbar-brand" href="index">
						<img id="dklogo" src="img/icon.png" alt="icon"/>
					</a>
				</div>
				<div class="collapse navbar-collapse" id="navbar-collapse">
				<?php if (isset($_SESSION['userid'])) {
				   	echo '<ul class="nav navbar-nav dropdown-btn">
						<li><a href="javascript:void(0);"><img src="'.$dp.'"></a></li>
					</ul>	';
				   }
					
					
					?>
										
					<ul class="nav navbar-nav">
											
					<li ><a data-scroll href="about">About</a></li>
					<li><a data-scroll href="contribute">Make</a></li>
					<li><a data-scroll href="how-to-play.php">How to Play</a></li>
					<li><a data-scroll href="rules">Rules</a></li>
					<li ><a data-scroll href="leaderboard">LeaderBoard</a></li>
					<li class="active"><a data-scroll href="dashboard">Dashboard</a></li>
					 <?php if (isset($_SESSION['userid'])) {
                     	echo '<li><a data-scroll href="bonus">Bonus</a></li><li ><a data-scroll href="play">Play</a></li>
					<li><a data-scroll href="hints">Hints</a></li><ul class="nav dropdown">
						<li class="last"><a data-scroll href="logout">Log Out</a></li>
					</ul>
					<ul class="nav dropdown2">
						<li class="last"><a data-scroll href="logout">Log Out</a></li>
					</ul>';
                     }else{
                     	echo '<li><a class="btn-effect btn" data-scroll href="login">Login</a></li>
					<li><a class="btn-effect btn" data-scroll href="signup">Sign Up</a></li>
										</ul>';
                     }
					?>
					
										
			   </div>
			</nav>
		</div>
	</div>

	<section class="page section-padding">
<center><!-- Dashboard - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="9998067514"
     data-ad-format="auto"></ins>
</center>
	<?php
		if (isset($notice)) {
			if (isset($notice['password_reset'])) {
				echo('<div id="update_password" style="display:none;height:100%;width: 100%;background-color:#445FEA;z-index:10;position:fixed;top:0;"><center><h1 style="color:white; font-size:100px; margin-top:20%;">This Time Do Not Forget the Password</h1></center></div>');}
			if (isset($notice['account_pending'])) {
				echo('<div id="account_pending" style="display:none;height:100%;width: 100%;background-color:#EAB544;z-index:10;position:fixed;top:0;"><center><h1 style="color:white; font-size:100px; margin-top:10%;">Account Activation Required</h1><p style="color:white; font-size:30px; margin-top:5%;">A verification link was sent to your email while your account\'s registration process. Please open the link to activate the account in order to complete the registration.<br>P.S: The link and the key in the email are valid for 24 hours only after the time of registeration<p></center></div>');
			}
		}
	?>
	
		<div class="container well arena">
		<?php
		if (isset($notice['account_pending'])) {
				echo('<div class="row">
				<div class=" container well col-md-12 warning	" >
				<center>
					<h1>Account Activation Required</h1><p>A verification link was sent to your email while your account registration. Please open the link to activate the account in order to complete the registration.<br>P.S: The link and the key in the email are valid for 24 hours only after the time of registeration<p></center>	
				</div>
			</div>');
			}
		?>
			<div class="row">
				<div class=" container well col-md-6" style="height:227px; overflow-y:auto;">
						<center><h1 style="color:#70D320">Your Badges</h1></center>
						
<?php 
 $check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=11');
		if ($check!='0') {
			echo '<div class="container well col-md-3">
							<image src="/img/icondark.png" class="badtitle"/>
							<center>100 logins</center>
						</div>';
		}
$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=2');
		if ($check!='0') {
			echo '<div class="container well col-md-3">
							<image src="/img/icondark.png" class="badtitle"/>
							<center>First Successful Refer</center>
						</div>';
		}
$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=6');
		if ($check!='0') {
			echo '<div class="container well col-md-3">
							<image src="/img/icondark.png" class="badtitle"/>
							<center>1K Tries</center>
						</div>';
		}
$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber`=8');
		if ($check!='0') {
			echo '<div class="container well col-md-3">
							<image src="/img/icondark.png" class="badtitle"/>
							<center>Rank 1</center>
						</div>';
		}
$check=fetchNumrows('rewarded_badge','`badgeNumber`','`userId` ='.$userid. '&& `badgeNumber` LIKE \'5%\'');
		if ($check!='0') {
			echo '<div class="container well col-md-3">
							<image src="/img/icondark.png" class="badtitle"/>
							<center>Solved 5 Strek '.$check.' times</center>
						</div>';
		}
		
?>						
						
						
						
							
						<!--<div class="container well col-md-2">
							<image src="<?php echo"$siteurl";?>/img/icondark.png" class="badtitle"/>
							<center>Sample Badge</center>
						</div><div class="container well col-md-2">
							<image src="<?php echo"$siteurl";?>/img/icondark.png" class="badtitle"/>
							<center>Sample Badge</center>
						</div><div class="container well col-md-2">
							<image src="<?php echo"$siteurl";?>/img/icondark.png" class="badtitle"/>
							<center>Sample Badge</center>
						</div><div class="container well col-md-2">
							<image src="<?php echo"$siteurl";?>/img/icondark.png" class="badtitle"/>
							<center>Sample Badge</center>
						</div><div class="container well col-md-2">
							<image src="<?php echo"$siteurl";?>/img/icondark.png" class="badtitle"/>
							<center>Sample Badge</center>
						</div><div class="container well col-md-2">
							<image src="<?php echo"$siteurl";?>/img/icondark.png" class="badtitle"/>
							<center>Sample Badge</center>
						</div>-->
				</div>
				<div class=" container well col-md-6" style="height:227px;">
						<center><h1 style="color:#70D320">Latest Feeds </h1></center>	
						<div id="feeds" style="overflow-y:auto; height:150px;">	</div>
						
				</div>	
			</div>
			</div>
			<center>
<!-- Dashboard - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="9998067514"
     data-ad-format="auto"></ins>
     </center>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
			<div class="container well arena">
            <hr>
			<div class="row">
			    <center><h1>Stats</h1></center>
				<!-- <div class=" container well col-md-4">
					<h2 style="color:rgb(217, 83, 79);">Total player Playing  : </h2>
					<h1><?php //echo "$totalUsers";?></h1>
				</div> -->

				<div class=" container well col-md-4">
					<h2 style="color:rgb(217, 83, 79);">Online Players: </h2>
					<h1><?php echo "$totalPlayerOnline";?></h1>
				</div>
				<div class=" container well col-md-4">
					<h2 style="color:rgb(217, 83, 79);">Total Xps earned : </h2>
					<h1><?php echo "$totalXps";?></h1>
				</div>
				<div class=" container well col-md-4">
					<h2 style="color:rgb(217, 83, 79);">Total Unclaimed Xps: </h2>
					<h1><?php echo "$totalPendingXps";?></h1>
				</div>
				
				<div class=" container well col-md-4">
					<h2 style="color:rgb(217, 83, 79);">Your total Referes : </h2>
					<h1><?php echo "$playingRefers / $totalRefers";?></h1>
				</div>
				<div class=" container well col-md-4">
					<h2 style="color:rgb(217, 83, 79);">Online Players From Your Circle : </h2>
					<h1><?php echo "$playerOnlineFromMyCircle / $playerFromMyCircle ";?></h1>
				</div>	
				<div class="container well col-md-4" >
		    		<h2 style="color:rgb(217, 83, 79);">Suspect Rate : </h2>
					<h1><?php echo "$suspectPercent %";?></h1>
		    	</div>
		    </div>
		    <hr>
		    <div class="row">
		    	<div class=" container well col-md-12">
		    	 	<h2 style="color:rgb(217, 83, 79);">Player stuck on the Respective Levels : </h2>
		    	 	<div style="overflow-y:auto; height:216px;">
		    	 	<table class="table ">
		    	 	<thead>
		    	 		<tr>
		    	 			<th>Levels</th>
		    	 			<th>Number Of Players</th>
		    	 		</tr>
		    	 	</thead>
		    	 	<tbody>
		    	 	<?php 

					$query = "SELECT * FROM `users` where `school` !='Team DeKrptos'  ORDER by  `lvlid` DESC, `xps` DESC  LIMIT 1";
    				$result = mysql_query($query);
    				$greatestLevel=mysql_fetch_assoc($result);
    				$greatestLevel=$greatestLevel['lvlid'];


		    	 		$query="SELECT `lvlid` FROM `quesans` WHERE `lvlid` <= $greatestLevel ;";
		    	 		$numrows=mysql_num_rows(mysql_query($query));
		    	 		for ($i=1; $i <=$numrows ; $i++) { 
		    	 			$sql="SELECT userid FROM `users` WHERE `lvlid`=$i";
		    	 			$query=mysql_query($sql);
		    	 			$numberOfUsers=mysql_num_rows($query);
		    	 			echo("<tr><td>$i</td>
		    	 				      <td>".$numberOfUsers."</td>
		    	 				      </tr>");
		    	 		}
		    	 	?>
		    	 	</tbody>
		    	 	</table>
		    	 	</div>
		    	</div>
		    	
		    	
		    </div>
		</div> 
		<center>
	<!-- Dashboard - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="9998067514"
     data-ad-format="auto"></ins></center>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
    </section>
		
	<!-- FOOTER -->
	<?php include 'includes/footer.php';?>
	<!-- /FOORTER -->
  
	<script type="text/javascript" src="js/jquery-1.11.0.min.js"></script>
	<script type="text/javascript" src="js/jquery-ui-1.10.4.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js" ></script>
	<script type="text/javascript" src="js/smooth-scroll.js"></script>
	<script type="text/javascript" src="js/jquery.nicescroll.js"></script>
	<script type="text/javascript" src="js/wow.min.js"></script>
	<script type="text/javascript" src="js/init.js"></script>
	<script type="text/javascript" src="js/init_feeds.js"></script>
	 <?php
		if (isset($notice)) {
			if (isset($notice['password_reset'])) {
				echo('<script>
					 jQuery( document ).ready(function( $ ) {  
					 $("#update_password").delay(1000).fadeIn(2000).delay(1000).slideUp(1000);	      
					});
				</script>');
			}
		}
		if (isset($notice)) {
			if (isset($notice['account_pending'])) {
				echo('<script>
					 jQuery( document ).ready(function( $ ) {  
					 $("#account_pending").delay(500).fadeIn(2000).delay(10000).slideUp(2000);	      
					});
				</script>');
			}
		}
	?>
	<?php include_once("isogram.php") ?>
	</body>

</html>