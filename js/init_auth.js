jQuery( document ).ready(function( $ ) {

	var processing = false;
	
	var submitForm = function() {
		if ( processing || $('#username').val().length == 0 )
			return;
			
		processing = true;
		
		var formData =  $('#login').serialize();
		
		$( '#submit_error' ).fadeOut();
		$( '#submit_auth' ).html( 'Authorizing...' );
		
		$.post(
			site_url + 'controllers/_dkauth.php',
			formData,
			function( response ) {
			     console.log(response);
				if ( response=='true' ) {
					$( '#submit_error' ).html( '<p class="email" style="color:#dd4b39">Success! Authorizing in process</p>' );
					processing = false;
			        console.log("Authorization Success!");
				} else {
					$( '#submit_error' ).html( 'Authorization failed: Invalid Email/Password ' );
					$( '#submit_error' ).fadeIn();
					$( '#submit_auth' ).html( 'Sign in' );
					processing = false;
			        console.log(response);
				}
				
			}
		);
	}
	
	$( '#submit_auth' ).click( function() { submitForm(); } );
	$( '#login' ).submit( function(e) { e.preventDefault(); submitForm(); });
});