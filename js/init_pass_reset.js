	
function Validator() {
	this.validatePassword = function( f1, f2 ) {
		var field1 = $( '#' + f1 );
		var e_field1 = $('#e_' + f1 );
		var field2 = $( '#' + f2 );
		var e_field2 = $('#e_' + f2 );

		if ( field1.val().length < 6 ) {
			field1.css( 'border-color','#ff0033' );
			e_field1.fadeIn();
			$( '#submit' ).fadeOut();
			return false;
		} else {
			field1.css( 'border','solid 1px rgba(0,0,0,0.15)' );
			e_field1.fadeOut();
   			$( '#submit' ).fadeOut();
			if ( field1.val() != field2.val() ) {
				field2.css( 'border-color','#ff0033' );
				e_field2.fadeIn();
				$( '#submit' ).fadeOut();
				return false;
			} else {
				field2.css( 'border','solid 1px rgba(0,0,0,0.15)' );
				e_field2.fadeOut();
				$( '#submit' ).fadeIn();
				return true;	
			}
		}
	}
}
jQuery( document ).ready(function( $ ) {
	$( '.btn-ts' ).click( function() {
		$( '.btn-ts' ).slideUp();
		$( '.treasherlocked' ).show();
	});
	var validator = new Validator();
	$( '#password' ).blur( function() { validator.validatePassword( 'password', 'password2' ); });
	$( '#password2' ).blur( function() { validator.validatePassword( 'password', 'password2' ); });
	$( '#submit' ).blur( function() { $( '#submit_error' ).fadeOut();});
	
	
	
	
});