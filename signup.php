<?php
require_once('includes/config.php');
require_once('includes/functions.php');
if (isset($_SESSION['userid']) )

     {

        header("location:$siteurl");

        exit;

     }

if (isset($_GET['activate'])) {
	$activate_key=$_GET['activate'];
    $query=mysql_query("SELECT * FROM `users` WHERE `activate_key`='$activate_key'");
    $numrows=mysql_num_rows($query);
    if ($numrows!=0) {

    	$row=mysql_fetch_assoc($query);
    	$name=$row['name'];
	    $userid=$row['userid'];
	    $ref=$row['ref'];
	    $state=$row['state'];
	    if ($state=='pending') {
	    	$query=mysql_query("UPDATE `users` SET `state`='offline' WHERE `activate_key`='$activate_key'");
	    	if ($ref!=0) {

	                //FETCHING REFERS XPS
	                $sql="SELECT * FROM `users` WHERE `userid` = 1;";
	                $query=mysql_query($sql);
	                $row=mysql_fetch_assoc($query);
	                $xps=$row['xps'];
	             	//UPDATING XPS +50
	                $xps=$xps+50;
	                $sql="UPDATE `users` SET `xps` = $xps WHERE `userid` = $ref;";
	                $query=mysql_query($sql);
	                //FETCHING PENDING XPS
	                $sql="SELECT `pendingXps` FROM `users` WHERE `userid` = $ref ";
	                $query=mysql_query($sql) or die(mysql_error());
	                $pendingXps=mysql_fetch_assoc($query);
	                $pendingXps=$pendingXps['pendingXps'];
	                //DEDUCTING PENDING XPS -50
	                $pendingXps=$pendingXps-50;
	                $sql="UPDATE `users` SET `pendingXps` = $pendingXps WHERE `userid` = $ref;";
	                $query=mysql_query($sql);
	                //FETCHING USERID
	                $query=mysql_query("SELECT `userid` FROM `users` WHERE `userid`='$userid'") or die(mysql_error());
	                $userid=mysql_fetch_assoc($query);
	                $userid=$userid['userid'];
	                //misc
                    $refers=fetchData('users','*','`userid`='.$ref);
                    $refers=$refers['refers'];
                    $refers++;
                    mysql_query("UPDATE `users` SET `refers` = $refers WHERE `userid` = $ref");
	                //UPDATING FEEDS
	                feeder($userid,4,0);

	               } 
	         //UPDATING FEEDS
	    	feeder($userid,2,0);
	    }else{
	    	$alreadyActivated=1;
	    }
    }else{
    	$error['msg']="Invalid: Activation key!";
    	$error['typ']=1;
    }
}
include'includes/includes.php';
?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

	<link rel="shortcut icon" href="favicon.ico" type="image/ico">
	<link rel="icon" href="favicon.ico" type="image/ico">

	<title>Sign up for <?php echo "$site_title";?></title>
	
	<meta name="description" content="<?php echo "$description";?>" />
	<meta name="keywords"  content="<?php echo "$keywords";?>,signup,register" />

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
		<!-- SignUp - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="5567867911"
     data-ad-format="auto"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
			<div class="row">
				<div class="social well">
				   <?php
				   if (isset($activate_key)) {
							if (isset($error['typ'])) {
								echo('<div id="1">
							      <h2>Feaching users details...</h2> 
								 </div>
								 <div id="2">
							      <h2 style="color:#DD4B39 !important;">Error: Invalid Activation Key. Recheck your email for correct key and submit it here to activate your account</h2> 
								 </div>
								 <div id="3" >
							   	   <div class="social">
										<div class="treasherlocked">
											<h3>Reset your password</h3>
											<form id="acitvate" method="GET" action="signup">
												<div class="row">
													<input type="text" class="text" id="key" name="activate" placeholder="Your activation key" maxlength="100" />
												</div>
												<div class="row">
													<p class="error spaced" id="submit_error"></p>
													<a class="btn btn-effect btn-block" id="submit">Activate</a>
												</div>
											</form>
										</div>
									</div>
								 </div> ');

							}elseif(isset($alreadyActivated)){
								echo('<div id="1">
							      <h2>Feaching users details...</h2> 
								 </div>
								 <div id="2">
							      <h2>success!!</h2> 
								 </div>
								 <div id="3" >
							      <h2>Activating account...</h2> 
								 </div>
								 <div id="4">
							      <h2>Opps!!'.$name.', Your account Already activated</h2> 
								 </div>
								 <div id="5">
							      <h2>Please login at <a href="'.$siteurl.'/login">'.$siteurl.'/login</a></h2> 
								 </div>');
							}else{
							echo('<div id="1">
							      <h2>Feaching users details...</h2> 
								 </div>
								 <div id="2">
							      <h2>success!!</h2> 
								 </div>
								 <div id="3" >
							      <h2>Activating account...</h2> 
								 </div>
								 <div id="4">
							      <h2>Congratulations! '.$name.', Your account successfully activated</h2> 
								 </div>
								 <div id="5">
							      <h2>Authorizing you and login at <a href="'.$siteurl.'/login">'.$siteurl.'/login</a></h2> 
								 </div>');
							} 
					}else{
						echo '<!--<a class="btn btn-block btn-social btn-lg btn-facebook" href="#">
						<img src="img/icons/facebook.png" /> Sign up using Facebook
					</a> 
					<a class="btn btn-block btn-social btn-lg btn-google-plus" href="../oauth/google/index.html">
						<img src="img/icons/google-plus.png" /> Sign up using Google
					</a>
					<a class="btn btn-block btn-social btn-lg btn-twitter" href="../oauth/twitter/index.html">
						<img src="img/icons/twitter.png" /> Sign up using Twitter 
					</a>-->
					<a class="btn btn-block btn-social btn-lg btn-ts">
						<img src="img/icons/dk.png" /> Sign up using DeKrptos
					</a>
					
					<div class="treasherlocked no-display">';
					}
					if (isset($_GET['success'])) {
							echo('<p class="email">A verification link has been to sent to your email. Please open the link to complete the registration.<br>P.S: The link and the key in the email are valid for 24 hours only</p>');
						}elseif( (!isset($_GET['success']) && !isset($error['typ'])) && !isset($activate_key) ){
							echo '<h3>Sign up using DeKrptos</h3>
									
								<form id="signup-form" method="post" action="controllers/register.php">
									<div class="row">
										<input type="text" class="text" id="name" name="name" placeholder="Name" maxlength="100" />
										<p class="error" id="e_name"><span>Name</span> must be at least 4 characters long and can only contain alphabets.</p>
										
										<select id="gender" name="gender" placeholder="Gender">
											<option value="male">Male</option>
											<option value="female">Female</option>
										</select>
										
										<input type="text" class="text" id="institute" name="institute" placeholder="Institute/College/School" maxlength="100" />
										<p class="error" id="e_institute"><span>Institute</span> must be at least 10 characters characters long and can only contain alphabets.</p>
										
										<input type="text" class="text" id="location" name="location" placeholder="Location (your town/city, country)" maxlength="100" />
										<p class="error" id="e_location"><span>Location</span> must be at least 6 characters long and can only contain alphabets and a comma(,).</p>
									</div>
									<div class="row">
										<input type="text" class="text" id="email" name="email" placeholder="Email" maxlength="255" />
										<p class="error" id="e_email"><span>Email</span> must be in the form <em>someone@somewhere.tld</em>.</p>
										
										<input type="text" class="text" id="username" name="username" placeholder="Choose username" maxlength="25" />
										<p class="error" id="e_username"><span>Username</span> must be at least 3 characters long and can only contain alphanumeric characters and one of <span>!@#$%^&amp;*_</span></p>							
										
										<input type="password" class="text" id="password" name="password" placeholder="Password" maxlength="100" />
										<p class="error" id="e_password"><span>Password</span> must be 6 to 30 characters long.</p>
										
										<input type="password" class="text" id="password2" name="password2" placeholder="Confirm password" maxlength="100" />
										<p class="error" id="e_password2">Passwords do not match.</p>
									</div>
									<div class="row">
										<p class="error spaced" id="submit_error"></p>
										<input type="hidden" name="spoof_proof" value="4c38e9d4024a3603e7f16294f2d683d3fe1b5eb5" />
										<input type="submit" id="submit" name="submit" class="btn btn-effect btn-block btn-login" value="Signup!"/>
										<p>By signing up, you agree to the <a href="privacy" target="_blank">privacy policy</a>.</p>
									</div>
								</form>';
						}
					?>
						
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
	<script type="text/javascript" src="js/validator.js"></script>
	<script type="text/javascript" src="js/init.js"></script>
	
	<?php if (isset($_GET['success'])) {
		    	echo '<script type="text/javascript">';
		    	echo "jQuery( document ).ready(function( $ ) {
							$( '.btn-ts' ).slideUp(10);
							$( '.treasherlocked' ).show(1000);
					});";   
		 		echo '</script>';
		 }elseif (isset($error['typ']) ) {
		 	echo '<script type="text/javascript" src="js/init_activation_fail.js"></script>';
		 }elseif (isset($activate_key) ) {
		 	echo '<script type="text/javascript" src="js/init_activation.js"></script>';
		 }else{
		 	echo '<script type="text/javascript" src="js/init_signup.js"></script>';
		 }
    ?>
	<?php include_once("isogram.php") ?>
	</body>

</html>