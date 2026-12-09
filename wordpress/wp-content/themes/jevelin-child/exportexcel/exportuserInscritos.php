<?php
define( 'WP_USE_THEMES', false );

$parse_uri = explode( 'wp-content', $_SERVER['SCRIPT_FILENAME'] );
require_once( $parse_uri[0] . 'wp-load.php' );
require_once dirname(__FILE__) . '/Classes/PHPExcel.php';
global $wpdb;

$idBlog = get_current_blog_id();
$blogusers = get_users( 'blog_id='.$idBlog.'&role=subscriber' );

$objPHPExcel = new PHPExcel();

$objPHPExcel->getProperties()
		->setCreator("user")
    	->setLastModifiedBy("user")
		->setTitle("Office 2007 XLSX Test Document")
		->setSubject("Office 2007 XLSX Test Document")
		->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
		->setKeywords("office 2007 openxml php")
		->setCategory("Test result file");
// Set the active Excel worksheet to sheet 0
$objPHPExcel->setActiveSheetIndex(0);
// Initialise the Excel row number
$rowCount = 0;
// Sheet cells
$cell_definition = array(
    'A' => 'Nombre de Usuario',
	'B' => 'Email de contacto',
	'C' => 'Tipo Solicitud',
	'D' => 'Curso',
	'E' => 'Observaciones',
);
// Build headers
foreach( $cell_definition as $column => $value )
	$objPHPExcel->getActiveSheet()->setCellValue( "{$column}1", $value );
// Build cells

foreach ( $blogusers as $user )
{
	$tipoSolicitud = get_user_meta($user->ID,'solicitudRegistro',true);
	if($tipoSolicitud == '0'){
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="asistentes_evento.xlsx"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('php://output');
		exit;
	}

	$solicitudes = get_user_meta($user->ID, 'solicitudes', true);
	foreach($solicitudes as $solicitud){
		$cell = $rowCount + 2;
		$objPHPExcel->getActiveSheet()->setCellValue('A'.$cell, $user->last_name .  ", " . $user->first_name);
		$objPHPExcel->getActiveSheet()->setCellValue('B'.$cell, $user->user_email);
		$objPHPExcel->getActiveSheet()->setCellValue('C'.$cell, 'Solicitud de registro');
		$objPHPExcel->getActiveSheet()->setCellValue('D'.$cell, $solicitud['curso']);
		$objPHPExcel->getActiveSheet()->setCellValue('E'.$cell, $solicitud['observaciones']);
		$rowCount++;
	}	
}


header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="asistentes_evento.xlsx"');
header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;