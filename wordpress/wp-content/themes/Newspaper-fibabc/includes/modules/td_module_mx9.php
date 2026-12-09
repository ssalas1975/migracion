<?php

class td_module_mx9 extends td_module_fibabc {

    function __construct($post, $module_atts = array()) {
        parent::__construct($post, $module_atts);
    }

    function render() {
        ob_start();
        $title_length = $this->get_shortcode_att('mx9_tl');
        ?>

        <div class="<?php echo $this->get_module_classes(array("td-big-grid-post-0", "td-big-grid-post", "td-big-thumb")); ?>">
            <?php
                echo $this->get_image('td_741x486');
            ?>
            <div class="td-meta-info-container">
                <div class="td-meta-align">
                    <div class="td-big-grid-meta">
                        <?php echo $this->get_title($title_length);?>
                    </div>
                    <div class="td-module-meta-info">
                        <?php echo $this->get_author();?>
                        <?php if (td_util::get_option('tds_category_module_mx9') == 'yes') { echo $this->get_type(); }?>
                        <?php echo $this->get_genero(); ?>
                        <?php //echo $this->get_date();?>
                    </div>
                </div>
            </div>

        </div>

        <?php return ob_get_clean();
    }
}