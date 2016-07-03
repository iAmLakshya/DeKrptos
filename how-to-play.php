<?php
session_start();
require_once("includes/config.php");
include "includes/includes.php";
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:fb="http://ogp.me/ns/fb#" >
<head>
	<?php include'includes/head.php';?>
     <title>How To Play ? ||<?php echo("$site_title")?></title>
  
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
					<li class="active"><a data-scroll href="how-to-play.php">How to Play</a></li>
					<li><a data-scroll href="rules">Rules</a></li>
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
				<p>
					In DeKrpts the questions can be based on books, scientific notations, 
					locations, different languages, important events and more. You don't need to be a coder or affiliated
					with any specific subject to decode the answers. Search Engines are your biggest rifles to win this 
					cryptic war. A question will test your ability to decipher a very simple message hidden somewhere 
					in your portal, rest you need to <strong>Power Search</strong>. Also, you will be provided with hints 
					which will ultimately get you on the right path.
				</p>
				<p>
					Once you have found the answer to a level you will be advanced to the next. As you progress through the 
					levels, the questions might start getting trickier. The winner will be the person who uses provided hints
					and resources to the fullest and manages to cross all the level first.
				</p>
				<!-- HowToPlay - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="8940136710"
     data-ad-format="auto"></ins>
				<h2>Example</h2>
				<div class="highlight">
					<h3>Puzzle</h3>
					<p class="text-center">
						<span><img src="img/picture.png" />
						<span>Picture.png</span>
					</p>
				</div>
				<div class="highlight">
					<h3>Breaking the puzzle</h3>
					<ul>
						<li>
							Let's decode the picture. In this picture, we have a
							word <strong>M</strong>. A quick Google search on keyword <em>M</em> tells us it could be:
							<ul>
								<li>James Bond - a fictional character</li>
								<li>M (1931 film)</li>
								<li>Roman representation of numeber <strong>1000</strong></li>
							</ul>
							Let's try each of these as an answer.
						</li>
						<li>
							We got all wrong. Let's think more. <em>James Bond</em>, <em>M (1931 film)</em> or <em>1000</em> alone could lead to thousand of answers.
							There must be another hint. Let's try and find the name of the picture. You can see the page's source 
							(hit <strong>Ctrl + U</strong> while in page) or use tools such as <strong>Inspect Element</strong> to 
							do this. For this picture we have the name <em>Picture</em>.
						</li>
						<li>
							Now let's relate the <em>Picture</em> with the earlier pieces of information. Search engine again best serves
							the purpose. At this point, googling <em>picure 1000</em> will land you to the most sensible result which is
							a famous proverb <strong>"A picture is worth a thousand words."</strong> Let's try the proverb as an answer.
						</li>
						<li>
							We got wrong again. But we are close. Let's think about the proverb again. Maybe like who authored it? Who did?
							Google says <em>Arthur Brisbane</em> did. Let's try that.
						</li>
						<li>
							Bingo! That was the right answer.
						</li>
					</ul>
				</div>
				<!-- HowToPlay - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="8940136710"
     data-ad-format="auto"></ins>
				<p>
					<strong>Note: </strong>
					<em>This tutorial uses Google as the search engine but you can freely choose your favorite one. Besides, since
					different search engines give you slightly different results, switching between different search engines might
					help you find the answer quicker.</em>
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