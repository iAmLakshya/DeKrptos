<?php
//FOOTER OF WEBSITE
	echo('<footer>
		<div class="container">
			<div class="row">
				<ul class="navigation">
					<li><a href="index">Home</a></li>
					<li><a href="about">About</a></li>
					<li><a href="contact">Contact Us</a></li>
					<li><a href="'.$facebook_link.'" target="_blank">'.$website_name.'\'s Facebook</a></li>
					<li><a href="privacy">Privacy Policy</a></li>
					<li><a href="sponsor">Sponsor Us</a></li>
				</ul>
				<ul class="legal">
					<li>
						'.$copyright_year.' &copy; <a href="'.$organisation_url.'" target="_blank">'.$organisation_name.'</a>');
if (isset($based_in_place)){echo('<em>(based in <a href="'.$based_in_place_url.'" target="_blank">'.$based_in_place.'</a>)</em>');}
			  echo('</li>
				</ul>
			</div>
		</div>
	</footer>');
?>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>