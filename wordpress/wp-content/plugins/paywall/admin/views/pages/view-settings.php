
<div class="vocento-paywall--page">
    <div class="vocento-paywall-page--title">
        <span>Vocento Paywall:</span>Ajustes generales
    </div>
    <div class="vocento-paywall-page--content">

        <div class="vocento-paywall--info">
            ATENCIÓN:
            <br />
            Para definir el "ArticleId" debe implementar el filtro "paywall_article_id".
            <br />
            <br />
            <b>Ejemplo:</b>
            <pre>
                add_filter("paywall_article_id",function($post){
                return "my-custom-".$post->ID;
            });
            </pre>
        </div>


        <form class="vocento-paywall-page-content--form" method="post">

            <?php if (PayWallUtils::paywall_is_plugin_active_for_network() && is_multisite() && !is_network_admin()) { ?>
            <h3>Sobreescribir red</h3>
            <hr />


            <div class="vocento-paywall--info">
                Al marcar la casilla "
                <b>Sobreescribir datos de red</b>" los datos de la red serán ignorados y será usada la configuración local del blog
            </div>
            <div>
                <input type="checkbox" name="override_network_config" id="override_network_config" value="true" <?php echo (PayWallOptionsManager::getOption("override_network_config")) ? "checked" : "" ?> />
                <label for="override_network_config">Sobreescribir datos de red</label>
            </div>
            <?php } ?>
            <br />
            <br />



            <h3>Datos generales</h3>
            <hr />
            <div class="vocento-paywall-settings-row">
                <div class="vocento-paywall-settings-checkboxes">
                    <div>
                        <input type="radio" name="closeBlogUsertype" id="closeBlogRegister" value="0" <?php echo (PayWallOptionsManager::getOption("closeBlogUsertype") == '0') ? "checked" : "" ?> />
                        <label for="closeBlogRegister">Dejar el Blog Abierto</label>
                    </div>
                    <br />

                    <div>
                        <input type="radio" name="closeBlogUsertype" id="closeBlogSuscriber" value="1" <?php echo (PayWallOptionsManager::getOption("closeBlogUsertype") =='1') ? "checked" : "" ?> />
                        <label for="closeBlogSuscriber">Cerrar Blog a usuarios Suscriptores</label>
                    </div>
                    <br />

                    <div>
                        <input type="radio" name="closeBlogUsertype" id="closeBlogRegister" value="2" <?php echo (PayWallOptionsManager::getOption("closeBlogUsertype") == '2') ? "checked" : "" ?> />
                        <label for="closeBlogRegister">Cerrar Blog a Usuarios Registrados</label>
                    </div>
                    <br />
                </div>
                <div class="label">
                    <label for="url">Evolock URL</label>
                </div>
                <div class="input">
                    <input type="text" name="url" id="url" value="<?php echo PayWallOptionsManager::getOption("url") ?>" />
                </div>
                <br />

                <div class="label">
                    <label for="url">Evolock URL AMP</label>
                </div>
                <div class="input">
                    <input type="text" name="urlamp" id="urlamp" value="<?php echo PayWallOptionsManager::getOption("urlamp") ?>" />
                </div>
                <br />

                <div class="label">
                    <label for="url">Url Carteles</label>
                </div>
                <div class="input">
                    <input type="text" name="urlcarteles" id="urlcarteles" value="<?php echo PayWallOptionsManager::getOption("urlcarteles") ?>" />
                </div>
                <br />

                <div class="label">
                    <label for="url">Nº de palabras a limitar</label>
                </div>
                <div class="input">
                    <input type="number" name="characters" id="characters" value="<?php echo PayWallOptionsManager::getOption("characters") ?>" />
                    <br />
                    <span class="small">El número de palabras tiene prioridad sobre el número de párrafos. Si quiere limitar por párrafos deje este valor vacío</span>
                </div>

                <br />

                <div class="label">
                    <label for="url">Nº párrafos a limitar</label>
                </div>
                <div class="input">
                    <input type="number" name="paragraph" id="paragraph" value="<?php echo PayWallOptionsManager::getOption("paragraph") ?>" />
                </div>
                <br />

                <div class="label">
                    <label for="site">Site</label>
                </div>
                <div class="input">
                    <input type="text" name="site" id="site" value="<?php echo PayWallOptionsManager::getOption("site") ?>" />
                </div>
                <br />

                <div class="label">
                    <label for="vhost">vHost</label>
                </div>
                <div class="input">
                    <input type="text" name="vhost" id="vhost" value="<?php echo PayWallOptionsManager::getOption("vhost") ?>" />
                </div>
                <br />

                <div class="label">
                    <label for="service">Service</label>
                </div>
                <div class="input">
                    <input type="text" name="service" id="service" value="<?php echo PayWallOptionsManager::getOption("service") ?>" />
                </div>
                <br />

                <div class="label">
                    <label for="origen">Origen</label>
                </div>
                <div class="input">
                    <input type="text" name="origen" id="origen" value="<?php echo PayWallOptionsManager::getOption("origen") ?>" />
                </div>
                <br />

                <div class="label">
                    <label for="webtype">Web type</label>
                </div>
                <div class="input">
                    <input type="text" name="webtype" id="webtype" value="<?php echo PayWallOptionsManager::getOption("webtype") ?>" />
                </div>
                <br />
                <div class="vocento-paywall-settings-checkboxes">
                    <div>
                        <input type="checkbox" name="amp" id="amp" value="true" <?php echo (PayWallOptionsManager::getOption("amp")) ? "checked" : "" ?> />
                        <label for="amp">AMP</label>
                    </div>
                    <br />

                    <div>
                        <input type="checkbox" name="metered" id="metered" value="true" <?php echo (PayWallOptionsManager::getOption("metered")) ? "checked" : "" ?> />
                        <label for="metered">Metered</label>
                    </div>
                    <br />

                    <div>
                        <input type="checkbox" name="ads" id="ads" value="true" <?php echo (PayWallOptionsManager::getOption("ads")) ? "checked" : "" ?> />
                        <label for="ads">Advertising</label>
                    </div>
                    <br />
                </div>

            </div>

            <?php submit_button(); ?>

        </form>
    </div>
</div>