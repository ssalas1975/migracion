<?php
/**
 * Template Name: Callcenter Activar Tarjeta
 *
 * @package WordPress
 * @subpackage ABC ORO
 *
 */

get_header();



?>

<link rel='stylesheet' id='jquery-ui-smoothness-css' href='https://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css' type='text/css' media='screen' />


<div id="primary" class="content-area">
    <main id="solicitarTarjeta" class="site-main" role="main">


<?php

if(isset($_POST['post_password'])){
	abcoro_validate_post_pass();
}

if ( post_password_required() ) {?>
	<div class="contactoContainerForm">
	    <?php echo abcoro_get_the_password_form(); ?>
	</div>
<?php
    return;
}
?>
<?php

if(isset($_POST['enviarencuesta']))
{
	$abc = $_POST['pCompraABC'];
	$abc_value = convertir_frecuencias($abc);


	$elmundo = $_POST['pCompraElMundo'];
	$elmundo_value = convertir_frecuencias($elmundo);

	$elpais = $_POST['pCompraElPais'];
	$elpais_value = convertir_frecuencias($elpais);

	$larazon = $_POST['pCompraLaRazon'];
	$larazon_value = convertir_frecuencias($larazon);

	$leootro = $_POST['pCompraOtro'];

	if($leootro!=""){

	$frecuencia= convertir_frecuencias($_POST['FRECUENCIA']);
	}else{
		$frecuencia = '000000000';
	}

	$IndiqueCual = $_POST['pNombreOtro'];

	$pCompraDiarioSevilla ='000000000';
	$pCompraCorreoAndalucia ='000000000';

    $query ="promoABC_idUsuario=".$_POST['promoABC_idUsuario']."&pCompraABC=".strtoupper($abc_value)."&pCompraElPais=".strtoupper($elpais_value)."&pCompraElMundo=".strtoupper($elmundo_value)."&pCompraLaRazon=".strtoupper($larazon_value)."&pCompraDiarioSevilla=".strtoupper($pCompraDiarioSevilla)."&pCompraCorreoAndalucia=".strtoupper($pCompraCorreoAndalucia)."&pCompraOtro=".strtoupper($frecuencia)."&pNombreOtro=".strtoupper($IndiqueCual);
	$url = 'http://abc-oro.renr.es/almacenarEncuestaExterna.jsp';


	$ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$query);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $server_output = curl_exec ($ch);
    curl_close ($ch);

    echo '<h1>'.$server_output.'</h1>';
	if($server_output == "OK"){
		echo "<h1>La encuesta se ha dado de alta corectamente.</h1>";
	}
}

?>


<?php if ( have_posts() ) : ?>
				<header class="contactoContainer">
					<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
				</header>
<?php endif; ?>


<div class="contactoContainerForm">

<form name="" action="#" id="formtarjetaorocallcenter" method="post" class="wpcf7-form" novalidate="novalidate">


<div class="containerSingle">
<span class="wpcf7-form-control-wrap Genero">
<select name="origen" class="wpcf7-form-control wpcf7-select chosen-select" aria-invalid="false">
<option value="">*Selecciona....</option>
<option value="101">Nacional solicitud</option>
<option value="102">Sevilla solicitud</option>
<option value="1">Nacional activación</option>
<option value="3">Sevilla activación</option>
</select>

</span></div>


<p class="destacada">Para activar tu tarjeta ABC ORO necesitamos...</p>
<div class="containerSingle"><span class="wpcf7-form-control-wrap numerotarjeta"><input type="text" name="pNumeroTarjeta" value="" size="40" maxlength="16" minlength="16" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required numero" id="numero" aria-required="true" aria-invalid="false" placeholder="Indica el número de tu tarjeta ABC ORO"></span></div>
<br/>

<p class="destacada">Para que puedas disfrutar de los beneficios del programa ABC ORO necesitamos...</p>
<p><span class="wpcf7-form-control-wrap Nombre">

<input type="text" name="pNombre" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required nombre lettersonly" id="nombre" aria-required="true" aria-invalid="false" placeholder="*Nombre" /></span>

<div class="containerDouble">
<span class="wpcf7-form-control-wrap Apellido1">

