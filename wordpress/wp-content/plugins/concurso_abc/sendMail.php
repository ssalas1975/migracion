<?php
	include_once 'SelligentVotaciones.php';

	$selligent = new SelligentVotaciones();

	$fh = fopen("php://input", "rt");
	if ($fh) {
		$json = fread($fh, 4096);
		fclose($fh);
	}

	$arrDatos = json_decode($json, true);
	$idConcurso = $arrDatos["idConcurso"];
	$html = "";

	/*$resultadoFecha = @file_get_contents("http://participa.abc.es/API/v1/concurso/json/id/$idConcurso");
	if($resultadoFecha){
		$resultadoFecha =json_decode($resultadoFecha, true); 
		$datos = $resultadoFecha["datosgenerales"];
		$fechaInicio = $datos["start_date"];
		$fechaFin = $datos["end_date"];
		$segundos=strtotime($fechaFin) - strtotime($fechaInicio);
		$semanasTotal = ceil($segundos/60/60/24/7);
		if($semanasTotal < 0){
			$semanasTotal = 0;	
		}

		$segundos=strtotime(date("Y-m-d H:i:s")) - strtotime($fechaInicio);
		$semanasHastaAhora = ceil($segundos/60/60/24/7);
		if($semanasHastaAhora < 0){
			$semanasHastaAhora = 0;	
		}

		if ($semanasHastaAhora > $semanasTotal) {
			$semanasHastaAhora = $semanasTotal;
		}
		
		$html .= "<div id='contador-semanas'>Semana <span id='semana-actual'>$semanasHastaAhora</span><span class='separador'>/</span><span id='total-semanas'>$semanasTotal</span></div>";
	}

	$resultados = @file_get_contents("http://participa.abc.es/API/v1/concurso/json/$idConcurso/id_category/candidates/ranking");
	if($resultados){
		$resultados = json_decode($resultados, true);
		if(($resultados)&&(isset($resultados[0]['options']))){
			$html .= '<table id="listado-coches-votos"><thead><tr><th></th><th>Modelo coche</th><th>Votos</th></tr></thead>';
			$html .= '<tbody>';
			$resultados = $resultados[0]['options'];
			$i = 0 ;
			$resAux = array();
			foreach ($resultados as $resultado){
				if(!isset($resultado['rank'])){
					$resultado['rank'] = 0;
				}
				$resAux[$resultado['name']] = $resultado['rank'];
			}
			arsort($resAux);
			foreach ($resAux as $nombre => $votos){
				$i++;
				$html .= '<tr><td>'.$i.'</td><td>'.$nombre.'</td><td>'.$votos.'</td></tr>';
			}
			$html .= '</tbody></table>';
		}
	}*/
	
	list($ok, $message) = $selligent->sendMailGigya($arrDatos["uid"], $html);
?>