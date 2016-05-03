jQuery( document ).ready(function( $ ) {
    
     $('#1').hide();$('#2').hide();
     $('#3').hide();

 $('#1').fadeIn(1000).fadeOut(1000).fadeIn(1000).fadeOut(1000).fadeIn(1000).fadeOut(1000);
 $('#2').delay(6000).fadeIn(1000).fadeOut(1000).fadeIn(1000).fadeOut(1000).fadeIn(1000).fadeOut(1000);
 $('#3').delay(12000).fadeIn(1000);

	// var processing = false;
	
	// var submitForm = function() {
	// 	if ( processing || $('#key').val().length == 0 )
	// 		return;
			
	// 	processing = true;
		
	// 	var formData =  $("#key").val();
		
	// 	$( '#submit_error' ).fadeOut();
	// 	$( '#submit' ).html( 'Working...' );
		
	// 	$.post(
	// 		site_url + 'controllers/activation.php?key'+formData,
	// 		function( response ) {
	// 		     console.log(response);
	// 			if ( $.trim(response)==='success' ) {
	// 				$( '.treasherlocked' ).html( '<p class="email">Congratulations! Your account successfully activated<br>login at <a href="'+site_url+'/login">'+site_url+'/login</a></p>' );
	// 				processing = false;
	// 		        // console.log(response);
	// 			} else {
	// 				$( '#submit_error' ).html( 'Invalid/Expired key' );
	// 				$( '#submit_error' ).fadeIn();
	// 				$( '#submit' ).html( 'Reset Password' );
	// 				processing = false;
	// 		        // console.log(response);
	// 			}
				
	// 		}
	// 	);
	// }
	
	// $( '#submit' ).click( function() { submitForm(); } );
	// $( '#activate' ).submit( function(e) { e.preventDefault(); submitForm(); });
});