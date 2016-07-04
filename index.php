<?php
session_start();
require_once('includes/config.php');
include 'includes/includes.php';
if (isset($_GET['ref']) ) {
	$ref=$_GET['ref'];
    $_SESSION['ref']=$ref;
    $sql="SELECT * FROM `users` WHERE `userid`=$ref";
    $query=mysql_query($sql);
    $row=mysql_fetch_array($query);
    $referer=$row['name'];
    $_SESSION['referer']=$referer;
	// echo "Hey!! You there you are refered by ".$_SESSION['referer'].'('.$_SESSION['ref'].')'."  .Have Fun!!";
}elseif (isset($_SESSION['ref'])) {
	// echo "Hey!! You there you are refered by ".$_SESSION['referer'].'('.$_SESSION['ref'].')'."  .Have Fun!!";
}

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:fb="http://ogp.me/ns/fb#">

<head>
	<?php include 'includes/head.php';?>

	<link href="<?php echo "$siteurl";?>/css/home.css" rel="stylesheet" />

	<title><?php echo "$site_title";?></title>
  
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
	<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
	<![endif]-->
</head>	   
<body id="top">
 
		<div class="header header-hide">
		<div class="container">
			<nav class="navbar navbar-default" role="navigation">
				<div class="navbar-header">
					<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-collapse">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
					<a class="navbar-brand" data-scroll href="#home">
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
					
					<li><a data-scroll href="rules">Rules</a></li>
					<li ><a data-scroll href="leaderboard">LeaderBoard</a></li>

					                     
                     <?php if (isset($_SESSION['userid'])) {
                     	echo '<li ><a data-scroll href="dashboard">Dashboard</a></li><li><a data-scroll href="bonus">Bonus</a></li>
                     	<li ><a data-scroll href="play">Play</a></li>
                     	
					<li><a data-scroll href="hints">Hints</a></li>
					
                     	<ul class="nav dropdown">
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
	<section id="home" class="autoheight">

           <img class="slider" src="uploads/sliderbg.png">

		<div class="col-lg-12 landing-text-pos align-center">
			<!-- <img id="logo" class="wow animated fadeInDown" data-wow-duration="1s" data-wow-delay="1s" src="img/logo.png" /> -->
			<h1 style="font-size:7em;">D e K r p t o s</h1>
			<h2 class="wow animated fadeInDown" data-wow-duration="1s" data-wow-delay="1s">Explore the endless possibilities</h2>
			<hr id="title_hr" />
			<p class="wow animated fadeInUp" data-wow-duration="1s" data-wow-delay="1s">Version 1.0</p>
			<a class="btn-effect wow animated fadeIn" data-wow-duration="0.5s" data-wow-delay="1.5s" data-scroll href="about">Learn More</a>
		</div>
	</section>
	
	<section id="countdown" class="text-center section-padding">
		<div class="container">
			 <div class="row">
               <div class="highlight">
					<h1 style="
                                            color: rgb(22, 160, 133);
                                           ">A Demo Level</h1>   <hr>
					<p class="text-center">
						<span><img src="img/picture.png">
						</span></p><center><span>Picture.png</span></center>
					<p></p>
				</div>
  <a class="btn btn-effect" href="http://www.DeKrptos.com/how-to-play.php" target="_blank">KNow how to find the answer for this level</a>
  <br>
  <br>
 <!-- Home - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="7603004314"
     data-ad-format="auto"></ins>

				<!--<input type="hidden" id="serve_time" name="serve_time" value="124214" />
				<h2>Version 2.0 in </h2> 
				<ul class="sixteen columns">
					 <li>
						<span class="days">00</span>
						<p class="timeRefDays">days</p>
					 </li>
					 <li>
					   <span class="hours">00</span>
					   <p class="timeRefHours">hours</p>
					 </li>
					 <li>
					   <span class="minutes">00</span>
					   <p class="timeRefMinutes">minutes</p>
					</li>
					<li>
					  <span class="seconds">00</span>
					  <p class="timeRefSeconds">seconds</p>
					</li>
				</ul>-->			
          </div> 
		</div>
	</section>
		
<div id="mini" class="text-center section-padding">
  <p class="text-center social" style="
    color: white;
">DeKrptos is an online state of the art cryptic hunt. The competition tests one's power of logic, knowledge and creativity. Most signficantly, it assesses one's aptitude of making connection between discrete ideas.
 <br> <br></p>
  <hr style="
    border: 1px solid #E7E7E7;    margin: 1.8em auto 2.9em;    width: 100px;  };
">
  <h1>Version 1.0 is here !!</h1><p></p>
<a class="btn btn-effect" href="http://www.DeKrptos.com/play" target="_blank">Play Run Through</a>

	</div>
	
	<!--<section id="countdown" class="text-center section-padding">
		<div class="container">
		 <div class="row">
               	 </div>
		</div>
	</section>-->
	<section id="sponsors" class="text-center section-padding">
		<div class="container">

  <!--<div class="col-md-4">.col-md-4</div>
  <div class="col-md-4">.col-md-4</div>-->
               <!-- <div class="row"> 
	               <div class="col">
		               <a href="https://www.hackerrank.com">
			               <img src="img/hackerrank.jpg" />
		               </a>
					    <p><a href="#">Event Partners</a></p>
				   </div>		
         	   </div> -->
			<div class="row">
				<br><a href="#"><img src="img/msclublogo.png" /></a>
				<p>a <a href="<?php echo("$organisation_url");?>"><?php echo("$organisation_name");?></a> event</p>
  
			</div>
			
		</div>
         <?php echo("");?>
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
	
	<script type="text/javascript" src="js/countdown.js"></script>
	<script type="text/javascript" src="js/init_countdown.js"></script>
	<?php include_once("isogram.php") ?>
		
	</body>
</html>