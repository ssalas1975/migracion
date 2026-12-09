<?php

class td_module_10 extends td_module_fibabc {

    private $sortType;

    function __construct($post, $module_atts = array()) {

        $sortType = parse_query_arg('orden');
        if(empty($sortType)){
            $sortType = 'title';
        }
        $this->sortType = $sortType;

        //run the parrent constructor
        parent::__construct($post, $module_atts);
    }

    function render() {
        ob_start();
        $title_length = $this->get_shortcode_att('m10_tl');
        //$excerpt_length = $this->get_shortcode_att('m10_el');
        ?>

        <div class="<?php echo $this->get_module_classes();?>">
            <?php echo $this->get_image('td_218x150', false, true);?>
            <div class="item-details">
            <?php echo $this->get_title($title_length);?>

                <div class="td-module-meta-info">

                        <?php echo $this->get_author();?>
                        <?php echo $this->get_date();?>
                        <?php //echo $this->get_comments();?>
                    <div class="stats">



                        <?php
                            $brightcoveViews = get_post_meta($this->post->ID, 'brightcove_views', true);
                            if( (!isset($brightcoveViews)) || (empty($brightcoveViews)) ){
                                $brightcoveViews = 0;
                            }
                        ?>
                        <span class="visualizaciones">
                            <strong><?php echo $brightcoveViews; ?></strong> visualizaciones
                        </span> -

                        <span class="votos">
                        <strong>2342</strong> votos
                        </span>


                    </div>




                            <div class="td-review-final-star">
                              <i class="td-icon-star"></i>
                                <i class="td-icon-star"></i>
                                <i class="td-icon-star"></i>
                                <i class="td-icon-star"></i>
                                <i class="td-icon-star-empty"></i>
                            </div>



                    <?php echo $this->get_genero(); ?>
                </div>


                <div class="td-excerpt">
                    <?php //echo acortarFrase($this->get_excerpt($excerpt_length),145); ?>
                </div>
            </div>
        </div>

        <?php return ob_get_clean();
    }

}