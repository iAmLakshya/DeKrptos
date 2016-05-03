<?php 
require_once 'mailer/libs/autoload.php';

 function mailerDekrptos($email,$name,$subject,$body,$return){
	$mailer = new PHPMailer;

	$mailer->isSMTP();
	$mailer->SMTPAuth = true;
	// $mailer->SMTPDebug = 2;

	$mailer->Host ='p3plcpnl0588.prod.phx3.secureserver.net';
	$mailer->Username ='no-reply@dekrptos.com';
	$mailer->Password ='Dekrptos@12';
	$mailer->SMTPSecure = 'ssl';
	$mailer->Port = 465;

	$mailer->From='no-reply@dekrptos.com';
	$mailer->FromName='DeKrptos';
	$mailer->addReplyTo('support@dekrptos.com','Support Address');
	$mailer->addAddress($email,$name);
	$mailer->Subject = $subject;//'Thanks For Registering';
	$mailer->Body=$body;

    if ($return==1) {
    	return var_dump($mailer->send());
    }
	var_dump($mailer->send());
																	   
}
?>