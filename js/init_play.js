jQuery( document ).ready(function( $ ) {

	var processing = false;
	
	var submitForm = function() {
		if ( processing )
			return;
			
		processing = true;
		
		var formData =  $('#answer').serialize();
		
		$.post(
			site_url + 'controllers/answer.php',
			formData,
			function( response ) {
				if ($.trim(response)==='1') {					 
					$('#right').fadeIn(1000).delay(750).fadeOut(1000);
					 processing = false;
			        console.log(1);
			        window.setTimeout(function () {location.reload();},2750);
			        // location.reload();
				} else {
					$('#wrong').fadeIn(1000).delay(750).fadeOut(1000);
					processing = false;
			        console.log(response);
				}
				
			}
		);
	}
	
	$( '#submit_play' ).click( function() { submitForm(); } );
	$( '#play' ).submit( function(e) { e.preventDefault(); submitForm(); });
});
