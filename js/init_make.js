jQuery( document ).ready(function( $ ) {

	setInterval(optionMaker,1000);
	function optionMaker(){
	    //Question 
		if ($('#textQuestionRadio').is(":checked")) {
			$('#questionType').delay(100).html('<input type="text" class="text " name="question" id="textQuestion" placeholder="Question" maxlength="500" />');
		};
		if ($('#fileQuestionRadio').is(":checked")) {
			$('#questionType').delay(100).html('<input type="file" class="text" name="userFile" id="file" />');
		};
		if ($('#bothQuestionRadio').is(":checked")) {
			$('#questionType').delay(100).html('<input type="text" class="text " name="question" id="textQuestion" placeholder="Question" maxlength="500" /><br><input type="file" class="text" name="userFile" id="file" />');
		};
        //Users
		if ($('#user').is(":checked")) {
			$('#author').delay(100).html('<input type="text" class="text" name="emailUser" placeholder="Your email"/>');
		};
		if ($('#nonUser').is(":checked")) {
			$('#author').delay(100).html('<input type="text" class="text" name="emailNonUser" placeholder="Your email"/>');
		};
		//Answer
		if ($('#answer').is(":checked")) {
			$('#answerType').delay(100).html('<input type="text" class="text" name="answer" placeholder="Answer" maxlength="500" />');
		};
		if ($('#specialanswer').is(":checked")) {
			$('#answerType').delay(100).html('<input type="text" class="text" name="request" placeholder="Request a Special Mode for answer" maxlength="500" />');
		};
	}

	// var processing = false;
	
	// var submitForm = function() {
	// 	if ( processing )
	// 		return;
			
	// 	processing = true;
		
	// 	var formData =  $('#make_form').serialize();
		
	// 	$( '#submit_error' ).fadeOut();
	// 	$( '#submit' ).html( 'Working...' );
		
	// 	$.post(
	// 		site_url + 'controllers/make.php',
	// 		formData,
	// 		function( response ) {
	// 		     console.log(response);
	// 			if ( response=='' ) {
	// 				$('.treasherlocked').html('<p>You level have been successfully submited and we thank you from our heart for conntributing us. Your provided level will be reviewed by the experts regarding qaulity and some other factors. We will be soon contacting you regarding this level through the email you submited</p>');
	// 				processing = false;
	// 		 	       console.log(response);
	// 			} else {
	// 				$( '#submit_error' ).html( response );
	// 				$( '#submit_error' ).fadeIn();
	// 				$( '#submit' ).html( 'Reset Password' );
	// 				processing = false;
	// 		        console.log(response);
	// 			}
				
	// 		}
	// 	);
	// }
	
	// $( '#submit' ).click( function() { submitForm(); } );
	// $( '#make_form' ).submit( function(e) { e.preventDefault(); submitForm();});


});