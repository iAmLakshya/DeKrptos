<?php
session_start();
require_once("includes/config.php");
include 'includes/includes.php';
header('Location:https://www.facebook.com/dekrptos');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:fb="http://ogp.me/ns/fb#" >

<head>
	<?php include'includes/head.php';?>
	<title>Hints ||<?php echo("$site_title")?></title>
  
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
						<img id="dklogo"src="img/icon.png" alt="icon"/>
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
					<li><a data-scroll href="hints">Hints</a></li>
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
			
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- all -->
<center><ins class="adsbygoogle"
     style="display:inline-block;width:728px;height:90px"
     data-ad-client="ca-pub-2124570711187779"
     data-ad-slot="8126493045"></ins></center>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
				
				<p><br/><strong>Level-wise hints will appear in this page. So, check back this page after the game begins.</strong></p>
<blockquote>Level 1:<cite><strong>Your First Program </strong></cite></blockquote>
<blockquote>Level 2:<cite><strong></strong></cite></blockquote>
<blockquote>Level 3:<cite><strong>[Initials = AC]</strong></cite></blockquote>
<blockquote>Level 4:<cite><strong>Try referring to the image name , it is the Most intelligent one !!</stroing></cite></blockquote>
<blockquote>Level 5:<cite><strong>To Be Announced</strong></cite></blockquote>
<blockquote>Level 6:<cite><strong>To Be Announced</strong></cite></blockquote>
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
	<?php include_once("isogram.php") ?>
	</body>
</html>