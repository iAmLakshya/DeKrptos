<?php if (isset($_SESSION['userid'])) {
	echo '<script type="text/javascript" src="js/init_authCheck.js"></script>	      
          <script type="text/javascript" src="js/init_auth.js"></script>';
          include 'auht.php';
}?>
<script type="text/javascript">


if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
  $('body').html("<center><h1>Please Reopen the website on desktop.</center>");
}
</script>
<!--Google Analytics-->
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-54987871-2', 'auto');
  ga('send', 'pageview');
</script>

<script src='https://www.google.com/recaptcha/api.js'></script>

<?php mysql_close($connect);?>