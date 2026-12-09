
<input class="control-filtros" id="control_filtros" type="checkbox" name="control_filtros" />
<label class="mostrar-filtros" for="control_filtros">
    Filtrar resultados
    <svg class="icono" viewbox="0 0 24 24">
        <path d="M3,17V19H9V17H3M3,5V7H13V5H3M13,21V19H21V17H13V15H11V21H13M7,9V11H3V13H7V15H9V9H7M21,13V11H11V13H21M15,9H17V7H21V5H17V3H15V9Z"></path>
    </svg>
</label>
<span class="col2 filtros">
    <span class="encabezado">
        <label class="ocultar-filtros" for="control_filtros">
            <svg class="icono" viewbox="0 0 24 24">
                <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path>
            </svg>
        </label>
    </span>
    <form action="<?php echo home_url()?>">
        <input type="hidden" name="s" value="<?php echo(($_GET['s'])?$_GET['s']:"")?>" />
        <input type="hidden" name="l" value="<?php echo(($_GET['l'])?$_GET['l']:"")?>" />
        <legend>Filtrar resultados</legend>

        <fieldset>
            <span class="titulo">Por tipo</span>
            <span class="campos-filtros">
                <span class="check-radio">
                    <input value="0" <?php echo((!$_GET["tc"])?"checked":"") ?> id="tipo_cualquiera" type="radio" name="tc" />
                    <label for="tipo_cualquiera">Cualquiera</label>
                </span>
                <?php
                $terms = get_terms("tipo-cocina", array(
                'hide_empty'=>true
                ));
                foreach($terms as $top_localidades)
                {
                    $checked="";
                    if($top_localidades->term_id== $_GET["tc"])
                    {
                        $checked="checked";
                    }

                    echo '<span class="check-radio">
                                <input '.$checked.' value="'.$top_localidades->term_id.'" id="'.$top_localidades->slug.'" type="radio" name="tc">
                                <label for="'.$top_localidades->slug.'">'.$top_localidades->name.'</label>
                            </span>';
                }
                ?>
            </span>
        </fieldset>
        <fieldset>
            <span class="titulo">Por precio</span>
            <span class="campos-filtros">
                <span class="check-radio">
                    <input value="0" <?php echo((!$_GET["rp"])?"checked":"") ?>  type="radio" name="rp" />
                    <label for="tipo_cualquiera">Cualquiera</label>
                </span>
                <?php
                $terms = get_terms("rango-precio", array(
                'hide_empty'=>false
                ));
                foreach($terms as $top_localidades)
                {
                    $checked="";
                    if($top_localidades->term_id== $_GET["rp"])
                    {
                        $checked="checked";
                    }

                    echo '<span class="check-radio">
                                <input '.$checked.' value="'.$top_localidades->term_id.'" id="'.$top_localidades->slug.'" type="radio" name="rp">
                                <label for="'.$top_localidades->slug.'">'.$top_localidades->name.'</label>
                            </span>';
                }
                ?>
            </span>
        </fieldset>
        <fieldset>
            <span class="boton-form">
                <button class="aplicar-filtros">Aplicar filtros</button>
            </span>
        </fieldset>
    </form>
</span>