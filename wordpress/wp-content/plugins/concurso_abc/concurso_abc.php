<?php
/*
Plugin Name: concurso_abc
Description: Plugin para añadir concursos en ABC
Author: Chevi
Version: 1.0.0
*/

add_action('init', 'register_script');
function register_script() {
    wp_register_script('concurso_abc_js', plugins_url('/js/concurso_abc.js', __FILE__));
    /*wp_register_script('concurso_abc_js2', 'https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.js',array('jquery'),'',true);
    wp_register_script('concurso_abc_js3', '//nets.vocento.com/social-login/v2/abc/dependencias/rediseno/vocento.gigya.combined_dependencias.js?v=201603031627',array('jquery'),'',true);
    wp_register_script('concurso_abc_js4', '//nets.vocento.com/social-login/v2/abc/config/vocento.gigya.combined_loader.js?v=201603031627',array('jquery'),'',true);
    wp_register_script('concurso_abc_js_gigya', plugins_url('/js/config_gigya.js', __FILE__),'','',true);*/
    wp_register_style('concurso_abc_css', plugins_url('/css/concurso_abc.css', __FILE__),'','',true);
}

add_action('wp_enqueue_scripts', 'enqueue_style');
function enqueue_style(){
    wp_enqueue_script('concurso_abc_js');
    /*wp_enqueue_script('concurso_abc_js2');
    wp_enqueue_script('concurso_abc_js3');
    wp_enqueue_script('concurso_abc_js4');
    wp_enqueue_script('concurso_abc_js_gigya');*/
    wp_enqueue_style('concurso_abc_css');
}

add_shortcode('concurso_abc', 'concursoABC');
add_shortcode('resultados_concurso_abc', 'resultadosConcursoABC');
add_shortcode('resultados_concurso', 'resultadosConcurso');
function concursoABC($attr) {
    $idConcurso = (isset($attr["id_concurso"]) && !empty($attr["id_concurso"])) ? $attr["id_concurso"] : "0";
    $idPosicion = (isset($attr["id_posicion"]) && !empty($attr["id_posicion"])) ? $attr["id_posicion"] : "0";
    $numElement = (isset($attr["num_element"]) && !empty($attr["num_element"])) ? $attr["num_element"] : "10";
    echo '<input type="hidden" name="idConcurso" id="idConcurso" value="'.$idConcurso.'">';
    echo '<input type="hidden" name="idPosicion" id="idPosicion" value="'.$idPosicion.'">';
}

add_shortcode('concurso_abc_2020', 'concursoABC2020');
function concursoABC2020($attr) {
    $idConcurso = (isset($attr["id_concurso"]) && !empty($attr["id_concurso"])) ? $attr["id_concurso"] : "0";
    $idPosicion = (isset($attr["id_posicion"]) && !empty($attr["id_posicion"])) ? $attr["id_posicion"] : "0";
    $numElement = (isset($attr["num_element"]) && !empty($attr["num_element"])) ? $attr["num_element"] : "10";
    $wpIp = mejorcoche_getUserIpAddr();
    echo '<input type="hidden" name="idConcurso" id="idConcurso" value="'.$idConcurso.'">';
    // echo '<input type="hidden" name="idPosicion" id="idPosicion" value="'.$idPosicion.'">';
    echo '<input type="hidden" name="wpIP" id="wpIP" value="'.$wpIp.'">';
}


function resultadosConcurso($attr){}

