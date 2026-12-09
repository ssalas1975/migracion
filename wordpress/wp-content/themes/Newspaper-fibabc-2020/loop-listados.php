<?php
/**
 * Created by
 * User: Alejandro Fernández
 * Date: 25/07/19
 * Time: 15:34
 */

    $qb = create_query_from_request();

//    echo '<!-- OBJETO_QB:';
//    var_dump($qb);
//    echo ' -->';

    $showNumbers =      $qb->getShowNumbers();
    $numberOfPosts =    $qb->getNumberOfPosts();
    $resultsToIterate = $qb->getResults();
    $totalPosts =       $qb->getPostsCount();
    $paged =            $qb->getPage();
    $keyword =          $qb->getKeyWord();

    if($totalPosts == 0 || $totalPosts > 1){
        $strVideosEncontrados = '<strong class="negrita-encontrados">'.$totalPosts.'</strong> vídeos encontrados';
    }else{
        if($totalPosts == 1){
            $strVideosEncontrados = '<strong class="negrita-encontrados">'.$totalPosts.'</strong> vídeo encontrado';
        }
    }
    $numPages = ceil($totalPosts/$numberOfPosts);

//    echo '<!-- ';
//    echo 'totalPosts' . $totalPosts;
//    echo 'numberOfPosts' . $numberOfPosts;
//    echo 'ceil(totalPosts/numberOfPosts) es:' . $numPages;
//    echo '-->';

    $urlParams = $_SERVER['QUERY_STRING'];

    echo '<main class="listado" id="" data-keywords="'.$keyword.'" data-num-entries="'.$totalPosts.'" data-buscador="buscador-fibabc">';
    ?>
    <input id="url-params" type="hidden" value="<?php echo $urlParams; ?>" />
    <div class="listados-cajagris">
        <h1 class="h1-encontrados">
            <?php
                echo $strVideosEncontrados;
            ?>
        </h1>
        <div class="modulo-share">
            <div class="listados-filtro1">

                <?php
                $ranking = parse_query_arg('ranking');
                if(!empty($ranking)){
                    $rankingsNames = array(
                        'mas_vistos' => 'Los vídeos más vistos',
                        'mas_votados' => 'Los vídeos más votados',
                        'mejor_valorados' => 'Los vídeos mejor valorados'
                    );
                ?>
                <div style="display: inline-block;" data-filter-type="ranking" data-filter="<?php echo $ranking; ?>" class="listados-filtro-caja">
                    <div data-filter-type="ranking" data-filter="<?php echo $ranking; ?>" class="listados-filtro-cierre">X</div>
                    <?php echo $rankingsNames[$ranking]; ?>
                </div>
                <?php
                }
                ?>

                <?php
                $strDisplayTodos = 'display: none';
                $strDisplayCortos = 'display: none';
                $strDisplayICortos = 'display: none';
                $strDisplay60seg = 'display: none';

                $selected_tipo = parse_query_arg('tipo');
                if(empty($selected_tipo)){
                    $selected_tipo = 'todos';
                }

                if($selected_tipo === 'cortometrajes'){
                    $strDisplayCortos = 'display: inline-block;';
                }elseif($selected_tipo === 'icortos'){
                    $strDisplayICortos = 'display: inline-block;';
                }elseif($selected_tipo === '60seg'){
                    $strDisplay60seg = 'display: inline-block;';
                }elseif($selected_tipo === 'todos'){
                    $strDisplayTodos = 'display: inline-block;';
                }

                $tiposDisponibles = array(
                    'todos' => $strDisplayTodos,
                    'cortometrajes' => $strDisplayCortos,
                    'icortos' => $strDisplayICortos,
                    '60seg' => $strDisplay60seg
                );

                $tiposNames = array(
                    'todos' => 'TODOS',
                    'cortometrajes' => 'CORTOS',
                    'icortos' => 'I-CORTOS',
                    '60seg' => '-60SEG'
                );

                foreach($tiposDisponibles as $itemTipo=>$strDisplayTipo) {
                ?>
                <div style="<?php echo $strDisplayTipo; ?>" data-filter-type="tipo" data-filter="<?php echo $itemTipo; ?>" class="listados-filtro-caja">
                    <div data-filter-type="tipo" data-filter="<?php echo $itemTipo; ?>" class="listados-filtro-cierre">X</div>
                    <?php echo $tiposNames[$itemTipo]; ?>
                </div>
                <?php
                }
                ?>

                <?php
                $categoria = parse_query_arg('categoria');

                $strDisplayFiccion = 'display: none';
                $strDisplayAnimacion = 'display: none';
                $strDisplayDocumental = 'display: none';
                $strDisplayExperimental = 'display: none';
                $strDisplayHomemade = 'display: none';

                if($categoria === 'ficcion'){
                    $strDisplayFiccion = 'display: inline-block;';
                }elseif($categoria === 'animacion') {
                    $strDisplayAnimacion = 'display: inline-block;';
                }elseif($categoria === 'documental'){
                    $strDisplayDocumental = 'display: inline-block;';
                }elseif($categoria === 'experimental'){
                    $strDisplayExperimental = 'display: inline-block;';
                }elseif($categoria === 'homemade'){
                    $strDisplayHomemade = 'display: inline-block;';
                }

                $catsDisponibles = array(
                    'ficcion' => $strDisplayFiccion,
                    'animacion' => $strDisplayAnimacion,
                    'documental' => $strDisplayDocumental,
                    'experimental' => $strDisplayExperimental,
                    'homemade' => $strDisplayHomemade
                );

                $catsNames = array(
                    'ficcion' => 'Ficción',
                    'animacion' => 'Animación',
                    'documental' => 'Documental',
                    'experimental' => 'Experimental',
                    'homemade' =>  'Homemade'
                );
                foreach($catsDisponibles as $itemCat=>$strDisplayCat) {
                ?>
                <div style="<?php echo $strDisplayCat; ?>" data-filter-type="categoria" data-filter="<?php echo $itemCat; ?>" class="listados-filtro-caja">
                    <div data-filter-type="categoria" data-filter="<?php echo $itemCat; ?>" class="listados-filtro-cierre">X</div>
                    <?php echo $catsNames[$itemCat]; ?>
                </div>
                <?php
                }
                ?>

                <?php
                $generos = parse_query_arg('genero');
                $arrGeneros = explode(',', $generos);

                $strDisplayAccion = 'display: none';
                $strDisplayAnimacion = 'display: none';
                $strDisplayCienciaFiccion = 'display: none';
                $strDisplayComedia = 'display: none';
                $strDisplayDocumental = 'display: none';
                $strDisplayDrama = 'display: none';
                $strDisplayExperimental = 'display: none';
                $strDisplaySocial = 'display: none';
                $strDisplaySuspense = 'display: none';
                $strDisplayTerror = 'display: none';
                $strDisplaySinGenero = 'display: none';


                $strDisplayInfantil = 'display: none';
                $strDisplayFantástico = 'display: none';
                $strDisplayMusical = 'display: none';
                $strDisplayDanza = 'display: none';
                $strDisplayHorror = 'display: none';
                $strDisplayThriller = 'display: none';
                $strDisplayRomantico = 'display: none';
                $strDisplayTragiComedia = 'display: none';
                $strDisplayCriticaSocial = 'display: none';

                if(in_array('accion', $arrGeneros)){
                    $strDisplayAccion = 'display: inline-block;';
                }
                if(in_array('animacion', $arrGeneros)){
                    $strDisplayAnimacion = 'display: inline-block;';
                }
                if(in_array('ciencia-ficcion', $arrGeneros)){
                    $strDisplayCienciaFiccion = 'display: inline-block;';
                }
                if(in_array('comedia', $arrGeneros)){
                    $strDisplayComedia = 'display: inline-block;';
                }
                if(in_array('documental', $arrGeneros)){
                    $strDisplayDocumental = 'display: inline-block;';
                }
                if(in_array('drama', $arrGeneros)){
                    $strDisplayDrama = 'display: inline-block;';
                }

                if(in_array('experimental', $arrGeneros)){
                    $strDisplayExperimental = 'display: inline-block;';
                }
                if(in_array('social', $arrGeneros)){
                    $strDisplaySocial = 'display: inline-block;';
                }
                if(in_array('suspense', $arrGeneros)){
                    $strDisplaySuspense = 'display: inline-block;';
                }
                if(in_array('terror', $arrGeneros)){
                    $strDisplayTerror = 'display: inline-block;';
                }
                if(in_array('sin-generos', $arrGeneros)){
                    $strDisplaySinGenero = 'display: inline-block;';
                }


                if(in_array('infantil', $arrGeneros)){
                    $strDisplayInfantil = 'display: inline-block;';
                }
                if(in_array('fantastico', $arrGeneros)){
                    $strDisplayFantástico = 'display: inline-block;';
                }

                if(in_array('musical', $arrGeneros)){
                    $strDisplayMusical = 'display: inline-block;';
                }
                if(in_array('danza', $arrGeneros)){
                    $strDisplayDanza = 'display: inline-block;';
                }


                if(in_array('horror', $arrGeneros)){
                    $strDisplayHorror = 'display: inline-block;';
                }
                if(in_array('thriller', $arrGeneros)){
                    $strDisplayThriller = 'display: inline-block;';
                }


                if(in_array('romantico', $arrGeneros)){
                    $strDisplayRomantico = 'display: inline-block;';
                }
                if(in_array('tragicomedia', $arrGeneros)){
                    $strDisplayTragiComedia = 'display: inline-block;';
                }


                if(in_array('critica-social', $arrGeneros)){
                    $strDisplayCriticaSocial = 'display: inline-block;';
                }

                $generosDisponibles = array(
                    'accion' => $strDisplayAccion,
                    'animacion' => $strDisplayAnimacion,
                    'ciencia-ficcion' => $strDisplayCienciaFiccion,
                    'comedia' => $strDisplayComedia,
                    'documental' => $strDisplayDocumental,
                    'drama' => $strDisplayDrama,
                    'experimental' => $strDisplayExperimental,
                    'social' => $strDisplaySocial,
                    'suspense' => $strDisplaySuspense,
                    'terror' => $strDisplayTerror,
                    'sin-generos' => $strDisplaySinGenero,

                    'infantil' => $strDisplayInfantil,
                    'fantastico' => $strDisplayFantástico,
                    'musical' => $strDisplayMusical,
                    'danza' => $strDisplayDanza,
                    'horror' => $strDisplayHorror,
                    'thriller' => $strDisplayThriller,
                    'romantico' => $strDisplayRomantico,
                    'tragicomedia' => $strDisplayTragiComedia,
                    'critica-social' => $strDisplayCriticaSocial
                );

                $generosNames = array(
                    'accion' => 'Acción',
                    'animacion' => 'Animación',
                    'ciencia-ficcion' => 'Ciencia-Ficción',
                    'comedia' => 'Comedia',
                    'documental' => 'Documental',
                    'drama' => 'Drama',
                    'experimental' => 'Experimental',
                    'social' => 'Social',
                    'suspense' => 'Suspense',
                    'terror' =>  'Terror',
                    'sin-generos' =>  'Sin Género',


                    'infantil' => 'Infantil',
                    'fantastico' => 'Fantástico',
                    'musical' => 'Musical',
                    'danza' => 'Danza',
                    'horror' => 'Horror',
                    'thriller' => 'Thriller',
                    'romantico'=> 'Romántico',
                    'tragicomedia' => 'Tragicomedia',
                    'critica-social'=> 'Crítica Social'
                );

                foreach($generosDisponibles as $itemGenero=>$strDisplayGenero) {
                ?>
                <div style="<?php echo $strDisplayGenero; ?>" data-filter-type="genero" data-filter="<?php echo $itemGenero; ?>" class="listados-filtro-caja">
                    <div data-filter-type="genero" data-filter="<?php echo $itemGenero; ?>" class="listados-filtro-cierre">X</div>
                    <?php echo $generosNames[$itemGenero]; ?>
                </div>
                <?php
                }
                ?>

                <?php
                $itemPais = parse_query_arg('pais');
                $strDisplayPais = 'display: none;';
                if(!empty($itemPais)){
                    $arrayPaises = array (
                        //'selecciona' => 'Selecciona país',
                        'espana' => 'España',
                        'afganistan' => 'Afganistán',
                        'akrotiri' => 'Akrotiri',
                        'albania' => 'Albania',
                        'alemania' => 'Alemania',
                        'andorra' => 'Andorra',
                        'angola' => 'Angola',
                        'anguila' => 'Anguila',
                        'antartida' => 'Antártida',
                        'antigua-y-barbuda' => 'Antigua y Barbuda',
                        'antillas-neerlandesas' => 'Antillas Neerlandesas',
                        'arabia-saudi' => 'Arabia Saudí',
                        'arctic-ocean' => 'Arctic Ocean',
                        'argelia' => 'Argelia',
                        'argentina' => 'Argentina',
                        'armenia' => 'Armenia',
                        'aruba' => 'Aruba',
                        'ashmore-and-cartier-islands' => 'Ashmore and Cartier Islands',
                        'atlantic-ocean' => 'Atlantic Ocean',
                        'australia' => 'Australia',
                        'austria' => 'Austria',
                        'azerbaiyan' => 'Azerbaiyán',
                        'bahamas' => 'Bahamas',
                        'bahrain' => 'Bahráin',
                        'bangladesh' => 'Bangladesh',
                        'barbados' => 'Barbados',
                        'belgica' => 'Bélgica',
                        'belice' => 'Belice',
                        'benin' => 'Benín',
                        'bermudas' => 'Bermudas',
                        'bielorrusia' => 'Bielorrusia',
                        'birmania-myanmar' => 'Birmania; Myanmar',
                        'bolivia' => 'Bolivia',
                        'bosnia-y-hercegovina' => 'Bosnia y Hercegovina',
                        'botsuana' => 'Botsuana',
                        'brasil' => 'Brasil',
                        'brunei' => 'Brunéi',
                        'bulgaria' => 'Bulgaria',
                        'burkina-faso' => 'Burkina Faso',
                        'burundi' => 'Burundi',
                        'butan' => 'Bután',
                        'cabo-verde' => 'Cabo Verde',
                        'camboya' => 'Camboya',
                        'camerun' => 'Camerún',
                        'canada' => 'Canadá',
                        'chad' => 'Chad',
                        'chile' => 'Chile',
                        'china' => 'China',
                        'chipre' => 'Chipre',
                        'clipperton-island' => 'Clipperton Island',
                        'colombia' => 'Colombia',
                        'comoras' => 'Comoras',
                        'congo' => 'Congo',
                        'coral-sea-islands' => 'Coral Sea Islands',
                        'corea-del-norte' => 'Corea del Norte',
                        'corea-del-sur' => 'Corea del Sur',
                        'costa-de-marfil' => 'Costa de Marfil',
                        'costa-rica' => 'Costa Rica',
                        'croacia' => 'Croacia',
                        'cuba' => 'Cuba',
                        'dhekelia' => 'Dhekelia',
                        'dinamarca' => 'Dinamarca',
                        'dominica' => 'Dominica',
                        'ecuador' => 'Ecuador',
                        'egipto' => 'Egipto',
                        'el-salvador' => 'El Salvador',
                        'el-vaticano' => 'El Vaticano',
                        'emiratos-arabes-unidos' => 'Emiratos Árabes Unidos',
                        'eritrea' => 'Eritrea',
                        'eslovaquia' => 'Eslovaquia',
                        'eslovenia' => 'Eslovenia',
                        'estados-unidos' => 'Estados Unidos',
                        'estonia' => 'Estonia',
                        'etiopia' => 'Etiopía',
                        'filipinas' => 'Filipinas',
                        'finlandia' => 'Finlandia',
                        'fiyi' => 'Fiyi',
                        'francia' => 'Francia',
                        'gabon' => 'Gabón',
                        'gambia' => 'Gambia',
                        'gaza-strip' => 'Gaza Strip',
                        'georgia' => 'Georgia',
                        'ghana' => 'Ghana',
                        'gibraltar' => 'Gibraltar',
                        'granada' => 'Granada',
                        'grecia' => 'Grecia',
                        'groenlandia' => 'Groenlandia',
                        'guam' => 'Guam',
                        'guatemala' => 'Guatemala',
                        'guernsey' => 'Guernsey',
                        'guinea' => 'Guinea',
                        'guinea-ecuatorial' => 'Guinea Ecuatorial',
                        'guinea-bissau' => 'Guinea-Bissau',
                        'guyana' => 'Guyana',
                        'haiti' => 'Haití',
                        'honduras' => 'Honduras',
                        'hong-kong' => 'Hong Kong',
                        'hungria' => 'Hungría',
                        'india' => 'India',
                        'indian-ocean' => 'Indian Ocean',
                        'indonesia' => 'Indonesia',
                        'iran' => 'Irán',
                        'iraq' => 'Iraq',
                        'irlanda' => 'Irlanda',
                        'isla-bouvet' => 'Isla Bouvet',
                        'isla-christmas' => 'Isla Christmas',
                        'isla-norfolk' => 'Isla Norfolk',
                        'islandia' => 'Islandia',
                        'islas-caiman' => 'Islas Caimán',
                        'islas-cocos' => 'Islas Cocos',
                        'islas-cook' => 'Islas Cook',
                        'islas-feroe' => 'Islas Feroe',
                        'islas-georgia-del-sur-y-sandwich-del-sur' => 'Islas Georgia del Sur y Sandwich del Sur',
                        'islas-heard-y-mcdonald' => 'Islas Heard y McDonald',
                        'islas-malvinas' => 'Islas Malvinas',
                        'islas-marianas-del-norte' => 'Islas Marianas del Norte',
                        'islas-marshall' => 'Islas Marshall',
                        'islas-pitcairn' => 'Islas Pitcairn',
                        'islas-salomon' => 'Islas Salomón',
                        'islas-turcas-y-caicos' => 'Islas Turcas y Caicos',
                        'islas-virgenes-americanas' => 'Islas Vírgenes Americanas',
                        'islas-virgenes-britanicas' => 'Islas Vírgenes Británicas',
                        'israel' => 'Israel',
                        'italia' => 'Italia',
                        'jamaica' => 'Jamaica',
                        'jan-mayen' => 'Jan Mayen',
                        'japon' => 'Japón',
                        'jersey' => 'Jersey',
                        'jordania' => 'Jordania',
                        'kazajistan' => 'Kazajistán',
                        'kenia' => 'Kenia',
                        'kirguizistan' => 'Kirguizistán',
                        'kiribati' => 'Kiribati',
                        'kuwait' => 'Kuwait',
                        'laos' => 'Laos',
                        'lesoto' => 'Lesoto',
                        'letonia' => 'Letonia',
                        'libano' => 'Líbano',
                        'liberia' => 'Liberia',
                        'libia' => 'Libia',
                        'liechtenstein' => 'Liechtenstein',
                        'lituania' => 'Lituania',
                        'luxemburgo' => 'Luxemburgo',
                        'macao' => 'Macao',
                        'macedonia' => 'Macedonia',
                        'madagascar' => 'Madagascar',
                        'malasia' => 'Malasia',
                        'malaui' => 'Malaui',
                        'maldivas' => 'Maldivas',
                        'mali' => 'Malí',
                        'malta' => 'Malta',
                        'man-isle-of' => 'Man, Isle of',
                        'marruecos' => 'Marruecos',
                        'mauricio' => 'Mauricio',
                        'mauritania' => 'Mauritania',
                        'mayotte' => 'Mayotte',
                        'mexico' => 'México',
                        'micronesia' => 'Micronesia',
                        'moldavia' => 'Moldavia',
                        'monaco' => 'Mónaco',
                        'mongolia' => 'Mongolia',
                        'montenegro' => 'Montenegro',
                        'montserrat' => 'Montserrat',
                        'mozambique' => 'Mozambique',
                        'mundo' => 'Mundo',
                        'namibia' => 'Namibia',
                        'nauru' => 'Nauru',
                        'navassa-island' => 'Navassa Island',
                        'nepal' => 'Nepal',
                        'nicaragua' => 'Nicaragua',
                        'niger' => 'Níger',
                        'nigeria' => 'Nigeria',
                        'niue' => 'Niue',
                        'noruega' => 'Noruega',
                        'nueva-caledonia' => 'Nueva Caledonia',
                        'nueva-zelanda' => 'Nueva Zelanda',
                        'oman' => 'Omán',
                        'pacific-ocean' => 'Pacific Ocean',
                        'paises-bajos' => 'Países Bajos',
                        'pakistan' => 'Pakistán',
                        'palaos' => 'Palaos',
                        'panama' => 'Panamá',
                        'papua-nueva-guinea' => 'Papúa-Nueva Guinea',
                        'paracel-islands' => 'Paracel Islands',
                        'paraguay' => 'Paraguay',
                        'peru' => 'Perú',
                        'polinesia-francesa' => 'Polinesia Francesa',
                        'polonia' => 'Polonia',
                        'portugal' => 'Portugal',
                        'puerto-rico' => 'Puerto Rico',
                        'qatar' => 'Qatar',
                        'reino-unido' => 'Reino Unido',
                        'republica-centroafricana' => 'República Centroafricana',
                        'republica-checa' => 'República Checa',
                        'republica-democratica-del-congo' => 'República Democrática del Congo',
                        'republica-dominicana' => 'República Dominicana',
                        'ruanda' => 'Ruanda',
                        'rumania' => 'Rumania',
                        'rusia' => 'Rusia',
                        'sahara-occidental' => 'Sáhara Occidental',
                        'samoa' => 'Samoa',
                        'samoa-americana' => 'Samoa Americana',
                        'san-cristobal-y-nieves' => 'San Cristóbal y Nieves',
                        'san-marino' => 'San Marino',
                        'san-pedro-y-miquelon' => 'San Pedro y Miquelón',
                        'san-vicente-y-las-granadinas' => 'San Vicente y las Granadinas',
                        'santa-helena' => 'Santa Helena',
                        'santa-lucia' => 'Santa Lucía',
                        'santo-tome-y-principe' => 'Santo Tomé y Príncipe',
                        'senegal' => 'Senegal',
                        'serbia' => 'Serbia',
                        'seychelles' => 'Seychelles',
                        'sierra-leona' => 'Sierra Leona',
                        'singapur' => 'Singapur',
                        'siria' => 'Siria',
                        'somalia' => 'Somalia',
                        'southern-ocean' => 'Southern Ocean',
                        'spratly-islands' => 'Spratly Islands',
                        'sri-lanka' => 'Sri Lanka',
                        'suazilandia' => 'Suazilandia',
                        'sudafrica' => 'Sudáfrica',
                        'sudan' => 'Sudán',
                        'suecia' => 'Suecia',
                        'suiza' => 'Suiza',
                        'surinam' => 'Surinam',
                        'svalbard-y-jan-mayen' => 'Svalbard y Jan Mayen',
                        'tailandia' => 'Tailandia',
                        'taiwan' => 'Taiwán',
                        'tanzania' => 'Tanzania',
                        'tayikistan' => 'Tayikistán',
                        'territorio-britanico-del-oceano-indico' => 'Territorio Británico del Océano Indico',
                        'territorios-australes-franceses' => 'Territorios Australes Franceses',
                        'timor-oriental' => 'Timor Oriental',
                        'togo' => 'Togo',
                        'tokelau' => 'Tokelau',
                        'tonga' => 'Tonga',
                        'trinidad-y-tobago' => 'Trinidad y Tobago',
                        'tunez' => 'Túnez',
                        'turkmenistan' => 'Turkmenistán',
                        'turquia' => 'Turquía',
                        'tuvalu' => 'Tuvalu',
                        'ucrania' => 'Ucrania',
                        'uganda' => 'Uganda',
                        'union-europea' => 'Unión Europea',
                        'uruguay' => 'Uruguay',
                        'uzbekistan' => 'Uzbekistán',
                        'vanuatu' => 'Vanuatu',
                        'venezuela' => 'Venezuela',
                        'vietnam' => 'Vietnam',
                        'wake-island' => 'Wake Island',
                        'wallis-y-futuna' => 'Wallis y Futuna',
                        'west-bank' => 'West Bank',
                        'yemen' => 'Yemen',
                        'yibuti' => 'Yibuti',
                        'zambia' => 'Zambia',
                        'zimbabue' => 'Zimbabue',
                    );
                    $strDisplayPais = 'display: inline-block;';
                }
                ?>
                <div style="<?php echo $strDisplayPais; ?>" data-filter-type="pais" data-filter="<?php echo $itemPais; ?>" class="listados-filtro-caja">
                    <div data-filter-type="pais" data-filter="<?php echo $itemPais; ?>" class="listados-filtro-cierre">X</div>
                    <?php echo $arrayPaises[$itemPais]; ?>
                </div>

                <?php
                $corto_america_latina = parse_query_arg('corto_america_latina');
                $estrenado_en_espana = parse_query_arg('estrenado_en_espana');
                $corto_espanol_ficcion = parse_query_arg('corto_espanol_ficcion');
                $corto_animacion = parse_query_arg('corto_animacion');
