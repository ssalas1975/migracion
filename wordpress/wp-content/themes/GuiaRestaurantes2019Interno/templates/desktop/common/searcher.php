    <input class="mostrar-buscador" id="mostrar_buscador" type="checkbox">

    <form class="buscador-restaurantes" action="<?php echo home_url()?>">
      <legend>
        <label for="mostrar_buscador">Encuentra tu restaurante
          <svg class="icono buscar" viewBox="0 0 24 24"><path d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z" />
          </svg>
          <svg class="icono cerrar" viewBox="0 0 24 24"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" />
          </svg>
        </label>
      </legend>
        <span class="campo">
        <label for="busqueda_texto">Nombre o palabra clave</label>
        <input id="busqueda_texto" type="text" name="s" value="<?php echo(($_GET['s'])?$_GET['s']:"")?>"></span>
        <span class="campo">
        <label for="localidad">Localidad</label>
        <select id="region" name="l">
          <option value="0">Cualquiera</option>
        <?php
        $terms = get_terms("localidad", array(
        'hide_empty'=>true,
        'meta_query' => [[
            'key' => 'provincia',
            'type' => 'NUMERIC',
            'value'=>guiarestaurantes_get_provincia_madrid_id()
          ]]
        ));
        foreach($terms as $top_localidades)
        {
            $selected=(($top_localidades->term_id==$_GET['l'])?"selected":"");
            echo '<option '.$selected.' value="'.$top_localidades->term_id.'">'.$top_localidades->name.'</option>';
        }
        ?>

        </select>
            </span>
        <span class="campo">
        <label for="ctf-tag-select">Tipo</label>
        <select id="ctf-tag-select" name="tc">
          <option value="0">Cualquiera</option>
          <?php
          $terms = get_terms("tipo-cocina", array(
          'hide_empty'=>true
          ));
          foreach($terms as $top_localidades)
          {
              $selected=(($top_localidades->term_id==$_GET['tc'])?"selected":"");
              echo '<option '.$selected.' value="'.$top_localidades->term_id.'">'.$top_localidades->name.'</option>';
          }
          ?>
        </select></span>
        <span class="campo">
        <label for="precio">Precio</label>
        <select id="precio" name="rp">
          <option value="0">Cualquiera</option>
           <?php
           $terms = get_terms("rango-precio", array(
           'hide_empty'=>false
           ));
           foreach($terms as $top_localidades)
           {
               $selected=(($top_localidades->term_id==$_GET['rp'])?"selected":"");
               echo '<option '.$selected.' value="'.$top_localidades->term_id.'">'.$top_localidades->name.'</option>';
           }
           ?>
        </select></span>
      <button>Buscar restaurantes</button>
    </form>