function resultadosConcursoABC($attr){
    $idConcurso = (isset($attr["id_concurso"]) && !empty($attr["id_concurso"])) ? $attr["id_concurso"] : "0";
    $entorno = (isset($attr["entorno"]) && !empty($attr["entorno"])) ? $attr["entorno"] : "pro";

    $urlAPIconcursos_des = "http://des.promociones.abc.es/API/";
    $urlAPIconcursos_pre = "http://pre.participa.abc.es/API/";
    $urlAPIconcursos_pro = "https://participa.abc.es/API/";
    $urlAPIconcursos = $urlAPIconcursos_pro;
    if ('des' === $entorno) {
        $urlAPIconcursos = $urlAPIconcursos_des;
    } elseif ('pre' === $entorno) {
        $urlAPIconcursos = $urlAPIconcursos_pre;
    }

    $resultadoFecha = @file_get_contents($urlAPIconcursos."v1/concurso/json/id/".$idConcurso);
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
    }

    $urlEndPoint = $urlAPIconcursos."v1/concurso/json/".$idConcurso."/id_category/candidates/ranking";



    echo '<!-- debug urlEndPoint';
    var_dump($urlEndPoint);
    echo ' -->';


    $resultados = \json_decode(@\file_get_contents($urlEndPoint), true);

    if($resultados){

        if ($resultados && isset($resultados[0]['options'])) {

            echo '<div id="custom_post_widget-4" class="main-widget widget widget_custom_post_widget" >';
            echo "<div id='contador-semanas'>Semana <span id='semana-actual'>$semanasHastaAhora</span><span class='separador'>/</span><span id='total-semanas'>$semanasTotal</span></div>";
            echo '<table id="listado-coches-votos-cabecera" style="background: #CE1316;font-family: Ubuntu; font-size: 15px;color:#fff">
					<tbody>
						<tr>
							<td>
								LECTORES ABC
							</td>
						</tr>
					</tbody>
				</table>';
            echo '<table id="listado-coches-votos"><thead><tr><th>Puesto</th><th>Modelo coche</th><th>Votos</th></tr></thead>';
            echo '<tbody>';
            $resultados_options = $resultados[0]['options'];
            $i = 0 ;
            $total = 0;
            $resAux = array();
            foreach ($resultados_options as $resultado){

                if(!isset($resultado['rank'])){
                    $resultado['rank'] = 0;
                }
                $resAux[$resultado['name']]['rank'] = $resultado['rank'];
                $resAux[$resultado['name']]['name'] = $resultado['name'];
                $resAux[$resultado['name']]['id'] = $resultado['id'];
                $total += $resultado['rank'];
            }
            ksort($resAux);
            arsort($resAux);
            foreach ($resAux as $coche){
                $i++;

                echo '<!-- debug rankfila';
                var_dump($coche['name'],$coche['rank'], $total, round($coche['rank']*100/$total, 2));
                echo ' -->';

                $resultado=($total==0) ? 0 : round($coche['rank']*100/$total, 2);
                echo '<tr id="coche-'.$coche['id'].'" class="rank-coche'.(($i % 2 != 0)?'1':'2').'"><td>' . $i . '</td><td>' . $coche['name'] . '</td><td>' . $resultado . ' %</td></tr>';
            }
            echo '</tbody></table>';
            echo '</div>';
        }

        if ($resultados && isset($resultados[0]['options_subscription'])) {

            echo '<div id="custom_post_widget-4" class="main-widget widget widget_custom_post_widget">';
            echo "<div id='contador-semanas'>Semana <span id='semana-actual'>$semanasHastaAhora</span><span class='separador'>/</span><span id='total-semanas'>$semanasTotal</span></div>";
            echo '<table id="listado-coches-votos-suscriptores-cabecera" style="background: #CE1316;font-family: Ubuntu; font-size: 15px;color:#fff">
					<tbody>
						<tr>
							<td>
								Premium ABC
							</td>
						</tr>
					</tbody>
				</table>';
            echo '<table class="listado-coches-votos-suscriptores" id="listado-coches-votos"><thead><tr><th>Puesto</th><th>Modelo coche</th><th>Votos</th></tr></thead>';
            echo '<tbody>';
            $resultados_optionSubs = $resultados[0]['options_subscription'];
            $i = 0 ;
            $total = 0;
            $resAux = array();
            foreach ($resultados_optionSubs as $resultado){
                if(!isset($resultado['rank'])){
                    $resultado['rank'] = 0;
                }
                $resAux[$resultado['name']]['rank'] = $resultado['rank'];
                $resAux[$resultado['name']]['name'] = $resultado['name'];
                $resAux[$resultado['name']]['id'] = $resultado['id'];
                $total += $resultado['rank'];
            }
            ksort($resAux);
            arsort($resAux);
            foreach ($resAux as $coche){
                $i++;

                echo '<!-- debug rankfila-subs';
                var_dump($coche['name'],$coche['rank'], $total, round($coche['rank']*100/$total, 2));
                echo ' -->';
                $resultado=($total==0) ? 0 : round($coche['rank']*100/$total, 2);
                echo '<tr id="coche-'.$coche['id'].'" class="rank-coche'.(($i % 2 != 0)?'1':'2').'"><td>' . $i . '</td><td>' . $coche['name'] . '</td><td>' .$resultado. ' %</td></tr>';
            }
            echo '</tbody></table>';
            echo '</div>';
        }
    }





    /**
     * Media ponderada entre los tipos de usuarios
     */

    function computeWeightedRanking(array $data): array
    {
        $optionsWeight = 0.3;
        $subscriptionWeight = 0.7;

        $category = $data[0];
        $options = $category['options'];
        $subscriptions = $category['options_subscription'];

        $subById = [];
        foreach ($subscriptions as $s) {
            $subById[$s['id']] = $s;
        }

        $results = [];
        foreach ($options as $opt) {
            $sub = $subById[$opt['id']] ?? null;
            $rankOptions = (int) ($opt['rank'] ?? 0);
            $rankSubscription = $sub ? (int) ($sub['rank'] ?? 0) : 0;

            $weighted = $rankOptions * $optionsWeight + $rankSubscription * $subscriptionWeight;

            $results[] = [
                'id' => $opt['id'],
                'name' => $opt['name'],
                'rank_options' => $rankOptions,
                'rank_subscription' => $rankSubscription,
                'weighted' => $weighted,
            ];
        }

        usort($results, function ($a, $b) {
            return $b['weighted'] <=> $a['weighted'];
        });

        $total = array_sum(array_column($results, 'weighted'));

        foreach ($results as $i => &$r) {
            $r['position'] = $i + 1;
            $r['percentage'] = $total > 0 ? ($r['weighted'] / $total) * 100 : 0;
        }
        unset($r);

        return $results;
    }

    function renderRankingTable(array $results, $semanasTotal, $semanasHastaAhora): void
    {

        echo '<div id="custom_post_widget-4" class="main-widget widget widget_custom_post_widget" >';
        echo "<div id='contador-semanas'>Semana <span id='semana-actual'>$semanasHastaAhora</span><span class='separador'>/</span><span id='total-semanas'>$semanasTotal</span></div>";
        echo '<table id="listado-coches-votos-cabecera" style="background: #CE1316;font-family: Ubuntu; font-size: 15px;color:#fff">
					<tbody>
						<tr>
							<td>
								Ranking Global
							</td>
						</tr>
					</tbody>
				</table>';
				echo '<table id="listado-coches-ponderado" border="1" cellspacing="0" cellpadding="8">';
        // echo '<thead><tr><th>Puesto</th><th>Modelo coche</th><th>Votos opciones (30%)</th><th>Votos suscripción (70%)</th><th>Ponderado</th><th>%</th></tr></thead>';
        echo '<thead><tr><th>Puesto</th><th>Modelo coche</th><th>Votos</th></tr></thead>';
        echo '<tbody>';
        foreach ($results as $r) {
            $name = htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8');
            // printf(
            //     '<tr><td>%d</td><td>%s</td><td>%d</td><td>%d</td><td>%.2f</td><td>%.2f%%</td></tr>',
            //     $r['position'],
            //     $name,
            //     $r['rank_options'],
            //     $r['rank_subscription'],
            //     $r['weighted'],
            //     $r['percentage']
            // );
            printf(
              '<tr><td>%d</td><td>%s</td><td>%.2f%%</td></tr>',
              $r['position'],
              $name,
              $r['percentage']
          );
        }
        echo '</tbody></table>';
    }

    // Uso:
    // $data = json_decode($jsonString, true);
    $ranking = computeWeightedRanking($resultados);
    renderRankingTable($ranking, $semanasTotal, $semanasHastaAhora);
}
