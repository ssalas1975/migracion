<?php 

define( 'ABCTO_LOGS_PATH', "/NFS/media/ms/abc/tarjetaorolog/log.txt" );


function print_abctolog(){
	$logcontent=abctolog_load_log_txt();
	return $logcontent;
}

function abctolog_load_log_txt(){
	$logfile = fopen(ABCTO_LOGS_PATH, "r") or die("No se puede acceder al fichero!");
	$logcontent= fread($logfile,filesize(ABCTO_LOGS_PATH));
	fclose($logfile);
    return $logcontent;
}

function process_log_content($log_content){
	$lines_data_array=array();
	$lines_data= preg_match ( "origen=(.+[^(QUERY)])QUERY" , $log_content ,$lines_data_array);
}

?>