<?php
$mails = array(
	'abcoro@abc.es',
	'ijaureguizar@abc.es',
	'suscriptores@abc.es',
	'abckioskoymas@abc.es'
);

$my_domain = $_SERVER['SERVER_NAME'];

if( strtoupper( $_SERVER['REQUEST_METHOD'] ) == 'GET' && count( $_GET ) > 0 && strpos( $_SERVER['HTTP_REFERER'] , $my_domain ) !== false ){
	//Enviar 4 correos
	$message = '';

	foreach ($_GET as $key => $value) {
		$message.="\n".$key." -> ".$value;
	}

	$to      = implode(',', $mails);
	$subject = 'Alta de tarjeta en ABC ORO';
	$headers = 'From: no-reply@abc.es' . "\r\n" .
	    'X-Mailer: PHP/' . phpversion();

	mail($to, $subject, $message, $headers);
}else{
	die( strtoupper( $_SERVER['REQUEST_METHOD'] ) . count( $_GET ) . strpos( $_SERVER['HTTP_REFERER'] , $my_domain ) );
}

?>