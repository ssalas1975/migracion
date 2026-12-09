
<div class="vocento-paywall-page--content">
    <form class="vocento-paywall-page-content--form" method="post">
        
        <?php //if (PayWallUtils::is_premium_post_type($object->post_type)) {?>
        <!--div class="metabox-div">
            <input type="checkbox" name="paywall_post_override" id="paywall_post_override" value="true" <?php echo get_post_meta($object->ID, PayWallAdminMetaboxSettings::$PREMIUM_META_KEY, true) ? "checked" : "" ?> />
            <label for="paywall_post_override">Deshabilitar premium</label>
            <br /><span class="small">Si se marca convierte este contenido en p&uacute;blico aunque su post type sea premium</span>
        </div-->
        
        <?php //} else {?>
        <!--div class="metabox-div">
            <input type="checkbox" name="paywall_post_force" id="paywall_post_force" value="true" <?php echo PayWallUtils::is_post_forced_premium($object) ? "checked" : "" ?> />
            <label for="paywall_post_force">Contenido premium</label>
            <br /><span class="small">Si se marca convierte este contenido en premium aunque su post type sea p&uacute;blico</span>
        </div-->
        <?php //}?>

        <?php
        if (is_plugin_active_for_network('paywall/paywall.php') && get_option('paywalloptions')["override_network_config"]) {
            $optionCloseType = get_option('paywalloptions')["closeBlogUsertype"];
        // define("THIS_PLUGIN_NETWORK_ACTIVATED", true);
        } elseif (is_plugin_active_for_network('paywall/paywall.php') && !get_option('paywalloptions')["override_network_config"]) {
            $optionCloseType =get_site_option('paywalloptions')["closeBlogUsertype"];
        // define("THIS_PLUGIN_NETWORK_ACTIVATED", false);
        } else {
            $optionCloseType = get_option('paywalloptions')["closeBlogUsertype"];
        }
        
        ?>

        <?php
        if ($optionCloseType == '0') {
            ?>
            <div class="metabox-div">
                <input type="checkbox" name="extra" id="extra" value="Yes" <?php echo((get_post_meta($object->ID, "extra", true) == "Yes") ? "checked" : "") ?> />
                <label for="extra">Noticia Abierta a Usuario Suscriptor</label>
                <br /><span class="small">Si se marca se CERRARÁ el contenido a todos aquellos usuarios que no estén suscritos.</span>
            </div>
            <div class="metabox-div">
                <input type="checkbox" name="registerUser" id="registerUser" value="Yes" <?php echo((get_post_meta($object->ID, "registerUser", true) == "Yes") ? "checked" : "") ?> />
                <label for="registerUser">Noticia Abierta a Usuario Registrado</label>
                <br /><span class="small">Si se marca se CERRARÁ el contenido a todos aquellos usuairos que no estén registrados.</span>
            </div>
        <?php
        } elseif ($optionCloseType == '1') {
            ?>

            <div class="metabox-div">
                <input type="checkbox" name="extra" id="extra" value="No" <?php echo((get_post_meta($object->ID, "extra", true) == "No") ? "checked" : "") ?> />
                <label for="extra">Abrir Noticia</label>
                <br /><span class="small">Si se marca se ABRIRÁ el contenido.</span>
            </div>

        <?php
        } elseif ($optionCloseType == '2') {
            ?>

            <div class="metabox-div">
                <input type="checkbox" name="registerUser" id="registerUser" value="No" <?php echo((get_post_meta($object->ID, "registerUser", true) == "No") ? "checked" : "") ?> />
                <label for="registerUser">Abrir Noticia</label>
                <br /><span class="small">Si se marca se ABRIRÁ el contenido.</span>
            </div>

        <?php
        }
        ?>

    </form>
</div>