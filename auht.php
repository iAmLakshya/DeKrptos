<div id="account_auth" style="display:none;height:100%;width: 100%;background-color:rgba(0, 0, 0, 0.9);z-index:10;position:fixed;top:0;">
	<center>
		<h1 style="color:white; font-size:30px; margin-top:9%;">Refresh The page after Authorizing ! <!--  --></h1>
		<!-- <h3 style="color:white; ">Site Being edited by ADMIN</h3> -->
	</center>
	<div class="container" style="background-color:transparent;margin-top:4%;">
		<div class="row">
			<div class="social">
				<!--<a class="btn btn-block btn-social btn-lg btn-facebook" href="controllers/facebook/index.php">
					<img src="img/icons/facebook.png" /> Login with Facebook
				</a>
				<a class="btn btn-block btn-social btn-lg btn-google-plus" href="controllers/google/index.php">
					<img src="../img/icons/google-plus.png" /> Login with Google
				</a>-->
				<a class="btn btn-block btn-social btn-lg btn-ts">
					<img src="img/icons/dk.png" /> Login with DeKrptos
				</a>
				<div class="treasherlocked no-display">
					<h3>Login with DeKrptos</h3> 
					<form id="login" >
						<div class="row">
							<input type="text" class="text" id="username" name="username" placeholder="Email" />
							<input type="password" class="text" id="passwod" name="password" placeholder="Password" />
						</div>
						<div class="row">	
							<input type="checkbox" class="checkbox" id="remember" name="remember"  /><span style="color:#16A085">Remember Me</span>
						</div>
						<div class="row">
							<p class="spaced" id="submit_error"style="color:#dd4b39"></p>
							<input type="hidden" name="authkey" value="76a112cde1d532b8eca8bb7aac999a27c3d7c470" />
							<input type="submit" id="submit_auth" name="submit" class="btn btn-effect btn-block btn-login" value="Login!"/>
							<a href="recover">Forgot your password?</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>