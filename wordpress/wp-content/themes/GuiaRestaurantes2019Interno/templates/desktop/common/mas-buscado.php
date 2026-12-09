 <aside class="modulo listado-enlaces">
          <h4 class="titulo-modulo">Lo más buscado</h4>
          <ul>
              <ul>
                  <?php
                  $terms = get_terms("tipo-cocina", array(
                      'orderby' => 'count',
                      'order' => 'DESC',
                      'hide_empty'=>true,
                      'number'=>10
                      ));
                  $index=0;
                  $markup=guiarestaurantes_get_analytic_markup();
                  foreach($terms as $tops_tipo_cocina)
                  {
                      $index++;

                      $analytics_params="#vca=mod-lo-mas-p".$index."&vmc=buscado&vso=guia-restaurantes&vli=".$markup['voc_tcnew'].".".$markup['voc_se']."&vtm_loMas=si";

                      echo '<li><a href="'.get_term_link($tops_tipo_cocina->term_id,'tipo-cocina').$analytics_params.'" title="'.$tops_tipo_cocina->name.'">'.$tops_tipo_cocina->name.'</a></li>';
                  }
                  ?>
              </ul>
          </ul>
        </aside>