<input type="text" name="pApellido1" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required apellido1" id="apellido1" aria-required="true" aria-invalid="false" placeholder="*1º Apellido" />

</span><span class="wpcf7-form-control-wrap Apellido2">

<input type="text" name="pApellido2" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required apellido2" id="apellido2" aria-required="true" aria-invalid="false" placeholder="*2º Apellido" />

</span></div>
<div class="containerDouble">
<span class="wpcf7-form-control-wrap Movil">

<input type="text" name="pTelefonoMovil" value="" size="40" maxlength="9" minlength="9" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required movil" id="movil" aria-required="true" aria-invalid="false" placeholder="*Móvil" />

</span><span class="wpcf7-form-control-wrap CorreoElectronico">

<input type="email" name="pEmail" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-email correoelectronico" id="correoelectronico" aria-invalid="false" placeholder="Correo Electrónico" />

</span></div>
<div class="containerDouble">
<span class="wpcf7-form-control-wrap fechadenacimiento">
<input type="text" name="fechadenacimiento" value="" size="40" class="wpcf7-form-control wpcf7-text fechanacimiento" id="fechadenacimiento" aria-invalid="false" placeholder="Fecha de nacimiento" />
</span><span class="wpcf7-form-control-wrap Genero">

<select name="pGenero" class="wpcf7-form-control wpcf7-select chosen-select" id="genero" aria-invalid="false">
<option value="M">Masculino</option>
<option value="F">Femenino</option>
</select>

</span></div>
<div class="containerCheckForm">
<span class="wpcf7-form-control-wrap DeseoRecibirNoticiasABC">
<span class="wpcf7-form-control wpcf7-checkbox" id="deseoNoticiasAbc">
<span class="wpcf7-list-item first last"><label>

<input type="checkbox" name="pComunicacionComercial" value="1" />

<span class="wpcf7-list-item-label">Quiero recibir comunicaciones comerciales de ABC y su grupo según mi perfil.</span>
</label></span></span></span><br />
<span class="wpcf7-form-control-wrap DeseoRecibirNovedades">
<span class="wpcf7-form-control wpcf7-checkbox" id="deseoNovedades">
<span class="wpcf7-list-item first last">

<input type="checkbox" name="pComunicacionComercialExternos" value="1" />

<span class="wpcf7-list-item-label">Quiero recibir comunicaciones comerciales y novedades, por cualquier medio, de terceras entidades dedicadas a los sectores por parte de ABC según mi perfil.</span></span></span></span> </div>
<div class="containerTextForm">

<p>Los responsables del tratamiento de los datos personales facilitados son &copy; DIARIO ABC, S.L. y Comeresa Prensa S.L.U. quienes los tratarán con la finalidad de prestarte los servicios solicitados en virtud de la relación contractual y remitirte comunicaciones comerciales basadas en tu consentimiento. Tus datos no serán cedidos a terceros, salvo obligación legal. Tienes derecho, entre otros, a acceder, rectificar y suprimir tus datos. Para más información: politica de privacidad

<br><br> Al crear tu cuenta declaras conocer la política de privacidad y aceptas la política de cookies de Vocento y las condiciones de uso del portal.</p>
</div>
<p>

<div class="containerDouble">
<span class="wpcf7-form-control-wrap TipodeVia">

<select name="pVia" class="wpcf7-form-control wpcf7-select tipovia" id="tipovia" aria-invalid="false">
<option value="Vía">Vía</option>
<option value="Autopista">Autopista</option>
<option value="Autovía">Autovía</option>
<option value="Avenida">Avenida</option>
<option value="Bulevar">Bulevar</option>
<option value="Calle">Calle</option>
<option value="Calle peatonal">Calle peatonal</option>
<option value="Callejón">Callejón</option>
<option value="Camino">Camino</option>
<option value="Cañada real">Cañada real</option>
<option value="Carretera">Carretera</option>
<option value="Carretera de circunvalación">Carretera de circunvalación</option>
<option value="Carril">Carril</option>
<option value="Ciclovía">Ciclovía</option>
<option value="Corredera">Corredera</option>
<option value="Costanilla">Costanilla</option>
<option value="Parque">Parque</option>
<option value="Pasadizo elevado">Pasadizo elevado</option>
<option value="Pasaje">Pasaje</option>
<option value="Paseo">Paseo</option>
<option value="Paseo marítimo">Paseo marítimo</option>
<option value="Plaza">Plaza</option>
<option value="Puente">Puente</option>
<option value="Rambla">Rambla</option>
<option value="Senda">Senda</option>
<option value="Travesía">Travesía</option>
<option value="Túnel">Túnel</option>
<option value="Vía de servicio">Vía de servicio</option>
<option value="Vía pecuaria">Vía pecuaria</option>
<option value="Vía rápida">Vía rápida</option>
<option value="Vía verde">Vía verde</option>
<option value="Urbanización">Urbanización</option>
</select>

