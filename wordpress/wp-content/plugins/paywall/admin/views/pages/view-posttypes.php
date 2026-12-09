<div class="vocento-paywall--page">
    <div class="vocento-paywall-page--title">
        <span>Vocento Paywall:</span>Post types
    </div>
    <div class="vocento-paywall-page--content">
        <div class="vocento-paywall--info">
            Seleccione los tipos de contenido que quiere que sean premium.<br />
            *Puede desactivar un contenido específico desde la pantalla de edición del contenido
        </div>

        <form class="vocento-paywall-page-content--form" method="post">

            <?php
            foreach (get_post_types(array(), 'objects') as $post_type) {
                $posttypes = PayWallOptionsManager::getOption("posttypes");
                if (!$post_type->public)
                    continue;
            ?>
                <div class="post-types-div">
                    <input type="checkbox" name="posttypes[]" id="<?php echo $post_type->name ?>" value="<?php echo $post_type->name ?>" <?php echo (in_array($post_type->name, $posttypes)) ? "checked" : "" ?>>
                    <label for="<?php echo $post_type->name ?>">
                        <?php echo $post_type->label . " (" . $post_type->name . ")" ?>
                    </label>
                    <br>
                </div>                

            <?php } ?>

            <?php submit_button(); ?>

        </form>
    </div>
</div>