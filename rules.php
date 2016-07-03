<?php
session_start();
require_once("includes/config.php");
include 'includes/includes.php';
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:fb="http://ogp.me/ns/fb#" >
<head>
	<?php include'includes/head.php';?>
	<title>Rules and Regulations ||<?php echo("$site_title")?></title>
  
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
											
					<li><a data-scroll href="about">About</a></li>
					<li><a data-scroll href="contribute">Make</a></li>
					<li><a data-scroll href="how-to-play.php">How to Play</a></li>
					<li class="active"><a data-scroll href="rules">Rules</a></li>
					<li ><a data-scroll href="leaderboard">LeaderBoard</a></li>
					 <?php if (isset($_SESSION['userid'])) {
                     	echo '<li ><a data-scroll href="dashboard">Dashboard</a></li><li><a data-scroll href="bonus">Bonus</a></li><li ><a data-scroll href="play">Play</a></li>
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
		<div class="container">
			<div class="row">
				<ul>
					<li>
						The event entails an Online Cryptic Treasure Hunt in which participants make their way through 
						a series of cryptic levels.
					</li>
				    <li>
				    	This is a cryptic event different from others so hints can be given in any form
						like  pronunciation and dont go on the  names of the pictures hints can be the first name or the last name

				    </li>
					<li>
						Participation is open to everyone. Each participant represents himself/herself only.
					</li>
					<li>
						The participants' aim is to crack the levels as quickly as they can so as to place themselves 
						at the top of the leaderboard. They can make unlimited number of attempts at any level
						until they get the correct answer.
					</li>
					<li>
						At each level, the participants will encounter a number of clues which shall all, together, point 
						to one answer. Each level has one and only one correct answer. The answer will be limited to a word
						or a phrase sometimes.
					</li>
					<li>
						The participants should beware of the spelling they enter, we cannot auto correct your spellings.
					</li>
					<li>
						Sharing of answers with other participants in any form is banned. This also includes providing hints 
						towards the clues/answer. The organizers reserve the right to disqualify or refuse participation to any 
						participant without prior notice.
					</li>
					<!-- Rules - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="2893603114"
     data-ad-format="auto"></ins>
                                       <center><h1>HAPPY CRYPT HUNTING !</h1></center>
				</ul>
			</div>
		</div>
	</section>
		
	<!-- FOOTER -->
	<?php include 'includes/footer.php';?>
	<!-- /FOORTER -->
		
	<script type="text/javascript" src="../js/jquery-1.11.0.min.js"></script>
	<script type="text/javascript" src="../js/jquery-ui-1.10.4.min.js"></script>
	<script type="text/javascript" src="../js/bootstrap.min.js" ></script>
	<script type="text/javascript" src="../js/smooth-scroll.js"></script>
	<script type="text/javascript" src="../js/jquery.nicescroll.js"></script>
	<script type="text/javascript" src="../js/wow.min.js"></script>
	<script type="text/javascript" src="../js/init.js"></script>
	<?php include_once("isogram.php") ?>
	</body>


</html>