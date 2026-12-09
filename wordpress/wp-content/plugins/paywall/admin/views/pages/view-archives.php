<div class="vocento-paywall--page">
    <div class="vocento-paywall-page--title">
        <span>Vocento Paywall:</span>Archivos
    </div>
    <div class="vocento-paywall-page--content">
        <div class="vocento-paywall--info">
            Seleccione los archivos que quiere que sean premium.<br />
        </div>

        <form class="vocento-paywall-page-content--form" method="post">

            <?php
            foreach (get_post_types(array(), 'objects') as $post_type) {
                $archives = PayWallOptionsManager::getOption("archives");
                if (!$post_type->public)
                    continue;
            ?>

                <label for="<?php echo $post_type->name ?>"><?php echo $post_type->label . " (" . $post_type->name . ")" ?></label>
                <input type="checkbox" name="archives[]" id="<?php echo $post_type->name ?>" value="<?php echo $post_type->name ?>" <?php echo (in_array($post_type->name,  $archives)) ? "checked" : "" ?>><br>

            <?php } ?>

            <?php submit_button(); ?>

        </form>
    </div>
</div>