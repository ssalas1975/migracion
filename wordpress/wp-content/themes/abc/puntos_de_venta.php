<?php
/**
 * Template Name: Puntos de venta
 *
 * @package WordPress
 * @subpackage ABC ORO
 *
 */

get_header('pventas'); ?>


    <div id="primary" class="content-area">
        <?php echo get_puntos_de_venta($post->ID); ?>

        <div id="formulario">
    <form id="formData">
    	<fieldset id="filtros">
			<div class="desple">
				<select name="tipo" id="tipo" onchange="modificarPlaceHolder(this.value)" >
						<option value="0">Cód. postal</option>
						<option value="1">Dirección</option>
				</select>
				<input type="text" name="valor" id="valor" placeholder="Teclee cód.postal..."  size="45" >
				<input type="submit" id="boton" class="boton">
			</div>
		</fieldset>
    </form>
</div>
<div id="listado">
</div>


    </div><?php get_footer(); ?>
</body>
</html>
