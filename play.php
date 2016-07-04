<?php
session_start();
require_once("includes/config.php");
if (!isset($_SESSION['userid']) )

     {

        header("location:/login");

        exit;

}else{
include'includes/functions.php';    	
$lvlid= $_SESSION['crntlvlid'];
		$userid= $_SESSION['userid'];
		$name=$_SESSION['name'];
$email=$_SESSION['email'];

		date_default_timezone_set("Asia/Kolkata");	
		         $quer2 = mysql_query("SELECT * FROM users WHERE `userid`= '$userid'");
	             $row = mysql_fetch_assoc($quer2);
		         $dq = $row['dq'];
		                    
		         $_SESSION['dq']=$dq;
			
		         $query = ("SELECT uo.*, ( SELECT COUNT(*) FROM users ui WHERE (ui.lvlid, -ui.timestamp) >= (uo.lvlid, -uo.timestamp) ) AS rank FROM users uo WHERE userid = '$userid';");
		         $result = mysql_query($query) or die('Query failed: ' . mysql_error());
		      
		    	  $num_results = mysql_num_rows($result);  
		      
		    	  for($i = 0; $i < $num_results; $i++)
		     	 {
		        	   $row = mysql_fetch_array($result);
		    	       $_SESSION['myrank']=$row['rank'];
		     	 } 
		  
				$sql="SELECT * FROM `users` WHERE `userid` = $userid;";
				$query=mysql_query($sql);
				$numrows=mysql_num_rows($query);
				$row = mysql_fetch_assoc($query);
		        $_SESSION['xps']=$row['xps'];
		        $_SESSION['state']=$row['state'];
	

				$sql="SELECT * FROM `quesans` where `lvlid` = $lvlid";
				$query=mysql_query($sql);
				$numrows=mysql_num_rows($query);
				$row = mysql_fetch_assoc($query);
			    $_SESSION['value']=$row['value']; 
				  	
}
		 		date_default_timezone_set("Asia/Kolkata");
			    $time = date(" h:i:sa d-m-y");
			    if ($_SESSION['state']=='pending') {
			    	header("Location: $siteurl/dashboard?account=pending");
			    }
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:fb="http://ogp.me/ns/fb#" >

<head >
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

	<link rel="shortcut icon" href="favicon.ico" type="image/ico">
	<link rel="icon" href="favicon.ico" type="image/ico">

	<title>Level :: <?php echo($_SESSION['crntlvlid']); ?> || <?php echo "$site_title";?></title>
	
	<meta name="description" content="<?php echo "$description";?>" />
	<meta name="keywords"  content="<?php echo "$keywords";?>" />

	<link href="css/bootstrap.css" rel="stylesheet" />
	<link href="css/animate.css" rel="stylesheet" />
    <link href="http://netdna.bootstrapcdn.com/bootstrap/3.0.3/css/bootstrap.min.css" rel="stylesheet" type="text/css">
	<link href="css/base.css" rel="stylesheet" />
	<link href="css/queries.css" rel="stylesheet" />
	<link href="css/social.css" rel="stylesheet" />
  
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
	<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
	<![endif]-->
  <style>#ques{height:auto; width:auto; max-width:300px; max-height:300px}body{overflow: none !important;}</style>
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
				
					<ul class="nav navbar-nav dropdown-btn">
						<li><a href="javascript:void(0);"><img src="<?php echo "$dp";?>"></a></li>
					</ul>	
					<ul class="nav navbar-nav">
											
					<li><a data-scroll href="about">About</a></li>
					<li><a data-scroll href="contribute">Make</a></li>
					<li><a data-scroll href="how-to-play.php">How to Play</a></li>
					<li><a data-scroll href="rules">Rules</a></li>
					<li ><a data-scroll href="leaderboard">LeaderBoard</a></li>
					<li ><a data-scroll href="dashboard">Dashboard</a></li>
					<li><a data-scroll href="bonus">Bonus</a></li>

					<li class="active"><a data-scroll href="play">Play</a></li>
					
					<li><a data-scroll href="hints">Hints</a></li>
										<ul class="nav dropdown">
						<li class="last"><a data-scroll href="logout.php">Log Out</a></li>
					</ul>
					<ul class="nav dropdown2">
						<li class="last"><a data-scroll href="logout.php">Log Out</a></li>
					</ul>
					
										
			   </div>
			</nav>
		</div>
	</div>	

	<section class="page section-padding">

 <div id="wrong" style="display:none;height:100%;width: 100%;background-color: rgba(221, 75, 57, 1);z-index:10;position:fixed;top:0;"><center><h1 style="color:white; font-size:100px; margin-top:20%;">Opps!!</h1></center></div>
 <div id="right" style="display:none;height:100%;width: 100%;background-color: #16A04C;z-index:10;position:fixed;top:0;"><center><h1 style="color:white; font-size:100px; margin-top:20%;">Success!!</h1></center></div>
 <div id="suspect" style="display:none;height:100%;width: 100%;background-color: rgba(221, 75, 57, 1);z-index:10;position:fixed;top:0;"><center><h1 style="color:white; font-size:100px; margin-top:10%;">
	You Have been Disqualified</h1><h2 style="color:white; font-size:50px; margin-top:5%;">Check your email for more information </h2></center></div>
		    
		<div class="container">
<?php
	if($_SESSION['dq']==1){
		
		echo('
	<script type="text/javascript" src="js/jquery-1.11.0.min.js"></script>
	<script type="text/javascript" src="js/jquery-ui-1.10.4.min.js"></script>
	<center><h1>You Have been Disqualified </h1><h3>Check you email for more information </h3></center> 
			 <script>
					 jQuery( document ).ready(function( $ ) {  
					 $("#suspect").delay(100).fadeIn(2000).delay(10000).slideUp(1000);	      
					});
			</script>
			');
		exit();
	}
 ?>
	<div class="row">
	   <!-- Play - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="2474800710"
     data-ad-format="auto"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
        <section>
          <div class="container well arena"><center><h2 style="color:rgb(217, 83, 79);">Level : <?php echo($_SESSION['crntlvlid']);?></h2></center>
            <div class="row">
              <h3 id="hint"><?php echo($_SESSION['crnthint'])?></h3>
              <div class="col-md-8 col-md-offset-2 text-center" id="level">
                <h4><?php echo ($_SESSION['crntques']);?></h4>
              </div>
            </div>

            <div class="row">
         
              <div class="col-lg-4 col-lg-offset-4">
              <!-- action="answer.php" method="post" -->
                <form  accept-charset="utf-8" role="form" id="play" autocomplete="off">       
                 <div class="input-group input-group-lg">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-pencil"></i></span>
                    <input type="text" name="answer" value="" id="answer" class="form-control" placeholder="Your Answer"/>
                    <span class="input-group-btn"><button class="btn btn-danger" type="submit" id="submit_play" ><i class="glyphicon glyphicon-chevron-right"></i></button>
                  </span>
                 </div><?php //if ($_SESSION['xps']>$_SESSION['value']){echo"<a href=\"skip\">Skip</a>";}?>
                 
                </form>  
                    <!-- <?php echo ($_SESSION['crntsrchint']);?>   --> </div>
            </div>

           </div>
           <div class="row">
           	<center><h4><strong>My Xp :</strong> <?php echo $_SESSION['xps']; ?> xps &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; <strong>Value :</strong> <?php echo $_SESSION['value']; ?> xps</h4></center>
           </div>
              <!-- Play - DeKrptos -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8622780294642346"
     data-ad-slot="2474800710"
     data-ad-format="auto"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
        </section>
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

	<script type="text/javascript" src="js/init_play.js"></script>
	</body>

</html>