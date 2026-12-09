<?php
$search_term = get_search_query();
global $wp_query;
$wp_query=guiarestaurantes_get_search_wpquery();

?>
<main class="main estructura-portada" role="main" data-keywords="<?php echo $search_term ?>" data-num-entries="<?php echo $wp_query->found_posts ?>" data-buscador="guia-restaurantes">
    <span class="caja-portada">
        <span class="fila">
            <span class="col12">
                <h1 class="titulo-zona">
                    Búsqueda: <?php echo $_GET['s']?>
                </h1>


                <ul class="criterios">
                    <?php
                    $actual_link = GR_replace_domain("http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");

                    if($_GET['s'])
                    {
                        $nofilterurl=str_replace("?s=".$_GET['s'],"?s=",$actual_link);
                        echo '<li>
                        <span class="criterio">
                            <a href="'.$nofilterurl.'"><svg class="icono" viewbox="0 0 24 24">
                                <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path>
                            </svg></a>'.$_GET['s'].'

                        </span>
                        </li>';
                    }

                    if($_GET['l'])
                    {
                        $nofilterurl=str_replace("&l=".$_GET['l'],"",$actual_link);
                        echo '<li>
                        <span class="criterio">
                            <a href="'.$nofilterurl.'"><svg class="icono" viewbox="0 0 24 24">
                                <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path>
                            </svg></a>'.get_term($_GET['l'],'localidad')->name.'

                        </span>
                        </li>';
                    }

                    if($_GET['tc'])
                    {
                        $nofilterurl=str_replace("&tc=".$_GET['tc'],"",$actual_link);
                        echo '<li>
                        <span class="criterio">
                            <a href="'.$nofilterurl.'"><svg class="icono" viewbox="0 0 24 24">
                                <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path>
                            </svg></a>'.get_term($_GET['tc'],'tipo-cocina')->name.'

                        </span>
                        </li>';
                    }

                    if($_GET['rp'])
                    {
                        $nofilterurl=str_replace("&rp=".$_GET['rp'],"",$actual_link);
                        echo '<li>
                        <span class="criterio">
                            <a href="'.$nofilterurl.'"><svg class="icono" viewbox="0 0 24 24">
                                <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path>
                            </svg></a>'.get_term($_GET['rp'],'rango-precio')->name.'

                        </span>
                        </li>';
                    }

                    ?>
                </ul>


            </span>
        </span>

        <?php
      

         if ( $wp_query->have_posts() )
         {
             guiarestaurantes_get_template_part("search/results","");
         }
         else
         {
             guiarestaurantes_get_template_part("search/empty","");
         }
        ?>



    </span>

    <?php guiarestaurantes_get_template_part("common/sugerencias",""); ?>
</main>
