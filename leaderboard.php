<?php
session_start();
require_once("includes/config.php");
include'includes/includes.php';
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:fb="http://ogp.me/ns/fb#">

<head>
	<?php include'includes/head.php';?>
	<title>Leaderboard ||<?php echo("$site_title")?></title>
    <style type="text/css">.down{background-color: rgba(221, 75, 57, 0.5);}.up{background-color: rgba(152, 228, 56, .5);}</style>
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
					<li><a data-scroll href="hints">Hints</a></li>

					<li class="active"><a data-scroll href="leaderboard">LeaderBoard</a></li>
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
	 <div id="loading" style="display:none;height:100%;width: 100%;background-color: rgba(118, 85, 238, 0.99);z-index:10;position:fixed;top:0;"><center><h1 style="color:white; font-size:100px; margin-top:20%;">Calling Leaders !!</h1><h3 style="color:white; font-size:50px; margin-top:5%;">Please wait for the leaderboard to load.</h3></center></div>

		<div class="container">
		<!-- Leaderboard - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="7323802712"
     data-ad-format="auto"></ins>

		<table class="table table-hover">
	      <thead>
	        <tr>
	          <th>#Rank</th>
	          <th>State</th>
	          <th>Name</th>
	          <th>Institue/College/School/Company</th>
	          <th>Level</th>
	          <th>XP(s)</th>
	        </tr>
	      </thead>
	      <tbody id="leaderboard_body"></tbody>
      </table>
		</div>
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
	<script type="text/javascript" src="js/init_leaderboard.js"></script>
	<?php include_once("isogram.php") ?>
	</body>

</html>