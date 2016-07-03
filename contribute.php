<?php
session_start(); 
require_once("includes/config.php");


include 'includes/includes.php';
?>
<!DOCTYPE html>
<html>
	<head>
		<?php include'includes/head.php';?>
		<title>Make ||<?php echo("$site_title")?></title>
	    <style type="text/css">hr{ border-top: 1px solid #D7CFCF !important;}.no-display{display: none !important;}</style>
	    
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
					<li class="active"><a data-scroll href="contribute">Make</a></li>
					<li><a data-scroll href="how-to-play.php">How to Play</a></li>
					<li><a data-scroll href="rules">Rules</a></li>
					<li><a data-scroll href="leaderboard">LeaderBoard</a></li>
					 <?php if (isset($_SESSION['userid'])) {
                     	echo '<li><a data-scroll href="dashboard">Dashboard</a></li><li><a data-scroll href="bonus">Bonus</a></li><li ><a data-scroll href="play">Play</a></li>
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
	<!-- Contribute - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="5986670314"
     data-ad-format="auto"></ins>
     
		<div class="container well treasherlocked <?php if (isset($_GET['success'])){echo("social");}?> ">
		<?php 
		if (isset($_GET['success'])) {
			echo('<div >
				<p>Your level have been successfully submited and we thank you from our heart for contributing us. Your provided level will be reviewed by the experts regarding qaulity and some other factors. We will be  contacting you soon regarding this level through the email you submited</p>
				
				</div>
				');
		}else{
			echo('<form id="make_form" method="POST" action="'.$siteurl.'/controllers/make.php" enctype="multipart/form-data">
			    <div class="well" id="author">
                	<p>Are you already a registered user?</p>
					<input type="radio" name="authorStatus" id="user"  /><span>Already User</span><br>
					<input type="radio" name="authorStatus" id="nonUser" /><span>Not a registered user</span>
				</div>	

                <div class="well" id="questionType">
                	<p>Is your question a Image or Text</p>
					<input type="radio" name="questionType" id="textQuestionRadio" /><span>Question is a text </span><br>
					<input type="radio" name="questionType" id="fileQuestionRadio" /><span>Question is a file(music/sound/image) </span><br>
					<input type="radio" name="questionType" id="bothQuestionRadio"/><span>Question is both file(music/sound/image) and text</span>
				</div>
                 
                <div class="well" id="answerType">
                	<p>Is your questions answer in normal textual or you want it to be different ?</p>
					<input type="radio" name="answrtyp" id="answer"  /><span>A normal textual answer</span><br>
					<input type="radio" name="answrtyp" id="specialanswer" /><span>Requestes for a special mode of answer</span>
				</div>
				<div class="well" id="hint">
                	<p>Please provide minimum one hint</p>
                	<span>Screen Hint</span><input type="text" name="hint" class="text" maxlength="100" />
                	<span>SourceCode Hint</span><input type="text" name="srchint" class="text" maxlength="500" />
				</div>
				<div class="well" id="answerType">
                	<p>Please explain your question and its answers relation wiht a reasonable logc.</p>
					<textarea name="note" cols="40" rows="5" class="text" ></textarea>
				</div>
				<!-- <input type="text" class="text" placeholder="Answer" maxlength="500" /> -->
				<!-- <input type="text" class="text" placeholder="Request a Special Mode for answer" maxlength="500" /> -->
				<div class="row">
				     <center><p class="error spaced" id="submit_error" style="color: rgb(240, 41, 41);font-size: 1.5pc;"></p></center>
				    <div class="g-recaptcha" data-sitekey="6Lf01wMTAAAAAKtRVcAGGgbtdNYz0p2uAgS7YXlU"></div>
					<input type="submit" id="submit" name="submit" class="btn btn-effect btn-block btn-login" value="Submit"/>
				</div>
			</form>');
		}
		?>
			<!-- Contribute - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="5986670314"
     data-ad-format="auto"></ins>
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
	<script type="text/javascript" src="js/dropzone.js"></script>
	<script type="text/javascript" src="js/init_make.js"></script>
	<?php include_once("isogram.php") ?>
	</body>

</html>