//                $editado_con_kinemaster = parse_query_arg('editado_con_kinemaster');

                $strDisplayAmericaLatina = 'display: none';
                $strDisplayEstrenadoEspana = 'display: none';
                $strDisplayCortoEspFiccion = 'display: none';
                $strDisplayCortoAnimacion = 'display: none';
//                $strDisplayEditadoKinemaster = 'display: none';

                if($corto_america_latina == '1'){
                    $strDisplayAmericaLatina = 'display: inline-block';
                }

                if($estrenado_en_espana == '1'){
                    $strDisplayEstrenadoEspana = 'display: inline-block';
                }

                if($corto_espanol_ficcion == '1'){
                    $strDisplayCortoEspFiccion = 'display: inline-block';
                }

                if($corto_animacion == '1'){
                    $strDisplayCortoAnimacion = 'display: inline-block';
                }

//                if($editado_con_kinemaster == '1'){
//                    $strDisplayEditadoKinemaster = 'display: inline-block';
//                }

                $masDisponibles = array(
                    'corto_america_latina' => $strDisplayAmericaLatina,
                    'estrenado_en_espana' => $strDisplayEstrenadoEspana,
                    'corto_espanol_ficcion' => $strDisplayCortoEspFiccion,
                    'corto_animacion' => $strDisplayCortoAnimacion
//                    'editado_con_kinemaster' => $strDisplayEditadoKinemaster

                );

                $masNames = array(
                    'corto_america_latina' => 'De América Latina',
                    'estrenado_en_espana' => 'No estrenado en España',
                    'corto_espanol_ficcion' => 'Es un corto de ficción español',
                    'corto_animacion' => 'Es corto de Animación'
//                    'editado_con_kinemaster' => 'Editado con Kinemaster'
                );

                foreach($masDisponibles as $itemMas=>$strDisplayMas) {
                ?>
                <div style="<?php echo $strDisplayMas; ?>" data-filter-type="mas" data-filter="<?php echo $itemMas; ?>" class="listados-filtro-caja">
                    <div data-filter-type="mas" data-filter="<?php echo $itemMas; ?>" class="listados-filtro-cierre">X</div>
                    <?php echo $masNames[$itemMas]; ?>
                </div>
                <?php
                }
                ?>
            </div>

            <div class="listados-filtro2">
                <?php
                //ABCFIB-135 - Deshabilitar filtro en ordenación de "30 más vistos" si está marcado "TODOS"
                $selected_tipo = parse_query_arg('tipo');
                $disable30MasVistos =  empty($selected_tipo) || $selected_tipo === 'todos' ? true : false;

                $arrayTypes = array(
                    'title'         => 'A - Z',
                    'title_desc'         => 'Z - A',
                    'fecha'        =>  'Fecha',
                    'mas_vistos'    =>  'Más Vistos',
                    'mas_votados'    =>  'Más Votados',
                    'mejor_valorados'    =>  'Mejor Valorados',
                    '30_mas_vistos'    =>  'Ranking 30 más Vistos'
                );
                $sorting = parse_query_arg('orden');
                if(empty($sorting)){
                    $sorting = 'title';
                }
                ?>
                <select class="selector blanco" name="orden">
                    <?php
                    foreach($arrayTypes as $key=>$value) {
                        $selectedString = '';
                        if($key == $sorting){
                            $selectedString = 'selected="selected"';
                        }

                        //ABCFIB-135 - Deshabilitar filtro en ordenación de "30 más vistos" si está marcado "TODOS"
                        if( ($disable30MasVistos) && ($key == '30_mas_vistos') ){
                            $optionDisabled = 'class="option-disabled" disabled="disabled"';
                        }else{
                            $optionDisabled = '';
                        }
                        echo '<option ' . $optionDisabled . ' value="' . $key . '" ' . $selectedString . '>' . $value . '</option>';
                    }
                    ?>
                </select>
                <div class="selector-text">
                    Ordenar por:
                </div>

            </div>
        </div>
    </div>

    <div class="listados-cajaredes">
        <div id="listados-redesw"
             class="listados-redesw"
             data-voc-vtm-info="sticky-whatsapp"
             data-voc-vtm-id="compartirrrss"
             data-action="whatsapp://send?text=Búsqueda compartida - FIBABC - <?php echo get_site_url() . '/listados/?' . urlencode($urlParams); ?>">
        </div>
        <div id="listados-redest"
             data-voc-vtm-info="sticky-twitter"
             data-voc-vtm-id="compartirrrss"
             data-action="https://twitter.com/intent/tweet?text=Búsqueda compartida - FIBABC&url=<?php echo get_site_url() . '/listados/?' . urlencode($urlParams); ?>&via=FIBABC_es"
             class="listados-redest"></div>
        <div id="listados-redesf"
             class="listados-redesf"
             data-voc-vtm-info="sticky-facebook"
             data-voc-vtm-id="compartirrrss"
             data-action="https://www.facebook.com/sharer.php?u=<?php echo get_site_url() . '/listados/?' . urlencode($urlParams); ?>">
        </div>
        <div id="listados-redesm"
             class="listados-redesm"
             data-action="mailto:?subject=Búsqueda compartida - FIBABC&body=<?php echo get_site_url() . '/listados/?' . urlencode($urlParams); ?>"
             data-voc-vtm-info="sticky-mail"
             data-voc-vtm-id="compartirrrss" >
        </div>
    </div>

    <div class="titulo-ranking-fibabc">FIBABC te recomienda...</div>
    <div class="caja-ranking">
        <ul class="td-category ranking-content">
            <li class="titulo-recomienda"><p class="texto-ranking">Los RANKING del FIBABC:</p></li>
            <?php
            $rankingMarcadoCssClassVistos = '';
            $rankingMarcadoCssClassVotados = '';
            $rankingMarcadoCssClassValorados = '';

            $rankingMarcado = parse_query_arg('ranking');
            if(!empty($rankingMarcado)){
                switch($rankingMarcado){
                    case 'mas_vistos':
                        $rankingMarcadoCssClassVistos = 'ranking-marcado';
                        $rankingMarcadoCssClassVotados = '';
                        $rankingMarcadoCssClassValorados = '';

                        break;

                    case 'mas_votados':
                        $rankingMarcadoCssClassVistos = '';
                        $rankingMarcadoCssClassVotados = 'ranking-marcado';
                        $rankingMarcadoCssClassValorados = '';

                        break;

                    case 'mejor_valorados':
                        $rankingMarcadoCssClassVistos = '';
                        $rankingMarcadoCssClassVotados = '';
                        $rankingMarcadoCssClassValorados = 'ranking-marcado';

                        break;
                }
            }
            ?>
            <li id="mas_vistos" class="<?php echo $rankingMarcadoCssClassVistos; ?>">

                <a href="/listados/?tipo=todos&orden=mas_vistos&ranking=mas_vistos" class="boton-enlace1 b-ranking">
                    <div class="corchete-letra">[</div>
                    <div class="texto-corchetes">Los <subr style="text-decoration: underline">vídeos</subr><br><font class="ranking-plus"><plus class="ranking-plusplus">+</plus>VISTOS</font></div>
                    <div class="corchete-letra">]</div>
                </a>
            </li>

            <li id="mas_votados" class="<?php echo $rankingMarcadoCssClassVotados; ?>">
                <a href="/listados/?tipo=todos&orden=mas_votados&ranking=mas_votados" class="boton-enlace1 b-ranking">
                    <div class="corchete-letra">[</div>
                    <div class="texto-corchetes">Los <subr style="text-decoration: underline">vídeos</subr><br><font class="ranking-plus"><plus class="ranking-plusplus">+</plus>VOTADOS</font></div>
                    <div class="corchete-letra">]</div>
                </a>
            </li>

            <li id="mejor_valorados" class="<?php echo $rankingMarcadoCssClassValorados; ?>">
                <a href="/listados/?tipo=todos&orden=mejor_valorados&ranking=mejor_valorados" class="boton-enlace1 b-ranking">
                    <div class="corchete-letra">[</div>
                    <div class="texto-corchetes">Los <subr style="text-decoration: underline">vídeos</subr> mejor<br><font class="ranking-plus">
                            <div class="valorado-estrella"></div>VALORADOS</font></div>
                    <div class="corchete-letra">]</div>
                </a>
            </li>
        </ul>
    </div>
