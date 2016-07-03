<?php 
session_start();
require_once("includes/config.php");
if (isset($_SESSION['userid']) )

     {

        header("location:$siteurl");

        exit;

     }

?><!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:fb="http://ogp.me/ns/fb#">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

	<link rel="shortcut icon" href="favicon.ico" type="image/ico">
	<link rel="icon" href="favicon.ico" type="image/ico">

	<title>Login to play <?php echo "$site_title";?></title>
	
	<meta name="description" content="<?php echo "$description";?>" />
	<meta name="keywords"  content="<?php echo "$keywords";?>" />

	<link href="css/bootstrap.css" rel="stylesheet" />
	<link href="css/animate.css" rel="stylesheet" />
	<link href="css/base.css" rel="stylesheet" />
	<link href="css/social.css" rel="stylesheet" />
	<link href="css/queries.css" rel="stylesheet" />
  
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
				
										
					<ul class="nav navbar-nav">
											
					<li><a data-scroll href="about">About</a></li>
					<li><a data-scroll href="contribute">Make</a></li>
					<li><a data-scroll href="how-to-play.php">How to Play</a></li>
					<li><a data-scroll href="rules">Rules</a></li>
					<li ><a data-scroll href="leaderboard">LeaderBoard</a></li>
					
										<li><a class="btn-effect btn" data-scroll href="login">Login</a></li>
					<li><a class="btn-effect btn" data-scroll href="signup">Sign Up</a></li>
										</ul>
					
										
			   </div>
			</nav>
		</div>
	</div>	
	<section class="page section-padding">
		<div class="container">
		<!-- Login - Dekrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="4091134712"
     data-ad-format="auto"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
			<div class="row">
				<div class="social well">
				    <!-- <a class="btn btn-block btn-social btn-lg btn-facebook" href="controllers/facebook/index.php">
						<img src="img/icons/facebook.png" /> Login with Facebook
					</a> 
					<a class="btn btn-block btn-social btn-lg btn-google-plus" href="controllers/google/index.php">
						<img src="../img/icons/google-plus.png" /> Login with Google
					</a>
				    
					<a class="btn btn-block btn-social btn-lg btn-twitter" href="controllers/twitter/index.php">
						<img src="../img/icons/twitter.png" /> Login with Twitter
					</a> --> 
					<a class="btn btn-block btn-social btn-lg btn-ts">
						<img src="img/icons/dk.png" /> Login with DeKrptos
					</a>
					
					<div class="treasherlocked no-display">
						<h3>Login with DeKrptos</h3>
						 
						<form id="login" method="post" action="controllers/dkauth.php">
							<div class="row">
								<input type="text" class="text" id="username" name="username" placeholder="Email" />
								<input type="password" class="text" id="passwod" name="password" placeholder="Password" />
							</div>
							<div class="row">	
								<input type="checkbox" class="checkbox" id="remember" name="remember"  /><span>Remember Me</span>
							</div>
							<div class="row">
							<?php 
								if (isset($_GET)) {
									if (isset($_GET['passwordError'])) {
										echo('<p class="spaced" style="color:#dd4b39">Invalid password</p>');
									}
									if (isset($_GET['emailErros'])) {
										echo('<p class="spaced" style="color:#dd4b39">Invalid email</p>');
									}
								}
							?>
								<input type="hidden" name="authkey" value="76a112cde1d532b8eca8bb7aac999a27c3d7c470" />
								<input type="submit" id="submit" name="submit" class="btn btn-effect btn-block btn-login" value="Login!"/>
								<a href="recover">Forgot your password?</a>
							</div>
						</form>
					</div>
				</div>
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
	<script type="text/javascript" src="js/init_login.js"></script>
	<?php if (isset($_GET['passwordError']) || isset($_GET['emailError'])) {
		    	echo '<script type="text/javascript">';
		    	echo "jQuery( document ).ready(function( $ ) {
							$( '.btn-ts' ).slideUp(1000);
							$( '.treasherlocked' ).show(2000);
					});";   
		 		echo '</script>';
		 }
    ?>
	<?php ///include_once("isogram.php") ?>
	</body>

</html>