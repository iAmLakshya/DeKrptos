<?php
session_start();
require_once("includes/config.php");
include'includes/includes.php';
if (!isset($_SESSION['userid']) )

     {

        header("location:/login");

        exit;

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

	<title>Bonus|| <?php echo "$site_title";?></title>
	
	<meta name="description" content="<?php echo "$description";?>" />
	<meta name="keywords"  content="<?php echo "$keywords";?>" />

	<link href="css/bootstrap.css" rel="stylesheet" />
	<link href="css/animate.css" rel="stylesheet" />
	<link href="css/base.css" rel="stylesheet" />
	<link href="css/queries.css" rel="stylesheet" />
  
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
	<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
	<![endif]-->
</head>	   
<body id="top">
<div id="fb-root"></div>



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
					 <?php if (isset($_SESSION['userid'])) {
                     	echo '<li ><a data-scroll href="dashboard">Dashboard</a></li><li class="active"><a data-scroll href="bonus">Bonus</a></li><li ><a data-scroll href="play">Play</a></li>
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
				<blockquote>Refer your friends to us using  your unique referal link and earn 50 xps !!.
				<cite><strong>Your Referal link is :> <a href="http://www.DeKrptos.com/?ref=<?php echo ($_SESSION['userid']);  ?>">http://www.DeKrptos.com/?ref=<?php echo ($_SESSION['userid']);  ?></a></strong></cite>
				</blockquote>
                               
				</blockquote>
				<blockquote>More Stuff coming soon.
				<cite><strong>These bonuses will help you to have better rank and to solve levels more quickly , so you can win more prizes !!</strong></cite>
				</blockquote>
                                
				<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- bonus -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-9015460737741567"
     data-ad-slot="9315792539"
     data-ad-format="auto"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>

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