</span>
<span class="wpcf7-form-control-wrap Nombredelavia">
<input type="text" name="pNombreCalle" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required Nombredelavia" id="Nombredelavia" aria-required="true" aria-invalid="false" placeholder="*Nombre de la via" />
</span>
</div>

<div class="containerMultiple"><span class="wpcf7-form-control-wrap Numero">

<input type="text" name="pNumero" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required Numero" id="Numero" aria-required="true" aria-invalid="false" placeholder="*Número" />

</span><span class="wpcf7-form-control-wrap Bloque">

<input type="text" name="pBloque" value="" size="40" class="wpcf7-form-control wpcf7-text Bloque" id="Bloque" aria-invalid="false" placeholder="Bloque" />

</span><span class="wpcf7-form-control-wrap NPiso">

<input type="text" name="pPiso" value="" size="40" class="wpcf7-form-control wpcf7-text NPiso" id="NPiso" aria-invalid="false" placeholder="Nº Piso" /></span><span class="wpcf7-form-control-wrap Letra">

<input type="text" name="pLetra" value="" size="40" class="wpcf7-form-control wpcf7-text Letra" id="Letra" aria-invalid="false" placeholder="Letra" />

</span><span class="wpcf7-form-control-wrap CodigoP">

<input type="text" name="pCodigoPostal" value="" size="40" maxlength="5" minlength="5" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required CodigoP" id="CodigoP" aria-required="true" aria-invalid="false" placeholder="*Codigo Postal" />

</span></div>
<div class="containerDouble">
	<span class="wpcf7-form-control-wrap Nombredelavia">
		<input type="text" name="pProvincia" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required Provincia" id="Provincia" aria-required="true" aria-invalid="false" placeholder="*Provincia" />
	</span>
	<span class="wpcf7-form-control-wrap TipodeVia">
		<select name="pPoblacion" id="Localidad" class="wpcf7-form-control wpcf7-select" aria-invalid="false">
		<option value="">Selecciona....</option>
		</select>
	</span>
</div>
<div class="containerDouble">
	<span class="wpcf7-form-control-wrap Nombredelavia">
		<input type="number" name="pMiembrosHogar" value="" class="wpcf7-form-control wpcf7-number wpcf7-validates-as-number miembros" id="miembros" min="1" max="25" aria-invalid="false" placeholder="Miembros en el hogar">
	</span>
	<span class="wpcf7-form-control-wrap TipodeVia">
		<select name="pPromocion" id="pPromocion" class="wpcf7-from-control wpcf7-select" aria-invalid="false">
			<option value="">Promoción....</option>
			<option value="sinPromocionActiva">no se aplica ninguna promoción especial</option>
			<option value="packBienvenida">5 días entre semana del ABC a 1 euro</option>
			<option value="packBienvenidaNuevo">5 días entre semana el ABC gratis + 5 días entre semana el ABC a 1 euro</option>
			<option value="packBienvenida3">5 días ABC gratis + 15 días ABC a 1 euro.</option>
			<option value="porOrigen">caso especial para asociar promociones en función del origen.</option>
		</select>
	</span>
</div>



<div class="wpcf7">
<!--input type="submit" value="Enviar Formulario" class="wpcf7-form-control wpcf7-submit enviarformulario" id="enviarformulario" /-->
<p>
	<input type="submit" value="Enviar Formulario" class="wpcf7-form-control wpcf7-submit enviarformulario" name="enviarformulario">
</p>
<input type="hidden" id="url" value="<?php echo home_url(); ?>/wp-admin/admin-ajax.php" />
<input type="hidden" name="step" value="4-4" class="wpcf7-form-control cf7msm-multistep wpcf7-multistep" />
</div>
</form>

