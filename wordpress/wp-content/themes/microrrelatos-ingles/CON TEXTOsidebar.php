<style type="text/css">
<!--
.Estilo1 {
	color: #FF6600;
	font-weight: bold;
}
-->
</style>
<table width="288" border="0" cellpadding="0" cellspacing="15">
  <tr>
    <td><div align="justify"><span class="Estilo1">
      <h2>Autores del blog </h2>
      </span>
        <span class="Estilo1">AlNorte &lsquo;09 </span>convoca
            un taller ter&oacute;rico-pr&aacute;ctico
          dirigido a personas interesadas por el arte, creadores y adictos a
          la cultura digital, las redes e Internet. Las consideraciones de Henry
          Jenkins sobre el modo en el que el consumo transforma la producci&oacute;n
          cultural son el pretexto para este proceso interactivo que, desde octubre
          hasta diciembre de 2009, plantear&aacute; un punto de encuentro colectivo
          para intercambiar o hacer converger experiencias.<br />
<br />
          Este espacio abierto a la agitaci&oacute;n blogger tendr&aacute; un
          ep&iacute;logo
          televisivo y radiof&oacute;nico durante la VIII Semana Nacional de
          Arte Contempor&aacute;neo de Asturias, con actividades generadas desde
          este foro. El taller cuenta con artistas y especialistas espa&ntilde;oles
          que volcar&aacute;n aqu&iacute; sus experiencias: <strong><br />
          FERNANDO
          CASTRO FL&Oacute;REZ</strong>,
          <strong>BERNARD&Iacute; ROIG</strong>, <strong>DOMINGO
          S&Aacute;NCHEZ BLANCO</strong>, <strong>ERNESTO CASTRO
          C&Oacute;RDOBA</strong>,
          <strong>DAVID S&Aacute;NCHEZ USANOS</strong>, <strong>MAITE
          CENTOL</strong> y <strong>ORSON SAN PEDRO</strong>. <br />
          <br />
          Los documentos,
          archivos y contenidos est&aacute;n abiertos a la participaci&oacute;n
          colectiva. <br />
          <br />
        Para formar parte del equipo de colaboradores del taller
        debe enviarse una solicitud escrita al administrador del blog:        &Aacute;NGEL ANTONIO RODR&Iacute;GUEZ (<a href="mailto:aarodriguez@elcomerciodigital.com" target="_blank"><strong>aarodriguez@elcomerciodigital.com</strong></a>)
          incluyendo los datos personales y las motivaciones para participar.</div></td>
  </tr>
</table>

<!--Inicio del Robap�ginas 300x250-->


<table width="288" border="0" cellpadding="15" cellspacing="15">
<p><SCRIPT>

if(typeof(v_randomnumber)=="undefined"){

var v_randomnumber=Math.floor(Math.random()*10000000000)}

if(typeof(v_tile)=="undefined"){var v_tile=1}else{v_tile++}

document.write('<scr'+'ipt src="http://ad.es.doubleclick.net/adj/vocento.elcomerciodigital/blogs-gral;pos=robapaginas;tile='+v_tile+';sz=300x250,200x200;ord='+v_randomnumber+'?" mce_src="http://ad.es.doubleclick.net/adj/vocento.elcomerciodigital/blogs-gral;pos=robapaginas;tile='+v_tile+';sz=300x250,200x200;ord='+v_randomnumber+'?"><\/scr'+'ipt>');

  </SCRIPT>
  <br />
</table>
<br />
<br />

<!--Fin del Robap�ginas 300x250-->


<p>
<div id="sidebar" class="sidebars">
		<ul>
		<?php if ( function_exists('dynamic_sidebar') && dynamic_sidebar(1) ){
			?>
			<?
			} else { ?>	

			<li class="widget_categories">
                <h2>Categor&iacute;a</h2>
                <ul>
                    <?php wp_list_categories('sort_column=name&optioncount=1'); ?>
                </ul>
            </li>

			<li class="widget_archives"><h2>Archivos</h2>

				<ul>
				<?php wp_get_archives('type=monthly'); ?>
				</ul>
			</li><br />

            
			<?php wp_list_bookmarks(); ?>
            
		<?php } ?>
		
        </ul>
</div>


