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
	<title>Mini 1.x ||<?php echo("$site_title")?></title>
  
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
											<li><a data-scroll href="index">Home</a></li>
					<li><a data-scroll href="about">About</a></li>
					<li class="active"><a data-scroll href="contribute">Make</a></li>
					<li><a data-scroll href="how-to-play.php">How to Play</a></li>
					<li><a data-scroll href="rules">Rules</a></li>
					<li><a data-scroll href="hints">Hints</a></li>
					<li ><a data-scroll href="leaderboard">LeaderBoard</a></li>
					 <?php if (isset($_SESSION['userid'])) {
                     	echo '<li ><a data-scroll href="dashboard">Dashboard</a></li><li><a data-scroll href="bonus">Bonus</a></li><li ><a data-scroll href="play">Play</a></li><ul class="nav dropdown">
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
				<div class="title">
					<h1>DeKrptos 1.x</h1>
					<h2>March 5<sup>th</sup> to March 13<sup>th</sup></h2>
					<h3>Everyday,  0000 to 2359 hours (IST)</h3>
				</div>
				<div class="center">
				<div class="highlight inline">
					<p class="text-center">
						As DeKrptos 2.0 now draws close,<br/>
						And you put your thinking caps back on,<br/>
						You’ve waited long enough we suppose,<br/>
						And the final straws have now been drawn.<br/>
						To keep you busy, till D-day’s here,<br/>
						We have a plan chalked out and ready:<br/>
						For 9 days, and tons of tricky questions<br/>
						Coming to the theme: It’s elementary, cause<br/>
						Mysteries call for detectives of course,<br/>
						But things will get harder, as we pause<br/>
						To trace secret missions back to their source,<br/>
						When you’ll be looking into secret spies,<br/>
						The armed forces and the navy seal-<br/>
						Disregarding your novice attempts and tries, and it can be any thing ????<br/>
						We promise you every minute worth the thrill and feel!
					</p>
				</div>
				</div>
				<p>
					DeKrptos 2.0 is going to be more demanding, more thrilling and more exhilarating than its predecessor. 
					This time we’re back with questions that are not only going to make you think, but questions that will force 
					you to logically reconstruct ideas and premises, before you can unlock each round. Therefore, as a warm-up to 
					the final event there will be a series of short quizzes commencing  before the final event i.e. 1<sup>st</sup> March 
					DeKrptos 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 1.7, 1.8 and 1.9.
				</p>
				<p>
					The questions of these warm-up rounds will basically be limited to two broad categories – 
					detectives and organizations. The first is exactly what the name suggests: we’re going to look into your 
					<strong>deductive quotient</strong> by testing your knowledge on the stalwarts of the trade, on the godfathers 
					who provide inspiration for this event and those mysterious people who have worked in mysterious ways to 
					unravel some of the most perplexing events in history! The second case is slightly more challenging, 
					as we thrust you into a more real-world scenario of the navy seal, the military, the air-force or the 
					intricate spy networks. Be it the covert missions being carried out to success in perfect silence, or 
					the ones that were marred before execution, this subject provides great depth and insight! 
				</p>
				<p>
					So, we urge you to put on your thinking caps, while you wait with DeKrptos 2.0 and activate those 
					grey cells for the final event!
				</p>
			</div>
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
	<?php include_once("isogram.php") ?>
	</body>

</html>