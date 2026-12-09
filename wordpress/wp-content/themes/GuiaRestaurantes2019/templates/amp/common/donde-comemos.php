
<aside class="modulo listado-enlaces">
    <h4 class="titulo-modulo">¿Dónde comemos hoy?</h4>
    <ul>
        <?php
        $terms = get_terms("localidad", array(
            'orderby' => 'count',
            'order' => 'DESC',
            'hide_empty'=>true,
            'number'=>10,
            'meta_query' => [[
                'key' => 'provincia',
                'type' => 'NUMERIC',
                'value'=>guiarestaurantes_get_provincia_madrid_id()
              ]]
            ));
        $aindex=0;
        $markup=guiarestaurantes_get_analytic_markup();
        foreach($terms as $top_localidades)
        {
            $aindex++;
            $analtitle="";
            if(is_tax() || is_tag() || is_category()){
                $analtitle = get_queried_object()->slug;
            }
            if(is_single())
            {
                $analtitle=$post->post_name;
            }
            $analytics_params="#vca=amp-mod-sugeridos-p".$aindex."&vmc=donde-comemos-hoy&vso=".$analtitle."&vli=".$markup['voc_tcnew'].".".$markup['voc_se'];


            echo '<li><a href="'.get_term_link($top_localidades->term_id,'localidad').$analytics_params.'" title="'.$top_localidades->name.'">'.$top_localidades->name.'</a></li>';
        }
        ?>
    </ul>
</aside>