</div>

<?php
if (isset($_POST['enviarformulario'])) {

    $fechatotal = $_POST["fechadenacimiento"];
    $seccion = explode("/", $fechatotal);

	if(isset($_POST['pPromocion'])){
		$pPromocion = $_POST['pPromocion'];
	}else{
		$pPromocion = "packBienvenida";
	}

    $url = 'http://abc-oro.renr.es/almacenarAltaExterna.jsp';
    $myvars = 'origen='.$_POST["origen"].'&pNumeroTarjeta='.$_POST["pNumeroTarjeta"].'&pNombre='.$_POST["pNombre"].'&pApellido1='.$_POST["pApellido1"].'&pApellido2='.$_POST["pApellido2"].'&pTelefonoMovil='.$_POST['pTelefonoMovil'].'&pCodigoPostal='.$_POST["pCodigoPostal"].'&pVia='.$_POST["pVia"].'&pNombreCalle='.$_POST["pNombreCalle"].'&pNumero='.$_POST["pNumero"].'&pBloque='.$_POST["pBloque"].'&pPiso='.$_POST["pPiso"].'&pLetra='.$_POST["pLetra"].'&pProvincia='.$_POST["pProvincia"].'&pPoblacion='.$_POST["pPoblacion"].'&pComunicacionComercial='.$_POST['pComunicacionComercial'].'&pComunicacionComercialExternos='.$_POST['pComunicacionComercialExternos'].'&pEmail='.$_POST["pEmail"].'&pGenero='.$_POST["pGenero"].'&pFechaNacimientoAAAA='.$seccion[2].'&pFechaNacimientoMM='.$seccion[1].'&pFechaNacimientoDD='.$seccion[0].'&pMiembrosHogar='.$_POST['pMiembrosHogar'].'&pPromocion='.$pPromocion;
    //echo $myvars;
    $ch = curl_init( $url );
    curl_setopt( $ch, CURLOPT_POST, 1);
    curl_setopt( $ch, CURLOPT_POSTFIELDS, $myvars);
    curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt( $ch, CURLOPT_HEADER, 0);
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1);

    $response = curl_exec( $ch );
    echo '<h1>'.$response.'</h1>';
    //$response = 'OK';
    if (strpos($response, 'OK') !== false) {
        $idusuario = trim($response,"OK||");
?>

<div class="contactoContainerForm">
	<div class="wpcf7" id="wpcf7-f173-o1" lang="es-ES" dir="ltr">
	<div class="screen-reader-response"></div>
		<form name="" action="#" method="post" class="wpcf7-form" novalidate="novalidate">
			<input type="hidden" name="promoABC_idUsuario" value="<?php echo $idusuario ?>" />
			<h2>Hábitos de Lectura</h2>
			<div class="containerMultiple">
				<ul>
					<li>
						<label id="abc">ABC</label>
						<span class="wpcf7-form-control-wrap ABC">
						<select name="pCompraABC" class="wpcf7-form-control wpcf7-select" aria-invalid="false">
							<option value="Frecuencia">Frecuencia</option>
							<option value="Todos los días">Todos los días</option>
							<option value="Lunes">Lunes</option><option value="Martes">Martes</option>
							<option value="Miércoles">Miércoles</option><option value="Jueves">Jueves</option>
							<option value="Viernes">Viernes</option><option value="Sábado">Sábado</option>
							<option value="Domingo">Domingo</option>
							<option value="Sólo cuando me interesa una noticia">Sólo cuando me interesa una noticia</option>
							<option value="Sólo cuando me interesa una promoción">Sólo cuando me interesa una promoción</option>
						</select>
						</span>
					</li>
					<li>
						<label id="elmundo">EL MUNDO</label>
						<span class="wpcf7-form-control-wrap ELMUNDO">
						<select name="pCompraElMundo" class="wpcf7-form-control wpcf7-select" aria-invalid="false">
							<option value="Frecuencia">Frecuencia</option>
							<option value="Todos los días">Todos los días</option>
							<option value="Lunes">Lunes</option><option value="Martes">Martes</option>
							<option value="Miércoles">Miércoles</option>
							<option value="Jueves">Jueves</option>
							<option value="Viernes">Viernes</option>
							<option value="Sábado">Sábado</option>
							<option value="Domingo">Domingo</option>
							<option value="Sólo cuando me interesa una noticia">Sólo cuando me interesa una noticia</option>
							<option value="Sólo cuando me interesa una promoción">Sólo cuando me interesa una promoción</option>
						</select>
						</span>
					</li>
					<li>
						<label id="elpais">EL PAIS</label>
						<span class="wpcf7-form-control-wrap ELPAIS">
						<select name="pCompraElPais" class="wpcf7-form-control wpcf7-select" aria-invalid="false">
							<option value="Frecuencia">Frecuencia</option>
							<option value="Todos los días">Todos los días</option>
							<option value="Lunes">Lunes</option>
							<option value="Martes">Martes</option>
							<option value="Miércoles">Miércoles</option>
							<option value="Jueves">Jueves</option>
							<option value="Viernes">Viernes</option>
							<option value="Sábado">Sábado</option>
							<option value="Domingo">Domingo</option>
							<option value="Sólo cuando me interesa una noticia">Sólo cuando me interesa una noticia</option>
							<option value="Sólo cuando me interesa una promoción">Sólo cuando me interesa una promoción</option>
						</select>
						</span>
					</li>
					<li>
					<label id="larazon">LA RAZÓN</label>
						<span class="wpcf7-form-control-wrap LARAZON">
						<select name="pCompraLaRazon" class="wpcf7-form-control wpcf7-select" aria-invalid="false">
							<option value="Frecuencia">Frecuencia</option>
							<option value="Todos los días">Todos los días</option>
							<option value="Lunes">Lunes</option><option value="Martes">Martes</option>
							<option value="Miércoles">Miércoles</option>
							<option value="Jueves">Jueves</option>
							<option value="Viernes">Viernes</option>
							<option value="Sábado">Sábado</option>
							<option value="Domingo">Domingo</option>
							<option value="Sólo cuando me interesa una noticia">Sólo cuando me interesa una noticia</option>
							<option value="Sólo cuando me interesa una promoción">Sólo cuando me interesa una promoción</option>
						</select>
						</span>
					</li>
					<li>
					<label id="diariosevilla">SEVILLA</label>
						<span class="wpcf7-form-control-wrap SEVILLA">
						<select name="pCompraDiarioSevilla" class="wpcf7-form-control wpcf7-select" aria-invalid="false">
							<option value="Frecuencia">Frecuencia</option>
							<option value="Todos los días">Todos los días</option>
							<option value="Lunes">Lunes</option><option value="Martes">Martes</option>
							<option value="Miércoles">Miércoles</option>
							<option value="Jueves">Jueves</option>
							<option value="Viernes">Viernes</option>
							<option value="Sábado">Sábado</option>
							<option value="Domingo">Domingo</option>
							<option value="Sólo cuando me interesa una noticia">Sólo cuando me interesa una noticia</option>
							<option value="Sólo cuando me interesa una promoción">Sólo cuando me interesa una promoción</option>
						</select>
						</span>
					</li>
					<li>
					<label id="diarioandalucia">ANDALUCÍA</label>
						<span class="wpcf7-form-control-wrap ANDALUCIA">
						<select name="pCompraCorreoAndalucia" class="wpcf7-form-control wpcf7-select" aria-invalid="false">
							<option value="Frecuencia">Frecuencia</option>
							<option value="Todos los días">Todos los días</option>
							<option value="Lunes">Lunes</option><option value="Martes">Martes</option>
							<option value="Miércoles">Miércoles</option>
							<option value="Jueves">Jueves</option>
							<option value="Viernes">Viernes</option>
							<option value="Sábado">Sábado</option>
							<option value="Domingo">Domingo</option>
							<option value="Sólo cuando me interesa una noticia">Sólo cuando me interesa una noticia</option>
							<option value="Sólo cuando me interesa una promoción">Sólo cuando me interesa una promoción</option>
						</select>
						</span>
					</li>
					<!--li>
					<span class="wpcf7-form-control wpcf7-checkbox leootrodiario">
						<span class="wpcf7-list-item first last">
						<input type="checkbox" name="pCompraOtro" value="Leo otro diario" class="comprootro">&nbsp;<span class="wpcf7-list-item-label">Leo otro diario</span>
						</span>
					</span>
						<div class="containerDouble">
							<span class="wpcf7-form-control-wrap IndiqueCual" style="display: none;">
								<input type="text" name="pNombreOtro" value="" size="40" class="wpcf7-form-control wpcf7-text" id="indiquecual" aria-invalid="false" placeholder="Indique cúal">
							</span>
							<span class="wpcf7-form-control-wrap FRECUENCIA">
								<select name="FRECUENCIA" class="wpcf7-form-control wpcf7-select frecuencia" aria-invalid="false" style="display: none;">
									<option value="Frecuencia">Frecuencia</option>
									<option value="Todos los días">Todos los días</option>
									<option value="Lunes">Lunes</option><option value="Martes">Martes</option>
									<option value="Miércoles">Miércoles</option>
									<option value="Jueves">Jueves</option>
									<option value="Viernes">Viernes</option>
									<option value="Sábado">Sábado</option>
									<option value="Domingo">Domingo</option>
									<option value="Sólo cuando me interesa una noticia">Sólo cuando me interesa una noticia</option>
									<option value="Sólo cuando me interesa una promoción">Sólo cuando me interesa una promoción</option>
								</select>
							</span>
						</div>
					</li-->
					<li>
					<span class="wpcf7-form-control wpcf7-checkbox leootrodiario">
						<span class="wpcf7-list-item first last">
						<input type="checkbox" name="pCompraOtro" value="Leo otro diario" class="comprootro">&nbsp;<span class="wpcf7-list-item-label">Leo otro diario</span>
						</span>
					</span>
					<div class="containerDouble">
						<span class="wpcf7-form-control-wrap cual" style="margin: 0px !important; display:none">
						<input type="text" name="pNombreOtro" value="" size="40" class="wpcf7-form-control wpcf7-text" id="" aria-invalid="false" placeholder="Indique cúal" />
						</span>
						<span class="wpcf7-form-control-wrap Genero">

						<select name="FRECUENCIA" class="wpcf7-form-control wpcf7-select frecuencia" aria-invalid="false" style="display: none;">
						<option value="Frecuencia">Frecuencia</option>
						<option value="Todos los días">Todos los días</option>
						<option value="Lunes">Lunes</option><option value="Martes">Martes</option>
						<option value="Miércoles">Miércoles</option>
						<option value="Jueves">Jueves</option>
						<option value="Viernes">Viernes</option>
						<option value="Sábado">Sábado</option>
						<option value="Domingo">Domingo</option>
						<option value="Sólo cuando me interesa una noticia">Sólo cuando me interesa una noticia</option>
						<option value="Sólo cuando me interesa una promoción">Sólo cuando me interesa una promoción</option>
						</select>
						</span>
					</div>
					</li>
				</ul>
			</div>
			<!--h2>Información Adicional</h2>
			<p>
				<span class="wpcf7-form-control-wrap miembros">
					<input type="number" name="pMiembrosHogar" value="" class="wpcf7-form-control wpcf7-number wpcf7-validates-as-number miembros" id="miembros" min="1" max="25" aria-invalid="false" placeholder="Miembros en el hogar">
				</span>
			</p-->
			<p>
				<input type="submit" value="Enviar Formulario" class="wpcf7-form-control wpcf7-submit" name="enviarencuesta" id="enviarencuesta">
			</p>
			<div class="wpcf7-response-output wpcf7-display-none"></div>
		</form>
	</div>
</div>
<?php
    }else{
        echo '<p>El formulario no ha podido ser enviado, inténtelo de nuevo. Gracias.</p>';
    }

}

?>



		</main>
</div>



<script src="<?php echo get_template_directory_uri(); ?>/js/jquery-3.1.0.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/datepicker.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/functarjetaoro.js"></script>
<script> codigopostal("<?php echo get_template_directory_uri(); ?>"); </script>
<script>
$('.comprootro').click(function(){
	if($('.comprootro').is(':checked')){
		$('.cual').show();
		$('.frecuencia').show();
	}else{
		$('.cual').hide();
		$('.frecuencia').hide();
	}
});

</script>

</body>
</html>
