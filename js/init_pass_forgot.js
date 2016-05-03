jQuery( document ).ready(function( $ ) {

	var processing = false;
	
	var submitForm = function() {
		if ( processing || $('#email').val().length == 0 )
			return;
			
		processing = true;
		
		var formData =  $('#reset').serialize();
		
		$( '#submit_error' ).fadeOut();
		$( '#submit' ).html( 'Working...' );
		
		$.post(
			site_url + 'controllers/reset_password.php',
			formData,
			function( response ) {
			     console.log(response);
				if ( response=='success' ) {
					$( '.treasherlocked' ).html( '<p class="email">Instructions on how to reset your password have been sent to your email. Please find the email in your inbox/spam/junk folder and follow the instructions.</p>' );
					processing = false;
			        console.log(response);
				} else {
					$( '#submit_error' ).html( 'Email does not exists in our database, you may like to register by  <a href="/signup">clicking here</a>' );
					$( '#submit_error' ).fadeIn();
					$( '#submit' ).html( 'Reset Password' );
					processing = false;
			        console.log(response);
				}
				
			}
		);
	}
	
	$( '#submit' ).click( function() { submitForm(); } );
	$( '#reset' ).submit( function(e) { e.preventDefault(); submitForm(); });
});