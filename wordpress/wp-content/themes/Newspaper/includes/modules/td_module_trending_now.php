<?php
/**
 * Created by PhpStorm.
 * User: tagdiv
 * Date: 03.02.2015
 * Time: 10:05
 */

class td_module_trending_now extends td_module {

    function __construct($post) {
        parent::__construct($post);
    }

    function render($order_no) {
        ob_start();
        ?>

        <div class="<?php echo $this->get_module_classes(array("td-trending-now-post-$order_no", "td-trending-now-post")); ?>">

            <?php
            //echo $this->get_title('', false, $order_no);
            //ABCFIB-130 - Parametrización de módulos/widget de última hora (home sticker module) - 1
            echo $this->get_title_trend('', $order_no);
            ?>

        </div>

        <?php return ob_get_clean();
    }
}