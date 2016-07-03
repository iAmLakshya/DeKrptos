<?php
session_start();
require_once("includes/config.php");
include 'includes/includes.php';

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:fb="http://ogp.me/ns/fb#">
<head>
	<?php include 'includes/head.php';?>
	<title>About || <?php echo("$site_title")?></title>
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
											
					<li class="active"><a data-scroll href="about">About</a></li>
					<li><a data-scroll href="contribute">Make</a></li>
					<li><a data-scroll href="how-to-play.php">How to Play</a></li>
					<li><a data-scroll href="rules">Rules</a></li>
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
				<blockquote>The world is full of obvious things which nobody by any chance ever observes.<cite>Sherlock Holmes</cite></blockquote>

<!-- About - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="1556470717"
     data-ad-format="auto"></ins>
				<p>
					DeKrptos is an online state of the art cryptic hunt. The competition tests one's power of logic, knowledge and creativity. Most 
					signficantly, <strong>it assesses one's aptitude of making connection between discrete ideas</strong>.
				</p>
				<p>
					The simple idea of a string of clues conducive to their successors leading to the final puzzle is central 
					to the competition, making it sophisticated and enjoyable. The players are usually given textual and/or visual 
					questions in the game. The player cracks the picture/text to get an answer to the question using the 
					Internet and hints, which will take her/him to the next question. The one who solves the last question 
					first wins the game.
				</p>
				<p>
					The competition is open to anybody and everybody i.e. no restrictions on age, gender, concentration or 
					geography have been implied. Participants can freely use the Internet (Google, Bing or any other search 
					engine) or any other source at their disposal to get the right answer.
				</p>
				<p>	
					Apart from offering an exciting experience, an online treasure hunt also provides you with a very 
					good learning opportunity. It enables you to explore new areas of which you might have been unaware. 
					It increases your general awareness in a wide range of randomly selected fields giving you an extra 
					edge in various competitions or events, which require your ability for a comprehensive knowledge. <!-- And 
					what’s more? – prizes worth upto Rs. 3K, goodies and T-shirts awaiting you. -->
				</p>
				<!-- About - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="1556470717"
     data-ad-format="auto"></ins>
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