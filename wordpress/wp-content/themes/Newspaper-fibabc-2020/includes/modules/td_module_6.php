<?php

class td_module_6 extends td_module_fibabc {

    function __construct($post, $module_atts = array()) {
        //run the parrent constructor
        parent::__construct($post, $module_atts);
    }

    function render() {
        ob_start();
        $title_length = $this->get_shortcode_att('m6_tl');
        ?>

        <div class="<?php echo $this->get_module_classes();?>">
        <div class="td-module-image">
            <?php echo $this->get_image('td_100x70', false, true);?>
        </div>
        <div class="item-details">
            <?php echo $this->get_title($title_length);?>
            <div class="td-module-meta-info">
                <?php echo $this->get_author();?>

                <?php
                    /*
                     * Adaptacion de módulos para extraer datos:
                     *
                     * Es necesario añadir una de estas 3 clases en el backend al bloque (Atributo "Extra class")
                     *  - mas_vistos_fibabc (BC)
                     *  - mas_votados_fibabc (Herramienta concursos)
                     *  - mas_valorados_fibabc (Herramienta concursos)
                     *
                     * El parametro de estas funciones se pone para que pinte una clase CSS (asi maquetar eso es más facil para nosotros  o para diseño)
                     */
                ?>
                <?php //echo $this->get_valoracion('module6-mas-valorados');?>
                <?php //echo $this->get_votaciones('module6-mas-votados');?>
                <?php //echo $this->get_visualizaciones('module6-mas-vistos');?>

                <?php echo $this->get_genero(); ?>
                <?php //echo $this->get_date();?>
                <?php //echo $this->get_comments();?>
            </div>
        </div>

        </div>

        <?php return ob_get_clean();
    }
}