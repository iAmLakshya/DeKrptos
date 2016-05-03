<?php
require_once( 'includes/config.php');
if (isset($_GET['uid']) && isset($_GET['authkey']) ){
	$uid=$_GET['uid'];
	$key=$_GET['authkey'];

	if ($uid&&$key) {
		$query = mysql_query("SELECT * FROM users WHERE userid='$uid'") or die('Error: Try again later. '.mysql_error() );
		$numrows = mysql_num_rows($query)or die(mysql_error());
		if ($numrows!=0) {
			$row = mysql_fetch_assoc($query);
	    	$dbkey = $row['supportkey'];
	        if (!($dbkey==$key)) {
	        	$error="Authorisation through expired or invalid authorisation key.";
	        }
		}else{
			$error="Invalid user";
		}
	}else{
		$error="User Identification or Authorisation key missing in url.";
	}
}

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:fb="http://ogp.me/ns/fb#" >

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

	<link rel="shortcut icon" href="favicon.ico" type="image/ico">
	<link rel="icon" href="favicon.ico" type="image/ico">

	<title>Forgot password - <?php echo "$site_tile";?></title>
	
	<meta name="description" content="Forgot your password? Reset it here." />
	<meta name="keywords"  content="Forgot your password? Reset it here." />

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
					<li><a data-scroll href="rules">Rules</a></li>					<li ><a data-scroll href="leaderboard">LeaderBoard</a></li>
					
										<li><a class="btn-effect btn" data-scroll href="login">Login</a></li>
					<li><a class="btn-effect btn" data-scroll href="signup">Sign Up</a></li>
										</ul>
					
										
			   </div>
			</nav>
		</div>
	</div>	
	
	<section class="page section-padding">
		<div class="container">
			<div class="row">
				<?php 
					if (isset($uid) || isset($key)) {
						if (!isset($error)) {
							echo '
							<div class="social">
								<div class="treasherlocked">
									<h3>Create Your New Password</h3>
									<form method="POST" action="controllers/update_pass.php">
										<div class="row">
											<input type="password" class="text" id="password" name="password" placeholder="Password" maxlength="100" />
											<p class="error" id="e_password"><span>Password</span> must be 6 to 30 characters long.</p>
											<input type="password" class="text" id="password2" name="password2" placeholder="Confirm password" maxlength="100" />
											<p class="error" id="e_password2">Passwords do not match.</p>
										</div>
										<div class="row">
											<p class="error spaced" id="submit_error">Invalid combination!</p>
											<input type="hidden" name="authkey" value="'.$key.'" />
											<input type="submit" id="submit" name="submit" class="btn btn-effect btn-block btn-login" value="Update"/>
										</div>
									</form>	
								</div>
							</div>';
						}else{
							echo "<center><h1>$error</h1></center>";
						}
					}else{
						echo '<div class="social">
					<div class="treasherlocked">
						<h3>Reset your password</h3>
						<form id="reset">
							<div class="row">
								<input type="text" class="text" id="email" name="email" placeholder="Your email" maxlength="30" />
							</div>
							<div class="row">
								<input type="hidden" name="spoof_proof" value="17911404b993155fbe2c22c027ba85d2a275bf7d" />
								<p class="error spaced" id="submit_error"></p>
								<a class="btn btn-effect btn-block" id="submit">Reset Password</a>
							</div>
						</form>
					</div>
				</div>';
					}
				?>		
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
	<script type="text/javascript" src="js/init_pass_forgot.js"></script>
	<script type="text/javascript" src="js/init_pass_reset.js"></script>
	<?php include_once("isogram.php") ?>
	</body>

</html>