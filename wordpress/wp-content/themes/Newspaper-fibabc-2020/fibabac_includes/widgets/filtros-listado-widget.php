<?php
/**
 * Created by PhpStorm.
 * User: angel
 * Date: 27/06/18
 * Time: 15:56
 */

class Filtros_Busqueda_Widget extends WP_Widget {
    public function __construct()
    {
        parent::__construct(
            'filtros_busqueda_widget',
            'Filtros de búsqueda',
            array('description' => 'Formulario para filtrar en los listados de cortos')
        );
    }

    public function widget($args, $instance)
    {
      ChromePhp::info($_GET);
?>
<div class="filtros">
    <?php
        $orden = parse_query_arg('orden');
        if(empty($orden)) {
            $orden = 'title';
        }
    ?>
    <input type="hidden" name="orden" value="<?php echo $orden; ?>" />
    <div style="height: 64px;">
        <a id="a-cierre-filtros"><div class="cierre-filtros"></div></a>
        <?php
            $texto = parse_query_arg('texto');
            if(empty($texto)) {
                $texto = '';
            }
        ?>
        <input type="text"  id="cajaTexto" name="texto" value="<?php echo $texto; ?>" placeholder="Buscar por título o director ..." class="campo-busqueda">
        <a class="cursorPointer"><div class="boton-busqueda"></div></a>
    </div>


        <?php
            $imgUrlFiltros = getImageByAttachmentId(2344); //filtro.svg
        ?>

    <a class="cursorPointer filterResults">
        <div class="texto-filtros">
            <img src="<?php echo $imgUrlFiltros; ?>">Filtrar
        </div>
    </a>

    <a class="cursorPointer filterResultsDesktop">
        <div class="texto-filtros">
            <img src="<?php echo $imgUrlFiltros; ?>">Filtrar
        </div>
    </a>


    <div id="container-filtros-buscador">


    <div class="padding-top40">
        <div class="titulo-registrado">
            <span class="red">●</span> TIPO DE CORTO
        </div>
    </div>
    <div class="espacio-top1 filtro-tipo">
        <?php
            $selected_tipo = parse_query_arg('tipo');
        ?>
        <select name="tipo" style="display: none;">
          <option value="todos" <?php echo empty($selected_tipo) || $selected_tipo === 'todos' ? 'selected' : ''; ?>></option>
          <option value="cortometrajes" <?php echo $selected_tipo === 'cortometrajes' ? 'selected' : ''; ?>></option>
          <option value="icortos" <?php echo $selected_tipo === 'icortos' ? 'selected' : ''; ?>></option>
          <option value="60seg" <?php echo $selected_tipo === '60seg' ? 'selected' : ''; ?>></option>
        </select>
        <a class="enlacePastilla" data-href="cortometrajes"><div class="pastilla-cortometrajes pastilla <?php echo $selected_tipo === 'cortometrajes' ? 'negro' : ''; ?>">CORTOS</div></a>
        <a class="enlacePastilla" data-href="icortos"><div class="pastilla-icortos pastilla <?php echo $selected_tipo === 'icortos' ? 'negro' : ''; ?>">I-CORTOS</div></a>
        <a class="enlacePastilla" data-href="60seg"><div class="pastilla-60seg pastilla <?php echo $selected_tipo === '60seg' ? 'negro' : ''; ?>">-60SEG</div></a>
        <a class="enlacePastilla" data-href="todos"><div class="pastilla-todos pastilla <?php echo empty($selected_tipo) || $selected_tipo === 'todos' ? 'negro' : ''; ?>">VER TODOS</div></a>
    </div>
    <?php
        $categoria = parse_query_arg('categoria');
    ?>
    <div class="padding-top40">
        <div class="titulo-registrado">
            <span class="red">●</span> CATEGORÍA
        </div>
    </div>
    <select class="selector" name="categoria">
        <option value="" <?php echo empty($categoria) || $categoria === 'todos' ? 'selected' : ''; ?>>Selecciona categoría</option>
        <option value="ficcion" <?php echo $categoria === 'ficcion' ? 'selected' : ''; ?>>Ficción</option>
        <option value="animacion" <?php echo $categoria === 'animacion' ? 'selected' : ''; ?>>Animación</option>
        <option value="documental" <?php echo $categoria === 'documental' ? 'selected' : ''; ?>>Documental</option>
        <option value="experimental" <?php echo $categoria === 'experimental' ? 'selected' : ''; ?>>Experimental</option>
        <option value="homemade" <?php echo $categoria === 'homemade' ? 'selected' : ''; ?>>Homemade (sólo -60 segs)</option>
    </select>
    <div class="padding-top40">
        <div class="titulo-registrado">
            <span class="red">●</span> GÉNEROS
        </div>
    </div>

    <div class="generos-grupo">
        <?php
            $generos = parse_query_arg('genero');
            $arrGeneros = explode(',', $generos);
        ?>
        <div class="generos-grupo50">
            <label class="container">Acción
                <input type="checkbox" name="genero[]" value="accion" <?php echo (in_array('accion', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>

            <label class="container">Animación
                <input type="checkbox" name="genero[]" value="animacion" <?php echo (in_array('animacion', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>

            <label class="container">Ciencia-Ficción
                <input type="checkbox" name="genero[]" value="ciencia-ficcion" <?php echo (in_array('ciencia-ficcion', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>

            <label class="container">Comedia
                <input type="checkbox" name="genero[]" value="comedia" <?php echo (in_array('comedia', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>

            <label class="container">Documental
                <input type="checkbox" name="genero[]" value="documental" <?php echo (in_array('documental', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>

            <label class="container">Drama
                <input type="checkbox" name="genero[]" value="drama" <?php echo (in_array('drama', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>


            <label class="container">Danza
                <input type="checkbox" name="genero[]" value="danza" <?php echo (in_array('danza', $arrGeneros)) ? 'checked' : ''; ?>>
                <span class="checkmark"></span>
            </label>

            <label class="container">Horror
                <input type="checkbox" name="genero[]" value="horror" <?php echo (in_array('horror', $arrGeneros)) ? 'checked' : ''; ?>>
                <span class="checkmark"></span>
            </label>

            <label class="container">Thriller
                <input type="checkbox" name="genero[]" value="thriller" <?php echo (in_array('thriller', $arrGeneros)) ? 'checked' : ''; ?>>
                <span class="checkmark"></span>
            </label>

            <label class="container">Romántico
                <input type="checkbox" name="genero[]" value="romantico" <?php echo (in_array('romantico', $arrGeneros)) ? 'checked' : ''; ?>>
                <span class="checkmark"></span>
            </label>



        </div>
        <div class="generos-grupo50">
             <label class="container">Experimental
                <input type="checkbox" name="genero[]" value="experimental" <?php echo (in_array('experimental', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>

             <label class="container">Social
                <input type="checkbox" name="genero[]" value="social" <?php echo (in_array('social', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>

             <label class="container">Suspense
                <input type="checkbox" name="genero[]" value="suspense" <?php echo (in_array('suspense', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>

            <label class="container">Terror
                <input type="checkbox" name="genero[]" value="terror" <?php echo (in_array('terror', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>

            <label class="container">Sin Género
                <input type="checkbox" name="genero[]" value="sin-generos" <?php echo (in_array('sin-generos', $arrGeneros)) ? 'checked' : ''; ?>>
                    <span class="checkmark"></span>
            </label>


            <label class="container">Infantil
                <input type="checkbox" name="genero[]" value="infantil" <?php echo (in_array('infantil', $arrGeneros)) ? 'checked' : ''; ?>>
                <span class="checkmark"></span>
            </label>

            <label class="container">Fantástico
                <input type="checkbox" name="genero[]" value="fantastico" <?php echo (in_array('fantastico', $arrGeneros)) ? 'checked' : ''; ?>>
                <span class="checkmark"></span>
            </label>

            <label class="container">Musical
                <input type="checkbox" name="genero[]" value="musical" <?php echo (in_array('musical', $arrGeneros)) ? 'checked' : ''; ?>>
                <span class="checkmark"></span>
            </label>

            <label class="container">Tragicomedia
                <input type="checkbox" name="genero[]" value="tragicomedia" <?php echo (in_array('tragicomedia', $arrGeneros)) ? 'checked' : ''; ?>>
                <span class="checkmark"></span>
            </label>

            <label class="container">Crítica Social
                <input type="checkbox" name="genero[]" value="critica-social" <?php echo (in_array('critica-social', $arrGeneros)) ? 'checked' : ''; ?>>
                <span class="checkmark"></span>
            </label>


        </div>
    </div>





        <div class="padding-top40">
            <div class="titulo-registrado">
                <span class="red">●</span> PAÍSES
            </div>
        </div>

        <!-- <div class="ui-widget">
        <select id="combobox" name="pais" >
            <option value="">Selecciona país</option>
            <option value="espana">España</option>
            <option value="afganistan">Afganistán</option>
            <option value="akrotiri">Akrotiri</option>
            <option value="albania">Albania</option>
            <option value="alemania">Alemania</option>
            <option value="andorra">Andorra</option>
            <option value="angola">Angola</option>
            <option value="anguila">Anguila</option>
            <option value="antartida">Antártida</option>
            <option value="antigua-y-barbuda">Antigua y Barbuda</option>
            <option value="antillas-neerlandesas">Antillas Neerlandesas</option>
            <option value="arabia-saudi">Arabia Saudí</option>
            <option value="arctic-ocean">Arctic Ocean</option>
            <option value="argelia">Argelia</option>
            <option value="argentina">Argentina</option>
            <option value="armenia">Armenia</option>
            <option value="aruba">Aruba</option>
            <option value="ashmore-and-cartier-islands">Ashmore and Cartier Islands</option>
            <option value="atlantic-ocean">Atlantic Ocean</option>
            <option value="australia">Australia</option>
            <option value="austria">Austria</option>
            <option value="azerbaiyan">Azerbaiyán</option>
            <option value="bahamas">Bahamas</option>
            <option value="bahrain">Bahráin</option>
            <option value="bangladesh">Bangladesh</option>
            <option value="barbados">Barbados</option>
            <option value="belgica">Bélgica</option>
            <option value="belice">Belice</option>
            <option value="benin">Benín</option>
            <option value="bermudas">Bermudas</option>
            <option value="bielorrusia">Bielorrusia</option>
            <option value="birmania-myanmar">Birmania; Myanmar</option>
            <option value="bolivia">Bolivia</option>
            <option value="bosnia-y-hercegovina">Bosnia y Hercegovina</option>
            <option value="botsuana">Botsuana</option>
            <option value="brasil">Brasil</option>
            <option value="brunei">Brunéi</option>
            <option value="bulgaria">Bulgaria</option>
            <option value="burkina-faso">Burkina Faso</option>
            <option value="burundi">Burundi</option>
            <option value="butan">Bután</option>
            <option value="cabo-verde">Cabo Verde</option>
            <option value="camboya">Camboya</option>
            <option value="camerun">Camerún</option>
            <option value="canada">Canadá</option>
            <option value="chad">Chad</option>
            <option value="chile">Chile</option>
            <option value="china">China</option>
            <option value="chipre">Chipre</option>
            <option value="clipperton-island">Clipperton Island</option>
            <option value="colombia">Colombia</option>
            <option value="comoras">Comoras</option>
            <option value="congo">Congo</option>
            <option value="coral-sea-islands">Coral Sea Islands</option>
            <option value="corea-del-norte">Corea del Norte</option>
            <option value="corea-del-sur">Corea del Sur</option>
            <option value="costa-de-marfil">Costa de Marfil</option>
            <option value="costa-rica">Costa Rica</option>
            <option value="croacia">Croacia</option>
            <option value="cuba">Cuba</option>
            <option value="dhekelia">Dhekelia</option>
            <option value="dinamarca">Dinamarca</option>
            <option value="dominica">Dominica</option>
            <option value="ecuador">Ecuador</option>
            <option value="egipto">Egipto</option>
            <option value="el-salvador">El Salvador</option>
            <option value="el-vaticano">El Vaticano</option>
            <option value="emiratos-arabes-unidos">Emiratos Árabes Unidos</option>
            <option value="eritrea">Eritrea</option>
            <option value="eslovaquia">Eslovaquia</option>
            <option value="eslovenia">Eslovenia</option>
            <option value="estados-unidos">Estados Unidos</option>
            <option value="estonia">Estonia</option>
            <option value="etiopia">Etiopía</option>
            <option value="filipinas">Filipinas</option>
            <option value="finlandia">Finlandia</option>
            <option value="fiyi">Fiyi</option>
            <option value="francia">Francia</option>
            <option value="gabon">Gabón</option>
            <option value="gambia">Gambia</option>
            <option value="gaza-strip">Gaza Strip</option>
            <option value="georgia">Georgia</option>
            <option value="ghana">Ghana</option>
            <option value="gibraltar">Gibraltar</option>
            <option value="granada">Granada</option>
            <option value="grecia">Grecia</option>
            <option value="groenlandia">Groenlandia</option>
            <option value="guam">Guam</option>
            <option value="guatemala">Guatemala</option>
            <option value="guernsey">Guernsey</option>
            <option value="guinea">Guinea</option>
            <option value="guinea-ecuatorial">Guinea Ecuatorial</option>
            <option value="guinea-bissau">Guinea-Bissau</option>
            <option value="guyana">Guyana</option>
            <option value="haiti">Haití</option>
            <option value="honduras">Honduras</option>
            <option value="hong-kong">Hong Kong</option>
            <option value="hungria">Hungría</option>
            <option value="india">India</option>
            <option value="indian-ocean">Indian Ocean</option>
            <option value="indonesia">Indonesia</option>
            <option value="iran">Irán</option>
            <option value="iraq">Iraq</option>
            <option value="irlanda">Irlanda</option>
            <option value="isla-bouvet">Isla Bouvet</option>
            <option value="isla-christmas">Isla Christmas</option>
            <option value="isla-norfolk">Isla Norfolk</option>
            <option value="islandia">Islandia</option>
            <option value="islas-caiman">Islas Caimán</option>
            <option value="islas-cocos">Islas Cocos</option>
            <option value="islas-cook">Islas Cook</option>
            <option value="islas-feroe">Islas Feroe</option>
            <option value="islas-georgia-del-sur-y-sandwich-del-sur">Islas Georgia del Sur y Sandwich del Sur</option>
            <option value="islas-heard-y-mcdonald">Islas Heard y McDonald</option>
            <option value="islas-malvinas">Islas Malvinas</option>
            <option value="islas-marianas-del-norte">Islas Marianas del Norte</option>
            <option value="islas-marshall">Islas Marshall</option>
            <option value="islas-pitcairn">Islas Pitcairn</option>
            <option value="islas-salomon">Islas Salomón</option>
            <option value="islas-turcas-y-caicos">Islas Turcas y Caicos</option>
            <option value="islas-virgenes-americanas">Islas Vírgenes Americanas</option>
            <option value="islas-virgenes-britanicas">Islas Vírgenes Británicas</option>
            <option value="israel">Israel</option>
            <option value="italia">Italia</option>
            <option value="jamaica">Jamaica</option>
            <option value="jan-mayen">Jan Mayen</option>
            <option value="japon">Japón</option>
            <option value="jersey">Jersey</option>
            <option value="jordania">Jordania</option>
            <option value="kazajistan">Kazajistán</option>
            <option value="kenia">Kenia</option>
            <option value="kirguizistan">Kirguizistán</option>
            <option value="kiribati">Kiribati</option>
            <option value="kuwait">Kuwait</option>
            <option value="laos">Laos</option>
            <option value="lesoto">Lesoto</option>
            <option value="letonia">Letonia</option>
            <option value="libano">Líbano</option>
            <option value="liberia">Liberia</option>
            <option value="libia">Libia</option>
            <option value="liechtenstein">Liechtenstein</option>
            <option value="lituania">Lituania</option>
            <option value="luxemburgo">Luxemburgo</option>
            <option value="macao">Macao</option>
            <option value="macedonia">Macedonia</option>
            <option value="madagascar">Madagascar</option>
            <option value="malasia">Malasia</option>
            <option value="malaui">Malaui</option>
            <option value="maldivas">Maldivas</option>
            <option value="mali">Malí</option>
            <option value="malta">Malta</option>
            <option value="man-isle-of">Man, Isle of</option>
            <option value="marruecos">Marruecos</option>
            <option value="mauricio">Mauricio</option>
            <option value="mauritania">Mauritania</option>
            <option value="mayotte">Mayotte</option>
            <option value="mexico">México</option>
            <option value="micronesia">Micronesia</option>
            <option value="moldavia">Moldavia</option>
            <option value="monaco">Mónaco</option>
            <option value="mongolia">Mongolia</option>
            <option value="montenegro">Montenegro</option>
            <option value="montserrat">Montserrat</option>
            <option value="mozambique">Mozambique</option>
            <option value="mundo">Mundo</option>
            <option value="namibia">Namibia</option>
            <option value="nauru">Nauru</option>
            <option value="navassa-island">Navassa Island</option>
            <option value="nepal">Nepal</option>
            <option value="nicaragua">Nicaragua</option>
            <option value="niger">Níger</option>
            <option value="nigeria">Nigeria</option>
            <option value="niue">Niue</option>
            <option value="noruega">Noruega</option>
            <option value="nueva-caledonia">Nueva Caledonia</option>
            <option value="nueva-zelanda">Nueva Zelanda</option>
            <option value="oman">Omán</option>
            <option value="pacific-ocean">Pacific Ocean</option>
            <option value="paises-bajos">Países Bajos</option>
            <option value="pakistan">Pakistán</option>
            <option value="palaos">Palaos</option>
            <option value="panama">Panamá</option>
            <option value="papua-nueva-guinea">Papúa-Nueva Guinea</option>
            <option value="paracel-islands">Paracel Islands</option>
            <option value="paraguay">Paraguay</option>
            <option value="peru">Perú</option>
            <option value="polinesia-francesa">Polinesia Francesa</option>
            <option value="polonia">Polonia</option>
            <option value="portugal">Portugal</option>
            <option value="puerto-rico">Puerto Rico</option>
            <option value="qatar">Qatar</option>
            <option value="reino-unido">Reino Unido</option>
            <option value="republica-centroafricana">República Centroafricana</option>
            <option value="republica-checa">República Checa</option>
            <option value="republica-democratica-del-congo">República Democrática del Congo</option>
            <option value="republica-dominicana">República Dominicana</option>
            <option value="ruanda">Ruanda</option>
            <option value="rumania">Rumania</option>
            <option value="rusia">Rusia</option>
            <option value="sahara-occidental">Sáhara Occidental</option>
            <option value="samoa">Samoa</option>
            <option value="samoa-americana">Samoa Americana</option>
            <option value="san-cristobal-y-nieves">San Cristóbal y Nieves</option>
            <option value="san-marino">San Marino</option>
            <option value="san-pedro-y-miquelon">San Pedro y Miquelón</option>
            <option value="san-vicente-y-las-granadinas">San Vicente y las Granadinas</option>
            <option value="santa-helena">Santa Helena</option>
            <option value="santa-lucia">Santa Lucía</option>
            <option value="santo-tome-y-principe">Santo Tomé y Príncipe</option>
            <option value="senegal">Senegal</option>
            <option value="serbia">Serbia</option>
            <option value="seychelles">Seychelles</option>
            <option value="sierra-leona">Sierra Leona</option>
            <option value="singapur">Singapur</option>
            <option value="siria">Siria</option>
            <option value="somalia">Somalia</option>
            <option value="southern-ocean">Southern Ocean</option>
            <option value="spratly-islands">Spratly Islands</option>
            <option value="sri-lanka">Sri Lanka</option>
            <option value="suazilandia">Suazilandia</option>
            <option value="sudafrica">Sudáfrica</option>
            <option value="sudan">Sudán</option>
            <option value="suecia">Suecia</option>
            <option value="suiza">Suiza</option>
            <option value="surinam">Surinam</option>
            <option value="svalbard-y-jan-mayen">Svalbard y Jan Mayen</option>
            <option value="tailandia">Tailandia</option>
            <option value="taiwan">Taiwán</option>
            <option value="tanzania">Tanzania</option>
            <option value="tayikistan">Tayikistán</option>
            <option value="territorio-britanico-del-oceano-indico">Territorio Británico del Océano Indico</option>
            <option value="territorios-australes-franceses">Territorios Australes Franceses</option>
            <option value="timor-oriental">Timor Oriental</option>
            <option value="togo">Togo</option>
            <option value="tokelau">Tokelau</option>
            <option value="tonga">Tonga</option>
            <option value="trinidad-y-tobago">Trinidad y Tobago</option>
            <option value="tunez">Túnez</option>
            <option value="turkmenistan">Turkmenistán</option>
            <option value="turquia">Turquía</option>
            <option value="tuvalu">Tuvalu</option>
            <option value="ucrania">Ucrania</option>
            <option value="uganda">Uganda</option>
            <option value="union-europea">Unión Europea</option>
            <option value="uruguay">Uruguay</option>
            <option value="uzbekistan">Uzbekistán</option>
            <option value="vanuatu">Vanuatu</option>
            <option value="venezuela">Venezuela</option>
            <option value="vietnam">Vietnam</option>
            <option value="wake-island">Wake Island</option>
            <option value="wallis-y-futuna">Wallis y Futuna</option>
            <option value="west-bank">West Bank</option>
            <option value="yemen">Yemen</option>
            <option value="yibuti">Yibuti</option>
            <option value="zambia">Zambia</option>
            <option value="zimbabue">Zimbabue</option>
        </select>
        </div>-->


    <?php
        //NOTA: Este combo se hace el "selected" mediante JS - (/js/filtros-busqueda-widget.js)
    ?>
    <select name="pais" class="selector">
        <option value="selecciona">Selecciona país</option>
        <option value="espana">España</option>
        <option value="afganistan">Afganistán</option>
        <option value="akrotiri">Akrotiri</option>
        <option value="albania">Albania</option>
        <option value="alemania">Alemania</option>
        <option value="andorra">Andorra</option>
        <option value="angola">Angola</option>
        <option value="anguila">Anguila</option>
        <option value="antartida">Antártida</option>
        <option value="antigua-y-barbuda">Antigua y Barbuda</option>
        <option value="antillas-neerlandesas">Antillas Neerlandesas</option>
        <option value="arabia-saudi">Arabia Saudí</option>
        <option value="arctic-ocean">Arctic Ocean</option>
        <option value="argelia">Argelia</option>
        <option value="argentina">Argentina</option>
        <option value="armenia">Armenia</option>
        <option value="aruba">Aruba</option>
        <option value="ashmore-and-cartier-islands">Ashmore and Cartier Islands</option>
        <option value="atlantic-ocean">Atlantic Ocean</option>
        <option value="australia">Australia</option>
        <option value="austria">Austria</option>
        <option value="azerbaiyan">Azerbaiyán</option>
        <option value="bahamas">Bahamas</option>
        <option value="bahrain">Bahráin</option>
        <option value="bangladesh">Bangladesh</option>
        <option value="barbados">Barbados</option>
        <option value="belgica">Bélgica</option>
        <option value="belice">Belice</option>
        <option value="benin">Benín</option>
        <option value="bermudas">Bermudas</option>
        <option value="bielorrusia">Bielorrusia</option>
        <option value="birmania-myanmar">Birmania; Myanmar</option>
        <option value="bolivia">Bolivia</option>
        <option value="bosnia-y-hercegovina">Bosnia y Hercegovina</option>
        <option value="botsuana">Botsuana</option>
        <option value="brasil">Brasil</option>
        <option value="brunei">Brunéi</option>
        <option value="bulgaria">Bulgaria</option>
        <option value="burkina-faso">Burkina Faso</option>
        <option value="burundi">Burundi</option>
        <option value="butan">Bután</option>
        <option value="cabo-verde">Cabo Verde</option>
        <option value="camboya">Camboya</option>
        <option value="camerun">Camerún</option>
        <option value="canada">Canadá</option>
        <option value="chad">Chad</option>
        <option value="chile">Chile</option>
        <option value="china">China</option>
        <option value="chipre">Chipre</option>
        <option value="clipperton-island">Clipperton Island</option>
        <option value="colombia">Colombia</option>
        <option value="comoras">Comoras</option>
        <option value="congo">Congo</option>
        <option value="coral-sea-islands">Coral Sea Islands</option>
        <option value="corea-del-norte">Corea del Norte</option>
        <option value="corea-del-sur">Corea del Sur</option>
        <option value="costa-de-marfil">Costa de Marfil</option>
        <option value="costa-rica">Costa Rica</option>
        <option value="croacia">Croacia</option>
        <option value="cuba">Cuba</option>
        <option value="dhekelia">Dhekelia</option>
        <option value="dinamarca">Dinamarca</option>
        <option value="dominica">Dominica</option>
        <option value="ecuador">Ecuador</option>
        <option value="egipto">Egipto</option>
        <option value="el-salvador">El Salvador</option>
        <option value="el-vaticano">El Vaticano</option>
        <option value="emiratos-arabes-unidos">Emiratos Árabes Unidos</option>
        <option value="eritrea">Eritrea</option>
        <option value="eslovaquia">Eslovaquia</option>
        <option value="eslovenia">Eslovenia</option>
        <option value="estados-unidos">Estados Unidos</option>
        <option value="estonia">Estonia</option>
        <option value="etiopia">Etiopía</option>
        <option value="filipinas">Filipinas</option>
        <option value="finlandia">Finlandia</option>
        <option value="fiyi">Fiyi</option>
        <option value="francia">Francia</option>
        <option value="gabon">Gabón</option>
        <option value="gambia">Gambia</option>
        <option value="gaza-strip">Gaza Strip</option>
        <option value="georgia">Georgia</option>
        <option value="ghana">Ghana</option>
        <option value="gibraltar">Gibraltar</option>
        <option value="granada">Granada</option>
        <option value="grecia">Grecia</option>
        <option value="groenlandia">Groenlandia</option>
        <option value="guam">Guam</option>
        <option value="guatemala">Guatemala</option>
        <option value="guernsey">Guernsey</option>
        <option value="guinea">Guinea</option>
        <option value="guinea-ecuatorial">Guinea Ecuatorial</option>
        <option value="guinea-bissau">Guinea-Bissau</option>
        <option value="guyana">Guyana</option>
        <option value="haiti">Haití</option>
        <option value="honduras">Honduras</option>
        <option value="hong-kong">Hong Kong</option>
        <option value="hungria">Hungría</option>
        <option value="india">India</option>
        <option value="indian-ocean">Indian Ocean</option>
        <option value="indonesia">Indonesia</option>
        <option value="iran">Irán</option>
        <option value="iraq">Iraq</option>
        <option value="irlanda">Irlanda</option>
        <option value="isla-bouvet">Isla Bouvet</option>
        <option value="isla-christmas">Isla Christmas</option>
        <option value="isla-norfolk">Isla Norfolk</option>
        <option value="islandia">Islandia</option>
        <option value="islas-caiman">Islas Caimán</option>
        <option value="islas-cocos">Islas Cocos</option>
        <option value="islas-cook">Islas Cook</option>
        <option value="islas-feroe">Islas Feroe</option>
        <option value="islas-georgia-del-sur-y-sandwich-del-sur">Islas Georgia del Sur y Sandwich del Sur</option>
        <option value="islas-heard-y-mcdonald">Islas Heard y McDonald</option>
        <option value="islas-malvinas">Islas Malvinas</option>
        <option value="islas-marianas-del-norte">Islas Marianas del Norte</option>
        <option value="islas-marshall">Islas Marshall</option>
        <option value="islas-pitcairn">Islas Pitcairn</option>
        <option value="islas-salomon">Islas Salomón</option>
        <option value="islas-turcas-y-caicos">Islas Turcas y Caicos</option>
        <option value="islas-virgenes-americanas">Islas Vírgenes Americanas</option>
        <option value="islas-virgenes-britanicas">Islas Vírgenes Británicas</option>
        <option value="israel">Israel</option>
        <option value="italia">Italia</option>
        <option value="jamaica">Jamaica</option>
        <option value="jan-mayen">Jan Mayen</option>
        <option value="japon">Japón</option>
        <option value="jersey">Jersey</option>
        <option value="jordania">Jordania</option>
        <option value="kazajistan">Kazajistán</option>
        <option value="kenia">Kenia</option>
        <option value="kirguizistan">Kirguizistán</option>
        <option value="kiribati">Kiribati</option>
        <option value="kuwait">Kuwait</option>
        <option value="laos">Laos</option>
        <option value="lesoto">Lesoto</option>
        <option value="letonia">Letonia</option>
        <option value="libano">Líbano</option>
        <option value="liberia">Liberia</option>
        <option value="libia">Libia</option>
        <option value="liechtenstein">Liechtenstein</option>
        <option value="lituania">Lituania</option>
        <option value="luxemburgo">Luxemburgo</option>
        <option value="macao">Macao</option>
        <option value="macedonia">Macedonia</option>
        <option value="madagascar">Madagascar</option>
        <option value="malasia">Malasia</option>
        <option value="malaui">Malaui</option>
        <option value="maldivas">Maldivas</option>
        <option value="mali">Malí</option>
        <option value="malta">Malta</option>
        <option value="man-isle-of">Man, Isle of</option>
        <option value="marruecos">Marruecos</option>
        <option value="mauricio">Mauricio</option>
        <option value="mauritania">Mauritania</option>
        <option value="mayotte">Mayotte</option>
        <option value="mexico">México</option>
        <option value="micronesia">Micronesia</option>
        <option value="moldavia">Moldavia</option>
        <option value="monaco">Mónaco</option>
        <option value="mongolia">Mongolia</option>
        <option value="montenegro">Montenegro</option>
        <option value="montserrat">Montserrat</option>
        <option value="mozambique">Mozambique</option>
        <option value="mundo">Mundo</option>
        <option value="namibia">Namibia</option>
        <option value="nauru">Nauru</option>
        <option value="navassa-island">Navassa Island</option>
        <option value="nepal">Nepal</option>
        <option value="nicaragua">Nicaragua</option>
        <option value="niger">Níger</option>
        <option value="nigeria">Nigeria</option>
        <option value="niue">Niue</option>
        <option value="noruega">Noruega</option>
        <option value="nueva-caledonia">Nueva Caledonia</option>
        <option value="nueva-zelanda">Nueva Zelanda</option>
        <option value="oman">Omán</option>
        <option value="pacific-ocean">Pacific Ocean</option>
        <option value="paises-bajos">Países Bajos</option>
        <option value="pakistan">Pakistán</option>
        <option value="palaos">Palaos</option>
        <option value="panama">Panamá</option>
        <option value="papua-nueva-guinea">Papúa-Nueva Guinea</option>
        <option value="paracel-islands">Paracel Islands</option>
        <option value="paraguay">Paraguay</option>
        <option value="peru">Perú</option>
        <option value="polinesia-francesa">Polinesia Francesa</option>
        <option value="polonia">Polonia</option>
        <option value="portugal">Portugal</option>
        <option value="puerto-rico">Puerto Rico</option>
        <option value="qatar">Qatar</option>
        <option value="reino-unido">Reino Unido</option>
        <option value="republica-centroafricana">República Centroafricana</option>
        <option value="republica-checa">República Checa</option>
        <option value="republica-democratica-del-congo">República Democrática del Congo</option>
        <option value="republica-dominicana">República Dominicana</option>
        <option value="ruanda">Ruanda</option>
        <option value="rumania">Rumania</option>
        <option value="rusia">Rusia</option>
        <option value="sahara-occidental">Sáhara Occidental</option>
        <option value="samoa">Samoa</option>
        <option value="samoa-americana">Samoa Americana</option>
        <option value="san-cristobal-y-nieves">San Cristóbal y Nieves</option>
        <option value="san-marino">San Marino</option>
        <option value="san-pedro-y-miquelon">San Pedro y Miquelón</option>
        <option value="san-vicente-y-las-granadinas">San Vicente y las Granadinas</option>
        <option value="santa-helena">Santa Helena</option>
        <option value="santa-lucia">Santa Lucía</option>
        <option value="santo-tome-y-principe">Santo Tomé y Príncipe</option>
        <option value="senegal">Senegal</option>
        <option value="serbia">Serbia</option>
        <option value="seychelles">Seychelles</option>
        <option value="sierra-leona">Sierra Leona</option>
        <option value="singapur">Singapur</option>
        <option value="siria">Siria</option>
        <option value="somalia">Somalia</option>
        <option value="southern-ocean">Southern Ocean</option>
        <option value="spratly-islands">Spratly Islands</option>
        <option value="sri-lanka">Sri Lanka</option>
        <option value="suazilandia">Suazilandia</option>
        <option value="sudafrica">Sudáfrica</option>
        <option value="sudan">Sudán</option>
        <option value="suecia">Suecia</option>
        <option value="suiza">Suiza</option>
        <option value="surinam">Surinam</option>
        <option value="svalbard-y-jan-mayen">Svalbard y Jan Mayen</option>
        <option value="tailandia">Tailandia</option>
        <option value="taiwan">Taiwán</option>
        <option value="tanzania">Tanzania</option>
        <option value="tayikistan">Tayikistán</option>
        <option value="territorio-britanico-del-oceano-indico">Territorio Británico del Océano Indico</option>
        <option value="territorios-australes-franceses">Territorios Australes Franceses</option>
        <option value="timor-oriental">Timor Oriental</option>
        <option value="togo">Togo</option>
        <option value="tokelau">Tokelau</option>
        <option value="tonga">Tonga</option>
        <option value="trinidad-y-tobago">Trinidad y Tobago</option>
        <option value="tunez">Túnez</option>
        <option value="turkmenistan">Turkmenistán</option>
        <option value="turquia">Turquía</option>
        <option value="tuvalu">Tuvalu</option>
        <option value="ucrania">Ucrania</option>
        <option value="uganda">Uganda</option>
        <option value="union-europea">Unión Europea</option>
        <option value="uruguay">Uruguay</option>
        <option value="uzbekistan">Uzbekistán</option>
        <option value="vanuatu">Vanuatu</option>
        <option value="venezuela">Venezuela</option>
        <option value="vietnam">Vietnam</option>
        <option value="wake-island">Wake Island</option>
        <option value="wallis-y-futuna">Wallis y Futuna</option>
        <option value="west-bank">West Bank</option>
        <option value="yemen">Yemen</option>
        <option value="yibuti">Yibuti</option>
        <option value="zambia">Zambia</option>
        <option value="zimbabue">Zimbabue</option>
    </select>
    <div class="padding-top40">
        <div class="titulo-registrado">
            <span class="red">●</span> MÁS
        </div>
    </div>
    <div class="mas-grupo" >
        <?php
            $corto_america_latina = parse_query_arg('corto_america_latina');
            $estrenado_en_espana = parse_query_arg('estrenado_en_espana');
            $corto_espanol_ficcion = parse_query_arg('corto_espanol_ficcion');
            $corto_animacion = parse_query_arg('corto_animacion');
//            $editado_con_kinemaster = parse_query_arg('editado_con_kinemaster');
        ?>
        <div class="mas-grupo100">
            <label class="container">De América Latina
                <input class="filtros_mas" type="checkbox" name="corto_america_latina" value="1" <?php echo ($corto_america_latina == '1') ? 'checked' : ''; ?> >
                    <span class="checkmark"></span>
            </label>
            <label class="container">No estrenado en España
                <input class="filtros_mas" type="checkbox" name="estrenado_en_espana" value="1" <?php echo ($estrenado_en_espana == '1') ? 'checked' : ''; ?> >
                    <span class="checkmark"></span>
            </label>
            <label class="container">Es un corto de ficción español
                <input class="filtros_mas" type="checkbox" name="corto_espanol_ficcion" value="1" <?php echo ($corto_espanol_ficcion == '1') ? 'checked' : ''; ?> >
                <span class="checkmark"></span>
            </label>
            <label class="container">Es corto de Animación
                <input class="filtros_mas" type="checkbox" name="corto_animacion" value="1" <?php echo ($corto_animacion == '1') ? 'checked' : ''; ?> >
                <span class="checkmark"></span>
            </label>

            <?php
            /* <label class="container">Editado con KINEMASTER
                <input class="filtros_mas" type="checkbox" name="editado_con_kinemaster" value="1" <?php echo ($editado_con_kinemaster == '1') ? 'checked' : ''; ?> >
                <span class="checkmark"></span>
            </label>*/
            ?>



        </div>
    </div>

    <?php
    $imgUrlBasura = getImageByAttachmentId(1176); //basura.png
    ?>
    <div class="clear-filters">
        <img src="<?php echo $imgUrlBasura; ?>" class="basura-icon">
        <a id="clear-filters-link">
            <span class="clear-filters2">Quitar todos los filtros</span>
        </a>
    </div>

    <?php
    /*if(empty($_SERVER['QUERY_STRING'])){
        echo '</div> <!-- ./container-filtros-buscador -->';
    }*/
    ?>

    <button id="boton-envio" class="boton-envio boton-busqueda" type="button">
        BUSCAR
    </button>

    </div> <!-- ./container-filtros-buscador -->

</div>
<?php
    }
}