<?php

$index = 1;
foreach ( $resultsToIterate as $postToShow ) {

        $postId = $postToShow['ID'];
        $tituloPost = get_the_title($postId);
        $directorPost = get_post_meta($postId, 'director', true);
        $generoPost = get_post_meta($postId, 'genero', true);
        $linkPost = get_permalink($postId);
        $postType = get_post_type($postId);
        $td_article_date_unix = get_the_time('U', $postId);

        if(isset($postToShow['brightcove_views_ranking_30']) && !empty($postToShow['brightcove_views_ranking_30'])){
            $brightCoveViews = CFS()->get( 'brightcove_views_ranking_30', $postId);
        }else{
            $brightCoveViews = CFS()->get( 'brightcove_views', $postId);
        }

        $postRank = 0;
        if(isset($postToShow['rank_summatory'])){
            $postRank = intval($postToShow['rank_summatory']);
        }

        $postMediaVotes = 0;
        if(isset($postToShow['media_votes'])){
            $postMediaVotes = intval($postToShow['media_votes']);
        }

        //Configuramos el label del post
        switch($postType)
        {
            case 'cortometrajes':
                $postTypeLabel = 'cortos';
                break;
            case '-60seg':
                $postTypeLabel = '60seg.';
                break;
            case 'i-cortos':
                $postTypeLabel = 'i-cortos';
                break;
            default:
                //por default ponemos literal cortos (no debería de darse este caso...pero lo controlamos por si acaso)
                $postTypeLabel = 'cortos';
        }

        if ( get_post_format($postId) == 'video' ) {
            $strVideoIcon = '
                <span class="td-video-play-ico">
                    <img 
                        width="40" height="40" 
                        class="td-retina" 
                        src="'.get_site_url().'/wp-content/themes/Newspaper/images/icons/ico-video-large.png"  
                        alt="video">
                </span>
            ';
        }

        if( ($brightCoveViews == 0) || ($brightCoveViews > 1) ){
            $strViews = ' visualizaciones';
        }else{
            $strViews = ' visualización';
        }
        $infoTextViews = '<strong>' . $brightCoveViews .  '</strong>' . $strViews;

        if( ($postRank == 0) || ($postRank > 1) ){
            $strViewsRank = ' votos';
        }else{
            $strViewsRank = ' voto';
        }
        $infoTextVotes = '<strong>' . $postRank . '</strong>' . $strViewsRank;

        $strStars = printStarsValorados($postMediaVotes);
        $infoTextStars = '<div class="td-review-final-star">';
        $infoTextStars .= $strStars;
        $infoTextStars .= '</div> ';

        //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
        $post_thumb_id = NULL;
        if (has_post_thumbnail($postId)) {
            $tmp_get_post_thumbnail_id = get_post_thumbnail_id($postId);
            if (!empty($tmp_get_post_thumbnail_id)) {
                $post_thumb_id = $tmp_get_post_thumbnail_id;
            }
        }

        //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
        $td_temp_image_url = wp_get_attachment_image_src($post_thumb_id, 'td_218x150');
        if( (isset($td_temp_image_url[0])) && (!empty($td_temp_image_url[0])) ){
            $thumbnailPost = $td_temp_image_url[0];
        }else{
            $thumbnailPost = get_the_post_thumbnail_url($postId, 'thumbnail');
        }

        //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
        $td_temp_image_url_170 = wp_get_attachment_image_src($post_thumb_id, 'td_100x70');
        if( (isset($td_temp_image_url_170[0])) && (!empty($td_temp_image_url_170[0])) ){
            $thumbnailPost_170 = $td_temp_image_url_170[0];
        }else{
            $thumbnailPost_170 = get_the_post_thumbnail_url($postId, 'thumbnail');
        }

        //Igual que el theme establecemos imágenes de "por defecto" (placeholder) para cuando un post no tiene "featured image"
        $defaultThumbnailPost = get_site_url() . '/wp-content/themes/Newspaper/images/no-thumb/td_218x150.png';

        if (has_post_thumbnail($postId)){
            $strThumb = '
            <img 
                 width="218"
                 height="150"
                 class="entry-thumb"
                 src="'.$thumbnailPost.'"
                 srcset="'.$thumbnailPost.' 218w, '.$thumbnailPost_170.' 100w"
                 sizes="(max-width: 218px) 100vw, 218px"
                 alt="" title="'.$tituloPost.'">
             ';
        }else{
            $strThumb = '
            <img 
                 width="218"
                 height="150"
                 class="entry-thumb"
                 src="'.$defaultThumbnailPost.'"
                 alt="" title="'.$tituloPost.'">
             ';
        }

        $strShowNumbers30 = '';
        if($showNumbers){

            //si la página es la primera se pintará del 1 al 10
            //si la página es la segunda hay que empezar en contador en el 11 (y así sucesivamente)
            if($paged > 1 && $index == 1){
                //si no es la página 1 y es el primer post a pintar,calculamos el número y luego ya se incrementa ese número a través del $index++ al final del while
                $index = ($paged - 1) * $numberOfPosts;
                $index++;
            }

            // a partir del 30 la clase css cambia y se pone negro de fondo en lugar de rojo
            if($index <= 30){
                $strShowNumbers30 = '<div class="ranking-pos1">'.$index.'</div>';
            }else{
                $strShowNumbers30 = '<div class="ranking-pos2">'.$index.'</div>';
            }
        }

        echo '
        <div class="td_module_10 td_module_wrap td-animation-stack">
            <div class="td-module-thumb">
                ' .$strShowNumbers30. '
                <a class="td-post-category">' .$postTypeLabel. '</a>
                <a href="' .$linkPost. '" rel="bookmark" class="td-image-wrap" title="' .$tituloPost. '">
                    ' .$strThumb. '
                    ' .$strVideoIcon. '    
                </a>	
            </div>            
            <div class="item-details">
                <h3 class="entry-title td-module-title">
                    <a href="' .$linkPost. '" rel="bookmark" title="' .$tituloPost. '">' .$tituloPost. '</a>
                </h3>
                <div class="td-module-meta-info">
                    <span class="td-post-author-name">
                        <a href="#">' .$directorPost. '</a>
                    </span>  
                    <span class="td-post-date">
                        <time class="entry-date updated td-module-date" datetime="' . date(DATE_W3C, $td_article_date_unix) . '">
                        ' . get_the_time(get_option('date_format'), $postId) . '
                        </time>
                    </span>                                            
                    <div class="stats">
                        <span class="visualizaciones">
                            '.$infoTextViews. '
                        </span> -
                        <span class="votos">
                             '.$infoTextVotes. '
                        </span>
                    </div>
                   '.$infoTextStars.'
                    <a class="entry-category genero">'.$generoPost.'</a>                
                </div>
                <div class="td-excerpt"></div>
            </div>
        </div>
        ';

        $index++;
    }

    if($totalPosts > 0 && $numPages > 1){

        $strPaginasNext = '';
        $strPaginasPrev = '';
        $limitPaginas = 2; // limite de paginas para pintar el item de "..."

        echo '<div class="page-nav td-pb-padding-side">';

        //primera pagina
        if($paged == 1){
            $classCssPrev = 'listados-pagination-disabled';
            $paginateLinkPrev = '';
        }else{
            $printPoints = false;
            $contador = $paged-1;
            for($i=1;$i<$paged;$i++){
                if($contador > $limitPaginas){
                    if($printPoints == false){
                        $strPaginasPrev .= '<a class="listados-pagination listados-pagination-disabled">...</a>';
                        $printPoints = true;
                    }
                }else{
                    $pag = $i;
                    $hrefPaginate = "/listados/page/".$pag."/?" . $urlParams;
                    $strPaginasPrev .= '<a class="listados-pagination " href="'.$hrefPaginate.'">'.$pag.'</a>';
                }
                $contador--;
            }

            $prevPage = ($paged - 1);
            $hrefPaginatePrev = "/listados/page/".$prevPage."/?" . $urlParams;
            $paginateLinkPrev = 'href="' .$hrefPaginatePrev. '"';
        }

        //última página
        if($numPages == $paged){
            $classCssNext = 'listados-pagination-disabled';
            $paginateLinkNext = '';
        }else{
            $printPoints = false;
            $contador = 0;
            for($i=($paged+1);$i<=($numPages);$i++){
                if($contador < $limitPaginas){
                    $hrefPaginate = "/listados/page/".$i."/?" . $urlParams;
                    $strPaginasNext .= '<a class="listados-pagination" href="'.$hrefPaginate.'">'.$i.'</a>';
                }else{
                    if($printPoints == false){
                        $strPaginasNext .= '<a class="listados-pagination listados-pagination-disabled">...</a>';
                        $printPoints = true;
                    }
                }
                $contador++;
            }

            $nextPage = ($paged + 1);
            $hrefPaginateNext = "/listados/page/".$nextPage."/?" . $urlParams;
            $paginateLinkNext = 'href="' .$hrefPaginateNext. '"';
        }

        if ($paged > 1) {
            $hrefPaginateFirst = "/listados/page/1/?" . $urlParams;
            $paginateLinkFirst = 'href="' .$hrefPaginateFirst. '"';
            echo '
            <a '.$paginateLinkFirst.' class="listados-pagination" title="Primera página">
                Primera
            </a>';
        } else {
            echo '
            <a  class="listados-pagination listados-pagination-disabled" title="Primera página">
                Primera
            </a>';
        }

        echo '
        <a class="listados-pagination ' .$classCssPrev. '" '.$paginateLinkPrev.' >
            <i class="td-icon-menu-left"></i>
        </a>';

        echo $strPaginasPrev;

        echo '<span class="current">'.$paged.'</span>';

        echo $strPaginasNext;

        echo '
        <a class="listados-pagination ' .$classCssNext. '" '.$paginateLinkNext.' >
            <i class="td-icon-menu-right"></i>
        </a>';

        if ($paged < $numPages) {
            $hrefPaginateLast = "/listados/page/".$numPages."/?" . $urlParams;
            $paginateLinkLast = 'href="' .$hrefPaginateLast. '"';
            echo '
            <a '.$paginateLinkLast.' class="listados-pagination" title="Última página">
                Última
            </a>';
        } else {
            echo '
            <a class="listados-pagination listados-pagination-disabled" title="Última página">
                Última
            </a>';
        }

        echo '
        <span class="pages">Página ' .$paged. ' de ' .$numPages. '</span>
        <div class="clearfix"></div>
        ';
        echo '</div>';
    }

echo '</main>';




