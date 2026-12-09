<div class="td-search-background"></div>
<div class="td-search-wrap-mob">
	<div class="td-drop-down-search" aria-labelledby="td-header-search-button">
		<form id="form-search-mob" method="get" class="td-search-form" action="<?php esc_url( get_site_url().'/novena-edicion/listados/' ); ?>">
			<!-- close button -->
			<div class="td-search-close">
				<a href="#"><i class="td-icon-close-mobile"></i></a>
			</div>
			<div role="search" class="td-search-input">
                <div style="height: 64px;">
                    <a id="a-cierre-filtros-mob"><div class="cierre-filtros-mob"></div></a>
                    <input autocomplete="off" type="text" id="td-header-search-mob" name="texto" value="" placeholder="Buscar por título o director ..." class="campo-busqueda-mob">
                    <a class="cursorPointer"><div class="boton-busqueda-mob"></div></a>
                </div>
                <?php
                    //echo '<span>'. _etd('Search', TD_THEME_NAME) . '</span>';
                    //echo '<input id="td-header-search-mob" type="text" value="'.get_search_query() . '" name="texto" autocomplete="off" />';
                ?>
			</div>
		</form>
		<a href="/novena-edicion/listados/"><div id="advanced-search" class="advanced-search">Búsqueda avanzada &gt;</div></a>
		<div id="td-aj-search-mob"></div>
	</div>
</div>